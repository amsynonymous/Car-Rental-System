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

    if ($pass !== $confirm_pass) {
        echo "<script type='text/javascript'>
                    alert('Password Not Matching !');
                    window.location.href = 'AdminProfile.php';
                  </script>";
        exit();
    }

    $sql = "SELECT * FROM admin WHERE `AdminPassword`='$pass'";
    $sendsql = mysqli_query($connect, $sql);

    if ($sendsql) {
        if (mysqli_num_rows($sendsql) > 0) 
        {
            echo "<script type='text/javascript'>
                    alert('Password already Taken !');
                    window.location.href = 'AdminProfile.php';
                  </script>";
        }
        
        else 
        {
            $sql = "UPDATE admin SET `AdminPassword` = '$pass', `AdminEmail` = '$email' WHERE `AdminName` = '$user'";

            $sendsql = mysqli_query($connect, $sql);

            if ($sendsql) 
            {
                echo "<script type='text/javascript'>
                    window.location.href = 'AdminProfile.php';
                    alert('Profile updated successfully!');
                  </script>";
            } 
            
            else 
            {
                echo "<script type='text/javascript'>
                    alert('Profile update failed. Please try again.');
                    window.location.href = 'AdminProfile.php';
                  </script>";
            }
        }
    } 
    
    else 
    {
        echo "<script type='text/javascript'>
                    alert('Profile update failed. Please try again.');
                    window.location.href = 'AdminProfile.php';
                  </script>";
    }
}
?>
