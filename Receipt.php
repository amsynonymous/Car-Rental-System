<?php
session_start();

$hostname = "localhost:3308";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

$user = $_SESSION["username"];
$totalPrice = $_SESSION["totalPrice"];
$RentID = $_SESSION["RentID"];

$connect = mysqli_connect($hostname, $username, $password, $dbname) or die("Connection Failed");
$sql = "SELECT * FROM customer WHERE `Full Name` = '$user'";

$sendsql = mysqli_query($connect, $sql);

if ($sendsql) {
    if (mysqli_num_rows($sendsql) > 0) {
        $row = mysqli_fetch_assoc($sendsql);
        $phone = $row['Phone Number'];
        $age = $row['Age'];
        $email = $row['Email Address'];
        $gender = $row['Gender'];
        $state = $row['State'];
        $pass = $row['Password'];
    }
}

$sql = "SELECT * FROM rental WHERE `RentID` = '$RentID'";
$sendsql = mysqli_query($connect, $sql);
if ($sendsql) {
    $row = mysqli_fetch_assoc($sendsql);
    $car = $row['CarModel'];
    $PicDate = $row['Pickup Date'];
    $PicLoc = $row['Pickup Location'];
    $DropDate = $row['Dropoff Date'];
    $DropLoc = $row['Dropoff Location'];
}


if (isset($_POST['Proceed'])) {

    echo "<script type='text/javascript'>
        window.location.href = 'index.php';
        </script>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Receipt - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <style>
        body {
            background-color: #3A3B3C;
        }

        .receipt-container {
            width: 600px;
            margin: 50px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-size: 18px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333333;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            color: #555555;
        }

        .content {
            margin-bottom: 20px;
        }

        .content div {
            margin-bottom: 10px;
        }

        .content div span {
            font-weight: bold;
            color: #333333;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
        }

        .footer input[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }

        .footer input[type="submit"].cancel {
            background-color: #e74c3c;
            color: #ffffff;
        }

        .footer input[type="submit"].proceed {
            background-color: #24a0ed;
            color: #ffffff;
        }

        .footer button.print {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
            font-family: Samsung;
            background-color: #27ae60;
            color: #ffffff;
        }
    </style>
    <script>
        function printReceipt() {
            window.print();
        }
    </script>
</head>

<body>

    <div class="receipt-container">
        <div class="header">
            <h1 style="font-size: 40px;">Kereta Sewa Ganu</h1>
            <h2 style="font-size: 28px;">Payment Receipt</h2>
        </div>

        <div class="content">
            Kereta Sewa Ganu,<br>Kampung Padang Mengkuang,<br> 21400 Kuala Terengganu, <br>Terengganu <br><br>
            <div><span>Order Detail :</span> </div>
            <div><span>×××××××××××××××××××××××××××××××××××××××××××××××××</span> </div>
            <div><span style="text-decoration:underline;">Customer's Details :</div>
            <div><span>Full Name :</span> <?php echo htmlspecialchars($user); ?></div>
            <div><span>Email Address:</span> <?php echo htmlspecialchars($email); ?></div>
            <div><span>Phone Number:</span> <?php echo htmlspecialchars($phone); ?></div>

            <div><span>×××××××××××××××××××××××××××××××××××××××××××××××××</span> </div>
            <div><span style="text-decoration:underline;">Rental Details :</div>
            <div><span>Car :</span> <?php echo $car; ?></div>
            <div><span>Pickup Date:</span> <?php echo $PicDate; ?></div>
            <div><span>Pickup Location:</span> <?php echo $PicLoc; ?></div>
            <div><span>Dropoff Date:</span> <?php echo $DropDate; ?></div>
            <div><span>Dropoff Location:</span> <?php echo $DropLoc; ?></div>

            <div><span>×××××××××××××××××××××××××××××××××××××××××××××××××</span> </div>
            <div><span>Rent ID:</span> <?php echo htmlspecialchars($RentID); ?></div>
            <div><span>Total Amount:</span> <?php echo htmlspecialchars($totalPrice); ?></div>
            <div><span>×××××××××××××××××××××××××××××××××××××××××××××××××</span> </div>
            <div><span>Thank You for trusting us :)</span> </div>
        </div>

        <div class="footer">
            <form action="" method="POST">
                <button onclick="printReceipt()" class="print">Print Receipt</button>
                <input type="submit" name="Proceed" value="Back to Homepage" class="proceed">
            </form>
        </div>
    </div>

</body>

</html>