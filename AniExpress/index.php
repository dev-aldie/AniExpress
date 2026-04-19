<?php
require_once __DIR__.'/includes/config.php';
$pageTitle = 'Fresh Local Produce';
$pdo = getDB();

$selectedCat    = $_GET['cat'] ?? 'all';
$selectedFarmer = (int)($_GET['farmer'] ?? 0);
$search         = trim($_GET['q'] ?? '');

$cats    = $pdo->query("SELECT * FROM categories WHERE is_active=1 ORDER BY id")->fetchAll();
$farmers = $pdo->query("SELECT fp.*, u.full_name FROM farmer_profiles fp JOIN users u ON fp.user_id=u.id WHERE fp.is_verified=1 ORDER BY fp.id")->fetchAll();

$sql = "SELECT p.*, fp.id AS fp_id, fp.municipality, fp.farm_name, fp.initials, fp.avatar_color,
               c.slug AS cat_slug, c.name AS cat_name
        FROM products p
        JOIN farmer_profiles fp ON p.farmer_id = fp.id
        JOIN users u ON fp.user_id = u.id
        JOIN categories c ON p.category_id = c.id
        WHERE p.is_active=1 AND u.is_active=1";
$params = [];
if ($selectedCat && $selectedCat !== 'all') { $sql .= " AND c.slug=?"; $params[] = $selectedCat; }
if ($selectedFarmer) { $sql .= " AND p.farmer_id=?"; $params[] = $selectedFarmer; }
if ($search) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR fp.farm_name LIKE ?)";
    $params = array_merge($params, ["%$search%","%$search%","%$search%"]);
}
$sql .= " ORDER BY p.id DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $products = $stmt->fetchAll();

include __DIR__.'/includes/header.php';
?>
<style>
.hero{background:linear-gradient(135deg,#1C3A2B 0%,#2D6A4F 55%,#1a4d36 100%);padding:64px 5% 56px;}
.hero-side{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:var(--rl);padding:22px;}
.prod-img-wrap{height:180px;overflow:hidden;position:relative;background:#f0f4f0;display:flex;align-items:center;justify-content:center;}
.prod-img-wrap img{width:100%;height:100%;object-fit:cover;}
.prod-img-placeholder{display:flex;flex-direction:column;align-items:center;justify-content:center;width:100%;height:100%;}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.35}}
</style>

<!-- HERO -->
<section class="hero">
  <div class="row g-4 align-items-center">
    <div class="col-lg-7">
      <span class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-3 rounded-pill" style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.8);font-size:11px;font-weight:600;border:1px solid rgba(255,255,255,.18);letter-spacing:.05em;text-transform:uppercase">
        🌿 Farm-direct marketplace
      </span>
      <h1 class="font-serif fw-bold text-white mb-3" style="font-size:clamp(26px,3.5vw,46px);line-height:1.15">
        Fresh from the<br><span style="color:var(--amb2)">farm,</span> straight<br>to your table
      </h1>
      <p class="mb-4" style="color:rgba(255,255,255,.65);font-size:15px;line-height:1.75;max-width:460px">
        Buy directly from verified local farmers. Transparent pricing, seasonal produce, free delivery.
      </p>
      <div class="d-flex gap-3 flex-wrap mb-4">
        <a href="#products" class="btn-gold">Shop Now</a>
        <a href="<?= SITE_URL ?>/pages/farmers.php" class="btn-ghost-nav">Meet the Farmers</a>
      </div>
      <div class="d-flex gap-4">
        <?php
        $fc = $pdo->query("SELECT COUNT(*) FROM farmer_profiles WHERE is_verified=1")->fetchColumn();
        $pc = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
        foreach([[$fc,'Verified Farmers'],[$pc,'Products Listed'],['100%','Farm-direct']] as [$n,$l]):
        ?>
        <div>
          <div class="font-serif fw-bold text-white" style="font-size:26px"><?= $n ?></div>
          <div style="font-size:11px;color:rgba(255,255,255,.45);font-weight:500"><?= $l ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="col-lg-5 d-none d-lg-block">
      <div class="hero-side">
        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.4);margin-bottom:14px">Active Farmer Locations</div>
        <?php if (empty($farmers)): ?>
        <div style="color:rgba(255,255,255,.45);font-size:13px;text-align:center;padding:20px">No verified farmers yet</div>
        <?php else: foreach ($farmers as $f): ?>
        <div class="d-flex align-items-center gap-3 mb-2 p-2 rounded-3" style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.06)">
          <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:36px;height:36px;background:<?= sanitize($f['avatar_color']) ?>;font-size:12px;font-weight:700;color:#fff"><?= sanitize($f['initials']) ?></div>
          <div class="flex-grow-1 overflow-hidden">
            <div class="text-white fw-semibold text-truncate" style="font-size:13px"><?= sanitize($f['farm_name'] ?: $f['full_name']) ?></div>
            <div style="color:rgba(255,255,255,.4);font-size:11px">📍 <?= sanitize($f['municipality']) ?></div>
          </div>
          <div style="width:7px;height:7px;background:var(--gl);border-radius:50%;animation:blink 2s infinite"></div>
        </div>
        <?php endforeach; endif; ?>
        <a href="<?= SITE_URL ?>/pages/farmers.php" class="d-block text-center mt-3" style="font-size:12px;font-weight:600;color:var(--amb2)">View all farmers →</a>
      </div>
    </div>
  </div>
