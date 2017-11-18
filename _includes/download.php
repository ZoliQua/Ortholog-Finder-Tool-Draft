<?php

/* 
Ortholog Project
Downloader File
(c) 2014 Dul Zoltan
*/

header('Content-type: text/csv');
header('Content-disposition: attachment;filename=ortholog_export.csv');

if(isset($_GET["file"])) {

	if(isset($_GET["name"])) $filename = "../_query/static_".isset($_GET["sorsz"]).".txt";
	else $filename = "../".$_GET["file"];

	$fajl_beolvas = fopen($filename, "r");
	$fajl_tartalom = fread($fajl_beolvas, filesize($filename));
	$fajl_tartalom = trim(substr($fajl_tartalom, 11, -1));
	$fajl_tartalom = json_decode($fajl_tartalom);	

	if(!isset($_GET["name"])) $kiir = "This file is downladed from Ortholog Finder, on ". date('d/m/y H:i:m') . ", query name was: ". str_replace('_query/jsonquery_', '', str_replace('.txt', '', $_GET['file'])) . "\n\n";
	else $kiir = "This file is downladed from Ortholog Finder, on ". date('d/m/y H:i:m') . ", query name was: ". str_replace('../_query/jsonquery_', '', str_replace('.txt', '', $filename)) . "\n\n";
	
	foreach ($fajl_tartalom as $sorid => $sortomb) {

		$a = "";
		foreach ($sortomb as $mezoid => $mezo) {
			$a .= strip_tags($mezo).";";
			//$a .= $mezo . ";";
		}
		$kiir .= substr($a, 0, -1). "\n";
	}

	$out = fopen('php://output', 'w');
	fwrite($out, $kiir);
	fclose($out);
}
?>