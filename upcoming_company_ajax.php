<?php
include "connect.php";
$query = "SELECT cname, clocation, c_personname, c_person_mob FROM company";
$results = mysqli_query($db, $query);
?>
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4" style="color:#106eea; font-weight: 600;"><i class='bx bx-building'></i> Partner Companies</h3>
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-bordered table-hover bg-white mb-0">
                    <thead style="background-color: #106eea; color: #fff;">
                        <tr>
                            <th><i class='bx bx-buildings'></i> Company Name</th>
                            <th><i class='bx bx-map'></i> Location</th>
                            <th><i class='bx bx-user'></i> HR Name</th>
                            <th><i class='bx bx-phone'></i> HR Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    if ($results && mysqli_num_rows($results) > 0) {
                        while($row = mysqli_fetch_array($results)) {
                            echo "<tr>";
                            echo "<td class='fw-bold'>" . htmlspecialchars($row[0]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[1]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[2]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[3]) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center text-muted'>No companies listed yet.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
