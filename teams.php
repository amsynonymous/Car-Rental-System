<?php
session_start();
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

<!DOCTYPE html>
<html>
<head>
    <title>Team - Car Rental System</title>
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
        <?php else: ?>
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

<section id="team" class="team-section">

    <div class="logo-uitm">
        <img src="members/.png">
    </div>

    <nav class="nav-welcome">Our Teams</nav><br>

    <div class="team-container">
        <div class="team-box">
            <img src="members/amsyar.png">
            <h3>Amsyar Najwan</h3>
            <p>2022604082</p>
    
        </div>
        <div class="team-box">
            <img src="members/nazhan.jpg">
            <h3>Nazhan Syahmi</h3>
            <p>2022488304</p>
        </div>
        <div class="team-box">
            <img src="members/bakhtiar.jpg">
            <h3>Nik Shah Bakhtiar</h3>
            <p>2022482836</p>
        </div>
        <div class="team-box">
            <img src="members/khai.png">
            <h3> Khairol Anwar</h3>
            <p>2022854774</p>
        </div>
    </div>
</section>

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
