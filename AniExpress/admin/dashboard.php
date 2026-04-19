<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/admin_layout.php';
requireAdmin();
$pdo = getDB();

$totalRevenue  = (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status!='cancelled'")->fetchColumn();
$totalOrders   = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalBuyers   = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetchColumn();
$totalFarmers  = (int)$pdo->query("SELECT COUNT(*) FROM farmer_profiles")->fetchColumn();
$totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
$pendingOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$newBuyers     = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='buyer' AND created_at >= DATE_SUB(NOW(),INTERVAL 30 DAY)")->fetchColumn();

$monthlyRev   = $pdo->query("SELECT DATE_FORMAT(created_at,'%b') AS m, DATE_FORMAT(created_at,'%Y-%m') AS ym, SUM(total_amount) AS total FROM orders WHERE status!='cancelled' AND created_at >= DATE_SUB(NOW(),INTERVAL 6 MONTH) GROUP BY ym ORDER BY ym")->fetchAll();
$recentOrders = $pdo->query("SELECT o.*,u.full_name FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();
$topFarmers   = $pdo->query("SELECT fp.farm_name,fp.initials,fp.avatar_color,fp.municipality, COALESCE(SUM(fe.amount),0) AS revenue, COUNT(DISTINCT fe.order_id) AS order_count FROM farmer_profiles fp LEFT JOIN farmer_earnings fe ON fe.farmer_id=fp.id GROUP BY fp.id ORDER BY revenue DESC LIMIT 6")->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
    $allowed=['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'];
    $oid=(int)$_POST['order_id']; $st=$_POST['status'];
    if(in_array($st,$allowed)){$pdo->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$st,$oid]);flash("Order #$oid → ".ucfirst($st),'success');}
    redirect(SITE_URL.'/admin/dashboard.php');
}

