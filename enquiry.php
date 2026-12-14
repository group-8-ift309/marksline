<?php
$page = 'enquiry'; $title = 'Request a viewing';
require 'includes/header.php';

$properties = get_properties();
$errors = [];
$old = ['name'=>'','email'=>'','phone'=>'','property'=>(string)($_GET['property'] ?? ''),'type'=>'viewing','date'=>'','message'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) { $old[$k] = trim((string)($_POST[$k] ?? '')); }

    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        $errors['form'] = 'Your session expired. Please submit the form again.';
    }
    if (!empty($_POST['website'])) { // honeypot field, real visitors leave it empty
        $errors['form'] = 'We could not process this request.';
    }
    $len = mb_strlen($old['name']);
    if ($old['name'] === '') $errors['name'] = 'Enter your full name.';
    elseif ($len < 2 || $len > 80 || !preg_match("/^[\p{L}\s.'-]+$/u", $old['name'])) $errors['name'] = 'Use letters only, between 2 and 80 characters.';

    if ($old['email'] === '') $errors['email'] = 'Enter your email address.';
    elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address, like name@example.com.';

    if ($old['phone'] === '') $errors['phone'] = 'Enter a phone number we can call.';
    elseif (!preg_match('/^\+?[0-9][0-9\s-]{7,16}$/', $old['phone'])) $errors['phone'] = 'Use digits only, for example 0803 000 0000 or +234 803 000 0000.';

    $chosen = ctype_digit($old['property']) ? find_property((int)$old['property']) : null;
    if ($old['property'] === '') $errors['property'] = 'Choose the property you want to see.';
    elseif (!$chosen) $errors['property'] = 'That property is not on our list. Choose one from the menu.';

    if (!in_array($old['type'], ['viewing','info'], true)) $errors['type'] = 'Choose a request type.';

    if ($old['type'] === 'viewing') {
        if ($old['date'] === '') $errors['date'] = 'Pick the date you would like to view it.';
        else {
            $d = DateTime::createFromFormat('Y-m-d', $old['date']);
            $today = new DateTime('today');
            if (!$d || $d->format('Y-m-d') !== $old['date']) $errors['date'] = 'Enter a valid date.';
            elseif ($d < $today) $errors['date'] = 'Pick today or a later date.';
            elseif ($d > (clone $today)->modify('+60 days')) $errors['date'] = 'Pick a date within the next 60 days.';
            elseif ($d->format('w') === '0') $errors['date'] = 'We do not do viewings on Sundays. Pick another day.';
        }
    }
    if (mb_strlen($old['message']) > 500) $errors['message'] = 'Keep your note under 500 characters.';

    if (!$errors) {
        $ref = 'MK-' . strtoupper(bin2hex(random_bytes(3)));
        $row = ['reference'=>$ref,'name'=>$old['name'],'email'=>$old['email'],'phone'=>$old['phone'],
                'property_id'=>(int)$chosen['id'],'request_type'=>$old['type'],
                'preferred_date'=>$old['type']==='viewing' ? $old['date'] : null,'message'=>$old['message']];
        $saved = false;
        if ($pdo = db()) {
            try {
                $pdo->prepare('INSERT INTO enquiries (reference,name,email,phone,property_id,request_type,preferred_date,message)
                               VALUES (:reference,:name,:email,:phone,:property_id,:request_type,:preferred_date,:message)')->execute($row);
                $saved = true;
            } catch (Throwable $e) {}
        }
        if (!$saved) { // fallback when no database is running
            $saved = @file_put_contents(__DIR__.'/storage/enquiries.log', json_encode($row + ['created'=>date('c')]).PHP_EOL, FILE_APPEND|LOCK_EX) !== false;
        }
        if ($saved) {
            $_SESSION['flash'] = ['ref'=>$ref,'name'=>$old['name'],'title'=>$chosen['title'],'location'=>$chosen['location'],
                                  'type'=>$old['type'],'date'=>$old['date']];
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
            header('Location: enquiry.php?sent=1'); exit;
        }
        $errors['form'] = 'We could not save your request. Please try again or call us on ' . CONTACT_PHONE . '.';
    }
}

$flash = null;
if (isset($_GET['sent']) && !empty($_SESSION['flash'])) { $flash = $_SESSION['flash']; unset($_SESSION['flash']); }
?>
<section class="page-head"><div class="wrap">
  <h1>Request a viewing</h1>
  <p class="lead">Tell us which property you like. We reply within one working day to confirm a time.</p>
</div></section>

