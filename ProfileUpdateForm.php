<?php
session_start();

$hostname = "localhost:3306";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

$connect = mysqli_connect($hostname, $username, $password, $dbname) OR DIE ("CONNECTION FAILED");

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $user = $_SESSION["username"];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];
    $phone = $_POST['phone'];
	$gender = $_POST['gender'];
	$state = $_POST['state'];
	$age = $_POST['age'];

    if ($pass !== $confirm_pass) {
        echo "<script type='text/javascript'>
                    alert('Password not matching !');
                    window.location.href = 'profile.php';
                  </script>";
    }

    $sql = "SELECT * FROM customer WHERE `Password`='$pass'";
    $sendsql = mysqli_query($connect, $sql);

    if ($sendsql) {
        if (mysqli_num_rows($sendsql) < 0) 
        {
            echo "<script type='text/javascript'>
                    alert('Password already Taken !');
                    window.location.href = 'profile.php';
                  </script>";
        }
        
        else 
        {
            $sql = "UPDATE customer SET `Password` = '$pass', `Email Address` = '$email', `Phone Number` = '$phone', `Age` = '$age', `Gender` = '$gender', `State` = '$state' WHERE `Full Name` = '$user'";

            $sendsql = mysqli_query($connect, $sql);

            if ($sendsql) 
            {
                echo "<script type='text/javascript'>
                    window.location.href = 'index.php';
                    alert('Profile updated successfully!');
                  </script>";
            } 
            
            else 
            {
                echo "<script type='text/javascript'>
                    alert('Profile update failed. Please try again.');
                    window.location.href = 'profile.php';
                  </script>";
            }
        }
    } 
    
    else 
    {
        echo "<script type='text/javascript'>
                    alert('Profile update failed. Please try again.');
                    window.location.href = 'profile.php';
                  </script>";
    }
}
?>
