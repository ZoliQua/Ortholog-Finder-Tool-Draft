<?php

/* 
Ortholog Project
DATA Analyzer
(c) 2014 Dul Zoltan
*/

$moretto_new = array("YIL119c","YLR120C","YDR110w","YDR457w","YPR164W","YOR209c","YJR094w","YOL068c","YPR111w","YGR260w","YOR025w","YDL042c","YMR035w","YGL163c","YDL056W","YIL052C","YJL189W","YDL184C","YBR191W","YLR325C","YOR312C","YGR148C","YKR094C","YDL133C","YJL191W","YGL031C","YPL090C","YFL034C","YNL067W","YJL190C","YDR447C","YNL096C","YLR287C","YOR182C","YLR441C","YBR189W","YOR096W","YML024W","YDR025W","YKL006W","YOL121C","YGR027C","YMR142C","YIL069C");

$kipr = "";
foreach ($moretto_new as $n => $v) {
	$kipr .= '<a href="http://www.yeastgenome.org/cgi-bin/locus.fpl?locus='.$v.'" target="_blank">'.$v.'</a>, ';
}
$kipr = substr($kipr,0,-2);

?>
<script type="text/javascript">

function link(mit, v) {

	if(v == "uni") return '<A href="http://www.uniprot.org/uniprot/?query='+mit+'&sort=score" target="_blank">'+mit+'</a>';
	if(v == "orf") return '<a href="http://www.yeastgenome.org/cgi-bin/locus.fpl?locus='+mit+'" target="_blank">'+mit+'</a>';

}

</script>
<div class="page"></div>
<div class="img_sc"></div>
<h3>S. cerevisiae / Budding yeast</h3>

<div class="databox">
	We used <a href="_download/s.cerevisiae-jorgensen-original-list.csv"><b>451</b> <img src="_media/images/linkout.png" border="0" /></a> <i>S. cerevisiae</i> gene strains, from <label id="jorgensen"><a href="<?php print $this_file; ?>?mit=source#jorgensen">Jorgensen et al. (2002)</a>'s research</label>.<BR>
	We checked then we found that there are <label id="jorg_dupl"><a href="_download/s.cerevisiae-jorgensen-duplicates.csv"><b>8</b> <img src="_media/images/linkout.png" border="0"/></a> duplicates</label>, and <label id="jorg_corr"><a href="_download/s.cerevisiae-jorgensen-correction.csv"><b>2</b> <img src="_media/images/linkout.png" border="0"/></a> wrong mapped</label> gene strains. <BR>
	Therfore we corrected them and used a gene list, which contained <a href="_download/s.cerevisiae-jorgensen-final-list.csv"><b>445</b> <img src="_media/images/linkout.png" border="0"/></a> gene strains.
</div>
<div class="databox">
	We expanded this gene list with the research performed by <label id="moretto"><a href="<?php print $this_file; ?>?mit=source#moretto">Moretto et al. (2013)</a></label>. <BR>
	This research was a wide pharmaco‐epistasis analysis, which mainly based on the research above. <BR>
	Finally we added <label id="moretto_more"><a href="_download/s.cerevisiae-moretto-more.csv"><b>44</b> <img src="_media/images/linkout.png" border="0" /></a> ribosomal</label> protein to our gene list. <BR>
	Thus we created the final <i>S. cerevisiae</i> gene strain list, which contained <a href="_download/s.cerevisiae-moretto-final-list.csv"><b>489</b> <img src="_media/images/linkout.png" border="0" /></a> probable size control genes. <BR>
	Till this point we used as primary key the <a href="http://www.yeastgenome.org/" target="_blank"><b> Yeast Genome Database's systematic ORF IDs</b></a>
