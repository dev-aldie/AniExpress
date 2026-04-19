<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/farmer_layout.php';
requireFarmer();
$pdo = getDB();
$fp  = getFarmerProfile($_SESSION['user_id']);
if (!$fp) { redirect(SITE_URL.'/index.php'); }
$fid  = $fp['id'];
$cats = $pdo->query("SELECT * FROM categories WHERE is_active=1")->fetchAll();

$uploadDir = __DIR__.'/../uploads/products/';
if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $imageName = null;
    if (!empty($_FILES['product_image']['name'])) {
        $file=$_FILES['product_image'];$ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
        if(!in_array($ext,['jpg','jpeg','png','webp'])){flash('Only JPG, PNG, or WEBP images allowed.','error');redirect(SITE_URL.'/farmer/products.php');}
        if($file['size']>5*1024*1024){flash('Image must be under 5MB.','error');redirect(SITE_URL.'/farmer/products.php');}
        $imageName=uniqid('prod_',true).'.'.$ext;
        move_uploaded_file($file['tmp_name'],$uploadDir.$imageName);
    }
    $pdo->prepare("INSERT INTO products (farmer_id,category_id,name,description,price,unit,stock,badge,sale_percent,image) VALUES(?,?,?,?,?,?,?,?,?,?)")
        ->execute([$fid,(int)$_POST['category_id'],trim($_POST['name']),trim($_POST['description']),(float)$_POST['price'],trim($_POST['unit']),(int)$_POST['stock'],$_POST['badge'],(int)($_POST['sale_percent']??0),$imageName]);
    flash('Product added!','success'); redirect(SITE_URL.'/farmer/products.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_price'])) {
    $pdo->prepare("UPDATE products SET price=? WHERE id=? AND farmer_id=?")->execute([(float)$_POST['price'],(int)$_POST['pid'],$fid]);
    flash('Price updated!','success'); redirect(SITE_URL.'/farmer/products.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stock'])) {
    $pdo->prepare("UPDATE products SET stock=? WHERE id=? AND farmer_id=?")->execute([(int)$_POST['stock'],(int)$_POST['pid'],$fid]);
    flash('Stock updated!','success'); redirect(SITE_URL.'/farmer/products.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_image'])) {
    $pid=(int)$_POST['pid'];
    if(!empty($_FILES['product_image']['name'])){
        $file=$_FILES['product_image'];$ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
        if(in_array($ext,['jpg','jpeg','png','webp'])&&$file['size']<=5*1024*1024){
            $old=$pdo->prepare("SELECT image FROM products WHERE id=? AND farmer_id=?");$old->execute([$pid,$fid]);$old=$old->fetch();
            if($old&&$old['image']&&file_exists($uploadDir.$old['image']))unlink($uploadDir.$old['image']);
            $imageName=uniqid('prod_',true).'.'.$ext;move_uploaded_file($file['tmp_name'],$uploadDir.$imageName);
            $pdo->prepare("UPDATE products SET image=? WHERE id=? AND farmer_id=?")->execute([$imageName,$pid,$fid]);
            flash('Image updated!','success');
        }else flash('Invalid image. Use JPG/PNG/WEBP under 5MB.','error');
    }
    redirect(SITE_URL.'/farmer/products.php');
}
if (isset($_GET['toggle'])) {
    $pr=$pdo->prepare("SELECT is_active FROM products WHERE id=? AND farmer_id=?");$pr->execute([(int)$_GET['toggle'],$fid]);$pr=$pr->fetch();
    if($pr){$pdo->prepare("UPDATE products SET is_active=? WHERE id=? AND farmer_id=?")->execute([$pr['is_active']?0:1,(int)$_GET['toggle'],$fid]);flash('Product updated.','success');}
    redirect(SITE_URL.'/farmer/products.php');
}

$products=$pdo->prepare("SELECT p.*,c.name AS cat FROM products p JOIN categories c ON p.category_id=c.id WHERE p.farmer_id=? ORDER BY p.id DESC");
$products->execute([$fid]);$products=$products->fetchAll();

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

