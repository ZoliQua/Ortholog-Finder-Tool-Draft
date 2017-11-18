<?php

/* 
Ortholog Project
Main Analyser File
(c) 2014 Dul Zoltan
*/

$mappa = "_dataset/";

$fajl_inpara = $mappa . "inparanoid.csv";
$fajl_hayles = $mappa . "sizemut_hayles.csv";
$fajl_dbs = $mappa . "ortholog_databases.csv";
$fajl_at = $mappa . "names_at.csv";
$fajl_sc = $mappa . "lista_sc.csv";
$fajl_sp = $mappa . "lista_sp.csv";
$fajl_hs = $mappa . "lista_hs.csv";
$fajl_dm = $mappa . "lista_dm.csv";
$fajl_dm2 = $mappa . "names_dm.csv";
$fajl_flybase = $mappa . "sizemut_flybase.csv";
$fajl_pombase = $mappa . "sizemut_pombe.csv";
$fajl_mitocheck = $mappa . "sizemut_mitocheck.csv";

$tha = "A.thaliana";
$hsa = "H.sapiens";
$cer = "S.cerevisiae";
$pom = "S.pombe";
$dma = "D. melanogaster";

$ert = new Ellenorzes();
$erts = $ert->ertekek;
$files = array();

$files["at"] =  new FajlBeolvas($fajl_at);
$files["sc"] =  new FajlBeolvas($fajl_sc);
$files["sp"] = new FajlBeolvas($fajl_sp);
$files["hs"] =  new FajlBeolvas($fajl_hs);
$files["dm"] =  new FajlBeolvas($fajl_dm);
$files["dm2"] =  new FajlBeolvas($fajl_dm2);
$files["inpara"] =  new FajlBeolvas($fajl_inpara);
$files["hayles"] =  new FajlBeolvas($fajl_hayles);
$files["dbs"] =  new FajlBeolvas($fajl_dbs);
$files["flybase"] =  new FajlBeolvas($fajl_flybase);
$files["pombase"] =  new FajlBeolvas($fajl_pombase);
$files["mitocheck"] =  new FajlBeolvas($fajl_mitocheck);

$lekeres = new Lekeres ($files);

?>
<? /* if($erts[9] == "show") { 
<BR><BR>
  <div id="cy_info"></div>
  <div id="cy_box">
    <div id="cy"></div>
  </div>
<?php }  */ ?>
 <BR>
<table cellpadding="0" cellspacing="0" border="0" class="display" id="research">
	<thead>
		<tr>
		<?php

		$percentem = 100 / count($lekeres->headers);
		$print_headers = "";

		foreach($lekeres->headers as $num => $v) $print_headers .= "\t\t<th width=\"".$percentem."%\">" . $v . "</th>\n";

		print $print_headers;

		?>
		</tr>
	</thead>
	<tbody>
		
	</tbody>
	<tfoot>
		<tr>
<?php print $print_headers; ?>
		</tr>
	</tfoot>
</table>

<p>Download as <a href="_includes/download.php?file=<?php print $lekeres->jsonfile; ?>"> CSV file</A>.</p>
<script type="text/javascript">

$(document).ready(function() {
    $('#research').dataTable( {
        "bProcessing": true,
   		"bJQueryUI": true,
		//"sDom":'T<"clear">',
		"sPaginationType": "full_numbers",
		//"sDom": 'T<"fg-toolbar ui-widget-header ui-corner-tl ui-corner-tr ui-helper-clearfix"lfr>t<"fg-toolbar ui-widget-header ui-corner-bl ui-corner-br ui-helper-clearfix"ip>',
        "aLengthMenu": [[10, 20, 50, 100, 200, 300, 400, 3000], [10, 20, 50, 100, 200, 300, 400, 3000]],
        "sAjaxSource": '<?php print $lekeres->jsonfile; ?>'
    } );
} );

</script>
