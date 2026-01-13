<?php
include('dbcon.php');
if(isset($_POST['add_student'])){
    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $age = $_POST['Age'];

    if($f_name == ("") || empty($f_name)){
        header('Location: index.php?message= You need to fill in the first name!');
    }
    else{
        $query = "insert into students (First_name, Last_name, Age) VALUES ('$f_name', '$l_name', '$age')";
        $result = mysqli_query($connection, $query);

        if(!$result){
            die("Query Failed: " . mysqli_error($connection));
        }
        else{
            header("Location: index.php?insert_msg= New record added successfully!");
        }
    }
}
?>