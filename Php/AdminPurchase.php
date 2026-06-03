<?php

  //Step 1: database connectivity
  include "db.php";

  $us = $_GET["username"];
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
     
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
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
                      <?php echo "<a class='nav-link' href='AdminPurchase.php?username=$us '>Purchase History</a>"; ?>
                  </li>
                  <li class="nav-item">
                      <?php echo "<a class='nav-link' href='AdminAccounts.php?username=$us '>Accounts</a>"; ?>
                  </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <!-- SERVICES -->
    <section id="services" class="bg-light">
        <div class="container">

          <br><br><br><br>
          <h2 class="vptext">View Purchase History</h2>
            <div class="col-lg-12">
                <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>id</th>
                    <th>Card Number</th>
                    <th>Card Holder</th>
                    <th>Expires</th>
                    <th>CVC</th>
                    <th>Username</th>
                    <th>Root</th>
                    <th>Name</th>
                    <th>Plan</th>
                    <th>Price</th>
                    <th>Per</th>
                    <th>Description 1</th>
                    <th>Description 2</th>
                    <th>Description 3</th>
                    <th>Description 4</th>


                  </tr>
                </thead>
                <tbody>
                  <?php
                    //Retrieving data from Database

                    //Step 1: Prepare the queryString
                      $query = "SELECT * FROM pay";

                    //Step 2: Execute the queryString
                      $Execquery = mysqli_query($con, $query);

                    //Step 3: Getting or fetching all rows from the Executed query
                    while($fetch = mysqli_fetch_assoc($Execquery)){
                      $id = $fetch["id"];
                      $CN = $fetch["CardNumber"];
                      $CH = $fetch["CardHolder"];
                      $EX = $fetch["Expires"];
                      $CVC = $fetch["CVC"];
                      $Username = $fetch["username"];
                      $root = $fetch["rootname"];
                      $name = $fetch["name"];
                      $planname = $fetch["plan_name"];
                      $Price = $fetch["price"];
                      $Per = $fetch["per"];
                      $Desc1 = $fetch["desc1"];
                      $Desc2 = $fetch["desc2"];
                      $Desc3 = $fetch["desc3"];
                      $Desc4 = $fetch["desc4"];

                      echo "
                      <tr>
                        <td>$id</td>
                        <td>$CN</td>
                        <td>$CH</td>
                        <td>$EX</td>
                        <td>$CVC</td>
                        <td>$Username</td>
                        <td>$root</td>
                        <td>$name</td>
                        <th>$planname</th>
                        <th>$Price</th>
                        <td>$Per</td>
                        <td>$Desc1</td>
                        <td>$Desc2</td>
                        <td>$Desc3</td>
                        <td>$Desc4</td>
                      </tr>
                      ";
                    }

                   ?>
                </tbody>
              </table>
            </div>
            <br><br><br><br><br><br><br>
            <?php

            //For insert
            if (isset($_POST["insert"])) {

              //Getting the variables
              $Rname = $_POST["Rootname"];
              $Name = $_POST["Name"];
              $Plan = $_POST["Plan"];
              $Price = $_POST["Price"];
              $Per = $_POST["Per"];
              $Desc1 = $_POST["Desc1"];
              $Desc2 = $_POST["Desc2"];
              $Desc3 = $_POST["Desc3"];
              $Desc4 = $_POST["Desc4"];

              //First Step: Database connectivity
                include_once "db.php";

              //Second Step: Prepare the query (using INSERT)
                $insertquery = "INSERT INTO discounts(RootName, Name, Plan, Price, Per, Desc1, Desc2, Desc3, Desc4) VALUES('$Rname', '$Name', '$Plan', '$Price', '$Per', '$Desc1', '$Desc2', '$Desc3', '$Desc4')";

              //Third Step: execute the query
                $Execinsertquery = mysqli_query($con, $insertquery);

              if ($Execinsertquery) {
                echo "<meta http-equiv='refresh' content='0'>";
              }
            }
             ?>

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
