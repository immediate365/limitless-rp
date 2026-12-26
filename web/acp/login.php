<!DOCTYPE html>
<html lang="en">
    
<head>
        <title>Limitless Login</title><meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
		<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
    </head>
	<?php 
session_start(); 
if(isset($_SESSION['ausername'])) 
{ 
    header("Location: index.php"); 
} 
  
if(isset($_POST['login'])) 
{ 		
        $mysql_host = '127.0.0.1'; 
        $mysql_usr = 'root'; 
        $mysql_pw = 'REDACTED'; 
        $mysql_db = 'limitless'; 
        $con = mysql_connect($mysql_host, $mysql_usr, $mysql_pw); 
        mysql_select_db($mysql_db, $con); 
        $username = mysql_real_escape_string($_POST['username']); 
		$pass = strtoupper(hash('whirlpool', $_POST['password']));
        $password = mysql_real_escape_string($pass);
        $login = mysql_query("SELECT * FROM users WHERE username = '$username' AND password = '$password' AND adminlevel != 0;", $con); 
		$fail = false;
        if(mysql_num_rows($login) != 0)  
        { 
                $_SESSION['ausername'] = $username; 
                header("Location: index.php"); 
        } 
        else {
			$fail = true;
include('loginform.html');
}
}
else 
{ 
$fail = false;
include('loginform.html');
}
?>