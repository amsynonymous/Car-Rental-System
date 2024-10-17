
<?php
    $hostname = "localhost:3306";
    $username = "root";
    $password = "";
    $dbname = "carrentalsystemdb";
    
	$connect = mysqli_connect($hostname, $username, $password, $dbname) 
	OR DIE ("CONNECTION FAILED");

  $car_id = $_POST['car_id'];

	$sql = "SELECT * FROM car WHERE `carModel` = '$car_id'";
	$sendsql = mysqli_query($connect, $sql);
			
	if($sendsql){
		if(mysqli_num_rows($sendsql) > 0){
			$sql = "DELETE From car WHERE `carModel` = '$car_id'";
			$sendsql = mysqli_query($connect, $sql);

			if($sendsql)
            {
				echo "<script type='text/javascript'>
                    alert('Car Management update successfully! Please contact designer to update website ! ');
                    window.location.href = 'carManagement.php';
                  </script>";
			}
            
            else
            
            {
				echo "<script type='text/javascript'>
                    alert('Car Management update Failed!');
                    window.location.href = 'carManagement.php';
                  </script>";
			}
		}

        else

        {
			echo "<script type='text/javascript'>
                    alert('Car Management update Failed!');
                    window.location.href = 'carManagement.php';
                  </script>";
		}
	}
    
    else
    {
		echo "<script type='text/javascript'>
                    alert('Car Management update Failed!');
                    window.location.href = 'carManagement.php';
                  </script>";
	}
?>
