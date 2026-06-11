<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Login - Library Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            overflow-x: hidden;
        }

        /* Top Contact Bar */
        #top {
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            padding: 12px 20px;
            color: white;
            text-align: left;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .top-left {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .top-right {
            display: flex;
            gap: 10px;
        }

        #top a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        #top a:hover {
            opacity: 0.8;
            transform: scale(1.1);
        }

        .top-right a {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .top-right a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }

        /* Header / Menu Bar */
        #menu {
            background-color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        #logo img {
            height: 50px;
            transition: transform 0.3s ease;
        }

        #logo img:hover {
            transform: scale(1.05);
        }

        /* Hamburger Menu */
        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: #2c7ad6;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        #menu1 ul {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        #menu1 ul a {
            color: #2c7ad6;
            text-decoration: none;
            font-size: 16px;
        }

        #menu1 li {
            background: white;
            padding: 10px 20px;
            color: #2c7ad6;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        #menu1 li:hover {
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(44, 122, 214, 0.3);
        }

        /* Background Section */
        .form-container {
            background-image: url('litera.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            position: relative;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        /* Student Login Form */
        .form-wrapper {
            background: rgba(255, 255, 255, 0.98);
            max-width: 500px;
            width: 100%;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, #2c7ad6, #3aa8e8);
            border-radius: 20px 20px 0 0;
        }

        .form-wrapper h3 {
            text-align: center;
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 30px;
            font-size: 32px;
            font-weight: bold;
        }

        .student-icon {
            text-align: center;
            margin-bottom: 20px;
        }

        .student-icon i {
            font-size: 60px;
            color: #2c7ad6;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 43px;
            color: #2c7ad6;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s;
            font-size: 15px;
        }

        .form-group input:focus {
            border-color: #2c7ad6;
            box-shadow: 0 0 10px rgba(44, 122, 214, 0.2);
        }

        .error-msg {
            color: #ff4444;
            font-size: 13px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-wrapper input[type="submit"] {
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            color: white;
            font-weight: bold;
            padding: 15px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(44, 122, 214, 0.3);
        }

        .form-wrapper input[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(44, 122, 214, 0.4);
        }

        /* Enhanced Footer */
        #down {
            background: linear-gradient(135deg, #1b5fa0 0%, #2c7ad6 100%);
            color: white;
            padding: 60px 20px 30px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            font-size: 22px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: white;
            border-radius: 3px;
        }

        .footer-section p,
        .footer-section a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            line-height: 2;
            transition: all 0.3s ease;
            display: block;
        }

        .footer-section a:hover {
            color: white;
            padding-left: 10px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: all 0.3s ease;
            padding: 0;
        }

        .social-links a:hover {
            background: white;
            color: #2c7ad6;
            transform: translateY(-5px);
            padding: 0;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .contact-item i {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 30px;
        }

        .footer-bottom p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .menu-toggle {
                display: flex;
            }

            #menu1 {
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                background: white;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }

            #menu1.active {
                max-height: 300px;
            }

            #menu1 ul {
                flex-direction: column;
                padding: 20px;
            }

            #menu1 li {
                width: 100%;
                text-align: center;
            }

            .form-wrapper {
                padding: 40px 25px;
            }

            .form-wrapper h3 {
                font-size: 26px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .social-links {
                justify-content: center;
            }

            .contact-item {
                justify-content: center;
            }

            .top-left {
                font-size: 12px;
            }

            #top {
                padding: 10px;
            }
        }

        @media (max-width: 480px) {
            .form-wrapper h3 {
                font-size: 22px;
            }

            .student-icon i {
                font-size: 50px;
            }
        }
    </style>
</head>

