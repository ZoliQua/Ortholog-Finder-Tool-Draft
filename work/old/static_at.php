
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
      <li><a href='main2.php?mit=query'>QUERY</a></li>      
      <li><a href='main2.php?mit=stat'>STATISTICS</a></li>    
      <li><a href='main2.php?mit=data'>DATA METHODS</a></li>
      <li><a href='main2.php?mit=source'>REFERENCES</a></li>  
      <li><a href='main2.php?mit=about'>ABOUT US</a></li>     
    </ul>
    </div>
  </div>
  </div>
  
<div id="main-content">
<h2><a href name='zero'></a>QUERY for Ortholog Project</h2>
<div id="center"><H1>Arabidopsis thaliana Orthologs</H1>
 <BR>
 <div id="cy_box">
   <div id="cy"></div>
</div>

 <BR>
<table cellpadding="0" cellspacing="0" border="0" class="display" id="research">
  <thead>
    <tr>
        <th width="5.88235294118%">A.thaliana <BR> (UniProt id)</th>
    <th width="5.88235294118%">Type</th>
    <th width="5.88235294118%">BC (ins)</th>
    <th width="5.88235294118%">BC (all)</th>
    <th width="5.88235294118%">CC (ins)</th>
    <th width="5.88235294118%">CC (all)</th>
    <th width="5.88235294118%">Ints (ins)</th>
    <th width="5.88235294118%">Ints (all)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">D.melanogaster <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">S.cerevisiae <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">S.pombe <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">H.sapiens <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    </tr>
  </thead>
  <tbody>
    
  </tbody>
  <tfoot>
    <tr>
    <th width="5.88235294118%">A.thaliana <BR> (UniProt id)</th>
    <th width="5.88235294118%">Type</th>
    <th width="5.88235294118%">BC (ins)</th>
    <th width="5.88235294118%">BC (all)</th>
    <th width="5.88235294118%">CC (ins)</th>
    <th width="5.88235294118%">CC (all)</th>
    <th width="5.88235294118%">Ints (ins)</th>
    <th width="5.88235294118%">Ints (all)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">D.melanogaster <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">S.cerevisiae <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">S.pombe <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">H.sapiens <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    </tr>
  </tfoot>
</table>

