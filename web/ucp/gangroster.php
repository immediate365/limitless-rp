<?php
$active = 7;
$run = 0;
include('sidebar.php');
if($gang == -1){
	echo '<meta http-equiv="refresh" content="0; url=index.php" />';
}
$result = mysql_query("SELECT * FROM `users` WHERE gang=$gang ORDER BY `gangrank` DESC", $con);		
$result2 = mysql_query("SELECT * FROM `gangranks` WHERE id=$gang ORDER BY `rank` DESC", $con);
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
            <h5>Current Gang Roster</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php 
			  $members = array();
			  while($row = mysql_fetch_array($result)){
				  $members[$row['username']] = $row['gangrank'];
			  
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

