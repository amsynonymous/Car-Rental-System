<?php
session_start();

$hostname = "localhost:3308";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

if (isset($_SESSION["username"]))
{
    $name = $_SESSION["username"];

    $connect = mysqli_connect($hostname, $username, $password, $dbname) OR DIE ("Connection Failed");
    $sql = "SELECT * FROM customer WHERE `Full Name` = '$name'";

    $sendsql = mysqli_query($connect, $sql);

    if ($sendsql) 
    {
        if (mysqli_num_rows($sendsql) > 0) {
            $row = mysqli_fetch_assoc($sendsql);
            $phone = $row['Phone Number'];
            $age = $row['Age'];
            $email = $row['Email Address'];
            $gender = $row['Gender'];
            $state = $row['State'];
            $pass = $row['Password'];
        }
        
        else 
        
        {
            echo "<script type='text/javascript'>
                    alert('Profile load failed. Please try again.');
                    window.location.href = 'index.php';
                  </script>";
        }
    } 
    
    else 
    {
        echo "<script type='text/javascript'>
                    alert('Profile load failed. Please try again.');
                    window.location.href = 'index.php';
                  </script>";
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

<!DOCTYPE html>
<html>
    <head>
        <title>Profile - Car Rental System</title>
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
    </head>
    <body>
    <header>
            <h1 class="headerName">Kereta Sewa Ganu</h1>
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
        <button class="profile-button"><a href="profile.php">Profile</a></button>
        
        <?php if (isset($_SESSION["username"])): ?>
            <form method="POST" style="display: inline;">
                <button class="login-button" type="submit" name="logout">Logout</button>
            </form>
        </header>
            <nav class="nav-welcome"> <i class="fa-solid fa-user" style="color: #000000;"></i> Profile</nav>
            <body>
            <form action="ProfileUpdateForm.php" method="POST" class="form-login">
            
                Full Name:<br>
                <input type="text" name="username" value="<?php echo $name ?>" required disabled> <br><br>

                Phone Number:<br>
                <input type="text" name="phone" value="<?php echo $phone ?>" required> <br><br>

                Email Address:<br>
                <input type="email" name="email" value="<?php echo $email ?>" required> <br><br>

                Age:<br>
                <input type="number" name="age" min="17" value="<?php echo $age ?>" required> <br><br>

                Gender:<br>
                <select name="gender" required>
                    <option value="" disabled>Select your gender</option>
                    <option value="Male" <?php if ($gender == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if ($gender == 'Female') echo 'selected'; ?>>Female</option>
                    <option value="Rather not to say" <?php if ($gender == 'Rather not to say') echo 'selected'; ?>>Rather not to say</option>
                </select>
                <br><br>

                State:<br>
                <select name="state" required>
                    <option value="" disabled>Select your state</option>
                    <option value="Johor" <?php if ($state == 'Johor') echo 'selected'; ?>>Johor</option>
                    <option value="Kedah" <?php if ($state == 'Kedah') echo 'selected'; ?>>Kedah</option>
                    <option value="Kelantan" <?php if ($state == 'Kelantan') echo 'selected'; ?>>Kelantan</option>
                    <option value="Kuala Lumpur" <?php if ($state == 'Kuala Lumpur') echo 'selected'; ?>>Kuala Lumpur</option>
                    <option value="Labuan" <?php if ($state == 'Labuan') echo 'selected'; ?>>Labuan</option>
                    <option value="Melaka" <?php if ($state == 'Melaka') echo 'selected'; ?>>Melaka</option>
                    <option value="Negeri Sembilan" <?php if ($state == 'Negeri Sembilan') echo 'selected'; ?>>Negeri Sembilan</option>
                    <option value="Pahang" <?php if ($state == 'Pahang') echo 'selected'; ?>>Pahang</option>
                    <option value="Penang" <?php if ($state == 'Penang') echo 'selected'; ?>>Penang</option>
                    <option value="Perak" <?php if ($state == 'Perak') echo 'selected'; ?>>Perak</option>
                    <option value="Perlis" <?php if ($state == 'Perlis') echo 'selected'; ?>>Perlis</option>
                    <option value="Putrajaya" <?php if ($state == 'Putrajaya') echo 'selected'; ?>>Putrajaya</option>
                    <option value="Sabah" <?php if ($state == 'Sabah') echo 'selected'; ?>>Sabah</option>
                    <option value="Sarawak" <?php if ($state == 'Sarawak') echo 'selected'; ?>>Sarawak</option>
                    <option value="Selangor" <?php if ($state == 'Selangor') echo 'selected'; ?>>Selangor</option>
                    <option value="Terengganu" <?php if ($state == 'Terengganu') echo 'selected'; ?>>Terengganu</option>
                </select>
                <br><br>
                
                New Password:<br>
                <input type="password" id="password" name="password" required> 
                <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password
                <br><br>

                Confirm Password:<br>
                <input type="password" id="confirm_password" name="confirm_password" required> 
                <br><br>
    
            <input type="submit" name="submit" value="Edit Profile">
        </form>
            </body>

            
            
        <?php else: ?>
            <button class="login-button"><a href="login.php">Login</a></button>
        <?php endif; ?>
    </div>
        
        
        <script src="script.js"></script>

        
    </body>
</html>
