<?php
require_once __DIR__.'/../includes/config.php';
$pageTitle = 'Register';
if (isLoggedIn()) redirect(SITE_URL.'/index.php');

$role   = in_array($_GET['role'] ?? '', ['buyer','farmer']) ? $_GET['role'] : 'buyer';
$errors = [];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo     = getDB();
    $name    = trim($_POST['full_name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $pwd     = $_POST['password'] ?? '';
    $cpwd    = $_POST['confirm'] ?? '';
    $role    = in_array($_POST['role'] ?? '', ['buyer','farmer']) ? $_POST['role'] : 'buyer';

    if (!$name)  $errors[]='Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[]='Valid email required.';
    if (strlen($pwd)<6) $errors[]='Password must be at least 6 characters.';
    if ($pwd!==$cpwd)   $errors[]='Passwords do not match.';
    if (empty($errors)) {
        $chk = $pdo->prepare("SELECT id FROM users WHERE email=?"); $chk->execute([$email]);
        if ($chk->fetch()) {
            $errors[] = 'Email already registered.';
        } else {
            global $AVATAR_COLORS;
            $color = $AVATAR_COLORS[array_rand($AVATAR_COLORS)];
            $hash  = password_hash($pwd, PASSWORD_DEFAULT);
            $ins   = $pdo->prepare("INSERT INTO users (full_name,email,phone,address,password,role,avatar_color) VALUES(?,?,?,?,?,?,?)");
            $ins->execute([$name,$email,$phone,$address,$hash,$role,$color]);
            $uid = (int)$pdo->lastInsertId();
            if ($role==='farmer') {
                $farmName = trim($_POST['farm_name'] ?? $name."'s Farm");
                $mun      = trim($_POST['municipality'] ?? '');
                $spec     = trim($_POST['specialty'] ?? '');
                $bio      = trim($_POST['bio'] ?? '');
                $ini      = initials($name);
                $pdo->prepare("INSERT INTO farmer_profiles (user_id,farm_name,municipality,specialty,bio,avatar_color,initials) VALUES(?,?,?,?,?,?,?)")->execute([$uid,$farmName,$mun,$spec,$bio,$color,$ini]);
            }
            $_SESSION['user_id']     = $uid; $_SESSION['full_name'] = $name;
            $_SESSION['email']       = $email; $_SESSION['role'] = $role;
            $_SESSION['avatar_color']= $color;
            flash('Welcome to '.SITE_NAME.'! 🌿 Your account is ready.', 'success');
            if ($role==='farmer') redirect(SITE_URL.'/farmer/dashboard.php');
            redirect(SITE_URL.'/index.php');
        }
    }
}
include __DIR__.'/../includes/header.php';
?>
<div class="py-5 px-3" style="max-width:700px;margin:0 auto">

  <!-- Role toggle -->
  <div class="d-flex gap-2 mb-4 p-1 rounded-pill" style="background:#fff;border:1px solid var(--bdr);width:fit-content">
    <?php foreach(['buyer'=>'🛒 I\'m a Buyer','farmer'=>'🌾 I\'m a Farmer'] as $r=>$lbl): ?>
    <a href="?role=<?= $r ?>" class="px-4 py-2 rounded-pill fw-bold text-decoration-none" style="font-size:13px;transition:all .2s;<?= (($_POST['role'] ?? $role)===$r) ? 'background:var(--gd);color:#fff' : 'color:var(--mut)' ?>"><?= $lbl ?></a>
    <?php endforeach; ?>
  </div>

  <div class="ani-card p-4 p-md-5">
    <div class="mb-4">
      <h1 class="font-serif mb-1" style="font-size:22px;color:var(--gd)"><?= $role==='farmer' ? '🌾 Register as a Farmer' : '🛒 Create Buyer Account' ?></h1>
      <p class="text-muted" style="font-size:13px"><?= $role==='farmer' ? 'List your products and reach buyers directly.' : 'Get fresh produce delivered from local farmers.' ?></p>
    </div>

    <?php if($errors): ?>
    <div class="rounded-3 p-3 mb-4" style="background:#FEE2E2;border:1px solid #FECACA">
      <?php foreach($errors as $e): ?><div style="font-size:12px;color:#991B1B;margin-bottom:3px"><i class="bi bi-dot"></i><?= sanitize($e) ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="role" value="<?= $role ?>"/>
      <div class="row g-3">
        <div class="col-12">
          <div class="fg mb-0"><label>Full Name *</label><input type="text" name="full_name" required placeholder="Juan dela Cruz" value="<?= sanitize($_POST['full_name'] ?? '') ?>"/></div>
        </div>
        <div class="col-md-6">
          <div class="fg mb-0"><label>Email Address *</label><input type="email" name="email" required placeholder="you@email.com" value="<?= sanitize($_POST['email'] ?? '') ?>"/></div>
        </div>
        <div class="col-md-6">
          <div class="fg mb-0"><label>Phone Number</label><input type="text" name="phone" placeholder="09XXXXXXXXX" value="<?= sanitize($_POST['phone'] ?? '') ?>"/></div>
        </div>
        <div class="col-12">
          <div class="fg mb-0"><label><?= $role==='farmer' ? 'Farm Address' : 'Delivery Address' ?></label><textarea name="address" rows="2" placeholder="Barangay, Municipality, Province"><?= sanitize($_POST['address'] ?? '') ?></textarea></div>
        </div>
        <div class="col-md-6">
          <div class="fg mb-0"><label>Password *</label><input type="password" name="password" required placeholder="Min. 6 characters"/></div>
        </div>
        <div class="col-md-6">
          <div class="fg mb-0"><label>Confirm Password *</label><input type="password" name="confirm" required placeholder="Repeat password"/></div>
        </div>
      </div>

      <?php if($role==='farmer'): ?>
      <div class="mt-4 pt-3 border-top">
        <div class="text-uppercase fw-bold mb-3" style="font-size:11px;letter-spacing:.08em;color:var(--mut)">Farm Details</div>
        <div class="row g-3">
          <div class="col-md-6"><div class="fg mb-0"><label>Farm Name</label><input type="text" name="farm_name" placeholder="e.g. Cruz Family Farm" value="<?= sanitize($_POST['farm_name'] ?? '') ?>"/></div></div>
          <div class="col-md-6"><div class="fg mb-0"><label>Municipality / Town</label><input type="text" name="municipality" placeholder="e.g. Santa Cruz" value="<?= sanitize($_POST['municipality'] ?? '') ?>"/></div></div>
          <div class="col-md-6"><div class="fg mb-0"><label>Specialty / Products Grown</label><input type="text" name="specialty" placeholder="e.g. Leafy Vegetables, Fruits" value="<?= sanitize($_POST['specialty'] ?? '') ?>"/></div></div>
          <div class="col-md-6"><div class="fg mb-0"><label>Short Bio</label><textarea name="bio" rows="2" placeholder="Tell buyers about your farm..."><?= sanitize($_POST['bio'] ?? '') ?></textarea></div></div>
        </div>
      </div>
      <?php endif; ?>

      <button type="submit" class="btn-green w-100 justify-content-center py-3 mt-4 rounded-3" style="font-size:14px">
        <?= $role==='farmer' ? 'Register as Farmer →' : 'Create Account →' ?>
      </button>
    </form>

    <div class="text-center mt-4" style="font-size:13px;color:var(--mut)">
      Already have an account? <a href="login.php" style="color:var(--gl);font-weight:700">Sign in</a>
    </div>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
