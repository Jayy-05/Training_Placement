<?php
include "connect.php";
$query = "SELECT cname, clocation, c_personname, c_person_mob FROM company";
$results = mysqli_query($db, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Participating Companies - Training & Placement Cell</title>
  
  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  
  <style>
    /* Premium Styling for Company Cards */
    body { background-color: #f1f6fe; }
    .company-card {
        transition: 0.3s;
        border: none;
        border-radius: 12px;
        background: #ffffff;
        overflow: hidden;
    }
    .company-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(16, 110, 234, 0.15) !important;
    }
    .company-icon {
        font-size: 50px;
        color: #106eea;
        margin-bottom: 20px;
        background: rgba(16, 110, 234, 0.05);
        display: inline-block;
        padding: 20px;
        border-radius: 50%;
    }
    .card-title {
        color: #222222;
        font-weight: 700;
        font-family: "Poppins", sans-serif;
    }
    .hr-info {
        background: #f8fbff;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #ebf2fa;
    }
    .text-primary-theme { color: #106eea; }
  </style>
</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="d-flex align-items-center">
    <div class="container d-flex align-items-center justify-content-between">
      <h1 class="logo"><a href="index.php">Training & Placement Cell</a></h1>
      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto" href="index.php">Home</a></li>
          <li><a class="nav-link scrollto" href="studentregistration.php">Register</a></li>
          <li><a class="nav-link scrollto" href="studentloginpage.php">Login</a></li>
          <li><a class="nav-link scrollto" href="contact.php">Contact</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav>
    </div>
  </header><!-- End Header -->

  <main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section class="breadcrumbs" style="background-color: #f6f9fe; padding: 20px 0;">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <h2>Participating Companies</h2>
          <ol style="list-style: none; display: flex; gap: 10px; margin: 0; padding: 0;">
            <li><a href="index.php">Home</a></li>
            <li>/</li>
            <li>Companies</li>
          </ol>
        </div>
      </div>
    </section><!-- End Breadcrumbs -->

    <section class="inner-page mt-2">
      <div class="container">
        
        <div class="section-title text-center mb-5 pb-2">
            <h2>Companies</h2>
            <h3>Explore Our <span>Corporate Partners</span></h3>
            <p>We invite top-tier organizations to recruit our talented graduates. Discover our esteemed network below.</p>
        </div>

        <div class="row g-4">
        <?php 
        if ($results && mysqli_num_rows($results) > 0) {
            while ($row = mysqli_fetch_array($results)) {
                $cname = htmlspecialchars($row[0]);
                $cloc = htmlspecialchars($row[1]);
                $hrname = htmlspecialchars($row[2]);
                $hrmob = htmlspecialchars($row[3]);
                
                echo '<div class="col-lg-4 col-md-6 d-flex align-items-stretch">';
                echo '  <div class="card company-card shadow-sm w-100 p-4 text-center">';
                echo '      <div><div class="company-icon"><i class="bx bx-buildings"></i></div></div>';
                echo '      <h4 class="card-title mb-1">' . $cname . '</h4>';
                echo '      <h6 class="text-muted mb-4"><i class="bx bx-map text-primary-theme"></i> ' . $cloc . '</h6>';
                echo '      <div class="hr-info text-start mt-auto">';
                echo '          <p class="card-text mb-2"><small class="text-muted text-uppercase fw-bold" style="font-size: 11px;">HR Representative</small><br> <strong><i class="bx bx-user text-primary-theme"></i> ' . $hrname . '</strong></p>';
                echo '          <p class="card-text mb-0"><small class="text-muted text-uppercase fw-bold" style="font-size: 11px;">Contact Number</small><br> <strong><i class="bx bx-phone text-primary-theme"></i> ' . $hrmob . '</strong></p>';
                echo '      </div>';
                echo '  </div>';
                echo '</div>';
            }
        } else {
            echo '<div class="col-12 text-center"><div class="alert alert-secondary shadow-sm">No companies are currently listed. Please check back later!</div></div>';
        }
        ?>
        </div>

      </div>
    </section>

  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
