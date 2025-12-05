<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SCSIT AMS</title>
    <!-- BOOTSTRAP & FONT AWESOME -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/custom.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />

    <style>
        /* Root Colors */
        :root {
            --primary: #6a11cb;
            --secondary: #2575fc;
            --accent: #f87171;
            --bg-dark: #0f172a;
            --bg-panel: rgba(255,255,255,0.05);
            --text-light: #e5e7eb;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 30%, #1e293b 100%);
            color: var(--text-light);
            overflow-x: hidden;
        }

        /* Top Navbar */
        .navbar-cls-top {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border: none;
            padding: 12px 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.25);
            transition: 0.3s;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #fff !important;
        }
        .navbar-brand img {
            width: 50px;
            height: 50px;
            border-radius: 10%;
            margin-right: 10px;
            transition: transform 0.3s ease;
        }
        .navbar-brand img:hover {
            transform: rotate(10deg) scale(1.05);
        }
        .btn-danger {
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 25px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            background: #fff;
            color: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        /* Sidebar */
        .navbar-side {
            background: var(--bg-panel);
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255,255,255,0.1);
            min-height: 100vh;
            width: 250px;
            position: fixed;
            transition: all 0.3s ease;
            box-shadow: 5px 0 20px rgba(0,0,0,0.3);
        }
        #main-menu > li > a {
            color: #d1d5db;
            padding: 14px 20px;
            display: block;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }
        #main-menu > li > a:hover {
            background: rgba(255,255,255,0.08);
            border-left: 4px solid var(--secondary);
            color: #fff;
            transform: translateX(6px);
        }
        .nav-second-level {
            background: rgba(255,255,255,0.05);
            margin-left: 10px;
            border-left: 2px solid var(--secondary);
            display: none;
            transition: 0.4s ease;
        }
        .nav-second-level li a {
            color: #b3c2e0;
            padding: 10px 30px;
            font-size: 0.9em;
        }
        #main-menu li:hover .nav-second-level {
            display: block;
        }

        /* Page wrapper */
        #page-wrapper { margin-left: 260px; padding: 25px; transition: 0.3s; }
        #page-inner { background: var(--bg-panel); border-radius: 15px; padding: 25px; box-shadow: 0 0 25px rgba(0,0,0,0.4); animation: fadeIn 1s ease; }

        /* Responsive */
        @media (max-width: 992px){
            .navbar-side { left: -250px; position: absolute; }
            .navbar-side.active { left: 0; }
            #page-wrapper { margin-left: 0; }
        }

        @keyframes fadeIn { 0% {opacity:0; transform: translateY(15px);} 100% {opacity:1; transform: translateY(0);} }
    </style>

    <script>
        function toggleSidebar() {
            document.querySelector('.navbar-side').classList.toggle('active');
        }
    </script>
</head>
<body>
    <div id="wrapper">
        <!-- Top Navbar -->
        <nav class="navbar navbar-default navbar-cls-top" role="navigation">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" onclick="toggleSidebar()">
                    <span class="icon-bar" style="background:white"></span>
                    <span class="icon-bar" style="background:white"></span>
                    <span class="icon-bar" style="background:white"></span>
                </button>
                <a class="navbar-brand"><img src="img/scsit_logo.png"> SCSIT AMS</a>
            </div>
            <div style="float:right;padding:15px 50px;">
                <form method="post">
                    <button id="logout" name="logout" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </nav>

        <!-- Sidebar -->
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                    <li><a href="dashboard.php"><i class="fa fa-home fa-2x"></i> Home Page</a></li>
                    <li>
                        <a href="#"><i class="fa fa-users fa-2x"></i> Faculty Management<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="add_faculty.php">Add Faculty</a></li>
                            <li><a href="view_faculty.php">View Faculty</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#"><i class="fa fa-users fa-2x"></i> Student Management<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="add_student.php">Add A Student</a></li>
                            <li><a href="bulk_stu_det.php">Add Multiple Student</a></li>
                            <li><a href="view_stu.php">View Student</a></li>
                            <!-- <li><a href="assign_spec_sub.php">Assign Special Subject</a></li> -->
                        </ul>
                    </li>
                    <li><a href="at.php"><i class="fa fa-file fa-2x"></i> Attendance</a></li>
                    <li>
                        <a href="#"><i class="fa fa-download fa-2x"></i> Backup Data<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li><a href="backup_det.php">Student Data Backup</a></li>
                            <li><a href="backup_at_det.php">Attendance Data Backup</a></li>
                        </ul>
                    </li>
                    <li><a href="contact_us.php"><i class="fa fa-external-link fa-2x"></i> Contact Us</a></li>
                </ul>
            </div>
        </nav>

        <div id="page-wrapper">
            <div id="page-inner">
