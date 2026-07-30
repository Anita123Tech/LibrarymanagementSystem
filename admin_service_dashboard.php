<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LiteraHUB - Admin dashboard for library management. Manage books, students, requests, and library operations.">
    <title>Admin Dashboard - LiteraHUB</title>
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
                <a href="Admin.php"><li class="current"><i class="fa fa-user"></i> Admin Login</li></a>
                <a href="Student.php"><li><i class="fa fa-graduation-cap"></i> Student Login</li></a>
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
                <button class="sidebar-btn active" onclick="openpart('addbook')">
                    <img src="images/book.png" loading="lazy" width="18" height="18"/> Add Book
                </button>
                <button class="sidebar-btn" onclick="openpart('bookreport')">
                    <img src="images/open-book.png" loading="lazy" width="18" height="18"/> Book Report
                </button>
                <button class="sidebar-btn" onclick="openpart('bookrequestapprove')">
                    <img src="images/interview.png" loading="lazy" width="18" height="18"/> Book Requests
                </button>
                <button class="sidebar-btn" onclick="openpart('addperson')">
                    <img src="images/add-user.png" loading="lazy" width="18" height="18"/> Add Student
                </button>
                <button class="sidebar-btn" onclick="openpart('studentrecord')">
                    <img src="images/monitoring.png" loading="lazy" width="18" height="18"/> Student Report
                </button>
                <button class="sidebar-btn" onclick="openpart('issuebook')">
                    <img src="images/test.png" loading="lazy" width="18" height="18"/> Issue Book
                </button>
                <button class="sidebar-btn" onclick="openpart('issuebookreport')">
                    <img src="images/checklist.png" loading="lazy" width="18" height="18"/> Issue Report
                </button>
                <div class="sidebar-divider"></div>
                <a href="Admin.php" class="sidebar-btn">
                    <img src="images/logout.png" loading="lazy" width="18" height="18"/> Logout
                </a>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-header">
                    <h1>Admin Dashboard</h1>
                    <p><i class="fa fa-calendar"></i> <?php echo date('l, F j, Y'); ?></p>
                </div>
                <!-- BOOK REQUEST APPROVE -->
                <div id="bookrequestapprove" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/interview.png"/> Book Request Approve</h2>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    try {
                        $stmt=$u->requestbookdata();
                        $recordset = $stmt ? $stmt->fetchAll() : [];
                    } catch (Exception $e) {
                        $recordset=[];
                    }
                    ?>
                    <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Person Name</th><th>Person Type</th><th>Book Name</th><th>Days</th><th>Approve</th></tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recordset)): ?>
                            <?php foreach($recordset as $row): ?>
                                <tr>
                                    <td><?php echo $row['username'] ?></td>
                                    <td><?php echo $row['usertype'] ?></td>
                                    <td><?php echo $row['bookname'] ?></td>
                                    <td><?php echo $row['issuedays'] ?></td>
                                    <td><a href='approvebookrequest.php?reqid=<?php echo $row['id'] ?>&book=<?php echo $row['bookname'] ?>&userselect=<?php echo $row['username'] ?>&days=<?php echo $row['issuedays'] ?>'><span class='btn btn-sm btn-primary'>Approve</span></a></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="empty-state">No pending requests</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>

                <!-- ADD BOOK -->
                <div id="addbook" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/book.png"/> Add New Book</h2>
                    <div class="form-card">
                    <form action="addbookserver_page.php" method="post" enctype="multipart/form-data">
                        <div class="form-row"><label>Book Name</label><input type="text" name="bookname" placeholder="Enter book name"/></div>
                        <div class="form-row"><label>Detail</label><input type="text" name="bookdetail" placeholder="Brief description"/></div>
                        <div class="form-row"><label>Author</label><input type="text" name="bookaudor" placeholder="Author name"/></div>
                        <div class="form-row"><label>Publication</label><input type="text" name="bookpub" placeholder="Publisher"/></div>
                        <div class="form-row"><label>Branch</label>
                            <div class="radio-group">
                                <label class="radio-label"><input type="radio" name="branch" value="other"/> Other</label>
                                <label class="radio-label"><input type="radio" name="branch" value="BSIT"/> BSIT</label>
                                <label class="radio-label"><input type="radio" name="branch" value="BSCS"/> BSCS</label>
                                <label class="radio-label"><input type="radio" name="branch" value="BSSE"/> BSSE</label>
                            </div>
                        </div>
                        <div class="form-row"><label>Price</label><input type="number" name="bookprice" placeholder="0"/></div>
                        <div class="form-row"><label>Quantity</label><input type="number" name="bookquantity" placeholder="0"/></div>
                        <div class="form-row"><label>Book Photo</label><input type="file" name="bookphoto"/></div>
                        <div class="form-row"><input type="submit" value="Submit"/></div>
                    </form>
                    </div>
                </div>

                <!-- ADD PERSON -->
                <div id="addperson" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/add-user.png"/> Add Student</h2>
                    <div class="form-card">
                    <form action="addpersonserver_page.php" method="post">
                        <div class="form-row"><label>Name</label><input type="text" name="addname" placeholder="Full name"/></div>
                        <div class="form-row"><label>Password</label><input type="password" name="addpass" placeholder="Password"/></div>
                        <div class="form-row"><label>Email</label><input type="email" name="addemail" placeholder="Email address"/></div>
                        <div class="form-row"><label>Type</label>
                            <select name="type">
                                <option value="student">Student</option>
                                <option value="teacher">Teacher</option>
                            </select>
                        </div>
                        <div class="form-row"><input type="submit" value="Submit"/></div>
                    </form>
                    </div>
                </div>

                <!-- STUDENT RECORD -->
                <div id="studentrecord" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/monitoring.png"/> Student Record</h2>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    try {
                        $stmt=$u->userdata();
                        $recordset = $stmt ? $stmt->fetchAll() : [];
                    } catch (Exception $e) {
                        $recordset=[];
                    }
                    ?>
                    <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Name</th><th>Email</th><th>Type</th></tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recordset)): ?>
                            <?php foreach($recordset as $row): ?>
                                <tr>
                                    <td><?php echo $row['name'] ?></td>
                                    <td><?php echo $row['email'] ?></td>
                                    <td><?php echo $row['type'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="empty-state">No students found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>

                <!-- ISSUE BOOK REPORT -->
                <div id="issuebookreport" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/checklist.png"/> Issue Book Record</h2>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    try {
                        $stmt=$u->issuereport();
                        $recordset = $stmt ? $stmt->fetchAll() : [];
                    } catch (Exception $e) {
                        $recordset=[];
                    }
                    ?>
                    <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Days</th><th>Issue Name</th><th>Book Name</th><th>Issue Date</th><th>Return Date</th><th>Issue Type</th></tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recordset)): ?>
                            <?php foreach($recordset as $row): ?>
                                <tr>
                                    <td><?php echo $row['issuedays'] ?></td>
                                    <td><?php echo $row['issuename'] ?></td>
                                    <td><?php echo $row['issuebook'] ?></td>
                                    <td><?php echo $row['issuedate'] ?></td>
                                    <td><?php echo $row['issuereturn'] ?></td>
                                    <td><?php echo $row['issuetype'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="empty-state">No issued books found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>

                <!-- ISSUE BOOK -->
                <div id="issuebook" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/test.png"/> Issue Book</h2>
                    <div class="form-card">
                    <form action="issuebook_server.php" method="post">
                        <div class="form-row"><label>Choose Book</label>
                            <select name="book">
                                <option value="">Select a book</option>
                                <?php
                                try {
                                    $u=new data;
                                    $u->setconnection();
                                    $stmt=$u->getbookissue();
                                    $books = $stmt ? $stmt->fetchAll() : [];
                                    foreach($books as $row){
                                        echo "<option value='{$row['bookname']}'>{$row['bookname']}</option>";
                                    }
                                } catch (Exception $e) {}
                                ?>
                            </select>
                        </div>
                        <div class="form-row"><label>Select Student</label>
                            <select name="userselect">
                                <option value="">Select a student</option>
                                <?php
                                try {
                                    $u=new data;
                                    $u->setconnection();
                                    $stmt=$u->userdata();
                                    $users = $stmt ? $stmt->fetchAll() : [];
                                    foreach($users as $row){
                                        echo "<option value='{$row['name']}'>{$row['name']}</option>";
                                    }
                                } catch (Exception $e) {}
                                ?>
                            </select>
                        </div>
                        <div class="form-row"><label>Days</label><input type="number" name="days" placeholder="Number of days"/></div>
                        <div class="form-row"><input type="submit" value="Submit"/></div>
                    </form>
                    </div>
                </div>

                <!-- BOOK DETAIL -->
                <div id="bookdetail" class="portion" style="display:none">
                    <h2 class="section-title is-blue"><i class="fa fa-info-circle"></i> Book Detail</h2>
                    <?php
                    if(!empty($_REQUEST['viewid'])){
                        $viewid=$_REQUEST['viewid'];
                        try {
                            $u=new data;
                            $u->setconnection();
                            $recordset=$u->getbookdetail($viewid);
                            foreach($recordset as $row){
                                $bookimg=$row['bookpic'];
                                $bookname=$row['bookname'];
                                $bookdetail=$row['bookdetail'];
                                $bookauthour=$row['bookaudor'];
                                $bookpub=$row['bookpub'];
                                $branch=$row['branch'];
                                $bookprice=$row['bookprice'];
                                $bookava=$row['bookava'];
                                $bookrent=$row['bookrent'];
                            }
                        } catch (Exception $e) {
                            $bookimg=$bookname=$bookdetail=$bookauthour=$bookpub=$branch=$bookprice=$bookava=$bookrent="";
                        }
                    ?>
                    <div class="detail-card">
                        <div class="detail-card-img">
                            <img src="uploads/<?php echo $bookimg; ?>" alt="<?php echo $bookname; ?>"/>
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-row"><span class="detail-label">Book Name</span><span class="detail-value"><?php echo $bookname; ?></span></div>
                            <div class="detail-row"><span class="detail-label">Detail</span><span class="detail-value"><?php echo $bookdetail; ?></span></div>
                            <div class="detail-row"><span class="detail-label">Author</span><span class="detail-value"><?php echo $bookauthour; ?></span></div>
                            <div class="detail-row"><span class="detail-label">Publisher</span><span class="detail-value"><?php echo $bookpub; ?></span></div>
                            <div class="detail-row"><span class="detail-label">Branch</span><span class="detail-value"><?php echo $branch; ?></span></div>
                            <div class="detail-row"><span class="detail-label">Price</span><span class="detail-value">₹<?php echo $bookprice; ?></span></div>
                            <div class="detail-row"><span class="detail-label">Available</span><span class="detail-value"><?php echo $bookava; ?></span></div>
                            <div class="detail-row"><span class="detail-label">Rent</span><span class="detail-value"><?php echo $bookrent; ?></span></div>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <!-- BOOK REPORT -->
                <div id="bookreport" class="portion" style="display:none">
                    <h2 class="section-title"><img src="images/open-book.png"/> Book Record</h2>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    try {
                        $stmt=$u->getbook();
                        $recordset = $stmt ? $stmt->fetchAll() : [];
                    } catch (Exception $e) {
                        $recordset=[];
                    }
                    ?>
                    <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Book Name</th><th>Price</th><th>Qnt</th><th>Available</th><th>Rent</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recordset)): ?>
                            <?php foreach($recordset as $row): ?>
                                <tr>
                                    <td><?php echo $row['bookname'] ?></td>
                                    <td><?php echo $row['bookprice'] ?></td>
                                    <td><?php echo $row['bookquantity'] ?></td>
                                    <td><?php echo $row['bookava'] ?></td>
                                    <td><?php echo $row['bookrent'] ?></td>
                                    <td><a href='admin_service_dashboard.php?viewid=<?php echo $row['id'] ?>' class='btn btn-sm btn-primary'>View</a></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="empty-state">No books found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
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
        function toggleMenu() {
            const menu = document.getElementById('menu1');
            menu.classList.toggle('active');
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('menu1');
            const menuContainer = document.getElementById('menu');
            if (menuContainer && !menuContainer.contains(event.target)) {
                if(menu) menu.classList.remove('active');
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
        window.addEventListener('DOMContentLoaded', function(){
            <?php if(!empty($_REQUEST['viewid'])): ?>
                openpart('bookdetail');
            <?php else: ?>
                openpart('addbook');
            <?php endif; ?>
        });
    </script>
</body>
</html>
