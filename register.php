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
    <title>Register - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="icon" type="image/jpg" href="icon.png">

    <style>
        body {
            background-image: url('wall2.png');
            background-size: cover; 
            background-position: center;
        }
    </style>
    <script>
        function togglePassword() {
            var password = document.getElementById("password");

            if (password.type === "password") {
                password.type = "text";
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
                <button class="profile-button"><a href="login.php">Profile</a></button>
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

    <nav class="nav-welcome">Register</nav>

    <?php if (isset($_SESSION['error_message'])): ?>
        <p style="color:red; font-weight:bold; text-align:center;font-size:26px"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></p>
    <?php endif; ?>

    <form action="RegisterForm.php" method="POST" class="form-login" style="background-color: white;">
        Full Name:<br>
        <input type="text" name="username" required> <br><br>

        Phone Number:<br>
        <input type="number" name="phone" required> <br><br>

        Email Address:<br>
        <input type="email" name="email" required> <br><br>

        Age:<br>
        <input type="number" name="age" min="17" required> <br><br>

        Gender:<br>
        <select name="gender" required>
        <option value="" disabled selected>Select your gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Rather not to say">Rather not to say</option>
        </select>
        <br><br>

        State:<br>
        <select name="state" required>
        <option value="" disabled selected>Select your state</option>
        <option value="Johor">Johor</option>
        <option value="Kedah">Kedah</option>
        <option value="Kelantan">Kelantan</option>
        <option value="Kuala Lumpur">Kuala Lumpur</option>
        <option value="Labuan">Labuan</option>
        <option value="Melaka">Melaka</option>
        <option value="Negeri Sembilan">Negeri Sembilan</option>
        <option value="Pahang">Pahang</option>
        <option value="Penang">Penang</option>
        <option value="Perak">Perak</option>
        <option value="Perlis">Perlis</option>
        <option value="Putrajaya">Putrajaya</option>
        <option value="Sabah">Sabah</option>
        <option value="Sarawak">Sarawak</option>
        <option value="Selangor">Selangor</option>
        <option value="Terengganu">Terengganu</option>
        </select>
        <br><br>
        
        Password:<br>
        <input type="password" id="password" name="password" required> 
        <input type="checkbox" onclick="togglePassword()"> Show Password
        <br><br>

        Confirm Password:<br>
        <input type="password" id="confirm_password" name="confirm_password" required> 
        <br><br>

        <input type="checkbox" name="term" required> I agree with Terms and Conditions <br><br>

        <input type="submit" name="submit" value="Sign Up">
    </form>
</body>
</html>
