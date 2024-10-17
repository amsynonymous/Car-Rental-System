<!DOCTYPE html>
<html>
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

<head>
    <title>Cars - Car Rental System</title>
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

    <nav class="nav-welcome">Cars</nav><br>

    <div class="center-container">
    <button class="filter-button" onclick="scrollToSection('compact')">Compact</button>
    <button class="filter-button" onclick="scrollToSection('sedan')">Sedan</button>
    <button class="filter-button" onclick="scrollToSection('MPV')">MPV</button>
    <button class="filter-button" onclick="scrollToSection('SUV')">SUV</button>
    <button class="filter-button" onclick="scrollToSection('Sport')">Sport</button>
    </div><br><br>

    <nav class="nav-section-03">Popular This Week</nav><br><br>

    <div class="slideshow-container">
        <div class="slides active-slide">
            <img src="cars/wallpaper/axia.jpg">
        </div>
        <div class="slides">
            <img src="cars/wallpaper/ativa.jpg">
        </div>
        <div class="slides">
            <img src="cars/wallpaper/bezza.jpg">
        </div>
        <div class="slides">
            <img src="cars/wallpaper/myvi.jpg">
        </div>
    </div><br>

    <div class="dot-container">
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
        <span class="dot" onclick="currentSlide(4)"></span>
    </div>
    
    
    <br><br><div class="nav-section" id="compact"><br>Compact<br>‎ </div>
   

    <table class="car-table">
        <tr>
            <td>
                <img src="cars/compact/axia.png" >
                <div class="car-details">
                    <h3>Perodua Axia (Auto)</h3>
                    <p>5 Passengers <br> 2 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM120.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/compact/myvi.png" >
                <div class="car-details">
                    <h3>Perodua Myvi 2014 (Auto)</h3>
                    <p>5 Passengers <br> 2 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM120.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/compact/viva.png" >
                <div class="car-details">
                    <h3>Perodua Viva (Manual)</h3>
                    <p>5 Passengers <br> 2 Luggage <br> Petrol <br> Manual</p>
                    <p class="car-details-price">Start from RM90.00 / per day</p>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <img src="cars/compact/iriz.png" >
                <div class="car-details">
                    <h3>Proton Iriz (Auto)</h3>
                    <p>5 Passengers <br> 2 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM120.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/compact/vivaElite.png" >
                <div class="car-details">
                    <h3>Perodua Viva (Auto)</h3>
                    <p>5 Passengers <br> 2 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM100.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/compact/myviNew.png" >
                <div class="car-details">
                    <h3>Perodua Myvi 2023 (Auto)</h3>
                    <p>5 Passengers <br> 2 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM170.00 / per day</p>
                </div>
            </td>
        </tr>
    </table>

    <br><br><div class="nav-section" id="sedan"><br>Sedan<br>‎ </div>

    <table class="car-table">
        <tr>
            <td>
            <img src="cars/sedan/altis.jpg">
                <div class="car-details">
                    <h3>Toyota Altis E Spec 2011 (Auto)</h3>
                    <p>5 Passengers <br> 3 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM160.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/sedan/almera.jpg">
                <div class="car-details">
                    <h3>Nissan Almera (Auto)</h3>
                    <p>5 Passengers <br> 3 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM140.00 / per day</p>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <img src="cars/sedan/city.jpg">
                <div class="car-details">
                    <h3>Honda City 2017 (Auto)</h3>
                    <p>5 Passengers <br> 3 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM180.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/sedan/vios.png">
                <div class="car-details">
                    <h3>Toyota Vios 2017 (Auto)</h3>
                    <p>5 Passengers <br> 3 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM160.00 / per day</p>
                </div>
            </td>
        </tr>
    </table>

    <br><br><div class="nav-section" id="MPV"><br>MPV<br>‎ </div>


    <table class="car-table">
        <tr>
            <td>
                <img src="cars/MPV/alphard.png">
                <div class="car-details">
                    <h3>Toyota Alphard 2016 (Auto)</h3>
                    <p>7 Passengers <br> 6 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM800.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/MPV/vellfire.png">
                <div class="car-details">
                    <h3>Toyota Vellfire 2019 (Auto)</h3>
                    <p>7 Passengers <br> 6 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM750.00 / per day</p>
                </div>
            </td>
        </tr>
        <tr>
            
        <td>
                <img src="cars/MPV/harrier.png">
                <div class="car-details">
                    <h3>Toyota Harrier 2016 (Auto)</h3>
                    <p>7 Passengers <br> 5 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM450.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/MPV/estima.png">
                <div class="car-details">
                    <h3>Toyota Estima 2013 (Auto)</h3>
                    <p>7 Passengers <br> 6 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM480.00 / per day</p>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <img src="cars/MPV/alza.jpg">
                <div class="car-details">
                    <h3>Perodua Alza (Auto)</h3>
                    <p>7 Passengers <br> 4 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM200.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/mpv/exora.jpg">
                <div class="car-details">
                    <h3>Proton Exora Bold (Auto)</h3>
                    <p>7 Passengers <br> 4 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM200.00 / per day</p>
                </div>
            </td>
        </tr>
    </table>

    <br><br><div class="nav-section" id="SUV"><br>SUV<br>‎ </div>


    <table class="car-table">
        <tr>
            <td>
                <img src="cars/SUV/evoque.png">
                <div class="car-details">
                    <h3>Ranger Rover Evoque 2016 (Auto)</h3>
                    <p>5 Passengers <br> 5 Luggage <br> Diesel <br> Auto</p>
                    <p class="car-details-price">Start from RM800.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/SUV/g-wagon.png">
                <div class="car-details">
                    <h3>Mercedes-Benz G-Wagon 2018 (Auto)</h3>
                    <p>5 Passengers <br> 4 Luggage <br> Diesel <br> Auto</p>
                    <p class="car-details-price">Start from RM1,100.00 / per day</p>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <img src="cars/SUV/land cruiser.png">
                <div class="car-details">
                    <h3>Toyota Land Cruiser <br>Super King 2013 (Auto)</h3>
                    <p>5 Passengers <br> 5 Luggage <br> Diesel <br> Auto</p>
                    <p class="car-details-price">Start from RM550.00 / per day</p>
                </div>
            </td>
            
            <td>
                <img src="cars/SUV/fortuner.png">
                <div class="car-details">
                    <h3>Toyota Fortuner 2018 (Auto)</h3>
                    <p>7 Passengers <br> 5 Luggage <br> Diesel <br> Manual</p>
                    <p class="car-details-price">Start from RM450.00 / per day</p>
                </div>
            </td>
        </tr>
    </table>

    <br><br><div class="nav-section" id="Sport"><br>Sport<br>‎ </div>


    <table class="car-table">
        <tr>
            <td>
                <img src="cars/sports/aventador.png">
                <div class="car-details">
                    <h3>Lamborghini Aventador (Auto)</h3>
                    <p>2 Passengers <br> 6 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM2,500.00 / per day</p>
                </div>
            </td>
            <td>
                <img src="cars/sports/f430.png">
                <div class="car-details">
                    <h3>Ferrari F430 (Auto)</h3>
                    <p>2 Passengers <br> 2 Luggage <br> Petrol <br> Auto</p>
                    <p class="car-details-price">Start from RM5,000.00 / per day</p>
                </div>
            </td>
        </tr>
    </table>

    <button id="scrollToTopButton" title="Go to top">Top</button>

    <script src="script.js">
        
    </script>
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
