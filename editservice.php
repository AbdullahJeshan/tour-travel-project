<?php
    include "connection.php";

    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "SELECT * from service WHERE id = $id";
        $result = mysqli_query($conn, $sql);

        if ($result->num_rows > 0) {
            $row = mysqli_fetch_assoc($result);
            $countryname = $row['countryname'];
            $destination = $row['destination'];
            $duration = $row['duration'];
            $date = $row['date'];
           
          
            
        } else {
            echo "Record not found";
            exit;
        }
    }

    if (isset($_POST['update'])) {
        $id = $_POST['id'];
       $countryname = $_POST['countryname'];
       $destination = $_POST['destination'];
       $duration = $_POST['duration'];
       $date= $_POST['date'];
       
     

        $update_query = "UPDATE service SET countryname = '$countryname', destination= '$destination', duration= '$duration', date= '$date' WHERE id = $id";
        if (mysqli_query($conn, $update_query)) {
            ?>
            <div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3 class="modal-title" id="updateModalLabel">Record Updated</h3>
                        </div>
                        <div class="modal-body">
                            <p>The record has been successfully updated!</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
            <script>
                $(document).ready(function(){
                    $('#updateModal').modal('show');
                });
            </script>
        <?php
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    }

    mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit service</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h1>Edit service details</h1>
    <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>

    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo $id ?>">
        <div class="form-group">
            <label for="new name">New countryname:</label>
            <input type="text" class="form-control" name="countryname" value="<?php echo $countryname ?>">
        </div>
        <div class="form-group">
            <label for="new des">New destination:</label>
            <input type="text" class="form-control" name="destination" value="<?php echo $destination ?>">
        </div>
        <div class="form-group">
            <label for="new duration">New duration:</label>
            <input type="text" class="form-control" name="duration" value="<?php echo $duration ?>">
        </div>

        <div class="form-group">
            <label for="new date">New date:</label>
            <input type="text" class="form-control" name="date" value="<?php echo $date ?>">
        </div>

       

        
        <button type="submit" name="update" class="btn btn-primary">Update</button>
   
</body>
</html>