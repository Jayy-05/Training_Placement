 <?php
include"connect.php";
                                                
                            $query="SELECT * from admin";
                            $results=mysqli_query($db,$query);
                            ?>
                            
                            <div class="container mt-4">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive shadow-sm rounded">
                                            <table class="table table-bordered table-hover bg-white mb-0">
                                                <thead style="background-color: #106eea; color: #fff;">
                                                    <tr><th>Username</th><th>Full Name</th><th>Mobile</th><th>Email</th></tr>
                                                </thead>
                                                <tbody>
                                       <?php 
                                         if ($results && mysqli_num_rows($results) > 0) {
                                             while($row=mysqli_fetch_array($results))
                                             {
                                                echo "<tr><td class='fw-bold'>" . htmlspecialchars($row[0]) . "</td><td><strong>" . htmlspecialchars($row[1]) . "</strong></td><td>" . htmlspecialchars($row[2]) . "</td><td>" . htmlspecialchars($row[3]) . "</td></tr>";
                                             }
                                         }
                                         ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                             
