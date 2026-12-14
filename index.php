<?php
$page = 'home'; $title = 'Find a home in Abeokuta';
require 'includes/header.php';
$props = get_properties();
$featured = array_slice($props, 0, 3);
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <h1>Find a place in Abeokuta that fits your life.</h1>
      <p class="lead">Houses, flats, shops and land, listed by people who walk every property before it goes online.</p>
    </div>
    <form class="search" action="listings.php" method="get" aria-label="Search properties">
      <h2>Search properties</h2>
      <label for="q">Area</label>
      <input id="q" name="q" type="text" placeholder="e.g. Kuto, Idi-Aba">
      <div class="row2">
        <div>
          <label for="listing">Buy or rent</label>
          <select id="listing" name="listing"><option value="">Either</option><option>Sale</option><option>Rent</option></select>
        </div>
        <div>
          <label for="type">Property type</label>
          <select id="type" name="type"><option value="">Any</option><option>House</option><option>Apartment</option><option>Land</option><option>Commercial</option></select>
        </div>
      </div>
      <label for="max">Highest price (₦)</label>
      <select id="max" name="max">
        <option value="">No limit</option><option value="1000000">1,000,000</option><option value="2000000">2,000,000</option>
        <option value="10000000">10,000,000</option><option value="40000000">40,000,000</option><option value="80000000">80,000,000</option>
      </select>
      <button class="btn" type="submit">Show matching properties</button>
    </form>
  </div>
  <svg class="skyline" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 120V80h60V50h50v40h40V30h60v60h50V60h70V20h50v70h60V70h80V40h60v50h50V55h70V25h60v60h60V65h70V35h50v60h60V75h50V50h60v70Z" fill="currentColor"/></svg>
</section>

<section class="section wrap">
  <div class="section-head">
    <h2>Featured properties</h2>
    <a href="listings.php">See all <?= count($props) ?> properties</a>
  </div>
  <div class="grid">
    <?php foreach ($featured as $p) { include 'includes/card.php'; } ?>
  </div>
</section>

<section class="section band">
  <div class="wrap two">
    <div>
      <h2>Buying or renting, in three steps</h2>
      <ol class="steps">
        <li><strong>Pick a property.</strong> Browse the listings and note the ones you like.</li>
        <li><strong>Request a viewing.</strong> Choose a date and we confirm a time with you.</li>
        <li><strong>Agree and move in.</strong> We handle the paperwork and explain every document.</li>
      </ol>
      <a class="btn" href="contact.php#process">Read the full process</a>
    </div>
    <div>
      <h2>What we do differently</h2>
      <ul class="plain">
        <li>Every listing has been visited and measured by our team.</li>
        <li>Prices are shown in naira, and rent is always stated per year.</li>
        <li>We tell you what is missing, such as a survey plan, before you pay for anything.</li>
      </ul>
    </div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
