


  

  <?php
    include "connection.php";

    // search
    if (isset($_POST['search'])) {
        $searchId = $_POST['searchId'];
        $sql = "SELECT * FROM package WHERE id = $searchId";
        $result = mysqli_query($conn, $sql);

        if ($result->num_rows > 0) {
            $row = mysqli_fetch_assoc($result);
            $username = $row["username"];
            $packageselect =  $row["packageselect"];
            $persons =  $row["persons"];
            $phone =  $row["phone"];
            $price =  $row["price"];
        } else {
            echo "Record not found";
            exit;
        }
    }

    // delete
    $sql = "SELECT * FROM package";
    $result = mysqli_query($conn, $sql);

    if(isset($_POST['delete'])){
      $id = $_POST['id'];
      $sql = "Delete from package where id = $id ";

        mysqli_query($conn, $sql);
        header('location: viewpackage.php');
    }

    mysqli_close($conn);
?>


 
    



    
    
  

<!-- search -->

<!DOCTYPE html>
<html lang="en">
<head>
    <title>package</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    
    <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>

    
    <form method="post" action="">
        <div class="form-group">
            <h2><label for="searchId">Search package Details:</label></h2>
            <input type="text" class="form-control" name="searchId">
        </div>
        <button type="submit" name="search" class="btn btn-primary">Search</button>
    </form>

    <?php if (isset($row)) : ?>
        
      <div class="card">
        <div class="card-body">
            <h5 class="card-title"> package booking information</h5>
            <div class="form-group">
                <label for="name">username:</label>
                <input type="text" class="form-control" value="<?php echo $username ?>" readonly>
            </div>
            <div class="form-group">
                <label for=" packageselect"> package select:</label>
                <input type="text" class="form-control" value="<?php echo $packageselect ?>" readonly>
            </div>
            <div class="form-group">
                <label for="persons">persons:</label>
                <input type="text" class="form-control" value="<?php echo $persons ?>" readonly>
            </div>

            <div class="form-group">
                <label for="phone"> phone:</label>
                <input type="text" class="form-control" value="<?php echo $phone ?>" readonly>
            </div>

            <div class="form-group">
                <label for="price"> price:</label>
                <input type="text" class="form-control" value="<?php echo $price ?>" readonly>
            </div>

           
        </div>
    </div>
    <?php endif; ?>

    
    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        
    </form>
    
</div>

</body>
</html>



   <!-- view -->
<!DOCTYPE html>
<html lang="en">
<head>
  
  <!-- <link rel = "stylesheet" href="viewMember.css"> -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->
  <link rel = "stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
    
<div class="container">



<!-- <button> <a href = "gym.php"  class="btn btn-primary">  Back </a></button> -->


  <h1><strong> package booking   lists </strong></h1><br>

  
  <table class="table table-success table-striped">
  
    <thead>
      <tr>
        
        <th> ID </th>
        <th> NAME </th>
        <th> PACKAGE SELECT </th>
        <th> PERSONS </th>
        <th> PHONE </th>
        <th> PRICE </th>
    
        <th> OPERATION</th>
      </tr>
    </thead>
    <tbody>
      <tr>
          
      <?php
          if (mysqli_num_rows($result) > 0){ 
           while($row = mysqli_fetch_assoc($result))
           {
        
?>
            <td><?php echo $row['id']; ?> </td>
            <td><?php echo $row['username']; ?> </td>
            <td><?php echo $row['packageselect']; ?> </td>
            <td><?php echo $row['persons']; ?> </td>
            <td><?php echo $row['phone']; ?> </td>
            <td><?php echo $row['price']; ?> </td>
           
           <!-- <td> <button class = "btn btn-warning"> <a href = "B2.php? id=
           <?php echo $row['id']; ?>"  > Delete </a> </button>  </td> -->
           
<td>
           <form action="editpackage.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                           <input type="submit" class="btn btn-secondary" value="Edit">
                        </form>
           
           <form action = "" method = "post">
           <input type = "hidden" name = "id" value= "<?php echo $row['id'] ?>" >
           <input type = "submit" name = "delete" class = "btn btn-primary" value = "Delete" >

           </form>
           
           </td>

 
          
  
        
      </tr>
      <?php
           }}
          else {
            
            echo "<td> No registered package available </td>" ;
          
          
          
            }
            ?>


           
            
         

    </tbody>
  </table>
</div>

</body>
</html>





