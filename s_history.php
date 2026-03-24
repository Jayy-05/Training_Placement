<?php
session_start();
include "connect.php";

if (!isset($_SESSION['serp'])) {
    echo "<div class='alert alert-warning'>Please log in to view your history.</div>";
    exit();
}

$serp = mysqli_real_escape_string($db, $_SESSION['serp']);
$query = "SELECT ps.yr, ps.pckginrs, c.cname, c.clocation 
          FROM placedstudent ps
          JOIN company c ON ps.comp_regno = c.cregno
          WHERE ps.serp = '$serp'";
          
$results = mysqli_query($db, $query);

if ($results && mysqli_num_rows($results) > 0) {
    echo "<div class='container mt-4'>";
    echo "<div class='row'><div class='col-12'>";
    echo "<h3 class='mb-4' style='color:#106eea; font-weight: 600;'><i class='bx bx-history'></i> Your Placement History</h3>";
    echo "<div class='table-responsive shadow-sm rounded'>";
    echo "<table class='table table-bordered table-hover bg-white mb-0'>";
    echo "<thead style='background-color: #106eea; color: #fff;'>";
    echo "<tr><th>Company Name</th><th>Location</th><th>Package (INR)</th><th>Year</th></tr>";
    echo "</thead><tbody>";
    
    while ($row = mysqli_fetch_array($results)) {
        echo "<tr>";
        echo "<td><strong>" . htmlspecialchars($row['cname']) . "</strong></td>";
        echo "<td>" . htmlspecialchars($row['clocation']) . "</td>";
        echo "<td class='fw-bold text-success'>₹" . htmlspecialchars($row['pckginrs']) . "</td>";
        echo "<td>" . htmlspecialchars($row['yr']) . "</td>";
        echo "</tr>";
    }
    
    echo "</tbody></table>";
    echo "</div></div></div></div>";
} else {
    echo "<div class='alert alert-info mt-4 mx-4'>No placement history found for your profile yet.</div>";
}
?>
