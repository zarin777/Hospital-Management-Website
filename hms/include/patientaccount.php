<?php
include("../include/connection.php");

if (isset($_POST['create'])){

    $fname=$_POST['fname'];
    $sname=$_POST['sname'];
    $uname=$_POST['uname'];
    $address=$_POST['address'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $gender=$_POST['gender'];
    $password=$_POST['password'];
    $con_pass=$_POST['con_pass'];

    $error=array();

    if(empty($fname)){
        $error['create']= "Enter Firstname";
    }else if(empty($sname)){
        $error['create']= "Enter Surname";
    }else if(empty($uname)){
        $error['create']= "Enter Username";
    }else if(empty($address)){
        $error['create']= "Enter Address";
    }else if(empty($email)){
        $error['create']= "Enter Email";
    }else if(empty($phone)){
        $error['create']= "Enter Phone";
    }else if($gender==""){
        $error['create']= "Select Your Gender";
    }else if(empty($patient_password)){
        $error['create']= "Enter Password";
    }else if($con_pass!=$patient_password){
        $error['create']= "Both Passwords do not match";
    }


if (count($error)==0){

    $query = "INSERT INTO patient_registration(firstname,surname,username,address,
    email,phone,gender,patient_password) VALUES('$fname','$sname','$uname','$address',
    '$email','$phone','$gender','$password')";

    $res=mysqli_query($connect,$query);

    if ($res){
        header("Location:patientlogin");
    }else{
        echo "<script>alert('failed')</script>";
        }
    }
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Create Account</title>
    </head>
    <body style="background-image: url(../img/hospital_room.jpg);background-repeat: no-repeat;
    background-size: cover;">

    <?php
        include("../include/header.php");
    ?>

    <div class="container-fluid">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6 my-2 jumbotron">
                    <h5 class="text-center text-info my-2">Create Account</h5>

                    <form method="post">
                        <div class="form-group">
                            <label>Firstname</label>
                            <input type="text" name="fname" class="form-control"
                            autocomplete="off" placeholder="Enter Firstname">
                        </div>

                        <div class="form-group">
                            <label>Surname</label>
                            <input type="text" name="sname" class="form-control"
                            autocomplete="off" placeholder="Enter Surname">
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="uname" class="form-control"
                            autocomplete="off" placeholder="Enter Username">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control"
                            autocomplete="off" placeholder="Enter Address">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" name="email" class="form-control"
                            autocomplete="off" placeholder="Enter Email">
                        </div>

                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="number" name="phone" class="form-control"
                            autocomplete="off" placeholder="Enter Contact Number">
                        </div>

                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select Your Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="phone" class="form-control"
                            autocomplete="off" placeholder="Enter Password">
                        </div>

                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="phone" class="form-control"
                            autocomplete="off" placeholder="Confirm Password">
                        </div>
                        <input type="submit" name="create" value="Create Account" 
                        class="btn btn-info">
                        <a href="patientlogin.php"><p>I already have an account</a></p>

                    </form>
                </div>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>

    </body>
</html>