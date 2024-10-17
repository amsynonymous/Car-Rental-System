<?php
session_start();

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: adminLogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Home - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Samsung, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #333;
            color: white;
            padding: 10px 0;
            text-align: center;
        }
        header a {
            text-decoration: none;
            color: white;
        }
        .nav-container {
            text-align: center;
            background-color: #444;
            padding: 10px 0;
        }
        .nav-links {
            list-style: none;
            padding: 0;
        }
        .nav-links li {
            display: inline;
            margin: 0 15px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
        .nav-welcome {
            text-align: center;
            padding: 15px 0;
            font-size: 24px;
            margin: 20px 0;
        }
        .content {
            text-align: center;
            padding: 20px;
        }
        .admin-option {
            display: inline-block;
            margin: 20px;
            padding: 20px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 200px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .admin-option a {
            display: block;
            margin-top: 10px;
            color: #333;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
        }
        .admin-option a:hover {
            text-decoration: underline;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 0;
            position: absolute;
            width: 100%;
            bottom: 0;
        }
        .footer-content {
            display: flex;
            justify-content: space-around;
        }
        .footer-section {
            flex: 1;
            padding: 10px;
        }
        .footer-section h2 {
            margin-top: 0;
        }
        .footer-section p, .footer-section a {
            color: white;
            text-decoration: none;
        }
        .footer-bottom {
            margin-top: 10px;
        }
        .fa {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <header>
        <a href="adminIndex.php"><h1 class="headerName" style="color:#ddd;">‎‎  Kereta Sewa Ganu</h1></a>
    </header>
    <nav class="nav-container">
        <ul class="nav-links">
            <li><a href="adminIndex.php">Home</a></li>
            <li><a href="AdminProfile.php">Profile</a></li>
            <li><a href="?logout=true">Logout</a></li>
        </ul>
    </nav>

    <br><br>   

    <nav class="nav-welcome" style="font-size:60px;">Admin Homepage</nav>
    <nav class="nav-welcome">Welcome, Admin <?php echo $_SESSION["username"]; ?> !</nav>
    
    <div class="content">
        <div class="admin-option">
            <h3>Customer Database</h3>
            <a href="CustomerDatabase.php"><i class="fa-solid fa-users fa-7x"></i> <br><br></a>
            <a href="CustomerDatabase.php">View</a>
        </div>
        <div class="admin-option">
            <h3>Rental Database</h3>
            <a href="RentalDatabase.php"><i class="fa-solid fa-receipt fa-7x"></i> <br><br></a>
            <a href="RentalDatabase.php">View</a>
        </div>
        <div class="admin-option">
            <h3>Car Management</h3>
            <a href="CarManagement.php"><i class="fa-solid fa-car fa-7x"></i><br><br></a>
            <a href="CarManagement.php">Manage</a>
        </div>
        <div class="admin-option">
            <h3>View Report</h3>
            <a href="GenerateReport.php"><i class="fa-solid fa-file-export fa-7x"></i><br><br></a>
            <a href="GenerateReport.php">View</a>
        </div>
    </div>

    <br>

    <footer>
        <div class="footer-content">
            <div class="footer-section about">
                <h2>About Us</h2>
                <p>Kereta Sewa Ganu is a trusted car rental service provider in Terengganu. We offer a wide range of vehicles to suit your needs at competitive prices.</p>
            </div>
            <div class="footer-section contact">
                <h2>Contact Us</h2>
                <p><i class="fa-solid fa-location-dot"></i> Taman Safiah Murni, Bukit Payong, 21400 Marang, Terengganu.</p>
                <p><i class="fa-solid fa-envelope"></i> keretasewaganu@gmail.com</p>
                <p><i class="fa-solid fa-phone"></i> 011-2365 3839</p>
            </div>
            <div class="footer-section social">
                <h2>Follow Us</h2>
                <p>
                    <i class="fa-brands fa-facebook-f"></i>
                    <i class="fa-brands fa-twitter"></i>
                    <i class="fa-brands fa-instagram"></i>
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2024 Kereta Sewa Ganu
        </div>
    </footer>
</body>
</html>
