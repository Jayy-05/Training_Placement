<?php
session_start();
$drive_id="";
$ddate="";
$positions="";
$tenth="";
$twelth="";	
$grad="";	
$pg="";
$gapinyear="";
$activeback="";
$link="";
$error=array();
$db = mysqli_connect('localhost', 'root', '', 'tandp');

if(isset($_POST['drive'])){
$drive_id=mysqli_real_escape_string($db,$_POST['drive_id']);
$ddate=mysqli_real_escape_string($db,$_POST['ddate']);
$positions=mysqli_real_escape_string($db,$_POST['positions']);
$tenth=mysqli_real_escape_string($db,$_POST['tenth']);
$twelth=mysqli_real_escape_string($db,$_POST['twelth']);
$grad=mysqli_real_escape_string($db,$_POST['grad']);
$pg=mysqli_real_escape_string($db,$_POST['pg']);
// $yd=mysqli_real_escape_string($db,$_POST['yd']);
$gapinyear=mysqli_real_escape_string($db,$_POST['gapinyear']);
$activeback=mysqli_real_escape_string($db,$_POST['activeback']);
$link=mysqli_real_escape_string($db,$_POST['link']);
$comp_regno=mysqli_real_escape_string($db,$_POST['comp_regno']);

$query="INSERT INTO placementdrive(drive_id,ddate,positions,tenth,twelth,grad,pg,gapinyear,activeback,link,comp_regno)Values('$drive_id','$ddate','$positions','$tenth','$twelth','$grad','$pg','$gapinyear','$activeback','$link','$comp_regno')";

try {
    mysqli_query($db,$query);
    $_SESSION['$drive_id']=$drive_id;
    $_SESSION['success']="link will be created";
    echo "<script>alert('Placement Drive successfully scheduled!'); location='a_dashboard.php';</script>";
} catch (mysqli_sql_exception $e) {
    $err = $e->getMessage();
    echo "<script>alert('Database Error: " . addslashes($err) . "'); history.back();</script>";
}

}
  ?>
