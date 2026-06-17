<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function wallet_config(): array
{
    $configFile = __DIR__ . '/../config.php';

    if (!is_file($configFile)) {
        throw new RuntimeException('Missing config.php. Copy config.php.example to config.php first.');
    }

    $config = require $configFile;

    if (!is_array($config) || !isset($config['db'])) {
        throw new RuntimeException('Invalid config.php structure.');
    }

    return $config;
}

function wallet_pdo(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $db = wallet_config()['db'];
    $pdo = new PDO(
        $db['dsn'],
        $db['username'] ?? null,
        $db['password'] ?? null,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    if (wallet_db_driver($pdo) === 'sqlite') {
        $pdo->exec('PRAGMA foreign_keys = ON');
        ensure_sqlite_schema($pdo);
    }

    ensure_wallet_schema_upgrades($pdo);
    ensure_kyc_table($pdo);
    ensure_admin_table($pdo);

    return $pdo;
}

function wallet_db_driver(PDO $pdo): string
{
    return (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
}

function ensure_sqlite_schema(PDO $pdo): void
{
    $schemaFile = __DIR__ . '/../database/schema.sqlite.sql';

    if (!is_file($schemaFile)) {
        throw new RuntimeException('Missing database/schema.sqlite.sql for SQLite configuration.');
    }

    $pdo->exec((string) file_get_contents($schemaFile));
}

function ensure_wallet_schema_upgrades(PDO $pdo): void
{
    $driver = wallet_db_driver($pdo);
    $updates = [
        'single_send_limit_btc' => $driver === 'sqlite'
            ? 'ALTER TABLE wallet_settings ADD COLUMN single_send_limit_btc REAL NOT NULL DEFAULT 0.25000000'
            : 'ALTER TABLE wallet_settings ADD COLUMN single_send_limit_btc DECIMAL(18,8) NOT NULL DEFAULT 0.25000000',
        'daily_send_limit_btc' => $driver === 'sqlite'
            ? 'ALTER TABLE wallet_settings ADD COLUMN daily_send_limit_btc REAL NOT NULL DEFAULT 1.00000000'
            : 'ALTER TABLE wallet_settings ADD COLUMN daily_send_limit_btc DECIMAL(18,8) NOT NULL DEFAULT 1.00000000',
        'email_alerts_enabled' => $driver === 'sqlite'
            ? 'ALTER TABLE wallet_settings ADD COLUMN email_alerts_enabled INTEGER NOT NULL DEFAULT 1'
            : 'ALTER TABLE wallet_settings ADD COLUMN email_alerts_enabled TINYINT(1) NOT NULL DEFAULT 1',
        'browser_alerts_enabled' => $driver === 'sqlite'
            ? 'ALTER TABLE wallet_settings ADD COLUMN browser_alerts_enabled INTEGER NOT NULL DEFAULT 1'
            : 'ALTER TABLE wallet_settings ADD COLUMN browser_alerts_enabled TINYINT(1) NOT NULL DEFAULT 1',
    ];

    foreach ($updates as $column => $sql) {
        if (!wallet_table_has_column($pdo, 'wallet_settings', $column)) {
            $pdo->exec($sql);
        }
    }

    ensure_users_table($pdo);
}

function ensure_users_table(PDO $pdo): void
{
    $driver = wallet_db_driver($pdo);

    if (wallet_table_exists($pdo, 'users')) {
        return;
    }

    if ($driver === 'sqlite') {
        $pdo->exec('CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT (datetime(\'now\'))
        )');
    } else {
        $pdo->exec('CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )');
    }
}

function ensure_kyc_table(PDO $pdo): void
{
    $driver = wallet_db_driver($pdo);

    if (!wallet_table_exists($pdo, 'kyc')) {
        if ($driver === 'sqlite') {
            $pdo->exec('CREATE TABLE kyc (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL UNIQUE,
                full_name TEXT NOT NULL DEFAULT \'\',
                date_of_birth TEXT NOT NULL DEFAULT \'\',
                address TEXT NOT NULL DEFAULT \'\',
                id_type TEXT NOT NULL DEFAULT \'\',
                id_number TEXT NOT NULL DEFAULT \'\',
                status TEXT NOT NULL DEFAULT \'not_submitted\',
                submitted_at TEXT,
                verified_at TEXT,
                id_front_path TEXT NOT NULL DEFAULT \'\',
                id_back_path TEXT NOT NULL DEFAULT \'\',
                selfie_path TEXT NOT NULL DEFAULT \'\',
                FOREIGN KEY (user_id) REFERENCES users(id)
            )');
        } else {
            $pdo->exec('CREATE TABLE kyc (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL UNIQUE,
                full_name VARCHAR(255) NOT NULL DEFAULT \'\',
                date_of_birth DATE DEFAULT NULL,
                address TEXT NOT NULL,
                id_type VARCHAR(50) NOT NULL DEFAULT \'\',
                id_number VARCHAR(255) NOT NULL DEFAULT \'\',
                status VARCHAR(20) NOT NULL DEFAULT \'not_submitted\',
                submitted_at DATETIME DEFAULT NULL,
                verified_at DATETIME DEFAULT NULL,
                id_front_path VARCHAR(500) NOT NULL DEFAULT \'\',
                id_back_path VARCHAR(500) NOT NULL DEFAULT \'\',
                selfie_path VARCHAR(500) NOT NULL DEFAULT \'\',
                FOREIGN KEY (user_id) REFERENCES users(id)
            )');
        }
        return;
    }

    $uploadCols = ['id_front_path', 'id_back_path', 'selfie_path'];
    foreach ($uploadCols as $col) {
        if (!wallet_table_has_column($pdo, 'kyc', $col)) {
            $type = $driver === 'sqlite' ? 'TEXT NOT NULL DEFAULT \'\'' : 'VARCHAR(500) NOT NULL DEFAULT \'\'';
            $pdo->exec("ALTER TABLE kyc ADD COLUMN $col $type");
        }
    }
}

function wallet_table_exists(PDO $pdo, string $table): bool
{
    $driver = wallet_db_driver($pdo);

    if ($driver === 'sqlite') {
        $stmt = $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name=" . $pdo->quote($table));
        return (int) $stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($table));
    return $stmt->fetch() !== false;
}

function wallet_table_has_column(PDO $pdo, string $table, string $column): bool
{
    $driver = wallet_db_driver($pdo);

    if ($driver === 'sqlite') {
        $statement = $pdo->query('PRAGMA table_info(' . $table . ')');

        foreach ($statement->fetchAll() as $row) {
            if (($row['name'] ?? null) === $column) {
                return true;
            }
        }

        return false;
    }

    $statement = $pdo->prepare('SHOW COLUMNS FROM ' . $table . ' LIKE :column');
    $statement->execute(['column' => $column]);

    return $statement->fetch() !== false;
}

function wallet_crypto_api_config(): ?array
{
    $config = wallet_config();
    $cryptoApi = $config['crypto_api'] ?? null;

    if (!is_array($cryptoApi)) {
        return null;
    }

    $provider = (string) ($cryptoApi['provider'] ?? '');
    $baseUrl = rtrim((string) ($cryptoApi['base_url'] ?? ''), '/');
    $apiKey = trim((string) ($cryptoApi['api_key'] ?? ''));

    if ($provider === '' || $baseUrl === '' || $apiKey === '') {
        return null;
    }

    return [
        'provider' => $provider,
        'base_url' => $baseUrl,
        'api_key' => $apiKey,
    ];
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? null;

    if (!is_string($sessionToken) || !is_string($token) || !hash_equals($sessionToken, $token)) {
        throw new RuntimeException('Your session has expired. Refresh the page and try again.');
    }
}

function default_wallet_settings(): array
{
    return [
        'wallet_name' => 'Apex Wallets',
        'wallet_address' => 'bc1qatlaswallet2x8m4j7j9g4f4y2w8n8r6d2u4e5k',
        'btc_usd_rate' => 67250.0,
        'balance_btc' => 0.0,
        'pending_btc' => 0.0,
        'single_send_limit_btc' => 0.25000000,
        'daily_send_limit_btc' => 1.00000000,
        'email_alerts_enabled' => 1,
        'browser_alerts_enabled' => 1,
    ];
}

function fetch_wallet_settings(PDO $pdo): array
{
    $statement = $pdo->query(
        'SELECT wallet_name, wallet_address, btc_usd_rate, balance_btc, pending_btc, single_send_limit_btc, daily_send_limit_btc, email_alerts_enabled, browser_alerts_enabled FROM wallet_settings WHERE id = 1 LIMIT 1'
    );
    $settings = $statement->fetch();

    if ($settings === false) {
        throw new RuntimeException('wallet_settings row not found. Import schema.sql and complete initialization in setup.php.');
    }

    return $settings;
}

function normalize_search_query(?string $value): string
{
    $query = trim((string) $value);
    return preg_replace('/\s+/', ' ', $query) ?? '';
}

function fetch_transactions(PDO $pdo, ?string $search = null, int $limit = 8): array
{
    $normalizedSearch = normalize_search_query($search);
    $safeLimit = max(1, min($limit, 200));
    $driver = wallet_db_driver($pdo);
    $amountExpression = $driver === 'sqlite' ? 'CAST(amount_btc AS TEXT)' : 'CAST(amount_btc AS CHAR)';

    $sql = 'SELECT id, type, label, recipient_address, amount_btc, status, created_at FROM transactions';
    $params = [];

    if ($normalizedSearch !== '') {
        $sql .= ' WHERE label LIKE :search OR recipient_address LIKE :search OR status LIKE :search OR created_at LIKE :search OR ' . $amountExpression . ' LIKE :search';
        $params['search'] = '%' . $normalizedSearch . '%';
    }

    $sql .= ' ORDER BY created_at DESC, id DESC LIMIT ' . $safeLimit;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function fetch_today_sent_btc(PDO $pdo): float
{
    $dateExpression = wallet_db_driver($pdo) === 'sqlite'
        ? "DATE(created_at) = DATE('now', 'localtime')"
        : 'DATE(created_at) = CURDATE()';

    $statement = $pdo->query(
        'SELECT COALESCE(SUM(ABS(amount_btc)), 0) AS total
         FROM transactions
         WHERE type = \'sent\' AND amount_btc < 0 AND ' . $dateExpression
    );

    return (float) $statement->fetchColumn();
}

function wallet_created_at_expression(PDO $pdo): string
{
    return wallet_db_driver($pdo) === 'sqlite' ? 'CURRENT_TIMESTAMP' : 'NOW()';
}

function fetch_live_btc_usd_rate(): ?array
{
    $cache = $_SESSION['live_btc_rate'] ?? null;

    if (
        is_array($cache)
        && isset($cache['fetched_at'], $cache['rate'])
        && (time() - (int) $cache['fetched_at']) < 60
    ) {
        return [
            'rate' => (float) $cache['rate'],
            'last_updated_at' => isset($cache['last_updated_at']) ? (int) $cache['last_updated_at'] : null,
        ];
    }

    $cryptoApi = wallet_crypto_api_config();

    if ($cryptoApi === null || $cryptoApi['provider'] !== 'freecryptoapi') {
        throw new RuntimeException('Live BTC pricing is not configured.');
    }

    $url = $cryptoApi['base_url'] . '/getData?symbol=BTC';
    $response = http_get_json($url, [
        'Authorization: Bearer ' . $cryptoApi['api_key'],
    ]);

    if (
        !is_array($response)
        || !isset($response['symbols'])
        || !is_array($response['symbols'])
        || !isset($response['symbols'][0])
        || !is_array($response['symbols'][0])
        || !isset($response['symbols'][0]['last'])
    ) {
        throw new RuntimeException('Live BTC pricing is currently unavailable.');
    }

    $symbolData = $response['symbols'][0];
    $rate = (float) $symbolData['last'];
    $lastUpdatedAt = isset($symbolData['date']) && is_string($symbolData['date'])
        ? strtotime($symbolData['date']) ?: time()
        : time();

    if ($rate <= 0) {
        throw new RuntimeException('Live BTC pricing returned an invalid rate.');
    }

    $_SESSION['live_btc_rate'] = [
        'rate' => $rate,
        'last_updated_at' => $lastUpdatedAt,
        'fetched_at' => time(),
    ];

    return [
        'rate' => $rate,
        'last_updated_at' => $lastUpdatedAt,
    ];
}

function http_get_json(string $url, array $headers = []): ?array
{
    $body = null;
    $requestHeaders = array_merge([
        'Accept: application/json',
        'User-Agent: ApexWallets/1.0',
    ], $headers);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_HTTPHEADER => $requestHeaders,
        ]);

        $response = curl_exec($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);

        if (is_string($response) && $statusCode >= 200 && $statusCode < 300) {
            $body = $response;
        }
    }

    if ($body === null) {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 8,
                'header' => implode("\r\n", $requestHeaders) . "\r\n",
            ],
        ]);

        $response = @file_get_contents($url, false, $context);

        if (is_string($response)) {
            $body = $response;
        }
    }

    if ($body === null) {
        return null;
    }

    $decoded = json_decode($body, true);

    return is_array($decoded) ? $decoded : null;
}

