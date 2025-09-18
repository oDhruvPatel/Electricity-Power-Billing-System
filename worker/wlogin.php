<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link rel="stylesheet" href="../css/style1.css">
<style type="text/css">
<!--
.style2 {color: #FFFFFF}
.style7 {
	font-family: "Times New Roman", Times, serif;
	font-size: 24px;
}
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
.style11 {font-size: 36px}
-->
</style>
<head>
<link href="https://fonts.googleapis.com/css2?family=Teko&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&display=swap" rel="stylesheet">

</head>

<body>
<div class="navbar">
<ul class="style9">
  <span class="style7"><a href="../homepage.php">HOME</a>
  <a href="../../../Users/Dhruv/Desktop/www.pages/index.html">INQIRY</a>
  <a href="../../../Users/Dhruv/Desktop/www.pages/index.html">ABOUT US</a></span>
  <div class="dropdown">
  <button class="style10">LOGIN</button>
  <div class="dropdown-content">
    <h6><a href="../Admin/alogin.php">Admin</a></h6>
	<a href="../clogin.php">customer</a>
    <a href="../manager/mlogin.php">Manager</a>
    <a href="../meter reading/melogin.php">Meter reading</a>
	<a href="#">paycounter</a>
	<a href="wlogin.php">WORKER</a>

</ul>
</div>


<div class="box">
<h2 class="style11"> Worker ID </h2>
<p>&nbsp;</p>
<h2>

<form method="post" action="apannel.php">  
  <div class="inputBox">
<label><span class="style2">Username</span></label>
<input type="text" name="username" value="">
</div>
<div class="inputBox">
<label><span class="style2">password</span></label>
<input type="password" name="password">
</div>
<center><input type="submit" name="Sign in" value="Sign in"></center>
</form>
</div>
</body>
</html>