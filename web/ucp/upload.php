<?php
include('sidebar.php');
$target_dir = "music/".$userID."/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$songFileType = pathinfo($target_file,PATHINFO_EXTENSION);

// Check if file already exists
if (file_exists($target_file)) {
    echo "Sorry, song already exists.<br>";
    $uploadOk = 0;
}
// Check file size
if ($_FILES["fileToUpload"]["size"] > 8388608) {
    echo "Sorry, your song is too large.<br>";
    $uploadOk = 0;
}
// Allow certain file formats
if($songFileType != "mp3" ) {
    echo "Sorry, only MP3 files are allowed.<br>";
    $uploadOk = 0;
}
// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    echo "Sorry, your file was not uploaded.<br>";
// if everything is ok, try to upload file
} else {
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "The song ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
		echo '<meta http-equiv="refresh" content="0; url=music.php" />';
    } else {
        echo "Sorry, there was an error uploading your song.";
    }
}
?>