<html>
<head>
    <title>Forgot Password - Car Rental System</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="icon" type="image/jpg" href="icon.png">
    <script type="text/javascript">
        function validateForm() 
        {
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirm_password").value;
            
            if (password !== confirmPassword) 
            {
                alert("Your password do not match. Please try again.");
                return false;
            }
            return true;

            
        }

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
        <a href="index.php" style="text-decoration: none;">
            <h1 class="headerName">Kereta Sewa Ganu</h1>
        </a>   
        
        <nav class="nav-container">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
            </ul>
        </nav>

        <button class="login-button"><a href="login.php">Login</a></button>
    </header>

    <nav class="nav-welcome">Forgot Password</nav><br>
    <form action="forgotPasswordForm.php" method="POST" class="form-login" onsubmit="return validateForm()">

        Username:<br>
        <input type="text" name="username"> <br><br>

        Email:<br>
        <input type="text" name="email"> <br><br>
        
        New Password:<br>
        <input type="password" name="password" id="password"> <br>
        <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password
        <br><br><br>

        Confirm Password:<br>
        <input type="password" name="confirm_password" id="confirm_password"> <br><br>
        
        <input type="submit" name="submit" value="Update Password"><br>

    </form>

    <?php
    session_start();
    ?>
</body>
</html>
