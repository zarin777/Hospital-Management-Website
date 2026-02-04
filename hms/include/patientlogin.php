<?php
session_start();

include("../include/connection.php");

if(isset($_POST['login'])){

    $uname = $_POST['uname']; 
    $pass = $_POST['pass'];
}

    if(empty($uname)){
        echo"<script>alert('Please Enter Username')</script>";
    }
    else if(empty($pass)){
        echo"<script>alert('Please Enter Password')</script>";
    }
    else{
        $query = "SELECT * FROM patient_registration WHERE username='$uname' AND patient_password='$pass'";
        $res = mysqli_query($connect,$query);

        if (mysqli_num_rows($res)==1){
            echo "<script>alert('You have Login as a Patient')</script>";

            header("Location:../patient/index.php");
            exit();
            
        }else{
            echo "<script>alert('Invalid Username or Password')</script>";
        }   
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Patient Login Page</title>
    </head>
    <body style="background-image: url(../img/patient_h.jpg);background-repeat: no-repeat;
    background-size: cover;">

        <?php
            include("../include/header.php");

        ?>

        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6 my-5 jumbotron">
                        <h5 class="text-center my-3">Patient Login</h5>

                        <form method="post">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="uname" class="form-control"
                                autocomplete="off" placeholder="Enter Username">
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="pass" class="form-control"
                                autocomplete="off" placeholder="Enter Password">
                            </div>
                            <a href="../patient/index.php"><input type="submit" name="login" class="btn btn-info" value="Login"></a>
                            <p>I don't have an account<a href="patientaccount.php">Click here.</a></p> 
                        </form>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            </div>
        </div>
    </body>
</html>
