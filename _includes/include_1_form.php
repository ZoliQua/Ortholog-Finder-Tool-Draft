<?php

/* 
Ortholog Project
Include Form
(c) 2014 Dul Zoltan
*/

?>
<div class="text">	
<FORM method="POST" name="bevitel" action="main.php">
<TABLE align=center border=0 cellpadding=7 cellspacing=0>

	<TR id="k0">

		<TD align="center" width="50%"><div class=ctext>Dataset:</div></TD>
		<TD align="center" width="50%"><div class=dtext >
	    	<SELECT name="c" id="value_c">
				<OPTION value="zero">(choose)</OPTION>
				<OPTION value="one">One species</OPTION>
				<OPTION value="all">Overview</OPTION>
	 		</SELECT> &nbsp;</div>
	 	</TD>

	</TR>

	<TR id="k1">

		<TD align="center" width="50%"><div class=ctext>Species: </div></TD>
		<TD align="center" width="50%"><div class=dtext >
	    	<SELECT name="q" id="value_q">
				<OPTION value="zero">(choose)</OPTION>
				<OPTION value="sc">S. cerevisiae</OPTION>
				<OPTION value="sp">S. pombe</OPTION>
				<OPTION value="hs">H. sapiens</OPTION>
				<OPTION value="dm">D. melanogaster</OPTION>
				<OPTION value="at">A. thaliana</OPTION>
	 		</SELECT> &nbsp;</div>
	 	</TD>

	</TR>

	<TR id="k2"> 

		<TD align="center" width="50%"><div class=ctext>Query type: </div></TD>
		<TD align="center" width="50%"><div class=dtext >
	    	<SELECT name="p" id="value_p">
				<OPTION value="zero">(choose)</OPTION>
				<OPTION value="all">(1) all rows</OPTION>
				<OPTION value="orth">(2) all fields in the row has an ortholog</OPTION>
				<OPTION value="path">(3) above + has pathway</OPTION>
				<OPTION value="size_mut1">(4a) above (3) + size mutant start & one size mutant in the row</OPTION>
				<OPTION value="size_mut2">(4b) above (3) + size mutant start & two size mutant in the row</OPTION>
				<OPTION value="size_mut3">(4c) above (2) + size mutant start & one size mutant in the row</OPTION>
				<OPTION value="size_mut4">(4d) above (2) + size mutant start & two size mutant in the row</OPTION>
				<OPTION value="size_mut5">(4e) above (3) + all in the same</OPTION>
				<OPTION value="size_mut6">(4f) above experiment - for Result 2</OPTION>
				<OPTION value="same">(5) above (4b) + same pathway</OPTION>
	 		</SELECT> &nbsp;</div>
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
