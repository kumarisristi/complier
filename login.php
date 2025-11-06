<?php
session_start();

// Dummy database array (testing ke liye)
if (!isset($_SESSION['users'])) {
  $_SESSION['users'] = [
    "demo@codecompiler.com" => ["name" => "Demo User", "password" => "Demo@12345"]
  ];
}

$success = "";
$error = "";

// SIGNUP
if (isset($_POST['action']) && $_POST['action'] === 'signup') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  if (isset($_SESSION['users'][$email])) {
    $error = "⚠️ Account already exists!";
  } else {
    $_SESSION['users'][$email] = ["name" => $name, "password" => $password];
    $success = "✅ Account created successfully! Please log in.";
  }
}

// LOGIN
if (isset($_POST['action']) && $_POST['action'] === 'login') {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  if (isset($_SESSION['users'][$email]) && $_SESSION['users'][$email]['password'] === $password) {
    $_SESSION['user'] = $_SESSION['users'][$email]['name'];
  } else {
    $error = "❌ Invalid Email or Password!";
  }
}

// LOGOUT
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CodeCompiler Auth</title>
<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f6fa;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  .box {
    width: 360px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    padding: 25px;
    text-align: center;
  }
  h2 {
    color: #333;
  }
  input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
  }
  button {
    width: 100%;
    padding: 10px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
  }
  button:hover {
    background: #2563eb;
  }
  .toggle {
    color: #3b82f6;
    text-decoration: none;
  }
  .error { color: red; }
  .success { color: green; }
  .google-btn {
    width: 100%;
    border: 1px solid #ddd;
    background: white;
    border-radius: 5px;
    padding: 8px;
    cursor: pointer;
    font-weight: bold;
  }
  .google-btn img {
    width: 18px;
    vertical-align: middle;
    margin-right: 8px;
  }
  .cloudflare {
    margin: 10px 0;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
  }
</style>
</head>
<body>

<?php if (!isset($_SESSION['user'])): ?>
  <div class="box">
     <img src="<?php echo 'assets/ccc.png'; ?>" width="50" alt="logo">
    <br><br>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>

    <?php if (!isset($_GET['signup'])): ?>
      <!-- LOGIN FORM -->
      <button class="google-btn">
        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"> Sign in with Google
      </button>
      <p>or login with email & password</p>

      <form method="POST">
        <input type="hidden" name="action" value="login">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="cloudflare">
          <span>✅ Success!</span>
          <span><img src="https://www.cloudflare.com/favicon.ico" width="18"> Cloudflare</span>
        </div>

        <button type="submit">LOGIN</button>
      </form>

      <p>New to CodeCompiler? <a class="toggle" href="?signup=1">Sign Up</a></p>

    <?php else: ?>
      <!-- SIGNUP FORM -->
      <button class="google-btn">
        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"> Sign in with Google
      </button>
      <p>Create new account.</p>

      <form method="POST">
        <input type="hidden" name="action" value="signup">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="cloudflare">
          <span>✅ Success!</span>
          <span><img src="https://www.cloudflare.com/favicon.ico" width="18"> Cloudflare</span>
        </div>

        <button type="submit">SIGN UP</button>
      </form>

      <p>Already signed up? <a class="toggle" href="login.php">Login</a></p>
    <?php endif; ?>
  </div>

<?php else: ?>
  <!-- DASHBOARD -->
  <div class="box">
    <h2>Welcome, <?php echo $_SESSION['user']; ?> 🎉</h2>
    <p class="success">You are successfully logged in!</p>
    <form method="GET">
      <button type="submit" name="logout" value="1">Logout</button>
    </form>
  </div>
<?php endif; ?>

</body>
</html>
