<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor's Dashboard</title>
</head>
<body>
      <?php
        include("../include/header.php");
        include("../include/connection.php");

      ?>    
      <div class="container-fluid">
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-2" style="margin-Left: -30px;">
              <?php
                include("sidenav.php");
              ?>

            </div>
            <div class="col-md-10">

              <div class="container-fluid">
                  <h5> Doctor's Dashboard</h5>
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-3 my-2 bg-info mx-2" style="height: 150px;">

                      <div class="col-md-12">
                        <div class="row">
                          <div class="col-md-8">
                            <h5 class="text-white my-4">My Profile</h5>

                          </div>
                          <div class="col-md-4">
                            <a href="profile.php"><i class="fa fa-user-circle fa-3x my-4" style="color: white;"></i></a>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="col-md-3 my-2 bg-warning mx-2" style="height: 150px;">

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
                            <a href="#"><i class="fa fa-procedures fa-3x my-4" style="color: white;"></i></a>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="col-md-3 my-2 bg-success mx-2" style="height: 150px;">

                      <div class="col-md-12">
                        <div class="row">
                          <div class="col-md-8">
                            <?php
                            $appoint=mysqli_query($connect, "SELECT * FROM appointment");
                            $num_appoint=mysqli_num_rows($appoint);
                            ?>
                            <h5 class="my-2 text-white" style="font-size: 30px;"><?php echo $num_appoint; ?></h5>
                            <h5 class="text-white">Total</h5>
                            <h5 class="text-white my-4">Appointment</h5>

                          </div>
                          <div class="col-md-4">
                            <a href="#"><i class="fa fa-calendar fa-3x my-4" style="color: white;"></i></a>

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
      </div>
      
</body>
</html>
