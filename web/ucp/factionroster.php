<?php
$active = 10;
$run = 0;
include('sidebar.php');
if($faction == -1){
	echo '<meta http-equiv="refresh" content="0; url=index.php" />';
}
$result = mysql_query("SELECT * FROM `users` WHERE faction=$faction ORDER BY `factionrank` DESC", $con);		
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
            <h5>Current Faction Roster</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $members = array();
			  while($row = mysql_fetch_array($result)){
				  $members[$row['username']] = $row['factionrank'];
			  
}
				
				foreach($members as $x => $y){
					if(($run % 4) == 0){
						echo "<tr>";
					}
					echo "<td>[" .$ranks[$y]. "]  " .$x. "</td>";
					
					if(($run % 4) == 3){
						echo "</tr>";
					}
					$run++;
				}
?>
              </tbody>
            </table>
          </div>
        </div>
	  </div>
	</div>
</div>


<?php
include('footer.php');
?>

