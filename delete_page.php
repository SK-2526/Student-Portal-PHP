<?php 
include('dbcon.php');

if(isset($_GET['id'])){
    $id= $_GET['id'];

    $query= "delete from students where `id` = '$id' "; 

    $result= mysqli_query($connect,$query);

    if(!$result){
        die("Query Failed");
    }
    else{
        header('location:index.php');
    }
    }


?>

