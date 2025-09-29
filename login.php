<?php
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "college_project";
                        // session_start();
                        
                        // Create connection
                        $conn = mysqli_connect($servername,$username,$password,$dbname);
                      if($conn===false){
                            die("connection error");
                        }

        if($_SERVER["REQUEST_METHOD"]=="POST")   {
        //     $spn = $_POST["spn"];
            $email = $_POST["email"];
            $password=$_POST["Password"];

           $sql="SELECT * from form where  email= '".$email."' AND password = '".$Password."'";

           $result=mysqli_query($conn,$sql);
            $row=mysqli_fetch_array($result);

           if($row["login_type"]== "student")
           {    $_SESSION["email"]=$email;
               header("location:row1.php");
           }
           else {
            
            echo"incorrect";
           }
           
        }
        ?>

            
<!DOCTYPE html>
<html lang="eng">
    <head>
        <meta name="viewport" content="width=devide-width, intitial-scale1.0">
<title>Student log in panel</title>
<link rel="stylesheet" href="style_admin1.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    </head>
    <body>
       <!-- nav -->
       <!-- navbar -->
       <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">Student Information System</a>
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
       <!-- login form -->

        <div class="login-form">
            <h1>STUDENT LOGIN PANEL</h1>
            <form action="row1.php"  target="_blank" method="POST">
                <div>
                    
                
            <!-- <p>spn</p>
            <input type="text" name="spn" placeholder="spn" required>
                 -->
                <p>email</p>
                <input type="email" name="email" placeholder="email">
                <p>Password</p>
                <input type="Password" name="Password" placeholder="Password">
                <button type="submit">Login</button>


                
                
          <center>  <p   class="login-register-text">Don't have an account? <a href="register.php" >Register Here</a>.</p></center>

                    </div>
    </div>
                            
    </body>
    </html>