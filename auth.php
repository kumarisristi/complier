<?php
session_start();
require 'db.php'; // Include your database connection

$errors = [];
$success = "";
$mode = $_POST['action'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---------------- SIGNUP ----------------
    if ($mode === 'signup') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        if ($name === '' || $email === '' || $password === '') {
            $errors[] = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Enter valid email.";
        } else {
            // Check if email exists
            $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $errors[] = "Email already registered.";
            } else {
                // Insert user
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $hash]);
                $success = "Account created! Please login.";
            }
        }
    }

    // ---------------- LOGIN ----------------
    if ($mode === 'login') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php"); // Redirect after login
            exit;
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login / Signup</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }

  body {
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    overflow:hidden;
  }

  /* Background Shapes */
  .shape { position:absolute; border-radius:50%; opacity:0.25; filter: blur(60px);}
  .shape.one { width:200px; height:200px; background:#ff6a00; top:5%; left:10%; }
  .shape.two { width:250px; height:250px; background:#ff006a; bottom:5%; right:10%; }
  .shape.three { width:150px; height:150px; background:#00ffe0; top:60%; left:5%; }

  /* Glass Card */


.container {
    position: relative;
    z-index: 1;
    width: 400px;
    padding: 40px 30px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border-radius: 40px 10px 40px 10px; /* makes the corners more asymmetric & bent */
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    color: #fff;

    /* optional for more organic bending */
    clip-path: polygon(
        0% 0%, 100% 0%, 
        100% 85%, 85% 100%, 
        0% 100%, 0% 15%
    );
    transition: transform 0.3s ease;
}

.container:hover {
    transform: rotate(-1deg) scale(1.02); /* subtle tilt on hover for 3D effect */
}










  /* Tabs */
  .tabs {
    display:flex;
    margin-bottom:25px;
    border-bottom:2px solid rgba(255,255,255,0.2);
  }
  .tabs button {
    flex:1;
    padding:12px;
    border:none;
    background:none;
    cursor:pointer;
    font-weight:600;
    color: rgba(255,255,255,0.7);
    font-size:16px;
    transition:0.3s;
  }
  .tabs button.active { color:#fff; border-bottom:3px solid #fff; }

  /* Forms */
  .form { display:none; animation:fade 0.3s ease; }
  .form.active { display:block; }
  @keyframes fade { from{opacity:0;} to{opacity:1;} }

  .input { width:100%; padding:12px 15px; margin-top:10px; border-radius:10px; border:none; outline:none; background: rgba(255,255,255,0.15); color:#fff; font-size:15px; transition:0.3s;}
  .input::placeholder { color:#bcd0ff; }
  .input:focus { background: rgba(255,255,255,0.25); }

  .forgot { display:block; text-align:right; font-size:13px; margin-top:5px; color:#bcd0ff; text-decoration:none; }
  .forgot:hover { text-decoration:underline; }

  .submit { width:100%; padding:12px; border:none; border-radius:10px; margin-top:20px; font-size:16px; font-weight:600; cursor:pointer; background: linear-gradient(135deg, #667eea, #764ba2); transition:0.4s; box-shadow:0 5px 20px rgba(0,0,0,0.3);}
  .submit:hover { transform: scale(1.05); box-shadow:0 10px 25px rgba(0,0,0,0.5); }

  .or { position:relative; margin:15px 0; font-size:14px; color:#cfd9ff; }
  .or::before, .or::after { content:""; position:absolute; top:50%; width:30%; height:1px; background: rgba(255,255,255,0.3);}
  .or::before { left:10%; } .or::after { right:10%; }

  .social-login { display:flex; justify-content:center; gap:15px; }
  .social-login button { width:45px; height:45px; border:none; border-radius:10px; background:#fff; color:#764ba2; font-size:18px; cursor:pointer; transition:0.3s; box-shadow:0 4px 15px rgba(0,0,0,0.2);}
  .social-login button:hover { transform: scale(1.15); }

  .register { margin-top:18px; font-size:13px; color:#cfd9ff; }
  .register a { color:#fff; font-weight:600; text-decoration:none; }
  .register a:hover { text-decoration:underline; }

  .msg { color:red; margin-bottom:10px; }
  .success { color:green; }

  @media(max-width:450px){ .container{ width:90%; padding:30px; } }
</style>
</head>
<body>

<!-- Background Shapes -->
<div class="shape one"></div>
<div class="shape two"></div>
<div class="shape three"></div>

<!-- Glass Card -->
<div class="container">
  <div class="tabs">
    <button id="loginTab" class="active" onclick="showForm('login')">Login</button>
    <button id="signupTab" onclick="showForm('signup')">Sign Up</button>
  </div>

  <!-- PHP Messages -->
  <?php if(!empty($errors)): ?>
    <div class="msg"><?=implode('<br>', array_map('htmlspecialchars', $errors))?></div>
  <?php elseif($success): ?>
    <div class="msg success"><?=htmlspecialchars($success)?></div>
  <?php endif; ?>

  <!-- LOGIN FORM -->
  <form method="post" class="form active" id="loginForm">
    <input type="hidden" name="action" value="login">
    <input class="input" type="email" name="email" placeholder="Email" required>
    <input class="input" type="password" name="password" placeholder="Password" required>
    <a href="#" class="forgot">Forgot Password?</a>
    <button class="submit" type="submit">Login</button>
  </form>

  <!-- SIGNUP FORM -->
  <form method="post" class="form" id="signupForm">
    <input type="hidden" name="action" value="signup">
    <input class="input" type="text" name="name" placeholder="Full Name" required>
    <input class="input" type="email" name="email" placeholder="Email" required>
    <input class="input" type="password" name="password" placeholder="Password" required>
    <button class="submit" type="submit">Create Account</button>
  </form>

  <div class="or">or continue with</div>
  <div class="social-login">
    <button><i class="fa-brands fa-google"></i></button>
    <button><i class="fa-brands fa-github"></i></button>
    <button><i class="fa-brands fa-linkedin"></i></button>
  </div>

  <div class="register">
    Don’t have an account yet? <a href="#" onclick="showForm('signup')">Register for free</a>
  </div>
</div>

<script>
function showForm(which){
  document.getElementById('loginForm').classList.remove('active');
  document.getElementById('signupForm').classList.remove('active');
  document.getElementById('loginTab').classList.remove('active');
  document.getElementById('signupTab').classList.remove('active');

  if(which==='signup'){
    document.getElementById('signupForm').classList.add('active');
    document.getElementById('signupTab').classList.add('active');
  } else {
    document.getElementById('loginForm').classList.add('active');
    document.getElementById('loginTab').classList.add('active');
  }
}
</script>

</body>
</html>
