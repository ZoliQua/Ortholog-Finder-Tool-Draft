<?php

/* 
Fibroblast-Cancer Project
Analysis // Session file
(c) 2012 Dul Zoltan
*/

session_start();

/* AUTHENTICATE the user if he has permission to view anything */

if(!isset($_SERVER['PHP_AUTH_USER'])) {
    authenticate();
    }
elseif( (trim($_SERVER['PHP_AUTH_USER']) != $pv["user"]) OR (trim($_SERVER['PHP_AUTH_PW']) != $pv["pass"])) {
    authenticate();
    }

/* melyik oldalon vagyunk */

if((!isset($_POST) AND !isset($_GET["mit"])) OR (isset($_GET["mit"]) AND $_GET["mit"] == "query") ) $this_page = 1;
elseif (isset($_POST["kuld"])) $this_page = 2;
else {
	if(!isset($_GET["mit"])) $this_page = 1;
	elseif ($_GET["mit"] == "stat") $this_page = 3;
	elseif ($_GET["mit"] == "data") $this_page = 4;
	elseif ($_GET["mit"] == "source") $this_page = 5;
	elseif ($_GET["mit"] == "about") $this_page = 6;
	else include $this_page = 1;
}

$inc_mappa = "_includes";
$this_page_array = array();

$this_page_array[1] = array("QUERY","include_1_form.php");
$this_page_array[2] = array("QUERY for Ortholog Project","include_2_analysis.php");
$this_page_array[3] = array("Statistics","include_3_stat.php");
$this_page_array[4] = array("Data Methods","include_4_data.php");
$this_page_array[5] = array("References","include_5_source.php");
$this_page_array[6] = array("About us","include_6_about.php");
$this_page_array[7] = array("Interactions","include_7_ints.php");

$this_page_include = $inc_mappa . "/" . $this_page_array[$this_page][1];
$this_page_title = $this_page_array[$this_page][0];
			
?>