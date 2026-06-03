<?php
        include_once "db.php";

        $username = $_GET["username"];
        $amount   = $_POST["amount"];
        $CN       = $_POST["CN"];
        $CVC      = $_POST["CVC"];

        
        //Step 2 Prepare the query
          $query = " SELECT * FROM account WHERE username = '$username' ";

        //Step 3 Perform the query
          $execQuery = mysqli_query($con, $query);

        //Getting/fetching all rows from the executed query
          $fetch = mysqli_fetch_assoc($execQuery);
            $UserCN = $fetch["CardNumber"];
            $userCVC = $fetch["CVC"];
            $userBalance = $fetch["Balance"];

            $NewBalance = $userBalance + $amount;

        if($UserCN == $CN && $userCVC == $CVC){
            $sql = "UPDATE account SET Balance = '$NewBalance' ";
            if (mysqli_query($con, $sql)) {
                header("location: Profile.php?username=$username");
                exit;
            }
          }else{
            header("location: Profile.php?username=$username");
          }

        
?>
 