</div>
<div class="databox">
	We used <label id="biogrid"><a href="http://thebiogrid.org/" target="_blank"><b>BioGRID</b> database</a></label> to retrive this gene list's protein-protein network. <BR>
	Therefore we needed gene/protein mapping to use this database for research, becasue BioGRID used <a href="http://www.ncbi.nlm.nih.gov/gene" target="_blank"><b>NCBI Entrez Gene IDs</b></a> as primary keys. <BR>
	We mapped <a href="_download/s.cerevisiae-mapped-uniprot.txt" id="all"><b>all</b> <img src="_media/images/linkout.png" border="0" /></a> but <a href="_download/s.cerevisiae-mapped-uniprot-not.txt" id="one"><b>one</b> <img src="_media/images/linkout.png" border="0" /></a> YGD ORF IDs to <a href="http://www.uniprot.org/" target="_blank"><b>UniProtKB IDs</b></a>. Later <label id="all2"><b>491 (490 unique)</b></label> UniProtKB IDs were mapped to Entrez Gene IDs. <BR>
	Our query mapped <b>450</b> UniProtKB IDs to <a href="_download/s.cerevisiae-mapped-entrez.txt"><b>476</b> <img src="_media/images/linkout.png" border="0"/></a> (462 unique) Entrez IDs, while <a href="_download/s.cerevisiae-mapped-entrez-not.csv"><b>40</b> <img src="_media/images/linkout.png" border="0"/></a> UniProtKB IDs were not found to have an Entrez ID pair.<BR>
	During protein mapping we were used the <a href="http://www.uniprot.org/" target="_blank"><b>UniProt.org's ID Mapper</b></a> API.