<section class="section wrap two">
<?php if ($flash): ?>
  <div class="notice ok" role="status">
    <h2>Request received, <?= e(strtok($flash['name'], ' ')) ?>.</h2>
    <p>Your reference is <strong><?= e($flash['ref']) ?></strong>.</p>
    <p><?= $flash['type']==='viewing'
        ? 'You asked to view <strong>'.e($flash['title']).'</strong> in '.e($flash['location']).' on <strong>'.e(date('l, j F Y', strtotime($flash['date']))).'</strong>. We will confirm the time by phone or email.'
        : 'You asked for more details on <strong>'.e($flash['title']).'</strong> in '.e($flash['location']).'. We will send them by email.' ?></p>
    <a class="btn" href="listings.php">Keep browsing</a>
  </div>
<?php else: ?>
  <form class="form" method="post" action="enquiry.php" novalidate data-validate>
    <?php if (isset($errors['form'])): ?><div class="notice err" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>
    <?php if ($errors && !isset($errors['form'])): ?><div class="notice err" role="alert">Fix the <?= count($errors) ?> highlighted <?= count($errors)===1?'field':'fields' ?> and send again.</div><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="hp" aria-hidden="true"><label>Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label></div>

    <?php
    function field_err($errors, $k) { return isset($errors[$k]) ? '<p class="err-msg" id="'.$k.'-err">'.e($errors[$k]).'</p>' : '<p class="err-msg" id="'.$k.'-err" hidden></p>'; }
    function inv($errors, $k) { return isset($errors[$k]) ? ' aria-invalid="true"' : ''; }
    ?>
    <div class="field">
      <label for="name">Full name</label>
      <input id="name" name="name" type="text" autocomplete="name" required value="<?= e($old['name']) ?>" aria-describedby="name-err"<?= inv($errors,'name') ?>>
      <?= field_err($errors,'name') ?>
    </div>
    <div class="row2">
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($old['email']) ?>" aria-describedby="email-err"<?= inv($errors,'email') ?>>
        <?= field_err($errors,'email') ?>
      </div>
      <div class="field">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="tel" autocomplete="tel" required value="<?= e($old['phone']) ?>" aria-describedby="phone-err"<?= inv($errors,'phone') ?>>
        <?= field_err($errors,'phone') ?>
      </div>
    </div>
    <div class="field">
      <label for="property">Property</label>
      <select id="property" name="property" required aria-describedby="property-err"<?= inv($errors,'property') ?>>
        <option value="">Choose a property</option>
        <?php foreach ($properties as $p): ?>
          <option value="<?= (int)$p['id'] ?>"<?= $old['property']===(string)$p['id']?' selected':'' ?>><?= e($p['title'].' - '.$p['location'].' ('.price_label($p).')') ?></option>
        <?php endforeach; ?>
      </select>
      <?= field_err($errors,'property') ?>
    </div>
    <fieldset class="field">
      <legend>What do you need?</legend>
      <label class="inline"><input type="radio" name="type" value="viewing" <?= $old['type']==='viewing'?'checked':'' ?>> Book a viewing</label>
      <label class="inline"><input type="radio" name="type" value="info" <?= $old['type']==='info'?'checked':'' ?>> Get more details only</label>
      <?= field_err($errors,'type') ?>
    </fieldset>
    <div class="field" id="date-field">
      <label for="date">Preferred viewing date</label>
      <input id="date" name="date" type="date" value="<?= e($old['date']) ?>" aria-describedby="date-hint date-err"<?= inv($errors,'date') ?>>
      <p class="hint" id="date-hint">Monday to Saturday, within the next 60 days.</p>
      <?= field_err($errors,'date') ?>
    </div>
    <div class="field">
      <label for="message">Anything we should know? <span class="opt">(optional)</span></label>
      <textarea id="message" name="message" rows="4" maxlength="500" aria-describedby="message-err"<?= inv($errors,'message') ?>><?= e($old['message']) ?></textarea>
      <?= field_err($errors,'message') ?>
    </div>
    <button class="btn" type="submit">Send viewing request</button>
  </form>
<?php endif; ?>
  <aside class="panel">
    <h2>Before you send</h2>
    <ul class="plain">
      <li>This form only requests a viewing. It does not reserve or sell a property.</li>
      <li>We only ask for contact details. Never send us bank details or ID numbers through this form.</li>
      <li>Need help now? Call <a href="tel:+234800000000"><?= e(CONTACT_PHONE) ?></a>.</li>
    </ul>
  </aside>
</section>
<?php require 'includes/footer.php'; ?>
