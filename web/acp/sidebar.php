<?php
session_start();
if(!isset($_SESSION['ausername'])) 
{ 
    header("Location: login.php"); 
} 

include('sqlconn.php');
$username = $_SESSION['ausername'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Limitless ACP</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/fullcalendar.css" />
<link rel="stylesheet" href="css/matrix-style.css?729" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!--Header-part-->
<div id="header">
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
    <li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i>  <span class="text">Welcome <?php echo $username; ?></span><b class="caret"></b></a>
      <ul class="dropdown-menu">
        <li><a href="#"><i class="icon-user"></i> My Profile</a></li>
        <li class="divider"></li>
        <li><a href="login.php"><i class="icon-key"></i> Log Out</a></li>
      </ul>
    </li>
    <!-- <li class=""><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li> -->
    <li class=""><a title="" href="login.php"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
  </ul>
</div>
<!--close-top-Header-menu-->
<div id="sidebar"><a href="index.php" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
    <li class="active"><a href="index.php"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
	<li><a href="admin.php"><i class="icon icon-fullscreen"></i> <span>Admin Roster</span></a></li>
	<li><a href="kills.php"><i class="icon icon-th"></i> <span>Kills</span></a></li>
	<li><a href="bans.php"><i class="icon icon-th"></i> <span>Bans</span></a></li>
	<li><a href="cheats.php"><i class="icon icon-th"></i> <span>Cheat Flags</span></a></li>
	<li><a href="contracts.php"><i class="icon icon-th"></i> <span>Contracts</span></a></li>
	<li><a href="faction.php"><i class="icon icon-th"></i> <span>Faction Log</span></a></li>
	<li><a href="gang.php"><i class="icon icon-th"></i> <span>Gang Log</span></a></li>
	<li><a href="transactions.php"><i class="icon icon-th"></i> <span>Transaction Log</span></a></li>
	<li><a href="names.php"><i class="icon icon-th"></i> <span>Namechanges</span></a></li>
	<li><a href="property.php"><i class="icon icon-th"></i> <span>Asset Logs</span></a></li>
	<li><a href="vip.php"><i class="icon icon-th"></i> <span>VIP Logs</span></a></li>
	<li><a href="punishments.php"><i class="icon icon-th"></i> <span>Punishment Logs</span></a></li>
	<li><a href="ref.php"><i class="icon icon-th"></i> <span>Referral Logs</span></a></li>
  </ul>
</div>

<div id="content">
<!--breadcrumbs-->
  <div id="content-header">
    <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>