function handle_get_actions(PDO $pdo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        return;
    }

    $export = strtolower(trim((string) ($_GET['export'] ?? '')));

    if ($export === '') {
        return;
    }

    $search = normalize_search_query($_GET['q'] ?? '');
    $transactions = fetch_transactions($pdo, $search, 200);
    $settings = fetch_wallet_settings($pdo);
    $walletName = (string) $settings['wallet_name'];

    if ($export === 'csv') {
        export_transactions_csv($walletName, $transactions);
    }

    if ($export === 'pdf') {
        export_transactions_pdf($walletName, $transactions, $search);
    }
}

function export_transactions_csv(string $walletName, array $transactions): void
{
    $filename = wallet_export_filename($walletName, 'csv');

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'wb');

    if ($output === false) {
        throw new RuntimeException('Unable to create CSV export.');
    }

    fputcsv($output, ['Type', 'Reference', 'Address / Rail', 'Amount BTC', 'Status', 'Created At']);

    foreach ($transactions as $transaction) {
        fputcsv($output, [
            $transaction['type'],
            $transaction['label'],
            $transaction['recipient_address'],
            number_format((float) $transaction['amount_btc'], 8, '.', ''),
            $transaction['status'],
            $transaction['created_at'],
        ]);
    }

    fclose($output);
    exit;
}