</section>

<!-- SEARCH -->
<div class="bg-white py-3 border-bottom px-4">
  <form method="GET" class="d-flex gap-2" style="max-width:520px">
    <input type="hidden" name="cat" value="<?= sanitize($selectedCat) ?>"/>
    <?php if ($selectedFarmer): ?><input type="hidden" name="farmer" value="<?= $selectedFarmer ?>"><?php endif; ?>
    <input type="text" name="q" value="<?= sanitize($search) ?>" placeholder="Search produce, farm name..."
      class="form-control rounded-pill border" style="border-color:var(--bdr)!important;font-family:var(--font);font-size:13px;"
      onfocus="this.style.borderColor='var(--gl)'" onblur="this.style.borderColor='var(--bdr)'"/>
    <button type="submit" class="btn-green flex-shrink-0">Search</button>
    <?php if ($search || $selectedFarmer || $selectedCat !== 'all'): ?>
    <a href="<?= SITE_URL ?>/index.php" class="d-flex align-items-center px-3 rounded-pill border text-muted" style="font-size:13px;border-color:var(--bdr)">✕</a>
    <?php endif; ?>
  </form>
</div>

<!-- CATEGORIES -->
<section class="section pb-2" style="background:var(--bg)">
  <div class="d-flex align-items-baseline justify-content-between mb-3">
    <div class="sec-title">Browse Category</div>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= SITE_URL ?>/index.php<?= $selectedFarmer ? '?farmer='.$selectedFarmer : '' ?>" class="cat-pill <?= $selectedCat==='all' ? 'on' : '' ?>">🛒 All</a>
    <?php foreach ($cats as $c): ?>
    <a href="<?= SITE_URL ?>/index.php?cat=<?= $c['slug'] ?><?= $selectedFarmer ? '&farmer='.$selectedFarmer : '' ?>" class="cat-pill <?= $selectedCat===$c['slug'] ? 'on' : '' ?>"><?= $c['icon'] ?> <?= sanitize($c['name']) ?></a>
    <?php endforeach; ?>
  </div>
</section>

