<?php
$active = 3;
include('sidebar.php');
$houseResult = mysql_query("SELECT * FROM `houses` WHERE owner='$username' ORDER BY `id` ASC", $con);	
$bizResult = mysql_query("SELECT * FROM `businesses` WHERE owner='$username' ORDER BY `id` ASC", $con);
$garResult = mysql_query("SELECT * FROM `garages` WHERE owner='$username' ORDER BY `id` ASC", $con);
$vehResult = mysql_query("SELECT * FROM `vehicles` WHERE owner='$username' ORDER BY `id` ASC", $con);
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Property Transactions</h5>
          </div>
          <div class="widget-content">
		  <style>
		  .fourths{
				text-align: center;
			}
		  
		  </style>
            <div class="fourths">
			<h1>Houses</h1>
			<?php
				if(mysql_num_rows($houseResult) == 0){
					echo "<hr style='border: 1px solid #666'>";
						  echo "<center><strong>You have no houses.</strong></center>";
					}
				while($row = mysql_fetch_array($houseResult)){
					echo "<hr style='border: 1px solid #666'>";
						echo "<b>House ID:</b> " .$row['id']. "<br>";
						echo "<b>Value:</b> $" .$row['price']. "<br>";
						if($row['rentprice'] > 0){
							echo "<b>Rent:</b> $" .$row['rentprice']. "<br>";
						}else{
							echo "<b>Rent:</b> Currently not up for rent<br>";
						
						}
						echo "<b>Level:</b> " .$row['level']. "<br>";
						if($row['locked'] == 0){
							echo "<b>Lock:</b> <span style='color: green;'>Unlocked</span><br>";
						}else{
							echo "<b>Lock:</b> <span style='color: red;'>Locked</span><br>";
						}
						echo "<br><b><u>Inventory</u></b><br>";
						echo "<b>Cash:</b> $" .$row['cash']. "<br>";
						echo "<b>Materials:</b> " .$row['materials']. "<br>";
						echo "<b>Weed:</b> " .$row['weed']. "<br>";
						echo "<b>Cocaine:</b> " .$row['cocaine']. "<br>";
						echo "<b>Meth:</b> " .$row['meth']. "<br>";
						echo "<b>Painkillers:</b> " .$row['painkillers']. "<br>";
						
						
						
						
				}
			?>
            </div>
			<div class="fourths">
				<h1>Businesses</h1>
				<?php
					if(mysql_num_rows($bizResult) == 0){
						echo "<hr style='border: 1px solid #666'>";
						echo "<center><strong>You have no businesses.</strong></center>";
						
					}
					while($row = mysql_fetch_array($bizResult)){
						echo "<hr style='border: 1px solid #666'>";
						echo "<b>Biz ID:</b> " .$row['id']. "<br>";
						switch($row['type']){
							case "0":
								echo "<b>Type:</b> 24/7<br>";
								break;
							case "1":
								echo "<b>Type:</b> Gun Shop<br>";
								break;
							case "2":
								echo "<b>Type:</b> Clothes Shop<br>";
								break;
							case "3":
								echo "<b>Type:</b> Gym<br>";
								break;
							case "4":
								echo "<b>Type:</b> Restaurant<br>";
								break;
							case "5":
								echo "<b>Type:</b> Ad Agency<br>";
								break;
							case "6":
								echo "<b>Type:</b> Club/Bar<br>";
								break;
								
						}
						echo "<b>Value:</b> $" .$row['price']. "<br>";
						echo "<b>Entry Fee:</b> $" .$row['entryfee']. "<br>";
						if($row['locked'] == 0){
							echo "<b>Lock:</b> <span style='color:green;'>Unlocked</span><br>";
						
						}else{
							echo "<b>Lock:</b> <span style='color:red;'>Locked</span><br>";
						}
						
						echo "<br><b><u>Inventory</u></b><br>";
						echo "<b>Cash:</b> $" .$row['cash']. "<br>";
						echo "<b>Products:</b> " .$row['products']. "<br>";
					}	
					
				?>
			</div>
			<div class="fourths">
				<h1>Garages</h1>
				<?php
						if(mysql_num_rows($garResult) == 0){
							echo "<hr style='border: 1px solid #666'>";
							echo "<center><strong>You have no garages.</strong></center>";
							
						}
						while($row = mysql_fetch_array($garResult)){
							echo "<hr style='border: 1px solid #666'>";
							echo "<b>Garage ID:</b> " .$row['id']. "<br>";
							switch($row['type']){
								case "0":
									echo "<b>Size:</b> Small<br>";
									break;
								case "1":
									echo "<b>Size:</b> Medium<br>";
									break;
								case "2":
									echo "<b>Size:</b> Large<br>";
									break;
							}
							echo "<b>Value:</b> $" .$row['price']. "<br>";
							if($row['locked'] == 0){
								echo "<b>Lock:</b> <span style='color:green;'>Unlocked</span><br>";
							
							}else{
								echo "<b>Lock:</b> <span style='color:red;'>Locked</span><br>";
							}
							
						}
				?>
			</div>
			<div class="fourths">
				<h1>Vehicles</h1>
				<?php
					if(mysql_num_rows($vehResult) == 0){
						echo "<hr style='border: 1px solid #666'>";
						echo "<center><strong>You have no vehicles.</strong></center>";
					}
					while($row = mysql_fetch_array($vehResult)){
						echo "<hr style='border: 1px solid #666'>";
						echo "<b>Vehicle ID:</b> " .$row['id']. "<br>";
						echo "<b>Value:</b> $" .$row['price']. "<br>";
						echo "<b>Tickets:</b> " .$row['tickets']. "<br>";
						echo "<b>Fuel:</b> " .$row['fuel']. "<br>";
						echo "<b>Health:</b> " .$row['health']. "<br>";
						if($row['plate'] != 'None'){
							echo "<b>Custom Plate:</b> " .$row['plate'];
						}
						echo "<b>Model ID:</b> " .$row['modelid']. "<br>";
						echo "<center><img src='http://limitlessrp.com/images/vehicles/Vehicle_".$row['modelid'].".jpg'></center>";
						echo "<b><u>Inventory</u></b><br>";
						echo "<b>Cash:</b> $" .$row['cash']. "<br>";
						echo "<b>Materials:</b> " .$row['materials']. "<br>";
						echo "<b>Weed:</b> " .$row['weed']. "<br>";
						echo "<b>Cocaine:</b> " .$row['cocaine']. "<br>";
						echo "<b>Meth:</b> " .$row['meth']. "<br>";
						echo "<b>Painkillers:</b> " .$row['painkillers']. "<br>";
					}
				?>
			</div>
			<div class="clear">
			</div>
          </div>
        </div>
	  </div>
	</div>
</div>

<?php
include('footer.php');
?>

