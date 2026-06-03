<?php
//Database Connectivity
include_once "../Php/db.php";

$userid = $_GET['username'];

 ?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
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
    <link rel="stylesheet" href="../Css/Cart.css">

      <style type="text/css">
        .intro .divider {
           width: 80em;
           height: 2px;
           background-color: var(--brand);
           margin: 18px auto;
        }
        .centered{
          text-align: center;
        }
        .addmore{
          color: blue;
          font-style: oblique;
          font-size: 0.8em;
        }
        .card{
          background-color: #3a8878;
          color: #fff;
        }
        .card__title{
          color: #fff;
        }
        .profile{
          width: 15em;
          margin: 3em;
          border-radius: 30em;
        }
      </style>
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
                      <?php echo "<a class='nav-link' href='AllPlans.php?username=$userid'>All Plans</a>"; ?>
                  </li>
                  <li class="nav-item">
                      <?php echo "<a class='nav-link' href='Discounts.php?username=$userid'>Discounts</a>"; ?>
                  </li>
                  <li class="nav-item">
                      <?php echo "<a class='nav-link' href='Profile.php?username=$userid'>Profile</a>"; ?>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="../Php/logout.php">Logout</a>
                  </li>
              </ul>
          </div>
      </div>
  </nav>





    <section id="services" class="bg-light">
        <div class="container">
          <!-- SERVICES --><br><br>

          <?php
          //Step 2 Prepare the query
          $query = " SELECT * FROM account WHERE username = '$userid'";

          //Step 3 Perform the query
          $execQuery = mysqli_query($con, $query);

          //Getting/fetching all rows from the executed query
          $fetch = mysqli_fetch_assoc($execQuery);

            $first = $fetch['firstname'];
            $last = $fetch['lastname'];
            $balance = $fetch['Balance'];
            $Profile_Pic = $fetch['image1'];


            echo "
            <div class='centered'>"; ?>
              <img src="<?php echo $fetch['image1']; ?>" alt="unknown" height="100" width="100" class="profile"> <?php echo "
                <h2>Name: $first $last</h2>
                <h4>Remaining Balance:₱$balance <a href='AddMoney.php?username=$userid' class='addmore'>Add More</a></h4>
              </div>
              ";
             ?><br><br><br>
            
          <div class="col-12 intro text-center">
                <h1>All Subscribed plans</h1>
                <div class="divider"></div>
                <h5>This is your Purchase History</h5>
          </div>
          <ul class="cards">

          <?php
          //Step 2 Prepare the query
          $query = " SELECT * FROM pay WHERE username = '$userid' ORDER BY id DESC";

          //Step 3 Perform the query
          $execQuery = mysqli_query($con, $query);

          //Getting/fetching all rows from the executed query
          while($fetch = mysqli_fetch_assoc($execQuery)){
            $rootname = $fetch['rootname'];
            $name = $fetch['name'];
            $plans = $fetch['plan_name'];
            $price = $fetch['price'];
            $per = $fetch['per'];
            $desc1 = $fetch['desc1'];
            $desc2 = $fetch['desc2'];
            $desc3 = $fetch['desc3'];
            $desc4 = $fetch['desc4'];

            echo "

            <li class='cards__item'>
              <div class='card'>
                <div class='card__content'>
                  <div class='card__title' style='text-allign:center; justify: center;'>$name </div>
                  <div class='divider' style='background-color:#fff;'></div>
                  <div class='card__title' ><h5>$plans (₱$price / $per)</h5> </div>
                  <p class='card__text'>
                    <ul>
                      <li>$desc1</li>
                      <li>$desc2</li>
                      <li>$desc3</li>
                      <li>$desc4</li>
                    </ul>
                  </p>

                </div>
              </div>
            </li>";
          }

          ?>
          </ul>
        </div><br><br>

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


</body>
</html>
