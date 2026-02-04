<?php
session_start();
?>

<!DOCTYPE html>
<html >
<head>
    
    <title>Total Doctor</title>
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
                <h5 class="text-center">All Doctors</h5>
                    <?php
                    //$ad =$_SESSION['doctor'];
                    $query= "SELECT * FROM doctor ";
                    //WHERE Name != '$ad'
                    $res =mysqli_query($connect,$query);

                    $output= "
                                <table class='table table-bordered'>
                               <tr>
                                <th>Doctor_ID</th>
                                <th>Name</th>
                                <th>Mobile_No</th>
                                <th>Room_No</th>
                                <th>Address</th>
                                <th>Working_Day</th>
                                <th>Email</th>
                                <th>Specialization</th>

                                </tr>
                                ";
                                if(mysqli_num_rows($res)<1){
                                    $output.= "<tr><td colspan='3' class='text-center'>No New Admin</td></tr>";
                                }

                                while ($row= mysqli_fetch_array($res)){
                                    $Doctor_ID= $row['Doctor_ID'];
                                    $Name= $row['Name'];
                                    $Mobile_No= $row['Mobile_No'];
                                    $Room_No= $row['Room_No'];
                                    $Address= $row['Address'];
                                    $Working_Day= $row['Working_Day'];
                                    $Email= $row['Email'];
                                    $Specialization= $row['Specialization'];

                                    
                                    $output.= "
                                    <tr>
                                    <td>$Doctor_ID</td>
                                    <td>$Name</td>
                                    <td>$Mobile_No</td>
                                    <td>$Room_No</td>
                                    <td>$Address</td>
                                    <td>$Working_Day</td>
                                    <td>$Email</td>
                                    <td>$Specialization</td>
                                    
                                    ";
                                }

                                $output.="
                                </tr>
                                </table>
                                ";
                                echo $output;


                                if(isset($_GET['Doctor_ID'])){
                                    $id=$_GET['Doctor_ID'];

                                    $query= "DELETE FROM admin WHERE Doctor_ID='$Doctor_ID'";
                                    mysqli_query($connect,$query);
                                }
                    ?>

                </div>

            </div>

        </div>

    </div>
    
</body>
</html>