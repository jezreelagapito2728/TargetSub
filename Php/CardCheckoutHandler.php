<?php
        include_once "../Php/db.php";

        $CN = $_POST['CN'];
        $CH = $_POST['CH'];
        $EX = $_POST['EX'];
        $CVC = $_POST['CVC'];

        $username = $_GET['username'];

        $rootname = $_POST['rootname'];
        $name = $_POST['name'];
        $plans = $_POST['plans'];
        $price = $_POST['price'];
        $per = $_POST['per'];
        $desc1 = $_POST['desc1'];
        $desc2 = $_POST['desc2'];
        $desc3 = $_POST['desc3'];
        $desc4 = $_POST['desc4'];


        //Step 2 Prepare the query
          $query = " SELECT * FROM account WHERE username = '$username' ";

        //Step 3 Perform the query
          $execQuery = mysqli_query($con, $query);

        //Getting/fetching all rows from the executed query
          $fetch = mysqli_fetch_assoc($execQuery);
            $UserCN = $fetch["CardNumber"];
            $userCVC = $fetch["CVC"];
            $userBalance = $fetch["Balance"];

            $NewBalance = $userBalance - $price;


        $sql = "INSERT INTO pay (CardNumber, CardHolder, Expires, CVC, username, rootname, name, plan_name, price, per, desc1, desc2, desc3, desc4)
        VALUES('$CN', '$CH', '$EX', '$CVC', '$username', '$rootname', '$name', '$plans', '$price', '$per', '$desc1', '$desc2', '$desc3', '$desc4')";

        if (mysqli_query($con, $sql)) {
          if($UserCN == $CN && $userCVC == $CVC){
            $sql = "UPDATE account SET Balance = '$NewBalance' ";
            if (mysqli_query($con, $sql)) {
                header("location: Profile.php?username=$username");
                exit;
            }
          }else{
            
          }
        }
        

?>
