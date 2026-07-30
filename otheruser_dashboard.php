<?php
session_start();
$userloginid=$_SESSION["userid"] = $_GET['userlogid'];

if(!empty($_REQUEST['returnid'])){
    include("data_class.php");
    $returnid=$_REQUEST['returnid'];
    $u=new data;
    $u->setconnection();
    $u->returnbook($returnid);
    header("Location: otheruser_dashboard.php?userlogid=" . $_GET['userlogid']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LiteraHUB - Student dashboard for library management. Browse books, request issues, and track your account.">
    <title>User Dashboard - LiteraHUB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="style.css?v=3">
    <script>
        function openpart(portion) {
            var x = document.getElementsByClassName("portion");
            for (var i = 0; i < x.length; i++) {
                x[i].style.display = "none";
            }
            document.getElementById(portion).style.display = "block";
        }
    </script>
</head>
<body>
<div id="loader"><div class="spinner"></div></div>
<script defer>
  window.addEventListener('load', function() {
    document.getElementById('loader').classList.add('hidden');
  });
</script>

    <!-- Top Contact -->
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
        <div id="logo">
            <img src="images/library-logo-n.png" alt="Library Logo" width="140" height="40">
        </div>
        <div class="menu-toggle" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div id="menu1">
            <ul>
                <a href="Index.html"><li><i class="fa fa-home"></i> Home</li></a>
                <a href="Admin.php"><li><i class="fa fa-user"></i> Admin Login</li></a>
                <a href="Student.php"><li class="current"><i class="fa fa-graduation-cap"></i> Student Login</li></a>
            </ul>
        </div>
    </div>

    <?php include("data_class.php"); ?>

    <div class="dashboard-wrap">
        <?php
        $msg="";
        if(!empty($_REQUEST['msg'])){
            $msg=$_REQUEST['msg'];
        }
        if($msg=="done"){
            echo "<div class='alert alert-success'><i class='fa fa-check-circle'></i> Successfully Done</div>";
        }
        elseif($msg=="fail"){
            echo "<div class='alert alert-danger'><i class='fa fa-exclamation-circle'></i> Failed</div>";
        }
        ?>
        <div class="dashboard-inner">
            <div class="dashboard-sidebar">
                <div class="sidebar-label">Menu</div>
                <button class="sidebar-btn active" onclick="openpart('myaccount')">
                    <img src="images/profile.png" loading="lazy" width="18" height="18"/> My Account
                </button>
                <button class="sidebar-btn" onclick="openpart('requestbook')">
                    <img src="images/book.png" loading="lazy" width="18" height="18"/> Request Book
                </button>
                <button class="sidebar-btn" onclick="openpart('issuereport')">
                    <img src="images/monitoring.png" loading="lazy" width="18" height="18"/> Book Report
                </button>
                <div class="sidebar-divider"></div>
                <a href="Student.php" class="sidebar-btn">
                    <img src="images/logout.png" loading="lazy" width="18" height="18"/> Logout
                </a>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-header">
                    <h1>My Dashboard</h1>
                    <p><i class="fa fa-calendar"></i> <?php echo date('l, F j, Y'); ?></p>
                </div>
                <!-- My Account Section -->
                <div id="myaccount" class="portion">
                    <h2 class="section-title"><img src="images/profile.png"/> My Account</h2>
                    <?php
                    $id=$name=$email=$pass=$type="";
                    try {
                        $u=new data;
                        $u->setconnection();
                        $stmt=$u->userdetail($userloginid);
                        $userData = $stmt ? $stmt->fetch() : [];
                        if($userData){
                            $id= $userData['id'];
                            $name= $userData['name'];
                            $email= $userData['email'];
                            $pass= $userData['pass'];
                            $type= $userData['type'];
                        }
                    } catch (Exception $e) {}
                    ?>
                    <div class="profile-info">
                    <p><u>Name:</u> <?php echo $name ?: 'N/A' ?></p>
                    <p><u>Email:</u> <?php echo $email ?: 'N/A' ?></p>
                    <p><u>Account Type:</u> <?php echo $type ?: 'N/A' ?></p>
                    </div>
                </div>

                <!-- Book Report Section -->
                <div id="issuereport" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/monitoring.png"/> Book Record</h2>
                    <?php
                    $userloginid=$_SESSION["userid"] = $_GET['userlogid'];
                    $u=new data;
                    $u->setconnection();
                    try {
                        $stmt=$u->getissuebook($userloginid);
                        $recordset = $stmt ? $stmt->fetchAll() : [];
                    } catch (Exception $e) {
                        $recordset=[];
                    }
                    ?>
                    <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Name</th><th>Book Name</th><th>Issue Date</th><th>Return Date</th><th>Fine</th><th>Return</th></tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recordset)): ?>
                            <?php foreach($recordset as $row): ?>
                                <tr>
                                    <td><?php echo $row['issuename'] ?></td>
                                    <td><?php echo $row['issuebook'] ?></td>
                                    <td><?php echo $row['issuedate'] ?></td>
                                    <td><?php echo $row['issuereturn'] ?></td>
                                    <td><?php echo $row['fine'] ?></td>
                                    <td><a href='otheruser_dashboard.php?returnid=<?php echo $row['id'] ?>&userlogid=<?php echo $userloginid ?>' class='btn btn-sm btn-primary'>Return</a></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="empty-state">No books issued yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>

                <!-- Request Book Section -->
                <div id="requestbook" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/book.png"/> Request Book</h2>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    try {
                        $stmt=$u->getbookissue();
                        $recordset = $stmt ? $stmt->fetchAll() : [];
                    } catch (Exception $e) {
                        $recordset=[];
                    }
                    ?>
                    <?php if(!empty($recordset)): ?>
                    <div class="cards-grid">
                        <?php foreach($recordset as $row): ?>
                            <div class="book-card">
                                <?php if(!empty($row['bookpic'])): ?>
                                    <img src='uploads/<?php echo $row['bookpic'] ?>' alt='Book Cover'>
                                <?php else: ?>
                                    <img src='https://via.placeholder.com/300x200/2c7ad6/ffffff?text=No+Image' alt='No Image'>
                                <?php endif; ?>
                                <h3><?php echo $row['bookname'] ?></h3>
                                <p><strong>Author:</strong> <?php echo $row['bookaudor'] ?></p>
                                <p><strong>Branch:</strong> <?php echo $row['branch'] ?></p>
                                <p><strong>Price:</strong> ₹<?php echo $row['bookprice'] ?></p>
                                <a href='requestbook.php?bookid=<?php echo $row['id'] ?>&userid=<?php echo $userloginid ?>' class='btn btn-primary' style='margin:auto 16px 14px;display:flex;justify-content:center'>Request Book</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                        <div class="empty-section">
                            <i class="fa fa-book" style="font-size:40px;color:var(--text3)"></i>
                            <p>No books available for request</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Return Section -->
                <div id="return" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/logout.png"/> Return Book</h2>
                </div>
            </div>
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
        window.addEventListener('DOMContentLoaded', function(){ openpart('myaccount'); });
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
            var x = document.getElementsByClassName("portion");
            for (var i = 0; i < x.length; i++) {
                x[i].style.display = "none";  
            }
            var el = document.getElementById(portion);
            if(el) el.style.display = "block";
            var btns = document.querySelectorAll('.sidebar-btn');
            btns.forEach(function(b){b.classList.remove('active')});
            var activeBtn = document.querySelector('[onclick="openpart(\''+portion+'\')"]');
            if(activeBtn) activeBtn.classList.add('active');
        }
    </script>
</body>
</html>
