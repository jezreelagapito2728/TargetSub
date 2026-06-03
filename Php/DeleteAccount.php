<?php
//Getting the variables
  $id = $_GET["id"];
  $us = $_GET["username"];

//First Step: Database connectivity
  include_once "db.php";

//Second Step: Prepare the query (using DELETE)
  $deletequery = "DELETE FROM account WHERE id = '$id' ";

//Third Step: execute the query
  $Execdeletequery = mysqli_query($con, $deletequery);


//Second Step: Prepare the query (using DELETE)
  $deletequery = "DELETE FROM pay WHERE username = '$us' ";

//Third Step: execute the query
  $Execdeletequery = mysqli_query($con, $deletequery);
 
if ($Execdeletequery) {
  header("location: AdminAccounts.php?username=$us");
}


 ?>
