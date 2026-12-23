-- SQLite schema for login and language smoke tests.
CREATE TABLE ib_users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(50) NOT NULL,
    role VARCHAR(20) NOT NULL,
    auth_type VARCHAR(10) NOT NULL DEFAULT 'local',
    email VARCHAR(255) DEFAULT '',
    comment TEXT,
    created DATETIME,
    modified DATETIME
);

CREATE TABLE ib_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT NOT NULL,
    created DATETIME,
    modified DATETIME
);
