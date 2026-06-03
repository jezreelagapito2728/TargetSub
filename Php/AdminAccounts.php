<?php

  //Step 1: database connectivity
  include "db.php";

  //Getting Username from url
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
            
          </div>



          <br><br><br><br>
          <h2 class="vatext">View Account</h2>
            <div class="col-lg-12">
                <table class="table table-bordered">
                <thead>
                  <tr>

                    <!---Labeling--->
					          <th>ID</th>
                    <th>Image</th>
                    <th>Firstname</th>
                    <th>Lastname</th>
                    <th>Address</th>

                    <th>Username</th>
                    <th>Password</th>
                    <th>Confirm Password</th>
                    <th>Edit</th>
                    <th>Delete</th>

                  </tr>
                </thead>
                <tbody>
                  <?php

                    //Retrieving data from Database
                    //Step 1: Prepare the queryString
                      $query = "SELECT * FROM account";

                    //Step 2: Execute the queryString
                      $Execquery = mysqli_query($con, $query);

                    //Step 3: Getting or fetching all rows from the Executed query
                    while($row = mysqli_fetch_array($Execquery)){
                      $id = $row["id"];
                      $username = $row["username"];

                         echo "<td>"; echo $row["id"]; echo "</td>";
						             echo "<td>"; ?> <img src="<?php echo $row["image1"]; ?>" height="100" width="100"><?php echo "</td>";
                         echo "<td>"; echo $row["firstname"]; echo "</td>";
                         echo "<td>"; echo $row["lastname"]; echo "</td>";
                         echo "<td>"; echo $row["address"]; echo "</td>";
                         echo "<td>"; echo $row["username"]; echo "</td>";
                        echo "<td>"; echo $row["password"]; echo "</td>";
                        echo "<td>"; echo $row["password"]; echo "</td>";
                        echo "<td> <a href='EditAccount.php?id=$id&username=$username' <button type='button' class='btn-success'> Edit </button></a></td>";
                        echo "<td> <a href='DeleteAccount.php?id=$id&username=$username' <button type='button' class='btn-danger'> Delete </button></a></td>";
                       echo "</td>";
						echo "</tr>";
					}

          //For insert
          if (isset($_POST["insert"])) {

            //Getting all Variables and moving into new variables
            $firstname = $_POST['firstname'];
            $lastname = $_POST['lastname'];
            $address = $_POST['address'];
            $username = $_POST['Username'];
            $password = $_POST['Password'];
            $password_conf = $_POST['CPassword'];
        	   $image1 = $_POST['f1'];

             //for images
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
                //validation for same username
                if($row["countusers"] != 0)
                {
                  $_SESSION['userexists'] = "Username Already Exists!";
                  echo "<meta http-equiv='refresh' content='0'>";
                  exit;
                }
                else {// ACTUAL PROCESS IF USER ARE NOT REGISTERED
                  $user_id = rand();
                  //inserting into database
                  $sql = "INSERT INTO account (firstname, lastname, address, username, password, Cpassword, image1) VALUES ('$firstname',  '$lastname', '$address', '$username', '$password', '$password', '$dst1')";
                  if (mysqli_query($con, $sql)) {
                    $_SESSION['regsuccess'] = "Your Account has been Created!";
                      echo "<meta http-equiv='refresh' content='0'>";
                          exit;
                        }
                  else {
                    echo "Error: " . $sql . "<br>" . mysqli_error($con);
                  }
                }
              }
            }else {
              $_SESSION['passerror'] = "Password is not Matched!";
              echo "<meta http-equiv='refresh' content='0'>";
              exit;
            }
            }

				?>
                </tbody>
              </table>
            </div>

        </div>
    </section>
	<?php

  //using isset for inserting to database
	if(isset($_POST["insert"])){
		$tm=md5(time());
		$fnm=$_FILES["fl"]["name"];
		$dst="./images1/".$tm.$fnm;
		$dstl="images1/".$tm.$fnm;
		move_uploaded_file($_FILES["fl"]["tmp_name"],$dst);
		mysqli_query($Execquery,"insert into account values(NULL,'$_POST[firstname]','$_POST[lastname]','$_POST[address]','$_POST[Username]','$_POST[Password]','$_POST[CPassword]','$dstl')");}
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
