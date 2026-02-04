<?php
    session_start();
?>

<!DOCTYPE HTML>
<html>
    <head>
        <title>Patient Profile</title>
    </head>
    <body">

    <?php
        include("../include/header.php");
        
    ?>

    <div class="container-fluid">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-2" style="margin-left:-30px;">
                    <?php

                        include("../patient/sidenav.php");
                        include("../include/connection.php");
   
                    ?>
                </div>
                <div class="col-md-10">
                    <div class="container-fluid">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">

                                <h5>My Profile</h5>
                                
                                <div class="row">
                                    <div class="col-xl bg-info mx-2" style="height:400px;">
                                    <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md">
                                            <h3 class="text-white">My</h3>
                                            <h3 class="text-white">Report</h3>
                                        </div>
                                        <div class="col-md">
                                            <a href="../patient/profile.php">
                                        <img src="../img/women.png" height=100px width=100px margin-left></a>
                                        </div>
                                    </div>
                                </div>
                                
                                </div>
                                <div class="col-md-6">
                                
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