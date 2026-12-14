<?php
$page = 'listings'; $title = 'Properties for sale and rent';
require 'includes/header.php';

$q = trim($_GET['q'] ?? '');
$listing = in_array($_GET['listing'] ?? '', ['Sale','Rent'], true) ? $_GET['listing'] : '';
$type = in_array($_GET['type'] ?? '', ['House','Apartment','Land','Commercial'], true) ? $_GET['type'] : '';
$max = ctype_digit((string)($_GET['max'] ?? '')) ? (int)$_GET['max'] : 0;

$results = array_filter(get_properties(), function ($p) use ($q, $listing, $type, $max) {
    if ($q !== '' && stripos($p['location'].' '.$p['title'], $q) === false) return false;
    if ($listing && $p['listing_type'] !== $listing) return false;
    if ($type && $p['type'] !== $type) return false;
    if ($max && (int)$p['price'] > $max) return false;
    return true;
});
?>
<section class="page-head"><div class="wrap">
  <h1>Properties</h1>
  <p class="lead">Rent is quoted per year. Prices are in naira.</p>
</div></section>
<section class="section wrap">
  <form class="filters" method="get" action="listings.php" aria-label="Filter properties">
    <div><label for="fq">Area</label><input id="fq" name="q" value="<?= e($q) ?>" placeholder="Any area"></div>
    <div><label for="fl">Buy or rent</label>
      <select id="fl" name="listing"><option value="">Either</option><?php foreach (['Sale','Rent'] as $o): ?><option<?= $listing===$o?' selected':'' ?>><?= $o ?></option><?php endforeach; ?></select></div>
    <div><label for="ft">Type</label>
      <select id="ft" name="type"><option value="">Any</option><?php foreach (['House','Apartment','Land','Commercial'] as $o): ?><option<?= $type===$o?' selected':'' ?>><?= $o ?></option><?php endforeach; ?></select></div>
    <div><label for="fm">Highest price (₦)</label>
      <input id="fm" name="max" type="number" min="0" step="100000" value="<?= $max ?: '' ?>" placeholder="No limit"></div>
    <button class="btn" type="submit">Apply filters</button>
  </form>

  <p class="count" role="status"><?= count($results) ?> <?= count($results) === 1 ? 'property' : 'properties' ?> found</p>
  <?php if ($results): ?>
    <div class="grid"><?php foreach ($results as $p) { include 'includes/card.php'; } ?></div>
  <?php else: ?>
    <div class="empty"><p>No property matches those filters. Try a different area or remove the price limit.</p><a class="btn" href="listings.php">Clear filters</a></div>
  <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
