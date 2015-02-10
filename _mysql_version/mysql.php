<?php

error_reporting(E_ALL);
ini_set('display_errors', 'on');

$pv = array();
$pv["user"] = "London";
$pv["pass"] = "Ortholog2014";

function authenticate() {
    header('WWW-Authenticate: Basic realm="Enter to Zoltan Dul\'s Ortholog Project"');
    header('HTTP/1.0 401 Unauthorized');
    echo "You must enter a valid login ID and password to access this project page!\n";
    exit;
}

/* PHP+MySQL összekapcsolás és database select */

header('Content-Type: text/html; charset=UTF-8');
/*
$config['host'] = 'localhost'; //host name
$config['user'] = 'root'; //database username
$config['pass'] = 'Nc1P51z8'; //database password
$config['data'] = 'ortholog'; //selected database name
$config['tables'] = Array("cerev_jorgensen","cerev_moretto","pombe_pomba","pombe_inpara","human_pomba","human_inpara","arab_inpara");

$link = mysql_connect($config['host'],$config['user'],$config['pass']) or die ('Nem tudok az adatbázishoz kapcsolódni :: ' . mysql_error());
$db_selected = mysql_select_db($config['data'],$link) or die ('Nem tudom a <b>'.$config['data'].'</b>-t kiválasztani : ' . mysql_error());

*/

$fajl_tabla = "mysql_tables.txt";

$_include_mysql_tables = Array();
$_include_mysql_tables[] = "<A HREF=\"mysql_add_tables.php\" class=\"table\">TABLAK HOZZAADASA</A>";
$_include_mysql_tables[] = "<A HREF=\"mysql_fill_tables.php\" class=\"table\">TABLAK FELTOLTESE</A>";
$_include_mysql_tables[] = "<A HREF=\"mysql_drop_tables.php\" class=\"table\">TABLAK TORLESE</A>";

/*
$_include_mysql = "";
foreach ($_include_mysql_tables as $n => $v) $_include_mysql .= $v . " || ";
$_include_mysql = substr($_include_mysql, 0, -4) . "<BR>\n<BR>\n";
*/

?>