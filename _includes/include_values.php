<?php

/* 
Ortholog Project
(1) Include values
(c) 2014 Dul Zoltan
*/

/* NEVEK FELOLDÁSA LISTÁZÁSHOZ! */

$felold = array();
$felold["num"] = "<div class=btext># of interactions</div>";
$felold["pathname"] = "<div class=btext>Pathway Name</div>";
$felold["pathtype"] = "<div class=btext>Database</div>";
$felold["pathnum"] = "<div class=btext># of pathway protein</div>";
$felold["name"] = "<div class=btext>Protein name</div>";
$felold["uni"] = "<div class=btext>UniProt iD</div>";
$felold["ens"] = "<div class=btext>ENSEMBL iD</div>";
$felold["inh1"] = "<div class=btext>BJERT INH</div>";
$felold["non1"] = "<div class=btext>BJERT NON</div>";
$felold["inh2"] = "<div class=btext>D6MK INH</div>";
$felold["non2"] = "<div class=btext>D6MK NON</div>";
$felold["isi"] = "<div class=btext>Type</div>";
$felold["kegg"] = "<div class=btext>KEGG</div>";
$felold["reac"] = "<div class=btext>REACTOME</div>";
$felold["slk"] = "<div class=btext>SIGNALINK</div>";

/* DUPLICATES and static values  */

$duplicates = array("O75506","B7Z6F1","E9PLU7");

$unip1ints =array("all" => 3511,"inh" => 1869,"non" => 1662);
$unip2ints =array("all" => 66514,"inh" => 51673,"non" => 48578);


?>