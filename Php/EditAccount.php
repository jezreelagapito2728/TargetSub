<?php

  //Step 1: database connectivity
  include "db.php";


  $id = $_GET["id"];


  //Step 1: Prepare the queryString
    $query = "SELECT * FROM account WHERE id = '$id' ";

  //Step 2: Execute the queryString
    $Execquery = mysqli_query($con, $query);

  //Step 3: Getting or fetching all rows from the Executed query
  while($fetch = mysqli_fetch_assoc($Execquery)){
    $fname = $fetch["firstname"];
    $lname = $fetch["lastname"];
    $address = $fetch["address"];
    $user = $fetch["username"];
    $pass = $fetch["password"];
    $cpass = $fetch["Cpassword"];
	$image = $fetch["image1"];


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
                      <?php echo "<a class='nav-link' href='AdminPurchase.php?username=$user'>Purchase History</a>"; ?>
                  </li>
                  <li class="nav-item">
                      <?php echo "<a class='nav-link' href='AdminAccounts.php?username=$user '>Accounts</a>"; ?>
                  </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- If login info is not correct -->
      <?php if(isset($_SESSION['userexists'])): ?>
      <script type="text/javascript">
        alert('<?php echo $_SESSION['userexists']; ?>');
      </script>
      <?php unset($_SESSION['userexists']);
      endif;?>


      <!-- Admin Added -->
      <?php if(isset($_SESSION['regsuccess'])): ?>
       <script type="text/javascript">
          alert('<?php echo $_SESSION['regsuccess']; ?>');
       </script>
       <?php unset($_SESSION['regsuccess']);
      endif;?>


      <!-- Admin Added -->
      <?php if(isset($_SESSION['registererror'])): ?>
         <script type="text/javascript">
            alert('<?php echo $_SESSION['registererror']; ?>');
         </script>
         <?php unset($_SESSION['registererror']);
        endif;?>

        <!-- Admin Added -->
        <?php if(isset($_SESSION['passerror'])): ?>
           <script type="text/javascript">
              alert('<?php echo $_SESSION['passerror']; ?>');
           </script>
           <?php unset($_SESSION['passerror']);
         endif;?>



    <!-- SERVICES -->
    <section id="services" class="bg-light">
        <div class="container">
          <div class="container">
            <div class="col-lg-4">
              <h2 class="catext">Update Account</h2>
              <form action="" name="form1" method="post" e enctype="multipart/form-data">
				<img src="<?php echo $image; ?>" height = "300" width = "10">
                <div class="form-group">
                  <label for="Fname">First Name:</label>
                  <input type="text" class="form-control" placeholder="Enter First Name" name="Fname" value="<?php echo $fname; ?>">
                </div>
                <div class="form-group">
                  <label for="Lname">Last Name:</label>
                  <input type="text" class="form-control" placeholder="Enter Last Name" name="Lname" value="<?php echo $lname; ?>">
                </div>
                <div class="form-group">
                  <label for="Address">Address:</label>
                  <input type="text" class="form-control" placeholder="Enter Address" name="Address" value="<?php echo $address; ?>">
                </div>
                <div class="form-group">
                  <label for="Username">Username:</label>
                  <input type="text" class="form-control" placeholder="Enter Username" name="Username" value="<?php echo $user; ?>" readonly>
                </div>
                <div class="form-group">
                  <label for="Password">Password:</label>
                  <input type="text" class="form-control" id="Password" placeholder="Enter Password" name="Password" value="<?php echo $pass; ?>">
                </div>
                <div class="form-group">
                  <label for="CPassword">Confirm Password:</label>
                  <input type="text" class="form-control" id="CPassword" placeholder="Confirm Password" name="CPassword" value="<?php echo $cpass; ?>">
                </div>
                <div class="form-group">
                    <!--adds images-->
				  <label for="image">Image</label>
				  <input type="file" class="form-control" name="f1">
				</div>
                <button type="submit" name="update" class="btn btn-default"> <a style="color:white" href="<?php echo "AdminAccounts.php?username=admin"; ?>">Back</a> </button>
                <button style="color:white" type="submit" name="update" class="btn btn-default">Update</button>

              </form>
            </div>
          </div>
        </div>
    </section>



    <?php

      //For Update
      if (isset($_POST["update"])) {

        //Getting all Values
        $firstname = $_POST['Fname'];
        $lastname = $_POST['Lname'];
        $Address = $_POST['Username'];
        $password = $_POST['Password'];
        $password_conf = $_POST['CPassword'];


        $tm=md5(time());
        $fnm=$_FILES["f1"]["name"];

        if($fnm==""){
          //Second Step: Prepare the query (using UPDATE)
            $sqlUpdate = "UPDATE account SET firstname = '$firstname', lastname = '$lastname', address = '$Address', password = '$password', Cpassword = '$password' WHERE id = '$id' ";
            //Third Step: execute the query
              $Execdeletequery = mysqli_query($con, $sqlUpdate);
              echo "<meta http-equiv='refresh' content='0'>";
        }else{
        		$dst="./images1/".$tm.$fnm;
        		$dstl="images1/".$tm.$fnm;
        		move_uploaded_file($_FILES["f1"]["tmp_name"],$dst);


            // CHECK IF CONFIRMED PASSWORD IS THE SAME AS PASSWORD
            if ($password == $password_conf) {

              // CHECK IF USERNAME IS ALREADY TAKEN
              $queryString = "SELECT * FROM account WHERE id = '$id'";
              $result = mysqli_query($con, $queryString);
              while($row = mysqli_fetch_assoc($result))

              {
                //
                // ACTUAL PROCESS IF USER ARE NOT REGISTERED
                  $user_id = rand();

                  $sql = "UPDATE account SET password = '$password', Cpassword = '$password', image1 = '$dstl' WHERE id = '$id'";
                  if (mysqli_query($con, $sql)) {
                    $_SESSION['regsuccess'] = "Your Account has been Updated!";
                      echo "<meta http-equiv='refresh' content='0'>";
    				  mysqli_query($Execquery);
                        }
                  else {
                    echo "Error: " . $sql . "<br>" . mysqli_error($con);
    				mysqli_query($Execquery);
                  }

              }
            }else {
              $_SESSION['passerror'] = "Password is not Matched!";
              echo "<meta http-equiv='refresh' content='0'>";



              exit;
            }
          }
        }

     ?>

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
