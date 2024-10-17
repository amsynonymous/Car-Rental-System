
<?php
$hostname = "localhost:3308";
$username = "root";
$password = "";
$dbname = "carrentalsystemdb";

$connect = mysqli_connect($hostname, $username, $password, $dbname)
  or die("CONNECTION FAILED");

$customer_id = $_POST['rental_id'];

$sql = "SELECT * FROM rental WHERE `rentID` = '$customer_id'";
$sendsql = mysqli_query($connect, $sql);

if ($sendsql) {
  if (mysqli_num_rows($sendsql) > 0) {
    $sql = "DELETE From rental WHERE `rentID` = '$customer_id'";
    $sendsql = mysqli_query($connect, $sql);

    if ($sendsql) {
      echo "<script type='text/javascript'>
                    alert('Database update successfully! Please contact customer through phone number to update him/her rental status ! ');
                    window.location.href = 'RentalDatabase.php';
                  </script>";
    } else {
      echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'RentalDatabase.php';
                  </script>";
    }
  } else {
    echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'RentalDatabase.php';
                  </script>";
  }
} else {
  echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'RentalDatabase.php';
                  </script>";
}
?>
