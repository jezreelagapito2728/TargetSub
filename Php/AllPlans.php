<?php
include_once "../Php/db.php";


$userid = $_SESSION['username'];

//This is for user id
//Step 2 Prepare the query
$query = " SELECT * FROM account WHERE username = '$userid'";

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
     <style type="text/css">
         /* Service */
.service {
   display: flex;
   padding: 20px;
   background-color: #3a8878;   

}

.service:hover{
    background-color: #516267;
    color: #fff;
}

.service .icon-box {
   margin-right: 20px;
}

.plans{
    float: left;
    border: none;
    text-align: left;
    margin-right: 1em;
    background-color: #3a8878;
    padding: 0px;
}

.modall {
  display: none;
  position: fixed;
  z-index: 1;
  padding-top: 100px;
  padding-bottom: 10em;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgb(0,0,0);
  background-color: rgba(0,0,0,0.4);
}


.modal-contentt {
  background-color: #fefefe;
  margin: auto;
  padding: 10px;
  border: 1px solid #888;
  width: 80%;
  height: 45em;
  margin-top: 2em;
  margin-bottom: 10em;
  font-size: 1em;
  padding-bottom: 10em;
}

.closee {
  color: #000;
  float: right;
  font-size: 50px;
  font-weight: bold;
  margin-right: 0.5em;
}

.closee:hover,
.closee:focus {
  color: #aaa;
  text-decoration: none;
  cursor: pointer;
}

.columnss {
  float: left;
  width: 30%;
  padding: 8px;
  margin-bottom: 25em;
  margin-left: 1em;
  margin-right: 1em;
}

.pricee {
  list-style-type: none;
  border: 1px solid #eee;
  margin: 0;
  padding: 0;
  -webkit-transition: 0.3s;
  transition: 0.3s;
}

.pricee:hover {
  box-shadow: 0 8px 12px 0 rgba(0,0,0,0.2)
}

.pricee .headerr {
  background-color: #111;
  color: white;
  font-size: 1em;
}

.pricee li {
  border-bottom: 1px solid #eee;
  padding: 10px;
  text-align: center;
}

.pricee .greyy {
  background-color: #eee;
  font-size: 20px;
}

.buttonn {
  background-color: #04AA6D;
  border: none;
  color: white;
  padding: 10px 25px;
  text-align: center;
  text-decoration: none;
  font-size: 18px;
}

