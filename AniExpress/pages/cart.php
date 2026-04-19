<?php
require_once __DIR__.'/../includes/config.php';
$pageTitle = 'Your Cart';
$pdo = getDB();

$cartItems = [];
if (isLoggedIn()) {
    $s = $pdo->prepare("SELECT c.quantity, p.*, fp.farm_name, fp.municipality FROM cart c JOIN products p ON c.product_id=p.id JOIN farmer_profiles fp ON p.farmer_id=fp.id WHERE c.user_id=?");
    $s->execute([$_SESSION['user_id']]); $cartItems = $s->fetchAll();
} else {
    if (!empty($_SESSION['cart'])) {
        $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
        if ($ids) {
            $rows = $pdo->query("SELECT p.*, fp.farm_name, fp.municipality FROM products p JOIN farmer_profiles fp ON p.farmer_id=fp.id WHERE p.id IN ($ids) AND p.is_active=1")->fetchAll();
            foreach ($rows as $r) { $r['quantity'] = $_SESSION['cart'][$r['id']] ?? 1; $cartItems[] = $r; }
        }
    }
}
$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cartItems));

include __DIR__.'/../includes/header.php';
?>
<div class="py-4 px-3" style="max-width:960px;margin:0 auto">
  <h1 class="font-serif mb-1" style="font-size:26px;color:var(--gd)">Your Cart</h1>
  <p class="text-muted mb-4" style="font-size:13px"><?= getCartCount() ?> item<?= getCartCount()!==1?'s':'' ?></p>

  <?php if(empty($cartItems)): ?>
  <div class="ani-card text-center py-5">
    <div style="font-size:56px;margin-bottom:14px">🛒</div>
    <div class="fw-bold mb-2" style="font-size:17px;color:var(--gd)">Your cart is empty</div>
    <div class="text-muted mb-4" style="font-size:13px">Explore fresh produce from our local farmers</div>
    <a href="<?= SITE_URL ?>/index.php" class="btn-green">Shop Now</a>
  </div>
  <?php else: ?>
  <div class="row g-3 align-items-start">
    <div class="col-lg-8">
      <div class="ani-card overflow-hidden">
        <?php foreach($cartItems as $item): ?>
        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
          <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:52px;height:52px;background:<?= sanitize($item['bg_color'] ?? '#e8f5e9') ?>;font-size:26px"><?= $item['emoji'] ?? '🌿' ?></div>
          <div class="flex-grow-1 min-w-0">
            <div class="fw-bold" style="font-size:14px;color:var(--gd)"><?= sanitize($item['name']) ?></div>
            <div class="text-muted" style="font-size:11px"><?= formatPrice($item['price']) ?> / <?= sanitize($item['unit']) ?> · <?= sanitize($item['farm_name']) ?></div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <button onclick="updateCart(<?= $item['id'] ?>,<?= $item['quantity']-1 ?>)" class="d-grid place-items-center rounded-circle border fw-bold" style="width:28px;height:28px;background:var(--bg);color:var(--gd);font-size:15px;cursor:pointer">−</button>
            <span class="fw-bold text-center" style="font-size:14px;min-width:22px"><?= $item['quantity'] ?></span>
            <button onclick="updateCart(<?= $item['id'] ?>,<?= $item['quantity']+1 ?>)" class="d-grid place-items-center rounded-circle border fw-bold" style="width:28px;height:28px;background:var(--bg);color:var(--gd);font-size:15px;cursor:pointer">+</button>
          </div>
          <div class="fw-bold text-end" style="font-size:14px;color:var(--gd);min-width:70px"><?= formatPrice($item['price']*$item['quantity']) ?></div>
          <button onclick="removeCart(<?= $item['id'] ?>)" class="btn-close btn-sm opacity-25" title="Remove"></button>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="ani-card p-4">
        <div class="font-serif fw-bold mb-3" style="font-size:16px;color:var(--gd)">Order Summary</div>
        <div class="d-flex justify-content-between text-muted mb-2" style="font-size:13px"><span>Subtotal</span><span class="fw-semibold text-dark"><?= formatPrice($subtotal) ?></span></div>
        <div class="d-flex justify-content-between text-muted mb-2" style="font-size:13px"><span>Delivery</span><span class="fw-semibold" style="color:var(--gl)">FREE</span></div>
        <div class="d-flex justify-content-between fw-bold border-top pt-3 mt-3" style="font-size:16px;color:var(--gd)">
          <span>Total</span><span><?= formatPrice($subtotal) ?></span>
        </div>
        <?php if(!isLoggedIn()): ?>
        <a href="login.php?redirect=checkout" class="btn-green d-block text-center py-3 mt-3 rounded-3">Login to Checkout →</a>
        <?php else: ?>
        <a href="checkout.php" class="btn-gold d-block text-center py-3 mt-3 rounded-3">Proceed to Checkout →</a>
        <?php endif; ?>
        <a href="<?= SITE_URL ?>/index.php" class="d-block text-center mt-3 text-muted" style="font-size:12px">← Continue Shopping</a>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
function updateCart(id,qty){fetch('cart_action.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'action=update&product_id='+id+'&quantity='+qty}).then(()=>location.reload());}
function removeCart(id){fetch('cart_action.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'action=remove&product_id='+id}).then(()=>location.reload());}
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
