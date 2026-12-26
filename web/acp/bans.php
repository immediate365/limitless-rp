<?php
include('sidebar.php');
$result = mysql_query("SELECT * FROM `log_bans` ORDER BY `log_bans`.`date` DESC", $con);	
$result2 = mysql_query("SELECT * FROM `bans` ORDER BY `bans`.`date` DESC", $con);	
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Currently Banned Players</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php while($row = mysql_fetch_array($result2)){
			  echo "<tr><td>[" .$row['date']. "] " .$row['username']. " (" .$row['ip']. ") was banned by " .$row['bannedby']. ". Reason: " .$row['reason']. "";			  
    echo "</td></tr>";
}
?>
              </tbody>
            </table>
          </div>
        </div>
	  </div>
	</div>
	<div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Ban Log</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php while($row = mysql_fetch_array($result)){
			  echo "<tr><td>[" .$row['date']. "] " .$row['description']. "";			  
    echo "</td></tr>";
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

