<?php 
include 'connects.php';
session_start();

if (!isset($_SESSION['USER_NO'])) {
    echo '<script>alert("Please login first as a user to rent a device."); window.location="user_login.php";</script>';
    exit();
}

if (!isset($_SESSION['DNO'])) {
    echo '<script>alert("No device selected."); window.location="showDevices.php";</script>';
    exit();
}

$mysqli=connectdb();
if(isset($_POST['submit']))
{
	



	
	$book_date=test_input($_POST['book_date']);
	$duration=test_input($_POST['duration']);
	$address=test_input($_POST['address']);
	$paytype=test_input($_POST['paytype']);	
   	
	
	
	

				// $sql="select * from dealregistration where demail='".$email."'";
				// $result=$mysqli->query($sql);
					
					$query = "INSERT INTO booking_device(book_date,duration,address,paytype,dno,user_no) VALUES(?,?,?,?,?,?)";
					$statement = $mysqli->prepare($query);
					 
					//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
					$statement->bind_param('ssssii',$book_date,$duration,$address,$paytype,$_SESSION['DNO'],$_SESSION['USER_NO']);
					if($statement->execute())
					{
					
						//sending mail
						
					/*	$to = $email;
						$subject = "Registration successfully done!!!";
						$txt = "Hi! Your registration is done in ADVOCATE DIARY App. Now you can save unlimited cases. Thank You";
						$headers = "From: secretsnowy37@gmail.com";
						 //"Cc: secretsnowy37@gmail.com \r\n" ;
						mail($to,$subject,$txt,$headers);
						//mail ended
						$_SESSION['USERID']=$userid;*/
						// header("location:viewbike.php");
					echo '<script type="text/javascript">alert("booking successfully done!!!") ;  window.location="viewUserBooking.php";</script>';	
					}
					else
					{
					   echo '<script type="text/javascript">alert("Error... in booking try again!") ;  window.history.back();</script>';
					}
					
					$statement->close();
					
				}	
	




function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}


?>
