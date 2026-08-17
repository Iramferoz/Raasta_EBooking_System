<?php
/**
 * verify.php
 * ---------------------------------------------------------
 * PHP STRUCTURE (not implemented):
 *   session_start();
 *   require_once __DIR__ . '/config/db.php';
 *
 *   $userId = $_GET['uid'] ?? null;
 *   $user   = $userId ? getUserById($pdo, $userId) : null;
 *   if (!$user) { header('Location: signup.php'); exit; }
 *
 *   $errors = [];
 *   if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['otp'])) {
 *       $submitted = implode('', $_POST['otp']);   // 6 fields -> single string
 *       $record    = getLatestOtp($pdo, $userId);
 *
 *       if (!$record || $record['expires_at'] < time())      $errors[] = 'This code has expired. Request a new one.';
 *       elseif ($record['attempts'] >= 5)                     $errors[] = 'Too many attempts. Request a new code.';
 *       elseif ($submitted !== $record['code'])               $errors[] = 'Incorrect code. Please try again.';
 *       else {
 *           markUserVerified($pdo, $userId);
 *           $_SESSION['user_id'] = $userId;
 *           header('Location: index.php?welcome=1'); exit;
 *       }
 *       incrementOtpAttempts($pdo, $userId);
 *   }
 *
 *   if (isset($_POST['resend'])) {
 *       $otp = generateOtp();
 *       storeOtp($pdo, $userId, $otp, 10);
 *       sendOtpEmail($user['email'], $otp);
 *   }
 * ---------------------------------------------------------
 */
$pageTitle = 'Verify your email — Raasta';
include 'includes/header.php';
?>

<div class="auth-wrap">
  <aside class="auth-side">
    <div class="auth-side-top">
      <a href="index.php" class="brand">
        <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4 30 Q10 10 20 10 Q30 10 36 30" stroke="#E7A33E" stroke-width="3" stroke-linecap="round" stroke-dasharray="1 7"/>
          <circle cx="4" cy="30" r="3.5" fill="#F2F5F1"/><circle cx="36" cy="30" r="3.5" fill="#F2F5F1"/>
          <path d="M14 30h12l-2.5-8h-7L14 30z" fill="#F2F5F1"/>
        </svg>
        <span class="brand-name">Raa<em>sta</em></span>
      </a>
    </div>
    <div class="auth-quote">
      <p>"One quick code and you're verified for life — no re-checking CNIC details every booking."</p>
      <span>— Raasta Support Team</span>
    </div>
    <div class="auth-route-line" aria-hidden="true"></div>
  </aside>

  <div class="auth-form-side">
    <div class="auth-card">
      <span class="eyebrow">Almost there</span>
      <h1>Verify your email</h1>
      <p class="lead" id="otpLead">We've sent a 6-digit code to <strong>jo••@example.com</strong>.</p>

      <div class="form-alert error" id="formAlert"><span>⚠</span><span id="formAlertText"></span></div>
      <div class="form-alert success" id="formSuccess"><span>✓</span><span>Verified! Redirecting you now…</span></div>

      <form id="otpForm" novalidate method="post" action="verify.php">
        <div class="field" id="field-otp">
          <label>Enter verification code</label>
          <div class="otp-row">
            <input type="text" inputmode="numeric" maxlength="1" name="otp[]" class="otp-box" required>
            <input type="text" inputmode="numeric" maxlength="1" name="otp[]" class="otp-box" required>
            <input type="text" inputmode="numeric" maxlength="1" name="otp[]" class="otp-box" required>
            <input type="text" inputmode="numeric" maxlength="1" name="otp[]" class="otp-box" required>
            <input type="text" inputmode="numeric" maxlength="1" name="otp[]" class="otp-box" required>
            <input type="text" inputmode="numeric" maxlength="1" name="otp[]" class="otp-box" required>
          </div>
          <span class="error-msg" style="display:block;margin-top:10px;">Enter the full 6-digit code sent to your email.</span>
        </div>

        <div class="otp-meta">
          <span id="resendTimer">Resend code in <strong>00:30</strong></span>
          <button type="button" id="resendBtn" disabled>Resend code</button>
        </div>

        <div class="auth-submit">
          <button type="submit" class="btn btn-primary btn-block btn-lg">Verify &amp; continue</button>
        </div>
      </form>

      <p class="auth-alt">Wrong email? <a href="signup.php">Go back and edit</a></p>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>