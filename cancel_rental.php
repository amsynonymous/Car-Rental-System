
<?php
    $hostname = "localhost:3306";
    $username = "root";
    $password = "";
    $dbname = "carrentalsystemdb";
    
	$connect = mysqli_connect($hostname, $username, $password, $dbname) 
	OR DIE ("CONNECTION FAILED");

  $customer_id = $_POST['rental_id'];

	$sql = "SELECT * FROM rental WHERE `rentID` = '$customer_id'";
	$sendsql = mysqli_query($connect, $sql);
			
	if($sendsql){
		if(mysqli_num_rows($sendsql) > 0){
			$sql = "DELETE From rental WHERE `rentID` = '$customer_id'";
			$sendsql = mysqli_query($connect, $sql);

			if($sendsql)
            {
				echo "<script type='text/javascript'>
                    alert('Rental Cancelled ! Contact Admin for refund');
                    window.location.href = 'History.php';
                  </script>";
			}
            
            else
            
            {
				echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'History.php';
                  </script>";
			}
		}

        else

        {
			echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'History.php';
                  </script>";
		}
	}
    
    else
    {
		echo "<script type='text/javascript'>
                    alert('Database update Failed!');
                    window.location.href = 'History.php';
                  </script>";
	}
?>