function export_transactions_pdf(string $walletName, array $transactions, string $search = ''): void
{
    $filename = wallet_export_filename($walletName, 'pdf');
    $generatedAt = date('Y-m-d H:i');
    $chunks = $transactions === [] ? [[]] : array_chunk($transactions, 16);
    $pageBodies = [];
    $pageCount = count($chunks);

    foreach ($chunks as $pageIndex => $chunk) {
        $commands = [
            'BT',
            '/F1 16 Tf',
            '40 800 Td',
            '(' . pdf_escape_text($walletName . ' transaction export') . ') Tj',
            '/F1 10 Tf',
            '0 -20 Td',
            '(' . pdf_escape_text('Generated ' . $generatedAt) . ') Tj',
            '0 -14 Td',
            '(' . pdf_escape_text($search !== '' ? 'Filter: ' . $search : 'Filter: All transactions') . ') Tj',
            '0 -14 Td',
            '(' . pdf_escape_text('Page ' . ($pageIndex + 1) . ' of ' . $pageCount) . ') Tj',
            '0 -24 Td',
        ];

        if ($chunk === []) {
            $commands[] = '(' . pdf_escape_text('No transactions matched this export.') . ') Tj';
            $commands[] = 'ET';
            $pageBodies[] = implode("\n", $commands);
            continue;
        }

        foreach ($chunk as $transaction) {
            $amount = (float) $transaction['amount_btc'];
            $summary = implode(' | ', [
                (string) $transaction['created_at'],
                ucfirst((string) $transaction['status']),
                ucfirst((string) $transaction['type']),
                format_btc($amount),
            ]);
            $detail = (string) $transaction['label'] . ' | ' . (string) $transaction['recipient_address'];

            $commands[] = '(' . pdf_escape_text($summary) . ') Tj';
            $commands[] = '0 -13 Td';
            $commands[] = '(' . pdf_escape_text($detail) . ') Tj';
            $commands[] = '0 -18 Td';
        }

        $commands[] = 'ET';
        $pageBodies[] = implode("\n", $commands);
    }

    $objects = [];
    $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
    $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';

    $pageObjectNumbers = [];
    $contentObjectNumbers = [];
    $nextObjectNumber = 4;

    foreach ($pageBodies as $pageBody) {
        $pageObjectNumbers[] = $nextObjectNumber++;
        $contentObjectNumbers[] = $nextObjectNumber++;
    }

    $kids = [];

    foreach ($pageBodies as $index => $pageBody) {
        $pageObjectNumber = $pageObjectNumbers[$index];
        $contentObjectNumber = $contentObjectNumbers[$index];
        $stream = "<< /Length " . strlen($pageBody) . " >>\nstream\n" . $pageBody . "\nendstream";
        $objects[$contentObjectNumber] = $stream;
        $objects[$pageObjectNumber] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 842] /Resources << /Font << /F1 3 0 R >> >> /Contents ' . $contentObjectNumber . ' 0 R >>';
        $kids[] = $pageObjectNumber . ' 0 R';
    }

    $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . count($kids) . ' >>';
    ksort($objects);

    $pdf = "%PDF-1.4\n";
    $offsets = [0];

    foreach ($objects as $number => $body) {
        $offsets[$number] = strlen($pdf);
        $pdf .= $number . " 0 obj\n" . $body . "\nendobj\n";
    }

    $xrefOffset = strlen($pdf);
    $maxObjectNumber = max(array_keys($objects));
    $pdf .= "xref\n0 " . ($maxObjectNumber + 1) . "\n";
    $pdf .= "0000000000 65535 f \n";

    for ($i = 1; $i <= $maxObjectNumber; $i++) {
        $offset = $offsets[$i] ?? 0;
        $pdf .= str_pad((string) $offset, 10, '0', STR_PAD_LEFT) . " 00000 n \n";
    }

    $pdf .= "trailer\n<< /Size " . ($maxObjectNumber + 1) . " /Root 1 0 R >>\n";
    $pdf .= "startxref\n" . $xrefOffset . "\n%%EOF";

    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $pdf;
    exit;
}

