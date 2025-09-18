<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link rel="stylesheet" href="css/style1.css" />
<style type="text/css">
<!--
.style2 {color: #FFFFFF}
.style9 {font-size: 16px}
a {
	font-size: 10px;
}
.style10 {color: #000000}
-->
</style>
<head>
<link href="https://fonts.googleapis.com/css2?family=Teko&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&display=swap" rel="stylesheet">

</head>

<body>

<div class="navbar">
<ul class="style9">
<a href="homepage.php">HOME</a>

</ul>
</div>
<div class="cbox">
<h1><font color="#FFFFFF"><center>_________________________________</center></font></h1>
<center><font color="#FFFFFF"> <h1>CUSTOMER REGISTRATION </h1></font> </center>



<form action="Admin/alogin.php" method="post" class="style10">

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
<input type="radio" name="button"> Female</td> 
 


<td>DOB</td>
<td><input type="text" name="dob" placeholder="dd-mm-yyyy" /></td>
</tr>
</form>

<tr>
<td class="style10">District</td>
<td class="style10"><input type="text" name="dis" placeholder="District"  /></td>

<td class="style10">Taluka</td>
<td class="style10"><input type="text" name="taluka" placeholder="Taluka"  /></td>

<td class="style10">Village</td>
<td class="style10"><input type="text" name="village" placeholder="Village"  /></td>

<td class="style10"><input type="text" name="society" placeholder="Society"  /></td>
</tr>

<tr>
<td class="style10">Apartment Name</td>
<td class="style10"><input type="text" name="apartmeent_name" placeholder="if not then fill row house"  /></td>


<td class="style10">Floor no</td>
<td class="style10"><input type="text" name="floor_no" placeholder="Floor Name" </td>

<td class="style10">Flat no</td>
<td class="style10"><input type="text" name="flat_no" placeholder="Flate no"</td>
</tr>
<tr>
<td class="style10"><center>OR</center></td>
</tr>
<tr>
<td class="style10">Row house</td>
<td class="style10"><input type="text" name="Rowhouse_no" placeholder="Row House No." /></tr>
<tr>
<td class="style10">Pin Code</td>
<td class="style10"><input type="text" name="pincode" placeholder="pincode" /></td>
</tr>

<tr>
<td class="style10">Mobile No</td>
<td class="style10"><input type="text" name="Mobile_no" placeholder="mobile no"  /></td>

<td class="style10">Email</td>
<td class="style10"><input type="text" name="Email" placeholder="abc123@gmail.com"  /></td>


<td class="style10">Monthly Income</td>
<td class="style10"><input type="text" name="M>Monthly_Income" placeholder="Income"  /></td>
</tr>
<td class="style10">Username</td>
<td class="style10"><input type="text" name="username" placeholder="username" /></td>
<td class="style10">password</td>
<td class="style10"><input type="text" name="password"  placeholder="password" /></td>
<span class="style10">
</tr>
</span>
<tr>
<td><h2>_</h2></td>
</tr>
<tr> 
<td class="style2"></td>
<td class="style2"></td>
<td align="center" class="style2"><input type="reset" value="RESET" name="button"></td> 
<td align="center" class="style2"><input type="submit" value="SUBMIT" name="button"></td> 
<tr> 
</form>
</div>
</body>
</html>




