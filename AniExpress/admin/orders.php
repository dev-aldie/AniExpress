<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/admin_layout.php';
requireAdmin();
$pdo = getDB();

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['update_status'])){
    $allowed=['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'];
    $oid=(int)$_POST['order_id'];$st=$_POST['status'];
    if(in_array($st,$allowed)){$pdo->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$st,$oid]);flash("Order #$oid updated.",'success');}
    redirect(SITE_URL.'/admin/orders.php');
}

$filter=$_GET['status']??'';
$sql="SELECT o.*,u.full_name FROM orders o JOIN users u ON o.user_id=u.id".($filter?" WHERE o.status=?":"")." ORDER BY o.created_at DESC";
$s=$pdo->prepare($sql);$s->execute($filter?[$filter]:[]);$orders=$s->fetchAll();

$counts=[];
foreach(['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'] as $st){
    $c=$pdo->prepare("SELECT COUNT(*) FROM orders WHERE status=?");$c->execute([$st]);$counts[$st]=(int)$c->fetchColumn();
}
$pendingOrders = $counts['pending'];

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

adminHead('Orders');
?>
<body>
<?php adminSidebar('orders',$links); ?>
<?php adminTopbar('Orders','Admin &rsaquo; <span style="color:var(--amb)">Orders</span>',count($orders).' order'.(count($orders)!=1?'s':'').' shown'); ?>

<!-- Filter tabs -->
<div class="d-flex gap-2 flex-wrap mb-4">
  <a href="orders.php" class="badge-ani px-3 py-2 rounded-pill <?= !$filter?'text-white':'text-muted border' ?>" style="<?= !$filter?'background:var(--gd)':'background:#fff;border-color:var(--bdr)' ?>;font-size:12px;font-weight:600">All <span class="ms-1"><?= array_sum($counts) ?></span></a>
  <?php foreach($counts as $st=>$ct): ?>
  <a href="orders.php?status=<?= $st ?>" class="badge-ani px-3 py-2 rounded-pill <?= $filter===$st?'text-white':'text-muted border' ?>" style="<?= $filter===$st?'background:var(--gd)':'background:#fff;border-color:var(--bdr)' ?>;font-size:12px;font-weight:600"><?= ucfirst(str_replace('_',' ',$st)) ?> <span class="ms-1"><?= $ct ?></span></a>
  <?php endforeach; ?>
</div>

<div class="ani-card overflow-hidden">
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Order</th><th>Buyer</th><th>Total</th><th>Discount</th><th>Payment</th><th>Status</th><th>Date</th><th>Update</th></tr></thead>
      <tbody>
        <?php if(empty($orders)): ?>
        <tr><td colspan="8" class="text-center py-5 text-muted">No orders found.</td></tr>
        <?php else: foreach($orders as $o): ?>
        <tr>
          <td><strong style="color:var(--gd)">#<?= $o['id'] ?></strong></td>
          <td class="fw-medium"><?= sanitize($o['full_name']) ?></td>
          <td><strong><?= formatPrice($o['total_amount']) ?></strong></td>
          <td style="color:var(--gl);font-size:12px"><?= $o['discount_amount']>0?'-'.formatPrice($o['discount_amount']):'—' ?></td>
          <td class="text-uppercase text-muted" style="font-size:11px"><?= $o['payment_method'] ?></td>
          <td><span class="badge-ani b-<?= $o['status'] ?>"><?= ucfirst(str_replace('_',' ',$o['status'])) ?></span></td>
          <td class="text-muted" style="font-size:12px"><?= date('M d, Y',strtotime($o['created_at'])) ?></td>
          <td>
            <form method="POST" class="d-flex align-items-center gap-2">
              <input type="hidden" name="order_id" value="<?= $o['id'] ?>"/>
              <select name="status" class="form-select form-select-sm" style="font-size:11px;width:auto">
                <?php foreach(array_keys($counts) as $st): ?><option value="<?= $st ?>" <?= $o['status']===$st?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$st)) ?></option><?php endforeach; ?>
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
