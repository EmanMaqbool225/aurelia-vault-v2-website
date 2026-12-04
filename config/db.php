<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'ar';
$DIR  = $LANG === 'en' ? 'ltr' : 'rtl';

function t(string $ar, string $en): string {
    global $LANG;
    return $LANG === 'en' ? $en : $ar;
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '';
$DB_NAME = 'eman-pro_aurelia-vault-v2_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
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

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Aurelia Chief Metallurgist']);
    }

    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['client@aurelia.swiss']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, password_hash, membership_tier, vault_balance) VALUES (?, ?, ?, 'Sovereign 24K', 850000.00)")
            ->execute(['فيصل آل مكتوم — Faisal Al-Maktoum', 'client@aurelia.swiss', password_hash('demo1234', PASSWORD_DEFAULT)]);
        $demoUserId = (int)$pdo->lastInsertId();
    }

    // Seed 8 Precious Metal Editions for Catalog Page
    if ((int)$pdo->query("SELECT COUNT(*) FROM card_editions")->fetchColumn() === 0) {
        $insE = $pdo->prepare("INSERT INTO card_editions (edition_code, name_ar, name_en, material_ar, material_en, weight_grams, base_color, accent_color, metalness, roughness, annual_fee, perks_ar, perks_en) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $editions = [
            ['AUR-TI-01', 'تيتانيوم أوبسيديان الأسود', 'Obsidian Brushed Titanium', 'تيتانيوم فضائي مصقول — 24 جم', 'Aerospace Brushed Titanium — 24g', 24, '#14171f', '#e2b857', 0.92, 0.22, 950.00, 'نقش ليزر ذهبي مزدوج • شريحة NFC مشفرة • علبة سويسرية', 'Dual-sided gold laser engraving • Encrypted NFC • Swiss coffer'],
            ['AUR-AU-24', 'الذهب الملكي الخالص عيار 24', 'Sovereign 24K Pure Gold', 'فولاذ مطلي بالذهب الخالص — 28 جم', '24K Pure Gold Plated Steel — 28g', 28, '#c59b27', '#0e1015', 0.96, 0.16, 1850.00, 'بريق ذهبي ملكي • حفر عميق بالليزر • شحن دولي مؤمّن 48 ساعة', 'Mirror-brushed 24K gold • Deep laser etching • 48h insured courier'],
            ['AUR-PT-95', 'البلاتين السويسري المصقول', 'Helvetia Brushed Platinum', 'سبيكة بلاتين جراحية — 26 جم', 'Surgical Platinum Alloy — 26g', 26, '#cbd5e1', '#0f172a', 0.94, 0.19, 1350.00, 'مقاومة فائقة للخدش • نقش داكن عالي التباين • شريحة EMV ذهبية', 'Ultra-durable platinum sheen • High-contrast laser etching',],
            ['AUR-RS-18', 'الذهب الوردي الباريسي 18K', 'Parisian 18K Rose Gold', 'نحاس مصقول مطلي بالذهب الوردي — 23 جم', '18K Rose Gold Brushed Brass — 23g', 23, '#b76e79', '#fff7ed', 0.90, 0.21, 1150.00, 'لمعان دافئ للعلامات الفاخرة • ضمان استبدال مدى الحياة', 'Warm rose-gold luster for founders • Lifetime warranty'],
            ['AUR-EM-05', 'الزمرد الملكي العميق', 'Imperial Emerald Steel', 'فولاذ مؤكسد باللون الزمردي — 25 جم', 'PVD Emerald Coated Steel — 25g', 25, '#0f3d36', '#e2b857', 0.91, 0.23, 1200.00, 'طلاء PVD مقاوم للتآكل • نقش ذهبي فائق الدقة', 'Scratch-proof PVD emerald finish • Gold foil laser engraving'],
            ['AUR-RY-06', 'الياقوت الأزرق السويسري', 'Geneva Royal Sapphire', 'تيتانيوم أزرق داكن — 24 جم', 'Deep Sapphire Titanium — 24g', 24, '#13274f', '#f8fafc', 0.92, 0.22, 1250.00, 'لون أزرق ملكي مع نقش بلاتيني فضي وتقنية NFC', 'Royal sapphire finish with platinum silver laser engraving'],
            ['AUR-BG-07', 'العنابي البرغندي الفاخر', 'Bordeaux Crimson Metal', 'سبائك معدنية مطلية بالبرغندي — 25 جم', 'Anodized Bordeaux Alloy — 25g', 25, '#4a1525', '#f3d078', 0.90, 0.24, 1180.00, 'تصميم حصري للنخبة مع علبة تقديم مخملية', 'Exclusive crimson metallic chassis with velvet presentation box'],
            ['AUR-BR-08', 'البرونز العتيق المصقول', 'Antique Venetian Bronze', 'برونز صلب مصقول يدوياً — 27 جم', 'Hand-Brushed Solid Bronze — 27g', 27, '#5c4033', '#fde68a', 0.89, 0.26, 1100.00, 'ملمس معدني دافئ وطابع كلاسيكي فريد', 'Warm artisanal bronze texture with classic gold engraving']
        ];
        foreach ($editions as $ed) {
            $insE->execute($ed);
        }
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM custom_cards")->fetchColumn() === 0) {
        $insC = $pdo->prepare("INSERT INTO custom_cards (user_id, order_ref, holder_name, organization_name, card_title, material_preset, card_color, foil_color, chip_finish, quantity, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insC->execute([$demoUserId, 'AUR-9101', 'FAISAL AL-MAKTOUM', 'AURELIA PRIVATE WEALTH', 'SOVEREIGN 24K MEMBER', 'Sovereign 24K Pure Gold', '#c59b27', '#0e1015', 'silver', 2, 3700.00, 'engraving']);
        $insC->execute([$demoUserId, 'AUR-9102', 'FAISAL AL-MAKTOUM', 'AL-MAKTOUM HOLDINGS', 'CHAIRMAN • NFC', 'Obsidian Brushed Titanium', '#14171f', '#e2b857', 'gold', 1, 950.00, 'dispatched']);
    }

    $defaults = ['site_name' => 'AURELIA VAULT — 3D Bespoke Metal Card & Identity Atelier'];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}