farmerHead('My Products');
?>
<style>
.prod-thumb{width:46px;height:46px;object-fit:cover;border-radius:8px;border:1px solid var(--bdr);}
.prod-no-img{width:46px;height:46px;border-radius:8px;background:var(--bg);border:1px dashed var(--bdr);display:grid;place-items:center;font-size:10px;color:var(--mut);}
.img-upload-box{border:2px dashed var(--bdr);border-radius:var(--r);padding:18px;text-align:center;cursor:pointer;transition:border-color .2s;background:var(--gp);}
.img-upload-box:hover{border-color:var(--gl);}
</style>
<body>
<?php farmerSidebar('products',$links,$fp); ?>
<?php farmerTopbar('My Products','Farmer Portal &rsaquo; <span style="color:var(--amb)">Products</span>',
  '<button onclick="toggleForm()" class="btn-ani"><i class="bi bi-plus-lg"></i> Add Product</button>'
); ?>

<!-- Add Product Form (collapsible) -->
<div class="ani-card p-4 mb-4" id="addForm" style="display:none">
  <div class="fw-bold mb-3" style="font-size:.95rem;color:var(--gd)">➕ Add New Product</div>
  <form method="POST" enctype="multipart/form-data">
    <div class="row g-3">
      <div class="col-md-4"><div class="fg mb-0"><label>Category *</label><select name="category_id" required><?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>"><?= sanitize($c['name']) ?></option><?php endforeach; ?></select></div></div>
      <div class="col-md-4"><div class="fg mb-0"><label>Product Name *</label><input type="text" name="name" required placeholder="e.g. Fresh Pechay"/></div></div>
      <div class="col-md-4"><div class="fg mb-0"><label>Price (₱) *</label><input type="number" name="price" required step="0.01" min="0" placeholder="0.00"/></div></div>
      <div class="col-md-3"><div class="fg mb-0"><label>Unit</label><input type="text" name="unit" placeholder="kg, bundle, piece" value="kg"/></div></div>
      <div class="col-md-3"><div class="fg mb-0"><label>Stock</label><input type="number" name="stock" value="0" min="0"/></div></div>
      <div class="col-md-3"><div class="fg mb-0"><label>Badge</label><select name="badge"><option value="">None</option><option value="organic">🌿 Organic</option><option value="new">✨ New</option><option value="sale">🔖 Sale</option></select></div></div>
      <div class="col-md-3"><div class="fg mb-0"><label>Sale % (if sale)</label><input type="number" name="sale_percent" value="0" min="0" max="90"/></div></div>
      <div class="col-12">
        <div class="fg mb-0"><label>Product Image (JPG/PNG/WEBP, max 5MB)</label>
          <div class="img-upload-box" onclick="this.querySelector('input').click()">
            <input type="file" name="product_image" accept="image/jpeg,image/png,image/webp" onchange="previewImg(this,'addPreview')" style="display:none"/>
            <img id="addPreview" src="" alt="" style="max-height:120px;border-radius:8px;display:none;margin:0 auto 8px"/>
            <div class="text-muted" style="font-size:12px"><i class="bi bi-camera-fill me-1"></i> Click to upload product image</div>
          </div>
        </div>
      </div>
      <div class="col-12"><div class="fg mb-0"><label>Description</label><textarea name="description" rows="2" placeholder="Describe your product..."></textarea></div></div>
    </div>
    <div class="d-flex gap-2 mt-3">
      <button type="submit" name="add_product" class="btn-ani"><i class="bi bi-check-lg"></i> Add Product</button>
      <button type="button" onclick="toggleForm()" class="btn-ani btn-ani-out">Cancel</button>
    </div>
  </form>
</div>

