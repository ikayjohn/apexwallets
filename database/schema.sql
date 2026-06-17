CREATE TABLE wallet_settings (
    id INT PRIMARY KEY,
    wallet_name VARCHAR(120) NOT NULL,
    wallet_address VARCHAR(255) NOT NULL,
    btc_usd_rate DECIMAL(18,2) NOT NULL DEFAULT 67250.00,
    balance_btc DECIMAL(18,8) NOT NULL DEFAULT 0.00000000,
    pending_btc DECIMAL(18,8) NOT NULL DEFAULT 0.00000000,
    single_send_limit_btc DECIMAL(18,8) NOT NULL DEFAULT 0.25000000,
    daily_send_limit_btc DECIMAL(18,8) NOT NULL DEFAULT 1.00000000,
    email_alerts_enabled TINYINT(1) NOT NULL DEFAULT 1,
    browser_alerts_enabled TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(20) NOT NULL,
    label VARCHAR(160) NOT NULL,
    recipient_address VARCHAR(255) NOT NULL,
    amount_btc DECIMAL(18,8) NOT NULL,
    status VARCHAR(80) NOT NULL,
    created_at DATETIME NOT NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL DEFAULT '',
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kyc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    full_name VARCHAR(255) NOT NULL DEFAULT '',
    date_of_birth DATE DEFAULT NULL,
    address TEXT NOT NULL,
    id_type VARCHAR(50) NOT NULL DEFAULT '',
    id_number VARCHAR(255) NOT NULL DEFAULT '',
    status VARCHAR(20) NOT NULL DEFAULT 'not_submitted',
    submitted_at DATETIME DEFAULT NULL,
    verified_at DATETIME DEFAULT NULL,
    id_front_path VARCHAR(500) NOT NULL DEFAULT '',
    id_back_path VARCHAR(500) NOT NULL DEFAULT '',
    selfie_path VARCHAR(500) NOT NULL DEFAULT '',
    FOREIGN KEY (user_id) REFERENCES users(id)
);
