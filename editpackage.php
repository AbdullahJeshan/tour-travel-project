<?php
    include "connection.php";

    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "SELECT * from package WHERE id = $id";
        $result = mysqli_query($conn, $sql);

        if ($result->num_rows > 0) {
            $row = mysqli_fetch_assoc($result);
            $username = $row['username'];
            $packageselect = $row['packageselect'];
            $persons = $row['persons'];
            $phone = $row['phone'];
            $price = $row['price'];
          
            
        } else {
            echo "Record not found";
            exit;
        }
    }

    if (isset($_POST['update'])) {
        $id = $_POST['id'];
       $username = $_POST['username'];
       $packageselect = $_POST['packageselect'];
       $persons = $_POST['persons'];
       $phone= $_POST['phone'];
       $price = $_POST['price'];
     

        $update_query = "UPDATE package SET username = '$username', packageselect= '$packageselect', persons= '$persons', phone= '$phone', price= '$price' WHERE id = $id";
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
    <title>Edit package</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h1>Edit package details</h1>
    <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>

    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo $id ?>">
        <div class="form-group">
            <label for="new name">New name:</label>
            <input type="text" class="form-control" name="username" value="<?php echo $username ?>">
        </div>
        <div class="form-group">
            <label for="new package">New packageselect:</label>
            <input type="text" class="form-control" name="packageselect" value="<?php echo $packageselect ?>">
        </div>
        <div class="form-group">
            <label for="new persons">New persons:</label>
            <input type="text" class="form-control" name="persons" value="<?php echo $persons ?>">
        </div>

        <div class="form-group">
            <label for="new phone">New phone:</label>
            <input type="text" class="form-control" name="phone" value="<?php echo $phone ?>">
        </div>

        <div class="form-group">
            <label for="new price">New price:</label>
            <input type="text" class="form-control" name="price" value="<?php echo $price ?>">
        </div>

        
        <button type="submit" name="update" class="btn btn-primary">Update</button>
   
</body>
</html>