<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Details - Laptop Shop</title>
    <link rel="stylesheet" href="../css/contact.css">
    <link rel="shortcut icon" href="../image/download.png">
    <style>
        body{
      background: -webkit-linear-gradient(to right, #1D2671, #C33764);
      background: linear-gradient(to right, #1D2671, #C33764);
        }
    </style>
</head>
<body>
<?php
include_once 'header.php';
?>
    
    <main>
        <section id="contact-details">
            <h2 class="animated-text">Our Contact Information</h2>
            <div class="details-container">
                <div class="detail-item">
                    <h3>Address</h3>
                    <p>123 New Road,Sivakasi.</p>
                </div>
                <div class="detail-item">
                    <h3>Phone</h3>
                    <p>+91 77081 47489</p>
                </div>
                <div class="detail-item">
                    <h3>Email</h3>
                    <p>hmplaptop@gmail.com</p>
                </div>
                <div class="detail-item">
                    <h3>Working Hours</h3>
                    <p>Monday - Friday: 9:00 AM - 7:00 PM</p>
                    <p>Saturday: 10:00 AM - 5:00 PM</p>
                    <p>Sunday: Closed</p>
                </div>
            </div>
    </section>
        <section id="map-section">
            <h2 class="animated-text">Find Us on the Map</h2>
            <div id="map"></div>
        </section>
    </main>
    <script src="css/contact.js"></script>
</body>
</html>