</div>
<script type="text/javascript">
	$(document).ready(function () {

       	var hoverJorgensen = '<p> This article is about cell size comparison in budding yeast.'
	    + '<i>They determined cell size distributions for the complete set of 6000 Saccharomyces cerevisiae gene deletion strains'
	    + 'and identified 500 abnormally small or large mutants. </i><p>'
	    + '<p><b>Systematic Identification of Pathways That Couple Cell Growth and Division in Yeast</b></p>'
	    + '<p>Paul Jorgensen, Joy L. Nishikawa, Bobby-Joe Breitkreutz, Mike Tyers</p>'
	    + 'Published on 19 July, 2002 in <b>Science</b><BR> <a href="http://www.ncbi.nlm.nih.gov/pubmed/12089449" target="_blank"> <IMG src="_media/images/pubmed_small.png" style="border: 0px;"></a> '
		+ '<a href="http://dx.doi.org/10.1126/science.1070850" target="_blank">doi:10.1126/science.1070850</a>';

		var hoverMoretto = '<p> This article is about a wide performed pharmaco‐epistasis analysis in budding yeast, using drugs mimicking cell size mutations.<p>'
	    + '<p>It contains <b>324</b> out of <b>445</b> Jorgensen\'s gene strains. To this list we added 44 more ribosomal gene strains.</p>'
	    + '<p><b>A pharmaco‐epistasis strategy reveals a new cell size controlling pathway in yeast</b></p>'
		+ '<p>Fabien Moretto, Isabelle Sagot, Bertrand Daignan‐Fornier, Benoît Pinson</p>'
	    + 'Published on 27 September, 2013 in <b>Molecular Systems Biology</b><BR> <a href="http://www.ncbi.nlm.nih.gov/pubmed/24217298" target="_blank"> <IMG src="_media/images/pubmed_small.png" style="border: 0px;"></a> '
		+ '<a href="http://dx.doi.org/10.1038/msb.2013.60" target="_blank">doi:10.1038/msb.2013.60</a>';

		var hoverMorettoMore = '<p> We added 44 new ribosomal proteins: </p> <p><?php print $kipr; ?></p>';

		var hoverDupl = '<p> <B>Duplicated ORF IDs were:</B>:<p>'
		+ '<p>ORF name - Regular name</p>'
	    + '<ul><li><B>'+link("YBL058W","orf")+'</B> - SHP1 // RPB9'
	    + '<li><B>'+link("YBR251W","orf")+'</B> - MRPS5'
	    + '<li><B>'+link("YDR500C","orf")+'</B> - RPL37B'
	    + '<li><B>'+link("YGL218W","orf")+'</B> - (none)'
	    + '<li><B>'+link("YKL138C","orf")+'</B> - MRPL31'
	    + '<li><B>'+link("YNL255C","orf")+'</B> - GIS2'
	    + '<li><B>'+link("YNL315C","orf")+'</B> - ATP11'
	    + '<li><B>'+link("YOR309C","orf")+'</B> - (none)</ul>';

		var hoverCorr = '<p> <B>Corrections were</B>:<p>'
	    + '<ul><li><B>RPB9</B> - '+link("YGL070C","orf")+' - id and name don\'t matched, doubled, SHP1 '
	    + '<li><B>SHP1</B> - '+link("YBL058W","orf")+' - id and name don\'t matched, doubled, RPB9'
	    + '<li><B>RPL37A</B> - '+link("YLR185W","orf")+' - id and name don\'t matched, doubled, RPL35A'
	    + '<li><B>RPL35A</B> - '+link("YDL191W","orf")+' - id and name don\'t matched, doubled, RPL37A</ul>';

		var hoverBiogrid = '<p> BioGRID database is an online interaction repository with data compiled through comprehensive curation efforts.<p>'
	    + '<p>We retrived protein-protein connections from this database in <i>S. cerevisiae</i>, <i>S. pombe</i>, <i>H. sapiens</i> and <i>A. thaliana</i>.</p>'
	    + '<p>Used version <b>3.2.106</b>, updated on 1 December, 2013</p>'
	    + '<a href="http://www.biogird.org/" target="_blank"> Link to BioGRID database</a> ';

		var hoverAll = '<p>488 id from 489 ORF IDs were mapped to 490 unique UniProtKB/Swiss-Prot id. <b>3</b> duplicated UniProt iDs, <b>1</b> duplicated ORF iD were found.</p>'
		+ '<p>Duplicated IDs were: From <b>'+link("YBR084C","orf")+'</b> To '+link("P0CX82","uni")+', '+link("P0CX83","uni")+'<BR>'
		+ 'Duplicated IDs were: From <b>'+link("YBR196C","orf")+'</b> To '+link("Q3E820","uni")+', '+link("Q3E778","uni")+'<BR>'
		+ 'Duplicated IDs were: From <b>'+link("YDL083C","orf")+'</b> To '+link("P0CX51","uni")+', '+link("P0CX52","uni")+'</p>'
		+ '<p>Duplicated IDs were: From '+link("YCR061W","orf")+', '+link("YCR062W","orf")+' To <b>'+link("P25639","uni")+'</b></p>'
		+ '<p><B>Not mapped</B> ORF ID was <b>'+link("YCL060C","orf")+'</b></p>';

		$("#jorgensen").hovercard({
	        detailsHTML: hoverJorgensen,
	        width: 400,
	        cardImgSrc: '_media/images/data_jorgensen.png'
	    });

		$("#moretto").hovercard({
		    detailsHTML: hoverMoretto,
	        width: 400,
	        cardImgSrc: '_media/images/data_moretto.png'
		});

		$("#moretto_more").hovercard({
	        detailsHTML: hoverMorettoMore,
	        width: 400
	    });

		$("#jorg_dupl").hovercard({
	        detailsHTML: hoverDupl,
	        width: 400
	    });

		$("#jorg_corr").hovercard({
	        detailsHTML: hoverCorr,
	        width: 400
	    });

		$("#biogrid").hovercard({
	        detailsHTML: hoverBiogrid,
	        width: 400
	    });

		$("#all").hovercard({
	        detailsHTML: hoverAll,
	        width: 400
	    });

	    $("#all2").hovercard({
	        detailsHTML: hoverAll,
	        width: 400
	    });

	    $("#one").hovercard({
	        detailsHTML: hoverAll,
	        width: 400
	    });

	});
