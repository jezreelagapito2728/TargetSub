<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>

    <?php

      //Database Connectivity
      include_once "db.php";

      //Getting all output
      $firstname = $_POST['firstname'];
      $lastname = $_POST["lastname"];
      $Username = $_POST['username'];
      $Password = $_POST["password"];
      $CPassword = $_POST["Cpassword"];

      if ($password != $CPassword) {
          header("location: Login.php");
      }
      $query = "INSERT INTO account (firstname, lastname, username, password, Cpassword)
                VALUES('$firstname, $lastname, $Username', '$Password', '$CPassword')";
      $execInsert = mysqli_query($con, $query);

      if ($execInsert) {
        header("location: Login.php");
      }
     ?>

  </body>
</html>
