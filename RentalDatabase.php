<?php
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');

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

if (isset($_SESSION["username"])) {
    $name = $_SESSION["username"];

    $connect = mysqli_connect($hostname, $username, $password, $dbname) OR DIE ("Connection Failed");
    $sql = "SELECT * FROM rental ORDER BY `rental`.`Pickup Date` DESC";

    $sendsql = mysqli_query($connect, $sql);
}


$current_date = date('Y-m-d', strtotime('+1 day'));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rental Database - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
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
        <a href="adminindex.php"><h1 class="headerName" style="color:#ddd;">‎‎  Kereta Sewa Ganu</h1></a>
    </header>
    <nav class="nav-container">
        <ul class="nav-links">
            <li><a href="adminIndex.php">Home</a></li>
            <li><a href="AdminProfile.php">Profile</a></li>
            <li><a href="?logout=true">Logout</a></li>
        </ul>
    </nav>

    <br><br>   

    <nav class="nav-welcome" style="font-size:60px; font-family: Samsung;">Rental Database
    <br><i class="fa-solid fa-receipt fa-2x"></i> <br> </nav>

    <div class="center-container">
        <?php if (mysqli_num_rows($sendsql) > 0): ?>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Rent ID</th>
                    <th>Car</th>
                    <th>Pickup Date</th>
                    <th>Pickup Location</th>
                    <th>Dropoff Date</th>
                    <th>Dropoff Location</th>
                    <th>Total Amount</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($sendsql)): ?>
                    <?php
                        $pickup_date = $row['Pickup Date'];
                        $disable_cancel = (strtotime($pickup_date) < strtotime($current_date)) ? true : false;
                    ?>
                    <tr>
                        <td><?php echo $row['CustName']; ?></td>
                        <td><?php echo $row['RentID']; ?></td>
                        <td><?php echo $row['CarModel']; ?></td>
                        <td><?php echo $row['Pickup Date']; ?></td>
                        <td><?php echo $row['Pickup Location']; ?></td>
                        <td><?php echo $row['Dropoff Date']; ?></td>
                        <td><?php echo $row['Dropoff Location']; ?></td>
                        <td><?php echo $row['Total Amount']; ?></td>
                        <td>
                            <form method="POST" action="delete_rental.php" onsubmit="confirmDeletion(event);">
                                <input type="hidden" name="rental_id" value="<?php echo $row['RentID']; ?>">
                                <button type="submit" class="delete-button" <?php echo $disable_cancel ? 'disabled' : ''; ?>>Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="font-size:48px;">No Rental data found :(</p>
        <?php endif; ?>
    </div>
</body>
</html>