</script>

<div class="img_sp"></div>
<h3>S. pombe / Fisson yeast</h3>
<div class="databox">
	To find orthologs we used <a href="http://www.pombase.org/" target="_blank"><b>PomBase</b></a> manually curated one <i>S. pombe</i> to one <i>S. cerevisiae</i>  ortholog list and <label id="inpara"><a href="http://inparanoid.sbc.su.se/cgi-bin/index.cgi" target="_blank"><b>inParanoid database</b></a></label>.<BR>
</div>
<div class="databox">
	First we investigated the PomBase ortholog lists. <BR>
	We found that from the <b>489</b> <i>S. cerevisiae</i> genes (YGD ORF IDs) <a href="_download/s.pombe-pombase-orthologs.csv"><b>392</b> orthologs <img src="_media/images/linkout.png" border="0" /></a> had an ortholog, while <b>97</b> had no orthologs. <BR>
	These genes had <b>507</b> <i>S. cerevisiae</i> - <i>S. pombe</i> ortholog pairs, from which <a href="_download/s.pombe-unique-pombase.csv"><b>477</b> <img src="_media/images/linkout.png" border="0" /></a> <i>S. pombe</i> were unique. <BR>
	In this point we used <b><a href="http://www.pombase.org/" target="_blank">PomBase Systematic ORF id</a></b> as primary key for <i>S. pombe</i> orthologs.
</div>
<div class="databox">	
	Later we mapped these IDs to UniProtKB IDs to be comparable with inParanoid database, we used <a href="http://www.pombase.org/downloads/data-mappings" target="_blank"><B>PomBase's gp2swiss mappings</B></a>. <BR>
	We mapped the <a href="_download/s.pombe-pombase-orthologs-all-mapping.csv"><b>477</b> <img src="_media/images/linkout.png" border="0" /></a> PomBase ORF IDs to <b>495</b> UniProt IDs, while <a href="_download/s.pombe-unique-uniprot.csv"><b>476</b> <img src="_media/images/linkout.png" border="0" /></a> IDs were unique and <b>7</b> were not found.
</div>
<div class="databox">	
	To retrive connections for <i>S. pombe</i> we mapped UniProt IDs to Entrez Gene IDs  with UniProt.org's ID Mapper API. <BR>
	We mapped all of the <b>476</b> UniProt IDs to <b>539</b> Entrez IDs, while <a href="_download/s.pombe-unique-entrez.csv"><b>470</b> <img src="_media/images/linkout.png" border="0" /></a> IDs were unique.
</div>
<div class="databox">
	Second we made a query from inParanoid. <BR>
	We found from the <b>490</b> <i>S. cerevisiae</i> proteins (UniProtKB IDs) <b>332</b> proteins has an ortholog (<a href="_download/s.pombe-inparanoid-not-contained.csv"><b>158</b> proteins <img src="_media/images/linkout.png" border="0" /></a> were not found). <BR>
	In <i>S. pombe</i> <a href="_download/s.pombe-inparanoid.csv"><b>388</b> (all percent confidence) orthologs <img src="_media/images/linkout.png" border="0" /></a> were found (356 unique UniProt IDs). <BR>
	To retrive connections for <i>S. pombe</i> we mapped all of the <b>356</b> UniProt IDs to <a href="_download/s.pombe-inparanoid-entrez-mapped.csv"><b>370</b> Entrez IDs <img src="_media/images/linkout.png" border="0" /></a> (<b>368</b> unique IDs).
