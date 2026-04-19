<?php
require_once __DIR__.'/../includes/config.php';
$pdo = getDB();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: '.SITE_URL.'/index.php'); exit; }

// Get product with farmer info
$stmt = $pdo->prepare("
    SELECT p.*, fp.id AS fp_id, fp.farm_name, fp.municipality, fp.initials, fp.avatar_color,
           fp.bio, u.full_name AS farmer_name,
           c.name AS cat_name, c.slug AS cat_slug, c.icon AS cat_icon
    FROM products p
    JOIN farmer_profiles fp ON p.farmer_id = fp.id
    JOIN users u ON fp.user_id = u.id
    JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND p.is_active = 1 AND u.is_active = 1
");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { header('Location: '.SITE_URL.'/index.php'); exit; }

$finalPrice = ($p['badge'] === 'sale' && $p['sale_percent'] > 0)
    ? round($p['price'] * (1 - $p['sale_percent'] / 100), 2)
    : $p['price'];

// Get all reviews for this product
$reviews = $pdo->prepare("
    SELECT r.*, u.full_name, u.avatar_color AS u_color,
           SUBSTRING_INDEX(u.full_name, ' ', 1) AS first_name
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ?
    ORDER BY r.created_at DESC
");
$reviews->execute([$id]);
$reviews = $reviews->fetchAll();

// Rating breakdown
$breakdown = [5=>0,4=>0,3=>0,2=>0,1=>0];
foreach($reviews as $r) $breakdown[(int)$r['rating']]++;

// Other products from same farmer
$others = $pdo->prepare("
    SELECT p.*, fp.farm_name FROM products p
    JOIN farmer_profiles fp ON p.farmer_id = fp.id
    WHERE p.farmer_id = ? AND p.id != ? AND p.is_active = 1
    LIMIT 4
");
$others->execute([$p['farmer_id'], $id]);
$others = $others->fetchAll();

$pageTitle = sanitize($p['name']);
include __DIR__.'/../includes/header.php';
?>

<style>
.star-bar-wrap { display:flex; align-items:center; gap:10px; margin-bottom:6px; }
.star-bar-track { flex:1; height:7px; background:var(--bdr); border-radius:99px; overflow:hidden; }
.star-bar-fill { height:100%; background:var(--amb); border-radius:99px; transition:width .4s; }
.review-card { background:#fff; border:1px solid var(--bdr); border-radius:var(--rl); padding:18px; }
.reviewer-avatar { width:38px; height:38px; border-radius:50%; display:grid; place-items:center; font-size:12px; font-weight:700; color:#fff; flex-shrink:0; }
.other-card { background:#fff; border:1px solid var(--bdr); border-radius:var(--rl); overflow:hidden; transition:transform .18s, box-shadow .18s; }
.other-card:hover { transform:translateY(-3px); box-shadow:var(--sh2); }
.other-img { height:120px; object-fit:cover; width:100%; background:#f0f4f0; display:flex; align-items:center; justify-content:center; }
.big-img { width:100%; border-radius:var(--rl); overflow:hidden; background:#f0f4f0; display:flex; align-items:center; justify-content:center; min-height:320px; }
.big-img img { width:100%; height:100%; object-fit:cover; max-height:420px; }
</style>

<!-- Breadcrumb -->
<div class="px-4 py-3 border-bottom bg-white" style="font-size:12px; color:var(--mut)">
  <a href="<?= SITE_URL ?>/index.php" class="text-muted">Shop</a>
  <span class="mx-2">›</span>
  <a href="<?= SITE_URL ?>/index.php?cat=<?= $p['cat_slug'] ?>" class="text-muted"><?= $p['cat_icon'] ?> <?= sanitize($p['cat_name']) ?></a>
  <span class="mx-2">›</span>
  <span style="color:var(--gd); font-weight:600"><?= sanitize($p['name']) ?></span>
</div>

<div class="section" style="background:var(--bg); padding-top:32px">
  <div style="max-width:1100px; margin:0 auto">

    <!-- Product Top -->
    <div class="row g-4 mb-5">

      <!-- Image -->
      <div class="col-lg-5">
        <div class="big-img">
          <?php if (!empty($p['image'])): ?>
            <img src="<?= SITE_URL ?>/uploads/products/<?= sanitize($p['image']) ?>" alt="<?= sanitize($p['name']) ?>"/>
          <?php else: ?>
            <div class="text-center p-5">
              <svg width="60" height="60" fill="none" stroke="#ccc" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
              <div style="font-size:12px;color:#bbb;margin-top:8px">No image available</div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Details -->
      <div class="col-lg-7">
        <div class="d-flex flex-wrap gap-2 mb-2">
          <?php if ($p['badge']): ?>
          <span class="badge-ani badge-<?= sanitize($p['badge']) ?>">
            <?= $p['badge']==='organic' ? '🌿 Organic' : ($p['badge']==='sale' ? '🔖 -'.$p['sale_percent'].'% Sale' : '✨ New') ?>
          </span>
          <?php endif; ?>
          <?php if ($p['stock'] <= 0): ?>
          <span class="badge-ani" style="background:#FEE2E2;color:#991B1B">Out of Stock</span>
          <?php elseif ($p['stock'] <= 5): ?>
          <span class="badge-ani" style="background:#FFF3DC;color:#92400E">⚠ Only <?= $p['stock'] ?> left!</span>
          <?php endif; ?>
        </div>

        <h1 class="font-serif fw-bold mb-1" style="font-size:28px;color:var(--gd);line-height:1.2"><?= sanitize($p['name']) ?></h1>

        <div class="d-flex align-items-center gap-2 mb-3">
          <span style="color:var(--amb);font-size:15px"><?= str_repeat('★',(int)round($p['rating'])).str_repeat('☆',5-(int)round($p['rating'])) ?></span>
          <span style="font-size:13px;font-weight:600;color:var(--gd)"><?= number_format($p['rating'],1) ?></span>
          <span class="text-muted" style="font-size:12px">(<?= count($reviews) ?> review<?= count($reviews)!==1?'s':'' ?>)</span>
        </div>

        <div class="mb-3">
          <span class="fw-bold font-serif" style="font-size:32px;color:var(--gd)"><?= formatPrice($finalPrice) ?></span>
          <span class="text-muted" style="font-size:14px"> / <?= sanitize($p['unit']) ?></span>
          <?php if ($p['badge']==='sale'): ?>
          <span class="text-muted ms-2" style="font-size:14px;text-decoration:line-through"><?= formatPrice($p['price']) ?></span>
          <?php endif; ?>
        </div>

        <?php if ($p['description']): ?>
        <p class="text-muted mb-4" style="font-size:14px;line-height:1.8"><?= sanitize($p['description']) ?></p>
        <?php endif; ?>

        <!-- Farmer Info -->
        <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-4" style="background:var(--gp);border:1px solid #c3e6cb">
          <div class="reviewer-avatar" style="background:<?= sanitize($p['avatar_color']) ?>;width:44px;height:44px;font-size:14px"><?= sanitize($p['initials']) ?></div>
          <div class="flex-grow-1">
            <div class="fw-bold" style="font-size:13px;color:var(--gd)"><?= sanitize($p['farm_name'] ?: $p['farmer_name']) ?></div>
            <div class="text-muted" style="font-size:11px">📍 <?= sanitize($p['municipality']) ?></div>
          </div>
          <a href="<?= SITE_URL ?>/pages/farmers.php" class="btn-outline-ani" style="font-size:11px;padding:6px 14px">View Farm</a>
        </div>

        <!-- Stock info -->
        <?php if ($p['stock'] > 0): ?>
        <div class="text-muted mb-4" style="font-size:12px">🏷 <?= $p['stock'] ?> <?= sanitize($p['unit']) ?> available in stock</div>
        <?php endif; ?>

        <!-- Add to Cart -->
        <div class="d-flex gap-3 flex-wrap align-items-center">
          <?php if ($p['stock'] > 0): ?>
          <button onclick="addToCart(<?= $p['id'] ?>,'<?= sanitize($p['name']) ?>')" class="btn-gold" style="font-size:15px;padding:13px 30px">
            🛒 Add to Cart
          </button>
          <a href="<?= SITE_URL ?>/pages/cart.php" class="btn-outline-ani">View Cart</a>
          <?php else: ?>
          <button disabled class="btn-gold" style="opacity:.5;cursor:not-allowed;font-size:15px;padding:13px 30px">Out of Stock</button>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Reviews Section -->
    <div class="row g-4 mb-5">
      <div class="col-12">
        <div class="ani-card p-4">
          <h2 class="font-serif fw-bold mb-4" style="font-size:20px;color:var(--gd)">Customer Reviews</h2>

          <?php if (empty($reviews)): ?>
          <div class="text-center py-5">
            <div style="font-size:48px;margin-bottom:12px">💬</div>
            <div class="fw-bold mb-1" style="color:var(--gd)">No reviews yet</div>
            <div class="text-muted" style="font-size:13px">Be the first to review this product after purchasing!</div>
          </div>

          <?php else: ?>
          <div class="row g-4 mb-4">
            <!-- Overall Rating -->
            <div class="col-md-3 text-center">
              <div class="font-serif fw-bold" style="font-size:56px;color:var(--gd);line-height:1"><?= number_format($p['rating'],1) ?></div>
              <div style="color:var(--amb);font-size:20px;margin:4px 0"><?= str_repeat('★',(int)round($p['rating'])).str_repeat('☆',5-(int)round($p['rating'])) ?></div>
              <div class="text-muted" style="font-size:12px"><?= count($reviews) ?> review<?= count($reviews)!==1?'s':'' ?></div>
            </div>
            <!-- Breakdown -->
            <div class="col-md-9">
              <?php foreach([5,4,3,2,1] as $star):
                $cnt = $breakdown[$star];
                $pct = count($reviews) > 0 ? round(($cnt/count($reviews))*100) : 0;
              ?>
              <div class="star-bar-wrap">
                <span style="font-size:11px;font-weight:600;color:var(--mut);width:14px;text-align:right"><?= $star ?></span>
                <span style="color:var(--amb);font-size:12px">★</span>
                <div class="star-bar-track">
                  <div class="star-bar-fill" style="width:<?= $pct ?>%"></div>
                </div>
                <span class="text-muted" style="font-size:11px;width:28px"><?= $cnt ?></span>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <hr style="border-color:var(--bdr)">

          <!-- Individual Reviews -->
          <div class="d-flex flex-column gap-3 mt-4">
            <?php foreach($reviews as $rev): ?>
            <div class="review-card">
              <div class="d-flex align-items-start gap-3">
                <div class="reviewer-avatar" style="background:<?= sanitize($rev['u_color'] ?? '#2D6A4F') ?>"><?= strtoupper(substr($rev['full_name'],0,1)) ?></div>
                <div class="flex-grow-1">
                  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
                    <div>
                      <span class="fw-bold" style="font-size:13px;color:var(--gd)"><?= sanitize($rev['first_name']) ?></span>
                      <span class="text-muted ms-2" style="font-size:11px">· Verified Buyer ✓</span>
                    </div>
                    <span class="text-muted" style="font-size:11px"><?= date('M j, Y', strtotime($rev['created_at'])) ?></span>
                  </div>
                  <div style="color:var(--amb);font-size:14px;margin-bottom:6px">
                    <?= str_repeat('★',$rev['rating']).str_repeat('☆',5-$rev['rating']) ?>
                  </div>
                  <?php if ($rev['comment']): ?>
                  <p class="mb-0" style="font-size:13px;color:var(--dark);line-height:1.7"><?= sanitize($rev['comment']) ?></p>
                  <?php else: ?>
                  <p class="mb-0 text-muted fst-italic" style="font-size:12px">No written review.</p>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <?php if(!isLoggedIn()): ?>
          <div class="text-center mt-4 p-3 rounded-3" style="background:var(--gp);border:1px solid #c3e6cb">
            <div style="font-size:13px;color:var(--gd);font-weight:600">Want to leave a review?</div>
            <div class="text-muted mb-2" style="font-size:12px">Purchase and receive this product to share your feedback.</div>
            <a href="<?= SITE_URL ?>/pages/login.php" class="btn-green" style="font-size:12px;padding:8px 20px">Login to Review</a>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- More from this Farmer -->
    <?php if (!empty($others)): ?>
    <div class="mb-5">
      <h2 class="font-serif fw-bold mb-4" style="font-size:20px;color:var(--gd)">More from <?= sanitize($p['farm_name'] ?: $p['farmer_name']) ?></h2>
      <div class="row row-cols-2 row-cols-md-4 g-3">
        <?php foreach($others as $o):
          $oPrice = ($o['badge']==='sale' && $o['sale_percent']>0)
            ? round($o['price']*(1-$o['sale_percent']/100),2) : $o['price'];
        ?>
        <div class="col">
          <a href="<?= SITE_URL ?>/pages/product.php?id=<?= $o['id'] ?>" class="other-card d-block text-decoration-none">
            <div class="other-img">
              <?php if (!empty($o['image'])): ?>
                <img src="<?= SITE_URL ?>/uploads/products/<?= sanitize($o['image']) ?>" alt="<?= sanitize($o['name']) ?>" style="width:100%;height:120px;object-fit:cover"/>
              <?php else: ?>
                <div style="font-size:36px;padding:20px">🌿</div>
              <?php endif; ?>
            </div>
            <div class="p-3">
              <div class="fw-bold mb-1" style="font-size:13px;color:var(--gd);line-height:1.3"><?= sanitize($o['name']) ?></div>
              <div class="fw-bold" style="font-size:14px;color:var(--gd)"><?= formatPrice($oPrice) ?> <span class="text-muted fw-normal" style="font-size:11px">/ <?= sanitize($o['unit']) ?></span></div>
            </div>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>

<script>
function addToCart(pid, name) {
  fetch('<?= SITE_URL ?>/pages/cart_action.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'action=add&product_id=' + pid + '&quantity=1'
  }).then(r => r.json()).then(d => {
    if (d.success) {
      showToast(name + ' added to cart!');
      document.querySelectorAll('.cart-count').forEach(e => e.textContent = d.cart_count);
    } else {
      showToast(d.message || 'Please log in to add items.', true);
    }
  }).catch(() => showToast('Please log in first.', true));
}
</script>

<?php include __DIR__.'/../includes/footer.php'; ?>
