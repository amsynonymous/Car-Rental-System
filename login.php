
<html>
<head>
    <title>Login - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <style>
        body {
            background-image: url('wall.jpg');
            background-size: cover; 
            background-position: center;
        }
    </style>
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
</head>
<body>
    <header>
        <a href="index.php" style="text-decoration: none;"><h1 class="headerName">Kereta Sewa Ganu</h1> </a>   
        <nav class="nav-container">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="car.php">Cars</a></li>
                <li><a href="rent.php">Rent</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="teams.php">Our Teams</a></li>
            </ul>
        </nav>
        <div class="profile-login-container">
            <?php if (isset($_SESSION["username"])): ?>
                <form method="POST" style="display: inline;">
                    <button class="profile-button"><a href="profile.php">Profile</a></button>
                </form>
            <?php endif; ?>
        </div>
    </header>

    <nav class="nav-welcome" >Login</nav><br>

    <?php
    if (isset($_SESSION['register_success'])) {
        echo '<p style="color:green; font-weight:bold; text-align:center; font-size: 28px;background-color:white;">' . $_SESSION['register_success'] . '</p>';
        unset($_SESSION['register_success']); 
    }
    ?>

<?php
    session_start();

    $hostname = "localhost:3308";
    $username = "root";
    $password = "";
    $dbname = "carrentalsystemdb";

    $connect = mysqli_connect($hostname, $username, $password, $dbname) OR DIE ("Connection Failed");

    if (isset($_POST["submit"])) {
        $username = $_POST["username"];
        $password = $_POST["password"];

        $sql = "SELECT * FROM customer WHERE `Full Name` = '$username' AND Password = '$password'";
        $sendsql = mysqli_query($connect, $sql);
        if ($sendsql) {
            if (mysqli_num_rows($sendsql) > 0) {
                $_SESSION["username"] = $username;
                header("Location: index.php");
                exit();
            } else {
                echo '<p style="color:red; font-weight:bold; text-align:center;font-size:28px; background-color:white;"> Log-in Unsuccessful ! Try Again. </p>';
            }
        } else {
            echo '<p style="color:red; font-weight:bold; text-align:center;font-size: 28px; background-color:white;"> Log-in Unsuccessful ! Try Again. </p>';
        }
    }

    if (isset($_POST["logout"])) {
        session_destroy();
        header("Location: login.php");
        exit();
    }
?>
    
    <form action="" method="POST" class="form-login" style="background-color: white;">

        Username:<br>
        <input type="text" name="username"> <br><br>
        
        Password:<br>
        <input type="password" name="password" id="password"> <br>
        <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password  <br><br>

        <input type="submit" name="submit" value="Log In">
        Don't have an account? <a href="register.php" style = "text-decoration: none;">Sign Up!</a><br><br>

        <a href="forgotPassword.php" style="color: red; text-decoration: none;">Forgot Password</a><br><br>
        <button class="admin-login-button"><a href="adminlogin.php">Admin</a></button>

    </form>
    

</body>
</html>
