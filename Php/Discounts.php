<?php

//Database Connnectivity
include_once "../Php/db.php";

$name = $_GET['username'];


//This is for user id
//Step 2 Prepare the query
$query = " SELECT * FROM account WHERE username = '$name'";

//Step 3 Perform the query
$execQuery = mysqli_query($con, $query);

//Getting/fetching all rows from the executed query
$fetch = mysqli_fetch_assoc($execQuery);
$username = $fetch['username'];


 ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/css/bootstrap.min.css" integrity="sha512-F7WyTLiiiPqvu2pGumDR15med0MDkUIo5VTVyyfECR5DZmCnDhti9q5VID02ItWjq6fvDfMaBaDl2J3WdL1uxA==" crossorigin="anonymous" referrerpolicy="no-referrer">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../Css/userHome.css">

    <title>TARGET - Account Services</title>
</head>

<body data-bs-spy="scroll" data-bs-target="#navbar" data-bs-offset="75">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-dark" id="navbar">
        <div class="container">
            <a class="navbar-brand logo-text" href="#"><img src="../images/logo.png" style="width: 200px;" alt=""></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <?php echo "<a class='nav-link' href='AllPlans.php?username=$username'>All Plans</a>"; ?>
                    </li>
                    <li class="nav-item">
                        <?php echo "<a class='nav-link' href='Discounts.php?username=$username'>Discounts</a>"; ?>
                    </li>
                    <li class="nav-item">
                      <?php echo "<a class='nav-link' href='Profile.php?username=$username'>Profile</a>"; ?>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Php/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav><br><br>



    <section class="bg-light" id="pricing">
        <div class="container">
            <div class="row">
                <div class="col-12 intro text-center">
                    <h2>Christmas Sales Discounts!</h2>
                    <div class="divider"></div>
                    <p>Affordable and discounted prices!</p>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-lg-4">
                    <div class="pricing-table">
                        <h6 class="mt-4">Netflix</h6>
                        <h1> starts at ₱150</h1>
                        <ul class="mt-4">
                            <li>Watch on your laptop and TV</li>
                            <li>Watch on your mobile phone and tablet</li>
                            <li>Unlimited movies and TV shows</li>
                            <li>Screens you can watch at the same time(1) </li>
                            <?php echo "<li class='grey'><a href='CardCheckoutDiscount.php?id=1&username=$username' class='buttonn'>Pay</a></li>"; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 text-white">
                    <div class="pricing-table active">
                        <h6 class="mt-4">HBO Go</h6>
                        <h1>starts at ₱90</h1>
                        <ul class="mt-4">
                            <li>All of HBO</li>
                            <li>Stream on Phone, TV, Tablet and Laptop</li>
                            <li>Stream Live Episodes</li>
                            <li>TV Package</li>
                            <?php echo "<li class='grey'><a href='CardCheckoutDiscount.php?id=2&username=$username' class='buttonn'>Pay</a></li>"; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="pricing-table">
                        <h6 class="mt-4">Disney Plus</h6>
                        <h1>starts at ₱55</h1>
                        <ul class="mt-4">
                            <li>Watch all our titles</li>
                            <li>Download and watch offline</li>
                            <li>Concurrent streaming (4 screens)</li>
                            <li>Up to 4k Ultra HD</li>
                            <?php echo "<li class='grey'><a href='CardCheckoutDiscount.php?id=3&username=$username' class='buttonn'>Pay</a></li>"; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <ul class="p-0">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#choose">Choose Us</a></li>
                        <li><a href="#creators">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#reviews">Reviews</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                    <p class="my-3">Copyright 2022 © Designed by BrookSide Group. All rights reserved.</p>
                    <ul class="p-0">
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Twitter</a></li>
                        <li><a href="#">Instagram</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.iconify.design/iconify-icon/1.0.1/iconify-icon.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/js/bootstrap.bundle.min.js" integrity="sha512-PqRelaJGXVuQ81N6wjUrRQelCDR7z8RvKGiR9SbSxKHPIt15eJDmIVv9EJgwq0XvgylszsjzvQ0+VyI2WtIshQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Jarallax -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jarallax/1.12.7/jarallax.min.js" integrity="sha512-JpiSiPEgPmeTAnXyH375a9UxAsjoiyO+lpsayQd7Pcl2+tYf4y1beIF25yDMvmAV7dbZUPqh084iT3D6IQOoHg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="main.js"></script>
</body>
</html>
