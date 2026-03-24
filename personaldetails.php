<?php
session_start();

// initializing variables
//serp,fullname,dob,mobile, email, s_address,city,state,stud_image

$fullname= "";
$dob="";
$mobile="";
$email="";
$s_address="";
$city="";
$state="";
$stud_image="";
$errors= array(); 

// connect to the database
$db = mysqli_connect('localhost', 'root', '', 'tandp');

// REGISTER USER
if (isset($_POST['personaldetails'])) {
  // receive all input values from the form
 
  $fullname= mysqli_real_escape_string($db, $_POST['fullname']);
  $dob=mysqli_real_escape_string($db, $_POST['dob']);
  $mobile=mysqli_real_escape_string($db, $_POST['mobile']);
  $email=mysqli_real_escape_string($db, $_POST['email']);
  $s_address=mysqli_real_escape_string($db, $_POST['s_address']);
  $city=mysqli_real_escape_string($db, $_POST['city']);
  $state=mysqli_real_escape_string($db, $_POST['state']);
  //$stud_image=mysqli_real_escape_string($db, $_POST['stud_image']);
  $stud_image=$_FILES['file']['name'];
$msg=Array();

if(empty($_FILES['file']['name'])) {
  $msg[] = "Please provide a file";
} else {
    if($_FILES['file']['error']>0) {
        $msg[] = "Error uploading file";
    } else {
        $ext = strtoupper(substr($_FILES['file']['name'], strrpos($_FILES['file']['name'], '.')));
        if(!($ext==".JPG" || $ext==".JPEG" || $ext==".GIF" || $ext==".PNG")) {
            $msg[] = "wrong file type. Only JPG, JPEG, GIF, PNG allowed.";
        }
        if(file_exists("uploads/".$_FILES['file']['name'])) {
            $msg[] = "File already uploaded. Please rename your image before uploading.";
        }
    }
}

if(!empty($msg)) {
    $error_string = implode("\\n", $msg);
    echo "<script>alert('Error:\\n" . $error_string . "'); history.back();</script>";
    exit();
} else {
    if(!is_dir('uploads')) {
        mkdir('uploads');
    }
    move_uploaded_file($_FILES['file']['tmp_name'],"uploads/".$_FILES['file']['name']);
}

  // Finally, register user if there are no errors in the form
  //encrypt the st_password before saving in the database

  	$prn = mysqli_real_escape_string($db, $_SESSION['serp']);
  	$query = "INSERT INTO personaldetails (prn, fullname,dob,mobile, email, s_address,city,state,stud_image)
             VALUES('$prn', '$fullname', '$dob','$mobile','$email','$s_address','$city','$state','$stud_image')";
    $result = mysqli_query($db, $query);
  	if($result)
  {


?>
    <script>
        if(confirm("Personal Details updated Successfully")){
          location="S_dashboard.php";
        }
        else
        {
          location="S_dashboard.php";
        }
    </script>
<?php
  }
  else
  {
    ?>

    <script>
    alert("Something is wrong");
    </script>
  <?php
  }
}

?>
