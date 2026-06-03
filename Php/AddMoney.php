<?php
    //Step 1: Database Connection
    include_once "../Php/db.php";

    //Geting id from previous page
    $username = $_GET['username'];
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
    <link rel="stylesheet" href="../Css/userHome.css">
    <link rel="stylesheet" href="../Css/CardCheckout.css">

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
  </nav>


    <section id="services" class="bg-light">
        <div class="container01">
            <div class='window'>
              <div class='order-info'>
                <div class='order-info-content'>
                  <h3 style="text-align: center; margin: 0.5em;">Add Money To Your Acount</h3>
                  <div class='line'></div>
                  <table class='order-table'>
                    <tbody>
                      <tr>
                        <td>
                          <h3 style="text-align: center; margin: 2em;">Please Enter Your Correct Card Number and CVC to Complete Your Transaction. <span style="text-align: center; color: red;">ABUSING THIS TRANSACTION WILL CLOSING THIS PROGRAM THANK YOU</span></h3>
                        </td>

                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class='credit-info'>
                <div class='credit-info-content'>
                  <?php echo "
                  <form class='' action='AddMoneyHandler.php?username=$username' method='POST'>" ?>
                  <table class='half-input-table'>
                    <tr>
                      <td>Please select your card: </td>
                      <td>
                        <div class='dropdown' id='card-dropdown'>
                          <div class='dropdown-btn' id='current-card'>BDO</div>
                          <div class='dropdown-select'>
                            <ul>
                              <li>BPI</li>
                              <li>Landbank</li>
                            </ul>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </table>
                  <img src='https://upload.wikimedia.org/wikipedia/commons/thumb/4/49/BDO_Unibank_%28logo%29.svg/2560px-BDO_Unibank_%28logo%29.svg.png' height='80' class='credit-card-image' id='credit-card-image'></img>
                  Amount of Money
                  <input class='input-field' name="amount" type="number"></input>
                  <table class='half-input-table'>
                    <tr>
                      <td>CVC
                        <input class='input-field' name="CVC" type="number"></input>
                      </td>
                      <td>Card Number
                        <input class='input-field' name="CN" type="number"></input>
                      </td>
                    </tr>
                  </table>
                  <button class='pay-btn'>Add Money</button>
                  <?php echo "<input type='hidden' name='username' value='$username'> "; ?>
                </form>
                </div>
            </div>
          </div>

          <!---Script for Dropdown--->
          <script type="text/javascript">
          var cardDrop = document.getElementById("card-dropdown");
          var activeDropdown;
          cardDrop.addEventListener("click", function () {
          var node;
          for (var i = 0; i < this.childNodes.length - 1; i++)
            node = this.childNodes[i];
          if (node.className === "dropdown-select") {
            node.classList.add("visible");
            activeDropdown = node;
          }
          });

          window.onclick = function (e) {
          console.log(e.target.tagName);
          console.log("dropdown");
          console.log(activeDropdown);
          if (e.target.tagName === "LI" && activeDropdown) {
            if (e.target.innerHTML === "BPI") {
              document.getElementById("credit-card-image").src =
                "https://upload.wikimedia.org/wikipedia/en/thumb/c/c2/Bank_of_the_Philippine_Islands_logo.svg/1200px-Bank_of_the_Philippine_Islands_logo.svg.png";
              activeDropdown.classList.remove("visible");
              activeDropdown = null;
              e.target.innerHTML = document.getElementById("current-card").innerHTML;
              document.getElementById("current-card").innerHTML = "Master Card";
            } else if (e.target.innerHTML === "Landbank") {
              document.getElementById("credit-card-image").src =
                "https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Landbank.svg/2560px-Landbank.svg.png";
              activeDropdown.classList.remove("visible");
              activeDropdown = null;
              e.target.innerHTML = document.getElementById("current-card").innerHTML;
              document.getElementById("current-card").innerHTML = "American Express";
            } else if (e.target.innerHTML === "BDO") {
              document.getElementById("credit-card-image").src =
                "https://upload.wikimedia.org/wikipedia/commons/thumb/4/49/BDO_Unibank_%28logo%29.svg/2560px-BDO_Unibank_%28logo%29.svg.png";
              activeDropdown.classList.remove("visible");
              activeDropdown = null;
              e.target.innerHTML = document.getElementById("current-card").innerHTML;
              document.getElementById("current-card").innerHTML = "Visa";
            }
          } else if (e.target.className !== "dropdown-btn" && activeDropdown) {
            activeDropdown.classList.remove("visible");
            activeDropdown = null;
          }
          };

          </script>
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


</body>
</html>
