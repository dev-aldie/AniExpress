<?php
require_once __DIR__.'/../includes/config.php';
requireLogin();
$pageTitle = 'My Orders';
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $pid=(int)$_POST['product_id']; $oid=(int)$_POST['order_id'];
    $rating=max(1,min(5,(int)$_POST['rating'])); $comment=trim($_POST['comment']);
    $check=$pdo->prepare("SELECT id FROM orders WHERE id=? AND user_id=? AND status='delivered'");
    $check->execute([$oid,$_SESSION['user_id']]);
    if($check->fetch()){
        $pdo->prepare("INSERT INTO reviews (product_id,user_id,order_id,rating,comment) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating),comment=VALUES(comment)")->execute([$pid,$_SESSION['user_id'],$oid,$rating,$comment]);
        flash('Review submitted! Thank you.','success');
    }
    redirect(SITE_URL.'/pages/orders.php');
}

$orders=$pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$orders->execute([$_SESSION['user_id']]); $orders=$orders->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="py-4 px-3" style="max-width:900px;margin:0 auto">
  <h1 class="font-serif mb-4" style="font-size:24px;color:var(--gd)">My Orders</h1>

  <?php if(empty($orders)): ?>
  <div class="ani-card text-center py-5">
    <div style="font-size:48px;margin-bottom:14px">📦</div>
    <div class="fw-bold mb-2" style="font-size:16px;color:var(--gd)">No orders yet</div>
    <div class="text-muted mb-4" style="font-size:13px">Start shopping from our local farmers!</div>
    <a href="<?= SITE_URL ?>/index.php" class="btn-green">Shop Now</a>
  </div>
  <?php else: foreach($orders as $o):
    $items=$pdo->prepare("SELECT oi.*,p.name,p.image FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
    $items->execute([$o['id']]); $items=$items->fetchAll();
    $reviewedIds=[];
    if($o['status']==='delivered'){$revs=$pdo->prepare("SELECT product_id FROM reviews WHERE order_id=? AND user_id=?");$revs->execute([$o['id'],$_SESSION['user_id']]);$reviewedIds=array_column($revs->fetchAll(),'product_id');}
  ?>
  <div class="ani-card mb-3 overflow-hidden">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 border-bottom" style="background:var(--bg)">
      <div>
        <span class="fw-bold" style="color:var(--gd)">Order #<?= $o['id'] ?></span>
        <span class="text-muted ms-2" style="font-size:12px"><?= date('M d, Y',strtotime($o['created_at'])) ?></span>
      </div>
      <span class="badge-ani badge-<?= sanitize($o['status']) ?>"><?= ucfirst(str_replace('_',' ',$o['status'])) ?></span>
    </div>
    <div class="p-3">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <?php foreach($items as $it): ?>
        <div class="d-flex align-items-center gap-2 rounded-3 px-3 py-2" style="background:var(--bg)">
          <?php if(!empty($it['image'])): ?>
            <img src="<?= SITE_URL ?>/uploads/products/<?= sanitize($it['image']) ?>" style="width:28px;height:28px;border-radius:6px;object-fit:cover"/>
          <?php else: ?>
            <div class="d-grid place-items-center rounded-2" style="width:28px;height:28px;background:var(--bdr);font-size:10px">🌿</div>
          <?php endif; ?>
          <div style="font-size:12px;color:var(--gd);font-weight:600"><?= sanitize($it['name']) ?> <span class="text-muted fw-normal">×<?= $it['quantity'] ?></span></div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="text-muted" style="font-size:12px">📍 <?= sanitize($o['delivery_address']) ?></div>
        <div class="font-serif fw-bold" style="font-size:18px;color:var(--gd)"><?= formatPrice($o['total_amount']) ?></div>
      </div>
    </div>

    <?php if($o['status']==='delivered'): ?>
    <div class="p-3 border-top" style="background:#fafffe">
      <div class="fw-bold mb-3" style="font-size:12px;color:var(--gd)">⭐ Rate your products</div>
      <div class="d-flex flex-column gap-3">
        <?php foreach($items as $it):
          $alreadyReviewed=in_array($it['product_id'],$reviewedIds);
          $existingReview=null;
          if($alreadyReviewed){$er=$pdo->prepare("SELECT * FROM reviews WHERE product_id=? AND order_id=? AND user_id=?");$er->execute([$it['product_id'],$o['id'],$_SESSION['user_id']]);$existingReview=$er->fetch();}
        ?>
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid var(--bdr)">
          <div class="fw-semibold mb-2" style="font-size:13px;color:var(--gd)"><?= sanitize($it['name']) ?></div>
          <?php if($alreadyReviewed && $existingReview): ?>
            <div class="d-flex align-items-center gap-1 mb-1">
              <?php for($s=1;$s<=5;$s++): ?><span style="font-size:18px;color:<?= $s<=$existingReview['rating']?'#f59e0b':'#d1d5db' ?>">★</span><?php endfor; ?>
              <span class="text-muted ms-1" style="font-size:11px">Your rating</span>
            </div>
            <?php if($existingReview['comment']): ?><div class="text-muted fst-italic" style="font-size:12px">"<?= sanitize($existingReview['comment']) ?>"</div><?php endif; ?>
            <div class="mt-2 fw-semibold" style="font-size:11px;color:var(--gl)">✅ Review submitted</div>
          <?php else: ?>
            <form method="POST">
              <input type="hidden" name="product_id" value="<?= $it['product_id'] ?>"/>
              <input type="hidden" name="order_id" value="<?= $o['id'] ?>"/>
              <div class="d-flex align-items-center gap-1 mb-2">
                <?php for($s=1;$s<=5;$s++): ?>
                <label style="cursor:pointer;font-size:24px;color:#d1d5db;transition:color .15s"
                       onmouseover="highlightStars(this,<?= $s ?>,'star-<?= $it['product_id'] ?>-<?= $o['id'] ?>')"
                       onmouseout="resetStars('star-<?= $it['product_id'] ?>-<?= $o['id'] ?>')">
                  <input type="radio" name="rating" value="<?= $s ?>" style="display:none"
                         onchange="setStars(this,<?= $s ?>,'star-<?= $it['product_id'] ?>-<?= $o['id'] ?>')" required/>
                  <span class="star-<?= $it['product_id'] ?>-<?= $o['id'] ?>">★</span>
                </label>
                <?php endfor; ?>
                <span class="text-muted ms-1" style="font-size:11px">Click to rate</span>
              </div>
              <textarea name="comment" rows="2" placeholder="Share your experience (optional)..." class="w-100 p-2 rounded-3" style="border:1.5px solid var(--bdr);font-family:var(--font);font-size:12px;resize:none;outline:none"></textarea>
              <button type="submit" name="submit_review" class="btn-green mt-2" style="padding:7px 18px;font-size:12px;border-radius:50px">Submit Review</button>
            </form>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endforeach; endif; ?>
</div>

<script>
function highlightStars(el,val,cls){document.querySelectorAll('.'+cls).forEach((s,i)=>s.style.color=i<val?'#f59e0b':'#d1d5db');}
function resetStars(cls){const c=document.querySelector('input[type=radio][name=rating]:checked');const v=c?parseInt(c.value):0;document.querySelectorAll('.'+cls).forEach((s,i)=>s.style.color=i<v?'#f59e0b':'#d1d5db');}
function setStars(el,val,cls){document.querySelectorAll('.'+cls).forEach((s,i)=>s.style.color=i<val?'#f59e0b':'#d1d5db');}
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
