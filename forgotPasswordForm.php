<?php
session_start();

$hostname = "localhost:3306";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

$connect = mysqli_connect($hostname, $username, $password, $dbname) 
OR DIE ("CONNECTION FAILED");

$user = $_POST["username"];
$pass = $_POST["password"];
$email = $_POST["email"];

$sql = "SELECT * FROM customer WHERE `Full Name`='$user' AND `Email Address`='$email'";
$sendsql = mysqli_query($connect, $sql);

if ($sendsql) 
{
    if (mysqli_num_rows($sendsql) > 0) {
        $sql = "UPDATE customer SET Password='$pass' WHERE `Full Name`='$user' AND `Email Address`='$email'";
        $sendsql = mysqli_query($connect, $sql);

        if ($sendsql) 
		{
            echo "<script type='text/javascript'>
                    alert('Password updated successfully!');
                    window.location.href = 'login.php';
                  </script>";
        } 
		
		else 
		
		{
            echo "<script type='text/javascript'>
                    alert('Password update failed. Please try again.');
                    window.location.href = 'forgotPassword.php';
                  </script>";
        }

    } 
	
	else 
	
	{
        echo "<script type='text/javascript'>
                alert('Username or email not found. Please try again.');
                window.location.href = 'forgotPassword.php';
              </script>";
    }
} 

else 
{
    echo "<script type='text/javascript'>
            alert('Password update failed. Please try again.');
            window.location.href = 'forgotPassword.php';
          </script>";
}
?>
