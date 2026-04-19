<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/admin_layout.php';
requireAdmin();
$pdo = getDB();

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['add_promo'])){
    $code=strtoupper(trim($_POST['code']));$disc=(int)$_POST['discount_percent'];$max=(int)$_POST['max_uses'];$exp=$_POST['expires_at']?:null;
    if($code&&$disc>0&&$disc<=100){try{$pdo->prepare("INSERT INTO promo_codes (code,discount_percent,max_uses,expires_at) VALUES(?,?,?,?)")->execute([$code,$disc,$max,$exp]);flash("Promo $code added!",'success');}catch(Exception $e){flash('Code already exists.','error');}}else flash('Invalid promo details.','error');
    redirect(SITE_URL.'/admin/promos.php');
}
if(isset($_GET['toggle'])){$p=$pdo->prepare("SELECT is_active FROM promo_codes WHERE id=?");$p->execute([(int)$_GET['toggle']]);$p=$p->fetch();if($p){$pdo->prepare("UPDATE promo_codes SET is_active=? WHERE id=?")->execute([$p['is_active']?0:1,(int)$_GET['toggle']]);flash('Promo updated.','success');}redirect(SITE_URL.'/admin/promos.php');}

$promos=$pdo->query("SELECT * FROM promo_codes ORDER BY id DESC")->fetchAll();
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

adminHead('Promo Codes');
?>
<body>
<?php adminSidebar('promos',$links); ?>
<?php adminTopbar('Promo Codes','Admin &rsaquo; <span style="color:var(--amb)">Promos</span>'); ?>

<!-- Add form -->
<div class="ani-card p-4 mb-4">
  <div class="fw-bold mb-3" style="font-size:.9rem;color:var(--gd)">Create Promo Code</div>
  <form method="POST">
    <div class="row g-3 align-items-end">
      <div class="col-md-3"><div class="fg mb-0"><label>Code *</label><input type="text" name="code" placeholder="FARMLINK20" required style="text-transform:uppercase"/></div></div>
      <div class="col-md-2"><div class="fg mb-0"><label>Discount % *</label><input type="number" name="discount_percent" placeholder="20" min="1" max="100" required/></div></div>
      <div class="col-md-2"><div class="fg mb-0"><label>Max Uses</label><input type="number" name="max_uses" placeholder="100" value="100"/></div></div>
      <div class="col-md-3"><div class="fg mb-0"><label>Expires</label><input type="date" name="expires_at"/></div></div>
      <div class="col-md-2"><button type="submit" name="add_promo" class="btn-ani w-100"><i class="bi bi-plus-lg"></i> Add</button></div>
    </div>
  </form>
</div>

<div class="ani-card overflow-hidden">
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Code</th><th>Discount</th><th>Used</th><th>Max Uses</th><th>Expires</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if(empty($promos)): ?>
        <tr><td colspan="7" class="text-center py-5 text-muted">No promo codes yet.</td></tr>
        <?php else: foreach($promos as $p): $expired=$p['expires_at']&&strtotime($p['expires_at'])<time(); ?>
        <tr>
          <td><code class="px-3 py-1 rounded-3 fw-bold" style="background:var(--bg);font-size:13px;letter-spacing:1px"><?= sanitize($p['code']) ?></code></td>
          <td class="fw-bold" style="color:var(--gl)"><?= $p['discount_percent'] ?>% off</td>
          <td><?= $p['used_count'] ?></td>
          <td><?= $p['max_uses'] ?></td>
          <td style="font-size:12px;color:<?= $expired?'var(--err)':'var(--mut)' ?>"><?= $p['expires_at']?:'—' ?><?= $expired?' (expired)':'' ?></td>
          <td><?= $p['is_active']?'<span class="fw-bold" style="font-size:11px;color:#16A34A">Active</span>':'<span class="fw-bold" style="font-size:11px;color:#DC2626">Inactive</span>' ?></td>
          <td><a href="?toggle=<?= $p['id'] ?>" class="btn-ani btn-ani-sm <?= $p['is_active']?'btn-ani-red':'' ?>"><?= $p['is_active']?'Disable':'Enable' ?></a></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php adminClose(); ?>
