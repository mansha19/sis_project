<!DOCTYPE html>
<html>

<head>
    <title>About Us Section</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" type="text/css" href="about.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>
#more {display: none;}
</style>

</head>

<body>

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
      
      <li class="nav-item">
        <a class="nav-link" href="About.php">About</a>
        <li class="nav-item">
        <a class="nav-link" href="contact.php">Contact</a>
    
        <li class="nav-item">
        <a class="nav-link" href="register.php">Registration </a>
    
        <li class="nav-item">
        <a class="nav-link" href="login.php">Login</a>
        <li class="nav-item">
        <a class="nav-link" href="cards.php">Branches </a>
        <li class="nav-item">
        <a class="nav-link" href="Admin.php">Admin</a>
    
    
     
    </ul>
   
  </div>
</nav>






    <!-- about -->
    <div class="section"style="background-color: #e0e9f2">
        <div class="container">
            <div class="content-section">
                <div class="title">
                    <h1>About us</h1><br>
                </div>
                <div class="content">
             <h2>SIS -> Student Information System</h2>
             

                    
<p>Student Information System is secure website and essential resource that each student will frequently visit 
    and use throughout their academic career<span id="dots">...</span><span id="more"><br>The major benefit of Student information System is to store the student information at one place(like SERVER) 
        and it can be accessed via online interaction.
     It’ll also facilitate keeping all the records of students, such as their id, name, mailing address, 
       phone number, DOB etc. So all the information about student will be available in a few seconds.
        The SIS web portal is to replace the old and tradititon file(Paper Work) storing process. Instead of tedious paper work,
        student will be able to submit required information and the department will be able to evaluate the submissions.</span></p>
<button onclick="myFunction()" id="myBtn">Read more</button>

<script>
function myFunction() {
  var dots = document.getElementById("dots");
  var moreText = document.getElementById("more");
  var btnText = document.getElementById("myBtn");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}
</script>
</div>

                
             
            </div>
            <div class="image-section">
                <img src="asset/logo.jpg">
            </div>
        </div>
    </div>


</body>

</html>