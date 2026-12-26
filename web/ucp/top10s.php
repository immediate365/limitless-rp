<?php
$active = 5;
include('sidebar.php');
$levelResult = mysql_query("SELECT * FROM `users` WHERE top10=1 ORDER BY `level` DESC, `exp` DESC LIMIT 10", $con);	
$hoursResult = mysql_query("SELECT * FROM `users` WHERE top10=1 ORDER BY `hours` DESC, `minutes` DESC LIMIT 10", $con);	
$crimeResult = mysql_query("SELECT * FROM `users` WHERE top10=1 ORDER BY `crimes` DESC, `arrested` DESC LIMIT 10", $con);	
$result = mysql_query("SELECT * FROM `users` WHERE top10=1", $con);
$result2 = mysql_query("SELECT * FROM `businesses`", $con);
$result3 = mysql_query("SELECT * FROM `garages`", $con);
$result4 = mysql_query("SELECT * FROM `houses`", $con);
$result5 = mysql_query("SELECT * FROM `vehicles`", $con);
$gangResult = mysql_query("SELECT * FROM `gangs` ORDER BY `cash` DESC LIMIT 10", $con);
$lspdResult = mysql_query("SELECT * FROM `users` WHERE faction=0", $con);
$lsfmdResult = mysql_query("SELECT * FROM `users` WHERE faction=1", $con);
$fbiResult = mysql_query("SELECT * FROM `users` WHERE faction=2", $con);
$sagResult = mysql_query("SELECT * FROM `users` WHERE faction=3", $con);
$hmaResult = mysql_query("SELECT * FROM `users` WHERE faction=4", $con);
$sannResult = mysql_query("SELECT * FROM `users` WHERE faction=5", $con);
$wealth = array();


//
//	Hidden Check
//
$hiddenCheck = mysql_query("SELECT * FROM `users` WHERE username='$username'", $con);
$vis;
while($row = mysql_fetch_array($hiddenCheck)){
	$vis = $row['top10'];
}
if($vis == 1){
	$topTog = "Yes";
}else{
	$topTog = "No";
}
?>

<div class="container-fluid">
    <strong style="float: left;">Visible on Top 10's: <?php echo $topTog ?> - </strong> 
	<form action="topTog.php" method="post">
		<input type="submit" value="Toggle">
	</form>
	<hr>
	<div class="fourths">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
		
          <div class="widget-title">
		  
            <h5>Top 10: Levels</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $place = 1;
			  while($row = mysql_fetch_array($levelResult)){
			  echo "<tr><td>".$place.". <b>" .$row['username']. "</b> is level " .$row['level'];			  
			  echo "</td></tr>";
		      $place++;
			  
			}
			
			?>
              </tbody>
            </table>
			</div>
          </div>
        </div>
	  </div>
	</div>
	<div class="fourths">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
		
          <div class="widget-title">
		  
            <h5>Top 10: Hours Played</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $place = 1;
			  while($row = mysql_fetch_array($hoursResult)){
			  echo "<tr><td>".$place.". <b>" .$row['username']. "</b> has " .$row['hours']. " hours";			  
			  echo "</td></tr>";
		      $place++;
			  
			}
			
			?>
              </tbody>
            </table>
			</div>
          </div>
        </div>
	  </div>
	</div>
	<div class="fourths">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
		
          <div class="widget-title">
		  
            <h5>Top 10: Criminals</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $place = 1;
			  while($row = mysql_fetch_array($crimeResult)){
			  echo "<tr><td>".$place.". <b>" .$row['username']. "</b> has committed " .$row['crimes']. " crimes";			  
			  echo "</td></tr>";
		      $place++;
			  
			}
			
			?>
              </tbody>
            </table>
			</div>
          </div>
        </div>
	  </div>
	</div>
	<div class="fourths">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
		
          <div class="widget-title">
		  
            <h5>Top 10: Wealthiest Players</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $place = 1;
			  
			  while($row = mysql_fetch_array($result)){
				  $name = $row['username'];
				  $total = $row['bank'] + $row['cash'];
				  $wealth[$name] =  $total;
			  
			}
			arsort($wealth);
			foreach($wealth as $x => $x_value){
				if($place > 10){
					break;
				}else{
					echo "<tr><td>" .$place. ". <b>" .$x. "</b> has $" .$x_value;
					echo "</td></tr>";
					$place++;
				}
				
			}
			
			?>
              </tbody>
            </table>
			</div>
          </div>
        </div>
	  </div>
	</div>
	<div class="fourths">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
		
          <div class="widget-title">
		  
            <h5>Top 10: Net Worths</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $place = 1;
			  $worth = array();
			  foreach($wealth as $x => $x_value){
				  $worth[$x] = $x_value;
			  }
			while($row = mysql_fetch_array($result2)){
				$name = $row['owner'];
				$worth[$name] = $worth[$name] + $row['price'];
			}
			while($row = mysql_fetch_array($result3)){
				$name = $row['owner'];
				$worth[$name] = $worth[$name] + $row['price'];
			}
			while($row = mysql_fetch_array($result4)){
				$name = $row['owner'];
				$worth[$name] = $worth[$name] + $row['price'];
			}
			while($row = mysql_fetch_array($result5)){
				$name = $row['owner'];
				$worth[$name] = $worth[$name] + $row['price'];
			}
			$worth['Nobody'] = 0;
			arsort($worth);
			foreach($worth as $x => $x_value){
				if($place > 10){
					break;
				}else{
					echo "<tr><td>" .$place. ". <b>" .$x. "</b> has $" .$x_value;
					echo "</td></tr>";
					$place++;
				}
				
			}
			
			?>
              </tbody>
            </table>
			</div>
          </div>
        </div>
	  </div>
	</div>
	<div class="fourths">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
		
          <div class="widget-title">
		  
            <h5>Top 10: Gangs</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $place = 1;
			  while($row = mysql_fetch_array($gangResult)){
			  echo "<tr><td>".$place.". <b>" .$row['name']. "</b> has $" .$row['cash']. "";			  
			  echo "</td></tr>";
		      $place++;
			  
			}
			
			?>
              </tbody>
            </table>
			</div>
          </div>
        </div>
	  </div>
	</div>
	<div class="fourths">
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
		
          <div class="widget-title">
		  
            <h5>Top 10: Biggest Factions</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $factions = array();
			  $factions["Los Santos Police Department"] = mysql_num_rows($lspdResult);
			  $factions["Los Santos Fire and Medical Department"] = mysql_num_rows($lsfmdResult);
			  $factions["Federal Bureau of Investigation"] = mysql_num_rows($fbiResult);
			  $factions["San Andreas Goverment"] = mysql_num_rows($sagResult);
			  $factions["The Hitman Agency"] = mysql_num_rows($hmaResult);
			  $factions["San Andreas News Network"] = mysql_num_rows($sannResult);
			  arsort($factions);
			  $place = 1;
			  foreach($factions as $x => $x_value){
				echo "<tr><td>".$place.". <b>" .$x. "</b> has " .$x_value. " members";			  
				echo "</td></tr>";
				$place++;
			  
			}
			
			?>
              </tbody>
            </table>
			</div>
          </div>
        </div>
	  </div>
	</div>
	
</div>


<?php
include('footer.php');
?>

