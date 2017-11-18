
<?php 

if(!isset($stat)) $stat = 1;
else $stat = (int) $stat; 

?>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<title>Ortholog Project</title>
<meta name="description" content="Dr. Dúl Zoltán - Fogorvos, kutató">
<meta name="keywords" content="Dúl Zoltán, fogorvos, kutatás, phd, hálózatbiológia, rendszerbiológia" />
<script type="text/javascript" src="_media/js/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="_media/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="_media/js/jquery.hovercard.min.js"></script>
<script type="text/javascript" src="_media/js/dataTables.tableTools.min.js"></script>
<script type="text/javascript" src="_media/js/ZeroClipboard.js"></script>
<script type="text/javascript" src="_media/js/cytoscape.min.js"></script>
<script type="text/javascript" src="_media/js/cytoscape.js-panzoom.js"></script>
<script type="text/javascript" src="_media/js/arbor.js"></script>
<script type="text/javascript" src="_media/js/arbor-tween.js"></script>
<link rel="stylesheet" href="_media/css/ortholog.css" type="text/css" />
<link rel="stylesheet" href="_media/css/table.css" type="text/css" />
<link rel="stylesheet" href="_media/css/table_jui.css" type="text/css" />
<link rel="stylesheet" href="_media/css/TableTools_JUI.css" type="text/css" />
<link rel="stylesheet" href="_media/css/jquery-ui-1.10.4.custom.min.css" type="text/css" />
<link rel="stylesheet" href="_media/css/cytoscape.js-panzoom.css" type="text/css" />
<link rel="stylesheet" href="_media/css/font-awesome.css" type="text/css" />
</head>
<body class="background">
<div id="main">
	<div id="header-w">
    	<div id="header"></div>        
	</div>

	<div id="wrapper">
	<div id="nav">
		<div id="nav-inside">		
		<ul class="menu">
			<li><a href='main.php?mit=query'>QUERY</a></li>				
			<li><a href='main.php?mit=stat'>STATISTICS</a></li>		
			<li><a href='main.php?mit=data'>DATA METHODS</a></li>
			<li><a href='main.php?mit=source'>REFERENCES</a></li>	
			<li><a href='main.php?mit=about'>ABOUT US</a></li>			
		</ul>
		</div>
	</div>
	</div>
	
<div id="main-content">
<h2><a href name='zero'></a>QUERY for Ortholog Project</h2>
<div id="center"> <BR>
<table cellpadding="0" cellspacing="0" border="0" class="display" id="research">
	<thead>
		<tr>
				<th width="9.09090909091%">S. cerevisiae <BR> (ORF id, UniProt id)</th>
		<th width="9.09090909091%">Source</th>
		<th width="9.09090909091%">Nr of Ints</th>
		<th width="9.09090909091%">Betweenness Centrality</th>
		<th width="9.09090909091%">Closeness Centrality</th>
		<th width="9.09090909091%">Jorgensen Info</th>
		<th width="9.09090909091%">Moretto Info</th>
		<th width="9.09090909091%">S. pombe <BR> (SGD id, UniProt id)</th>
		<th width="9.09090909091%">H. sapiens <BR> (UniProt id)</th>
		<th width="9.09090909091%">A. thaliana <BR> (TAIR id, UniProt id)</th>
		<th width="9.09090909091%">D. melanogaster <BR> (FlyBase id, UniProt id)</th>
		</tr>
	</thead>
	<tbody>
		
	</tbody>
	<tfoot>
		<tr>
		<th width="9.09090909091%">S. cerevisiae <BR> (ORF id, UniProt id)</th>
		<th width="9.09090909091%">Source</th>
		<th width="9.09090909091%">Nr of Ints</th>
		<th width="9.09090909091%">Betweenness Centrality</th>
		<th width="9.09090909091%">Closeness Centrality</th>
		<th width="9.09090909091%">Jorgensen Info</th>
		<th width="9.09090909091%">Moretto Info</th>
		<th width="9.09090909091%">S. pombe <BR> (SGD id, UniProt id)</th>
		<th width="9.09090909091%">H. sapiens <BR> (UniProt id)</th>
		<th width="9.09090909091%">A. thaliana <BR> (TAIR id, UniProt id)</th>
		<th width="9.09090909091%">D. melanogaster <BR> (FlyBase id, UniProt id)</th>
		</tr>
	</tfoot>
</table>
<script type="text/javascript">

$(document).ready(function() {
    $('#research').dataTable( {
        "bProcessing": true,
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"aLengthMenu": [[10, 20, 50, 100, 200, 300, 400], [10, 20, 50, 100, 200, 300, 400]],
        "sAjaxSource": '_query/static_<?php print $stat; ?>.txt'
    } );
} );

</script>
</div>
<div id="gototop"><a href='#zero'>Go to the top</a></div>
<div id="netbiol">&copy; 2014 <a href="http://www.kcl.ac.uk/index.aspx" target="_blank" class="pagebottomlink">King's College London</a> & <a href="http://www.fmach.it/" target="_blank" class="pagebottomlink">Fondazione Edmund Mach</a></div>
<div class="bottompage"></div>
</div>
</div>
</body>
</html>