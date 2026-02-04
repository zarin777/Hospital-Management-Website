<?php
include("../include/header.php");
?>

<!DOCTYPE html>
<html>

<head>
    <title>
        HMS Home Page
    </title>
</head>


<body>

    <div style=" margin-top: 50px">
    </div>

    <div class="container">
        <div class="">
            <div class="row">

                <div class="col-md-4 shadow style">
                    <img src="../img/info.jpeg" class="img-fluid" alt="">
                    <h5 class="text-center">Click on the button for more information</h5>
                    <a href="../admin/information.php" class="text-decoration-none">
                        <button class="btn btn-success my-3" style="margin: 0 auto; display: block;">More Information</button>
                    </a>
                </div>

                <div class="col-md-4 shadow style">
                    <img src="../img/patient.jpeg" class="img-fluid" alt="">
                    <h5 class="text-center">Please create an account for optimal care</h5>
                    <a href="patientaccount.php" class="text-decoration-none">
                        <button class="btn btn-success my-3" style="margin: 0 auto; display: block;">Create Account</button>
                    </a>
                </div>

                <div class="col-md-4 shadow style">
                    <img src="../img/doctor.jpeg" class="img-fluid" alt="" style="height: 416px;">
                    <h5 class="text-center">We are hiring Doctors</h5>
                    <a href="doctor_registration.php" class="text-decoration-none">
                        <button class="btn btn-success my-3" style="margin: 0 auto; display: block;">Apply Now</button>
                    </a>
                </div>

                

            </div>
        </div>
    </div>

</body>

</html>