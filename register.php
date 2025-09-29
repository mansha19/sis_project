<!DOCTYPE html>
<html lang="en">
  
<head>
    <title>form</title>
	<link rel="stylesheet" href="style1.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

</head>
  
<body>
	<!-- navbar -->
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
	<!-- registration form -->

    <center>
		<div class="form-main" style="background: url(asset/admin_background.png)">
        <h1 style="color:white;">Add New Student</h1>
		
		<div id="register-form" class="register-page">
  <div class="form-box">
        <form class="input-group-register" id="register" action="insert.php" method="post" enctype="multipart/form-data">


       
<div class="div2" style="display:flex; ">   
		<p style="margin:0px 10px 0px 10px;">
			<label for="name"  class="label"> Name:</label>
			<input type="text"  class="form_control" name="name" id="name" required>
		</p>
		
		

		<p  style="margin:0px 10px 0px 10px;">
			<label for="fathername"  class="label">Father name</label>
			<input type="text"   class="form_control" name="FatherName" id="Fathername" required>
		</p>
		</div>
		<div class="div2" style="display:flex;">
      
		<p  style="margin:0px 10px 0px 10px;">
			<label for="emailAddress"  class="label">Email Address:</label>
			<input type="email"  class="form_control" name="email" id="email" required>
		</p>
		
	
		<p  style="margin:0px 10px 0px 10px;">
			<label for="Password"  class="label">Password:</label>
			<input type="Password"  class="form_control" name="Password" id="Password" required>
		</p>
		</div>

		<div class="div2" style="display:flex;">
		
		<p  style="margin:0px 10px 0px 10px;">
			<label for="number"  class="label">Phone Number:</label>
			<input type="text" name="number" class="form_control" id="number" required>
		</p>
		
		<p  style="margin:0px 10px 0px 10px;">
			<label for="Pnumber"  class="label">Mobile No. of Parents</label>
			<input type="text" name="Pnumber" class="form_control" id="Pnumber" required>
		</p>
		</div>
		<div class="div2" style="display:flex;">

		

		<p  style="margin:0px 10px 0px 10px;">
			<label for="branch"  class="label">Branch</label>
			<input type="text" name="Branch" class="form_control" id="branch" required>
		</p>
		<p  style="margin:0px 10px 0px 10px;">
			<label for="spn" class="label">SPN Number</label>
			<input type="text"  class="form_control" name="spn" id="spn" required>
		</p>
		</div>
		<div class="div2" style="display:flex;">
		<p  style="margin:0px 10px 0px 10px;">
			<label for="year"  class="label"> Admission year (Academic Session)</label>
			<input type="text" name="year" class="form_control" id="year" required>
		</p>
		
		<p><b>
			<label for="">Current Job Status:</label>
				<select name="status" class="form_control">
					<optgroup label="SELECT--">
		            <OPTION value="Studying">Studying</OPTION>
					<OPTION value="Employed">Employed
					</OPTION>
					<OPTION value="Unemployed">Unemployed</OPTION>
</select>
</p>
		</div>
		<div class="div2" style="display:flex;">
		<p  style="margin:0px 10px 0px 10px;">
			<label for="dob"  class="label">Date of Birth</label>
			<input type="date"  class="form_control" name="DOB" required >
		</p>
		
		
		<p  style="margin:0px 10px 0px 10px;">
			<label for="Adhar"  class="label">Adhar Number</label>
			<input type="text"  class="form_control" name="Adhar" id="AdharNumber" required>
		</p>
		</div>
		<div class="div2" style="display:flex;">
		
		<p  style="margin:0px 10px 0px 10px;">
			<label for="Address"  class="label">Address For Correspondance:</label>
			<input type="text"  class="form_control" name="address" id="Address" required>
		</p>
		<p  style="margin:0px 10px 0px 10px;">
			<label for="State"  class="label">State</label>
			<input type="text"  class="form_control" name="State" required>
		</p>
		</div>
		<div class="div2" style="display:flex;">
		<p  style="margin:0px 15px 0px 10px;">
			<label for="city"  class="label">City</label>
			<input type="text"  class="form_control" name="city" required>
		</p>

		<p >
			<label for="pin code"  class="label">PinCode</label>
			<input type="text"  class="form_control" name="Pincode" required>
		</p>
		</div>
		
		<p>
			<label for="gender"  class="label">Gender</label>
			<div  style="display:flex;">
				<label for="male" class="form_control"><input type="radio" name="gender" value="male" id="gender" required>Male</label>
				<label for="female" class="form_control"><input type="radio" name="gender" value="female" id="gender" required>Female</label>
				<label for="other" class="form_control"><input type="radio" name="gender" value="other" id="gender" required>Other</label>
				
				
			</div>
			
		</p>
		<p>
			<label for="Category"  class="label">Category</label>
			<div style="display:flex;">
				<label for="GEN" class="form_control"><input type="radio" name="Category" value="GEN" id="Category" required>GEN</label>
				<label for="OBC" class="form_control"><input type="radio" name="Category" value="OBC" id="Category" required>OBC</label>
				<label for="ST" class="form_control"><input type="radio" name="Category" value="ST" id="Category" required>ST</label>
				<label for="SC" class="form_control"><input type="radio" name="Category" value="SC" id="Category" required>SC</label>

</div>			</p>
				
<p><b>
			<label for="">Original Diploma Certificate Received?(Y/N)</label>
				<select name="Diploma_Certificate" class="form_control">
					<OPTION value="">SELECT--</OPTION>
		            <OPTION value="yes">YES</OPTION>
					<OPTION value="no">NO</OPTION>
</select>
</p>
			<p><b>
			<label for="">Family Economical Status:</label>
				<select name="Family_Economical_Status" class="form_control">
					<OPTION value="">SELECT--</OPTION>
		            <OPTION value="high">High</OPTION>
					<OPTION value="middle">Middle</OPTION>
					<OPTION value="low">Low</OPTION>
</select>
</p>
<p>
			<label for="Family_Annual_Income"  class="label">Family Annual Income</label>
			<input type="text"  class="form_control" name="Family_Annual_Income" required>
		</p>


          <p>
			<label for="blood-group"  class="label">Blood Group</label>
			<input type="text"  class="form_control" name="BloodGroup" required>
		</p>
		

			<!-- images -->

			<p>
			<label for="file"  class="label">Profile pic</label>
			<input type="file" name="file" id="file" class="form-control" required>
    		</p>

			
			
		<p>
            <input type="submit"  class="submit-button" name="submit">
</p>
</div>
        </form>
	</div>

	</div>
   
</div>

</center>

</body>
  
</html>