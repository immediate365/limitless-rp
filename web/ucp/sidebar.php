<?php
session_start();
if(!isset($_SESSION['ausername'])) 
{ 
    header("Location: login.php"); 
} 
$gang;
$faction;
$userID;
include('sqlconn.php');
$username = $_SESSION['ausername'];
$first = "";
$second = "";
$third = "";
$forth = "";
$fifth = "";
$sixth = "";
$seventh = "";
$eighth = "";
$ninth = "";
$tenth = "";
$eleventh = "";
$twelth = "";
$thirdteenth = "";
$fourteenth = "";
if ($active == 1){
	$first = "class='active'";
}elseif($active == 2){
	$second = "class='active'";
}elseif($active == 3){
	$third = "class='active'";
}elseif($active == 4){
	$forth = "class='active'";
}elseif($active == 5){
	$fifth = "class='active'";
}elseif($active == 6){
	$sixth = "class='active'";
}elseif($active == 7){
	$seventh = "class='active'";
}elseif($active == 8){
	$eighth = "class='active'";
}elseif($active == 9){
	$ninth = "class='active'";
}elseif($active == 10){
	$tenth = "class='active'";
}elseif($active == 11){
	$eleventh = "class='active'";
}elseif($active == 12){
	$twelth = "class='active'";
}elseif($active == 13){
	$thirdteenth = "class='active'";
}elseif($active == 14){
	$fourteenth = "class='active'";
}
//
//	BAN CHECK
//
$banCheck = mysql_query("SELECT * FROM `bans` WHERE username='$username'", $con);
if(mysql_num_rows($banCheck) > 0){
	session_destroy();
	echo '<meta http-equiv="refresh" content="0; url=banned.php" />';
}






$result = mysql_query("SELECT * FROM `users` WHERE username = '$username'", $con);
			if($result === FALSE) { 
				die(mysql_error());
				}
			$row = mysql_fetch_array($result);
			$gang = $row['gang'];
			$gangrank = $row['gangrank'];
			$faction = $row['faction'];
			$factionrank = $row['factionrank'];
			$factionleader = $row['factionleader'];
			$adminlevel = $row['adminlevel'];
			$vippackage = $row['vippackage'];
			$userID = $row['uid'];
			
			
			if($gang > -1){
				$isGangMember = "";
				if($gangrank >= 5){
					$isGangLeader = "";
				}else{
					$isGangLeader = "style='display:none;'";
				}
			}else{
				$isGangMember = "style='display:none;'";
			}
			if($faction > -1){
				$isFactionMember = "";
				if($factionleader == 1){
					$isFactionLeader = "";
				}else{
					$isFactionLeader = "style='display:none;'";
				}
				
			}else{
				$isFactionMember = "style='display:none;'";
			}
			if($vippackage > 0){
				$isVIP = "";
			}elseif($vippackage == 0 && $userID >= 1){
				$isVIP = "style='display:none;'";
				rrmdir("music/$userID/");
			}
			function rrmdir($dir) { 
			   if (is_dir($dir)) { 
				 $objects = scandir($dir); 
				 foreach ($objects as $object) { 
				   if ($object != "." && $object != "..") { 
					 if (is_dir($dir."/".$object))
					   rrmdir($dir."/".$object);
					 else
					   unlink($dir."/".$object); 
				   } 
				 }
				 rmdir($dir); 
			   } 
			}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Limitless UCP</title>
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
<link href="//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
<link href="css/desktop.css" rel="stylesheet" media="all">
<link href="css/mobile.css" rel="stylesheet" media="only screen and (max-device-width: 480px)">
<link href="css/small.css" rel="stylesheet" media="only screen and (min-device-width: 481px) and (max-device-width: 1200px)">
<link href="css/medium.css" rel="stylesheet" media="only screen and (min-device-width: 1201px) and (max-device-width: 1500px)">
</head>
<body>

<!--Header-part-->
<div id="header">
<div style="width: 220px; text-align: center;">
	<img src="http://limitlessrp.com/images/limitlessrp.png" style="height:73px; margin: auto; margin-top: 2px;">
</div>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
	<li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i>  <span class="text">Welcome <?php echo $username; ?></span><b class="caret"></b></a>
      <ul class="dropdown-menu">
        <li><a href="index.php"><i class="icon-user"></i> Dashboard</a></li>
        <li class="divider"></li>
        <li><a href="http://limitlessrp.com/forum/" target="_blank"><i class="fa fa-home" aria-hidden="true"></i> Forums</a></li>
		<?php 
			
			if($adminlevel > 0){
				echo "<li class='divider'></li>";
				echo "<li><a href='http://samp.limitlessrp.com/acp/' target='_blank'><i class='fa fa-shield' aria-hidden='true'></i> ACP</a></li>";
			}
			
		?>
      </ul>
    </li>
    <!-- <li class=""><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li> -->
    <li class=""><a title="" href="logout.php"><i class="fa fa-sign-out" aria-hidden="true"></i> <span class="text">Logout</span></a></li>
  </ul>
</div>
<!--close-top-Header-menu-->
<div id="sidebar"><a href="index.php" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
    <li <?php echo $first ?>><a href="index.php"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
	<li <?php echo $second ?>><a href="admin.php"><i class="fa fa-shield" aria-hidden="true"></i> <span>Admin Roster</span></a></li>
	<li <?php echo $third ?>><a href="property.php"><i class="fa fa-usd" aria-hidden="true"></i> <span>Properties</span></a></li>
	<li <?php echo $forth ?>><a href="bans.php"><i class="fa fa-gavel" aria-hidden="true"></i> <span>Bans</span></a></li>
	<li <?php echo $fifth ?>><a href="top10s.php"><i class="fa fa-trophy" aria-hidden="true"></i> <span>Top 10s</span></a></li>
	<li <?php echo $sixth . $isGangMember ?>><a href="ganginfo.php"><i class="fa fa-info" aria-hidden="true"></i> <span>Gang Info</span></a></li>
	<li <?php echo $seventh . $isGangMember ?>><a href="gangroster.php"><i class="fa fa-users" aria-hidden="true"></i> <span>Gang Roster</span></a></li>
	<li <?php echo $eighth . $isGangMember . $isGangLeader ?>><a href="gangmanagement.php"><i class="fa fa-users" aria-hidden="true"></i> <span>Gang Management</span></a></li>
	<li <?php echo $ninth . $isFactionMember ?>><a href="factioninfo.php"><i class="fa fa-info" aria-hidden="true"></i> <span>Faction Info</span></a></li>
	<li <?php echo $tenth . $isFactionMember ?>><a href="factionroster.php"><i class="fa fa-users" aria-hidden="true"></i> <span>Faction Roster</span></a></li>
	<li <?php echo $eleventh . $isFactionMember . $isFactionLeader ?>><a href="factionmanagement.php"><i class="fa fa-users" aria-hidden="true"></i> <span>Faction Management</span></a></li>
	<li <?php echo $twelth . $isVIP ?>><a href="music.php"><i class="fa fa-music" aria-hidden="true"></i> <span>Personal Music</span></a></li>
  </ul>
</div>

<div id="content">
<!--breadcrumbs-->
  <div id="content-header">
    <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>