<script type="text/javascript">

    $('#cy').cytoscape({
    layout: {
      name: 'circle',
      liveUpdate: true,
      hideEdgesOnViewport: true,
      hideLabelsOnViewport: true
    },

    style: cytoscape.stylesheet()
      .selector('node')
        .css({
          'shape': 'data(faveShape)',
          'width': 'mapData(weight, 60, 90, 30, 60)',
          'content': 'data(regular)',
          'text-valign': 'center',
          'text-outline-width': 2,
          'text-outline-color': '#F5A45D',
          'background-color': '#6FB1FC',
          'color': '#777'
        })
      .selector(':selected')
        .css({
          'border-width': 5,
          'border-color': '#888888'
        })
      .selector('edge')
        .css({
          'width': 'mapData(strength, 70, 100, 2, 6)',
          'target-arrow-shape': 'triangle',
          'source-arrow-shape': 'circle',
          'line-color': 'data(faveColor)',
          'source-arrow-color': 'data(faveColor)',
          'target-arrow-color': 'data(faveColor)'
        })
      .selector('edge.questionable')
        .css({
          'line-style': 'dotted',
          'target-arrow-shape': 'diamond'
        })
      .selector('.faded')
        .css({
          'opacity': 0.25,
          'text-opacity': 0
        }),

    "elements" : {
      "nodes" : [ {
        "data" : {
          "id" : "140",
          "selected" : false,
          "regular" : "PP2AA1",
          "shared_name" : "Q38845",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 140,
          "name" : "Q38845"
        }
      }, {
        "data" : {
          "id" : "139",
          "selected" : false,
          "regular" : "PIN1",
          "shared_name" : "Q9C6B8",
          "Type" : "GO Size",
          "SUID" : 139,
          "name" : "Q9C6B8"
        }
      }, {
        "data" : {
          "id" : "138",
          "selected" : false,
          "regular" : "PIN2",
          "shared_name" : "Q9LU77",
          "Type" : "GO Size",
          "SUID" : 138,
          "name" : "Q9LU77"
        }
      }, {
        "data" : {
          "id" : "137",
          "selected" : false,
          "regular" : "ABCB19",
          "shared_name" : "Q9LJX0",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 137,
          "name" : "Q9LJX0"
        }
      }, {
        "data" : {
          "id" : "136",
          "selected" : true,
          "regular" : "FKBP42",
          "shared_name" : "Q9LDC0",
          "Type" : "FIRST",
          "SUID" : 136,
          "name" : "Q9LDC0"
        }
      }, {
        "data" : {
          "id" : "135",
          "selected" : false,
          "regular" : "ABCB1",
          "shared_name" : "Q9ZR72",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 135,
          "name" : "Q9ZR72"
        }
      }, {
        "data" : {
          "id" : "134",
          "selected" : false,
          "regular" : "FZR1",
          "shared_name" : "Q8VZS9",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 134,
          "name" : "Q8VZS9"
        }
      }, {
        "data" : {
          "id" : "133",
          "selected" : false,
          "regular" : "ACL5",
          "shared_name" : "Q9S7X6",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 133,
          "name" : "Q9S7X6"
        }
      }, {
        "data" : {
          "id" : "132",
          "selected" : false,
          "regular" : "PID",
          "shared_name" : "O64682",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 132,
          "name" : "O64682"
        }
      }, {
        "data" : {
          "id" : "131",
          "selected" : false,
          "regular" : "CESA3",
          "shared_name" : "Q941L0",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 131,
          "name" : "Q941L0"
        }
      }, {
        "data" : {
          "id" : "130",
          "selected" : false,
          "regular" : "ASF1A",
          "shared_name" : "Q9C9M6",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 130,
          "name" : "Q9C9M6"
        }
      }, {
        "data" : {
          "id" : "129",
          "selected" : false,
          "regular" : "T5P19_20",
          "shared_name" : "Q9LY03",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 129,
          "name" : "Q9LY03"
        }
      }, {
        "data" : {
          "id" : "128",
          "selected" : false,
          "regular" : "PHO1-H4",
          "shared_name" : "Q6R8G6",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 128,
          "name" : "Q6R8G6"
        }
      }, {
        "data" : {
          "id" : "127",
          "selected" : false,
          "regular" : "HSL1",
          "shared_name" : "Q9SGP2",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 127,
          "name" : "Q9SGP2"
        }
      }, {
        "data" : {
          "id" : "126",
          "selected" : false,
          "regular" : "SUVH8",
          "shared_name" : "Q9C5P0",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 126,
          "name" : "Q9C5P0"
        }
      }, {
        "data" : {
          "id" : "125",
          "selected" : false,
          "regular" : "ACLA-1",
          "shared_name" : "F4I5V8",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 125,
          "name" : "F4I5V8"
        }
      }, {
        "data" : {
          "id" : "124",
          "selected" : false,
          "regular" : "BAM2",
          "shared_name" : "Q9M2Z1",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 124,
          "name" : "Q9M2Z1"
        }
      }, {
        "data" : {
          "id" : "123",
          "selected" : false,
          "regular" : "At3g08680",
          "shared_name" : "Q9C9Y8",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 123,
          "name" : "Q9C9Y8"
        }
      }, {
        "data" : {
          "id" : "122",
          "selected" : false,
          "regular" : "At2g26730",
          "shared_name" : "O48788",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 122,
          "name" : "O48788"
        }
      }, {
        "data" : {
          "id" : "121",
          "selected" : false,
          "regular" : "ASF1B",
          "shared_name" : "Q9LS09",
          "Type" : "GO Size, 5-OrthologDB",
          "SUID" : 121,
          "name" : "Q9LS09"
        }
      }, {
        "data" : {
          "id" : "120",
          "selected" : false,
          "regular" : "PIN7",
          "shared_name" : "A8MQX0",
          "Type" : "GO Size",
          "SUID" : 120,
          "name" : "A8MQX0"
        }
      }, {
        "data" : {
          "id" : "119",
          "selected" : false,
          "regular" : "PIN7",
          "shared_name" : "Q940Y5",
          "Type" : "GO Size",
          "SUID" : 119,
          "name" : "Q940Y5"
        }
      }, {
        "data" : {
          "id" : "118",
          "selected" : false,
          "regular" : "FLA8",
          "shared_name" : "O22126",
          "Type" : "GO Size",
          "SUID" : 118,
          "name" : "O22126"
        }
      }, {
        "data" : {
          "id" : "117",
          "selected" : false,
          "regular" : "TCP9",
          "shared_name" : "O64647",
          "Type" : "GO Size",
          "SUID" : 117,
          "name" : "O64647"
        }
      }, {
        "data" : {
          "id" : "116",
          "selected" : false,
          "regular" : "BON1",
          "shared_name" : "Q941L3",
          "Type" : "GO Size",
          "SUID" : 116,
          "name" : "Q941L3"
        }
      }, {
        "data" : {
          "id" : "115",
          "selected" : false,
          "regular" : "GDCST",
          "shared_name" : "O65396",
          "Type" : "GO Size",
          "SUID" : 115,
          "name" : "O65396"
        }
      }, {
        "data" : {
          "id" : "114",
          "selected" : false,
          "regular" : "CTL1",
          "shared_name" : "Q9MA41",
          "Type" : "GO Size",
          "SUID" : 114,
          "name" : "Q9MA41"
        }
      }, {
        "data" : {
          "id" : "113",
          "selected" : false,
          "regular" : "At1g04680",
          "shared_name" : "Q940Q1",
          "Type" : "GO Size",
          "SUID" : 113,
          "name" : "Q940Q1"
        }
      }, {
        "data" : {
          "id" : "112",
          "selected" : false,
          "regular" : "TRN2",
          "shared_name" : "Q9FIQ5",
          "Type" : "GO Size",
          "SUID" : 112,
          "name" : "Q9FIQ5"
        }
      }, {
        "data" : {
          "id" : "111",
          "selected" : false,
          "regular" : "WAT1",
          "shared_name" : "Q94AP3",
          "Type" : "GO Size",
          "SUID" : 111,
          "name" : "Q94AP3"
        }
      }, {
        "data" : {
          "id" : "110",
          "selected" : false,
          "regular" : "F12F1.3",
          "shared_name" : "O65369",
          "Type" : "GO Size",
          "SUID" : 110,
          "name" : "O65369"
        }
      }, {
        "data" : {
          "id" : "109",
          "selected" : false,
          "regular" : "At3g23130",
          "shared_name" : "C0SVC6",
          "Type" : "GO Size",
          "SUID" : 109,
          "name" : "C0SVC6"
        }
      }, {
        "data" : {
          "id" : "108",
          "selected" : false,
          "regular" : "SUP",
          "shared_name" : "Q38895",
          "Type" : "GO Size",
          "SUID" : 108,
          "name" : "Q38895"
        }
      }, {
        "data" : {
          "id" : "107",
          "selected" : false,
          "regular" : "NAC036",
          "shared_name" : "F4IME8",
          "Type" : "GO Size",
          "SUID" : 107,
          "name" : "F4IME8"
        }
      }, {
        "data" : {
          "id" : "106",
          "selected" : false,
          "regular" : "At2g17040",
          "shared_name" : "Q9ASV8",
          "Type" : "GO Size",
          "SUID" : 106,
          "name" : "Q9ASV8"
        }
      }, {
        "data" : {
          "id" : "105",
          "selected" : false,
          "regular" : "APG",
          "shared_name" : "Q9LU14",
          "Type" : "GO Size",
          "SUID" : 105,
          "name" : "Q9LU14"
        }
      }, {
        "data" : {
          "id" : "104",
          "selected" : false,
          "regular" : "ROPGEF1",
          "shared_name" : "Q93ZY2",
          "Type" : "GO Size",
          "SUID" : 104,
          "name" : "Q93ZY2"
        }
      }, {
        "data" : {
          "id" : "103",
          "selected" : false,
          "regular" : "IAA7",
          "shared_name" : "F4J2U7",
          "Type" : "GO Size",
          "SUID" : 103,
          "name" : "F4J2U7"
        }
      }, {
        "data" : {
          "id" : "102",
          "selected" : false,
          "regular" : "IAA7",
          "shared_name" : "Q38825",
          "Type" : "GO Size",
          "SUID" : 102,
          "name" : "Q38825"
        }
      }, {
        "data" : {
          "id" : "101",
          "selected" : false,
          "regular" : "T19L5_100",
          "shared_name" : "Q9FY96",
          "Type" : "GO Size",
          "SUID" : 101,
          "name" : "Q9FY96"
        }
      }, {
        "data" : {
          "id" : "100",
          "selected" : false,
          "regular" : "At1g70940",
          "shared_name" : "Q0WV81",
          "Type" : "GO Size",
          "SUID" : 100,
          "name" : "Q0WV81"
        }
      }, {
        "data" : {
          "id" : "99",
          "selected" : false,
          "regular" : "PIN3",
          "shared_name" : "Q9S7Z8",
          "Type" : "GO Size",
          "SUID" : 99,
          "name" : "Q9S7Z8"
        }
      }, {
        "data" : {
          "id" : "98",
          "selected" : false,
          "regular" : "At2g05790",
          "shared_name" : "F4IHD3",
          "Type" : "GO Size",
          "SUID" : 98,
          "name" : "F4IHD3"
        }
      }, {
        "data" : {
          "id" : "97",
          "selected" : false,
          "regular" : "At2g05790",
          "shared_name" : "Q9SHZ2",
          "Type" : "GO Size",
          "SUID" : 97,
          "name" : "Q9SHZ2"
        }
      }, {
        "data" : {
          "id" : "96",
          "selected" : false,
          "regular" : "GPAT4",
          "shared_name" : "Q9LMM0",
          "Type" : "GO Size",
          "SUID" : 96,
          "name" : "Q9LMM0"
        }
      }, {
        "data" : {
          "id" : "95",
          "selected" : false,
          "regular" : "PDF2.3",
          "shared_name" : "Q9ZUL7",
          "Type" : "GO Size",
          "SUID" : 95,
          "name" : "Q9ZUL7"
        }
      }, {
        "data" : {
          "id" : "94",
          "selected" : false,
          "regular" : "At1g48350",
          "shared_name" : "Q0WWC5",
          "Type" : "GO Size",
          "SUID" : 94,
          "name" : "Q0WWC5"
        }
      }, {
        "data" : {
          "id" : "93",
          "selected" : false,
          "regular" : "RPL18",
          "shared_name" : "Q9SX68",
          "Type" : "GO Size",
          "SUID" : 93,
          "name" : "Q9SX68"
        }
      }, {
        "data" : {
          "id" : "92",
          "selected" : false,
          "regular" : "PIN4",
          "shared_name" : "Q8RWZ6",
          "Type" : "GO Size",
          "SUID" : 92,
          "name" : "Q8RWZ6"
        }
      }, {
        "data" : {
          "id" : "91",
          "selected" : false,
          "regular" : "NAC081",
          "shared_name" : "Q9C598",
          "Type" : "GO Size",
          "SUID" : 91,
          "name" : "Q9C598"
        }
      }, {
        "data" : {
          "id" : "90",
          "selected" : false,
          "regular" : "GTL1",
          "shared_name" : "Q9C882",
          "Type" : "GO Size",
          "SUID" : 90,
          "name" : "Q9C882"
        }
      }, {
        "data" : {
          "id" : "89",
          "selected" : false,
          "regular" : "At5g42350",
          "shared_name" : "Q9FII2",
          "Type" : "GO Size",
          "SUID" : 89,
          "name" : "Q9FII2"
        }
      }, {
        "data" : {
          "id" : "88",
          "selected" : false,
          "regular" : "TCP20",
          "shared_name" : "Q9LSD5",
          "Type" : "GO Size",
          "SUID" : 88,
          "name" : "Q9LSD5"
        }
      }, {
        "data" : {
          "id" : "87",
          "selected" : false,
          "regular" : "MT3",
          "shared_name" : "F4IYQ2",
          "Type" : "GO Size",
          "SUID" : 87,
          "name" : "F4IYQ2"
        }
      }, {
        "data" : {
          "id" : "86",
          "selected" : false,
          "regular" : "MT3",
          "shared_name" : "O22433",
          "Type" : "GO Size",
          "SUID" : 86,
          "name" : "O22433"
        }
      }, {
        "data" : {
          "id" : "85",
          "selected" : false,
          "regular" : "JP650",
          "shared_name" : "P92990",
          "Type" : "GO Size",
          "SUID" : 85,
          "name" : "P92990"
        }
      }, {
        "data" : {
          "id" : "84",
          "selected" : false,
          "regular" : "At1g70370",
          "shared_name" : "Q0WV83",
          "Type" : "GO Size",
          "SUID" : 84,
          "name" : "Q0WV83"
        }
      }, {
        "data" : {
          "id" : "83",
          "selected" : false,
          "regular" : "F7J8_70",
          "shared_name" : "Q9LFC7",
          "Type" : "GO Size",
          "SUID" : 83,
          "name" : "Q9LFC7"
        }
      }, {
        "data" : {
          "id" : "82",
          "selected" : false,
          "regular" : "ACLA-1",
          "shared_name" : "Q9SGY2",
          "Type" : "GO Size",
          "SUID" : 82,
          "name" : "Q9SGY2"
        }
      }, {
        "data" : {
          "id" : "81",
          "selected" : false,
          "regular" : "LRR-RLK",
          "shared_name" : "C0LGM8",
          "Type" : "GO Size",
          "SUID" : 81,
          "name" : "C0LGM8"
        }
      }, {
        "data" : {
          "id" : "80",
          "selected" : false,
          "regular" : "XTH4",
          "shared_name" : "Q39099",
          "Type" : "GO Size",
          "SUID" : 80,
          "name" : "Q39099"
        }
      }, {
        "data" : {
          "id" : "79",
          "selected" : false,
          "regular" : "COB",
          "shared_name" : "Q94KT8",
          "Type" : "GO Size",
          "SUID" : 79,
          "name" : "Q94KT8"
        }
      }, {
        "data" : {
          "id" : "78",
          "selected" : false,
          "regular" : "SPL15",
          "shared_name" : "Q9M2Q6",
          "Type" : "GO Size",
          "SUID" : 78,
          "name" : "Q9M2Q6"
        }
      }, {
        "data" : {
          "id" : "77",
          "selected" : false,
          "regular" : "LRR-RLK",
          "shared_name" : "C0LGL2",
          "Type" : "GO Size",
          "SUID" : 77,
          "name" : "C0LGL2"
        }
      }, {
        "data" : {
          "id" : "76",
          "selected" : false,
          "regular" : "At1g75680",
          "shared_name" : "Q8LCP6",
          "Type" : "GO Size",
          "SUID" : 76,
          "name" : "Q8LCP6"
        }
      }, {
        "data" : {
          "id" : "75",
          "selected" : false,
          "regular" : "At5g57090",
          "shared_name" : "Q67YW0",
          "Type" : "GO Size",
          "SUID" : 75,
          "name" : "Q67YW0"
        }
      }, {
        "data" : {
          "id" : "74",
          "selected" : false,
          "regular" : "AUX1",
          "shared_name" : "Q96247",
          "Type" : "GO Size",
          "SUID" : 74,
          "name" : "Q96247"
        }
      }, {
        "data" : {
          "id" : "73",
          "selected" : false,
          "regular" : "ERABP1",
          "shared_name" : "P33487",
          "Type" : "GO Size",
          "SUID" : 73,
          "name" : "P33487"
        }
      }, {
        "data" : {
          "id" : "72",
          "selected" : false,
          "regular" : "At5g48900",
          "shared_name" : "Q93WF1",
          "Type" : "GO Size",
          "SUID" : 72,
          "name" : "Q93WF1"
        }
      } ],
      "edges" : [ {
        "data" : {
          "id" : "144",
          "source" : "140",
          "target" : "139",
          "selected" : false,
          "EdgeBetweenness" : 4.0,
          "SUID" : 144,
          "name" : "Q38845 (pp) Q9C6B8",
          "interaction" : "pp",
          "shared_name" : "Q38845 (pp) Q9C6B8",
          "shared_interaction" : "pp"
        }
      }, {
        "data" : {
          "id" : "143",
          "source" : "140",
          "target" : "138",
          "selected" : false,
          "EdgeBetweenness" : 4.0,
          "SUID" : 143,
          "name" : "Q38845 (pp) Q9LU77",
          "interaction" : "pp",
          "shared_name" : "Q38845 (pp) Q9LU77",
          "shared_interaction" : "pp"
        }
      }, {
        "data" : {
          "id" : "142",
          "source" : "137",
          "target" : "136",
          "selected" : false,
          "EdgeBetweenness" : 4.0,
          "SUID" : 142,
          "name" : "Q9LJX0 (pp) Q9LDC0",
          "interaction" : "pp",
          "shared_name" : "Q9LJX0 (pp) Q9LDC0",
          "shared_interaction" : "pp"
        }
      }, {
        "data" : {
          "id" : "141",
          "source" : "135",
          "target" : "136",
          "selected" : false,
          "EdgeBetweenness" : 4.0,
          "SUID" : 141,
          "name" : "Q9ZR72 (pp) Q9LDC0",
          "interaction" : "pp",
          "shared_name" : "Q9ZR72 (pp) Q9LDC0",
          "shared_interaction" : "pp"
        }
      } ]
    },

    ready: function(){
      window.cy = this;

      //cy.elements().unselectify();

      cy.on('select', 'node', function(e){
        var node = e.cyTarget; 
        var neighborhood = node.neighborhood().add(node);
        
        cy.elements().addClass('faded');
        neighborhood.removeClass('faded');

        $( "#cy_info" ).html(node.data('content'));

      });

      cy.on('tap', 'node', function(e){
        
        cy.nodes("*").unselect();
        var node = e.cyTarget; 
        var neighborhood = node.neighborhood().add(node);
        
        cy.elements().addClass('faded');
        neighborhood.removeClass('faded');

        $( "#cy_info" ).html("Selected Node "+ node.data("name") +"<BR>BetweennessCentrality :: " + node.data("BetweennessCentrality"));

      });

      cy.on('tap', 'edge', function(e){

        cy.nodes("*").unselect();
        var edge = e.cyTarget;
        var neighborhood = edge.connectedNodes().add(edge);
        
        cy.elements().addClass('faded');
        neighborhood.removeClass('faded');

        $( "#cy_info" ).html("Source: " + cy.elements("node#" + edge.data('source')).data('name') + ", Target: " + edge.data('target'));

      });
      
      cy.on('tap', function(e){
        if( e.cyTarget === cy ){
          cy.elements().removeClass('faded');
          cy.nodes("*").unselect();
        }
      });

      $(document).ready(function() {  

      }); 

    }
  });
  $('#cy').cytoscapePanzoom({
      // options go here
  });

//$( "#goni" ).click(function() { cy.elements("node[name = 'Q38845']").select(); });

</script>

<p>Download as <a href="_includes/download.php?file=_query/jsonquery_140708_084207_93.txt"> CSV file</A>.</p>
<script type="text/javascript">

$(document).ready(function() {
    $('#research').dataTable( {
        "bProcessing": true,
      "bJQueryUI": true,
    //"sDom":'T<"clear">',
    "sPaginationType": "full_numbers",
    //"sDom": 'T<"fg-toolbar ui-widget-header ui-corner-tl ui-corner-tr ui-helper-clearfix"lfr>t<"fg-toolbar ui-widget-header ui-corner-bl ui-corner-br ui-helper-clearfix"ip>',
        "aLengthMenu": [[10, 20, 50, 100, 200, 300, 400, 3000], [10, 20, 50, 100, 200, 300, 400, 3000]],
        "sAjaxSource": '_query/jsonquery_140708_084207_93.txt'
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