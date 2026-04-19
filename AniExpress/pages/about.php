<?php
require_once __DIR__.'/../includes/config.php';
$pageTitle = 'About';
include __DIR__.'/../includes/header.php';
?>
<div style="background:linear-gradient(135deg,#1C3A2B,#2D6A4F);padding:64px 5% 52px">
  <div style="max-width:600px">
    <h1 class="font-serif fw-bold text-white mb-3" style="font-size:38px">About <?= SITE_NAME ?></h1>
    <p style="color:rgba(255,255,255,.6);font-size:15px;line-height:1.8">A direct marketplace connecting local farmers with buyers. No middlemen. No markups. Just honest, fresh food from real people.</p>
  </div>
</div>

<section class="section" style="max-width:900px;margin:0 auto">
  <div class="row g-4 align-items-start mb-5">
    <div class="col-md-6">
      <div class="text-uppercase fw-bold mb-3" style="font-size:10px;letter-spacing:.1em;color:var(--gl)">Our Mission</div>
      <h2 class="font-serif mb-3" style="font-size:24px;color:var(--gd)">Fresh food, fair prices, direct from the farm</h2>
      <p class="text-muted mb-3" style="font-size:13px;line-height:1.85"><?= SITE_NAME ?> was built to give local farmers a direct channel to sell their produce without relying on wholesale markets that undervalue their work.</p>
      <p class="text-muted" style="font-size:13px;line-height:1.85">Every transaction on our platform is traceable to a named farmer. Buyers know exactly where their food comes from, and farmers get the full value of their harvest.</p>
    </div>
    <div class="col-md-6">
      <div class="rounded-4 p-4" style="background:var(--gp);border:1px solid var(--bdr)">
        <?php foreach([
          ['🌾','For Farmers','Register as a farmer, list your products, and start receiving orders directly from buyers.'],
          ['🛒','For Buyers','Browse fresh produce, order directly, and get it delivered farm-fresh to your door.'],
          ['⚙','For Admins','Verify farmers, manage orders, monitor platform health from a clean dashboard.']
        ] as [$ic,$t,$d]): ?>
        <div class="d-flex gap-3 mb-4">
          <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:38px;height:38px;background:linear-gradient(135deg,var(--gd),var(--gm));font-size:16px"><?= $ic ?></div>
          <div><div class="fw-bold mb-1" style="font-size:13px;color:var(--gd)"><?= $t ?></div><div class="text-muted" style="font-size:12px;line-height:1.7"><?= $d ?></div></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="rounded-4 p-4 p-md-5 d-flex align-items-center justify-content-between flex-wrap gap-4" style="background:linear-gradient(135deg,#1C3A2B,#2D6A4F)">
    <div>
      <h2 class="font-serif text-white mb-2" style="font-size:20px">Ready to get started?</h2>
      <p style="color:rgba(255,255,255,.55);font-size:13px">Register as a buyer or a farmer — it's free.</p>
    </div>
    <div class="d-flex gap-3 flex-wrap">
      <a href="register.php" class="btn-gold">Register as Buyer</a>
      <a href="register.php?role=farmer" class="btn-ghost-nav">Register as Farmer</a>
    </div>
  </div>
</section>

<?php include __DIR__.'/../includes/footer.php'; ?>
