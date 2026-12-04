<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'create') {
    $holder = strtoupper(trim($input['holder_name'] ?? 'EXECUTIVE MEMBER'));
    $org    = strtoupper(trim($input['organization_name'] ?? 'AURELIA PRIVATE'));
    $title  = strtoupper(trim($input['card_title'] ?? 'SOVEREIGN'));
    $preset = trim($input['material_preset'] ?? 'Obsidian Brushed Titanium');
    $cColor = trim($input['card_color'] ?? '#14171f');
    $fColor = trim($input['foil_color'] ?? '#e2b857');
    $chip   = trim($input['chip_finish'] ?? 'gold');
    $qty    = max(1, (int)($input['quantity'] ?? 1));
    $total  = (float)($input['total_price'] ?? 950);

    $ref = 'AUR-' . random_int(9110, 9999);
    $ins = $pdo->prepare("
        INSERT INTO custom_cards (user_id, order_ref, holder_name, organization_name, card_title, material_preset, card_color, foil_color, chip_finish, quantity, total_price, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'in_production')
    ");
    $ins->execute([$userId, $ref, $holder, $org, $title, $preset, $cColor, $fColor, $chip, $qty, $total]);

    echo json_encode(['success' => true, 'order_ref' => $ref]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
