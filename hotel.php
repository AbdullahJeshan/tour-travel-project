


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HOTEL FORM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="service.css">

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </head>
  <body>
    <div class="container">
    <form action="" method ="post" >
        <div class="title"> Hotel form</div>
        <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>
       
            <div class="user-details">
                <div class="input-box">
                    <span class="detail">Username</span>
                    <input type="text" name ="username" placeholder="Enter name" required>                    
                </div>
                <div class="input-box">
                    <span class="detail">Hotel name</span>
                    <input type="text" name="hotelname" placeholder="Enter hotel name" required>                    
                </div>

                <div class="input-box">
                    <span class="detail">Rent</span>
                    <input type="text" name ="rent" placeholder="Enter rent" required>                    
                </div>

                <div class="input-box">
                    <span class="detail"> Persons</span>
                    <input type="text" name="persons" placeholder="Enter persons" required>                    
                </div>

                

                <div class="input-box">
                    <span class="detail">Days</span>
                    <input type="text" name ="days" placeholder="Enter days" required>                    
                </div>

                <div class="input-box">
                    <span class="detail">Food Inclusion</span>
                    <input type="text" name ="foodinclusion" placeholder="Enter food inclusion" required>                    
                </div>

                
            </div>
           
            <div class="button">
              <!-- <input type="submit" name="register " value= "Register" >  -->
              <input type="submit" name = "hotelregister"  value="Save">
              
            </div>
             <!-- <input type="submit" name = "register" value ="Register" > -->


        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
  

<?php
        include "connection.php";

        if(isset($_POST["hotelregister"])){
            // if($_SERVER['request_method'] == 'post'){
                
            
            // $Fullname = $_POST["fullName"];
            $username = $_POST["username"];
            $hotelname =  $_POST["hotelname"];
            $rent =  $_POST["rent"];
            $persons =  $_POST["persons"];
            $days =  $_POST["days"];
            $foodinclusion =  $_POST["foodinclusion"];

           
            
        $sql = "INSERT INTO hotel (username, hotelname, rent, persons, days, foodinclusion ) VALUES ('$username', '$hotelname', '$rent', '$persons', '$days', '$foodinclusion')";
        if(mysqli_query($conn, $sql)){
           ?>
           <script type = "text/javascript">
        alert("hotel registered successfully");
        </script>
          <?php  
        }

        else{

            ?>
            <script type = "text/javascript">
              window.location= "index.html";
            
        </script>
        <?php
        }

            }
            ?>
       
    
   



</body>
</html>
