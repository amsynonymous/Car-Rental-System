<?php
session_start();

$hostname = "localhost:3308";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

$connect = mysqli_connect($hostname, $username, $password, $dbname) or die("CONNECTION FAILED");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $state = $_POST['state'];
    $age = $_POST['age'];

    if ($pass !== $confirm_pass) {
        $_SESSION['error_message'] = 'Password not matching';
        header('Location: register.php');
        exit();
    }

    $sql = "SELECT * FROM customer WHERE `Full Name`='$user' AND `Email Address`='$email'";
    $sendsql = mysqli_query($connect, $sql);

    if ($sendsql) {
        if (mysqli_num_rows($sendsql) > 0) {
            $_SESSION['error_message'] = 'Username or email already exists';
            header('Location: register.php');
            exit();
        } else {
            $sql = "INSERT INTO customer (`Full Name`, `Password`, `Email Address`, `Phone Number`,`Age`,`Gender`,`State`) VALUES ('$user', '$pass', '$email', '$phone','$age','$gender','$state')";
            $sendsql = mysqli_query($connect, $sql);

            if ($sendsql) {
                echo "<script type='text/javascript'>
                alert('Account Registered successfully!');
                window.location.href = 'login.php';
                </script>";
            } else {
                echo "QUERY FAILED!";
            }
        }
    } else {
        echo "QUERY FAILED!";
    }
}
