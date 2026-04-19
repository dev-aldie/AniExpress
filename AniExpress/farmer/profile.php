<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/farmer_layout.php';
requireFarmer();
$pdo = getDB();
$fp  = getFarmerProfile($_SESSION['user_id']);
if (!$fp) redirect(SITE_URL.'/index.php');

$uploadDir = __DIR__.'/../uploads/avatars/';
if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!empty($_FILES['avatar']['name'])) {
        $file=$_FILES['avatar'];$ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
        if(in_array($ext,['jpg','jpeg','png','webp'])&&$file['size']<=3*1024*1024){
            $old=$pdo->prepare("SELECT avatar FROM users WHERE id=?");$old->execute([$_SESSION['user_id']]);$old=$old->fetch();
            if($old&&$old['avatar']&&file_exists($uploadDir.$old['avatar']))unlink($uploadDir.$old['avatar']);
            $avatarName='user_'.$_SESSION['user_id'].'_'.uniqid().'.'.$ext;
            move_uploaded_file($file['tmp_name'],$uploadDir.$avatarName);
            $pdo->prepare("UPDATE users SET avatar=? WHERE id=?")->execute([$avatarName,$_SESSION['user_id']]);
        }else{flash('Invalid image. Use JPG/PNG/WEBP under 3MB.','error');redirect(SITE_URL.'/farmer/profile.php');}
    }
    $pdo->prepare("UPDATE farmer_profiles SET farm_name=?,municipality=?,specialty=?,bio=? WHERE user_id=?")->execute([trim($_POST['farm_name']),trim($_POST['municipality']),trim($_POST['specialty']),trim($_POST['bio']),$_SESSION['user_id']]);
    $pdo->prepare("UPDATE users SET phone=?,address=? WHERE id=?")->execute([trim($_POST['phone']),trim($_POST['address']),$_SESSION['user_id']]);
    flash('Profile updated!','success'); redirect(SITE_URL.'/farmer/profile.php');
}

$u=$pdo->prepare("SELECT * FROM users WHERE id=?");$u->execute([$_SESSION['user_id']]);$u=$u->fetch();
$fp=getFarmerProfile($_SESSION['user_id']); // refresh

$s=$pdo->prepare("SELECT COUNT(*) FROM products WHERE farmer_id=? AND stock<=5 AND stock>0 AND is_active=1");$s->execute([$fp['id']]);$lowStock=(int)$s->fetchColumn();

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

farmerHead('Farm Profile');
?>
<body>
<?php farmerSidebar('profile',$links,$fp); ?>
<?php farmerTopbar('Farm Profile','Farmer Portal &rsaquo; <span style="color:var(--amb)">Profile</span>'); ?>

<form method="POST" enctype="multipart/form-data">
  <div class="row g-4">
    <!-- Photo -->
    <div class="col-lg-4">
      <div class="ani-card p-4">
        <div class="font-serif fw-bold mb-4" style="font-size:16px;color:var(--gd)">Profile Photo</div>
        <div class="text-center mb-3">
          <div class="position-relative d-inline-block">
            <?php if(!empty($u['avatar'])): ?>
              <img id="avatarPreview" src="<?= SITE_URL ?>/uploads/avatars/<?= sanitize($u['avatar']) ?>" class="rounded-circle" style="width:96px;height:96px;object-fit:cover;border:3px solid var(--bdr)"/>
            <?php else: ?>
              <div id="avatarInitials" class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white mx-auto" style="width:96px;height:96px;background:<?= sanitize($fp['avatar_color']) ?>;font-size:30px;border:3px solid var(--bdr)"><?= sanitize($fp['initials']) ?></div>
              <img id="avatarPreview" src="" style="display:none;width:96px;height:96px;border-radius:50%;object-fit:cover;border:3px solid var(--bdr)"/>
            <?php endif; ?>
            <label for="avatarInput" class="position-absolute d-flex align-items-center justify-content-center rounded-circle" style="bottom:2px;right:2px;width:28px;height:28px;background:var(--gd);border:2px solid #fff;cursor:pointer">
              <i class="bi bi-pencil-fill text-white" style="font-size:10px"></i>
            </label>
          </div>
        </div>
        <div class="text-center">
          <label for="avatarInput" class="btn-ani btn-ani-sm d-inline-flex mx-auto"><i class="bi bi-camera-fill"></i> Upload Photo</label>
          <input type="file" id="avatarInput" name="avatar" accept="image/jpeg,image/png,image/webp" style="display:none" onchange="previewAvatar(this)"/>
          <div class="text-muted mt-2" style="font-size:11px">JPG, PNG or WEBP · max 3MB</div>
        </div>
      </div>
    </div>

    <!-- Info -->
    <div class="col-lg-8">
      <div class="ani-card p-4 mb-3">
        <div class="font-serif fw-bold mb-3" style="font-size:16px;color:var(--gd)">Farm Details</div>
        <div class="row g-3">
          <div class="col-md-6"><div class="fg mb-0"><label>Farm Name</label><input type="text" name="farm_name" value="<?= sanitize($fp['farm_name']) ?>" placeholder="e.g. Cruz Family Farm"/></div></div>
          <div class="col-md-6"><div class="fg mb-0"><label>Municipality / Town</label><input type="text" name="municipality" value="<?= sanitize($fp['municipality']) ?>" placeholder="e.g. Santa Cruz"/></div></div>
          <div class="col-12"><div class="fg mb-0"><label>Specialty / Products Grown</label><input type="text" name="specialty" value="<?= sanitize($fp['specialty']) ?>" placeholder="e.g. Leafy Vegetables, Fruits"/></div></div>
          <div class="col-12"><div class="fg mb-0"><label>Bio / About Your Farm</label><textarea name="bio" rows="3" placeholder="Tell buyers about your farm..."><?= sanitize($fp['bio']) ?></textarea></div></div>
        </div>
      </div>
      <div class="ani-card p-4">
        <div class="font-serif fw-bold mb-3" style="font-size:16px;color:var(--gd)">Contact Details</div>
        <div class="row g-3">
          <div class="col-md-6"><div class="fg mb-0"><label>Phone Number</label><input type="text" name="phone" value="<?= sanitize($u['phone']??'') ?>" placeholder="09XXXXXXXXX"/></div></div>
          <div class="col-md-6"><div class="fg mb-0"><label>Email (read-only)</label><input type="email" value="<?= sanitize($u['email']) ?>" readonly style="background:var(--bg);cursor:not-allowed"/></div></div>
          <div class="col-12"><div class="fg mb-0"><label>Address</label><textarea name="address" rows="2" placeholder="Farm address"><?= sanitize($u['address']??'') ?></textarea></div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex align-items-center gap-3 mt-4">
    <button type="submit" class="btn-ani"><i class="bi bi-check-lg"></i> Save Changes</button>
    <a href="dashboard.php" class="text-muted" style="font-size:13px">← Back to Dashboard</a>
  </div>
</form>

<script>
function previewAvatar(input){
  if(input.files&&input.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{const p=document.getElementById('avatarPreview');const i=document.getElementById('avatarInitials');p.src=e.target.result;p.style.display='block';if(i)i.style.display='none';};
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php farmerClose(); ?>
