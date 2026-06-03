<?php
//database connectivity
include("../Php/db.php");

include("../Php/functions.php");

if($_SERVER['REQUEST_METHOD'] == "POST")
{
  //something was posted
  $firstname = $_POST['firstname'];
  $lastname = $_POST['lastname'];
  $address = $_POST['address'];
  $username = $_POST['username'];
  $password = $_POST['password'];
  $password_conf = $_POST['password_conf'];
  $CardNumber = $_POST['CN'];
  $CVC = $_POST['CVC'];


  // images posted
  $tm=md5(time());
  $fnm=$_FILES["f1"]["name"];
  $dst="./images1/".$tm.$fnm;
  $dst1="images1/".$tm.$fnm;
  move_uploaded_file($_FILES["f1"]["tmp_name"],$dst);


  // CHECK IF CONFIRMED PASSWORD IS THE SAME AS PASSWORD
  if ($password == $password_conf) {
    // CHECK IF INPUT IS NOT EMPTY AND USERNAME IS NOT NUMERIC
    // $var = "SELECT count(*) FROM admin";
    // $query = $con2-> query($var);

    // CHECK IF USERNAME IS ALREADY TAKEN
    $queryString = "SELECT count(*) as countusers FROM account WHERE username = '$username'";
    $result = mysqli_query($con, $queryString);
    while($row = mysqli_fetch_assoc($result))
    {
      //
      if($row["countusers"] != 0)
      {
        $_SESSION['userexists'] = "Username Already Exists!";
        header("location: ../Php/register.php");
        exit;
      }
      else {// ACTUAL PROCESS IF USER ARE NOT REGISTERED
        $user_id = rand();
        $Balance = rand(500, 10000);
        $sql = "INSERT INTO account (firstname, lastname, address, username, password, Cpassword, CardNumber, CVC, Balance, image1) VALUES ('$firstname', '$lastname','$address', '$username', '$password', '$password', '$CardNumber', '$CVC', '$Balance' ,'$dst1')";
        if (mysqli_query($con, $sql)) {
          $_SESSION['regsuccess'] = "Your Account has been Created!";
  			     header("location: ../Php/login.php");
  			        exit;
              }
        else {
          echo "Error: " . $sql . "<br>" . mysqli_error($con);
        }
      }
    }

  }
  else {
    $_SESSION['passerror'] = "Password is not Matched!";
    header("location: ../Php/register.php");
    exit;
  }
}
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
	<link rel="stylesheet" type="text/css" href="../Css/login.css">
		<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Orelega+One&display=swap" rel="stylesheet">
	<script src="https://kit.fontawesome.com/a81368914c.js"></script>
	<link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">

    <title>TARGET - Account Services</title>
</head>

