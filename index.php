<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = strtolower(trim($_POST["username"]));
    $password = trim($_POST["password"]);
    $login_as = $_POST["login_as"];

    if ($login_as === "admin") {
        $stmt = $conn->prepare("SELECT * FROM main_admins WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if ($password === $row['password']) {
                $_SESSION["user"] = $row['username'];
                $_SESSION["role"] = "main_admin";
                header("Location: admin_dashboard.php");
                exit;
            }
        }
        $error = "Invalid main admin username or password.";
    } elseif ($login_as === "circle_officer") {
        $stmt = $conn->prepare("SELECT * FROM circle_admins WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if ($password === $row['password']) {
                $_SESSION["user"]   = $row['username'];
                $_SESSION["role"]   = "circle_admin";
                $_SESSION["circle"] = strtoupper(trim($row['circle']));
                header("Location: dashboard.php");
                exit;
            }
        }
        $error = "Invalid circle incharge username or password.";
    } else {
        $error = "Please select a valid login type.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FIA Login</title>
<style>
body {
    margin:0; padding:0;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg, #0b1736, #001f3f);
    color:#fff;
    min-height:100vh;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:flex-start;
}

/* ---------------- HEADER ---------------- */
.fia-header {
    position:fixed; top:0; left:0; width:100%;
    background: linear-gradient(90deg, #0060aa, #1f77b4, #3399cc);
    padding:15px 0; text-align:center;
    color:#fff; z-index:100; box-shadow:0 4px 15px rgba(0,0,0,0.3);
}
.fia-header h1 { margin:5px 0 3px; font-size:24px; }
.fia-header p { margin:0; font-size:14px; }

/* ---------------- MAIN CONTENT ---------------- */
#main-content {
    margin-top:120px;
    display:flex;
    flex-direction:column;
    align-items:center;
    width:100%;
}

/* ---------------- FIA LOGO ---------------- */
.lamp-container {
    cursor:pointer;
    z-index:5;
    width:120px; height:120px;
    border-radius:50%; overflow:hidden; border:3px solid gold;
    display:flex; justify-content:center; align-items:center;
    transition: all 1s ease;
}
.lamp-container img {
    width:100%; height:100%; object-fit:cover; border-radius:50%;
    transition: transform 0.3s ease;
}

/* ---------------- LOGIN BOX ---------------- */
.login-box {
    margin-top:30px;
    background: rgba(255,255,255,0.1);
    padding:35px 25px;
    border-radius:16px;
    width:90%; max-width:340px;
    text-align:center;
    backdrop-filter:blur(12px);
    box-shadow:0 0 40px rgba(255,215,0,0.25);
    opacity:0;
    transform:translateY(-20px);
    transition:all 1s ease;
}
.login-box.show {opacity:1; transform:translateY(0);}
.login-box h2 {margin-bottom:20px; font-size:22px; color:#fffbf0; text-shadow:0 0 10px #ffaa00;}
.login-box input, 
.login-box select {
    width:90%; margin:8px 0; padding:12px; border-radius:8px; border:none; outline:none; font-size:15px; background: rgba(255,255,255,0.15); color:#fff; transition:0.3s ease;
}
.login-box input:focus, .login-box select:focus {
    background: rgba(255,255,255,0.25); 
    box-shadow:0 0 15px rgba(255,215,0,0.6);
}
.login-box select option {
    background:#0b1736; color:#ffd700;
}
.login-box select option:hover {
    background:#ffaa00; color:#000;
}
.login-box button { 
    width:95%; padding:12px; margin-top:15px; font-size:16px; font-weight:bold; color:#000; background:linear-gradient(45deg,#ffaa00,#ffd700); border:none; border-radius:8px; cursor:pointer; transition:0.3s ease, transform 0.2s ease;
}
.login-box button:hover { transform:scale(1.03); background:linear-gradient(45deg,#ffd700,#ffaa00);}
.error {color:#ff5050; font-weight:bold; margin-top:12px;}

/* Victory sparkles */
.victory-sparkle {
    position: absolute; width:5px; height:5px; border-radius:50%; background:#ffff66;
    pointer-events:none; opacity:0;
    transform: scale(0);
    animation: sparkle 0.8s ease-out forwards;
}
@keyframes sparkle {0%{opacity:1; transform:scale(1);}100%{opacity:0; transform:scale(2);}

/* Responsive */
@media screen and (max-width:600px){
    .lamp-container { width:100px; height:100px; }
    .login-box { width:90%; }
}
</style>
</head>
<body>

<header class="fia-header">
    <h1>Federal Investigation Agency</h1>
    <p>Complaint Management System</p>
</header>

<div id="main-content">
    <div class="lamp-container" id="lampContainer">
        <img src="FIA.jpeg" alt="FIA Logo" id="lampImg"> 
    </div>

    <div class="login-box" id="loginBox">
        <h2>Login</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <select name="login_as" required>
                <option value="">-- Select Role --</option>
                <option value="admin">Head Office (Main Admin)</option>
                <option value="circle_officer">In-Charge / Circle Branch</option>
            </select><br>
            <button type="submit">Login</button>
        </form>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
    </div>
</div>

<div class="footer-supervised">Supervised by Director FIA Karachi Zone – Muntazir Mehdi (PSP)</div>

<script>
// Clickable logo animation
const lampContainer = document.getElementById('lampContainer');
const loginBox = document.getElementById('loginBox');

function createSparkle(x,y){
    const sparkle=document.createElement('div');
    sparkle.classList.add('victory-sparkle');
    sparkle.style.left=x+'px'; sparkle.style.top=y+'px';
    document.body.appendChild(sparkle);
    setTimeout(()=>sparkle.remove(),800);
}

lampContainer.addEventListener('click',()=>{
    lampContainer.style.transform='scale(1.2) rotate(15deg)';
    setTimeout(()=>{lampContainer.style.transform='scale(1) rotate(-10deg)';},150);
    setTimeout(()=>{lampContainer.style.transform='scale(1) rotate(0deg)';},300);

    loginBox.classList.add('show');

    for(let i=0;i<10;i++){
        const rect=lampContainer.getBoundingClientRect();
        const x=rect.left+Math.random()*rect.width;
        const y=rect.top+Math.random()*rect.height;
        createSparkle(x,y);
    }
});
</script>

</body>
</html>
