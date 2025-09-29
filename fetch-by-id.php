<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>data</title>
        
    </head>
    <body>
        <?php  $_SESSION["Admin_Name"] ?>
    
    </body>
</html>
<html>
    <head>
    <meta name="viewport" content="width=devide-width, intitial-scale1.0">

        <title>fetch  data by Spn</title>
        <link rel="stylesheet" href="style_admin1.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    </head>
    <body>
        <!-- navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.html">Student Information System</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="About.php">About</a>
        <li class="nav-item">
        <a class="nav-link" href="contact.php">Contact</a>
    
        <li class="nav-item">
        <a class="nav-link" href="register.php">Registration </a>
    
        <li class="nav-item">
        <a class="nav-link" href="login.php">Login</a>
    
        <li class="nav-item">
        <a class="nav-link" href="cards.php">Branches</a>
        <li class="nav-item">
        <a class="nav-link" href="Admin.php">Admin</a>

    
     
    </ul>
   
  </div>
</nav>




        <!--table  -->
    
    <div class="container">
        <div class="colomn" style="width=1200px; margin:30px">
            <div class="row-md-12">
                <div class="card">
                    <div class="card-header">
                        <center><div class="card-title">Enter SPN No. to get details of student</div></center>
                    </div>
                    <form action="row.php" target="_blank" method="post">
                               
                               
                    <div class="form-group">

                                   <center> <input type="text" id="input-box" style="padding=30px;margin:20px; padding: 10px" name ="get_spn" class="form_control" placeholder="Enter SPN no." required></center>
                                </div>
                               <center> <button type="submit" name="search_by_spn" class="btn btn-primary" style="margin:10px 20px 30px 20px">Search data</button><br></center>
                    <!-- when we far table to search button then uncomment this code  -->
                               <!-- </form><br>
                               <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                               
                            </div> -->
                        </div>
                        <?php
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "college_project";
                        
                        // Create connection
                        $conn = mysqli_connect("localhost","root","","college_project");
                        if(isset($_POST['search_by_spn'])){
                        $spn=$_POST['get_spn'];
                        $query="SELECT * FROM form WHERE spn='$spn' ";
                        $query_run=mysqli_query($conn,$query);
                        }
                       
                                                 

?>

                       
                    -
                    </body>
                </div>
            </div>
        </div>
        </div>
    </div>
                            
    </body>
    </html>