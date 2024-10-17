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

if (isset($_POST['Back'])) {

    $connect = mysqli_connect($hostname, $username, $password, $dbname) or die("Connection Failed");
    $sql = "DELETE FROM `rental` WHERE RentID = '$RentID'";

    $sendsql = mysqli_query($connect, $sql);

    if ($sendsql) {
        echo "<script type='text/javascript'>
        alert('Rent Cancelled!');
        window.location.href = 'index.php';
        </script>";
    }
    exit;
}

if (isset($_POST['Proceed'])) {
    $current_date = date('Y-m-d');
    $pay = "FPX Online Banking";

    $totalPrice = $_SESSION['totalPrice'];
    $totalPrice = str_replace(['RM ', ','], '', $totalPrice);

    $totalPrice = intval($totalPrice);

    $sql = "INSERT INTO `bill`(`BillID`, `BillDate`, `PaymentMethod`, `BillAmount`) VALUES ('$RentID','$current_date','$pay','$totalPrice')";
    $sendsql = mysqli_query($connect, $sql);

    echo "<script type='text/javascript'>
            alert('Rent Successful!');
            window.location.href = 'receipt.php';
          </script>";
}


?>


<!DOCTYPE html>
<html>

<head>
    <title>Maybank2u</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="icon" type="image/jpg" href="maybank.png">

</head>

<body>
    <header style="background-color:#ffcf00;">
        <h1 class="headerName" style="font-size:40px;">Maybank2u</h1>
        <nav class="nav-container" style="font-size:40px;">
            <ul class="nav-links" style="font-size:40px;">
                <li><a href="">MY ACCOUNT</a></li>
                <li><a href="">INSURANCE</a></li>
                <li><a href="">PAY & TRANSFER</a></li>
                <li><a href="">FAQS</a></li>
            </ul>
        </nav>

    </header>
    <br>
    <nav class="nav-welcome" style="color:#ffffff;">Payment</nav>

    <body style="background-color:#000000;">

        <form action="" method="POST" class="form-login" style="background-color:#ffffff;
            width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;">

            <h1>
                Account Holder Name : <?php echo "$user" ?>

                <br><br>

                Email Address : <?php echo "$email" ?>

                <br><br>

                Phone Number : <?php echo "$phone" ?>

                <br><br>

                To Account Receiver : <?php echo "KSG Kuala Terengganu" ?>

                <br><br>

                Rent ID : <br> <?php echo "$RentID" ?>

                <br><br>

                Total Amount : <br> <?php echo "$totalPrice" ?>

                <br><br>
                <input type="submit" name="Back" value="Cancel" style="background-color:red;" ;>
                <input type="submit" name="Proceed" value="Proceed Payment" ;>
            </h1>

        </form>
    </body>



    </div>


    <script src="script.js"></script>


</body>

</html>