<!-- PRODUCTS -->
<section class="section" id="products" style="background:var(--bg)">
  <div class="d-flex align-items-baseline justify-content-between mb-3">
    <div class="sec-title">Today's Harvest <?php if ($search): ?><span class="fs-6 fw-normal text-muted"> — "<?= sanitize($search) ?>"</span><?php endif; ?></div>
  </div>

  <?php if (!empty($farmers)): ?>
  <div class="d-flex flex-wrap gap-2 mb-4">
    <a href="<?= SITE_URL ?>/index.php?cat=<?= sanitize($selectedCat) ?>" class="fchip <?= !$selectedFarmer ? 'on' : '' ?>">All Farms</a>
    <?php foreach ($farmers as $f): ?>
    <a href="<?= SITE_URL ?>/index.php?cat=<?= sanitize($selectedCat) ?>&farmer=<?= $f['id'] ?>" class="fchip <?= $selectedFarmer == $f['id'] ? 'on' : '' ?>"><?= sanitize($f['farm_name'] ?: $f['full_name']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="text-muted mb-3" style="font-size:12px">
    Showing <strong><?= count($products) ?></strong> product<?= count($products) !== 1 ? 's' : '' ?>
  </div>

  <?php if (empty($products)): ?>
  <div class="text-center py-5 ani-card">
    <div style="font-size:52px;margin-bottom:14px">🌾</div>
    <div class="fw-bold mb-2" style="font-size:17px;color:var(--gd)">No products found</div>
    <div class="text-muted mb-4" style="font-size:13px">Try a different filter or search term</div>
    <a href="<?= SITE_URL ?>/index.php" class="btn-green">Browse All Products</a>
  </div>
  <?php else: ?>
  <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
    <?php foreach ($products as $p):
      $finalPrice = ($p['badge'] === 'sale' && $p['sale_percent'] > 0)
                    ? round($p['price'] * (1 - $p['sale_percent'] / 100), 2)
                    : $p['price'];
    ?>
    <div class="col">
      <div class="prod-card h-100" style="cursor:pointer" onclick="location.href='<?= SITE_URL ?>/pages/product.php?id=<?= $p['id'] ?>'">
        <div class="prod-img-wrap">
          <?php if (!empty($p['image'])): ?>
            <img src="<?= SITE_URL ?>/uploads/products/<?= sanitize($p['image']) ?>" alt="<?= sanitize($p['name']) ?>"/>
          <?php else: ?>
            <div class="prod-img-placeholder"><svg width="40" height="40" fill="none" stroke="#ccc" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg><div style="font-size:11px;color:#bbb;margin-top:6px">No image</div></div>
          <?php endif; ?>
          <?php if ($p['badge']): ?>
          <span class="badge-ani badge-<?= sanitize($p['badge']) ?>" style="position:absolute;top:8px;left:8px">
            <?= $p['badge']==='organic' ? '🌿 Organic' : ($p['badge']==='sale' ? '🔖 -'.$p['sale_percent'].'%' : '✨ New') ?>
          </span>
          <?php endif; ?>
          <?php if ($p['stock'] <= 0): ?>
          <div style="position:absolute;inset:0;background:rgba(255,255,255,.75);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--err)">OUT OF STOCK</div>
          <?php endif; ?>
        </div>
        <div class="p-3">
          <div style="font-size:10px;color:var(--gm);font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px"><?= sanitize($p['farm_name'] ?: 'Farm') ?></div>
          <div class="fw-bold mb-1" style="font-size:14px;color:var(--gd);line-height:1.3"><?= sanitize($p['name']) ?></div>
          <div class="text-muted mb-2" style="font-size:11px">📍 <?= sanitize($p['municipality']) ?></div>
          <div class="d-flex align-items-center gap-1 mb-2">
            <span style="color:var(--amb);font-size:11px"><?= str_repeat('★',(int)round($p['rating'])).str_repeat('☆',5-(int)round($p['rating'])) ?></span>
            <span class="text-muted" style="font-size:10px"><?= number_format($p['rating'],1) ?> (<?= $p['review_count'] ?>)</span>
          </div>
          <?php if ($p['stock'] > 0 && $p['stock'] <= 5): ?>
          <div style="font-size:10px;color:var(--err);font-weight:600;margin-bottom:6px">⚠ Only <?= $p['stock'] ?> left!</div>
          <?php endif; ?>
          <div class="d-flex align-items-center justify-content-between mt-2">
            <div>
              <span class="fw-bold" style="font-size:18px;color:var(--gd)"><?= formatPrice($finalPrice) ?></span>
              <?php if ($p['badge'] === 'sale'): ?><span class="text-muted" style="font-size:11px;text-decoration:line-through;margin-left:4px"><?= formatPrice($p['price']) ?></span><?php endif; ?>
              <div class="text-muted" style="font-size:10px">/ <?= sanitize($p['unit']) ?></div>
            </div>
            <?php if ($p['stock'] > 0): ?>
            <button onclick="addToCart(<?= $p['id'] ?>,'<?= sanitize($p['name']) ?>')"
              class="d-flex align-items-center justify-content-center rounded-circle border-0 fw-bold"
              style="background:var(--gd);color:#fff;width:34px;height:34px;font-size:20px;cursor:pointer;transition:all .15s;box-shadow:0 3px 12px rgba(28,58,43,.2)"
              onmouseover="this.style.transform='scale(1.12)'" onmouseout="this.style.transform='scale(1)'">+</button>
            <?php else: ?>
            <button disabled class="d-flex align-items-center justify-content-center rounded-circle border-0" style="background:#ddd;color:#aaa;width:34px;height:34px;font-size:20px;cursor:not-allowed">+</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<!-- HOW IT WORKS -->
<section class="section bg-white">
  <div class="text-center mb-4">
    <div class="sec-title">How It Works</div>
    <p class="text-muted" style="font-size:13px">From farm to your doorstep in 4 easy steps</p>
  </div>
  <div class="row g-4">
    <?php foreach([['🛒','Browse & Choose','Pick fresh produce from your favourite local farm.'],['📦','Place Order','Checkout securely and choose your delivery schedule.'],['🌱','Farm Fresh Prep','Your order is harvested and packed the morning of delivery.'],['🚚','Home Delivery','Receive farm-fresh produce straight to your door.']] as $i=>[$ic,$t,$d]): ?>
    <div class="col-6 col-md-3 text-center">
      <div class="d-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" style="width:56px;height:56px;background:linear-gradient(135deg,var(--gd),var(--gm));font-size:20px;box-shadow:0 4px 16px rgba(28,58,43,.2)"><?= $ic ?></div>
      <div style="font-size:10px;font-weight:700;color:var(--gl);letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px">Step <?= $i+1 ?></div>
      <div class="fw-bold mb-1" style="font-size:13px;color:var(--gd)"><?= $t ?></div>
      <div class="text-muted" style="font-size:12px;line-height:1.7"><?= $d ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- PROMO BANNER -->
<div class="mx-4 mx-md-5 mb-5 rounded-4 p-4 p-md-5 d-flex align-items-center justify-content-between flex-wrap gap-4" style="background:linear-gradient(135deg,#1C3A2B,#2D6A4F);box-shadow:var(--sh2)">
  <div>
    <div class="d-inline-block px-3 py-1 mb-3 rounded-pill" style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.7);font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;border:1px solid rgba(255,255,255,.14)">First order offer</div>
    <h2 class="font-serif text-white mb-2" style="font-size:22px">Get 20% Off Your First Order</h2>
    <p class="mb-3" style="color:rgba(255,255,255,.55);font-size:13px">Register now and shop direct from local farmers at a welcome discount.</p>
    <div class="d-inline-block px-3 py-1 rounded-2 fw-bold text-white" style="background:rgba(255,255,255,.1);border:1.5px dashed rgba(255,255,255,.3);font-size:13px;letter-spacing:3px">FARMLINK20</div>
  </div>
  <a href="<?= SITE_URL ?>/pages/register.php" class="btn-gold" style="white-space:nowrap;font-size:14px">Claim Offer →</a>
</div>

<script>
function addToCart(pid,name){
  fetch('<?= SITE_URL ?>/pages/cart_action.php',{
    method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:'action=add&product_id='+pid+'&quantity=1'
  }).then(r=>r.json()).then(d=>{
    if(d.success){showToast(name+' added to cart!');document.querySelectorAll('.cart-count').forEach(e=>e.textContent=d.cart_count);}
    else showToast(d.message||'Please log in to add items.',true);
  }).catch(()=>showToast('Please log in first.',true));
}
</script>

<?php include __DIR__.'/includes/footer.php'; ?>
