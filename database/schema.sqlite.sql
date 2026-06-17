CREATE TABLE IF NOT EXISTS wallet_settings (
    id INTEGER PRIMARY KEY,
    wallet_name TEXT NOT NULL,
    wallet_address TEXT NOT NULL,
    btc_usd_rate REAL NOT NULL DEFAULT 67250.00,
    balance_btc REAL NOT NULL DEFAULT 0.00000000,
    pending_btc REAL NOT NULL DEFAULT 0.00000000,
    single_send_limit_btc REAL NOT NULL DEFAULT 0.25000000,
    daily_send_limit_btc REAL NOT NULL DEFAULT 1.00000000,
    email_alerts_enabled INTEGER NOT NULL DEFAULT 1,
    browser_alerts_enabled INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS transactions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    type TEXT NOT NULL,
    label TEXT NOT NULL,
    recipient_address TEXT NOT NULL,
    amount_btc REAL NOT NULL,
    status TEXT NOT NULL,
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    name TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS kyc (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    full_name TEXT NOT NULL DEFAULT '',
    date_of_birth TEXT NOT NULL DEFAULT '',
    address TEXT NOT NULL DEFAULT '',
    id_type TEXT NOT NULL DEFAULT '',
    id_number TEXT NOT NULL DEFAULT '',
    status TEXT NOT NULL DEFAULT 'not_submitted',
    submitted_at TEXT,
    verified_at TEXT,
    id_front_path TEXT NOT NULL DEFAULT '',
    id_back_path TEXT NOT NULL DEFAULT '',
    selfie_path TEXT NOT NULL DEFAULT '',
    FOREIGN KEY (user_id) REFERENCES users(id)
);
