<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/farmer_layout.php';
requireFarmer();
$pdo = getDB();
$fp  = getFarmerProfile($_SESSION['user_id']);
if (!$fp) redirect(SITE_URL.'/index.php');
$fid = $fp['id'];

$earnings=$pdo->prepare("SELECT fe.*,o.created_at AS order_date,o.status AS order_status FROM farmer_earnings fe JOIN orders o ON fe.order_id=o.id WHERE fe.farmer_id=? ORDER BY fe.created_at DESC");
$earnings->execute([$fid]);$earnings=$earnings->fetchAll();
$totalEarned=array_sum(array_column($earnings,'amount'));
$pendingTotal=array_sum(array_map(fn($e)=>$e['status']==='pending'?$e['amount']:0,$earnings));
$paidTotal=$totalEarned-$pendingTotal;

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

farmerHead('Earnings');
?>
<body>
<?php farmerSidebar('earnings',$links,$fp); ?>
<?php farmerTopbar('Earnings','Farmer Portal &rsaquo; <span style="color:var(--amb)">Earnings</span>'); ?>

<div class="row g-3 mb-4">
  <?php foreach([
    ['bi-cash-coin','Total Earned',formatPrice($totalEarned),'rgba(201,153,58,.1)','var(--amb)'],
    ['bi-check-circle-fill','Paid Out',formatPrice($paidTotal),'rgba(22,163,74,.1)','var(--ok)'],
    ['bi-clock-history','Pending',formatPrice($pendingTotal),'rgba(220,38,38,.1)','var(--err)'],
  ] as [$ic,$lbl,$val,$ibg,$ic_color]): ?>
  <div class="col-md-4">
    <div class="ani-card p-4">
      <div class="d-flex align-items-center justify-content-center rounded-3 mb-3" style="width:36px;height:36px;background:<?= $ibg ?>;color:<?= $ic_color ?>;font-size:16px"><i class="bi <?= $ic ?>"></i></div>
      <div class="font-serif fw-bold" style="font-size:1.6rem"><?= $val ?></div>
      <div class="text-uppercase fw-semibold mt-1" style="font-size:.68rem;letter-spacing:.08em;color:var(--mut)"><?= $lbl ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="ani-card overflow-hidden">
  <div class="p-3 border-bottom fw-bold" style="font-size:.9rem">Earnings History</div>
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Order #</th><th>Amount</th><th>Order Status</th><th>Payout Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if(empty($earnings)): ?>
        <tr><td colspan="5" class="text-center py-5 text-muted">No earnings yet. Start selling!</td></tr>
        <?php else: foreach($earnings as $e): ?>
        <tr>
          <td><strong style="color:var(--gd)">#<?= $e['order_id'] ?></strong></td>
          <td class="fw-bold" style="color:var(--amb)"><?= formatPrice($e['amount']) ?></td>
          <td><span class="badge-ani" style="background:#D8F3DC;color:#1C3A2B"><?= ucfirst(str_replace('_',' ',$e['order_status'])) ?></span></td>
          <td><?= $e['status']==='paid'
            ? '<span class="badge-ani" style="background:#D1FAE5;color:#065F46">Paid</span>'
            : '<span class="badge-ani" style="background:#FFF3DC;color:#92400E">Pending</span>' ?></td>
          <td class="text-muted" style="font-size:12px"><?= date('M d, Y',strtotime($e['created_at'])) ?></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php farmerClose(); ?>
