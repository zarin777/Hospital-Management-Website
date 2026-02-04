<?php
session_start();
include("../include/connection.php");


if(isset($_POST['login'])){
    $username= $_POST['uname'];
    $password= $_POST['pass'];

    $error= array();

    if (empty($username)) {
        $error['admin']="Enter Username";
    }
    else if(empty($password)){
        $error['admin']="Enter Password";
    }
    if (count($error)==0) {
        $query= "Select * FROM admin WHERE username ='$username' AND password= '$password' ";

        $result = mysqli_query($connect,$query);

        if (mysqli_num_rows($result)==1){
            echo "<script>alert('You have Login as an Admin')</script>";

            $_SESSION['admin']= $username;

            header("Location:../admin/admindashboard.php");
            exit();
            
        }else{
            echo "<script>alert('Invalid Username or Password')</script>";
        }
    }

}
?>


<!DOCTYPE html>
<html>
<head>
    
    <title>Admin Login Page</title>
</head>
<body style="background-image: url(../img/back1.jpg);  background-repeat: no-repeat; background-size: cover;">
    <?php
    include("header.php");
    ?>
<div style="margin-bottom: 120px;"></div>
    <div class="">
    
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-3 ">
                <h3 class="text-center my-3" style="color:Black" >Admin Login</h3>
                
                    <form method="post" class="my-2">
                    <div class="alert "> 
                            <?php

                            if (isset($error['admin'])){
                                $sh =$error['admin'];
                                $show= "<h4 class 'alert alert-danger'>$sh</h4>";

                            }
                            else{
                                $show="";
                            }
                            echo $show;
                            ?>
                        </div>


                        <div class="form group">
                            <label>Username</label>
                            <input type="text" name="uname" class="form-control"
                            autocomplete="off" placeholder="Enter Username">
                        </div>
                        <div class="form-group" >
                            <label>Password</label>
                            <input type="password" name="pass" class="form-control">
                        </div>
                        <input type="submit" name="login" class="btn btn-success"value="Login">
                    </form>
                    

                </div>
                <div class="col-md-3"></div>
            </div>
        </div>
    </div>
    

</body>
</html>