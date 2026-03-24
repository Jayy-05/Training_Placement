<?php
include "connect.php";

$message_sent = false;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $message = mysqli_real_escape_string($db, $_POST['message']);

    $query = "INSERT INTO contact (name, email, message) VALUES ('$name', '$email', '$message')";
    if (mysqli_query($db, $query)) {
        $message_sent = true;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,700,900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css" />
    <title>Contact Us</title>
</head>
<body class="bg-dark text-white pt-5">
<div class="content">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-lg-6 mr-auto mb-5">
                <div class="mb-5">
                    <h3 class="text-white mb-4">Contact Us</h3>
                    <p class="text-white">Reach out to our faculty.</p>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h3 class="text-white h5 mb-3">Dr.Jay Yelonde</h3>
                        <p>9890470375<br/>Jay@gmail.com</p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h3 class="text-white h5 mb-3">Dr.Chetan Singh</h3>
                        <p>9922325799<br/>Chetan@gmail.com</p>
                    </div>
                </div>
                <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
            </div>

            <div class="col-lg-6">
                <div class="box bg-light text-dark p-4 rounded">
                    <h3 class="heading mb-4">Send us a message</h3>
                    
                    <?php if ($message_sent): ?>
                        <div class="alert alert-success">Your message was sent, thank you!</div>
                    <?php
endif; ?>

                    <form class="mb-5" method="post" action="contact.php" id="contactForm" name="contactForm">
                        <div class="row">
                            <div class="col-md-12 form-group mb-3">
                                <label for="name" class="col-form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group mb-3">
                                <label for="email" class="col-form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12 form-group mb-3">
                                <label for="message" class="col-form-label">Message</label>
                                <textarea class="form-control" name="message" id="message" cols="30" rows="7" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="send_message" value="Send Message" class="btn btn-block btn-primary rounded-0 py-2 px-4">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>