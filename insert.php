<html>
    <head>
    <meta name="viewport" content="width=devide-width, intitial-scale1.0">

        <title>form submitted</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="about.css">
        <link rel="stylesheet" href="contact.css">
        <link rel="stylesheet" href="footer.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    
      </head>
    <body>
        <!-- <h1>h1 =<?php echo $_SESSION['AdminLoginId']?></h1> -->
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

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "college_project";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}


// sql to create table
// $sql = "CREATE TABLE register(
// id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
// name VARCHAR(30) NOT NULL,
// email VARCHAR(50) NOT NULL,
// address VARCHAR(50),
// reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
// )";

if(isset($_POST['submit'])) {
  
	$name = $_POST['name'];
	$FatherName=$_POST['FatherName'];
	$email = $_POST['email'];
	$Password = $_POST['Password'];
	$number = $_POST['number'];
	$Pnumber = $_POST['Pnumber'];

	$Branch=$_POST['Branch'];
	$spn=   $_POST['spn'];
	$year=   $_POST['year'];
	$status= $_POST['status'];
	$dob=$_POST['DOB'];
	$Adhar = $_POST['Adhar'];
    $address = $_POST['address'];
	$State = $_POST['State'];
	$City = $_POST['city'];
	$Pincode = $_POST['Pincode'];

	$gender=$_POST['gender'];
	$Category=$_POST['Category'];
	$Diploma_Certificate=$_POST['Diploma_Certificate'];
	$Family_Economical_Status=$_POST['Family_Economical_Status'];
	$Family_Annual_Income=$_POST['Family_Annual_Income'];

	$BloodGroup=$_POST['BloodGroup'];
	$files=$_FILES['file'];
	$filename=$files['name'];
	$fileerror=$files['error'];
	$filetmp=$files['tmp_name'];

	$fileext=explode('.',$filename);
	$filecheck=strtolower(end($fileext));
	$fileextstored=array('png', 'jpg', 'jpeg');
	if(in_array($filecheck,$fileextstored)){
		$destination='asset/'.$filename;
		move_uploaded_file($filetmp,$destination);
	}

	

	$sql ="INSERT INTO form( name, FatherName, email, Password, number, Pnumber, Branch ,spn,year, status, DOB ,Adhar, address, State, city,Pincode,gender, Category,Diploma_Certificate,Family_Economical_Status,Family_Annual_Income,BloodGroup,files) VALUES ('".$name."','".$FatherName."','".$email."','".$Password."','".$number."', '".$Pnumber."','".$Branch."','".$spn."','".$year."','".$status."','".$dob."','".$Adhar."','".$address."','".$State."','".$City."','".$Pincode."','".$gender."','".$Category."','".$Diploma_Certificate."','".$Family_Economical_Status."','".$Family_Annual_Income."','".$BloodGroup."','".$filename."')";
	if (mysqli_query($conn, $sql)) {
	echo "Form Data Submited Succesfull";
	} else {
	  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
	}
}
	mysqli_close($conn);
?>
</body>
</html>