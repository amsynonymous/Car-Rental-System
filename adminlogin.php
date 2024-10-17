<html>
    <head>
        <title>Admin Login</title>
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <link rel="icon" type="image/jpg" href="icon.png">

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
            </ul>
    </nav>

 </header>

 <nav class="nav-welcome">Admin Login</nav><br>
 <form action="" method="POST" class="form-login">

        Username:<br>
        <input type="text" name="username"> <br><br>
        
        Password:<br>
        <input type="password" name="password" id="password"> <br>
        <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password  <br><br>

        <input type="submit" name="submit" value="Log In">

        <button class="admin-login-button"><a href="login.php">Customer</a></button>

    </form>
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

    $sql = "SELECT * FROM admin WHERE `AdminName` = '$username' AND `AdminPassword` = '$password'";
    $sendsql = mysqli_query($connect, $sql);
    if ($sendsql) {
        if (mysqli_num_rows($sendsql) > 0) {
            $_SESSION["username"] = $username;
            echo "<script type='text/javascript'>
            alert('Login successfully!');
          </script>";
            header("Location: adminIndex.php");
            exit();
        } else {
            echo "<script type='text/javascript'>
                    alert('Login Failed!');
                    window.location.href = 'adminlogin.php';
                  </script>";
        }
    } else {
        echo "<script type='text/javascript'>
                    alert('Login Failed!');
                    window.location.href = 'adminlogin.php';
                  </script>";
    }
}

if (isset($_POST["logout"])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
    </body>
</html>