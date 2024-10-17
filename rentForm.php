<?php
session_start();

$hostname = "localhost:3308";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

$connect = mysqli_connect($hostname, $username, $password, $dbname) or die("CONNECTION FAILED");

$alpha1 = chr(random_int(65, 90));
$alpha2 = chr(random_int(65, 90));
$digits = random_int(100, 999);

$rentID = $alpha1 . $alpha2 . $digits;
$name = $_SESSION["username"];
$car = $_POST['chooseCar'];
$datePick = $_POST['datePick'];
$locPick = $_POST['locPick'];
$dateDrop = $_POST['dateDrop'];
$locDrop = $_POST['locDrop'];
$totalPrice = $_POST['totalPrice'];

$sql = "SELECT * FROM Car WHERE CarModel = '$car'";
$sendsql = mysqli_query($connect, $sql);

if ($sendsql) {
    $row = mysqli_fetch_assoc($sendsql);
    $carPrice = $row['CarPrice'];
}

$datetime1 = new DateTime($datePick);
$datetime2 = new DateTime($dateDrop);
$interval = $datetime1->diff($datetime2);
$numDays = $interval->days;

$totalPrice = $carPrice * $numDays;


$totalPrice = "RM " . number_format($totalPrice, 2);

$sql = "INSERT INTO `rental`(`RentID`, `CustName`, `CarModel`, `Pickup Date`, `Pickup Location`, `Dropoff Date`, `Dropoff Location`,`Total Amount`)
 VALUES ('$rentID','$name','$car','$datePick','$locPick','$dateDrop','$locDrop','$totalPrice')";
$sendsql = mysqli_query($connect, $sql);

if ($sendsql) {
    echo "<script type='text/javascript'>
     window.location.href = 'payment.php';
    </script>";

    $_SESSION["totalPrice"] = $totalPrice;
    $_SESSION["RentID"] = $rentID;
} else {
    echo "<script type='text/javascript'>
    alert('Rent Failed!');
     window.location.href = 'renttest.php';
    </script>";
}
