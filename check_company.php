 <?php
include"connect.php";
                                                
  $query="SELECT company.cregno, company.cname, company.c_personname, company.c_person_mob, placementdrive.ddate, placementdrive.positions 
          FROM company 
          LEFT JOIN placementdrive ON company.cregno=placementdrive.comp_regno ORDER BY company.cname ASC";
  $results=mysqli_query($db,$query);
?>
                            
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4" style="color:#106eea; font-weight: 600;"><i class='bx bx-buildings'></i> Registered Companies</h3>
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-bordered table-hover bg-white mb-0">
                    <thead style="background-color: #106eea; color: #fff;">
                        <tr>
                            <th>Reg No</th>
                            <th>Company Name</th>
                            <th>HR Contact Name</th>
                            <th>HR Phone Number</th>
                            <th>Drive Date</th>
                            <th>Designation</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    if ($results && mysqli_num_rows($results) > 0) {
                        while($row = mysqli_fetch_array($results)) {
                            $driveDate = empty($row[4]) ? "<span class='badge bg-secondary text-white p-2'>No Drive Scheduled</span>" : htmlspecialchars($row[4]);
                            $designation = empty($row[5]) ? "<span class='text-muted'>-</span>" : htmlspecialchars($row[5]);
                            echo "<tr>";
                            echo "<td class='fw-bold'>" . htmlspecialchars($row[0]) . "</td>";
                            echo "<td><strong>" . htmlspecialchars($row[1]) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row[2]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[3]) . "</td>";
                            echo "<td>" . $driveDate . "</td>";
                            echo "<td>" . $designation . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center text-muted'>No companies listed yet.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div> 
                             
