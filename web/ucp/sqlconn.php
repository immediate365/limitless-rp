<?php
        $mysql_host = ''; 
        $mysql_usr = ''; 
        $mysql_pw = '';
        $mysql_db = ''; 
        $con = mysql_connect($mysql_host, $mysql_usr, $mysql_pw); 
        mysql_select_db($mysql_db, $con);
?>