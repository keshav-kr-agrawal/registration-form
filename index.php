<?php
declare(strict_types=1);

/**
 * Registration form (frontend only).
 *
 * One page: shows the form, validates it on the server, and shows a success
 * state. Nothing is stored yet. To wire a real submit, edit
 * deliver_registration() near the bottom of this file.
 */

session_start();

const MIN_SECONDS_BETWEEN_SUBMITS = 5;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function phone_digits(string $value): string
{
    return preg_replace('/[^0-9]/', '', $value) ?? '';
}

/**
 * @return array<string, string> field => message
 */
function validate_registration(array $input): array
{
    $errors = [];

    $name = $input['name'];
    if ($name === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (text_length($name) < 2 || text_length($name) > 80) {
        $errors['name'] = 'Your name should be between 2 and 80 characters.';
    } elseif (!preg_match("/^[\p{L}\p{M}][\p{L}\p{M}\s.'-]*$/u", $name)) {
        $errors['name'] = 'Use letters, spaces, apostrophes or hyphens only.';
    }

    $email = $input['email'];
    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (text_length($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'That email address does not look right.';
    }

    $phone = $input['phone'];
    if ($phone === '') {
        $errors['phone'] = 'Please enter your phone number.';
    } else {
        $digits = phone_digits($phone);
        if (strlen($digits) < 10 || strlen($digits) > 15) {
            $errors['phone'] = 'Enter a phone number with 10 to 15 digits.';
        }
    }

    $college = $input['college'];
    if ($college === '') {
        $errors['college'] = 'Please enter your college or institution.';
    } elseif (text_length($college) < 2 || text_length($college) > 120) {
        $errors['college'] = 'Keep the college name between 2 and 120 characters.';
    }

    return $errors;
}

/**
 * Placeholder for the real submit.
 *
 * Right now it only writes to the server log so the flow can be tested end to
 * end. Replace the body with your own code when you have somewhere to send the
 * entry: insert into a database, send an email, or post to an API or a sheet.
 */
function deliver_registration(array $data): bool
{
    error_log('[registration] ' . json_encode($data, JSON_UNESCAPED_SLASHES));

    return true;
}

$fields = ['name' => '', 'email' => '', 'phone' => '', 'college' => ''];
$errors = [];
$submitted = false;
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], (string) $token)) {
        $errors['form'] = 'Your session expired. Please submit the form again.';
    }

    // Honeypot: a field people cannot see, so only bots fill it in.
    if (trim((string) ($_POST['website'] ?? '')) !== '') {
        $errors['form'] = 'Your session expired. Please submit the form again.';
    }

    $last = (int) ($_SESSION['last_submit'] ?? 0);
    if (!isset($errors['form']) && $last > 0 && (time() - $last) < MIN_SECONDS_BETWEEN_SUBMITS) {
        $errors['form'] = 'Give it a few seconds and try again.';
    }

    foreach ($fields as $key => $_) {
        $raw = $_POST[$key] ?? '';
        $fields[$key] = is_string($raw) ? trim($raw) : '';
    }

    if (!isset($errors['form'])) {
        $errors = validate_registration($fields);
    }

    if ($errors === []) {
        $_SESSION['last_submit'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        if (deliver_registration($fields)) {
            $submitted = true;
        } else {
            $errors['form'] = 'Something went wrong on our side. Please try again.';
        }
    }
}

$title = $submitted ? 'You are registered' : 'Register';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title><?= e($title) ?></title>
<meta name="description" content="Registration form">
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="shell">
<?php if ($submitted): ?>
  <section class="card card--done" aria-live="polite">
    <div class="tick" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
    </div>
    <h1>You are registered</h1>
    <p class="lede">
      Thanks, <?= e($fields['name']) ?>. We have your details and will be in touch at
      <strong><?= e($fields['email']) ?></strong>.
    </p>
    <dl class="summary">
      <div><dt>Phone</dt><dd><?= e($fields['phone']) ?></dd></div>
      <div><dt>College</dt><dd><?= e($fields['college']) ?></dd></div>
    </dl>
    <a class="button button--ghost" href="./">Register someone else</a>
  </section>
<?php else: ?>
  <section class="card">
    <p class="eyebrow">Registration</p>
    <h1>Save your seat</h1>
    <p class="lede">Four details and you are in. It takes about thirty seconds.</p>

    <?php if (isset($errors['form'])): ?>
      <div class="alert" role="alert"><?= e($errors['form']) ?></div>
    <?php elseif ($notice !== ''): ?>
      <div class="alert alert--info" role="status"><?= e($notice) ?></div>
    <?php endif; ?>

    <form method="post" action="./" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

      <div class="field">
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" autocomplete="name" required
               value="<?= e($fields['name']) ?>"
               <?php if (isset($errors['name'])): ?>aria-invalid="true" aria-describedby="name-error"<?php endif; ?>>
        <?php if (isset($errors['name'])): ?><p class="error" id="name-error"><?= e($errors['name']) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" inputmode="email" autocomplete="email" required
               value="<?= e($fields['email']) ?>"
               <?php if (isset($errors['email'])): ?>aria-invalid="true" aria-describedby="email-error"<?php endif; ?>>
        <?php if (isset($errors['email'])): ?><p class="error" id="email-error"><?= e($errors['email']) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required
               placeholder="+91 98765 43210"
               value="<?= e($fields['phone']) ?>"
               <?php if (isset($errors['phone'])): ?>aria-invalid="true" aria-describedby="phone-error"<?php endif; ?>>
        <?php if (isset($errors['phone'])): ?><p class="error" id="phone-error"><?= e($errors['phone']) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="college">College</label>
        <input id="college" name="college" type="text" autocomplete="organization" required
               placeholder="Your institution"
               value="<?= e($fields['college']) ?>"
               <?php if (isset($errors['college'])): ?>aria-invalid="true" aria-describedby="college-error"<?php endif; ?>>
        <?php if (isset($errors['college'])): ?><p class="error" id="college-error"><?= e($errors['college']) ?></p><?php endif; ?>
      </div>

      <div class="hp" aria-hidden="true">
        <label for="website">Website</label>
        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
      </div>

      <button class="button" type="submit">Register</button>
      <p class="fineprint">By registering you agree to be contacted about this event.</p>
    </form>
  </section>
<?php endif; ?>
</main>
<script src="app.js" defer></script>
</body>
</html>
