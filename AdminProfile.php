<?php
session_start();


if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: adminLogin.php");
    exit();
}

    $hostname = "localhost:3308";
    $username = "root";
    $password = "";
    $dbname = "carrentalsystemdb";
    
    if (isset($_SESSION["username"]))
    {
        $name = $_SESSION["username"];
    
        $connect = mysqli_connect($hostname, $username, $password, $dbname) OR DIE ("Connection Failed");
        $sql = "SELECT * FROM admin WHERE `AdminName` = '$name'";
    
        $sendsql = mysqli_query($connect, $sql);
    
        if ($sendsql) 
        {
            if (mysqli_num_rows($sendsql) > 0) {
                $row = mysqli_fetch_assoc($sendsql);

                $email = $row['AdminEmail'];
                $pass = $row['AdminPassword'];
            }
            
            else 
            
            {
                echo "<script type='text/javascript'>
                        alert('Profile load failed. Please try again.');
                        window.location.href = 'adminindex.php';
                      </script>";
            }
        } 
        
        else 
        {
            echo "<script type='text/javascript'>
                        alert('Profile load failed. Please try again.');
                        window.location.href = 'adminindex.php';
                      </script>";
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Home - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script>
        function togglePassword() 
        {
            var password = document.getElementById("password");
            var checkbox = document.getElementById("showPassword");

            if (checkbox.checked) 
            {
                password.type = "text";
            } 
            
            else 
            {
                password.type = "password";
            }
        }

    </script>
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

    <nav class="nav-welcome" style="font-size:60px;
    font-family: Samsung;"><i class="fa-solid fa-user" style="color: #000000;"></i> Profile
    </nav>
    <body>
            <form action="ProfileUpdateAdminForm.php" method="POST" class="form-login">
            
                Full Name:<br>
                <input type="text" name="username" value="<?php echo $name ?>" required disabled> <br><br>

                Email Address:<br>
                <input type="email" name="email" value="<?php echo $email ?>" required> <br><br>

                New Password:<br>
                <input type="password" id="password" name="password" value="<?php echo $pass ?>" required> 
                <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password
                <br><br>

                Confirm Password:<br>
                <input type="password" id="confirm_password" name="confirm_password" required> 
                <br><br>
    
            <input type="submit" name="submit" value="Edit Profile">
        </form>
            </body>
</body>
</html>