@media only screen and (max-width: 600px) {
  .columnss {
    width: 100%;
  }
}
     </style>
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

    <!-- HERO -->
    <section id="home" class="hero" data-jarallax data-speed="0.2">
        <div class="container">
            <div class="row">
                <div class="col-12 mx-auto" data-aos="zoom-in-up" data-aos-delay="500">
                    <h1 class="text-white display-3 my-4">Welcome Back<br><?php echo $userid; ?></h1>

                </div>
            </div>
        </div>
    </section>


    <!-- SERVICES -->
    <section id="services" class="bg-light">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 intro text-center">
                    <h2>SERVICES</h2>
                    <div class="divider"></div>
                    <p>We offer the best services for the lowest price possible. Explore premium and affordable deals!</p>
                </div>
            </div>
            <div class="row justify-content-center g-4">
                <div class="col-lg-4 col-sm-12" >
                  <button type="button" id="BtnNetflix" class="plans" style="margin-left:1em">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="mdi:netflix"></iconify-icon></div>
                        <div>
                            <h6>Netflix</h6>
                            <p>One of the most famous streaming platforms nowadays where you can enjoy premium and exclusive Netflix Originals and many of your favorite classic movies and shows! Stream Movies all you can!</p>
                        </div>
                    </div>
                    </button>
                </div>

                <!--- The Modal -->
                <div id="Netflix" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://help.netflix.com/en/node/24926--->
                            <h2 style="text-align:center; margin-top:0.5em;">Netflix</h2>
                            <p style="text-align:center">Surscribe Netflix? please choose a plan.</p>
                                  <div class="columnss">
                                    <ul class="pricee">
                                      <li class="headerr">Basic</li>
                                      <li class="greyy">₱‎369 / Month</li>
                                      <li>Watch Full Videos in Netflix</li>
                                      <li>Unlimited movies, TV shows, cartoons, and anime for everyone</li>
                                      <li>Ad-free TV shows and movies</li>
                                      <li>Watch and download on 1 supported device at a time</li>
                                      <?php echo "<li class='grey'><a href='CardCheckout.php?id=1&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                    </ul>
                                  </div>

                                  <div class="columnss">
                                    <ul class="pricee">
                                      <li class="headerr" style="background-color:#04AA6D">Standard</li>
                                      <li class="greyy">₱459 / Month</li>
                                      <li>Watch in Full HD</li>
                                      <li>Unlimited movies, TV shows, cartoons, and anime for everyone</li>
                                      <li>Ad-free TV shows and movies</li>
                                      <li>Download on 2 supported devices at a time</li>
                                      <?php echo "<li class='grey'><a href='CardCheckout.php?id=2&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                    </ul>
                                  </div>

                                  <div class="columnss">
                                    <ul class="pricee">
                                      <li class="headerr">Premium</li>
                                      <li class="greyy">₱549 / Month</li>
                                      <li>Watch in Ultra HD</li>
                                      <li>Unlimited movies, TV shows, cartoons, and anime for everyone</li>
                                      <li>Ad-free TV shows and movies</li>
                                      <li> Download on 4 supported devices at a time</li>
                                      <?php echo "<li class='grey'><a href='CardCheckout.php?id=3&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                    </ul>
                                  </div>
                  </div>
                </div>


                <script>
                    // Get the modal
                    var Netflixmodal = document.getElementById("Netflix");

                    // Get the button that opens the modal
                    var BtnNetflixbtn = document.getElementById("BtnNetflix");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[0];

                    // When the user clicks the button, open the modal
                    BtnNetflixbtn.onclick = function() {
                      Netflixmodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      Netflixmodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == Netflixmodal) {
                        Netflixmodal.style.display = "none";
                      }
                    }
            </script>

                <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnHBO" class="plans">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="simple-icons:hbo"></iconify-icon></div>
                        <div>
                            <h6>HBO Go</h6>
                            <p>What does HBO GO have?
