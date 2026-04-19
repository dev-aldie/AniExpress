<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/farmer_layout.php';
requireFarmer();
$pdo = getDB();
$fp  = getFarmerProfile($_SESSION['user_id']);
if (!$fp) redirect(SITE_URL.'/index.php');
$fid = $fp['id'];

$orders=$pdo->prepare("SELECT o.id,o.status,o.created_at,o.payment_method,o.delivery_address,o.contact_number,u.full_name AS buyer_name,SUM(oi.quantity*oi.unit_price) AS farmer_total,COUNT(oi.id) AS item_count FROM orders o JOIN order_items oi ON oi.order_id=o.id JOIN users u ON o.user_id=u.id WHERE oi.farmer_id=? GROUP BY o.id ORDER BY o.created_at DESC");
$orders->execute([$fid]);$orders=$orders->fetchAll();

$s=$pdo->prepare("SELECT COUNT(*) FROM products WHERE farmer_id=? AND stock<=5 AND stock>0 AND is_active=1");$s->execute([$fid]);$lowStock=(int)$s->fetchColumn();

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

farmerHead('My Orders');
?>
<body>
<?php farmerSidebar('orders',$links,$fp); ?>
<?php farmerTopbar('Orders','Farmer Portal &rsaquo; <span style="color:var(--amb)">Orders</span>',count($orders).' total orders'); ?>

<!-- Stats row -->
<div class="row g-3 mb-4">
  <?php
  $statuses=['pending'=>0,'confirmed'=>0,'preparing'=>0,'delivered'=>0];
  foreach($orders as $o) if(isset($statuses[$o['status']])) $statuses[$o['status']]++;
  $icons=['pending'=>['bi-clock-history','#FFF3DC','#92400E'],'confirmed'=>['bi-check-circle-fill','#DBEAFE','#1E40AF'],'preparing'=>['bi-tools','#EDE9FE','#5B21B6'],'delivered'=>['bi-truck','#D8F3DC','#1C3A2B']];
  foreach($icons as $s=>[$ic,$bg,$clr]):?>
  <div class="col-6 col-md-3">
    <div class="ani-card p-3">
      <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:32px;height:32px;background:<?= $bg ?>;color:<?= $clr ?>;font-size:14px"><i class="bi <?= $ic ?>"></i></div>
      <div class="font-serif fw-bold" style="font-size:1.4rem"><?= $statuses[$s] ?></div>
      <div class="text-muted text-uppercase fw-semibold mt-1" style="font-size:.68rem;letter-spacing:.08em"><?= ucfirst($s) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="ani-card overflow-hidden">
  <div class="p-3 border-bottom fw-bold" style="font-size:.9rem">All Orders</div>
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Order #</th><th>Buyer</th><th>Contact</th><th>Items</th><th>Your Earnings</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if(empty($orders)): ?>
        <tr><td colspan="8" class="text-center py-5 text-muted">No orders yet. Make sure your products are listed and active!</td></tr>
        <?php else: foreach($orders as $o): ?>
        <tr>
          <td><strong style="color:var(--gd)">#<?= $o['id'] ?></strong></td>
          <td class="fw-semibold"><?= sanitize($o['buyer_name']) ?></td>
          <td class="text-muted"><?= sanitize($o['contact_number']) ?></td>
          <td class="text-muted"><?= $o['item_count'] ?> item<?= $o['item_count']!=1?'s':'' ?></td>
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
