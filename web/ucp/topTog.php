<?php
include('sidebar.php');
$result = mysql_query("SELECT * FROM `users` WHERE username='$username'", $con);
$vis;
while($row = mysql_fetch_array($result)){
	$vis = $row['top10'];
}
if($vis == 1){
	$update = mysql_query("UPDATE `users` SET top10=0 WHERE username='$username'", $con);
}else{
	$update = mysql_query("UPDATE `users` SET top10=1 WHERE username='$username'", $con);
}
echo '<meta http-equiv="refresh" content="0; url=top10s.php" />';


include('footer.php');
?>