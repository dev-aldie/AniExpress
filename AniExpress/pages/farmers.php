<?php
require_once __DIR__.'/../includes/config.php';
$pageTitle = 'Our Farmers';
$pdo = getDB();
$fid = (int)($_GET['id'] ?? 0);
$viewFarmer = null;
if ($fid) {
    $s=$pdo->prepare("SELECT fp.*, u.full_name, u.email, u.phone, u.avatar, u.avatar_color AS user_avatar_color FROM farmer_profiles fp JOIN users u ON fp.user_id=u.id WHERE fp.id=?");
    $s->execute([$fid]); $viewFarmer=$s->fetch();
}
$farmers = $pdo->query("SELECT fp.*, u.full_name, u.avatar, u.avatar_color AS user_avatar_color, (SELECT COUNT(*) FROM products WHERE farmer_id=fp.id AND is_active=1) AS prod_count FROM farmer_profiles fp JOIN users u ON fp.user_id=u.id WHERE fp.is_verified=1 AND u.is_active=1 ORDER BY fp.id")->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div style="background:linear-gradient(135deg,#1C3A2B,#2D6A4F);padding:48px 5% 40px">
  <?php if($viewFarmer): ?>
  <a href="farmers.php" style="color:rgba(255,255,255,.55);font-size:12px;font-weight:600" class="d-inline-flex align-items-center gap-1 mb-3"><i class="bi bi-arrow-left"></i> All Farmers</a>
  <div class="d-flex align-items-center gap-3">
    <?php if(!empty($viewFarmer['avatar'])): ?>
      <img src="<?= SITE_URL ?>/uploads/avatars/<?= sanitize($viewFarmer['avatar']) ?>" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.2)"/>
    <?php else: ?>
      <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:72px;height:72px;background:<?= sanitize($viewFarmer['avatar_color']) ?>;font-size:22px;font-weight:700;color:#fff;border:3px solid rgba(255,255,255,.2)"><?= sanitize($viewFarmer['initials']) ?></div>
    <?php endif; ?>
    <div>
      <h1 class="font-serif text-white mb-1" style="font-size:26px"><?= sanitize($viewFarmer['farm_name'] ?: $viewFarmer['full_name']) ?></h1>
      <div style="color:rgba(255,255,255,.55);font-size:13px">📍 <?= sanitize($viewFarmer['municipality']) ?> &nbsp;·&nbsp; <?= sanitize($viewFarmer['specialty']) ?></div>
    </div>
  </div>
  <?php else: ?>
  <h1 class="font-serif text-white mb-2" style="font-size:34px">Our Farmers</h1>
  <p style="color:rgba(255,255,255,.55);font-size:14px">Real people, real land, real food.</p>
  <?php endif; ?>
</div>

