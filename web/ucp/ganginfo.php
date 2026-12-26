<?php
$active = 6;
include('sidebar.php');
if($gang == -1){
	echo '<meta http-equiv="refresh" content="0; url=index.php" />';
}
$result = mysql_query("SELECT * FROM `gangs` WHERE id=$gang", $con);	
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Gang Info</h5>
          </div>
          <div class="widget-content">
			  <?php 
				$row = mysql_fetch_array($result);
				echo "<b>Name:</b> " .$row['name']. "<br>";
				echo "<b>Leader:</b> " .$row['leader']. "<br>";
				echo "<b>Message of the day:</b> " .$row['motd']. "<br>";
				echo "<b>Strikes:</b> " .$row['strikes']. "<br>";
				echo "<b>Level:</b> " .$row['level']. "<br>";
				echo "<b>Points:</b> " .$row['points']. "<br>";
				echo "<b>Turf Tokens:</b> " .$row['turftokens']. "<br>";
				
				echo "<br><b><u>Inventory</u></b><br>";
				echo "<b>Cash:</b> $" .$row['cash']. "<br>";
				echo "<b>Materials:</b> " .$row['materials']. "<br>";
				echo "<b>Weed:</b> " .$row['weed']. "<br>";
				echo "<b>Cocaine:</b> " .$row['cocaine']. "<br>";
				echo "<b>Meth:</b> " .$row['meth']. "<br>";
				echo "<b>Painkillers:</b> " .$row['painkillers']. "<br>";
			 
?>
              
          </div>
        </div>
	  </div>
	</div>
</div>


<?php
include('footer.php');
?>

