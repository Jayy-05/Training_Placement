<?php
include"connect.php";
$qc=mysqli_real_escape_string($db, $_POST['category']);
$ql=mysqli_real_escape_string($db, $_POST['q_level']);
$qs=mysqli_real_escape_string($db, $_POST['question']);
$op1=mysqli_real_escape_string($db, $_POST['option1']);
$op2=mysqli_real_escape_string($db, $_POST['option2']);
$op3=mysqli_real_escape_string($db, $_POST['option3']);
$op4=mysqli_real_escape_string($db, $_POST['option4']);
$ans=mysqli_real_escape_string($db, $_POST['CorrectAns']);

if($qc!="" && $ql!="" && $qs!="" && $op1!="" && $op2!="" && $op3!="" && $op4!="" && $ans!="")
{
    $x=mysqli_query($db,"insert into questions(question,op1,op2,op3,op4,answer,q_category,q_level)values('$qs','$op1','$op2','$op3','$op4','$ans','$qc','$ql')");
    if($x)
    {
        ?>
         <script>
         if(confirm("New Question Added Successfully"))
         {
             location="a_dashboard.php";
         }
         else
            location="a_dashboard.php";

        </script>
        <?php

    }
    else
    {
        ?>
        
        <script>
        if(confirm("New Question Added Successfully"))
        {
            location="a_dashboard.php";
        }
        else
           location="a_dashboard.php";

       </script>
    <?php
    }
}
else
{

    ?>
    <script>
    if(confirm("Enter All the Fields"))
    {
        location="a_dashboard.php";
    }
    else
       location="a_dashboard.php";

   </script>
   <?php

}



?>