<div class="ani-card overflow-hidden">
  <div class="p-3 border-bottom fw-bold" style="font-size:.9rem"><?= count($products) ?> product<?= count($products)!==1?'s':'' ?></div>
  <div class="table-responsive">
    <table class="ani-table">
      <thead><tr><th>Image</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Badge</th><th>Status</th><th>Change Image</th><th>Action</th></tr></thead>
      <tbody>
        <?php if(empty($products)): ?>
        <tr><td colspan="9" class="text-center py-5 text-muted">No products yet. Click "Add Product" to get started.</td></tr>
        <?php else: foreach($products as $p): ?>
        <tr>
          <td>
            <?php if($p['image']): ?>
              <img src="<?= SITE_URL ?>/uploads/products/<?= sanitize($p['image']) ?>" class="prod-thumb" alt="<?= sanitize($p['name']) ?>"/>
            <?php else: ?>
              <div class="prod-no-img"><i class="bi bi-image"></i></div>
            <?php endif; ?>
          </td>
          <td class="fw-semibold" style="color:var(--gd)"><?= sanitize($p['name']) ?></td>
          <td class="text-muted"><?= sanitize($p['cat']) ?></td>
          <td>
            <form method="POST" class="d-flex align-items-center gap-1">
              <input type="hidden" name="pid" value="<?= $p['id'] ?>"/>
              <input type="number" name="price" value="<?= $p['price'] ?>" min="0" step="0.01" class="form-control form-control-sm" style="width:80px;font-size:12px;text-align:center"/>
              <button type="submit" name="update_price" class="btn-ani btn-ani-amber btn-ani-sm">Save</button>
            </form>
          </td>
          <td>
            <form method="POST" class="d-flex align-items-center gap-1">
              <input type="hidden" name="pid" value="<?= $p['id'] ?>"/>
              <input type="number" name="stock" value="<?= $p['stock'] ?>" min="0" class="form-control form-control-sm" style="width:64px;font-size:12px;text-align:center"/>
              <button type="submit" name="update_stock" class="btn-ani btn-ani-sm">Save</button>
            </form>
          </td>
          <td>
            <?php if($p['badge']): ?>
              <span class="badge-ani" style="<?= $p['badge']==='organic'?'background:#D8F3DC;color:#1C3A2B':($p['badge']==='sale'?'background:#FEE2E2;color:#991B1B':'background:#FFF3DC;color:#7A4A00') ?>"><?= ucfirst($p['badge']) ?></span>
            <?php else: ?><span class="text-muted">—</span><?php endif; ?>
          </td>
          <td><?= $p['is_active']?'<span class="badge-ani" style="background:#D8F3DC;color:#1C3A2B">Active</span>':'<span class="badge-ani" style="background:#FEE2E2;color:#991B1B">Hidden</span>' ?></td>
          <td>
            <form method="POST" enctype="multipart/form-data">
              <input type="hidden" name="pid" value="<?= $p['id'] ?>"/>
              <input type="hidden" name="update_image" value="1"/>
              <input type="file" id="fimg_<?= $p['id'] ?>" name="product_image" accept="image/jpeg,image/png,image/webp" style="display:none" onchange="this.form.submit()"/>
              <label for="fimg_<?= $p['id'] ?>" class="btn btn-sm <?= !empty($p['image']) ? 'btn-outline-success' : 'btn-outline-secondary' ?>" style="cursor:pointer;font-size:12px;white-space:nowrap">
                <i class="bi bi-camera-fill me-1"></i><?= !empty($p['image']) ? 'Change' : 'Upload' ?>
              </label>
            </form>
          </td>
          <td>
            <a href="?toggle=<?= $p['id'] ?>" class="btn-ani btn-ani-sm <?= $p['is_active']?'btn-ani-red':'' ?>"><?= $p['is_active']?'Hide':'Show' ?></a>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function toggleForm(){const f=document.getElementById('addForm');f.style.display=f.style.display==='none'?'block':'none';}
function previewImg(input,previewId){const preview=document.getElementById(previewId);if(input.files&&input.files[0]){const reader=new FileReader();reader.onload=e=>{preview.src=e.target.result;preview.style.display='block';};reader.readAsDataURL(input.files[0]);}}
</script>

<?php farmerClose(); ?>
