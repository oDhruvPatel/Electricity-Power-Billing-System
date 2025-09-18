<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link rel="stylesheet" href="../css/style1.css" />
<style type="text/css">
<!--
.style2 {color: #FFFFFF}
.style9 {font-size: 16px}
.style10 {
	padding: 10px;
	border: none;
	background-color: #4CAF50;
	color: white;
	font-size: 24px;
}
a {
	font-size: 10px;
}
.style11 {
	font-size: 36px;
	font-family: "Times New Roman", Times, serif;
}
-->
</style>
<head>
<link href="https://fonts.googleapis.com/css2?family=Teko&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&display=swap" rel="stylesheet">

</head>

<body>
<div class="navbar">
<ul class="style9">
  <span class="style7"><span class="style11"><a href="../Admin/apannel.php">HOME</a>
  <a href="#">ACCOUNT</a>
  
  
  <a href="../customer/customer reg.php">CUSTOMER REGIATRATION</a>
  
  <div class="dropdown">
  <button class="style10">EMPLOYEE REGISTRATION</button>
  <div class="dropdown-content">
	<a href="clogin.php">Manager</a>
	<a href="clogin.php">Meter Reading</a>
	<a href="clogin.php">Worker</a>
	<a href="clogin.php">PayCounter</a>
	</div>
	
	<a href="../homepage.php">LOG OUT</a>
</ul>

<div class="cbox">


<center><font color="#FFFFFF"> <h1>CUSTOMER REGISTRATION </h1></font> </center>


<form method="post" action="">

<table   align="center"  cellpadding="8px" cellspacing="8px" bgcolor="#33FFCC">
<tr>
<td>Customer ID</td>
<td><input type="text" name="customer id" placeholder="Auto" /></td>
</tr>
</td>

<tr>
<td>Registration Date</td>
<td><input type="text" name="reg_date" placeholder="dd-mm-yyyy" /></td>
</tr>

<tr>
<td>Connection Type</td>
<td><select name="txt_desig" class="textbox">
							<option>Connection Type</option>
							<option value="LT Connection">LT Connection</option>
							<option value="LT Temporary Connection">LT Temporary Connection</option>
							<option value="HL Connection">HL Connection</option>
						</select></td>
						</tr>
						
						
						
<tr>
<td>Name</td>
<td><input type="text" name="First name" placeholder="first Name" /><td>

<td><input type="text" name="middel name" placeholder="Middel Name" /><td>

<td><input type="text" name="Last name" placeholder="Last Name" /><td>
</tr>


<tr> 
<td>Gender</td> 
<td> 
<input type="radio" name="button"> Male 
<input type="radio" name="button"> Female 
</td> 
 


<td>DOB</td>
<td><input type="text" name="dob" placeholder="dd-mm-yyyy" /></td>
</tr>
</form>

<tr>
<td>District</td>
<td><input type="text" name="dis" placeholder="District"  /></td>

<td>Taluka</td>
<td><input type="text" name="taluka" placeholder="Taluka"  /></td>

<td>Village</td>
<td><input type="text" name="village" placeholder="Village"  /></td>

<td><input type="text" name="society" placeholder="Society"  /></td>

</tr>

<tr>
<td>Apartment Name</td>
<td><input type="text" name="apartmeent_name" placeholder="if not then fill row house"  /></td>


<td>Floor no</td>
<td><input type="text" name="floor_no" placeholder="Floor Name" </td>

<td>Flat no</td>
<td><input type="text" name="flat_no" placeholder="Flate no"</td>
</tr>
<tr>
<td><center>OR</center></td>
</tr>
<tr>
<td>Row house</td>
<td><input type="text" name="Rowhouse_no" placeholder="Row House No." />
</tr>
<tr>
<td>Pin Code</td>
<td><input type="text" name="pincode" placeholder="pincode" /></td>
</tr>

<tr>
<td>Mobile No</td>
<td><input type="text" name="Mobile_no" placeholder="mobile no"  /></td>

<td>Email</td>
<td><input type="text" name="Email" placeholder="abc123@gmail.com"  /></td>


<td>Monthly Income</td>
<td><input type="text" name="M>Monthly_Income" placeholder="Income"  /></td>
</tr>
<td>Username</td>
<td><input type="text" name="username" placeholder="username" /></td>
<td>password</td>
<td><input type="text" name="psswordd"  placeholder="password" /></td>
</tr>


<tr> 
<td></td>
<td></td>
<td align="center"><input type="reset" value="RESET" name="button"></td> 
<td align="center"><input type="submit" value="SUBMIT" name="button"></td> 
<tr> 
</form>
</div>
</body>
</html>




