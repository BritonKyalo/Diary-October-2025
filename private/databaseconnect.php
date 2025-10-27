<?php
// Server details
$database_host='localhost';
$database_user='root';
$database_password='';
$database_name='';

if(!$connection=mysqli_connect($database_host,$database_user,$database_password,$database_name)){
    die("There was an error connecting to the database");
}else{
    return  $connection;
}
mysqli_close($connection);
?>

