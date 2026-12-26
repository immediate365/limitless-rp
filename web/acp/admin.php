<?php
include('sidebar.php');
?>
<div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
            <h5>Admin Roster</h5>
          </div>
		  <div class="widget-content nopadding">

<?php
$connection = mysql_connect('127.0.0.1', 'limitlessuser', 'REDACTED'); //The Blank string is the password
mysql_select_db('limitless');

$query = "SELECT * FROM users where adminlevel >=1 ORDER BY `adminlevel` DESC;"; //You don't need a ; like you do in SQL
$result = mysql_query($query);

echo "<table class='table table-bordered table-striped'>"; // start a table tag in the HTML

while($row = mysql_fetch_array($result)){   //Creates a loop to loop through results
switch ($row['adminlevel']) {
    case "1":
		$rank = "Secret Admin";
		break;
	case "2":
        $rank = "Junior Admin";
        break;
    case "3":
        $rank = "General Admin";
        break;
    case "4":
        $rank = "Senior Admin";
        break;
	case "5":
        $rank = "Head Admin";
        break;
	case "6":
        $rank = "General Management";
        break;
	case "7":
        $rank = "Assistant Management";
        break;
	case "8":
        $rank = "Management";
	break;
    default:
        $rank = "Undefined";
}
echo "<tr><td>" . $rank . " " . $row['adminname'] . " (" . $row['username'] . ")</td></tr>";  //$row['index'] the index here is a field name
}

echo "</table></div></div></div></div></div>"; //Close the table in HTML

mysql_close(); //Make sure to close out the database connection
?>
<?php
include('footer.php');
?>

