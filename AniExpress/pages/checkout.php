<?php
require_once __DIR__.'/../includes/config.php';
requireLogin('checkout');
$pageTitle = 'Checkout';
$pdo = getDB();

$s = $pdo->prepare("SELECT c.quantity,p.*,fp.farm_name,fp.id AS fp_id FROM cart c JOIN products p ON c.product_id=p.id JOIN farmer_profiles fp ON p.farmer_id=fp.id WHERE c.user_id=?");
$s->execute([$_SESSION['user_id']]); $cart = $s->fetchAll();
if (empty($cart)) { flash('Your cart is empty.','error'); redirect(SITE_URL.'/index.php'); }
$subtotal = array_sum(array_map(fn($i)=>$i['price']*$i['quantity'],$cart));

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['place_order'])) {
    $addr=$_POST['delivery_address']??''; $phone=$_POST['contact_number']??'';
    $payment=$_POST['payment_method']??'cod'; $notes=$_POST['notes']??'';
    $promo=strtoupper(trim($_POST['promo_code']??'')); $disc=0;
    if($promo){$ps=$pdo->prepare("SELECT * FROM promo_codes WHERE code=? AND is_active=1 AND (expires_at IS NULL OR expires_at>=CURDATE()) AND used_count<max_uses");$ps->execute([$promo]);$pc=$ps->fetch();if($pc)$disc=round($subtotal*$pc['discount_percent']/100,2);else{flash('Invalid or expired promo code.','error');redirect(SITE_URL.'/pages/checkout.php');}}
    $total=max(0,$subtotal-$disc);
    if(!$addr||!$phone){flash('Please fill in all required fields.','error');redirect(SITE_URL.'/pages/checkout.php');}
    try{
        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO orders (user_id,total_amount,delivery_address,contact_number,payment_method,notes,promo_code,discount_amount) VALUES(?,?,?,?,?,?,?,?)")->execute([$_SESSION['user_id'],$total,$addr,$phone,$payment,$notes,$promo,$disc]);
        $oid=(int)$pdo->lastInsertId();
        foreach($cart as $item){$pdo->prepare("INSERT INTO order_items (order_id,product_id,farmer_id,quantity,unit_price) VALUES(?,?,?,?,?)")->execute([$oid,$item['id'],$item['fp_id'],$item['quantity'],$item['price']]);$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?")->execute([$item['quantity'],$item['id'],$item['quantity']]);$pdo->prepare("INSERT INTO farmer_earnings (farmer_id,order_id,amount) VALUES(?,?,?)")->execute([$item['fp_id'],$oid,$item['price']*$item['quantity']]);}
        if($promo)$pdo->prepare("UPDATE promo_codes SET used_count=used_count+1 WHERE code=?")->execute([$promo]);
        $pdo->prepare("DELETE FROM cart WHERE user_id=?")->execute([$_SESSION['user_id']]);
        $pdo->commit(); flash("Order #$oid placed! We'll confirm shortly. 🌿",'success'); redirect(SITE_URL.'/pages/orders.php');
    }catch(Exception $e){$pdo->rollBack();flash('Order failed. Please try again.','error');}
}
$u=$pdo->prepare("SELECT * FROM users WHERE id=?"); $u->execute([$_SESSION['user_id']]); $user=$u->fetch();
include __DIR__.'/../includes/header.php';
?>
<section class="section">
  <div class="sec-title mb-4">Checkout</div>
  <form method="POST">
    <div class="row g-4 align-items-start">
      <div class="col-lg-8">
        <div class="ani-card p-4">
          <div class="font-serif fw-bold mb-4" style="font-size:16px;color:var(--gd)">Delivery Details</div>
          <div class="row g-3">
            <div class="col-md-6"><div class="fg mb-0"><label>Full Name</label><input type="text" value="<?= sanitize($user['full_name']) ?>" readonly style="background:var(--bg)"/></div></div>
            <div class="col-md-6"><div class="fg mb-0"><label>Contact Number *</label><input type="text" name="contact_number" value="<?= sanitize($user['phone']??'') ?>" placeholder="09XXXXXXXXX" required/></div></div>
            <div class="col-12"><div class="fg mb-0"><label>Delivery Address *</label><textarea name="delivery_address" rows="3" placeholder="House No., Street, Barangay, Municipality, Province" required><?= sanitize($user['address']??'') ?></textarea></div></div>
            <div class="col-md-6"><div class="fg mb-0"><label>Payment Method</label><select name="payment_method"><option value="cod">Cash on Delivery</option><option value="gcash">GCash</option><option value="bank">Bank Transfer</option></select></div></div>
            <div class="col-md-6"><div class="fg mb-0"><label>Promo Code</label><input type="text" name="promo_code" placeholder="e.g. FARMLINK20" style="text-transform:uppercase"/></div></div>
            <div class="col-12"><div class="fg mb-0"><label>Notes (optional)</label><textarea name="notes" rows="2" placeholder="Special instructions..."></textarea></div></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="ani-card p-4 mb-3">
          <div class="font-serif fw-bold mb-3" style="font-size:15px;color:var(--gd)">Order Summary</div>
          <?php foreach($cart as $item): ?>
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0" style="width:40px;height:40px;background:<?= sanitize($item['bg_color'] ?? '#e8f5e9') ?>;font-size:20px"><?= $item['emoji'] ?? '🌿' ?></div>
            <div class="flex-grow-1"><div class="fw-semibold" style="font-size:13px;color:var(--gd)"><?= sanitize($item['name']) ?></div><div class="text-muted" style="font-size:11px">×<?= $item['quantity'] ?> · <?= sanitize($item['unit']) ?></div></div>
            <div class="fw-bold" style="font-size:13px;color:var(--gd)"><?= formatPrice($item['price']*$item['quantity']) ?></div>
          </div>
          <?php endforeach; ?>
          <div class="border-top pt-3 mt-2">
            <div class="d-flex justify-content-between text-muted mb-2" style="font-size:13px"><span>Subtotal</span><span class="fw-semibold text-dark"><?= formatPrice($subtotal) ?></span></div>
            <div class="d-flex justify-content-between text-muted mb-2" style="font-size:13px"><span>Delivery</span><span class="fw-semibold" style="color:var(--gl)">FREE</span></div>
            <div class="d-flex justify-content-between fw-bold border-top pt-3 mt-2" style="font-size:16px;color:var(--gd)"><span>Total</span><span><?= formatPrice($subtotal) ?></span></div>
          </div>
        </div>
        <button type="submit" name="place_order" class="btn-gold w-100 justify-content-center py-3 rounded-3" style="font-size:14px">Place Order →</button>
        <div class="text-center text-muted mt-2" style="font-size:11px">🔒 Secure · Free delivery</div>
      </div>
    </div>
  </form>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
