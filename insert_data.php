
<?php
include('dbcon.php');

// isset() is used to check whether a variable is set and is not null.


if(isset($_POST['add_students'])){
   
  $fname= $_POST['f_name'];
  $lname= $_POST['l_name'];
  $age= $_POST['age'];
  
  if($fname == ""){
    header('location:index.php?message= Need to fill first name');
  }
  else{

    $query= "insert into `students` (`first_name`,`last_name`,`age`) values ('$fname','$lname','$age')";

    $result= mysqli_query($connect,$query);

    if (!$result) {
        die('Query Failed ');
    } else {
        header('location:index.php?message= DATA ADDED ');
    }
      
  }
}


?>
