<?php

/* 
Ortholog Project
Main MySQL connection file
(c) 2014 Dul Zoltan
*/

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* AUTHENTICATION */

$pv = array();
$pv["user"] = "London"; //authentitation code
$pv["pass"] = "Ortholog2014"; // authentiation password

function authenticate() {
	include_once("_log/mylog.php"); // MyLOG
    header('WWW-Authenticate: Basic realm="Enter to Zoltan Dul\'s Ortholog Project"');
    header('HTTP/1.0 401 Unauthorized');
    echo "You must enter a valid login ID and password to access this project page!\n";
	$log->logging('AUTHENTICATION',"authenticate");
    exit;
}

/* PHP+MySQL összekapcsolás és database select */

header('Content-Type: text/html; charset=UTF-8');

$config['host'] = 'localhost'; //host name
$config['user'] = 'x000360ortho'; //database username
$config['pass'] = 'pNAOQ63qTQ'; //database password
$config['data'] = 'x000360ortho'; //selected database name

$link = mysql_connect($config['host'],$config['user'],$config['pass']) or die ('Nem tudok az adatbázishoz kapcsolódni :: ' . mysql_error());
$db_selected = mysql_select_db($config['data'],$link) or die ('Nem tudom a <b>'.$config['data'].'</b>-t kiválasztani : ' . mysql_error());

$fajl_tabla = "mysql_tables.txt";

?>