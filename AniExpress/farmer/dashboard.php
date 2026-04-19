<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/farmer_layout.php';
requireFarmer();
$pdo = getDB();
$fp  = getFarmerProfile($_SESSION['user_id']);
if (!$fp) { flash('Complete your farmer profile first.','error'); redirect(SITE_URL.'/index.php'); }
$fid = $fp['id'];

$totalProducts=(int)($pdo->prepare("SELECT COUNT(*) FROM products WHERE farmer_id=? AND is_active=1") && ($s=$pdo->prepare("SELECT COUNT(*) FROM products WHERE farmer_id=? AND is_active=1"))&&$s->execute([$fid])&&$s->fetchColumn());
$s=$pdo->prepare("SELECT COUNT(*) FROM products WHERE farmer_id=? AND is_active=1");$s->execute([$fid]);$totalProducts=(int)$s->fetchColumn();
$s=$pdo->prepare("SELECT COUNT(DISTINCT oi.order_id) FROM order_items oi WHERE oi.farmer_id=?");$s->execute([$fid]);$totalOrders=(int)$s->fetchColumn();
$s=$pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM farmer_earnings WHERE farmer_id=?");$s->execute([$fid]);$totalRevenue=(float)$s->fetchColumn();
$s=$pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM farmer_earnings WHERE farmer_id=? AND status='pending'");$s->execute([$fid]);$pendingPayout=(float)$s->fetchColumn();
$s=$pdo->prepare("SELECT COUNT(*) FROM products WHERE farmer_id=? AND stock<=5 AND stock>0 AND is_active=1");$s->execute([$fid]);$lowStock=(int)$s->fetchColumn();

$recentOrders=$pdo->prepare("SELECT o.id,o.status,o.created_at,o.payment_method,u.full_name,u.phone,SUM(oi.quantity*oi.unit_price) AS farmer_total FROM orders o JOIN order_items oi ON oi.order_id=o.id JOIN users u ON o.user_id=u.id WHERE oi.farmer_id=? GROUP BY o.id ORDER BY o.created_at DESC LIMIT 8");
$recentOrders->execute([$fid]);$recentOrders=$recentOrders->fetchAll();

$topProducts=$pdo->prepare("SELECT p.name,SUM(oi.quantity) AS total_sold,SUM(oi.quantity*oi.unit_price) AS revenue FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.farmer_id=? GROUP BY p.id ORDER BY total_sold DESC LIMIT 6");
$topProducts->execute([$fid]);$topProducts=$topProducts->fetchAll();

$monthlySales=$pdo->prepare("SELECT DATE_FORMAT(o.created_at,'%b') AS month,DATE_FORMAT(o.created_at,'%Y-%m') AS ym,SUM(oi.quantity*oi.unit_price) AS total FROM orders o JOIN order_items oi ON oi.order_id=o.id WHERE oi.farmer_id=? AND o.created_at >= DATE_SUB(NOW(),INTERVAL 6 MONTH) GROUP BY ym ORDER BY ym");
$monthlySales->execute([$fid]);$monthlySales=$monthlySales->fetchAll();

$links=[
  ['section'=>'Dashboard'],
  ['key'=>'dashboard','href'=>'dashboard.php','icon'=>'bi-grid-1x2-fill','label'=>'Overview'],
  ['key'=>'products','href'=>'products.php','icon'=>'bi-basket2-fill','label'=>'My Products','badge'=>$lowStock],
  ['key'=>'orders','href'=>'orders.php','icon'=>'bi-box-seam-fill','label'=>'Orders'],
  ['section'=>'Farm'],
  ['key'=>'profile','href'=>'profile.php','icon'=>'bi-flower1','label'=>'Farm Profile'],
  ['key'=>'earnings','href'=>'earnings.php','icon'=>'bi-cash-coin','label'=>'Earnings'],
  ['section'=>'Site'],
  ['key'=>'shop','href'=>SITE_URL.'/index.php','icon'=>'bi-shop','label'=>'View Shop'],
  ['key'=>'logout','href'=>SITE_URL.'/pages/logout.php','icon'=>'bi-box-arrow-right','label'=>'Logout'],
];

farmerHead('Farmer Dashboard');
?>
<body>
<?php farmerSidebar('dashboard',$links,$fp); ?>
<?php farmerTopbar('Dashboard','Farmer Portal &rsaquo; <span style="color:var(--amb)">Overview</span>',
  '<a href="products.php?action=add" class="btn-ani me-2"><i class="bi bi-plus-lg"></i> Add Product</a><a href="'.SITE_URL.'/index.php" class="btn-ani btn-ani-out">View Shop</a>'
); ?>

