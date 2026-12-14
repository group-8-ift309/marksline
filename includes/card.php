<?php /** @var array $p */ ?>
<article class="card">
  <div class="card-img">
    <img src="assets/img/<?= e($p['image']) ?>" alt="<?= e($p['alt']) ?>" width="800" height="520" loading="lazy">
    <span class="tag tag-<?= strtolower(e($p['listing_type'])) ?>">For <?= e(strtolower($p['listing_type'])) ?></span>
  </div>
  <div class="card-body">
    <p class="price"><?= e(price_label($p)) ?></p>
    <h3><?= e($p['title']) ?></h3>
    <p class="loc"><?= e($p['location']) ?></p>
    <ul class="facts">
      <?php if ($p['bedrooms'] > 0): ?><li><?= (int)$p['bedrooms'] ?> bed</li><?php endif; ?>
      <?php if ($p['bathrooms'] > 0): ?><li><?= (int)$p['bathrooms'] ?> bath</li><?php endif; ?>
      <li><?= (int)$p['size_sqm'] ?> sqm</li>
      <li><?= e($p['type']) ?></li>
    </ul>
    <p class="desc"><?= e($p['description']) ?></p>
    <a class="btn btn-small" href="enquiry.php?property=<?= (int)$p['id'] ?>">Request a viewing</a>
  </div>
</article>