function pdf_escape_text(string $value): string
{
    return str_replace(
        ['\\', '(', ')', "\r", "\n"],
        ['\\\\', '\\(', '\\)', ' ', ' '],
        $value
    );
}

function wallet_export_filename(string $walletName, string $extension): string
{
    $base = strtolower(trim($walletName));
    $base = preg_replace('/[^a-z0-9]+/i', '-', $base) ?? 'wallet';
    $base = trim($base, '-');

    if ($base === '') {
        $base = 'wallet';
    }

    return $base . '-transactions.' . $extension;
}

function handle_post_actions(PDO $pdo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    verify_csrf_token($_POST['csrf_token'] ?? null);
    $action = (string) ($_POST['action'] ?? '');

    try {
        if ($action === 'send_btc') {
            record_send($pdo);
            redirect_with_flash('Transfer recorded successfully.', 'success', 'dashboard.php#send-panel');
        }

        if ($action === 'set_limits') {
            save_spending_limits($pdo);
            redirect_with_flash('Spending limits updated.', 'success', 'account.php#security-settings');
        }

        if ($action === 'save_alert_settings') {
            save_alert_settings($pdo);
            redirect_with_flash('Alert settings saved.', 'success', 'account.php#alert-settings');
        }

        if ($action === 'create_buy_order') {
            create_buy_order($pdo);
            redirect_with_flash('Buy order queued for funding review.', 'success', 'dashboard.php#buy-panel');
        }
    } catch (Throwable $exception) {
        redirect_with_flash($exception->getMessage(), 'error');
    }
}

