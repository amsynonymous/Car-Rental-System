
<?php
$hostname = "localhost:3308";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

$connect = mysqli_connect($hostname, $username, $password, $dbname)
  or die("CONNECTION FAILED");

$customer_id = $_POST['customer_id'];

$sql = "SELECT * FROM customer WHERE `Full Name` = '$customer_id'";
$sendsql = mysqli_query($connect, $sql);

if ($sendsql) {
  if (mysqli_num_rows($sendsql) > 0) {
    $sql = "DELETE From customer WHERE `Full Name` = '$customer_id'";
    $sendsql = mysqli_query($connect, $sql);

    if ($sendsql) {
      echo "<script type='text/javascript'>
                    alert('Database update successfully!');
                    window.location.href = 'CustomerDatabase.php';
                  </script>";
    } else {
      echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'CustomerDatabase.php';
                  </script>";
    }
  } else {
    echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'CustomerDatabase.php';
                  </script>";
  }
} else {
  echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'CustomerDatabase.php';
                  </script>";
}
?>
