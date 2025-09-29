<html>
    <head>
    <meta name="viewport" content="width=devide-width, intitial-scale1.0">

        <title>fetch  data by Spn</title>
        <link rel="stylesheet" href="style_admin1.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <style>
th,td{
  color:white;
  text-align: center;
  padding: 16px;
  
}
table.center {
  margin-left: auto; 
  margin-right: auto;
}
table {
  border-collapse: collapse;
  width: 100%;
  border: 1px solid white;
}      
</style>
      </head>
    <body>
        <!-- navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">Student information system</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item active">
        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="About.php">About</a>
        
        <li class="nav-item">
        <a class="nav-link" href="cards.php">Branches </a>
         
        

        <li class="nav-item">
        <a class="nav-link" href="contact.php">contact</a>
    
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
    
    
                   

        <div class="table-reponsive">
                            <div class="row-md-12">
                            
 <table class="center">
   
                        <?php
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "college_project";
                        
                        // Create connection
                        $conn = mysqli_connect("localhost","root","","college_project");
                        if($conn===false){
                            die("connection error");
                        }
                            if($_SERVER["REQUEST_METHOD"]=="POST")   {
                            //     $spn = $_POST["spn"];
                               
        
            $email = $_POST["email"];
            $Password=$_POST["Password"];

           $sql="SELECT * FROM form WHERE  email= '$email' AND password = '$Password' ";

           $query_run=mysqli_query($conn,$sql);
          
                            }
                                                 

?>
<?php
                         if(mysqli_num_rows($query_run)>0){
                         
                             while($row = mysqli_fetch_array($query_run))
                             {


                          ?>
                                  
                           <table bgcolor="rgb(22,9,128)" padding="50"cellpadding="45" height="200" width="50%">
                            
                           <tbody>
                             <tr>
                                <th scope="col">Profile</th>
                            <th><img src=" asset/<?php  echo $row['files']; ?>" height="100px" width="100px"></th>
                             </tr>
                             <tr>
                             <td scope="col">Name</td>
                             <td><?php  echo $row['name']; ?></td>
                             </tr><tr>
                             <td scope="col">Father's Name</td>
                            <td><?php  echo $row['FatherName']; ?></td>
                            <tr>
                             <td scope="col">email</td>
                            <td><?php  echo $row['email']; ?></td>
                             </tr>
                            <tr>
                             <td scope="col">Phone number</td>
                            <td><?php  echo $row['number']; ?></td>
                            <tr>
                             <td scope="col">Parent Number</td>

                            <td><?php  echo $row['Pnumber']; ?></td>
                            <tr>
                             <td scope="col">Branch</td>

                            <td><?php  echo $row['Branch']; ?></td>
                            <tr>
                             <td scope="col">SPN</td>
                            <td><?php  echo $row['spn']; ?></td>
                            <tr>
                             <td scope="col">Year</td>
                            <td><?php  echo $row['year']; ?></td>
                            <tr>
                             <td scope="col">Status</td>
                            <td><?php  echo $row['status']; ?></td>
                            <tr>
                             <td scope="col">DOB</td>
                            <td><?php  echo $row['DOB']; ?></td>
                            <tr>
                             <td scope="col">Adhar Number</td>
                            <td><?php  echo $row['Adhar']; ?></td>
                            <tr>
                             <td scope="col">Address</td>

                            <td><?php  echo $row['address']; ?></td>
                            <tr>
                             <td scope="col">State</td>
                            <td><?php  echo $row['State']; ?></td>
                            <tr>
                             <td scope="col">City</td>
                            <td><?php  echo $row['city']; ?></td>
                            <tr>
                             <td scope="col">Pin-code</td>
                            <td><?php  echo $row['Pincode']; ?></td>
                            <tr>
                             <td scope="col">Gender</td>                        
                           
                            <td><?php  echo $row['gender']; ?></td>
                             </tr>
                             <tr>
                             <td scope="col">Category</td>                        
                            <td><?php  echo $row['Category']; ?></td>
                             </tr>
                             <tr>
                             <td scope="col">Diploma_Certificate</td>                        
                            <td><?php  echo $row['Diploma_Certificate']; ?></td>
                             </tr>
                             <tr>
                             <td scope="col">Family_Economical_Status</td>                        
                            <td><?php  echo $row['Family_Economical_Status']; ?></td>
                             </tr>
                             <tr>
                             <td scope="col">Family_Annual_Income</td>                        
                            <td><?php  echo $row['Family_Annual_Income']; ?></td>
                             </tr>
                            <tr>
                             <td scope="col">Blood-group</td>
                            <td><?php  echo $row['BloodGroup']; ?></td>       
                            </tr>
                            <?php
                             }
                             ?>
                      
                            </tbody>
                        </table>
                        <?php
                         }
                         ?>  
                        </div>
                            </div>
    </body>
    </html>
    