<!-- Stats -->
<div class="row g-3 mb-4">
  <?php foreach([
    ['bi-cash-coin','Total Revenue',formatPrice($totalRevenue),'rgba(82,183,136,.12)','var(--gl)'],
    ['bi-box-seam','Total Orders',$totalOrders,'rgba(201,153,58,.12)','var(--amb)'],
    ['bi-basket2','Products',$totalProducts,'rgba(59,130,246,.12)','#3b82f6'],
    ['bi-clock-history','Pending Payout',formatPrice($pendingPayout),'rgba(220,38,38,.12)','var(--err)'],
  ] as [$ic,$lbl,$val,$ibg,$ic_color]): ?>
  <div class="col-6 col-xl-3">
    <div class="ani-card p-3 p-md-4">
      <div class="d-flex align-items-center justify-content-center rounded-3 mb-3" style="width:36px;height:36px;background:<?= $ibg ?>;color:<?= $ic_color ?>;font-size:16px"><i class="bi <?= $ic ?>"></i></div>
      <div class="font-serif fw-bold mb-1" style="font-size:1.6rem"><?= $val ?></div>
      <div class="text-uppercase fw-semibold" style="font-size:.68rem;letter-spacing:.08em;color:var(--mut)"><?= $lbl ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
  <!-- Monthly chart -->
  <div class="col-lg-6">
    <div class="ani-card h-100">
      <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <div class="fw-bold" style="font-size:.9rem">Monthly Sales</div>
        <span class="text-muted" style="font-size:.7rem">Last 6 months</span>
      </div>
      <div class="p-3">
        <?php if(empty($monthlySales)): ?>
        <div class="text-center py-4 text-muted" style="font-size:13px">No sales data yet.</div>
        <?php else: $maxS=max(array_column($monthlySales,'total'))?:1; ?>
        <div class="d-flex align-items-end gap-2" style="height:72px">
          <?php foreach($monthlySales as $ms): $h=round(($ms['total']/$maxS)*72); ?>
          <div class="flex-fill rounded-top" title="<?= $ms['month'] ?>: <?= formatPrice($ms['total']) ?>" style="height:<?= max(4,$h) ?>px;background:var(--gl);opacity:.75;transition:opacity .2s;cursor:pointer" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=.75"></div>
          <?php endforeach; ?>
        </div>
        <div class="d-flex gap-2 mt-1"><?php foreach($monthlySales as $ms): ?><div class="flex-fill text-center text-muted" style="font-size:.6rem"><?= $ms['month'] ?></div><?php endforeach; ?></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <!-- Top products -->
  <div class="col-lg-6">
    <div class="ani-card h-100">
      <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <div class="fw-bold" style="font-size:.9rem">Top Products</div>
        <a href="products.php" class="btn-ani btn-ani-sm">View All</a>
      </div>
      <?php if(empty($topProducts)): ?>
      <div class="text-center py-4 text-muted p-3" style="font-size:13px">No sales yet. Add products and start selling!</div>
      <?php else: foreach($topProducts as $p): ?>
      <div class="d-flex align-items-center gap-3 p-3 border-bottom">
        <div class="flex-grow-1 overflow-hidden"><div class="fw-semibold text-truncate" style="font-size:.82rem"><?= sanitize($p['name']) ?></div><div class="text-muted" style="font-size:.68rem"><?= $p['total_sold'] ?> units sold</div></div>
        <div class="fw-bold" style="font-size:.85rem;color:var(--amb);white-space:nowrap"><?= formatPrice($p['revenue']) ?></div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>

<!-- Recent orders -->
<div class="ani-card overflow-hidden">
  <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
    <div class="fw-bold" style="font-size:.9rem">Recent Orders</div>
    <a href="orders.php" class="btn-ani btn-ani-sm">View All</a>
  </div>
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Order #</th><th>Buyer</th><th>Your Total</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if(empty($recentOrders)): ?>
        <tr><td colspan="6" class="text-center py-5 text-muted">No orders yet.</td></tr>
        <?php else: foreach($recentOrders as $o): ?>
        <tr>
          <td><strong style="color:var(--gd)">#<?= $o['id'] ?></strong></td>
          <td class="fw-medium"><?= sanitize($o['full_name']) ?></td>
          <td class="fw-bold" style="color:var(--amb)"><?= formatPrice($o['farmer_total']) ?></td>
          <td class="text-uppercase text-muted" style="font-size:11px"><?= $o['payment_method'] ?></td>
          <td><span class="badge-ani b-<?= $o['status'] ?>"><?= ucfirst(str_replace('_',' ',$o['status'])) ?></span></td>
          <td class="text-muted" style="font-size:12px"><?= date('M d, Y',strtotime($o['created_at'])) ?></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php farmerClose(); ?>
