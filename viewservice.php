


  

  <?php
    include "connection.php";

    // search
    if (isset($_POST['search'])) {
        $searchId = $_POST['searchId'];
        $sql = "SELECT * FROM service WHERE id = $searchId";
        $result = mysqli_query($conn, $sql);

        if ($result->num_rows > 0) {
            $row = mysqli_fetch_assoc($result);
            $countryname = $row["countryname"];
            $destination =  $row["destination"];
            $duration =  $row["duration"];
            $date =  $row["date"];

        } else {
            echo "Record not found";
            exit;
        }
    }

    // delete
    $sql = "SELECT * FROM service";
    $result = mysqli_query($conn, $sql);

    if(isset($_POST['delete'])){
      $id = $_POST['id'];
      $sql = "Delete from service where id = $id ";

        mysqli_query($conn, $sql);
        header('location: viewservice.php');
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
            <h2><label for="searchId">Search service Details:</label></h2>
            <input type="text" class="form-control" name="searchId">
        </div>
        <button type="submit" name="search" class="btn btn-primary">Search</button>
    </form>

    <?php if (isset($row)) : ?>
        
      <div class="card">
        <div class="card-body">
            <h5 class="card-title"> service booking information</h5>
            <div class="form-group">
                <label for="country name">country name:</label>
                <input type="text" class="form-control" value="<?php echo $countryname ?>" readonly>
            </div>
            <div class="form-group">
                <label for=" destination"> destination:</label>
                <input type="text" class="form-control" value="<?php echo $destination ?>" readonly>
            </div>
            <div class="form-group">
                <label for="duration">duration:</label>
                <input type="text" class="form-control" value="<?php echo $duration ?>" readonly>
            </div>

            <div class="form-group">
                <label for="date"> date:</label>
                <input type="text" class="form-control" value="<?php echo $date ?>" readonly>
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


  <h1><strong> service booking   lists </strong></h1><br>

  
  <table class="table table-success table-striped">
  
    <thead>
      <tr>
        
        <th> ID </th>
        <th> COUNTRY NAME </th>
        <th> DESTINATION </th>
        <th> DURATION </th>
        <th> DATE </th>
        
    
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
            <td><?php echo $row['countryname']; ?> </td>
            <td><?php echo $row['destination']; ?> </td>
            <td><?php echo $row['duration']; ?> </td>
            <td><?php echo $row['date']; ?> </td>
            
           
           <!-- <td> <button class = "btn btn-warning"> <a href = "B2.php? id=
           <?php echo $row['id']; ?>"  > Delete </a> </button>  </td> -->
           
<td>
           <form action="editservice.php" method="post">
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
            
            echo "<td> No registered service available </td>" ;
          
          
          
            }
            ?>


           
            
         

    </tbody>
  </table>
</div>

</body>
</html>





