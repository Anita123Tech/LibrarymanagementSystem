<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LiteraHUB - Admin login portal for library management system. Manage books, students, and track library operations.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <title>Admin Login - LiteraHUB</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>

<div id="loader"><div class="spinner"></div></div>
<script defer>window.addEventListener('load',function(){document.getElementById('loader').classList.add('hidden')})</script>

<?php
$emailmsg = $pasdmsg = $msg = "";
if (!empty($_REQUEST['ademailmsg'])) $emailmsg = $_REQUEST['ademailmsg'];
if (!empty($_REQUEST['adpasdmsg'])) $pasdmsg = $_REQUEST['adpasdmsg'];
if (!empty($_REQUEST['msg'])) $msg = $_REQUEST['msg'];
?>

<div id="top">
    <div class="top-left">
        <a href="mailto:ainee6588@gmail.com"><i class="fa fa-envelope"></i> ainee6588@gmail.com</a>
        <a href="tel:+910730"><i class="fa fa-phone"></i> +91-0730</a>
    </div>
    <div class="top-right">
        <a href="#"><i class="fa fa-facebook"></i></a>
        <a href="#"><i class="fa fa-instagram"></i></a>
        <a href="#"><i class="fa fa-twitter"></i></a>
    </div>
</div>

<div id="menu">
    <div id="logo"><img src="images/library-logo-n.png" alt="LiteraHUB" width="140" height="40"></div>
    <div class="menu-toggle" onclick="toggleMenu()"><span></span><span></span><span></span></div>
    <div id="menu1"><ul>
        <a href="Index.html"><li><i class="fa fa-home"></i> Home</li></a>
        <a href="Admin.php"><li class="current"><i class="fa fa-user-circle"></i> Admin</li></a>
        <a href="Student.php"><li><i class="fa fa-graduation-cap"></i> Student</li></a>
    </ul></div>
</div>

<div class="login-page">
    <?php if($msg != ""): ?>
        <div class="login-msg error-msg"><i class="fa fa-exclamation-circle"></i> <?php echo $msg ?></div>
    <?php endif; ?>
    <div class="login-card">
        <div class="login-icon"><i class="fa fa-user-circle"></i></div>
        <h2>Admin Login</h2>
        <form action="loginadmin_server_page.php" method="get">
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <i class="fa fa-envelope"></i>
                    <input type="text" name="login_email" placeholder="Enter your email">
                </div>
                <?php if($emailmsg != ""): ?>
                    <div class="error-msg"><i class="fa fa-exclamation-circle"></i> <?php echo $emailmsg ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="login_pasword" id="adminPass" placeholder="Enter your password">
                    <span class="pw-toggle" onclick="togglePass('adminPass',this)">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </span>
                </div>
                <?php if($pasdmsg != ""): ?>
                    <div class="error-msg"><i class="fa fa-exclamation-circle"></i> <?php echo $pasdmsg ?></div>
                <?php endif; ?>
            </div>
            <input type="submit" value="Login">
        </form>
    </div>
</div>

<footer id="down">
    <div class="container">
        <div class="f-top">
            <div class="f-brand">
                <img src="images/library-logo-n.png" alt="LiteraHUB" class="f-logo" loading="lazy" width="140" height="36">
                <p>Your trusted digital library management system providing seamless access to knowledge and resources.</p>
                <div class="f-social">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-instagram"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-linkedin"></i></a>
                </div>
            </div>
            <div class="f-col">
                <h3>Quick Links</h3>
                <a href="Index.html">Home</a>
                <a href="Admin.php">Admin Login</a>
                <a href="Student.php">Student Login</a>
            </div>
            <div class="f-col">
                <h3>Contact</h3>
                <p><i class="fa fa-map-marker"></i> Kot Radha Kishen, Punjab</p>
                <p><i class="fa fa-phone"></i> +91-0730</p>
                <p><i class="fa fa-envelope"></i> ainee6588@gmail.com</p>
            </div>
            <div class="f-col">
                <h3>Hours</h3>
                <p>Mon - Fri: 8:00 AM - 8:00 PM</p>
                <p>Saturday: 9:00 AM - 6:00 PM</p>
                <p>Sunday: 10:00 AM - 4:00 PM</p>
            </div>
        </div>
        <div class="f-bottom">
            <p>&copy; 2024 LiteraHUB. All Rights Reserved.</p>
            <div class="f-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Support</a>
            </div>
        </div>
    </div>
</footer>

<script defer>
function toggleMenu(){document.getElementById('menu1').classList.toggle('active')}
document.addEventListener('click',function(e){
    var m=document.getElementById('menu1'),c=document.getElementById('menu');
    if(!c.contains(e.target))m.classList.remove('active')
});
function togglePass(id,btn){
    var inp=document.getElementById(id);
    if(inp.type==='password'){
        inp.type='text';
        btn.innerHTML='<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
        btn.style.color='#2c7ad6';
    } else {
        inp.type='password';
        btn.innerHTML='<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        btn.style.color='';
    }
}
</script>
</body>
</html>
