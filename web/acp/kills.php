<?php
include('sidebar.php');
$result = mysql_query("SELECT * FROM `kills` ORDER BY `kills`.`date` DESC", $con);	
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Kills</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php while($row = mysql_fetch_array($result)){
			  echo "<tr><td>[" .$row['date']. "] " .$row['killer']. " (";			  
$killerid = $row['killer_uid'];
$namequery1 = mysql_query("SELECT * FROM `users` WHERE uid = $killerid", $con);
$killname = mysql_fetch_assoc($namequery1);
echo $killname['username'];
echo ") killed " .$row['target']. " (";
$targetid = $row['target_uid'];
$namequery2 = mysql_query("SELECT * FROM `users` WHERE uid = $targetid", $con);
$targetname = mysql_fetch_assoc($namequery2);
echo $targetname['username'];
echo ") with a(n) " .$row['reason']. "";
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