function record_send(PDO $pdo): void
{
    $recipient = trim((string) ($_POST['recipient'] ?? ''));
    $label = trim((string) ($_POST['label'] ?? ''));
    $amount = filter_input(INPUT_POST, 'amount_btc', FILTER_VALIDATE_FLOAT);

    if ($recipient === '' || $label === '') {
        throw new RuntimeException('Recipient and reference are required.');
    }

    if ($amount === false || $amount === null || $amount <= 0) {
        throw new RuntimeException('Amount must be greater than zero.');
    }

    $settings = fetch_wallet_settings($pdo);
    $balance = (float) $settings['balance_btc'];
    $pending = (float) $settings['pending_btc'];
    $available = $balance - $pending;
    $singleLimit = (float) $settings['single_send_limit_btc'];
    $dailyLimit = (float) $settings['daily_send_limit_btc'];
    $todaySent = fetch_today_sent_btc($pdo);

    if ($amount > $available) {
        throw new RuntimeException('Amount exceeds available balance.');
    }

    if ($singleLimit > 0 && $amount > $singleLimit) {
        throw new RuntimeException('Amount exceeds the current single-transfer cap of ' . format_btc($singleLimit) . '.');
    }

    if ($dailyLimit > 0 && ($todaySent + $amount) > $dailyLimit) {
        throw new RuntimeException('Amount exceeds the current daily send cap of ' . format_btc($dailyLimit) . '.');
    }

    $pdo->beginTransaction();

    try {
        $insert = $pdo->prepare(
            'INSERT INTO transactions (type, label, recipient_address, amount_btc, status, created_at)
             VALUES (:type, :label, :recipient_address, :amount_btc, :status, ' . wallet_created_at_expression($pdo) . ')'
        );
        $insert->execute([
            'type' => 'sent',
            'label' => $label,
            'recipient_address' => $recipient,
            'amount_btc' => -$amount,
            'status' => 'Pending review',
        ]);

        $update = $pdo->prepare(
            'UPDATE wallet_settings
             SET balance_btc = :balance_btc, pending_btc = :pending_btc
             WHERE id = 1'
        );
        $update->execute([
            'balance_btc' => $balance,
            'pending_btc' => $pending + $amount,
        ]);

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function save_spending_limits(PDO $pdo): void
{
    $singleLimit = filter_input(INPUT_POST, 'single_send_limit_btc', FILTER_VALIDATE_FLOAT);
    $dailyLimit = filter_input(INPUT_POST, 'daily_send_limit_btc', FILTER_VALIDATE_FLOAT);

    if ($singleLimit === false || $singleLimit === null || $singleLimit <= 0) {
        throw new RuntimeException('Single-transfer cap must be greater than zero.');
    }

    if ($dailyLimit === false || $dailyLimit === null || $dailyLimit <= 0) {
        throw new RuntimeException('Daily send cap must be greater than zero.');
    }

    if ($dailyLimit < $singleLimit) {
        throw new RuntimeException('Daily send cap must be equal to or higher than the single-transfer cap.');
    }

    $statement = $pdo->prepare(
        'UPDATE wallet_settings
         SET single_send_limit_btc = :single_send_limit_btc, daily_send_limit_btc = :daily_send_limit_btc
         WHERE id = 1'
    );
    $statement->execute([
        'single_send_limit_btc' => $singleLimit,
        'daily_send_limit_btc' => $dailyLimit,
    ]);
}

function save_alert_settings(PDO $pdo): void
{
    $emailAlertsEnabled = isset($_POST['email_alerts_enabled']) ? 1 : 0;
    $browserAlertsEnabled = isset($_POST['browser_alerts_enabled']) ? 1 : 0;

    $statement = $pdo->prepare(
        'UPDATE wallet_settings
         SET email_alerts_enabled = :email_alerts_enabled, browser_alerts_enabled = :browser_alerts_enabled
         WHERE id = 1'
    );
    $statement->execute([
        'email_alerts_enabled' => $emailAlertsEnabled,
        'browser_alerts_enabled' => $browserAlertsEnabled,
    ]);
}

function create_buy_order(PDO $pdo): void
{
    $amountUsd = filter_input(INPUT_POST, 'buy_amount_usd', FILTER_VALIDATE_FLOAT);
    $paymentRail = trim((string) ($_POST['payment_rail'] ?? ''));
    $allowedRails = ['bank_transfer', 'debit_card', 'wire_transfer'];

    if ($amountUsd === false || $amountUsd === null || $amountUsd < 50) {
        throw new RuntimeException('Buy amount must be at least $50.');
    }

    if (!in_array($paymentRail, $allowedRails, true)) {
        throw new RuntimeException('Choose a valid payment method for the buy order.');
    }

    $rate = fetch_live_btc_usd_rate();

    if ($rate === null || !isset($rate['rate']) || (float) $rate['rate'] <= 0) {
        throw new RuntimeException('A live BTC quote is required before a buy order can be created.');
    }

    $quotedRate = (float) $rate['rate'];
    $btcAmount = round($amountUsd / $quotedRate, 8);

    if ($btcAmount <= 0) {
        throw new RuntimeException('Live quote produced an invalid BTC amount.');
    }

    $settings = fetch_wallet_settings($pdo);
    $pending = (float) $settings['pending_btc'];
    $railLabel = [
        'bank_transfer' => 'Bank transfer',
        'debit_card' => 'Debit card',
        'wire_transfer' => 'Wire transfer',
    ][$paymentRail];

    $pdo->beginTransaction();

    try {
        $insert = $pdo->prepare(
            'INSERT INTO transactions (type, label, recipient_address, amount_btc, status, created_at)
             VALUES (:type, :label, :recipient_address, :amount_btc, :status, ' . wallet_created_at_expression($pdo) . ')'
        );
        $insert->execute([
            'type' => 'received',
            'label' => 'Buy order',
            'recipient_address' => 'Funding via ' . $railLabel,
            'amount_btc' => $btcAmount,
            'status' => 'Awaiting payment',
        ]);

        $update = $pdo->prepare(
            'UPDATE wallet_settings
             SET pending_btc = :pending_btc
             WHERE id = 1'
        );
        $update->execute([
            'pending_btc' => $pending + $btcAmount,
        ]);

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function seed_wallet_data(PDO $pdo): void
{
    $settings = $pdo->query('SELECT COUNT(*) FROM wallet_settings')->fetchColumn();

    if ((int) $settings === 0) {
        $statement = $pdo->prepare(
            'INSERT INTO wallet_settings (id, wallet_name, wallet_address, btc_usd_rate, balance_btc, pending_btc, single_send_limit_btc, daily_send_limit_btc, email_alerts_enabled, browser_alerts_enabled)
             VALUES (1, :wallet_name, :wallet_address, :btc_usd_rate, :balance_btc, :pending_btc, :single_send_limit_btc, :daily_send_limit_btc, :email_alerts_enabled, :browser_alerts_enabled)'
        );
        $statement->execute(default_wallet_settings());
    }

    $transactions = $pdo->query('SELECT COUNT(*) FROM transactions')->fetchColumn();

    if ((int) $transactions > 0) {
        return;
    }

    $statement = $pdo->prepare(
        'INSERT INTO transactions (type, label, recipient_address, amount_btc, status, created_at)
         VALUES (:type, :label, :recipient_address, :amount_btc, :status, :created_at)'
    );

    $seedRows = [
        [
            'type' => 'received',
            'label' => 'Salary treasury transfer',
            'recipient_address' => 'internal',
            'amount_btc' => 0.62500000,
            'status' => 'Confirmed',
            'created_at' => '2026-06-12 08:15:00',
        ],
        [
            'type' => 'sent',
            'label' => 'Cold storage rebalance',
            'recipient_address' => 'bc1qcoldstoragevault',
            'amount_btc' => -0.18250000,
            'status' => 'Confirmed',
            'created_at' => '2026-06-10 15:42:00',
        ],
        [
            'type' => 'received',
            'label' => 'Peer payment',
            'recipient_address' => 'internal',
            'amount_btc' => 0.09314281,
            'status' => 'Pending',
            'created_at' => '2026-06-08 12:20:00',
        ],
    ];

    foreach ($seedRows as $seedRow) {
        $statement->execute($seedRow);
    }

    $update = $pdo->prepare('UPDATE wallet_settings SET balance_btc = :balance_btc, pending_btc = :pending_btc WHERE id = 1');
    $update->execute([
        'balance_btc' => 1.28453192,
        'pending_btc' => 0.08420001,
    ]);
}

function redirect_with_flash(string $message, string $type = 'success', string $location = 'dashboard.php'): void
{
    $_SESSION['wallet_flash'] = [
        'message' => $message,
        'type' => $type,
    ];
    header('Location: ' . $location);
    exit;
}

function pull_flash(): ?array
{
    if (!isset($_SESSION['wallet_flash'])) {
        return null;
    }

    $flash = $_SESSION['wallet_flash'];
    unset($_SESSION['wallet_flash']);

    if (!is_array($flash) || !isset($flash['message'], $flash['type'])) {
        return null;
    }

    return [
        'message' => (string) $flash['message'],
        'type' => (string) $flash['type'],
    ];
}

function format_btc(float $value): string
{
    return number_format($value, 8, '.', '') . ' BTC';
}

function format_usd(float $value): string
{
    return '$' . number_format($value, 2, '.', ',');
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function register_user(PDO $pdo, string $email, string $password): void
{
    $email = strtolower(trim($email));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Please enter a valid email address.');
    }

    if (strlen($password) < 8) {
        throw new RuntimeException('Password must be at least 8 characters.');
    }

    $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $check->execute(['email' => $email]);

    if ($check->fetch()) {
        throw new RuntimeException('An account with this email already exists.');
    }

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    $insert = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (:email, :password_hash)');
    $insert->execute(['email' => $email, 'password_hash' => $hash]);
}

function authenticate_user(PDO $pdo, string $email, string $password): bool
{
    $email = strtolower(trim($email));
    $stmt = $pdo->prepare('SELECT id, email, name, password_hash FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        return false;
    }

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = (string) ($user['name'] ?? '');
    session_regenerate_id(true);

    return true;
}

function require_auth(): void
{
    if (empty($_SESSION['user_id'])) {
        $_SESSION['wallet_flash'] = [
            'message' => 'Please sign in to access that page.',
            'type' => 'error',
        ];
        header('Location: login.php');
        exit;
    }
}

function current_user_email(): string
{
    return (string) ($_SESSION['user_email'] ?? '');
}

function current_user_name(): string
{
    return (string) ($_SESSION['user_name'] ?? '');
}

function ensure_admin_table(PDO $pdo): void
{
    if (!wallet_table_has_column($pdo, 'users', 'is_admin')) {
        $driver = wallet_db_driver($pdo);
        if ($driver === 'sqlite') {
            $pdo->exec('ALTER TABLE users ADD COLUMN is_admin INTEGER NOT NULL DEFAULT 0');
        } else {
            $pdo->exec('ALTER TABLE users ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0');
        }
    }

    $check = $pdo->prepare('SELECT id FROM users WHERE is_admin = 1 LIMIT 1');
    $check->execute();

    if (!$check->fetch()) {
        $hash = password_hash('admin', PASSWORD_BCRYPT, ['cost' => 12]);
        $insert = $pdo->prepare('INSERT INTO users (email, password_hash, name, is_admin) VALUES (:email, :password_hash, :name, 1)');
        $insert->execute(['email' => 'admin@apexwallets.io', 'password_hash' => $hash, 'name' => 'Admin']);
    }
}

function admin_authenticate(PDO $pdo, string $email, string $password): bool
{
    $email = strtolower(trim($email));
    $stmt = $pdo->prepare('SELECT id, email, name, password_hash, is_admin FROM users WHERE email = :email AND is_admin = 1 LIMIT 1');
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, (string) $admin['password_hash'])) {
        return false;
    }

    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_name'] = (string) ($admin['name'] ?? 'Admin');
    session_regenerate_id(true);

    return true;
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: admin/login.php');
        exit;
    }
}

function current_admin_email(): string
{
    return (string) ($_SESSION['admin_email'] ?? '');
}

function current_admin_name(): string
{
    return (string) ($_SESSION['admin_name'] ?? 'Admin');
}

function logout_admin(): void
{
    unset($_SESSION['admin_id'], $_SESSION['admin_email'], $_SESSION['admin_name']);
}

function fetch_all_users(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT id, email, name, is_admin, created_at FROM users ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function fetch_user_by_id(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, email, name, is_admin, created_at FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function fetch_all_kyc_submissions(PDO $pdo, ?string $status = null): array
{
    if ($status !== null && $status !== '') {
        $stmt = $pdo->prepare('SELECT k.*, u.email, u.name AS user_name FROM kyc k JOIN users u ON u.id = k.user_id WHERE k.status = :status ORDER BY k.submitted_at DESC');
        $stmt->execute(['status' => $status]);
    } else {
        $stmt = $pdo->query('SELECT k.*, u.email, u.name AS user_name FROM kyc k JOIN users u ON u.id = k.user_id ORDER BY k.submitted_at DESC');
    }
    return $stmt->fetchAll();
}

function update_kyc_status(PDO $pdo, int $id, string $status): void
{
    $now = $status === 'verified' ? date('Y-m-d H:i:s') : null;
    $stmt = $pdo->prepare('UPDATE kyc SET status = :status, verified_at = :verified_at WHERE id = :id');
    $stmt->execute(['status' => $status, 'verified_at' => $now, 'id' => $id]);
}

function update_user_data(PDO $pdo, int $id, string $name, ?string $newPassword = null): void
{
    if ($newPassword !== null && $newPassword !== '') {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $pdo->prepare('UPDATE users SET name = :name, password_hash = :hash WHERE id = :id');
        $stmt->execute(['name' => $name, 'hash' => $hash, 'id' => $id]);
    } else {
        $stmt = $pdo->prepare('UPDATE users SET name = :name WHERE id = :id');
        $stmt->execute(['name' => $name, 'id' => $id]);
    }
}

function delete_user_account(PDO $pdo, int $id): void
{
    $pdo->prepare('DELETE FROM kyc WHERE user_id = :id')->execute(['id' => $id]);
    $pdo->prepare('DELETE FROM users WHERE id = :id')->execute(['id' => $id]);
}

function fetch_kyc_submission(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT k.*, u.email, u.name AS user_name FROM kyc k JOIN users u ON u.id = k.user_id WHERE k.id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function fetch_admin_stats(PDO $pdo): array
{
    $users = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $pendingKyc = (int) $pdo->query("SELECT COUNT(*) FROM kyc WHERE status = 'pending'")->fetchColumn();
    $verifiedKyc = (int) $pdo->query("SELECT COUNT(*) FROM kyc WHERE status = 'verified'")->fetchColumn();
    $totalTx = (int) $pdo->query('SELECT COUNT(*) FROM transactions')->fetchColumn();
    $pendingTx = (int) $pdo->query("SELECT COUNT(*) FROM transactions WHERE status = 'Pending'")->fetchColumn();
    $totalBtc = (float) $pdo->query('SELECT COALESCE(SUM(amount_btc), 0) FROM transactions WHERE amount_btc > 0')->fetchColumn();
    $sentBtc = (float) $pdo->query('SELECT COALESCE(SUM(ABS(amount_btc)), 0) FROM transactions WHERE amount_btc < 0')->fetchColumn();

    return [
        'total_users' => $users,
        'pending_kyc' => $pendingKyc,
        'verified_kyc' => $verifiedKyc,
        'total_transactions' => $totalTx,
        'pending_transactions' => $pendingTx,
        'total_received_btc' => $totalBtc,
        'total_sent_btc' => $sentBtc,
    ];
}

function fetch_kyc_status(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare('SELECT * FROM kyc WHERE user_id = :user_id LIMIT 1');
    $stmt->execute(['user_id' => $userId]);
    $row = $stmt->fetch();

    if (!$row) {
        return [
            'status' => 'not_submitted',
            'full_name' => '',
            'date_of_birth' => '',
            'address' => '',
            'id_type' => '',
            'id_number' => '',
            'submitted_at' => null,
            'verified_at' => null,
            'id_front_path' => '',
            'id_back_path' => '',
            'selfie_path' => '',
        ];
    }

    return $row;
}

function submit_kyc(PDO $pdo, int $userId, array $data): void
{
    $required = ['full_name', 'date_of_birth', 'address', 'id_type', 'id_number'];
    foreach ($required as $field) {
        if (trim((string) ($data[$field] ?? '')) === '') {
            throw new RuntimeException(ucfirst(str_replace('_', ' ', $field)) . ' is required.');
        }
    }

    $allowedTypes = ['passport', 'drivers_license', 'national_id'];
    if (!in_array($data['id_type'], $allowedTypes, true)) {
        throw new RuntimeException('Invalid ID type selected.');
    }

    $existing = fetch_kyc_status($pdo, $userId);

    if ($existing['status'] === 'verified') {
        throw new RuntimeException('Your identity has already been verified.');
    }

    $now = date('Y-m-d H:i:s');

    if ($existing['status'] === 'not_submitted') {
        $stmt = $pdo->prepare('INSERT INTO kyc (user_id, full_name, date_of_birth, address, id_type, id_number, status, submitted_at) VALUES (:user_id, :full_name, :dob, :address, :id_type, :id_number, :status, :submitted_at)');
        $stmt->execute([
            'user_id' => $userId,
            'full_name' => trim($data['full_name']),
            'dob' => $data['date_of_birth'],
            'address' => trim($data['address']),
            'id_type' => $data['id_type'],
            'id_number' => trim($data['id_number']),
            'status' => 'pending',
            'submitted_at' => $now,
        ]);
    } else {
        $stmt = $pdo->prepare('UPDATE kyc SET full_name = :full_name, date_of_birth = :dob, address = :address, id_type = :id_type, id_number = :id_number, status = :status, submitted_at = :submitted_at, verified_at = NULL WHERE user_id = :user_id');
        $stmt->execute([
            'user_id' => $userId,
            'full_name' => trim($data['full_name']),
            'dob' => $data['date_of_birth'],
            'address' => trim($data['address']),
            'id_type' => $data['id_type'],
            'id_number' => trim($data['id_number']),
            'status' => 'pending',
            'submitted_at' => $now,
        ]);
    }
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }

    session_destroy();
}
