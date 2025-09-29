<html>
    <head>
    <meta name="viewport" content="width=devide-width, intitial-scale1.0">

        <title>fetch  data by Spn</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="about.css">
        <link rel="stylesheet" href="contact.css">
        <link rel="stylesheet" href="footer.css">
        <link rel="stylesheet" href="style2.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      </head>
    <body>
        <!-- <h1>h1 =<?php echo $_SESSION['AdminLoginId']?></h1> -->

  <!-- Brand/logo
  <a class="navbar-brand" href="#">
    <img src="bird.jpg" alt="logo" style="width:40px;">
  </a>
  
-->

        <!-- navbar -->
        <div class="topnav">
  <img src="asset/sis_logo.png" height="28px" width="80px"alt="CoolBrand">
  <a face="Arial">Contact: +91-744-2365538</a>
  <div class="topnav-right">
  <a href="https://m.facebook.com/gpckota/"><i class="fab fa-facebook-f"></i></a>
					<a href="https://hte.rajasthan.gov.in/college/gpckota/contact-directory"><i class="fab fa-twitter"></i></a>
					<a href="https://instagram.com/gpckota?igshid=YmMyMTA2M2Y="><i class="fab fa-instagram"></i></a>


</div>
</div>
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
<!-- home -->
<section class="home">
    <img src="asset/indexPage.jpg" alt=" " style="width:100%;">
</section>

 <!-- about -->
 <style>
#more {display: none;}
</style>
 <div class="section"style="background-color:sky-blue"; >
        <div class="container">
            <div class="content-section">
                <div class="title">
                    <h1>About us</h1><br>
                </div>
                <div class="content">
             <h2>SIS -> Student Information System</h2>
                    

                    
<p>Student information system is secure website and essential resource that each student will frequently visit 
    and use throughout their academic career<span id="dots">...</span><span id="more"><br>The major benefit of Student information System is to store the student information at one place(like SERVER) 
        and it can be accessed via online interaction.
     It’ll also facilitate keeping all the records of students, such as their id, name, mailing address, 
       phone number, DOB etc. So all the information about an student will be available in a few seconds.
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
            <div class="image-section" style="width:300px;">
                <img src="asset/logo.jpg">
            </div>
        </div>
    </div>

            <!-- cards -->
     
<div class="container">
  <div class="row gy-3">
    <div class="col-sm-6 col-md-4 col-lg-3">
              <div class="card shadow" >
            <img class="card-img-top" src="asset/computer.jpg" alt="Computer image">
            <div class="card-body">
              <h5 class="card-title">Computer Science</h5>
              <a href="Csbranch.php" class="btn btn-primary">Get More Details</a>
            </div>
          </div>
    </div>
    <div class="col-sm-6 col-md-4 col-lg-3">
              <div class="card" >
            <img class="card-img-top" src="asset/civil.webp" alt="Computer image">
            <div class="card-body">
              <h5 class="card-title">Civil</h5>
              <a href="Csbranch.php" class="btn btn-primary">Get More Details</a>
            </div>
          </div>
    </div>
    <div class="col-md-3">
              <div class="card" >
            <img class="card-img-top" src="asset/ee.jpg" alt="Computer image">
            <div class="card-body">
              <h5 class="card-title">Electrical</h5>
              <a href="Csbranch.php" class="btn btn-primary">Get More Details</a>
            </div>
          </div>
    </div>
    <div class="col-md-3">
              <div class="card" >
            <img class="card-img-top" src="asset/chemical.jpg" alt="Chemical image">
            <div class="card-body">
              <h5 class="card-title">Chemical</h5>
              <a href="Csbranch.php" class="btn btn-primary">Get More Details</a>
            </div>
          </div>
    </div>
    <div class="col-md-3">
              <div class="card" >
            <img class="card-img-top" src="asset/mech.jpeg" alt="Mechanical image">
            <div class="card-body">
              <h5 class="card-title">Mechanical</h5>
              <a href="Csbranch.php" class="btn btn-primary">Get More Details</a>
            </div>
          </div>
    </div>
    <div class="col-md-3">
              <div class="card" >
            <img class="card-img-top" src="asset/electronic.webp" alt=" Electronic image">
            <div class="card-body">
              <h5 class="card-title">Electronic</h5>
              <a href="Csbranch.php" class="btn btn-primary">Get More Details</a>
            </div>
          </div>
    </div>
    <div class="col-md-3">
              <div class="card" >
              
            <img class="card-img-top" src="asset/plastic.jpg" alt=" Plastic image">
            <div class="card-body">
              <h5 class="card-title">Plastic</h5>
              <a href="Csbranch.php" class="btn btn-primary">Get More Details</a>
            </div>
          </div>
    </div>
    <div class="col-md-3">
              <div class="card" >
            <img class="card-img-top" src="asset/instruments.jpg" alt="instruments image">
            <div class="card-body">
              <h5 class="card-title">instruments</h5>
              <a href="Csbranch.php" class="btn btn-primary">Get More Details</a>
            </div>
          </div>
    </div>
  </div>
