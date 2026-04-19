<?php
require_once __DIR__.'/../includes/config.php';
header('Content-Type: application/json');

$pdo    = getDB();
$action = $_POST['action'] ?? '';
$pid    = (int)($_POST['product_id'] ?? 0);
$qty    = max(1, (int)($_POST['quantity'] ?? 1));

if ($action === 'add') {
    if (!$pid) { echo json_encode(['success'=>false,'message'=>'Invalid product.']); exit; }
    $s = $pdo->prepare("SELECT id, stock FROM products WHERE id=? AND is_active=1");
    $s->execute([$pid]); $pr = $s->fetch();
    if (!$pr)             { echo json_encode(['success'=>false,'message'=>'Product not found.']); exit; }
    if ($pr['stock'] <= 0){ echo json_encode(['success'=>false,'message'=>'Out of stock.']); exit; }

    if (isLoggedIn()) {
        $pdo->prepare("INSERT INTO cart (user_id,product_id,quantity) VALUES(?,?,?) ON DUPLICATE KEY UPDATE quantity=quantity+?")
            ->execute([$_SESSION['user_id'], $pid, $qty, $qty]);
    } else {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + $qty;
    }
    echo json_encode(['success'=>true,'message'=>'Added to cart!','cart_count'=>getCartCount()]);
    exit;
}

if ($action === 'remove') {
    if (isLoggedIn()) {
        $pdo->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?")->execute([$_SESSION['user_id'], $pid]);
    } else {
        unset($_SESSION['cart'][$pid]);
    }
    echo json_encode(['success'=>true,'cart_count'=>getCartCount()]);
    exit;
}

if ($action === 'update') {
    $qty_raw = (int)($_POST['quantity'] ?? 1);
    if ($qty_raw <= 0) {
        if (isLoggedIn()) {
            $pdo->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?")->execute([$_SESSION['user_id'], $pid]);
        } else {
            unset($_SESSION['cart'][$pid]);
        }
    } else {
        if (isLoggedIn()) {
            $pdo->prepare("UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?")->execute([$qty_raw, $_SESSION['user_id'], $pid]);
        } elseif (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid] = $qty_raw;
        }
    }
    echo json_encode(['success'=>true,'cart_count'=>getCartCount()]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Unknown action.']);
