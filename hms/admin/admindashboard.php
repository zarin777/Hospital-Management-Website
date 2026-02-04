<?php
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Admin Dashboard</title>
    </head>
<body>

<?php
    include("../include/header.php");
    include("../include/connection.php");
?>

<div class="container-fluid">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-2" style="margin-left:-30px;">
                <?php
                include("../admin/sidenav.php");
                ?>   
            </div>
            <div class="col-md-10">
                <h4 class="my-2">Admin Dashboard</h4>
                <div class="col-md-12 my-1">
                    <div class="row">
                        <div class="col-md-3 bg-success mx-2" style="height: 130px;">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8">
                                    <?php
                                        $ad = mysqli_query($connect, "SELECT * FROM admin");
                                        $num = mysqli_num_rows($ad);
                                        ?>
                                        <h5 class="my-2 text-white" style="font-size: 30px;"><?php echo $num; ?></h5>
                                        <h5 class="text-white">Total</h5>
                                        <h5 class="text-white">Admin</h5>
                                    </div>
                                    <div class="col-md-4">
                                    <a href="admin.php">
                                    <img src="../img/women.png" height=70px width=70px margin-left>
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 bg-info mx-2" style="height: 130px;">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8">
                                    <?php
                                        $doc = mysqli_query($connect, "SELECT * FROM doctor");
                                        $num_doc = mysqli_num_rows($doc);
                                        ?>
                                        <h5 class="my-2 text-white" style="font-size:30px;"><?php echo $num_doc; ?></h5>
                                        <h5 class="text-white">Total</h5>
                                        <h5 class="text-white">Doctors</h5>
                                    </div>
                                    <div class="col-md-4">
                                    <a href="doctor.php">
                                    <img src="../img/veterinarian.png" height=80px width=80px margin-left>
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 bg-warning mx-2" style="height: 130px;">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8">
                                    <?php
                                        $pat1 = mysqli_query($connect, "SELECT * FROM patient");
                                        $num_pat1 = mysqli_num_rows($pat1);
                                        ?>
                                        <h5 class="my-2 text-white" style="font-size: 30px;"><?php echo $num_pat1; ?></h5>                                    
                                        <h5 class="text-white">Total</h5>
                                        <h5 class="text-white">Patient</h5>
                                    </div>
                                    <div class="col-md-4">
                                    <a href="patient.php">
                                    <img src="../img/doctor-visit.png" height=80px width=80px margin-left>
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 bg-danger mx-2 my-2" style="height: 130px;">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8">
                                    <?php
                                        $pat1 = mysqli_query($connect, "SELECT * FROM diagnosis_lab");
                                        $num_pat1 = mysqli_num_rows($pat1);
                                        ?>
                                        <h5 class="my-2 text-white" style="font-size: 30px;"><?php echo $num_pat1; ?></h5>
                                        <h5 class="text-white">Total</h5>
                                        <h5 class="text-white">Report</h5>
                                    </div>
                                    <div class="col-md-4">
                                    <img src="../img/medical-history.png" height=80px width=80px margin-left>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 bg-warning mx-2 my-2" style="height: 130px;">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8"> 
                                        <?php
                                        $job_request= mysqli_query($connect, "SELECT * FROM employee_registration");
                                        $num_job_req = mysqli_num_rows($job_request);
                                        ?>
                                        <h5 class="my-2 text-white" style="font-size: 30px;"><?php echo $num_job_req; ?></h5>
                                        <h5 class="text-white">Total</h5>
                                        <h5 class="text-white">Job Request</h5>
                                    </div>
                                    <div class="col-md-4">
                                    <img src="../img/job-search.png" height=80px width=80px margin-left>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 bg-success mx-2 my-2" style="height: 130px;">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-8">
                                    <?php
                                     // $total_bill= mysqli_query($connect, "SELECT sum(total_bill) FROM bill_pay_option");
                                      // $total_salary= mysqli_query($connect, "SELECT sum(salary) FROM salary");

                                    
                                     //  $num_income =$total_bill+$total_salary;
                                        ?>
                                        <h5 class="my-2 text-white" style="font-size: 30px;"><?php // echo $num_income; ?></h5>
                                        <h5 class="text-white">Total</h5>
                                        <h5 class="text-white">Income</h5>
                                    </div>
                                    <div class="col-md-4">
                                    <img src="../img/rich.png" height=80px width=80px margin-left>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
 