

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    membership_tier VARCHAR(80) DEFAULT 'Sovereign 24K',
    vault_balance DECIMAL(14,2) DEFAULT 850000.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS card_editions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    edition_code VARCHAR(40) NOT NULL UNIQUE,
    name_ar VARCHAR(200) NOT NULL,
    name_en VARCHAR(200) NOT NULL,
    material_ar VARCHAR(150) NOT NULL,
    material_en VARCHAR(150) NOT NULL,
    weight_grams INT DEFAULT 24,
    base_color VARCHAR(20) NOT NULL,
    accent_color VARCHAR(20) NOT NULL,
    metalness DECIMAL(3,2) DEFAULT 0.92,
    roughness DECIMAL(3,2) DEFAULT 0.22,
    annual_fee DECIMAL(10,2) NOT NULL,
    perks_ar TEXT,
    perks_en TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS custom_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    order_ref VARCHAR(30) NOT NULL UNIQUE,
    holder_name VARCHAR(120) NOT NULL,
    organization_name VARCHAR(120) DEFAULT 'AURELIA PRIVATE',
    card_title VARCHAR(100) DEFAULT 'SOVEREIGN MEMBER',
    material_preset VARCHAR(80) DEFAULT 'Obsidian Brushed Titanium',
    card_color VARCHAR(20) DEFAULT '#14171f',
    foil_color VARCHAR(20) DEFAULT '#e2b857',
    chip_finish VARCHAR(30) DEFAULT 'gold',
    nfc_enabled TINYINT(1) DEFAULT 1,
    quantity INT DEFAULT 1,
    total_price DECIMAL(10,2) DEFAULT 950.00,
    status ENUM('in_production', 'engraving', 'dispatched') DEFAULT 'in_production',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
