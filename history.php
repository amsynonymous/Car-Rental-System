<!DOCTYPE html>
<html>
<?php
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');

if (isset($_SESSION["username"]))
{
    $name = $_SESSION["username"];

    $hostname = "localhost:3308";
    $username = "root";
    $password = "";
    $dbname = "carrentalsystemdb";

    $connect = mysqli_connect($hostname, $username, $password, $dbname) OR DIE ("Connection Failed");
    $sql = "SELECT * FROM rental WHERE `custName` = '$name' ORDER BY `rental`.`Pickup Date` DESC";

    $sendsql = mysqli_query($connect, $sql);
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
    <title>Rent - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/style1.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
    .styled-select 
    {
        font-family: Samsung;
        width: 100%;
        padding: 10px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
        appearance: none;
        background: white url('data:image/svg+xml;base64,PHN2ZyB2aWV3Qm94PSIwIDAgMTAwIDEwMCIgd2lkdGg9IjEwIiBoZWlnaHQ9IjEwIj48cGF0aCBmaWxsPSIjMDAwIiBkPSJNNTAgNjZMMTAgMTEuOTloODBMNTAgNjZ6Ij48L3BhdGg+PC9zdmc+') no-repeat right 10px center;
    }

    .styled-select:focus 
    {
        border-color: #555;
        outline: none;
    }

    .car-image 
    {
        width: 100%;
        height: auto;
        margin-top: 20px;
    }

    .steps-container 
    {
        text-align: center;
        margin: 40px 0;
    }

    .step i 
    {
        font-size: 70px;
        margin-bottom: 10px;
        color: #333;
    }

    .step 
    {
        display: inline-block;
        width: 30%;
        padding: 20px;
        box-sizing: border-box;
        vertical-align: top;
    }

    .step-number 
    {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .step-description 
    {
        font-size: 16px;
    }

    input[type="datetime-local"] 
    {
        font-family: Samsung;
        width: 100%;
        padding: 10px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    input[type="datetime-local"]:focus 
    {
        border-color: #555;
        outline: none;
    }

    .center-container {
        text-align: center;
        margin-top: 20px;
    }

    table {
        width: 80%;
        border-collapse: collapse;
        margin-top: 20px;
        margin-bottom: 100px;
    }

    th, td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        font-size: 26px;
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #f5f5f5;
    }

    .delete-button {
        font-family: Samsung;
        background-color: red;
        color: white;
        border: none;
        padding: 10px;
        cursor: pointer;
        border-radius: 5px;
    }

    .delete-button:hover {
        background-color: darkred;
    }

    .delete-button:disabled {
        background-color: grey;
        cursor: not-allowed;
    }
    </style>

    <script>
        function confirmDeletion(event) {
            if (!confirm("Are you sure you want to delete this rental?")) {
                event.preventDefault();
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

    <nav class="nav-welcome">Your Rental</nav> <br> <br>
    <div class="center-container">
        <?php if (mysqli_num_rows($sendsql) > 0): ?>
            <table>
                <tr>
                    <th>Rent ID</th>
                    <th>Car Model</th>
                    <th>Pickup Date</th>
                    <th>Pickup Location</th>
                    <th>Drop Date</th>
                    <th>Drop Location</th>
                    <th>Total Amount</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($sendsql)): ?>
                    <?php
                        $current_date = date('Y-m-d', strtotime('+1 day'));
                        $pickup_date = $row['Pickup Date'];
                        $disable_cancel = (strtotime($pickup_date) < strtotime($current_date)) ? true : false;
                    ?>
                    <tr>
                        <td><?php echo $row['RentID']; ?></td>
                        <td><?php echo $row['CarModel']; ?></td>
                        <td><?php echo $row['Pickup Date']; ?></td>
                        <td><?php echo $row['Pickup Location']; ?></td>
                        <td><?php echo $row['Dropoff Date']; ?></td>
                        <td><?php echo $row['Dropoff Location']; ?></td>
                        <td><?php echo $row['Total Amount']; ?></td>
                        <td>
                            <form method="POST" action="cancel_rental.php" onsubmit="confirmDeletion(event);">
                                <input type="hidden" name="rental_id" value="<?php echo $row['RentID']; ?>">
                                <button type="submit" class="delete-button" <?php echo $disable_cancel ? 'disabled' : ''; ?>>Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="font-size:48px;">No rental history found :(</p>
        <?php endif; ?>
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