$links = [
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

adminHead('Admin Dashboard');
?>
<body>
<?php adminSidebar('dashboard',$links); ?>
<?php adminTopbar('Dashboard','Admin &rsaquo; <span style="color:var(--amb)">Overview</span>'); ?>

<!-- Welcome -->
<div class="mb-4">
  <h2 class="fw-bold mb-1" style="font-size:1.1rem">Good day, <?= sanitize(explode(' ',$_SESSION['full_name'])[0]) ?> 👋</h2>
  <p class="text-muted mb-0" style="font-size:.8rem"><?= SITE_NAME ?> Admin Panel · <?= date('l, F j, Y') ?></p>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-4">
  <?php foreach([
    ['g','bi-currency-dollar','Total Revenue',formatPrice($totalRevenue),'All confirmed orders','rgba(82,183,136,.12)','var(--gl)'],
    ['a','bi-box-seam','Total Orders',$totalOrders,$pendingOrders.' pending','rgba(201,153,58,.12)','var(--amb)'],
    ['b','bi-people','Buyers',$totalBuyers,'+'.$newBuyers.' this month','rgba(59,130,246,.12)','#3b82f6'],
    ['r','bi-flower1','Farmers',$totalFarmers,$totalProducts.' products','rgba(220,38,38,.12)','var(--err)'],
  ] as [$k,$ic,$lbl,$val,$sub,$ibg,$ic_color]): ?>
  <div class="col-6 col-xl-3">
    <div class="ani-card p-4 position-relative overflow-hidden">
      <div class="d-flex align-items-center justify-content-center rounded-3 mb-3" style="width:38px;height:38px;background:<?= $ibg ?>;font-size:17px;color:<?= $ic_color ?>"><i class="bi <?= $ic ?>"></i></div>
      <div class="font-serif fw-bold mb-1" style="font-size:1.7rem"><?= $val ?></div>
      <div class="text-uppercase fw-semibold" style="font-size:.68rem;letter-spacing:.08em;color:var(--mut)"><?= $lbl ?></div>
      <div style="font-size:.7rem;color:var(--gl);margin-top:3px;font-weight:500"><?= $sub ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Revenue chart + Top Farmers -->
<div class="row g-3 mb-4">
  <div class="col-lg-6">
    <div class="ani-card h-100">
      <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <div><div class="fw-bold" style="font-size:.9rem">Monthly Revenue</div><div class="text-muted" style="font-size:.7rem">Last 6 months</div></div>
        <span style="font-size:.72rem;color:var(--gl);font-weight:600">Sales trend</span>
      </div>
      <div class="p-3">
        <?php if(empty($monthlyRev)): ?>
        <div class="text-center py-4 text-muted" style="font-size:13px">No revenue data yet.</div>
        <?php else: $maxR=max(array_column($monthlyRev,'total'))?:1; ?>
        <div class="d-flex align-items-end gap-2" style="height:80px">
          <?php foreach($monthlyRev as $mr): $h=round(($mr['total']/$maxR)*80); ?>
          <div class="flex-fill rounded-top" title="<?= $mr['m'] ?>: <?= formatPrice($mr['total']) ?>" style="height:<?= max(4,$h) ?>px;background:linear-gradient(180deg,var(--gl),var(--gm));opacity:.8;transition:opacity .2s;cursor:default" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=.8"></div>
          <?php endforeach; ?>
        </div>
        <div class="d-flex gap-2 mt-2">
          <?php foreach($monthlyRev as $mr): ?><div class="flex-fill text-center text-muted" style="font-size:.6rem"><?= $mr['m'] ?></div><?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="ani-card h-100">
      <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <div><div class="fw-bold" style="font-size:.9rem">Top Farmers</div><div class="text-muted" style="font-size:.7rem">By revenue generated</div></div>
        <a href="farmers.php" class="btn-ani" style="font-size:.72rem;padding:6px 14px">View All</a>
      </div>
      <?php if(empty($topFarmers)): ?>
      <div class="text-center py-4 text-muted" style="font-size:13px">No farmer data yet.</div>
      <?php else: foreach($topFarmers as $f): ?>
      <div class="d-flex align-items-center gap-3 p-3 border-bottom">
        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 fw-bold text-white" style="width:34px;height:34px;background:<?= sanitize($f['avatar_color']) ?>;font-size:.72rem"><?= sanitize($f['initials']) ?></div>
        <div class="flex-grow-1 overflow-hidden">
          <div class="fw-semibold text-truncate" style="font-size:.82rem"><?= sanitize($f['farm_name']?:'Unnamed Farm') ?></div>
          <div class="text-muted" style="font-size:.68rem">📍 <?= sanitize($f['municipality']) ?> · <?= $f['order_count'] ?> orders</div>
        </div>
        <div class="fw-bold" style="font-size:.85rem;color:var(--amb);white-space:nowrap"><?= formatPrice($f['revenue']) ?></div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>

<!-- Recent orders -->
<div class="ani-card overflow-hidden">
  <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
    <div><div class="fw-bold" style="font-size:.9rem">Recent Orders</div><div class="text-muted" style="font-size:.7rem">All orders across all farms</div></div>
    <a href="orders.php" class="btn-ani">View All</a>
  </div>
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Order</th><th>Buyer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
        <?php if(empty($recentOrders)): ?>
        <tr><td colspan="7" class="text-center py-5 text-muted">No orders yet.</td></tr>
        <?php else: foreach($recentOrders as $o): ?>
        <tr>
          <td><strong style="color:var(--gd)">#<?= $o['id'] ?></strong></td>
          <td class="fw-medium"><?= sanitize($o['full_name']) ?></td>
          <td><strong><?= formatPrice($o['total_amount']) ?></strong></td>
          <td class="text-uppercase text-muted" style="font-size:11px"><?= $o['payment_method'] ?></td>
          <td><span class="badge-ani b-<?= $o['status'] ?>"><?= ucfirst(str_replace('_',' ',$o['status'])) ?></span></td>
          <td class="text-muted" style="font-size:12px"><?= date('M d, Y',strtotime($o['created_at'])) ?></td>
          <td>
            <form method="POST" class="d-flex align-items-center gap-2">
              <input type="hidden" name="order_id" value="<?= $o['id'] ?>"/>
              <select name="status" class="form-select form-select-sm" style="font-size:11px;width:auto">
                <?php foreach(['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'] as $st): ?>
                <option value="<?= $st ?>" <?= $o['status']===$st?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$st)) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" name="update_status" class="btn-ani btn-ani-sm">OK</button>
            </form>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php adminClose(); ?>
