<!DOCTYPE html>
<html>

<head>

    <title>
        Hospital Management System
    </title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css" href="https://c...content-available-to-author-only...r.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <script src="https://c...content-available-to-author-only...y.com/jquery-3.6.4.slim.js" integrity="sha256-dWvV84T6BhzO4vG6gWhsWVKVoa4lVmLnpBOZh/CAHU4=" crossorigin="anonymous"></script>
    <script src="https://a...content-available-to-author-only...s.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://c...content-available-to-author-only...r.net/npm/@fortawesome/fontawesome-free@6.2.1/css/fontawesome.min.css">

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <link rel="stylesheet" type="text/css" src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-info bg-info">

        <h5 class="text-white mb-0" style="padding-left: 15px;"><a href="../include/index.php">Hospital Management System</a></h5>

        <div class="mr-auto"></div>

        <ul class="navbar-nav" style="margin-left: auto; padding-right: 15px;">
            <?php
            if(isset($_SESSION['admin'])){

                $user= $_SESSION['admin'];
                echo '
                <li class="nav-item"> <a href="" class="nav-link text-white">'.$user.'</a></li>
                <li class="nav-item"> <a href="../include/adminlogin.php" class="nav-link text-white">logout</a></li>
            ';
                


            }else if(isset($_SESSION['admin'])){
                echo'
                <li class="nav-item"> <a href="adminlogin.php" class="nav-link text-white">Admin</a></li>
            <li class="nav-item"> <a href="" class="nav-link text-white">Doctor</a></li>
            <li class="nav-item"> <a href="patientlogin.php" class="nav-link text-white">Patient</a></li>
            ';
            }else if(isset($_SESSION['patient'])){
                $user=$_SESSION['patient'];
                echo ' 
                <li class="nav-item"> <a href="" class="nav-link text-white">'.$user.'</a></li>
                <li class="nav-item"> <a href="../include/patientlogin.php" class="nav-link text-white">logout</a></li>
            ';
            } else{
                echo'
                <li class="nav-item"> <a href="index.php" class="nav-link text-white">Home</a></li>
                <li class="nav-item"> <a href="adminlogin.php" class="nav-link text-white">Admin</a></li>
            <li class="nav-item"> <a href="doctorlogin.php" class="nav-link text-white">Doctor</a></li>
            <li class="nav-item"> <a href="patientlogin.php" class="nav-link text-white">Patient</a></li>
            ';
            }
            
            ?>
        </ul>

    </nav>
</body>

</html>