<?php
/**
 * signin.php
 * ---------------------------------------------------------
 * PHP STRUCTURE (not implemented):
 *   session_start();
 *   require_once __DIR__ . '/config/db.php';
 *   $errors = [];
 *
 *   if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 *       $identifier = trim($_POST['identifier']);   // email or phone
 *       $password   = $_POST['password'];
 *
 *       if (!validateIdentifier($identifier)) $errors[] = 'Enter a valid email or phone number.';
 *       if (strlen($password) < 8)            $errors[] = 'Incorrect email/phone or password.';
 *
 *       if (empty($errors)) {
 *           $user = findUserByIdentifier($pdo, $identifier);
 *           if ($user && password_verify($password, $user['password_hash'])) {
 *               if (!$user['is_verified']) { header('Location: verify.php?uid=' . $user['id']); exit; }
 *               $_SESSION['user_id'] = $user['id'];
 *               header('Location: index.php'); exit;
 *           } else {
 *               $errors[] = 'Incorrect email/phone or password.';
 *           }
 *       }
 *   }
 * ---------------------------------------------------------
 */
$pageTitle = 'Sign in — Raasta';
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
      <p>"Booked my seat to Muzaffarabad on the bus, boarded with just my CNIC. No counter, no agent."</p>
      <span>— Ayesha K., frequent traveller, Islamabad</span>
    </div>
    <div class="auth-route-line" aria-hidden="true"></div>
  </aside>

  <div class="auth-form-side">
    <div class="auth-card">
      <span class="eyebrow">Welcome back</span>
      <h1>Sign in to Raasta</h1>
      <p class="lead">Enter your details to view your bookings and tickets.</p>

      <div class="form-alert error" id="formAlert"><span>⚠</span><span id="formAlertText"></span></div>

      <form id="signinForm" novalidate method="post" action="signin.php">
        <div class="field" id="field-identifier">
          <label for="identifier">Email or phone number</label>
          <div class="input-wrap">
            <input type="text" id="identifier" name="identifier" placeholder="you@example.com or 03xxxxxxxxx" autocomplete="username">
          </div>
          <span class="error-msg">Enter a valid email address or an 11-digit Pakistani phone number.</span>
        </div>

        <div class="field" id="field-password">
          <label for="password">Password</label>
          <div class="input-wrap">
            <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password">
            <button type="button" class="toggle-pass" data-target="password">SHOW</button>
          </div>
          <span class="error-msg">Enter your password to continue.</span>
        </div>

        <div class="check-row">
          <label style="display:flex;align-items:center;gap:8px;flex:1;">
            <input type="checkbox" name="remember"> Keep me signed in
          </label>
          <a href="forgot-password.php" style="white-space:nowrap;">Forgot password?</a>
        </div>

        <div class="auth-submit">
          <button type="submit" class="btn btn-primary btn-block btn-lg">Sign in</button>
        </div>
      </form>

      <div class="divider-or">or continue with</div>
      <div style="display:flex;gap:12px;">
        <button class="btn btn-ghost btn-block" type="button">Google</button>
        <button class="btn btn-ghost btn-block" type="button">WhatsApp OTP</button>
      </div>

      <p class="auth-alt">New to Raasta? <a href="signup.php">Create an account</a></p>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
