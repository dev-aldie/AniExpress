<?php
// footer.php — AniExpress
?>
<footer style="background:var(--gd);padding:48px 5% 28px;margin-top:auto">
  <div class="row g-4 mb-4">
    <div class="col-lg-4">
      <div class="d-flex align-items-center gap-2 mb-3">
        <img src="<?= SITE_URL ?>/assets/logo.png" alt="<?= SITE_NAME ?>" style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.25)"/>
        <span style="font-family:var(--serif);font-size:1.05rem;font-weight:700;color:#fff"><?= SITE_NAME ?></span>
      </div>
      <p style="font-size:12px;color:rgba(255,255,255,.4);line-height:1.85;max-width:220px">Connecting local farmers directly with buyers. Fresh, honest, and local — always.</p>
    </div>
    <?php
    $cols = [
      'Shop'    => [['Shop All','/index.php'],['Vegetables','/index.php?category=vegetables'],['Fruits','/index.php?category=fruits'],['Herbs','/index.php?category=herbs']],
      'Explore' => [['Our Farmers','/pages/farmers.php'],['About Us','/pages/about.php'],['How It Works','#']],
      'Account' => [['Login','/pages/login.php'],['Register','/pages/register.php'],['My Orders','/pages/orders.php'],['Cart','/pages/cart.php']],
    ];
    foreach($cols as $title=>$links): ?>
    <div class="col-6 col-lg-2">
      <div style="font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:14px"><?= $title ?></div>
      <?php foreach($links as [$l,$h]): ?>
      <a href="<?= SITE_URL.$h ?>" style="display:block;font-size:13px;color:rgba(255,255,255,.5);margin-bottom:9px;transition:color .18s"
         onmouseover="this.style.color='var(--amb2)'" onmouseout="this.style.color='rgba(255,255,255,.5)'"><?= $l ?></a>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="d-flex justify-content-between flex-wrap gap-2" style="border-top:1px solid rgba(255,255,255,.08);padding-top:20px">
    <div style="font-size:12px;color:rgba(255,255,255,.25)">© <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</div>
    <div style="font-size:12px;color:rgba(255,255,255,.25)">Built for local farmers 🌾</div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
