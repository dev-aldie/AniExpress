<?php
require_once __DIR__.'/../includes/config.php';
requireLogin();
$pdo = getDB();
$uploadDir = __DIR__.'/../uploads/avatars/';
if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_FILES['avatar']['name'])) {
        $file=$_FILES['avatar']; $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
        if(in_array($ext,['jpg','jpeg','png','webp'])&&$file['size']<=3*1024*1024){
            $old=$pdo->prepare("SELECT avatar FROM users WHERE id=?");$old->execute([$_SESSION['user_id']]);$old=$old->fetch();
            if($old&&$old['avatar']&&file_exists($uploadDir.$old['avatar']))unlink($uploadDir.$old['avatar']);
            $avatarName='user_'.$_SESSION['user_id'].'_'.uniqid().'.'.$ext;
            move_uploaded_file($file['tmp_name'],$uploadDir.$avatarName);
            $pdo->prepare("UPDATE users SET avatar=? WHERE id=?")->execute([$avatarName,$_SESSION['user_id']]);
        }else{flash('Invalid image. Use JPG/PNG/WEBP under 3MB.','error');redirect(SITE_URL.'/pages/profile.php');}
    }
    $pdo->prepare("UPDATE users SET full_name=?,phone=?,address=? WHERE id=?")->execute([trim($_POST['full_name']),trim($_POST['phone']),trim($_POST['address']),$_SESSION['user_id']]);
    $_SESSION['full_name']=trim($_POST['full_name']);
    flash('Profile updated!','success'); redirect(SITE_URL.'/pages/profile.php');
}

$u=$pdo->prepare("SELECT * FROM users WHERE id=?");$u->execute([$_SESSION['user_id']]);$u=$u->fetch();
$pageTitle='My Profile';
include __DIR__.'/../includes/header.php';
?>
<div style="background:linear-gradient(135deg,#1C3A2B,#2D6A4F);padding:40px 5%">
  <h1 class="font-serif text-white mb-1" style="font-size:28px">My Profile</h1>
  <p style="color:rgba(255,255,255,.55);font-size:13px">Manage your account details and photo</p>
</div>

<div class="section" style="max-width:700px;margin:0 auto">
  <form method="POST" enctype="multipart/form-data">

    <!-- Profile Photo -->
    <div class="ani-card p-4 mb-4">
      <div class="font-serif fw-bold mb-4" style="font-size:16px;color:var(--gd)">Profile Photo</div>
      <div class="d-flex align-items-center gap-4">
        <div class="position-relative flex-shrink-0" style="width:96px;height:96px">
          <?php if(!empty($u['avatar'])): ?>
            <img id="avatarPreview" src="<?= SITE_URL ?>/uploads/avatars/<?= sanitize($u['avatar']) ?>" class="rounded-circle" style="width:96px;height:96px;object-fit:cover;border:3px solid var(--bdr)"/>
          <?php else: ?>
            <div id="avatarInitials" class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white" style="width:96px;height:96px;background:<?= sanitize($u['avatar_color']??'#2D6A4F') ?>;font-size:30px;border:3px solid var(--bdr)"><?= sanitize(initials($u['full_name'])) ?></div>
            <img id="avatarPreview" src="" style="display:none;width:96px;height:96px;border-radius:50%;object-fit:cover;border:3px solid var(--bdr)"/>
          <?php endif; ?>
          <label for="avatarInput" class="position-absolute d-flex align-items-center justify-content-center rounded-circle" style="bottom:2px;right:2px;width:28px;height:28px;background:var(--gd);border:2px solid #fff;cursor:pointer" title="Change photo">
            <svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          </label>
        </div>
        <div>
          <div class="fw-bold mb-1" style="font-size:14px;color:var(--dark)"><?= sanitize($u['full_name']) ?></div>
          <div class="text-muted mb-3" style="font-size:12px"><?= sanitize($u['email']) ?></div>
          <label for="avatarInput" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background:var(--gp);color:var(--gd);border:1.5px solid var(--bdr);font-size:12px;font-weight:700;cursor:pointer">📷 Upload Photo</label>
          <input type="file" id="avatarInput" name="avatar" accept="image/jpeg,image/png,image/webp" style="display:none" onchange="previewAvatar(this)"/>
          <div class="text-muted mt-2" style="font-size:11px">JPG, PNG or WEBP · max 3MB</div>
        </div>
      </div>
    </div>

    <!-- Personal Info -->
    <div class="ani-card p-4 mb-4">
      <div class="font-serif fw-bold mb-4" style="font-size:16px;color:var(--gd)">Personal Information</div>
      <div class="fg"><label>Full Name</label><input type="text" name="full_name" value="<?= sanitize($u['full_name']) ?>" required/></div>
      <div class="fg"><label>Email (read-only)</label><input type="email" value="<?= sanitize($u['email']) ?>" readonly style="background:var(--bg);cursor:not-allowed"/></div>
      <div class="fg"><label>Phone Number</label><input type="text" name="phone" value="<?= sanitize($u['phone']??'') ?>" placeholder="09XXXXXXXXX"/></div>
      <div class="fg"><label>Delivery Address</label><textarea name="address" rows="3" placeholder="Your full delivery address"><?= sanitize($u['address']??'') ?></textarea></div>
    </div>

    <div class="d-flex align-items-center gap-3">
      <button type="submit" class="btn-green" style="padding:12px 28px;font-size:14px">Save Changes</button>
      <a href="<?= SITE_URL ?>/index.php" class="text-muted" style="font-size:13px">← Back to Shop</a>
    </div>
  </form>
</div>

<script>
function previewAvatar(input){
  if(input.files&&input.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{const preview=document.getElementById('avatarPreview');const initials=document.getElementById('avatarInitials');preview.src=e.target.result;preview.style.display='block';if(initials)initials.style.display='none';};
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
