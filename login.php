<?php
session_start();

// --- 1. DATABASE CONNECTION ---
$host = 'localhost';
$db   = 'cloudkitch'; // Confirmed from your test.php
$user = 'root'; 
$pass = ''; 
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// --- 2. SIGNUP LOGIC ---
if (isset($_POST['signup_action'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role  = mysqli_real_escape_string($conn, $_POST['role']);
    $pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $message = "Email already registered! 📧";
    } else {
        $sql = "INSERT INTO users (full_name, email, password, role) VALUES ('$name', '$email', '$pass', '$role')";
        if ($conn->query($sql)) {
            $message = "Account created! Please login now. 🎉";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

// --- 3. LOGIN LOGIC ---
if (isset($_POST['login_action'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        if (password_verify($password, $user_data['password'])) {
            $_SESSION['user_name'] = $user_data['full_name'];
            $_SESSION['user_role'] = $user_data['role'];
            $message = "Welcome back, " .  $_SESSION['user_role'] . "! 🍽️";
             if ($user_data['role'] === 'chef') {
            header("Location: kitchen.php");
        } else {
            header("Location: index.php");
        }

        exit();
        //    header("Location: index.php");
        } else {
            $message = "Wrong password! 🔑";
        }
    } else {
        $message = "No account found! ❌";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>CloudKitch | Login</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --orange: #ff6b2b; --orange-dark: #e85520; --cream: #fdf8f3;
        --brown: #3d1f0d; --brown-light: #7a4528; --text: #2d1a0e;
        --muted: #a07a60; --white: #ffffff;
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html, body { height:100%; font-family:'DM Sans',sans-serif; background:var(--cream); overflow-x:hidden; }
    .bg-layer { position:fixed; inset:0; z-index:0; background:linear-gradient(160deg,#fff5eb 0%,#fde8d0 55%,#f5d9bc 100%); }
    .blob { position:absolute; border-radius:50%; filter:blur(60px); opacity:0.5; animation:drift 12s ease-in-out infinite alternate; }
    .blob1 { width:300px; height:300px; background:#ffb87a; top:-80px; left:-80px; }
    .blob2 { width:220px; height:220px; background:#ff8c42; bottom:-40px; right:-50px; }
    @keyframes drift { from{transform:translate(0,0) scale(1);} to{transform:translate(20px,15px) scale(1.1);} }
    .float-food { position:fixed; font-size:1.8rem; opacity:0.12; animation:floatUp 18s linear infinite; z-index:0; pointer-events:none; }
    @keyframes floatUp { 0%{transform:translateY(110vh) rotate(0deg);opacity:0;} 8%{opacity:0.12;} 92%{opacity:0.12;} 100%{transform:translateY(-10vh) rotate(360deg);opacity:0;} }
    .page { position:relative; z-index:1; min-height:100dvh; display:flex; flex-direction:column; }
    .hero { background:linear-gradient(160deg,#3d1f0d 0%,#7a3b18 55%,#c0622a 100%); padding:52px 24px 36px; position:relative; overflow:hidden; }
    .logo { font-family:'Playfair Display',serif; font-size:2rem; font-weight:900; color:var(--white); }
    .logo span { color:#ffb87a; }
    .hero-text h2 { font-family:'Playfair Display',serif; font-size:1.55rem; color:var(--white); line-height:1.25; margin-top:15px; }
    .card { background:var(--white); border-radius:28px 28px 0 0; margin-top:-28px; flex:1; padding:28px 24px 40px; box-shadow:0 -8px 40px rgba(0,0,0,0.1); }
    .tabs { display:flex; gap:5px; background:#f3ece4; border-radius:14px; padding:5px; margin-bottom:24px; }
    .tabs button { flex:1; padding:11px 0; border:none; background:none; border-radius:10px; cursor:pointer; color:var(--muted); font-weight:500; }
    .tabs button.active { background:var(--white); color:var(--orange); font-weight:600; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
    .panel { display:none; flex-direction:column; gap:14px; }
    .panel.active { display:flex; }
    .field { display:flex; flex-direction:column; gap:5px; }
    .field label { font-size:0.72rem; font-weight:600; color:var(--brown-light); text-transform:uppercase; }
    .field input, .field select { width:100%; padding:13px 14px; border:1.5px solid #e8ddd4; border-radius:12px; font-family:'DM Sans',sans-serif; outline:none; }
    .field input:focus { border-color:var(--orange); }
    .cta { width:100%; padding:15px; border:none; border-radius:14px; background:linear-gradient(135deg,var(--orange),var(--orange-dark)); color:white; font-weight:600; cursor:pointer; margin-top:10px; }
    .toast { position:fixed; bottom:24px; left:50%; transform:translateX(-50%) translateY(100px); background:var(--brown); color:white; padding:12px 22px; border-radius:40px; transition:0.4s; opacity:0; z-index:1000; }
    .toast.show { transform:translateX(-50%) translateY(0); opacity:1; }
</style>
</head>
<body>

<div class="bg-layer"><div class="blob blob1"></div><div class="blob blob2"></div></div>
<div id="floaters"></div>

<div class="toast <?php if($message != "") echo 'show'; ?>" id="toast"><?php echo $message; ?></div>

<div class="page">
    <div class="hero">
        <div class="logo">Cloud<span>Kitch</span></div>
        <div class="hero-text">
            <h2>Taste the<br>cloud kitchen difference.</h2>
        </div>
    </div>

    <div class="card">
        <div class="tabs">
            <button class="active" id="tabLoginBtn">Login</button>
            <button id="tabSignupBtn">Sign Up</button>
        </div>

        <form method="POST" class="panel active" id="panelLogin">
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" required placeholder="you@example.com">
            </div>
            <div class="field">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" name="login_action" class="cta">Login</button>
        </form>

        <form method="POST" class="panel" id="panelSignup">
            <div class="field">
                <label>Full Name</label>
                <input type="text" name="full_name" required placeholder="John Doe">
            </div>
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" required placeholder="you@example.com">
            </div>
            <div class="field">
                <label>Password</label>
                <input type="password" name="password" required minlength="8" placeholder="Min. 8 characters">
            </div>
            <div class="field">
                <label>I am a...</label>
                <select name="role">
                    <option value="customer">Customer</option>
                    <option value="chef">Chef</option>
                </select>
            </div>
            <button type="submit" name="signup_action" class="cta">Create Account</button>
        </form>
    </div>
</div>

<script>
    // Floating Foods
    const foods = ['🍕','🍔','🌮','🍣','🍜','🍱'];
    const floaters = document.getElementById('floaters');
    foods.forEach((f,i) => {
        const el = document.createElement('div');
        el.className = 'float-food'; el.textContent = f;
        el.style.left = (i * 18) + '%';
        el.style.animationDelay = (i * 2) + 's';
        floaters.appendChild(el);
    });

    // Tab Switching
    const tL=document.getElementById('tabLoginBtn'), tS=document.getElementById('tabSignupBtn');
    const pL=document.getElementById('panelLogin'), pS=document.getElementById('panelSignup');
    
    tL.onclick=()=>{ tL.classList.add('active'); tS.classList.remove('active'); pL.classList.add('active'); pS.classList.remove('active'); };
    tS.onclick=()=>{ tS.classList.add('active'); tL.classList.remove('active'); pS.classList.add('active'); pL.classList.remove('active'); };

    // Hide Toast after 4 seconds
    setTimeout(() => { document.getElementById('toast').classList.remove('show'); }, 4000);
</script>

</body>
</html>