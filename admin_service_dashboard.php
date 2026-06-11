<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LiteraHUB</title>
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
            width: 280px;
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
            font-size: 15px;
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

        /* Form Styles */
        form {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-top: 10px;
        }

        label {
            display: inline-block;
            width: 140px;
            font-weight: 600;
            color: #2c3e50;
            margin: 10px 0;
        }

        input[type="text"], 
        input[type="email"], 
        input[type="number"], 
        input[type="password"],
        select,
        textarea {
            width: 60%;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2c7ad6;
            box-shadow: 0 0 0 3px rgba(44, 122, 214, 0.1);
        }

        input[type="radio"] {
            width: auto;
            margin: 0 5px 0 15px;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #2c7ad6 0%, #1b5fa0 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            margin-left: 140px;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44, 122, 214, 0.4);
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

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Profile Image */
        .innerright img {
            border-radius: 15px;
            margin-right: 20px;
            margin-bottom: 20px;
        }

        .innerright p {
            background: #f8f9fa;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 12px;
            color: #555;
        }

        .innerright p u {
            color: #2c7ad6;
            font-weight: 600;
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
        @media (max-width: 992px) {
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
                font-size: 13px;
            }
        }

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
            .rightinnerdiv {
                padding: 20px;
            }
            label {
                width: 100%;
                display: block;
            }
            input[type="text"], 
            input[type="email"], 
            input[type="number"], 
            select {
                width: 100%;
            }
            input[type="submit"] {
                margin-left: 0;
                width: 100%;
            }
            table, th, td {
                font-size: 12px;
            }
            th, td {
                padding: 8px;
            }
            .top-left {
                font-size: 12px;
            }
            #top {
                padding: 10px;
            }
        }

        @media (max-width: 480px) {
            .innerright > .greenbtn {
                font-size: 16px;
            }
            .greenbtn {
                font-size: 12px;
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

    <?php
    $msg="";
    if(!empty($_REQUEST['msg'])){
        $msg=$_REQUEST['msg'];
    }
    if($msg=="done"){
        echo "<div class='alert alert-success' role='alert'>Successfully Done</div>";
    }
    elseif($msg=="fail"){
        echo "<div class='alert alert-danger' role='alert'>Fail</div>";
    }
    ?>

    <div class="container">
        <div class="innerdiv">
            <div class="leftinnerdiv">
                <button class="greenbtn" onclick="openpart('addbook')">
                    <img src="images/book.png" width="25px" height="25px"/> ADD BOOK
                </button>
                <button class="greenbtn" onclick="openpart('bookreport')">
                    <img src="images/open-book.png" width="25px" height="25px"/> BOOK REPORT
                </button>
                <button class="greenbtn" onclick="openpart('bookrequestapprove')">
                    <img src="images/interview.png" width="25px" height="25px"/> BOOK REQUESTS
                </button>
                <button class="greenbtn" onclick="openpart('addperson')">
                    <img src="images/add-user.png" width="25px" height="25px"/> ADD STUDENT
                </button>
                <button class="greenbtn" onclick="openpart('studentrecord')">
                    <img src="images/monitoring.png" width="25px" height="25px"/> STUDENT REPORT
                </button>
                <button class="greenbtn" onclick="openpart('issuebook')">
                    <img src="images/test.png" width="25px" height="25px"/> ISSUE BOOK
                </button>
                <button class="greenbtn" onclick="openpart('issuebookreport')">
                    <img src="images/checklist.png" width="25px" height="25px"/> ISSUE REPORT
                </button>
                <a href="Admin.html"><button class="greenbtn">
                    <img src="images/Logout.png" width="25px" height="25px"/> LOGOUT
                </button></a>
            </div>

            <div class="rightinnerdiv">
                <!-- BOOK REQUEST APPROVE -->
                <div id="bookrequestapprove" class="innerright portion" style="display:none">
                    <button class="greenbtn">BOOK REQUEST APPROVE</button>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    $u->requestbookdata();
                    $recordset=$u->requestbookdata();
                    ?>
                    <table>
                        <thead>
                            <tr><th>Person Name</th><th>Person Type</th><th>Book Name</th><th>Days</th><th>Approve</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach($recordset as $row){
                                echo "<tr>";
                                echo "<td>{$row[0]}</td>";
                                echo "<td>{$row[1]}</td>";
                                echo "<td>{$row[2]}</td>";
                                echo "<td>{$row[5]}</td>";
                                echo "<td><a href='approvebookrequest.php?reqid={$row[0]}&book={$row[5]}&userselect={$row[3]}&days={$row[6]}'><button class='btn-primary'>Approved</button></a></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- ADD BOOK -->
                <div id="addbook" class="innerright portion">
                    <button class="greenbtn">ADD NEW BOOK</button>
                    <form action="addbookserver_page.php" method="post" enctype="multipart/form-data">
                        <label>Book Name:</label><input type="text" name="bookname"/><br/>
                        <label>Detail:</label><input type="text" name="bookdetail"/><br/>
                        <label>Author:</label><input type="text" name="bookaudor"/><br/>
                        <label>Publication:</label><input type="text" name="bookpub"/><br/>
                        <label>Branch:</label>
                        <input type="radio" name="branch" value="other"/>Other
                        <input type="radio" name="branch" value="BSIT"/>BSIT
                        <input type="radio" name="branch" value="BSCS"/>BSCS
                        <input type="radio" name="branch" value="BSSE"/>BSSE<br/>
                        <label>Price:</label><input type="number" name="bookprice"/><br/>
                        <label>Quantity:</label><input type="number" name="bookquantity"/><br/>
                        <label>Book Photo:</label><input type="file" name="bookphoto"/><br/>
                        <input type="submit" value="SUBMIT"/>
                    </form>
                </div>

                <!-- ADD PERSON -->
                <div id="addperson" class="innerright portion" style="display:none">
                    <button class="greenbtn">ADD PERSON</button>
                    <form action="addpersonserver_page.php" method="post">
                        <label>Name:</label><input type="text" name="addname"/><br/>
                        <label>Password:</label><input type="password" name="addpass"/><br/>
                        <label>Email:</label><input type="email" name="addemail"/><br/>
                        <label>Choose type:</label>
                        <select name="type">
                            <option value="student">student</option>
                            <option value="teacher">teacher</option>
                        </select><br/>
                        <input type="submit" value="SUBMIT"/>
                    </form>
                </div>

                <!-- STUDENT RECORD -->
                <div id="studentrecord" class="innerright portion" style="display:none">
                    <button class="greenbtn">STUDENT RECORD</button>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    $u->userdata();
                    $recordset=$u->userdata();
                    ?>
                    <table>
                        <thead>
                            <tr><th>Name</th><th>Email</th><th>Type</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach($recordset as $row){
                                echo "<tr>";
                                echo "<td>{$row[1]}</td>";
                                echo "<td>{$row[2]}</td>";
                                echo "<td>{$row[4]}</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- ISSUE BOOK REPORT -->
                <div id="issuebookreport" class="innerright portion" style="display:none">
                    <button class="greenbtn">ISSUE BOOK RECORD</button>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    $u->issuereport();
                    $recordset=$u->issuereport();
                    ?>
                    <table>
                        <thead>
                            <tr><th>Days</th><th>Issue Name</th><th>Book Name</th><th>Issue Date</th><th>Return Date</th><th>Issue Type</th></tr>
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
                                echo "<td>{$row[4]}</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- ISSUE BOOK -->
                <div id="issuebook" class="innerright portion" style="display:none">
                    <button class="greenbtn">ISSUE BOOK</button>
                    <form action="issuebook_server.php" method="post">
                        <label>Choose Book:</label>
                        <select name="book">
                            <?php
                            $u=new data;
                            $u->setconnection();
                            $u->getbookissue();
                            $recordset=$u->getbookissue();
                            foreach($recordset as $row){
                                echo "<option value='{$row[2]}'>{$row[2]}</option>";
                            }            
                            ?>
                        </select><br/>
                        <label>Select Student:</label>
                        <select name="userselect">
                            <?php
                            $u=new data;
                            $u->setconnection();
                            $u->userdata();
                            $recordset=$u->userdata();
                            foreach($recordset as $row){
                                echo "<option value='{$row[1]}'>{$row[1]}</option>";
                            }            
                            ?>
                        </select><br/>
                        <label>Days:</label><input type="number" name="days"/><br/>
                        <input type="submit" value="SUBMIT"/>
                    </form>
                </div>

                <!-- BOOK DETAIL -->
                <div id="bookdetail" class="innerright portion" style="<?php echo (!empty($_REQUEST['viewid'])) ? '' : 'display:none'; ?>">
                    <button class="greenbtn">BOOK DETAIL</button>
                    <?php
                    if(!empty($_REQUEST['viewid'])){
                        $viewid=$_REQUEST['viewid'];
                        $u=new data;
                        $u->setconnection();
                        $u->getbookdetail($viewid);
                        $recordset=$u->getbookdetail($viewid);
                        foreach($recordset as $row){
                            $bookimg=$row[1];
                            $bookname=$row[2];
                            $bookdetail=$row[3];
                            $bookauthour=$row[4];
                            $bookpub=$row[5];
                            $branch=$row[6];
                            $bookprice=$row[7];
                            $bookava=$row[9];
                            $bookrent=$row[10];
                        }            
                    ?>
                    <img width="150px" src="uploads/<?php echo $bookimg; ?>"/>
                    <p><u>Book Name:</u> <?php echo $bookname; ?></p>
                    <p><u>Book Detail:</u> <?php echo $bookdetail; ?></p>
                    <p><u>Book Author:</u> <?php echo $bookauthour; ?></p>
                    <p><u>Book Publisher:</u> <?php echo $bookpub; ?></p>
                    <p><u>Book Branch:</u> <?php echo $branch; ?></p>
                    <p><u>Book Price:</u> <?php echo $bookprice; ?></p>
                    <p><u>Book Available:</u> <?php echo $bookava; ?></p>
                    <p><u>Book Rent:</u> <?php echo $bookrent; ?></p>
                    <?php } ?>
                </div>

                <!-- BOOK REPORT -->
                <div id="bookreport" class="innerright portion" style="display:none">
                    <button class="greenbtn">BOOK RECORD</button>
                    <?php
                    $u=new data;
                    $u->setconnection();
                    $u->getbook();
                    $recordset=$u->getbook();
                    ?>
                    <table>
                        <thead>
                            <tr><th>Book Name</th><th>Price</th><th>Qnt</th><th>Available</th><th>Rent</th><th>View</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach($recordset as $row){
                                echo "<tr>";
                                echo "<td>{$row[2]}</td>";
                                echo "<td>{$row[7]}</td>";
                                echo "<td>{$row[8]}</td>";
                                echo "<td>{$row[9]}</td>";
                                echo "<td>{$row[10]}</td>";
                                echo "<td><a href='admin_service_dashboard.php?viewid={$row[0]}'><button class='btn-primary'>View BOOK</button></a></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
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
            document.getElementById(portion).style.display = "block";  
        }
    </script>
</body>
</html>