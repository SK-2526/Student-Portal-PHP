
<?php 
include('header.php'); 
include('dbcon.php');
?>


<?php 
if(isset($_GET['id'])){
  $id= $_GET['id'];

$query= "select * from `students` where `id` = '$id'";

  $result= mysqli_query($connect,$query);

  if (!$result) {
    die('Query failed to fetch data');
  }
  else{
  
      $row= mysqli_fetch_assoc($result);
    }
 }   
?>

<?php 
//to check update bt pressed not 
  if(isset($_POST['update_students'])){

  if(isset($_GET['id_new'])){
    $idnew= $_GET['id_new'];
  }
      
     $fname= $_POST['f_name']; 
     $lname= $_POST['l_name'];
     $age= $_POST['age'];
      
     $query= "update students set `first_name`= '$fname', `last_name`= '$lname', `age`='$age'
     where `id` = '$idnew'";

      $result= mysqli_query($connect,$query);

      if (!$result) {
        die('Query failed to fetch data');
      }
      else {
        header('location:index.php');
      }

      }
?>

<form action='update_page.php?id_new=<?php echo $id; ?>' method='post'>

        <div class="form-group">
            <label for="f_name">First Name</label>
            <input type="text" name="f_name" class="form-control" value=<?php echo $row['first_name'];?>>
        </div>
        <div class="form-group">
            <label for="l_name">Last Name</label>
            <input type="text" name="l_name" class="form-control" value=<?php echo $row['last_name'];?>> 
        </div>
          <div class="form-group">
            <label for="age">Age</label>
            <input type="text" name="age" class="form-control" value=<?php echo $row['age']; ?>>  
          </div>

      <div class="text-center mt-4">
        <input type="submit" class="btn btn-success" name="update_students" value="UPDATE" data-bs-dismiss="modal">
      </div>

</form>
<?php  
include('footer.php');
?>