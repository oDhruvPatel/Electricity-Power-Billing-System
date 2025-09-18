<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link rel="stylesheet" href="../css/style1.css">
<style type="text/css">
<!--
.style2 {color: #FFFFFF}
.style9 {font-size: 16px}
a {
	font-size: 10px;
}
.style11 {font-size: 36px}
.style13 {font-size: 36px; font-family: "Times New Roman", Times, serif; }
.style14 {
	color: #FF0000;
	font-size: 16px;
}
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: none;
}
a:active {
	text-decoration: none;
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
  <span class="style7"><span class="style13"><a href="../homepage.php">HOME</a>
  <a href="alogin.php" class="style11">LOGIN</a>
  <a href="../inqiry.php">INQIRY</a>
  <a href="../../Users/Dhruv/Desktop/www.pages/index.html">ABOUT US</a>
  <a href="../contactus.php">CONTACT US</a></span>
   
	
</ul>
</div>
</ul>
</div>


<div class="box">
<h2 class="style11">LOGIN</h2>
<h2>

<form method="post" action="">  
<select name="txt_desig" class="textbox">
							<option>: : Select Designation : :</option>
							<option value="Admin">Admin</option>
							<option value="Customer">Customer</option>
							<option value="meterreading">Meterreading</option>
							<option value="worker">worker</option>
							<option value="manager">manager</option>
</select>
						<h2 class="style11">_________</h2>
  <div class="inputBox">
<label><span class="style2"></span></label>
<input type="text" name="txt_unm" placeholder="Username" class="textbox" required="required" />
</div>
<div class="inputBox">
<label><span class="style2"></span></label>
<input type="password" name="txt_pwd" placeholder="Password" class="textbox" required="required" />
</div>
<cent<center>
  <input type="submit" name="btn_submit" value="Sign In" class="btn" /></center>
<h6>NOT REGISTERD ?</h6>
<a href="../customer_reg.php" class="style14">REGISTER HERE</a></d ><?php
	   		if(isset($_POST['btn_submit']))
			{
				$unm = $_POST['txt_unm'];
				$pwd = $_POST['txt_pwd'];
				$desig =  $_POST['txt_desig'];
				switch($desig)
				{
					case "Admin";
					$_SESSION['admin'] = $unm;
							header("location:apannel.php");
					break;
				}
			 }	
?>

</body>
</html>