<?php
include("../include/connection.php");

if (isset($_POST['register'])){
    
    $name=$_POST['name'];
    $phone=$_POST['phone'];
    $room=$_POST['room'];
    $address=$_POST['address'];
    $w_day=$_POST['w_day'];
    $email=$_POST['email'];
    $specialization=$_POST['specialization'];
    $pass=$_POST['pass'];
    $con_pass=$_POST['con_pass'];


    $error=array();
    if(empty($name)){
        $error['register']="Enter Name";
    }elseif(empty($phone)){
        $error['register']="Enter Phone Number";
    }elseif(empty($room)){
        $error['register']="Enter Room Number";
    }elseif($address){
        $error['register']="Enter Address";
    }
    elseif($w_day){
        $error['register']="Enter Working Day";
    }elseif($email){
        $error['register']="Select Email Address";
    }
    elseif($specialization){
        $error['register']="Enter Specialization";
    }elseif(empty($pass)){
        $error['register']="Enter Password";
    }elseif($con_pass != $pass){
        $error['register']="Both password do not match";
    }
    if (count($error)==0){
        $query="INSERT INTO doctor( Name, Mobile_No,Room_No, Address,Working_Day, Email, Specialization) VALUES ('$name', '$phone', '$room' ,'$address',  '$email', '$specialization','$w_day')";

        $result =mysqli_query($connect,$query);
        if ($result){
            echo "<script>alert('You have Successfully Applied')</script>";
            if($result){
                move_uploaded_file($_FILES['img']['tmp_name'],"img/");
            }
            header("Location:../include/doctorlogin.php");
        }else{
            echo "<script>alert('Failed')</script>";
        }

    }
}
if (isset($error['register'])){
    $s=$error['register'];
    $show="<h5 class 'text-center alert alert-danger'>$s</h5>";
}else{
    $show="";
}

?>



<!DOCTYPE html>
<html>
    <head>
        <title>Register Now!</title>
    </head>
    <body style="background-image: url(../image/back1.jpg);background-size: cover;background-repeat:no-repeat;">
      <?php
         include("../include/header.php");

      ?>
      <div class="container-fluid">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6 my-3 jumbotron">
                 <h5 class="text-center ">Register Now!</h5>
                 <div>
                    <?php 
                    echo $show;
                    ?>
                 </div>
                 
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" autocomplete="off" placeholder="Enter Name" value="<?php if(isset($_POST['name'])) echo $_POST['name'];?>">

                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="number" name="phone" class="form-control" autocomplete="off" placeholder="Enter Phone Number" value="<?php if(isset($_POST['phone'])) echo $_POST['phone'];?>">

                    </div>

                    <div class="form-group">
                        <label>Room Number</label>
                        <input type="number" name="room" class="form-control" autocomplete="off" placeholder="Enter Room Number" value="<?php if(isset($_POST['room'])) echo $_POST['room'];?>">

                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" autocomplete="off" placeholder="Enter Address" value="<?php if(isset($_POST['address'])) echo $_POST['address'];?>">

                    </div>
                    <div class="form-group">
                        <label>Working Day</label>
                        <input type="text" name="w_day" class="form-control" autocomplete="off" placeholder="Enter Working Day" value="<?php if(isset($_POST['w_day'])) echo $_POST['w_day'];?>">

                    </div>
                     
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control" autocomplete="off" placeholder="Enter Email Address" value="<?php if(isset($_POST['email'])) echo $_POST['email'];?>">

                    </div>

                   

                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" class="form-control" autocomplete="off" placeholder="Enter Specialization" value="<?php if(isset($_POST['specialization'])) echo $_POST['specialization'];?>">

                    </div>

                    
                     

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="pass" class="form-control" autocomplete="off"  placeholder="Enter Password">
                    </div>


                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="con_pass" class="form-control" autocomplete="off"  placeholder="Enter Confirm Password">
                    </div>
                      
                    <input type="submit" name="register"  value="Register Now!" class="btn btn-success">
                     <p>I already have an account<a href="doctorlogin.php">Click here</a></p>
                 </form>
                </div>
                <div class="col-md-3"></div>
            </div>
        </div>
      </div>
    </body>
</html>