<body data-bs-spy="scroll" data-bs-target="#navbar" data-bs-offset="75">

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg fixed-top navbar-dark" id="navbar">
      <div class="container">
          <a class="navbar-brand logo-text" href="#"><img src="../images/logo.png" height="50em" alt=""></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ms-auto">
                  <li class="nav-item">
                      <a class="nav-link" href="../index.html?#home">Home</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="../index.html?#choose">Choose Us</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="../index.html?#services">Services</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="../index.html?#reviews">Reviews</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="../index.html?#contact">Contact</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="Login.php">Login</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="Register.php">Sign-Up</a>
                  </li>
              </ul>
          </div>
      </div>
  </nav>

    <!-- SERVICES -->
    <section id="services" class="bg-light">
        <div class="container01">
            <!-- If login info is not correct -->
  	<?php include_once "../Php/db.php"; //include_once "../Php/navbar.php"?>
  	<?php if(isset($_SESSION['userexists'])): ?>
  		 <script type="text/javascript">
  		 		alert('<?php echo $_SESSION['userexists']; ?>');
  		 </script>
  		 <?php unset($_SESSION['userexists']);
  	 	endif;?>


  		<!-- Admin Added -->
  		<?php include_once "../Php/db.php"; //include_once "navbar.php"?>
  		<?php if(isset($_SESSION['regsuccess'])): ?>
  			 <script type="text/javascript">
  			 		alert('<?php echo $_SESSION['regsuccess']; ?>');
  			 </script>
  			 <?php unset($_SESSION['regsuccess']);
  		 	endif;?>

        <!-- Admin Added -->
    		<?php include_once "../Php/db.php"; //include_once "navbar.php"?>
    		<?php if(isset($_SESSION['registererror'])): ?>
    			 <script type="text/javascript">
    			 		alert('<?php echo $_SESSION['registererror']; ?>');
    			 </script>
    			 <?php unset($_SESSION['registererror']);
    		 	endif;?>

          <!-- Admin Added -->
      		<?php include_once "../Php/db.php"; //include_once "navbar.php"?>
      		<?php if(isset($_SESSION['passerror'])): ?>
      			 <script type="text/javascript">
      			 		alert('<?php echo $_SESSION['passerror']; ?>');
      			 </script>
      			 <?php unset($_SESSION['passerror']);
           endif;?>



      <?php //include_once "../Php/navbar.php" ?>
          <div class="container01">
      		<div class="img">
      			<img src="../images/bg5.svg">
      		</div>
      		<div class="login-content">
      			<form method="POST" e enctype="multipart/form-data">
      				<img src="../images/prof.svg">
      				<h2 class="title">SignUp</h2>
      							<div class="input-div one">
      								 <div class="i">
      										<i class="fas fa-user"></i>
      								 </div>
                      <div class="div">
      										<h5>Firstname</h5>
      										<input type="text" name="firstname" class="input" required>
      								 </div>
      							</div>
      							<div class="input-div pass">
      								 <div class="i">
      								 		<i class="fas fa-user"></i>
      								 </div>
                      <div class="div">
      										<h5>Lastname</h5>
      										<input type="text" name="lastname" class="input" required>
      								 </div>
      							</div>
      							<div class="input-div pass">
      								 <div class="i">
      								 		<i class="fas fa-home-alt"></i>
      								 </div>
                        <div class="div">
      										<h5>Address</h5>
      										<input type="text" name="address" class="input" required>
      								 </div>
      							</div>
                      <div class="input-div pass">
      								 <div class="i">
      								 		<i class="fas fa-user"></i>
      								 </div>
      								 <div class="div">
      										<h5>Username</h5>
      										<input type="text" name="username" class="input" required>
      								 </div>
      							</div>
      							<div class="input-div pass">
      								 <div class="i">
      								 		<i class="fas fa-unlock-alt"></i>
      								 </div>
      								 <div class="div">
      										<h5>Password</h5>
      										<input type="password" name="password" class="input" required>
      								 </div>
      							</div>
      							<div class="input-div pass">
      								 <div class="i">
      										<i class="fas fa-lock"></i>
      								 </div>
      								 <div class="div">
      										<h5>Confirm Password</h5>
      										<input type="password" name="password_conf" class="input" required>
      								 </div>
      							</div>
                    <div class="input-div pass">
                       <div class="i">
                          <i class="fa-solid fa-address-card"></i>
                       </div>
                       <div class="div">
                          <h5>Card Number</h5>
                          <input type="number" name="CN" class="input" required>
                       </div>
                    </div>
                    <div class="input-div pass">
                       <div class="i">
                          <i class="fa-solid fa-address-card"></i>
                       </div>
                       <div class="div">
                          <h5>CVC</h5>
                          <input type="number" name="CVC" class="input" required>
                       </div>
                    </div>
                    <!--uploads and image for the account--><br>
                       <div class="form-group">
                        <label for="image">Upload your Image</label>
                         <input type="file" class="form-control" name="f1">
                         </div>
      							<input type="submit" class="btn" value="SignUp" id="login">
      							<h6>Already have an account?<a href="login.php">LOGIN</a></h6>
      						</form>
      				</div>
      		</div>
    <script type="text/javascript" src="../script/main01.js"></script>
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
