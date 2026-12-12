        <!-- service -->
<?php
include "connection.php";

$sql = "SELECT COUNT(*) as serviceCount FROM service";
$result = mysqli_query($conn, $sql);

if ($result->num_rows > 0) {
    $row = mysqli_fetch_assoc($result);
    $serviceCount = $row['serviceCount'];
    

   }   else {
    
    $serviceCount = "Error";
}
?>

      <!-- hotel -->
<?php
include "connection.php";

$sql = "SELECT COUNT(*) as hotelCount FROM hotel";
$result = mysqli_query($conn, $sql);

if ($result->num_rows > 0) {
    $row = mysqli_fetch_assoc($result);
    $hotelCount = $row['hotelCount'];
    

   }   else {
    
    $hotelCount = "Error";
}
?>

 <!-- package -->

<?php
include "connection.php";

$sql = "SELECT COUNT(*) as packageCount FROM package";
$result = mysqli_query($conn, $sql);

if ($result->num_rows > 0) {
    $row = mysqli_fetch_assoc($result);
    $packageCount = $row['packageCount'];
    

   }   else {
    
    $packageCount = "Error";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <title>Admin Panel</title>
</head>

<body>
   
        <div class="brand-name">
            <h1 class="headingl">Tour<span>er.</span></h1>
        </div>       
    
    <div class="container">
        <div class="header">
            <div class="nav">
                <div class="search">
                    <input type="text" placeholder="Search..">
                    <button type="submit"><img src="search.png" alt=""></button>
                </div>
                <div class="user">
                    <a href="#" class="btn">Add New</a>
                    <img src="notifications.png" alt="">
                    <div class="img-case">
                        <img src="user.png" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="cards">
                <div class="card">
                    <div class="box">
                    <h1><?php echo $serviceCount; ?></h1>
                        <h3>Services</h3>
                    </div>
                    <div class="icon-case">
                        <img src="ser.png" alt="">
                    </div>
                    <div class="cbtn">  <button><a href = "viewservice.php"> view</button></div>
                </div>
                <div class="card">
                    <div class="box">
                    <h1><?php echo $packageCount; ?></h1>
                        <h3>Package</h3>                        
                    </div>
                    <div class="icon-case">
                        <img src="pa1.png" alt="">
                    </div>
                    <div class="cbtn"><button><a href = "viewpackage.php">view</button></div>
                </div>
                <div class="card">
                    <div class="box">
                    <h1><?php echo $hotelCount; ?></h1>
                        <h3>Hotel</h3>
                    </div>
                    <div class="icon-case">
                        <img src="hotel.png" alt="">
                    </div>
                    <div class="cbtn"><button><a href = "viewhotel.php">view</button></div>
                </div>
                
            </div>
            
        </div>
    </div>
</body>

</html>