<?php
$active = 12;
	
include('sidebar.php');
if(!file_exists("music/")){
	mkdir("music/");
}
if(!file_exists("music/$userID/")){
	mkdir("music/$userID/");
}
$files = scandir("music/".$userID."/");
$songs = array_diff($files, array('.', '..'));
$numSongs = count($songs);
$maxSongs = 0;
if($vippackage == 1){
	$maxSongs = 10;
}elseif($vippackage == 2){
	$maxSongs = 15;
}elseif($vippackage == 3){
	$maxSongs = 20;
}
if($maxSongs <= $numSongs){
	$addSongs = "disabled";
}else{
	$addSongs = "";
}
if($numSongs == 0){
	$removeSongs = "disabled";
}else{
	$removeSongs = "";
}
?>

<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Add Music</h5>
          </div>
          <div class="widget-content">
			You currently have <?php echo $numSongs ?> songs out of your limit of <?php echo $maxSongs ?> songs.
            
			  <form action="upload.php" method="post" enctype="multipart/form-data">
				Select song to upload (8MB Max):
				<input type="file" name="fileToUpload" id="fileToUpload" <?php echo $addSongs ?>>
				<input type="submit" value="Upload Song" name="submit" <?php echo $addSongs ?>>
			</form>
             
          </div>
        </div>
	  </div>
	</div>
</div>
<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title">
            <h5>Remove Music</h5>
          </div>
          <div class="widget-content">
            
			  <form action="delete.php" method="post">
				Select song to remove:
				<select name="delete" <?php echo $removeSongs ?>>
					<?php
						foreach($songs as $x){
							echo "<option value='$x'>$x</option>";
						}
						
					?>
				</select>
				<input type="submit" value="Remove Song" name="submit" <?php echo $removeSongs ?>>
			</form>
             
          </div>
        </div>
	  </div>
	</div>
</div>


<?php
include('footer.php');
?>

