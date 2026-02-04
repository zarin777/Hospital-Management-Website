<?php
session_start();

error_reporting(0);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor's Profile Page</title>
</head>
<body>

<?php

include("../include/header.php");

?>
<div class="container-fluid">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-2">
                <?php
                include("sidenav.php");
                include("../include/connection.php");
                ?>

            </div>
            <div class="col-md-10">

                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <?php
                                    $query = "SELECT * FROM doctor WHERE Name='$Name'";

                                    $res = mysqli_query($connect,$query);

                                    $row = mysqli_fetch_array($res);

                                    if(isset($_POST['upload'])){

                                        $img = $_FILES['img']['name'];

                                        if(empty($img)){

                                        }else{
                                            $query = "UPDATE doctor SET profile='$img' WHERE Name='$Name'";

                                            $res = mysqli_query($connect,$query);

                                            if($res){
                                                move_uploaded_file($_FILES['img']['tmp_name'],"img/$img");
                                            }

                                    
                                        }
                                    }
                                ?>

                                <form method="post" enctype="multipart/form-data">
                                    <?php
                                    echo "<img src='img/".$row['profile']."'style='height: 250px;' 
                                    class='col-md-12 my-3'>";
                                    ?>

                                    <input type="file" name="img" class="form-control">
                                    <input type="submit" name="upload" class="btn btn-success" 
                                    value="Update Profile">

                                </form>
                                <div class="my-3">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th colspan="2" class="text-centre">Details</th>
                                        </tr>
                                        <tr>
                                            <td>Doctor ID</td>
                                            <td><?php echo $row['doc_id']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Name</td>
                                            <td><?php echo $row['name']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Mobile N0.</td>
                                            <td><?php echo $row['mobile']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Room No.</td>
                                            <td><?php echo $row['room']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Address</td>
                                            <td><?php echo $row['address']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Working Day</td>
                                            <td><?php echo $row['wday']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Email</td>
                                            <td><?php echo $row['email']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Specialization</td>
                                            <td><?php echo $row['specialization']; ?></td>
                                        </tr>

                                    </table>

                                </div>

                            </div>
                            <div class="col-md-6">
                                <h5 class="text-center my2">Change Name</h5>
                                <?Php

                                if(isset($_POST['change_name'])){
                                    $uname = $_POST['name'];

                                    if (empty($name)) {
                                        # code...
                                    }else{
                                        $query = "UPDATE doctor SET Name='$uname' WHERE Name='$doc'";

                                        $res = mysqli_query($connect,$query);
                                        if($res){
                                            $_SESSION['doctor'] = $name;
                                        }
                                    }
                                }
                                ?>
                                <form method="post">
                                    <label>Change Name</label>
                                    <input type="text" name="name" class="form-control" autocomplete="off
                                    " placeholder="Enter Name">
                                    <br>
                                    <input type="submit" name="change_name" class="btn btn-success" 
                                    value="Change Name">

                                </form>
                                <br><br>

                                <h5 class="text-center my-2">Change Password</h5>
                                <?php
                                if($_POST['change_pass']){
                                    $old = $_POST['old_pass'];
                                    $new = $_POST['new_pass'];
                                    $con = $_POST['con_pass'];

                                    $ol = "SELECT * FROM doctor WHERE name ='$Name'";
                                    $ols = mysqli_query($connect,$ol);
                                    $row = mysqli_fetch_array($ols);

                                    if ($ol!= $row['password']) {
                                        
                                    }else if(empty($new)){
                                    
                                    }else if($con!= $new){

                                    }else{
                                        $query = "UPDATE doctor SET Name='$name' WHERE Name='$doc'";

                                        $res = mysqli_query($connect,$query);
                                        
                                        if($res){
                                            $_SESSION['doctor'] = $name;
                                        }
                                    }
                                   
                                }
                                ?>
                                <form method="post">
                                    <div class="form-group">
                                        <label>Old Password</label>
                                        <input type="password" name="old_pass" class="form-control" 
                                        autocomplete="off" placeholder="Enter Old Password">

                                    </div>
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" name="new_pass" class="form-control" 
                                        autocomplete="off" placeholder="Enter New Password">

                                    </div>
                                    <div class="form-group">
                                        <label>Confirm Password</label>
                                        <input type="password" name="con_pass" class="form-control" 
                                        autocomplete="off" placeholder="Enter Confirm Password">

                                    </div>
                                    <input type="submit" name="change_pass" class="btn btn-info"
                                    value="Change Password">

                                </form>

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