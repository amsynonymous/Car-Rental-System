<html>
<?php
session_start();

if (isset($_POST['submit'])) 
{
    $hostname = "localhost:3306";
        $username = "root";
        $password = "";
        $dbname = "carrentalsystemdb";
        
        $connect = mysqli_connect($hostname, $username, $password, $dbname) 
        OR DIE ("CONNECTION FAILED");

        $name = $_POST["name"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $msg = $_POST["msg"];

        $sql = "INSERT INTO message (`Full Name`, `Email Address`, `Phone Number`,`Message`) VALUES ('$name', '$email','$phone','$msg')";
                
        $sendsql = mysqli_query($connect, $sql);

        if($sendsql)
        {
            echo "<script type='text/javascript'>alert('Message sent successfully!');</script>";
        }
        else
        {
            echo "<script type='text/javascript'>alert('Message send failed!');</script>";
        }
}
?>

<?php
if (isset($_POST['logout'])) 
{
    session_unset(); 
    session_destroy(); 
    header("Location: index.php");
    exit;
}
?>    

<head>
    <title>Contact - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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
        
            <?php if (isset($_SESSION["username"])): ?>
                <form method="POST" style="display: inline;">
                    <button class="login-button" type="submit" name="logout">Logout</button>
                </form>
            <?php else: ?>
                <button class="login-button"><a href="login.php">Login</a></button>
            <?php endif; ?>
        </div>
    </header>

    <nav class="nav-welcome">Contact Us</nav><br><br>

    <div class="nav-section"><br>Contact Info <br> ‎
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15893.17571090813!2d103.0908219935791!3d5.2164353299320725!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31b7c1a1a316ae8b%3A0xf826b505cb8687ff!2sTaman%20Safiah%20Murni%2C%20Padang%20Mengkuang%2C%20Bukit%20Payong%20Marang%2021400%20Terengganu!5e0!3m2!1sen!2smy!4v1716764786959!5m2!1sen!2smy" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

        <div style="font-size:24px;"> 
            <i class="fa-solid fa-location-dot"></i> &nbsp;Taman Safiah Murni, Bukit Payong, 21400 Marang, Terengganu. <br>
            <div style="margin-top: 10px;"></div>
            <i class="fa-solid fa-envelope"></i> &nbsp; keretasewaganu@gmail.com <br>
            <div style="margin-top: 10px;"></div>
            <i class="fa-solid fa-phone"></i> &nbsp; 011-2365 3839 <br>
        </div>
    </div>

    <div class="nav-section"><br>Keep In Touch with Us <br> ‎
        <div style="font-size:30px;">
            <div class="form-container">
                <fieldset>
                    <legend class="legend-about">Feel Free Fill The Form</legend>
                    <form action="" method="POST">
                        <div style="font-size:18px; text-align:left;">
                            Full Name :<br>
                            <input type="text" name="name"> <br><br>
                            Email Address :<br>
                            <input type="text" name="email"> <br><br>
                            Phone Number :<br>
                            <input type="text" name="phone"> <br><br>
                            Message :<br>
                            <textarea name="msg" rows="5" cols="50"></textarea> <br><br>

                            <input type="submit" name="submit" value="Send Message">
                        </div>
                    </form>
                </fieldset>
                <br>
            </div>
            <br>
        </div>
    </div>

    <footer class="footer">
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
