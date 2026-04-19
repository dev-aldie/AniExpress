<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/admin_layout.php';
requireAdmin();
$pdo = getDB();
$buyers=$pdo->query("SELECT u.*,(SELECT COUNT(*) FROM orders WHERE user_id=u.id) AS order_count,(SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE user_id=u.id AND status!='cancelled') AS total_spent FROM users u WHERE u.role='buyer' ORDER BY u.created_at DESC")->fetchAll();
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

adminHead('Buyers');
?>
<body>
<?php adminSidebar('buyers',$links); ?>
<?php adminTopbar('Buyers','Admin &rsaquo; <span style="color:var(--amb)">Buyers</span>',count($buyers).' registered'); ?>

<div class="ani-card overflow-hidden">
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Buyer</th><th>Phone</th><th>Address</th><th>Orders</th><th>Total Spent</th><th>Joined</th><th>Status</th></tr></thead>
      <tbody>
        <?php if(empty($buyers)): ?>
        <tr><td colspan="7" class="text-center py-5 text-muted">No buyers yet.</td></tr>
        <?php else: foreach($buyers as $b): ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 fw-bold text-white" style="width:32px;height:32px;background:<?= sanitize($b['avatar_color']) ?>;font-size:.7rem"><?= sanitize(initials($b['full_name'])) ?></div>
              <div><div class="fw-semibold" style="color:var(--gd)"><?= sanitize($b['full_name']) ?></div><div class="text-muted" style="font-size:11px"><?= sanitize($b['email']) ?></div></div>
            </div>
          </td>
          <td class="text-muted"><?= sanitize($b['phone']?:'—') ?></td>
          <td class="text-muted" style="font-size:12px;max-width:180px"><?= sanitize($b['address']?:'—') ?></td>
          <td class="fw-semibold"><?= $b['order_count'] ?></td>
          <td class="fw-bold" style="color:var(--amb)"><?= formatPrice($b['total_spent']) ?></td>
          <td class="text-muted" style="font-size:12px"><?= date('M d, Y',strtotime($b['created_at'])) ?></td>
          <td><?= $b['is_active']
            ? '<span class="badge-ani" style="background:#D1FAE5;color:#065F46"><i class="bi bi-circle-fill me-1" style="font-size:6px"></i>Active</span>'
            : '<span class="badge-ani" style="background:#FEE2E2;color:#991B1B">Inactive</span>' ?></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php adminClose(); ?>