<div class="section">
  <?php if($viewFarmer):
    $prods=$pdo->prepare("SELECT p.*,c.name AS cat_name FROM products p JOIN categories c ON p.category_id=c.id WHERE p.farmer_id=? AND p.is_active=1 ORDER BY p.id DESC");
    $prods->execute([$viewFarmer['id']]); $prods=$prods->fetchAll();
  ?>
  <div class="ani-card p-4 mb-4">
    <div class="font-serif mb-2" style="font-size:16px;color:var(--gd)">About this Farm</div>
    <p class="text-muted mb-0" style="font-size:13px;line-height:1.85"><?= sanitize($viewFarmer['bio'] ?: 'No bio provided yet.') ?></p>
  </div>
  <div class="d-flex align-items-baseline justify-content-between mb-3"><div class="sec-title">Products</div></div>
  <?php if(empty($prods)): ?>
  <div class="text-center py-5 text-muted">No products listed yet.</div>
  <?php else: ?>
  <div class="row row-cols-2 row-cols-md-3 g-3">
    <?php foreach($prods as $p): ?>
    <div class="col">
      <div class="ani-card overflow-hidden">
        <div style="height:140px;overflow:hidden;background:<?= sanitize($p['bg_color'] ?? '#e8f5e9') ?>;display:flex;align-items:center;justify-content:center">
          <?php if(!empty($p['image'])): ?>
            <img src="<?= SITE_URL ?>/uploads/products/<?= sanitize($p['image']) ?>" alt="<?= sanitize($p['name']) ?>" style="width:100%;height:100%;object-fit:cover">
          <?php else: ?>
            <div class="d-flex flex-column align-items-center gap-2 text-muted">
              <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
              <span style="font-size:11px">No image</span>
            </div>
          <?php endif; ?>
        </div>
        <div class="p-3">
          <div class="fw-bold mb-1" style="font-size:13px;color:var(--gd)"><?= sanitize($p['name']) ?></div>
          <?php $rev=$pdo->prepare("SELECT ROUND(AVG(rating),1) AS avg_r,COUNT(*) AS cnt FROM reviews WHERE product_id=?");$rev->execute([$p['id']]);$rev=$rev->fetch();if($rev['cnt']>0): ?>
          <div class="d-flex align-items-center gap-1 mb-2"><span style="color:#f59e0b;font-size:13px">★</span><span class="fw-bold" style="font-size:12px"><?= $rev['avg_r'] ?></span><span class="text-muted" style="font-size:11px">(<?= $rev['cnt'] ?>)</span></div>
          <?php endif; ?>
          <div class="fw-bold mb-3" style="font-size:16px;color:var(--gd)"><?= formatPrice($p['price']) ?> <span class="text-muted fw-normal" style="font-size:10px">/ <?= sanitize($p['unit']) ?></span></div>
          <?php if($p['stock']>0): ?>
          <button onclick="addToCart(<?= $p['id'] ?>,'<?= sanitize($p['name']) ?>')" class="btn-green w-100 justify-content-center py-2 rounded-3" style="font-size:12px">Add to Cart</button>
          <?php else: ?>
          <div class="text-center py-2 rounded-3" style="font-size:11px;color:var(--err);font-weight:600;background:#fef2f2">Out of Stock</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; endif; ?>
  </div>

  <?php else: ?>
  <div class="row row-cols-1 row-cols-md-2 g-4">
    <?php foreach($farmers as $f): ?>
    <div class="col">
      <div class="ani-card overflow-hidden">
        <div style="height:72px;background:<?= sanitize($f['avatar_color']) ?>;opacity:.8"></div>
        <div class="px-4 pb-4">
          <?php if(!empty($f['avatar'])): ?>
            <img src="<?= SITE_URL ?>/uploads/avatars/<?= sanitize($f['avatar']) ?>" style="width:60px;height:60px;border-radius:50%;object-fit:cover;margin-top:-30px;border:3px solid #fff;box-shadow:var(--sh)"/>
          <?php else: ?>
            <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white" style="width:60px;height:60px;background:<?= sanitize($f['avatar_color']) ?>;margin-top:-30px;border:3px solid #fff;box-shadow:var(--sh);font-size:18px"><?= sanitize($f['initials']) ?></div>
          <?php endif; ?>
          <div class="mt-3">
            <div class="font-serif fw-bold mb-1" style="font-size:17px;color:var(--gd)"><?= sanitize($f['farm_name'] ?: $f['full_name']) ?></div>
            <div class="text-muted mb-3" style="font-size:11px">📍 <?= sanitize($f['municipality']) ?> &nbsp;·&nbsp; <?= $f['prod_count'] ?> products</div>
            <span class="badge-ani badge-org px-3"><?= sanitize($f['specialty']) ?></span>
            <div class="d-flex gap-2 mt-3 pt-3 border-top">
              <a href="farmers.php?id=<?= $f['id'] ?>" class="btn-outline-ani" style="font-size:12px;padding:7px 16px">View Profile</a>
              <a href="<?= SITE_URL ?>/index.php?farmer=<?= $f['id'] ?>" class="btn-green" style="font-size:12px;padding:7px 16px">Shop Products</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<script>
function addToCart(pid,name){
  fetch('cart_action.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'action=add&product_id='+pid+'&quantity=1'})
  .then(r=>r.json()).then(d=>{if(d.success){showToast(name+' added!');document.querySelectorAll('.cart-count').forEach(e=>e.textContent=d.cart_count);}else showToast(d.message,true);});
}
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
