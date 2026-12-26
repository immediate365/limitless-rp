<?php
$active = 9;
include('sidebar.php');
if($faction == -1){
	echo '<meta http-equiv="refresh" content="0; url=index.php" />';
}
$result = mysql_query("SELECT * FROM `factions` WHERE id=$faction", $con);	
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Faction Info</h5>
          </div>
          <div class="widget-content">
			  <?php 
				$row = mysql_fetch_array($result);
				echo "<b>Name:</b> " .$row['name']. "<br>";
				echo "<b>Leader:</b> " .$row['leader']. "<br>";
				echo "<b>Message of the day:</b> " .$row['motd']. "<br>";
				echo "<b>Turf Tokens:</b> " .$row['turftokens']. "<br>";
				echo "<b>Type:</b> " .$row['type']. "<br>";
			 
?>
              
          </div>
        </div>
	  </div>
	</div>
</div>


<?php
include('footer.php');
?>