HBO GO is the streaming home of Hollywood blockbusters, ground-breaking series and more. With new episodes and movies added weekly, you can binge-watch to your heart's content.</p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="HBO" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                          <h2 style="text-align:center; margin-top:0.5em;">HBO</h2>
                          <p style="text-align:center">Surscribe HBO GO? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Monthly Plan</li>
                                    <li class="greyy">₱199 / Month</li>
                                    <li>Download Videos from go</li>
                                    <li>Multi Language Subtitle</li>
                                    <li>1 supported device at a time</li>
                                    <li>6 Live TV channels: HBO, HBO Hits, HBO Family, HBO Signature, Cinemax, Red by HBO</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=4&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">3 Months Plan</li>
                                    <li class="greyy">₱399 / Month</li>
                                    <li>Download Videos from go</li>
                                    <li>Multi Language Subtitle</li>
                                    <li>1 supported device at a time</li>
                                    <li>6 Live TV channels: HBO, HBO Hits, HBO Family, HBO Signature, Cinemax, Red by HBO</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=5&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">12 Months</li>
                                    <li class="greyy">₱1,190 / Month</li>
                                    <li>Download Videos from go</li>
                                    <li>Multi Language Subtitle</li>
                                    <li>1 supported device at a time</li>
                                    <li>6 Live TV channels: HBO, HBO Hits, HBO Family, HBO Signature, Cinemax, Red by HBO</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=6&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var HBOmodal = document.getElementById("HBO");

                    // Get the button that opens the modal
                    var BtnHBObtn = document.getElementById("BtnHBO");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[1];

                    // When the user clicks the button, open the modal
                    BtnHBObtn.onclick = function() {
                      HBOmodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      HBOmodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == HBOmodal) {
                        HBOmodal.style.display = "none";
                      }
                    }
            </script>

              <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnDisneyPlus" class="plans">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="tabler:brand-disney"></iconify-icon></div>
                        <div>
                            <h6>Disney Plus</h6>
                            <p>Disney+ is the streaming home of Disney, Pixar, Marvel, Star Wars, National Geographic, and more. From new releases to your favorite classics and exclusive Originals, there's something for everyone.</p>
                        </div>
                    </div>
                  </buttons>
                </div>

                <!--- The Modal -->
                <div id="DisneyPlus" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://help.netflix.com/en/node/24926--->
                          <h2 style="text-align:center; margin-top:0.5em;">Disney Plus</h2>
                          <p style="text-align:center">Surscribe Disney Plus? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Mobile</li>
                                    <li class="greyy">₱399 / Month</li>
                                    <li>Watch in Full HD</li>
                                    <li>Maximum video quality: Up to 720p HD</li>
                                    <li>Concurrent streaming: 1 screen</li>
                                    <li>Unlimited movies, TV shows, cartoons, and anime for everyone</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=7&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Standard</li>
                                    <li class="greyy">₱459 / Month</li>
                                    <li>Watch in Full HD</li>
                                    <li>Unlimited movies, TV shows, cartoons, and anime for everyone</li>
                                    <li>Ad-free TV shows and movies</li>
                                    <li>Download on 2 supported devices at a time</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=8&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Premium</li>
                                    <li class="greyy">₱549 / Month</li>
                                    <li>Watch in Ultra HD</li>
                                    <li>Unlimited movies, TV shows, cartoons, and anime for everyone</li>
                                    <li>Ad-free TV shows and movies</li>
                                    <li> Download on 4 supported devices at a time</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=9&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var DisneyPlusmodal = document.getElementById("DisneyPlus");

                    // Get the button that opens the modal
                    var BtnDisneyPlusbtn = document.getElementById("BtnDisneyPlus");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[2];

                    // When the user clicks the button, open the modal
                    BtnDisneyPlusbtn.onclick = function() {
                      DisneyPlusmodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      DisneyPlusmodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == DisneyPlusmodal) {
                        DisneyPlusmodal.style.display = "none";
                      }
                    }
            </script>

            <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnSpotifyPremium" class="plans" style="margin-left:1em">
                    <div class="service">
                        <div class="icon-box"><i class='fa fa-spotify'></i></div>
                        <div>
                            <h6>Spotify Premium</h6>
                            <p>Spotify is a digital music, podcast, and video service that gives you access to millions of songs. Upgrading to premium gives you specialized playlists, downloadable songs, and ad-free music!<br></p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="SpotifyPremium" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://help.netflix.com/en/node/24926--->
                          <h2 style="text-align:center; margin-top:0.5em;">Spotify Premium</h2>
                          <p style="text-align:center">Surscribe Spotify Premium? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Mini</li>
                                    <li class="greyy">₱7 / Day</li>
                                    <li>Ad-free music listening on mobile.</li>
                                    <li>Group Session</li>
                                    <li>Download 30 songs</li>
                                    <li>Etc.</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=10&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Individual</li>
                                    <li class="greyy">₱129 / Month</li>
                                    <li>Ad-free music listening</li>
                                    <li>Play songs in any order</li>
                                    <li>Play anywhere - even offline</li>
                                    <li>Etc.</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=11&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Family</li>
                                    <li class="greyy">₱194 / Month</li>
                                    <li>6 Premium accounts for family</li>
                                    <li>Block explicit music.</li>
                                    <li>Play songs in any order</li>
                                    <li>Etc.</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=12&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var SpotifyPremiummodal = document.getElementById("SpotifyPremium");

                    // Get the button that opens the modal
                    var BtnSpotifyPremiumbtn = document.getElementById("BtnSpotifyPremium");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[3];

                    // When the user clicks the button, open the modal
                    BtnSpotifyPremiumbtn.onclick = function() {
                      SpotifyPremiummodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      SpotifyPremiummodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == SpotifyPremiummodal) {
                        SpotifyPremiummodal.style.display = "none";
                      }
                    }
            </script>

            <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnCrunchyroll" class="plans">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="simple-icons:crunchyroll"></iconify-icon></div>
                        <div>
                            <h6>Crunchyroll</h6>
                            <p>Crunchyroll carries over 1,200 anime and manga titles in its vast library. These include fan-favorite episodes and movies. Subscribe now to starting binging your favorite and discover new anime!</p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="Crunchyroll" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://help.netflix.com/en/node/24926--->
                          <h2 style="text-align:center; margin-top:0.5em;">Crunchyroll Premium</h2>
                          <p style="text-align:center">Surscribe Crunchyroll Premium? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Fan</li>
                                    <li class="greyy">₱79 / Day</li>
                                    <li>No Ads</li>
                                    <li>Unlimited access to the Crunchyroll library</li>
                                    <li>Access to digital manga (manga is only available in English)</li>
                                    <li>New episodes one hour after Japan</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=13&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Mega Fan 1</li>
                                    <li class="greyy">₱99 / Month</li>
                                    <li>No Ads and Unlimited access to the Crunchyroll library</li>
                                    <li>Offline Viewing</li>
                                    <li>Access to digital manga (manga is only available in English)</li>
                                    <li>New episodes one hour after Japan</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=14&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Mega Fan 2</li>
                                    <li class="greyy">₱999 / Year</li>
                                    <li>No Ads and Unlimited access to the Crunchyroll library</li>
                                    <li>Offline Viewing and New episodes one hour after Japan.</li>
                                    <li>Access to digital manga (in English)</li>
                                    <li>16% discount on Monthly Plan</li> 
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=15&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var Crunchyrollmodal = document.getElementById("Crunchyroll");

                    // Get the button that opens the modal
                    var BtnCrunchyrollbtn = document.getElementById("BtnCrunchyroll");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[4];

                    // When the user clicks the button, open the modal
                    BtnCrunchyrollbtn.onclick = function() {
                      Crunchyrollmodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      Crunchyrollmodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == Crunchyrollmodal) {
                        Crunchyrollmodal.style.display = "none";
                      }
                    }
            </script>


            <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnAmazonPrime" class="plans">
                    <div class="service">
                        <div class="icon-box"><i class="fa-brands fa-amazon"></i></div>
                        <div>
                            <h6>Amazon Prime</h6>
                            <p>We Offers customers premium services for a yearly or monthly fee. Amazon Prime provides discounts on shipping, a free membership to Prime Video, Twitch Prime. so What are you waiting for? Subscribe now!</p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="AmazonPrime" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://help.netflix.com/en/node/24926--->
                          <h2 style="text-align:center; margin-top:0.5em;">Amazon Prime</h2>
                          <p style="text-align:center">Surscribe Amazon Prime? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Prime Monthly</li>
                                    <li class="greyy">₱1,145.93 / Month</li>
                                    <li>Free and Fast Delivery</li>
                                    <li>Popular Movies and Shows</li>
                                    <li>All the music + top Podcast ads free</li>
                                    <li>Etc.</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=16&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Prime Annual</li>
                                    <li class="greyy">₱7,968.18 / Year</li>
                                    <li>Free and Fast Delivery</li>
                                    <li>Popular Movies and Shows</li>
                                    <li>All the music + top Podcast ads free</li>
                                    <li>Etc.</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=17&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Prime Student</li>
                                    <li class="greyy">₱427.21 / Month</li>
                                    <li>Free and Fast Delivery</li>
                                    <li>Popular Movies and Shows</li>
                                    <li>try on clothes at home before you buy</li>
                                    <li>Grab unlimited photo storage</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=18&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var AmazonPrimemodal = document.getElementById("AmazonPrime");

                    // Get the button that opens the modal
                    var BtnAmazonPrimebtn = document.getElementById("BtnAmazonPrime");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[5];

                    // When the user clicks the button, open the modal
                    BtnAmazonPrimebtn.onclick = function() {
                      AmazonPrimemodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      AmazonPrimemodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == AmazonPrimemodal) {
                        AmazonPrimemodal.style.display = "none";
                      }
                    }
            </script>



            <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnQuillbolt" class="plans" style="margin-left:1em">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="fluent-mdl2:robot"></iconify-icon></div>
                        <div>
                            <h6>Quillbolt</h6>
                            <p>You can use all seven modes of paraphrasing for free. The additional benefits that only come with premium membership include: Up to 10,000 characters can be paraphrased. Up to 25,000 characters can be summarized.</p>
                        </div>
                    </div>
                  </button>
                </div>

                
                <!--- The Modal -->
                <div id="Quillbolt" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://quillbot.com/upgrade--->
                          <h2 style="text-align:center; margin-top:0.05em;">Quillbolt Premium</h2>
                          <p style="text-align:center">Surscribe Quillbolt Premium? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Semi Annual</li>
                                    <li class="greyy">₱20 /1 Weeks</li>
                                    <li>Unlimited Words in Paraphraser</li>
                                    <li>Unlimited Custom 8 predefined modes</li>
                                    <li>Full use of Synonym Slider</li>
                                    <li>Unlimited Freeze Words</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=19&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Annual</li>
                                    <li class="greyy">₱100 /2 Weeks</li>
                                    <li>6,000 words in Summarizer</li>
                                    <li>Faster processing speed</li>
                                    <li>Recommended Rewrites</li>
                                    <li>Compare Modes</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=20&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul> 
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Monthly</li>
                                    <li class="greyy">₱150 / Month</li>
                                    <li>Paraphrase more text at once </li>
                                    <li>rewrite with unlimited Custom</li>
                                    <li>Use Tone insights </li>
                                    <li>Paraphraser History</li> 
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=21&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var Quillboltmodal = document.getElementById("Quillbolt");

                    // Get the button that opens the modal
                    var BtnQuillboltbtn = document.getElementById("BtnQuillbolt");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[6];

                    // When the user clicks the button, open the modal
                    BtnQuillboltbtn.onclick = function() {
                      Quillboltmodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      Quillboltmodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == Quillboltmodal) {
                        Quillboltmodal.style.display = "none";
                      }
                    }
            </script>


                       <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnGrammarly" class="plans">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="ic:sharp-refresh"></iconify-icon></div>
                        <div>
                            <h6>Grammarly</h6>
                            <p>unlocks more advanced features and in-depth writing assistance. Subscriptions are available on a daily, Weekly and Monthly basis, making it a valuable tool for anyone to enhance their Sentence, Paragraph, essay, written communication.</p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="Grammarly" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://quillbot.com/upgrade--->
                          <h2 style="text-align:center; margin-top:0.5em;">Grammarly Premium</h2>
                          <p style="text-align:center">Surscribe Grammarly Premium? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Per Day</li>
                                    <li class="greyy">₱10 /1 Day</li>
                                    <li>Generative AI assistance</li>
                                    <li>Writing suggestions</li>
                                    <li>Security</li>
                                    <li>Unlimited Freeze Words</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=22&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D"> Weekly</li>
                                    <li class="greyy">₱60 /1 Weeks</li>
                                    <li>Paraphrase more text at once</li>
                                    <li>rewrite with unlimited Custom</li>
                                    <li>Use Tone insights </li>
                                    <li>Paraphraser History</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=23&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Business</li>
                                    <li class="greyy">₱150 / Month</li>
                                    <li>Style guide</li>
                                    <li>Snippets</li>
                                    <li>Brand Tone </li>
                                    <li>Analytics dashboard</li> 
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=24&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var Grammarlymodal = document.getElementById("Grammarly");

                    // Get the button that opens the modal
                    var BtnGrammarlybtn = document.getElementById("BtnGrammarly");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[7];

                    // When the user clicks the button, open the modal
                    BtnGrammarlybtn.onclick = function() {
                      Grammarlymodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      Grammarlymodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == Grammarlymodal) {
                        Grammarlymodal.style.display = "none";
                      }
                    }
            </script>



            <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnCanva" class="plans">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="emojione-monotone:letter-c"></iconify-icon></div>
                        <div>
                            <h6>Canva</h6>
                            <p>With options for Weekly, monthly or Yearly billing. It offers a comprehensive suite of design tools and resources, making it a valuable asset for individuals and teams looking to create high-quality visual content for a wide range of purposes.</p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="Canva" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://quillbot.com/upgrade--->
                          <h2 style="text-align:center; margin-top:0.5em;">Canva Premium</h2>
                          <p style="text-align:center">Subscribe Canva Premium? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Weekly</li>
                                    <li class="greyy">₱150 /1 Week</li>
                                    <li>Unlimited Access to Premium Template</li>
                                    <li>1 Million Premium Videos, Audio, Graphics and more</li>
                                    <li>Remove image and video Background</li>
                                    <li>Cloud Storage (1TB)</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=25&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Canva Pro</li>
                                    <li class="greyy">₱699 /1 Month</li>
                                    <li>Unlimited Access to Premium Template</li>
                                    <li>100+ Million Premium Videos, Audio, Graphics and more</li>
                                    <li>Remove image and video Background</li>
                                    <li>Cloud Storage (3TB)</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=26&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Canva Per Year</li>
                                    <li class="greyy">₱2,490 / Year</li>
                                    <li>Unlimited Access to Premium Template</li>
                                    <li>100+ Million Premium Videos, Audio, Graphics and more</li>
                                    <li>Remove image and video Background</li>
                                    <li>Cloud Storage (5TB)</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=27&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var Canvamodal = document.getElementById("Canva");

                    // Get the button that opens the modal
                    var BtnCanvabtn = document.getElementById("BtnCanva");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[8];

                    // When the user clicks the button, open the modal
                    BtnCanvabtn.onclick = function() {
                      Canvamodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      Canvamodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == Canvamodal) {
                        Canvamodal.style.display = "none";
                      }
                    }
            </script>




            <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnWord" class="plans" style="margin-left:1em">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="simple-icons:microsoft"></iconify-icon></div>
                        <div>
                            <h6>Microsoft</h6>
                            <p>These Microsoft subscription services are available through a different variety of plans and pricing options, making it easy for individuals, businesses, and organizations best suits their needs and budget, so what are you waiting for? Subscribe now.</p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="Word" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://quillbot.com/upgrade--->
                          <h2 style="text-align:center; margin-top:1em;">Microsoft Premium</h2>
                          <p style="text-align:center">Subscribe Canva Premium? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Annual</li>
                                    <li class="greyy">₱150 /2 Week</li>
                                    <li>50 GB storage for email, contacts and calendars</li>
                                    <li>Microsoft 365: Excel, Word, and PowerPoint</li>
                                    <li>Meet, chat and collaborate</li>
                                    <li>Professional email using your domain name</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=28&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">350 Pro</li>
                                    <li class="greyy">₱450 /1 Month</li>
                                    <li>50 GB storage for email, contacts and calendars</li>
                                    <li>Microsoft 365: Excel, Word, and PowerPoint</li>
                                    <li>Meet, chat and collaborate</li>
                                    <li>Professional email using your domain name</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=29&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Microsoft 360</li>
                                    <li class="greyy">₱3,490 / Year</li>
                                    <li>50 GB storage for email, contacts and calendars</li>
                                    <li>Microsoft 365: Excel, Word, and PowerPoint</li>
                                    <li>Meet, chat and collaborate</li>
                                    <li>Professional email using your domain name</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=30&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div><br><br>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var Wordmodal = document.getElementById("Word");

                    // Get the button that opens the modal
                    var BtnWordbtn = document.getElementById("BtnWord");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[9];

                    // When the user clicks the button, open the modal
                    BtnWordbtn.onclick = function() {
                      Wordmodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      Wordmodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == Wordmodal) {
                        Wordmodal.style.display = "none";
                      }
                    }
            </script>



                <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="Btnscribd" class="plans">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="ri:refresh-fill"></iconify-icon></div>
                        <div>
                            <h6>Scribd</h6>
                            <p><p>The service is popular among readers, students, and individuals who enjoying Reading Sentences, Paragraphs, essays, written and audio content across a broad spectrum of subjects. So What are you waiting for? Subscribe now to Scribd!</p></p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="scribd" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://quillbot.com/upgrade--->
                          <h2 style="text-align:center; margin-top:1em;">scribd Premium</h2>
                          <p style="text-align:center">Subscribe scribd Premium? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">One-day</li>
                                    <li class="greyy">₱50 /1 day</li>
                                    <li>Extensive Content Library</li>
                                    <li>Unlimited Access</li>
                                    <li>Audiobooks and Ebooks</li>
                                    <li>Personalized Recommendations</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=31&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Scribd Monthly</li>
                                    <li class="greyy">₱450 /1 Month</li>
                                    <li>Offline Access</li>
                                    <li>Mobile Apps</li>
                                    <li>Magazines and Periodicals</li>
                                    <li>Sheet Music and Documents</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=32&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Scribd Yearly</li>
                                    <li class="greyy">₱5,490 / Year</li>
                                    <li>Offline Access</li>
                                    <li>Mobile Apps</li>
                                   <li>Extensive Content Library</li>
                                    <li>Unlimited Access</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=33&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var scribdmodal = document.getElementById("scribd");

                    // Get the button that opens the modal
                    var Btnscribdbtn = document.getElementById("Btnscribd");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[10];

                    // When the user clicks the button, open the modal
                    Btnscribdbtn.onclick = function() {
                      scribdmodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      scribdmodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == scribdmodal) {
                        scribdmodal.style.display = "none";
                      }
                    }
            </script>


            <div class="col-lg-4 col-sm-12">
                  <button type="button" name="button" id="BtnQuizlet" class="plans">
                    <div class="service">
                        <div class="icon-box"><iconify-icon icon="emojione-monotone:letter-q"></iconify-icon></div>
                        <div>
                            <h6>Quizlet</h6>
                            <p>To enhance Your study experience with added convenience and customization options, with quizlet you can create and take quizzes. The ad-free environment and offline access features will help you to challenge and gain more knowledge.</p>
                        </div>
                    </div>
                  </button>
                </div>

                <!--- The Modal -->
                <div id="Quizlet" class="modall">
                    <!-- Modal content -->
                    <div class="modal-contentt">
                        <span class="closee">&times;</span>
                        <!---https://quillbot.com/upgrade--->
                          <h2 style="text-align:center; margin-top:1em;">Quizlet Premium</h2>
                          <p style="text-align:center">Subscribe Quizlet Premium? please choose a plan.</p>
                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Quizlet 4 Days</li>
                                    <li class="greyy">₱50 / 4 day</li>
                                    <li>Millions of textbook solutions</li>
                                    <li>Unlimited access to the Q&A library</li>
                                    <li>Ad-free studying</li>
                                    <li>Quizlet app</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=34&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr" style="background-color:#04AA6D">Quizlet Monthly</li>
                                    <li class="greyy">₱450 /1 Month</li>
                                    <li>Millions of flashcard sets</li>
                                    <li>Learn and Test adaptive study modes</li>
                                    <li>Advanced creation tools</li>
                                    <li>Memory Score with scheduled review</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=35&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>

                                <div class="columnss">
                                  <ul class="pricee">
                                    <li class="headerr">Quizlet Yearly</li>
                                    <li class="greyy">₱2,490 / Year</li>
                                    <li>verified by experts</li>
                                    <li>comprehensive breakdowns</li>
                                   <li>Enjoy 100% ad-free </li>
                                    <li>Study anytime and anywhere</li>
                                    <?php echo "<li class='grey'><a href='CardCheckout.php?id=36&username=$username' class='buttonn'>Pay</a></li>"; ?>
                                  </ul>
                                </div>
                  </div>
                </div>

                <script>
                    // Get the modal
                    var Quizletmodal = document.getElementById("Quizlet");

                    // Get the button that opens the modal
                    var BtnQuizletbtn = document.getElementById("BtnQuizlet");

                    // Get the <span> element that closes the modal
                    var span = document.getElementsByClassName("closee")[11];

                    // When the user clicks the button, open the modal
                    BtnQuizletbtn.onclick = function() {
                      Quizletmodal.style.display = "block";
                    }

                    // When the user clicks on <span> (x), close the modal
                    span.onclick = function() {
                      Quizletmodal.style.display = "none";
                    }

                    // When the user clicks anywhere outside of the modal, close it
                    window.onclick = function(event) {
                      if (event.target == Quizletmodal) {
                        Quizletmodal.style.display = "none";
                      }
                    }
            </script>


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
                    <p class="my-3">Copyright 2023 © Designed by Group 13. All rights reserved.</p>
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
