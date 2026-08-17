<?php
/**
 * signup.php
 * ---------------------------------------------------------
 * PHP STRUCTURE (not implemented):
 *   session_start();
 *   require_once __DIR__ . '/config/db.php';
 *   $errors = [];
 *
 *   if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 *       $name     = trim($_POST['fullname']);
 *       $email    = trim($_POST['email']);
 *       $phone    = trim($_POST['phone']);
 *       $password = $_POST['password'];
 *       $confirm  = $_POST['confirm_password'];
 *
 *       if (strlen($name) < 3)                                   $errors[] = 'Enter your full name.';
 *       if (!filter_var($email, FILTER_VALIDATE_EMAIL))          $errors[] = 'Enter a valid email address.';
 *       if (!preg_match('/^03[0-9]{9}$/', $phone))               $errors[] = 'Enter a valid 11-digit Pakistani mobile number.';
 *       if (strlen($password) < 8)                               $errors[] = 'Password must be at least 8 characters.';
 *       if ($password !== $confirm)                              $errors[] = 'Passwords do not match.';
 *       if (emailExists($pdo, $email))                           $errors[] = 'An account with this email already exists.';
 *       if (!isset($_POST['terms']))                              $errors[] = 'You must accept the Terms & Conditions.';
 *
 *       if (empty($errors)) {
 *           $hash = password_hash($password, PASSWORD_DEFAULT);
 *           $userId = createUser($pdo, $name, $email, $phone, $hash);   // is_verified = 0
 *           $otp = generateOtp();                                       // 6 digits
 *           storeOtp($pdo, $userId, $otp, $expiresInMinutes = 10);
 *           sendOtpEmail($email, $otp);   // OTP is sent to the user's email address
 *           header('Location: verify.php?uid=' . $userId); exit;
 *       }
 *   }
 * ---------------------------------------------------------
 */
$pageTitle = 'Create your account — Raasta';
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
      <p>"Create an account once — every route, every ticket, every receipt lives in one place after that."</p>
      <span>— Raasta Support Team</span>
    </div>
    <div class="auth-route-line" aria-hidden="true"></div>
  </aside>

  <div class="auth-form-side">
    <div class="auth-card">
      <span class="eyebrow">Get started</span>
      <h1>Create your account</h1>
      <p class="lead">Takes under a minute — you'll verify your email address next.</p>

      <div class="form-alert error" id="formAlert"><span>⚠</span><span id="formAlertText"></span></div>

      <form id="signupForm" novalidate method="post" action="signup.php">
        <div class="field" id="field-fullname">
          <label for="fullname">Full name</label>
          <div class="input-wrap">
            <input type="text" id="fullname" name="fullname" placeholder="As on your CNIC" autocomplete="name">
          </div>
          <span class="error-msg">Enter your full name (at least 3 characters).</span>
        </div>

        <div class="field-row">
          <div class="field" id="field-email">
            <label for="email">Email address</label>
            <div class="input-wrap">
              <input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email">
            </div>
            <span class="error-msg">Enter a valid email address. Your OTP will be sent here.</span>
          </div>
          <div class="field" id="field-phone">
            <label for="phone">Mobile number</label>
            <div class="input-wrap">
              <input type="tel" id="phone" name="phone" placeholder="03xxxxxxxxx" autocomplete="tel" maxlength="11">
            </div>
            <span class="error-msg">Enter a valid 11-digit number, e.g. 03001234567.</span>
          </div>
        </div>

        <div class="field" id="field-cnic">
          <label for="cnic">CNIC number</label>
          <div class="input-wrap">
            <input type="text" id="cnic" name="cnic" placeholder="42101-1234567-1" maxlength="15">
          </div>
          <span class="hint" id="cnicHint">Used to verify your identity when boarding — format: 42101-1234567-1</span>
          <span class="error-msg">Enter a valid 13-digit CNIC in the format 00000-0000000-0.</span>
        </div>

        <div class="field" id="field-password">
          <label for="password">Password</label>
          <div class="input-wrap">
            <input type="password" id="password" name="password" placeholder="At least 8 characters" autocomplete="new-password">
            <button type="button" class="toggle-pass" data-target="password">SHOW</button>
          </div>
          <div class="pass-strength" id="passStrength"><i></i><i></i><i></i><i></i></div>
          <span class="error-msg">Password must be at least 8 characters, with a number and a letter.</span>
        </div>

        <div class="field" id="field-confirm">
          <label for="confirm_password">Confirm password</label>
          <div class="input-wrap">
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" autocomplete="new-password">
            <button type="button" class="toggle-pass" data-target="confirm_password">SHOW</button>
          </div>
          <span class="error-msg">Passwords do not match.</span>
        </div>

        <div class="field" id="field-terms">
          <div class="check-row" style="margin-top:6px;">
            <input type="checkbox" id="terms" name="terms">
            <label for="terms">I agree to Raasta's <a href="terms.php">Terms &amp; Conditions</a> and <a href="privacy.php">Privacy Policy</a>, including CNIC verification at boarding.</label>
          </div>
          <span class="error-msg">You must accept the Terms &amp; Conditions to continue.</span>
        </div>

        <div class="auth-submit">
          <button type="submit" class="btn btn-primary btn-block btn-lg">Create account</button>
        </div>
      </form>

      <p class="auth-alt">Already have an account? <a href="signin.php">Sign in</a></p>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>