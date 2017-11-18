<?php

/*
Ortholog Project
Index - routing file
(c) 2014 Dul Zoltan
*/

include_once("_includes/mysql.php"); // MySQL kapcsolat

if(!isset($_SERVER['PHP_AUTH_USER'])) {
    authenticate();
    }
elseif( (trim($_SERVER['PHP_AUTH_USER']) != $pv["user"]) OR (trim($_SERVER['PHP_AUTH_PW']) != $pv["pass"])) {
    authenticate();
    }
 else {
    header("Location: main.php");
    
}
?>
