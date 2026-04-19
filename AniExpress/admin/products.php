<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/admin_layout.php';
requireAdmin();
$pdo = getDB();
$uploadDir = __DIR__.'/../uploads/products/';
if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }

if(isset($_GET['toggle'])){$p=$pdo->prepare("SELECT is_active FROM products WHERE id=?");$p->execute([(int)$_GET['toggle']]);$p=$p->fetch();if($p){$pdo->prepare("UPDATE products SET is_active=? WHERE id=?")->execute([$p['is_active']?0:1,(int)$_GET['toggle']]);flash('Product updated.','success');}redirect(SITE_URL.'/admin/products.php');}

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['update_image'])){
    $pid=(int)$_POST['pid'];
    if(!empty($_FILES['product_image']['name'])){
        $file=$_FILES['product_image'];$ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
        if(in_array($ext,['jpg','jpeg','png','webp'])&&$file['size']<=5*1024*1024){
            $old=$pdo->prepare("SELECT image FROM products WHERE id=?");$old->execute([$pid]);$old=$old->fetch();
            if($old&&$old['image']&&file_exists($uploadDir.$old['image']))unlink($uploadDir.$old['image']);
            $imageName=uniqid('prod_',true).'.'.$ext;move_uploaded_file($file['tmp_name'],$uploadDir.$imageName);
            $pdo->prepare("UPDATE products SET image=? WHERE id=?")->execute([$imageName,$pid]);flash('Image updated!','success');
        }else flash('Invalid image. Use JPG/PNG/WEBP under 5MB.','error');
    }
    redirect(SITE_URL.'/admin/products.php');
}

$products=$pdo->query("SELECT p.*,fp.farm_name,fp.initials,fp.avatar_color,c.name AS cat FROM products p JOIN farmer_profiles fp ON p.farmer_id=fp.id JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC")->fetchAll();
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

adminHead('Products');
?>
<style>
.prod-thumb{width:42px;height:42px;object-fit:cover;border-radius:8px;border:1px solid var(--bdr);}
.prod-no-img{width:42px;height:42px;border-radius:8px;background:var(--bg);border:1px dashed var(--bdr);display:grid;place-items:center;}
.upload-btn{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;background:var(--bg);color:var(--gd);border:1.5px solid var(--bdr);border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;transition:all .18s;white-space:nowrap;}
.upload-btn:hover{border-color:var(--gl);background:var(--gp);}
</style>
<body>
<?php adminSidebar('products',$links); ?>
<?php adminTopbar('Products','Admin &rsaquo; <span style="color:var(--amb)">All Products</span>',count($products).' products'); ?>

<div class="ani-card overflow-hidden">
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Image</th><th>Product</th><th>Farmer</th><th>Category</th><th>Price</th><th>Stock</th><th>Badge</th><th>Status</th><th>Upload Image</th><th>Toggle</th></tr></thead>
      <tbody>
        <?php if(empty($products)): ?>
        <tr><td colspan="10" class="text-center py-5 text-muted">No products yet.</td></tr>
        <?php else: foreach($products as $p): ?>
        <tr>
          <td>
            <?php if(!empty($p['image'])): ?>
              <img src="<?= SITE_URL ?>/uploads/products/<?= sanitize($p['image']) ?>" class="prod-thumb" alt="<?= sanitize($p['name']) ?>"/>
            <?php else: ?>
              <div class="prod-no-img"><i class="bi bi-image text-muted"></i></div>
            <?php endif; ?>
          </td>
          <td class="fw-semibold" style="color:var(--gd)"><?= sanitize($p['name']) ?></td>
          <td class="text-muted" style="font-size:12px"><?= sanitize($p['farm_name']?:'—') ?></td>
          <td class="text-muted"><?= sanitize($p['cat']) ?></td>
          <td class="fw-bold"><?= formatPrice($p['price']) ?></td>
          <td><?php if($p['stock']<=0): ?><span class="fw-bold" style="color:var(--err)">0</span><?php elseif($p['stock']<=5): ?><span class="fw-bold" style="color:orange"><?= $p['stock'] ?></span><?php else: echo $p['stock']; endif; ?></td>
          <td><?php if($p['badge']): ?><span class="badge-ani" style="<?= $p['badge']==='organic'?'background:#D8F3DC;color:#1C3A2B':($p['badge']==='sale'?'background:#FEE2E2;color:#991B1B':'background:#FFF3DC;color:#7A4A00') ?>"><?= ucfirst($p['badge']) ?></span><?php else: ?><span class="text-muted">—</span><?php endif; ?></td>
          <td><?= $p['is_active']?'<span class="badge-ani" style="background:#D8F3DC;color:#1C3A2B">Active</span>':'<span class="badge-ani" style="background:#FEE2E2;color:#991B1B">Hidden</span>' ?></td>
          <td>
            <form method="POST" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
              <input type="hidden" name="pid" value="<?= $p['id'] ?>"/>
              <input type="hidden" name="update_image" value="1"/>
              <input type="file" id="img_<?= $p['id'] ?>" name="product_image" accept="image/jpeg,image/png,image/webp" style="display:none" onchange="this.form.submit()"/>
              <label for="img_<?= $p['id'] ?>" class="upload-btn"><i class="bi bi-camera-fill"></i> <?= !empty($p['image'])?'Change':'Upload' ?></label>
            </form>
          </td>
          <td><a href="?toggle=<?= $p['id'] ?>" class="btn-ani btn-ani-sm <?= $p['is_active']?'btn-ani-red':'' ?>"><?= $p['is_active']?'Hide':'Show' ?></a></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php adminClose(); ?>
