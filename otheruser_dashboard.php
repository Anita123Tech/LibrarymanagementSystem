<?php
session_start();
$userloginid=$_SESSION["userid"] = $_GET['userlogid'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - LiteraHUB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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

        /* Dashboard Container */
        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .innerdiv {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
        }

        /* Left Sidebar */
        .leftinnerdiv {
            width: 260px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-right: 1px solid #e0e0e0;
            padding: 20px 0;
        }

        .greenbtn {
            background: white;
            color: #2c7ad6;
            width: 90%;
            margin: 8px 5%;
            padding: 12px 15px;
            border: 2px solid transparent;
            border-radius: 12px;
            text-align: left;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .greenbtn img {
            width: 24px;
            height: 24px;
        }

        .greenbtn:hover {
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            color: white;
            transform: translateX(5px);
            border-color: #2c7ad6;
            box-shadow: 0 5px 15px rgba(44, 122, 214, 0.2);
        }

        .greenbtn a {
            color: inherit;
            text-decoration: none;
            width: 100%;
        }

        /* Right Content Area */
        .rightinnerdiv {
            flex: 1;
            padding: 30px;
        }

        .innerright {
            background: white;
        }

        .innerright > .greenbtn {
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            color: white;
            width: auto;
            display: inline-block;
            margin: 0 0 25px 0;
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 18px;
            pointer-events: none;
        }

        /* Profile Section */
        .innerright p {
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            color: #555;
            font-size: 16px;
            border-left: 4px solid #2c7ad6;
        }

        .innerright p u {
            color: #2c7ad6;
            font-weight: 600;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        th {
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #555;
        }

        tr:hover td {
            background: #f8f9fa;
        }

        /* Button Styles inside table */
        .btn-primary {
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(44, 122, 214, 0.4);
        }

        /* Request Book Cards */
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .book-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #eee;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(44, 122, 214, 0.15);
            border-color: #2c7ad6;
        }

        .book-card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            background: #f8f9fa;
            padding: 15px;
        }

        .book-card h3 {
            padding: 15px 15px 5px;
            color: #2c3e50;
            font-size: 18px;
        }

        .book-card p {
            padding: 5px 15px;
            color: #777;
            font-size: 14px;
        }

        .book-card .btn-primary {
            margin: 15px;
            width: calc(100% - 30px);
            padding: 10px;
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

            .form-wrapper h2 {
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
        }

        /* Responsive */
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

            .leftinnerdiv {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e0e0e0;
                display: flex;
                flex-wrap: wrap;
                padding: 10px;
            }

            .greenbtn {
                width: auto;
                margin: 5px;
                padding: 10px 15px;
                font-size: 14px;
            }

            .rightinnerdiv {
                padding: 20px;
            }

            .top-left {
                font-size: 12px;
            }

            #top {
                padding: 10px;
            }

            table, th, td {
                font-size: 12px;
            }

            th, td {
                padding: 8px;
            }

            .books-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .innerright > .greenbtn {
                font-size: 16px;
                padding: 10px 20px;
            }

            .innerright p {
                font-size: 14px;
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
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
                <a href="Index.html"><li class="fa fa-home"> Home</li></a>
                <a href="Admin.html"><li class="fa fa-user"> Admin Login</li></a>
                <a href="Student.php"><li class="fa fa-graduation-cap"> Student Login</li></a>
            </ul>
        </div>
    </div>

    <?php include("data_class.php"); ?>

    <div class="container">
        <div class="innerdiv">
            <div class="leftinnerdiv">
                <button class="greenbtn" onclick="openpart('myaccount')">
                    <img class="icons" src="images/profile.png" width="25px" height="25px"/> My Account
                </button>
                <button class="greenbtn" onclick="openpart('requestbook')">
                    <img class="icons" src="images/book.png" width="25px" height="25px"/> Request Book
                </button>
                <button class="greenbtn" onclick="openpart('issuereport')">
                    <img class="icons" src="images/monitoring.png" width="25px" height="25px"/> Book Report
                </button>
                <a href="Student.php"><button class="greenbtn">
                    <img class="icons" src="images/logout.png" width="25px" height="25px"/> LOGOUT
                </button></a>
            </div>

            <div class="rightinnerdiv">
                <!-- My Account Section -->
                <div id="myaccount" class="innerright portion">
                    <button class="greenbtn">My Account</button>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    $u->userdetail($userloginid);
                    $recordset=$u->userdetail($userloginid);
                    foreach($recordset as $row){
                        $id= $row[0];
                        $name= $row[1];
                        $email= $row[2];
                        $pass= $row[3];
                        $type= $row[4];
                    }               
                    ?>
                    <p><u>Person Name:</u> &nbsp;&nbsp;<?php echo $name ?></p>
                    <p><u>Person Email:</u> &nbsp;&nbsp;<?php echo $email ?></p>
                    <p><u>Account Type:</u> &nbsp;&nbsp;<?php echo $type ?></p>
                </div>

                <!-- Book Report Section -->
                <div id="issuereport" class="innerright portion" style="display:none">
                    <button class="greenbtn">BOOK RECORD</button>
                    <?php
                    $userloginid=$_SESSION["userid"] = $_GET['userlogid'];
                    $u=new data;
                    $u->setconnection();
                    $u->getissuebook($userloginid);
                    $recordset=$u->getissuebook($userloginid);
                    ?>
                    <table>
                        <thead>
                            <tr><th>Name</th><th>Book Name</th><th>Issue Date</th><th>Return Date</th><th>Fine</th><th>Return</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach($recordset as $row){
                                echo "<tr>";
                                echo "<td>{$row[0]}</td>";
                                echo "<td>{$row[2]}</td>";
                                echo "<td>{$row[3]}</td>";
                                echo "<td>{$row[6]}</td>";
                                echo "<td>{$row[7]}</td>";
                                echo "<td><a href='otheruser_dashboard.php?returnid={$row[0]}&userlogid={$userloginid}'><button type='button' class='btn-primary'>Return</button></a></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Request Book Section -->
                <div id="requestbook" class="innerright portion" style="display:none">
                    <button class="greenbtn">Request Book</button>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    $u->getbookissue();
                    $recordset=$u->getbookissue();
                    ?>
                    <div class="books-grid">
                        <?php
                        foreach($recordset as $row){
                            echo '<div class="book-card">';
                            if(!empty($row[1])){
                                echo "<img src='uploads/{$row[1]}' alt='Book Cover'>";
                            } else {
                                echo "<img src='https://via.placeholder.com/300x200/2c7ad6/ffffff?text=No+Image' alt='No Image'>";
                            }
                            echo "<h3>{$row[2]}</h3>";
                            echo "<p><strong>Author:</strong> {$row[4]}</p>";
                            echo "<p><strong>Branch:</strong> {$row[6]}</p>";
                            echo "<p><strong>Price:</strong> ₹{$row[7]}</p>";
                            echo "<a href='requestbook.php?bookid={$row[0]}&userid={$userloginid}'><button class='btn-primary'>Request Book</button></a>";
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Return Section -->
                <div id="return" class="innerright portion" style="<?php echo (!empty($_REQUEST['returnid'])) ? '' : 'display:none'; ?>">
                    <button class="greenbtn">Return Book</button>
                    <?php
                    if(!empty($_REQUEST['returnid'])){
                        $returnid=$_REQUEST['returnid'];
                        $u=new data;
                        $u->setconnection();
                        $u->returnbook($returnid);
                    }
                    ?>
                </div>
            </div>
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

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('menu1');
            const toggle = document.querySelector('.menu-toggle');
            const menuContainer = document.getElementById('menu');
            if (!menuContainer.contains(event.target)) {
                menu.classList.remove('active');
            }
        });

        function openpart(portion) {
            var i;
            var x = document.getElementsByClassName("portion");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";  
            }
            document.getElementById(portion).style.display = "block";  
        }
    </script>
</body>
</html>