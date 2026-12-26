<?php
$active = 1;
	
include('sidebar.php');
$result = mysql_query("SELECT * FROM `users` WHERE username = '$username'", $con);
$result2 = mysql_query("SELECT * FROM `vehicles` WHERE owner='$username'", $con);
$result3 = mysql_query("SELECT * FROM `businesses` WHERE owner='$username'", $con);
$result4 = mysql_query("SELECT * FROM `garages` WHERE owner='$username'", $con);
$result5 = mysql_query("SELECT * FROM `houses` WHERE owner='$username'", $con);
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Player Information</h5>
          </div>
          <div class="widget-content">
            
			  <?php 
			  if($result === FALSE) { 
				die(mysql_error());
				}
				$networth = 0;
				while($row = mysql_fetch_array($result2)){
					$networth += $row['price'];
				}
				while($row = mysql_fetch_array($result3)){
					$networth += $row['price'];
				}
				while($row = mysql_fetch_array($result4)){
					$networth += $row['price'];
				}
				while($row = mysql_fetch_array($result5)){
					$networth += $row['price'];
				}

			  while($row = mysql_fetch_array($result)){
				echo "<img src='http://limitlessrp.com/images/skins/" .$row['skin']. ".png' style='float:right; height: 450px; padding-top: 5px; padding-right: 5px;'>";
				echo "<b>Username:</b> " .$row['username']. "<br>";
				echo "<b>Level:</b> " .$row['level']. "<br>";
				echo "<b>Age:</b> " .$row['age']. "<br>";
				echo "<b>Hours Played:</b> " .$row['hours']. "<br>";
				if($row['phone'] != 0){
					echo "<b>Phone Number:</b> " .$row['phone']. "<br>";
			    }
				if($row['faction'] != -1){
					$facResults = mysql_query("SELECT * FROM `factions` WHERE id=".$row['faction'], $con);
					if($facResults === FALSE) { 
					die(mysql_error());
					}
					$facRow = mysql_fetch_array($facResults);
					echo "<b>Faction:</b> " .$facRow['name']. "<br>";
				}
				if($row['gang'] != -1){
					$gangResults = mysql_query("SELECT * FROM `gangs` WHERE id=".$row['gang'], $con);
					if($gangResults == FALSE){
						die(mysql_error());
					}
					$gangRow = mysql_fetch_array($gangReults);
					echo "<b>Gang:</b> " .$gangRow['name']. "<br>";
				}
				echo "<b>Cash:</b> $" .$row['cash']. "<br>";
				echo "<b>Bank:</b> $" .$row['bank']. "<br>";
				$cash = $row['cash'];
				$bank = $row['bank'];
				$total = $cash + $bank;
				$networth += $total;
				echo "<b>Total Wealth:</b> $" .$total. "<br>";
				echo "<b>Total Net Worth:</b> $" .$networth. "<br>";
				echo "<b>Last Online:</b> " .$row['lastlogin']. "<br>";
				echo "<b>Crimes Committed:</b> " .$row['crimes']. "<br>";
				echo "<b>Times Arrested:</b> " .$row['arrested']. "<br>";
				if($row['adminlevel'] > 0){
					echo "<b>Admin Level:</b> " .$row['adminlevel']. "<br>";
				}
				echo "<b>Current HP:</b> " .$row['health']. "<br>";
				echo "<b>Current Armor:</b> " .$row['armor']. "<br>";
				echo "<b>Current Skin:</b> " .$row['skin']. "<br>";
				
				
				echo "<br><u><h5>Inventory</h5></u>";
				echo "<b>Weed:</b> " .$row['weed']. "<br>";
				echo "<b>Meth:</b> " .$row['meth']. "<br>";
				echo "<b>Cocaine:</b> " .$row['cocaine']. "<br>";
				echo "<b>Painkillers:</b> " .$row['painkillers']. "<br>";
				echo "<b>Seeds:</b> " .$row['seeds']. "<br>";
				echo "<b>Cookies:</b> " .$row['cookies']. "<br>";
			 
}
?>
             
          </div>
        </div>
	  </div>
	</div>
</div>


<?php
include('footer.php');
?>

