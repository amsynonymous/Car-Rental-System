<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: adminLogin.php");
    exit();
}

$hostname = "localhost:3308";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

$connect = mysqli_connect($hostname, $username, $password, $dbname) or die("Connection Failed");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['month'])) {
    $month = (int) $_POST['month'];

    $sql = "SELECT `BillID`, `BillAmount`, `BillDate` FROM bill WHERE MONTH(BillDate) = $month";
    $sendsql = mysqli_query($connect, $sql);

    $totalAmount = 0;
    while ($row = mysqli_fetch_assoc($sendsql)) {
        $totalAmount += $row['BillAmount'];
    }
    mysqli_data_seek($sendsql, 0);
} else {
    header("Location: ViewReport.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Monthly Report - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="icon" type="image/jpg" href="icon.png">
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

        .nav-welcome {
            text-align: center;
            padding: 15px 0;
            font-size: 24px;
            margin: 20px 0;
        }

        .center-container {
            text-align: center;
            padding: 20px;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
            font-size: 20px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .print {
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
    <header>
    </header>
    <nav class="nav-container">
        <ul class="nav-links">
            <li><a href="GenerateReport.php">Back to Report</a></li>
        </ul>
    </nav>

    <br>

    <nav class="nav-welcome" style="font-size:60px; font-family: Samsung;">Monthly Report for <?php echo date('F', mktime(0, 0, 0, $month, 10)); ?>
        <br><i class="fa-solid fa-file-export fa-2x"></i>

        <button onclick="printReceipt()" class="print">Print Report</button>
    </nav>

    <div class="center-container">

        <?php if (mysqli_num_rows($sendsql) > 0): ?>
            <table>
                <tr>
                    <th>Rent ID</th>
                    <th>Bill Date</th>
                    <th>Bill Amount</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($sendsql)): ?>
                    <tr>
                        <td><?php echo $row['BillID']; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['BillDate'])); ?></td>
                        <td><?php echo "RM " . number_format($row['BillAmount'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="font-size:48px;">No data found for <?php echo date('F', mktime(0, 0, 0, $month, 10)); ?> :(</p>
        <?php endif; ?>

    </div>

    <p style="font-size:24px;" class="center-container"><strong>Total Amount :</strong> RM <?php echo number_format($totalAmount, 2); ?></p>
</body>

</html>