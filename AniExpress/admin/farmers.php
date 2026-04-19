<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/admin_layout.php';
requireAdmin();
$pdo = getDB();

if(isset($_GET['verify'])){$pdo->prepare("UPDATE farmer_profiles SET is_verified=1 WHERE id=?")->execute([(int)$_GET['verify']]);flash('Farmer verified!','success');redirect(SITE_URL.'/admin/farmers.php');}
if(isset($_GET['unverify'])){$pdo->prepare("UPDATE farmer_profiles SET is_verified=0 WHERE id=?")->execute([(int)$_GET['unverify']]);flash('Farmer unverified.','success');redirect(SITE_URL.'/admin/farmers.php');}

$farmers=$pdo->query("SELECT fp.*,u.full_name,u.email,u.phone,u.is_active,(SELECT COUNT(*) FROM products WHERE farmer_id=fp.id AND is_active=1) AS prod_count,(SELECT COALESCE(SUM(amount),0) FROM farmer_earnings WHERE farmer_id=fp.id) AS revenue FROM farmer_profiles fp JOIN users u ON fp.user_id=u.id ORDER BY fp.created_at DESC")->fetchAll();
$pendingOrders=(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();

$links=[
  ['section'=>'Main'],
  ['key'=>'dashboard','href'=>'dashboard.php','icon'=>'bi-grid-1x2-fill','label'=>'Dashboard'],
  ['key'=>'orders','href'=>'orders.php','icon'=>'bi-box-seam-fill','label'=>'Orders','badge'=>$pendingOrders],
  ['key'=>'products','href'=>'products.php','icon'=>'bi-basket2-fill','label'=>'Products'],
  ['key'=>'farmers','href'=>'farmers.php','icon'=>'bi-flower1','label'=>'Farmers'],
  ['key'=>'buyers','href'=>'buyers.php','icon'=>'bi-people-fill','label'=>'Buyers'],
  ['section'=>'Management'],
  ['key'=>'promos','href'=>'promos.php','icon'=>'bi-ticket-perforated-fill','label'=>'Promo Codes'],
  ['section'=>'Site'],
  ['key'=>'shop','href'=>SITE_URL.'/index.php','icon'=>'bi-shop','label'=>'View Shop'],
  ['key'=>'logout','href'=>SITE_URL.'/pages/logout.php','icon'=>'bi-box-arrow-right','label'=>'Logout'],
];

adminHead('Farmers');
?>
<body>
<?php adminSidebar('farmers',$links); ?>
<?php adminTopbar('Farmers','Admin &rsaquo; <span style="color:var(--amb)">Farmers</span>',count($farmers).' registered'); ?>

<div class="alert rounded-3 d-flex align-items-center gap-2 mb-4" style="background:#FFF3DC;border:1px solid #f9d56e;color:#92400E;font-size:12px">
  <i class="bi bi-exclamation-triangle-fill"></i>
  <div><strong>Verification required:</strong> Only verified farmers appear in the public shop. Review and verify new farmer registrations below.</div>
</div>

<div class="ani-card overflow-hidden">
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Farmer</th><th>Farm Name</th><th>Location</th><th>Specialty</th><th>Products</th><th>Revenue</th><th>Verified</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if(empty($farmers)): ?>
        <tr><td colspan="8" class="text-center py-5 text-muted">No farmers registered yet.</td></tr>
        <?php else: foreach($farmers as $f): ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 fw-bold text-white" style="width:34px;height:34px;background:<?= sanitize($f['avatar_color']) ?>;font-size:.72rem"><?= sanitize($f['initials']) ?></div>
              <div><div class="fw-semibold" style="color:var(--gd);font-size:13px"><?= sanitize($f['full_name']) ?></div><div class="text-muted" style="font-size:11px"><?= sanitize($f['email']) ?></div></div>
            </div>
          </td>
          <td class="fw-medium"><?= sanitize($f['farm_name']?:'—') ?></td>
          <td class="text-muted"><?= sanitize($f['municipality']) ?></td>
          <td class="text-muted" style="font-size:12px"><?= sanitize($f['specialty']?:'—') ?></td>
          <td class="fw-semibold"><?= $f['prod_count'] ?></td>
          <td class="fw-bold" style="color:var(--amb)"><?= formatPrice($f['revenue']) ?></td>
          <td>
            <?php if($f['is_verified']): ?>
              <span class="badge-ani" style="background:#D8F3DC;color:#1C3A2B"><i class="bi bi-check-circle-fill me-1"></i>Verified</span>
            <?php else: ?>
              <span class="badge-ani" style="background:#FEE2E2;color:#991B1B">Pending</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if(!$f['is_verified']): ?>
              <a href="?verify=<?= $f['id'] ?>" class="btn-ani btn-ani-sm"><i class="bi bi-check-lg"></i> Verify</a>
            <?php else: ?>
              <a href="?unverify=<?= $f['id'] ?>" class="btn-ani btn-ani-red btn-ani-sm" onclick="return confirm('Unverify this farmer?')"><i class="bi bi-x-lg"></i> Unverify</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php adminClose(); ?>
