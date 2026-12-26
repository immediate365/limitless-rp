<?php
include('sidebar.php');
$result = mysql_query("SELECT * FROM `flags` ORDER BY `flags`.`date` DESC", $con);	
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Flags</h5>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <tbody>
			  <?php while($row = mysql_fetch_array($result)){
			  echo "<tr><td>[" .$row['date']. "] " .$row['flaggedby']. " flagged ";
$uid = $row['uid'];
$namequery = mysql_query("SELECT * FROM `users` WHERE uid = $uid", $con);
$uname = mysql_fetch_assoc($namequery);
echo $uname['username'];
	echo ". Reason: ". $row['description'];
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

