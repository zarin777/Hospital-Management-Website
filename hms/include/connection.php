<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital";

// Create connection
$connect = mysqli_connect($servername, $username, $password, $dbname);



//$connect= mysqli_connect("localhost", "root","","hms");
// if (mysqli_connect_errno()) {
    // echo "Failed to connect to MySQL: " . mysqli_connect_error();
    // exit();
  // }

  // Check connection
if (!$connect) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "";

?>

