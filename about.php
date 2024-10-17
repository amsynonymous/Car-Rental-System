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
    <title>About - Car Rental System</title>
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
            <button class="profile-button"><a href="login.php">Login</a></button>
        <?php endif; ?>
        
        <?php if (isset($_SESSION["username"])): ?>
            <form method="POST" style="display: inline;">
                <button class="login-button" type="submit" name="logout">Logout</button>
            </form>
        <?php endif; ?>
    </div>
        </header>

        <nav class="nav-welcome">About Us</nav><br><br>

        <img style="width: 50%; height: 50%;display: block; margin-left: auto; margin-right: auto;" src="media/about.jpg" >

        <div class="nav-container" style="font-size:24px;">
    <p><span class="highlight">Kereta Sewa Ganu (KSG)</span> is a renowned car rental company located in Kuala Terengganu, Malaysia. We are proud to serve a wide range of locations including:</p>
    <ul>
        <li>Kuala Terengganu</li>
        <li>Kuala Nerus</li>
        <li>Marang</li>
        <li>Kuala Berang</li>
    </ul>
    <p>Our operating hours are from 09:00 to 23:00, Monday through Sunday, ensuring that you have access to our services whenever you need them.</p>
    <p>We are pleased to share that KSG has received outstanding reviews, boasting a 4.8-star rating on Facebook. Our commitment to excellent customer service and reliable vehicles has earned us the trust and satisfaction of our customers.</p>
    
    <div style="transform: scale(1.5); margin: 0 20px;color: inherit; justify-content: center; display: flex;text-decoration: none;">
    <a href="https://www.facebook.com/keretasewaganudotcom/" class="social-icon" target="_blank"><i class="fa-brands fa-facebook"></i></a>&nbsp;&nbsp; 
        <a href="https://www.instagram.com "target="_blank"><i class="fa-brands fa-instagram"></i></a>&nbsp;&nbsp; 
        <a href="https://www.tiktok.com" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
</div>
</div>


        
</body>

</html>
