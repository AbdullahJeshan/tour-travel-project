

  

  <?php
    include "connection.php";

    // search
    if (isset($_POST['search'])) {
        $searchId = $_POST['searchId'];
        $sql = "SELECT * FROM hotel WHERE id = $searchId";
        $result = mysqli_query($conn, $sql);

        if ($result->num_rows > 0) {
            $row = mysqli_fetch_assoc($result);
            $username = $row["username"];
            $hotelname =  $row["hotelname"];
            $rent =  $row["rent"];
            $persons =  $row["persons"];
            $days =  $row["days"];
            $foodinclusion =  $row["foodinclusion"];
        } else {
            echo "Record not found";
            exit;
        }
    }

    // delete
    $sql = "SELECT * FROM hotel";
    $result = mysqli_query($conn, $sql);

    if(isset($_POST['delete'])){
      $id = $_POST['id'];
      $sql = "Delete from hotel where id = $id ";

        mysqli_query($conn, $sql);
        header('location: viewhotel.php');
    }

    mysqli_close($conn);
?>


 
    



    
    
  

<!-- search -->

<!DOCTYPE html>
<html lang="en">
<head>
    <title>hotel</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    
    <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>

    
    <form method="post" action="">
        <div class="form-group">
            <h2><label for="searchId">Search hotel Details:</label></h2>
            <input type="text" class="form-control" name="searchId">
        </div>
        <button type="submit" name="search" class="btn btn-primary">Search</button>
    </form>

    <?php if (isset($row)) : ?>
        
      <div class="card">
        <div class="card-body">
            <h5 class="card-title"> hotel booking information</h5>
            <div class="form-group">
                <label for="name">username:</label>
                <input type="text" class="form-control" value="<?php echo $username ?>" readonly>
            </div>
            <div class="form-group">
                <label for=" hotelname">hotelname:</label>
                <input type="text" class="form-control" value="<?php echo $hotelname ?>" readonly>
            </div>
            <div class="form-group">
                <label for="rent">rent:</label>
                <input type="text" class="form-control" value="<?php echo $rent ?>" readonly>
            </div>

            <div class="form-group">
                <label for="persons"> persons:</label>
                <input type="text" class="form-control" value="<?php echo $persons ?>" readonly>
            </div>

            <div class="form-group">
                <label for="days"> days:</label>
                <input type="text" class="form-control" value="<?php echo $days ?>" readonly>
            </div>

            <div class="form-group">
                <label for="food inclusion"> food inclusion:</label>
                <input type="text" class="form-control" value="<?php echo $foodinclusion ?>" readonly>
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


  <h1><strong> hotel booking   lists </strong></h1><br>

  
  <table class="table table-success table-striped">
  
    <thead>
      <tr>
        
        <th> ID </th>
        <th> NAME </th>
        <th> HOTEL NAME </th>
        <th> RENT </th>
        <th> PERSONS </th>
        <th> DAYS </th>
        <th> FOOD INCLUSION </th>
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
            <td><?php echo $row['hotelname']; ?> </td>
            <td><?php echo $row['rent']; ?> </td>
            <td><?php echo $row['persons']; ?> </td>
            <td><?php echo $row['days']; ?> </td>
            <td><?php echo $row['foodinclusion']; ?> </td>
           <!-- <td> <button class = "btn btn-warning"> <a href = "B2.php? id=
           <?php echo $row['id']; ?>"  > Delete </a> </button>  </td> -->
           
<td>
           <form action="edithotel.php" method="post">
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
            
            echo "<td> No registered hotel available </td>" ;
          
          
          
            }
            ?>


           
            
         

    </tbody>
  </table>
</div>

</body>
</html>





