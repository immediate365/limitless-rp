<?php
$active = 11;
$run = 0;
include('sidebar.php');
if($faction == -1){
	echo '<meta http-equiv="refresh" content="0; url=index.php" />';
}
if($_POST['remove'] != "none"){
	$removeUser = $_POST['remove'];
	$update = mysql_query("UPDATE `users` SET factionrank=0, faction=-1 WHERE username='$removeUser'", $con);
	if(! $update ) {
               die('Could not update data: ' . mysql_error());
            }
            
}
$result = mysql_query("SELECT * FROM `users` WHERE faction=$faction AND factionrank<$factionrank ORDER BY `factionrank` DESC", $con);		
$result2 = mysql_query("SELECT * FROM `factionranks` WHERE id=$faction ORDER BY `rank` DESC", $con);
$ranks = array();
while($row = mysql_fetch_array($result2)){
	$temp = $row['rank'];
	$ranks[$temp] = $row['name'];
}
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Faction Roster Management</h5>
          </div>
          <div class="widget-content">
            <div>
				<form action="factionmanagement.php" method="POST">
				<select name="remove">
					<option value="none" selected>Remove Member</option>
			  <?php 
			  $members = array();
			  while($row = mysql_fetch_array($result)){
				  $members[$row['username']] = $row['factionrank'];
			  
				}
				foreach($members as $x => $x_value){
					echo "<option value='$x'>[$ranks[$x_value]] $x</option>";
				}
				?>
				</select>
				<input type="submit">
				</form>
              </div>
          </div>
        </div>
	  </div>
	</div>
</div>


<?php
include('footer.php');
?>

