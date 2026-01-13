<?php include("dbcon.php"); ?>

   <?php

     if(isset($_GET['id'])){
        $student_id = $_GET['id'];

        $query = "DELETE FROM students WHERE ID = $student_id";
        $result = mysqli_query($connection, $query);

        if(!$result){
            die("Query Failed: " . mysqli_error($connection));
        }
        else{
            header("Location: index.php?delete_msg=you have successfully deleted the record " . $student_id);
        }
     }
    ?>
