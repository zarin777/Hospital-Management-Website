<?php
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Patient Dashboard</title>
    </head>
<body>

<?php
    include("../include/header.php");
    include("../include/connection.php");
?>
 <div class="container-fluid">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-2" style="margin-left: -30px;">
                    <?php
                    include("../patient/sidenav.php");
                    ?>
                </div>
                <div class="col-md-10">
                    <h5 class="my-3">Patient Dashboard</h5>

                    <div class="col-md-12">
                        <div class="row">
                            <div class="row">
                                <div class="col-md-3 bg-info mx-2" style="height:150px;">
                                <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8">
                                    <a href="../patient/profile.php">
                                        <h3 class="text-white">MY</h3>
                                        <h3 class="text-white">PROFILE</h3>
                                    </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="../patient/randomcheck.php">
                                    <img src="../img/patientprofile.png" height=70px width=70px margin-left></a>
                                    </div>
                                </div>
                            </div>
                                </div>
                                <div class="col-md-3 bg-success mx-2" style="height:150px;">
                                <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8">
                                        <a href="#">
                                        <h3 class="text-white">BOOK</h3>
                                        <h3 class="text-white">APPOINTMENT</h3>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="#">
                                    <img src="../img/online-appointment.png" height=80px width=80px margin-left></a>
                                    </div>
                                </div>
                            </div>

                                </div>
                                <div class="col-md-3 bg-danger mx-2" style="height:150px;">
                                <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8">   
                                    <a href="../include/patientlogin.php">                          
                                        <h3 class="text-white">LOGOUT</h3>
                                    </a>
                                    </div>
                                    <div class="col-md-4">
                                    <a href="../include/patientlogin.php">
                                    <img src="../img/homepage.png" height=80px width=80px margin-left></a>
                                    </div>
                                </div>
                            </div>

                         </div>
                    </div>

                    <?php

                        if(isset($_POST['send'])){

                            $title = $_POST['send'];
                            $message = $_POST['message'];

                            if(empty($title)){

                            }else if(empty($message)){

                            }else{

                                $user=$_SESSION['report'];

                                $query= "INSERT INTO report(title,messag,username,datesend) VALUES('$title',
                                '$message','$user',NOW())";

                                $res=mysqli_query($connect,$query);

                                if($res){

                                    echo "<script>alert('You have sent your report!')</script>";
                                }
                            }
                        }

                    ?>
                 
                    <div class="cold-md-12">
                        <div class="row">
                            <div class="col-md-3"></div>
                            <div class="col-md-3 jumbotron bg-info my-2">
                                <h5 class="text-center my-2">Send a report</h5>
                                <form method="post">
                                    <label>Title</label>
                                    <input type="text" name="title" autocomplete="off"
                                    class="form-control" placeholder="Enter Title of the report">

                                    <label>Message</label>
                                    <input type="text" name="message" autocomplete="off"
                                    class="form-control" placeholder="Enter Message">

                                    <input type="submit" name="send" value="Send Report" class="btn btn-success my-2">
                                </form>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </div>

                    


                

</body>
</html>