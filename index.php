<?php include("header.php"); ?>
<?php include("dbcon.php"); ?>
    <div class="box1">
        <h2>ALL STUDENTS</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">ADD STUDENTS</button>
        </div>
       <table class="table table-hover table-borderd table-triped" >
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = "SELECT * FROM students";
                $result = mysqli_query($connection, $query);
                if(!$result){
                    die("Query Failed: " . mysqli_error($connection));
                }
                else{
                    while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                      <td><?php echo $row['ID']?></td>
                      <td><?php echo $row['First_name']?></td>
                      <td><?php echo $row['Last_name']?></td>
                      <td><?php echo $row['Age']?></td>
                      <td><a href="Update_page_1.php?id=<?php echo $row['ID']?>" class="btn btn-success">Update</a></td>
                      <td><a href="delete.php?id=<?php echo $row['ID']?>" class="btn btn-danger">Delete</a></td>    
                </tr>
            <?php
                    }
                }
                
                ?>
        </tbody>
         </table>
         <?php
            if(isset($_GET['message'])){
                echo "<h6>" . $_GET['message'] . "</h6>";
            }
         ?>
         <?php
            if(isset($_GET['insert_msg'])){
                echo "<h6>" . $_GET['insert_msg'] . "</h6>";
            }
         ?>
          <?php
            if(isset($_GET['delete_msg'])){
                echo "<h6>" . $_GET['delete_msg'] . "</h6>";
            }
         ?>
         <form action="insert_data.php" method="POST">
    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">ADD NEW RECORD</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <div class="form-group"></div>
        <label for="f_name">First Name</label>
        <input type="text" name="f_name" class="form-control" placeholder=" First Name">
        <label for="l_name">Last Name</label>
        <input type="text" name="l_name" class="form-control" placeholder=" Last Name">
        <label for="Age">Age</label>
        <input type="text" name="Age" class="form-control" placeholder="your age">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-success" name="add_student" value="ADD">
      </div>
    </div>
  </div>
</div>
</form>
<?php include("footer.php"); ?>