</div>
<script type="text/javascript">
	$(document).ready(function () {

       	var hoverInParanoid = '<p> The Inparanoid program was developed at the Center for Genomics and Bioinformatics to address the need to identify orthologs. '
       	+ 'Homologs that originate from a speciation event are called orthologs and homologs that originate from a gene duplication event are called paralogs. '
       	+ 'If a duplication event predates the speciation event the parlogs are called <b>outparalogs</b>, and they can be present in different species. '
       	+ 'If instead an ortholog undegoes one or several duplication events, the resulting paralogs are called inparalogs, and they are co-orthologs to one or more orthologs in another species. '
       	+ 'Since an outparalog pair ought to have a more diversified function than inparalogs, it is useful to distinguish between the two. Furthermore, clustering inparalogs together allows proper identification of both one-to-one and many-to-many orthology cases.</p>'
		+ 'More information: <a href="http://inparanoid.sbc.su.se/cgi-bin/faq.cgi" target="_blank">inParanoid FAQ</a>';

	 $("#inpara").hovercard({
	        detailsHTML: hoverInParanoid,
	        width: 400
	    });

	});
</script>	

<div class="img_hs"></div>
<h3>H. sapiens / Human</h3>
<div class="databox">
	To find human orthologs we could also use PomBase ortholog list and inParanoid database.<BR>
</div>
<div class="databox">
	We started the investigaton with PomBase ortholog list. This is a manually curated list between <i>S. pombe</i> and <i>H. sapiens</i>.<BR>
	We used for the primary query list the <i>S. pombe</i>'s PomBase orthologs of <i>S. cerevisiae</i>'s genes. <BR>
	We found from the <b>477</b> <i>S. pombe</i> genes (PomBase ORF IDs) <a href="_download/h.sapiens-pombase-orthologs.csv"><b>397</b> orthologs <img src="_media/images/linkout.png" border="0" /></a> (regular name). <BR>
	These proteins had <b>606</b> human orthologs, from which <b>469</b> were unique.
</div>
<div class="databox">
	Later we made a query from inParanoid. <BR>
	We found from the <b>490</b> <i>S. cerevisiae</i> proteins (UniProtKB IDs) <b>243</b> proteins has an orthologs (<a href="_download/h.sapiens-inparanoid-not-contained.csv"><b>247</b> proteins <img src="_media/images/linkout.png" border="0" /></a> were not found). <BR>
	In <i>H. sapiens</i> <a href="_download/h.sapiens-inparanoid.csv"><b>351</b> (all percent confidence) orthologs <img src="_media/images/linkout.png" border="0" /></a> were found (328 unique UniProt IDs). <BR>
	To retrive connections for <i>H. sapiens</i> we mapped <b>321</b> of the <b>328</b> UniProt IDs to <a href="_download/h.sapiens-inparanoid-entrez-mapped.csv"><b>328</b> Entrez IDs <img src="_media/images/linkout.png" border="0" /></a> (<b>326</b> unique IDs, <a href="_download/h.sapiens-inparanoid-entrez-mapped-not.csv"><b>7</b> were not found <img src="_media/images/linkout.png" border="0" /></a>).
</div>

<div class="img_at"></div>
<h3>A. thaliana / Thale cress</h3>
<div class="databox">
	For Arabidopsis we don't had a manually curated ortholog source so we retrieved our query only from inParanoid.
</div>
<div class="databox">
	We found from the <b>490</b> <i>S. cerevisiae</i> proteins (UniProtKB IDs) <b>239</b> proteins has an ortholog (<a href="_download/a.thaliana-inparanoid-not-contained.csv"><b>251</b> proteins <img src="_media/images/linkout.png" border="0" /></a> were not found). <BR>
	In <i>A. thaliana</i> <a href="_download/a.thaliana-inparanoid.csv"><b>783</b> (all percent confidence) orthologs <img src="_media/images/linkout.png" border="0" /></a> were found (738 unique UniProt IDs). <BR>
	To retrive connections for <i>A. thaliana</i> we mapped all of the <b>738</b> UniProt IDs to <a href="_download/a.thaliana-inparanoid-entrez-mapped.csv"><b>759</b> Entrez IDs <img src="_media/images/linkout.png" border="0" /></a> (<b>755</b> unique IDs).
</div>
<div class="databox"><BR><BR><BR><BR></div>