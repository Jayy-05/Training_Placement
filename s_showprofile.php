<?php
include"connect.php";
session_start();
  $serp=$_SESSION['serp']; 
  $query="SELECT prn, fullname, dob, mobile, email FROM personaldetails WHERE prn='$serp'";
  $results=mysqli_query($db,$query);
?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-bordered table-hover bg-white mb-0">
                        <thead style="background-color: #106eea; color: #fff;">
                            <tr><th colspan="2"><i class='bx bx-user'></i> Student Profile Details</th></tr>
                        </thead>
                        <tbody>
                    <?php 
                                         while($results && $row=mysqli_fetch_array($results))
                                         {
                                            echo "<tr><th style='width: 30%; background-color: #f8fbff;'>PRN No</th><td class='fw-bold'>" . htmlspecialchars($row[0]) . "</td></tr>";
                                            echo "<tr><th style='background-color: #f8fbff;'>Full Name</th><td><strong>" . htmlspecialchars($row[1]) . "</strong></td></tr>";
                                            echo "<tr><th style='background-color: #f8fbff;'>DOB</th><td>" . htmlspecialchars($row[2]) . "</td></tr>";
                                            echo "<tr><th style='background-color: #f8fbff;'>Mobile</th><td>" . htmlspecialchars($row[3]) . "</td></tr>";
                                            echo "<tr><th style='background-color: #f8fbff;'>Email</th><td>" . htmlspecialchars($row[4]) . "</td></tr>";
                                         }
                                         ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>