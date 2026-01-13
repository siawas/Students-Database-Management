<?php include("header.php"); ?>
<?php include("dbcon.php"); ?>
    <?php

     if(isset($_GET['id'])){
        $student_id = $_GET['id'];

        $query = "SELECT * FROM students WHERE ID = $student_id";
        $result = mysqli_query($connection, $query);

        if(!$result){
            die("Query Failed: " . mysqli_error($connection));
        }
        else{
            $row = mysqli_fetch_assoc($result);
        }
     }
    ?>
    <?php

       if(isset($_POST['Update_student'])){
        $fname = $_POST['f_name'];
        $lname = $_POST['l_name'];
        $age = $_POST['Age'];

        $query = "UPDATE students SET First_name = '$fname', Last_name = '$lname', Age = $age WHERE ID = $student_id"; 

        $result = mysqli_query($connection, $query);

        if(!$result){
            die("Query Failed: " . mysqli_error($connection));
        }
        else{
            header("Location: index.php?");
        }
       }

    ?>

    <form action="Update_page_1.php?id=<?php echo $student_id; ?>" method="post">
   <div class="form-group"></div>
        <label for="f_name">First Name</label>
        <input type="text" name="f_name" class="form-control" placeholder=" First Name" value="<?php echo $row['First_name'] ?>">
        <label for="l_name">Last Name</label>
        <input type="text" name="l_name" class="form-control" placeholder=" Last Name" value="<?php echo $row['Last_name'] ?>">
        <label for="Age">Age</label>
        <input type="text" name="Age" class="form-control" placeholder="your age" value="<?php echo $row['Age'] ?>">
      </div>
      <input type="submit" class="btn btn-success" name="Update_student" value="UPDATE">
    </form>

<?php include("footer.php"); ?>