<body>
    <?php
    $emailmsg = $pasdmsg = $msg = "";

    if (!empty($_REQUEST['emailmsg'])) $emailmsg = $_REQUEST['emailmsg'];
    if (!empty($_REQUEST['pasdmsg'])) $pasdmsg = $_REQUEST['pasdmsg'];
    if (!empty($_REQUEST['msg'])) $msg = $_REQUEST['msg'];
    ?>

    <!-- Top Contact -->
    <div id="top">
        <div class="top-left">
            <a href="mailto:ainee6588@gmail.com" class="fa fa-envelope">
                ainee6588@gmail.com
            </a>
            <a href="tel:+910730" class="fa fa-phone">
                +91-0730
            </a>
        </div>
        <div class="top-right">
            <a href="https://facebook.com/yourprofile" target="_blank" class="fa fa-facebook"></a>
            <a href="https://instagram.com/yourprofile" target="_blank" class="fa fa-instagram"></a>
            <a href="https://twitter.com/yourprofile" target="_blank" class="fa fa-twitter"></a>
        </div>
    </div>

    <!-- Header Menu -->
    <div id="menu">
        <div id="logo">
            <img src="images/logo.PNG" alt="Library Logo">
        </div>

        <div class="menu-toggle" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div id="menu1">
            <ul>
                <a href="Index.html">
                    <li class="fa fa-home"> Home</li>
                </a>
                <a href="Admin.html">
                    <li class="fa fa-user"> Admin Login</li>
                </a>
                <a href="Student.php">
                    <li class="fa fa-graduation-cap"> Student Login</li>
                </a>
            </ul>
        </div>
    </div>

    <!-- Student Login Form -->
    <div class="form-container">
        <div class="form-wrapper">
            <div class="student-icon">
                <i class="fa fa-graduation-cap"></i>
            </div>
            <h3>Student Login</h3>
            <form action="login_server_page.php" method="get">
                <div class="form-group">
                    <label>Email Address</label>
                    <i class="fa fa-envelope"></i>
                    <input type="text" name="login_email" placeholder="Enter your email" />
                    <?php if($emailmsg != ""): ?>
                        <div class="error-msg">
                            <i class="fa fa-exclamation-circle"></i>
                            <?php echo $emailmsg ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <i class="fa fa-lock"></i>
                    <input type="password" name="login_pasword" placeholder="Enter your password" />
                    <?php if($pasdmsg != ""): ?>
                        <div class="error-msg">
                            <i class="fa fa-exclamation-circle"></i>
                            <?php echo $pasdmsg ?>
                        </div>
                    <?php endif; ?>
                </div>
                <input type="submit" value="Login">
            </form>
        </div>
    </div>

    <!-- Enhanced Footer -->
    <footer id="down">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About LiteraHUB</h3>
                <p>Your trusted digital library management system providing seamless access to knowledge and resources.</p>
                <div class="social-links">
                    <a href="https://facebook.com/yourprofile" target="_blank" class="fa fa-facebook"></a>
                    <a href="https://instagram.com/yourprofile" target="_blank" class="fa fa-instagram"></a>
                    <a href="https://twitter.com/yourprofile" target="_blank" class="fa fa-twitter"></a>
                    <a href="https://linkedin.com/in/yourprofile" target="_blank" class="fa fa-linkedin"></a>
                </div>
            </div>

            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="Index.html"><i class="fa fa-angle-right"></i> Home</a>
                <a href="Admin.html"><i class="fa fa-angle-right"></i> Admin Login</a>
                <a href="Student.php"><i class="fa fa-angle-right"></i> Student Login</a>
            </div>

            <div class="footer-section">
                <h3>Contact Us</h3>
                <div class="contact-item">
                    <i class="fa fa-map-marker"></i>
                    <span>Kot Radha Kishen, Punjab</span>
                </div>
                <div class="contact-item">
                    <i class="fa fa-phone"></i>
                    <a href="tel:+910730">+91-0730</a>
                </div>
                <div class="contact-item">
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:ainee6588@gmail.com">ainee6588@gmail.com</a>
                </div>
            </div>

            <div class="footer-section">
                <h3>Opening Hours</h3>
                <p>Monday - Friday: 8:00 AM - 8:00 PM</p>
                <p>Saturday: 9:00 AM - 6:00 PM</p>
                <p>Sunday: 10:00 AM - 4:00 PM</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 LiteraHUB Library Management System. All Rights Reserved.</p>
            <p>Developed with <i class="fa fa-heart" style="color: #ff6b6b;"></i> by Anita</p>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('menu1');
            menu.classList.toggle('active');
        }

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('menu1');
            const toggle = document.querySelector('.menu-toggle');
            const menuContainer = document.getElementById('menu');
            
            if (!menuContainer.contains(event.target)) {
                menu.classList.remove('active');
            }
        });
    </script>
</body>

</html>