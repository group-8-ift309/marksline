<?php
$page = 'contact'; $title = 'Contact and how it works';
require 'includes/header.php';
?>
<section class="page-head"><div class="wrap">
  <h1>Contact us</h1>
  <p class="lead">Call, write or come by the office. We are happy to answer questions before you commit to anything.</p>
</div></section>
<section class="section wrap two">
  <div>
    <h2>Office details</h2>
    <dl class="details">
      <dt>Address</dt><dd>14 Ibara Road, Abeokuta, Ogun State</dd>
      <dt>Phone</dt><dd><a href="tel:+234800000000"><?= e(CONTACT_PHONE) ?></a></dd>
      <dt>Email</dt><dd><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></dd>
      <dt>Hours</dt><dd>Monday to Friday 8:30am to 5:30pm<br>Saturday 10am to 2pm<br>Closed on Sundays and public holidays</dd>
    </dl>
    <a class="btn" href="enquiry.php">Request a viewing</a>
  </div>
  <div class="map" role="img" aria-label="Simple sketch map showing the office on Ibara Road">
    <svg viewBox="0 0 400 260" aria-hidden="true">
      <rect width="400" height="260" fill="var(--stone)"/>
      <path d="M0 150 H400" stroke="#fff" stroke-width="22"/><path d="M230 0 V260" stroke="#fff" stroke-width="14"/>
      <text x="40" y="146" font-size="13" fill="#44525c" font-family="sans-serif">Ibara Road</text>
      <circle cx="262" cy="125" r="11" fill="var(--accent)"/><circle cx="262" cy="125" r="4" fill="var(--ink)"/>
      <text x="278" y="122" font-size="14" fill="var(--ink)" font-family="sans-serif" font-weight="700">Marksline</text>
    </svg>
  </div>
</section>

<section class="section band" id="process">
  <div class="wrap">
    <h2>How buying and renting works</h2>
    <div class="two">
      <div class="prose">
        <h3>Buying</h3>
        <ol class="steps">
          <li>Choose a property and request a viewing.</li>
          <li>Inspect it with one of our agents. Bring a trusted person if you can.</li>
          <li>We share the title documents and survey plan for your lawyer to check.</li>
          <li>Agree the price, sign the sale agreement and pay through a bank transfer to the seller's verified account.</li>
          <li>We help with registration and hand over the keys.</li>
        </ol>
      </div>
      <div class="prose">
        <h3>Renting</h3>
        <ol class="steps">
          <li>Choose a property and request a viewing.</li>
          <li>Tell us your move-in date and who will live there.</li>
          <li>Sign the tenancy agreement. Rent is paid yearly, plus agency and legal fees shown on the listing.</li>
          <li>We do a move-in check of the meter, water and fittings and hand over the keys.</li>
        </ol>
      </div>
    </div>
    <p class="hint">Fees and steps shown here are sample content for this student project.</p>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
