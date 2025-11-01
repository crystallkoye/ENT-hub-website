<?php
$servername = "sci-mysql";
$username = "coa123edb";
$password = "E4XujVcLcNPhwfBjx-";
$database = "coa123edb";
$conn = mysqli_connect($servername, $username, $password, $database);

if(!$conn){
    die("Connetion failed: " . mysqli_connect_error());
}
?>