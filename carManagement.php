<?php
session_start();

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

$searchTerm = "";

if (isset($_SESSION["username"])) {
    $name = $_SESSION["username"];
    $connect = mysqli_connect($hostname, $username, $password, $dbname) OR DIE ("Connection Failed");

    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['search'])) {
        $searchTerm = mysqli_real_escape_string($connect, $_GET['search']);
        $sql = "SELECT * FROM `car` WHERE `CarModel` LIKE '%$searchTerm%' ORDER BY `CarSegment` ASC";
    } else {
        $sql = "SELECT * FROM `car` ORDER BY `CarSegment` ASC";
    }

    $sendsql = mysqli_query($connect, $sql);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_car'])) {
    $segment = $_POST['segment'];
    $model = $_POST['model'];
    $colour = $_POST['colour'];
    $price = $_POST['price'];
    $year = $_POST['year'];

    $addCarSql = "INSERT INTO car (CarSegment, CarModel, CarColour, CarPrice, CarYear) VALUES ('$segment', '$model', '$colour', '$price', '$year')";
    mysqli_query($connect, $addCarSql);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Car Management - Car Rental System</title>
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

        .button-container {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-top: 20px;
        }

        .add-car-button {
            font-family: Samsung;
            font-size: 20px;
            background-color: green;
            color: white;
            border: none;
            padding: 20px;
            cursor: pointer;
            border-radius: 5px;
            margin-bottom: 20px;
            z-index: 1;
            left: 0;
            top: 0;
            width: 7%;
            height: 50%;
        }

        .add-car-button:hover {
            background-color: darkgreen;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0,0,0);
            background-color: rgba(0,0,0,0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 40%;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .search-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .search-container input[type="text"] {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 600px;
        }

        .search-container button {
          font-family: Samsung;
            padding: 10px;
            font-size: 16px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 4px;
            margin-left: 10px;
            cursor: pointer;
        }

        .search-container button:hover {
            background-color: #555;
        }
        select {
    font-family: Samsung;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
    width: 100%;
    margin-bottom: 10px;
    background-color: #fff;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url('data:image/svg+xml;utf8,<svg fill="none" height="24" stroke="black" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><polyline points="6 9 12 15 18 9"></polyline></svg>');
    background-repeat: no-repeat;
    background-position: right 10px center;
}

select:focus {
    outline: none;
    border-color: #777;
}

    </style>
    <script>
        function confirmDeletion(event) {
            if (!confirm("Are you sure you want to delete this car?")) {
                event.preventDefault();
            }
        }

        function showModal() {
            document.getElementById('addCarModal').style.display = "block";
        }

        function closeModal() {
            document.getElementById('addCarModal').style.display = "none";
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

    <nav class="nav-welcome" style="font-size:60px; font-family: Samsung;">Car Management
    <br><i class="fa-solid fa-car fa-2x"></i> <br> </nav>

    <div class="button-container">
        <button class="add-car-button" onclick="showModal()">Add Car</button>
    </div>

    <div class="search-container" style="text-align: center; margin-top: 20px;">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search by model" value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="center-container">
        <?php if (mysqli_num_rows($sendsql) > 0): ?>
            <table>
                <tr>
                    <th>Segment</th>
                    <th>Model</th>
                    <th>Colour</th>
                    <th>Price (RM)</th>
                    <th>Year</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($sendsql)): ?>
                    <tr>
                        <td><?php echo $row['CarSegment']; ?></td>
                        <td><?php echo $row['CarModel']; ?></td>
                        <td><?php echo $row['CarColour']; ?></td>
                        <td><?php echo $row['CarPrice']; ?></td>
                        <td><?php echo $row['CarYear']; ?></td>
                        <td>
                            <form method="POST" action="delete_car.php" onsubmit="confirmDeletion(event);">
                                <input type="hidden" name="car_id" value="<?php echo $row['CarModel']; ?>">
                                <button type="submit" class="delete-button" >Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="font-size:48px;">No Car data found :(</p>
        <?php endif; ?>
    </div>

    <div id="addCarModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <form method="POST" action="">
                <h2>Add New Car</h2>
                <label for="segment">Segment:</label><br>
                <select id="segment" name="segment" required>
                    <option value="Compact">Compact</option>
                    <option value="MPV">MPV</option>
                    <option value="Sedan">Sedan</option>
                    <option value="SUV">SUV</option>
                    <option value="Sport">Sport</option>
                </select><br><br>
                <label for="model">Model:</label><br>
                <input type="text" id="model" name="model" required><br><br>
                <label for="colour">Colour:</label><br>
                <input type="text" id="colour" name="colour" required><br><br>
                <label for="price">Price (RM):</label><br>
                <input type="number" id="price" name="price" required><br><br>
                <label for="year">Year:</label><br>
                <input type="number" id="year" name="year" required><br><br>
                <button type="submit" name="add_car" class="add-car-button">Add</button>
            </form>
        </div>
    </div>
</body>
</html>