</div>

<!-- facilities -->
<div class="carousel-item">
  <img src="..." alt="...">
  <div class="carousel-caption d-none d-md-block">
    <h5>...</h5>
    <p>...</p>
  </div>
</div>

            
            
            
      <!-- contact -->
     
     


<div class="main-box" style="display:flex; width:1200px" >
        <div class="maincontect resizablecontent rvfs-4" data-rvfs="4">
            <div class="allcont">
                <div style="width:60%; text-align: center; border: #d2d2d2;"></div>
                

             



                <div style="width:60%; text-align: center; border: #d2d2d2 2px solid; padding: 70px">
                    <h4>GOVERNMENT POLYTECHNIC COLLEGE KOTA RAJASTHAN</h4>
                    <p align="left">
                        <font style="font-size:16px" color="#00008B" face="Arial"><b>Principal<br>
                        Govt. Polytechnic College,<br>
                        DCM Road, 
                        Near Aerodrome Circle,<br>
                        KOTA- 324 007<br>
                        (Rajasthan) INDIA<br>
                        <br>
                        </b></font><strong><font color="#00008B" face="Arial">Phone/Fax: </font><font style="font-size:13px" color="#000000" face="Arial">&nbsp;&nbsp;</font><font color="#00008B" face="Arial">+91-744-2365538</font></strong><strong><font color="#00008B" face="Arial"><br>
                          Email: </font><font style="font-size:13px" color="#000000" face="Arial">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="style3">&nbsp;</span></font><span class="style3"><font color="#00008B" face="Arial"><a href="gpc.kota@rajasthan.gov.in" class="style1">gpc.kota@rajasthan.gov.in</a></font></span><font color="#00008B" face="Arial"><br>
                              <br>
                              Website: </font><font style="font-size:13px" color="#000000" face="Arial"><span class="style3">&nbsp;</span></font><span class="style3"><font color="#00008B" face="Arial"><a href="http://www.gpck.rajasthan.gov.in/" class="style1">http://www.gpck.rajasthan.gov.in</a><br>
                                </font></span><font color="#00008B" face="Arial"><br>
                    <p>
                        
                    </p>
                    <p>...</p>
                    <p>...</p>
                    <p>&nbsp;</p>
                </div>
            </div>
        </div>
    
    <div class="map">
      <h1>Map of GPCK</h1>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3611.1420722547264!2d75.85230411448369!3d25.1646802391955!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396f9af800ea5273%3A0x841f257b86f19d9e!2sGovernment%20Polytechnic%20College%20%2C%20Kota!5e0!3m2!1sen!2sin!4v1652186443055!5m2!1sen!2sin" width="500px" height="500px" style="filter:invert(100%);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    </div>

<!-- footer -->

    <section>
        <div class="footer">
            <h4>About Us</h4>
             <p>Government Polytechnic college,Kota
            </p>
       <div class="icons">
       <div class="social">
					<a href="https://m.facebook.com/gpckota/"><i class="fab fa-facebook-f"></i></a>
					<a href="https://hte.rajasthan.gov.in/college/gpckota/contact-directory"><i class="fab fa-twitter"></i></a>
					<a href="https://instagram.com/gpckota?igshid=YmMyMTA2M2Y="><i class="fab fa-instagram"></i></a>
				</div>
</div>
      <p>copyright@2022</p>
        
        </div>
    </section>

</body>
</html>
