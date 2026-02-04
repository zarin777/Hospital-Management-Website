<?php

session_start();
include("../include/connection.php");

if (isset($_POST['login'])){
    $name=$_POST['name'];
    $pass=$_POST['pass'];


    $error=array();

     $q= "Select * FROM doctor WHERE Name ='$name' AND Password= '$pass' ";

         $qq = mysqli_query($connect,$q);

         $row= mysqli_fetch_array($qq);



    if(empty($name)){
        $error['doctor']="Enter Username";
    }
    elseif(empty($pass)){
        $error['doctor']="Enter Password";
    }
    
 

    if (count($error)==0){
        $query= "Select * FROM doctor WHERE Name ='$name' AND Password= '$pass' ";

        $res = mysqli_query($connect,$query);

        if(mysqli_num_rows($res)==1){
            echo "<script>alert('You have Login as a Doctor')</script>";
            $_SESSION['doctor']=$name;
            header("Location:../doctor/index.php");
            exit();
        }else{
            echo "<script>alert('Invalid Account')</script>";
        }

    }
}
// if(isset($error['doctor'])){
//     $l=$error['doctor'];
//     $show="<h5 class='text-center alert alert-danger'>$l</h5>";

// }else{
//     $show="";
// }
?>

<!DOCTYPE html>
<html>
   <head>
<title>Doctor Login Page</title>
   </head>
<body style="background-image: url(../image/back1.jpg);background-size: cover;background-repeat:no-repeat;">
<?php
include("../include/header.php");
?>
<div class="container-fluid">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-3"></div>
             <class="col-md-6" jumbotron my-3>
                <h5 class="text-center my-2">Doctors Login</h5>
             </class>
                <div>
                    <?php 
                    if(isset($error['doctor'])){
    $l=$error['doctor'];
    $show="<h5 class='text-center alert alert-danger'>$l</h5>";

}else{
    $show="";
}
echo $show;
                    ?>
                </div>
            
                <from method="post">
                <class="col-md-6" jumbotron my-3>
                    
                    <div class="from-group">
                        <label>Username</label>
                        <input type="text" name="name" class="from-control" autocomplete="off" placeholder="Enter Username">
                        </div>
                        <div class="from-group">
                            <label>Password</label>
                            <input type="password" name="pass" class="form-control" >
                        </div>
                        <input type="submit" name="login" value="Login" class="btn btn-success" >
                        <p>I don't have an account<a href="doctor_registration.php">Register Now!</a></p>
                </class>

                </from>
            </div>
            <div class="col-md-3"></div>
        </div>

        </div>

    </div>

</body>

</html>