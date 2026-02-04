<?php
session_start();
?>

<!DOCTYPE html>
<html >
<head>
    
    <title>Total Patient</title>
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
                    include("../admin/sidenav.php");
                    ?>

                </div>
                <div class="col-md-10">
                <h5 class="text-center">All Patients</h5>
                    <?php
                    //$ad =$_SESSION['doctor'];
                    $query= "SELECT * FROM patient ";
                    //WHERE Name != '$ad'
                    $res =mysqli_query($connect,$query);

                    $output= "
                                <table class='table table-bordered'>
                               <tr>
                                <th>Patient_ID</th>
                                <th>Patient_Name</th>
                                <th>Doctor_ID</th>
                                <th>Doctor_Name</th>
                                <th>Medicine_Name</th>
                                <th>Disease</th>
                                <th>Appointment_No</th>
                                <th>Admission_Date</th>
                                <th>Discharge_Date</th>

                                </tr>
                                ";
                                if(mysqli_num_rows($res)<1){
                                    $output.= "<tr><td colspan='3' class='text-center'>No New Admin</td></tr>";
                                }

                                while ($row= mysqli_fetch_array($res)){
                                    $Patient_ID= $row['Patient_ID'];
                                    $Patient_Name= $row['Patient_Name'];
                                    $Doctor_ID= $row['Doctor_ID'];
                                    $Doctor_Name= $row['Doctor_Name'];
                                    $Medicine_Name= $row['Medicine_Name'];
                                    $Disease= $row['Disease'];
                                    $Appointment_No= $row['Appointment_No'];
                                    $Admission_Date= $row['Admission_Date'];
                                    $Discharge_Date= $row['Discharge_Date'];

                                    
                                    $output.= "
                                    <tr>
                                    <td>$Patient_ID</td>
                                    <td>$Patient_Name</td>
                                    <td>$Doctor_ID</td>
                                    <td>$Doctor_Name</td>
                                    <td>$Medicine_Name</td>
                                    <td>$Disease</td>
                                    <td>$Appointment_No</td>
                                    <td>$Admission_Date</td>
                                    <td>$Discharge_Date</td>
                                    
                                    ";
                                }

                                $output.="
                                </tr>
                                </table>
                                ";
                                echo $output;


                                if(isset($_GET['Patient_ID'])){
                                    $id=$_GET['Patient_ID'];

                                    $query= "DELETE FROM admin WHERE Patient_ID='$Patient_ID'";
                                    mysqli_query($connect,$query);
                                }
                    ?>

                </div>

            </div>

        </div>

    </div>
    
</body>
</html>