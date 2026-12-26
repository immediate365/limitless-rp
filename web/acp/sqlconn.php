<?php
        $mysql_host = '127.0.0.1'; 
        $mysql_usr = 'root'; 
        $mysql_pw = 'REDACTED'; 
        $mysql_db = 'limitless'; 
        $con = mysql_connect($mysql_host, $mysql_usr, $mysql_pw); 
        mysql_select_db($mysql_db, $con); ?>