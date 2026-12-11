<?php
// Server-side validation and safe output.
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

$fields = ['full_name', 'email', 'phone', 'dob', 'gender', 'course', 'qualification', 'address'];
$data = [];
$errors = [];

foreach ($fields as $field) {
    $data[$field] = clean($_POST[$field] ?? '');
    if ($data[$field] === '') {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
    }
}

if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (!preg_match('/^[0-9]{10}$/', $_POST['phone'] ?? '')) {
    $errors[] = 'Mobile number must contain exactly 10 digits.';
}
if (($_POST['agree'] ?? '') !== 'yes') {
    $errors[] = 'Please confirm the information is accurate.';
}

if ($errors) {
    http_response_code(400);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $errors ? 'Check your application' : 'Application submitted'; ?> | StudentConnect</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header"><div class="brand"><span class="brand-mark">SC</span><span>Student<span class="brand-light">Connect</span></span></div><span class="header-tag">ONLINE APPLICATION PORTAL</span></header>
<main class="result-wrap">
<?php if ($errors): ?>
  <section class="result-card">
    <div class="result-icon error-icon">!</div>
    <p class="eyebrow">NOT SUBMITTED</p><h1>Please check your details</h1>
    <p class="intro-copy">Some information needs your attention:</p>
    <ul class="error-list"><?php foreach ($errors as $error): ?><li><?php echo clean($error); ?></li><?php endforeach; ?></ul>
    <a class="submit-btn link-btn" href="index.php">Return to form <span>→</span></a>
  </section>
<?php else: ?>
  <section class="result-card">
    <div class="result-icon">✓</div>
    <p class="eyebrow">APPLICATION RECEIVED</p>
    <h1>Thank you, <?php echo $data['full_name']; ?>!</h1>
    <p class="intro-copy">Your application has been submitted successfully. Here is a copy of the information you provided.</p>
    <div class="success-banner"><strong>Submission successful</strong><span>Your details are displayed below.</span></div>
    <div class="details">
      <div><small>FULL NAME</small><strong><?php echo $data['full_name']; ?></strong></div>
      <div><small>EMAIL ADDRESS</small><strong><?php echo $data['email']; ?></strong></div>
      <div><small>MOBILE NUMBER</small><strong><?php echo $data['phone']; ?></strong></div>
      <div><small>DATE OF BIRTH</small><strong><?php echo $data['dob']; ?></strong></div>
      <div><small>GENDER</small><strong><?php echo $data['gender']; ?></strong></div>
      <div><small>PROGRAMME</small><strong><?php echo $data['course']; ?></strong></div>
      <div><small>HIGHEST QUALIFICATION</small><strong><?php echo $data['qualification']; ?></strong></div>
      <div class="detail-full"><small>ADDRESS</small><strong><?php echo nl2br($data['address']); ?></strong></div>
    </div>
    <div class="result-actions">
      <button type="button" id="printPreviewBtn" class="submit-btn print-btn">Print application <span>⎙</span></button>
      <a class="submit-btn link-btn" href="index.php">Submit another application <span>→</span></a>
    </div>
    <p class="privacy">Demo note: this project displays the submitted details but does not store them in a database.</p>
  </section>
<?php endif; ?>
</main>
<div id="printPreview" class="print-preview" role="dialog" aria-modal="true" aria-labelledby="printPreviewTitle" hidden>
  <div class="print-preview-shell">
    <div class="print-preview-toolbar">
      <strong id="printPreviewTitle">Print preview</strong>
      <div>
        <button type="button" id="closePrintPreview" class="preview-action preview-close">Close</button>
        <button type="button" id="confirmPrint" class="preview-action preview-print">Print</button>
      </div>
    </div>
    <div id="printPreviewDocument" class="print-preview-document"></div>
  </div>
</div>
<footer>© <?php echo date('Y'); ?> StudentConnect · Online Application Portal</footer>
<script src="script.js"></script>
</body></html>
