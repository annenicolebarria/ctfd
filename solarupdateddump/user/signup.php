<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up</title>

  <!-- SweetAlert2 CDN -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body, html {
      margin: 0;
      height: 100%;
      font-family: Arial, sans-serif;
    }

    .signup-container {
      background-image: url('../images/sky.jpg');
      background-size: cover;
      background-position: center;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .signup-box {
      background-color: rgba(255, 255, 255, 0.85);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      text-align: center;
      width: 300px;
      box-sizing: border-box;
    }

    .signup-box h2 {
      margin-bottom: 25px;
      color: #333;
    }

    .signup-box input[type="text"],
    .signup-box input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 20px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }

    .signup-btn {
      width: 100%;
      padding: 10px;
      margin-top: 15px;
      background-color: #8bc34a;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 20px;
      cursor: pointer;
    }

    .signup-btn:hover {
      background-color: #7cb342;
    }

    .signup-link {
      margin-top: 20px;
      font-size: 0.9em;
      color: #333;
    }

    .signup-link a {
      color: #8bc34a;
      text-decoration: none;
      font-weight: bold;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }
    /* SweetAlert2 minimalist small modal */
    .swal2-popup.swal2-minimalist {
      width: 270px !important;
      padding: 1.2em 1.2em 1em 1.2em !important;
      font-size: 0.95em;
      border-radius: 12px;
    }
    .swal2-title {
      font-size: 1.1em !important;
      margin-bottom: 0.5em !important;
    }
    .swal2-html-container, .swal2-content {
      font-size: 0.95em !important;
    }
  </style>
</head>
<body>

<?php
$success_message = '';
if (isset($_SESSION['register_success']) && $_SESSION['register_success'] === true) {
  $success_message = 'Register Successfully';
  unset($_SESSION['register_success']);
}
$error_message = '';
if (isset($_SESSION['message'])) {
  $error_message = $_SESSION['message'];
  unset($_SESSION['message']);
}
?>

<div class="signup-container">
  <div class="signup-box">
    <h2>Create an Account</h2>
    <form method="POST" action="register.php">
      <input type="text" name="name" placeholder="Name" required><br>
      <input type="text" name="username" placeholder="Username" required><br>
      <div class="input-group" style="position:relative;">
        <input type="password" id="password" name="password" placeholder="Password" required>
        <span class="toggle-password" id="togglePassword" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;">
          <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24"><path stroke="#555" stroke-width="2" d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z"/><circle cx="12" cy="12" r="3" stroke="#555" stroke-width="2"/></svg>
          <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" style="display:none;"><path stroke="#555" stroke-width="2" d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z"/><circle cx="12" cy="12" r="3" stroke="#555" stroke-width="2"/><line x1="4" y1="20" x2="20" y2="4" stroke="#555" stroke-width="2"/></svg>
        </span>
      </div>
      <div class="input-group" style="position:relative;">
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
        <span class="toggle-password" id="toggleConfirmPassword" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;">
          <svg id="eyeOpenConfirm" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24"><path stroke="#555" stroke-width="2" d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z"/><circle cx="12" cy="12" r="3" stroke="#555" stroke-width="2"/></svg>
          <svg id="eyeClosedConfirm" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" style="display:none;"><path stroke="#555" stroke-width="2" d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z"/><circle cx="12" cy="12" r="3" stroke="#555" stroke-width="2"/><line x1="4" y1="20" x2="20" y2="4" stroke="#555" stroke-width="2"/></svg>
        </span>
      </div>
      <button type="submit" class="signup-btn">Sign Up</button>
    </form>

    <div class="signup-link">
      Already have an account? <a href="/solarupdated/admin/login.php">Login</a>
    </div>
  </div>
</div>

<script>
  // Password show/hide toggle for signup
  function setupPasswordToggle(inputId, toggleId, eyeOpenId, eyeClosedId) {
    const input = document.getElementById(inputId);
    const toggle = document.getElementById(toggleId);
    const eyeOpen = document.getElementById(eyeOpenId);
    const eyeClosed = document.getElementById(eyeClosedId);
    let isVisible = false;
    if (toggle && eyeOpen && eyeClosed) {
      toggle.addEventListener('click', function () {
        isVisible = !isVisible;
        input.setAttribute('type', isVisible ? 'text' : 'password');
        eyeOpen.style.display = isVisible ? 'none' : 'inline';
        eyeClosed.style.display = isVisible ? 'inline' : 'none';
      });
    }
  }
  setupPasswordToggle('password', 'togglePassword', 'eyeOpen', 'eyeClosed');
  setupPasswordToggle('confirm_password', 'toggleConfirmPassword', 'eyeOpenConfirm', 'eyeClosedConfirm');
  // SweetAlert2 for registration success and error
  <?php if ($success_message): ?>
    Swal.fire({
      icon: 'success',
      title: 'Success',
      text: '<?= addslashes($success_message) ?>',
      showConfirmButton: false,
      timer: 1200,
      timerProgressBar: true,
      background: '#fff',
      color: '#222',
      width: 270,
      customClass: {
        popup: 'swal2-minimalist'
      }
    });
    setTimeout(function() { window.location.href = '/solarupdated/admin/login.php'; }, 1200);
  <?php endif; ?>

  <?php if ($error_message): ?>
    Swal.fire({
      icon: 'error',
      title: 'Sign Up Failed',
      text: '<?= addslashes($error_message) ?>',
      showConfirmButton: false,
      timer: 1500,
      timerProgressBar: true,
      background: '#fff',
      color: '#222',
      width: 270,
      customClass: {
        popup: 'swal2-minimalist'
      }
    });
  <?php endif; ?>
</script>

</body>
</html>
