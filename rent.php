<!DOCTYPE html>
<html>
<?php
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');
?>

<?php
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

?>

<head>
    <title>Rent - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .styled-select {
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

        .styled-select:focus {
            border-color: #555;
            outline: none;
        }

        .car-image {
            width: 100%;
            height: auto;
            margin-top: 20px;
        }

        .steps-container {
            text-align: center;
            margin: 40px 0;
        }

        .step i {
            font-size: 70px;
            margin-bottom: 10px;
            color: #333;
        }

        .step {
            display: inline-block;
            width: 30%;
            padding: 20px;
            box-sizing: border-box;
            vertical-align: top;
        }

        .step-number {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .step-description {
            font-size: 16px;
        }

        input[type="datetime-local"] {
            font-family: Samsung;
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="datetime-local"]:focus {
            border-color: #555;
            outline: none;
        }

        .check-history-button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: #ffffff;
            background-color: #333333;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        #searchCarButton {
            font-family: Samsung;
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: #ffffff;
            background-color: #333333;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        #searchCarButton:hover {
            background-color: #555555;
        }
    </style>
    <script>
        function updateDropoffMinDate() {
            var pickupDate = document.getElementById("datePick").value;
            var dropoffDateInput = document.getElementById("dateDrop");

            if (pickupDate) {
                var pickupDateObj = new Date(pickupDate);
                pickupDateObj.setDate(pickupDateObj.getDate() + 1);
                var year = pickupDateObj.getFullYear();
                var month = ("0" + (pickupDateObj.getMonth() + 1)).slice(-2);
                var day = ("0" + pickupDateObj.getDate()).slice(-2);
                var minDropoffDate = year + "-" + month + "-" + day;
                dropoffDateInput.min = minDropoffDate;
            }
        }
    </script>



</head>

<body>
    <header>
        <a href="index.php" style="text-decoration: none;">
            <h1 class="headerName">Kereta Sewa Ganu</h1>
        </a>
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
            <?php if (isset($_SESSION["username"])) : ?>
                <form method="POST" style="display: inline;">
                    <button class="profile-button"><a href="profile.php">Profile</a></button>
                </form>
            <?php else : ?>
            <?php endif; ?>

            <?php if (isset($_SESSION["username"])) : ?>
                <form method="POST" style="display: inline;">
                    <button class="login-button" type="submit" name="logout">Logout</button>
                </form>
            <?php else : ?>
                <button class="login-button"><a href="login.php">Login</a></button>
            <?php endif; ?>
        </div>
    </header>

    <nav class="nav-welcome">Rent</nav> <br> <br>

    <!-- When User Logged In -->
    <?php if (isset($_SESSION["username"])) : ?>

        <div style="text-align:center;font-size:48px; animation: fadeIn 0.6s ease forwards;">Be happy to make any rent <?php echo htmlspecialchars($_SESSION['username']); ?>!</div> <br>
        <div class="center-container">
            <a href="history.php" class="check-history-button" style="animation: fadeIn 0.6s ease forwards;font-size:30px;">Manage Your Rental</a>
        </div> <br> <br>
        <img class="center-image" type="image/jpg" src="media/rent.jpg"> <br> <br>

        <div class="nav-section-03">How to Rent ?</div>

        <div class="steps-container">
            <div class="step">
                <i class="fa-solid fa-car"></i>
                <div class="step-number">Step 1</div>
                <div class="step-description">Select your preferred car type and model.</div>
            </div>
            <div class="step">
                <i class="fa-solid fa-location-dot"></i>
                <div class="step-number">Step 2</div>
                <div class="step-description">Choose pickup and dropoff locations and dates.</div>
            </div>
            <div class="step">
                <i class="fa-solid fa-check"></i>
                <div class="step-number">Step 3</div>
                <div class="step-description">Confirm your booking and enjoy your ride!</div>
            </div>
        </div>

        <div class="form-container">
            <fieldset>
                <legend class="legend-about" style="color:black;">Rent Form</legend>
                <form action="rentForm.php" method="POST" id="rentForm">
                    <div>
                        Car Model:<br>
                        <select id="chooseCar" name="chooseCar" class="styled-select" required>
                            <?php

                            $hostname = "localhost:3308";
                            $username = "root";
                            $password = "";
                            $dbname = "carrentalsystemdb";

                            $connect = mysqli_connect($hostname, $username, $password, $dbname) or die("Connection failed: " . mysqli_connect_error());

                            $sql = "SELECT carModel, carPrice,carSegment FROM car";
                            $result = mysqli_query($connect, $sql);

                            if ($result) {
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<option value="' . $row['carModel'] . '" data-price="' . $row['carPrice'] . '">' . $row['carModel'] . ' - RM' . number_format($row['carPrice'], 2) . ' / per day</option>';
                                    }
                                } else {
                                    echo '<option value="None" selected>No cars available for this segment</option>';
                                }
                            } else {
                                echo '<option value="None" selected>Error fetching cars</option>';
                            }

                            mysqli_close($connect);
                            ?>
                        </select>
                        <br><br>

                        Pickup Location:<br>
                        <select name="locPick" required style="font-family: Samsung;" class="styled-select">
                            <option value="" disabled selected>Select pickup location</option>
                            <option value="Sultan Mahmud Airport">Sultan Mahmud Airport</option>
                            <option value="Pasar Payang">Pasar Payang</option>
                            <option value="Crystal Mosque">Crystal Mosque</option>
                            <option value="Batu Buruk Beach">Batu Buruk Beach</option>
                            <option value="Kampung Cina">Kampung Cina</option>
                            <option value="Terengganu State Museum">Terengganu State Museum</option>
                            <option value="Islamic Civilization Park">Islamic Civilization Park</option>
                            <option value="Pulau Duyong">Pulau Duyong</option>
                            <option value="Taman Tamadun Islam">Taman Tamadun Islam</option>
                            <option value="Bukit Puteri">Bukit Puteri</option>
                        </select>
                        <br><br>

                        Dropoff Location:<br>
                        <select name="locDrop" required style="font-family: Samsung;" class="styled-select">
                            <option value="" disabled selected>Select dropoff location</option>
                            <option value="Sultan Mahmud Airport">Sultan Mahmud Airport</option>
                            <option value="Pasar Payang">Pasar Payang</option>
                            <option value="Crystal Mosque">Crystal Mosque</option>
                            <option value="Batu Buruk Beach">Batu Buruk Beach</option>
                            <option value="Kampung Cina">Kampung Cina</option>
                            <option value="Terengganu State Museum">Terengganu State Museum</option>
                            <option value="Islamic Civilization Park">Islamic Civilization Park</option>
                            <option value="Pulau Duyong">Pulau Duyong</option>
                            <option value="Taman Tamadun Islam">Taman Tamadun Islam</option>
                            <option value="Bukit Puteri">Bukit Puteri</option>
                        </select>
                        <br><br>

                        Pickup Date :<br>
                        <input required type="date" name="datePick" style="font-family:Samsung;" id="datePick" class="styled-select" min="<?php echo date('Y-m-d'); ?>" onchange="updateDropoffMinDate()"> <br><br>

                        Dropoff Date :<br>
                        <input required type="date" name="dateDrop" style="font-family:Samsung;" id="dateDrop" class="styled-select"> <br><br>

                        <!-- Total : <n style="color:green"> RM <span id="totalPrice"> 0.00</span> </n> <br> <br>-->
                        <input type="hidden" name="totalPrice" id="totalPrice" value="0.00">

                        <input type="checkbox" name="term" required> I agree with Terms and Conditions <br><br>

                        <input type="submit" name="submit" value="Rent Now">
                    </div>
                </form>
            </fieldset>
            <br>
        </div>

        <!-- When user not logged In -->
    <?php else : ?>
        <div style="text-align:center;font-size:48px;">
            <i class="fa-regular fa-face-dizzy fa-3x" style="color: #000000;"></i><br><br>
            Something Went Wrong !<br><br>
            Please Log In first.<br><br>
        </div>
    <?php endif; ?>

    <script>
        const datePickInput = document.getElementById("datePick");
        const dateDropInput = document.getElementById("dateDrop");
        const totalPriceSpan = document.getElementById("totalPrice");
        const carImage = document.getElementById("carImage");

        function calculateTotalPrice() {
            const selectedOption = chooseCar.options[chooseCar.selectedIndex];
            const carPrice = parseFloat(selectedOption.dataset.price);
            const pickDate = new Date(datePickInput.value);
            const dropDate = new Date(dateDropInput.value);

            if (!isNaN(carPrice) && pickDate && dropDate && pickDate < dropDate) {
                const pickDateStart = new Date(pickDate.toDateString());
                const dropDateStart = new Date(dropDate.toDateString());

                const timeDifference = dropDateStart - pickDateStart;
                const days = timeDifference / (1000 * 3600 * 24);

                const totalPrice = carPrice * days;
                totalPriceSpan.textContent = totalPrice.toFixed(2);

                document.getElementById('totalPrice').value = totalPrice.toFixed(2);
            } else {
                totalPriceSpan.textContent = "0.00";
            }
        }

        chooseCar.addEventListener("change", function() {
            const selectedOption = this.options[this.selectedIndex];
            const selectedImage = selectedOption.dataset.image;
            const selectedPrice = selectedOption.dataset.price;

            carImage.src = selectedImage;
            totalPriceSpan.textContent = parseFloat(selectedPrice).toFixed(2);
            calculateTotalPrice();
        });

        datePickInput.addEventListener("change", calculateTotalPrice);
        dateDropInput.addEventListener("change", calculateTotalPrice);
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