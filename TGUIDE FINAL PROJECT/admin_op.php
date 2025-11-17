<?php

$con = mysqli_connect('localhost:3307', 'root', '', 'travel');

if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}

/* -----------------------------------
   DELETE CUSTOMER
----------------------------------- */
if(isset($_POST['de-submit-c']))
{
	$id = mysqli_real_escape_string($con, $_POST['id']);
	$firstname = mysqli_real_escape_string($con, $_POST['fname']);

	$sql = "DELETE FROM `customer` WHERE id='$id' AND fname='$firstname'";
	$result = mysqli_query($con, $sql);
	header('location:admin.php');
}


/* -----------------------------------
   INSERT PLACE
----------------------------------- */
if(isset($_POST['ins-submit-p']))
{
	$pid = mysqli_real_escape_string($con, $_POST['pid']);
	$pname = mysqli_real_escape_string($con, $_POST['pname']);
	$pcity = mysqli_real_escape_string($con, $_POST['pcity']);

	$sql3 = "INSERT INTO `places`(`pid`,`pname`,`pcity`) 
	         VALUES ('$pid','$pname','$pcity')";
	$result = mysqli_query($con, $sql3);
	header('location:admin.php');
}

/* -----------------------------------
   DELETE PLACE
----------------------------------- */
if(isset($_POST['de-submit-p']))
{
	$pid = mysqli_real_escape_string($con, $_POST['pid']);
	$pname = mysqli_real_escape_string($con, $_POST['pname']);

	$sql4 = "DELETE FROM `places` WHERE pid='$pid' AND pname='$pname'";
	$result = mysqli_query($con, $sql4);
	header('location:admin.php');
}

/* -----------------------------------
   INSERT HOTEL
----------------------------------- */
if(isset($_POST['ins-submit-h']))
{
	$hid = mysqli_real_escape_string($con, $_POST['hid']);
	$hname = mysqli_real_escape_string($con, $_POST['hname']);
	$hphone = mysqli_real_escape_string($con, $_POST['hphone']);
	$hcity = mysqli_real_escape_string($con, $_POST['hcity']);

	$sql5 = "INSERT INTO `hotels`(`hid`,`hname`,`hphone`,`hcity`) 
	         VALUES ('$hid','$hname','$hphone','$hcity')";
	$result = mysqli_query($con, $sql5);
	header('location:admin.php');
}

/* -----------------------------------
   DELETE HOTEL
----------------------------------- */
if(isset($_POST['de-submit-h']))
{
	$hid = mysqli_real_escape_string($con, $_POST['hid']);
	$hname = mysqli_real_escape_string($con, $_POST['hname']);

	$sql6 = "DELETE FROM `hotels` WHERE hid='$hid' AND hname='$hname'";
	$result = mysqli_query($con, $sql6);
	header('location:admin.php');
}

/* -----------------------------------
   INSERT INFORMATION
----------------------------------- */
if(isset($_POST['add_pd']))
{
	$pname = mysqli_real_escape_string($con, $_POST['pname']);
	$pdescription = mysqli_real_escape_string($con, $_POST['pdescription']);
	$pi_main = mysqli_real_escape_string($con, $_POST['pi_main']);
	$pi1 = mysqli_real_escape_string($con, $_POST['pi1']);
	$pi2 = mysqli_real_escape_string($con, $_POST['pi2']);
	$pi3 = mysqli_real_escape_string($con, $_POST['pi3']);

	$sql7 = "INSERT INTO `information`(`pname`,`pdescription`,`pi_main`,`pi1`,`pi2`,`pi3`) 
	         VALUES ('$pname','$pdescription','$pi_main','$pi1','$pi2','$pi3')";
	$result = mysqli_query($con, $sql7);
	
	if ($result) {
		header('location:admin.php');
	}
}

?>
