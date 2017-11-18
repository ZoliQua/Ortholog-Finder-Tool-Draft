<?php

/* 
Ortholog Project
Include Form
(c) 2014 Dul Zoltan
*/

/*	
	$va értékek
	k0		q			comparing or overview				zero/two/all 			q1
	k1		h			comparing							zero/pom/hsa/tha/dma			
	k2		p			ortholog list						zero/all/pombase 		q2
	k21		db1			inParanoid thershold				zero/100/90/80
	k3 		more_int 	nr of ints display					0/1
	k3 		more_bcc 	cc & bcc display					0/1
	k3 		more_jorg 	show jorg & more_jorg				0/1
	k4 		a 	 		active links & coloring				zero/none/all
	
*/ 
session_unset(); 
	?>
<div class="text">	
<FORM method="POST" name="bevitel" action="main.php">
<TABLE align=center border=0 cellpadding=7 cellspacing=0>
	<TR id="k0">

		<TD align="center" width="50%"><div class=ctext>I would like to </div></TD>
		<TD align="center" width="50%"><div class=dtext >
	    	<SELECT name="q" id="value_q">
				<OPTION value="zero">(choose)</OPTION>
				<OPTION value="two">compare S. cerevisiae and an another organism</OPTION>
				<OPTION value="all">overview all the organism in the database</OPTION>
	 		</SELECT> &nbsp; <span class="question" id="q1">?</span></div>
	 	</TD>

	</TR>
	<TR id="k1" style="display: none;">

		<TD align="center" width="50%"><div class=ctext>Comparing </div></TD>
		<TD align="center" width="50%"><div class=dtext >
	    	<SELECT name="h" id="value_h">
				<OPTION value="zero">(choose)</OPTION>
				<OPTION value="pom">S. cerevisiae and S. pombe </OPTION>
				<OPTION value="hsa">S. cerevisiae and H. sapiens</OPTION>
				<OPTION value="tha">S. cerevisiae and A. thaliana</OPTION>
				<OPTION value="dma">S. cerevisiae and D. melanogaster</OPTION>
	 		</SELECT></div>
	 	</TD>

	</TR>
	<TR id="k2" style="display: none;">

		<TD align="center" width="50%"><div class=ctext>Ortholog list</div></TD>
		<TD align="center" width="50%"><div class=dtext >
	    	<SELECT name="p" id="value_p">
				<OPTION value="zero">(choose)</OPTION>
				<OPTION value="all">from all available databases</OPTION>
				<OPTION value="pombase">from PomBase and inParanoid only</OPTION>
	 		</SELECT> &nbsp; <span class="question" id="q2">?</span></div>
	 	</TD>

	</TR>
	<TR id="k21" style="display: none;">

		<TD align="center" width="50%"><div class=ctext>inParanoid threshold</div></TD>
		<TD align="center" width="50%"><div class=dtext >
	    	<SELECT name="db1" id="value_db1">
				<OPTION value="zero">(choose)</OPTION>
				<OPTION value="100">only 100%</OPTION>
				<OPTION value="90">90% and more</OPTION>
				<OPTION value="80">80% and more</OPTION>
	 		</SELECT></div>
	 	</TD>

	</TR>
	<TR id="k3">

		<TD align="center" width="50%" style="vertical-align: top; ">
			<div class=ctext>S. cerevisiae information</div>
			<div class=ctext></div>
		</TD>
		<TD align="center" width="50%"><div class=dtext>
	    	<INPUT type="checkbox" name="more_int" value="1">Numbers of interactions <BR>
	    	<INPUT type="checkbox" name="more_bcc" value="1">Closeness & betweenness centrality values<BR>
	    	<INPUT type="checkbox" name="more_jorg" value="1">Show Jorgensen et al. (2002) and Moretto et al. (2013)
	 	</TD>

	</TR>
    <TR id="k4">

    	<TD align="center" width="50%" style="vertical-align: top;"><div class=ctext>Display active links & coloring</div></TD>
    	<TD align="center" width="50%"><div class=dtext>
	    	<SELECT name="a" id="value_a" >
				<OPTION value="zero">(choose)</OPTION>
		  		<OPTION value="none">none</OPTION>
		  		<OPTION value="all">always when available</OPTION>
			</SELECT></div>
     	</TD>

    </TR>
    <TR id="k50">

    	<TD align="center" width="50%" style="vertical-align: top;"><div class=ctext>Filter result to specific IDs?</div></TD>
    	<TD align="center" width="50%"><div class=dtext>
	    	<SELECT name="t" id="value_t" >
		  		<OPTION value="no">No</OPTION>
		  		<OPTION value="yes">Yes</OPTION>
			</SELECT></div>
     	</TD>

    </TR>
        <TR id="k51" style="display: none;">

    	<TD align="center" width="50%" style="vertical-align: top;"><div class=ctext>Specific IDs</div></TD>
    	<TD align="center" width="50%">
    		<div class=dtext>
	    	<TEXTAREA name="txt" id="value_txt" rows="15" cols="45"></TEXTAREA><BR>
	    	<I>sparate your protein names with ENTER</I>
	   		</div>
     	</TD>

    </TR>
    <TR>
    	<TD align="center" width="50%" colspan=2>
    		<div style="text-align: center;"><INPUT type="submit" name="kuld" value="  GO  "></div>
    	</TD>
    </TR>
</TABLE>
</FORM>
</div>
<script type="text/javascript">

// k0 query protein list

$( "#value_q" ).change(function () {

			if ($("#value_q").val() == "two") {
				$("#k1").show();
			} 

			else {
		    	$("#k1").hide();
			}

			})
		  .change();

$( "#value_t" ).change(function () {

			if ($("#value_t").val() == "yes") {
				$("#k51").show();
			} 

			else {
		    	$("#k51").hide();
			}

			})
		  .change();

// span question box k3

$(document).ready(function () {
	$("span#q1")
		.hover(function () {
			$(this).append('<div class="tooltip"><p>Currently you can choose between an overview, when all of the four species can be investigated in a huge table, and a one-to-one comparing table.</p></div>');
			}, 
		function () {
			$("div.tooltip").remove();
		}),
	$("span#q2")
		.hover(function () {
			$(this).append('<div class="tooltip"><p>Currently available databases: <BR> <UL class="lista_normal"><LI>PomBase Ortholog lists<LI>inParanoid<LI>OrthoMCL<LI>HomoloGene</UL></p></div>');
			}, 
		function () {
			$("div.tooltip").remove();
		});
});

</script>