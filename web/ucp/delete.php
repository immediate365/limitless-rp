<?php
include('sidebar.php');
$toDelete = $_POST['delete'];
unlink("music/" .$userID. "/" .$toDelete);
echo '<meta http-equiv="refresh" content="0; url=music.php" />';
?>