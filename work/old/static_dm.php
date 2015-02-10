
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
<div id="center"><H1>Drosophila melanogaster Orthologs</H1>
 <BR>
 <div id="cy_box">
   <div id="cy"></div>
</div>

 <BR>
<table cellpadding="0" cellspacing="0" border="0" class="display" id="research">
  <thead>
    <tr>
        <th width="5.88235294118%">D.melanogaster <BR> (UniProt id)</th>
    <th width="5.88235294118%">Type</th>
    <th width="5.88235294118%">BC (ins)</th>
    <th width="5.88235294118%">BC (all)</th>
    <th width="5.88235294118%">CC (ins)</th>
    <th width="5.88235294118%">CC (all)</th>
    <th width="5.88235294118%">Ints (ins)</th>
    <th width="5.88235294118%">Ints (all)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">A.thaliana <BR> (UniProt id)</th>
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
    <th width="5.88235294118%">D.melanogaster <BR> (UniProt id)</th>
    <th width="5.88235294118%">Type</th>
    <th width="5.88235294118%">BC (ins)</th>
    <th width="5.88235294118%">BC (all)</th>
    <th width="5.88235294118%">CC (ins)</th>
    <th width="5.88235294118%">CC (all)</th>
    <th width="5.88235294118%">Ints (ins)</th>
    <th width="5.88235294118%">Ints (all)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">A.thaliana <BR> (UniProt id)</th>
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
        "id" : "2187",
        "selected" : false,
        "regular" : "Ect4",
        "shared_name" : "Q6IDD9",
        "Type" : "BJORKLUND",
        "SUID" : 2187,
        "name" : "Q6IDD9"
      }
    }, {
      "data" : {
        "id" : "2186",
        "selected" : false,
        "regular" : "sec5",
        "shared_name" : "Q9VQQ9",
        "Type" : "",
        "SUID" : 2186,
        "name" : "Q9VQQ9"
      }
    }, {
      "data" : {
        "id" : "2185",
        "selected" : false,
        "regular" : "Cdc27",
        "shared_name" : "Q9VS37",
        "Type" : "BJORKLUND",
        "SUID" : 2185,
        "name" : "Q9VS37"
      }
    }, {
      "data" : {
        "id" : "2184",
        "selected" : false,
        "regular" : "Mer",
        "shared_name" : "Q24564",
        "Type" : "",
        "SUID" : 2184,
        "name" : "Q24564"
      }
    }, {
      "data" : {
        "id" : "2183",
        "selected" : false,
        "regular" : "hiw",
        "shared_name" : "Q9NB71",
        "Type" : "BJORKLUND",
        "SUID" : 2183,
        "name" : "Q9NB71"
      }
    }, {
      "data" : {
        "id" : "2182",
        "selected" : false,
        "regular" : "CG3098",
        "shared_name" : "Q9VQI5",
        "Type" : "BJORKLUND",
        "SUID" : 2182,
        "name" : "Q9VQI5"
      }
    }, {
      "data" : {
        "id" : "2181",
        "selected" : false,
        "regular" : "pUf68",
        "shared_name" : "Q8T6B9",
        "Type" : "BJORKLUND",
        "SUID" : 2181,
        "name" : "Q8T6B9"
      }
    }, {
      "data" : {
        "id" : "2180",
        "selected" : false,
        "regular" : "RpS20",
        "shared_name" : "P55828",
        "Type" : "BJORKLUND",
        "SUID" : 2180,
        "name" : "P55828"
      }
    }, {
      "data" : {
        "id" : "2179",
        "selected" : false,
        "regular" : "CG10721",
        "shared_name" : "Q9VIP2",
        "Type" : "",
        "SUID" : 2179,
        "name" : "Q9VIP2"
      }
    }, {
      "data" : {
        "id" : "2178",
        "selected" : false,
        "regular" : "hpo",
        "shared_name" : "Q8T0S6",
        "Type" : "",
        "SUID" : 2178,
        "name" : "Q8T0S6"
      }
    }, {
      "data" : {
        "id" : "2177",
        "selected" : false,
        "regular" : "CG12081",
        "shared_name" : "Q9W3D5",
        "Type" : "",
        "SUID" : 2177,
        "name" : "Q9W3D5"
      }
    }, {
      "data" : {
        "id" : "2176",
        "selected" : false,
        "regular" : "mri",
        "shared_name" : "Q0E8K5",
        "Type" : "",
        "SUID" : 2176,
        "name" : "Q0E8K5"
      }
    }, {
      "data" : {
        "id" : "2175",
        "selected" : false,
        "regular" : "Bub1",
        "shared_name" : "Q9VMS5",
        "Type" : "",
        "SUID" : 2175,
        "name" : "Q9VMS5"
      }
    }, {
      "data" : {
        "id" : "2174",
        "selected" : false,
        "regular" : "Sec24AB",
        "shared_name" : "A1Z813",
        "Type" : "",
        "SUID" : 2174,
        "name" : "A1Z813"
      }
    }, {
      "data" : {
        "id" : "2173",
        "selected" : false,
        "regular" : "PPYR1",
        "shared_name" : "Q9VXX1",
        "Type" : "",
        "SUID" : 2173,
        "name" : "Q9VXX1"
      }
    }, {
      "data" : {
        "id" : "2172",
        "selected" : false,
        "regular" : "CG15067",
        "shared_name" : "A1ZB61",
        "Type" : "BJORKLUND",
        "SUID" : 2172,
        "name" : "A1ZB61"
      }
    }, {
      "data" : {
        "id" : "2171",
        "selected" : false,
        "regular" : "adat",
        "shared_name" : "Q9V3R6",
        "Type" : "",
        "SUID" : 2171,
        "name" : "Q9V3R6"
      }
    }, {
      "data" : {
        "id" : "2170",
        "selected" : false,
        "regular" : "CG17107",
        "shared_name" : "Q9VKS2",
        "Type" : "",
        "SUID" : 2170,
        "name" : "Q9VKS2"
      }
    }, {
      "data" : {
        "id" : "2169",
        "selected" : false,
        "regular" : "CG17230",
        "shared_name" : "Q7K4X4",
        "Type" : "",
        "SUID" : 2169,
        "name" : "Q7K4X4"
      }
    }, {
      "data" : {
        "id" : "2168",
        "selected" : false,
        "regular" : "gem",
        "shared_name" : "Q8SY59",
        "Type" : "BJORKLUND",
        "SUID" : 2168,
        "name" : "Q8SY59"
      }
    }, {
      "data" : {
        "id" : "2167",
        "selected" : false,
        "regular" : "CG42797",
        "shared_name" : "Q9W326",
        "Type" : "",
        "SUID" : 2167,
        "name" : "Q9W326"
      }
    }, {
      "data" : {
        "id" : "2166",
        "selected" : false,
        "regular" : "Cpn",
        "shared_name" : "Q02910",
        "Type" : "",
        "SUID" : 2166,
        "name" : "Q02910"
      }
    }, {
      "data" : {
        "id" : "2165",
        "selected" : false,
        "regular" : "imd",
        "shared_name" : "Q7K4Z4",
        "Type" : "",
        "SUID" : 2165,
        "name" : "Q7K4Z4"
      }
    }, {
      "data" : {
        "id" : "2164",
        "selected" : false,
        "regular" : "CG6950-RC",
        "shared_name" : "Q8SXC2",
        "Type" : "",
        "SUID" : 2164,
        "name" : "Q8SXC2"
      }
    }, {
      "data" : {
        "id" : "2163",
        "selected" : false,
        "regular" : "CG7928",
        "shared_name" : "Q9VAB8",
        "Type" : "",
        "SUID" : 2163,
        "name" : "Q9VAB8"
      }
    }, {
      "data" : {
        "id" : "2162",
        "selected" : false,
        "regular" : "HP1e",
        "shared_name" : "Q9VHG0",
        "Type" : "",
        "SUID" : 2162,
        "name" : "Q9VHG0"
      }
    }, {
      "data" : {
        "id" : "2161",
        "selected" : false,
        "regular" : "l(1)G0136",
        "shared_name" : "Q8T3X9",
        "Type" : "",
        "SUID" : 2161,
        "name" : "Q8T3X9"
      }
    }, {
      "data" : {
        "id" : "2160",
        "selected" : false,
        "regular" : "Drep-1",
        "shared_name" : "Q6NR36",
        "Type" : "",
        "SUID" : 2160,
        "name" : "Q6NR36"
      }
    }, {
      "data" : {
        "id" : "2159",
        "selected" : false,
        "regular" : "Drep-3",
        "shared_name" : "Q0E9B7",
        "Type" : "",
        "SUID" : 2159,
        "name" : "Q0E9B7"
      }
    }, {
      "data" : {
        "id" : "2158",
        "selected" : false,
        "regular" : "Ccp84Ab",
        "shared_name" : "O97059",
        "Type" : "",
        "SUID" : 2158,
        "name" : "O97059"
      }
    }, {
      "data" : {
        "id" : "2157",
        "selected" : false,
        "regular" : "scra",
        "shared_name" : "Q9V4P1",
        "Type" : "BJORKLUND",
        "SUID" : 2157,
        "name" : "Q9V4P1"
      }
    }, {
      "data" : {
        "id" : "2156",
        "selected" : false,
        "regular" : "DnaJ-1",
        "shared_name" : "Q24133",
        "Type" : "",
        "SUID" : 2156,
        "name" : "Q24133"
      }
    }, {
      "data" : {
        "id" : "2155",
        "selected" : false,
        "regular" : "CG18012",
        "shared_name" : "Q9VEE9",
        "Type" : "BJORKLUND",
        "SUID" : 2155,
        "name" : "Q9VEE9"
      }
    }, {
      "data" : {
        "id" : "2154",
        "selected" : false,
        "regular" : "CG7025",
        "shared_name" : "Q9VLZ1",
        "Type" : "",
        "SUID" : 2154,
        "name" : "Q9VLZ1"
      }
    }, {
      "data" : {
        "id" : "2153",
        "selected" : false,
        "regular" : "eyg",
        "shared_name" : "Q9VTX7",
        "Type" : "",
        "SUID" : 2153,
        "name" : "Q9VTX7"
      }
    }, {
      "data" : {
        "id" : "2152",
        "selected" : false,
        "regular" : "CG13090",
        "shared_name" : "Q9VLJ8",
        "Type" : "",
        "SUID" : 2152,
        "name" : "Q9VLJ8"
      }
    }, {
      "data" : {
        "id" : "2151",
        "selected" : false,
        "regular" : "fd59A",
        "shared_name" : "Q02361",
        "Type" : "",
        "SUID" : 2151,
        "name" : "Q02361"
      }
    }, {
      "data" : {
        "id" : "2150",
        "selected" : false,
        "regular" : "lic",
        "shared_name" : "O62602",
        "Type" : "BJORKLUND",
        "SUID" : 2150,
        "name" : "O62602"
      }
    }, {
      "data" : {
        "id" : "2149",
        "selected" : false,
        "regular" : "CG6660",
        "shared_name" : "Q9VCT3",
        "Type" : "",
        "SUID" : 2149,
        "name" : "Q9VCT3"
      }
    }, {
      "data" : {
        "id" : "2148",
        "selected" : false,
        "regular" : "CSN4",
        "shared_name" : "Q9V345",
        "Type" : "BJORKLUND",
        "SUID" : 2148,
        "name" : "Q9V345"
      }
    }, {
      "data" : {
        "id" : "2147",
        "selected" : false,
        "regular" : "Mocs2",
        "shared_name" : "Q9VBX2",
        "Type" : "",
        "SUID" : 2147,
        "name" : "Q9VBX2"
      }
    }, {
      "data" : {
        "id" : "2146",
        "selected" : false,
        "regular" : "CG4045",
        "shared_name" : "O77263",
        "Type" : "BJORKLUND",
        "SUID" : 2146,
        "name" : "O77263"
      }
    }, {
      "data" : {
        "id" : "2145",
        "selected" : false,
        "regular" : "Hsc70-3",
        "shared_name" : "P29844",
        "Type" : "BJORKLUND",
        "SUID" : 2145,
        "name" : "P29844"
      }
    }, {
      "data" : {
        "id" : "2144",
        "selected" : false,
        "regular" : "CG11327-RA",
        "shared_name" : "Q9VM98",
        "Type" : "",
        "SUID" : 2144,
        "name" : "Q9VM98"
      }
    }, {
      "data" : {
        "id" : "2143",
        "selected" : false,
        "regular" : "CG15109",
        "shared_name" : "A1ZBG6",
        "Type" : "",
        "SUID" : 2143,
        "name" : "A1ZBG6"
      }
    }, {
      "data" : {
        "id" : "2142",
        "selected" : false,
        "regular" : "Spn42Dc",
        "shared_name" : "A1Z6R4",
        "Type" : "",
        "SUID" : 2142,
        "name" : "A1Z6R4"
      }
    }, {
      "data" : {
        "id" : "2141",
        "selected" : false,
        "regular" : "rpr",
        "shared_name" : "Q24475",
        "Type" : "",
        "SUID" : 2141,
        "name" : "Q24475"
      }
    }, {
      "data" : {
        "id" : "2140",
        "selected" : false,
        "regular" : "CG10979",
        "shared_name" : "Q9VNI5",
        "Type" : "BJORKLUND",
        "SUID" : 2140,
        "name" : "Q9VNI5"
      }
    }, {
      "data" : {
        "id" : "2139",
        "selected" : false,
        "regular" : "CG18135",
        "shared_name" : "Q9VVV6",
        "Type" : "",
        "SUID" : 2139,
        "name" : "Q9VVV6"
      }
    }, {
      "data" : {
        "id" : "2138",
        "selected" : false,
        "regular" : "CG10694",
        "shared_name" : "Q9VCD5",
        "Type" : "",
        "SUID" : 2138,
        "name" : "Q9VCD5"
      }
    }, {
      "data" : {
        "id" : "2137",
        "selected" : false,
        "regular" : "Pat1",
        "shared_name" : "Q9W3Y7",
        "Type" : "",
        "SUID" : 2137,
        "name" : "Q9W3Y7"
      }
    }, {
      "data" : {
        "id" : "2136",
        "selected" : false,
        "regular" : "CkIIbeta",
        "shared_name" : "P08182",
        "Type" : "BJORKLUND",
        "SUID" : 2136,
        "name" : "P08182"
      }
    }, {
      "data" : {
        "id" : "2135",
        "selected" : false,
        "regular" : "Elba3",
        "shared_name" : "Q9VR19",
        "Type" : "",
        "SUID" : 2135,
        "name" : "Q9VR19"
      }
    }, {
      "data" : {
        "id" : "2134",
        "selected" : false,
        "regular" : "CG31482",
        "shared_name" : "Q9VI35",
        "Type" : "",
        "SUID" : 2134,
        "name" : "Q9VI35"
      }
    }, {
      "data" : {
        "id" : "2133",
        "selected" : false,
        "regular" : "crn",
        "shared_name" : "P17886",
        "Type" : "",
        "SUID" : 2133,
        "name" : "P17886"
      }
    }, {
      "data" : {
        "id" : "2132",
        "selected" : false,
        "regular" : "CG31958",
        "shared_name" : "Q9VQV0",
        "Type" : "",
        "SUID" : 2132,
        "name" : "Q9VQV0"
      }
    }, {
      "data" : {
        "id" : "2131",
        "selected" : false,
        "regular" : "CSN1a",
        "shared_name" : "Q9VJR9",
        "Type" : "",
        "SUID" : 2131,
        "name" : "Q9VJR9"
      }
    }, {
      "data" : {
        "id" : "2130",
        "selected" : false,
        "regular" : "Klc",
        "shared_name" : "P46824",
        "Type" : "",
        "SUID" : 2130,
        "name" : "P46824"
      }
    }, {
      "data" : {
        "id" : "2129",
        "selected" : false,
        "regular" : "TfIIA-L",
        "shared_name" : "P52654",
        "Type" : "",
        "SUID" : 2129,
        "name" : "P52654"
      }
    }, {
      "data" : {
        "id" : "2128",
        "selected" : false,
        "regular" : "Rcd-1r",
        "shared_name" : "Q9VLF2",
        "Type" : "",
        "SUID" : 2128,
        "name" : "Q9VLF2"
      }
    }, {
      "data" : {
        "id" : "2127",
        "selected" : false,
        "regular" : "lin19",
        "shared_name" : "Q24311",
        "Type" : "BJORKLUND",
        "SUID" : 2127,
        "name" : "Q24311"
      }
    }, {
      "data" : {
        "id" : "2126",
        "selected" : false,
        "regular" : "Cp38",
        "shared_name" : "P07183",
        "Type" : "",
        "SUID" : 2126,
        "name" : "P07183"
      }
    }, {
      "data" : {
        "id" : "2125",
        "selected" : false,
        "regular" : "CG13526",
        "shared_name" : "Q9W200",
        "Type" : "",
        "SUID" : 2125,
        "name" : "Q9W200"
      }
    }, {
      "data" : {
        "id" : "2124",
        "selected" : false,
        "regular" : "Hsp60B",
        "shared_name" : "Q9VPS5",
        "Type" : "",
        "SUID" : 2124,
        "name" : "Q9VPS5"
      }
    }, {
      "data" : {
        "id" : "2123",
        "selected" : false,
        "regular" : "Roc1a",
        "shared_name" : "Q9W5E1",
        "Type" : "BJORKLUND",
        "SUID" : 2123,
        "name" : "Q9W5E1"
      }
    }, {
      "data" : {
        "id" : "2122",
        "selected" : false,
        "regular" : "skpA",
        "shared_name" : "O77430",
        "Type" : "BJORKLUND",
        "SUID" : 2122,
        "name" : "O77430"
      }
    }, {
      "data" : {
        "id" : "2121",
        "selected" : false,
        "regular" : "Wnk",
        "shared_name" : "Q9VP17",
        "Type" : "BJORKLUND",
        "SUID" : 2121,
        "name" : "Q9VP17"
      }
    }, {
      "data" : {
        "id" : "2120",
        "selected" : false,
        "regular" : "CG8368",
        "shared_name" : "Q9VRX7",
        "Type" : "",
        "SUID" : 2120,
        "name" : "Q9VRX7"
      }
    }, {
      "data" : {
        "id" : "2119",
        "selected" : false,
        "regular" : "RpL18",
        "shared_name" : "Q9VS34",
        "Type" : "BJORKLUND",
        "SUID" : 2119,
        "name" : "Q9VS34"
      }
    }, {
      "data" : {
        "id" : "2118",
        "selected" : false,
        "regular" : "sinah",
        "shared_name" : "Q8T3Y0",
        "Type" : "",
        "SUID" : 2118,
        "name" : "Q8T3Y0"
      }
    }, {
      "data" : {
        "id" : "2117",
        "selected" : false,
        "regular" : "CG18616",
        "shared_name" : "Q9V3G6",
        "Type" : "",
        "SUID" : 2117,
        "name" : "Q9V3G6"
      }
    }, {
      "data" : {
        "id" : "2116",
        "selected" : false,
        "regular" : "Neto",
        "shared_name" : "Q9VYC7",
        "Type" : "",
        "SUID" : 2116,
        "name" : "Q9VYC7"
      }
    }, {
      "data" : {
        "id" : "2115",
        "selected" : false,
        "regular" : "CG9173",
        "shared_name" : "Q9W0F5",
        "Type" : "",
        "SUID" : 2115,
        "name" : "Q9W0F5"
      }
    }, {
      "data" : {
        "id" : "2114",
        "selected" : false,
        "regular" : "CG9302-RA",
        "shared_name" : "Q9VJZ1",
        "Type" : "BJORKLUND",
        "SUID" : 2114,
        "name" : "Q9VJZ1"
      }
    }, {
      "data" : {
        "id" : "2113",
        "selected" : false,
        "regular" : "AGO2",
        "shared_name" : "Q9VUQ5",
        "Type" : "BJORKLUND",
        "SUID" : 2113,
        "name" : "Q9VUQ5"
      }
    }, {
      "data" : {
        "id" : "2112",
        "selected" : false,
        "regular" : "CG32772",
        "shared_name" : "Q9W4F9",
        "Type" : "",
        "SUID" : 2112,
        "name" : "Q9W4F9"
      }
    }, {
      "data" : {
        "id" : "2111",
        "selected" : false,
        "regular" : "Cdk12",
        "shared_name" : "Q9VP22",
        "Type" : "BJORKLUND",
        "SUID" : 2111,
        "name" : "Q9VP22"
      }
    }, {
      "data" : {
        "id" : "2110",
        "selected" : false,
        "regular" : "CycK",
        "shared_name" : "Q961D1",
        "Type" : "",
        "SUID" : 2110,
        "name" : "Q961D1"
      }
    }, {
      "data" : {
        "id" : "2109",
        "selected" : false,
        "regular" : "Rok",
        "shared_name" : "Q9VXE3",
        "Type" : "BJORKLUND",
        "SUID" : 2109,
        "name" : "Q9VXE3"
      }
    }, {
      "data" : {
        "id" : "2108",
        "selected" : false,
        "regular" : "Rab6",
        "shared_name" : "O18334",
        "Type" : "",
        "SUID" : 2108,
        "name" : "O18334"
      }
    }, {
      "data" : {
        "id" : "2107",
        "selected" : false,
        "regular" : "RpL31",
        "shared_name" : "Q9V597",
        "Type" : "BJORKLUND",
        "SUID" : 2107,
        "name" : "Q9V597"
      }
    }, {
      "data" : {
        "id" : "2106",
        "selected" : false,
        "regular" : "CG14369",
        "shared_name" : "Q9VFU2",
        "Type" : "",
        "SUID" : 2106,
        "name" : "Q9VFU2"
      }
    }, {
      "data" : {
        "id" : "2105",
        "selected" : false,
        "regular" : "CG15443",
        "shared_name" : "Q9VR04",
        "Type" : "",
        "SUID" : 2105,
        "name" : "Q9VR04"
      }
    }, {
      "data" : {
        "id" : "2104",
        "selected" : false,
        "regular" : "CG2116",
        "shared_name" : "Q9W3J9",
        "Type" : "",
        "SUID" : 2104,
        "name" : "Q9W3J9"
      }
    }, {
      "data" : {
        "id" : "2103",
        "selected" : false,
        "regular" : "CG2246-RA",
        "shared_name" : "Q9VA53",
        "Type" : "",
        "SUID" : 2103,
        "name" : "Q9VA53"
      }
    }, {
      "data" : {
        "id" : "2102",
        "selected" : false,
        "regular" : "lace",
        "shared_name" : "Q9V3F2",
        "Type" : "",
        "SUID" : 2102,
        "name" : "Q9V3F2"
      }
    }, {
      "data" : {
        "id" : "2101",
        "selected" : false,
        "regular" : "Cpr72Ea",
        "shared_name" : "Q9VV44",
        "Type" : "",
        "SUID" : 2101,
        "name" : "Q9VV44"
      }
    }, {
      "data" : {
        "id" : "2100",
        "selected" : false,
        "regular" : "CG4835",
        "shared_name" : "Q9VRL7",
        "Type" : "",
        "SUID" : 2100,
        "name" : "Q9VRL7"
      }
    }, {
      "data" : {
        "id" : "2099",
        "selected" : false,
        "regular" : "CG7987",
        "shared_name" : "Q29R10",
        "Type" : "",
        "SUID" : 2099,
        "name" : "Q29R10"
      }
    }, {
      "data" : {
        "id" : "2098",
        "selected" : false,
        "regular" : "CG8414",
        "shared_name" : "A1ZA92",
        "Type" : "",
        "SUID" : 2098,
        "name" : "A1ZA92"
      }
    }, {
      "data" : {
        "id" : "2097",
        "selected" : false,
        "regular" : "Ssu72",
        "shared_name" : "Q9VWE4",
        "Type" : "",
        "SUID" : 2097,
        "name" : "Q9VWE4"
      }
    }, {
      "data" : {
        "id" : "2096",
        "selected" : false,
        "regular" : "trbl",
        "shared_name" : "Q9V3Z1",
        "Type" : "BJORKLUND",
        "SUID" : 2096,
        "name" : "Q9V3Z1"
      }
    }, {
      "data" : {
        "id" : "2095",
        "selected" : false,
        "regular" : "CG12708",
        "shared_name" : "Q9VXS3",
        "Type" : "",
        "SUID" : 2095,
        "name" : "Q9VXS3"
      }
    }, {
      "data" : {
        "id" : "2094",
        "selected" : false,
        "regular" : "cactin",
        "shared_name" : "Q9VR99",
        "Type" : "",
        "SUID" : 2094,
        "name" : "Q9VR99"
      }
    }, {
      "data" : {
        "id" : "2093",
        "selected" : false,
        "regular" : "mus304",
        "shared_name" : "Q9VVN4",
        "Type" : "",
        "SUID" : 2093,
        "name" : "Q9VVN4"
      }
    }, {
      "data" : {
        "id" : "2092",
        "selected" : false,
        "regular" : "eIF-4a",
        "shared_name" : "Q02748",
        "Type" : "BJORKLUND",
        "SUID" : 2092,
        "name" : "Q02748"
      }
    }, {
      "data" : {
        "id" : "2091",
        "selected" : false,
        "regular" : "Hrb27C",
        "shared_name" : "P48809",
        "Type" : "BJORKLUND",
        "SUID" : 2091,
        "name" : "P48809"
      }
    }, {
      "data" : {
        "id" : "2090",
        "selected" : false,
        "regular" : "CG14204",
        "shared_name" : "Q9VWG6",
        "Type" : "",
        "SUID" : 2090,
        "name" : "Q9VWG6"
      }
    }, {
      "data" : {
        "id" : "2089",
        "selected" : false,
        "regular" : "CG2199",
        "shared_name" : "Q8IRH5",
        "Type" : "",
        "SUID" : 2089,
        "name" : "Q8IRH5"
      }
    }, {
      "data" : {
        "id" : "2088",
        "selected" : false,
        "regular" : "CG4617",
        "shared_name" : "Q9W3S4",
        "Type" : "",
        "SUID" : 2088,
        "name" : "Q9W3S4"
      }
    }, {
      "data" : {
        "id" : "2087",
        "selected" : false,
        "regular" : "loqs",
        "shared_name" : "Q8IP72",
        "Type" : "",
        "SUID" : 2087,
        "name" : "Q8IP72"
      }
    }, {
      "data" : {
        "id" : "2086",
        "selected" : false,
        "regular" : "CtBP",
        "shared_name" : "O46036",
        "Type" : "BJORKLUND",
        "SUID" : 2086,
        "name" : "O46036"
      }
    }, {
      "data" : {
        "id" : "2085",
        "selected" : false,
        "regular" : "Fps85D",
        "shared_name" : "P18106",
        "Type" : "BJORKLUND",
        "SUID" : 2085,
        "name" : "P18106"
      }
    }, {
      "data" : {
        "id" : "2084",
        "selected" : false,
        "regular" : "HLH106",
        "shared_name" : "Q9VW37",
        "Type" : "BJORKLUND",
        "SUID" : 2084,
        "name" : "Q9VW37"
      }
    }, {
      "data" : {
        "id" : "2083",
        "selected" : false,
        "regular" : "Vamp7",
        "shared_name" : "Q7JYX5",
        "Type" : "",
        "SUID" : 2083,
        "name" : "Q7JYX5"
      }
    }, {
      "data" : {
        "id" : "2082",
        "selected" : false,
        "regular" : "fu",
        "shared_name" : "P23647",
        "Type" : "",
        "SUID" : 2082,
        "name" : "P23647"
      }
    }, {
      "data" : {
        "id" : "2081",
        "selected" : false,
        "regular" : "shep",
        "shared_name" : "Q8MSV2",
        "Type" : "BJORKLUND",
        "SUID" : 2081,
        "name" : "Q8MSV2"
      }
    }, {
      "data" : {
        "id" : "2080",
        "selected" : false,
        "regular" : "CG10590",
        "shared_name" : "Q9VRN1",
        "Type" : "BJORKLUND",
        "SUID" : 2080,
        "name" : "Q9VRN1"
      }
    }, {
      "data" : {
        "id" : "2079",
        "selected" : false,
        "regular" : "CG11753",
        "shared_name" : "Q9VHP1",
        "Type" : "",
        "SUID" : 2079,
        "name" : "Q9VHP1"
      }
    }, {
      "data" : {
        "id" : "2078",
        "selected" : false,
        "regular" : "gw",
        "shared_name" : "Q8SY33",
        "Type" : "BJORKLUND",
        "SUID" : 2078,
        "name" : "Q8SY33"
      }
    }, {
      "data" : {
        "id" : "2077",
        "selected" : false,
        "regular" : "pAbp",
        "shared_name" : "P21187",
        "Type" : "BJORKLUND",
        "SUID" : 2077,
        "name" : "P21187"
      }
    }, {
      "data" : {
        "id" : "2076",
        "selected" : false,
        "regular" : "Rbf",
        "shared_name" : "Q24472",
        "Type" : "BJORKLUND",
        "SUID" : 2076,
        "name" : "Q24472"
      }
    }, {
      "data" : {
        "id" : "2075",
        "selected" : false,
        "regular" : "Dp",
        "shared_name" : "Q24318",
        "Type" : "BJORKLUND",
        "SUID" : 2075,
        "name" : "Q24318"
      }
    }, {
      "data" : {
        "id" : "2074",
        "selected" : false,
        "regular" : "E2f2",
        "shared_name" : "O77051",
        "Type" : "",
        "SUID" : 2074,
        "name" : "O77051"
      }
    }, {
      "data" : {
        "id" : "2073",
        "selected" : false,
        "regular" : "E2f",
        "shared_name" : "Q27368",
        "Type" : "BJORKLUND",
        "SUID" : 2073,
        "name" : "Q27368"
      }
    }, {
      "data" : {
        "id" : "2072",
        "selected" : false,
        "regular" : "emb",
        "shared_name" : "Q9TVM2",
        "Type" : "BJORKLUND",
        "SUID" : 2072,
        "name" : "Q9TVM2"
      }
    }, {
      "data" : {
        "id" : "2071",
        "selected" : false,
        "regular" : "CG5009",
        "shared_name" : "Q7KML2",
        "Type" : "",
        "SUID" : 2071,
        "name" : "Q7KML2"
      }
    }, {
      "data" : {
        "id" : "2070",
        "selected" : false,
        "regular" : "godzilla",
        "shared_name" : "Q9VI20",
        "Type" : "BJORKLUND",
        "SUID" : 2070,
        "name" : "Q9VI20"
      }
    }, {
      "data" : {
        "id" : "2069",
        "selected" : false,
        "regular" : "CG15099",
        "shared_name" : "A1ZBE8",
        "Type" : "BJORKLUND",
        "SUID" : 2069,
        "name" : "A1ZBE8"
      }
    }, {
      "data" : {
        "id" : "2068",
        "selected" : false,
        "regular" : "Moe",
        "shared_name" : "P46150",
        "Type" : "",
        "SUID" : 2068,
        "name" : "P46150"
      }
    }, {
      "data" : {
        "id" : "2067",
        "selected" : false,
        "regular" : "Mekk1",
        "shared_name" : "Q9VE37",
        "Type" : "BJORKLUND",
        "SUID" : 2067,
        "name" : "Q9VE37"
      }
    }, {
      "data" : {
        "id" : "2066",
        "selected" : false,
        "regular" : "rl",
        "shared_name" : "P40417",
        "Type" : "",
        "SUID" : 2066,
        "name" : "P40417"
      }
    }, {
      "data" : {
        "id" : "2065",
        "selected" : false,
        "regular" : "CG8184",
        "shared_name" : "Q9VXR3",
        "Type" : "BJORKLUND",
        "SUID" : 2065,
        "name" : "Q9VXR3"
      }
    }, {
      "data" : {
        "id" : "2064",
        "selected" : false,
        "regular" : "Not3",
        "shared_name" : "Q7K126",
        "Type" : "BJORKLUND",
        "SUID" : 2064,
        "name" : "Q7K126"
      }
    }, {
      "data" : {
        "id" : "2063",
        "selected" : false,
        "regular" : "CG11164",
        "shared_name" : "Q9VYA4",
        "Type" : "",
        "SUID" : 2063,
        "name" : "Q9VYA4"
      }
    }, {
      "data" : {
        "id" : "2062",
        "selected" : false,
        "regular" : "dgt6",
        "shared_name" : "Q9VAP2",
        "Type" : "",
        "SUID" : 2062,
        "name" : "Q9VAP2"
      }
    }, {
      "data" : {
        "id" : "2061",
        "selected" : false,
        "regular" : "CG14641",
        "shared_name" : "Q95RB1",
        "Type" : "",
        "SUID" : 2061,
        "name" : "Q95RB1"
      }
    }, {
      "data" : {
        "id" : "2060",
        "selected" : false,
        "regular" : "stc",
        "shared_name" : "P40798",
        "Type" : "",
        "SUID" : 2060,
        "name" : "P40798"
      }
    }, {
      "data" : {
        "id" : "2059",
        "selected" : false,
        "regular" : "pit",
        "shared_name" : "Q9VD51",
        "Type" : "BJORKLUND",
        "SUID" : 2059,
        "name" : "Q9VD51"
      }
    }, {
      "data" : {
        "id" : "2058",
        "selected" : false,
        "regular" : "RpL6",
        "shared_name" : "Q9V9W2",
        "Type" : "BJORKLUND",
        "SUID" : 2058,
        "name" : "Q9V9W2"
      }
    }, {
      "data" : {
        "id" : "2057",
        "selected" : false,
        "regular" : "Ir60a",
        "shared_name" : "Q9W191",
        "Type" : "",
        "SUID" : 2057,
        "name" : "Q9W191"
      }
    }, {
      "data" : {
        "id" : "2056",
        "selected" : false,
        "regular" : "CG5078",
        "shared_name" : "Q9VPD8",
        "Type" : "",
        "SUID" : 2056,
        "name" : "Q9VPD8"
      }
    }, {
      "data" : {
        "id" : "2055",
        "selected" : false,
        "regular" : "CG7202",
        "shared_name" : "Q9VP30",
        "Type" : "",
        "SUID" : 2055,
        "name" : "Q9VP30"
      }
    }, {
      "data" : {
        "id" : "2054",
        "selected" : false,
        "regular" : "CG8539-RA",
        "shared_name" : "Q9VS80",
        "Type" : "",
        "SUID" : 2054,
        "name" : "Q9VS80"
      }
    }, {
      "data" : {
        "id" : "2053",
        "selected" : false,
        "regular" : "RpLP0",
        "shared_name" : "P19889",
        "Type" : "BJORKLUND",
        "SUID" : 2053,
        "name" : "P19889"
      }
    }, {
      "data" : {
        "id" : "2052",
        "selected" : false,
        "regular" : "RpLP1",
        "shared_name" : "P08570",
        "Type" : "",
        "SUID" : 2052,
        "name" : "P08570"
      }
    }, {
      "data" : {
        "id" : "2051",
        "selected" : false,
        "regular" : "Trs33",
        "shared_name" : "Q9VF82",
        "Type" : "",
        "SUID" : 2051,
        "name" : "Q9VF82"
      }
    }, {
      "data" : {
        "id" : "2050",
        "selected" : false,
        "regular" : "CG9796",
        "shared_name" : "Q95RA9",
        "Type" : "",
        "SUID" : 2050,
        "name" : "Q95RA9"
      }
    }, {
      "data" : {
        "id" : "2049",
        "selected" : false,
        "regular" : "ago",
        "shared_name" : "Q9VZF4",
        "Type" : "BJORKLUND",
        "SUID" : 2049,
        "name" : "Q9VZF4"
      }
    }, {
      "data" : {
        "id" : "2048",
        "selected" : false,
        "regular" : "CG32280-RA",
        "shared_name" : "Q8IRE5",
        "Type" : "BJORKLUND",
        "SUID" : 2048,
        "name" : "Q8IRE5"
      }
    }, {
      "data" : {
        "id" : "2047",
        "selected" : false,
        "regular" : "gcm2",
        "shared_name" : "Q9VLA2",
        "Type" : "",
        "SUID" : 2047,
        "name" : "Q9VLA2"
      }
    }, {
      "data" : {
        "id" : "2046",
        "selected" : false,
        "regular" : "hrg",
        "shared_name" : "Q9N6D7",
        "Type" : "BJORKLUND",
        "SUID" : 2046,
        "name" : "Q9N6D7"
      }
    }, {
      "data" : {
        "id" : "2045",
        "selected" : false,
        "regular" : "crp",
        "shared_name" : "Q9V406",
        "Type" : "BJORKLUND",
        "SUID" : 2045,
        "name" : "Q9V406"
      }
    }, {
      "data" : {
        "id" : "2044",
        "selected" : false,
        "regular" : "BubR1",
        "shared_name" : "A1Z6I7",
        "Type" : "BJORKLUND",
        "SUID" : 2044,
        "name" : "A1Z6I7"
      }
    }, {
      "data" : {
        "id" : "2043",
        "selected" : false,
        "regular" : "mbl",
        "shared_name" : "O16011",
        "Type" : "",
        "SUID" : 2043,
        "name" : "O16011"
      }
    }, {
      "data" : {
        "id" : "2042",
        "selected" : false,
        "regular" : "TwdlJ",
        "shared_name" : "Q9VBD6",
        "Type" : "",
        "SUID" : 2042,
        "name" : "Q9VBD6"
      }
    }, {
      "data" : {
        "id" : "2041",
        "selected" : false,
        "regular" : "Tsp",
        "shared_name" : "Q8T0I9",
        "Type" : "",
        "SUID" : 2041,
        "name" : "Q8T0I9"
      }
    }, {
      "data" : {
        "id" : "2040",
        "selected" : false,
        "regular" : "CG12491",
        "shared_name" : "Q9W1K2",
        "Type" : "",
        "SUID" : 2040,
        "name" : "Q9W1K2"
      }
    }, {
      "data" : {
        "id" : "2039",
        "selected" : false,
        "regular" : "TwdlE",
        "shared_name" : "Q8SZP2",
        "Type" : "",
        "SUID" : 2039,
        "name" : "Q8SZP2"
      }
    }, {
      "data" : {
        "id" : "2038",
        "selected" : false,
        "regular" : "e(y)2b",
        "shared_name" : "Q9VI60",
        "Type" : "",
        "SUID" : 2038,
        "name" : "Q9VI60"
      }
    }, {
      "data" : {
        "id" : "2037",
        "selected" : false,
        "regular" : "C901",
        "shared_name" : "Q9VZ44",
        "Type" : "",
        "SUID" : 2037,
        "name" : "Q9VZ44"
      }
    }, {
      "data" : {
        "id" : "2036",
        "selected" : false,
        "regular" : "CG6843",
        "shared_name" : "Q9VVU4",
        "Type" : "",
        "SUID" : 2036,
        "name" : "Q9VVU4"
      }
    }, {
      "data" : {
        "id" : "2035",
        "selected" : false,
        "regular" : "Oda",
        "shared_name" : "P54361",
        "Type" : "BJORKLUND",
        "SUID" : 2035,
        "name" : "P54361"
      }
    }, {
      "data" : {
        "id" : "2034",
        "selected" : false,
        "regular" : "sol",
        "shared_name" : "P27398",
        "Type" : "",
        "SUID" : 2034,
        "name" : "P27398"
      }
    }, {
      "data" : {
        "id" : "2033",
        "selected" : false,
        "regular" : "CG14850",
        "shared_name" : "Q9VFI7",
        "Type" : "",
        "SUID" : 2033,
        "name" : "Q9VFI7"
      }
    }, {
      "data" : {
        "id" : "2032",
        "selected" : false,
        "regular" : "CG4820",
        "shared_name" : "Q9VGR9",
        "Type" : "",
        "SUID" : 2032,
        "name" : "Q9VGR9"
      }
    }, {
      "data" : {
        "id" : "2031",
        "selected" : false,
        "regular" : "CG7386-RA",
        "shared_name" : "Q9VRV6",
        "Type" : "",
        "SUID" : 2031,
        "name" : "Q9VRV6"
      }
    }, {
      "data" : {
        "id" : "2030",
        "selected" : false,
        "regular" : "RpS26",
        "shared_name" : "P13008",
        "Type" : "",
        "SUID" : 2030,
        "name" : "P13008"
      }
    }, {
      "data" : {
        "id" : "2029",
        "selected" : false,
        "regular" : "TBPH",
        "shared_name" : "Q8SXP8",
        "Type" : "",
        "SUID" : 2029,
        "name" : "Q8SXP8"
      }
    }, {
      "data" : {
        "id" : "2028",
        "selected" : false,
        "regular" : "CG10654",
        "shared_name" : "Q9VTY7",
        "Type" : "",
        "SUID" : 2028,
        "name" : "Q9VTY7"
      }
    }, {
      "data" : {
        "id" : "2027",
        "selected" : false,
        "regular" : "EG:BACH7M4.4",
        "shared_name" : "Q9W4Y8",
        "Type" : "",
        "SUID" : 2027,
        "name" : "Q9W4Y8"
      }
    }, {
      "data" : {
        "id" : "2026",
        "selected" : false,
        "regular" : "Cp36",
        "shared_name" : "P07182",
        "Type" : "",
        "SUID" : 2026,
        "name" : "P07182"
      }
    }, {
      "data" : {
        "id" : "2025",
        "selected" : false,
        "regular" : "CG15631",
        "shared_name" : "Q9VR24",
        "Type" : "",
        "SUID" : 2025,
        "name" : "Q9VR24"
      }
    }, {
      "data" : {
        "id" : "2024",
        "selected" : false,
        "regular" : "CG17050",
        "shared_name" : "A1Z9C2",
        "Type" : "",
        "SUID" : 2024,
        "name" : "A1Z9C2"
      }
    }, {
      "data" : {
        "id" : "2023",
        "selected" : false,
        "regular" : "ci",
        "shared_name" : "P19538",
        "Type" : "BJORKLUND",
        "SUID" : 2023,
        "name" : "P19538"
      }
    }, {
      "data" : {
        "id" : "2022",
        "selected" : false,
        "regular" : "Galphas",
        "shared_name" : "P20354",
        "Type" : "",
        "SUID" : 2022,
        "name" : "P20354"
      }
    }, {
      "data" : {
        "id" : "2021",
        "selected" : false,
        "regular" : "gus",
        "shared_name" : "A1Z6E0",
        "Type" : "",
        "SUID" : 2021,
        "name" : "A1Z6E0"
      }
    }, {
      "data" : {
        "id" : "2020",
        "selected" : false,
        "regular" : "CG4753",
        "shared_name" : "Q9VV49",
        "Type" : "",
        "SUID" : 2020,
        "name" : "Q9VV49"
      }
    }, {
      "data" : {
        "id" : "2019",
        "selected" : false,
        "regular" : "MED19",
        "shared_name" : "Q9VVL6",
        "Type" : "",
        "SUID" : 2019,
        "name" : "Q9VVL6"
      }
    }, {
      "data" : {
        "id" : "2018",
        "selected" : false,
        "regular" : "Pk17E",
        "shared_name" : "Q9VWQ2",
        "Type" : "",
        "SUID" : 2018,
        "name" : "Q9VWQ2"
      }
    }, {
      "data" : {
        "id" : "2017",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "Q9VS82",
        "Type" : "BJORKLUND",
        "SUID" : 2017,
        "name" : "Q9VS82"
      }
    }, {
      "data" : {
        "id" : "2016",
        "selected" : false,
        "regular" : "hale",
        "shared_name" : "Q8T3W6",
        "Type" : "",
        "SUID" : 2016,
        "name" : "Q8T3W6"
      }
    }, {
      "data" : {
        "id" : "2015",
        "selected" : false,
        "regular" : "CG8319",
        "shared_name" : "Q9VHA4",
        "Type" : "",
        "SUID" : 2015,
        "name" : "Q9VHA4"
      }
    }, {
      "data" : {
        "id" : "2014",
        "selected" : false,
        "regular" : "CG3760",
        "shared_name" : "Q8MMC4",
        "Type" : "BJORKLUND",
        "SUID" : 2014,
        "name" : "Q8MMC4"
      }
    }, {
      "data" : {
        "id" : "2013",
        "selected" : false,
        "regular" : "eIF3-S7-2",
        "shared_name" : "Q9VGC7",
        "Type" : "",
        "SUID" : 2013,
        "name" : "Q9VGC7"
      }
    }, {
      "data" : {
        "id" : "2012",
        "selected" : false,
        "regular" : "CG5604",
        "shared_name" : "Q9VL06",
        "Type" : "BJORKLUND",
        "SUID" : 2012,
        "name" : "Q9VL06"
      }
    }, {
      "data" : {
        "id" : "2011",
        "selected" : false,
        "regular" : "Rh2",
        "shared_name" : "P08099",
        "Type" : "",
        "SUID" : 2011,
        "name" : "P08099"
      }
    }, {
      "data" : {
        "id" : "2010",
        "selected" : false,
        "regular" : "l(2)37Ce",
        "shared_name" : "Q9VIZ1",
        "Type" : "",
        "SUID" : 2010,
        "name" : "Q9VIZ1"
      }
    }, {
      "data" : {
        "id" : "2009",
        "selected" : false,
        "regular" : "okr",
        "shared_name" : "O76460",
        "Type" : "",
        "SUID" : 2009,
        "name" : "O76460"
      }
    }, {
      "data" : {
        "id" : "2008",
        "selected" : false,
        "regular" : "CDC45L",
        "shared_name" : "O96989",
        "Type" : "BJORKLUND",
        "SUID" : 2008,
        "name" : "O96989"
      }
    }, {
      "data" : {
        "id" : "2007",
        "selected" : false,
        "regular" : "RhoGAP68F",
        "shared_name" : "Q9VTU3",
        "Type" : "",
        "SUID" : 2007,
        "name" : "Q9VTU3"
      }
    }, {
      "data" : {
        "id" : "2006",
        "selected" : false,
        "regular" : "SRPK",
        "shared_name" : "Q0E965",
        "Type" : "BJORKLUND",
        "SUID" : 2006,
        "name" : "Q0E965"
      }
    }, {
      "data" : {
        "id" : "2005",
        "selected" : false,
        "regular" : "lbl",
        "shared_name" : "Q9VDA2",
        "Type" : "",
        "SUID" : 2005,
        "name" : "Q9VDA2"
      }
    }, {
      "data" : {
        "id" : "2004",
        "selected" : false,
        "regular" : "RpS18",
        "shared_name" : "P41094",
        "Type" : "BJORKLUND",
        "SUID" : 2004,
        "name" : "P41094"
      }
    }, {
      "data" : {
        "id" : "2003",
        "selected" : false,
        "regular" : "BEST:LD13441",
        "shared_name" : "Q6NR30",
        "Type" : "",
        "SUID" : 2003,
        "name" : "Q6NR30"
      }
    }, {
      "data" : {
        "id" : "2002",
        "selected" : false,
        "regular" : "Pen",
        "shared_name" : "P52295",
        "Type" : "",
        "SUID" : 2002,
        "name" : "P52295"
      }
    }, {
      "data" : {
        "id" : "2001",
        "selected" : false,
        "regular" : "Xbp1",
        "shared_name" : "Q8MLW7",
        "Type" : "",
        "SUID" : 2001,
        "name" : "Q8MLW7"
      }
    }, {
      "data" : {
        "id" : "2000",
        "selected" : false,
        "regular" : "Rbp1",
        "shared_name" : "Q02427",
        "Type" : "",
        "SUID" : 2000,
        "name" : "Q02427"
      }
    }, {
      "data" : {
        "id" : "1999",
        "selected" : false,
        "regular" : "RpL10",
        "shared_name" : "O61231",
        "Type" : "BJORKLUND",
        "SUID" : 1999,
        "name" : "O61231"
      }
    }, {
      "data" : {
        "id" : "1998",
        "selected" : false,
        "regular" : "P32",
        "shared_name" : "Q7JXC4",
        "Type" : "",
        "SUID" : 1998,
        "name" : "Q7JXC4"
      }
    }, {
      "data" : {
        "id" : "1997",
        "selected" : false,
        "regular" : "Desat1",
        "shared_name" : "Q7K4Y0",
        "Type" : "BJORKLUND",
        "SUID" : 1997,
        "name" : "Q7K4Y0"
      }
    }, {
      "data" : {
        "id" : "1996",
        "selected" : false,
        "regular" : "CG30480-RA",
        "shared_name" : "A1Z9U0",
        "Type" : "",
        "SUID" : 1996,
        "name" : "A1Z9U0"
      }
    }, {
      "data" : {
        "id" : "1995",
        "selected" : false,
        "regular" : "AstC-R1",
        "shared_name" : "Q9VVQ1",
        "Type" : "",
        "SUID" : 1995,
        "name" : "Q9VVQ1"
      }
    }, {
      "data" : {
        "id" : "1994",
        "selected" : false,
        "regular" : "PAN2",
        "shared_name" : "A1Z7K9",
        "Type" : "",
        "SUID" : 1994,
        "name" : "A1Z7K9"
      }
    }, {
      "data" : {
        "id" : "1993",
        "selected" : false,
        "regular" : "PK2-R1",
        "shared_name" : "Q9VFW5",
        "Type" : "",
        "SUID" : 1993,
        "name" : "Q9VFW5"
      }
    }, {
      "data" : {
        "id" : "1992",
        "selected" : false,
        "regular" : "slgA",
        "shared_name" : "Q04499",
        "Type" : "BJORKLUND",
        "SUID" : 1992,
        "name" : "Q04499"
      }
    }, {
      "data" : {
        "id" : "1991",
        "selected" : false,
        "regular" : "TRAM",
        "shared_name" : "Q9W5C2",
        "Type" : "",
        "SUID" : 1991,
        "name" : "Q9W5C2"
      }
    }, {
      "data" : {
        "id" : "1990",
        "selected" : false,
        "regular" : "RpL5",
        "shared_name" : "Q9W5R8",
        "Type" : "BJORKLUND",
        "SUID" : 1990,
        "name" : "Q9W5R8"
      }
    }, {
      "data" : {
        "id" : "1989",
        "selected" : false,
        "regular" : "HLH4C",
        "shared_name" : "Q9W4I4",
        "Type" : "",
        "SUID" : 1989,
        "name" : "Q9W4I4"
      }
    }, {
      "data" : {
        "id" : "1988",
        "selected" : false,
        "regular" : "CG5792",
        "shared_name" : "Q9VK57",
        "Type" : "",
        "SUID" : 1988,
        "name" : "Q9VK57"
      }
    }, {
      "data" : {
        "id" : "1987",
        "selected" : false,
        "regular" : "cact",
        "shared_name" : "Q03017",
        "Type" : "BJORKLUND",
        "SUID" : 1987,
        "name" : "Q03017"
      }
    }, {
      "data" : {
        "id" : "1986",
        "selected" : false,
        "regular" : "Tpc1",
        "shared_name" : "Q7K0L7",
        "Type" : "",
        "SUID" : 1986,
        "name" : "Q7K0L7"
      }
    }, {
      "data" : {
        "id" : "1985",
        "selected" : false,
        "regular" : "RpL3",
        "shared_name" : "O16797",
        "Type" : "BJORKLUND",
        "SUID" : 1985,
        "name" : "O16797"
      }
    }, {
      "data" : {
        "id" : "1984",
        "selected" : false,
        "regular" : "CG10032",
        "shared_name" : "Q9VI89",
        "Type" : "",
        "SUID" : 1984,
        "name" : "Q9VI89"
      }
    }, {
      "data" : {
        "id" : "1983",
        "selected" : false,
        "regular" : "CG10154",
        "shared_name" : "Q9VU72",
        "Type" : "",
        "SUID" : 1983,
        "name" : "Q9VU72"
      }
    }, {
      "data" : {
        "id" : "1982",
        "selected" : false,
        "regular" : "cup",
        "shared_name" : "Q9VMA3",
        "Type" : "",
        "SUID" : 1982,
        "name" : "Q9VMA3"
      }
    }, {
      "data" : {
        "id" : "1981",
        "selected" : false,
        "regular" : "mRpL39",
        "shared_name" : "Q9VUJ0",
        "Type" : "",
        "SUID" : 1981,
        "name" : "Q9VUJ0"
      }
    }, {
      "data" : {
        "id" : "1980",
        "selected" : false,
        "regular" : "CG17568",
        "shared_name" : "Q9VIY9",
        "Type" : "",
        "SUID" : 1980,
        "name" : "Q9VIY9"
      }
    }, {
      "data" : {
        "id" : "1979",
        "selected" : false,
        "regular" : "CG17666",
        "shared_name" : "Q8IQI1",
        "Type" : "",
        "SUID" : 1979,
        "name" : "Q8IQI1"
      }
    }, {
      "data" : {
        "id" : "1978",
        "selected" : false,
        "regular" : "CG17826",
        "shared_name" : "Q9VTR2",
        "Type" : "",
        "SUID" : 1978,
        "name" : "Q9VTR2"
      }
    }, {
      "data" : {
        "id" : "1977",
        "selected" : false,
        "regular" : "Myo10A",
        "shared_name" : "Q9VZ45",
        "Type" : "",
        "SUID" : 1977,
        "name" : "Q9VZ45"
      }
    }, {
      "data" : {
        "id" : "1976",
        "selected" : false,
        "regular" : "CG32036",
        "shared_name" : "Q9VT02",
        "Type" : "",
        "SUID" : 1976,
        "name" : "Q9VT02"
      }
    }, {
      "data" : {
        "id" : "1975",
        "selected" : false,
        "regular" : "CG3225",
        "shared_name" : "Q9VR29",
        "Type" : "",
        "SUID" : 1975,
        "name" : "Q9VR29"
      }
    }, {
      "data" : {
        "id" : "1974",
        "selected" : false,
        "regular" : "CG33017",
        "shared_name" : "A1ZAC8",
        "Type" : "",
        "SUID" : 1974,
        "name" : "A1ZAC8"
      }
    }, {
      "data" : {
        "id" : "1973",
        "selected" : false,
        "regular" : "CG4896",
        "shared_name" : "Q6NQZ3",
        "Type" : "",
        "SUID" : 1973,
        "name" : "Q6NQZ3"
      }
    }, {
      "data" : {
        "id" : "1972",
        "selected" : false,
        "regular" : "CG4998",
        "shared_name" : "Q9VV38",
        "Type" : "",
        "SUID" : 1972,
        "name" : "Q9VV38"
      }
    }, {
      "data" : {
        "id" : "1971",
        "selected" : false,
        "regular" : "RASSF8",
        "shared_name" : "Q9VBP2",
        "Type" : "",
        "SUID" : 1971,
        "name" : "Q9VBP2"
      }
    }, {
      "data" : {
        "id" : "1970",
        "selected" : false,
        "regular" : "BM-40-SPARC",
        "shared_name" : "O97365",
        "Type" : "",
        "SUID" : 1970,
        "name" : "O97365"
      }
    }, {
      "data" : {
        "id" : "1969",
        "selected" : false,
        "regular" : "CG7196",
        "shared_name" : "Q8T3J9",
        "Type" : "",
        "SUID" : 1969,
        "name" : "Q8T3J9"
      }
    }, {
      "data" : {
        "id" : "1968",
        "selected" : false,
        "regular" : "Src64B",
        "shared_name" : "P00528",
        "Type" : "",
        "SUID" : 1968,
        "name" : "P00528"
      }
    }, {
      "data" : {
        "id" : "1967",
        "selected" : false,
        "regular" : "Grasp65",
        "shared_name" : "Q9VW57",
        "Type" : "",
        "SUID" : 1967,
        "name" : "Q9VW57"
      }
    }, {
      "data" : {
        "id" : "1966",
        "selected" : false,
        "regular" : "NimC1",
        "shared_name" : "Q9VJU5",
        "Type" : "",
        "SUID" : 1966,
        "name" : "Q9VJU5"
      }
    }, {
      "data" : {
        "id" : "1965",
        "selected" : false,
        "regular" : "CG9572-RA",
        "shared_name" : "Q9W5X1",
        "Type" : "",
        "SUID" : 1965,
        "name" : "Q9W5X1"
      }
    }, {
      "data" : {
        "id" : "1964",
        "selected" : false,
        "regular" : "LpR1",
        "shared_name" : "Q9VBN1",
        "Type" : "",
        "SUID" : 1964,
        "name" : "Q9VBN1"
      }
    }, {
      "data" : {
        "id" : "1963",
        "selected" : false,
        "regular" : "CG3003",
        "shared_name" : "Q9W325",
        "Type" : "",
        "SUID" : 1963,
        "name" : "Q9W325"
      }
    }, {
      "data" : {
        "id" : "1962",
        "selected" : false,
        "regular" : "CG9170",
        "shared_name" : "Q9VXK9",
        "Type" : "BJORKLUND",
        "SUID" : 1962,
        "name" : "Q9VXK9"
      }
    }, {
      "data" : {
        "id" : "1961",
        "selected" : false,
        "regular" : "EF2",
        "shared_name" : "P13060",
        "Type" : "BJORKLUND",
        "SUID" : 1961,
        "name" : "P13060"
      }
    }, {
      "data" : {
        "id" : "1960",
        "selected" : false,
        "regular" : "Sry-alpha",
        "shared_name" : "P07666",
        "Type" : "",
        "SUID" : 1960,
        "name" : "P07666"
      }
    }, {
      "data" : {
        "id" : "1959",
        "selected" : false,
        "regular" : "Tm2",
        "shared_name" : "P09491",
        "Type" : "",
        "SUID" : 1959,
        "name" : "P09491"
      }
    }, {
      "data" : {
        "id" : "1958",
        "selected" : false,
        "regular" : "Pp1-87B",
        "shared_name" : "P12982",
        "Type" : "",
        "SUID" : 1958,
        "name" : "P12982"
      }
    }, {
      "data" : {
        "id" : "1957",
        "selected" : false,
        "regular" : "Pp1alpha-96A",
        "shared_name" : "P48461",
        "Type" : "BJORKLUND",
        "SUID" : 1957,
        "name" : "P48461"
      }
    }, {
      "data" : {
        "id" : "1956",
        "selected" : false,
        "regular" : "dysb",
        "shared_name" : "Q9VVT5",
        "Type" : "",
        "SUID" : 1956,
        "name" : "Q9VVT5"
      }
    }, {
      "data" : {
        "id" : "1955",
        "selected" : false,
        "regular" : "slam",
        "shared_name" : "Q9VME5",
        "Type" : "",
        "SUID" : 1955,
        "name" : "Q9VME5"
      }
    }, {
      "data" : {
        "id" : "1954",
        "selected" : false,
        "regular" : "rau",
        "shared_name" : "Q9VML8",
        "Type" : "",
        "SUID" : 1954,
        "name" : "Q9VML8"
      }
    }, {
      "data" : {
        "id" : "1953",
        "selected" : false,
        "regular" : "Zpr1",
        "shared_name" : "Q9W379",
        "Type" : "",
        "SUID" : 1953,
        "name" : "Q9W379"
      }
    }, {
      "data" : {
        "id" : "1952",
        "selected" : false,
        "regular" : "brk",
        "shared_name" : "Q9XTN4",
        "Type" : "",
        "SUID" : 1952,
        "name" : "Q9XTN4"
      }
    }, {
      "data" : {
        "id" : "1951",
        "selected" : false,
        "regular" : "Rpt4",
        "shared_name" : "Q9W414",
        "Type" : "BJORKLUND",
        "SUID" : 1951,
        "name" : "Q9W414"
      }
    }, {
      "data" : {
        "id" : "1950",
        "selected" : false,
        "regular" : "aru",
        "shared_name" : "Q8IPW1",
        "Type" : "",
        "SUID" : 1950,
        "name" : "Q8IPW1"
      }
    }, {
      "data" : {
        "id" : "1949",
        "selected" : false,
        "regular" : "mts",
        "shared_name" : "P23696",
        "Type" : "",
        "SUID" : 1949,
        "name" : "P23696"
      }
    }, {
      "data" : {
        "id" : "1948",
        "selected" : false,
        "regular" : "Rpt2",
        "shared_name" : "P48601",
        "Type" : "BJORKLUND",
        "SUID" : 1948,
        "name" : "P48601"
      }
    }, {
      "data" : {
        "id" : "1947",
        "selected" : false,
        "regular" : "Pegarn",
        "shared_name" : "Q9VU13",
        "Type" : "",
        "SUID" : 1947,
        "name" : "Q9VU13"
      }
    }, {
      "data" : {
        "id" : "1946",
        "selected" : false,
        "regular" : "CG32086",
        "shared_name" : "Q8IQG0",
        "Type" : "",
        "SUID" : 1946,
        "name" : "Q8IQG0"
      }
    }, {
      "data" : {
        "id" : "1945",
        "selected" : false,
        "regular" : "Rpt6",
        "shared_name" : "O18413",
        "Type" : "",
        "SUID" : 1945,
        "name" : "O18413"
      }
    }, {
      "data" : {
        "id" : "1944",
        "selected" : false,
        "regular" : "Rpt1",
        "shared_name" : "Q7KMQ0",
        "Type" : "BJORKLUND",
        "SUID" : 1944,
        "name" : "Q7KMQ0"
      }
    }, {
      "data" : {
        "id" : "1943",
        "selected" : false,
        "regular" : "Prosalpha6",
        "shared_name" : "P12881",
        "Type" : "BJORKLUND",
        "SUID" : 1943,
        "name" : "P12881"
      }
    }, {
      "data" : {
        "id" : "1942",
        "selected" : false,
        "regular" : "Prosbeta4",
        "shared_name" : "Q9VJJ0",
        "Type" : "",
        "SUID" : 1942,
        "name" : "Q9VJJ0"
      }
    }, {
      "data" : {
        "id" : "1941",
        "selected" : false,
        "regular" : "Prosalpha2",
        "shared_name" : "P40301",
        "Type" : "",
        "SUID" : 1941,
        "name" : "P40301"
      }
    }, {
      "data" : {
        "id" : "1940",
        "selected" : false,
        "regular" : "Prosbeta5",
        "shared_name" : "Q7K148",
        "Type" : "BJORKLUND",
        "SUID" : 1940,
        "name" : "Q7K148"
      }
    }, {
      "data" : {
        "id" : "1939",
        "selected" : false,
        "regular" : "esg",
        "shared_name" : "P25932",
        "Type" : "",
        "SUID" : 1939,
        "name" : "P25932"
      }
    }, {
      "data" : {
        "id" : "1938",
        "selected" : false,
        "regular" : "CG6569",
        "shared_name" : "Q9VD71",
        "Type" : "",
        "SUID" : 1938,
        "name" : "Q9VD71"
      }
    }, {
      "data" : {
        "id" : "1937",
        "selected" : false,
        "regular" : "Prosbeta7",
        "shared_name" : "Q9VNA5",
        "Type" : "",
        "SUID" : 1937,
        "name" : "Q9VNA5"
      }
    }, {
      "data" : {
        "id" : "1936",
        "selected" : false,
        "regular" : "Prosbeta3",
        "shared_name" : "Q9XYN7",
        "Type" : "BJORKLUND",
        "SUID" : 1936,
        "name" : "Q9XYN7"
      }
    }, {
      "data" : {
        "id" : "1935",
        "selected" : false,
        "regular" : "Prosalpha4",
        "shared_name" : "P22769",
        "Type" : "",
        "SUID" : 1935,
        "name" : "P22769"
      }
    }, {
      "data" : {
        "id" : "1934",
        "selected" : false,
        "regular" : "Rpn11",
        "shared_name" : "Q9V3H2",
        "Type" : "BJORKLUND",
        "SUID" : 1934,
        "name" : "Q9V3H2"
      }
    }, {
      "data" : {
        "id" : "1933",
        "selected" : false,
        "regular" : "Pabp2",
        "shared_name" : "Q7KNF2",
        "Type" : "BJORKLUND",
        "SUID" : 1933,
        "name" : "Q7KNF2"
      }
    }, {
      "data" : {
        "id" : "1932",
        "selected" : false,
        "regular" : "CG13458",
        "shared_name" : "Q9VUL2",
        "Type" : "",
        "SUID" : 1932,
        "name" : "Q9VUL2"
      }
    }, {
      "data" : {
        "id" : "1931",
        "selected" : false,
        "regular" : "CG17337",
        "shared_name" : "Q8MT58",
        "Type" : "",
        "SUID" : 1931,
        "name" : "Q8MT58"
      }
    }, {
      "data" : {
        "id" : "1930",
        "selected" : false,
        "regular" : "CG15580-RA",
        "shared_name" : "Q9VNK8",
        "Type" : "",
        "SUID" : 1930,
        "name" : "Q9VNK8"
      }
    }, {
      "data" : {
        "id" : "1929",
        "selected" : false,
        "regular" : "Fmr1",
        "shared_name" : "Q9NFU0",
        "Type" : "",
        "SUID" : 1929,
        "name" : "Q9NFU0"
      }
    }, {
      "data" : {
        "id" : "1928",
        "selected" : false,
        "regular" : "CG6357",
        "shared_name" : "A1Z9I0",
        "Type" : "",
        "SUID" : 1928,
        "name" : "A1Z9I0"
      }
    }, {
      "data" : {
        "id" : "1927",
        "selected" : false,
        "regular" : "dl",
        "shared_name" : "P15330",
        "Type" : "",
        "SUID" : 1927,
        "name" : "P15330"
      }
    }, {
      "data" : {
        "id" : "1926",
        "selected" : false,
        "regular" : "GM130",
        "shared_name" : "Q9W290",
        "Type" : "",
        "SUID" : 1926,
        "name" : "Q9W290"
      }
    }, {
      "data" : {
        "id" : "1925",
        "selected" : false,
        "regular" : "CG17265-RA",
        "shared_name" : "Q9VQK1",
        "Type" : "",
        "SUID" : 1925,
        "name" : "Q9VQK1"
      }
    }, {
      "data" : {
        "id" : "1924",
        "selected" : false,
        "regular" : "cnn",
        "shared_name" : "P54623",
        "Type" : "",
        "SUID" : 1924,
        "name" : "P54623"
      }
    }, {
      "data" : {
        "id" : "1923",
        "selected" : false,
        "regular" : "CHIP",
        "shared_name" : "Q9XYW6",
        "Type" : "",
        "SUID" : 1923,
        "name" : "Q9XYW6"
      }
    }, {
      "data" : {
        "id" : "1922",
        "selected" : false,
        "regular" : "Zasp66",
        "shared_name" : "Q8IQB4",
        "Type" : "",
        "SUID" : 1922,
        "name" : "Q8IQB4"
      }
    }, {
      "data" : {
        "id" : "1921",
        "selected" : false,
        "regular" : "CG7264",
        "shared_name" : "Q9VTP5",
        "Type" : "",
        "SUID" : 1921,
        "name" : "Q9VTP5"
      }
    }, {
      "data" : {
        "id" : "1920",
        "selected" : false,
        "regular" : "CG9925",
        "shared_name" : "Q9VFP5",
        "Type" : "",
        "SUID" : 1920,
        "name" : "Q9VFP5"
      }
    }, {
      "data" : {
        "id" : "1919",
        "selected" : false,
        "regular" : "Hrs",
        "shared_name" : "Q960X8",
        "Type" : "",
        "SUID" : 1919,
        "name" : "Q960X8"
      }
    }, {
      "data" : {
        "id" : "1918",
        "selected" : false,
        "regular" : "CkIIalpha",
        "shared_name" : "P08181",
        "Type" : "BJORKLUND",
        "SUID" : 1918,
        "name" : "P08181"
      }
    }, {
      "data" : {
        "id" : "1917",
        "selected" : false,
        "regular" : "th",
        "shared_name" : "Q24306",
        "Type" : "BJORKLUND",
        "SUID" : 1917,
        "name" : "Q24306"
      }
    }, {
      "data" : {
        "id" : "1916",
        "selected" : false,
        "regular" : "CG4554",
        "shared_name" : "Q9W246",
        "Type" : "BJORKLUND",
        "SUID" : 1916,
        "name" : "Q9W246"
      }
    }, {
      "data" : {
        "id" : "1915",
        "selected" : false,
        "regular" : "Tab2",
        "shared_name" : "Q6NQZ7",
        "Type" : "",
        "SUID" : 1915,
        "name" : "Q6NQZ7"
      }
    }, {
      "data" : {
        "id" : "1914",
        "selected" : false,
        "regular" : "sina",
        "shared_name" : "P21461",
        "Type" : "",
        "SUID" : 1914,
        "name" : "P21461"
      }
    }, {
      "data" : {
        "id" : "1913",
        "selected" : false,
        "regular" : "grim",
        "shared_name" : "Q24570",
        "Type" : "",
        "SUID" : 1913,
        "name" : "Q24570"
      }
    }, {
      "data" : {
        "id" : "1912",
        "selected" : false,
        "regular" : "stg",
        "shared_name" : "P20483",
        "Type" : "BJORKLUND",
        "SUID" : 1912,
        "name" : "P20483"
      }
    }, {
      "data" : {
        "id" : "1911",
        "selected" : false,
        "regular" : "CG7168",
        "shared_name" : "Q9VEB2",
        "Type" : "",
        "SUID" : 1911,
        "name" : "Q9VEB2"
      }
    }, {
      "data" : {
        "id" : "1910",
        "selected" : false,
        "regular" : "CG42369",
        "shared_name" : "Q9VME1",
        "Type" : "",
        "SUID" : 1910,
        "name" : "Q9VME1"
      }
    }, {
      "data" : {
        "id" : "1909",
        "selected" : false,
        "regular" : "CG10510-RA",
        "shared_name" : "Q9VP67",
        "Type" : "",
        "SUID" : 1909,
        "name" : "Q9VP67"
      }
    }, {
      "data" : {
        "id" : "1908",
        "selected" : false,
        "regular" : "Pkc98E",
        "shared_name" : "P13678",
        "Type" : "",
        "SUID" : 1908,
        "name" : "P13678"
      }
    }, {
      "data" : {
        "id" : "1907",
        "selected" : false,
        "regular" : "elB",
        "shared_name" : "Q9VJS8",
        "Type" : "",
        "SUID" : 1907,
        "name" : "Q9VJS8"
      }
    }, {
      "data" : {
        "id" : "1906",
        "selected" : false,
        "regular" : "CG4887-RA",
        "shared_name" : "Q9VPY4",
        "Type" : "",
        "SUID" : 1906,
        "name" : "Q9VPY4"
      }
    }, {
      "data" : {
        "id" : "1905",
        "selected" : false,
        "regular" : "CG31204-RA",
        "shared_name" : "Q8IMG8",
        "Type" : "",
        "SUID" : 1905,
        "name" : "Q8IMG8"
      }
    }, {
      "data" : {
        "id" : "1904",
        "selected" : false,
        "regular" : "Rbp6",
        "shared_name" : "Q9VVE5",
        "Type" : "",
        "SUID" : 1904,
        "name" : "Q9VVE5"
      }
    }, {
      "data" : {
        "id" : "1903",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q9VLQ8",
        "Type" : "BJORKLUND",
        "SUID" : 1903,
        "name" : "Q9VLQ8"
      }
    }, {
      "data" : {
        "id" : "1902",
        "selected" : false,
        "regular" : "Rpn8",
        "shared_name" : "P26270",
        "Type" : "BJORKLUND",
        "SUID" : 1902,
        "name" : "P26270"
      }
    }, {
      "data" : {
        "id" : "1901",
        "selected" : false,
        "regular" : "Rpn9",
        "shared_name" : "Q7KMP8",
        "Type" : "BJORKLUND",
        "SUID" : 1901,
        "name" : "Q7KMP8"
      }
    }, {
      "data" : {
        "id" : "1900",
        "selected" : false,
        "regular" : "snRNP-U1-70K",
        "shared_name" : "P17133",
        "Type" : "BJORKLUND",
        "SUID" : 1900,
        "name" : "P17133"
      }
    }, {
      "data" : {
        "id" : "1899",
        "selected" : false,
        "regular" : "OS9",
        "shared_name" : "Q9I7M1",
        "Type" : "",
        "SUID" : 1899,
        "name" : "Q9I7M1"
      }
    }, {
      "data" : {
        "id" : "1898",
        "selected" : false,
        "regular" : "CycE",
        "shared_name" : "P54733",
        "Type" : "BJORKLUND",
        "SUID" : 1898,
        "name" : "P54733"
      }
    }, {
      "data" : {
        "id" : "1897",
        "selected" : false,
        "regular" : "Traf6",
        "shared_name" : "Q9W3I9",
        "Type" : "",
        "SUID" : 1897,
        "name" : "Q9W3I9"
      }
    }, {
      "data" : {
        "id" : "1896",
        "selected" : false,
        "regular" : "CG1104",
        "shared_name" : "Q9VI55",
        "Type" : "",
        "SUID" : 1896,
        "name" : "Q9VI55"
      }
    }, {
      "data" : {
        "id" : "1895",
        "selected" : false,
        "regular" : "Ubqn",
        "shared_name" : "Q9VWD9",
        "Type" : "",
        "SUID" : 1895,
        "name" : "Q9VWD9"
      }
    }, {
      "data" : {
        "id" : "1894",
        "selected" : false,
        "regular" : "CG15646",
        "shared_name" : "Q9VXS4",
        "Type" : "",
        "SUID" : 1894,
        "name" : "Q9VXS4"
      }
    }, {
      "data" : {
        "id" : "1893",
        "selected" : false,
        "regular" : "CG30497",
        "shared_name" : "A1Z743",
        "Type" : "",
        "SUID" : 1893,
        "name" : "A1Z743"
      }
    }, {
      "data" : {
        "id" : "1892",
        "selected" : false,
        "regular" : "cdc2",
        "shared_name" : "P23572",
        "Type" : "BJORKLUND",
        "SUID" : 1892,
        "name" : "P23572"
      }
    }, {
      "data" : {
        "id" : "1891",
        "selected" : false,
        "regular" : "rux",
        "shared_name" : "P50445",
        "Type" : "",
        "SUID" : 1891,
        "name" : "P50445"
      }
    }, {
      "data" : {
        "id" : "1890",
        "selected" : false,
        "regular" : "Cdk4",
        "shared_name" : "Q7K306",
        "Type" : "BJORKLUND",
        "SUID" : 1890,
        "name" : "Q7K306"
      }
    }, {
      "data" : {
        "id" : "1889",
        "selected" : false,
        "regular" : "RPA2",
        "shared_name" : "Q9VIH1",
        "Type" : "",
        "SUID" : 1889,
        "name" : "Q9VIH1"
      }
    }, {
      "data" : {
        "id" : "1888",
        "selected" : false,
        "regular" : "Cdk5",
        "shared_name" : "P48609",
        "Type" : "",
        "SUID" : 1888,
        "name" : "P48609"
      }
    }, {
      "data" : {
        "id" : "1887",
        "selected" : false,
        "regular" : "cdc2c",
        "shared_name" : "P23573",
        "Type" : "BJORKLUND",
        "SUID" : 1887,
        "name" : "P23573"
      }
    }, {
      "data" : {
        "id" : "1886",
        "selected" : false,
        "regular" : "Snr1",
        "shared_name" : "Q24090",
        "Type" : "",
        "SUID" : 1886,
        "name" : "Q24090"
      }
    }, {
      "data" : {
        "id" : "1885",
        "selected" : false,
        "regular" : "RpS16",
        "shared_name" : "Q9W237",
        "Type" : "BJORKLUND",
        "SUID" : 1885,
        "name" : "Q9W237"
      }
    }, {
      "data" : {
        "id" : "1884",
        "selected" : false,
        "regular" : "skpC",
        "shared_name" : "Q9VWC4",
        "Type" : "",
        "SUID" : 1884,
        "name" : "Q9VWC4"
      }
    }, {
      "data" : {
        "id" : "1883",
        "selected" : false,
        "regular" : "Mst84Dc",
        "shared_name" : "Q01644",
        "Type" : "",
        "SUID" : 1883,
        "name" : "Q01644"
      }
    }, {
      "data" : {
        "id" : "1882",
        "selected" : false,
        "regular" : "CG32369",
        "shared_name" : "Q9VSB2",
        "Type" : "",
        "SUID" : 1882,
        "name" : "Q9VSB2"
      }
    }, {
      "data" : {
        "id" : "1881",
        "selected" : false,
        "regular" : "SPoCk",
        "shared_name" : "Q9VNR2",
        "Type" : "",
        "SUID" : 1881,
        "name" : "Q9VNR2"
      }
    }, {
      "data" : {
        "id" : "1880",
        "selected" : false,
        "regular" : "Patronin",
        "shared_name" : "A1ZAU8",
        "Type" : "BJORKLUND",
        "SUID" : 1880,
        "name" : "A1ZAU8"
      }
    }, {
      "data" : {
        "id" : "1879",
        "selected" : false,
        "regular" : "Atpalpha",
        "shared_name" : "P13607",
        "Type" : "BJORKLUND",
        "SUID" : 1879,
        "name" : "P13607"
      }
    }, {
      "data" : {
        "id" : "1878",
        "selected" : false,
        "regular" : "Cp1",
        "shared_name" : "Q95029",
        "Type" : "BJORKLUND",
        "SUID" : 1878,
        "name" : "Q95029"
      }
    }, {
      "data" : {
        "id" : "1877",
        "selected" : false,
        "regular" : "homer",
        "shared_name" : "O96607",
        "Type" : "",
        "SUID" : 1877,
        "name" : "O96607"
      }
    }, {
      "data" : {
        "id" : "1876",
        "selected" : false,
        "regular" : "Cpr47Ef",
        "shared_name" : "A1Z8H7",
        "Type" : "",
        "SUID" : 1876,
        "name" : "A1Z8H7"
      }
    }, {
      "data" : {
        "id" : "1875",
        "selected" : false,
        "regular" : "Vsx2",
        "shared_name" : "Q9W4B3",
        "Type" : "",
        "SUID" : 1875,
        "name" : "Q9W4B3"
      }
    }, {
      "data" : {
        "id" : "1874",
        "selected" : false,
        "regular" : "Sir2",
        "shared_name" : "Q9VK34",
        "Type" : "",
        "SUID" : 1874,
        "name" : "Q9VK34"
      }
    }, {
      "data" : {
        "id" : "1873",
        "selected" : false,
        "regular" : "Mst89B",
        "shared_name" : "Q9VEX4",
        "Type" : "",
        "SUID" : 1873,
        "name" : "Q9VEX4"
      }
    }, {
      "data" : {
        "id" : "1872",
        "selected" : false,
        "regular" : "RpL36",
        "shared_name" : "P49630",
        "Type" : "BJORKLUND",
        "SUID" : 1872,
        "name" : "P49630"
      }
    }, {
      "data" : {
        "id" : "1871",
        "selected" : false,
        "regular" : "RpL18A",
        "shared_name" : "P41093",
        "Type" : "BJORKLUND",
        "SUID" : 1871,
        "name" : "P41093"
      }
    }, {
      "data" : {
        "id" : "1870",
        "selected" : false,
        "regular" : "CG15576",
        "shared_name" : "Q9W4M0",
        "Type" : "",
        "SUID" : 1870,
        "name" : "Q9W4M0"
      }
    }, {
      "data" : {
        "id" : "1869",
        "selected" : false,
        "regular" : "CG18088-RA",
        "shared_name" : "Q9VLG3",
        "Type" : "",
        "SUID" : 1869,
        "name" : "Q9VLG3"
      }
    }, {
      "data" : {
        "id" : "1868",
        "selected" : false,
        "regular" : "ctp",
        "shared_name" : "Q24117",
        "Type" : "",
        "SUID" : 1868,
        "name" : "Q24117"
      }
    }, {
      "data" : {
        "id" : "1867",
        "selected" : false,
        "regular" : "bdg",
        "shared_name" : "Q0E961",
        "Type" : "",
        "SUID" : 1867,
        "name" : "Q0E961"
      }
    }, {
      "data" : {
        "id" : "1866",
        "selected" : false,
        "regular" : "rump",
        "shared_name" : "Q9VHC7",
        "Type" : "",
        "SUID" : 1866,
        "name" : "Q9VHC7"
      }
    }, {
      "data" : {
        "id" : "1865",
        "selected" : false,
        "regular" : "CG32581-RA",
        "shared_name" : "Q8IR26",
        "Type" : "",
        "SUID" : 1865,
        "name" : "Q8IR26"
      }
    }, {
      "data" : {
        "id" : "1864",
        "selected" : false,
        "regular" : "PGRP-LA",
        "shared_name" : "Q95T64",
        "Type" : "",
        "SUID" : 1864,
        "name" : "Q95T64"
      }
    }, {
      "data" : {
        "id" : "1863",
        "selected" : false,
        "regular" : "e(r)",
        "shared_name" : "Q24337",
        "Type" : "",
        "SUID" : 1863,
        "name" : "Q24337"
      }
    }, {
      "data" : {
        "id" : "1862",
        "selected" : false,
        "regular" : "CG34032",
        "shared_name" : "Q9VU23",
        "Type" : "",
        "SUID" : 1862,
        "name" : "Q9VU23"
      }
    }, {
      "data" : {
        "id" : "1861",
        "selected" : false,
        "regular" : "CG7296",
        "shared_name" : "Q8SXV4",
        "Type" : "",
        "SUID" : 1861,
        "name" : "Q8SXV4"
      }
    }, {
      "data" : {
        "id" : "1860",
        "selected" : false,
        "regular" : "CG15676",
        "shared_name" : "Q8T965",
        "Type" : "",
        "SUID" : 1860,
        "name" : "Q8T965"
      }
    }, {
      "data" : {
        "id" : "1859",
        "selected" : false,
        "regular" : "rev7",
        "shared_name" : "Q9VNE1",
        "Type" : "",
        "SUID" : 1859,
        "name" : "Q9VNE1"
      }
    }, {
      "data" : {
        "id" : "1858",
        "selected" : false,
        "regular" : "SmB",
        "shared_name" : "Q05856",
        "Type" : "",
        "SUID" : 1858,
        "name" : "Q05856"
      }
    }, {
      "data" : {
        "id" : "1857",
        "selected" : false,
        "regular" : "CG5708",
        "shared_name" : "Q9VL21",
        "Type" : "",
        "SUID" : 1857,
        "name" : "Q9VL21"
      }
    }, {
      "data" : {
        "id" : "1856",
        "selected" : false,
        "regular" : "tws",
        "shared_name" : "P36872",
        "Type" : "",
        "SUID" : 1856,
        "name" : "P36872"
      }
    }, {
      "data" : {
        "id" : "1855",
        "selected" : false,
        "regular" : "CycC",
        "shared_name" : "P25008",
        "Type" : "",
        "SUID" : 1855,
        "name" : "P25008"
      }
    }, {
      "data" : {
        "id" : "1854",
        "selected" : false,
        "regular" : "CG13806",
        "shared_name" : "Q8SXL5",
        "Type" : "",
        "SUID" : 1854,
        "name" : "Q8SXL5"
      }
    }, {
      "data" : {
        "id" : "1853",
        "selected" : false,
        "regular" : "Sox21b",
        "shared_name" : "Q9VUD3",
        "Type" : "",
        "SUID" : 1853,
        "name" : "Q9VUD3"
      }
    }, {
      "data" : {
        "id" : "1852",
        "selected" : false,
        "regular" : "SAK",
        "shared_name" : "O97143",
        "Type" : "",
        "SUID" : 1852,
        "name" : "O97143"
      }
    }, {
      "data" : {
        "id" : "1851",
        "selected" : false,
        "regular" : "spn-A",
        "shared_name" : "Q27297",
        "Type" : "",
        "SUID" : 1851,
        "name" : "Q27297"
      }
    }, {
      "data" : {
        "id" : "1850",
        "selected" : false,
        "regular" : "CycG",
        "shared_name" : "Q95TJ9",
        "Type" : "",
        "SUID" : 1850,
        "name" : "Q95TJ9"
      }
    }, {
      "data" : {
        "id" : "1849",
        "selected" : false,
        "regular" : "CG5731",
        "shared_name" : "Q9VL27",
        "Type" : "",
        "SUID" : 1849,
        "name" : "Q9VL27"
      }
    }, {
      "data" : {
        "id" : "1848",
        "selected" : false,
        "regular" : "sug",
        "shared_name" : "Q7K0S9",
        "Type" : "",
        "SUID" : 1848,
        "name" : "Q7K0S9"
      }
    }, {
      "data" : {
        "id" : "1847",
        "selected" : false,
        "regular" : "CycJ",
        "shared_name" : "Q9VZP3",
        "Type" : "",
        "SUID" : 1847,
        "name" : "Q9VZP3"
      }
    }, {
      "data" : {
        "id" : "1846",
        "selected" : false,
        "regular" : "bcd",
        "shared_name" : "P09081",
        "Type" : "",
        "SUID" : 1846,
        "name" : "P09081"
      }
    }, {
      "data" : {
        "id" : "1845",
        "selected" : false,
        "regular" : "CSN3",
        "shared_name" : "Q8SYG2",
        "Type" : "BJORKLUND",
        "SUID" : 1845,
        "name" : "Q8SYG2"
      }
    }, {
      "data" : {
        "id" : "1844",
        "selected" : false,
        "regular" : "CenG1A",
        "shared_name" : "Q9NGC3",
        "Type" : "",
        "SUID" : 1844,
        "name" : "Q9NGC3"
      }
    }, {
      "data" : {
        "id" : "1843",
        "selected" : false,
        "regular" : "eIF3-S9",
        "shared_name" : "Q0E940",
        "Type" : "BJORKLUND",
        "SUID" : 1843,
        "name" : "Q0E940"
      }
    }, {
      "data" : {
        "id" : "1842",
        "selected" : false,
        "regular" : "Csk",
        "shared_name" : "Q9VGK8",
        "Type" : "",
        "SUID" : 1842,
        "name" : "Q9VGK8"
      }
    }, {
      "data" : {
        "id" : "1841",
        "selected" : false,
        "regular" : "CG13900",
        "shared_name" : "Q8T9L6",
        "Type" : "",
        "SUID" : 1841,
        "name" : "Q8T9L6"
      }
    }, {
      "data" : {
        "id" : "1840",
        "selected" : false,
        "regular" : "pan",
        "shared_name" : "P91943",
        "Type" : "BJORKLUND",
        "SUID" : 1840,
        "name" : "P91943"
      }
    }, {
      "data" : {
        "id" : "1839",
        "selected" : false,
        "regular" : "fry",
        "shared_name" : "Q9VT28",
        "Type" : "",
        "SUID" : 1839,
        "name" : "Q9VT28"
      }
    }, {
      "data" : {
        "id" : "1838",
        "selected" : false,
        "regular" : "CG5568",
        "shared_name" : "Q9VRQ4",
        "Type" : "",
        "SUID" : 1838,
        "name" : "Q9VRQ4"
      }
    }, {
      "data" : {
        "id" : "1837",
        "selected" : false,
        "regular" : "EG:25E8.4",
        "shared_name" : "O46070",
        "Type" : "",
        "SUID" : 1837,
        "name" : "O46070"
      }
    }, {
      "data" : {
        "id" : "1836",
        "selected" : false,
        "regular" : "skap",
        "shared_name" : "Q95U38",
        "Type" : "",
        "SUID" : 1836,
        "name" : "Q95U38"
      }
    }, {
      "data" : {
        "id" : "1835",
        "selected" : false,
        "regular" : "TH1",
        "shared_name" : "Q24134",
        "Type" : "",
        "SUID" : 1835,
        "name" : "Q24134"
      }
    }, {
      "data" : {
        "id" : "1834",
        "selected" : false,
        "regular" : "Dfd",
        "shared_name" : "P07548",
        "Type" : "",
        "SUID" : 1834,
        "name" : "P07548"
      }
    }, {
      "data" : {
        "id" : "1833",
        "selected" : false,
        "regular" : "CG11486-RB",
        "shared_name" : "Q9I7T8",
        "Type" : "",
        "SUID" : 1833,
        "name" : "Q9I7T8"
      }
    }, {
      "data" : {
        "id" : "1832",
        "selected" : false,
        "regular" : "EcR",
        "shared_name" : "P34021",
        "Type" : "",
        "SUID" : 1832,
        "name" : "P34021"
      }
    }, {
      "data" : {
        "id" : "1831",
        "selected" : false,
        "regular" : "CG7922",
        "shared_name" : "Q9VDA0",
        "Type" : "",
        "SUID" : 1831,
        "name" : "Q9VDA0"
      }
    }, {
      "data" : {
        "id" : "1830",
        "selected" : false,
        "regular" : "CG6985",
        "shared_name" : "Q9VCU8",
        "Type" : "",
        "SUID" : 1830,
        "name" : "Q9VCU8"
      }
    }, {
      "data" : {
        "id" : "1829",
        "selected" : false,
        "regular" : "CG18745",
        "shared_name" : "Q9I7L0",
        "Type" : "",
        "SUID" : 1829,
        "name" : "Q9I7L0"
      }
    }, {
      "data" : {
        "id" : "1828",
        "selected" : false,
        "regular" : "CG13845",
        "shared_name" : "Q9VD05",
        "Type" : "",
        "SUID" : 1828,
        "name" : "Q9VD05"
      }
    }, {
      "data" : {
        "id" : "1827",
        "selected" : false,
        "regular" : "Pp4-19C",
        "shared_name" : "O76932",
        "Type" : "BJORKLUND",
        "SUID" : 1827,
        "name" : "O76932"
      }
    }, {
      "data" : {
        "id" : "1826",
        "selected" : false,
        "regular" : "CG31646",
        "shared_name" : "Q9VMN6",
        "Type" : "",
        "SUID" : 1826,
        "name" : "Q9VMN6"
      }
    }, {
      "data" : {
        "id" : "1825",
        "selected" : false,
        "regular" : "rols",
        "shared_name" : "Q9VTS9",
        "Type" : "",
        "SUID" : 1825,
        "name" : "Q9VTS9"
      }
    }, {
      "data" : {
        "id" : "1824",
        "selected" : false,
        "regular" : "hoip",
        "shared_name" : "Q9U3Z7",
        "Type" : "",
        "SUID" : 1824,
        "name" : "Q9U3Z7"
      }
    }, {
      "data" : {
        "id" : "1823",
        "selected" : false,
        "regular" : "eIF3-S10",
        "shared_name" : "Q9VN25",
        "Type" : "BJORKLUND",
        "SUID" : 1823,
        "name" : "Q9VN25"
      }
    }, {
      "data" : {
        "id" : "1822",
        "selected" : false,
        "regular" : "CG3731",
        "shared_name" : "Q9VFF0",
        "Type" : "",
        "SUID" : 1822,
        "name" : "Q9VFF0"
      }
    }, {
      "data" : {
        "id" : "1821",
        "selected" : false,
        "regular" : "CG9184",
        "shared_name" : "Q9W0H1",
        "Type" : "",
        "SUID" : 1821,
        "name" : "Q9W0H1"
      }
    }, {
      "data" : {
        "id" : "1820",
        "selected" : false,
        "regular" : "BcDNA.GH04962",
        "shared_name" : "Q7KMM4",
        "Type" : "",
        "SUID" : 1820,
        "name" : "Q7KMM4"
      }
    }, {
      "data" : {
        "id" : "1819",
        "selected" : false,
        "regular" : "Art7",
        "shared_name" : "Q9W1V1",
        "Type" : "",
        "SUID" : 1819,
        "name" : "Q9W1V1"
      }
    }, {
      "data" : {
        "id" : "1818",
        "selected" : false,
        "regular" : "Chc",
        "shared_name" : "P29742",
        "Type" : "",
        "SUID" : 1818,
        "name" : "P29742"
      }
    }, {
      "data" : {
        "id" : "1817",
        "selected" : false,
        "regular" : "Doc1",
        "shared_name" : "Q9U8L5",
        "Type" : "",
        "SUID" : 1817,
        "name" : "Q9U8L5"
      }
    }, {
      "data" : {
        "id" : "1816",
        "selected" : false,
        "regular" : "eIF3-S8",
        "shared_name" : "A1ZAX1",
        "Type" : "",
        "SUID" : 1816,
        "name" : "A1ZAX1"
      }
    }, {
      "data" : {
        "id" : "1815",
        "selected" : false,
        "regular" : "ftz-f1",
        "shared_name" : "P33244",
        "Type" : "",
        "SUID" : 1815,
        "name" : "P33244"
      }
    }, {
      "data" : {
        "id" : "1814",
        "selected" : false,
        "regular" : "kni",
        "shared_name" : "P10734",
        "Type" : "",
        "SUID" : 1814,
        "name" : "P10734"
      }
    }, {
      "data" : {
        "id" : "1813",
        "selected" : false,
        "regular" : "nau",
        "shared_name" : "P22816",
        "Type" : "",
        "SUID" : 1813,
        "name" : "P22816"
      }
    }, {
      "data" : {
        "id" : "1812",
        "selected" : false,
        "regular" : "noi",
        "shared_name" : "O46106",
        "Type" : "",
        "SUID" : 1812,
        "name" : "O46106"
      }
    }, {
      "data" : {
        "id" : "1811",
        "selected" : false,
        "regular" : "skd",
        "shared_name" : "Q7KTX8",
        "Type" : "",
        "SUID" : 1811,
        "name" : "Q7KTX8"
      }
    }, {
      "data" : {
        "id" : "1810",
        "selected" : false,
        "regular" : "CkIalpha",
        "shared_name" : "P54367",
        "Type" : "BJORKLUND",
        "SUID" : 1810,
        "name" : "P54367"
      }
    }, {
      "data" : {
        "id" : "1809",
        "selected" : false,
        "regular" : "CG5953",
        "shared_name" : "Q9VJK4",
        "Type" : "BJORKLUND",
        "SUID" : 1809,
        "name" : "Q9VJK4"
      }
    }, {
      "data" : {
        "id" : "1808",
        "selected" : false,
        "regular" : "slmb",
        "shared_name" : "Q9VDE3",
        "Type" : "",
        "SUID" : 1808,
        "name" : "Q9VDE3"
      }
    }, {
      "data" : {
        "id" : "1807",
        "selected" : false,
        "regular" : "CG3107",
        "shared_name" : "Q9V9E3",
        "Type" : "BJORKLUND",
        "SUID" : 1807,
        "name" : "Q9V9E3"
      }
    }, {
      "data" : {
        "id" : "1806",
        "selected" : false,
        "regular" : "RpL28",
        "shared_name" : "Q9VZS5",
        "Type" : "BJORKLUND",
        "SUID" : 1806,
        "name" : "Q9VZS5"
      }
    }, {
      "data" : {
        "id" : "1805",
        "selected" : false,
        "regular" : "CG3335",
        "shared_name" : "Q9VT19",
        "Type" : "BJORKLUND",
        "SUID" : 1805,
        "name" : "Q9VT19"
      }
    }, {
      "data" : {
        "id" : "1804",
        "selected" : false,
        "regular" : "Poxm",
        "shared_name" : "P23757",
        "Type" : "",
        "SUID" : 1804,
        "name" : "P23757"
      }
    }, {
      "data" : {
        "id" : "1803",
        "selected" : false,
        "regular" : "RpL28",
        "shared_name" : "D1Z3A1",
        "Type" : "BJORKLUND",
        "SUID" : 1803,
        "name" : "D1Z3A1"
      }
    }, {
      "data" : {
        "id" : "1802",
        "selected" : false,
        "regular" : "Dl",
        "shared_name" : "P10041",
        "Type" : "",
        "SUID" : 1802,
        "name" : "P10041"
      }
    }, {
      "data" : {
        "id" : "1801",
        "selected" : false,
        "shared_name" : "Q8IPC2",
        "Type" : "",
        "SUID" : 1801,
        "name" : "Q8IPC2"
      }
    }, {
      "data" : {
        "id" : "1800",
        "selected" : false,
        "regular" : "CG13085",
        "shared_name" : "Q9VIW8",
        "Type" : "",
        "SUID" : 1800,
        "name" : "Q9VIW8"
      }
    }, {
      "data" : {
        "id" : "1799",
        "selected" : false,
        "regular" : "CG12508",
        "shared_name" : "Q9VIQ2",
        "Type" : "",
        "SUID" : 1799,
        "name" : "Q9VIQ2"
      }
    }, {
      "data" : {
        "id" : "1798",
        "selected" : false,
        "regular" : "CG7763",
        "shared_name" : "A1Z8L7",
        "Type" : "",
        "SUID" : 1798,
        "name" : "A1Z8L7"
      }
    }, {
      "data" : {
        "id" : "1797",
        "selected" : false,
        "regular" : "CG9316",
        "shared_name" : "Q9VIK3",
        "Type" : "",
        "SUID" : 1797,
        "name" : "Q9VIK3"
      }
    }, {
      "data" : {
        "id" : "1796",
        "selected" : false,
        "regular" : "Prosalpha7",
        "shared_name" : "Q9V5C6",
        "Type" : "",
        "SUID" : 1796,
        "name" : "Q9V5C6"
      }
    }, {
      "data" : {
        "id" : "1795",
        "selected" : false,
        "regular" : "RpL19",
        "shared_name" : "P36241",
        "Type" : "BJORKLUND",
        "SUID" : 1795,
        "name" : "P36241"
      }
    }, {
      "data" : {
        "id" : "1794",
        "selected" : false,
        "regular" : "CG11586-RA",
        "shared_name" : "Q9VZF0",
        "Type" : "",
        "SUID" : 1794,
        "name" : "Q9VZF0"
      }
    }, {
      "data" : {
        "id" : "1793",
        "selected" : false,
        "regular" : "da",
        "shared_name" : "P11420",
        "Type" : "",
        "SUID" : 1793,
        "name" : "P11420"
      }
    }, {
      "data" : {
        "id" : "1792",
        "selected" : false,
        "regular" : "CG5174",
        "shared_name" : "A1ZB77",
        "Type" : "",
        "SUID" : 1792,
        "name" : "A1ZB77"
      }
    }, {
      "data" : {
        "id" : "1791",
        "selected" : false,
        "regular" : "CG7379",
        "shared_name" : "Q9VEF5",
        "Type" : "",
        "SUID" : 1791,
        "name" : "Q9VEF5"
      }
    }, {
      "data" : {
        "id" : "1790",
        "selected" : false,
        "regular" : "Rpn3",
        "shared_name" : "P25161",
        "Type" : "BJORKLUND",
        "SUID" : 1790,
        "name" : "P25161"
      }
    }, {
      "data" : {
        "id" : "1789",
        "selected" : false,
        "regular" : "blos2",
        "shared_name" : "Q9VTE0",
        "Type" : "",
        "SUID" : 1789,
        "name" : "Q9VTE0"
      }
    }, {
      "data" : {
        "id" : "1788",
        "selected" : false,
        "regular" : "S6k",
        "shared_name" : "Q94533",
        "Type" : "BJORKLUND",
        "SUID" : 1788,
        "name" : "Q94533"
      }
    }, {
      "data" : {
        "id" : "1787",
        "selected" : false,
        "regular" : "mRpL27",
        "shared_name" : "Q86BM8",
        "Type" : "BJORKLUND",
        "SUID" : 1787,
        "name" : "Q86BM8"
      }
    }, {
      "data" : {
        "id" : "1786",
        "selected" : false,
        "regular" : "D",
        "shared_name" : "Q24533",
        "Type" : "",
        "SUID" : 1786,
        "name" : "Q24533"
      }
    }, {
      "data" : {
        "id" : "1785",
        "selected" : false,
        "regular" : "14-3-3epsilon",
        "shared_name" : "P92177",
        "Type" : "BJORKLUND",
        "SUID" : 1785,
        "name" : "P92177"
      }
    }, {
      "data" : {
        "id" : "1784",
        "selected" : false,
        "regular" : "Ubx",
        "shared_name" : "P83949",
        "Type" : "",
        "SUID" : 1784,
        "name" : "P83949"
      }
    }, {
      "data" : {
        "id" : "1783",
        "selected" : false,
        "regular" : "chico",
        "shared_name" : "Q9XTN2",
        "Type" : "",
        "SUID" : 1783,
        "name" : "Q9XTN2"
      }
    }, {
      "data" : {
        "id" : "1782",
        "selected" : false,
        "regular" : "CG3815",
        "shared_name" : "Q9W410",
        "Type" : "BJORKLUND",
        "SUID" : 1782,
        "name" : "Q9W410"
      }
    }, {
      "data" : {
        "id" : "1781",
        "selected" : false,
        "regular" : "RpL34b",
        "shared_name" : "Q9VHE5",
        "Type" : "BJORKLUND",
        "SUID" : 1781,
        "name" : "Q9VHE5"
      }
    }, {
      "data" : {
        "id" : "1780",
        "selected" : false,
        "regular" : "sav",
        "shared_name" : "Q9VCR6",
        "Type" : "",
        "SUID" : 1780,
        "name" : "Q9VCR6"
      }
    }, {
      "data" : {
        "id" : "1779",
        "selected" : false,
        "regular" : "Pli",
        "shared_name" : "O77237",
        "Type" : "",
        "SUID" : 1779,
        "name" : "O77237"
      }
    }, {
      "data" : {
        "id" : "1778",
        "selected" : false,
        "regular" : "CG18496",
        "shared_name" : "Q9VF74",
        "Type" : "",
        "SUID" : 1778,
        "name" : "Q9VF74"
      }
    }, {
      "data" : {
        "id" : "1777",
        "selected" : false,
        "regular" : "CG9593",
        "shared_name" : "Q9VF34",
        "Type" : "",
        "SUID" : 1777,
        "name" : "Q9VF34"
      }
    }, {
      "data" : {
        "id" : "1776",
        "selected" : false,
        "regular" : "RpS3",
        "shared_name" : "Q06559",
        "Type" : "BJORKLUND",
        "SUID" : 1776,
        "name" : "Q06559"
      }
    }, {
      "data" : {
        "id" : "1775",
        "selected" : false,
        "regular" : "CG10147",
        "shared_name" : "Q9VRX0",
        "Type" : "",
        "SUID" : 1775,
        "name" : "Q9VRX0"
      }
    }, {
      "data" : {
        "id" : "1774",
        "selected" : false,
        "regular" : "CG32638-RB",
        "shared_name" : "Q8IR72",
        "Type" : "BJORKLUND",
        "SUID" : 1774,
        "name" : "Q8IR72"
      }
    }, {
      "data" : {
        "id" : "1773",
        "selected" : false,
        "regular" : "His2Av",
        "shared_name" : "P08985",
        "Type" : "",
        "SUID" : 1773,
        "name" : "P08985"
      }
    }, {
      "data" : {
        "id" : "1772",
        "selected" : false,
        "regular" : "Sam-S",
        "shared_name" : "P40320",
        "Type" : "BJORKLUND",
        "SUID" : 1772,
        "name" : "P40320"
      }
    }, {
      "data" : {
        "id" : "1771",
        "selected" : false,
        "regular" : "RpL7A",
        "shared_name" : "P46223",
        "Type" : "BJORKLUND",
        "SUID" : 1771,
        "name" : "P46223"
      }
    }, {
      "data" : {
        "id" : "1770",
        "selected" : false,
        "regular" : "RpS2",
        "shared_name" : "P31009",
        "Type" : "BJORKLUND",
        "SUID" : 1770,
        "name" : "P31009"
      }
    }, {
      "data" : {
        "id" : "1769",
        "selected" : false,
        "regular" : "wds",
        "shared_name" : "Q9V3J8",
        "Type" : "BJORKLUND",
        "SUID" : 1769,
        "name" : "Q9V3J8"
      }
    }, {
      "data" : {
        "id" : "1768",
        "selected" : false,
        "regular" : "sgl",
        "shared_name" : "O02373",
        "Type" : "BJORKLUND",
        "SUID" : 1768,
        "name" : "O02373"
      }
    }, {
      "data" : {
        "id" : "1767",
        "selected" : false,
        "regular" : "Hmt4-20",
        "shared_name" : "Q9W5E0",
        "Type" : "BJORKLUND",
        "SUID" : 1767,
        "name" : "Q9W5E0"
      }
    }, {
      "data" : {
        "id" : "1766",
        "selected" : false,
        "regular" : "Arp6",
        "shared_name" : "P45890",
        "Type" : "",
        "SUID" : 1766,
        "name" : "P45890"
      }
    }, {
      "data" : {
        "id" : "1765",
        "selected" : false,
        "regular" : "Vps39",
        "shared_name" : "Q9VEA2",
        "Type" : "",
        "SUID" : 1765,
        "name" : "Q9VEA2"
      }
    }, {
      "data" : {
        "id" : "1764",
        "selected" : false,
        "regular" : "rdx",
        "shared_name" : "Q9VFP2",
        "Type" : "",
        "SUID" : 1764,
        "name" : "Q9VFP2"
      }
    }, {
      "data" : {
        "id" : "1763",
        "selected" : false,
        "regular" : "Mst98Ca",
        "shared_name" : "Q9VAW8",
        "Type" : "",
        "SUID" : 1763,
        "name" : "Q9VAW8"
      }
    }, {
      "data" : {
        "id" : "1762",
        "selected" : false,
        "regular" : "RpS13",
        "shared_name" : "Q03334",
        "Type" : "BJORKLUND",
        "SUID" : 1762,
        "name" : "Q03334"
      }
    }, {
      "data" : {
        "id" : "1761",
        "selected" : false,
        "regular" : "CG10274",
        "shared_name" : "Q9VRV3",
        "Type" : "",
        "SUID" : 1761,
        "name" : "Q9VRV3"
      }
    }, {
      "data" : {
        "id" : "1760",
        "selected" : false,
        "regular" : "CG11334",
        "shared_name" : "Q9V9X4",
        "Type" : "",
        "SUID" : 1760,
        "name" : "Q9V9X4"
      }
    }, {
      "data" : {
        "id" : "1759",
        "selected" : false,
        "regular" : "Obp47b",
        "shared_name" : "A1Z8I9",
        "Type" : "",
        "SUID" : 1759,
        "name" : "A1Z8I9"
      }
    }, {
      "data" : {
        "id" : "1758",
        "selected" : false,
        "regular" : "Sgf11",
        "shared_name" : "Q9VVR6",
        "Type" : "",
        "SUID" : 1758,
        "name" : "Q9VVR6"
      }
    }, {
      "data" : {
        "id" : "1757",
        "selected" : false,
        "regular" : "zormin",
        "shared_name" : "Q9W053",
        "Type" : "",
        "SUID" : 1757,
        "name" : "Q9W053"
      }
    }, {
      "data" : {
        "id" : "1756",
        "selected" : false,
        "regular" : "CG4853-RA",
        "shared_name" : "A1ZAU6",
        "Type" : "",
        "SUID" : 1756,
        "name" : "A1ZAU6"
      }
    }, {
      "data" : {
        "id" : "1755",
        "selected" : false,
        "regular" : "CG8155",
        "shared_name" : "Q5BI03",
        "Type" : "",
        "SUID" : 1755,
        "name" : "Q5BI03"
      }
    }, {
      "data" : {
        "id" : "1754",
        "selected" : false,
        "regular" : "Sirt7",
        "shared_name" : "Q9VAQ1",
        "Type" : "",
        "SUID" : 1754,
        "name" : "Q9VAQ1"
      }
    }, {
      "data" : {
        "id" : "1753",
        "selected" : false,
        "regular" : "CG6724",
        "shared_name" : "Q9VKQ3",
        "Type" : "",
        "SUID" : 1753,
        "name" : "Q9VKQ3"
      }
    }, {
      "data" : {
        "id" : "1752",
        "selected" : false,
        "regular" : "CG11672",
        "shared_name" : "Q9VHT8",
        "Type" : "",
        "SUID" : 1752,
        "name" : "Q9VHT8"
      }
    }, {
      "data" : {
        "id" : "1751",
        "selected" : false,
        "regular" : "EG:BACR37P7.5",
        "shared_name" : "Q9V3G9",
        "Type" : "",
        "SUID" : 1751,
        "name" : "Q9V3G9"
      }
    }, {
      "data" : {
        "id" : "1750",
        "selected" : false,
        "regular" : "CG17127",
        "shared_name" : "Q9VKQ2",
        "Type" : "",
        "SUID" : 1750,
        "name" : "Q9VKQ2"
      }
    }, {
      "data" : {
        "id" : "1749",
        "selected" : false,
        "regular" : "Mlc2",
        "shared_name" : "P18432",
        "Type" : "",
        "SUID" : 1749,
        "name" : "P18432"
      }
    }, {
      "data" : {
        "id" : "1748",
        "selected" : false,
        "regular" : "RpS8",
        "shared_name" : "Q8MLY8",
        "Type" : "BJORKLUND",
        "SUID" : 1748,
        "name" : "Q8MLY8"
      }
    }, {
      "data" : {
        "id" : "1747",
        "selected" : false,
        "regular" : "hdc",
        "shared_name" : "Q8IMI6",
        "Type" : "BJORKLUND",
        "SUID" : 1747,
        "name" : "Q8IMI6"
      }
    }, {
      "data" : {
        "id" : "1746",
        "selected" : false,
        "regular" : "hdc",
        "shared_name" : "Q9N2M8",
        "Type" : "BJORKLUND",
        "SUID" : 1746,
        "name" : "Q9N2M8"
      }
    }, {
      "data" : {
        "id" : "1745",
        "selected" : false,
        "regular" : "alpha-Man-II",
        "shared_name" : "Q24451",
        "Type" : "BJORKLUND",
        "SUID" : 1745,
        "name" : "Q24451"
      }
    }, {
      "data" : {
        "id" : "1744",
        "selected" : false,
        "regular" : "CG13993",
        "shared_name" : "Q9VMH8",
        "Type" : "BJORKLUND",
        "SUID" : 1744,
        "name" : "Q9VMH8"
      }
    }, {
      "data" : {
        "id" : "1743",
        "selected" : false,
        "regular" : "CG18764",
        "shared_name" : "Q9I7J8",
        "Type" : "",
        "SUID" : 1743,
        "name" : "Q9I7J8"
      }
    }, {
      "data" : {
        "id" : "1742",
        "selected" : false,
        "regular" : "CG7185",
        "shared_name" : "Q9VSH4",
        "Type" : "",
        "SUID" : 1742,
        "name" : "Q9VSH4"
      }
    }, {
      "data" : {
        "id" : "1741",
        "selected" : false,
        "regular" : "Rca1",
        "shared_name" : "Q9VM76",
        "Type" : "",
        "SUID" : 1741,
        "name" : "Q9VM76"
      }
    }, {
      "data" : {
        "id" : "1740",
        "selected" : false,
        "regular" : "Skp2",
        "shared_name" : "Q7YZ95",
        "Type" : "BJORKLUND",
        "SUID" : 1740,
        "name" : "Q7YZ95"
      }
    }, {
      "data" : {
        "id" : "1739",
        "selected" : false,
        "regular" : "CG14317-RA",
        "shared_name" : "Q9VED4",
        "Type" : "",
        "SUID" : 1739,
        "name" : "Q9VED4"
      }
    }, {
      "data" : {
        "id" : "1738",
        "selected" : false,
        "regular" : "CG14937",
        "shared_name" : "Q9VKF2",
        "Type" : "",
        "SUID" : 1738,
        "name" : "Q9VKF2"
      }
    }, {
      "data" : {
        "id" : "1737",
        "selected" : false,
        "regular" : "morgue",
        "shared_name" : "Q9Y165",
        "Type" : "",
        "SUID" : 1737,
        "name" : "Q9Y165"
      }
    }, {
      "data" : {
        "id" : "1736",
        "selected" : false,
        "regular" : "Doa",
        "shared_name" : "P49762",
        "Type" : "",
        "SUID" : 1736,
        "name" : "P49762"
      }
    }, {
      "data" : {
        "id" : "1735",
        "selected" : false,
        "regular" : "MEP-1",
        "shared_name" : "Q0E8J0",
        "Type" : "",
        "SUID" : 1735,
        "name" : "Q0E8J0"
      }
    }, {
      "data" : {
        "id" : "1734",
        "selected" : false,
        "regular" : "RpL24",
        "shared_name" : "Q9VJY6",
        "Type" : "BJORKLUND",
        "SUID" : 1734,
        "name" : "Q9VJY6"
      }
    }, {
      "data" : {
        "id" : "1733",
        "selected" : false,
        "regular" : "CG4704",
        "shared_name" : "Q9VCT5",
        "Type" : "",
        "SUID" : 1733,
        "name" : "Q9VCT5"
      }
    }, {
      "data" : {
        "id" : "1732",
        "selected" : false,
        "regular" : "MAPk-Ak2",
        "shared_name" : "P49071",
        "Type" : "BJORKLUND",
        "SUID" : 1732,
        "name" : "P49071"
      }
    }, {
      "data" : {
        "id" : "1731",
        "selected" : false,
        "regular" : "p38b",
        "shared_name" : "O61443",
        "Type" : "",
        "SUID" : 1731,
        "name" : "O61443"
      }
    }, {
      "data" : {
        "id" : "1730",
        "selected" : false,
        "regular" : "eIF4G",
        "shared_name" : "O61380",
        "Type" : "BJORKLUND",
        "SUID" : 1730,
        "name" : "O61380"
      }
    }, {
      "data" : {
        "id" : "1729",
        "selected" : false,
        "regular" : "Tsc1",
        "shared_name" : "Q9VCC9",
        "Type" : "BJORKLUND",
        "SUID" : 1729,
        "name" : "Q9VCC9"
      }
    }, {
      "data" : {
        "id" : "1728",
        "selected" : false,
        "regular" : "sax",
        "shared_name" : "Q7JQ36",
        "Type" : "BJORKLUND",
        "SUID" : 1728,
        "name" : "Q7JQ36"
      }
    }, {
      "data" : {
        "id" : "1727",
        "selected" : false,
        "regular" : "spir",
        "shared_name" : "Q9U1K1",
        "Type" : "BJORKLUND",
        "SUID" : 1727,
        "name" : "Q9U1K1"
      }
    }, {
      "data" : {
        "id" : "1726",
        "selected" : false,
        "regular" : "RpS15",
        "shared_name" : "Q7JZW2",
        "Type" : "BJORKLUND",
        "SUID" : 1726,
        "name" : "Q7JZW2"
      }
    }, {
      "data" : {
        "id" : "1725",
        "selected" : false,
        "regular" : "M1BP",
        "shared_name" : "Q9VHM3",
        "Type" : "",
        "SUID" : 1725,
        "name" : "Q9VHM3"
      }
    }, {
      "data" : {
        "id" : "1724",
        "selected" : false,
        "regular" : "Nak",
        "shared_name" : "Q9VJ30",
        "Type" : "BJORKLUND",
        "SUID" : 1724,
        "name" : "Q9VJ30"
      }
    }, {
      "data" : {
        "id" : "1723",
        "selected" : false,
        "regular" : "polo",
        "shared_name" : "P52304",
        "Type" : "BJORKLUND",
        "SUID" : 1723,
        "name" : "P52304"
      }
    }, {
      "data" : {
        "id" : "1722",
        "selected" : false,
        "regular" : "RpL22",
        "shared_name" : "P50887",
        "Type" : "BJORKLUND",
        "SUID" : 1722,
        "name" : "P50887"
      }
    }, {
      "data" : {
        "id" : "1721",
        "selected" : false,
        "regular" : "Lk6",
        "shared_name" : "Q9VGI4",
        "Type" : "",
        "SUID" : 1721,
        "name" : "Q9VGI4"
      }
    }, {
      "data" : {
        "id" : "1720",
        "selected" : false,
        "regular" : "CG13996-RA",
        "shared_name" : "Q9VMJ2",
        "Type" : "",
        "SUID" : 1720,
        "name" : "Q9VMJ2"
      }
    }, {
      "data" : {
        "id" : "1719",
        "selected" : false,
        "regular" : "CG7231",
        "shared_name" : "Q9VLU9",
        "Type" : "",
        "SUID" : 1719,
        "name" : "Q9VLU9"
      }
    }, {
      "data" : {
        "id" : "1718",
        "selected" : false,
        "regular" : "Akt1",
        "shared_name" : "Q8INB9",
        "Type" : "BJORKLUND",
        "SUID" : 1718,
        "name" : "Q8INB9"
      }
    }, {
      "data" : {
        "id" : "1717",
        "selected" : false,
        "regular" : "wdb",
        "shared_name" : "Q9VB23",
        "Type" : "",
        "SUID" : 1717,
        "name" : "Q9VB23"
      }
    }, {
      "data" : {
        "id" : "1716",
        "selected" : false,
        "regular" : "CG13510-RA",
        "shared_name" : "Q9W221",
        "Type" : "",
        "SUID" : 1716,
        "name" : "Q9W221"
      }
    }, {
      "data" : {
        "id" : "1715",
        "selected" : false,
        "regular" : "Vm26Ab",
        "shared_name" : "P13238",
        "Type" : "",
        "SUID" : 1715,
        "name" : "P13238"
      }
    }, {
      "data" : {
        "id" : "1714",
        "selected" : false,
        "regular" : "Cpr64Aa",
        "shared_name" : "Q9VZG2",
        "Type" : "",
        "SUID" : 1714,
        "name" : "Q9VZG2"
      }
    }, {
      "data" : {
        "id" : "1713",
        "selected" : false,
        "regular" : "Pgam5",
        "shared_name" : "O46084",
        "Type" : "",
        "SUID" : 1713,
        "name" : "O46084"
      }
    }, {
      "data" : {
        "id" : "1712",
        "selected" : false,
        "regular" : "SP2637",
        "shared_name" : "Q8MSD1",
        "Type" : "",
        "SUID" : 1712,
        "name" : "Q8MSD1"
      }
    }, {
      "data" : {
        "id" : "1711",
        "selected" : false,
        "regular" : "E5",
        "shared_name" : "Q9VFQ3",
        "Type" : "",
        "SUID" : 1711,
        "name" : "Q9VFQ3"
      }
    }, {
      "data" : {
        "id" : "1710",
        "selected" : false,
        "regular" : "toy",
        "shared_name" : "Q9V490",
        "Type" : "",
        "SUID" : 1710,
        "name" : "Q9V490"
      }
    }, {
      "data" : {
        "id" : "1709",
        "selected" : false,
        "regular" : "CG13625",
        "shared_name" : "Q9VC60",
        "Type" : "",
        "SUID" : 1709,
        "name" : "Q9VC60"
      }
    }, {
      "data" : {
        "id" : "1708",
        "selected" : false,
        "regular" : "ena",
        "shared_name" : "Q8T4F7",
        "Type" : "",
        "SUID" : 1708,
        "name" : "Q8T4F7"
      }
    }, {
      "data" : {
        "id" : "1707",
        "selected" : false,
        "regular" : "MED15",
        "shared_name" : "Q9Y149",
        "Type" : "",
        "SUID" : 1707,
        "name" : "Q9Y149"
      }
    }, {
      "data" : {
        "id" : "1706",
        "selected" : false,
        "regular" : "CG7548",
        "shared_name" : "Q9VS81",
        "Type" : "",
        "SUID" : 1706,
        "name" : "Q9VS81"
      }
    }, {
      "data" : {
        "id" : "1705",
        "selected" : false,
        "regular" : "fzy",
        "shared_name" : "Q24044",
        "Type" : "BJORKLUND",
        "SUID" : 1705,
        "name" : "Q24044"
      }
    }, {
      "data" : {
        "id" : "1704",
        "selected" : false,
        "regular" : "Hey",
        "shared_name" : "Q7KM13",
        "Type" : "",
        "SUID" : 1704,
        "name" : "Q7KM13"
      }
    }, {
      "data" : {
        "id" : "1703",
        "selected" : false,
        "regular" : "mad2",
        "shared_name" : "Q9VRQ2",
        "Type" : "",
        "SUID" : 1703,
        "name" : "Q9VRQ2"
      }
    }, {
      "data" : {
        "id" : "1702",
        "selected" : false,
        "regular" : "CycA",
        "shared_name" : "P14785",
        "Type" : "BJORKLUND",
        "SUID" : 1702,
        "name" : "P14785"
      }
    }, {
      "data" : {
        "id" : "1701",
        "selected" : false,
        "regular" : "Nek2",
        "shared_name" : "Q9W3N8",
        "Type" : "BJORKLUND",
        "SUID" : 1701,
        "name" : "Q9W3N8"
      }
    }, {
      "data" : {
        "id" : "1700",
        "selected" : false,
        "regular" : "drk",
        "shared_name" : "Q08012",
        "Type" : "BJORKLUND",
        "SUID" : 1700,
        "name" : "Q08012"
      }
    }, {
      "data" : {
        "id" : "1699",
        "selected" : false,
        "regular" : "mtrm",
        "shared_name" : "Q23973",
        "Type" : "",
        "SUID" : 1699,
        "name" : "Q23973"
      }
    }, {
      "data" : {
        "id" : "1698",
        "selected" : false,
        "regular" : "CG14410",
        "shared_name" : "Q9VY14",
        "Type" : "",
        "SUID" : 1698,
        "name" : "Q9VY14"
      }
    }, {
      "data" : {
        "id" : "1697",
        "selected" : false,
        "regular" : "CSN5",
        "shared_name" : "Q9XZ58",
        "Type" : "BJORKLUND",
        "SUID" : 1697,
        "name" : "Q9XZ58"
      }
    }, {
      "data" : {
        "id" : "1696",
        "selected" : false,
        "regular" : "CSN6",
        "shared_name" : "Q9VCY3",
        "Type" : "BJORKLUND",
        "SUID" : 1696,
        "name" : "Q9VCY3"
      }
    }, {
      "data" : {
        "id" : "1695",
        "selected" : false,
        "regular" : "san",
        "shared_name" : "Q9NHD5",
        "Type" : "BJORKLUND",
        "SUID" : 1695,
        "name" : "Q9NHD5"
      }
    }, {
      "data" : {
        "id" : "1694",
        "selected" : false,
        "regular" : "Cyp9f2",
        "shared_name" : "Q9VG82",
        "Type" : "",
        "SUID" : 1694,
        "name" : "Q9VG82"
      }
    }, {
      "data" : {
        "id" : "1693",
        "selected" : false,
        "regular" : "RpL21",
        "shared_name" : "Q9V9M7",
        "Type" : "BJORKLUND",
        "SUID" : 1693,
        "name" : "Q9V9M7"
      }
    }, {
      "data" : {
        "id" : "1692",
        "selected" : false,
        "regular" : "msb1l",
        "shared_name" : "Q9VIT3",
        "Type" : "",
        "SUID" : 1692,
        "name" : "Q9VIT3"
      }
    }, {
      "data" : {
        "id" : "1691",
        "selected" : false,
        "regular" : "CG16972",
        "shared_name" : "Q8SWW4",
        "Type" : "",
        "SUID" : 1691,
        "name" : "Q8SWW4"
      }
    }, {
      "data" : {
        "id" : "1690",
        "selected" : false,
        "regular" : "Hsp67Ba",
        "shared_name" : "P05812",
        "Type" : "",
        "SUID" : 1690,
        "name" : "P05812"
      }
    }, {
      "data" : {
        "id" : "1689",
        "selected" : false,
        "regular" : "alphaCOP",
        "shared_name" : "Q9W0B8",
        "Type" : "BJORKLUND",
        "SUID" : 1689,
        "name" : "Q9W0B8"
      }
    }, {
      "data" : {
        "id" : "1688",
        "selected" : false,
        "regular" : "kermit",
        "shared_name" : "Q7JX82",
        "Type" : "",
        "SUID" : 1688,
        "name" : "Q7JX82"
      }
    }, {
      "data" : {
        "id" : "1687",
        "selected" : false,
        "regular" : "rb",
        "shared_name" : "Q9W4K1",
        "Type" : "",
        "SUID" : 1687,
        "name" : "Q9W4K1"
      }
    }, {
      "data" : {
        "id" : "1686",
        "selected" : false,
        "regular" : "VhaAC39-1",
        "shared_name" : "Q9W4P5",
        "Type" : "",
        "SUID" : 1686,
        "name" : "Q9W4P5"
      }
    }, {
      "data" : {
        "id" : "1685",
        "selected" : false,
        "regular" : "4E-T",
        "shared_name" : "Q8IH18",
        "Type" : "",
        "SUID" : 1685,
        "name" : "Q8IH18"
      }
    }, {
      "data" : {
        "id" : "1684",
        "selected" : false,
        "regular" : "Rbsn-5",
        "shared_name" : "Q9VLS5",
        "Type" : "",
        "SUID" : 1684,
        "name" : "Q9VLS5"
      }
    }, {
      "data" : {
        "id" : "1683",
        "selected" : false,
        "regular" : "NaCP60E",
        "shared_name" : "Q9W0Y8",
        "Type" : "",
        "SUID" : 1683,
        "name" : "Q9W0Y8"
      }
    }, {
      "data" : {
        "id" : "1682",
        "selected" : false,
        "regular" : "14-3-3zeta",
        "shared_name" : "P29310",
        "Type" : "BJORKLUND",
        "SUID" : 1682,
        "name" : "P29310"
      }
    }, {
      "data" : {
        "id" : "1681",
        "selected" : false,
        "regular" : "RpS3A",
        "shared_name" : "P55830",
        "Type" : "BJORKLUND",
        "SUID" : 1681,
        "name" : "P55830"
      }
    }, {
      "data" : {
        "id" : "1680",
        "selected" : false,
        "regular" : "kra",
        "shared_name" : "Q9VNE2",
        "Type" : "",
        "SUID" : 1680,
        "name" : "Q9VNE2"
      }
    }, {
      "data" : {
        "id" : "1679",
        "selected" : false,
        "regular" : "Cks85A",
        "shared_name" : "Q9VHN1",
        "Type" : "",
        "SUID" : 1679,
        "name" : "Q9VHN1"
      }
    }, {
      "data" : {
        "id" : "1678",
        "selected" : false,
        "regular" : "dimm",
        "shared_name" : "B6VQA1",
        "Type" : "",
        "SUID" : 1678,
        "name" : "B6VQA1"
      }
    }, {
      "data" : {
        "id" : "1677",
        "selected" : false,
        "regular" : "Cas",
        "shared_name" : "Q9XZU1",
        "Type" : "BJORKLUND",
        "SUID" : 1677,
        "name" : "Q9XZU1"
      }
    }, {
      "data" : {
        "id" : "1676",
        "selected" : false,
        "regular" : "dsx",
        "shared_name" : "P23023",
        "Type" : "",
        "SUID" : 1676,
        "name" : "P23023"
      }
    }, {
      "data" : {
        "id" : "1675",
        "selected" : false,
        "regular" : "RpS10b",
        "shared_name" : "Q9VWG3",
        "Type" : "BJORKLUND",
        "SUID" : 1675,
        "name" : "Q9VWG3"
      }
    }, {
      "data" : {
        "id" : "1674",
        "selected" : false,
        "regular" : "LIMK1",
        "shared_name" : "Q8IR79",
        "Type" : "",
        "SUID" : 1674,
        "name" : "Q8IR79"
      }
    }, {
      "data" : {
        "id" : "1673",
        "selected" : false,
        "shared_name" : "Q7KTA8",
        "Type" : "",
        "SUID" : 1673,
        "name" : "Q7KTA8"
      }
    }, {
      "data" : {
        "id" : "1672",
        "selected" : false,
        "regular" : "CG10323",
        "shared_name" : "Q9V4B8",
        "Type" : "",
        "SUID" : 1672,
        "name" : "Q9V4B8"
      }
    }, {
      "data" : {
        "id" : "1671",
        "selected" : false,
        "regular" : "CG6770-RA",
        "shared_name" : "Q9VKC5",
        "Type" : "BJORKLUND",
        "SUID" : 1671,
        "name" : "Q9VKC5"
      }
    }, {
      "data" : {
        "id" : "1670",
        "selected" : false,
        "regular" : "bsh",
        "shared_name" : "Q04787",
        "Type" : "",
        "SUID" : 1670,
        "name" : "Q04787"
      }
    }, {
      "data" : {
        "id" : "1669",
        "selected" : false,
        "regular" : "blow",
        "shared_name" : "A1Z714",
        "Type" : "",
        "SUID" : 1669,
        "name" : "A1Z714"
      }
    }, {
      "data" : {
        "id" : "1668",
        "selected" : false,
        "regular" : "ey",
        "shared_name" : "O18381",
        "Type" : "",
        "SUID" : 1668,
        "name" : "O18381"
      }
    }, {
      "data" : {
        "id" : "1667",
        "selected" : false,
        "regular" : "Cpr92F",
        "shared_name" : "Q9VDJ8",
        "Type" : "",
        "SUID" : 1667,
        "name" : "Q9VDJ8"
      }
    }, {
      "data" : {
        "id" : "1666",
        "selected" : false,
        "regular" : "ari-2",
        "shared_name" : "O76924",
        "Type" : "",
        "SUID" : 1666,
        "name" : "O76924"
      }
    }, {
      "data" : {
        "id" : "1665",
        "selected" : false,
        "regular" : "CG8316",
        "shared_name" : "Q9VX37",
        "Type" : "",
        "SUID" : 1665,
        "name" : "Q9VX37"
      }
    }, {
      "data" : {
        "id" : "1664",
        "selected" : false,
        "regular" : "CG9902",
        "shared_name" : "Q9VXF4",
        "Type" : "",
        "SUID" : 1664,
        "name" : "Q9VXF4"
      }
    }, {
      "data" : {
        "id" : "1663",
        "selected" : false,
        "regular" : "kay",
        "shared_name" : "P21525",
        "Type" : "BJORKLUND",
        "SUID" : 1663,
        "name" : "P21525"
      }
    }, {
      "data" : {
        "id" : "1662",
        "selected" : false,
        "regular" : "Jra",
        "shared_name" : "P18289",
        "Type" : "",
        "SUID" : 1662,
        "name" : "P18289"
      }
    }, {
      "data" : {
        "id" : "1661",
        "selected" : false,
        "regular" : "CG15440",
        "shared_name" : "Q8SXG7",
        "Type" : "",
        "SUID" : 1661,
        "name" : "Q8SXG7"
      }
    }, {
      "data" : {
        "id" : "1660",
        "selected" : false,
        "regular" : "Nup214",
        "shared_name" : "Q9W1X4",
        "Type" : "BJORKLUND",
        "SUID" : 1660,
        "name" : "Q9W1X4"
      }
    }, {
      "data" : {
        "id" : "1659",
        "selected" : false,
        "regular" : "sec10",
        "shared_name" : "Q9XTM1",
        "Type" : "",
        "SUID" : 1659,
        "name" : "Q9XTM1"
      }
    }, {
      "data" : {
        "id" : "1658",
        "selected" : false,
        "regular" : "endos",
        "shared_name" : "Q9VUB8",
        "Type" : "BJORKLUND",
        "SUID" : 1658,
        "name" : "Q9VUB8"
      }
    }, {
      "data" : {
        "id" : "1657",
        "selected" : false,
        "regular" : "BG:DS08249.3",
        "shared_name" : "Q9VJW5",
        "Type" : "",
        "SUID" : 1657,
        "name" : "Q9VJW5"
      }
    }, {
      "data" : {
        "id" : "1656",
        "selected" : false,
        "regular" : "ttm50",
        "shared_name" : "Q9W4V8",
        "Type" : "",
        "SUID" : 1656,
        "name" : "Q9W4V8"
      }
    }, {
      "data" : {
        "id" : "1655",
        "selected" : false,
        "regular" : "sud1",
        "shared_name" : "Q9I7H9",
        "Type" : "",
        "SUID" : 1655,
        "name" : "Q9I7H9"
      }
    }, {
      "data" : {
        "id" : "1654",
        "selected" : false,
        "regular" : "Rm62",
        "shared_name" : "P19109",
        "Type" : "",
        "SUID" : 1654,
        "name" : "P19109"
      }
    }, {
      "data" : {
        "id" : "1653",
        "selected" : false,
        "regular" : "Dcr-1",
        "shared_name" : "Q9VCU9",
        "Type" : "",
        "SUID" : 1653,
        "name" : "Q9VCU9"
      }
    }, {
      "data" : {
        "id" : "1652",
        "selected" : false,
        "regular" : "RpL23A",
        "shared_name" : "Q9W0A8",
        "Type" : "BJORKLUND",
        "SUID" : 1652,
        "name" : "Q9W0A8"
      }
    }, {
      "data" : {
        "id" : "1651",
        "selected" : false,
        "regular" : "chn",
        "shared_name" : "Q7YU81",
        "Type" : "",
        "SUID" : 1651,
        "name" : "Q7YU81"
      }
    }, {
      "data" : {
        "id" : "1650",
        "selected" : false,
        "regular" : "CG13405-RA",
        "shared_name" : "Q9W0V5",
        "Type" : "",
        "SUID" : 1650,
        "name" : "Q9W0V5"
      }
    }, {
      "data" : {
        "id" : "1649",
        "selected" : false,
        "regular" : "S6kII",
        "shared_name" : "Q9VR61",
        "Type" : "",
        "SUID" : 1649,
        "name" : "Q9VR61"
      }
    }, {
      "data" : {
        "id" : "1648",
        "selected" : false,
        "regular" : "RpA-70",
        "shared_name" : "Q24492",
        "Type" : "BJORKLUND",
        "SUID" : 1648,
        "name" : "Q24492"
      }
    }, {
      "data" : {
        "id" : "1647",
        "selected" : false,
        "regular" : "Cdk8",
        "shared_name" : "Q9VT57",
        "Type" : "BJORKLUND",
        "SUID" : 1647,
        "name" : "Q9VT57"
      }
    }, {
      "data" : {
        "id" : "1646",
        "selected" : false,
        "regular" : "His3.3A",
        "shared_name" : "E2QCP0",
        "Type" : "",
        "SUID" : 1646,
        "name" : "E2QCP0"
      }
    }, {
      "data" : {
        "id" : "1645",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "Q8SXV3",
        "Type" : "BJORKLUND",
        "SUID" : 1645,
        "name" : "Q8SXV3"
      }
    }, {
      "data" : {
        "id" : "1644",
        "selected" : false,
        "regular" : "bsk",
        "shared_name" : "P92208",
        "Type" : "",
        "SUID" : 1644,
        "name" : "P92208"
      }
    }, {
      "data" : {
        "id" : "1643",
        "selected" : false,
        "regular" : "mip40",
        "shared_name" : "Q7K159",
        "Type" : "BJORKLUND",
        "SUID" : 1643,
        "name" : "Q7K159"
      }
    }, {
      "data" : {
        "id" : "1642",
        "selected" : false,
        "regular" : "Ef1alpha48D",
        "shared_name" : "P08736",
        "Type" : "BJORKLUND",
        "SUID" : 1642,
        "name" : "P08736"
      }
    }, {
      "data" : {
        "id" : "1641",
        "selected" : false,
        "regular" : "RpS15Aa",
        "shared_name" : "P48149",
        "Type" : "BJORKLUND",
        "SUID" : 1641,
        "name" : "P48149"
      }
    }, {
      "data" : {
        "id" : "1640",
        "selected" : false,
        "regular" : "Zif",
        "shared_name" : "Q9VI24",
        "Type" : "",
        "SUID" : 1640,
        "name" : "Q9VI24"
      }
    }, {
      "data" : {
        "id" : "1639",
        "selected" : false,
        "regular" : "Mob2",
        "shared_name" : "Q8IQG1",
        "Type" : "",
        "SUID" : 1639,
        "name" : "Q8IQG1"
      }
    }, {
      "data" : {
        "id" : "1638",
        "selected" : false,
        "regular" : "fer3",
        "shared_name" : "Q9VGJ5",
        "Type" : "BJORKLUND",
        "SUID" : 1638,
        "name" : "Q9VGJ5"
      }
    }, {
      "data" : {
        "id" : "1637",
        "selected" : false,
        "regular" : "CG7371-RA",
        "shared_name" : "Q9VMQ8",
        "Type" : "",
        "SUID" : 1637,
        "name" : "Q9VMQ8"
      }
    }, {
      "data" : {
        "id" : "1636",
        "selected" : false,
        "regular" : "Prp38",
        "shared_name" : "Q7JVL3",
        "Type" : "BJORKLUND",
        "SUID" : 1636,
        "name" : "Q7JVL3"
      }
    }, {
      "data" : {
        "id" : "1635",
        "selected" : false,
        "regular" : "Mfap1",
        "shared_name" : "Q9W062",
        "Type" : "BJORKLUND",
        "SUID" : 1635,
        "name" : "Q9W062"
      }
    }, {
      "data" : {
        "id" : "1634",
        "selected" : false,
        "regular" : "mmd",
        "shared_name" : "Q9VXL1",
        "Type" : "",
        "SUID" : 1634,
        "name" : "Q9VXL1"
      }
    }, {
      "data" : {
        "id" : "1633",
        "selected" : false,
        "regular" : "CG17450",
        "shared_name" : "Q8IRZ1",
        "Type" : "",
        "SUID" : 1633,
        "name" : "Q8IRZ1"
      }
    }, {
      "data" : {
        "id" : "1632",
        "selected" : false,
        "regular" : "bora",
        "shared_name" : "Q9VVR2",
        "Type" : "BJORKLUND",
        "SUID" : 1632,
        "name" : "Q9VVR2"
      }
    }, {
      "data" : {
        "id" : "1631",
        "selected" : false,
        "regular" : "Cdlc2",
        "shared_name" : "O96860",
        "Type" : "",
        "SUID" : 1631,
        "name" : "O96860"
      }
    }, {
      "data" : {
        "id" : "1630",
        "selected" : false,
        "regular" : "Prosbeta2",
        "shared_name" : "Q9VUJ1",
        "Type" : "BJORKLUND",
        "SUID" : 1630,
        "name" : "Q9VUJ1"
      }
    }, {
      "data" : {
        "id" : "1629",
        "selected" : false,
        "regular" : "RpL35",
        "shared_name" : "Q9W499",
        "Type" : "BJORKLUND",
        "SUID" : 1629,
        "name" : "Q9W499"
      }
    }, {
      "data" : {
        "id" : "1628",
        "selected" : false,
        "regular" : "RpS6",
        "shared_name" : "P29327",
        "Type" : "BJORKLUND",
        "SUID" : 1628,
        "name" : "P29327"
      }
    }, {
      "data" : {
        "id" : "1627",
        "selected" : false,
        "regular" : "Rcd5",
        "shared_name" : "Q9VZJ3",
        "Type" : "",
        "SUID" : 1627,
        "name" : "Q9VZJ3"
      }
    }, {
      "data" : {
        "id" : "1626",
        "selected" : false,
        "regular" : "Flo-1",
        "shared_name" : "O61491",
        "Type" : "BJORKLUND",
        "SUID" : 1626,
        "name" : "O61491"
      }
    }, {
      "data" : {
        "id" : "1625",
        "selected" : false,
        "regular" : "CG42374-RA",
        "shared_name" : "Q8MSW4",
        "Type" : "BJORKLUND",
        "SUID" : 1625,
        "name" : "Q8MSW4"
      }
    }, {
      "data" : {
        "id" : "1624",
        "selected" : false,
        "regular" : "7B2",
        "shared_name" : "Q9VNB0",
        "Type" : "",
        "SUID" : 1624,
        "name" : "Q9VNB0"
      }
    }, {
      "data" : {
        "id" : "1623",
        "selected" : false,
        "regular" : "p115",
        "shared_name" : "Q9W3N6",
        "Type" : "",
        "SUID" : 1623,
        "name" : "Q9W3N6"
      }
    }, {
      "data" : {
        "id" : "1622",
        "selected" : false,
        "regular" : "CG8907",
        "shared_name" : "Q95TJ6",
        "Type" : "",
        "SUID" : 1622,
        "name" : "Q95TJ6"
      }
    }, {
      "data" : {
        "id" : "1621",
        "selected" : false,
        "regular" : "Cctgamma",
        "shared_name" : "P48605",
        "Type" : "",
        "SUID" : 1621,
        "name" : "P48605"
      }
    }, {
      "data" : {
        "id" : "1620",
        "selected" : false,
        "regular" : "CG44774",
        "shared_name" : "Q9W4F6",
        "Type" : "BJORKLUND",
        "SUID" : 1620,
        "name" : "Q9W4F6"
      }
    }, {
      "data" : {
        "id" : "1619",
        "selected" : false,
        "regular" : "l(1)G0007",
        "shared_name" : "Q9VY54",
        "Type" : "BJORKLUND",
        "SUID" : 1619,
        "name" : "Q9VY54"
      }
    }, {
      "data" : {
        "id" : "1618",
        "selected" : false,
        "regular" : "CG16985",
        "shared_name" : "Q9VZZ6",
        "Type" : "",
        "SUID" : 1618,
        "name" : "Q9VZZ6"
      }
    }, {
      "data" : {
        "id" : "1617",
        "selected" : false,
        "regular" : "trus",
        "shared_name" : "Q9VG62",
        "Type" : "BJORKLUND",
        "SUID" : 1617,
        "name" : "Q9VG62"
      }
    }, {
      "data" : {
        "id" : "1616",
        "selected" : false,
        "regular" : "CG14667",
        "shared_name" : "Q8MYW5",
        "Type" : "",
        "SUID" : 1616,
        "name" : "Q8MYW5"
      }
    }, {
      "data" : {
        "id" : "1615",
        "selected" : false,
        "regular" : "CG1894",
        "shared_name" : "Q9VAV6",
        "Type" : "",
        "SUID" : 1615,
        "name" : "Q9VAV6"
      }
    }, {
      "data" : {
        "id" : "1614",
        "selected" : false,
        "regular" : "drongo",
        "shared_name" : "Q9VPU3",
        "Type" : "",
        "SUID" : 1614,
        "name" : "Q9VPU3"
      }
    }, {
      "data" : {
        "id" : "1613",
        "selected" : false,
        "regular" : "fl(2)d",
        "shared_name" : "Q9Y091",
        "Type" : "BJORKLUND",
        "SUID" : 1613,
        "name" : "Q9Y091"
      }
    }, {
      "data" : {
        "id" : "1612",
        "selected" : false,
        "regular" : "CG9117-RA",
        "shared_name" : "Q9VMI8",
        "Type" : "",
        "SUID" : 1612,
        "name" : "Q9VMI8"
      }
    }, {
      "data" : {
        "id" : "1611",
        "selected" : false,
        "regular" : "Pdk1",
        "shared_name" : "Q9W0V1",
        "Type" : "BJORKLUND",
        "SUID" : 1611,
        "name" : "Q9W0V1"
      }
    }, {
      "data" : {
        "id" : "1610",
        "selected" : false,
        "regular" : "l(3)neo38",
        "shared_name" : "Q8SZN9",
        "Type" : "",
        "SUID" : 1610,
        "name" : "Q8SZN9"
      }
    }, {
      "data" : {
        "id" : "1609",
        "selected" : false,
        "regular" : "Usf",
        "shared_name" : "Q9W4J8",
        "Type" : "",
        "SUID" : 1609,
        "name" : "Q9W4J8"
      }
    }, {
      "data" : {
        "id" : "1608",
        "selected" : false,
        "regular" : "TwdlW",
        "shared_name" : "Q8IH13",
        "Type" : "",
        "SUID" : 1608,
        "name" : "Q8IH13"
      }
    }, {
      "data" : {
        "id" : "1607",
        "selected" : false,
        "regular" : "CG13800",
        "shared_name" : "Q9W016",
        "Type" : "BJORKLUND",
        "SUID" : 1607,
        "name" : "Q9W016"
      }
    }, {
      "data" : {
        "id" : "1606",
        "selected" : false,
        "regular" : "CG9426",
        "shared_name" : "Q9VK21",
        "Type" : "",
        "SUID" : 1606,
        "name" : "Q9VK21"
      }
    }, {
      "data" : {
        "id" : "1605",
        "selected" : false,
        "regular" : "eIF4AIII",
        "shared_name" : "Q9VHS8",
        "Type" : "BJORKLUND",
        "SUID" : 1605,
        "name" : "Q9VHS8"
      }
    }, {
      "data" : {
        "id" : "1604",
        "selected" : false,
        "regular" : "Prosbeta1",
        "shared_name" : "A0AQH0",
        "Type" : "BJORKLUND",
        "SUID" : 1604,
        "name" : "A0AQH0"
      }
    }, {
      "data" : {
        "id" : "1603",
        "selected" : false,
        "regular" : "RpL11",
        "shared_name" : "P46222",
        "Type" : "BJORKLUND",
        "SUID" : 1603,
        "name" : "P46222"
      }
    }, {
      "data" : {
        "id" : "1602",
        "selected" : false,
        "regular" : "CG15482-RA",
        "shared_name" : "Q9VK23",
        "Type" : "",
        "SUID" : 1602,
        "name" : "Q9VK23"
      }
    }, {
      "data" : {
        "id" : "1601",
        "selected" : false,
        "regular" : "flw",
        "shared_name" : "Q8T0U6",
        "Type" : "BJORKLUND",
        "SUID" : 1601,
        "name" : "Q8T0U6"
      }
    }, {
      "data" : {
        "id" : "1600",
        "selected" : false,
        "regular" : "CG31534",
        "shared_name" : "Q9VN49",
        "Type" : "",
        "SUID" : 1600,
        "name" : "Q9VN49"
      }
    }, {
      "data" : {
        "id" : "1599",
        "selected" : false,
        "regular" : "CG9986",
        "shared_name" : "Q9VAU6",
        "Type" : "",
        "SUID" : 1599,
        "name" : "Q9VAU6"
      }
    }, {
      "data" : {
        "id" : "1598",
        "selected" : false,
        "regular" : "Prosalpha5",
        "shared_name" : "Q95083",
        "Type" : "BJORKLUND",
        "SUID" : 1598,
        "name" : "Q95083"
      }
    }, {
      "data" : {
        "id" : "1597",
        "selected" : false,
        "regular" : "Spx",
        "shared_name" : "Q9W424",
        "Type" : "BJORKLUND",
        "SUID" : 1597,
        "name" : "Q9W424"
      }
    }, {
      "data" : {
        "id" : "1596",
        "selected" : false,
        "regular" : "CG11138",
        "shared_name" : "Q9VYL7",
        "Type" : "",
        "SUID" : 1596,
        "name" : "Q9VYL7"
      }
    }, {
      "data" : {
        "id" : "1595",
        "selected" : false,
        "regular" : "CG11266",
        "shared_name" : "Q9VM49",
        "Type" : "",
        "SUID" : 1595,
        "name" : "Q9VM49"
      }
    }, {
      "data" : {
        "id" : "1594",
        "selected" : false,
        "regular" : "CG17018-RC",
        "shared_name" : "Q9W5Y4",
        "Type" : "",
        "SUID" : 1594,
        "name" : "Q9W5Y4"
      }
    }, {
      "data" : {
        "id" : "1593",
        "selected" : false,
        "regular" : "RpL17",
        "shared_name" : "Q9W3W8",
        "Type" : "BJORKLUND",
        "SUID" : 1593,
        "name" : "Q9W3W8"
      }
    }, {
      "data" : {
        "id" : "1592",
        "selected" : false,
        "regular" : "26-29-p",
        "shared_name" : "Q9V3U6",
        "Type" : "",
        "SUID" : 1592,
        "name" : "Q9V3U6"
      }
    }, {
      "data" : {
        "id" : "1591",
        "selected" : false,
        "regular" : "puc",
        "shared_name" : "Q9VHV8",
        "Type" : "BJORKLUND",
        "SUID" : 1591,
        "name" : "Q9VHV8"
      }
    }, {
      "data" : {
        "id" : "1590",
        "selected" : false,
        "regular" : "RpL32",
        "shared_name" : "P04359",
        "Type" : "BJORKLUND",
        "SUID" : 1590,
        "name" : "P04359"
      }
    }, {
      "data" : {
        "id" : "1589",
        "selected" : false,
        "regular" : "Fip1",
        "shared_name" : "Q9VN31",
        "Type" : "BJORKLUND",
        "SUID" : 1589,
        "name" : "Q9VN31"
      }
    }, {
      "data" : {
        "id" : "1588",
        "selected" : false,
        "regular" : "Clp",
        "shared_name" : "Q9VPT8",
        "Type" : "",
        "SUID" : 1588,
        "name" : "Q9VPT8"
      }
    }, {
      "data" : {
        "id" : "1587",
        "selected" : false,
        "regular" : "Lst8",
        "shared_name" : "Q9W328",
        "Type" : "",
        "SUID" : 1587,
        "name" : "Q9W328"
      }
    }, {
      "data" : {
        "id" : "1586",
        "selected" : false,
        "regular" : "dgt4",
        "shared_name" : "Q9W4M8",
        "Type" : "",
        "SUID" : 1586,
        "name" : "Q9W4M8"
      }
    }, {
      "data" : {
        "id" : "1585",
        "selected" : false,
        "regular" : "wek",
        "shared_name" : "Q9VJN5",
        "Type" : "",
        "SUID" : 1585,
        "name" : "Q9VJN5"
      }
    }, {
      "data" : {
        "id" : "1584",
        "selected" : false,
        "regular" : "Traf-like",
        "shared_name" : "Q960H6",
        "Type" : "",
        "SUID" : 1584,
        "name" : "Q960H6"
      }
    }, {
      "data" : {
        "id" : "1583",
        "selected" : false,
        "regular" : "Cpr92A",
        "shared_name" : "Q4V480",
        "Type" : "",
        "SUID" : 1583,
        "name" : "Q4V480"
      }
    }, {
      "data" : {
        "id" : "1582",
        "selected" : false,
        "regular" : "Cul2",
        "shared_name" : "Q9V9R2",
        "Type" : "",
        "SUID" : 1582,
        "name" : "Q9V9R2"
      }
    }, {
      "data" : {
        "id" : "1581",
        "selected" : false,
        "regular" : "grp",
        "shared_name" : "O61661",
        "Type" : "BJORKLUND",
        "SUID" : 1581,
        "name" : "O61661"
      }
    }, {
      "data" : {
        "id" : "1580",
        "selected" : false,
        "regular" : "Blm",
        "shared_name" : "Q9VGI8",
        "Type" : "",
        "SUID" : 1580,
        "name" : "Q9VGI8"
      }
    }, {
      "data" : {
        "id" : "1579",
        "selected" : false,
        "regular" : "for",
        "shared_name" : "Q03043",
        "Type" : "",
        "SUID" : 1579,
        "name" : "Q03043"
      }
    }, {
      "data" : {
        "id" : "1578",
        "selected" : false,
        "regular" : "phyl",
        "shared_name" : "Q27934",
        "Type" : "",
        "SUID" : 1578,
        "name" : "Q27934"
      }
    }, {
      "data" : {
        "id" : "1577",
        "selected" : false,
        "regular" : "EG:BACR42I17.7",
        "shared_name" : "Q9W5A9",
        "Type" : "",
        "SUID" : 1577,
        "name" : "Q9W5A9"
      }
    }, {
      "data" : {
        "id" : "1576",
        "selected" : false,
        "regular" : "koi",
        "shared_name" : "A1Z6Q1",
        "Type" : "",
        "SUID" : 1576,
        "name" : "A1Z6Q1"
      }
    }, {
      "data" : {
        "id" : "1575",
        "selected" : false,
        "regular" : "crm",
        "shared_name" : "O76908",
        "Type" : "",
        "SUID" : 1575,
        "name" : "O76908"
      }
    }, {
      "data" : {
        "id" : "1574",
        "selected" : false,
        "regular" : "CG45057",
        "shared_name" : "Q9VV43",
        "Type" : "",
        "SUID" : 1574,
        "name" : "Q9VV43"
      }
    }, {
      "data" : {
        "id" : "1573",
        "selected" : false,
        "regular" : "CG5642",
        "shared_name" : "Q9VTU4",
        "Type" : "",
        "SUID" : 1573,
        "name" : "Q9VTU4"
      }
    }, {
      "data" : {
        "id" : "1572",
        "selected" : false,
        "regular" : "su(s)",
        "shared_name" : "P22293",
        "Type" : "",
        "SUID" : 1572,
        "name" : "P22293"
      }
    }, {
      "data" : {
        "id" : "1571",
        "selected" : false,
        "regular" : "CG7860",
        "shared_name" : "Q9VXT7",
        "Type" : "",
        "SUID" : 1571,
        "name" : "Q9VXT7"
      }
    }, {
      "data" : {
        "id" : "1570",
        "selected" : false,
        "regular" : "bocksbeutel",
        "shared_name" : "Q9VHA7",
        "Type" : "",
        "SUID" : 1570,
        "name" : "Q9VHA7"
      }
    }, {
      "data" : {
        "id" : "1569",
        "selected" : false,
        "regular" : "Cpr73D",
        "shared_name" : "Q9VVC3",
        "Type" : "",
        "SUID" : 1569,
        "name" : "Q9VVC3"
      }
    }, {
      "data" : {
        "id" : "1568",
        "selected" : false,
        "regular" : "Ppn",
        "shared_name" : "Q868Z9",
        "Type" : "",
        "SUID" : 1568,
        "name" : "Q868Z9"
      }
    }, {
      "data" : {
        "id" : "1567",
        "selected" : false,
        "regular" : "GNBP3",
        "shared_name" : "Q9NHA8",
        "Type" : "BJORKLUND",
        "SUID" : 1567,
        "name" : "Q9NHA8"
      }
    }, {
      "data" : {
        "id" : "1566",
        "selected" : false,
        "regular" : "CG14089",
        "shared_name" : "Q9VVY2",
        "Type" : "",
        "SUID" : 1566,
        "name" : "Q9VVY2"
      }
    }, {
      "data" : {
        "id" : "1565",
        "selected" : false,
        "regular" : "lwr",
        "shared_name" : "Q7KNM2",
        "Type" : "",
        "SUID" : 1565,
        "name" : "Q7KNM2"
      }
    }, {
      "data" : {
        "id" : "1564",
        "selected" : false,
        "regular" : "CG17159",
        "shared_name" : "Q8SYH8",
        "Type" : "",
        "SUID" : 1564,
        "name" : "Q8SYH8"
      }
    }, {
      "data" : {
        "id" : "1563",
        "selected" : false,
        "regular" : "RpS30",
        "shared_name" : "Q9VDH8",
        "Type" : "BJORKLUND",
        "SUID" : 1563,
        "name" : "Q9VDH8"
      }
    }, {
      "data" : {
        "id" : "1562",
        "selected" : false,
        "regular" : "ttk",
        "shared_name" : "P42282",
        "Type" : "",
        "SUID" : 1562,
        "name" : "P42282"
      }
    }, {
      "data" : {
        "id" : "1561",
        "selected" : false,
        "regular" : "CG14715",
        "shared_name" : "Q9VGK3",
        "Type" : "BJORKLUND",
        "SUID" : 1561,
        "name" : "Q9VGK3"
      }
    }, {
      "data" : {
        "id" : "1560",
        "selected" : false,
        "regular" : "RpS7",
        "shared_name" : "Q9VA91",
        "Type" : "",
        "SUID" : 1560,
        "name" : "Q9VA91"
      }
    }, {
      "data" : {
        "id" : "1559",
        "selected" : false,
        "regular" : "CG40127",
        "shared_name" : "Q8MSF5",
        "Type" : "",
        "SUID" : 1559,
        "name" : "Q8MSF5"
      }
    }, {
      "data" : {
        "id" : "1558",
        "selected" : false,
        "regular" : "RpLP2",
        "shared_name" : "P05389",
        "Type" : "BJORKLUND",
        "SUID" : 1558,
        "name" : "P05389"
      }
    }, {
      "data" : {
        "id" : "1557",
        "selected" : false,
        "regular" : "Sar1",
        "shared_name" : "Q9VD29",
        "Type" : "BJORKLUND",
        "SUID" : 1557,
        "name" : "Q9VD29"
      }
    }, {
      "data" : {
        "id" : "1556",
        "selected" : false,
        "regular" : "CG18635",
        "shared_name" : "A1ZAZ7",
        "Type" : "",
        "SUID" : 1556,
        "name" : "A1ZAZ7"
      }
    }, {
      "data" : {
        "id" : "1555",
        "selected" : false,
        "regular" : "spn-F",
        "shared_name" : "Q9V9Y9",
        "Type" : "",
        "SUID" : 1555,
        "name" : "Q9V9Y9"
      }
    }, {
      "data" : {
        "id" : "1554",
        "selected" : false,
        "regular" : "CG13838",
        "shared_name" : "Q9VCS1",
        "Type" : "",
        "SUID" : 1554,
        "name" : "Q9VCS1"
      }
    }, {
      "data" : {
        "id" : "1553",
        "selected" : false,
        "regular" : "TER94",
        "shared_name" : "Q7KN62",
        "Type" : "BJORKLUND",
        "SUID" : 1553,
        "name" : "Q7KN62"
      }
    }, {
      "data" : {
        "id" : "1552",
        "selected" : false,
        "regular" : "CG11377",
        "shared_name" : "Q9VPJ0",
        "Type" : "",
        "SUID" : 1552,
        "name" : "Q9VPJ0"
      }
    }, {
      "data" : {
        "id" : "1551",
        "selected" : false,
        "regular" : "Rho1",
        "shared_name" : "P48148",
        "Type" : "BJORKLUND",
        "SUID" : 1551,
        "name" : "P48148"
      }
    }, {
      "data" : {
        "id" : "1550",
        "selected" : false,
        "regular" : "Ubpy",
        "shared_name" : "Q9VDD8",
        "Type" : "",
        "SUID" : 1550,
        "name" : "Q9VDD8"
      }
    }, {
      "data" : {
        "id" : "1549",
        "selected" : false,
        "regular" : "CG8446-RB",
        "shared_name" : "Q8SX78",
        "Type" : "",
        "SUID" : 1549,
        "name" : "Q8SX78"
      }
    }, {
      "data" : {
        "id" : "1548",
        "selected" : false,
        "regular" : "CG8675-RA",
        "shared_name" : "Q9VX62",
        "Type" : "BJORKLUND",
        "SUID" : 1548,
        "name" : "Q9VX62"
      }
    }, {
      "data" : {
        "id" : "1547",
        "selected" : false,
        "regular" : "RpL30",
        "shared_name" : "Q9VJ19",
        "Type" : "BJORKLUND",
        "SUID" : 1547,
        "name" : "Q9VJ19"
      }
    }, {
      "data" : {
        "id" : "1546",
        "selected" : false,
        "regular" : "CG16890",
        "shared_name" : "Q9V3M2",
        "Type" : "",
        "SUID" : 1546,
        "name" : "Q9V3M2"
      }
    }, {
      "data" : {
        "id" : "1545",
        "selected" : false,
        "regular" : "Vha26",
        "shared_name" : "P54611",
        "Type" : "",
        "SUID" : 1545,
        "name" : "P54611"
      }
    }, {
      "data" : {
        "id" : "1544",
        "selected" : false,
        "regular" : "CG11656",
        "shared_name" : "Q9VG03",
        "Type" : "",
        "SUID" : 1544,
        "name" : "Q9VG03"
      }
    }, {
      "data" : {
        "id" : "1543",
        "selected" : false,
        "regular" : "CG3918",
        "shared_name" : "Q9W3Z5",
        "Type" : "",
        "SUID" : 1543,
        "name" : "Q9W3Z5"
      }
    }, {
      "data" : {
        "id" : "1542",
        "selected" : false,
        "regular" : "Bap60",
        "shared_name" : "Q9VYG2",
        "Type" : "",
        "SUID" : 1542,
        "name" : "Q9VYG2"
      }
    }, {
      "data" : {
        "id" : "1541",
        "selected" : false,
        "regular" : "CG4730",
        "shared_name" : "Q9VBN9",
        "Type" : "",
        "SUID" : 1541,
        "name" : "Q9VBN9"
      }
    }, {
      "data" : {
        "id" : "1540",
        "selected" : false,
        "regular" : "mgr",
        "shared_name" : "Q9VGP6",
        "Type" : "",
        "SUID" : 1540,
        "name" : "Q9VGP6"
      }
    }, {
      "data" : {
        "id" : "1539",
        "selected" : false,
        "regular" : "Bsg",
        "shared_name" : "Q8IPG9",
        "Type" : "BJORKLUND",
        "SUID" : 1539,
        "name" : "Q8IPG9"
      }
    }, {
      "data" : {
        "id" : "1538",
        "selected" : false,
        "regular" : "lola",
        "shared_name" : "Q867Z4",
        "Type" : "",
        "SUID" : 1538,
        "name" : "Q867Z4"
      }
    }, {
      "data" : {
        "id" : "1537",
        "selected" : false,
        "regular" : "CycB",
        "shared_name" : "P20439",
        "Type" : "",
        "SUID" : 1537,
        "name" : "P20439"
      }
    }, {
      "data" : {
        "id" : "1536",
        "selected" : false,
        "regular" : "Tektin-A",
        "shared_name" : "Q9V3M9",
        "Type" : "",
        "SUID" : 1536,
        "name" : "Q9V3M9"
      }
    }, {
      "data" : {
        "id" : "1535",
        "selected" : false,
        "regular" : "IntS14",
        "shared_name" : "Q9VPY0",
        "Type" : "",
        "SUID" : 1535,
        "name" : "Q9VPY0"
      }
    }, {
      "data" : {
        "id" : "1534",
        "selected" : false,
        "regular" : "CG6576",
        "shared_name" : "Q9VSP8",
        "Type" : "",
        "SUID" : 1534,
        "name" : "Q9VSP8"
      }
    }, {
      "data" : {
        "id" : "1533",
        "selected" : false,
        "regular" : "CG33275",
        "shared_name" : "Q7KU88",
        "Type" : "",
        "SUID" : 1533,
        "name" : "Q7KU88"
      }
    }, {
      "data" : {
        "id" : "1532",
        "selected" : false,
        "regular" : "Not11",
        "shared_name" : "Q9W1C6",
        "Type" : "BJORKLUND",
        "SUID" : 1532,
        "name" : "Q9W1C6"
      }
    }, {
      "data" : {
        "id" : "1531",
        "selected" : false,
        "regular" : "mwh",
        "shared_name" : "Q9W0J2",
        "Type" : "BJORKLUND",
        "SUID" : 1531,
        "name" : "Q9W0J2"
      }
    }, {
      "data" : {
        "id" : "1530",
        "selected" : false,
        "regular" : "Rpn10",
        "shared_name" : "P55035",
        "Type" : "BJORKLUND",
        "SUID" : 1530,
        "name" : "P55035"
      }
    }, {
      "data" : {
        "id" : "1529",
        "selected" : false,
        "regular" : "loco",
        "shared_name" : "Q9VCX1",
        "Type" : "BJORKLUND",
        "SUID" : 1529,
        "name" : "Q9VCX1"
      }
    }, {
      "data" : {
        "id" : "1528",
        "selected" : false,
        "regular" : "Epac",
        "shared_name" : "Q7K3Z6",
        "Type" : "",
        "SUID" : 1528,
        "name" : "Q7K3Z6"
      }
    }, {
      "data" : {
        "id" : "1527",
        "selected" : false,
        "regular" : "loco",
        "shared_name" : "Q9VCX2",
        "Type" : "BJORKLUND",
        "SUID" : 1527,
        "name" : "Q9VCX2"
      }
    }, {
      "data" : {
        "id" : "1526",
        "selected" : false,
        "regular" : "R",
        "shared_name" : "P08645",
        "Type" : "",
        "SUID" : 1526,
        "name" : "P08645"
      }
    }, {
      "data" : {
        "id" : "1525",
        "selected" : false,
        "regular" : "CG17122-RA",
        "shared_name" : "Q9VWA6",
        "Type" : "BJORKLUND",
        "SUID" : 1525,
        "name" : "Q9VWA6"
      }
    }, {
      "data" : {
        "id" : "1524",
        "selected" : false,
        "regular" : "NC2alpha",
        "shared_name" : "Q9W2E3",
        "Type" : "",
        "SUID" : 1524,
        "name" : "Q9W2E3"
      }
    }, {
      "data" : {
        "id" : "1523",
        "selected" : false,
        "regular" : "RpL8",
        "shared_name" : "Q9V3G1",
        "Type" : "BJORKLUND",
        "SUID" : 1523,
        "name" : "Q9V3G1"
      }
    }, {
      "data" : {
        "id" : "1522",
        "selected" : false,
        "regular" : "CG14820",
        "shared_name" : "Q9VRZ3",
        "Type" : "",
        "SUID" : 1522,
        "name" : "Q9VRZ3"
      }
    }, {
      "data" : {
        "id" : "1521",
        "selected" : false,
        "regular" : "A16",
        "shared_name" : "Q9VK43",
        "Type" : "",
        "SUID" : 1521,
        "name" : "Q9VK43"
      }
    }, {
      "data" : {
        "id" : "1520",
        "selected" : false,
        "regular" : "dsh",
        "shared_name" : "P51140",
        "Type" : "BJORKLUND",
        "SUID" : 1520,
        "name" : "P51140"
      }
    }, {
      "data" : {
        "id" : "1519",
        "selected" : false,
        "regular" : "CG11505",
        "shared_name" : "Q9I7T7",
        "Type" : "BJORKLUND",
        "SUID" : 1519,
        "name" : "Q9I7T7"
      }
    }, {
      "data" : {
        "id" : "1518",
        "selected" : false,
        "regular" : "Act5C",
        "shared_name" : "P10987",
        "Type" : "",
        "SUID" : 1518,
        "name" : "P10987"
      }
    }, {
      "data" : {
        "id" : "1517",
        "selected" : false,
        "regular" : "RpL26",
        "shared_name" : "Q9VVU2",
        "Type" : "BJORKLUND",
        "SUID" : 1517,
        "name" : "Q9VVU2"
      }
    }, {
      "data" : {
        "id" : "1516",
        "selected" : false,
        "regular" : "nito",
        "shared_name" : "Q7KMJ6",
        "Type" : "BJORKLUND",
        "SUID" : 1516,
        "name" : "Q7KMJ6"
      }
    }, {
      "data" : {
        "id" : "1515",
        "selected" : false,
        "regular" : "CG3342",
        "shared_name" : "Q9W3Z4",
        "Type" : "",
        "SUID" : 1515,
        "name" : "Q9W3Z4"
      }
    }, {
      "data" : {
        "id" : "1514",
        "selected" : false,
        "regular" : "exd",
        "shared_name" : "P40427",
        "Type" : "",
        "SUID" : 1514,
        "name" : "P40427"
      }
    }, {
      "data" : {
        "id" : "1513",
        "selected" : false,
        "regular" : "MtnA",
        "shared_name" : "P04357",
        "Type" : "BJORKLUND",
        "SUID" : 1513,
        "name" : "P04357"
      }
    }, {
      "data" : {
        "id" : "1512",
        "selected" : false,
        "regular" : "Rpn7",
        "shared_name" : "Q9V3G7",
        "Type" : "BJORKLUND",
        "SUID" : 1512,
        "name" : "Q9V3G7"
      }
    }, {
      "data" : {
        "id" : "1511",
        "selected" : false,
        "regular" : "RpL9",
        "shared_name" : "P50882",
        "Type" : "BJORKLUND",
        "SUID" : 1511,
        "name" : "P50882"
      }
    }, {
      "data" : {
        "id" : "1510",
        "selected" : false,
        "regular" : "Neos",
        "shared_name" : "Q9U9Q2",
        "Type" : "",
        "SUID" : 1510,
        "name" : "Q9U9Q2"
      }
    }, {
      "data" : {
        "id" : "1509",
        "selected" : false,
        "regular" : "flw",
        "shared_name" : "P48462",
        "Type" : "BJORKLUND",
        "SUID" : 1509,
        "name" : "P48462"
      }
    }, {
      "data" : {
        "id" : "1508",
        "selected" : false,
        "regular" : "I-2",
        "shared_name" : "Q9V3C7",
        "Type" : "",
        "SUID" : 1508,
        "name" : "Q9V3C7"
      }
    }, {
      "data" : {
        "id" : "1507",
        "selected" : false,
        "regular" : "RpS14a",
        "shared_name" : "P14130",
        "Type" : "BJORKLUND",
        "SUID" : 1507,
        "name" : "P14130"
      }
    }, {
      "data" : {
        "id" : "1506",
        "selected" : false,
        "regular" : "vtd",
        "shared_name" : "O96689",
        "Type" : "BJORKLUND",
        "SUID" : 1506,
        "name" : "O96689"
      }
    }, {
      "data" : {
        "id" : "1505",
        "selected" : false,
        "regular" : "tral",
        "shared_name" : "Q9VTZ0",
        "Type" : "",
        "SUID" : 1505,
        "name" : "Q9VTZ0"
      }
    }, {
      "data" : {
        "id" : "1504",
        "selected" : false,
        "regular" : "CG9238",
        "shared_name" : "Q9VUF3",
        "Type" : "",
        "SUID" : 1504,
        "name" : "Q9VUF3"
      }
    }, {
      "data" : {
        "id" : "1503",
        "selected" : false,
        "regular" : "alien",
        "shared_name" : "Q94899",
        "Type" : "BJORKLUND",
        "SUID" : 1503,
        "name" : "Q94899"
      }
    }, {
      "data" : {
        "id" : "1502",
        "selected" : false,
        "regular" : "CG7033",
        "shared_name" : "Q9W392",
        "Type" : "BJORKLUND",
        "SUID" : 1502,
        "name" : "Q9W392"
      }
    }, {
      "data" : {
        "id" : "1501",
        "selected" : false,
        "regular" : "Pcd",
        "shared_name" : "O76454",
        "Type" : "BJORKLUND",
        "SUID" : 1501,
        "name" : "O76454"
      }
    }, {
      "data" : {
        "id" : "1500",
        "selected" : false,
        "regular" : "wee",
        "shared_name" : "P54350",
        "Type" : "BJORKLUND",
        "SUID" : 1500,
        "name" : "P54350"
      }
    }, {
      "data" : {
        "id" : "1499",
        "selected" : false,
        "regular" : "nudE",
        "shared_name" : "Q9VT70",
        "Type" : "BJORKLUND",
        "SUID" : 1499,
        "name" : "Q9VT70"
      }
    }, {
      "data" : {
        "id" : "1498",
        "selected" : false,
        "regular" : "dyn-p25",
        "shared_name" : "Q9VJQ6",
        "Type" : "BJORKLUND",
        "SUID" : 1498,
        "name" : "Q9VJQ6"
      }
    }, {
      "data" : {
        "id" : "1497",
        "selected" : false,
        "regular" : "CG11248",
        "shared_name" : "Q9VNZ7",
        "Type" : "",
        "SUID" : 1497,
        "name" : "Q9VNZ7"
      }
    }, {
      "data" : {
        "id" : "1496",
        "selected" : false,
        "regular" : "bi",
        "shared_name" : "Q24432",
        "Type" : "",
        "SUID" : 1496,
        "name" : "Q24432"
      }
    }, {
      "data" : {
        "id" : "1495",
        "selected" : false,
        "regular" : "dmt",
        "shared_name" : "Q9VH89",
        "Type" : "",
        "SUID" : 1495,
        "name" : "Q9VH89"
      }
    }, {
      "data" : {
        "id" : "1494",
        "selected" : false,
        "regular" : "dup",
        "shared_name" : "Q7JVY2",
        "Type" : "BJORKLUND",
        "SUID" : 1494,
        "name" : "Q7JVY2"
      }
    }, {
      "data" : {
        "id" : "1493",
        "selected" : false,
        "regular" : "RpL13",
        "shared_name" : "P41126",
        "Type" : "BJORKLUND",
        "SUID" : 1493,
        "name" : "P41126"
      }
    }, {
      "data" : {
        "id" : "1492",
        "selected" : false,
        "regular" : "RhoGAP92B",
        "shared_name" : "Q9VDS5",
        "Type" : "",
        "SUID" : 1492,
        "name" : "Q9VDS5"
      }
    }, {
      "data" : {
        "id" : "1491",
        "selected" : false,
        "regular" : "alphaTub84B",
        "shared_name" : "P06603",
        "Type" : "BJORKLUND",
        "SUID" : 1491,
        "name" : "P06603"
      }
    }, {
      "data" : {
        "id" : "1490",
        "selected" : false,
        "regular" : "Abd-B",
        "shared_name" : "P09087",
        "Type" : "",
        "SUID" : 1490,
        "name" : "P09087"
      }
    }, {
      "data" : {
        "id" : "1489",
        "selected" : false,
        "regular" : "sta",
        "shared_name" : "P38979",
        "Type" : "BJORKLUND",
        "SUID" : 1489,
        "name" : "P38979"
      }
    }, {
      "data" : {
        "id" : "1488",
        "selected" : false,
        "regular" : "CG13020",
        "shared_name" : "Q9W4R3",
        "Type" : "",
        "SUID" : 1488,
        "name" : "Q9W4R3"
      }
    }, {
      "data" : {
        "id" : "1487",
        "selected" : false,
        "regular" : "Rpn5",
        "shared_name" : "Q9V3Z4",
        "Type" : "",
        "SUID" : 1487,
        "name" : "Q9V3Z4"
      }
    }, {
      "data" : {
        "id" : "1486",
        "selected" : false,
        "regular" : "RpL4",
        "shared_name" : "P09180",
        "Type" : "BJORKLUND",
        "SUID" : 1486,
        "name" : "P09180"
      }
    }, {
      "data" : {
        "id" : "1485",
        "selected" : false,
        "regular" : "Letm1",
        "shared_name" : "P91927",
        "Type" : "BJORKLUND",
        "SUID" : 1485,
        "name" : "P91927"
      }
    }, {
      "data" : {
        "id" : "1484",
        "selected" : false,
        "regular" : "twe",
        "shared_name" : "Q03019",
        "Type" : "BJORKLUND",
        "SUID" : 1484,
        "name" : "Q03019"
      }
    }, {
      "data" : {
        "id" : "1483",
        "selected" : false,
        "regular" : "RpS9",
        "shared_name" : "P55935",
        "Type" : "BJORKLUND",
        "SUID" : 1483,
        "name" : "P55935"
      }
    }, {
      "data" : {
        "id" : "1482",
        "selected" : false,
        "regular" : "CG4393",
        "shared_name" : "Q9VCM6",
        "Type" : "",
        "SUID" : 1482,
        "name" : "Q9VCM6"
      }
    }, {
      "data" : {
        "id" : "1481",
        "selected" : false,
        "regular" : "EDTP",
        "shared_name" : "Q9NDR1",
        "Type" : "",
        "SUID" : 1481,
        "name" : "Q9NDR1"
      }
    }, {
      "data" : {
        "id" : "1480",
        "selected" : false,
        "regular" : "Socs36E",
        "shared_name" : "Q9VJA1",
        "Type" : "BJORKLUND",
        "SUID" : 1480,
        "name" : "Q9VJA1"
      }
    }, {
      "data" : {
        "id" : "1479",
        "selected" : false,
        "regular" : "Pten",
        "shared_name" : "Q9V3L4",
        "Type" : "BJORKLUND",
        "SUID" : 1479,
        "name" : "Q9V3L4"
      }
    }, {
      "data" : {
        "id" : "1478",
        "selected" : false,
        "regular" : "SH3PX1",
        "shared_name" : "Q9NCC3",
        "Type" : "BJORKLUND",
        "SUID" : 1478,
        "name" : "Q9NCC3"
      }
    }, {
      "data" : {
        "id" : "1477",
        "selected" : false,
        "regular" : "eIF-1A",
        "shared_name" : "Q9VEA1",
        "Type" : "BJORKLUND",
        "SUID" : 1477,
        "name" : "Q9VEA1"
      }
    }, {
      "data" : {
        "id" : "1476",
        "selected" : false,
        "regular" : "Stat92E",
        "shared_name" : "Q24151",
        "Type" : "BJORKLUND",
        "SUID" : 1476,
        "name" : "Q24151"
      }
    }, {
      "data" : {
        "id" : "1475",
        "selected" : false,
        "regular" : "Vps20",
        "shared_name" : "Q9W236",
        "Type" : "",
        "SUID" : 1475,
        "name" : "Q9W236"
      }
    }, {
      "data" : {
        "id" : "1474",
        "selected" : false,
        "regular" : "gt",
        "shared_name" : "P39572",
        "Type" : "",
        "SUID" : 1474,
        "name" : "P39572"
      }
    }, {
      "data" : {
        "id" : "1473",
        "selected" : false,
        "regular" : "Mio",
        "shared_name" : "Q9VID4",
        "Type" : "BJORKLUND",
        "SUID" : 1473,
        "name" : "Q9VID4"
      }
    }, {
      "data" : {
        "id" : "1472",
        "selected" : false,
        "regular" : "pont",
        "shared_name" : "Q9VH07",
        "Type" : "BJORKLUND",
        "SUID" : 1472,
        "name" : "Q9VH07"
      }
    }, {
      "data" : {
        "id" : "1471",
        "selected" : false,
        "regular" : "rept",
        "shared_name" : "Q9V3K3",
        "Type" : "BJORKLUND",
        "SUID" : 1471,
        "name" : "Q9V3K3"
      }
    }, {
      "data" : {
        "id" : "1470",
        "selected" : false,
        "regular" : "pho",
        "shared_name" : "Q8ST83",
        "Type" : "",
        "SUID" : 1470,
        "name" : "Q8ST83"
      }
    }, {
      "data" : {
        "id" : "1469",
        "selected" : false,
        "regular" : "Eip71CD",
        "shared_name" : "P08761",
        "Type" : "BJORKLUND",
        "SUID" : 1469,
        "name" : "P08761"
      }
    }, {
      "data" : {
        "id" : "1468",
        "selected" : false,
        "regular" : "SNCF",
        "shared_name" : "Q9VU59",
        "Type" : "",
        "SUID" : 1468,
        "name" : "Q9VU59"
      }
    }, {
      "data" : {
        "id" : "1467",
        "selected" : false,
        "regular" : "CG32409",
        "shared_name" : "Q8I937",
        "Type" : "BJORKLUND",
        "SUID" : 1467,
        "name" : "Q8I937"
      }
    }, {
      "data" : {
        "id" : "1466",
        "selected" : false,
        "regular" : "RpII215",
        "shared_name" : "P04052",
        "Type" : "BJORKLUND",
        "SUID" : 1466,
        "name" : "P04052"
      }
    }, {
      "data" : {
        "id" : "1465",
        "selected" : false,
        "regular" : "gammaCop",
        "shared_name" : "Q8I0G5",
        "Type" : "BJORKLUND",
        "SUID" : 1465,
        "name" : "Q8I0G5"
      }
    }, {
      "data" : {
        "id" : "1464",
        "selected" : false,
        "regular" : "RpL35A",
        "shared_name" : "Q9VNB9",
        "Type" : "BJORKLUND",
        "SUID" : 1464,
        "name" : "Q9VNB9"
      }
    }, {
      "data" : {
        "id" : "1463",
        "selected" : false,
        "regular" : "ik2",
        "shared_name" : "Q9V3Y8",
        "Type" : "BJORKLUND",
        "SUID" : 1463,
        "name" : "Q9V3Y8"
      }
    }, {
      "data" : {
        "id" : "1462",
        "selected" : false,
        "regular" : "beta'Cop",
        "shared_name" : "O62621",
        "Type" : "BJORKLUND",
        "SUID" : 1462,
        "name" : "O62621"
      }
    }, {
      "data" : {
        "id" : "1461",
        "selected" : false,
        "regular" : "Wdr82",
        "shared_name" : "Q9VLN1",
        "Type" : "BJORKLUND",
        "SUID" : 1461,
        "name" : "Q9VLN1"
      }
    }, {
      "data" : {
        "id" : "1460",
        "selected" : false,
        "regular" : "Myb",
        "shared_name" : "P04197",
        "Type" : "BJORKLUND",
        "SUID" : 1460,
        "name" : "P04197"
      }
    }, {
      "data" : {
        "id" : "1459",
        "selected" : false,
        "regular" : "CG3880-RA",
        "shared_name" : "Q9W115",
        "Type" : "BJORKLUND",
        "SUID" : 1459,
        "name" : "Q9W115"
      }
    }, {
      "data" : {
        "id" : "1458",
        "selected" : false,
        "regular" : "RpL39",
        "shared_name" : "O16130",
        "Type" : "BJORKLUND",
        "SUID" : 1458,
        "name" : "O16130"
      }
    }, {
      "data" : {
        "id" : "1457",
        "selected" : false,
        "regular" : "EloB",
        "shared_name" : "O44226",
        "Type" : "BJORKLUND",
        "SUID" : 1457,
        "name" : "O44226"
      }
    }, {
      "data" : {
        "id" : "1456",
        "selected" : false,
        "regular" : "Tequila",
        "shared_name" : "Q8IQB8",
        "Type" : "",
        "SUID" : 1456,
        "name" : "Q8IQB8"
      }
    }, {
      "data" : {
        "id" : "1455",
        "selected" : false,
        "regular" : "su(r)",
        "shared_name" : "Q9W374",
        "Type" : "BJORKLUND",
        "SUID" : 1455,
        "name" : "Q9W374"
      }
    }, {
      "data" : {
        "id" : "1454",
        "selected" : false,
        "regular" : "RpS4",
        "shared_name" : "P41042",
        "Type" : "BJORKLUND",
        "SUID" : 1454,
        "name" : "P41042"
      }
    }, {
      "data" : {
        "id" : "1453",
        "selected" : false,
        "regular" : "RpL10Ab",
        "shared_name" : "Q9VTP4",
        "Type" : "BJORKLUND",
        "SUID" : 1453,
        "name" : "Q9VTP4"
      }
    }, {
      "data" : {
        "id" : "1452",
        "selected" : false,
        "regular" : "eIF3-S5-1",
        "shared_name" : "Q9VN50",
        "Type" : "BJORKLUND",
        "SUID" : 1452,
        "name" : "Q9VN50"
      }
    }, {
      "data" : {
        "id" : "1451",
        "selected" : false,
        "regular" : "RpS29",
        "shared_name" : "Q9VH69",
        "Type" : "BJORKLUND",
        "SUID" : 1451,
        "name" : "Q9VH69"
      }
    }, {
      "data" : {
        "id" : "1450",
        "selected" : false,
        "regular" : "Rack1",
        "shared_name" : "O18640",
        "Type" : "BJORKLUND",
        "SUID" : 1450,
        "name" : "O18640"
      }
    }, {
      "data" : {
        "id" : "1449",
        "selected" : false,
        "regular" : "Cdc27",
        "shared_name" : "Q24021",
        "Type" : "BJORKLUND",
        "SUID" : 1449,
        "name" : "Q24021"
      }
    }, {
      "data" : {
        "id" : "1448",
        "selected" : false,
        "regular" : "RpL40",
        "shared_name" : "Q7JYK1",
        "Type" : "BJORKLUND",
        "SUID" : 1448,
        "name" : "Q7JYK1"
      }
    }, {
      "data" : {
        "id" : "1447",
        "selected" : false,
        "regular" : "RpL40",
        "shared_name" : "P18101",
        "Type" : "BJORKLUND",
        "SUID" : 1447,
        "name" : "P18101"
      }
    }, {
      "data" : {
        "id" : "1446",
        "selected" : false,
        "regular" : "Prosbeta6",
        "shared_name" : "P40304",
        "Type" : "BJORKLUND",
        "SUID" : 1446,
        "name" : "P40304"
      }
    }, {
      "data" : {
        "id" : "1445",
        "selected" : false,
        "regular" : "Prosbeta6",
        "shared_name" : "O77288",
        "Type" : "BJORKLUND",
        "SUID" : 1445,
        "name" : "O77288"
      }
    }, {
      "data" : {
        "id" : "1444",
        "selected" : false,
        "regular" : "Dyrk2",
        "shared_name" : "I0B8L2",
        "Type" : "BJORKLUND",
        "SUID" : 1444,
        "name" : "I0B8L2"
      }
    }, {
      "data" : {
        "id" : "1443",
        "selected" : false,
        "regular" : "smi35A",
        "shared_name" : "Q9V3D5",
        "Type" : "BJORKLUND",
        "SUID" : 1443,
        "name" : "Q9V3D5"
      }
    }, {
      "data" : {
        "id" : "1442",
        "selected" : false,
        "regular" : "Dyrk2",
        "shared_name" : "M9PDF9",
        "Type" : "BJORKLUND",
        "SUID" : 1442,
        "name" : "M9PDF9"
      }
    }, {
      "data" : {
        "id" : "1441",
        "selected" : false,
        "regular" : "Kal1",
        "shared_name" : "Q95SS0",
        "Type" : "BJORKLUND",
        "SUID" : 1441,
        "name" : "Q95SS0"
      }
    }, {
      "data" : {
        "id" : "1440",
        "selected" : false,
        "regular" : "Kal1",
        "shared_name" : "Q9VCC7",
        "Type" : "BJORKLUND",
        "SUID" : 1440,
        "name" : "Q9VCC7"
      }
    }, {
      "data" : {
        "id" : "1439",
        "selected" : false,
        "regular" : "scra",
        "shared_name" : "Q8T0J3",
        "Type" : "BJORKLUND",
        "SUID" : 1439,
        "name" : "Q8T0J3"
      }
    }, {
      "data" : {
        "id" : "1438",
        "selected" : false,
        "regular" : "hppy",
        "shared_name" : "A1ZBH7",
        "Type" : "BJORKLUND",
        "SUID" : 1438,
        "name" : "A1ZBH7"
      }
    }, {
      "data" : {
        "id" : "1437",
        "selected" : false,
        "regular" : "hppy",
        "shared_name" : "A1ZBH8",
        "Type" : "BJORKLUND",
        "SUID" : 1437,
        "name" : "A1ZBH8"
      }
    }, {
      "data" : {
        "id" : "1436",
        "selected" : false,
        "regular" : "hppy",
        "shared_name" : "Q8SYA1",
        "Type" : "BJORKLUND",
        "SUID" : 1436,
        "name" : "Q8SYA1"
      }
    }, {
      "data" : {
        "id" : "1435",
        "selected" : false,
        "regular" : "Rpt3",
        "shared_name" : "Q9V405",
        "Type" : "BJORKLUND",
        "SUID" : 1435,
        "name" : "Q9V405"
      }
    }, {
      "data" : {
        "id" : "1434",
        "selected" : false,
        "regular" : "lic",
        "shared_name" : "Q9U983",
        "Type" : "BJORKLUND",
        "SUID" : 1434,
        "name" : "Q9U983"
      }
    }, {
      "data" : {
        "id" : "1433",
        "selected" : false,
        "regular" : "CG10979",
        "shared_name" : "Q8MS43",
        "Type" : "BJORKLUND",
        "SUID" : 1433,
        "name" : "Q8MS43"
      }
    }, {
      "data" : {
        "id" : "1432",
        "selected" : false,
        "regular" : "Wnk",
        "shared_name" : "Q8MTA4",
        "Type" : "BJORKLUND",
        "SUID" : 1432,
        "name" : "Q8MTA4"
      }
    }, {
      "data" : {
        "id" : "1431",
        "selected" : false,
        "regular" : "Wnk",
        "shared_name" : "M9PGC5",
        "Type" : "BJORKLUND",
        "SUID" : 1431,
        "name" : "M9PGC5"
      }
    }, {
      "data" : {
        "id" : "1430",
        "selected" : false,
        "regular" : "CG3436",
        "shared_name" : "Q9VPL0",
        "Type" : "BJORKLUND",
        "SUID" : 1430,
        "name" : "Q9VPL0"
      }
    }, {
      "data" : {
        "id" : "1429",
        "selected" : false,
        "regular" : "RpL18",
        "shared_name" : "M9PHM6",
        "Type" : "BJORKLUND",
        "SUID" : 1429,
        "name" : "M9PHM6"
      }
    }, {
      "data" : {
        "id" : "1428",
        "selected" : false,
        "regular" : "Taf2",
        "shared_name" : "E8NHB1",
        "Type" : "BJORKLUND",
        "SUID" : 1428,
        "name" : "E8NHB1"
      }
    }, {
      "data" : {
        "id" : "1427",
        "selected" : false,
        "regular" : "Taf2",
        "shared_name" : "Q24325",
        "Type" : "BJORKLUND",
        "SUID" : 1427,
        "name" : "Q24325"
      }
    }, {
      "data" : {
        "id" : "1426",
        "selected" : false,
        "regular" : "CG9302",
        "shared_name" : "Q960C0",
        "Type" : "BJORKLUND",
        "SUID" : 1426,
        "name" : "Q960C0"
      }
    }, {
      "data" : {
        "id" : "1425",
        "selected" : false,
        "regular" : "Cdk12",
        "shared_name" : "M9PG50",
        "Type" : "BJORKLUND",
        "SUID" : 1425,
        "name" : "M9PG50"
      }
    }, {
      "data" : {
        "id" : "1424",
        "selected" : false,
        "regular" : "fra",
        "shared_name" : "Q94537",
        "Type" : "BJORKLUND",
        "SUID" : 1424,
        "name" : "Q94537"
      }
    }, {
      "data" : {
        "id" : "1423",
        "selected" : false,
        "regular" : "fra",
        "shared_name" : "Q94538",
        "Type" : "BJORKLUND",
        "SUID" : 1423,
        "name" : "Q94538"
      }
    }, {
      "data" : {
        "id" : "1422",
        "selected" : false,
        "regular" : "fra",
        "shared_name" : "A1Z921",
        "Type" : "BJORKLUND",
        "SUID" : 1422,
        "name" : "A1Z921"
      }
    }, {
      "data" : {
        "id" : "1421",
        "selected" : false,
        "regular" : "fra",
        "shared_name" : "A1Z920",
        "Type" : "BJORKLUND",
        "SUID" : 1421,
        "name" : "A1Z920"
      }
    }, {
      "data" : {
        "id" : "1420",
        "selected" : false,
        "regular" : "Rok",
        "shared_name" : "Q9U779",
        "Type" : "BJORKLUND",
        "SUID" : 1420,
        "name" : "Q9U779"
      }
    }, {
      "data" : {
        "id" : "1419",
        "selected" : false,
        "regular" : "Rok",
        "shared_name" : "Q961D4",
        "Type" : "BJORKLUND",
        "SUID" : 1419,
        "name" : "Q961D4"
      }
    }, {
      "data" : {
        "id" : "1418",
        "selected" : false,
        "regular" : "Sra-1",
        "shared_name" : "Q9VF87",
        "Type" : "BJORKLUND",
        "SUID" : 1418,
        "name" : "Q9VF87"
      }
    }, {
      "data" : {
        "id" : "1417",
        "selected" : false,
        "regular" : "Jon66Cii",
        "shared_name" : "Q9VSJ2",
        "Type" : "BJORKLUND",
        "SUID" : 1417,
        "name" : "Q9VSJ2"
      }
    }, {
      "data" : {
        "id" : "1416",
        "selected" : false,
        "regular" : "Jon66Cii",
        "shared_name" : "Q5U142",
        "Type" : "BJORKLUND",
        "SUID" : 1416,
        "name" : "Q5U142"
      }
    }, {
      "data" : {
        "id" : "1415",
        "selected" : false,
        "regular" : "Hrb27C",
        "shared_name" : "E1JHA4",
        "Type" : "BJORKLUND",
        "SUID" : 1415,
        "name" : "E1JHA4"
      }
    }, {
      "data" : {
        "id" : "1414",
        "selected" : false,
        "regular" : "HLH106",
        "shared_name" : "Q24146",
        "Type" : "BJORKLUND",
        "SUID" : 1414,
        "name" : "Q24146"
      }
    }, {
      "data" : {
        "id" : "1413",
        "selected" : false,
        "regular" : "armi",
        "shared_name" : "M9NDG7",
        "Type" : "BJORKLUND",
        "SUID" : 1413,
        "name" : "M9NDG7"
      }
    }, {
      "data" : {
        "id" : "1412",
        "selected" : false,
        "regular" : "armi",
        "shared_name" : "Q6J5K9",
        "Type" : "BJORKLUND",
        "SUID" : 1412,
        "name" : "Q6J5K9"
      }
    }, {
      "data" : {
        "id" : "1411",
        "selected" : false,
        "regular" : "CG10932",
        "shared_name" : "Q9W3N9",
        "Type" : "BJORKLUND",
        "SUID" : 1411,
        "name" : "Q9W3N9"
      }
    }, {
      "data" : {
        "id" : "1410",
        "selected" : false,
        "shared_name" : "E1JID7",
        "Type" : "BJORKLUND",
        "SUID" : 1410,
        "name" : "E1JID7"
      }
    }, {
      "data" : {
        "id" : "1409",
        "selected" : false,
        "shared_name" : "M9PEP6",
        "Type" : "BJORKLUND",
        "SUID" : 1409,
        "name" : "M9PEP6"
      }
    }, {
      "data" : {
        "id" : "1408",
        "selected" : false,
        "shared_name" : "M9ND50",
        "Type" : "BJORKLUND",
        "SUID" : 1408,
        "name" : "M9ND50"
      }
    }, {
      "data" : {
        "id" : "1407",
        "selected" : false,
        "regular" : "htl",
        "shared_name" : "Q07407",
        "Type" : "BJORKLUND",
        "SUID" : 1407,
        "name" : "Q07407"
      }
    }, {
      "data" : {
        "id" : "1406",
        "selected" : false,
        "regular" : "MKP-4",
        "shared_name" : "Q95TD9",
        "Type" : "BJORKLUND",
        "SUID" : 1406,
        "name" : "Q95TD9"
      }
    }, {
      "data" : {
        "id" : "1405",
        "selected" : false,
        "regular" : "MKP-4",
        "shared_name" : "Q9VWF4",
        "Type" : "BJORKLUND",
        "SUID" : 1405,
        "name" : "Q9VWF4"
      }
    }, {
      "data" : {
        "id" : "1404",
        "selected" : false,
        "regular" : "emb",
        "shared_name" : "Q8IH79",
        "Type" : "BJORKLUND",
        "SUID" : 1404,
        "name" : "Q8IH79"
      }
    }, {
      "data" : {
        "id" : "1403",
        "selected" : false,
        "regular" : "godzilla",
        "shared_name" : "Q8T089",
        "Type" : "BJORKLUND",
        "SUID" : 1403,
        "name" : "Q8T089"
      }
    }, {
      "data" : {
        "id" : "1402",
        "selected" : false,
        "regular" : "betaTry",
        "shared_name" : "P35004",
        "Type" : "BJORKLUND",
        "SUID" : 1402,
        "name" : "P35004"
      }
    }, {
      "data" : {
        "id" : "1401",
        "selected" : false,
        "regular" : "Mekk1",
        "shared_name" : "Q8MSQ4",
        "Type" : "BJORKLUND",
        "SUID" : 1401,
        "name" : "Q8MSQ4"
      }
    }, {
      "data" : {
        "id" : "1400",
        "selected" : false,
        "regular" : "Mekk1",
        "shared_name" : "Q95YH6",
        "Type" : "BJORKLUND",
        "SUID" : 1400,
        "name" : "Q95YH6"
      }
    }, {
      "data" : {
        "id" : "1399",
        "selected" : false,
        "regular" : "Mekk1",
        "shared_name" : "Q95YH7",
        "Type" : "BJORKLUND",
        "SUID" : 1399,
        "name" : "Q95YH7"
      }
    }, {
      "data" : {
        "id" : "1398",
        "selected" : false,
        "regular" : "CG8184",
        "shared_name" : "Q8T3L0",
        "Type" : "BJORKLUND",
        "SUID" : 1398,
        "name" : "Q8T3L0"
      }
    }, {
      "data" : {
        "id" : "1397",
        "selected" : false,
        "regular" : "RpL6",
        "shared_name" : "Q9V9W3",
        "Type" : "BJORKLUND",
        "SUID" : 1397,
        "name" : "Q9V9W3"
      }
    }, {
      "data" : {
        "id" : "1396",
        "selected" : false,
        "regular" : "RpLP0",
        "shared_name" : "M9PG76",
        "Type" : "BJORKLUND",
        "SUID" : 1396,
        "name" : "M9PG76"
      }
    }, {
      "data" : {
        "id" : "1395",
        "selected" : false,
        "regular" : "CG32280",
        "shared_name" : "Q95S57",
        "Type" : "BJORKLUND",
        "SUID" : 1395,
        "name" : "Q95S57"
      }
    }, {
      "data" : {
        "id" : "1394",
        "selected" : false,
        "regular" : "hrg",
        "shared_name" : "Q9NDU1",
        "Type" : "BJORKLUND",
        "SUID" : 1394,
        "name" : "Q9NDU1"
      }
    }, {
      "data" : {
        "id" : "1393",
        "selected" : false,
        "regular" : "hrg",
        "shared_name" : "Q8MZ09",
        "Type" : "BJORKLUND",
        "SUID" : 1393,
        "name" : "Q8MZ09"
      }
    }, {
      "data" : {
        "id" : "1392",
        "selected" : false,
        "regular" : "hrg",
        "shared_name" : "Q9NDU2",
        "Type" : "BJORKLUND",
        "SUID" : 1392,
        "name" : "Q9NDU2"
      }
    }, {
      "data" : {
        "id" : "1391",
        "selected" : false,
        "regular" : "crp",
        "shared_name" : "Q86PC0",
        "Type" : "BJORKLUND",
        "SUID" : 1391,
        "name" : "Q86PC0"
      }
    }, {
      "data" : {
        "id" : "1390",
        "selected" : false,
        "regular" : "crp",
        "shared_name" : "Q8T0H7",
        "Type" : "BJORKLUND",
        "SUID" : 1390,
        "name" : "Q8T0H7"
      }
    }, {
      "data" : {
        "id" : "1389",
        "selected" : false,
        "regular" : "Oda",
        "shared_name" : "A1Z8U1",
        "Type" : "BJORKLUND",
        "SUID" : 1389,
        "name" : "A1Z8U1"
      }
    }, {
      "data" : {
        "id" : "1388",
        "selected" : false,
        "regular" : "Oda",
        "shared_name" : "Q8T0J6",
        "Type" : "BJORKLUND",
        "SUID" : 1388,
        "name" : "Q8T0J6"
      }
    }, {
      "data" : {
        "id" : "1387",
        "selected" : false,
        "regular" : "Oda",
        "shared_name" : "A1Z8U2",
        "Type" : "BJORKLUND",
        "SUID" : 1387,
        "name" : "A1Z8U2"
      }
    }, {
      "data" : {
        "id" : "1386",
        "selected" : false,
        "regular" : "Rbcn-3B",
        "shared_name" : "Q2XXU2",
        "Type" : "BJORKLUND",
        "SUID" : 1386,
        "name" : "Q2XXU2"
      }
    }, {
      "data" : {
        "id" : "1385",
        "selected" : false,
        "regular" : "Rbcn-3B",
        "shared_name" : "Q960M9",
        "Type" : "BJORKLUND",
        "SUID" : 1385,
        "name" : "Q960M9"
      }
    }, {
      "data" : {
        "id" : "1384",
        "selected" : false,
        "regular" : "Rbcn-3B",
        "shared_name" : "O46092",
        "Type" : "BJORKLUND",
        "SUID" : 1384,
        "name" : "O46092"
      }
    }, {
      "data" : {
        "id" : "1383",
        "selected" : false,
        "regular" : "Rbcn-3B",
        "shared_name" : "Q9W543",
        "Type" : "BJORKLUND",
        "SUID" : 1383,
        "name" : "Q9W543"
      }
    }, {
      "data" : {
        "id" : "1382",
        "selected" : false,
        "regular" : "CG5604",
        "shared_name" : "Q6NR00",
        "Type" : "BJORKLUND",
        "SUID" : 1382,
        "name" : "Q6NR00"
      }
    }, {
      "data" : {
        "id" : "1381",
        "selected" : false,
        "regular" : "SRPK",
        "shared_name" : "A1ZA05",
        "Type" : "BJORKLUND",
        "SUID" : 1381,
        "name" : "A1ZA05"
      }
    }, {
      "data" : {
        "id" : "1380",
        "selected" : false,
        "regular" : "SRPK",
        "shared_name" : "Q9GSP5",
        "Type" : "BJORKLUND",
        "SUID" : 1380,
        "name" : "Q9GSP5"
      }
    }, {
      "data" : {
        "id" : "1379",
        "selected" : false,
        "regular" : "SRPK",
        "shared_name" : "Q95SW3",
        "Type" : "BJORKLUND",
        "SUID" : 1379,
        "name" : "Q95SW3"
      }
    }, {
      "data" : {
        "id" : "1378",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "Q8MQJ3",
        "Type" : "BJORKLUND",
        "SUID" : 1378,
        "name" : "Q8MQJ3"
      }
    }, {
      "data" : {
        "id" : "1377",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "M9PHN9",
        "Type" : "BJORKLUND",
        "SUID" : 1377,
        "name" : "M9PHN9"
      }
    }, {
      "data" : {
        "id" : "1376",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "M9ND57",
        "Type" : "BJORKLUND",
        "SUID" : 1376,
        "name" : "M9ND57"
      }
    }, {
      "data" : {
        "id" : "1375",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "Q7K3F6",
        "Type" : "BJORKLUND",
        "SUID" : 1375,
        "name" : "Q7K3F6"
      }
    }, {
      "data" : {
        "id" : "1374",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "B7Z0D4",
        "Type" : "BJORKLUND",
        "SUID" : 1374,
        "name" : "B7Z0D4"
      }
    }, {
      "data" : {
        "id" : "1373",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "B7Z0D3",
        "Type" : "BJORKLUND",
        "SUID" : 1373,
        "name" : "B7Z0D3"
      }
    }, {
      "data" : {
        "id" : "1372",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "Q9VS83",
        "Type" : "BJORKLUND",
        "SUID" : 1372,
        "name" : "Q9VS83"
      }
    }, {
      "data" : {
        "id" : "1371",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "M9PEE7",
        "Type" : "BJORKLUND",
        "SUID" : 1371,
        "name" : "M9PEE7"
      }
    }, {
      "data" : {
        "id" : "1370",
        "selected" : false,
        "regular" : "CG7546",
        "shared_name" : "M9PBU3",
        "Type" : "BJORKLUND",
        "SUID" : 1370,
        "name" : "M9PBU3"
      }
    }, {
      "data" : {
        "id" : "1369",
        "selected" : false,
        "regular" : "l(1)G0148",
        "shared_name" : "Q9W3Y1",
        "Type" : "BJORKLUND",
        "SUID" : 1369,
        "name" : "Q9W3Y1"
      }
    }, {
      "data" : {
        "id" : "1368",
        "selected" : false,
        "regular" : "Desat1",
        "shared_name" : "Q9U972",
        "Type" : "BJORKLUND",
        "SUID" : 1368,
        "name" : "Q9U972"
      }
    }, {
      "data" : {
        "id" : "1367",
        "selected" : false,
        "regular" : "Desat1",
        "shared_name" : "Q8SZK8",
        "Type" : "BJORKLUND",
        "SUID" : 1367,
        "name" : "Q8SZK8"
      }
    }, {
      "data" : {
        "id" : "1366",
        "selected" : false,
        "regular" : "Desat1",
        "shared_name" : "Q94541",
        "Type" : "BJORKLUND",
        "SUID" : 1366,
        "name" : "Q94541"
      }
    }, {
      "data" : {
        "id" : "1365",
        "selected" : false,
        "regular" : "slgA",
        "shared_name" : "A4V4U5",
        "Type" : "BJORKLUND",
        "SUID" : 1365,
        "name" : "A4V4U5"
      }
    }, {
      "data" : {
        "id" : "1364",
        "selected" : false,
        "regular" : "slgA",
        "shared_name" : "M9NFJ2",
        "Type" : "BJORKLUND",
        "SUID" : 1364,
        "name" : "M9NFJ2"
      }
    }, {
      "data" : {
        "id" : "1363",
        "selected" : false,
        "regular" : "slgA",
        "shared_name" : "M9NHG9",
        "Type" : "BJORKLUND",
        "SUID" : 1363,
        "name" : "M9NHG9"
      }
    }, {
      "data" : {
        "id" : "1362",
        "selected" : false,
        "regular" : "CG3632",
        "shared_name" : "Q7YU03",
        "Type" : "BJORKLUND",
        "SUID" : 1362,
        "name" : "Q7YU03"
      }
    }, {
      "data" : {
        "id" : "1361",
        "selected" : false,
        "regular" : "CG3632",
        "shared_name" : "A8JV04",
        "Type" : "BJORKLUND",
        "SUID" : 1361,
        "name" : "A8JV04"
      }
    }, {
      "data" : {
        "id" : "1360",
        "selected" : false,
        "regular" : "eIF-3p66",
        "shared_name" : "Q9VCK0",
        "Type" : "BJORKLUND",
        "SUID" : 1360,
        "name" : "Q9VCK0"
      }
    }, {
      "data" : {
        "id" : "1359",
        "selected" : false,
        "regular" : "eIF-3p66",
        "shared_name" : "Q8MRJ8",
        "Type" : "BJORKLUND",
        "SUID" : 1359,
        "name" : "Q8MRJ8"
      }
    }, {
      "data" : {
        "id" : "1358",
        "selected" : false,
        "regular" : "HIP-R",
        "shared_name" : "Q86DS1",
        "Type" : "BJORKLUND",
        "SUID" : 1358,
        "name" : "Q86DS1"
      }
    }, {
      "data" : {
        "id" : "1357",
        "selected" : false,
        "regular" : "HIP-R",
        "shared_name" : "E2QD63",
        "Type" : "BJORKLUND",
        "SUID" : 1357,
        "name" : "E2QD63"
      }
    }, {
      "data" : {
        "id" : "1356",
        "selected" : false,
        "regular" : "Roc1a",
        "shared_name" : "B7Z114",
        "Type" : "BJORKLUND",
        "SUID" : 1356,
        "name" : "B7Z114"
      }
    }, {
      "data" : {
        "id" : "1355",
        "selected" : false,
        "regular" : "Rpt4",
        "shared_name" : "Q9U7A2",
        "Type" : "BJORKLUND",
        "SUID" : 1355,
        "name" : "Q9U7A2"
      }
    }, {
      "data" : {
        "id" : "1354",
        "selected" : false,
        "regular" : "Rpt4",
        "shared_name" : "Q8SZ19",
        "Type" : "BJORKLUND",
        "SUID" : 1354,
        "name" : "Q8SZ19"
      }
    }, {
      "data" : {
        "id" : "1353",
        "selected" : false,
        "regular" : "alphaTub84D",
        "shared_name" : "A4V2J2",
        "Type" : "BJORKLUND",
        "SUID" : 1353,
        "name" : "A4V2J2"
      }
    }, {
      "data" : {
        "id" : "1352",
        "selected" : false,
        "regular" : "alphaTub84D",
        "shared_name" : "P06605",
        "Type" : "BJORKLUND",
        "SUID" : 1352,
        "name" : "P06605"
      }
    }, {
      "data" : {
        "id" : "1351",
        "selected" : false,
        "regular" : "cni",
        "shared_name" : "M9PDJ6",
        "Type" : "BJORKLUND",
        "SUID" : 1351,
        "name" : "M9PDJ6"
      }
    }, {
      "data" : {
        "id" : "1350",
        "selected" : false,
        "regular" : "cni",
        "shared_name" : "P49858",
        "Type" : "BJORKLUND",
        "SUID" : 1350,
        "name" : "P49858"
      }
    }, {
      "data" : {
        "id" : "1349",
        "selected" : false,
        "regular" : "flfl",
        "shared_name" : "Q9VFS5",
        "Type" : "BJORKLUND",
        "SUID" : 1349,
        "name" : "Q9VFS5"
      }
    }, {
      "data" : {
        "id" : "1348",
        "selected" : false,
        "regular" : "flfl",
        "shared_name" : "Q8MSW1",
        "Type" : "BJORKLUND",
        "SUID" : 1348,
        "name" : "Q8MSW1"
      }
    }, {
      "data" : {
        "id" : "1347",
        "selected" : false,
        "regular" : "Prosbeta5",
        "shared_name" : "Q9NHX7",
        "Type" : "BJORKLUND",
        "SUID" : 1347,
        "name" : "Q9NHX7"
      }
    }, {
      "data" : {
        "id" : "1346",
        "selected" : false,
        "regular" : "Pabp2",
        "shared_name" : "E2QC83",
        "Type" : "BJORKLUND",
        "SUID" : 1346,
        "name" : "E2QC83"
      }
    }, {
      "data" : {
        "id" : "1345",
        "selected" : false,
        "regular" : "cact",
        "shared_name" : "M9PD95",
        "Type" : "BJORKLUND",
        "SUID" : 1345,
        "name" : "M9PD95"
      }
    }, {
      "data" : {
        "id" : "1344",
        "selected" : false,
        "regular" : "CkIIalpha",
        "shared_name" : "A4V2B8",
        "Type" : "BJORKLUND",
        "SUID" : 1344,
        "name" : "A4V2B8"
      }
    }, {
      "data" : {
        "id" : "1343",
        "selected" : false,
        "regular" : "CG5902",
        "shared_name" : "E1JIV0",
        "Type" : "BJORKLUND",
        "SUID" : 1343,
        "name" : "E1JIV0"
      }
    }, {
      "data" : {
        "id" : "1342",
        "selected" : false,
        "regular" : "CG5902",
        "shared_name" : "Q9VCF0",
        "Type" : "BJORKLUND",
        "SUID" : 1342,
        "name" : "Q9VCF0"
      }
    }, {
      "data" : {
        "id" : "1341",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q8T4L8",
        "Type" : "BJORKLUND",
        "SUID" : 1341,
        "name" : "Q8T4L8"
      }
    }, {
      "data" : {
        "id" : "1340",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "M9PCX2",
        "Type" : "BJORKLUND",
        "SUID" : 1340,
        "name" : "M9PCX2"
      }
    }, {
      "data" : {
        "id" : "1339",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "E1JHB7",
        "Type" : "BJORKLUND",
        "SUID" : 1339,
        "name" : "E1JHB7"
      }
    }, {
      "data" : {
        "id" : "1338",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q8T9F6",
        "Type" : "BJORKLUND",
        "SUID" : 1338,
        "name" : "Q8T9F6"
      }
    }, {
      "data" : {
        "id" : "1337",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "M9PCJ1",
        "Type" : "BJORKLUND",
        "SUID" : 1337,
        "name" : "M9PCJ1"
      }
    }, {
      "data" : {
        "id" : "1336",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "E1JHB8",
        "Type" : "BJORKLUND",
        "SUID" : 1336,
        "name" : "E1JHB8"
      }
    }, {
      "data" : {
        "id" : "1335",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "E1JHB6",
        "Type" : "BJORKLUND",
        "SUID" : 1335,
        "name" : "E1JHB6"
      }
    }, {
      "data" : {
        "id" : "1334",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "M9MRE1",
        "Type" : "BJORKLUND",
        "SUID" : 1334,
        "name" : "M9MRE1"
      }
    }, {
      "data" : {
        "id" : "1333",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q8T4L9",
        "Type" : "BJORKLUND",
        "SUID" : 1333,
        "name" : "Q8T4L9"
      }
    }, {
      "data" : {
        "id" : "1332",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q95P10",
        "Type" : "BJORKLUND",
        "SUID" : 1332,
        "name" : "Q95P10"
      }
    }, {
      "data" : {
        "id" : "1331",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q7KTI8",
        "Type" : "BJORKLUND",
        "SUID" : 1331,
        "name" : "Q7KTI8"
      }
    }, {
      "data" : {
        "id" : "1330",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q8T4M0",
        "Type" : "BJORKLUND",
        "SUID" : 1330,
        "name" : "Q8T4M0"
      }
    }, {
      "data" : {
        "id" : "1329",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "B6IDV6",
        "Type" : "BJORKLUND",
        "SUID" : 1329,
        "name" : "B6IDV6"
      }
    }, {
      "data" : {
        "id" : "1328",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q7KTI7",
        "Type" : "BJORKLUND",
        "SUID" : 1328,
        "name" : "Q7KTI7"
      }
    }, {
      "data" : {
        "id" : "1327",
        "selected" : false,
        "regular" : "Pvr",
        "shared_name" : "Q8IPG1",
        "Type" : "BJORKLUND",
        "SUID" : 1327,
        "name" : "Q8IPG1"
      }
    }, {
      "data" : {
        "id" : "1326",
        "selected" : false,
        "regular" : "snRNP-U1-70K",
        "shared_name" : "M9PC89",
        "Type" : "BJORKLUND",
        "SUID" : 1326,
        "name" : "M9PC89"
      }
    }, {
      "data" : {
        "id" : "1325",
        "selected" : false,
        "regular" : "MED25",
        "shared_name" : "Q9VDR1",
        "Type" : "BJORKLUND",
        "SUID" : 1325,
        "name" : "Q9VDR1"
      }
    }, {
      "data" : {
        "id" : "1324",
        "selected" : false,
        "regular" : "CycE",
        "shared_name" : "A4V0R4",
        "Type" : "BJORKLUND",
        "SUID" : 1324,
        "name" : "A4V0R4"
      }
    }, {
      "data" : {
        "id" : "1323",
        "selected" : false,
        "regular" : "CycE",
        "shared_name" : "M9NDQ2",
        "Type" : "BJORKLUND",
        "SUID" : 1323,
        "name" : "M9NDQ2"
      }
    }, {
      "data" : {
        "id" : "1322",
        "selected" : false,
        "regular" : "RpII15",
        "shared_name" : "P36958",
        "Type" : "BJORKLUND",
        "SUID" : 1322,
        "name" : "P36958"
      }
    }, {
      "data" : {
        "id" : "1321",
        "selected" : false,
        "regular" : "RpS19a",
        "shared_name" : "E2QD65",
        "Type" : "BJORKLUND",
        "SUID" : 1321,
        "name" : "E2QD65"
      }
    }, {
      "data" : {
        "id" : "1320",
        "selected" : false,
        "regular" : "RpS19a",
        "shared_name" : "P39018",
        "Type" : "BJORKLUND",
        "SUID" : 1320,
        "name" : "P39018"
      }
    }, {
      "data" : {
        "id" : "1319",
        "selected" : false,
        "regular" : "Atpalpha",
        "shared_name" : "E1JIR4",
        "Type" : "BJORKLUND",
        "SUID" : 1319,
        "name" : "E1JIR4"
      }
    }, {
      "data" : {
        "id" : "1318",
        "selected" : false,
        "regular" : "Cdk4",
        "shared_name" : "Q94877",
        "Type" : "BJORKLUND",
        "SUID" : 1318,
        "name" : "Q94877"
      }
    }, {
      "data" : {
        "id" : "1317",
        "selected" : false,
        "regular" : "eIF3-S9",
        "shared_name" : "E2QCG7",
        "Type" : "BJORKLUND",
        "SUID" : 1317,
        "name" : "E2QCG7"
      }
    }, {
      "data" : {
        "id" : "1316",
        "selected" : false,
        "regular" : "ci",
        "shared_name" : "Q6J8P4",
        "Type" : "BJORKLUND",
        "SUID" : 1316,
        "name" : "Q6J8P4"
      }
    }, {
      "data" : {
        "id" : "1315",
        "selected" : false,
        "regular" : "ci",
        "shared_name" : "H9XVL7",
        "Type" : "BJORKLUND",
        "SUID" : 1315,
        "name" : "H9XVL7"
      }
    }, {
      "data" : {
        "id" : "1314",
        "selected" : false,
        "regular" : "ci",
        "shared_name" : "H9XVL6",
        "Type" : "BJORKLUND",
        "SUID" : 1314,
        "name" : "H9XVL6"
      }
    }, {
      "data" : {
        "id" : "1313",
        "selected" : false,
        "regular" : "CG5953",
        "shared_name" : "E1JHJ2",
        "Type" : "BJORKLUND",
        "SUID" : 1313,
        "name" : "E1JHJ2"
      }
    }, {
      "data" : {
        "id" : "1312",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "Q7JQX9",
        "Type" : "BJORKLUND",
        "SUID" : 1312,
        "name" : "Q7JQX9"
      }
    }, {
      "data" : {
        "id" : "1311",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "Q8I0A1",
        "Type" : "BJORKLUND",
        "SUID" : 1311,
        "name" : "Q8I0A1"
      }
    }, {
      "data" : {
        "id" : "1310",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "Q9VDD2",
        "Type" : "BJORKLUND",
        "SUID" : 1310,
        "name" : "Q9VDD2"
      }
    }, {
      "data" : {
        "id" : "1309",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "Q8I0B2",
        "Type" : "BJORKLUND",
        "SUID" : 1309,
        "name" : "Q8I0B2"
      }
    }, {
      "data" : {
        "id" : "1308",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "Q8IGX0",
        "Type" : "BJORKLUND",
        "SUID" : 1308,
        "name" : "Q8IGX0"
      }
    }, {
      "data" : {
        "id" : "1307",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "Q7KNS9",
        "Type" : "BJORKLUND",
        "SUID" : 1307,
        "name" : "Q7KNS9"
      }
    }, {
      "data" : {
        "id" : "1306",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "O96613",
        "Type" : "BJORKLUND",
        "SUID" : 1306,
        "name" : "O96613"
      }
    }, {
      "data" : {
        "id" : "1305",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "Q8SXT8",
        "Type" : "BJORKLUND",
        "SUID" : 1305,
        "name" : "Q8SXT8"
      }
    }, {
      "data" : {
        "id" : "1304",
        "selected" : false,
        "regular" : "SNF4Agamma",
        "shared_name" : "Q8I0K6",
        "Type" : "BJORKLUND",
        "SUID" : 1304,
        "name" : "Q8I0K6"
      }
    }, {
      "data" : {
        "id" : "1303",
        "selected" : false,
        "regular" : "CG4495",
        "shared_name" : "A2VEI2",
        "Type" : "BJORKLUND",
        "SUID" : 1303,
        "name" : "A2VEI2"
      }
    }, {
      "data" : {
        "id" : "1302",
        "selected" : false,
        "regular" : "Mipp2",
        "shared_name" : "Q8MQR0",
        "Type" : "BJORKLUND",
        "SUID" : 1302,
        "name" : "Q8MQR0"
      }
    }, {
      "data" : {
        "id" : "1301",
        "selected" : false,
        "regular" : "Mipp2",
        "shared_name" : "O96420",
        "Type" : "BJORKLUND",
        "SUID" : 1301,
        "name" : "O96420"
      }
    }, {
      "data" : {
        "id" : "1300",
        "selected" : false,
        "regular" : "Mipp2",
        "shared_name" : "Q9W438",
        "Type" : "BJORKLUND",
        "SUID" : 1300,
        "name" : "Q9W438"
      }
    }, {
      "data" : {
        "id" : "1299",
        "selected" : false,
        "regular" : "S6k",
        "shared_name" : "Q8SWT5",
        "Type" : "BJORKLUND",
        "SUID" : 1299,
        "name" : "Q8SWT5"
      }
    }, {
      "data" : {
        "id" : "1298",
        "selected" : false,
        "regular" : "S6k",
        "shared_name" : "P91656",
        "Type" : "BJORKLUND",
        "SUID" : 1298,
        "name" : "P91656"
      }
    }, {
      "data" : {
        "id" : "1297",
        "selected" : false,
        "regular" : "CG1907",
        "shared_name" : "Q9VAJ9",
        "Type" : "BJORKLUND",
        "SUID" : 1297,
        "name" : "Q9VAJ9"
      }
    }, {
      "data" : {
        "id" : "1296",
        "selected" : false,
        "regular" : "Spt6",
        "shared_name" : "Q9W420",
        "Type" : "BJORKLUND",
        "SUID" : 1296,
        "name" : "Q9W420"
      }
    }, {
      "data" : {
        "id" : "1295",
        "selected" : false,
        "regular" : "CG11107",
        "shared_name" : "Q7K3M5",
        "Type" : "BJORKLUND",
        "SUID" : 1295,
        "name" : "Q7K3M5"
      }
    }, {
      "data" : {
        "id" : "1294",
        "selected" : false,
        "regular" : "sgl",
        "shared_name" : "Q95SJ7",
        "Type" : "BJORKLUND",
        "SUID" : 1294,
        "name" : "Q95SJ7"
      }
    }, {
      "data" : {
        "id" : "1293",
        "selected" : false,
        "regular" : "Hmt4-20",
        "shared_name" : "M9NE25",
        "Type" : "BJORKLUND",
        "SUID" : 1293,
        "name" : "M9NE25"
      }
    }, {
      "data" : {
        "id" : "1292",
        "selected" : false,
        "regular" : "CkIIbeta",
        "shared_name" : "A4V4C1",
        "Type" : "BJORKLUND",
        "SUID" : 1292,
        "name" : "A4V4C1"
      }
    }, {
      "data" : {
        "id" : "1291",
        "selected" : false,
        "regular" : "CkIIbeta",
        "shared_name" : "M9NGA3",
        "Type" : "BJORKLUND",
        "SUID" : 1291,
        "name" : "M9NGA3"
      }
    }, {
      "data" : {
        "id" : "1290",
        "selected" : false,
        "regular" : "CkIIbeta",
        "shared_name" : "M9PHA6",
        "Type" : "BJORKLUND",
        "SUID" : 1290,
        "name" : "M9PHA6"
      }
    }, {
      "data" : {
        "id" : "1289",
        "selected" : false,
        "regular" : "CkIIbeta",
        "shared_name" : "Q9NGY8",
        "Type" : "BJORKLUND",
        "SUID" : 1289,
        "name" : "Q9NGY8"
      }
    }, {
      "data" : {
        "id" : "1288",
        "selected" : false,
        "regular" : "CkIIbeta",
        "shared_name" : "Q9NGY9",
        "Type" : "BJORKLUND",
        "SUID" : 1288,
        "name" : "Q9NGY9"
      }
    }, {
      "data" : {
        "id" : "1287",
        "selected" : false,
        "regular" : "CkIIbeta",
        "shared_name" : "M9NDU6",
        "Type" : "BJORKLUND",
        "SUID" : 1287,
        "name" : "M9NDU6"
      }
    }, {
      "data" : {
        "id" : "1286",
        "selected" : false,
        "regular" : "CkIIbeta",
        "shared_name" : "Q9NGY7",
        "Type" : "BJORKLUND",
        "SUID" : 1286,
        "name" : "Q9NGY7"
      }
    }, {
      "data" : {
        "id" : "1285",
        "selected" : false,
        "regular" : "E2f",
        "shared_name" : "Q8T0P0",
        "Type" : "BJORKLUND",
        "SUID" : 1285,
        "name" : "Q8T0P0"
      }
    }, {
      "data" : {
        "id" : "1284",
        "selected" : false,
        "regular" : "CkIalpha",
        "shared_name" : "E1JJI5",
        "Type" : "BJORKLUND",
        "SUID" : 1284,
        "name" : "E1JJI5"
      }
    }, {
      "data" : {
        "id" : "1283",
        "selected" : false,
        "regular" : "RpL24",
        "shared_name" : "Q8SY98",
        "Type" : "BJORKLUND",
        "SUID" : 1283,
        "name" : "Q8SY98"
      }
    }, {
      "data" : {
        "id" : "1282",
        "selected" : false,
        "regular" : "r-l",
        "shared_name" : "Q01637",
        "Type" : "BJORKLUND",
        "SUID" : 1282,
        "name" : "Q01637"
      }
    }, {
      "data" : {
        "id" : "1281",
        "selected" : false,
        "regular" : "MAPk-Ak2",
        "shared_name" : "Q8T9D6",
        "Type" : "BJORKLUND",
        "SUID" : 1281,
        "name" : "Q8T9D6"
      }
    }, {
      "data" : {
        "id" : "1280",
        "selected" : false,
        "regular" : "MAPk-Ak2",
        "shared_name" : "A4V402",
        "Type" : "BJORKLUND",
        "SUID" : 1280,
        "name" : "A4V402"
      }
    }, {
      "data" : {
        "id" : "1279",
        "selected" : false,
        "regular" : "eIF4G",
        "shared_name" : "Q7YU50",
        "Type" : "BJORKLUND",
        "SUID" : 1279,
        "name" : "Q7YU50"
      }
    }, {
      "data" : {
        "id" : "1278",
        "selected" : false,
        "regular" : "eIF4G",
        "shared_name" : "A8DZ29",
        "Type" : "BJORKLUND",
        "SUID" : 1278,
        "name" : "A8DZ29"
      }
    }, {
      "data" : {
        "id" : "1277",
        "selected" : false,
        "regular" : "sax",
        "shared_name" : "Q7JQ39",
        "Type" : "BJORKLUND",
        "SUID" : 1277,
        "name" : "Q7JQ39"
      }
    }, {
      "data" : {
        "id" : "1276",
        "selected" : false,
        "regular" : "sax",
        "shared_name" : "Q95U21",
        "Type" : "BJORKLUND",
        "SUID" : 1276,
        "name" : "Q95U21"
      }
    }, {
      "data" : {
        "id" : "1275",
        "selected" : false,
        "regular" : "sax",
        "shared_name" : "Q7JPN8",
        "Type" : "BJORKLUND",
        "SUID" : 1275,
        "name" : "Q7JPN8"
      }
    }, {
      "data" : {
        "id" : "1274",
        "selected" : false,
        "regular" : "sax",
        "shared_name" : "Q7JPM7",
        "Type" : "BJORKLUND",
        "SUID" : 1274,
        "name" : "Q7JPM7"
      }
    }, {
      "data" : {
        "id" : "1273",
        "selected" : false,
        "regular" : "RpS15",
        "shared_name" : "A1ZAH8",
        "Type" : "BJORKLUND",
        "SUID" : 1273,
        "name" : "A1ZAH8"
      }
    }, {
      "data" : {
        "id" : "1272",
        "selected" : false,
        "regular" : "CG12050-RB",
        "shared_name" : "Q9VIG1",
        "Type" : "BJORKLUND",
        "SUID" : 1272,
        "name" : "Q9VIG1"
      }
    }, {
      "data" : {
        "id" : "1271",
        "selected" : false,
        "regular" : "CG12050",
        "shared_name" : "Q95RG7",
        "Type" : "BJORKLUND",
        "SUID" : 1271,
        "name" : "Q95RG7"
      }
    }, {
      "data" : {
        "id" : "1270",
        "selected" : false,
        "regular" : "Nak",
        "shared_name" : "Q7KT38",
        "Type" : "BJORKLUND",
        "SUID" : 1270,
        "name" : "Q7KT38"
      }
    }, {
      "data" : {
        "id" : "1269",
        "selected" : false,
        "regular" : "Nak",
        "shared_name" : "Q9U485",
        "Type" : "BJORKLUND",
        "SUID" : 1269,
        "name" : "Q9U485"
      }
    }, {
      "data" : {
        "id" : "1268",
        "selected" : false,
        "regular" : "Nak",
        "shared_name" : "Q8MSQ7",
        "Type" : "BJORKLUND",
        "SUID" : 1268,
        "name" : "Q8MSQ7"
      }
    }, {
      "data" : {
        "id" : "1267",
        "selected" : false,
        "regular" : "Nak",
        "shared_name" : "Q95TP2",
        "Type" : "BJORKLUND",
        "SUID" : 1267,
        "name" : "Q95TP2"
      }
    }, {
      "data" : {
        "id" : "1266",
        "selected" : false,
        "regular" : "CG5189",
        "shared_name" : "Q9V8I2",
        "Type" : "BJORKLUND",
        "SUID" : 1266,
        "name" : "Q9V8I2"
      }
    }, {
      "data" : {
        "id" : "1265",
        "selected" : false,
        "regular" : "Tbce",
        "shared_name" : "Q8MT85",
        "Type" : "BJORKLUND",
        "SUID" : 1265,
        "name" : "Q8MT85"
      }
    }, {
      "data" : {
        "id" : "1264",
        "selected" : false,
        "regular" : "Tbce",
        "shared_name" : "A1Z6J5",
        "Type" : "BJORKLUND",
        "SUID" : 1264,
        "name" : "A1Z6J5"
      }
    }, {
      "data" : {
        "id" : "1263",
        "selected" : false,
        "regular" : "Tbce",
        "shared_name" : "A1Z6J4",
        "Type" : "BJORKLUND",
        "SUID" : 1263,
        "name" : "A1Z6J4"
      }
    }, {
      "data" : {
        "id" : "1262",
        "selected" : false,
        "regular" : "fzy",
        "shared_name" : "Q6NR32",
        "Type" : "BJORKLUND",
        "SUID" : 1262,
        "name" : "Q6NR32"
      }
    }, {
      "data" : {
        "id" : "1261",
        "selected" : false,
        "regular" : "trx",
        "shared_name" : "P20659",
        "Type" : "BJORKLUND",
        "SUID" : 1261,
        "name" : "P20659"
      }
    }, {
      "data" : {
        "id" : "1260",
        "selected" : false,
        "regular" : "Patronin",
        "shared_name" : "Q8MSC7",
        "Type" : "BJORKLUND",
        "SUID" : 1260,
        "name" : "Q8MSC7"
      }
    }, {
      "data" : {
        "id" : "1259",
        "selected" : false,
        "regular" : "Patronin",
        "shared_name" : "E1JH92",
        "Type" : "BJORKLUND",
        "SUID" : 1259,
        "name" : "E1JH92"
      }
    }, {
      "data" : {
        "id" : "1258",
        "selected" : false,
        "regular" : "Patronin",
        "shared_name" : "B7YZJ1",
        "Type" : "BJORKLUND",
        "SUID" : 1258,
        "name" : "B7YZJ1"
      }
    }, {
      "data" : {
        "id" : "1257",
        "selected" : false,
        "regular" : "Patronin",
        "shared_name" : "B7YZJ2",
        "Type" : "BJORKLUND",
        "SUID" : 1257,
        "name" : "B7YZJ2"
      }
    }, {
      "data" : {
        "id" : "1256",
        "selected" : false,
        "regular" : "Patronin",
        "shared_name" : "E1JH91",
        "Type" : "BJORKLUND",
        "SUID" : 1256,
        "name" : "E1JH91"
      }
    }, {
      "data" : {
        "id" : "1255",
        "selected" : false,
        "regular" : "Patronin",
        "shared_name" : "Q8T0T0",
        "Type" : "BJORKLUND",
        "SUID" : 1255,
        "name" : "Q8T0T0"
      }
    }, {
      "data" : {
        "id" : "1254",
        "selected" : false,
        "regular" : "Patronin",
        "shared_name" : "E1JH90",
        "Type" : "BJORKLUND",
        "SUID" : 1254,
        "name" : "E1JH90"
      }
    }, {
      "data" : {
        "id" : "1253",
        "selected" : false,
        "regular" : "rab3-GAP",
        "shared_name" : "Q9VKB9",
        "Type" : "BJORKLUND",
        "SUID" : 1253,
        "name" : "Q9VKB9"
      }
    }, {
      "data" : {
        "id" : "1252",
        "selected" : false,
        "regular" : "CG4554",
        "shared_name" : "Q8T3N8",
        "Type" : "BJORKLUND",
        "SUID" : 1252,
        "name" : "Q8T3N8"
      }
    }, {
      "data" : {
        "id" : "1251",
        "selected" : false,
        "regular" : "CG18081",
        "shared_name" : "Q9VUU7",
        "Type" : "BJORKLUND",
        "SUID" : 1251,
        "name" : "Q9VUU7"
      }
    }, {
      "data" : {
        "id" : "1250",
        "selected" : false,
        "regular" : "Klp67A",
        "shared_name" : "P91945",
        "Type" : "BJORKLUND",
        "SUID" : 1250,
        "name" : "P91945"
      }
    }, {
      "data" : {
        "id" : "1249",
        "selected" : false,
        "regular" : "Klp67A",
        "shared_name" : "Q00084",
        "Type" : "BJORKLUND",
        "SUID" : 1249,
        "name" : "Q00084"
      }
    }, {
      "data" : {
        "id" : "1248",
        "selected" : false,
        "regular" : "Klp67A",
        "shared_name" : "Q9VSW5",
        "Type" : "BJORKLUND",
        "SUID" : 1248,
        "name" : "Q9VSW5"
      }
    }, {
      "data" : {
        "id" : "1247",
        "selected" : false,
        "regular" : "Klp67A",
        "shared_name" : "M9PF35",
        "Type" : "BJORKLUND",
        "SUID" : 1247,
        "name" : "M9PF35"
      }
    }, {
      "data" : {
        "id" : "1246",
        "selected" : false,
        "regular" : "alphaCOP",
        "shared_name" : "O77285",
        "Type" : "BJORKLUND",
        "SUID" : 1246,
        "name" : "O77285"
      }
    }, {
      "data" : {
        "id" : "1245",
        "selected" : false,
        "regular" : "RpL5",
        "shared_name" : "R9Q794",
        "Type" : "BJORKLUND",
        "SUID" : 1245,
        "name" : "R9Q794"
      }
    }, {
      "data" : {
        "id" : "1244",
        "selected" : false,
        "regular" : "RpL5",
        "shared_name" : "Q9NIU2",
        "Type" : "BJORKLUND",
        "SUID" : 1244,
        "name" : "Q9NIU2"
      }
    }, {
      "data" : {
        "id" : "1243",
        "selected" : false,
        "regular" : "CG13784",
        "shared_name" : "Q95SN2",
        "Type" : "BJORKLUND",
        "SUID" : 1243,
        "name" : "Q95SN2"
      }
    }, {
      "data" : {
        "id" : "1242",
        "selected" : false,
        "regular" : "CG13784",
        "shared_name" : "M9PCT0",
        "Type" : "BJORKLUND",
        "SUID" : 1242,
        "name" : "M9PCT0"
      }
    }, {
      "data" : {
        "id" : "1241",
        "selected" : false,
        "regular" : "CG13784",
        "shared_name" : "M9PEZ6",
        "Type" : "BJORKLUND",
        "SUID" : 1241,
        "name" : "M9PEZ6"
      }
    }, {
      "data" : {
        "id" : "1240",
        "selected" : false,
        "regular" : "CG13784",
        "shared_name" : "Q0E8S5",
        "Type" : "BJORKLUND",
        "SUID" : 1240,
        "name" : "Q0E8S5"
      }
    }, {
      "data" : {
        "id" : "1239",
        "selected" : false,
        "regular" : "CG13784",
        "shared_name" : "M9PCE7",
        "Type" : "BJORKLUND",
        "SUID" : 1239,
        "name" : "M9PCE7"
      }
    }, {
      "data" : {
        "id" : "1238",
        "selected" : false,
        "regular" : "CG13784",
        "shared_name" : "Q8T9A4",
        "Type" : "BJORKLUND",
        "SUID" : 1238,
        "name" : "Q8T9A4"
      }
    }, {
      "data" : {
        "id" : "1237",
        "selected" : false,
        "regular" : "CG7943",
        "shared_name" : "Q7K483",
        "Type" : "BJORKLUND",
        "SUID" : 1237,
        "name" : "Q7K483"
      }
    }, {
      "data" : {
        "id" : "1236",
        "selected" : false,
        "regular" : "CG7307",
        "shared_name" : "Q95ST9",
        "Type" : "BJORKLUND",
        "SUID" : 1236,
        "name" : "Q95ST9"
      }
    }, {
      "data" : {
        "id" : "1235",
        "selected" : false,
        "regular" : "CG3335",
        "shared_name" : "Q8MYR4",
        "Type" : "BJORKLUND",
        "SUID" : 1235,
        "name" : "Q8MYR4"
      }
    }, {
      "data" : {
        "id" : "1234",
        "selected" : false,
        "regular" : "Fbp1",
        "shared_name" : "Q04691",
        "Type" : "BJORKLUND",
        "SUID" : 1234,
        "name" : "Q04691"
      }
    }, {
      "data" : {
        "id" : "1233",
        "selected" : false,
        "regular" : "Fbp1",
        "shared_name" : "M9PFK6",
        "Type" : "BJORKLUND",
        "SUID" : 1233,
        "name" : "M9PFK6"
      }
    }, {
      "data" : {
        "id" : "1232",
        "selected" : false,
        "regular" : "cdc2c",
        "shared_name" : "E1JIR3",
        "Type" : "BJORKLUND",
        "SUID" : 1232,
        "name" : "E1JIR3"
      }
    }, {
      "data" : {
        "id" : "1231",
        "selected" : false,
        "regular" : "CG6218",
        "shared_name" : "Q9VF86",
        "Type" : "BJORKLUND",
        "SUID" : 1231,
        "name" : "Q9VF86"
      }
    }, {
      "data" : {
        "id" : "1230",
        "selected" : false,
        "regular" : "CG7372",
        "shared_name" : "Q9VUS0",
        "Type" : "BJORKLUND",
        "SUID" : 1230,
        "name" : "Q9VUS0"
      }
    }, {
      "data" : {
        "id" : "1229",
        "selected" : false,
        "regular" : "CG7372",
        "shared_name" : "Q95T25",
        "Type" : "BJORKLUND",
        "SUID" : 1229,
        "name" : "Q95T25"
      }
    }, {
      "data" : {
        "id" : "1228",
        "selected" : false,
        "regular" : "bel",
        "shared_name" : "Q9NBW6",
        "Type" : "BJORKLUND",
        "SUID" : 1228,
        "name" : "Q9NBW6"
      }
    }, {
      "data" : {
        "id" : "1227",
        "selected" : false,
        "regular" : "Not1",
        "shared_name" : "Q95TG6",
        "Type" : "BJORKLUND",
        "SUID" : 1227,
        "name" : "Q95TG6"
      }
    }, {
      "data" : {
        "id" : "1226",
        "selected" : false,
        "regular" : "Not1",
        "shared_name" : "Q8IH39",
        "Type" : "BJORKLUND",
        "SUID" : 1226,
        "name" : "Q8IH39"
      }
    }, {
      "data" : {
        "id" : "1225",
        "selected" : false,
        "regular" : "mst",
        "shared_name" : "O01939",
        "Type" : "BJORKLUND",
        "SUID" : 1225,
        "name" : "O01939"
      }
    }, {
      "data" : {
        "id" : "1224",
        "selected" : false,
        "regular" : "kay",
        "shared_name" : "A8MPH9",
        "Type" : "BJORKLUND",
        "SUID" : 1224,
        "name" : "A8MPH9"
      }
    }, {
      "data" : {
        "id" : "1223",
        "selected" : false,
        "regular" : "CG8891",
        "shared_name" : "Q9VMW7",
        "Type" : "BJORKLUND",
        "SUID" : 1223,
        "name" : "Q9VMW7"
      }
    }, {
      "data" : {
        "id" : "1222",
        "selected" : false,
        "regular" : "Max",
        "shared_name" : "P91664",
        "Type" : "BJORKLUND",
        "SUID" : 1222,
        "name" : "P91664"
      }
    }, {
      "data" : {
        "id" : "1221",
        "selected" : false,
        "regular" : "Max",
        "shared_name" : "M9NDC9",
        "Type" : "BJORKLUND",
        "SUID" : 1221,
        "name" : "M9NDC9"
      }
    }, {
      "data" : {
        "id" : "1220",
        "selected" : false,
        "regular" : "Myt1",
        "shared_name" : "Q9NI63",
        "Type" : "BJORKLUND",
        "SUID" : 1220,
        "name" : "Q9NI63"
      }
    }, {
      "data" : {
        "id" : "1219",
        "selected" : false,
        "regular" : "CG7739",
        "shared_name" : "Q9VUQ7",
        "Type" : "BJORKLUND",
        "SUID" : 1219,
        "name" : "Q9VUQ7"
      }
    }, {
      "data" : {
        "id" : "1218",
        "selected" : false,
        "regular" : "RpL23A",
        "shared_name" : "Q5BHZ4",
        "Type" : "BJORKLUND",
        "SUID" : 1218,
        "name" : "Q5BHZ4"
      }
    }, {
      "data" : {
        "id" : "1217",
        "selected" : false,
        "regular" : "RpL23A",
        "shared_name" : "Q8SX05",
        "Type" : "BJORKLUND",
        "SUID" : 1217,
        "name" : "Q8SX05"
      }
    }, {
      "data" : {
        "id" : "1216",
        "selected" : false,
        "regular" : "RpL23A",
        "shared_name" : "Q0ZHI2",
        "Type" : "BJORKLUND",
        "SUID" : 1216,
        "name" : "Q0ZHI2"
      }
    }, {
      "data" : {
        "id" : "1215",
        "selected" : false,
        "regular" : "RpL23A",
        "shared_name" : "O97118",
        "Type" : "BJORKLUND",
        "SUID" : 1215,
        "name" : "O97118"
      }
    }, {
      "data" : {
        "id" : "1214",
        "selected" : false,
        "regular" : "cno",
        "shared_name" : "Q8IPP4",
        "Type" : "BJORKLUND",
        "SUID" : 1214,
        "name" : "Q8IPP4"
      }
    }, {
      "data" : {
        "id" : "1213",
        "selected" : false,
        "regular" : "cno",
        "shared_name" : "Q24279",
        "Type" : "BJORKLUND",
        "SUID" : 1213,
        "name" : "Q24279"
      }
    }, {
      "data" : {
        "id" : "1212",
        "selected" : false,
        "regular" : "cno",
        "shared_name" : "Q95TT5",
        "Type" : "BJORKLUND",
        "SUID" : 1212,
        "name" : "Q95TT5"
      }
    }, {
      "data" : {
        "id" : "1211",
        "selected" : false,
        "regular" : "cno",
        "shared_name" : "Q9VN82",
        "Type" : "BJORKLUND",
        "SUID" : 1211,
        "name" : "Q9VN82"
      }
    }, {
      "data" : {
        "id" : "1210",
        "selected" : false,
        "regular" : "CG1315",
        "shared_name" : "O97069",
        "Type" : "BJORKLUND",
        "SUID" : 1210,
        "name" : "O97069"
      }
    }, {
      "data" : {
        "id" : "1209",
        "selected" : false,
        "regular" : "CycA",
        "shared_name" : "M9NFR3",
        "Type" : "BJORKLUND",
        "SUID" : 1209,
        "name" : "M9NFR3"
      }
    }, {
      "data" : {
        "id" : "1208",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "Q8IMA5",
        "Type" : "BJORKLUND",
        "SUID" : 1208,
        "name" : "Q8IMA5"
      }
    }, {
      "data" : {
        "id" : "1207",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "L0MLL1",
        "Type" : "BJORKLUND",
        "SUID" : 1207,
        "name" : "L0MLL1"
      }
    }, {
      "data" : {
        "id" : "1206",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "Q8IG91",
        "Type" : "BJORKLUND",
        "SUID" : 1206,
        "name" : "Q8IG91"
      }
    }, {
      "data" : {
        "id" : "1205",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "Q8T0G2",
        "Type" : "BJORKLUND",
        "SUID" : 1205,
        "name" : "Q8T0G2"
      }
    }, {
      "data" : {
        "id" : "1204",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "Q8IMA6",
        "Type" : "BJORKLUND",
        "SUID" : 1204,
        "name" : "Q8IMA6"
      }
    }, {
      "data" : {
        "id" : "1203",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "Q7KQN3",
        "Type" : "BJORKLUND",
        "SUID" : 1203,
        "name" : "Q7KQN3"
      }
    }, {
      "data" : {
        "id" : "1202",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "A8DZ26",
        "Type" : "BJORKLUND",
        "SUID" : 1202,
        "name" : "A8DZ26"
      }
    }, {
      "data" : {
        "id" : "1201",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "Q8IMA3",
        "Type" : "BJORKLUND",
        "SUID" : 1201,
        "name" : "Q8IMA3"
      }
    }, {
      "data" : {
        "id" : "1200",
        "selected" : false,
        "regular" : "CG32000",
        "shared_name" : "Q8IMA7",
        "Type" : "BJORKLUND",
        "SUID" : 1200,
        "name" : "Q8IMA7"
      }
    }, {
      "data" : {
        "id" : "1199",
        "selected" : false,
        "regular" : "spir",
        "shared_name" : "M9NCY7",
        "Type" : "BJORKLUND",
        "SUID" : 1199,
        "name" : "M9NCY7"
      }
    }, {
      "data" : {
        "id" : "1198",
        "selected" : false,
        "regular" : "spir",
        "shared_name" : "M9NDT9",
        "Type" : "BJORKLUND",
        "SUID" : 1198,
        "name" : "M9NDT9"
      }
    }, {
      "data" : {
        "id" : "1197",
        "selected" : false,
        "regular" : "spir",
        "shared_name" : "M9NFB6",
        "Type" : "BJORKLUND",
        "SUID" : 1197,
        "name" : "M9NFB6"
      }
    }, {
      "data" : {
        "id" : "1196",
        "selected" : false,
        "regular" : "spir",
        "shared_name" : "E1JHM3",
        "Type" : "BJORKLUND",
        "SUID" : 1196,
        "name" : "E1JHM3"
      }
    }, {
      "data" : {
        "id" : "1195",
        "selected" : false,
        "regular" : "RpS15Aa",
        "shared_name" : "E1JJM9",
        "Type" : "BJORKLUND",
        "SUID" : 1195,
        "name" : "E1JJM9"
      }
    }, {
      "data" : {
        "id" : "1194",
        "selected" : false,
        "regular" : "Cdk9",
        "shared_name" : "O17432",
        "Type" : "BJORKLUND",
        "SUID" : 1194,
        "name" : "O17432"
      }
    }, {
      "data" : {
        "id" : "1193",
        "selected" : false,
        "regular" : "Prosbeta2",
        "shared_name" : "O17312",
        "Type" : "BJORKLUND",
        "SUID" : 1193,
        "name" : "O17312"
      }
    }, {
      "data" : {
        "id" : "1192",
        "selected" : false,
        "regular" : "Prosbeta2",
        "shared_name" : "O17311",
        "Type" : "BJORKLUND",
        "SUID" : 1192,
        "name" : "O17311"
      }
    }, {
      "data" : {
        "id" : "1191",
        "selected" : false,
        "regular" : "RpL35",
        "shared_name" : "Q8MT59",
        "Type" : "BJORKLUND",
        "SUID" : 1191,
        "name" : "Q8MT59"
      }
    }, {
      "data" : {
        "id" : "1190",
        "selected" : false,
        "regular" : "CG14327",
        "shared_name" : "Q9VEH9",
        "Type" : "BJORKLUND",
        "SUID" : 1190,
        "name" : "Q9VEH9"
      }
    }, {
      "data" : {
        "id" : "1189",
        "selected" : false,
        "regular" : "RpS6",
        "shared_name" : "Q95TP9",
        "Type" : "BJORKLUND",
        "SUID" : 1189,
        "name" : "Q95TP9"
      }
    }, {
      "data" : {
        "id" : "1188",
        "selected" : false,
        "regular" : "betaTub85D",
        "shared_name" : "P61857",
        "Type" : "BJORKLUND",
        "SUID" : 1188,
        "name" : "P61857"
      }
    }, {
      "data" : {
        "id" : "1187",
        "selected" : false,
        "regular" : "RhoGAP71E",
        "shared_name" : "M9MRW2",
        "Type" : "BJORKLUND",
        "SUID" : 1187,
        "name" : "M9MRW2"
      }
    }, {
      "data" : {
        "id" : "1186",
        "selected" : false,
        "regular" : "RhoGAP71E",
        "shared_name" : "M9PFL1",
        "Type" : "BJORKLUND",
        "SUID" : 1186,
        "name" : "M9PFL1"
      }
    }, {
      "data" : {
        "id" : "1185",
        "selected" : false,
        "regular" : "RhoGAP71E",
        "shared_name" : "B7Z058",
        "Type" : "BJORKLUND",
        "SUID" : 1185,
        "name" : "B7Z058"
      }
    }, {
      "data" : {
        "id" : "1184",
        "selected" : false,
        "regular" : "RhoGAP71E",
        "shared_name" : "Q8SZI4",
        "Type" : "BJORKLUND",
        "SUID" : 1184,
        "name" : "Q8SZI4"
      }
    }, {
      "data" : {
        "id" : "1183",
        "selected" : false,
        "regular" : "RhoGAP71E",
        "shared_name" : "Q9VUR6",
        "Type" : "BJORKLUND",
        "SUID" : 1183,
        "name" : "Q9VUR6"
      }
    }, {
      "data" : {
        "id" : "1182",
        "selected" : false,
        "regular" : "RhoGAP71E",
        "shared_name" : "Q9VUR5",
        "Type" : "BJORKLUND",
        "SUID" : 1182,
        "name" : "Q9VUR5"
      }
    }, {
      "data" : {
        "id" : "1181",
        "selected" : false,
        "regular" : "RhoGAP71E",
        "shared_name" : "M9PFR0",
        "Type" : "BJORKLUND",
        "SUID" : 1181,
        "name" : "M9PFR0"
      }
    }, {
      "data" : {
        "id" : "1180",
        "selected" : false,
        "regular" : "RhoGAP71E",
        "shared_name" : "Q8IQM3",
        "Type" : "BJORKLUND",
        "SUID" : 1180,
        "name" : "Q8IQM3"
      }
    }, {
      "data" : {
        "id" : "1179",
        "selected" : false,
        "regular" : "ITP",
        "shared_name" : "Q0E8W5",
        "Type" : "BJORKLUND",
        "SUID" : 1179,
        "name" : "Q0E8W5"
      }
    }, {
      "data" : {
        "id" : "1178",
        "selected" : false,
        "regular" : "ITP",
        "shared_name" : "Q9W151",
        "Type" : "BJORKLUND",
        "SUID" : 1178,
        "name" : "Q9W151"
      }
    }, {
      "data" : {
        "id" : "1177",
        "selected" : false,
        "regular" : "ITP",
        "shared_name" : "E1JGW3",
        "Type" : "BJORKLUND",
        "SUID" : 1177,
        "name" : "E1JGW3"
      }
    }, {
      "data" : {
        "id" : "1176",
        "selected" : false,
        "regular" : "pav",
        "shared_name" : "Q8SXT9",
        "Type" : "BJORKLUND",
        "SUID" : 1176,
        "name" : "Q8SXT9"
      }
    }, {
      "data" : {
        "id" : "1175",
        "selected" : false,
        "regular" : "pav",
        "shared_name" : "O16048",
        "Type" : "BJORKLUND",
        "SUID" : 1175,
        "name" : "O16048"
      }
    }, {
      "data" : {
        "id" : "1174",
        "selected" : false,
        "regular" : "pav",
        "shared_name" : "Q9VZF5",
        "Type" : "BJORKLUND",
        "SUID" : 1174,
        "name" : "Q9VZF5"
      }
    }, {
      "data" : {
        "id" : "1173",
        "selected" : false,
        "regular" : "pav",
        "shared_name" : "O62528",
        "Type" : "BJORKLUND",
        "SUID" : 1173,
        "name" : "O62528"
      }
    }, {
      "data" : {
        "id" : "1172",
        "selected" : false,
        "regular" : "CSN4",
        "shared_name" : "E1JH01",
        "Type" : "BJORKLUND",
        "SUID" : 1172,
        "name" : "E1JH01"
      }
    }, {
      "data" : {
        "id" : "1171",
        "selected" : false,
        "regular" : "l(1)G0007",
        "shared_name" : "Q9VY50",
        "Type" : "BJORKLUND",
        "SUID" : 1171,
        "name" : "Q9VY50"
      }
    }, {
      "data" : {
        "id" : "1170",
        "selected" : false,
        "regular" : "RpS2",
        "shared_name" : "M9PB84",
        "Type" : "BJORKLUND",
        "SUID" : 1170,
        "name" : "M9PB84"
      }
    }, {
      "data" : {
        "id" : "1169",
        "selected" : false,
        "regular" : "Pdk1",
        "shared_name" : "A4V164",
        "Type" : "BJORKLUND",
        "SUID" : 1169,
        "name" : "A4V164"
      }
    }, {
      "data" : {
        "id" : "1168",
        "selected" : false,
        "regular" : "Pdk1",
        "shared_name" : "H5V8B9",
        "Type" : "BJORKLUND",
        "SUID" : 1168,
        "name" : "H5V8B9"
      }
    }, {
      "data" : {
        "id" : "1167",
        "selected" : false,
        "regular" : "Pdk1",
        "shared_name" : "A4V166",
        "Type" : "BJORKLUND",
        "SUID" : 1167,
        "name" : "A4V166"
      }
    }, {
      "data" : {
        "id" : "1166",
        "selected" : false,
        "regular" : "CG45186",
        "shared_name" : "Q8IRF0",
        "Type" : "BJORKLUND",
        "SUID" : 1166,
        "name" : "Q8IRF0"
      }
    }, {
      "data" : {
        "id" : "1165",
        "selected" : false,
        "regular" : "CG45186",
        "shared_name" : "Q960Y7",
        "Type" : "BJORKLUND",
        "SUID" : 1165,
        "name" : "Q960Y7"
      }
    }, {
      "data" : {
        "id" : "1164",
        "selected" : false,
        "regular" : "CG13800",
        "shared_name" : "Q7KV98",
        "Type" : "BJORKLUND",
        "SUID" : 1164,
        "name" : "Q7KV98"
      }
    }, {
      "data" : {
        "id" : "1163",
        "selected" : false,
        "regular" : "CG45186",
        "shared_name" : "Q9W013",
        "Type" : "BJORKLUND",
        "SUID" : 1163,
        "name" : "Q9W013"
      }
    }, {
      "data" : {
        "id" : "1162",
        "selected" : false,
        "regular" : "CG6613",
        "shared_name" : "Q9W293",
        "Type" : "BJORKLUND",
        "SUID" : 1162,
        "name" : "Q9W293"
      }
    }, {
      "data" : {
        "id" : "1161",
        "selected" : false,
        "regular" : "rudhira",
        "shared_name" : "Q8SY41",
        "Type" : "BJORKLUND",
        "SUID" : 1161,
        "name" : "Q8SY41"
      }
    }, {
      "data" : {
        "id" : "1160",
        "selected" : false,
        "regular" : "eIF4AIII",
        "shared_name" : "Q8SXH3",
        "Type" : "BJORKLUND",
        "SUID" : 1160,
        "name" : "Q8SXH3"
      }
    }, {
      "data" : {
        "id" : "1159",
        "selected" : false,
        "regular" : "raptor",
        "shared_name" : "Q9W437",
        "Type" : "BJORKLUND",
        "SUID" : 1159,
        "name" : "Q9W437"
      }
    }, {
      "data" : {
        "id" : "1158",
        "selected" : false,
        "regular" : "CG3362",
        "shared_name" : "Q9W197",
        "Type" : "BJORKLUND",
        "SUID" : 1158,
        "name" : "Q9W197"
      }
    }, {
      "data" : {
        "id" : "1157",
        "selected" : false,
        "regular" : "yata",
        "shared_name" : "Q9VAH7",
        "Type" : "BJORKLUND",
        "SUID" : 1157,
        "name" : "Q9VAH7"
      }
    }, {
      "data" : {
        "id" : "1156",
        "selected" : false,
        "regular" : "Prosbeta1",
        "shared_name" : "Q95SA6",
        "Type" : "BJORKLUND",
        "SUID" : 1156,
        "name" : "Q95SA6"
      }
    }, {
      "data" : {
        "id" : "1155",
        "selected" : false,
        "regular" : "Prosbeta1",
        "shared_name" : "Q8SYQ2",
        "Type" : "BJORKLUND",
        "SUID" : 1155,
        "name" : "Q8SYQ2"
      }
    }, {
      "data" : {
        "id" : "1154",
        "selected" : false,
        "regular" : "Spx",
        "shared_name" : "Q24534",
        "Type" : "BJORKLUND",
        "SUID" : 1154,
        "name" : "Q24534"
      }
    }, {
      "data" : {
        "id" : "1153",
        "selected" : false,
        "regular" : "puc",
        "shared_name" : "O46122",
        "Type" : "BJORKLUND",
        "SUID" : 1153,
        "name" : "O46122"
      }
    }, {
      "data" : {
        "id" : "1152",
        "selected" : false,
        "regular" : "SmG",
        "shared_name" : "Q9VXE0",
        "Type" : "BJORKLUND",
        "SUID" : 1152,
        "name" : "Q9VXE0"
      }
    }, {
      "data" : {
        "id" : "1151",
        "selected" : false,
        "regular" : "Skp2",
        "shared_name" : "Q9VN08",
        "Type" : "BJORKLUND",
        "SUID" : 1151,
        "name" : "Q9VN08"
      }
    }, {
      "data" : {
        "id" : "1150",
        "selected" : false,
        "regular" : "Skp2",
        "shared_name" : "Q7YZ96",
        "Type" : "BJORKLUND",
        "SUID" : 1150,
        "name" : "Q7YZ96"
      }
    }, {
      "data" : {
        "id" : "1149",
        "selected" : false,
        "regular" : "Skp2",
        "shared_name" : "Q95S27",
        "Type" : "BJORKLUND",
        "SUID" : 1149,
        "name" : "Q95S27"
      }
    }, {
      "data" : {
        "id" : "1148",
        "selected" : false,
        "regular" : "vap",
        "shared_name" : "Q8IR23",
        "Type" : "BJORKLUND",
        "SUID" : 1148,
        "name" : "Q8IR23"
      }
    }, {
      "data" : {
        "id" : "1147",
        "selected" : false,
        "regular" : "vap",
        "shared_name" : "Q8T9B1",
        "Type" : "BJORKLUND",
        "SUID" : 1147,
        "name" : "Q8T9B1"
      }
    }, {
      "data" : {
        "id" : "1146",
        "selected" : false,
        "regular" : "RpL10",
        "shared_name" : "M9PIM0",
        "Type" : "BJORKLUND",
        "SUID" : 1146,
        "name" : "M9PIM0"
      }
    }, {
      "data" : {
        "id" : "1145",
        "selected" : false,
        "regular" : "CG17209",
        "shared_name" : "A8JUY3",
        "Type" : "BJORKLUND",
        "SUID" : 1145,
        "name" : "A8JUY3"
      }
    }, {
      "data" : {
        "id" : "1144",
        "selected" : false,
        "regular" : "Taf5",
        "shared_name" : "P49846",
        "Type" : "BJORKLUND",
        "SUID" : 1144,
        "name" : "P49846"
      }
    }, {
      "data" : {
        "id" : "1143",
        "selected" : false,
        "regular" : "RpS30",
        "shared_name" : "Q7JYY0",
        "Type" : "BJORKLUND",
        "SUID" : 1143,
        "name" : "Q7JYY0"
      }
    }, {
      "data" : {
        "id" : "1142",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q24577",
        "Type" : "BJORKLUND",
        "SUID" : 1142,
        "name" : "Q24577"
      }
    }, {
      "data" : {
        "id" : "1141",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q7JPZ3",
        "Type" : "BJORKLUND",
        "SUID" : 1141,
        "name" : "Q7JPZ3"
      }
    }, {
      "data" : {
        "id" : "1140",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q99351",
        "Type" : "BJORKLUND",
        "SUID" : 1140,
        "name" : "Q99351"
      }
    }, {
      "data" : {
        "id" : "1139",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "A4V1F9",
        "Type" : "BJORKLUND",
        "SUID" : 1139,
        "name" : "A4V1F9"
      }
    }, {
      "data" : {
        "id" : "1138",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q99348",
        "Type" : "BJORKLUND",
        "SUID" : 1138,
        "name" : "Q99348"
      }
    }, {
      "data" : {
        "id" : "1137",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q99347",
        "Type" : "BJORKLUND",
        "SUID" : 1137,
        "name" : "Q99347"
      }
    }, {
      "data" : {
        "id" : "1136",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q99349",
        "Type" : "BJORKLUND",
        "SUID" : 1136,
        "name" : "Q99349"
      }
    }, {
      "data" : {
        "id" : "1135",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q24576",
        "Type" : "BJORKLUND",
        "SUID" : 1135,
        "name" : "Q24576"
      }
    }, {
      "data" : {
        "id" : "1134",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q27927",
        "Type" : "BJORKLUND",
        "SUID" : 1134,
        "name" : "Q27927"
      }
    }, {
      "data" : {
        "id" : "1133",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q99350",
        "Type" : "BJORKLUND",
        "SUID" : 1133,
        "name" : "Q99350"
      }
    }, {
      "data" : {
        "id" : "1132",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q8MSM5",
        "Type" : "BJORKLUND",
        "SUID" : 1132,
        "name" : "Q8MSM5"
      }
    }, {
      "data" : {
        "id" : "1131",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "P0CG69",
        "Type" : "BJORKLUND",
        "SUID" : 1131,
        "name" : "P0CG69"
      }
    }, {
      "data" : {
        "id" : "1130",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q24575",
        "Type" : "BJORKLUND",
        "SUID" : 1130,
        "name" : "Q24575"
      }
    }, {
      "data" : {
        "id" : "1129",
        "selected" : false,
        "regular" : "Ubi-p63E",
        "shared_name" : "Q7JPZ2",
        "Type" : "BJORKLUND",
        "SUID" : 1129,
        "name" : "Q7JPZ2"
      }
    }, {
      "data" : {
        "id" : "1128",
        "selected" : false,
        "regular" : "FER",
        "shared_name" : "Q8WRX4",
        "Type" : "BJORKLUND",
        "SUID" : 1128,
        "name" : "Q8WRX4"
      }
    }, {
      "data" : {
        "id" : "1127",
        "selected" : false,
        "regular" : "v",
        "shared_name" : "Q6SIW2",
        "Type" : "BJORKLUND",
        "SUID" : 1127,
        "name" : "Q6SIW2"
      }
    }, {
      "data" : {
        "id" : "1126",
        "selected" : false,
        "regular" : "v",
        "shared_name" : "Q6SIQ6",
        "Type" : "BJORKLUND",
        "SUID" : 1126,
        "name" : "Q6SIQ6"
      }
    }, {
      "data" : {
        "id" : "1125",
        "selected" : false,
        "regular" : "v",
        "shared_name" : "Q6SIK7",
        "Type" : "BJORKLUND",
        "SUID" : 1125,
        "name" : "Q6SIK7"
      }
    }, {
      "data" : {
        "id" : "1124",
        "selected" : false,
        "regular" : "v",
        "shared_name" : "Q6SIQ4",
        "Type" : "BJORKLUND",
        "SUID" : 1124,
        "name" : "Q6SIQ4"
      }
    }, {
      "data" : {
        "id" : "1123",
        "selected" : false,
        "regular" : "v",
        "shared_name" : "P20351",
        "Type" : "BJORKLUND",
        "SUID" : 1123,
        "name" : "P20351"
      }
    }, {
      "data" : {
        "id" : "1122",
        "selected" : false,
        "regular" : "v",
        "shared_name" : "Q6SIQ3",
        "Type" : "BJORKLUND",
        "SUID" : 1122,
        "name" : "Q6SIQ3"
      }
    }, {
      "data" : {
        "id" : "1121",
        "selected" : false,
        "regular" : "v",
        "shared_name" : "Q6SIW5",
        "Type" : "BJORKLUND",
        "SUID" : 1121,
        "name" : "Q6SIW5"
      }
    }, {
      "data" : {
        "id" : "1120",
        "selected" : false,
        "regular" : "CG15067",
        "shared_name" : "Q8SYA7",
        "Type" : "BJORKLUND",
        "SUID" : 1120,
        "name" : "Q8SYA7"
      }
    }, {
      "data" : {
        "id" : "1119",
        "selected" : false,
        "regular" : "Sar1",
        "shared_name" : "Q95SY7",
        "Type" : "BJORKLUND",
        "SUID" : 1119,
        "name" : "Q95SY7"
      }
    }, {
      "data" : {
        "id" : "1118",
        "selected" : false,
        "regular" : "Sar1",
        "shared_name" : "Q9NFN8",
        "Type" : "BJORKLUND",
        "SUID" : 1118,
        "name" : "Q9NFN8"
      }
    }, {
      "data" : {
        "id" : "1117",
        "selected" : false,
        "regular" : "gem",
        "shared_name" : "E2QCN6",
        "Type" : "BJORKLUND",
        "SUID" : 1117,
        "name" : "E2QCN6"
      }
    }, {
      "data" : {
        "id" : "1116",
        "selected" : false,
        "regular" : "gem",
        "shared_name" : "A1Z851",
        "Type" : "BJORKLUND",
        "SUID" : 1116,
        "name" : "A1Z851"
      }
    }, {
      "data" : {
        "id" : "1115",
        "selected" : false,
        "regular" : "gem",
        "shared_name" : "Q95RY5",
        "Type" : "BJORKLUND",
        "SUID" : 1115,
        "name" : "Q95RY5"
      }
    }, {
      "data" : {
        "id" : "1114",
        "selected" : false,
        "regular" : "Lar",
        "shared_name" : "P16621",
        "Type" : "BJORKLUND",
        "SUID" : 1114,
        "name" : "P16621"
      }
    }, {
      "data" : {
        "id" : "1113",
        "selected" : false,
        "regular" : "Lar",
        "shared_name" : "M9PD76",
        "Type" : "BJORKLUND",
        "SUID" : 1113,
        "name" : "M9PD76"
      }
    }, {
      "data" : {
        "id" : "1112",
        "selected" : false,
        "regular" : "Lar",
        "shared_name" : "M9PDR3",
        "Type" : "BJORKLUND",
        "SUID" : 1112,
        "name" : "M9PDR3"
      }
    }, {
      "data" : {
        "id" : "1111",
        "selected" : false,
        "regular" : "Lar",
        "shared_name" : "M9NCY3",
        "Type" : "BJORKLUND",
        "SUID" : 1111,
        "name" : "M9NCY3"
      }
    }, {
      "data" : {
        "id" : "1110",
        "selected" : false,
        "regular" : "Lar",
        "shared_name" : "M9PDF7",
        "Type" : "BJORKLUND",
        "SUID" : 1110,
        "name" : "M9PDF7"
      }
    }, {
      "data" : {
        "id" : "1109",
        "selected" : false,
        "regular" : "Lar",
        "shared_name" : "M9PG93",
        "Type" : "BJORKLUND",
        "SUID" : 1109,
        "name" : "M9PG93"
      }
    }, {
      "data" : {
        "id" : "1108",
        "selected" : false,
        "regular" : "Lar",
        "shared_name" : "A8DZ18",
        "Type" : "BJORKLUND",
        "SUID" : 1108,
        "name" : "A8DZ18"
      }
    }, {
      "data" : {
        "id" : "1107",
        "selected" : false,
        "regular" : "Mms19",
        "shared_name" : "Q968K4",
        "Type" : "BJORKLUND",
        "SUID" : 1107,
        "name" : "Q968K4"
      }
    }, {
      "data" : {
        "id" : "1106",
        "selected" : false,
        "regular" : "Mms19",
        "shared_name" : "Q95U54",
        "Type" : "BJORKLUND",
        "SUID" : 1106,
        "name" : "Q95U54"
      }
    }, {
      "data" : {
        "id" : "1105",
        "selected" : false,
        "regular" : "Rho1",
        "shared_name" : "A4UZI6",
        "Type" : "BJORKLUND",
        "SUID" : 1105,
        "name" : "A4UZI6"
      }
    }, {
      "data" : {
        "id" : "1104",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "Q8T6S9",
        "Type" : "BJORKLUND",
        "SUID" : 1104,
        "name" : "Q8T6S9"
      }
    }, {
      "data" : {
        "id" : "1103",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "L0MN91",
        "Type" : "BJORKLUND",
        "SUID" : 1103,
        "name" : "L0MN91"
      }
    }, {
      "data" : {
        "id" : "1102",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "Q24463",
        "Type" : "BJORKLUND",
        "SUID" : 1102,
        "name" : "Q24463"
      }
    }, {
      "data" : {
        "id" : "1101",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "L0MPZ1",
        "Type" : "BJORKLUND",
        "SUID" : 1101,
        "name" : "L0MPZ1"
      }
    }, {
      "data" : {
        "id" : "1100",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "Q7KQP6",
        "Type" : "BJORKLUND",
        "SUID" : 1100,
        "name" : "Q7KQP6"
      }
    }, {
      "data" : {
        "id" : "1099",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "Q8MZ51",
        "Type" : "BJORKLUND",
        "SUID" : 1099,
        "name" : "Q8MZ51"
      }
    }, {
      "data" : {
        "id" : "1098",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "D1YSG0",
        "Type" : "BJORKLUND",
        "SUID" : 1098,
        "name" : "D1YSG0"
      }
    }, {
      "data" : {
        "id" : "1097",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "Q8ST85",
        "Type" : "BJORKLUND",
        "SUID" : 1097,
        "name" : "Q8ST85"
      }
    }, {
      "data" : {
        "id" : "1096",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "O76281",
        "Type" : "BJORKLUND",
        "SUID" : 1096,
        "name" : "O76281"
      }
    }, {
      "data" : {
        "id" : "1095",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "O76280",
        "Type" : "BJORKLUND",
        "SUID" : 1095,
        "name" : "O76280"
      }
    }, {
      "data" : {
        "id" : "1094",
        "selected" : false,
        "regular" : "bt",
        "shared_name" : "Q961U1",
        "Type" : "BJORKLUND",
        "SUID" : 1094,
        "name" : "Q961U1"
      }
    }, {
      "data" : {
        "id" : "1093",
        "selected" : false,
        "regular" : "Nckx30C",
        "shared_name" : "M9MRG0",
        "Type" : "BJORKLUND",
        "SUID" : 1093,
        "name" : "M9MRG0"
      }
    }, {
      "data" : {
        "id" : "1092",
        "selected" : false,
        "regular" : "Nckx30C",
        "shared_name" : "M9PCP1",
        "Type" : "BJORKLUND",
        "SUID" : 1092,
        "name" : "M9PCP1"
      }
    }, {
      "data" : {
        "id" : "1091",
        "selected" : false,
        "regular" : "Nckx30C",
        "shared_name" : "Q9U6A0",
        "Type" : "BJORKLUND",
        "SUID" : 1091,
        "name" : "Q9U6A0"
      }
    }, {
      "data" : {
        "id" : "1090",
        "selected" : false,
        "regular" : "RpL30",
        "shared_name" : "Q8MT23",
        "Type" : "BJORKLUND",
        "SUID" : 1090,
        "name" : "Q8MT23"
      }
    }, {
      "data" : {
        "id" : "1089",
        "selected" : false,
        "regular" : "Ef1alpha48D",
        "shared_name" : "Q8T3U3",
        "Type" : "BJORKLUND",
        "SUID" : 1089,
        "name" : "Q8T3U3"
      }
    }, {
      "data" : {
        "id" : "1088",
        "selected" : false,
        "regular" : "Bsg",
        "shared_name" : "Q7KTJ7",
        "Type" : "BJORKLUND",
        "SUID" : 1088,
        "name" : "Q7KTJ7"
      }
    }, {
      "data" : {
        "id" : "1087",
        "selected" : false,
        "regular" : "Bsg",
        "shared_name" : "Q961I4",
        "Type" : "BJORKLUND",
        "SUID" : 1087,
        "name" : "Q961I4"
      }
    }, {
      "data" : {
        "id" : "1086",
        "selected" : false,
        "regular" : "BubR1",
        "shared_name" : "O76755",
        "Type" : "BJORKLUND",
        "SUID" : 1086,
        "name" : "O76755"
      }
    }, {
      "data" : {
        "id" : "1085",
        "selected" : false,
        "regular" : "BubR1",
        "shared_name" : "Q7KN56",
        "Type" : "BJORKLUND",
        "SUID" : 1085,
        "name" : "Q7KN56"
      }
    }, {
      "data" : {
        "id" : "1084",
        "selected" : false,
        "regular" : "eIF-4a",
        "shared_name" : "C9QP42",
        "Type" : "BJORKLUND",
        "SUID" : 1084,
        "name" : "C9QP42"
      }
    }, {
      "data" : {
        "id" : "1083",
        "selected" : false,
        "regular" : "stj",
        "shared_name" : "Q95R75",
        "Type" : "BJORKLUND",
        "SUID" : 1083,
        "name" : "Q95R75"
      }
    }, {
      "data" : {
        "id" : "1082",
        "selected" : false,
        "regular" : "stj",
        "shared_name" : "Q7K0H4",
        "Type" : "BJORKLUND",
        "SUID" : 1082,
        "name" : "Q7K0H4"
      }
    }, {
      "data" : {
        "id" : "1081",
        "selected" : false,
        "regular" : "Pex10",
        "shared_name" : "Q9W0D7",
        "Type" : "BJORKLUND",
        "SUID" : 1081,
        "name" : "Q9W0D7"
      }
    }, {
      "data" : {
        "id" : "1080",
        "selected" : false,
        "regular" : "Cul4",
        "shared_name" : "Q961E0",
        "Type" : "BJORKLUND",
        "SUID" : 1080,
        "name" : "Q961E0"
      }
    }, {
      "data" : {
        "id" : "1079",
        "selected" : false,
        "regular" : "Cul4",
        "shared_name" : "Q5BI50",
        "Type" : "BJORKLUND",
        "SUID" : 1079,
        "name" : "Q5BI50"
      }
    }, {
      "data" : {
        "id" : "1078",
        "selected" : false,
        "regular" : "Not11",
        "shared_name" : "Q8MLP8",
        "Type" : "BJORKLUND",
        "SUID" : 1078,
        "name" : "Q8MLP8"
      }
    }, {
      "data" : {
        "id" : "1077",
        "selected" : false,
        "regular" : "Rpn10",
        "shared_name" : "M9PIG8",
        "Type" : "BJORKLUND",
        "SUID" : 1077,
        "name" : "M9PIG8"
      }
    }, {
      "data" : {
        "id" : "1076",
        "selected" : false,
        "regular" : "loco",
        "shared_name" : "Q8IN00",
        "Type" : "BJORKLUND",
        "SUID" : 1076,
        "name" : "Q8IN00"
      }
    }, {
      "data" : {
        "id" : "1075",
        "selected" : false,
        "regular" : "loco",
        "shared_name" : "Q95SQ2",
        "Type" : "BJORKLUND",
        "SUID" : 1075,
        "name" : "Q95SQ2"
      }
    }, {
      "data" : {
        "id" : "1074",
        "selected" : false,
        "regular" : "loco",
        "shared_name" : "Q7KS58",
        "Type" : "BJORKLUND",
        "SUID" : 1074,
        "name" : "Q7KS58"
      }
    }, {
      "data" : {
        "id" : "1073",
        "selected" : false,
        "regular" : "CG17122",
        "shared_name" : "Q8T4A0",
        "Type" : "BJORKLUND",
        "SUID" : 1073,
        "name" : "Q8T4A0"
      }
    }, {
      "data" : {
        "id" : "1072",
        "selected" : false,
        "regular" : "dsh",
        "shared_name" : "Q5G232",
        "Type" : "BJORKLUND",
        "SUID" : 1072,
        "name" : "Q5G232"
      }
    }, {
      "data" : {
        "id" : "1071",
        "selected" : false,
        "regular" : "MED11",
        "shared_name" : "Q9VVS4",
        "Type" : "BJORKLUND",
        "SUID" : 1071,
        "name" : "Q9VVS4"
      }
    }, {
      "data" : {
        "id" : "1070",
        "selected" : false,
        "regular" : "AMPKalpha",
        "shared_name" : "Q7KK41",
        "Type" : "BJORKLUND",
        "SUID" : 1070,
        "name" : "Q7KK41"
      }
    }, {
      "data" : {
        "id" : "1069",
        "selected" : false,
        "regular" : "AMPKalpha",
        "shared_name" : "O18645",
        "Type" : "BJORKLUND",
        "SUID" : 1069,
        "name" : "O18645"
      }
    }, {
      "data" : {
        "id" : "1068",
        "selected" : false,
        "regular" : "AMPKalpha",
        "shared_name" : "Q5U118",
        "Type" : "BJORKLUND",
        "SUID" : 1068,
        "name" : "Q5U118"
      }
    }, {
      "data" : {
        "id" : "1067",
        "selected" : false,
        "regular" : "nito",
        "shared_name" : "Q8T0B2",
        "Type" : "BJORKLUND",
        "SUID" : 1067,
        "name" : "Q8T0B2"
      }
    }, {
      "data" : {
        "id" : "1066",
        "selected" : false,
        "regular" : "nito",
        "shared_name" : "Q95SU9",
        "Type" : "BJORKLUND",
        "SUID" : 1066,
        "name" : "Q95SU9"
      }
    }, {
      "data" : {
        "id" : "1065",
        "selected" : false,
        "regular" : "flw",
        "shared_name" : "Q8SWU9",
        "Type" : "BJORKLUND",
        "SUID" : 1065,
        "name" : "Q8SWU9"
      }
    }, {
      "data" : {
        "id" : "1064",
        "selected" : false,
        "regular" : "flw",
        "shared_name" : "H5V895",
        "Type" : "BJORKLUND",
        "SUID" : 1064,
        "name" : "H5V895"
      }
    }, {
      "data" : {
        "id" : "1063",
        "selected" : false,
        "regular" : "CG3570",
        "shared_name" : "Q9W138",
        "Type" : "BJORKLUND",
        "SUID" : 1063,
        "name" : "Q9W138"
      }
    }, {
      "data" : {
        "id" : "1062",
        "selected" : false,
        "regular" : "vtd",
        "shared_name" : "Q9UB09",
        "Type" : "BJORKLUND",
        "SUID" : 1062,
        "name" : "Q9UB09"
      }
    }, {
      "data" : {
        "id" : "1061",
        "selected" : false,
        "regular" : "vtd",
        "shared_name" : "Q9U6D9",
        "Type" : "BJORKLUND",
        "SUID" : 1061,
        "name" : "Q9U6D9"
      }
    }, {
      "data" : {
        "id" : "1060",
        "selected" : false,
        "regular" : "14-3-3zeta",
        "shared_name" : "Q8SWR6",
        "Type" : "BJORKLUND",
        "SUID" : 1060,
        "name" : "Q8SWR6"
      }
    }, {
      "data" : {
        "id" : "1059",
        "selected" : false,
        "regular" : "CG9981",
        "shared_name" : "Q9VXG7",
        "Type" : "BJORKLUND",
        "SUID" : 1059,
        "name" : "Q9VXG7"
      }
    }, {
      "data" : {
        "id" : "1058",
        "selected" : false,
        "regular" : "TER94",
        "shared_name" : "Q8IGZ2",
        "Type" : "BJORKLUND",
        "SUID" : 1058,
        "name" : "Q8IGZ2"
      }
    }, {
      "data" : {
        "id" : "1057",
        "selected" : false,
        "regular" : "Tsc1",
        "shared_name" : "Q9U9A9",
        "Type" : "BJORKLUND",
        "SUID" : 1057,
        "name" : "Q9U9A9"
      }
    }, {
      "data" : {
        "id" : "1056",
        "selected" : false,
        "regular" : "Rpt5",
        "shared_name" : "Q9V3V6",
        "Type" : "BJORKLUND",
        "SUID" : 1056,
        "name" : "Q9V3V6"
      }
    }, {
      "data" : {
        "id" : "1055",
        "selected" : false,
        "regular" : "Rpt5",
        "shared_name" : "Q9XZC3",
        "Type" : "BJORKLUND",
        "SUID" : 1055,
        "name" : "Q9XZC3"
      }
    }, {
      "data" : {
        "id" : "1054",
        "selected" : false,
        "regular" : "alien",
        "shared_name" : "M9PFB5",
        "Type" : "BJORKLUND",
        "SUID" : 1054,
        "name" : "M9PFB5"
      }
    }, {
      "data" : {
        "id" : "1053",
        "selected" : false,
        "regular" : "CG17906-RA",
        "shared_name" : "Q9VLF7",
        "Type" : "BJORKLUND",
        "SUID" : 1053,
        "name" : "Q9VLF7"
      }
    }, {
      "data" : {
        "id" : "1052",
        "selected" : false,
        "regular" : "RpL27A",
        "shared_name" : "P41092",
        "Type" : "BJORKLUND",
        "SUID" : 1052,
        "name" : "P41092"
      }
    }, {
      "data" : {
        "id" : "1051",
        "selected" : false,
        "regular" : "Wee1",
        "shared_name" : "M9PB57",
        "Type" : "BJORKLUND",
        "SUID" : 1051,
        "name" : "M9PB57"
      }
    }, {
      "data" : {
        "id" : "1050",
        "selected" : false,
        "regular" : "nudE",
        "shared_name" : "A8JNQ1",
        "Type" : "BJORKLUND",
        "SUID" : 1050,
        "name" : "A8JNQ1"
      }
    }, {
      "data" : {
        "id" : "1049",
        "selected" : false,
        "regular" : "nudE",
        "shared_name" : "B7Z0G0",
        "Type" : "BJORKLUND",
        "SUID" : 1049,
        "name" : "B7Z0G0"
      }
    }, {
      "data" : {
        "id" : "1048",
        "selected" : false,
        "regular" : "nudE",
        "shared_name" : "A8JNQ0",
        "Type" : "BJORKLUND",
        "SUID" : 1048,
        "name" : "A8JNQ0"
      }
    }, {
      "data" : {
        "id" : "1047",
        "selected" : false,
        "regular" : "dyn-p25",
        "shared_name" : "Q9NHE4",
        "Type" : "BJORKLUND",
        "SUID" : 1047,
        "name" : "Q9NHE4"
      }
    }, {
      "data" : {
        "id" : "1046",
        "selected" : false,
        "regular" : "CG15100",
        "shared_name" : "Q8MRS4",
        "Type" : "BJORKLUND",
        "SUID" : 1046,
        "name" : "Q8MRS4"
      }
    }, {
      "data" : {
        "id" : "1045",
        "selected" : false,
        "regular" : "CG15100",
        "shared_name" : "A1ZBE9",
        "Type" : "BJORKLUND",
        "SUID" : 1045,
        "name" : "A1ZBE9"
      }
    }, {
      "data" : {
        "id" : "1044",
        "selected" : false,
        "regular" : "RpL13",
        "shared_name" : "M9PFF0",
        "Type" : "BJORKLUND",
        "SUID" : 1044,
        "name" : "M9PFF0"
      }
    }, {
      "data" : {
        "id" : "1043",
        "selected" : false,
        "regular" : "CG12118",
        "shared_name" : "Q9W375",
        "Type" : "BJORKLUND",
        "SUID" : 1043,
        "name" : "Q9W375"
      }
    }, {
      "data" : {
        "id" : "1042",
        "selected" : false,
        "regular" : "Sam-S",
        "shared_name" : "E4NKH6",
        "Type" : "BJORKLUND",
        "SUID" : 1042,
        "name" : "E4NKH6"
      }
    }, {
      "data" : {
        "id" : "1041",
        "selected" : false,
        "regular" : "Sam-S",
        "shared_name" : "A4UZW2",
        "Type" : "BJORKLUND",
        "SUID" : 1041,
        "name" : "A4UZW2"
      }
    }, {
      "data" : {
        "id" : "1040",
        "selected" : false,
        "regular" : "Sam-S",
        "shared_name" : "M9PAY2",
        "Type" : "BJORKLUND",
        "SUID" : 1040,
        "name" : "M9PAY2"
      }
    }, {
      "data" : {
        "id" : "1039",
        "selected" : false,
        "regular" : "RpL7",
        "shared_name" : "P32100",
        "Type" : "BJORKLUND",
        "SUID" : 1039,
        "name" : "P32100"
      }
    }, {
      "data" : {
        "id" : "1038",
        "selected" : false,
        "regular" : "CSN1b",
        "shared_name" : "Q9VVU5",
        "Type" : "BJORKLUND",
        "SUID" : 1038,
        "name" : "Q9VVU5"
      }
    }, {
      "data" : {
        "id" : "1037",
        "selected" : false,
        "regular" : "RpS9",
        "shared_name" : "Q95RG1",
        "Type" : "BJORKLUND",
        "SUID" : 1037,
        "name" : "Q95RG1"
      }
    }, {
      "data" : {
        "id" : "1036",
        "selected" : false,
        "regular" : "Socs36E",
        "shared_name" : "Q86P82",
        "Type" : "BJORKLUND",
        "SUID" : 1036,
        "name" : "Q86P82"
      }
    }, {
      "data" : {
        "id" : "1035",
        "selected" : false,
        "regular" : "Socs36E",
        "shared_name" : "Q8WTC2",
        "Type" : "BJORKLUND",
        "SUID" : 1035,
        "name" : "Q8WTC2"
      }
    }, {
      "data" : {
        "id" : "1034",
        "selected" : false,
        "regular" : "Socs36E",
        "shared_name" : "Q8INY1",
        "Type" : "BJORKLUND",
        "SUID" : 1034,
        "name" : "Q8INY1"
      }
    }, {
      "data" : {
        "id" : "1033",
        "selected" : false,
        "regular" : "Pten",
        "shared_name" : "Q9Y0B6",
        "Type" : "BJORKLUND",
        "SUID" : 1033,
        "name" : "Q9Y0B6"
      }
    }, {
      "data" : {
        "id" : "1032",
        "selected" : false,
        "regular" : "Pten",
        "shared_name" : "Q7KJN6",
        "Type" : "BJORKLUND",
        "SUID" : 1032,
        "name" : "Q7KJN6"
      }
    }, {
      "data" : {
        "id" : "1031",
        "selected" : false,
        "regular" : "Pten",
        "shared_name" : "Q9Y0B5",
        "Type" : "BJORKLUND",
        "SUID" : 1031,
        "name" : "Q9Y0B5"
      }
    }, {
      "data" : {
        "id" : "1030",
        "selected" : false,
        "regular" : "Pten",
        "shared_name" : "Q7KJN5",
        "Type" : "BJORKLUND",
        "SUID" : 1030,
        "name" : "Q7KJN5"
      }
    }, {
      "data" : {
        "id" : "1029",
        "selected" : false,
        "regular" : "Pten",
        "shared_name" : "Q7KMQ6",
        "Type" : "BJORKLUND",
        "SUID" : 1029,
        "name" : "Q7KMQ6"
      }
    }, {
      "data" : {
        "id" : "1028",
        "selected" : false,
        "regular" : "Pten",
        "shared_name" : "Q9U470",
        "Type" : "BJORKLUND",
        "SUID" : 1028,
        "name" : "Q9U470"
      }
    }, {
      "data" : {
        "id" : "1027",
        "selected" : false,
        "regular" : "CG9667",
        "shared_name" : "Q9VHV6",
        "Type" : "BJORKLUND",
        "SUID" : 1027,
        "name" : "Q9VHV6"
      }
    }, {
      "data" : {
        "id" : "1026",
        "selected" : false,
        "regular" : "Dcp2",
        "shared_name" : "Q86NM7",
        "Type" : "BJORKLUND",
        "SUID" : 1026,
        "name" : "Q86NM7"
      }
    }, {
      "data" : {
        "id" : "1025",
        "selected" : false,
        "regular" : "Dcp2",
        "shared_name" : "Q5U127",
        "Type" : "BJORKLUND",
        "SUID" : 1025,
        "name" : "Q5U127"
      }
    }, {
      "data" : {
        "id" : "1024",
        "selected" : false,
        "regular" : "Dcp2",
        "shared_name" : "Q9VUU4",
        "Type" : "BJORKLUND",
        "SUID" : 1024,
        "name" : "Q9VUU4"
      }
    }, {
      "data" : {
        "id" : "1023",
        "selected" : false,
        "regular" : "Dcp2",
        "shared_name" : "Q8T3N6",
        "Type" : "BJORKLUND",
        "SUID" : 1023,
        "name" : "Q8T3N6"
      }
    }, {
      "data" : {
        "id" : "1022",
        "selected" : false,
        "regular" : "eIF-1A",
        "shared_name" : "Q9NJB4",
        "Type" : "BJORKLUND",
        "SUID" : 1022,
        "name" : "Q9NJB4"
      }
    }, {
      "data" : {
        "id" : "1021",
        "selected" : false,
        "regular" : "CtBP",
        "shared_name" : "A4V2S3",
        "Type" : "BJORKLUND",
        "SUID" : 1021,
        "name" : "A4V2S3"
      }
    }, {
      "data" : {
        "id" : "1020",
        "selected" : false,
        "regular" : "Mio",
        "shared_name" : "Q8INT6",
        "Type" : "BJORKLUND",
        "SUID" : 1020,
        "name" : "Q8INT6"
      }
    }, {
      "data" : {
        "id" : "1019",
        "selected" : false,
        "regular" : "Mio",
        "shared_name" : "Q9BKE5",
        "Type" : "BJORKLUND",
        "SUID" : 1019,
        "name" : "Q9BKE5"
      }
    }, {
      "data" : {
        "id" : "1018",
        "selected" : false,
        "regular" : "Mio",
        "shared_name" : "Q9BKE4",
        "Type" : "BJORKLUND",
        "SUID" : 1018,
        "name" : "Q9BKE4"
      }
    }, {
      "data" : {
        "id" : "1017",
        "selected" : false,
        "regular" : "Eip71CD",
        "shared_name" : "M9PCL6",
        "Type" : "BJORKLUND",
        "SUID" : 1017,
        "name" : "M9PCL6"
      }
    }, {
      "data" : {
        "id" : "1016",
        "selected" : false,
        "regular" : "Eip71CD",
        "shared_name" : "Q7KUM8",
        "Type" : "BJORKLUND",
        "SUID" : 1016,
        "name" : "Q7KUM8"
      }
    }, {
      "data" : {
        "id" : "1015",
        "selected" : false,
        "regular" : "Eip71CD",
        "shared_name" : "Q6AWF7",
        "Type" : "BJORKLUND",
        "SUID" : 1015,
        "name" : "Q6AWF7"
      }
    }, {
      "data" : {
        "id" : "1014",
        "selected" : false,
        "regular" : "Eip71CD",
        "shared_name" : "Q7KUN2",
        "Type" : "BJORKLUND",
        "SUID" : 1014,
        "name" : "Q7KUN2"
      }
    }, {
      "data" : {
        "id" : "1013",
        "selected" : false,
        "regular" : "Eip71CD",
        "shared_name" : "M9PI66",
        "Type" : "BJORKLUND",
        "SUID" : 1013,
        "name" : "M9PI66"
      }
    }, {
      "data" : {
        "id" : "1012",
        "selected" : false,
        "regular" : "DMAP1",
        "shared_name" : "Q7K3D8",
        "Type" : "BJORKLUND",
        "SUID" : 1012,
        "name" : "Q7K3D8"
      }
    }, {
      "data" : {
        "id" : "1011",
        "selected" : false,
        "regular" : "CG32409",
        "shared_name" : "Q5U108",
        "Type" : "BJORKLUND",
        "SUID" : 1011,
        "name" : "Q5U108"
      }
    }, {
      "data" : {
        "id" : "1010",
        "selected" : false,
        "regular" : "CG32409",
        "shared_name" : "Q8MR24",
        "Type" : "BJORKLUND",
        "SUID" : 1010,
        "name" : "Q8MR24"
      }
    }, {
      "data" : {
        "id" : "1009",
        "selected" : false,
        "regular" : "pUf68",
        "shared_name" : "A4V193",
        "Type" : "BJORKLUND",
        "SUID" : 1009,
        "name" : "A4V193"
      }
    }, {
      "data" : {
        "id" : "1008",
        "selected" : false,
        "regular" : "RpII215",
        "shared_name" : "Q8SXM3",
        "Type" : "BJORKLUND",
        "SUID" : 1008,
        "name" : "Q8SXM3"
      }
    }, {
      "data" : {
        "id" : "1007",
        "selected" : false,
        "regular" : "gammaCOP",
        "shared_name" : "Q2VA12",
        "Type" : "BJORKLUND",
        "SUID" : 1007,
        "name" : "Q2VA12"
      }
    }, {
      "data" : {
        "id" : "1006",
        "selected" : false,
        "regular" : "CG14232",
        "shared_name" : "Q9VWD5",
        "Type" : "BJORKLUND",
        "SUID" : 1006,
        "name" : "Q9VWD5"
      }
    }, {
      "data" : {
        "id" : "1005",
        "selected" : false,
        "regular" : "rept",
        "shared_name" : "M9PFN1",
        "Type" : "BJORKLUND",
        "SUID" : 1005,
        "name" : "M9PFN1"
      }
    }, {
      "data" : {
        "id" : "1004",
        "selected" : false,
        "shared_name" : "Q8INU8",
        "Type" : "BJORKLUND",
        "SUID" : 1004,
        "name" : "Q8INU8"
      }
    }, {
      "data" : {
        "id" : "1003",
        "selected" : false,
        "regular" : "ik2",
        "shared_name" : "Q86PE7",
        "Type" : "BJORKLUND",
        "SUID" : 1003,
        "name" : "Q86PE7"
      }
    }, {
      "data" : {
        "id" : "1002",
        "selected" : false,
        "regular" : "Myb",
        "shared_name" : "Q53YG3",
        "Type" : "BJORKLUND",
        "SUID" : 1002,
        "name" : "Q53YG3"
      }
    }, {
      "data" : {
        "id" : "1001",
        "selected" : false,
        "regular" : "RasGAP1",
        "shared_name" : "M9PF62",
        "Type" : "BJORKLUND",
        "SUID" : 1001,
        "name" : "M9PF62"
      }
    }, {
      "data" : {
        "id" : "1000",
        "selected" : false,
        "regular" : "RasGAP1",
        "shared_name" : "P48423",
        "Type" : "BJORKLUND",
        "SUID" : 1000,
        "name" : "P48423"
      }
    }, {
      "data" : {
        "id" : "999",
        "selected" : false,
        "regular" : "CG3880",
        "shared_name" : "Q95TE0",
        "Type" : "BJORKLUND",
        "SUID" : 999,
        "name" : "Q95TE0"
      }
    }, {
      "data" : {
        "id" : "998",
        "selected" : false,
        "regular" : "O-fut2",
        "shared_name" : "Q9W589",
        "Type" : "BJORKLUND",
        "SUID" : 998,
        "name" : "Q9W589"
      }
    }, {
      "data" : {
        "id" : "997",
        "selected" : false,
        "regular" : "EloB",
        "shared_name" : "Q8MYX5",
        "Type" : "BJORKLUND",
        "SUID" : 997,
        "name" : "Q8MYX5"
      }
    }, {
      "data" : {
        "id" : "996",
        "selected" : false,
        "regular" : "CG10185",
        "shared_name" : "Q9VEZ2",
        "Type" : "BJORKLUND",
        "SUID" : 996,
        "name" : "Q9VEZ2"
      }
    }, {
      "data" : {
        "id" : "995",
        "selected" : false,
        "regular" : "su(r)",
        "shared_name" : "Q94914",
        "Type" : "BJORKLUND",
        "SUID" : 995,
        "name" : "Q94914"
      }
    }, {
      "data" : {
        "id" : "994",
        "selected" : false,
        "regular" : "su(r)",
        "shared_name" : "Q95U76",
        "Type" : "BJORKLUND",
        "SUID" : 994,
        "name" : "Q95U76"
      }
    }, {
      "data" : {
        "id" : "993",
        "selected" : false,
        "regular" : "wds",
        "shared_name" : "M9NDM4",
        "Type" : "BJORKLUND",
        "SUID" : 993,
        "name" : "M9NDM4"
      }
    }, {
      "data" : {
        "id" : "992",
        "selected" : false,
        "regular" : "CG17180",
        "shared_name" : "Q8T8V3",
        "Type" : "BJORKLUND",
        "SUID" : 992,
        "name" : "Q8T8V3"
      }
    }, {
      "data" : {
        "id" : "991",
        "selected" : false,
        "regular" : "CG17180-RA",
        "shared_name" : "Q9W0Q3",
        "Type" : "BJORKLUND",
        "SUID" : 991,
        "name" : "Q9W0Q3"
      }
    }, {
      "data" : {
        "id" : "990",
        "selected" : false,
        "regular" : "CG4266",
        "shared_name" : "Q9W2K4",
        "Type" : "BJORKLUND",
        "SUID" : 990,
        "name" : "Q9W2K4"
      }
    }, {
      "data" : {
        "id" : "989",
        "selected" : false,
        "regular" : "CG4266",
        "shared_name" : "A8DYK5",
        "Type" : "BJORKLUND",
        "SUID" : 989,
        "name" : "A8DYK5"
      }
    }, {
      "data" : {
        "id" : "988",
        "selected" : false,
        "regular" : "CG4266",
        "shared_name" : "Q95TR3",
        "Type" : "BJORKLUND",
        "SUID" : 988,
        "name" : "Q95TR3"
      }
    }, {
      "data" : {
        "id" : "987",
        "selected" : false,
        "regular" : "Dp",
        "shared_name" : "Q7KPZ3",
        "Type" : "BJORKLUND",
        "SUID" : 987,
        "name" : "Q7KPZ3"
      }
    }, {
      "data" : {
        "id" : "986",
        "selected" : false,
        "regular" : "RpL10Ab",
        "shared_name" : "Q8IGE1",
        "Type" : "BJORKLUND",
        "SUID" : 986,
        "name" : "Q8IGE1"
      }
    }, {
      "data" : {
        "id" : "985",
        "selected" : false,
        "regular" : "RpL10Ab",
        "shared_name" : "Q8IGJ3",
        "Type" : "BJORKLUND",
        "SUID" : 985,
        "name" : "Q8IGJ3"
      }
    }, {
      "data" : {
        "id" : "984",
        "selected" : false,
        "regular" : "Pop2",
        "shared_name" : "Q8IGD6",
        "Type" : "BJORKLUND",
        "SUID" : 984,
        "name" : "Q8IGD6"
      }
    }, {
      "data" : {
        "id" : "983",
        "selected" : false,
        "regular" : "Pop2",
        "shared_name" : "Q8MR41",
        "Type" : "BJORKLUND",
        "SUID" : 983,
        "name" : "Q8MR41"
      }
    }, {
      "data" : {
        "id" : "982",
        "selected" : false,
        "regular" : "Pop2",
        "shared_name" : "E1JHY7",
        "Type" : "BJORKLUND",
        "SUID" : 982,
        "name" : "E1JHY7"
      }
    }, {
      "data" : {
        "id" : "981",
        "selected" : false,
        "regular" : "Pop2",
        "shared_name" : "Q9VTS4",
        "Type" : "BJORKLUND",
        "SUID" : 981,
        "name" : "Q9VTS4"
      }
    }, {
      "data" : {
        "id" : "980",
        "selected" : false,
        "regular" : "Pop2",
        "shared_name" : "Q8I0I5",
        "Type" : "BJORKLUND",
        "SUID" : 980,
        "name" : "Q8I0I5"
      }
    }, {
      "data" : {
        "id" : "979",
        "selected" : false,
        "regular" : "Tor",
        "shared_name" : "Q9VK45",
        "Type" : "BJORKLUND",
        "SUID" : 979,
        "name" : "Q9VK45"
      }
    }, {
      "data" : {
        "id" : "978",
        "selected" : false,
        "regular" : "Tor",
        "shared_name" : "Q960H0",
        "Type" : "BJORKLUND",
        "SUID" : 978,
        "name" : "Q960H0"
      }
    }, {
      "data" : {
        "id" : "977",
        "selected" : false,
        "regular" : "Tor",
        "shared_name" : "M9PFS0",
        "Type" : "BJORKLUND",
        "SUID" : 977,
        "name" : "M9PFS0"
      }
    }, {
      "data" : {
        "id" : "976",
        "selected" : false,
        "regular" : "Tor",
        "shared_name" : "Q8T9I6",
        "Type" : "BJORKLUND",
        "SUID" : 976,
        "name" : "Q8T9I6"
      }
    }, {
      "data" : {
        "id" : "975",
        "selected" : false,
        "regular" : "feo",
        "shared_name" : "Q9VZ62",
        "Type" : "BJORKLUND",
        "SUID" : 975,
        "name" : "Q9VZ62"
      }
    }, {
      "data" : {
        "id" : "974",
        "selected" : false,
        "regular" : "feo",
        "shared_name" : "Q8T9H6",
        "Type" : "BJORKLUND",
        "SUID" : 974,
        "name" : "Q8T9H6"
      }
    }, {
      "data" : {
        "id" : "973",
        "selected" : false,
        "regular" : "feo",
        "shared_name" : "Q95SC3",
        "Type" : "BJORKLUND",
        "SUID" : 973,
        "name" : "Q95SC3"
      }
    }, {
      "data" : {
        "id" : "972",
        "selected" : false,
        "regular" : "Smg5",
        "shared_name" : "Q8T080",
        "Type" : "BJORKLUND",
        "SUID" : 972,
        "name" : "Q8T080"
      }
    }, {
      "data" : {
        "id" : "971",
        "selected" : false,
        "regular" : "Smg5",
        "shared_name" : "Q9V414",
        "Type" : "BJORKLUND",
        "SUID" : 971,
        "name" : "Q9V414"
      }
    }, {
      "data" : {
        "id" : "970",
        "selected" : false,
        "regular" : "Smg5",
        "shared_name" : "Q95TL1",
        "Type" : "BJORKLUND",
        "SUID" : 970,
        "name" : "Q95TL1"
      }
    }, {
      "data" : {
        "id" : "969",
        "selected" : false,
        "regular" : "Ppm1",
        "shared_name" : "Q9W0Q0",
        "Type" : "BJORKLUND",
        "SUID" : 969,
        "name" : "Q9W0Q0"
      }
    }, {
      "data" : {
        "id" : "968",
        "selected" : false,
        "regular" : "RpL34a",
        "shared_name" : "Q8SYG0",
        "Type" : "BJORKLUND",
        "SUID" : 968,
        "name" : "Q8SYG0"
      }
    }, {
      "data" : {
        "id" : "967",
        "selected" : false,
        "regular" : "RpL34a",
        "shared_name" : "Q9VBH8",
        "Type" : "BJORKLUND",
        "SUID" : 967,
        "name" : "Q9VBH8"
      }
    }, {
      "data" : {
        "id" : "966",
        "selected" : false,
        "regular" : "RpS29",
        "shared_name" : "Q8IHD2",
        "Type" : "BJORKLUND",
        "SUID" : 966,
        "name" : "Q8IHD2"
      }
    }, {
      "data" : {
        "id" : "965",
        "selected" : false,
        "regular" : "RpS29",
        "shared_name" : "Q8IH91",
        "Type" : "BJORKLUND",
        "SUID" : 965,
        "name" : "Q8IH91"
      }
    }, {
      "data" : {
        "id" : "964",
        "selected" : false,
        "regular" : "twe",
        "shared_name" : "M9PBC2",
        "Type" : "BJORKLUND",
        "SUID" : 964,
        "name" : "M9PBC2"
      }
    }, {
      "data" : {
        "id" : "963",
        "selected" : false,
        "regular" : "Rack1",
        "shared_name" : "M9PCC1",
        "Type" : "BJORKLUND",
        "SUID" : 963,
        "name" : "M9PCC1"
      }
    }, {
      "data" : {
        "id" : "962",
        "selected" : false,
        "regular" : "Rack1",
        "shared_name" : "M9PB67",
        "Type" : "BJORKLUND",
        "SUID" : 962,
        "name" : "M9PB67"
      }
    } ],
    "edges" : [ {
      "data" : {
        "id" : "3709",
        "source" : "2187",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3709,
        "name" : "Q6IDD9 (pp) Q9VQQ9",
        "interaction" : "pp",
        "shared_name" : "Q6IDD9 (pp) Q9VQQ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3708",
        "source" : "2185",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3708,
        "name" : "Q9VS37 (pp) Q24564",
        "interaction" : "pp",
        "shared_name" : "Q9VS37 (pp) Q24564",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3707",
        "source" : "2183",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3707,
        "name" : "Q9NB71 (pp) Q9VQQ9",
        "interaction" : "pp",
        "shared_name" : "Q9NB71 (pp) Q9VQQ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3706",
        "source" : "2182",
        "target" : "2181",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3706,
        "name" : "Q9VQI5 (pp) Q8T6B9",
        "interaction" : "pp",
        "shared_name" : "Q9VQI5 (pp) Q8T6B9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3705",
        "source" : "2181",
        "target" : "1980",
        "selected" : false,
        "EdgeBetweenness" : 2101.13373379,
        "SUID" : 3705,
        "name" : "Q8T6B9 (pp) Q9VIY9",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q9VIY9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3704",
        "source" : "2181",
        "target" : "1578",
        "selected" : false,
        "EdgeBetweenness" : 1350.10849474,
        "SUID" : 3704,
        "name" : "Q8T6B9 (pp) Q27934",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q27934",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3703",
        "source" : "2181",
        "target" : "2118",
        "selected" : false,
        "EdgeBetweenness" : 2140.43619641,
        "SUID" : 3703,
        "name" : "Q8T6B9 (pp) Q8T3Y0",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q8T3Y0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3702",
        "source" : "2181",
        "target" : "2039",
        "selected" : false,
        "EdgeBetweenness" : 2495.87977747,
        "SUID" : 3702,
        "name" : "Q8T6B9 (pp) Q8SZP2",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q8SZP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3701",
        "source" : "2181",
        "target" : "1981",
        "selected" : false,
        "EdgeBetweenness" : 975.53515182,
        "SUID" : 3701,
        "name" : "Q8T6B9 (pp) Q9VUJ0",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q9VUJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3700",
        "source" : "2181",
        "target" : "1556",
        "selected" : false,
        "EdgeBetweenness" : 1470.23165674,
        "SUID" : 3700,
        "name" : "Q8T6B9 (pp) A1ZAZ7",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) A1ZAZ7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3699",
        "source" : "2181",
        "target" : "1537",
        "selected" : false,
        "EdgeBetweenness" : 1611.91049048,
        "SUID" : 3699,
        "name" : "Q8T6B9 (pp) P20439",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) P20439",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3698",
        "source" : "2181",
        "target" : "1822",
        "selected" : false,
        "EdgeBetweenness" : 1034.49588067,
        "SUID" : 3698,
        "name" : "Q8T6B9 (pp) Q9VFF0",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q9VFF0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3697",
        "source" : "2181",
        "target" : "1518",
        "selected" : false,
        "EdgeBetweenness" : 1139.93850637,
        "SUID" : 3697,
        "name" : "Q8T6B9 (pp) P10987",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) P10987",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3696",
        "source" : "2181",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 2028.39927649,
        "SUID" : 3696,
        "name" : "Q8T6B9 (pp) Q9VV44",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q9VV44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3695",
        "source" : "2181",
        "target" : "2129",
        "selected" : false,
        "EdgeBetweenness" : 2680.13567154,
        "SUID" : 3695,
        "name" : "Q8T6B9 (pp) P52654",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) P52654",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3694",
        "source" : "2181",
        "target" : "1706",
        "selected" : false,
        "EdgeBetweenness" : 1685.53396271,
        "SUID" : 3694,
        "name" : "Q8T6B9 (pp) Q9VS81",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q9VS81",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3693",
        "source" : "2181",
        "target" : "1592",
        "selected" : false,
        "EdgeBetweenness" : 1255.94488839,
        "SUID" : 3693,
        "name" : "Q8T6B9 (pp) Q9V3U6",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q9V3U6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3692",
        "source" : "2181",
        "target" : "1818",
        "selected" : false,
        "EdgeBetweenness" : 1034.49588067,
        "SUID" : 3692,
        "name" : "Q8T6B9 (pp) P29742",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) P29742",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3691",
        "source" : "2181",
        "target" : "1599",
        "selected" : false,
        "EdgeBetweenness" : 1646.36148137,
        "SUID" : 3691,
        "name" : "Q8T6B9 (pp) Q9VAU6",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) Q9VAU6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3690",
        "source" : "2181",
        "target" : "1891",
        "selected" : false,
        "EdgeBetweenness" : 1855.28267194,
        "SUID" : 3690,
        "name" : "Q8T6B9 (pp) P50445",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) P50445",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3689",
        "source" : "2181",
        "target" : "2074",
        "selected" : false,
        "EdgeBetweenness" : 2160.40080163,
        "SUID" : 3689,
        "name" : "Q8T6B9 (pp) O77051",
        "interaction" : "pp",
        "shared_name" : "Q8T6B9 (pp) O77051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3688",
        "source" : "2180",
        "target" : "2179",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 3688,
        "name" : "P55828 (pp) Q9VIP2",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9VIP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3687",
        "source" : "2180",
        "target" : "2178",
        "selected" : false,
        "EdgeBetweenness" : 2408.86900862,
        "SUID" : 3687,
        "name" : "P55828 (pp) Q8T0S6",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q8T0S6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3686",
        "source" : "2180",
        "target" : "2177",
        "selected" : false,
        "EdgeBetweenness" : 1959.02784918,
        "SUID" : 3686,
        "name" : "P55828 (pp) Q9W3D5",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9W3D5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3685",
        "source" : "2180",
        "target" : "2176",
        "selected" : false,
        "EdgeBetweenness" : 1567.91942026,
        "SUID" : 3685,
        "name" : "P55828 (pp) Q0E8K5",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q0E8K5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3684",
        "source" : "2180",
        "target" : "2175",
        "selected" : false,
        "EdgeBetweenness" : 1905.98787238,
        "SUID" : 3684,
        "name" : "P55828 (pp) Q9VMS5",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9VMS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3683",
        "source" : "2180",
        "target" : "2174",
        "selected" : false,
        "EdgeBetweenness" : 2145.79754803,
        "SUID" : 3683,
        "name" : "P55828 (pp) A1Z813",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) A1Z813",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3682",
        "source" : "2180",
        "target" : "2173",
        "selected" : false,
        "EdgeBetweenness" : 1458.2135257,
        "SUID" : 3682,
        "name" : "P55828 (pp) Q9VXX1",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9VXX1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3681",
        "source" : "2180",
        "target" : "2172",
        "selected" : false,
        "EdgeBetweenness" : 4646.47572,
        "SUID" : 3681,
        "name" : "P55828 (pp) A1ZB61",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) A1ZB61",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3680",
        "source" : "2180",
        "target" : "2171",
        "selected" : false,
        "EdgeBetweenness" : 1409.26837774,
        "SUID" : 3680,
        "name" : "P55828 (pp) Q9V3R6",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9V3R6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3679",
        "source" : "2180",
        "target" : "2170",
        "selected" : false,
        "EdgeBetweenness" : 1279.00901614,
        "SUID" : 3679,
        "name" : "P55828 (pp) Q9VKS2",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9VKS2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3678",
        "source" : "2180",
        "target" : "2169",
        "selected" : false,
        "EdgeBetweenness" : 1923.88038616,
        "SUID" : 3678,
        "name" : "P55828 (pp) Q7K4X4",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q7K4X4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3677",
        "source" : "2180",
        "target" : "2168",
        "selected" : false,
        "EdgeBetweenness" : 5337.76453336,
        "SUID" : 3677,
        "name" : "P55828 (pp) Q8SY59",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q8SY59",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3676",
        "source" : "2180",
        "target" : "2167",
        "selected" : false,
        "EdgeBetweenness" : 1400.30175549,
        "SUID" : 3676,
        "name" : "P55828 (pp) Q9W326",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9W326",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3675",
        "source" : "2180",
        "target" : "2166",
        "selected" : false,
        "EdgeBetweenness" : 2117.36262132,
        "SUID" : 3675,
        "name" : "P55828 (pp) Q02910",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q02910",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3674",
        "source" : "2180",
        "target" : "2165",
        "selected" : false,
        "EdgeBetweenness" : 2231.62935788,
        "SUID" : 3674,
        "name" : "P55828 (pp) Q7K4Z4",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q7K4Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3673",
        "source" : "2180",
        "target" : "2164",
        "selected" : false,
        "EdgeBetweenness" : 1537.28899009,
        "SUID" : 3673,
        "name" : "P55828 (pp) Q8SXC2",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q8SXC2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3672",
        "source" : "2180",
        "target" : "2163",
        "selected" : false,
        "EdgeBetweenness" : 1183.8704965,
        "SUID" : 3672,
        "name" : "P55828 (pp) Q9VAB8",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9VAB8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3671",
        "source" : "2180",
        "target" : "2162",
        "selected" : false,
        "EdgeBetweenness" : 1245.71519591,
        "SUID" : 3671,
        "name" : "P55828 (pp) Q9VHG0",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q9VHG0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3670",
        "source" : "2180",
        "target" : "2161",
        "selected" : false,
        "EdgeBetweenness" : 1366.66056973,
        "SUID" : 3670,
        "name" : "P55828 (pp) Q8T3X9",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q8T3X9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3669",
        "source" : "2180",
        "target" : "2160",
        "selected" : false,
        "EdgeBetweenness" : 1458.2135257,
        "SUID" : 3669,
        "name" : "P55828 (pp) Q6NR36",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q6NR36",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3668",
        "source" : "2180",
        "target" : "2159",
        "selected" : false,
        "EdgeBetweenness" : 1691.38536323,
        "SUID" : 3668,
        "name" : "P55828 (pp) Q0E9B7",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) Q0E9B7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3667",
        "source" : "2180",
        "target" : "2158",
        "selected" : false,
        "EdgeBetweenness" : 1548.95226606,
        "SUID" : 3667,
        "name" : "P55828 (pp) O97059",
        "interaction" : "pp",
        "shared_name" : "P55828 (pp) O97059",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3666",
        "source" : "2172",
        "target" : "1561",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3666,
        "name" : "A1ZB61 (pp) Q9VGK3",
        "interaction" : "pp",
        "shared_name" : "A1ZB61 (pp) Q9VGK3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3665",
        "source" : "2172",
        "target" : "1942",
        "selected" : false,
        "EdgeBetweenness" : 2275.65698095,
        "SUID" : 3665,
        "name" : "A1ZB61 (pp) Q9VJJ0",
        "interaction" : "pp",
        "shared_name" : "A1ZB61 (pp) Q9VJJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3664",
        "source" : "2172",
        "target" : "1560",
        "selected" : false,
        "EdgeBetweenness" : 1201.99850705,
        "SUID" : 3664,
        "name" : "A1ZB61 (pp) Q9VA91",
        "interaction" : "pp",
        "shared_name" : "A1ZB61 (pp) Q9VA91",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3663",
        "source" : "2172",
        "target" : "1593",
        "selected" : false,
        "EdgeBetweenness" : 3253.99092223,
        "SUID" : 3663,
        "name" : "A1ZB61 (pp) Q9W3W8",
        "interaction" : "pp",
        "shared_name" : "A1ZB61 (pp) Q9W3W8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3662",
        "source" : "2172",
        "target" : "1559",
        "selected" : false,
        "EdgeBetweenness" : 1305.55072262,
        "SUID" : 3662,
        "name" : "A1ZB61 (pp) Q8MSF5",
        "interaction" : "pp",
        "shared_name" : "A1ZB61 (pp) Q8MSF5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3661",
        "source" : "2172",
        "target" : "1558",
        "selected" : false,
        "EdgeBetweenness" : 3107.72771383,
        "SUID" : 3661,
        "name" : "A1ZB61 (pp) P05389",
        "interaction" : "pp",
        "shared_name" : "A1ZB61 (pp) P05389",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3660",
        "source" : "2172",
        "target" : "1568",
        "selected" : false,
        "EdgeBetweenness" : 367.59773849,
        "SUID" : 3660,
        "name" : "A1ZB61 (pp) Q868Z9",
        "interaction" : "pp",
        "shared_name" : "A1ZB61 (pp) Q868Z9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3659",
        "source" : "2168",
        "target" : "2000",
        "selected" : false,
        "EdgeBetweenness" : 1068.27969721,
        "SUID" : 3659,
        "name" : "Q8SY59 (pp) Q02427",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q02427",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3658",
        "source" : "2168",
        "target" : "2168",
        "selected" : false,
        "SUID" : 3658,
        "name" : "Q8SY59 (pp) Q8SY59",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q8SY59",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3657",
        "source" : "2168",
        "target" : "1692",
        "selected" : false,
        "EdgeBetweenness" : 2867.59058577,
        "SUID" : 3657,
        "name" : "Q8SY59 (pp) Q9VIT3",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q9VIT3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3656",
        "source" : "2168",
        "target" : "1555",
        "selected" : false,
        "EdgeBetweenness" : 1447.84847747,
        "SUID" : 3656,
        "name" : "Q8SY59 (pp) Q9V9Y9",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q9V9Y9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3655",
        "source" : "2168",
        "target" : "1554",
        "selected" : false,
        "EdgeBetweenness" : 1265.38932735,
        "SUID" : 3655,
        "name" : "Q8SY59 (pp) Q9VCS1",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q9VCS1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3654",
        "source" : "2168",
        "target" : "2025",
        "selected" : false,
        "EdgeBetweenness" : 2778.23319005,
        "SUID" : 3654,
        "name" : "Q8SY59 (pp) Q9VR24",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q9VR24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3653",
        "source" : "2168",
        "target" : "1560",
        "selected" : false,
        "EdgeBetweenness" : 762.15496967,
        "SUID" : 3653,
        "name" : "Q8SY59 (pp) Q9VA91",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q9VA91",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3652",
        "source" : "2168",
        "target" : "1553",
        "selected" : false,
        "EdgeBetweenness" : 1833.84401051,
        "SUID" : 3652,
        "name" : "Q8SY59 (pp) Q7KN62",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q7KN62",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3651",
        "source" : "2168",
        "target" : "2018",
        "selected" : false,
        "EdgeBetweenness" : 1856.07078118,
        "SUID" : 3651,
        "name" : "Q8SY59 (pp) Q9VWQ2",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q9VWQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3650",
        "source" : "2168",
        "target" : "1552",
        "selected" : false,
        "EdgeBetweenness" : 1166.69639175,
        "SUID" : 3650,
        "name" : "Q8SY59 (pp) Q9VPJ0",
        "interaction" : "pp",
        "shared_name" : "Q8SY59 (pp) Q9VPJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3649",
        "source" : "2157",
        "target" : "2156",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3649,
        "name" : "Q9V4P1 (pp) Q24133",
        "interaction" : "pp",
        "shared_name" : "Q9V4P1 (pp) Q24133",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3648",
        "source" : "2155",
        "target" : "2154",
        "selected" : false,
        "EdgeBetweenness" : 1022.93560426,
        "SUID" : 3648,
        "name" : "Q9VEE9 (pp) Q9VLZ1",
        "interaction" : "pp",
        "shared_name" : "Q9VEE9 (pp) Q9VLZ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3647",
        "source" : "2155",
        "target" : "2153",
        "selected" : false,
        "EdgeBetweenness" : 1123.83040986,
        "SUID" : 3647,
        "name" : "Q9VEE9 (pp) Q9VTX7",
        "interaction" : "pp",
        "shared_name" : "Q9VEE9 (pp) Q9VTX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3646",
        "source" : "2155",
        "target" : "2152",
        "selected" : false,
        "EdgeBetweenness" : 897.16852419,
        "SUID" : 3646,
        "name" : "Q9VEE9 (pp) Q9VLJ8",
        "interaction" : "pp",
        "shared_name" : "Q9VEE9 (pp) Q9VLJ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3645",
        "source" : "2155",
        "target" : "2151",
        "selected" : false,
        "EdgeBetweenness" : 1407.93277564,
        "SUID" : 3645,
        "name" : "Q9VEE9 (pp) Q02361",
        "interaction" : "pp",
        "shared_name" : "Q9VEE9 (pp) Q02361",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3644",
        "source" : "2150",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 784.89579588,
        "SUID" : 3644,
        "name" : "O62602 (pp) Q9VCT3",
        "interaction" : "pp",
        "shared_name" : "O62602 (pp) Q9VCT3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3643",
        "source" : "2150",
        "target" : "2148",
        "selected" : false,
        "EdgeBetweenness" : 1830.79254285,
        "SUID" : 3643,
        "name" : "O62602 (pp) Q9V345",
        "interaction" : "pp",
        "shared_name" : "O62602 (pp) Q9V345",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3642",
        "source" : "2150",
        "target" : "2147",
        "selected" : false,
        "EdgeBetweenness" : 631.7763453,
        "SUID" : 3642,
        "name" : "O62602 (pp) Q9VBX2",
        "interaction" : "pp",
        "shared_name" : "O62602 (pp) Q9VBX2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3641",
        "source" : "2148",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 4163.85009377,
        "SUID" : 3641,
        "name" : "Q9V345 (pp) A1ZBG6",
        "interaction" : "pp",
        "shared_name" : "Q9V345 (pp) A1ZBG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3640",
        "source" : "2148",
        "target" : "1624",
        "selected" : false,
        "EdgeBetweenness" : 1997.39959634,
        "SUID" : 3640,
        "name" : "Q9V345 (pp) Q9VNB0",
        "interaction" : "pp",
        "shared_name" : "Q9V345 (pp) Q9VNB0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3639",
        "source" : "2148",
        "target" : "1932",
        "selected" : false,
        "EdgeBetweenness" : 1601.18171297,
        "SUID" : 3639,
        "name" : "Q9V345 (pp) Q9VUL2",
        "interaction" : "pp",
        "shared_name" : "Q9V345 (pp) Q9VUL2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3638",
        "source" : "2148",
        "target" : "1623",
        "selected" : false,
        "EdgeBetweenness" : 1796.18503618,
        "SUID" : 3638,
        "name" : "Q9V345 (pp) Q9W3N6",
        "interaction" : "pp",
        "shared_name" : "Q9V345 (pp) Q9W3N6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3637",
        "source" : "2148",
        "target" : "2088",
        "selected" : false,
        "EdgeBetweenness" : 3141.81949546,
        "SUID" : 3637,
        "name" : "Q9V345 (pp) Q9W3S4",
        "interaction" : "pp",
        "shared_name" : "Q9V345 (pp) Q9W3S4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3636",
        "source" : "2148",
        "target" : "1696",
        "selected" : false,
        "EdgeBetweenness" : 1611.22916557,
        "SUID" : 3636,
        "name" : "Q9V345 (pp) Q9VCY3",
        "interaction" : "pp",
        "shared_name" : "Q9V345 (pp) Q9VCY3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3635",
        "source" : "2148",
        "target" : "1622",
        "selected" : false,
        "EdgeBetweenness" : 1048.36313297,
        "SUID" : 3635,
        "name" : "Q9V345 (pp) Q95TJ6",
        "interaction" : "pp",
        "shared_name" : "Q9V345 (pp) Q95TJ6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3634",
        "source" : "2148",
        "target" : "1621",
        "selected" : false,
        "EdgeBetweenness" : 1007.10325644,
        "SUID" : 3634,
        "name" : "Q9V345 (pp) P48605",
        "interaction" : "pp",
        "shared_name" : "Q9V345 (pp) P48605",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3633",
        "source" : "2146",
        "target" : "2179",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3633,
        "name" : "O77263 (pp) Q9VIP2",
        "interaction" : "pp",
        "shared_name" : "O77263 (pp) Q9VIP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3632",
        "source" : "2145",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 942.96290566,
        "SUID" : 3632,
        "name" : "P29844 (pp) Q9VM98",
        "interaction" : "pp",
        "shared_name" : "P29844 (pp) Q9VM98",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3631",
        "source" : "2145",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 2186.19396536,
        "SUID" : 3631,
        "name" : "P29844 (pp) A1ZBG6",
        "interaction" : "pp",
        "shared_name" : "P29844 (pp) A1ZBG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3630",
        "source" : "2145",
        "target" : "2167",
        "selected" : false,
        "EdgeBetweenness" : 866.408591,
        "SUID" : 3630,
        "name" : "P29844 (pp) Q9W326",
        "interaction" : "pp",
        "shared_name" : "P29844 (pp) Q9W326",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3629",
        "source" : "2145",
        "target" : "2142",
        "selected" : false,
        "EdgeBetweenness" : 594.76446871,
        "SUID" : 3629,
        "name" : "P29844 (pp) A1Z6R4",
        "interaction" : "pp",
        "shared_name" : "P29844 (pp) A1Z6R4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3628",
        "source" : "2145",
        "target" : "2141",
        "selected" : false,
        "EdgeBetweenness" : 664.82676087,
        "SUID" : 3628,
        "name" : "P29844 (pp) Q24475",
        "interaction" : "pp",
        "shared_name" : "P29844 (pp) Q24475",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3627",
        "source" : "2140",
        "target" : "2139",
        "selected" : false,
        "EdgeBetweenness" : 1033.20445547,
        "SUID" : 3627,
        "name" : "Q9VNI5 (pp) Q9VVV6",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q9VVV6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3626",
        "source" : "2140",
        "target" : "2138",
        "selected" : false,
        "EdgeBetweenness" : 2724.006589,
        "SUID" : 3626,
        "name" : "Q9VNI5 (pp) Q9VCD5",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q9VCD5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3625",
        "source" : "2140",
        "target" : "2137",
        "selected" : false,
        "EdgeBetweenness" : 1339.1269967,
        "SUID" : 3625,
        "name" : "Q9VNI5 (pp) Q9W3Y7",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q9W3Y7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3624",
        "source" : "2140",
        "target" : "2136",
        "selected" : false,
        "EdgeBetweenness" : 3642.48298289,
        "SUID" : 3624,
        "name" : "Q9VNI5 (pp) P08182",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) P08182",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3623",
        "source" : "2140",
        "target" : "2135",
        "selected" : false,
        "EdgeBetweenness" : 1539.46314033,
        "SUID" : 3623,
        "name" : "Q9VNI5 (pp) Q9VR19",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q9VR19",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3622",
        "source" : "2140",
        "target" : "2134",
        "selected" : false,
        "EdgeBetweenness" : 841.80133464,
        "SUID" : 3622,
        "name" : "Q9VNI5 (pp) Q9VI35",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q9VI35",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3621",
        "source" : "2140",
        "target" : "2133",
        "selected" : false,
        "EdgeBetweenness" : 2841.01748042,
        "SUID" : 3621,
        "name" : "Q9VNI5 (pp) P17886",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) P17886",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3620",
        "source" : "2140",
        "target" : "2132",
        "selected" : false,
        "EdgeBetweenness" : 1481.19892541,
        "SUID" : 3620,
        "name" : "Q9VNI5 (pp) Q9VQV0",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q9VQV0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3619",
        "source" : "2140",
        "target" : "2131",
        "selected" : false,
        "EdgeBetweenness" : 1510.42309444,
        "SUID" : 3619,
        "name" : "Q9VNI5 (pp) Q9VJR9",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q9VJR9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3618",
        "source" : "2140",
        "target" : "2130",
        "selected" : false,
        "EdgeBetweenness" : 1041.14716086,
        "SUID" : 3618,
        "name" : "Q9VNI5 (pp) P46824",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) P46824",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3617",
        "source" : "2140",
        "target" : "2129",
        "selected" : false,
        "EdgeBetweenness" : 2117.45578774,
        "SUID" : 3617,
        "name" : "Q9VNI5 (pp) P52654",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) P52654",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3616",
        "source" : "2140",
        "target" : "2161",
        "selected" : false,
        "EdgeBetweenness" : 1544.28449737,
        "SUID" : 3616,
        "name" : "Q9VNI5 (pp) Q8T3X9",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q8T3X9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3615",
        "source" : "2140",
        "target" : "2128",
        "selected" : false,
        "EdgeBetweenness" : 1005.55757319,
        "SUID" : 3615,
        "name" : "Q9VNI5 (pp) Q9VLF2",
        "interaction" : "pp",
        "shared_name" : "Q9VNI5 (pp) Q9VLF2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3614",
        "source" : "2136",
        "target" : "1754",
        "selected" : false,
        "EdgeBetweenness" : 1361.35525181,
        "SUID" : 3614,
        "name" : "P08182 (pp) Q9VAQ1",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VAQ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3613",
        "source" : "2136",
        "target" : "2095",
        "selected" : false,
        "EdgeBetweenness" : 1319.75419279,
        "SUID" : 3613,
        "name" : "P08182 (pp) Q9VXS3",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VXS3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3612",
        "source" : "2136",
        "target" : "1753",
        "selected" : false,
        "EdgeBetweenness" : 1672.58453095,
        "SUID" : 3612,
        "name" : "P08182 (pp) Q9VKQ3",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VKQ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3611",
        "source" : "2136",
        "target" : "2028",
        "selected" : false,
        "EdgeBetweenness" : 921.06389874,
        "SUID" : 3611,
        "name" : "P08182 (pp) Q9VTY7",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VTY7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3610",
        "source" : "2136",
        "target" : "1752",
        "selected" : false,
        "EdgeBetweenness" : 2230.37309101,
        "SUID" : 3610,
        "name" : "P08182 (pp) Q9VHT8",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VHT8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3609",
        "source" : "2136",
        "target" : "1751",
        "selected" : false,
        "EdgeBetweenness" : 2731.58416026,
        "SUID" : 3609,
        "name" : "P08182 (pp) Q9V3G9",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9V3G9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3608",
        "source" : "2136",
        "target" : "2027",
        "selected" : false,
        "EdgeBetweenness" : 921.06389874,
        "SUID" : 3608,
        "name" : "P08182 (pp) Q9W4Y8",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9W4Y8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3607",
        "source" : "2136",
        "target" : "1894",
        "selected" : false,
        "EdgeBetweenness" : 1130.60843746,
        "SUID" : 3607,
        "name" : "P08182 (pp) Q9VXS4",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VXS4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3606",
        "source" : "2136",
        "target" : "1750",
        "selected" : false,
        "EdgeBetweenness" : 2140.28076934,
        "SUID" : 3606,
        "name" : "P08182 (pp) Q9VKQ2",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VKQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3605",
        "source" : "2136",
        "target" : "2169",
        "selected" : false,
        "EdgeBetweenness" : 2362.5501938,
        "SUID" : 3605,
        "name" : "P08182 (pp) Q7K4X4",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q7K4X4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3604",
        "source" : "2136",
        "target" : "1749",
        "selected" : false,
        "EdgeBetweenness" : 1446.79315687,
        "SUID" : 3604,
        "name" : "P08182 (pp) P18432",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) P18432",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3603",
        "source" : "2136",
        "target" : "1989",
        "selected" : false,
        "EdgeBetweenness" : 1519.86562945,
        "SUID" : 3603,
        "name" : "P08182 (pp) Q9W4I4",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9W4I4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3602",
        "source" : "2136",
        "target" : "2088",
        "selected" : false,
        "EdgeBetweenness" : 4088.35343856,
        "SUID" : 3602,
        "name" : "P08182 (pp) Q9W3S4",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9W3S4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3601",
        "source" : "2136",
        "target" : "2032",
        "selected" : false,
        "EdgeBetweenness" : 921.06389874,
        "SUID" : 3601,
        "name" : "P08182 (pp) Q9VGR9",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VGR9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3600",
        "source" : "2136",
        "target" : "1874",
        "selected" : false,
        "EdgeBetweenness" : 2021.78921288,
        "SUID" : 3600,
        "name" : "P08182 (pp) Q9VK34",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q9VK34",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3599",
        "source" : "2136",
        "target" : "1858",
        "selected" : false,
        "EdgeBetweenness" : 2308.91656341,
        "SUID" : 3599,
        "name" : "P08182 (pp) Q05856",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q05856",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3598",
        "source" : "2136",
        "target" : "1748",
        "selected" : false,
        "EdgeBetweenness" : 5132.57602136,
        "SUID" : 3598,
        "name" : "P08182 (pp) Q8MLY8",
        "interaction" : "pp",
        "shared_name" : "P08182 (pp) Q8MLY8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3597",
        "source" : "2127",
        "target" : "2126",
        "selected" : false,
        "EdgeBetweenness" : 1500.57227883,
        "SUID" : 3597,
        "name" : "Q24311 (pp) P07183",
        "interaction" : "pp",
        "shared_name" : "Q24311 (pp) P07183",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3596",
        "source" : "2127",
        "target" : "2125",
        "selected" : false,
        "EdgeBetweenness" : 1398.11774448,
        "SUID" : 3596,
        "name" : "Q24311 (pp) Q9W200",
        "interaction" : "pp",
        "shared_name" : "Q24311 (pp) Q9W200",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3595",
        "source" : "2127",
        "target" : "2124",
        "selected" : false,
        "EdgeBetweenness" : 1580.60608684,
        "SUID" : 3595,
        "name" : "Q24311 (pp) Q9VPS5",
        "interaction" : "pp",
        "shared_name" : "Q24311 (pp) Q9VPS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3594",
        "source" : "2127",
        "target" : "2123",
        "selected" : false,
        "EdgeBetweenness" : 1032.75524082,
        "SUID" : 3594,
        "name" : "Q24311 (pp) Q9W5E1",
        "interaction" : "pp",
        "shared_name" : "Q24311 (pp) Q9W5E1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3593",
        "source" : "2127",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 2395.85107923,
        "SUID" : 3593,
        "name" : "Q24311 (pp) Q24564",
        "interaction" : "pp",
        "shared_name" : "Q24311 (pp) Q24564",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3592",
        "source" : "2127",
        "target" : "2122",
        "selected" : false,
        "EdgeBetweenness" : 2842.35915786,
        "SUID" : 3592,
        "name" : "Q24311 (pp) O77430",
        "interaction" : "pp",
        "shared_name" : "Q24311 (pp) O77430",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3591",
        "source" : "2123",
        "target" : "1953",
        "selected" : false,
        "EdgeBetweenness" : 830.26823483,
        "SUID" : 3591,
        "name" : "Q9W5E1 (pp) Q9W379",
        "interaction" : "pp",
        "shared_name" : "Q9W5E1 (pp) Q9W379",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3590",
        "source" : "2123",
        "target" : "1952",
        "selected" : false,
        "EdgeBetweenness" : 468.81563919,
        "SUID" : 3590,
        "name" : "Q9W5E1 (pp) Q9XTN4",
        "interaction" : "pp",
        "shared_name" : "Q9W5E1 (pp) Q9XTN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3589",
        "source" : "2122",
        "target" : "1741",
        "selected" : false,
        "EdgeBetweenness" : 1327.57919368,
        "SUID" : 3589,
        "name" : "O77430 (pp) Q9VM76",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VM76",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3588",
        "source" : "2122",
        "target" : "1800",
        "selected" : false,
        "EdgeBetweenness" : 1560.12483088,
        "SUID" : 3588,
        "name" : "O77430 (pp) Q9VIW8",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VIW8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3587",
        "source" : "2122",
        "target" : "1797",
        "selected" : false,
        "EdgeBetweenness" : 1560.12483088,
        "SUID" : 3587,
        "name" : "O77430 (pp) Q9VIK3",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VIK3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3586",
        "source" : "2122",
        "target" : "1740",
        "selected" : false,
        "EdgeBetweenness" : 1027.96345796,
        "SUID" : 3586,
        "name" : "O77430 (pp) Q7YZ95",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q7YZ95",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3585",
        "source" : "2122",
        "target" : "1739",
        "selected" : false,
        "EdgeBetweenness" : 789.03154753,
        "SUID" : 3585,
        "name" : "O77430 (pp) Q9VED4",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VED4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3584",
        "source" : "2122",
        "target" : "2033",
        "selected" : false,
        "EdgeBetweenness" : 1425.0433718,
        "SUID" : 3584,
        "name" : "O77430 (pp) Q9VFI7",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VFI7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3583",
        "source" : "2122",
        "target" : "1738",
        "selected" : false,
        "EdgeBetweenness" : 789.03154753,
        "SUID" : 3583,
        "name" : "O77430 (pp) Q9VKF2",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VKF2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3582",
        "source" : "2122",
        "target" : "1737",
        "selected" : false,
        "EdgeBetweenness" : 1586.82164814,
        "SUID" : 3582,
        "name" : "O77430 (pp) Q9Y165",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9Y165",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3581",
        "source" : "2122",
        "target" : "1808",
        "selected" : false,
        "EdgeBetweenness" : 3113.10605083,
        "SUID" : 3581,
        "name" : "O77430 (pp) Q9VDE3",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VDE3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3580",
        "source" : "2122",
        "target" : "1864",
        "selected" : false,
        "EdgeBetweenness" : 662.56656868,
        "SUID" : 3580,
        "name" : "O77430 (pp) Q95T64",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q95T64",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3579",
        "source" : "2122",
        "target" : "1863",
        "selected" : false,
        "EdgeBetweenness" : 662.56656868,
        "SUID" : 3579,
        "name" : "O77430 (pp) Q24337",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q24337",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3578",
        "source" : "2122",
        "target" : "1829",
        "selected" : false,
        "EdgeBetweenness" : 930.87746535,
        "SUID" : 3578,
        "name" : "O77430 (pp) Q9I7L0",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9I7L0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3577",
        "source" : "2122",
        "target" : "1836",
        "selected" : false,
        "EdgeBetweenness" : 741.0249339,
        "SUID" : 3577,
        "name" : "O77430 (pp) Q95U38",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q95U38",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3576",
        "source" : "2122",
        "target" : "1819",
        "selected" : false,
        "EdgeBetweenness" : 1178.45485744,
        "SUID" : 3576,
        "name" : "O77430 (pp) Q9W1V1",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9W1V1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3575",
        "source" : "2122",
        "target" : "1846",
        "selected" : false,
        "EdgeBetweenness" : 1698.95301757,
        "SUID" : 3575,
        "name" : "O77430 (pp) P09081",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) P09081",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3574",
        "source" : "2122",
        "target" : "1826",
        "selected" : false,
        "EdgeBetweenness" : 1157.10815814,
        "SUID" : 3574,
        "name" : "O77430 (pp) Q9VMN6",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VMN6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3573",
        "source" : "2122",
        "target" : "1835",
        "selected" : false,
        "EdgeBetweenness" : 662.56656868,
        "SUID" : 3573,
        "name" : "O77430 (pp) Q24134",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q24134",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3572",
        "source" : "2122",
        "target" : "1833",
        "selected" : false,
        "EdgeBetweenness" : 662.56656868,
        "SUID" : 3572,
        "name" : "O77430 (pp) Q9I7T8",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9I7T8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3571",
        "source" : "2122",
        "target" : "2133",
        "selected" : false,
        "EdgeBetweenness" : 2085.8843184,
        "SUID" : 3571,
        "name" : "O77430 (pp) P17886",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) P17886",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3570",
        "source" : "2122",
        "target" : "1736",
        "selected" : false,
        "EdgeBetweenness" : 1224.98643825,
        "SUID" : 3570,
        "name" : "O77430 (pp) P49762",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) P49762",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3569",
        "source" : "2122",
        "target" : "1735",
        "selected" : false,
        "EdgeBetweenness" : 1586.3399559,
        "SUID" : 3569,
        "name" : "O77430 (pp) Q0E8J0",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q0E8J0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3568",
        "source" : "2122",
        "target" : "1831",
        "selected" : false,
        "EdgeBetweenness" : 662.56656868,
        "SUID" : 3568,
        "name" : "O77430 (pp) Q9VDA0",
        "interaction" : "pp",
        "shared_name" : "O77430 (pp) Q9VDA0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3567",
        "source" : "2121",
        "target" : "2120",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3567,
        "name" : "Q9VP17 (pp) Q9VRX7",
        "interaction" : "pp",
        "shared_name" : "Q9VP17 (pp) Q9VRX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3566",
        "source" : "2119",
        "target" : "2118",
        "selected" : false,
        "EdgeBetweenness" : 638.52393848,
        "SUID" : 3566,
        "name" : "Q9VS34 (pp) Q8T3Y0",
        "interaction" : "pp",
        "shared_name" : "Q9VS34 (pp) Q8T3Y0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3565",
        "source" : "2119",
        "target" : "2117",
        "selected" : false,
        "EdgeBetweenness" : 800.47425873,
        "SUID" : 3565,
        "name" : "Q9VS34 (pp) Q9V3G6",
        "interaction" : "pp",
        "shared_name" : "Q9VS34 (pp) Q9V3G6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3564",
        "source" : "2119",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 1622.62017453,
        "SUID" : 3564,
        "name" : "Q9VS34 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "Q9VS34 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3563",
        "source" : "2119",
        "target" : "2115",
        "selected" : false,
        "EdgeBetweenness" : 804.40360522,
        "SUID" : 3563,
        "name" : "Q9VS34 (pp) Q9W0F5",
        "interaction" : "pp",
        "shared_name" : "Q9VS34 (pp) Q9W0F5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3562",
        "source" : "2114",
        "target" : "2113",
        "selected" : false,
        "EdgeBetweenness" : 1063.12199416,
        "SUID" : 3562,
        "name" : "Q9VJZ1 (pp) Q9VUQ5",
        "interaction" : "pp",
        "shared_name" : "Q9VJZ1 (pp) Q9VUQ5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3561",
        "source" : "2114",
        "target" : "2112",
        "selected" : false,
        "EdgeBetweenness" : 1864.9303761,
        "SUID" : 3561,
        "name" : "Q9VJZ1 (pp) Q9W4F9",
        "interaction" : "pp",
        "shared_name" : "Q9VJZ1 (pp) Q9W4F9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3560",
        "source" : "2113",
        "target" : "1655",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 3560,
        "name" : "Q9VUQ5 (pp) Q9I7H9",
        "interaction" : "pp",
        "shared_name" : "Q9VUQ5 (pp) Q9I7H9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3559",
        "source" : "2113",
        "target" : "1929",
        "selected" : false,
        "EdgeBetweenness" : 2467.43728131,
        "SUID" : 3559,
        "name" : "Q9VUQ5 (pp) Q9NFU0",
        "interaction" : "pp",
        "shared_name" : "Q9VUQ5 (pp) Q9NFU0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3558",
        "source" : "2113",
        "target" : "1654",
        "selected" : false,
        "EdgeBetweenness" : 1137.24182958,
        "SUID" : 3558,
        "name" : "Q9VUQ5 (pp) P19109",
        "interaction" : "pp",
        "shared_name" : "Q9VUQ5 (pp) P19109",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3557",
        "source" : "2113",
        "target" : "1653",
        "selected" : false,
        "EdgeBetweenness" : 2691.90278791,
        "SUID" : 3557,
        "name" : "Q9VUQ5 (pp) Q9VCU9",
        "interaction" : "pp",
        "shared_name" : "Q9VUQ5 (pp) Q9VCU9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3556",
        "source" : "2111",
        "target" : "2110",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3556,
        "name" : "Q9VP22 (pp) Q961D1",
        "interaction" : "pp",
        "shared_name" : "Q9VP22 (pp) Q961D1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3555",
        "source" : "2109",
        "target" : "2108",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3555,
        "name" : "Q9VXE3 (pp) O18334",
        "interaction" : "pp",
        "shared_name" : "Q9VXE3 (pp) O18334",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3554",
        "source" : "2107",
        "target" : "2106",
        "selected" : false,
        "EdgeBetweenness" : 934.37310034,
        "SUID" : 3554,
        "name" : "Q9V597 (pp) Q9VFU2",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9VFU2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3553",
        "source" : "2107",
        "target" : "2105",
        "selected" : false,
        "EdgeBetweenness" : 587.47079647,
        "SUID" : 3553,
        "name" : "Q9V597 (pp) Q9VR04",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9VR04",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3552",
        "source" : "2107",
        "target" : "2104",
        "selected" : false,
        "EdgeBetweenness" : 1380.44032573,
        "SUID" : 3552,
        "name" : "Q9V597 (pp) Q9W3J9",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9W3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3551",
        "source" : "2107",
        "target" : "2103",
        "selected" : false,
        "EdgeBetweenness" : 782.5919754,
        "SUID" : 3551,
        "name" : "Q9V597 (pp) Q9VA53",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9VA53",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3550",
        "source" : "2107",
        "target" : "2102",
        "selected" : false,
        "EdgeBetweenness" : 1041.60444495,
        "SUID" : 3550,
        "name" : "Q9V597 (pp) Q9V3F2",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9V3F2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3549",
        "source" : "2107",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 1720.61151583,
        "SUID" : 3549,
        "name" : "Q9V597 (pp) Q9VV44",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9VV44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3548",
        "source" : "2107",
        "target" : "2100",
        "selected" : false,
        "EdgeBetweenness" : 906.30271973,
        "SUID" : 3548,
        "name" : "Q9V597 (pp) Q9VRL7",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9VRL7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3547",
        "source" : "2107",
        "target" : "2163",
        "selected" : false,
        "EdgeBetweenness" : 1069.30215709,
        "SUID" : 3547,
        "name" : "Q9V597 (pp) Q9VAB8",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9VAB8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3546",
        "source" : "2107",
        "target" : "2099",
        "selected" : false,
        "EdgeBetweenness" : 1387.34747461,
        "SUID" : 3546,
        "name" : "Q9V597 (pp) Q29R10",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q29R10",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3545",
        "source" : "2107",
        "target" : "2159",
        "selected" : false,
        "EdgeBetweenness" : 1277.94292622,
        "SUID" : 3545,
        "name" : "Q9V597 (pp) Q0E9B7",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q0E9B7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3544",
        "source" : "2107",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 1395.62031855,
        "SUID" : 3544,
        "name" : "Q9V597 (pp) A1ZA92",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) A1ZA92",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3543",
        "source" : "2107",
        "target" : "2097",
        "selected" : false,
        "EdgeBetweenness" : 1030.55711899,
        "SUID" : 3543,
        "name" : "Q9V597 (pp) Q9VWE4",
        "interaction" : "pp",
        "shared_name" : "Q9V597 (pp) Q9VWE4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3542",
        "source" : "2096",
        "target" : "2095",
        "selected" : false,
        "EdgeBetweenness" : 581.57883634,
        "SUID" : 3542,
        "name" : "Q9V3Z1 (pp) Q9VXS3",
        "interaction" : "pp",
        "shared_name" : "Q9V3Z1 (pp) Q9VXS3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3541",
        "source" : "2096",
        "target" : "2094",
        "selected" : false,
        "EdgeBetweenness" : 558.41592971,
        "SUID" : 3541,
        "name" : "Q9V3Z1 (pp) Q9VR99",
        "interaction" : "pp",
        "shared_name" : "Q9V3Z1 (pp) Q9VR99",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3540",
        "source" : "2096",
        "target" : "2093",
        "selected" : false,
        "EdgeBetweenness" : 865.62689039,
        "SUID" : 3540,
        "name" : "Q9V3Z1 (pp) Q9VVN4",
        "interaction" : "pp",
        "shared_name" : "Q9V3Z1 (pp) Q9VVN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3539",
        "source" : "2096",
        "target" : "2092",
        "selected" : false,
        "EdgeBetweenness" : 1002.19844331,
        "SUID" : 3539,
        "name" : "Q9V3Z1 (pp) Q02748",
        "interaction" : "pp",
        "shared_name" : "Q9V3Z1 (pp) Q02748",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3538",
        "source" : "2092",
        "target" : "1692",
        "selected" : false,
        "EdgeBetweenness" : 2185.01891296,
        "SUID" : 3538,
        "name" : "Q02748 (pp) Q9VIT3",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9VIT3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3537",
        "source" : "2092",
        "target" : "1926",
        "selected" : false,
        "EdgeBetweenness" : 2195.34073302,
        "SUID" : 3537,
        "name" : "Q02748 (pp) Q9W290",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9W290",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3536",
        "source" : "2092",
        "target" : "2041",
        "selected" : false,
        "EdgeBetweenness" : 933.80966344,
        "SUID" : 3536,
        "name" : "Q02748 (pp) Q8T0I9",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q8T0I9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3535",
        "source" : "2092",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 2465.04751678,
        "SUID" : 3535,
        "name" : "Q02748 (pp) A1ZBG6",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) A1ZBG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3534",
        "source" : "2092",
        "target" : "1979",
        "selected" : false,
        "EdgeBetweenness" : 847.06939316,
        "SUID" : 3534,
        "name" : "Q02748 (pp) Q8IQI1",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q8IQI1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3533",
        "source" : "2092",
        "target" : "1978",
        "selected" : false,
        "EdgeBetweenness" : 692.4164913,
        "SUID" : 3533,
        "name" : "Q02748 (pp) Q9VTR2",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9VTR2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3532",
        "source" : "2092",
        "target" : "1674",
        "selected" : false,
        "EdgeBetweenness" : 1252.52323139,
        "SUID" : 3532,
        "name" : "Q02748 (pp) Q8IR79",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q8IR79",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3531",
        "source" : "2092",
        "target" : "1615",
        "selected" : false,
        "EdgeBetweenness" : 839.06431021,
        "SUID" : 3531,
        "name" : "Q02748 (pp) Q9VAV6",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9VAV6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3530",
        "source" : "2092",
        "target" : "1976",
        "selected" : false,
        "EdgeBetweenness" : 581.87472994,
        "SUID" : 3530,
        "name" : "Q02748 (pp) Q9VT02",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9VT02",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3529",
        "source" : "2092",
        "target" : "1974",
        "selected" : false,
        "EdgeBetweenness" : 1816.59104511,
        "SUID" : 3529,
        "name" : "Q02748 (pp) A1ZAC8",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) A1ZAC8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3528",
        "source" : "2092",
        "target" : "1536",
        "selected" : false,
        "EdgeBetweenness" : 1070.62347468,
        "SUID" : 3528,
        "name" : "Q02748 (pp) Q9V3M9",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9V3M9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3527",
        "source" : "2092",
        "target" : "1535",
        "selected" : false,
        "EdgeBetweenness" : 936.5335995,
        "SUID" : 3527,
        "name" : "Q02748 (pp) Q9VPY0",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9VPY0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3526",
        "source" : "2092",
        "target" : "1534",
        "selected" : false,
        "EdgeBetweenness" : 1197.34629376,
        "SUID" : 3526,
        "name" : "Q02748 (pp) Q9VSP8",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9VSP8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3525",
        "source" : "2092",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 1500.30159619,
        "SUID" : 3525,
        "name" : "Q02748 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3524",
        "source" : "2092",
        "target" : "1965",
        "selected" : false,
        "EdgeBetweenness" : 581.87472994,
        "SUID" : 3524,
        "name" : "Q02748 (pp) Q9W5X1",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q9W5X1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3523",
        "source" : "2092",
        "target" : "1533",
        "selected" : false,
        "EdgeBetweenness" : 1363.80980298,
        "SUID" : 3523,
        "name" : "Q02748 (pp) Q7KU88",
        "interaction" : "pp",
        "shared_name" : "Q02748 (pp) Q7KU88",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3522",
        "source" : "2091",
        "target" : "2090",
        "selected" : false,
        "EdgeBetweenness" : 1310.23936978,
        "SUID" : 3522,
        "name" : "P48809 (pp) Q9VWG6",
        "interaction" : "pp",
        "shared_name" : "P48809 (pp) Q9VWG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3521",
        "source" : "2091",
        "target" : "2089",
        "selected" : false,
        "EdgeBetweenness" : 4392.0,
        "SUID" : 3521,
        "name" : "P48809 (pp) Q8IRH5",
        "interaction" : "pp",
        "shared_name" : "P48809 (pp) Q8IRH5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3520",
        "source" : "2091",
        "target" : "2088",
        "selected" : false,
        "EdgeBetweenness" : 3721.09214283,
        "SUID" : 3520,
        "name" : "P48809 (pp) Q9W3S4",
        "interaction" : "pp",
        "shared_name" : "P48809 (pp) Q9W3S4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3519",
        "source" : "2091",
        "target" : "2087",
        "selected" : false,
        "EdgeBetweenness" : 1497.74756432,
        "SUID" : 3519,
        "name" : "P48809 (pp) Q8IP72",
        "interaction" : "pp",
        "shared_name" : "P48809 (pp) Q8IP72",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3518",
        "source" : "2091",
        "target" : "2086",
        "selected" : false,
        "EdgeBetweenness" : 4127.30090271,
        "SUID" : 3518,
        "name" : "P48809 (pp) O46036",
        "interaction" : "pp",
        "shared_name" : "P48809 (pp) O46036",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3517",
        "source" : "2091",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 1384.58741385,
        "SUID" : 3517,
        "name" : "P48809 (pp) P18106",
        "interaction" : "pp",
        "shared_name" : "P48809 (pp) P18106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3516",
        "source" : "2086",
        "target" : "1524",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 3516,
        "name" : "O46036 (pp) Q9W2E3",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q9W2E3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3515",
        "source" : "2086",
        "target" : "1939",
        "selected" : false,
        "EdgeBetweenness" : 2375.44823069,
        "SUID" : 3515,
        "name" : "O46036 (pp) P25932",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) P25932",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3514",
        "source" : "2086",
        "target" : "1848",
        "selected" : false,
        "EdgeBetweenness" : 3897.25529285,
        "SUID" : 3514,
        "name" : "O46036 (pp) Q7K0S9",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q7K0S9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3513",
        "source" : "2086",
        "target" : "1814",
        "selected" : false,
        "EdgeBetweenness" : 1495.0387466,
        "SUID" : 3513,
        "name" : "O46036 (pp) P10734",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) P10734",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3512",
        "source" : "2086",
        "target" : "1474",
        "selected" : false,
        "EdgeBetweenness" : 3697.57496194,
        "SUID" : 3512,
        "name" : "O46036 (pp) P39572",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) P39572",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3511",
        "source" : "2086",
        "target" : "1952",
        "selected" : false,
        "EdgeBetweenness" : 2137.44489732,
        "SUID" : 3511,
        "name" : "O46036 (pp) Q9XTN4",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q9XTN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3510",
        "source" : "2086",
        "target" : "1656",
        "selected" : false,
        "EdgeBetweenness" : 1653.37383628,
        "SUID" : 3510,
        "name" : "O46036 (pp) Q9W4V8",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q9W4V8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3509",
        "source" : "2086",
        "target" : "2124",
        "selected" : false,
        "EdgeBetweenness" : 2678.59018515,
        "SUID" : 3509,
        "name" : "O46036 (pp) Q9VPS5",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q9VPS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3508",
        "source" : "2086",
        "target" : "1919",
        "selected" : false,
        "EdgeBetweenness" : 2002.41662956,
        "SUID" : 3508,
        "name" : "O46036 (pp) Q960X8",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q960X8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3507",
        "source" : "2086",
        "target" : "1975",
        "selected" : false,
        "EdgeBetweenness" : 2161.27988179,
        "SUID" : 3507,
        "name" : "O46036 (pp) Q9VR29",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q9VR29",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3506",
        "source" : "2086",
        "target" : "2088",
        "selected" : false,
        "EdgeBetweenness" : 3555.39392853,
        "SUID" : 3506,
        "name" : "O46036 (pp) Q9W3S4",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q9W3S4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3505",
        "source" : "2086",
        "target" : "1927",
        "selected" : false,
        "EdgeBetweenness" : 4437.17958384,
        "SUID" : 3505,
        "name" : "O46036 (pp) P15330",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) P15330",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3504",
        "source" : "2086",
        "target" : "1995",
        "selected" : false,
        "EdgeBetweenness" : 2253.45718685,
        "SUID" : 3504,
        "name" : "O46036 (pp) Q9VVQ1",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q9VVQ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3503",
        "source" : "2086",
        "target" : "1735",
        "selected" : false,
        "EdgeBetweenness" : 1636.52965075,
        "SUID" : 3503,
        "name" : "O46036 (pp) Q0E8J0",
        "interaction" : "pp",
        "shared_name" : "O46036 (pp) Q0E8J0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3502",
        "source" : "2085",
        "target" : "1657",
        "selected" : false,
        "EdgeBetweenness" : 725.00387516,
        "SUID" : 3502,
        "name" : "P18106 (pp) Q9VJW5",
        "interaction" : "pp",
        "shared_name" : "P18106 (pp) Q9VJW5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3501",
        "source" : "2084",
        "target" : "2083",
        "selected" : false,
        "EdgeBetweenness" : 1253.39703661,
        "SUID" : 3501,
        "name" : "Q9VW37 (pp) Q7JYX5",
        "interaction" : "pp",
        "shared_name" : "Q9VW37 (pp) Q7JYX5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3500",
        "source" : "2084",
        "target" : "2082",
        "selected" : false,
        "EdgeBetweenness" : 2644.94930339,
        "SUID" : 3500,
        "name" : "Q9VW37 (pp) P23647",
        "interaction" : "pp",
        "shared_name" : "Q9VW37 (pp) P23647",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3499",
        "source" : "2081",
        "target" : "2172",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3499,
        "name" : "Q8MSV2 (pp) A1ZB61",
        "interaction" : "pp",
        "shared_name" : "Q8MSV2 (pp) A1ZB61",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3498",
        "source" : "2080",
        "target" : "2079",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3498,
        "name" : "Q9VRN1 (pp) Q9VHP1",
        "interaction" : "pp",
        "shared_name" : "Q9VRN1 (pp) Q9VHP1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3497",
        "source" : "2078",
        "target" : "2077",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3497,
        "name" : "Q8SY33 (pp) P21187",
        "interaction" : "pp",
        "shared_name" : "Q8SY33 (pp) P21187",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3496",
        "source" : "2077",
        "target" : "2042",
        "selected" : false,
        "EdgeBetweenness" : 830.58001967,
        "SUID" : 3496,
        "name" : "P21187 (pp) Q9VBD6",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q9VBD6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3495",
        "source" : "2077",
        "target" : "2041",
        "selected" : false,
        "EdgeBetweenness" : 771.09311749,
        "SUID" : 3495,
        "name" : "P21187 (pp) Q8T0I9",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q8T0I9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3494",
        "source" : "2077",
        "target" : "2040",
        "selected" : false,
        "EdgeBetweenness" : 1329.52845333,
        "SUID" : 3494,
        "name" : "P21187 (pp) Q9W1K2",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q9W1K2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3493",
        "source" : "2077",
        "target" : "2039",
        "selected" : false,
        "EdgeBetweenness" : 1983.55391462,
        "SUID" : 3493,
        "name" : "P21187 (pp) Q8SZP2",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q8SZP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3492",
        "source" : "2077",
        "target" : "2038",
        "selected" : false,
        "EdgeBetweenness" : 898.73448213,
        "SUID" : 3492,
        "name" : "P21187 (pp) Q9VI60",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q9VI60",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3491",
        "source" : "2077",
        "target" : "2037",
        "selected" : false,
        "EdgeBetweenness" : 975.26655805,
        "SUID" : 3491,
        "name" : "P21187 (pp) Q9VZ44",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q9VZ44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3490",
        "source" : "2077",
        "target" : "2100",
        "selected" : false,
        "EdgeBetweenness" : 887.29823413,
        "SUID" : 3490,
        "name" : "P21187 (pp) Q9VRL7",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q9VRL7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3489",
        "source" : "2077",
        "target" : "2036",
        "selected" : false,
        "EdgeBetweenness" : 1242.60110552,
        "SUID" : 3489,
        "name" : "P21187 (pp) Q9VVU4",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q9VVU4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3488",
        "source" : "2077",
        "target" : "2086",
        "selected" : false,
        "EdgeBetweenness" : 4509.80288091,
        "SUID" : 3488,
        "name" : "P21187 (pp) O46036",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) O46036",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3487",
        "source" : "2077",
        "target" : "2050",
        "selected" : false,
        "EdgeBetweenness" : 1170.37829786,
        "SUID" : 3487,
        "name" : "P21187 (pp) Q95RA9",
        "interaction" : "pp",
        "shared_name" : "P21187 (pp) Q95RA9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3486",
        "source" : "2076",
        "target" : "2075",
        "selected" : false,
        "EdgeBetweenness" : 91.17205725,
        "SUID" : 3486,
        "name" : "Q24472 (pp) Q24318",
        "interaction" : "pp",
        "shared_name" : "Q24472 (pp) Q24318",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3485",
        "source" : "2076",
        "target" : "2074",
        "selected" : false,
        "EdgeBetweenness" : 1775.23028585,
        "SUID" : 3485,
        "name" : "Q24472 (pp) O77051",
        "interaction" : "pp",
        "shared_name" : "Q24472 (pp) O77051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3484",
        "source" : "2076",
        "target" : "2073",
        "selected" : false,
        "EdgeBetweenness" : 466.34840803,
        "SUID" : 3484,
        "name" : "Q24472 (pp) Q27368",
        "interaction" : "pp",
        "shared_name" : "Q24472 (pp) Q27368",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3483",
        "source" : "2075",
        "target" : "2074",
        "selected" : false,
        "EdgeBetweenness" : 1632.51450792,
        "SUID" : 3483,
        "name" : "Q24318 (pp) O77051",
        "interaction" : "pp",
        "shared_name" : "Q24318 (pp) O77051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3482",
        "source" : "2073",
        "target" : "2075",
        "selected" : false,
        "EdgeBetweenness" : 777.44907123,
        "SUID" : 3482,
        "name" : "Q27368 (pp) Q24318",
        "interaction" : "pp",
        "shared_name" : "Q27368 (pp) Q24318",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3481",
        "source" : "2073",
        "target" : "2152",
        "selected" : false,
        "EdgeBetweenness" : 575.20668361,
        "SUID" : 3481,
        "name" : "Q27368 (pp) Q9VLJ8",
        "interaction" : "pp",
        "shared_name" : "Q27368 (pp) Q9VLJ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3480",
        "source" : "2072",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3480,
        "name" : "Q9TVM2 (pp) Q7KML2",
        "interaction" : "pp",
        "shared_name" : "Q9TVM2 (pp) Q7KML2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3479",
        "source" : "2070",
        "target" : "2138",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3479,
        "name" : "Q9VI20 (pp) Q9VCD5",
        "interaction" : "pp",
        "shared_name" : "Q9VI20 (pp) Q9VCD5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3478",
        "source" : "2069",
        "target" : "2068",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3478,
        "name" : "A1ZBE8 (pp) P46150",
        "interaction" : "pp",
        "shared_name" : "A1ZBE8 (pp) P46150",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3477",
        "source" : "2067",
        "target" : "2066",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3477,
        "name" : "Q9VE37 (pp) P40417",
        "interaction" : "pp",
        "shared_name" : "Q9VE37 (pp) P40417",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3476",
        "source" : "2065",
        "target" : "2124",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3476,
        "name" : "Q9VXR3 (pp) Q9VPS5",
        "interaction" : "pp",
        "shared_name" : "Q9VXR3 (pp) Q9VPS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3475",
        "source" : "2064",
        "target" : "2063",
        "selected" : false,
        "EdgeBetweenness" : 1000.06356641,
        "SUID" : 3475,
        "name" : "Q7K126 (pp) Q9VYA4",
        "interaction" : "pp",
        "shared_name" : "Q7K126 (pp) Q9VYA4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3474",
        "source" : "2064",
        "target" : "2062",
        "selected" : false,
        "EdgeBetweenness" : 2278.53955794,
        "SUID" : 3474,
        "name" : "Q7K126 (pp) Q9VAP2",
        "interaction" : "pp",
        "shared_name" : "Q7K126 (pp) Q9VAP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3473",
        "source" : "2064",
        "target" : "2061",
        "selected" : false,
        "EdgeBetweenness" : 875.73077454,
        "SUID" : 3473,
        "name" : "Q7K126 (pp) Q95RB1",
        "interaction" : "pp",
        "shared_name" : "Q7K126 (pp) Q95RB1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3472",
        "source" : "2064",
        "target" : "2060",
        "selected" : false,
        "EdgeBetweenness" : 1266.57026314,
        "SUID" : 3472,
        "name" : "Q7K126 (pp) P40798",
        "interaction" : "pp",
        "shared_name" : "Q7K126 (pp) P40798",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3471",
        "source" : "2059",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3471,
        "name" : "Q9VD51 (pp) Q9VM98",
        "interaction" : "pp",
        "shared_name" : "Q9VD51 (pp) Q9VM98",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3470",
        "source" : "2058",
        "target" : "2057",
        "selected" : false,
        "EdgeBetweenness" : 1352.70502701,
        "SUID" : 3470,
        "name" : "Q9V9W2 (pp) Q9W191",
        "interaction" : "pp",
        "shared_name" : "Q9V9W2 (pp) Q9W191",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3469",
        "source" : "2058",
        "target" : "2056",
        "selected" : false,
        "EdgeBetweenness" : 937.68309465,
        "SUID" : 3469,
        "name" : "Q9V9W2 (pp) Q9VPD8",
        "interaction" : "pp",
        "shared_name" : "Q9V9W2 (pp) Q9VPD8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3468",
        "source" : "2058",
        "target" : "2055",
        "selected" : false,
        "EdgeBetweenness" : 884.82254498,
        "SUID" : 3468,
        "name" : "Q9V9W2 (pp) Q9VP30",
        "interaction" : "pp",
        "shared_name" : "Q9V9W2 (pp) Q9VP30",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3467",
        "source" : "2058",
        "target" : "2054",
        "selected" : false,
        "EdgeBetweenness" : 684.30816978,
        "SUID" : 3467,
        "name" : "Q9V9W2 (pp) Q9VS80",
        "interaction" : "pp",
        "shared_name" : "Q9V9W2 (pp) Q9VS80",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3466",
        "source" : "2053",
        "target" : "2052",
        "selected" : false,
        "EdgeBetweenness" : 983.08359658,
        "SUID" : 3466,
        "name" : "P19889 (pp) P08570",
        "interaction" : "pp",
        "shared_name" : "P19889 (pp) P08570",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3465",
        "source" : "2053",
        "target" : "2051",
        "selected" : false,
        "EdgeBetweenness" : 1594.20802541,
        "SUID" : 3465,
        "name" : "P19889 (pp) Q9VF82",
        "interaction" : "pp",
        "shared_name" : "P19889 (pp) Q9VF82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3464",
        "source" : "2053",
        "target" : "2050",
        "selected" : false,
        "EdgeBetweenness" : 756.71946981,
        "SUID" : 3464,
        "name" : "P19889 (pp) Q95RA9",
        "interaction" : "pp",
        "shared_name" : "P19889 (pp) Q95RA9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3463",
        "source" : "2053",
        "target" : "2049",
        "selected" : false,
        "EdgeBetweenness" : 3011.87987728,
        "SUID" : 3463,
        "name" : "P19889 (pp) Q9VZF4",
        "interaction" : "pp",
        "shared_name" : "P19889 (pp) Q9VZF4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3462",
        "source" : "2049",
        "target" : "2178",
        "selected" : false,
        "EdgeBetweenness" : 3316.12805334,
        "SUID" : 3462,
        "name" : "Q9VZF4 (pp) Q8T0S6",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) Q8T0S6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3461",
        "source" : "2049",
        "target" : "2122",
        "selected" : false,
        "EdgeBetweenness" : 7651.31968288,
        "SUID" : 3461,
        "name" : "Q9VZF4 (pp) O77430",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) O77430",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3460",
        "source" : "2049",
        "target" : "1972",
        "selected" : false,
        "EdgeBetweenness" : 1683.41218163,
        "SUID" : 3460,
        "name" : "Q9VZF4 (pp) Q9VV38",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) Q9VV38",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3459",
        "source" : "2049",
        "target" : "1776",
        "selected" : false,
        "EdgeBetweenness" : 10193.47086802,
        "SUID" : 3459,
        "name" : "Q9VZF4 (pp) Q06559",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) Q06559",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3458",
        "source" : "2049",
        "target" : "1868",
        "selected" : false,
        "EdgeBetweenness" : 2495.13132054,
        "SUID" : 3458,
        "name" : "Q9VZF4 (pp) Q24117",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) Q24117",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3457",
        "source" : "2049",
        "target" : "1775",
        "selected" : false,
        "EdgeBetweenness" : 1400.47405665,
        "SUID" : 3457,
        "name" : "Q9VZF4 (pp) Q9VRX0",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) Q9VRX0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3456",
        "source" : "2049",
        "target" : "1774",
        "selected" : false,
        "EdgeBetweenness" : 2075.25250066,
        "SUID" : 3456,
        "name" : "Q9VZF4 (pp) Q8IR72",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) Q8IR72",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3455",
        "source" : "2049",
        "target" : "1773",
        "selected" : false,
        "EdgeBetweenness" : 2411.25796009,
        "SUID" : 3455,
        "name" : "Q9VZF4 (pp) P08985",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) P08985",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3454",
        "source" : "2049",
        "target" : "1772",
        "selected" : false,
        "EdgeBetweenness" : 5222.78734684,
        "SUID" : 3454,
        "name" : "Q9VZF4 (pp) P40320",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) P40320",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3453",
        "source" : "2049",
        "target" : "1771",
        "selected" : false,
        "EdgeBetweenness" : 5567.31287844,
        "SUID" : 3453,
        "name" : "Q9VZF4 (pp) P46223",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) P46223",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3452",
        "source" : "2049",
        "target" : "1770",
        "selected" : false,
        "EdgeBetweenness" : 3781.43231264,
        "SUID" : 3452,
        "name" : "Q9VZF4 (pp) P31009",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) P31009",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3451",
        "source" : "2049",
        "target" : "1769",
        "selected" : false,
        "EdgeBetweenness" : 2491.12258207,
        "SUID" : 3451,
        "name" : "Q9VZF4 (pp) Q9V3J8",
        "interaction" : "pp",
        "shared_name" : "Q9VZF4 (pp) Q9V3J8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3450",
        "source" : "2048",
        "target" : "2047",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3450,
        "name" : "Q8IRE5 (pp) Q9VLA2",
        "interaction" : "pp",
        "shared_name" : "Q8IRE5 (pp) Q9VLA2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3449",
        "source" : "2046",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3449,
        "name" : "Q9N6D7 (pp) Q9VQQ9",
        "interaction" : "pp",
        "shared_name" : "Q9N6D7 (pp) Q9VQQ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3448",
        "source" : "2045",
        "target" : "2044",
        "selected" : false,
        "EdgeBetweenness" : 724.80988227,
        "SUID" : 3448,
        "name" : "Q9V406 (pp) A1Z6I7",
        "interaction" : "pp",
        "shared_name" : "Q9V406 (pp) A1Z6I7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3447",
        "source" : "2045",
        "target" : "2043",
        "selected" : false,
        "EdgeBetweenness" : 1176.90444327,
        "SUID" : 3447,
        "name" : "Q9V406 (pp) O16011",
        "interaction" : "pp",
        "shared_name" : "Q9V406 (pp) O16011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3446",
        "source" : "2044",
        "target" : "1538",
        "selected" : false,
        "EdgeBetweenness" : 739.88966813,
        "SUID" : 3446,
        "name" : "A1Z6I7 (pp) Q867Z4",
        "interaction" : "pp",
        "shared_name" : "A1Z6I7 (pp) Q867Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3445",
        "source" : "2044",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 2269.40810428,
        "SUID" : 3445,
        "name" : "A1Z6I7 (pp) Q24564",
        "interaction" : "pp",
        "shared_name" : "A1Z6I7 (pp) Q24564",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3444",
        "source" : "2044",
        "target" : "1537",
        "selected" : false,
        "EdgeBetweenness" : 1015.57435821,
        "SUID" : 3444,
        "name" : "A1Z6I7 (pp) P20439",
        "interaction" : "pp",
        "shared_name" : "A1Z6I7 (pp) P20439",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3443",
        "source" : "2044",
        "target" : "1824",
        "selected" : false,
        "EdgeBetweenness" : 827.00400834,
        "SUID" : 3443,
        "name" : "A1Z6I7 (pp) Q9U3Z7",
        "interaction" : "pp",
        "shared_name" : "A1Z6I7 (pp) Q9U3Z7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3442",
        "source" : "2035",
        "target" : "2034",
        "selected" : false,
        "EdgeBetweenness" : 1640.54932186,
        "SUID" : 3442,
        "name" : "P54361 (pp) P27398",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) P27398",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3441",
        "source" : "2035",
        "target" : "2033",
        "selected" : false,
        "EdgeBetweenness" : 1842.02576025,
        "SUID" : 3441,
        "name" : "P54361 (pp) Q9VFI7",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VFI7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3440",
        "source" : "2035",
        "target" : "2032",
        "selected" : false,
        "EdgeBetweenness" : 1129.08448186,
        "SUID" : 3440,
        "name" : "P54361 (pp) Q9VGR9",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VGR9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3439",
        "source" : "2035",
        "target" : "2031",
        "selected" : false,
        "EdgeBetweenness" : 1110.97212743,
        "SUID" : 3439,
        "name" : "P54361 (pp) Q9VRV6",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VRV6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3438",
        "source" : "2035",
        "target" : "2030",
        "selected" : false,
        "EdgeBetweenness" : 2339.83352543,
        "SUID" : 3438,
        "name" : "P54361 (pp) P13008",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) P13008",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3437",
        "source" : "2035",
        "target" : "2029",
        "selected" : false,
        "EdgeBetweenness" : 1838.62399164,
        "SUID" : 3437,
        "name" : "P54361 (pp) Q8SXP8",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q8SXP8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3436",
        "source" : "2035",
        "target" : "2156",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 3436,
        "name" : "P54361 (pp) Q24133",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q24133",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3435",
        "source" : "2035",
        "target" : "2028",
        "selected" : false,
        "EdgeBetweenness" : 1129.08448186,
        "SUID" : 3435,
        "name" : "P54361 (pp) Q9VTY7",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VTY7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3434",
        "source" : "2035",
        "target" : "2027",
        "selected" : false,
        "EdgeBetweenness" : 1129.08448186,
        "SUID" : 3434,
        "name" : "P54361 (pp) Q9W4Y8",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9W4Y8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3433",
        "source" : "2035",
        "target" : "2026",
        "selected" : false,
        "EdgeBetweenness" : 1327.87422027,
        "SUID" : 3433,
        "name" : "P54361 (pp) P07182",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) P07182",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3432",
        "source" : "2035",
        "target" : "2025",
        "selected" : false,
        "EdgeBetweenness" : 2333.55455039,
        "SUID" : 3432,
        "name" : "P54361 (pp) Q9VR24",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VR24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3431",
        "source" : "2035",
        "target" : "2024",
        "selected" : false,
        "EdgeBetweenness" : 1495.60574207,
        "SUID" : 3431,
        "name" : "P54361 (pp) A1Z9C2",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) A1Z9C2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3430",
        "source" : "2035",
        "target" : "2023",
        "selected" : false,
        "EdgeBetweenness" : 4594.11102385,
        "SUID" : 3430,
        "name" : "P54361 (pp) P19538",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) P19538",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3429",
        "source" : "2035",
        "target" : "2022",
        "selected" : false,
        "EdgeBetweenness" : 3184.37106369,
        "SUID" : 3429,
        "name" : "P54361 (pp) P20354",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) P20354",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3428",
        "source" : "2035",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 3758.47410603,
        "SUID" : 3428,
        "name" : "P54361 (pp) A1Z6E0",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) A1Z6E0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3427",
        "source" : "2035",
        "target" : "2088",
        "selected" : false,
        "EdgeBetweenness" : 3983.73648868,
        "SUID" : 3427,
        "name" : "P54361 (pp) Q9W3S4",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9W3S4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3426",
        "source" : "2035",
        "target" : "2020",
        "selected" : false,
        "EdgeBetweenness" : 1386.83442703,
        "SUID" : 3426,
        "name" : "P54361 (pp) Q9VV49",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VV49",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3425",
        "source" : "2035",
        "target" : "2019",
        "selected" : false,
        "EdgeBetweenness" : 1473.03787905,
        "SUID" : 3425,
        "name" : "P54361 (pp) Q9VVL6",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VVL6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3424",
        "source" : "2035",
        "target" : "2018",
        "selected" : false,
        "EdgeBetweenness" : 1909.71038467,
        "SUID" : 3424,
        "name" : "P54361 (pp) Q9VWQ2",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VWQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3423",
        "source" : "2035",
        "target" : "2017",
        "selected" : false,
        "EdgeBetweenness" : 2752.50603724,
        "SUID" : 3423,
        "name" : "P54361 (pp) Q9VS82",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VS82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3422",
        "source" : "2035",
        "target" : "2016",
        "selected" : false,
        "EdgeBetweenness" : 3173.44274363,
        "SUID" : 3422,
        "name" : "P54361 (pp) Q8T3W6",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q8T3W6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3421",
        "source" : "2035",
        "target" : "2099",
        "selected" : false,
        "EdgeBetweenness" : 2363.83453816,
        "SUID" : 3421,
        "name" : "P54361 (pp) Q29R10",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q29R10",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3420",
        "source" : "2035",
        "target" : "2015",
        "selected" : false,
        "EdgeBetweenness" : 1265.85547531,
        "SUID" : 3420,
        "name" : "P54361 (pp) Q9VHA4",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VHA4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3419",
        "source" : "2035",
        "target" : "2120",
        "selected" : false,
        "EdgeBetweenness" : 4113.34281235,
        "SUID" : 3419,
        "name" : "P54361 (pp) Q9VRX7",
        "interaction" : "pp",
        "shared_name" : "P54361 (pp) Q9VRX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3418",
        "source" : "2023",
        "target" : "2082",
        "selected" : false,
        "EdgeBetweenness" : 3576.86167697,
        "SUID" : 3418,
        "name" : "P19538 (pp) P23647",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) P23647",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3417",
        "source" : "2023",
        "target" : "1822",
        "selected" : false,
        "EdgeBetweenness" : 1139.19218781,
        "SUID" : 3417,
        "name" : "P19538 (pp) Q9VFF0",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) Q9VFF0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3416",
        "source" : "2023",
        "target" : "1821",
        "selected" : false,
        "EdgeBetweenness" : 1168.74716655,
        "SUID" : 3416,
        "name" : "P19538 (pp) Q9W0H1",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) Q9W0H1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3415",
        "source" : "2023",
        "target" : "1844",
        "selected" : false,
        "EdgeBetweenness" : 2139.31223302,
        "SUID" : 3415,
        "name" : "P19538 (pp) Q9NGC3",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) Q9NGC3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3414",
        "source" : "2023",
        "target" : "1820",
        "selected" : false,
        "EdgeBetweenness" : 959.24447462,
        "SUID" : 3414,
        "name" : "P19538 (pp) Q7KMM4",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) Q7KMM4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3413",
        "source" : "2023",
        "target" : "1819",
        "selected" : false,
        "EdgeBetweenness" : 1324.96271238,
        "SUID" : 3413,
        "name" : "P19538 (pp) Q9W1V1",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) Q9W1V1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3412",
        "source" : "2023",
        "target" : "1818",
        "selected" : false,
        "EdgeBetweenness" : 1139.19218781,
        "SUID" : 3412,
        "name" : "P19538 (pp) P29742",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) P29742",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3411",
        "source" : "2023",
        "target" : "2023",
        "selected" : false,
        "SUID" : 3411,
        "name" : "P19538 (pp) P19538",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) P19538",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3410",
        "source" : "2023",
        "target" : "1817",
        "selected" : false,
        "EdgeBetweenness" : 1474.97295259,
        "SUID" : 3410,
        "name" : "P19538 (pp) Q9U8L5",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) Q9U8L5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3409",
        "source" : "2023",
        "target" : "1816",
        "selected" : false,
        "EdgeBetweenness" : 1840.59594879,
        "SUID" : 3409,
        "name" : "P19538 (pp) A1ZAX1",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) A1ZAX1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3408",
        "source" : "2023",
        "target" : "1907",
        "selected" : false,
        "EdgeBetweenness" : 1146.5643857,
        "SUID" : 3408,
        "name" : "P19538 (pp) Q9VJS8",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) Q9VJS8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3407",
        "source" : "2023",
        "target" : "1815",
        "selected" : false,
        "EdgeBetweenness" : 3575.592974,
        "SUID" : 3407,
        "name" : "P19538 (pp) P33244",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) P33244",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3406",
        "source" : "2023",
        "target" : "1814",
        "selected" : false,
        "EdgeBetweenness" : 1619.20492487,
        "SUID" : 3406,
        "name" : "P19538 (pp) P10734",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) P10734",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3405",
        "source" : "2023",
        "target" : "1813",
        "selected" : false,
        "EdgeBetweenness" : 1212.69299961,
        "SUID" : 3405,
        "name" : "P19538 (pp) P22816",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) P22816",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3404",
        "source" : "2023",
        "target" : "1812",
        "selected" : false,
        "EdgeBetweenness" : 1112.38929003,
        "SUID" : 3404,
        "name" : "P19538 (pp) O46106",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) O46106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3403",
        "source" : "2023",
        "target" : "1811",
        "selected" : false,
        "EdgeBetweenness" : 1790.94252557,
        "SUID" : 3403,
        "name" : "P19538 (pp) Q7KTX8",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) Q7KTX8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3402",
        "source" : "2023",
        "target" : "1810",
        "selected" : false,
        "EdgeBetweenness" : 1359.13374332,
        "SUID" : 3402,
        "name" : "P19538 (pp) P54367",
        "interaction" : "pp",
        "shared_name" : "P19538 (pp) P54367",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3401",
        "source" : "2017",
        "target" : "2000",
        "selected" : false,
        "EdgeBetweenness" : 911.00176082,
        "SUID" : 3401,
        "name" : "Q9VS82 (pp) Q02427",
        "interaction" : "pp",
        "shared_name" : "Q9VS82 (pp) Q02427",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3400",
        "source" : "2017",
        "target" : "1999",
        "selected" : false,
        "EdgeBetweenness" : 683.57371662,
        "SUID" : 3400,
        "name" : "Q9VS82 (pp) O61231",
        "interaction" : "pp",
        "shared_name" : "Q9VS82 (pp) O61231",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3399",
        "source" : "2017",
        "target" : "2075",
        "selected" : false,
        "EdgeBetweenness" : 974.47661763,
        "SUID" : 3399,
        "name" : "Q9VS82 (pp) Q24318",
        "interaction" : "pp",
        "shared_name" : "Q9VS82 (pp) Q24318",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3398",
        "source" : "2017",
        "target" : "1998",
        "selected" : false,
        "EdgeBetweenness" : 1033.52422676,
        "SUID" : 3398,
        "name" : "Q9VS82 (pp) Q7JXC4",
        "interaction" : "pp",
        "shared_name" : "Q9VS82 (pp) Q7JXC4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3397",
        "source" : "2014",
        "target" : "2013",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3397,
        "name" : "Q8MMC4 (pp) Q9VGC7",
        "interaction" : "pp",
        "shared_name" : "Q8MMC4 (pp) Q9VGC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3396",
        "source" : "2012",
        "target" : "2011",
        "selected" : false,
        "EdgeBetweenness" : 3950.03182408,
        "SUID" : 3396,
        "name" : "Q9VL06 (pp) P08099",
        "interaction" : "pp",
        "shared_name" : "Q9VL06 (pp) P08099",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3395",
        "source" : "2012",
        "target" : "2010",
        "selected" : false,
        "EdgeBetweenness" : 863.09472112,
        "SUID" : 3395,
        "name" : "Q9VL06 (pp) Q9VIZ1",
        "interaction" : "pp",
        "shared_name" : "Q9VL06 (pp) Q9VIZ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3394",
        "source" : "2012",
        "target" : "2009",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 3394,
        "name" : "Q9VL06 (pp) O76460",
        "interaction" : "pp",
        "shared_name" : "Q9VL06 (pp) O76460",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3393",
        "source" : "2008",
        "target" : "2007",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3393,
        "name" : "O96989 (pp) Q9VTU3",
        "interaction" : "pp",
        "shared_name" : "O96989 (pp) Q9VTU3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3392",
        "source" : "2006",
        "target" : "2005",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3392,
        "name" : "Q0E965 (pp) Q9VDA2",
        "interaction" : "pp",
        "shared_name" : "Q0E965 (pp) Q9VDA2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3391",
        "source" : "2004",
        "target" : "2118",
        "selected" : false,
        "EdgeBetweenness" : 1422.8177941,
        "SUID" : 3391,
        "name" : "P41094 (pp) Q8T3Y0",
        "interaction" : "pp",
        "shared_name" : "P41094 (pp) Q8T3Y0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3390",
        "source" : "2004",
        "target" : "2003",
        "selected" : false,
        "EdgeBetweenness" : 1172.99471202,
        "SUID" : 3390,
        "name" : "P41094 (pp) Q6NR30",
        "interaction" : "pp",
        "shared_name" : "P41094 (pp) Q6NR30",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3389",
        "source" : "2004",
        "target" : "2002",
        "selected" : false,
        "EdgeBetweenness" : 1433.52095542,
        "SUID" : 3389,
        "name" : "P41094 (pp) P52295",
        "interaction" : "pp",
        "shared_name" : "P41094 (pp) P52295",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3388",
        "source" : "2004",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 1859.81377899,
        "SUID" : 3388,
        "name" : "P41094 (pp) Q7KML2",
        "interaction" : "pp",
        "shared_name" : "P41094 (pp) Q7KML2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3387",
        "source" : "2004",
        "target" : "2001",
        "selected" : false,
        "EdgeBetweenness" : 1474.41459038,
        "SUID" : 3387,
        "name" : "P41094 (pp) Q8MLW7",
        "interaction" : "pp",
        "shared_name" : "P41094 (pp) Q8MLW7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3386",
        "source" : "1999",
        "target" : "1991",
        "selected" : false,
        "EdgeBetweenness" : 695.4778199,
        "SUID" : 3386,
        "name" : "O61231 (pp) Q9W5C2",
        "interaction" : "pp",
        "shared_name" : "O61231 (pp) Q9W5C2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3385",
        "source" : "1999",
        "target" : "1883",
        "selected" : false,
        "EdgeBetweenness" : 513.15165345,
        "SUID" : 3385,
        "name" : "O61231 (pp) Q01644",
        "interaction" : "pp",
        "shared_name" : "O61231 (pp) Q01644",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3384",
        "source" : "1999",
        "target" : "1587",
        "selected" : false,
        "EdgeBetweenness" : 443.53007128,
        "SUID" : 3384,
        "name" : "O61231 (pp) Q9W328",
        "interaction" : "pp",
        "shared_name" : "O61231 (pp) Q9W328",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3383",
        "source" : "1999",
        "target" : "2099",
        "selected" : false,
        "EdgeBetweenness" : 779.5349256,
        "SUID" : 3383,
        "name" : "O61231 (pp) Q29R10",
        "interaction" : "pp",
        "shared_name" : "O61231 (pp) Q29R10",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3382",
        "source" : "1997",
        "target" : "2125",
        "selected" : false,
        "EdgeBetweenness" : 602.56026438,
        "SUID" : 3382,
        "name" : "Q7K4Y0 (pp) Q9W200",
        "interaction" : "pp",
        "shared_name" : "Q7K4Y0 (pp) Q9W200",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3381",
        "source" : "1997",
        "target" : "1996",
        "selected" : false,
        "EdgeBetweenness" : 828.9898741,
        "SUID" : 3381,
        "name" : "Q7K4Y0 (pp) A1Z9U0",
        "interaction" : "pp",
        "shared_name" : "Q7K4Y0 (pp) A1Z9U0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3380",
        "source" : "1997",
        "target" : "1995",
        "selected" : false,
        "EdgeBetweenness" : 1055.52342391,
        "SUID" : 3380,
        "name" : "Q7K4Y0 (pp) Q9VVQ1",
        "interaction" : "pp",
        "shared_name" : "Q7K4Y0 (pp) Q9VVQ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3379",
        "source" : "1997",
        "target" : "1994",
        "selected" : false,
        "EdgeBetweenness" : 1213.75196033,
        "SUID" : 3379,
        "name" : "Q7K4Y0 (pp) A1Z7K9",
        "interaction" : "pp",
        "shared_name" : "Q7K4Y0 (pp) A1Z7K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3378",
        "source" : "1997",
        "target" : "1993",
        "selected" : false,
        "EdgeBetweenness" : 975.4390517,
        "SUID" : 3378,
        "name" : "Q7K4Y0 (pp) Q9VFW5",
        "interaction" : "pp",
        "shared_name" : "Q7K4Y0 (pp) Q9VFW5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3377",
        "source" : "1992",
        "target" : "1991",
        "selected" : false,
        "EdgeBetweenness" : 1338.24883287,
        "SUID" : 3377,
        "name" : "Q04499 (pp) Q9W5C2",
        "interaction" : "pp",
        "shared_name" : "Q04499 (pp) Q9W5C2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3376",
        "source" : "1992",
        "target" : "2094",
        "selected" : false,
        "EdgeBetweenness" : 1099.06221204,
        "SUID" : 3376,
        "name" : "Q04499 (pp) Q9VR99",
        "interaction" : "pp",
        "shared_name" : "Q04499 (pp) Q9VR99",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3375",
        "source" : "1992",
        "target" : "1990",
        "selected" : false,
        "EdgeBetweenness" : 3485.88158391,
        "SUID" : 3375,
        "name" : "Q04499 (pp) Q9W5R8",
        "interaction" : "pp",
        "shared_name" : "Q04499 (pp) Q9W5R8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3374",
        "source" : "1992",
        "target" : "1989",
        "selected" : false,
        "EdgeBetweenness" : 769.28157026,
        "SUID" : 3374,
        "name" : "Q04499 (pp) Q9W4I4",
        "interaction" : "pp",
        "shared_name" : "Q04499 (pp) Q9W4I4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3373",
        "source" : "1992",
        "target" : "1988",
        "selected" : false,
        "EdgeBetweenness" : 1008.7537847,
        "SUID" : 3373,
        "name" : "Q04499 (pp) Q9VK57",
        "interaction" : "pp",
        "shared_name" : "Q04499 (pp) Q9VK57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3372",
        "source" : "1992",
        "target" : "1987",
        "selected" : false,
        "EdgeBetweenness" : 2731.70957146,
        "SUID" : 3372,
        "name" : "Q04499 (pp) Q03017",
        "interaction" : "pp",
        "shared_name" : "Q04499 (pp) Q03017",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3371",
        "source" : "1992",
        "target" : "1986",
        "selected" : false,
        "EdgeBetweenness" : 1359.55498134,
        "SUID" : 3371,
        "name" : "Q04499 (pp) Q7K0L7",
        "interaction" : "pp",
        "shared_name" : "Q04499 (pp) Q7K0L7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3370",
        "source" : "1990",
        "target" : "1688",
        "selected" : false,
        "EdgeBetweenness" : 2481.62983797,
        "SUID" : 3370,
        "name" : "Q9W5R8 (pp) Q7JX82",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q7JX82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3369",
        "source" : "1990",
        "target" : "1961",
        "selected" : false,
        "EdgeBetweenness" : 5525.98889063,
        "SUID" : 3369,
        "name" : "Q9W5R8 (pp) P13060",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) P13060",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3368",
        "source" : "1990",
        "target" : "1984",
        "selected" : false,
        "EdgeBetweenness" : 1897.00427162,
        "SUID" : 3368,
        "name" : "Q9W5R8 (pp) Q9VI89",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9VI89",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3367",
        "source" : "1990",
        "target" : "1687",
        "selected" : false,
        "EdgeBetweenness" : 1789.72942817,
        "SUID" : 3367,
        "name" : "Q9W5R8 (pp) Q9W4K1",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9W4K1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3366",
        "source" : "1990",
        "target" : "1850",
        "selected" : false,
        "EdgeBetweenness" : 2845.8819683,
        "SUID" : 3366,
        "name" : "Q9W5R8 (pp) Q95TJ9",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q95TJ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3365",
        "source" : "1990",
        "target" : "1794",
        "selected" : false,
        "EdgeBetweenness" : 1546.19774602,
        "SUID" : 3365,
        "name" : "Q9W5R8 (pp) Q9VZF0",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9VZF0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3364",
        "source" : "1990",
        "target" : "1820",
        "selected" : false,
        "EdgeBetweenness" : 1242.65506023,
        "SUID" : 3364,
        "name" : "Q9W5R8 (pp) Q7KMM4",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q7KMM4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3363",
        "source" : "1990",
        "target" : "1721",
        "selected" : false,
        "EdgeBetweenness" : 1488.94362952,
        "SUID" : 3363,
        "name" : "Q9W5R8 (pp) Q9VGI4",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9VGI4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3362",
        "source" : "1990",
        "target" : "1899",
        "selected" : false,
        "EdgeBetweenness" : 1692.49668,
        "SUID" : 3362,
        "name" : "Q9W5R8 (pp) Q9I7M1",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9I7M1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3361",
        "source" : "1990",
        "target" : "1812",
        "selected" : false,
        "EdgeBetweenness" : 1395.77419516,
        "SUID" : 3361,
        "name" : "Q9W5R8 (pp) O46106",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) O46106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3360",
        "source" : "1990",
        "target" : "1686",
        "selected" : false,
        "EdgeBetweenness" : 1501.58021603,
        "SUID" : 3360,
        "name" : "Q9W5R8 (pp) Q9W4P5",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9W4P5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3359",
        "source" : "1990",
        "target" : "1685",
        "selected" : false,
        "EdgeBetweenness" : 2485.2483748,
        "SUID" : 3359,
        "name" : "Q9W5R8 (pp) Q8IH18",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q8IH18",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3358",
        "source" : "1990",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 3960.94779551,
        "SUID" : 3358,
        "name" : "Q9W5R8 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3357",
        "source" : "1990",
        "target" : "2151",
        "selected" : false,
        "EdgeBetweenness" : 3131.19390129,
        "SUID" : 3357,
        "name" : "Q9W5R8 (pp) Q02361",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q02361",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3356",
        "source" : "1990",
        "target" : "1971",
        "selected" : false,
        "EdgeBetweenness" : 3283.42412094,
        "SUID" : 3356,
        "name" : "Q9W5R8 (pp) Q9VBP2",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9VBP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3355",
        "source" : "1990",
        "target" : "1684",
        "selected" : false,
        "EdgeBetweenness" : 1626.32403365,
        "SUID" : 3355,
        "name" : "Q9W5R8 (pp) Q9VLS5",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9VLS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3354",
        "source" : "1990",
        "target" : "1683",
        "selected" : false,
        "EdgeBetweenness" : 1653.70008109,
        "SUID" : 3354,
        "name" : "Q9W5R8 (pp) Q9W0Y8",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9W0Y8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3353",
        "source" : "1990",
        "target" : "2128",
        "selected" : false,
        "EdgeBetweenness" : 1488.23308851,
        "SUID" : 3353,
        "name" : "Q9W5R8 (pp) Q9VLF2",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9VLF2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3352",
        "source" : "1990",
        "target" : "1725",
        "selected" : false,
        "EdgeBetweenness" : 1949.22652671,
        "SUID" : 3352,
        "name" : "Q9W5R8 (pp) Q9VHM3",
        "interaction" : "pp",
        "shared_name" : "Q9W5R8 (pp) Q9VHM3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3351",
        "source" : "1987",
        "target" : "2090",
        "selected" : false,
        "EdgeBetweenness" : 2028.43787935,
        "SUID" : 3351,
        "name" : "Q03017 (pp) Q9VWG6",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q9VWG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3350",
        "source" : "1987",
        "target" : "1930",
        "selected" : false,
        "EdgeBetweenness" : 1457.08671494,
        "SUID" : 3350,
        "name" : "Q03017 (pp) Q9VNK8",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q9VNK8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3349",
        "source" : "1987",
        "target" : "1929",
        "selected" : false,
        "EdgeBetweenness" : 3161.65690573,
        "SUID" : 3349,
        "name" : "Q03017 (pp) Q9NFU0",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q9NFU0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3348",
        "source" : "1987",
        "target" : "1928",
        "selected" : false,
        "EdgeBetweenness" : 2066.77402568,
        "SUID" : 3348,
        "name" : "Q03017 (pp) A1Z9I0",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) A1Z9I0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3347",
        "source" : "1987",
        "target" : "1927",
        "selected" : false,
        "EdgeBetweenness" : 3099.8330259,
        "SUID" : 3347,
        "name" : "Q03017 (pp) P15330",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) P15330",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3346",
        "source" : "1987",
        "target" : "1926",
        "selected" : false,
        "EdgeBetweenness" : 2041.86880221,
        "SUID" : 3346,
        "name" : "Q03017 (pp) Q9W290",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q9W290",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3345",
        "source" : "1987",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 3635.62279849,
        "SUID" : 3345,
        "name" : "Q03017 (pp) Q24564",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q24564",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3344",
        "source" : "1987",
        "target" : "1925",
        "selected" : false,
        "EdgeBetweenness" : 1691.42707026,
        "SUID" : 3344,
        "name" : "Q03017 (pp) Q9VQK1",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q9VQK1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3343",
        "source" : "1987",
        "target" : "1924",
        "selected" : false,
        "EdgeBetweenness" : 1616.35914437,
        "SUID" : 3343,
        "name" : "Q03017 (pp) P54623",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) P54623",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3342",
        "source" : "1987",
        "target" : "1923",
        "selected" : false,
        "EdgeBetweenness" : 1047.71893116,
        "SUID" : 3342,
        "name" : "Q03017 (pp) Q9XYW6",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q9XYW6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3341",
        "source" : "1987",
        "target" : "1922",
        "selected" : false,
        "EdgeBetweenness" : 1397.29046027,
        "SUID" : 3341,
        "name" : "Q03017 (pp) Q8IQB4",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q8IQB4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3340",
        "source" : "1987",
        "target" : "1921",
        "selected" : false,
        "EdgeBetweenness" : 1747.56689622,
        "SUID" : 3340,
        "name" : "Q03017 (pp) Q9VTP5",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q9VTP5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3339",
        "source" : "1987",
        "target" : "1920",
        "selected" : false,
        "EdgeBetweenness" : 3486.97965881,
        "SUID" : 3339,
        "name" : "Q03017 (pp) Q9VFP5",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q9VFP5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3338",
        "source" : "1987",
        "target" : "1919",
        "selected" : false,
        "EdgeBetweenness" : 2995.32787762,
        "SUID" : 3338,
        "name" : "Q03017 (pp) Q960X8",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) Q960X8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3337",
        "source" : "1987",
        "target" : "1918",
        "selected" : false,
        "EdgeBetweenness" : 2978.51792703,
        "SUID" : 3337,
        "name" : "Q03017 (pp) P08181",
        "interaction" : "pp",
        "shared_name" : "Q03017 (pp) P08181",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3336",
        "source" : "1985",
        "target" : "1984",
        "selected" : false,
        "EdgeBetweenness" : 1694.56622505,
        "SUID" : 3336,
        "name" : "O16797 (pp) Q9VI89",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VI89",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3335",
        "source" : "1985",
        "target" : "1983",
        "selected" : false,
        "EdgeBetweenness" : 1477.03222817,
        "SUID" : 3335,
        "name" : "O16797 (pp) Q9VU72",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VU72",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3334",
        "source" : "1985",
        "target" : "1982",
        "selected" : false,
        "EdgeBetweenness" : 1317.15693742,
        "SUID" : 3334,
        "name" : "O16797 (pp) Q9VMA3",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VMA3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3333",
        "source" : "1985",
        "target" : "2041",
        "selected" : false,
        "EdgeBetweenness" : 1184.17215054,
        "SUID" : 3333,
        "name" : "O16797 (pp) Q8T0I9",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q8T0I9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3332",
        "source" : "1985",
        "target" : "1991",
        "selected" : false,
        "EdgeBetweenness" : 1898.91768191,
        "SUID" : 3332,
        "name" : "O16797 (pp) Q9W5C2",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9W5C2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3331",
        "source" : "1985",
        "target" : "2037",
        "selected" : false,
        "EdgeBetweenness" : 2255.92889173,
        "SUID" : 3331,
        "name" : "O16797 (pp) Q9VZ44",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VZ44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3330",
        "source" : "1985",
        "target" : "1981",
        "selected" : false,
        "EdgeBetweenness" : 1281.50746425,
        "SUID" : 3330,
        "name" : "O16797 (pp) Q9VUJ0",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VUJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3329",
        "source" : "1985",
        "target" : "1980",
        "selected" : false,
        "EdgeBetweenness" : 2903.89136665,
        "SUID" : 3329,
        "name" : "O16797 (pp) Q9VIY9",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VIY9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3328",
        "source" : "1985",
        "target" : "1979",
        "selected" : false,
        "EdgeBetweenness" : 1434.76509991,
        "SUID" : 3328,
        "name" : "O16797 (pp) Q8IQI1",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q8IQI1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3327",
        "source" : "1985",
        "target" : "1978",
        "selected" : false,
        "EdgeBetweenness" : 1062.47324253,
        "SUID" : 3327,
        "name" : "O16797 (pp) Q9VTR2",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VTR2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3326",
        "source" : "1985",
        "target" : "2104",
        "selected" : false,
        "EdgeBetweenness" : 1949.48365631,
        "SUID" : 3326,
        "name" : "O16797 (pp) Q9W3J9",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9W3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3325",
        "source" : "1985",
        "target" : "1977",
        "selected" : false,
        "EdgeBetweenness" : 3755.12568358,
        "SUID" : 3325,
        "name" : "O16797 (pp) Q9VZ45",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VZ45",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3324",
        "source" : "1985",
        "target" : "1976",
        "selected" : false,
        "EdgeBetweenness" : 1067.18287653,
        "SUID" : 3324,
        "name" : "O16797 (pp) Q9VT02",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VT02",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3323",
        "source" : "1985",
        "target" : "1975",
        "selected" : false,
        "EdgeBetweenness" : 1775.19760302,
        "SUID" : 3323,
        "name" : "O16797 (pp) Q9VR29",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VR29",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3322",
        "source" : "1985",
        "target" : "1974",
        "selected" : false,
        "EdgeBetweenness" : 1949.89990139,
        "SUID" : 3322,
        "name" : "O16797 (pp) A1ZAC8",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) A1ZAC8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3321",
        "source" : "1985",
        "target" : "2100",
        "selected" : false,
        "EdgeBetweenness" : 1173.42172826,
        "SUID" : 3321,
        "name" : "O16797 (pp) Q9VRL7",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VRL7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3320",
        "source" : "1985",
        "target" : "1973",
        "selected" : false,
        "EdgeBetweenness" : 864.11457549,
        "SUID" : 3320,
        "name" : "O16797 (pp) Q6NQZ3",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q6NQZ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3319",
        "source" : "1985",
        "target" : "1972",
        "selected" : false,
        "EdgeBetweenness" : 1702.54070815,
        "SUID" : 3319,
        "name" : "O16797 (pp) Q9VV38",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VV38",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3318",
        "source" : "1985",
        "target" : "1971",
        "selected" : false,
        "EdgeBetweenness" : 2428.7325954,
        "SUID" : 3318,
        "name" : "O16797 (pp) Q9VBP2",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VBP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3317",
        "source" : "1985",
        "target" : "1970",
        "selected" : false,
        "EdgeBetweenness" : 2259.76439284,
        "SUID" : 3317,
        "name" : "O16797 (pp) O97365",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) O97365",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3316",
        "source" : "1985",
        "target" : "1969",
        "selected" : false,
        "EdgeBetweenness" : 1189.88068759,
        "SUID" : 3316,
        "name" : "O16797 (pp) Q8T3J9",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q8T3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3315",
        "source" : "1985",
        "target" : "1968",
        "selected" : false,
        "EdgeBetweenness" : 1879.1357994,
        "SUID" : 3315,
        "name" : "O16797 (pp) P00528",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) P00528",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3314",
        "source" : "1985",
        "target" : "2016",
        "selected" : false,
        "EdgeBetweenness" : 2033.91866886,
        "SUID" : 3314,
        "name" : "O16797 (pp) Q8T3W6",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q8T3W6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3313",
        "source" : "1985",
        "target" : "1967",
        "selected" : false,
        "EdgeBetweenness" : 2101.22382094,
        "SUID" : 3313,
        "name" : "O16797 (pp) Q9VW57",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VW57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3312",
        "source" : "1985",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 2004.9559717,
        "SUID" : 3312,
        "name" : "O16797 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3311",
        "source" : "1985",
        "target" : "1965",
        "selected" : false,
        "EdgeBetweenness" : 1067.18287653,
        "SUID" : 3311,
        "name" : "O16797 (pp) Q9W5X1",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9W5X1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3310",
        "source" : "1985",
        "target" : "1964",
        "selected" : false,
        "EdgeBetweenness" : 1450.95170236,
        "SUID" : 3310,
        "name" : "O16797 (pp) Q9VBN1",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9VBN1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3309",
        "source" : "1985",
        "target" : "1963",
        "selected" : false,
        "EdgeBetweenness" : 1277.29284518,
        "SUID" : 3309,
        "name" : "O16797 (pp) Q9W325",
        "interaction" : "pp",
        "shared_name" : "O16797 (pp) Q9W325",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3308",
        "source" : "1962",
        "target" : "1961",
        "selected" : false,
        "EdgeBetweenness" : 4970.73448129,
        "SUID" : 3308,
        "name" : "Q9VXK9 (pp) P13060",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) P13060",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3307",
        "source" : "1962",
        "target" : "1960",
        "selected" : false,
        "EdgeBetweenness" : 1306.80615379,
        "SUID" : 3307,
        "name" : "Q9VXK9 (pp) P07666",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) P07666",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3306",
        "source" : "1962",
        "target" : "1959",
        "selected" : false,
        "EdgeBetweenness" : 1532.17562615,
        "SUID" : 3306,
        "name" : "Q9VXK9 (pp) P09491",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) P09491",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3305",
        "source" : "1962",
        "target" : "1958",
        "selected" : false,
        "EdgeBetweenness" : 2972.45022813,
        "SUID" : 3305,
        "name" : "Q9VXK9 (pp) P12982",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) P12982",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3304",
        "source" : "1962",
        "target" : "1957",
        "selected" : false,
        "EdgeBetweenness" : 2255.95027555,
        "SUID" : 3304,
        "name" : "Q9VXK9 (pp) P48461",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) P48461",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3303",
        "source" : "1962",
        "target" : "1956",
        "selected" : false,
        "EdgeBetweenness" : 2219.38934476,
        "SUID" : 3303,
        "name" : "Q9VXK9 (pp) Q9VVT5",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) Q9VVT5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3302",
        "source" : "1962",
        "target" : "1955",
        "selected" : false,
        "EdgeBetweenness" : 1164.92784721,
        "SUID" : 3302,
        "name" : "Q9VXK9 (pp) Q9VME5",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) Q9VME5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3301",
        "source" : "1962",
        "target" : "2108",
        "selected" : false,
        "EdgeBetweenness" : 1727.79623557,
        "SUID" : 3301,
        "name" : "Q9VXK9 (pp) O18334",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) O18334",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3300",
        "source" : "1962",
        "target" : "1954",
        "selected" : false,
        "EdgeBetweenness" : 1764.19564497,
        "SUID" : 3300,
        "name" : "Q9VXK9 (pp) Q9VML8",
        "interaction" : "pp",
        "shared_name" : "Q9VXK9 (pp) Q9VML8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3299",
        "source" : "1961",
        "target" : "1850",
        "selected" : false,
        "EdgeBetweenness" : 4435.09889237,
        "SUID" : 3299,
        "name" : "P13060 (pp) Q95TJ9",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q95TJ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3298",
        "source" : "1961",
        "target" : "1490",
        "selected" : false,
        "EdgeBetweenness" : 2117.38184171,
        "SUID" : 3298,
        "name" : "P13060 (pp) P09087",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) P09087",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3297",
        "source" : "1961",
        "target" : "1566",
        "selected" : false,
        "EdgeBetweenness" : 1667.76781408,
        "SUID" : 3297,
        "name" : "P13060 (pp) Q9VVY2",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q9VVY2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3296",
        "source" : "1961",
        "target" : "2174",
        "selected" : false,
        "EdgeBetweenness" : 2218.85272835,
        "SUID" : 3296,
        "name" : "P13060 (pp) A1Z813",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) A1Z813",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3295",
        "source" : "1961",
        "target" : "1714",
        "selected" : false,
        "EdgeBetweenness" : 2618.98780789,
        "SUID" : 3295,
        "name" : "P13060 (pp) Q9VZG2",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q9VZG2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3294",
        "source" : "1961",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 3719.30488557,
        "SUID" : 3294,
        "name" : "P13060 (pp) A1ZBG6",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) A1ZBG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3293",
        "source" : "1961",
        "target" : "2104",
        "selected" : false,
        "EdgeBetweenness" : 2508.71433696,
        "SUID" : 3293,
        "name" : "P13060 (pp) Q9W3J9",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q9W3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3292",
        "source" : "1961",
        "target" : "2022",
        "selected" : false,
        "EdgeBetweenness" : 3204.09713348,
        "SUID" : 3292,
        "name" : "P13060 (pp) P20354",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) P20354",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3291",
        "source" : "1961",
        "target" : "1975",
        "selected" : false,
        "EdgeBetweenness" : 1615.79656037,
        "SUID" : 3291,
        "name" : "P13060 (pp) Q9VR29",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q9VR29",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3290",
        "source" : "1961",
        "target" : "1974",
        "selected" : false,
        "EdgeBetweenness" : 2511.92795543,
        "SUID" : 3290,
        "name" : "P13060 (pp) A1ZAC8",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) A1ZAC8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3289",
        "source" : "1961",
        "target" : "1939",
        "selected" : false,
        "EdgeBetweenness" : 2386.36636034,
        "SUID" : 3289,
        "name" : "P13060 (pp) P25932",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) P25932",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3288",
        "source" : "1961",
        "target" : "1543",
        "selected" : false,
        "EdgeBetweenness" : 1750.65093249,
        "SUID" : 3288,
        "name" : "P13060 (pp) Q9W3Z5",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q9W3Z5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3287",
        "source" : "1961",
        "target" : "2165",
        "selected" : false,
        "EdgeBetweenness" : 2353.93290061,
        "SUID" : 3287,
        "name" : "P13060 (pp) Q7K4Z4",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q7K4Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3286",
        "source" : "1961",
        "target" : "1970",
        "selected" : false,
        "EdgeBetweenness" : 2144.6967662,
        "SUID" : 3286,
        "name" : "P13060 (pp) O97365",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) O97365",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3285",
        "source" : "1961",
        "target" : "1665",
        "selected" : false,
        "EdgeBetweenness" : 1605.2717633,
        "SUID" : 3285,
        "name" : "P13060 (pp) Q9VX37",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q9VX37",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3284",
        "source" : "1961",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 3665.11526629,
        "SUID" : 3284,
        "name" : "P13060 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3283",
        "source" : "1961",
        "target" : "1634",
        "selected" : false,
        "EdgeBetweenness" : 1278.4684527,
        "SUID" : 3283,
        "name" : "P13060 (pp) Q9VXL1",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q9VXL1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3282",
        "source" : "1961",
        "target" : "2043",
        "selected" : false,
        "EdgeBetweenness" : 2711.05590293,
        "SUID" : 3282,
        "name" : "P13060 (pp) O16011",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) O16011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3281",
        "source" : "1961",
        "target" : "1633",
        "selected" : false,
        "EdgeBetweenness" : 1545.19154278,
        "SUID" : 3281,
        "name" : "P13060 (pp) Q8IRZ1",
        "interaction" : "pp",
        "shared_name" : "P13060 (pp) Q8IRZ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3280",
        "source" : "1957",
        "target" : "2176",
        "selected" : false,
        "EdgeBetweenness" : 1109.0222248,
        "SUID" : 3280,
        "name" : "P48461 (pp) Q0E8K5",
        "interaction" : "pp",
        "shared_name" : "P48461 (pp) Q0E8K5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3279",
        "source" : "1957",
        "target" : "1720",
        "selected" : false,
        "EdgeBetweenness" : 1107.61648042,
        "SUID" : 3279,
        "name" : "P48461 (pp) Q9VMJ2",
        "interaction" : "pp",
        "shared_name" : "P48461 (pp) Q9VMJ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3278",
        "source" : "1957",
        "target" : "2129",
        "selected" : false,
        "EdgeBetweenness" : 2200.47509278,
        "SUID" : 3278,
        "name" : "P48461 (pp) P52654",
        "interaction" : "pp",
        "shared_name" : "P48461 (pp) P52654",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3277",
        "source" : "1957",
        "target" : "1665",
        "selected" : false,
        "EdgeBetweenness" : 1124.4204209,
        "SUID" : 3277,
        "name" : "P48461 (pp) Q9VX37",
        "interaction" : "pp",
        "shared_name" : "P48461 (pp) Q9VX37",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3276",
        "source" : "1957",
        "target" : "1504",
        "selected" : false,
        "EdgeBetweenness" : 1172.88085927,
        "SUID" : 3276,
        "name" : "P48461 (pp) Q9VUF3",
        "interaction" : "pp",
        "shared_name" : "P48461 (pp) Q9VUF3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3275",
        "source" : "1957",
        "target" : "1521",
        "selected" : false,
        "EdgeBetweenness" : 867.24592077,
        "SUID" : 3275,
        "name" : "P48461 (pp) Q9VK43",
        "interaction" : "pp",
        "shared_name" : "P48461 (pp) Q9VK43",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3274",
        "source" : "1957",
        "target" : "1508",
        "selected" : false,
        "EdgeBetweenness" : 1137.17068032,
        "SUID" : 3274,
        "name" : "P48461 (pp) Q9V3C7",
        "interaction" : "pp",
        "shared_name" : "P48461 (pp) Q9V3C7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3273",
        "source" : "1951",
        "target" : "1951",
        "selected" : false,
        "SUID" : 3273,
        "name" : "Q9W414 (pp) Q9W414",
        "interaction" : "pp",
        "shared_name" : "Q9W414 (pp) Q9W414",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3272",
        "source" : "1951",
        "target" : "1950",
        "selected" : false,
        "EdgeBetweenness" : 738.14185316,
        "SUID" : 3272,
        "name" : "Q9W414 (pp) Q8IPW1",
        "interaction" : "pp",
        "shared_name" : "Q9W414 (pp) Q8IPW1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3271",
        "source" : "1951",
        "target" : "1949",
        "selected" : false,
        "EdgeBetweenness" : 912.52632552,
        "SUID" : 3271,
        "name" : "Q9W414 (pp) P23696",
        "interaction" : "pp",
        "shared_name" : "Q9W414 (pp) P23696",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3270",
        "source" : "1948",
        "target" : "1947",
        "selected" : false,
        "EdgeBetweenness" : 936.76797339,
        "SUID" : 3270,
        "name" : "P48601 (pp) Q9VU13",
        "interaction" : "pp",
        "shared_name" : "P48601 (pp) Q9VU13",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3269",
        "source" : "1948",
        "target" : "1946",
        "selected" : false,
        "EdgeBetweenness" : 723.20805283,
        "SUID" : 3269,
        "name" : "P48601 (pp) Q8IQG0",
        "interaction" : "pp",
        "shared_name" : "P48601 (pp) Q8IQG0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3268",
        "source" : "1948",
        "target" : "1945",
        "selected" : false,
        "EdgeBetweenness" : 404.65479047,
        "SUID" : 3268,
        "name" : "P48601 (pp) O18413",
        "interaction" : "pp",
        "shared_name" : "P48601 (pp) O18413",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3267",
        "source" : "1948",
        "target" : "1944",
        "selected" : false,
        "EdgeBetweenness" : 676.42297875,
        "SUID" : 3267,
        "name" : "P48601 (pp) Q7KMQ0",
        "interaction" : "pp",
        "shared_name" : "P48601 (pp) Q7KMQ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3266",
        "source" : "1948",
        "target" : "1943",
        "selected" : false,
        "EdgeBetweenness" : 446.21208611,
        "SUID" : 3266,
        "name" : "P48601 (pp) P12881",
        "interaction" : "pp",
        "shared_name" : "P48601 (pp) P12881",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3265",
        "source" : "1948",
        "target" : "1942",
        "selected" : false,
        "EdgeBetweenness" : 623.37653689,
        "SUID" : 3265,
        "name" : "P48601 (pp) Q9VJJ0",
        "interaction" : "pp",
        "shared_name" : "P48601 (pp) Q9VJJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3264",
        "source" : "1948",
        "target" : "1941",
        "selected" : false,
        "EdgeBetweenness" : 1022.99060948,
        "SUID" : 3264,
        "name" : "P48601 (pp) P40301",
        "interaction" : "pp",
        "shared_name" : "P48601 (pp) P40301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3263",
        "source" : "1944",
        "target" : "2138",
        "selected" : false,
        "EdgeBetweenness" : 854.91046439,
        "SUID" : 3263,
        "name" : "Q7KMQ0 (pp) Q9VCD5",
        "interaction" : "pp",
        "shared_name" : "Q7KMQ0 (pp) Q9VCD5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3262",
        "source" : "1944",
        "target" : "1690",
        "selected" : false,
        "EdgeBetweenness" : 984.81444413,
        "SUID" : 3262,
        "name" : "Q7KMQ0 (pp) P05812",
        "interaction" : "pp",
        "shared_name" : "Q7KMQ0 (pp) P05812",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3261",
        "source" : "1944",
        "target" : "1953",
        "selected" : false,
        "EdgeBetweenness" : 877.90000196,
        "SUID" : 3261,
        "name" : "Q7KMQ0 (pp) Q9W379",
        "interaction" : "pp",
        "shared_name" : "Q7KMQ0 (pp) Q9W379",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3260",
        "source" : "1944",
        "target" : "1945",
        "selected" : false,
        "EdgeBetweenness" : 589.78257976,
        "SUID" : 3260,
        "name" : "Q7KMQ0 (pp) O18413",
        "interaction" : "pp",
        "shared_name" : "Q7KMQ0 (pp) O18413",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3259",
        "source" : "1943",
        "target" : "1796",
        "selected" : false,
        "EdgeBetweenness" : 223.15615943,
        "SUID" : 3259,
        "name" : "P12881 (pp) Q9V5C6",
        "interaction" : "pp",
        "shared_name" : "P12881 (pp) Q9V5C6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3258",
        "source" : "1943",
        "target" : "1656",
        "selected" : false,
        "EdgeBetweenness" : 815.02428229,
        "SUID" : 3258,
        "name" : "P12881 (pp) Q9W4V8",
        "interaction" : "pp",
        "shared_name" : "P12881 (pp) Q9W4V8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3257",
        "source" : "1943",
        "target" : "1941",
        "selected" : false,
        "EdgeBetweenness" : 481.18726142,
        "SUID" : 3257,
        "name" : "P12881 (pp) P40301",
        "interaction" : "pp",
        "shared_name" : "P12881 (pp) P40301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3256",
        "source" : "1943",
        "target" : "1942",
        "selected" : false,
        "EdgeBetweenness" : 313.28897522,
        "SUID" : 3256,
        "name" : "P12881 (pp) Q9VJJ0",
        "interaction" : "pp",
        "shared_name" : "P12881 (pp) Q9VJJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3255",
        "source" : "1940",
        "target" : "1939",
        "selected" : false,
        "EdgeBetweenness" : 2009.83843856,
        "SUID" : 3255,
        "name" : "Q7K148 (pp) P25932",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) P25932",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3254",
        "source" : "1940",
        "target" : "2177",
        "selected" : false,
        "EdgeBetweenness" : 1263.4609475,
        "SUID" : 3254,
        "name" : "Q7K148 (pp) Q9W3D5",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) Q9W3D5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3253",
        "source" : "1940",
        "target" : "2061",
        "selected" : false,
        "EdgeBetweenness" : 1364.95172186,
        "SUID" : 3253,
        "name" : "Q7K148 (pp) Q95RB1",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) Q95RB1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3252",
        "source" : "1940",
        "target" : "1938",
        "selected" : false,
        "EdgeBetweenness" : 1429.22994546,
        "SUID" : 3252,
        "name" : "Q7K148 (pp) Q9VD71",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) Q9VD71",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3251",
        "source" : "1940",
        "target" : "1943",
        "selected" : false,
        "EdgeBetweenness" : 214.83304737,
        "SUID" : 3251,
        "name" : "Q7K148 (pp) P12881",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) P12881",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3250",
        "source" : "1940",
        "target" : "1937",
        "selected" : false,
        "EdgeBetweenness" : 265.55837454,
        "SUID" : 3250,
        "name" : "Q7K148 (pp) Q9VNA5",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) Q9VNA5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3249",
        "source" : "1940",
        "target" : "1941",
        "selected" : false,
        "EdgeBetweenness" : 1490.83089229,
        "SUID" : 3249,
        "name" : "Q7K148 (pp) P40301",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) P40301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3248",
        "source" : "1940",
        "target" : "1942",
        "selected" : false,
        "EdgeBetweenness" : 802.8548569,
        "SUID" : 3248,
        "name" : "Q7K148 (pp) Q9VJJ0",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) Q9VJJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3247",
        "source" : "1940",
        "target" : "1936",
        "selected" : false,
        "EdgeBetweenness" : 1953.71925733,
        "SUID" : 3247,
        "name" : "Q7K148 (pp) Q9XYN7",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) Q9XYN7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3246",
        "source" : "1940",
        "target" : "1935",
        "selected" : false,
        "EdgeBetweenness" : 280.30169117,
        "SUID" : 3246,
        "name" : "Q7K148 (pp) P22769",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) P22769",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3245",
        "source" : "1940",
        "target" : "1934",
        "selected" : false,
        "EdgeBetweenness" : 2632.05561978,
        "SUID" : 3245,
        "name" : "Q7K148 (pp) Q9V3H2",
        "interaction" : "pp",
        "shared_name" : "Q7K148 (pp) Q9V3H2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3244",
        "source" : "1936",
        "target" : "1801",
        "selected" : false,
        "EdgeBetweenness" : 1453.71766452,
        "SUID" : 3244,
        "name" : "Q9XYN7 (pp) Q8IPC2",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) Q8IPC2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3243",
        "source" : "1936",
        "target" : "1800",
        "selected" : false,
        "EdgeBetweenness" : 1390.54040289,
        "SUID" : 3243,
        "name" : "Q9XYN7 (pp) Q9VIW8",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) Q9VIW8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3242",
        "source" : "1936",
        "target" : "1799",
        "selected" : false,
        "EdgeBetweenness" : 2034.39260707,
        "SUID" : 3242,
        "name" : "Q9XYN7 (pp) Q9VIQ2",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) Q9VIQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3241",
        "source" : "1936",
        "target" : "1961",
        "selected" : false,
        "EdgeBetweenness" : 8185.53371153,
        "SUID" : 3241,
        "name" : "Q9XYN7 (pp) P13060",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) P13060",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3240",
        "source" : "1936",
        "target" : "1798",
        "selected" : false,
        "EdgeBetweenness" : 2396.02256411,
        "SUID" : 3240,
        "name" : "Q9XYN7 (pp) A1Z8L7",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) A1Z8L7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3239",
        "source" : "1936",
        "target" : "1797",
        "selected" : false,
        "EdgeBetweenness" : 1390.54040289,
        "SUID" : 3239,
        "name" : "Q9XYN7 (pp) Q9VIK3",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) Q9VIK3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3238",
        "source" : "1936",
        "target" : "1943",
        "selected" : false,
        "EdgeBetweenness" : 768.51507874,
        "SUID" : 3238,
        "name" : "Q9XYN7 (pp) P12881",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) P12881",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3237",
        "source" : "1936",
        "target" : "1937",
        "selected" : false,
        "EdgeBetweenness" : 1758.64076322,
        "SUID" : 3237,
        "name" : "Q9XYN7 (pp) Q9VNA5",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) Q9VNA5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3236",
        "source" : "1936",
        "target" : "1941",
        "selected" : false,
        "EdgeBetweenness" : 1363.35777137,
        "SUID" : 3236,
        "name" : "Q9XYN7 (pp) P40301",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) P40301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3235",
        "source" : "1936",
        "target" : "1942",
        "selected" : false,
        "EdgeBetweenness" : 727.12589116,
        "SUID" : 3235,
        "name" : "Q9XYN7 (pp) Q9VJJ0",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) Q9VJJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3234",
        "source" : "1936",
        "target" : "1796",
        "selected" : false,
        "EdgeBetweenness" : 1244.84384057,
        "SUID" : 3234,
        "name" : "Q9XYN7 (pp) Q9V5C6",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) Q9V5C6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3233",
        "source" : "1936",
        "target" : "1935",
        "selected" : false,
        "EdgeBetweenness" : 1187.69830883,
        "SUID" : 3233,
        "name" : "Q9XYN7 (pp) P22769",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) P22769",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3232",
        "source" : "1936",
        "target" : "1945",
        "selected" : false,
        "EdgeBetweenness" : 1496.28464594,
        "SUID" : 3232,
        "name" : "Q9XYN7 (pp) O18413",
        "interaction" : "pp",
        "shared_name" : "Q9XYN7 (pp) O18413",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3231",
        "source" : "1934",
        "target" : "1931",
        "selected" : false,
        "EdgeBetweenness" : 816.54596961,
        "SUID" : 3231,
        "name" : "Q9V3H2 (pp) Q8MT58",
        "interaction" : "pp",
        "shared_name" : "Q9V3H2 (pp) Q8MT58",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3230",
        "source" : "1934",
        "target" : "1937",
        "selected" : false,
        "EdgeBetweenness" : 595.90966408,
        "SUID" : 3230,
        "name" : "Q9V3H2 (pp) Q9VNA5",
        "interaction" : "pp",
        "shared_name" : "Q9V3H2 (pp) Q9VNA5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3229",
        "source" : "1933",
        "target" : "1933",
        "selected" : false,
        "SUID" : 3229,
        "name" : "Q7KNF2 (pp) Q7KNF2",
        "interaction" : "pp",
        "shared_name" : "Q7KNF2 (pp) Q7KNF2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3228",
        "source" : "1933",
        "target" : "1932",
        "selected" : false,
        "EdgeBetweenness" : 2327.30829418,
        "SUID" : 3228,
        "name" : "Q7KNF2 (pp) Q9VUL2",
        "interaction" : "pp",
        "shared_name" : "Q7KNF2 (pp) Q9VUL2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3227",
        "source" : "1933",
        "target" : "1931",
        "selected" : false,
        "EdgeBetweenness" : 1027.28408856,
        "SUID" : 3227,
        "name" : "Q7KNF2 (pp) Q8MT58",
        "interaction" : "pp",
        "shared_name" : "Q7KNF2 (pp) Q8MT58",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3226",
        "source" : "1918",
        "target" : "1909",
        "selected" : false,
        "EdgeBetweenness" : 1109.45022232,
        "SUID" : 3226,
        "name" : "P08181 (pp) Q9VP67",
        "interaction" : "pp",
        "shared_name" : "P08181 (pp) Q9VP67",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3225",
        "source" : "1918",
        "target" : "2126",
        "selected" : false,
        "EdgeBetweenness" : 1276.07588356,
        "SUID" : 3225,
        "name" : "P08181 (pp) P07183",
        "interaction" : "pp",
        "shared_name" : "P08181 (pp) P07183",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3224",
        "source" : "1918",
        "target" : "2136",
        "selected" : false,
        "EdgeBetweenness" : 2917.71918058,
        "SUID" : 3224,
        "name" : "P08181 (pp) P08182",
        "interaction" : "pp",
        "shared_name" : "P08181 (pp) P08182",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3223",
        "source" : "1918",
        "target" : "1908",
        "selected" : false,
        "EdgeBetweenness" : 757.50791143,
        "SUID" : 3223,
        "name" : "P08181 (pp) P13678",
        "interaction" : "pp",
        "shared_name" : "P08181 (pp) P13678",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3222",
        "source" : "1918",
        "target" : "1907",
        "selected" : false,
        "EdgeBetweenness" : 804.96041569,
        "SUID" : 3222,
        "name" : "P08181 (pp) Q9VJS8",
        "interaction" : "pp",
        "shared_name" : "P08181 (pp) Q9VJS8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3221",
        "source" : "1918",
        "target" : "1906",
        "selected" : false,
        "EdgeBetweenness" : 661.23776479,
        "SUID" : 3221,
        "name" : "P08181 (pp) Q9VPY4",
        "interaction" : "pp",
        "shared_name" : "P08181 (pp) Q9VPY4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3220",
        "source" : "1918",
        "target" : "1905",
        "selected" : false,
        "EdgeBetweenness" : 1070.79121872,
        "SUID" : 3220,
        "name" : "P08181 (pp) Q8IMG8",
        "interaction" : "pp",
        "shared_name" : "P08181 (pp) Q8IMG8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3219",
        "source" : "1918",
        "target" : "1904",
        "selected" : false,
        "EdgeBetweenness" : 1009.75259366,
        "SUID" : 3219,
        "name" : "P08181 (pp) Q9VVE5",
        "interaction" : "pp",
        "shared_name" : "P08181 (pp) Q9VVE5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3218",
        "source" : "1917",
        "target" : "2112",
        "selected" : false,
        "EdgeBetweenness" : 1248.56884027,
        "SUID" : 3218,
        "name" : "Q24306 (pp) Q9W4F9",
        "interaction" : "pp",
        "shared_name" : "Q24306 (pp) Q9W4F9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3217",
        "source" : "1917",
        "target" : "1916",
        "selected" : false,
        "EdgeBetweenness" : 1722.9069332,
        "SUID" : 3217,
        "name" : "Q24306 (pp) Q9W246",
        "interaction" : "pp",
        "shared_name" : "Q24306 (pp) Q9W246",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3216",
        "source" : "1917",
        "target" : "1915",
        "selected" : false,
        "EdgeBetweenness" : 936.42223462,
        "SUID" : 3216,
        "name" : "Q24306 (pp) Q6NQZ7",
        "interaction" : "pp",
        "shared_name" : "Q24306 (pp) Q6NQZ7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3215",
        "source" : "1917",
        "target" : "1914",
        "selected" : false,
        "EdgeBetweenness" : 775.43926411,
        "SUID" : 3215,
        "name" : "Q24306 (pp) P21461",
        "interaction" : "pp",
        "shared_name" : "Q24306 (pp) P21461",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3214",
        "source" : "1917",
        "target" : "2141",
        "selected" : false,
        "EdgeBetweenness" : 744.99333105,
        "SUID" : 3214,
        "name" : "Q24306 (pp) Q24475",
        "interaction" : "pp",
        "shared_name" : "Q24306 (pp) Q24475",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3213",
        "source" : "1917",
        "target" : "1913",
        "selected" : false,
        "EdgeBetweenness" : 551.53417254,
        "SUID" : 3213,
        "name" : "Q24306 (pp) Q24570",
        "interaction" : "pp",
        "shared_name" : "Q24306 (pp) Q24570",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3212",
        "source" : "1916",
        "target" : "1698",
        "selected" : false,
        "EdgeBetweenness" : 1479.59694254,
        "SUID" : 3212,
        "name" : "Q9W246 (pp) Q9VY14",
        "interaction" : "pp",
        "shared_name" : "Q9W246 (pp) Q9VY14",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3211",
        "source" : "1916",
        "target" : "1877",
        "selected" : false,
        "EdgeBetweenness" : 1053.5977225,
        "SUID" : 3211,
        "name" : "Q9W246 (pp) O96607",
        "interaction" : "pp",
        "shared_name" : "Q9W246 (pp) O96607",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3210",
        "source" : "1916",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 1286.89090766,
        "SUID" : 3210,
        "name" : "Q9W246 (pp) Q9VM98",
        "interaction" : "pp",
        "shared_name" : "Q9W246 (pp) Q9VM98",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3209",
        "source" : "1916",
        "target" : "1974",
        "selected" : false,
        "EdgeBetweenness" : 2812.27953204,
        "SUID" : 3209,
        "name" : "Q9W246 (pp) A1ZAC8",
        "interaction" : "pp",
        "shared_name" : "Q9W246 (pp) A1ZAC8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3208",
        "source" : "1912",
        "target" : "1911",
        "selected" : false,
        "EdgeBetweenness" : 1085.96855389,
        "SUID" : 3208,
        "name" : "P20483 (pp) Q9VEB2",
        "interaction" : "pp",
        "shared_name" : "P20483 (pp) Q9VEB2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3207",
        "source" : "1912",
        "target" : "1910",
        "selected" : false,
        "EdgeBetweenness" : 2451.78045147,
        "SUID" : 3207,
        "name" : "P20483 (pp) Q9VME1",
        "interaction" : "pp",
        "shared_name" : "P20483 (pp) Q9VME1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3206",
        "source" : "1903",
        "target" : "2009",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3206,
        "name" : "Q9VLQ8 (pp) O76460",
        "interaction" : "pp",
        "shared_name" : "Q9VLQ8 (pp) O76460",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3205",
        "source" : "1902",
        "target" : "1934",
        "selected" : false,
        "EdgeBetweenness" : 1249.95900329,
        "SUID" : 3205,
        "name" : "P26270 (pp) Q9V3H2",
        "interaction" : "pp",
        "shared_name" : "P26270 (pp) Q9V3H2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3204",
        "source" : "1902",
        "target" : "1901",
        "selected" : false,
        "EdgeBetweenness" : 683.8208769,
        "SUID" : 3204,
        "name" : "P26270 (pp) Q7KMP8",
        "interaction" : "pp",
        "shared_name" : "P26270 (pp) Q7KMP8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3203",
        "source" : "1901",
        "target" : "1487",
        "selected" : false,
        "EdgeBetweenness" : 2056.68691228,
        "SUID" : 3203,
        "name" : "Q7KMP8 (pp) Q9V3Z4",
        "interaction" : "pp",
        "shared_name" : "Q7KMP8 (pp) Q9V3Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3202",
        "source" : "1901",
        "target" : "2083",
        "selected" : false,
        "EdgeBetweenness" : 589.66987797,
        "SUID" : 3202,
        "name" : "Q7KMP8 (pp) Q7JYX5",
        "interaction" : "pp",
        "shared_name" : "Q7KMP8 (pp) Q7JYX5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3201",
        "source" : "1900",
        "target" : "1899",
        "selected" : false,
        "EdgeBetweenness" : 599.25590632,
        "SUID" : 3201,
        "name" : "P17133 (pp) Q9I7M1",
        "interaction" : "pp",
        "shared_name" : "P17133 (pp) Q9I7M1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3200",
        "source" : "1900",
        "target" : "1977",
        "selected" : false,
        "EdgeBetweenness" : 1092.39312686,
        "SUID" : 3200,
        "name" : "P17133 (pp) Q9VZ45",
        "interaction" : "pp",
        "shared_name" : "P17133 (pp) Q9VZ45",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3199",
        "source" : "1898",
        "target" : "1897",
        "selected" : false,
        "EdgeBetweenness" : 2189.49082723,
        "SUID" : 3199,
        "name" : "P54733 (pp) Q9W3I9",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9W3I9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3198",
        "source" : "1898",
        "target" : "1896",
        "selected" : false,
        "EdgeBetweenness" : 2388.02464385,
        "SUID" : 3198,
        "name" : "P54733 (pp) Q9VI55",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9VI55",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3197",
        "source" : "1898",
        "target" : "1895",
        "selected" : false,
        "EdgeBetweenness" : 2063.25958491,
        "SUID" : 3197,
        "name" : "P54733 (pp) Q9VWD9",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9VWD9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3196",
        "source" : "1898",
        "target" : "1894",
        "selected" : false,
        "EdgeBetweenness" : 1177.02912928,
        "SUID" : 3196,
        "name" : "P54733 (pp) Q9VXS4",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9VXS4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3195",
        "source" : "1898",
        "target" : "1893",
        "selected" : false,
        "EdgeBetweenness" : 2921.47016043,
        "SUID" : 3195,
        "name" : "P54733 (pp) A1Z743",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) A1Z743",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3194",
        "source" : "1898",
        "target" : "1906",
        "selected" : false,
        "EdgeBetweenness" : 1470.1060178,
        "SUID" : 3194,
        "name" : "P54733 (pp) Q9VPY4",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9VPY4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3193",
        "source" : "1898",
        "target" : "2056",
        "selected" : false,
        "EdgeBetweenness" : 2237.59331998,
        "SUID" : 3193,
        "name" : "P54733 (pp) Q9VPD8",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9VPD8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3192",
        "source" : "1898",
        "target" : "2031",
        "selected" : false,
        "EdgeBetweenness" : 1026.09289205,
        "SUID" : 3192,
        "name" : "P54733 (pp) Q9VRV6",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9VRV6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3191",
        "source" : "1898",
        "target" : "1892",
        "selected" : false,
        "EdgeBetweenness" : 2823.88491424,
        "SUID" : 3191,
        "name" : "P54733 (pp) P23572",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) P23572",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3190",
        "source" : "1898",
        "target" : "1891",
        "selected" : false,
        "EdgeBetweenness" : 1324.02069467,
        "SUID" : 3190,
        "name" : "P54733 (pp) P50445",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) P50445",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3189",
        "source" : "1898",
        "target" : "1890",
        "selected" : false,
        "EdgeBetweenness" : 6579.88042946,
        "SUID" : 3189,
        "name" : "P54733 (pp) Q7K306",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q7K306",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3188",
        "source" : "1898",
        "target" : "1889",
        "selected" : false,
        "EdgeBetweenness" : 1635.22350374,
        "SUID" : 3188,
        "name" : "P54733 (pp) Q9VIH1",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9VIH1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3187",
        "source" : "1898",
        "target" : "1888",
        "selected" : false,
        "EdgeBetweenness" : 1265.78575844,
        "SUID" : 3187,
        "name" : "P54733 (pp) P48609",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) P48609",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3186",
        "source" : "1898",
        "target" : "2023",
        "selected" : false,
        "EdgeBetweenness" : 4209.02882873,
        "SUID" : 3186,
        "name" : "P54733 (pp) P19538",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) P19538",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3185",
        "source" : "1898",
        "target" : "1887",
        "selected" : false,
        "EdgeBetweenness" : 5495.55693879,
        "SUID" : 3185,
        "name" : "P54733 (pp) P23573",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) P23573",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3184",
        "source" : "1898",
        "target" : "1886",
        "selected" : false,
        "EdgeBetweenness" : 3260.8726169,
        "SUID" : 3184,
        "name" : "P54733 (pp) Q24090",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q24090",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3183",
        "source" : "1898",
        "target" : "2049",
        "selected" : false,
        "EdgeBetweenness" : 8451.45025643,
        "SUID" : 3183,
        "name" : "P54733 (pp) Q9VZF4",
        "interaction" : "pp",
        "shared_name" : "P54733 (pp) Q9VZF4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3182",
        "source" : "1892",
        "target" : "1850",
        "selected" : false,
        "EdgeBetweenness" : 1524.37722186,
        "SUID" : 3182,
        "name" : "P23572 (pp) Q95TJ9",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q95TJ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3181",
        "source" : "1892",
        "target" : "2124",
        "selected" : false,
        "EdgeBetweenness" : 2665.91556957,
        "SUID" : 3181,
        "name" : "P23572 (pp) Q9VPS5",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q9VPS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3180",
        "source" : "1892",
        "target" : "1873",
        "selected" : false,
        "EdgeBetweenness" : 2247.16111235,
        "SUID" : 3180,
        "name" : "P23572 (pp) Q9VEX4",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q9VEX4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3179",
        "source" : "1892",
        "target" : "1679",
        "selected" : false,
        "EdgeBetweenness" : 772.06592353,
        "SUID" : 3179,
        "name" : "P23572 (pp) Q9VHN1",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q9VHN1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3178",
        "source" : "1892",
        "target" : "1855",
        "selected" : false,
        "EdgeBetweenness" : 909.30399066,
        "SUID" : 3178,
        "name" : "P23572 (pp) P25008",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) P25008",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3177",
        "source" : "1892",
        "target" : "2110",
        "selected" : false,
        "EdgeBetweenness" : 1334.69129667,
        "SUID" : 3177,
        "name" : "P23572 (pp) Q961D1",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q961D1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3176",
        "source" : "1892",
        "target" : "1848",
        "selected" : false,
        "EdgeBetweenness" : 1141.39365212,
        "SUID" : 3176,
        "name" : "P23572 (pp) Q7K0S9",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q7K0S9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3175",
        "source" : "1892",
        "target" : "1484",
        "selected" : false,
        "EdgeBetweenness" : 1526.28654546,
        "SUID" : 3175,
        "name" : "P23572 (pp) Q03019",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q03019",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3174",
        "source" : "1892",
        "target" : "1709",
        "selected" : false,
        "EdgeBetweenness" : 658.90737338,
        "SUID" : 3174,
        "name" : "P23572 (pp) Q9VC60",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q9VC60",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3173",
        "source" : "1892",
        "target" : "1828",
        "selected" : false,
        "EdgeBetweenness" : 648.17320307,
        "SUID" : 3173,
        "name" : "P23572 (pp) Q9VD05",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) Q9VD05",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3172",
        "source" : "1892",
        "target" : "1537",
        "selected" : false,
        "EdgeBetweenness" : 1742.00719527,
        "SUID" : 3172,
        "name" : "P23572 (pp) P20439",
        "interaction" : "pp",
        "shared_name" : "P23572 (pp) P20439",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3171",
        "source" : "1890",
        "target" : "2001",
        "selected" : false,
        "EdgeBetweenness" : 4810.38477634,
        "SUID" : 3171,
        "name" : "Q7K306 (pp) Q8MLW7",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q8MLW7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3170",
        "source" : "1890",
        "target" : "1864",
        "selected" : false,
        "EdgeBetweenness" : 1069.03695281,
        "SUID" : 3170,
        "name" : "Q7K306 (pp) Q95T64",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q95T64",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3169",
        "source" : "1890",
        "target" : "1863",
        "selected" : false,
        "EdgeBetweenness" : 1069.03695281,
        "SUID" : 3169,
        "name" : "Q7K306 (pp) Q24337",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q24337",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3168",
        "source" : "1890",
        "target" : "1862",
        "selected" : false,
        "EdgeBetweenness" : 913.06170465,
        "SUID" : 3168,
        "name" : "Q7K306 (pp) Q9VU23",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VU23",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3167",
        "source" : "1890",
        "target" : "1861",
        "selected" : false,
        "EdgeBetweenness" : 1175.50774629,
        "SUID" : 3167,
        "name" : "Q7K306 (pp) Q8SXV4",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q8SXV4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3166",
        "source" : "1890",
        "target" : "1899",
        "selected" : false,
        "EdgeBetweenness" : 1791.73617997,
        "SUID" : 3166,
        "name" : "Q7K306 (pp) Q9I7M1",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9I7M1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3165",
        "source" : "1890",
        "target" : "1860",
        "selected" : false,
        "EdgeBetweenness" : 1952.47870414,
        "SUID" : 3165,
        "name" : "Q7K306 (pp) Q8T965",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q8T965",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3164",
        "source" : "1890",
        "target" : "1859",
        "selected" : false,
        "EdgeBetweenness" : 709.48361894,
        "SUID" : 3164,
        "name" : "Q7K306 (pp) Q9VNE1",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VNE1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3163",
        "source" : "1890",
        "target" : "1858",
        "selected" : false,
        "EdgeBetweenness" : 2857.28075485,
        "SUID" : 3163,
        "name" : "Q7K306 (pp) Q05856",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q05856",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3162",
        "source" : "1890",
        "target" : "1857",
        "selected" : false,
        "EdgeBetweenness" : 918.73831866,
        "SUID" : 3162,
        "name" : "Q7K306 (pp) Q9VL21",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VL21",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3161",
        "source" : "1890",
        "target" : "1856",
        "selected" : false,
        "EdgeBetweenness" : 2232.68282209,
        "SUID" : 3161,
        "name" : "Q7K306 (pp) P36872",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P36872",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3160",
        "source" : "1890",
        "target" : "1855",
        "selected" : false,
        "EdgeBetweenness" : 1260.24137748,
        "SUID" : 3160,
        "name" : "Q7K306 (pp) P25008",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P25008",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3159",
        "source" : "1890",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 2305.44073598,
        "SUID" : 3159,
        "name" : "Q7K306 (pp) A1Z6E0",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) A1Z6E0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3158",
        "source" : "1890",
        "target" : "1854",
        "selected" : false,
        "EdgeBetweenness" : 1048.37718675,
        "SUID" : 3158,
        "name" : "Q7K306 (pp) Q8SXL5",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q8SXL5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3157",
        "source" : "1890",
        "target" : "1853",
        "selected" : false,
        "EdgeBetweenness" : 1184.41411342,
        "SUID" : 3157,
        "name" : "Q7K306 (pp) Q9VUD3",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VUD3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3156",
        "source" : "1890",
        "target" : "1852",
        "selected" : false,
        "EdgeBetweenness" : 1243.21025463,
        "SUID" : 3156,
        "name" : "Q7K306 (pp) O97143",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) O97143",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3155",
        "source" : "1890",
        "target" : "1851",
        "selected" : false,
        "EdgeBetweenness" : 825.67747967,
        "SUID" : 3155,
        "name" : "Q7K306 (pp) Q27297",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q27297",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3154",
        "source" : "1890",
        "target" : "1850",
        "selected" : false,
        "EdgeBetweenness" : 3095.49229614,
        "SUID" : 3154,
        "name" : "Q7K306 (pp) Q95TJ9",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q95TJ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3153",
        "source" : "1890",
        "target" : "1849",
        "selected" : false,
        "EdgeBetweenness" : 918.73831866,
        "SUID" : 3153,
        "name" : "Q7K306 (pp) Q9VL27",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VL27",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3152",
        "source" : "1890",
        "target" : "2110",
        "selected" : false,
        "EdgeBetweenness" : 1994.66932149,
        "SUID" : 3152,
        "name" : "Q7K306 (pp) Q961D1",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q961D1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3151",
        "source" : "1890",
        "target" : "1848",
        "selected" : false,
        "EdgeBetweenness" : 2950.76823125,
        "SUID" : 3151,
        "name" : "Q7K306 (pp) Q7K0S9",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q7K0S9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3150",
        "source" : "1890",
        "target" : "1847",
        "selected" : false,
        "EdgeBetweenness" : 913.06170465,
        "SUID" : 3150,
        "name" : "Q7K306 (pp) Q9VZP3",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VZP3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3149",
        "source" : "1890",
        "target" : "1846",
        "selected" : false,
        "EdgeBetweenness" : 2431.96120013,
        "SUID" : 3149,
        "name" : "Q7K306 (pp) P09081",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P09081",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3148",
        "source" : "1890",
        "target" : "1845",
        "selected" : false,
        "EdgeBetweenness" : 3233.14380401,
        "SUID" : 3148,
        "name" : "Q7K306 (pp) Q8SYG2",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q8SYG2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3147",
        "source" : "1890",
        "target" : "1844",
        "selected" : false,
        "EdgeBetweenness" : 1421.04921307,
        "SUID" : 3147,
        "name" : "Q7K306 (pp) Q9NGC3",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9NGC3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3146",
        "source" : "1890",
        "target" : "1843",
        "selected" : false,
        "EdgeBetweenness" : 3121.54953134,
        "SUID" : 3146,
        "name" : "Q7K306 (pp) Q0E940",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q0E940",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3145",
        "source" : "1890",
        "target" : "2133",
        "selected" : false,
        "EdgeBetweenness" : 3923.05917083,
        "SUID" : 3145,
        "name" : "Q7K306 (pp) P17886",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P17886",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3144",
        "source" : "1890",
        "target" : "1842",
        "selected" : false,
        "EdgeBetweenness" : 1184.41411342,
        "SUID" : 3144,
        "name" : "Q7K306 (pp) Q9VGK8",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VGK8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3143",
        "source" : "1890",
        "target" : "1841",
        "selected" : false,
        "EdgeBetweenness" : 1184.41411342,
        "SUID" : 3143,
        "name" : "Q7K306 (pp) Q8T9L6",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q8T9L6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3142",
        "source" : "1890",
        "target" : "1840",
        "selected" : false,
        "EdgeBetweenness" : 2053.73080512,
        "SUID" : 3142,
        "name" : "Q7K306 (pp) P91943",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P91943",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3141",
        "source" : "1890",
        "target" : "1904",
        "selected" : false,
        "EdgeBetweenness" : 1197.97634232,
        "SUID" : 3141,
        "name" : "Q7K306 (pp) Q9VVE5",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VVE5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3140",
        "source" : "1890",
        "target" : "1958",
        "selected" : false,
        "EdgeBetweenness" : 2795.5586214,
        "SUID" : 3140,
        "name" : "Q7K306 (pp) P12982",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P12982",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3139",
        "source" : "1890",
        "target" : "1839",
        "selected" : false,
        "EdgeBetweenness" : 825.67747967,
        "SUID" : 3139,
        "name" : "Q7K306 (pp) Q9VT28",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VT28",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3138",
        "source" : "1890",
        "target" : "1887",
        "selected" : false,
        "EdgeBetweenness" : 3145.55017474,
        "SUID" : 3138,
        "name" : "Q7K306 (pp) P23573",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P23573",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3137",
        "source" : "1890",
        "target" : "1838",
        "selected" : false,
        "EdgeBetweenness" : 1175.50774629,
        "SUID" : 3137,
        "name" : "Q7K306 (pp) Q9VRQ4",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VRQ4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3136",
        "source" : "1890",
        "target" : "1837",
        "selected" : false,
        "EdgeBetweenness" : 2135.25222773,
        "SUID" : 3136,
        "name" : "Q7K306 (pp) O46070",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) O46070",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3135",
        "source" : "1890",
        "target" : "1836",
        "selected" : false,
        "EdgeBetweenness" : 747.72725545,
        "SUID" : 3135,
        "name" : "Q7K306 (pp) Q95U38",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q95U38",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3134",
        "source" : "1890",
        "target" : "1835",
        "selected" : false,
        "EdgeBetweenness" : 1069.03695281,
        "SUID" : 3134,
        "name" : "Q7K306 (pp) Q24134",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q24134",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3133",
        "source" : "1890",
        "target" : "1834",
        "selected" : false,
        "EdgeBetweenness" : 1913.14515922,
        "SUID" : 3133,
        "name" : "Q7K306 (pp) P07548",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P07548",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3132",
        "source" : "1890",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 6791.69382095,
        "SUID" : 3132,
        "name" : "Q7K306 (pp) Q7KML2",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q7KML2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3131",
        "source" : "1890",
        "target" : "1833",
        "selected" : false,
        "EdgeBetweenness" : 1069.03695281,
        "SUID" : 3131,
        "name" : "Q7K306 (pp) Q9I7T8",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9I7T8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3130",
        "source" : "1890",
        "target" : "1832",
        "selected" : false,
        "EdgeBetweenness" : 870.12002233,
        "SUID" : 3130,
        "name" : "Q7K306 (pp) P34021",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) P34021",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3129",
        "source" : "1890",
        "target" : "1831",
        "selected" : false,
        "EdgeBetweenness" : 1069.03695281,
        "SUID" : 3129,
        "name" : "Q7K306 (pp) Q9VDA0",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VDA0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3128",
        "source" : "1890",
        "target" : "1830",
        "selected" : false,
        "EdgeBetweenness" : 1919.18897142,
        "SUID" : 3128,
        "name" : "Q7K306 (pp) Q9VCU8",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VCU8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3127",
        "source" : "1890",
        "target" : "1829",
        "selected" : false,
        "EdgeBetweenness" : 927.86489313,
        "SUID" : 3127,
        "name" : "Q7K306 (pp) Q9I7L0",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9I7L0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3126",
        "source" : "1890",
        "target" : "1828",
        "selected" : false,
        "EdgeBetweenness" : 1094.19187565,
        "SUID" : 3126,
        "name" : "Q7K306 (pp) Q9VD05",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) Q9VD05",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3125",
        "source" : "1890",
        "target" : "1827",
        "selected" : false,
        "EdgeBetweenness" : 3429.95532036,
        "SUID" : 3125,
        "name" : "Q7K306 (pp) O76932",
        "interaction" : "pp",
        "shared_name" : "Q7K306 (pp) O76932",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3124",
        "source" : "1887",
        "target" : "2153",
        "selected" : false,
        "EdgeBetweenness" : 2436.3649213,
        "SUID" : 3124,
        "name" : "P23573 (pp) Q9VTX7",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VTX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3123",
        "source" : "1887",
        "target" : "2066",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 3123,
        "name" : "P23573 (pp) P40417",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) P40417",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3122",
        "source" : "1887",
        "target" : "1908",
        "selected" : false,
        "EdgeBetweenness" : 1043.29131469,
        "SUID" : 3122,
        "name" : "P23573 (pp) P13678",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) P13678",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3121",
        "source" : "1887",
        "target" : "1919",
        "selected" : false,
        "EdgeBetweenness" : 3684.54496162,
        "SUID" : 3121,
        "name" : "P23573 (pp) Q960X8",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q960X8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3120",
        "source" : "1887",
        "target" : "1679",
        "selected" : false,
        "EdgeBetweenness" : 914.09325235,
        "SUID" : 3120,
        "name" : "P23573 (pp) Q9VHN1",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VHN1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3119",
        "source" : "1887",
        "target" : "1709",
        "selected" : false,
        "EdgeBetweenness" : 761.42062642,
        "SUID" : 3119,
        "name" : "P23573 (pp) Q9VC60",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VC60",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3118",
        "source" : "1887",
        "target" : "1860",
        "selected" : false,
        "EdgeBetweenness" : 1379.20325683,
        "SUID" : 3118,
        "name" : "P23573 (pp) Q8T965",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q8T965",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3117",
        "source" : "1887",
        "target" : "1855",
        "selected" : false,
        "EdgeBetweenness" : 648.63062653,
        "SUID" : 3117,
        "name" : "P23573 (pp) P25008",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) P25008",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3116",
        "source" : "1887",
        "target" : "1958",
        "selected" : false,
        "EdgeBetweenness" : 1964.85737696,
        "SUID" : 3116,
        "name" : "P23573 (pp) P12982",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) P12982",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3115",
        "source" : "1887",
        "target" : "1850",
        "selected" : false,
        "EdgeBetweenness" : 2460.62239641,
        "SUID" : 3115,
        "name" : "P23573 (pp) Q95TJ9",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q95TJ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3114",
        "source" : "1887",
        "target" : "1849",
        "selected" : false,
        "EdgeBetweenness" : 507.50033638,
        "SUID" : 3114,
        "name" : "P23573 (pp) Q9VL27",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VL27",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3113",
        "source" : "1887",
        "target" : "2110",
        "selected" : false,
        "EdgeBetweenness" : 1036.9811363,
        "SUID" : 3113,
        "name" : "P23573 (pp) Q961D1",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q961D1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3112",
        "source" : "1887",
        "target" : "1847",
        "selected" : false,
        "EdgeBetweenness" : 554.93829535,
        "SUID" : 3112,
        "name" : "P23573 (pp) Q9VZP3",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VZP3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3111",
        "source" : "1887",
        "target" : "1836",
        "selected" : false,
        "EdgeBetweenness" : 548.31418736,
        "SUID" : 3111,
        "name" : "P23573 (pp) Q95U38",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q95U38",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3110",
        "source" : "1887",
        "target" : "1738",
        "selected" : false,
        "EdgeBetweenness" : 984.43130769,
        "SUID" : 3110,
        "name" : "P23573 (pp) Q9VKF2",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VKF2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3109",
        "source" : "1887",
        "target" : "1739",
        "selected" : false,
        "EdgeBetweenness" : 984.43130769,
        "SUID" : 3109,
        "name" : "P23573 (pp) Q9VED4",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VED4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3108",
        "source" : "1887",
        "target" : "1678",
        "selected" : false,
        "EdgeBetweenness" : 2108.68951062,
        "SUID" : 3108,
        "name" : "P23573 (pp) B6VQA1",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) B6VQA1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3107",
        "source" : "1887",
        "target" : "1710",
        "selected" : false,
        "EdgeBetweenness" : 1100.26341192,
        "SUID" : 3107,
        "name" : "P23573 (pp) Q9V490",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9V490",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3106",
        "source" : "1887",
        "target" : "1834",
        "selected" : false,
        "EdgeBetweenness" : 1364.1036296,
        "SUID" : 3106,
        "name" : "P23573 (pp) P07548",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) P07548",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3105",
        "source" : "1887",
        "target" : "1832",
        "selected" : false,
        "EdgeBetweenness" : 498.53529632,
        "SUID" : 3105,
        "name" : "P23573 (pp) P34021",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) P34021",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3104",
        "source" : "1887",
        "target" : "1862",
        "selected" : false,
        "EdgeBetweenness" : 554.93829535,
        "SUID" : 3104,
        "name" : "P23573 (pp) Q9VU23",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VU23",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3103",
        "source" : "1887",
        "target" : "1715",
        "selected" : false,
        "EdgeBetweenness" : 1100.26341192,
        "SUID" : 3103,
        "name" : "P23573 (pp) P13238",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) P13238",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3102",
        "source" : "1887",
        "target" : "1859",
        "selected" : false,
        "EdgeBetweenness" : 597.80390065,
        "SUID" : 3102,
        "name" : "P23573 (pp) Q9VNE1",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VNE1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3101",
        "source" : "1887",
        "target" : "1857",
        "selected" : false,
        "EdgeBetweenness" : 507.50033638,
        "SUID" : 3101,
        "name" : "P23573 (pp) Q9VL21",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VL21",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3100",
        "source" : "1887",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 1598.41570452,
        "SUID" : 3100,
        "name" : "P23573 (pp) A1Z6E0",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) A1Z6E0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3099",
        "source" : "1887",
        "target" : "1713",
        "selected" : false,
        "EdgeBetweenness" : 1100.26341192,
        "SUID" : 3099,
        "name" : "P23573 (pp) O46084",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) O46084",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3098",
        "source" : "1887",
        "target" : "1839",
        "selected" : false,
        "EdgeBetweenness" : 468.69845366,
        "SUID" : 3098,
        "name" : "P23573 (pp) Q9VT28",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VT28",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3097",
        "source" : "1887",
        "target" : "1851",
        "selected" : false,
        "EdgeBetweenness" : 468.69845366,
        "SUID" : 3097,
        "name" : "P23573 (pp) Q27297",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q27297",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3096",
        "source" : "1887",
        "target" : "1707",
        "selected" : false,
        "EdgeBetweenness" : 803.36057572,
        "SUID" : 3096,
        "name" : "P23573 (pp) Q9Y149",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9Y149",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3095",
        "source" : "1887",
        "target" : "1717",
        "selected" : false,
        "EdgeBetweenness" : 1360.06954103,
        "SUID" : 3095,
        "name" : "P23573 (pp) Q9VB23",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q9VB23",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3094",
        "source" : "1887",
        "target" : "1848",
        "selected" : false,
        "EdgeBetweenness" : 1605.30722949,
        "SUID" : 3094,
        "name" : "P23573 (pp) Q7K0S9",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) Q7K0S9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3093",
        "source" : "1887",
        "target" : "1702",
        "selected" : false,
        "EdgeBetweenness" : 1730.86342271,
        "SUID" : 3093,
        "name" : "P23573 (pp) P14785",
        "interaction" : "pp",
        "shared_name" : "P23573 (pp) P14785",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3092",
        "source" : "1885",
        "target" : "1884",
        "selected" : false,
        "EdgeBetweenness" : 985.55187191,
        "SUID" : 3092,
        "name" : "Q9W237 (pp) Q9VWC4",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) Q9VWC4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3091",
        "source" : "1885",
        "target" : "2057",
        "selected" : false,
        "EdgeBetweenness" : 969.80733614,
        "SUID" : 3091,
        "name" : "Q9W237 (pp) Q9W191",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) Q9W191",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3090",
        "source" : "1885",
        "target" : "1883",
        "selected" : false,
        "EdgeBetweenness" : 921.29010514,
        "SUID" : 3090,
        "name" : "Q9W237 (pp) Q01644",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) Q01644",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3089",
        "source" : "1885",
        "target" : "1882",
        "selected" : false,
        "EdgeBetweenness" : 1202.91754501,
        "SUID" : 3089,
        "name" : "Q9W237 (pp) Q9VSB2",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) Q9VSB2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3088",
        "source" : "1885",
        "target" : "1881",
        "selected" : false,
        "EdgeBetweenness" : 1037.07899921,
        "SUID" : 3088,
        "name" : "Q9W237 (pp) Q9VNR2",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) Q9VNR2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3087",
        "source" : "1885",
        "target" : "1880",
        "selected" : false,
        "EdgeBetweenness" : 2126.67738075,
        "SUID" : 3087,
        "name" : "Q9W237 (pp) A1ZAU8",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) A1ZAU8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3086",
        "source" : "1885",
        "target" : "2102",
        "selected" : false,
        "EdgeBetweenness" : 880.80721821,
        "SUID" : 3086,
        "name" : "Q9W237 (pp) Q9V3F2",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) Q9V3F2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3085",
        "source" : "1885",
        "target" : "1928",
        "selected" : false,
        "EdgeBetweenness" : 969.18828402,
        "SUID" : 3085,
        "name" : "Q9W237 (pp) A1Z9I0",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) A1Z9I0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3084",
        "source" : "1885",
        "target" : "1927",
        "selected" : false,
        "EdgeBetweenness" : 2330.63135511,
        "SUID" : 3084,
        "name" : "Q9W237 (pp) P15330",
        "interaction" : "pp",
        "shared_name" : "Q9W237 (pp) P15330",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3083",
        "source" : "1880",
        "target" : "2003",
        "selected" : false,
        "EdgeBetweenness" : 936.4198417,
        "SUID" : 3083,
        "name" : "A1ZAU8 (pp) Q6NR30",
        "interaction" : "pp",
        "shared_name" : "A1ZAU8 (pp) Q6NR30",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3082",
        "source" : "1880",
        "target" : "1699",
        "selected" : false,
        "EdgeBetweenness" : 786.70503248,
        "SUID" : 3082,
        "name" : "A1ZAU8 (pp) Q23973",
        "interaction" : "pp",
        "shared_name" : "A1ZAU8 (pp) Q23973",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3081",
        "source" : "1880",
        "target" : "1959",
        "selected" : false,
        "EdgeBetweenness" : 667.58760598,
        "SUID" : 3081,
        "name" : "A1ZAU8 (pp) P09491",
        "interaction" : "pp",
        "shared_name" : "A1ZAU8 (pp) P09491",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3080",
        "source" : "1880",
        "target" : "1773",
        "selected" : false,
        "EdgeBetweenness" : 1242.15368158,
        "SUID" : 3080,
        "name" : "A1ZAU8 (pp) P08985",
        "interaction" : "pp",
        "shared_name" : "A1ZAU8 (pp) P08985",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3079",
        "source" : "1880",
        "target" : "1742",
        "selected" : false,
        "EdgeBetweenness" : 1426.10069824,
        "SUID" : 3079,
        "name" : "A1ZAU8 (pp) Q9VSH4",
        "interaction" : "pp",
        "shared_name" : "A1ZAU8 (pp) Q9VSH4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3078",
        "source" : "1879",
        "target" : "1878",
        "selected" : false,
        "EdgeBetweenness" : 781.21486475,
        "SUID" : 3078,
        "name" : "P13607 (pp) Q95029",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q95029",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3077",
        "source" : "1879",
        "target" : "1877",
        "selected" : false,
        "EdgeBetweenness" : 2106.76628242,
        "SUID" : 3077,
        "name" : "P13607 (pp) O96607",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) O96607",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3076",
        "source" : "1879",
        "target" : "2062",
        "selected" : false,
        "EdgeBetweenness" : 1057.56985338,
        "SUID" : 3076,
        "name" : "P13607 (pp) Q9VAP2",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q9VAP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3075",
        "source" : "1879",
        "target" : "1876",
        "selected" : false,
        "EdgeBetweenness" : 2254.19726236,
        "SUID" : 3075,
        "name" : "P13607 (pp) A1Z8H7",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) A1Z8H7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3074",
        "source" : "1879",
        "target" : "2039",
        "selected" : false,
        "EdgeBetweenness" : 2053.45749678,
        "SUID" : 3074,
        "name" : "P13607 (pp) Q8SZP2",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q8SZP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3073",
        "source" : "1879",
        "target" : "1875",
        "selected" : false,
        "EdgeBetweenness" : 2205.33702377,
        "SUID" : 3073,
        "name" : "P13607 (pp) Q9W4B3",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q9W4B3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3072",
        "source" : "1879",
        "target" : "1874",
        "selected" : false,
        "EdgeBetweenness" : 1306.67897555,
        "SUID" : 3072,
        "name" : "P13607 (pp) Q9VK34",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q9VK34",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3071",
        "source" : "1879",
        "target" : "1873",
        "selected" : false,
        "EdgeBetweenness" : 1178.97428783,
        "SUID" : 3071,
        "name" : "P13607 (pp) Q9VEX4",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q9VEX4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3070",
        "source" : "1879",
        "target" : "1872",
        "selected" : false,
        "EdgeBetweenness" : 2697.80681536,
        "SUID" : 3070,
        "name" : "P13607 (pp) P49630",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) P49630",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3069",
        "source" : "1879",
        "target" : "2120",
        "selected" : false,
        "EdgeBetweenness" : 2063.09619857,
        "SUID" : 3069,
        "name" : "P13607 (pp) Q9VRX7",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q9VRX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3068",
        "source" : "1879",
        "target" : "1953",
        "selected" : false,
        "EdgeBetweenness" : 1251.72162583,
        "SUID" : 3068,
        "name" : "P13607 (pp) Q9W379",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q9W379",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3067",
        "source" : "1879",
        "target" : "1952",
        "selected" : false,
        "EdgeBetweenness" : 1540.76322999,
        "SUID" : 3067,
        "name" : "P13607 (pp) Q9XTN4",
        "interaction" : "pp",
        "shared_name" : "P13607 (pp) Q9XTN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3066",
        "source" : "1878",
        "target" : "1634",
        "selected" : false,
        "EdgeBetweenness" : 590.53169555,
        "SUID" : 3066,
        "name" : "Q95029 (pp) Q9VXL1",
        "interaction" : "pp",
        "shared_name" : "Q95029 (pp) Q9VXL1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3065",
        "source" : "1878",
        "target" : "1633",
        "selected" : false,
        "EdgeBetweenness" : 538.24428723,
        "SUID" : 3065,
        "name" : "Q95029 (pp) Q8IRZ1",
        "interaction" : "pp",
        "shared_name" : "Q95029 (pp) Q8IRZ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3064",
        "source" : "1872",
        "target" : "1980",
        "selected" : false,
        "EdgeBetweenness" : 1277.81255646,
        "SUID" : 3064,
        "name" : "P49630 (pp) Q9VIY9",
        "interaction" : "pp",
        "shared_name" : "P49630 (pp) Q9VIY9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3063",
        "source" : "1872",
        "target" : "1825",
        "selected" : false,
        "EdgeBetweenness" : 947.8886252,
        "SUID" : 3063,
        "name" : "P49630 (pp) Q9VTS9",
        "interaction" : "pp",
        "shared_name" : "P49630 (pp) Q9VTS9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3062",
        "source" : "1872",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 1523.08273233,
        "SUID" : 3062,
        "name" : "P49630 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "P49630 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3061",
        "source" : "1872",
        "target" : "1778",
        "selected" : false,
        "EdgeBetweenness" : 1477.7629341,
        "SUID" : 3061,
        "name" : "P49630 (pp) Q9VF74",
        "interaction" : "pp",
        "shared_name" : "P49630 (pp) Q9VF74",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3060",
        "source" : "1872",
        "target" : "2001",
        "selected" : false,
        "EdgeBetweenness" : 1252.12599882,
        "SUID" : 3060,
        "name" : "P49630 (pp) Q8MLW7",
        "interaction" : "pp",
        "shared_name" : "P49630 (pp) Q8MLW7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3059",
        "source" : "1871",
        "target" : "2136",
        "selected" : false,
        "EdgeBetweenness" : 2698.76205663,
        "SUID" : 3059,
        "name" : "P41093 (pp) P08182",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) P08182",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3058",
        "source" : "1871",
        "target" : "1870",
        "selected" : false,
        "EdgeBetweenness" : 435.5963342,
        "SUID" : 3058,
        "name" : "P41093 (pp) Q9W4M0",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q9W4M0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3057",
        "source" : "1871",
        "target" : "1978",
        "selected" : false,
        "EdgeBetweenness" : 792.37128166,
        "SUID" : 3057,
        "name" : "P41093 (pp) Q9VTR2",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q9VTR2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3056",
        "source" : "1871",
        "target" : "1869",
        "selected" : false,
        "EdgeBetweenness" : 531.05771141,
        "SUID" : 3056,
        "name" : "P41093 (pp) Q9VLG3",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q9VLG3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3055",
        "source" : "1871",
        "target" : "2103",
        "selected" : false,
        "EdgeBetweenness" : 891.08436055,
        "SUID" : 3055,
        "name" : "P41093 (pp) Q9VA53",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q9VA53",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3054",
        "source" : "1871",
        "target" : "1881",
        "selected" : false,
        "EdgeBetweenness" : 582.58432217,
        "SUID" : 3054,
        "name" : "P41093 (pp) Q9VNR2",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q9VNR2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3053",
        "source" : "1871",
        "target" : "1868",
        "selected" : false,
        "EdgeBetweenness" : 1409.21990938,
        "SUID" : 3053,
        "name" : "P41093 (pp) Q24117",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q24117",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3052",
        "source" : "1871",
        "target" : "1867",
        "selected" : false,
        "EdgeBetweenness" : 1273.41428005,
        "SUID" : 3052,
        "name" : "P41093 (pp) Q0E961",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q0E961",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3051",
        "source" : "1871",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 1144.73897437,
        "SUID" : 3051,
        "name" : "P41093 (pp) A1ZA92",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) A1ZA92",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3050",
        "source" : "1871",
        "target" : "1866",
        "selected" : false,
        "EdgeBetweenness" : 435.5963342,
        "SUID" : 3050,
        "name" : "P41093 (pp) Q9VHC7",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q9VHC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3049",
        "source" : "1871",
        "target" : "1865",
        "selected" : false,
        "EdgeBetweenness" : 654.39653384,
        "SUID" : 3049,
        "name" : "P41093 (pp) Q8IR26",
        "interaction" : "pp",
        "shared_name" : "P41093 (pp) Q8IR26",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3048",
        "source" : "1845",
        "target" : "1623",
        "selected" : false,
        "EdgeBetweenness" : 2373.57055101,
        "SUID" : 3048,
        "name" : "Q8SYG2 (pp) Q9W3N6",
        "interaction" : "pp",
        "shared_name" : "Q8SYG2 (pp) Q9W3N6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3047",
        "source" : "1845",
        "target" : "1812",
        "selected" : false,
        "EdgeBetweenness" : 826.71612535,
        "SUID" : 3047,
        "name" : "Q8SYG2 (pp) O46106",
        "interaction" : "pp",
        "shared_name" : "Q8SYG2 (pp) O46106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3046",
        "source" : "1845",
        "target" : "1837",
        "selected" : false,
        "EdgeBetweenness" : 410.86407331,
        "SUID" : 3046,
        "name" : "Q8SYG2 (pp) O46070",
        "interaction" : "pp",
        "shared_name" : "Q8SYG2 (pp) O46070",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3045",
        "source" : "1845",
        "target" : "2115",
        "selected" : false,
        "EdgeBetweenness" : 1154.72411986,
        "SUID" : 3045,
        "name" : "Q8SYG2 (pp) Q9W0F5",
        "interaction" : "pp",
        "shared_name" : "Q8SYG2 (pp) Q9W0F5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3044",
        "source" : "1845",
        "target" : "1606",
        "selected" : false,
        "EdgeBetweenness" : 919.73481807,
        "SUID" : 3044,
        "name" : "Q8SYG2 (pp) Q9VK21",
        "interaction" : "pp",
        "shared_name" : "Q8SYG2 (pp) Q9VK21",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3043",
        "source" : "1845",
        "target" : "2130",
        "selected" : false,
        "EdgeBetweenness" : 799.48988329,
        "SUID" : 3043,
        "name" : "Q8SYG2 (pp) P46824",
        "interaction" : "pp",
        "shared_name" : "Q8SYG2 (pp) P46824",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3042",
        "source" : "1845",
        "target" : "1891",
        "selected" : false,
        "EdgeBetweenness" : 796.09513385,
        "SUID" : 3042,
        "name" : "Q8SYG2 (pp) P50445",
        "interaction" : "pp",
        "shared_name" : "Q8SYG2 (pp) P50445",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3041",
        "source" : "1845",
        "target" : "1859",
        "selected" : false,
        "EdgeBetweenness" : 357.18334043,
        "SUID" : 3041,
        "name" : "Q8SYG2 (pp) Q9VNE1",
        "interaction" : "pp",
        "shared_name" : "Q8SYG2 (pp) Q9VNE1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3040",
        "source" : "1843",
        "target" : "1826",
        "selected" : false,
        "EdgeBetweenness" : 623.73636166,
        "SUID" : 3040,
        "name" : "Q0E940 (pp) Q9VMN6",
        "interaction" : "pp",
        "shared_name" : "Q0E940 (pp) Q9VMN6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3039",
        "source" : "1843",
        "target" : "1825",
        "selected" : false,
        "EdgeBetweenness" : 1534.78874906,
        "SUID" : 3039,
        "name" : "Q0E940 (pp) Q9VTS9",
        "interaction" : "pp",
        "shared_name" : "Q0E940 (pp) Q9VTS9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3038",
        "source" : "1843",
        "target" : "1824",
        "selected" : false,
        "EdgeBetweenness" : 1096.43558126,
        "SUID" : 3038,
        "name" : "Q0E940 (pp) Q9U3Z7",
        "interaction" : "pp",
        "shared_name" : "Q0E940 (pp) Q9U3Z7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3037",
        "source" : "1843",
        "target" : "1823",
        "selected" : false,
        "EdgeBetweenness" : 923.73440841,
        "SUID" : 3037,
        "name" : "Q0E940 (pp) Q9VN25",
        "interaction" : "pp",
        "shared_name" : "Q0E940 (pp) Q9VN25",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3036",
        "source" : "1840",
        "target" : "1850",
        "selected" : false,
        "EdgeBetweenness" : 1270.26216941,
        "SUID" : 3036,
        "name" : "P91943 (pp) Q95TJ9",
        "interaction" : "pp",
        "shared_name" : "P91943 (pp) Q95TJ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3035",
        "source" : "1840",
        "target" : "1852",
        "selected" : false,
        "EdgeBetweenness" : 224.78974537,
        "SUID" : 3035,
        "name" : "P91943 (pp) O97143",
        "interaction" : "pp",
        "shared_name" : "P91943 (pp) O97143",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3034",
        "source" : "1840",
        "target" : "1859",
        "selected" : false,
        "EdgeBetweenness" : 271.50734376,
        "SUID" : 3034,
        "name" : "P91943 (pp) Q9VNE1",
        "interaction" : "pp",
        "shared_name" : "P91943 (pp) Q9VNE1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3033",
        "source" : "1840",
        "target" : "1888",
        "selected" : false,
        "EdgeBetweenness" : 461.81192489,
        "SUID" : 3033,
        "name" : "P91943 (pp) P48609",
        "interaction" : "pp",
        "shared_name" : "P91943 (pp) P48609",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3032",
        "source" : "1840",
        "target" : "1582",
        "selected" : false,
        "EdgeBetweenness" : 908.00913677,
        "SUID" : 3032,
        "name" : "P91943 (pp) Q9V9R2",
        "interaction" : "pp",
        "shared_name" : "P91943 (pp) Q9V9R2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3031",
        "source" : "1840",
        "target" : "1679",
        "selected" : false,
        "EdgeBetweenness" : 446.46344085,
        "SUID" : 3031,
        "name" : "P91943 (pp) Q9VHN1",
        "interaction" : "pp",
        "shared_name" : "P91943 (pp) Q9VHN1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3030",
        "source" : "1840",
        "target" : "1581",
        "selected" : false,
        "EdgeBetweenness" : 1926.18767755,
        "SUID" : 3030,
        "name" : "P91943 (pp) O61661",
        "interaction" : "pp",
        "shared_name" : "P91943 (pp) O61661",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3029",
        "source" : "1840",
        "target" : "1580",
        "selected" : false,
        "EdgeBetweenness" : 1548.7780105,
        "SUID" : 3029,
        "name" : "P91943 (pp) Q9VGI8",
        "interaction" : "pp",
        "shared_name" : "P91943 (pp) Q9VGI8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3028",
        "source" : "1827",
        "target" : "1562",
        "selected" : false,
        "EdgeBetweenness" : 1360.77235014,
        "SUID" : 3028,
        "name" : "O76932 (pp) P42282",
        "interaction" : "pp",
        "shared_name" : "O76932 (pp) P42282",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3027",
        "source" : "1827",
        "target" : "1575",
        "selected" : false,
        "EdgeBetweenness" : 1751.04649129,
        "SUID" : 3027,
        "name" : "O76932 (pp) O76908",
        "interaction" : "pp",
        "shared_name" : "O76932 (pp) O76908",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3026",
        "source" : "1827",
        "target" : "2007",
        "selected" : false,
        "EdgeBetweenness" : 1189.22504377,
        "SUID" : 3026,
        "name" : "O76932 (pp) Q9VTU3",
        "interaction" : "pp",
        "shared_name" : "O76932 (pp) Q9VTU3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3025",
        "source" : "1827",
        "target" : "1582",
        "selected" : false,
        "EdgeBetweenness" : 597.69552523,
        "SUID" : 3025,
        "name" : "O76932 (pp) Q9V9R2",
        "interaction" : "pp",
        "shared_name" : "O76932 (pp) Q9V9R2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3024",
        "source" : "1827",
        "target" : "1736",
        "selected" : false,
        "EdgeBetweenness" : 721.33578898,
        "SUID" : 3024,
        "name" : "O76932 (pp) P49762",
        "interaction" : "pp",
        "shared_name" : "O76932 (pp) P49762",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3023",
        "source" : "1823",
        "target" : "1808",
        "selected" : false,
        "EdgeBetweenness" : 515.22337427,
        "SUID" : 3023,
        "name" : "Q9VN25 (pp) Q9VDE3",
        "interaction" : "pp",
        "shared_name" : "Q9VN25 (pp) Q9VDE3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3022",
        "source" : "1823",
        "target" : "1816",
        "selected" : false,
        "EdgeBetweenness" : 533.47866723,
        "SUID" : 3022,
        "name" : "Q9VN25 (pp) A1ZAX1",
        "interaction" : "pp",
        "shared_name" : "Q9VN25 (pp) A1ZAX1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3021",
        "source" : "1810",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 1201.94409671,
        "SUID" : 3021,
        "name" : "P54367 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "P54367 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3020",
        "source" : "1809",
        "target" : "2089",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3020,
        "name" : "Q9VJK4 (pp) Q8IRH5",
        "interaction" : "pp",
        "shared_name" : "Q9VJK4 (pp) Q8IRH5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3019",
        "source" : "1809",
        "target" : "1809",
        "selected" : false,
        "SUID" : 3019,
        "name" : "Q9VJK4 (pp) Q9VJK4",
        "interaction" : "pp",
        "shared_name" : "Q9VJK4 (pp) Q9VJK4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3018",
        "source" : "1807",
        "target" : "2154",
        "selected" : false,
        "EdgeBetweenness" : 653.48724416,
        "SUID" : 3018,
        "name" : "Q9V9E3 (pp) Q9VLZ1",
        "interaction" : "pp",
        "shared_name" : "Q9V9E3 (pp) Q9VLZ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3017",
        "source" : "1807",
        "target" : "2124",
        "selected" : false,
        "EdgeBetweenness" : 2016.81737024,
        "SUID" : 3017,
        "name" : "Q9V9E3 (pp) Q9VPS5",
        "interaction" : "pp",
        "shared_name" : "Q9V9E3 (pp) Q9VPS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3016",
        "source" : "1806",
        "target" : "1805",
        "selected" : false,
        "EdgeBetweenness" : 914.70509062,
        "SUID" : 3016,
        "name" : "Q9VZS5 (pp) Q9VT19",
        "interaction" : "pp",
        "shared_name" : "Q9VZS5 (pp) Q9VT19",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3015",
        "source" : "1806",
        "target" : "1804",
        "selected" : false,
        "EdgeBetweenness" : 753.27773613,
        "SUID" : 3015,
        "name" : "Q9VZS5 (pp) P23757",
        "interaction" : "pp",
        "shared_name" : "Q9VZS5 (pp) P23757",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3014",
        "source" : "1805",
        "target" : "1682",
        "selected" : false,
        "EdgeBetweenness" : 1613.22379266,
        "SUID" : 3014,
        "name" : "Q9VT19 (pp) P29310",
        "interaction" : "pp",
        "shared_name" : "Q9VT19 (pp) P29310",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3013",
        "source" : "1805",
        "target" : "1681",
        "selected" : false,
        "EdgeBetweenness" : 2068.45388247,
        "SUID" : 3013,
        "name" : "Q9VT19 (pp) P55830",
        "interaction" : "pp",
        "shared_name" : "Q9VT19 (pp) P55830",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3012",
        "source" : "1805",
        "target" : "1680",
        "selected" : false,
        "EdgeBetweenness" : 798.12082851,
        "SUID" : 3012,
        "name" : "Q9VT19 (pp) Q9VNE2",
        "interaction" : "pp",
        "shared_name" : "Q9VT19 (pp) Q9VNE2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3011",
        "source" : "1803",
        "target" : "1802",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3011,
        "name" : "D1Z3A1 (pp) P10041",
        "interaction" : "pp",
        "shared_name" : "D1Z3A1 (pp) P10041",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3010",
        "source" : "1795",
        "target" : "1868",
        "selected" : false,
        "EdgeBetweenness" : 1744.84209445,
        "SUID" : 3010,
        "name" : "P36241 (pp) Q24117",
        "interaction" : "pp",
        "shared_name" : "P36241 (pp) Q24117",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3009",
        "source" : "1795",
        "target" : "1794",
        "selected" : false,
        "EdgeBetweenness" : 600.93884224,
        "SUID" : 3009,
        "name" : "P36241 (pp) Q9VZF0",
        "interaction" : "pp",
        "shared_name" : "P36241 (pp) Q9VZF0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3008",
        "source" : "1795",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 2052.02298204,
        "SUID" : 3008,
        "name" : "P36241 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "P36241 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3007",
        "source" : "1795",
        "target" : "1793",
        "selected" : false,
        "EdgeBetweenness" : 1183.48378957,
        "SUID" : 3007,
        "name" : "P36241 (pp) P11420",
        "interaction" : "pp",
        "shared_name" : "P36241 (pp) P11420",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3006",
        "source" : "1795",
        "target" : "1792",
        "selected" : false,
        "EdgeBetweenness" : 987.4912114,
        "SUID" : 3006,
        "name" : "P36241 (pp) A1ZB77",
        "interaction" : "pp",
        "shared_name" : "P36241 (pp) A1ZB77",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3005",
        "source" : "1795",
        "target" : "1791",
        "selected" : false,
        "EdgeBetweenness" : 1361.96773883,
        "SUID" : 3005,
        "name" : "P36241 (pp) Q9VEF5",
        "interaction" : "pp",
        "shared_name" : "P36241 (pp) Q9VEF5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3004",
        "source" : "1795",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 1131.23493844,
        "SUID" : 3004,
        "name" : "P36241 (pp) Q9VQQ9",
        "interaction" : "pp",
        "shared_name" : "P36241 (pp) Q9VQQ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3003",
        "source" : "1795",
        "target" : "1804",
        "selected" : false,
        "EdgeBetweenness" : 1150.28597034,
        "SUID" : 3003,
        "name" : "P36241 (pp) P23757",
        "interaction" : "pp",
        "shared_name" : "P36241 (pp) P23757",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3002",
        "source" : "1790",
        "target" : "1789",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 3002,
        "name" : "P25161 (pp) Q9VTE0",
        "interaction" : "pp",
        "shared_name" : "P25161 (pp) Q9VTE0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3001",
        "source" : "1788",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 1376.02672571,
        "SUID" : 3001,
        "name" : "Q94533 (pp) Q9VQQ9",
        "interaction" : "pp",
        "shared_name" : "Q94533 (pp) Q9VQQ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "3000",
        "source" : "1788",
        "target" : "2049",
        "selected" : false,
        "EdgeBetweenness" : 2358.98875386,
        "SUID" : 3000,
        "name" : "Q94533 (pp) Q9VZF4",
        "interaction" : "pp",
        "shared_name" : "Q94533 (pp) Q9VZF4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2999",
        "source" : "1788",
        "target" : "2097",
        "selected" : false,
        "EdgeBetweenness" : 734.95917274,
        "SUID" : 2999,
        "name" : "Q94533 (pp) Q9VWE4",
        "interaction" : "pp",
        "shared_name" : "Q94533 (pp) Q9VWE4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2998",
        "source" : "1787",
        "target" : "1786",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2998,
        "name" : "Q86BM8 (pp) Q24533",
        "interaction" : "pp",
        "shared_name" : "Q86BM8 (pp) Q24533",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2997",
        "source" : "1785",
        "target" : "1784",
        "selected" : false,
        "EdgeBetweenness" : 549.30116728,
        "SUID" : 2997,
        "name" : "P92177 (pp) P83949",
        "interaction" : "pp",
        "shared_name" : "P92177 (pp) P83949",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2996",
        "source" : "1785",
        "target" : "1783",
        "selected" : false,
        "EdgeBetweenness" : 341.15924442,
        "SUID" : 2996,
        "name" : "P92177 (pp) Q9XTN2",
        "interaction" : "pp",
        "shared_name" : "P92177 (pp) Q9XTN2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2995",
        "source" : "1785",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 974.21437489,
        "SUID" : 2995,
        "name" : "P92177 (pp) Q9VQQ9",
        "interaction" : "pp",
        "shared_name" : "P92177 (pp) Q9VQQ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2994",
        "source" : "1785",
        "target" : "2141",
        "selected" : false,
        "EdgeBetweenness" : 667.37004545,
        "SUID" : 2994,
        "name" : "P92177 (pp) Q24475",
        "interaction" : "pp",
        "shared_name" : "P92177 (pp) Q24475",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2993",
        "source" : "1782",
        "target" : "2037",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2993,
        "name" : "Q9W410 (pp) Q9VZ44",
        "interaction" : "pp",
        "shared_name" : "Q9W410 (pp) Q9VZ44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2992",
        "source" : "1781",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 1724.49937756,
        "SUID" : 2992,
        "name" : "Q9VHE5 (pp) Q9VV44",
        "interaction" : "pp",
        "shared_name" : "Q9VHE5 (pp) Q9VV44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2991",
        "source" : "1781",
        "target" : "1780",
        "selected" : false,
        "EdgeBetweenness" : 672.33940003,
        "SUID" : 2991,
        "name" : "Q9VHE5 (pp) Q9VCR6",
        "interaction" : "pp",
        "shared_name" : "Q9VHE5 (pp) Q9VCR6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2990",
        "source" : "1781",
        "target" : "1779",
        "selected" : false,
        "EdgeBetweenness" : 1448.20937965,
        "SUID" : 2990,
        "name" : "Q9VHE5 (pp) O77237",
        "interaction" : "pp",
        "shared_name" : "Q9VHE5 (pp) O77237",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2989",
        "source" : "1781",
        "target" : "1778",
        "selected" : false,
        "EdgeBetweenness" : 1240.69462379,
        "SUID" : 2989,
        "name" : "Q9VHE5 (pp) Q9VF74",
        "interaction" : "pp",
        "shared_name" : "Q9VHE5 (pp) Q9VF74",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2988",
        "source" : "1781",
        "target" : "1777",
        "selected" : false,
        "EdgeBetweenness" : 642.43404507,
        "SUID" : 2988,
        "name" : "Q9VHE5 (pp) Q9VF34",
        "interaction" : "pp",
        "shared_name" : "Q9VHE5 (pp) Q9VF34",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2987",
        "source" : "1776",
        "target" : "1579",
        "selected" : false,
        "EdgeBetweenness" : 1700.78562667,
        "SUID" : 2987,
        "name" : "Q06559 (pp) Q03043",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q03043",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2986",
        "source" : "1776",
        "target" : "1578",
        "selected" : false,
        "EdgeBetweenness" : 2357.33976135,
        "SUID" : 2986,
        "name" : "Q06559 (pp) Q27934",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q27934",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2985",
        "source" : "1776",
        "target" : "2074",
        "selected" : false,
        "EdgeBetweenness" : 3539.43712868,
        "SUID" : 2985,
        "name" : "Q06559 (pp) O77051",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) O77051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2984",
        "source" : "1776",
        "target" : "2126",
        "selected" : false,
        "EdgeBetweenness" : 2612.03840514,
        "SUID" : 2984,
        "name" : "Q06559 (pp) P07183",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) P07183",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2983",
        "source" : "1776",
        "target" : "1577",
        "selected" : false,
        "EdgeBetweenness" : 3046.94176972,
        "SUID" : 2983,
        "name" : "Q06559 (pp) Q9W5A9",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9W5A9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2982",
        "source" : "1776",
        "target" : "1639",
        "selected" : false,
        "EdgeBetweenness" : 1839.6829627,
        "SUID" : 2982,
        "name" : "Q06559 (pp) Q8IQG1",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q8IQG1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2981",
        "source" : "1776",
        "target" : "2062",
        "selected" : false,
        "EdgeBetweenness" : 3273.848372,
        "SUID" : 2981,
        "name" : "Q06559 (pp) Q9VAP2",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VAP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2980",
        "source" : "1776",
        "target" : "2039",
        "selected" : false,
        "EdgeBetweenness" : 2851.5929472,
        "SUID" : 2980,
        "name" : "Q06559 (pp) Q8SZP2",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q8SZP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2979",
        "source" : "1776",
        "target" : "1616",
        "selected" : false,
        "EdgeBetweenness" : 1215.74464957,
        "SUID" : 2979,
        "name" : "Q06559 (pp) Q8MYW5",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q8MYW5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2978",
        "source" : "1776",
        "target" : "2026",
        "selected" : false,
        "EdgeBetweenness" : 1729.70109861,
        "SUID" : 2978,
        "name" : "Q06559 (pp) P07182",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) P07182",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2977",
        "source" : "1776",
        "target" : "2172",
        "selected" : false,
        "EdgeBetweenness" : 7130.86086391,
        "SUID" : 2977,
        "name" : "Q06559 (pp) A1ZB61",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) A1ZB61",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2976",
        "source" : "1776",
        "target" : "1870",
        "selected" : false,
        "EdgeBetweenness" : 1410.83246936,
        "SUID" : 2976,
        "name" : "Q06559 (pp) Q9W4M0",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9W4M0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2975",
        "source" : "1776",
        "target" : "2135",
        "selected" : false,
        "EdgeBetweenness" : 2319.47439639,
        "SUID" : 2975,
        "name" : "Q06559 (pp) Q9VR19",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VR19",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2974",
        "source" : "1776",
        "target" : "1576",
        "selected" : false,
        "EdgeBetweenness" : 1679.05553184,
        "SUID" : 2974,
        "name" : "Q06559 (pp) A1Z6Q1",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) A1Z6Q1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2973",
        "source" : "1776",
        "target" : "1977",
        "selected" : false,
        "EdgeBetweenness" : 6074.82033219,
        "SUID" : 2973,
        "name" : "Q06559 (pp) Q9VZ45",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VZ45",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2972",
        "source" : "1776",
        "target" : "1575",
        "selected" : false,
        "EdgeBetweenness" : 2844.31509529,
        "SUID" : 2972,
        "name" : "Q06559 (pp) O76908",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) O76908",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2971",
        "source" : "1776",
        "target" : "1673",
        "selected" : false,
        "EdgeBetweenness" : 2955.59073787,
        "SUID" : 2971,
        "name" : "Q06559 (pp) Q7KTA8",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q7KTA8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2970",
        "source" : "1776",
        "target" : "1881",
        "selected" : false,
        "EdgeBetweenness" : 1931.38028603,
        "SUID" : 2970,
        "name" : "Q06559 (pp) Q9VNR2",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VNR2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2969",
        "source" : "1776",
        "target" : "1974",
        "selected" : false,
        "EdgeBetweenness" : 3254.43920932,
        "SUID" : 2969,
        "name" : "Q06559 (pp) A1ZAC8",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) A1ZAC8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2968",
        "source" : "1776",
        "target" : "1608",
        "selected" : false,
        "EdgeBetweenness" : 2498.34370357,
        "SUID" : 2968,
        "name" : "Q06559 (pp) Q8IH13",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q8IH13",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2967",
        "source" : "1776",
        "target" : "1584",
        "selected" : false,
        "EdgeBetweenness" : 3338.69719311,
        "SUID" : 2967,
        "name" : "Q06559 (pp) Q960H6",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q960H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2966",
        "source" : "1776",
        "target" : "1574",
        "selected" : false,
        "EdgeBetweenness" : 2370.65895741,
        "SUID" : 2966,
        "name" : "Q06559 (pp) Q9VV43",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VV43",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2965",
        "source" : "1776",
        "target" : "1973",
        "selected" : false,
        "EdgeBetweenness" : 1301.91273519,
        "SUID" : 2965,
        "name" : "Q06559 (pp) Q6NQZ3",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q6NQZ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2964",
        "source" : "1776",
        "target" : "2042",
        "selected" : false,
        "EdgeBetweenness" : 1820.54333467,
        "SUID" : 2964,
        "name" : "Q06559 (pp) Q9VBD6",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VBD6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2963",
        "source" : "1776",
        "target" : "1667",
        "selected" : false,
        "EdgeBetweenness" : 3045.31321017,
        "SUID" : 2963,
        "name" : "Q06559 (pp) Q9VDJ8",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VDJ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2962",
        "source" : "1776",
        "target" : "1573",
        "selected" : false,
        "EdgeBetweenness" : 1684.01322481,
        "SUID" : 2962,
        "name" : "Q06559 (pp) Q9VTU4",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VTU4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2961",
        "source" : "1776",
        "target" : "1666",
        "selected" : false,
        "EdgeBetweenness" : 3141.70050349,
        "SUID" : 2961,
        "name" : "Q06559 (pp) O76924",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) O76924",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2960",
        "source" : "1776",
        "target" : "1572",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2960,
        "name" : "Q06559 (pp) P22293",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) P22293",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2959",
        "source" : "1776",
        "target" : "1970",
        "selected" : false,
        "EdgeBetweenness" : 3076.41285568,
        "SUID" : 2959,
        "name" : "Q06559 (pp) O97365",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) O97365",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2958",
        "source" : "1776",
        "target" : "1873",
        "selected" : false,
        "EdgeBetweenness" : 2514.559444,
        "SUID" : 2958,
        "name" : "Q06559 (pp) Q9VEX4",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VEX4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2957",
        "source" : "1776",
        "target" : "1949",
        "selected" : false,
        "EdgeBetweenness" : 2302.13196269,
        "SUID" : 2957,
        "name" : "Q06559 (pp) P23696",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) P23696",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2956",
        "source" : "1776",
        "target" : "1921",
        "selected" : false,
        "EdgeBetweenness" : 2418.36648466,
        "SUID" : 2956,
        "name" : "Q06559 (pp) Q9VTP5",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VTP5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2955",
        "source" : "1776",
        "target" : "1571",
        "selected" : false,
        "EdgeBetweenness" : 1761.24628857,
        "SUID" : 2955,
        "name" : "Q06559 (pp) Q9VXT7",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VXT7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2954",
        "source" : "1776",
        "target" : "2120",
        "selected" : false,
        "EdgeBetweenness" : 4503.6701518,
        "SUID" : 2954,
        "name" : "Q06559 (pp) Q9VRX7",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VRX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2953",
        "source" : "1776",
        "target" : "1684",
        "selected" : false,
        "EdgeBetweenness" : 1963.33404394,
        "SUID" : 2953,
        "name" : "Q06559 (pp) Q9VLS5",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VLS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2952",
        "source" : "1776",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 3853.14051946,
        "SUID" : 2952,
        "name" : "Q06559 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2951",
        "source" : "1776",
        "target" : "1634",
        "selected" : false,
        "EdgeBetweenness" : 1480.50884372,
        "SUID" : 2951,
        "name" : "Q06559 (pp) Q9VXL1",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VXL1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2950",
        "source" : "1776",
        "target" : "1866",
        "selected" : false,
        "EdgeBetweenness" : 1410.83246936,
        "SUID" : 2950,
        "name" : "Q06559 (pp) Q9VHC7",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VHC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2949",
        "source" : "1776",
        "target" : "1570",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2949,
        "name" : "Q06559 (pp) Q9VHA7",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VHA7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2948",
        "source" : "1776",
        "target" : "1569",
        "selected" : false,
        "EdgeBetweenness" : 1700.78562667,
        "SUID" : 2948,
        "name" : "Q06559 (pp) Q9VVC3",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VVC3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2947",
        "source" : "1776",
        "target" : "1865",
        "selected" : false,
        "EdgeBetweenness" : 1687.16397431,
        "SUID" : 2947,
        "name" : "Q06559 (pp) Q8IR26",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q8IR26",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2946",
        "source" : "1776",
        "target" : "1568",
        "selected" : false,
        "EdgeBetweenness" : 1286.65822398,
        "SUID" : 2946,
        "name" : "Q06559 (pp) Q868Z9",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q868Z9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2945",
        "source" : "1776",
        "target" : "1764",
        "selected" : false,
        "EdgeBetweenness" : 3972.3801351,
        "SUID" : 2945,
        "name" : "Q06559 (pp) Q9VFP2",
        "interaction" : "pp",
        "shared_name" : "Q06559 (pp) Q9VFP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2944",
        "source" : "1774",
        "target" : "1588",
        "selected" : false,
        "EdgeBetweenness" : 734.13997985,
        "SUID" : 2944,
        "name" : "Q8IR72 (pp) Q9VPT8",
        "interaction" : "pp",
        "shared_name" : "Q8IR72 (pp) Q9VPT8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2943",
        "source" : "1772",
        "target" : "1488",
        "selected" : false,
        "EdgeBetweenness" : 1203.81048501,
        "SUID" : 2943,
        "name" : "P40320 (pp) Q9W4R3",
        "interaction" : "pp",
        "shared_name" : "P40320 (pp) Q9W4R3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2942",
        "source" : "1772",
        "target" : "2054",
        "selected" : false,
        "EdgeBetweenness" : 2296.67527025,
        "SUID" : 2942,
        "name" : "P40320 (pp) Q9VS80",
        "interaction" : "pp",
        "shared_name" : "P40320 (pp) Q9VS80",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2941",
        "source" : "1772",
        "target" : "1909",
        "selected" : false,
        "EdgeBetweenness" : 1087.05803208,
        "SUID" : 2941,
        "name" : "P40320 (pp) Q9VP67",
        "interaction" : "pp",
        "shared_name" : "P40320 (pp) Q9VP67",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2940",
        "source" : "1772",
        "target" : "1487",
        "selected" : false,
        "EdgeBetweenness" : 3466.76383536,
        "SUID" : 2940,
        "name" : "P40320 (pp) Q9V3Z4",
        "interaction" : "pp",
        "shared_name" : "P40320 (pp) Q9V3Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2939",
        "source" : "1772",
        "target" : "2170",
        "selected" : false,
        "EdgeBetweenness" : 1438.64283066,
        "SUID" : 2939,
        "name" : "P40320 (pp) Q9VKS2",
        "interaction" : "pp",
        "shared_name" : "P40320 (pp) Q9VKS2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2938",
        "source" : "1772",
        "target" : "2022",
        "selected" : false,
        "EdgeBetweenness" : 2343.7876821,
        "SUID" : 2938,
        "name" : "P40320 (pp) P20354",
        "interaction" : "pp",
        "shared_name" : "P40320 (pp) P20354",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2937",
        "source" : "1772",
        "target" : "1486",
        "selected" : false,
        "EdgeBetweenness" : 3814.71065927,
        "SUID" : 2937,
        "name" : "P40320 (pp) P09180",
        "interaction" : "pp",
        "shared_name" : "P40320 (pp) P09180",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2936",
        "source" : "1772",
        "target" : "1621",
        "selected" : false,
        "EdgeBetweenness" : 1245.12097539,
        "SUID" : 2936,
        "name" : "P40320 (pp) P48605",
        "interaction" : "pp",
        "shared_name" : "P40320 (pp) P48605",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2935",
        "source" : "1771",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 2279.80482629,
        "SUID" : 2935,
        "name" : "P46223 (pp) Q9VM98",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) Q9VM98",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2934",
        "source" : "1771",
        "target" : "2047",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2934,
        "name" : "P46223 (pp) Q9VLA2",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) Q9VLA2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2933",
        "source" : "1771",
        "target" : "1690",
        "selected" : false,
        "EdgeBetweenness" : 1959.34581681,
        "SUID" : 2933,
        "name" : "P46223 (pp) P05812",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) P05812",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2932",
        "source" : "1771",
        "target" : "1971",
        "selected" : false,
        "EdgeBetweenness" : 2393.13101763,
        "SUID" : 2932,
        "name" : "P46223 (pp) Q9VBP2",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) Q9VBP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2931",
        "source" : "1771",
        "target" : "1583",
        "selected" : false,
        "EdgeBetweenness" : 1170.90111668,
        "SUID" : 2931,
        "name" : "P46223 (pp) Q4V480",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) Q4V480",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2930",
        "source" : "1771",
        "target" : "1994",
        "selected" : false,
        "EdgeBetweenness" : 1575.33667965,
        "SUID" : 2930,
        "name" : "P46223 (pp) A1Z7K9",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) A1Z7K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2929",
        "source" : "1771",
        "target" : "1955",
        "selected" : false,
        "EdgeBetweenness" : 1110.739824,
        "SUID" : 2929,
        "name" : "P46223 (pp) Q9VME5",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) Q9VME5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2928",
        "source" : "1771",
        "target" : "1804",
        "selected" : false,
        "EdgeBetweenness" : 1504.72183463,
        "SUID" : 2928,
        "name" : "P46223 (pp) P23757",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) P23757",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2927",
        "source" : "1771",
        "target" : "1963",
        "selected" : false,
        "EdgeBetweenness" : 1152.9219013,
        "SUID" : 2927,
        "name" : "P46223 (pp) Q9W325",
        "interaction" : "pp",
        "shared_name" : "P46223 (pp) Q9W325",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2926",
        "source" : "1770",
        "target" : "1737",
        "selected" : false,
        "EdgeBetweenness" : 1375.96231958,
        "SUID" : 2926,
        "name" : "P31009 (pp) Q9Y165",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q9Y165",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2925",
        "source" : "1770",
        "target" : "1618",
        "selected" : false,
        "EdgeBetweenness" : 1450.97284852,
        "SUID" : 2925,
        "name" : "P31009 (pp) Q9VZZ6",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q9VZZ6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2924",
        "source" : "1770",
        "target" : "1617",
        "selected" : false,
        "EdgeBetweenness" : 2430.21990294,
        "SUID" : 2924,
        "name" : "P31009 (pp) Q9VG62",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q9VG62",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2923",
        "source" : "1770",
        "target" : "2074",
        "selected" : false,
        "EdgeBetweenness" : 1987.51939666,
        "SUID" : 2923,
        "name" : "P31009 (pp) O77051",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) O77051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2922",
        "source" : "1770",
        "target" : "2126",
        "selected" : false,
        "EdgeBetweenness" : 1284.22788306,
        "SUID" : 2922,
        "name" : "P31009 (pp) P07183",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) P07183",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2921",
        "source" : "1770",
        "target" : "1651",
        "selected" : false,
        "EdgeBetweenness" : 1503.9261952,
        "SUID" : 2921,
        "name" : "P31009 (pp) Q7YU81",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q7YU81",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2920",
        "source" : "1770",
        "target" : "2039",
        "selected" : false,
        "EdgeBetweenness" : 1608.50612105,
        "SUID" : 2920,
        "name" : "P31009 (pp) Q8SZP2",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q8SZP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2919",
        "source" : "1770",
        "target" : "1616",
        "selected" : false,
        "EdgeBetweenness" : 730.53992934,
        "SUID" : 2919,
        "name" : "P31009 (pp) Q8MYW5",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q8MYW5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2918",
        "source" : "1770",
        "target" : "2139",
        "selected" : false,
        "EdgeBetweenness" : 1575.96434741,
        "SUID" : 2918,
        "name" : "P31009 (pp) Q9VVV6",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q9VVV6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2917",
        "source" : "1770",
        "target" : "1615",
        "selected" : false,
        "EdgeBetweenness" : 1145.22081028,
        "SUID" : 2917,
        "name" : "P31009 (pp) Q9VAV6",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q9VAV6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2916",
        "source" : "1770",
        "target" : "1837",
        "selected" : false,
        "EdgeBetweenness" : 1996.53231163,
        "SUID" : 2916,
        "name" : "P31009 (pp) O46070",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) O46070",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2915",
        "source" : "1770",
        "target" : "1685",
        "selected" : false,
        "EdgeBetweenness" : 2251.39658406,
        "SUID" : 2915,
        "name" : "P31009 (pp) Q8IH18",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q8IH18",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2914",
        "source" : "1770",
        "target" : "1614",
        "selected" : false,
        "EdgeBetweenness" : 875.93062498,
        "SUID" : 2914,
        "name" : "P31009 (pp) Q9VPU3",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q9VPU3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2913",
        "source" : "1770",
        "target" : "1613",
        "selected" : false,
        "EdgeBetweenness" : 2724.79577268,
        "SUID" : 2913,
        "name" : "P31009 (pp) Q9Y091",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q9Y091",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2912",
        "source" : "1770",
        "target" : "1927",
        "selected" : false,
        "EdgeBetweenness" : 3000.14100438,
        "SUID" : 2912,
        "name" : "P31009 (pp) P15330",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) P15330",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2911",
        "source" : "1770",
        "target" : "1612",
        "selected" : false,
        "EdgeBetweenness" : 1270.68619133,
        "SUID" : 2911,
        "name" : "P31009 (pp) Q9VMI8",
        "interaction" : "pp",
        "shared_name" : "P31009 (pp) Q9VMI8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2910",
        "source" : "1769",
        "target" : "2147",
        "selected" : false,
        "EdgeBetweenness" : 1094.36067731,
        "SUID" : 2910,
        "name" : "Q9V3J8 (pp) Q9VBX2",
        "interaction" : "pp",
        "shared_name" : "Q9V3J8 (pp) Q9VBX2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2909",
        "source" : "1768",
        "target" : "1919",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2909,
        "name" : "O02373 (pp) Q960X8",
        "interaction" : "pp",
        "shared_name" : "O02373 (pp) Q960X8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2908",
        "source" : "1767",
        "target" : "1766",
        "selected" : false,
        "EdgeBetweenness" : 467.55813726,
        "SUID" : 2908,
        "name" : "Q9W5E0 (pp) P45890",
        "interaction" : "pp",
        "shared_name" : "Q9W5E0 (pp) P45890",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2907",
        "source" : "1767",
        "target" : "1979",
        "selected" : false,
        "EdgeBetweenness" : 674.35034192,
        "SUID" : 2907,
        "name" : "Q9W5E0 (pp) Q8IQI1",
        "interaction" : "pp",
        "shared_name" : "Q9W5E0 (pp) Q8IQI1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2906",
        "source" : "1767",
        "target" : "1765",
        "selected" : false,
        "EdgeBetweenness" : 948.7092481,
        "SUID" : 2906,
        "name" : "Q9W5E0 (pp) Q9VEA2",
        "interaction" : "pp",
        "shared_name" : "Q9W5E0 (pp) Q9VEA2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2905",
        "source" : "1767",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 1492.34363429,
        "SUID" : 2905,
        "name" : "Q9W5E0 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "Q9W5E0 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2904",
        "source" : "1767",
        "target" : "1764",
        "selected" : false,
        "EdgeBetweenness" : 914.72542988,
        "SUID" : 2904,
        "name" : "Q9W5E0 (pp) Q9VFP2",
        "interaction" : "pp",
        "shared_name" : "Q9W5E0 (pp) Q9VFP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2903",
        "source" : "1767",
        "target" : "1763",
        "selected" : false,
        "EdgeBetweenness" : 1000.15466659,
        "SUID" : 2903,
        "name" : "Q9W5E0 (pp) Q9VAW8",
        "interaction" : "pp",
        "shared_name" : "Q9W5E0 (pp) Q9VAW8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2902",
        "source" : "1767",
        "target" : "2097",
        "selected" : false,
        "EdgeBetweenness" : 597.87257046,
        "SUID" : 2902,
        "name" : "Q9W5E0 (pp) Q9VWE4",
        "interaction" : "pp",
        "shared_name" : "Q9W5E0 (pp) Q9VWE4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2901",
        "source" : "1762",
        "target" : "1761",
        "selected" : false,
        "EdgeBetweenness" : 840.07885974,
        "SUID" : 2901,
        "name" : "Q03334 (pp) Q9VRV3",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9VRV3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2900",
        "source" : "1762",
        "target" : "1760",
        "selected" : false,
        "EdgeBetweenness" : 1111.61888088,
        "SUID" : 2900,
        "name" : "Q03334 (pp) Q9V9X4",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9V9X4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2899",
        "source" : "1762",
        "target" : "1759",
        "selected" : false,
        "EdgeBetweenness" : 794.87967987,
        "SUID" : 2899,
        "name" : "Q03334 (pp) A1Z8I9",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) A1Z8I9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2898",
        "source" : "1762",
        "target" : "1758",
        "selected" : false,
        "EdgeBetweenness" : 1740.76968334,
        "SUID" : 2898,
        "name" : "Q03334 (pp) Q9VVR6",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9VVR6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2897",
        "source" : "1762",
        "target" : "1883",
        "selected" : false,
        "EdgeBetweenness" : 1370.49856886,
        "SUID" : 2897,
        "name" : "Q03334 (pp) Q01644",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q01644",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2896",
        "source" : "1762",
        "target" : "1977",
        "selected" : false,
        "EdgeBetweenness" : 3551.36067547,
        "SUID" : 2896,
        "name" : "Q03334 (pp) Q9VZ45",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9VZ45",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2895",
        "source" : "1762",
        "target" : "2022",
        "selected" : false,
        "EdgeBetweenness" : 2503.63669645,
        "SUID" : 2895,
        "name" : "Q03334 (pp) P20354",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) P20354",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2894",
        "source" : "1762",
        "target" : "1893",
        "selected" : false,
        "EdgeBetweenness" : 3011.35189986,
        "SUID" : 2894,
        "name" : "Q03334 (pp) A1Z743",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) A1Z743",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2893",
        "source" : "1762",
        "target" : "1757",
        "selected" : false,
        "EdgeBetweenness" : 1392.46122149,
        "SUID" : 2893,
        "name" : "Q03334 (pp) Q9W053",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9W053",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2892",
        "source" : "1762",
        "target" : "1882",
        "selected" : false,
        "EdgeBetweenness" : 1175.47605894,
        "SUID" : 2892,
        "name" : "Q03334 (pp) Q9VSB2",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9VSB2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2891",
        "source" : "1762",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 3174.33266571,
        "SUID" : 2891,
        "name" : "Q03334 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2890",
        "source" : "1762",
        "target" : "1756",
        "selected" : false,
        "EdgeBetweenness" : 794.87967987,
        "SUID" : 2890,
        "name" : "Q03334 (pp) A1ZAU6",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) A1ZAU6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2889",
        "source" : "1762",
        "target" : "2005",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2889,
        "name" : "Q03334 (pp) Q9VDA2",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9VDA2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2888",
        "source" : "1762",
        "target" : "1755",
        "selected" : false,
        "EdgeBetweenness" : 1401.28214921,
        "SUID" : 2888,
        "name" : "Q03334 (pp) Q5BI03",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q5BI03",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2887",
        "source" : "1762",
        "target" : "1910",
        "selected" : false,
        "EdgeBetweenness" : 2220.53274866,
        "SUID" : 2887,
        "name" : "Q03334 (pp) Q9VME1",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9VME1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2886",
        "source" : "1762",
        "target" : "1777",
        "selected" : false,
        "EdgeBetweenness" : 1574.43970832,
        "SUID" : 2886,
        "name" : "Q03334 (pp) Q9VF34",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) Q9VF34",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2885",
        "source" : "1762",
        "target" : "1784",
        "selected" : false,
        "EdgeBetweenness" : 2018.17700914,
        "SUID" : 2885,
        "name" : "Q03334 (pp) P83949",
        "interaction" : "pp",
        "shared_name" : "Q03334 (pp) P83949",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2884",
        "source" : "1748",
        "target" : "2038",
        "selected" : false,
        "EdgeBetweenness" : 1662.70217412,
        "SUID" : 2884,
        "name" : "Q8MLY8 (pp) Q9VI60",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VI60",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2883",
        "source" : "1748",
        "target" : "1984",
        "selected" : false,
        "EdgeBetweenness" : 1866.21058999,
        "SUID" : 2883,
        "name" : "Q8MLY8 (pp) Q9VI89",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VI89",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2882",
        "source" : "1748",
        "target" : "1896",
        "selected" : false,
        "EdgeBetweenness" : 2265.92530012,
        "SUID" : 2882,
        "name" : "Q8MLY8 (pp) Q9VI55",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VI55",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2881",
        "source" : "1748",
        "target" : "2079",
        "selected" : false,
        "EdgeBetweenness" : 3016.32742424,
        "SUID" : 2881,
        "name" : "Q8MLY8 (pp) Q9VHP1",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VHP1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2880",
        "source" : "1748",
        "target" : "2057",
        "selected" : false,
        "EdgeBetweenness" : 2496.74595784,
        "SUID" : 2880,
        "name" : "Q8MLY8 (pp) Q9W191",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9W191",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2879",
        "source" : "1748",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 3769.40376097,
        "SUID" : 2879,
        "name" : "Q8MLY8 (pp) A1ZBG6",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) A1ZBG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2878",
        "source" : "1748",
        "target" : "1602",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2878,
        "name" : "Q8MLY8 (pp) Q9VK23",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VK23",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2877",
        "source" : "1748",
        "target" : "1869",
        "selected" : false,
        "EdgeBetweenness" : 1257.94514781,
        "SUID" : 2877,
        "name" : "Q8MLY8 (pp) Q9VLG3",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VLG3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2876",
        "source" : "1748",
        "target" : "1601",
        "selected" : false,
        "EdgeBetweenness" : 3098.17989587,
        "SUID" : 2876,
        "name" : "Q8MLY8 (pp) Q8T0U6",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q8T0U6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2875",
        "source" : "1748",
        "target" : "1893",
        "selected" : false,
        "EdgeBetweenness" : 2169.88033787,
        "SUID" : 2875,
        "name" : "Q8MLY8 (pp) A1Z743",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) A1Z743",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2874",
        "source" : "1748",
        "target" : "1600",
        "selected" : false,
        "EdgeBetweenness" : 2139.7963144,
        "SUID" : 2874,
        "name" : "Q8MLY8 (pp) Q9VN49",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VN49",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2873",
        "source" : "1748",
        "target" : "1685",
        "selected" : false,
        "EdgeBetweenness" : 2529.49280912,
        "SUID" : 2873,
        "name" : "Q8MLY8 (pp) Q8IH18",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q8IH18",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2872",
        "source" : "1748",
        "target" : "1614",
        "selected" : false,
        "EdgeBetweenness" : 1065.87742789,
        "SUID" : 2872,
        "name" : "Q8MLY8 (pp) Q9VPU3",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VPU3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2871",
        "source" : "1748",
        "target" : "1815",
        "selected" : false,
        "EdgeBetweenness" : 3087.97651435,
        "SUID" : 2871,
        "name" : "Q8MLY8 (pp) P33244",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) P33244",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2870",
        "source" : "1748",
        "target" : "2131",
        "selected" : false,
        "EdgeBetweenness" : 2661.7380778,
        "SUID" : 2870,
        "name" : "Q8MLY8 (pp) Q9VJR9",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VJR9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2869",
        "source" : "1748",
        "target" : "2129",
        "selected" : false,
        "EdgeBetweenness" : 2491.84830191,
        "SUID" : 2869,
        "name" : "Q8MLY8 (pp) P52654",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) P52654",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2868",
        "source" : "1748",
        "target" : "1970",
        "selected" : false,
        "EdgeBetweenness" : 2814.7656346,
        "SUID" : 2868,
        "name" : "Q8MLY8 (pp) O97365",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) O97365",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2867",
        "source" : "1748",
        "target" : "2108",
        "selected" : false,
        "EdgeBetweenness" : 2286.3188987,
        "SUID" : 2867,
        "name" : "Q8MLY8 (pp) O18334",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) O18334",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2866",
        "source" : "1748",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 2710.88000525,
        "SUID" : 2866,
        "name" : "Q8MLY8 (pp) A1ZA92",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) A1ZA92",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2865",
        "source" : "1748",
        "target" : "1599",
        "selected" : false,
        "EdgeBetweenness" : 1722.34008575,
        "SUID" : 2865,
        "name" : "Q8MLY8 (pp) Q9VAU6",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) Q9VAU6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2864",
        "source" : "1748",
        "target" : "1723",
        "selected" : false,
        "EdgeBetweenness" : 5743.56941088,
        "SUID" : 2864,
        "name" : "Q8MLY8 (pp) P52304",
        "interaction" : "pp",
        "shared_name" : "Q8MLY8 (pp) P52304",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2863",
        "source" : "1747",
        "target" : "2110",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2863,
        "name" : "Q8IMI6 (pp) Q961D1",
        "interaction" : "pp",
        "shared_name" : "Q8IMI6 (pp) Q961D1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2862",
        "source" : "1746",
        "target" : "1799",
        "selected" : false,
        "EdgeBetweenness" : 700.64296116,
        "SUID" : 2862,
        "name" : "Q9N2M8 (pp) Q9VIQ2",
        "interaction" : "pp",
        "shared_name" : "Q9N2M8 (pp) Q9VIQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2861",
        "source" : "1746",
        "target" : "2175",
        "selected" : false,
        "EdgeBetweenness" : 936.75551308,
        "SUID" : 2861,
        "name" : "Q9N2M8 (pp) Q9VMS5",
        "interaction" : "pp",
        "shared_name" : "Q9N2M8 (pp) Q9VMS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2860",
        "source" : "1745",
        "target" : "2112",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2860,
        "name" : "Q24451 (pp) Q9W4F9",
        "interaction" : "pp",
        "shared_name" : "Q24451 (pp) Q9W4F9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2859",
        "source" : "1744",
        "target" : "1743",
        "selected" : false,
        "EdgeBetweenness" : 907.50806349,
        "SUID" : 2859,
        "name" : "Q9VMH8 (pp) Q9I7J8",
        "interaction" : "pp",
        "shared_name" : "Q9VMH8 (pp) Q9I7J8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2858",
        "source" : "1744",
        "target" : "1742",
        "selected" : false,
        "EdgeBetweenness" : 436.38443123,
        "SUID" : 2858,
        "name" : "Q9VMH8 (pp) Q9VSH4",
        "interaction" : "pp",
        "shared_name" : "Q9VMH8 (pp) Q9VSH4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2857",
        "source" : "1744",
        "target" : "1956",
        "selected" : false,
        "EdgeBetweenness" : 846.60019132,
        "SUID" : 2857,
        "name" : "Q9VMH8 (pp) Q9VVT5",
        "interaction" : "pp",
        "shared_name" : "Q9VMH8 (pp) Q9VVT5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2856",
        "source" : "1740",
        "target" : "1679",
        "selected" : false,
        "EdgeBetweenness" : 590.56631742,
        "SUID" : 2856,
        "name" : "Q7YZ95 (pp) Q9VHN1",
        "interaction" : "pp",
        "shared_name" : "Q7YZ95 (pp) Q9VHN1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2855",
        "source" : "1740",
        "target" : "1868",
        "selected" : false,
        "EdgeBetweenness" : 927.89617355,
        "SUID" : 2855,
        "name" : "Q7YZ95 (pp) Q24117",
        "interaction" : "pp",
        "shared_name" : "Q7YZ95 (pp) Q24117",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2854",
        "source" : "1734",
        "target" : "1733",
        "selected" : false,
        "EdgeBetweenness" : 1051.69392921,
        "SUID" : 2854,
        "name" : "Q9VJY6 (pp) Q9VCT5",
        "interaction" : "pp",
        "shared_name" : "Q9VJY6 (pp) Q9VCT5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2853",
        "source" : "1734",
        "target" : "2137",
        "selected" : false,
        "EdgeBetweenness" : 430.85558147,
        "SUID" : 2853,
        "name" : "Q9VJY6 (pp) Q9W3Y7",
        "interaction" : "pp",
        "shared_name" : "Q9VJY6 (pp) Q9W3Y7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2852",
        "source" : "1734",
        "target" : "1980",
        "selected" : false,
        "EdgeBetweenness" : 1671.68245003,
        "SUID" : 2852,
        "name" : "Q9VJY6 (pp) Q9VIY9",
        "interaction" : "pp",
        "shared_name" : "Q9VJY6 (pp) Q9VIY9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2851",
        "source" : "1734",
        "target" : "2131",
        "selected" : false,
        "EdgeBetweenness" : 1216.19155391,
        "SUID" : 2851,
        "name" : "Q9VJY6 (pp) Q9VJR9",
        "interaction" : "pp",
        "shared_name" : "Q9VJY6 (pp) Q9VJR9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2850",
        "source" : "1734",
        "target" : "1986",
        "selected" : false,
        "EdgeBetweenness" : 570.87509686,
        "SUID" : 2850,
        "name" : "Q9VJY6 (pp) Q7K0L7",
        "interaction" : "pp",
        "shared_name" : "Q9VJY6 (pp) Q7K0L7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2849",
        "source" : "1732",
        "target" : "1731",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2849,
        "name" : "P49071 (pp) O61443",
        "interaction" : "pp",
        "shared_name" : "P49071 (pp) O61443",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2848",
        "source" : "1730",
        "target" : "1729",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2848,
        "name" : "O61380 (pp) Q9VCC9",
        "interaction" : "pp",
        "shared_name" : "O61380 (pp) Q9VCC9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2847",
        "source" : "1729",
        "target" : "1654",
        "selected" : false,
        "EdgeBetweenness" : 863.67693425,
        "SUID" : 2847,
        "name" : "Q9VCC9 (pp) P19109",
        "interaction" : "pp",
        "shared_name" : "Q9VCC9 (pp) P19109",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2846",
        "source" : "1729",
        "target" : "1624",
        "selected" : false,
        "EdgeBetweenness" : 753.52371828,
        "SUID" : 2846,
        "name" : "Q9VCC9 (pp) Q9VNB0",
        "interaction" : "pp",
        "shared_name" : "Q9VCC9 (pp) Q9VNB0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2845",
        "source" : "1729",
        "target" : "1623",
        "selected" : false,
        "EdgeBetweenness" : 2937.21294969,
        "SUID" : 2845,
        "name" : "Q9VCC9 (pp) Q9W3N6",
        "interaction" : "pp",
        "shared_name" : "Q9VCC9 (pp) Q9W3N6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2844",
        "source" : "1728",
        "target" : "1727",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2844,
        "name" : "Q7JQ36 (pp) Q9U1K1",
        "interaction" : "pp",
        "shared_name" : "Q7JQ36 (pp) Q9U1K1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2843",
        "source" : "1727",
        "target" : "1644",
        "selected" : false,
        "EdgeBetweenness" : 1008.09160931,
        "SUID" : 2843,
        "name" : "Q9U1K1 (pp) P92208",
        "interaction" : "pp",
        "shared_name" : "Q9U1K1 (pp) P92208",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2842",
        "source" : "1727",
        "target" : "1643",
        "selected" : false,
        "EdgeBetweenness" : 1273.33889392,
        "SUID" : 2842,
        "name" : "Q9U1K1 (pp) Q7K159",
        "interaction" : "pp",
        "shared_name" : "Q9U1K1 (pp) Q7K159",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2841",
        "source" : "1727",
        "target" : "1642",
        "selected" : false,
        "EdgeBetweenness" : 3043.35846891,
        "SUID" : 2841,
        "name" : "Q9U1K1 (pp) P08736",
        "interaction" : "pp",
        "shared_name" : "Q9U1K1 (pp) P08736",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2840",
        "source" : "1727",
        "target" : "1764",
        "selected" : false,
        "EdgeBetweenness" : 1623.89983545,
        "SUID" : 2840,
        "name" : "Q9U1K1 (pp) Q9VFP2",
        "interaction" : "pp",
        "shared_name" : "Q9U1K1 (pp) Q9VFP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2839",
        "source" : "1726",
        "target" : "2175",
        "selected" : false,
        "EdgeBetweenness" : 785.33938485,
        "SUID" : 2839,
        "name" : "Q7JZW2 (pp) Q9VMS5",
        "interaction" : "pp",
        "shared_name" : "Q7JZW2 (pp) Q9VMS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2838",
        "source" : "1726",
        "target" : "2133",
        "selected" : false,
        "EdgeBetweenness" : 1615.96487852,
        "SUID" : 2838,
        "name" : "Q7JZW2 (pp) P17886",
        "interaction" : "pp",
        "shared_name" : "Q7JZW2 (pp) P17886",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2837",
        "source" : "1726",
        "target" : "2162",
        "selected" : false,
        "EdgeBetweenness" : 551.19341298,
        "SUID" : 2837,
        "name" : "Q7JZW2 (pp) Q9VHG0",
        "interaction" : "pp",
        "shared_name" : "Q7JZW2 (pp) Q9VHG0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2836",
        "source" : "1726",
        "target" : "1725",
        "selected" : false,
        "EdgeBetweenness" : 929.46123838,
        "SUID" : 2836,
        "name" : "Q7JZW2 (pp) Q9VHM3",
        "interaction" : "pp",
        "shared_name" : "Q7JZW2 (pp) Q9VHM3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2835",
        "source" : "1724",
        "target" : "1723",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2835,
        "name" : "Q9VJ30 (pp) P52304",
        "interaction" : "pp",
        "shared_name" : "Q9VJ30 (pp) P52304",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2834",
        "source" : "1723",
        "target" : "1754",
        "selected" : false,
        "EdgeBetweenness" : 1005.87285088,
        "SUID" : 2834,
        "name" : "P52304 (pp) Q9VAQ1",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) Q9VAQ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2833",
        "source" : "1723",
        "target" : "1662",
        "selected" : false,
        "EdgeBetweenness" : 1787.97838547,
        "SUID" : 2833,
        "name" : "P52304 (pp) P18289",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) P18289",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2832",
        "source" : "1723",
        "target" : "1515",
        "selected" : false,
        "EdgeBetweenness" : 1163.857059,
        "SUID" : 2832,
        "name" : "P52304 (pp) Q9W3Z4",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) Q9W3Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2831",
        "source" : "1723",
        "target" : "1574",
        "selected" : false,
        "EdgeBetweenness" : 1664.37714086,
        "SUID" : 2831,
        "name" : "P52304 (pp) Q9VV43",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) Q9VV43",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2830",
        "source" : "1723",
        "target" : "1941",
        "selected" : false,
        "EdgeBetweenness" : 3268.29996177,
        "SUID" : 2830,
        "name" : "P52304 (pp) P40301",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) P40301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2829",
        "source" : "1723",
        "target" : "2043",
        "selected" : false,
        "EdgeBetweenness" : 1375.1652546,
        "SUID" : 2829,
        "name" : "P52304 (pp) O16011",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) O16011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2828",
        "source" : "1723",
        "target" : "1834",
        "selected" : false,
        "EdgeBetweenness" : 2728.59368531,
        "SUID" : 2828,
        "name" : "P52304 (pp) P07548",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) P07548",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2827",
        "source" : "1723",
        "target" : "1699",
        "selected" : false,
        "EdgeBetweenness" : 1726.59913149,
        "SUID" : 2827,
        "name" : "P52304 (pp) Q23973",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) Q23973",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2826",
        "source" : "1723",
        "target" : "1496",
        "selected" : false,
        "EdgeBetweenness" : 874.22363654,
        "SUID" : 2826,
        "name" : "P52304 (pp) Q24432",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) Q24432",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2825",
        "source" : "1723",
        "target" : "1495",
        "selected" : false,
        "EdgeBetweenness" : 1519.15366204,
        "SUID" : 2825,
        "name" : "P52304 (pp) Q9VH89",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) Q9VH89",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2824",
        "source" : "1723",
        "target" : "1817",
        "selected" : false,
        "EdgeBetweenness" : 1411.84959198,
        "SUID" : 2824,
        "name" : "P52304 (pp) Q9U8L5",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) Q9U8L5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2823",
        "source" : "1723",
        "target" : "1813",
        "selected" : false,
        "EdgeBetweenness" : 971.22284264,
        "SUID" : 2823,
        "name" : "P52304 (pp) P22816",
        "interaction" : "pp",
        "shared_name" : "P52304 (pp) P22816",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2822",
        "source" : "1722",
        "target" : "1721",
        "selected" : false,
        "EdgeBetweenness" : 1100.01482319,
        "SUID" : 2822,
        "name" : "P50887 (pp) Q9VGI4",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q9VGI4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2821",
        "source" : "1722",
        "target" : "1982",
        "selected" : false,
        "EdgeBetweenness" : 855.67354831,
        "SUID" : 2821,
        "name" : "P50887 (pp) Q9VMA3",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q9VMA3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2820",
        "source" : "1722",
        "target" : "1720",
        "selected" : false,
        "EdgeBetweenness" : 2388.49609474,
        "SUID" : 2820,
        "name" : "P50887 (pp) Q9VMJ2",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q9VMJ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2819",
        "source" : "1722",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 2761.44047778,
        "SUID" : 2819,
        "name" : "P50887 (pp) A1ZBG6",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) A1ZBG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2818",
        "source" : "1722",
        "target" : "1947",
        "selected" : false,
        "EdgeBetweenness" : 1713.53534569,
        "SUID" : 2818,
        "name" : "P50887 (pp) Q9VU13",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q9VU13",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2817",
        "source" : "1722",
        "target" : "2129",
        "selected" : false,
        "EdgeBetweenness" : 2311.12035421,
        "SUID" : 2817,
        "name" : "P50887 (pp) P52654",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) P52654",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2816",
        "source" : "1722",
        "target" : "1719",
        "selected" : false,
        "EdgeBetweenness" : 831.78445126,
        "SUID" : 2816,
        "name" : "P50887 (pp) Q9VLU9",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q9VLU9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2815",
        "source" : "1722",
        "target" : "2093",
        "selected" : false,
        "EdgeBetweenness" : 1752.18072902,
        "SUID" : 2815,
        "name" : "P50887 (pp) Q9VVN4",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q9VVN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2814",
        "source" : "1722",
        "target" : "1722",
        "selected" : false,
        "SUID" : 2814,
        "name" : "P50887 (pp) P50887",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) P50887",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2813",
        "source" : "1722",
        "target" : "2016",
        "selected" : false,
        "EdgeBetweenness" : 1957.14937151,
        "SUID" : 2813,
        "name" : "P50887 (pp) Q8T3W6",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q8T3W6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2812",
        "source" : "1722",
        "target" : "1764",
        "selected" : false,
        "EdgeBetweenness" : 2027.0206978,
        "SUID" : 2812,
        "name" : "P50887 (pp) Q9VFP2",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q9VFP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2811",
        "source" : "1722",
        "target" : "1913",
        "selected" : false,
        "EdgeBetweenness" : 1587.95790143,
        "SUID" : 2811,
        "name" : "P50887 (pp) Q24570",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q24570",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2810",
        "source" : "1722",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 3669.06028161,
        "SUID" : 2810,
        "name" : "P50887 (pp) Q24564",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q24564",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2809",
        "source" : "1722",
        "target" : "2097",
        "selected" : false,
        "EdgeBetweenness" : 1240.28314558,
        "SUID" : 2809,
        "name" : "P50887 (pp) Q9VWE4",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q9VWE4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2808",
        "source" : "1722",
        "target" : "2068",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2808,
        "name" : "P50887 (pp) P46150",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) P46150",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2807",
        "source" : "1722",
        "target" : "2141",
        "selected" : false,
        "EdgeBetweenness" : 1773.17745894,
        "SUID" : 2807,
        "name" : "P50887 (pp) Q24475",
        "interaction" : "pp",
        "shared_name" : "P50887 (pp) Q24475",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2806",
        "source" : "1718",
        "target" : "2025",
        "selected" : false,
        "EdgeBetweenness" : 3053.05136068,
        "SUID" : 2806,
        "name" : "Q8INB9 (pp) Q9VR24",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VR24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2805",
        "source" : "1718",
        "target" : "1717",
        "selected" : false,
        "EdgeBetweenness" : 568.56665401,
        "SUID" : 2805,
        "name" : "Q8INB9 (pp) Q9VB23",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VB23",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2804",
        "source" : "1718",
        "target" : "1716",
        "selected" : false,
        "EdgeBetweenness" : 695.6990121,
        "SUID" : 2804,
        "name" : "Q8INB9 (pp) Q9W221",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9W221",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2803",
        "source" : "1718",
        "target" : "1715",
        "selected" : false,
        "EdgeBetweenness" : 405.99081416,
        "SUID" : 2803,
        "name" : "Q8INB9 (pp) P13238",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) P13238",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2802",
        "source" : "1718",
        "target" : "1714",
        "selected" : false,
        "EdgeBetweenness" : 1476.53364397,
        "SUID" : 2802,
        "name" : "Q8INB9 (pp) Q9VZG2",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VZG2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2801",
        "source" : "1718",
        "target" : "1905",
        "selected" : false,
        "EdgeBetweenness" : 584.87601791,
        "SUID" : 2801,
        "name" : "Q8INB9 (pp) Q8IMG8",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q8IMG8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2800",
        "source" : "1718",
        "target" : "1857",
        "selected" : false,
        "EdgeBetweenness" : 309.33175996,
        "SUID" : 2800,
        "name" : "Q8INB9 (pp) Q9VL21",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VL21",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2799",
        "source" : "1718",
        "target" : "1855",
        "selected" : false,
        "EdgeBetweenness" : 480.21192266,
        "SUID" : 2799,
        "name" : "Q8INB9 (pp) P25008",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) P25008",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2798",
        "source" : "1718",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 1175.82987536,
        "SUID" : 2798,
        "name" : "Q8INB9 (pp) A1Z6E0",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) A1Z6E0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2797",
        "source" : "1718",
        "target" : "1713",
        "selected" : false,
        "EdgeBetweenness" : 405.99081416,
        "SUID" : 2797,
        "name" : "Q8INB9 (pp) O46084",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) O46084",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2796",
        "source" : "1718",
        "target" : "1854",
        "selected" : false,
        "EdgeBetweenness" : 312.62224553,
        "SUID" : 2796,
        "name" : "Q8INB9 (pp) Q8SXL5",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q8SXL5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2795",
        "source" : "1718",
        "target" : "1853",
        "selected" : false,
        "EdgeBetweenness" : 375.54240226,
        "SUID" : 2795,
        "name" : "Q8INB9 (pp) Q9VUD3",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VUD3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2794",
        "source" : "1718",
        "target" : "1712",
        "selected" : false,
        "EdgeBetweenness" : 648.05977118,
        "SUID" : 2794,
        "name" : "Q8INB9 (pp) Q8MSD1",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q8MSD1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2793",
        "source" : "1718",
        "target" : "1839",
        "selected" : false,
        "EdgeBetweenness" : 303.83480843,
        "SUID" : 2793,
        "name" : "Q8INB9 (pp) Q9VT28",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VT28",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2792",
        "source" : "1718",
        "target" : "1851",
        "selected" : false,
        "EdgeBetweenness" : 303.83480843,
        "SUID" : 2792,
        "name" : "Q8INB9 (pp) Q27297",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q27297",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2791",
        "source" : "1718",
        "target" : "1849",
        "selected" : false,
        "EdgeBetweenness" : 309.33175996,
        "SUID" : 2791,
        "name" : "Q8INB9 (pp) Q9VL27",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VL27",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2790",
        "source" : "1718",
        "target" : "2110",
        "selected" : false,
        "EdgeBetweenness" : 722.98868844,
        "SUID" : 2790,
        "name" : "Q8INB9 (pp) Q961D1",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q961D1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2789",
        "source" : "1718",
        "target" : "1829",
        "selected" : false,
        "EdgeBetweenness" : 625.70671302,
        "SUID" : 2789,
        "name" : "Q8INB9 (pp) Q9I7L0",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9I7L0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2788",
        "source" : "1718",
        "target" : "1844",
        "selected" : false,
        "EdgeBetweenness" : 604.25773605,
        "SUID" : 2788,
        "name" : "Q8INB9 (pp) Q9NGC3",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9NGC3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2787",
        "source" : "1718",
        "target" : "1711",
        "selected" : false,
        "EdgeBetweenness" : 447.98588824,
        "SUID" : 2787,
        "name" : "Q8INB9 (pp) Q9VFQ3",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VFQ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2786",
        "source" : "1718",
        "target" : "1710",
        "selected" : false,
        "EdgeBetweenness" : 405.99081416,
        "SUID" : 2786,
        "name" : "Q8INB9 (pp) Q9V490",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9V490",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2785",
        "source" : "1718",
        "target" : "1709",
        "selected" : false,
        "EdgeBetweenness" : 378.68084869,
        "SUID" : 2785,
        "name" : "Q8INB9 (pp) Q9VC60",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VC60",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2784",
        "source" : "1718",
        "target" : "1708",
        "selected" : false,
        "EdgeBetweenness" : 611.73818083,
        "SUID" : 2784,
        "name" : "Q8INB9 (pp) Q8T4F7",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q8T4F7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2783",
        "source" : "1718",
        "target" : "1842",
        "selected" : false,
        "EdgeBetweenness" : 375.54240226,
        "SUID" : 2783,
        "name" : "Q8INB9 (pp) Q9VGK8",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VGK8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2782",
        "source" : "1718",
        "target" : "1707",
        "selected" : false,
        "EdgeBetweenness" : 316.32956651,
        "SUID" : 2782,
        "name" : "Q8INB9 (pp) Q9Y149",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9Y149",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2781",
        "source" : "1718",
        "target" : "1841",
        "selected" : false,
        "EdgeBetweenness" : 375.54240226,
        "SUID" : 2781,
        "name" : "Q8INB9 (pp) Q8T9L6",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q8T9L6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2780",
        "source" : "1718",
        "target" : "1904",
        "selected" : false,
        "EdgeBetweenness" : 499.42108552,
        "SUID" : 2780,
        "name" : "Q8INB9 (pp) Q9VVE5",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VVE5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2779",
        "source" : "1718",
        "target" : "1832",
        "selected" : false,
        "EdgeBetweenness" : 384.9756891,
        "SUID" : 2779,
        "name" : "Q8INB9 (pp) P34021",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) P34021",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2778",
        "source" : "1718",
        "target" : "1706",
        "selected" : false,
        "EdgeBetweenness" : 1350.84216704,
        "SUID" : 2778,
        "name" : "Q8INB9 (pp) Q9VS81",
        "interaction" : "pp",
        "shared_name" : "Q8INB9 (pp) Q9VS81",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2777",
        "source" : "1705",
        "target" : "1704",
        "selected" : false,
        "EdgeBetweenness" : 1111.2278788,
        "SUID" : 2777,
        "name" : "Q24044 (pp) Q7KM13",
        "interaction" : "pp",
        "shared_name" : "Q24044 (pp) Q7KM13",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2776",
        "source" : "1705",
        "target" : "1792",
        "selected" : false,
        "EdgeBetweenness" : 1440.09374899,
        "SUID" : 2776,
        "name" : "Q24044 (pp) A1ZB77",
        "interaction" : "pp",
        "shared_name" : "Q24044 (pp) A1ZB77",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2775",
        "source" : "1705",
        "target" : "2044",
        "selected" : false,
        "EdgeBetweenness" : 1288.63101365,
        "SUID" : 2775,
        "name" : "Q24044 (pp) A1Z6I7",
        "interaction" : "pp",
        "shared_name" : "Q24044 (pp) A1Z6I7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2774",
        "source" : "1705",
        "target" : "1703",
        "selected" : false,
        "EdgeBetweenness" : 2673.63124644,
        "SUID" : 2774,
        "name" : "Q24044 (pp) Q9VRQ2",
        "interaction" : "pp",
        "shared_name" : "Q24044 (pp) Q9VRQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2773",
        "source" : "1705",
        "target" : "1702",
        "selected" : false,
        "EdgeBetweenness" : 2897.93924343,
        "SUID" : 2773,
        "name" : "Q24044 (pp) P14785",
        "interaction" : "pp",
        "shared_name" : "Q24044 (pp) P14785",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2772",
        "source" : "1702",
        "target" : "1683",
        "selected" : false,
        "EdgeBetweenness" : 1427.58750516,
        "SUID" : 2772,
        "name" : "P14785 (pp) Q9W0Y8",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q9W0Y8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2771",
        "source" : "1702",
        "target" : "1846",
        "selected" : false,
        "EdgeBetweenness" : 1472.44560634,
        "SUID" : 2771,
        "name" : "P14785 (pp) P09081",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) P09081",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2770",
        "source" : "1702",
        "target" : "1646",
        "selected" : false,
        "EdgeBetweenness" : 741.22459493,
        "SUID" : 2770,
        "name" : "P14785 (pp) E2QCP0",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) E2QCP0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2769",
        "source" : "1702",
        "target" : "1861",
        "selected" : false,
        "EdgeBetweenness" : 401.84326299,
        "SUID" : 2769,
        "name" : "P14785 (pp) Q8SXV4",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q8SXV4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2768",
        "source" : "1702",
        "target" : "1905",
        "selected" : false,
        "EdgeBetweenness" : 687.93543697,
        "SUID" : 2768,
        "name" : "P14785 (pp) Q8IMG8",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q8IMG8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2767",
        "source" : "1702",
        "target" : "1857",
        "selected" : false,
        "EdgeBetweenness" : 297.66935524,
        "SUID" : 2767,
        "name" : "P14785 (pp) Q9VL21",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q9VL21",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2766",
        "source" : "1702",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 1172.82865474,
        "SUID" : 2766,
        "name" : "P14785 (pp) A1Z6E0",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) A1Z6E0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2765",
        "source" : "1702",
        "target" : "1854",
        "selected" : false,
        "EdgeBetweenness" : 338.73453416,
        "SUID" : 2765,
        "name" : "P14785 (pp) Q8SXL5",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q8SXL5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2764",
        "source" : "1702",
        "target" : "1712",
        "selected" : false,
        "EdgeBetweenness" : 850.3666703,
        "SUID" : 2764,
        "name" : "P14785 (pp) Q8MSD1",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q8MSD1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2763",
        "source" : "1702",
        "target" : "1838",
        "selected" : false,
        "EdgeBetweenness" : 401.84326299,
        "SUID" : 2763,
        "name" : "P14785 (pp) Q9VRQ4",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q9VRQ4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2762",
        "source" : "1702",
        "target" : "1849",
        "selected" : false,
        "EdgeBetweenness" : 297.66935524,
        "SUID" : 2762,
        "name" : "P14785 (pp) Q9VL27",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q9VL27",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2761",
        "source" : "1702",
        "target" : "1844",
        "selected" : false,
        "EdgeBetweenness" : 551.42577673,
        "SUID" : 2761,
        "name" : "P14785 (pp) Q9NGC3",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q9NGC3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2760",
        "source" : "1702",
        "target" : "1711",
        "selected" : false,
        "EdgeBetweenness" : 568.99416423,
        "SUID" : 2760,
        "name" : "P14785 (pp) Q9VFQ3",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q9VFQ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2759",
        "source" : "1702",
        "target" : "1708",
        "selected" : false,
        "EdgeBetweenness" : 656.2398047,
        "SUID" : 2759,
        "name" : "P14785 (pp) Q8T4F7",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q8T4F7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2758",
        "source" : "1702",
        "target" : "1707",
        "selected" : false,
        "EdgeBetweenness" : 308.10189462,
        "SUID" : 2758,
        "name" : "P14785 (pp) Q9Y149",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) Q9Y149",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2757",
        "source" : "1702",
        "target" : "1832",
        "selected" : false,
        "EdgeBetweenness" : 359.29642907,
        "SUID" : 2757,
        "name" : "P14785 (pp) P34021",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) P34021",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2756",
        "source" : "1702",
        "target" : "1892",
        "selected" : false,
        "EdgeBetweenness" : 1890.32570704,
        "SUID" : 2756,
        "name" : "P14785 (pp) P23572",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) P23572",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2755",
        "source" : "1702",
        "target" : "1891",
        "selected" : false,
        "EdgeBetweenness" : 1059.69482367,
        "SUID" : 2755,
        "name" : "P14785 (pp) P50445",
        "interaction" : "pp",
        "shared_name" : "P14785 (pp) P50445",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2754",
        "source" : "1701",
        "target" : "1700",
        "selected" : false,
        "EdgeBetweenness" : 785.78080816,
        "SUID" : 2754,
        "name" : "Q9W3N8 (pp) Q08012",
        "interaction" : "pp",
        "shared_name" : "Q9W3N8 (pp) Q08012",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2753",
        "source" : "1701",
        "target" : "2041",
        "selected" : false,
        "EdgeBetweenness" : 831.88042729,
        "SUID" : 2753,
        "name" : "Q9W3N8 (pp) Q8T0I9",
        "interaction" : "pp",
        "shared_name" : "Q9W3N8 (pp) Q8T0I9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2752",
        "source" : "1701",
        "target" : "2133",
        "selected" : false,
        "EdgeBetweenness" : 1394.99977534,
        "SUID" : 2752,
        "name" : "Q9W3N8 (pp) P17886",
        "interaction" : "pp",
        "shared_name" : "Q9W3N8 (pp) P17886",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2751",
        "source" : "1700",
        "target" : "1789",
        "selected" : false,
        "EdgeBetweenness" : 902.24648392,
        "SUID" : 2751,
        "name" : "Q08012 (pp) Q9VTE0",
        "interaction" : "pp",
        "shared_name" : "Q08012 (pp) Q9VTE0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2750",
        "source" : "1700",
        "target" : "1927",
        "selected" : false,
        "EdgeBetweenness" : 1698.17886915,
        "SUID" : 2750,
        "name" : "Q08012 (pp) P15330",
        "interaction" : "pp",
        "shared_name" : "Q08012 (pp) P15330",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2749",
        "source" : "1700",
        "target" : "1968",
        "selected" : false,
        "EdgeBetweenness" : 636.61685011,
        "SUID" : 2749,
        "name" : "Q08012 (pp) P00528",
        "interaction" : "pp",
        "shared_name" : "Q08012 (pp) P00528",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2748",
        "source" : "1697",
        "target" : "1696",
        "selected" : false,
        "EdgeBetweenness" : 1398.89265566,
        "SUID" : 2748,
        "name" : "Q9XZ58 (pp) Q9VCY3",
        "interaction" : "pp",
        "shared_name" : "Q9XZ58 (pp) Q9VCY3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2747",
        "source" : "1697",
        "target" : "2051",
        "selected" : false,
        "EdgeBetweenness" : 789.07649127,
        "SUID" : 2747,
        "name" : "Q9XZ58 (pp) Q9VF82",
        "interaction" : "pp",
        "shared_name" : "Q9XZ58 (pp) Q9VF82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2746",
        "source" : "1697",
        "target" : "1703",
        "selected" : false,
        "EdgeBetweenness" : 814.97254887,
        "SUID" : 2746,
        "name" : "Q9XZ58 (pp) Q9VRQ2",
        "interaction" : "pp",
        "shared_name" : "Q9XZ58 (pp) Q9VRQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2745",
        "source" : "1696",
        "target" : "1490",
        "selected" : false,
        "EdgeBetweenness" : 869.36601336,
        "SUID" : 2745,
        "name" : "Q9VCY3 (pp) P09087",
        "interaction" : "pp",
        "shared_name" : "Q9VCY3 (pp) P09087",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2744",
        "source" : "1696",
        "target" : "2124",
        "selected" : false,
        "EdgeBetweenness" : 1368.74090685,
        "SUID" : 2744,
        "name" : "Q9VCY3 (pp) Q9VPS5",
        "interaction" : "pp",
        "shared_name" : "Q9VCY3 (pp) Q9VPS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2743",
        "source" : "1695",
        "target" : "1694",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2743,
        "name" : "Q9NHD5 (pp) Q9VG82",
        "interaction" : "pp",
        "shared_name" : "Q9NHD5 (pp) Q9VG82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2742",
        "source" : "1693",
        "target" : "1692",
        "selected" : false,
        "EdgeBetweenness" : 822.58427356,
        "SUID" : 2742,
        "name" : "Q9V9M7 (pp) Q9VIT3",
        "interaction" : "pp",
        "shared_name" : "Q9V9M7 (pp) Q9VIT3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2741",
        "source" : "1693",
        "target" : "1691",
        "selected" : false,
        "EdgeBetweenness" : 623.25099991,
        "SUID" : 2741,
        "name" : "Q9V9M7 (pp) Q8SWW4",
        "interaction" : "pp",
        "shared_name" : "Q9V9M7 (pp) Q8SWW4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2740",
        "source" : "1693",
        "target" : "1690",
        "selected" : false,
        "EdgeBetweenness" : 634.22884902,
        "SUID" : 2740,
        "name" : "Q9V9M7 (pp) P05812",
        "interaction" : "pp",
        "shared_name" : "Q9V9M7 (pp) P05812",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2739",
        "source" : "1693",
        "target" : "2036",
        "selected" : false,
        "EdgeBetweenness" : 513.12450623,
        "SUID" : 2739,
        "name" : "Q9V9M7 (pp) Q9VVU4",
        "interaction" : "pp",
        "shared_name" : "Q9V9M7 (pp) Q9VVU4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2738",
        "source" : "1689",
        "target" : "1883",
        "selected" : false,
        "EdgeBetweenness" : 443.70863637,
        "SUID" : 2738,
        "name" : "Q9W0B8 (pp) Q01644",
        "interaction" : "pp",
        "shared_name" : "Q9W0B8 (pp) Q01644",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2737",
        "source" : "1689",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 1405.32838482,
        "SUID" : 2737,
        "name" : "Q9W0B8 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "Q9W0B8 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2736",
        "source" : "1682",
        "target" : "1578",
        "selected" : false,
        "EdgeBetweenness" : 1515.13324703,
        "SUID" : 2736,
        "name" : "P29310 (pp) Q27934",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q27934",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2735",
        "source" : "1682",
        "target" : "1536",
        "selected" : false,
        "EdgeBetweenness" : 1531.5253715,
        "SUID" : 2735,
        "name" : "P29310 (pp) Q9V3M9",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9V3M9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2734",
        "source" : "1682",
        "target" : "1505",
        "selected" : false,
        "EdgeBetweenness" : 1399.9931952,
        "SUID" : 2734,
        "name" : "P29310 (pp) Q9VTZ0",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9VTZ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2733",
        "source" : "1682",
        "target" : "2118",
        "selected" : false,
        "EdgeBetweenness" : 2273.69573552,
        "SUID" : 2733,
        "name" : "P29310 (pp) Q8T3Y0",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q8T3Y0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2732",
        "source" : "1682",
        "target" : "1554",
        "selected" : false,
        "EdgeBetweenness" : 1749.22615239,
        "SUID" : 2732,
        "name" : "P29310 (pp) Q9VCS1",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9VCS1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2731",
        "source" : "1682",
        "target" : "2034",
        "selected" : false,
        "EdgeBetweenness" : 1370.67351898,
        "SUID" : 2731,
        "name" : "P29310 (pp) P27398",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) P27398",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2730",
        "source" : "1682",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 3733.15051242,
        "SUID" : 2730,
        "name" : "P29310 (pp) A1ZBG6",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) A1ZBG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2729",
        "source" : "1682",
        "target" : "1686",
        "selected" : false,
        "EdgeBetweenness" : 1195.0184173,
        "SUID" : 2729,
        "name" : "P29310 (pp) Q9W4P5",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9W4P5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2728",
        "source" : "1682",
        "target" : "1559",
        "selected" : false,
        "EdgeBetweenness" : 1291.01691607,
        "SUID" : 2728,
        "name" : "P29310 (pp) Q8MSF5",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q8MSF5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2727",
        "source" : "1682",
        "target" : "1815",
        "selected" : false,
        "EdgeBetweenness" : 3563.16050051,
        "SUID" : 2727,
        "name" : "P29310 (pp) P33244",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) P33244",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2726",
        "source" : "1682",
        "target" : "2052",
        "selected" : false,
        "EdgeBetweenness" : 2200.24395711,
        "SUID" : 2726,
        "name" : "P29310 (pp) P08570",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) P08570",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2725",
        "source" : "1682",
        "target" : "1792",
        "selected" : false,
        "EdgeBetweenness" : 1842.22004575,
        "SUID" : 2725,
        "name" : "P29310 (pp) A1ZB77",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) A1ZB77",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2724",
        "source" : "1682",
        "target" : "1667",
        "selected" : false,
        "EdgeBetweenness" : 2344.00863915,
        "SUID" : 2724,
        "name" : "P29310 (pp) Q9VDJ8",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9VDJ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2723",
        "source" : "1682",
        "target" : "1622",
        "selected" : false,
        "EdgeBetweenness" : 1526.44636168,
        "SUID" : 2723,
        "name" : "P29310 (pp) Q95TJ6",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q95TJ6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2722",
        "source" : "1682",
        "target" : "1821",
        "selected" : false,
        "EdgeBetweenness" : 1135.10388791,
        "SUID" : 2722,
        "name" : "P29310 (pp) Q9W0H1",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9W0H1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2721",
        "source" : "1682",
        "target" : "1783",
        "selected" : false,
        "EdgeBetweenness" : 1586.16674098,
        "SUID" : 2721,
        "name" : "P29310 (pp) Q9XTN2",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9XTN2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2720",
        "source" : "1682",
        "target" : "1659",
        "selected" : false,
        "EdgeBetweenness" : 2997.36069879,
        "SUID" : 2720,
        "name" : "P29310 (pp) Q9XTM1",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9XTM1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2719",
        "source" : "1682",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 2918.55860854,
        "SUID" : 2719,
        "name" : "P29310 (pp) Q9VQQ9",
        "interaction" : "pp",
        "shared_name" : "P29310 (pp) Q9VQQ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2718",
        "source" : "1681",
        "target" : "1692",
        "selected" : false,
        "EdgeBetweenness" : 2535.79343714,
        "SUID" : 2718,
        "name" : "P55830 (pp) Q9VIT3",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VIT3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2717",
        "source" : "1681",
        "target" : "1886",
        "selected" : false,
        "EdgeBetweenness" : 2927.33578775,
        "SUID" : 2717,
        "name" : "P55830 (pp) Q24090",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q24090",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2716",
        "source" : "1681",
        "target" : "2074",
        "selected" : false,
        "EdgeBetweenness" : 2434.00007593,
        "SUID" : 2716,
        "name" : "P55830 (pp) O77051",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) O77051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2715",
        "source" : "1681",
        "target" : "1766",
        "selected" : false,
        "EdgeBetweenness" : 1467.5952829,
        "SUID" : 2715,
        "name" : "P55830 (pp) P45890",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) P45890",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2714",
        "source" : "1681",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 3258.01289297,
        "SUID" : 2714,
        "name" : "P55830 (pp) A1ZBG6",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) A1ZBG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2713",
        "source" : "1681",
        "target" : "2105",
        "selected" : false,
        "EdgeBetweenness" : 1259.77121625,
        "SUID" : 2713,
        "name" : "P55830 (pp) Q9VR04",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VR04",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2712",
        "source" : "1681",
        "target" : "1587",
        "selected" : false,
        "EdgeBetweenness" : 1506.83759419,
        "SUID" : 2712,
        "name" : "P55830 (pp) Q9W328",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9W328",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2711",
        "source" : "1681",
        "target" : "1653",
        "selected" : false,
        "EdgeBetweenness" : 3986.17460148,
        "SUID" : 2711,
        "name" : "P55830 (pp) Q9VCU9",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VCU9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2710",
        "source" : "1681",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 2778.160166,
        "SUID" : 2710,
        "name" : "P55830 (pp) Q9VV44",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VV44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2709",
        "source" : "1681",
        "target" : "1586",
        "selected" : false,
        "EdgeBetweenness" : 1456.94649368,
        "SUID" : 2709,
        "name" : "P55830 (pp) Q9W4M8",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9W4M8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2708",
        "source" : "1681",
        "target" : "1971",
        "selected" : false,
        "EdgeBetweenness" : 2412.48443757,
        "SUID" : 2708,
        "name" : "P55830 (pp) Q9VBP2",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VBP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2707",
        "source" : "1681",
        "target" : "1667",
        "selected" : false,
        "EdgeBetweenness" : 2181.71107174,
        "SUID" : 2707,
        "name" : "P55830 (pp) Q9VDJ8",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VDJ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2706",
        "source" : "1681",
        "target" : "1778",
        "selected" : false,
        "EdgeBetweenness" : 2480.86253015,
        "SUID" : 2706,
        "name" : "P55830 (pp) Q9VF74",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VF74",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2705",
        "source" : "1681",
        "target" : "2036",
        "selected" : false,
        "EdgeBetweenness" : 1688.98098937,
        "SUID" : 2705,
        "name" : "P55830 (pp) Q9VVU4",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VVU4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2704",
        "source" : "1681",
        "target" : "1719",
        "selected" : false,
        "EdgeBetweenness" : 1214.53814684,
        "SUID" : 2704,
        "name" : "P55830 (pp) Q9VLU9",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VLU9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2703",
        "source" : "1681",
        "target" : "2093",
        "selected" : false,
        "EdgeBetweenness" : 2239.95792075,
        "SUID" : 2703,
        "name" : "P55830 (pp) Q9VVN4",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VVN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2702",
        "source" : "1681",
        "target" : "1967",
        "selected" : false,
        "EdgeBetweenness" : 1892.17790852,
        "SUID" : 2702,
        "name" : "P55830 (pp) Q9VW57",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VW57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2701",
        "source" : "1681",
        "target" : "1910",
        "selected" : false,
        "EdgeBetweenness" : 3260.26603952,
        "SUID" : 2701,
        "name" : "P55830 (pp) Q9VME1",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9VME1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2700",
        "source" : "1681",
        "target" : "1865",
        "selected" : false,
        "EdgeBetweenness" : 1360.4888959,
        "SUID" : 2700,
        "name" : "P55830 (pp) Q8IR26",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q8IR26",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2699",
        "source" : "1681",
        "target" : "1633",
        "selected" : false,
        "EdgeBetweenness" : 1218.66433853,
        "SUID" : 2699,
        "name" : "P55830 (pp) Q8IRZ1",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q8IRZ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2698",
        "source" : "1681",
        "target" : "2108",
        "selected" : false,
        "EdgeBetweenness" : 2132.43408301,
        "SUID" : 2698,
        "name" : "P55830 (pp) O18334",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) O18334",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2697",
        "source" : "1681",
        "target" : "1963",
        "selected" : false,
        "EdgeBetweenness" : 1165.84786352,
        "SUID" : 2697,
        "name" : "P55830 (pp) Q9W325",
        "interaction" : "pp",
        "shared_name" : "P55830 (pp) Q9W325",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2696",
        "source" : "1677",
        "target" : "1676",
        "selected" : false,
        "EdgeBetweenness" : 709.02741577,
        "SUID" : 2696,
        "name" : "Q9XZU1 (pp) P23023",
        "interaction" : "pp",
        "shared_name" : "Q9XZU1 (pp) P23023",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2695",
        "source" : "1677",
        "target" : "1875",
        "selected" : false,
        "EdgeBetweenness" : 841.13577223,
        "SUID" : 2695,
        "name" : "Q9XZU1 (pp) Q9W4B3",
        "interaction" : "pp",
        "shared_name" : "Q9XZU1 (pp) Q9W4B3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2694",
        "source" : "1677",
        "target" : "2166",
        "selected" : false,
        "EdgeBetweenness" : 875.5651223,
        "SUID" : 2694,
        "name" : "Q9XZU1 (pp) Q02910",
        "interaction" : "pp",
        "shared_name" : "Q9XZU1 (pp) Q02910",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2693",
        "source" : "1677",
        "target" : "2002",
        "selected" : false,
        "EdgeBetweenness" : 564.77911628,
        "SUID" : 2693,
        "name" : "Q9XZU1 (pp) P52295",
        "interaction" : "pp",
        "shared_name" : "Q9XZU1 (pp) P52295",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2692",
        "source" : "1675",
        "target" : "1846",
        "selected" : false,
        "EdgeBetweenness" : 1316.87669071,
        "SUID" : 2692,
        "name" : "Q9VWG3 (pp) P09081",
        "interaction" : "pp",
        "shared_name" : "Q9VWG3 (pp) P09081",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2691",
        "source" : "1675",
        "target" : "1741",
        "selected" : false,
        "EdgeBetweenness" : 654.2946581,
        "SUID" : 2691,
        "name" : "Q9VWG3 (pp) Q9VM76",
        "interaction" : "pp",
        "shared_name" : "Q9VWG3 (pp) Q9VM76",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2690",
        "source" : "1675",
        "target" : "1860",
        "selected" : false,
        "EdgeBetweenness" : 1398.97076555,
        "SUID" : 2690,
        "name" : "Q9VWG3 (pp) Q8T965",
        "interaction" : "pp",
        "shared_name" : "Q9VWG3 (pp) Q8T965",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2689",
        "source" : "1675",
        "target" : "1674",
        "selected" : false,
        "EdgeBetweenness" : 1132.43748285,
        "SUID" : 2689,
        "name" : "Q9VWG3 (pp) Q8IR79",
        "interaction" : "pp",
        "shared_name" : "Q9VWG3 (pp) Q8IR79",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2688",
        "source" : "1675",
        "target" : "1673",
        "selected" : false,
        "EdgeBetweenness" : 1439.13437343,
        "SUID" : 2688,
        "name" : "Q9VWG3 (pp) Q7KTA8",
        "interaction" : "pp",
        "shared_name" : "Q9VWG3 (pp) Q7KTA8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2687",
        "source" : "1675",
        "target" : "1672",
        "selected" : false,
        "EdgeBetweenness" : 1550.75161042,
        "SUID" : 2687,
        "name" : "Q9VWG3 (pp) Q9V4B8",
        "interaction" : "pp",
        "shared_name" : "Q9VWG3 (pp) Q9V4B8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2686",
        "source" : "1675",
        "target" : "1998",
        "selected" : false,
        "EdgeBetweenness" : 1105.21443218,
        "SUID" : 2686,
        "name" : "Q9VWG3 (pp) Q7JXC4",
        "interaction" : "pp",
        "shared_name" : "Q9VWG3 (pp) Q7JXC4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2685",
        "source" : "1675",
        "target" : "1763",
        "selected" : false,
        "EdgeBetweenness" : 952.65481369,
        "SUID" : 2685,
        "name" : "Q9VWG3 (pp) Q9VAW8",
        "interaction" : "pp",
        "shared_name" : "Q9VWG3 (pp) Q9VAW8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2684",
        "source" : "1671",
        "target" : "1670",
        "selected" : false,
        "EdgeBetweenness" : 1550.61592021,
        "SUID" : 2684,
        "name" : "Q9VKC5 (pp) Q04787",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q04787",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2683",
        "source" : "1671",
        "target" : "1759",
        "selected" : false,
        "EdgeBetweenness" : 1123.05867667,
        "SUID" : 2683,
        "name" : "Q9VKC5 (pp) A1Z8I9",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) A1Z8I9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2682",
        "source" : "1671",
        "target" : "1669",
        "selected" : false,
        "EdgeBetweenness" : 1706.21829173,
        "SUID" : 2682,
        "name" : "Q9VKC5 (pp) A1Z714",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) A1Z714",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2681",
        "source" : "1671",
        "target" : "1668",
        "selected" : false,
        "EdgeBetweenness" : 2162.58822094,
        "SUID" : 2681,
        "name" : "Q9VKC5 (pp) O18381",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) O18381",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2680",
        "source" : "1671",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 3064.5921644,
        "SUID" : 2680,
        "name" : "Q9VKC5 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2679",
        "source" : "1671",
        "target" : "2112",
        "selected" : false,
        "EdgeBetweenness" : 4640.90533632,
        "SUID" : 2679,
        "name" : "Q9VKC5 (pp) Q9W4F9",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q9W4F9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2678",
        "source" : "1671",
        "target" : "1756",
        "selected" : false,
        "EdgeBetweenness" : 1123.05867667,
        "SUID" : 2678,
        "name" : "Q9VKC5 (pp) A1ZAU6",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) A1ZAU6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2677",
        "source" : "1671",
        "target" : "1874",
        "selected" : false,
        "EdgeBetweenness" : 1812.09460195,
        "SUID" : 2677,
        "name" : "Q9VKC5 (pp) Q9VK34",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q9VK34",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2676",
        "source" : "1671",
        "target" : "1667",
        "selected" : false,
        "EdgeBetweenness" : 1867.19923857,
        "SUID" : 2676,
        "name" : "Q9VKC5 (pp) Q9VDJ8",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q9VDJ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2675",
        "source" : "1671",
        "target" : "1666",
        "selected" : false,
        "EdgeBetweenness" : 1875.37530302,
        "SUID" : 2675,
        "name" : "Q9VKC5 (pp) O76924",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) O76924",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2674",
        "source" : "1671",
        "target" : "1970",
        "selected" : false,
        "EdgeBetweenness" : 2455.12232988,
        "SUID" : 2674,
        "name" : "Q9VKC5 (pp) O97365",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) O97365",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2673",
        "source" : "1671",
        "target" : "2016",
        "selected" : false,
        "EdgeBetweenness" : 1991.61007378,
        "SUID" : 2673,
        "name" : "Q9VKC5 (pp) Q8T3W6",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q8T3W6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2672",
        "source" : "1671",
        "target" : "1798",
        "selected" : false,
        "EdgeBetweenness" : 2864.43757929,
        "SUID" : 2672,
        "name" : "Q9VKC5 (pp) A1Z8L7",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) A1Z8L7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2671",
        "source" : "1671",
        "target" : "1665",
        "selected" : false,
        "EdgeBetweenness" : 1327.8162592,
        "SUID" : 2671,
        "name" : "Q9VKC5 (pp) Q9VX37",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q9VX37",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2670",
        "source" : "1671",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 2552.50200825,
        "SUID" : 2670,
        "name" : "Q9VKC5 (pp) A1ZA92",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) A1ZA92",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2669",
        "source" : "1671",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 3589.44850956,
        "SUID" : 2669,
        "name" : "Q9VKC5 (pp) Q9VQQ9",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q9VQQ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2668",
        "source" : "1671",
        "target" : "2001",
        "selected" : false,
        "EdgeBetweenness" : 3937.17149805,
        "SUID" : 2668,
        "name" : "Q9VKC5 (pp) Q8MLW7",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q8MLW7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2667",
        "source" : "1671",
        "target" : "1664",
        "selected" : false,
        "EdgeBetweenness" : 1501.23917264,
        "SUID" : 2667,
        "name" : "Q9VKC5 (pp) Q9VXF4",
        "interaction" : "pp",
        "shared_name" : "Q9VKC5 (pp) Q9VXF4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2666",
        "source" : "1663",
        "target" : "1662",
        "selected" : false,
        "EdgeBetweenness" : 457.81644746,
        "SUID" : 2666,
        "name" : "P21525 (pp) P18289",
        "interaction" : "pp",
        "shared_name" : "P21525 (pp) P18289",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2665",
        "source" : "1663",
        "target" : "1661",
        "selected" : false,
        "EdgeBetweenness" : 1180.72622039,
        "SUID" : 2665,
        "name" : "P21525 (pp) Q8SXG7",
        "interaction" : "pp",
        "shared_name" : "P21525 (pp) Q8SXG7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2664",
        "source" : "1660",
        "target" : "2060",
        "selected" : false,
        "EdgeBetweenness" : 481.70279822,
        "SUID" : 2664,
        "name" : "Q9W1X4 (pp) P40798",
        "interaction" : "pp",
        "shared_name" : "Q9W1X4 (pp) P40798",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2663",
        "source" : "1660",
        "target" : "1659",
        "selected" : false,
        "EdgeBetweenness" : 1718.67772918,
        "SUID" : 2663,
        "name" : "Q9W1X4 (pp) Q9XTM1",
        "interaction" : "pp",
        "shared_name" : "Q9W1X4 (pp) Q9XTM1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2662",
        "source" : "1658",
        "target" : "1657",
        "selected" : false,
        "EdgeBetweenness" : 1057.06045664,
        "SUID" : 2662,
        "name" : "Q9VUB8 (pp) Q9VJW5",
        "interaction" : "pp",
        "shared_name" : "Q9VUB8 (pp) Q9VJW5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2661",
        "source" : "1658",
        "target" : "1876",
        "selected" : false,
        "EdgeBetweenness" : 1129.85975867,
        "SUID" : 2661,
        "name" : "Q9VUB8 (pp) A1Z8H7",
        "interaction" : "pp",
        "shared_name" : "Q9VUB8 (pp) A1Z8H7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2660",
        "source" : "1658",
        "target" : "1911",
        "selected" : false,
        "EdgeBetweenness" : 704.14698587,
        "SUID" : 2660,
        "name" : "Q9VUB8 (pp) Q9VEB2",
        "interaction" : "pp",
        "shared_name" : "Q9VUB8 (pp) Q9VEB2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2659",
        "source" : "1652",
        "target" : "1760",
        "selected" : false,
        "EdgeBetweenness" : 726.67256605,
        "SUID" : 2659,
        "name" : "Q9W0A8 (pp) Q9V9X4",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q9V9X4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2658",
        "source" : "1652",
        "target" : "1651",
        "selected" : false,
        "EdgeBetweenness" : 1042.73708122,
        "SUID" : 2658,
        "name" : "Q9W0A8 (pp) Q7YU81",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q7YU81",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2657",
        "source" : "1652",
        "target" : "1650",
        "selected" : false,
        "EdgeBetweenness" : 764.84291587,
        "SUID" : 2657,
        "name" : "Q9W0A8 (pp) Q9W0V5",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q9W0V5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2656",
        "source" : "1652",
        "target" : "2011",
        "selected" : false,
        "EdgeBetweenness" : 2118.44067968,
        "SUID" : 2656,
        "name" : "Q9W0A8 (pp) P08099",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) P08099",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2655",
        "source" : "1652",
        "target" : "2171",
        "selected" : false,
        "EdgeBetweenness" : 1293.92987373,
        "SUID" : 2655,
        "name" : "Q9W0A8 (pp) Q9V3R6",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q9V3R6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2654",
        "source" : "1652",
        "target" : "1691",
        "selected" : false,
        "EdgeBetweenness" : 1333.11339178,
        "SUID" : 2654,
        "name" : "Q9W0A8 (pp) Q8SWW4",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q8SWW4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2653",
        "source" : "1652",
        "target" : "1649",
        "selected" : false,
        "EdgeBetweenness" : 1534.61455255,
        "SUID" : 2653,
        "name" : "Q9W0A8 (pp) Q9VR61",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q9VR61",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2652",
        "source" : "1652",
        "target" : "2104",
        "selected" : false,
        "EdgeBetweenness" : 1707.49756361,
        "SUID" : 2652,
        "name" : "Q9W0A8 (pp) Q9W3J9",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q9W3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2651",
        "source" : "1652",
        "target" : "2131",
        "selected" : false,
        "EdgeBetweenness" : 1634.15516208,
        "SUID" : 2651,
        "name" : "Q9W0A8 (pp) Q9VJR9",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q9VJR9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2650",
        "source" : "1652",
        "target" : "2099",
        "selected" : false,
        "EdgeBetweenness" : 1339.66585789,
        "SUID" : 2650,
        "name" : "Q9W0A8 (pp) Q29R10",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q29R10",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2649",
        "source" : "1652",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 1529.19370012,
        "SUID" : 2649,
        "name" : "Q9W0A8 (pp) A1ZA92",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) A1ZA92",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2648",
        "source" : "1652",
        "target" : "1910",
        "selected" : false,
        "EdgeBetweenness" : 1543.83312891,
        "SUID" : 2648,
        "name" : "Q9W0A8 (pp) Q9VME1",
        "interaction" : "pp",
        "shared_name" : "Q9W0A8 (pp) Q9VME1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2647",
        "source" : "1648",
        "target" : "1860",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2647,
        "name" : "Q24492 (pp) Q8T965",
        "interaction" : "pp",
        "shared_name" : "Q24492 (pp) Q8T965",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2646",
        "source" : "1647",
        "target" : "1855",
        "selected" : false,
        "EdgeBetweenness" : 1151.74203357,
        "SUID" : 2646,
        "name" : "Q9VT57 (pp) P25008",
        "interaction" : "pp",
        "shared_name" : "Q9VT57 (pp) P25008",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2645",
        "source" : "1647",
        "target" : "1811",
        "selected" : false,
        "EdgeBetweenness" : 485.00418279,
        "SUID" : 2645,
        "name" : "Q9VT57 (pp) Q7KTX8",
        "interaction" : "pp",
        "shared_name" : "Q9VT57 (pp) Q7KTX8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2644",
        "source" : "1645",
        "target" : "1703",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2644,
        "name" : "Q8SXV3 (pp) Q9VRQ2",
        "interaction" : "pp",
        "shared_name" : "Q8SXV3 (pp) Q9VRQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2643",
        "source" : "1643",
        "target" : "1993",
        "selected" : false,
        "EdgeBetweenness" : 787.03305284,
        "SUID" : 2643,
        "name" : "Q7K159 (pp) Q9VFW5",
        "interaction" : "pp",
        "shared_name" : "Q7K159 (pp) Q9VFW5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2642",
        "source" : "1643",
        "target" : "1456",
        "selected" : false,
        "EdgeBetweenness" : 1196.12736985,
        "SUID" : 2642,
        "name" : "Q7K159 (pp) Q8IQB8",
        "interaction" : "pp",
        "shared_name" : "Q7K159 (pp) Q8IQB8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2641",
        "source" : "1642",
        "target" : "1751",
        "selected" : false,
        "EdgeBetweenness" : 3178.75294804,
        "SUID" : 2641,
        "name" : "P08736 (pp) Q9V3G9",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9V3G9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2640",
        "source" : "1642",
        "target" : "1953",
        "selected" : false,
        "EdgeBetweenness" : 1982.73955829,
        "SUID" : 2640,
        "name" : "P08736 (pp) Q9W379",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9W379",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2639",
        "source" : "1642",
        "target" : "1692",
        "selected" : false,
        "EdgeBetweenness" : 2694.0975024,
        "SUID" : 2639,
        "name" : "P08736 (pp) Q9VIT3",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VIT3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2638",
        "source" : "1642",
        "target" : "1545",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2638,
        "name" : "P08736 (pp) P54611",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) P54611",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2637",
        "source" : "1642",
        "target" : "1577",
        "selected" : false,
        "EdgeBetweenness" : 2100.45109377,
        "SUID" : 2637,
        "name" : "P08736 (pp) Q9W5A9",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9W5A9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2636",
        "source" : "1642",
        "target" : "1544",
        "selected" : false,
        "EdgeBetweenness" : 1752.28205861,
        "SUID" : 2636,
        "name" : "P08736 (pp) Q9VG03",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VG03",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2635",
        "source" : "1642",
        "target" : "1801",
        "selected" : false,
        "EdgeBetweenness" : 1810.68903901,
        "SUID" : 2635,
        "name" : "P08736 (pp) Q8IPC2",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q8IPC2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2634",
        "source" : "1642",
        "target" : "1691",
        "selected" : false,
        "EdgeBetweenness" : 1761.24531167,
        "SUID" : 2634,
        "name" : "P08736 (pp) Q8SWW4",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q8SWW4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2633",
        "source" : "1642",
        "target" : "1609",
        "selected" : false,
        "EdgeBetweenness" : 1917.57360305,
        "SUID" : 2633,
        "name" : "P08736 (pp) Q9W4J8",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9W4J8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2632",
        "source" : "1642",
        "target" : "1947",
        "selected" : false,
        "EdgeBetweenness" : 1601.12208006,
        "SUID" : 2632,
        "name" : "P08736 (pp) Q9VU13",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VU13",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2631",
        "source" : "1642",
        "target" : "1757",
        "selected" : false,
        "EdgeBetweenness" : 1525.7436623,
        "SUID" : 2631,
        "name" : "P08736 (pp) Q9W053",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9W053",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2630",
        "source" : "1642",
        "target" : "1543",
        "selected" : false,
        "EdgeBetweenness" : 1250.67889492,
        "SUID" : 2630,
        "name" : "P08736 (pp) Q9W3Z5",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9W3Z5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2629",
        "source" : "1642",
        "target" : "1815",
        "selected" : false,
        "EdgeBetweenness" : 4530.68158644,
        "SUID" : 2629,
        "name" : "P08736 (pp) P33244",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) P33244",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2628",
        "source" : "1642",
        "target" : "1542",
        "selected" : false,
        "EdgeBetweenness" : 1777.8122387,
        "SUID" : 2628,
        "name" : "P08736 (pp) Q9VYG2",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VYG2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2627",
        "source" : "1642",
        "target" : "1541",
        "selected" : false,
        "EdgeBetweenness" : 1504.21509655,
        "SUID" : 2627,
        "name" : "P08736 (pp) Q9VBN9",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VBN9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2626",
        "source" : "1642",
        "target" : "1971",
        "selected" : false,
        "EdgeBetweenness" : 3536.23628371,
        "SUID" : 2626,
        "name" : "P08736 (pp) Q9VBP2",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VBP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2625",
        "source" : "1642",
        "target" : "1573",
        "selected" : false,
        "EdgeBetweenness" : 1015.56449846,
        "SUID" : 2625,
        "name" : "P08736 (pp) Q9VTU4",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VTU4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2624",
        "source" : "1642",
        "target" : "1540",
        "selected" : false,
        "EdgeBetweenness" : 1850.2236328,
        "SUID" : 2624,
        "name" : "P08736 (pp) Q9VGP6",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VGP6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2623",
        "source" : "1642",
        "target" : "2120",
        "selected" : false,
        "EdgeBetweenness" : 2852.81369571,
        "SUID" : 2623,
        "name" : "P08736 (pp) Q9VRX7",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VRX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2622",
        "source" : "1642",
        "target" : "1664",
        "selected" : false,
        "EdgeBetweenness" : 1358.04356001,
        "SUID" : 2622,
        "name" : "P08736 (pp) Q9VXF4",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) Q9VXF4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2621",
        "source" : "1642",
        "target" : "1802",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2621,
        "name" : "P08736 (pp) P10041",
        "interaction" : "pp",
        "shared_name" : "P08736 (pp) P10041",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2620",
        "source" : "1641",
        "target" : "1640",
        "selected" : false,
        "EdgeBetweenness" : 1322.60064757,
        "SUID" : 2620,
        "name" : "P48149 (pp) Q9VI24",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q9VI24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2619",
        "source" : "1641",
        "target" : "1846",
        "selected" : false,
        "EdgeBetweenness" : 2860.94105401,
        "SUID" : 2619,
        "name" : "P48149 (pp) P09081",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) P09081",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2618",
        "source" : "1641",
        "target" : "1896",
        "selected" : false,
        "EdgeBetweenness" : 1938.5853774,
        "SUID" : 2618,
        "name" : "P48149 (pp) Q9VI55",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q9VI55",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2617",
        "source" : "1641",
        "target" : "1676",
        "selected" : false,
        "EdgeBetweenness" : 1827.71976959,
        "SUID" : 2617,
        "name" : "P48149 (pp) P23023",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) P23023",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2616",
        "source" : "1641",
        "target" : "1752",
        "selected" : false,
        "EdgeBetweenness" : 1325.35126345,
        "SUID" : 2616,
        "name" : "P48149 (pp) Q9VHT8",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q9VHT8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2615",
        "source" : "1641",
        "target" : "1639",
        "selected" : false,
        "EdgeBetweenness" : 926.03814396,
        "SUID" : 2615,
        "name" : "P48149 (pp) Q8IQG1",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q8IQG1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2614",
        "source" : "1641",
        "target" : "1884",
        "selected" : false,
        "EdgeBetweenness" : 1130.68900426,
        "SUID" : 2614,
        "name" : "P48149 (pp) Q9VWC4",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q9VWC4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2613",
        "source" : "1641",
        "target" : "1673",
        "selected" : false,
        "EdgeBetweenness" : 1160.52448847,
        "SUID" : 2613,
        "name" : "P48149 (pp) Q7KTA8",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q7KTA8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2612",
        "source" : "1641",
        "target" : "1638",
        "selected" : false,
        "EdgeBetweenness" : 1781.48264794,
        "SUID" : 2612,
        "name" : "P48149 (pp) Q9VGJ5",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q9VGJ5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2611",
        "source" : "1641",
        "target" : "1637",
        "selected" : false,
        "EdgeBetweenness" : 1201.12942009,
        "SUID" : 2611,
        "name" : "P48149 (pp) Q9VMQ8",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q9VMQ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2610",
        "source" : "1641",
        "target" : "1967",
        "selected" : false,
        "EdgeBetweenness" : 1854.13794366,
        "SUID" : 2610,
        "name" : "P48149 (pp) Q9VW57",
        "interaction" : "pp",
        "shared_name" : "P48149 (pp) Q9VW57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2609",
        "source" : "1638",
        "target" : "1793",
        "selected" : false,
        "EdgeBetweenness" : 712.88702996,
        "SUID" : 2609,
        "name" : "Q9VGJ5 (pp) P11420",
        "interaction" : "pp",
        "shared_name" : "Q9VGJ5 (pp) P11420",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2608",
        "source" : "1638",
        "target" : "2112",
        "selected" : false,
        "EdgeBetweenness" : 990.57650395,
        "SUID" : 2608,
        "name" : "Q9VGJ5 (pp) Q9W4F9",
        "interaction" : "pp",
        "shared_name" : "Q9VGJ5 (pp) Q9W4F9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2607",
        "source" : "1636",
        "target" : "1635",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2607,
        "name" : "Q7JVL3 (pp) Q9W062",
        "interaction" : "pp",
        "shared_name" : "Q7JVL3 (pp) Q9W062",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2606",
        "source" : "1635",
        "target" : "1627",
        "selected" : false,
        "EdgeBetweenness" : 771.03484535,
        "SUID" : 2606,
        "name" : "Q9W062 (pp) Q9VZJ3",
        "interaction" : "pp",
        "shared_name" : "Q9W062 (pp) Q9VZJ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2605",
        "source" : "1635",
        "target" : "2159",
        "selected" : false,
        "EdgeBetweenness" : 941.78644382,
        "SUID" : 2605,
        "name" : "Q9W062 (pp) Q0E9B7",
        "interaction" : "pp",
        "shared_name" : "Q9W062 (pp) Q0E9B7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2604",
        "source" : "1635",
        "target" : "1886",
        "selected" : false,
        "EdgeBetweenness" : 1461.66477777,
        "SUID" : 2604,
        "name" : "Q9W062 (pp) Q24090",
        "interaction" : "pp",
        "shared_name" : "Q9W062 (pp) Q24090",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2603",
        "source" : "1635",
        "target" : "1751",
        "selected" : false,
        "EdgeBetweenness" : 1117.29548724,
        "SUID" : 2603,
        "name" : "Q9W062 (pp) Q9V3G9",
        "interaction" : "pp",
        "shared_name" : "Q9W062 (pp) Q9V3G9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2602",
        "source" : "1635",
        "target" : "1988",
        "selected" : false,
        "EdgeBetweenness" : 934.65324119,
        "SUID" : 2602,
        "name" : "Q9W062 (pp) Q9VK57",
        "interaction" : "pp",
        "shared_name" : "Q9W062 (pp) Q9VK57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2601",
        "source" : "1632",
        "target" : "1751",
        "selected" : false,
        "EdgeBetweenness" : 1072.06671882,
        "SUID" : 2601,
        "name" : "Q9VVR2 (pp) Q9V3G9",
        "interaction" : "pp",
        "shared_name" : "Q9VVR2 (pp) Q9V3G9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2600",
        "source" : "1632",
        "target" : "1631",
        "selected" : false,
        "EdgeBetweenness" : 399.22216286,
        "SUID" : 2600,
        "name" : "Q9VVR2 (pp) O96860",
        "interaction" : "pp",
        "shared_name" : "Q9VVR2 (pp) O96860",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2599",
        "source" : "1632",
        "target" : "1868",
        "selected" : false,
        "EdgeBetweenness" : 917.00122652,
        "SUID" : 2599,
        "name" : "Q9VVR2 (pp) Q24117",
        "interaction" : "pp",
        "shared_name" : "Q9VVR2 (pp) Q24117",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2598",
        "source" : "1630",
        "target" : "1655",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2598,
        "name" : "Q9VUJ1 (pp) Q9I7H9",
        "interaction" : "pp",
        "shared_name" : "Q9VUJ1 (pp) Q9I7H9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2597",
        "source" : "1629",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 959.68787863,
        "SUID" : 2597,
        "name" : "Q9W499 (pp) Q9VM98",
        "interaction" : "pp",
        "shared_name" : "Q9W499 (pp) Q9VM98",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2596",
        "source" : "1629",
        "target" : "1649",
        "selected" : false,
        "EdgeBetweenness" : 497.9122467,
        "SUID" : 2596,
        "name" : "Q9W499 (pp) Q9VR61",
        "interaction" : "pp",
        "shared_name" : "Q9W499 (pp) Q9VR61",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2595",
        "source" : "1629",
        "target" : "2055",
        "selected" : false,
        "EdgeBetweenness" : 844.20595695,
        "SUID" : 2595,
        "name" : "Q9W499 (pp) Q9VP30",
        "interaction" : "pp",
        "shared_name" : "Q9W499 (pp) Q9VP30",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2594",
        "source" : "1629",
        "target" : "1798",
        "selected" : false,
        "EdgeBetweenness" : 1588.25901448,
        "SUID" : 2594,
        "name" : "Q9W499 (pp) A1Z8L7",
        "interaction" : "pp",
        "shared_name" : "Q9W499 (pp) A1Z8L7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2593",
        "source" : "1628",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 1132.6556868,
        "SUID" : 2593,
        "name" : "P29327 (pp) Q9VM98",
        "interaction" : "pp",
        "shared_name" : "P29327 (pp) Q9VM98",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2592",
        "source" : "1628",
        "target" : "1627",
        "selected" : false,
        "EdgeBetweenness" : 928.2018595,
        "SUID" : 2592,
        "name" : "P29327 (pp) Q9VZJ3",
        "interaction" : "pp",
        "shared_name" : "P29327 (pp) Q9VZJ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2591",
        "source" : "1628",
        "target" : "1694",
        "selected" : false,
        "EdgeBetweenness" : 830.88115474,
        "SUID" : 2591,
        "name" : "P29327 (pp) Q9VG82",
        "interaction" : "pp",
        "shared_name" : "P29327 (pp) Q9VG82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2590",
        "source" : "1628",
        "target" : "2022",
        "selected" : false,
        "EdgeBetweenness" : 1625.80205598,
        "SUID" : 2590,
        "name" : "P29327 (pp) P20354",
        "interaction" : "pp",
        "shared_name" : "P29327 (pp) P20354",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2589",
        "source" : "1628",
        "target" : "1765",
        "selected" : false,
        "EdgeBetweenness" : 950.69769397,
        "SUID" : 2589,
        "name" : "P29327 (pp) Q9VEA2",
        "interaction" : "pp",
        "shared_name" : "P29327 (pp) Q9VEA2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2588",
        "source" : "1628",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 1417.75817967,
        "SUID" : 2588,
        "name" : "P29327 (pp) A1ZA92",
        "interaction" : "pp",
        "shared_name" : "P29327 (pp) A1ZA92",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2587",
        "source" : "1626",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 1684.06652926,
        "SUID" : 2587,
        "name" : "O61491 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "O61491 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2586",
        "source" : "1626",
        "target" : "2082",
        "selected" : false,
        "EdgeBetweenness" : 921.22589257,
        "SUID" : 2586,
        "name" : "O61491 (pp) P23647",
        "interaction" : "pp",
        "shared_name" : "O61491 (pp) P23647",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2585",
        "source" : "1625",
        "target" : "2118",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2585,
        "name" : "Q8MSW4 (pp) Q8T3Y0",
        "interaction" : "pp",
        "shared_name" : "Q8MSW4 (pp) Q8T3Y0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2584",
        "source" : "1620",
        "target" : "1685",
        "selected" : false,
        "EdgeBetweenness" : 1634.06265376,
        "SUID" : 2584,
        "name" : "Q9W4F6 (pp) Q8IH18",
        "interaction" : "pp",
        "shared_name" : "Q9W4F6 (pp) Q8IH18",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2583",
        "source" : "1620",
        "target" : "1791",
        "selected" : false,
        "EdgeBetweenness" : 591.20278466,
        "SUID" : 2583,
        "name" : "Q9W4F6 (pp) Q9VEF5",
        "interaction" : "pp",
        "shared_name" : "Q9W4F6 (pp) Q9VEF5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2582",
        "source" : "1619",
        "target" : "1698",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2582,
        "name" : "Q9VY54 (pp) Q9VY14",
        "interaction" : "pp",
        "shared_name" : "Q9VY54 (pp) Q9VY14",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2581",
        "source" : "1617",
        "target" : "2095",
        "selected" : false,
        "EdgeBetweenness" : 704.00612633,
        "SUID" : 2581,
        "name" : "Q9VG62 (pp) Q9VXS3",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) Q9VXS3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2580",
        "source" : "1617",
        "target" : "2025",
        "selected" : false,
        "EdgeBetweenness" : 1285.02576431,
        "SUID" : 2580,
        "name" : "Q9VG62 (pp) Q9VR24",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) Q9VR24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2579",
        "source" : "1617",
        "target" : "2135",
        "selected" : false,
        "EdgeBetweenness" : 693.81868087,
        "SUID" : 2579,
        "name" : "Q9VG62 (pp) Q9VR19",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) Q9VR19",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2578",
        "source" : "1617",
        "target" : "1585",
        "selected" : false,
        "EdgeBetweenness" : 1007.91901201,
        "SUID" : 2578,
        "name" : "Q9VG62 (pp) Q9VJN5",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) Q9VJN5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2577",
        "source" : "1617",
        "target" : "1584",
        "selected" : false,
        "EdgeBetweenness" : 1439.94123085,
        "SUID" : 2577,
        "name" : "Q9VG62 (pp) Q960H6",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) Q960H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2576",
        "source" : "1617",
        "target" : "1631",
        "selected" : false,
        "EdgeBetweenness" : 1314.72895553,
        "SUID" : 2576,
        "name" : "Q9VG62 (pp) O96860",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) O96860",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2575",
        "source" : "1617",
        "target" : "1988",
        "selected" : false,
        "EdgeBetweenness" : 1021.69845595,
        "SUID" : 2575,
        "name" : "Q9VG62 (pp) Q9VK57",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) Q9VK57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2574",
        "source" : "1617",
        "target" : "2015",
        "selected" : false,
        "EdgeBetweenness" : 658.4968092,
        "SUID" : 2574,
        "name" : "Q9VG62 (pp) Q9VHA4",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) Q9VHA4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2573",
        "source" : "1617",
        "target" : "2159",
        "selected" : false,
        "EdgeBetweenness" : 1229.99610097,
        "SUID" : 2573,
        "name" : "Q9VG62 (pp) Q0E9B7",
        "interaction" : "pp",
        "shared_name" : "Q9VG62 (pp) Q0E9B7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2572",
        "source" : "1613",
        "target" : "1743",
        "selected" : false,
        "EdgeBetweenness" : 2217.6001975,
        "SUID" : 2572,
        "name" : "Q9Y091 (pp) Q9I7J8",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q9I7J8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2571",
        "source" : "1613",
        "target" : "1778",
        "selected" : false,
        "EdgeBetweenness" : 1822.28910288,
        "SUID" : 2571,
        "name" : "Q9Y091 (pp) Q9VF74",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q9VF74",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2570",
        "source" : "1613",
        "target" : "1775",
        "selected" : false,
        "EdgeBetweenness" : 785.69217249,
        "SUID" : 2570,
        "name" : "Q9Y091 (pp) Q9VRX0",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q9VRX0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2569",
        "source" : "1613",
        "target" : "2025",
        "selected" : false,
        "EdgeBetweenness" : 1573.39926295,
        "SUID" : 2569,
        "name" : "Q9Y091 (pp) Q9VR24",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q9VR24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2568",
        "source" : "1613",
        "target" : "1979",
        "selected" : false,
        "EdgeBetweenness" : 1492.67992905,
        "SUID" : 2568,
        "name" : "Q9Y091 (pp) Q8IQI1",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q8IQI1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2567",
        "source" : "1613",
        "target" : "1989",
        "selected" : false,
        "EdgeBetweenness" : 1246.19053682,
        "SUID" : 2567,
        "name" : "Q9Y091 (pp) Q9W4I4",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q9W4I4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2566",
        "source" : "1613",
        "target" : "1717",
        "selected" : false,
        "EdgeBetweenness" : 1416.8104104,
        "SUID" : 2566,
        "name" : "Q9Y091 (pp) Q9VB23",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q9VB23",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2565",
        "source" : "1613",
        "target" : "1610",
        "selected" : false,
        "EdgeBetweenness" : 1486.31480505,
        "SUID" : 2565,
        "name" : "Q9Y091 (pp) Q8SZN9",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q8SZN9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2564",
        "source" : "1613",
        "target" : "1606",
        "selected" : false,
        "EdgeBetweenness" : 1002.96169512,
        "SUID" : 2564,
        "name" : "Q9Y091 (pp) Q9VK21",
        "interaction" : "pp",
        "shared_name" : "Q9Y091 (pp) Q9VK21",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2563",
        "source" : "1611",
        "target" : "1610",
        "selected" : false,
        "EdgeBetweenness" : 556.38775806,
        "SUID" : 2563,
        "name" : "Q9W0V1 (pp) Q8SZN9",
        "interaction" : "pp",
        "shared_name" : "Q9W0V1 (pp) Q8SZN9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2562",
        "source" : "1611",
        "target" : "1609",
        "selected" : false,
        "EdgeBetweenness" : 711.92808491,
        "SUID" : 2562,
        "name" : "Q9W0V1 (pp) Q9W4J8",
        "interaction" : "pp",
        "shared_name" : "Q9W0V1 (pp) Q9W4J8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2561",
        "source" : "1611",
        "target" : "1608",
        "selected" : false,
        "EdgeBetweenness" : 1141.89935107,
        "SUID" : 2561,
        "name" : "Q9W0V1 (pp) Q8IH13",
        "interaction" : "pp",
        "shared_name" : "Q9W0V1 (pp) Q8IH13",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2560",
        "source" : "1611",
        "target" : "1920",
        "selected" : false,
        "EdgeBetweenness" : 919.10644778,
        "SUID" : 2560,
        "name" : "Q9W0V1 (pp) Q9VFP5",
        "interaction" : "pp",
        "shared_name" : "Q9W0V1 (pp) Q9VFP5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2559",
        "source" : "1607",
        "target" : "2082",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2559,
        "name" : "Q9W016 (pp) P23647",
        "interaction" : "pp",
        "shared_name" : "Q9W016 (pp) P23647",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2558",
        "source" : "1605",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2558,
        "name" : "Q9VHS8 (pp) A1ZA92",
        "interaction" : "pp",
        "shared_name" : "Q9VHS8 (pp) A1ZA92",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2557",
        "source" : "1604",
        "target" : "1731",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2557,
        "name" : "A0AQH0 (pp) O61443",
        "interaction" : "pp",
        "shared_name" : "A0AQH0 (pp) O61443",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2556",
        "source" : "1603",
        "target" : "1980",
        "selected" : false,
        "EdgeBetweenness" : 1593.26999187,
        "SUID" : 2556,
        "name" : "P46222 (pp) Q9VIY9",
        "interaction" : "pp",
        "shared_name" : "P46222 (pp) Q9VIY9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2555",
        "source" : "1603",
        "target" : "1690",
        "selected" : false,
        "EdgeBetweenness" : 980.4192577,
        "SUID" : 2555,
        "name" : "P46222 (pp) P05812",
        "interaction" : "pp",
        "shared_name" : "P46222 (pp) P05812",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2554",
        "source" : "1603",
        "target" : "1988",
        "selected" : false,
        "EdgeBetweenness" : 900.21052662,
        "SUID" : 2554,
        "name" : "P46222 (pp) Q9VK57",
        "interaction" : "pp",
        "shared_name" : "P46222 (pp) Q9VK57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2553",
        "source" : "1603",
        "target" : "1929",
        "selected" : false,
        "EdgeBetweenness" : 1089.37708839,
        "SUID" : 2553,
        "name" : "P46222 (pp) Q9NFU0",
        "interaction" : "pp",
        "shared_name" : "P46222 (pp) Q9NFU0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2552",
        "source" : "1601",
        "target" : "2039",
        "selected" : false,
        "EdgeBetweenness" : 1762.38559352,
        "SUID" : 2552,
        "name" : "Q8T0U6 (pp) Q8SZP2",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) Q8SZP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2551",
        "source" : "1601",
        "target" : "1922",
        "selected" : false,
        "EdgeBetweenness" : 1255.31566949,
        "SUID" : 2551,
        "name" : "Q8T0U6 (pp) Q8IQB4",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) Q8IQB4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2550",
        "source" : "1601",
        "target" : "1932",
        "selected" : false,
        "EdgeBetweenness" : 2392.11398184,
        "SUID" : 2550,
        "name" : "Q8T0U6 (pp) Q9VUL2",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) Q9VUL2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2549",
        "source" : "1601",
        "target" : "1708",
        "selected" : false,
        "EdgeBetweenness" : 1423.10082705,
        "SUID" : 2549,
        "name" : "Q8T0U6 (pp) Q8T4F7",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) Q8T4F7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2548",
        "source" : "1601",
        "target" : "1837",
        "selected" : false,
        "EdgeBetweenness" : 928.23230966,
        "SUID" : 2548,
        "name" : "Q8T0U6 (pp) O46070",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) O46070",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2547",
        "source" : "1601",
        "target" : "1989",
        "selected" : false,
        "EdgeBetweenness" : 848.82568608,
        "SUID" : 2547,
        "name" : "Q8T0U6 (pp) Q9W4I4",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) Q9W4I4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2546",
        "source" : "1601",
        "target" : "1542",
        "selected" : false,
        "EdgeBetweenness" : 1809.83419297,
        "SUID" : 2546,
        "name" : "Q8T0U6 (pp) Q9VYG2",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) Q9VYG2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2545",
        "source" : "1601",
        "target" : "1988",
        "selected" : false,
        "EdgeBetweenness" : 1120.47784957,
        "SUID" : 2545,
        "name" : "Q8T0U6 (pp) Q9VK57",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) Q9VK57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2544",
        "source" : "1601",
        "target" : "1958",
        "selected" : false,
        "EdgeBetweenness" : 1635.99832783,
        "SUID" : 2544,
        "name" : "Q8T0U6 (pp) P12982",
        "interaction" : "pp",
        "shared_name" : "Q8T0U6 (pp) P12982",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2543",
        "source" : "1598",
        "target" : "1941",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2543,
        "name" : "Q95083 (pp) P40301",
        "interaction" : "pp",
        "shared_name" : "Q95083 (pp) P40301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2542",
        "source" : "1597",
        "target" : "1670",
        "selected" : false,
        "EdgeBetweenness" : 721.88400204,
        "SUID" : 2542,
        "name" : "Q9W424 (pp) Q04787",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q04787",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2541",
        "source" : "1597",
        "target" : "1596",
        "selected" : false,
        "EdgeBetweenness" : 750.39492232,
        "SUID" : 2541,
        "name" : "Q9W424 (pp) Q9VYL7",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q9VYL7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2540",
        "source" : "1597",
        "target" : "1595",
        "selected" : false,
        "EdgeBetweenness" : 994.12004443,
        "SUID" : 2540,
        "name" : "Q9W424 (pp) Q9VM49",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q9VM49",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2539",
        "source" : "1597",
        "target" : "2152",
        "selected" : false,
        "EdgeBetweenness" : 1854.57470077,
        "SUID" : 2539,
        "name" : "Q9W424 (pp) Q9VLJ8",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q9VLJ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2538",
        "source" : "1597",
        "target" : "1594",
        "selected" : false,
        "EdgeBetweenness" : 750.39492232,
        "SUID" : 2538,
        "name" : "Q9W424 (pp) Q9W5Y4",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q9W5Y4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2537",
        "source" : "1597",
        "target" : "1593",
        "selected" : false,
        "EdgeBetweenness" : 3696.68675539,
        "SUID" : 2537,
        "name" : "Q9W424 (pp) Q9W3W8",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q9W3W8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2536",
        "source" : "1597",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 1841.56511036,
        "SUID" : 2536,
        "name" : "Q9W424 (pp) Q9VV44",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q9VV44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2535",
        "source" : "1597",
        "target" : "1700",
        "selected" : false,
        "EdgeBetweenness" : 1120.9165481,
        "SUID" : 2535,
        "name" : "Q9W424 (pp) Q08012",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q08012",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2534",
        "source" : "1597",
        "target" : "1637",
        "selected" : false,
        "EdgeBetweenness" : 1027.35780688,
        "SUID" : 2534,
        "name" : "Q9W424 (pp) Q9VMQ8",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q9VMQ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2533",
        "source" : "1597",
        "target" : "1592",
        "selected" : false,
        "EdgeBetweenness" : 631.68448048,
        "SUID" : 2533,
        "name" : "Q9W424 (pp) Q9V3U6",
        "interaction" : "pp",
        "shared_name" : "Q9W424 (pp) Q9V3U6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2532",
        "source" : "1593",
        "target" : "1670",
        "selected" : false,
        "EdgeBetweenness" : 971.87350141,
        "SUID" : 2532,
        "name" : "Q9W3W8 (pp) Q04787",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q04787",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2531",
        "source" : "1593",
        "target" : "1984",
        "selected" : false,
        "EdgeBetweenness" : 1694.40343757,
        "SUID" : 2531,
        "name" : "Q9W3W8 (pp) Q9VI89",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q9VI89",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2530",
        "source" : "1593",
        "target" : "1704",
        "selected" : false,
        "EdgeBetweenness" : 1985.38184353,
        "SUID" : 2530,
        "name" : "Q9W3W8 (pp) Q7KM13",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q7KM13",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2529",
        "source" : "1593",
        "target" : "1974",
        "selected" : false,
        "EdgeBetweenness" : 2418.65930657,
        "SUID" : 2529,
        "name" : "Q9W3W8 (pp) A1ZAC8",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) A1ZAC8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2528",
        "source" : "1593",
        "target" : "1541",
        "selected" : false,
        "EdgeBetweenness" : 1689.74478402,
        "SUID" : 2528,
        "name" : "Q9W3W8 (pp) Q9VBN9",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q9VBN9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2527",
        "source" : "1593",
        "target" : "1667",
        "selected" : false,
        "EdgeBetweenness" : 2017.73043751,
        "SUID" : 2527,
        "name" : "Q9W3W8 (pp) Q9VDJ8",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q9VDJ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2526",
        "source" : "1593",
        "target" : "2165",
        "selected" : false,
        "EdgeBetweenness" : 1996.72358238,
        "SUID" : 2526,
        "name" : "Q9W3W8 (pp) Q7K4Z4",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q7K4Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2525",
        "source" : "1593",
        "target" : "1481",
        "selected" : false,
        "EdgeBetweenness" : 1707.61359112,
        "SUID" : 2525,
        "name" : "Q9W3W8 (pp) Q9NDR1",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q9NDR1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2524",
        "source" : "1593",
        "target" : "1927",
        "selected" : false,
        "EdgeBetweenness" : 2636.13832782,
        "SUID" : 2524,
        "name" : "Q9W3W8 (pp) P15330",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) P15330",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2523",
        "source" : "1593",
        "target" : "1969",
        "selected" : false,
        "EdgeBetweenness" : 1105.01913194,
        "SUID" : 2523,
        "name" : "Q9W3W8 (pp) Q8T3J9",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q8T3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2522",
        "source" : "1593",
        "target" : "1678",
        "selected" : false,
        "EdgeBetweenness" : 2889.87364729,
        "SUID" : 2522,
        "name" : "Q9W3W8 (pp) B6VQA1",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) B6VQA1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2521",
        "source" : "1593",
        "target" : "1612",
        "selected" : false,
        "EdgeBetweenness" : 1333.96561672,
        "SUID" : 2521,
        "name" : "Q9W3W8 (pp) Q9VMI8",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q9VMI8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2520",
        "source" : "1593",
        "target" : "2115",
        "selected" : false,
        "EdgeBetweenness" : 1691.33575521,
        "SUID" : 2520,
        "name" : "Q9W3W8 (pp) Q9W0F5",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q9W0F5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2519",
        "source" : "1593",
        "target" : "1599",
        "selected" : false,
        "EdgeBetweenness" : 1260.02375297,
        "SUID" : 2519,
        "name" : "Q9W3W8 (pp) Q9VAU6",
        "interaction" : "pp",
        "shared_name" : "Q9W3W8 (pp) Q9VAU6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2518",
        "source" : "1591",
        "target" : "1755",
        "selected" : false,
        "EdgeBetweenness" : 530.12664164,
        "SUID" : 2518,
        "name" : "Q9VHV8 (pp) Q5BI03",
        "interaction" : "pp",
        "shared_name" : "Q9VHV8 (pp) Q5BI03",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2517",
        "source" : "1591",
        "target" : "1764",
        "selected" : false,
        "EdgeBetweenness" : 1219.06383652,
        "SUID" : 2517,
        "name" : "Q9VHV8 (pp) Q9VFP2",
        "interaction" : "pp",
        "shared_name" : "Q9VHV8 (pp) Q9VFP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2516",
        "source" : "1590",
        "target" : "1672",
        "selected" : false,
        "EdgeBetweenness" : 861.70988239,
        "SUID" : 2516,
        "name" : "P04359 (pp) Q9V4B8",
        "interaction" : "pp",
        "shared_name" : "P04359 (pp) Q9V4B8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2515",
        "source" : "1590",
        "target" : "1779",
        "selected" : false,
        "EdgeBetweenness" : 559.54528907,
        "SUID" : 2515,
        "name" : "P04359 (pp) O77237",
        "interaction" : "pp",
        "shared_name" : "P04359 (pp) O77237",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2514",
        "source" : "1590",
        "target" : "2054",
        "selected" : false,
        "EdgeBetweenness" : 962.6929723,
        "SUID" : 2514,
        "name" : "P04359 (pp) Q9VS80",
        "interaction" : "pp",
        "shared_name" : "P04359 (pp) Q9VS80",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2513",
        "source" : "1589",
        "target" : "1588",
        "selected" : false,
        "EdgeBetweenness" : 926.71059672,
        "SUID" : 2513,
        "name" : "Q9VN31 (pp) Q9VPT8",
        "interaction" : "pp",
        "shared_name" : "Q9VN31 (pp) Q9VPT8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2512",
        "source" : "1589",
        "target" : "1595",
        "selected" : false,
        "EdgeBetweenness" : 818.3409018,
        "SUID" : 2512,
        "name" : "Q9VN31 (pp) Q9VM49",
        "interaction" : "pp",
        "shared_name" : "Q9VN31 (pp) Q9VM49",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2511",
        "source" : "1589",
        "target" : "1977",
        "selected" : false,
        "EdgeBetweenness" : 1780.12623885,
        "SUID" : 2511,
        "name" : "Q9VN31 (pp) Q9VZ45",
        "interaction" : "pp",
        "shared_name" : "Q9VN31 (pp) Q9VZ45",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2510",
        "source" : "1589",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 1473.08216388,
        "SUID" : 2510,
        "name" : "Q9VN31 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "Q9VN31 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2509",
        "source" : "1581",
        "target" : "2063",
        "selected" : false,
        "EdgeBetweenness" : 2540.06840112,
        "SUID" : 2509,
        "name" : "O61661 (pp) Q9VYA4",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VYA4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2508",
        "source" : "1581",
        "target" : "1566",
        "selected" : false,
        "EdgeBetweenness" : 1046.45074202,
        "SUID" : 2508,
        "name" : "O61661 (pp) Q9VVY2",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VVY2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2507",
        "source" : "1581",
        "target" : "1698",
        "selected" : false,
        "EdgeBetweenness" : 2734.44682652,
        "SUID" : 2507,
        "name" : "O61661 (pp) Q9VY14",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VY14",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2506",
        "source" : "1581",
        "target" : "1977",
        "selected" : false,
        "EdgeBetweenness" : 5917.85237651,
        "SUID" : 2506,
        "name" : "O61661 (pp) Q9VZ45",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VZ45",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2505",
        "source" : "1581",
        "target" : "1600",
        "selected" : false,
        "EdgeBetweenness" : 1638.76034856,
        "SUID" : 2505,
        "name" : "O61661 (pp) Q9VN49",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VN49",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2504",
        "source" : "1581",
        "target" : "2052",
        "selected" : false,
        "EdgeBetweenness" : 2030.85145994,
        "SUID" : 2504,
        "name" : "O61661 (pp) P08570",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) P08570",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2503",
        "source" : "1581",
        "target" : "2018",
        "selected" : false,
        "EdgeBetweenness" : 2235.69842887,
        "SUID" : 2503,
        "name" : "O61661 (pp) Q9VWQ2",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VWQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2502",
        "source" : "1581",
        "target" : "1646",
        "selected" : false,
        "EdgeBetweenness" : 895.39371722,
        "SUID" : 2502,
        "name" : "O61661 (pp) E2QCP0",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) E2QCP0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2501",
        "source" : "1581",
        "target" : "1716",
        "selected" : false,
        "EdgeBetweenness" : 958.43395633,
        "SUID" : 2501,
        "name" : "O61661 (pp) Q9W221",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9W221",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2500",
        "source" : "1581",
        "target" : "1565",
        "selected" : false,
        "EdgeBetweenness" : 1333.8141504,
        "SUID" : 2500,
        "name" : "O61661 (pp) Q7KNM2",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q7KNM2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2499",
        "source" : "1581",
        "target" : "1714",
        "selected" : false,
        "EdgeBetweenness" : 974.07338083,
        "SUID" : 2499,
        "name" : "O61661 (pp) Q9VZG2",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VZG2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2498",
        "source" : "1581",
        "target" : "1857",
        "selected" : false,
        "EdgeBetweenness" : 1054.63621926,
        "SUID" : 2498,
        "name" : "O61661 (pp) Q9VL21",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VL21",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2497",
        "source" : "1581",
        "target" : "1849",
        "selected" : false,
        "EdgeBetweenness" : 1054.63621926,
        "SUID" : 2497,
        "name" : "O61661 (pp) Q9VL27",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VL27",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2496",
        "source" : "1581",
        "target" : "1844",
        "selected" : false,
        "EdgeBetweenness" : 1386.8492235,
        "SUID" : 2496,
        "name" : "O61661 (pp) Q9NGC3",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9NGC3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2495",
        "source" : "1581",
        "target" : "2007",
        "selected" : false,
        "EdgeBetweenness" : 2123.55916103,
        "SUID" : 2495,
        "name" : "O61661 (pp) Q9VTU3",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VTU3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2494",
        "source" : "1581",
        "target" : "1678",
        "selected" : false,
        "EdgeBetweenness" : 1342.98437622,
        "SUID" : 2494,
        "name" : "O61661 (pp) B6VQA1",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) B6VQA1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2493",
        "source" : "1581",
        "target" : "1711",
        "selected" : false,
        "EdgeBetweenness" : 836.1976696,
        "SUID" : 2493,
        "name" : "O61661 (pp) Q9VFQ3",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9VFQ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2492",
        "source" : "1581",
        "target" : "1708",
        "selected" : false,
        "EdgeBetweenness" : 895.92676794,
        "SUID" : 2492,
        "name" : "O61661 (pp) Q8T4F7",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q8T4F7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2491",
        "source" : "1581",
        "target" : "1707",
        "selected" : false,
        "EdgeBetweenness" : 869.86298743,
        "SUID" : 2491,
        "name" : "O61661 (pp) Q9Y149",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q9Y149",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2490",
        "source" : "1581",
        "target" : "1564",
        "selected" : false,
        "EdgeBetweenness" : 1584.87113187,
        "SUID" : 2490,
        "name" : "O61661 (pp) Q8SYH8",
        "interaction" : "pp",
        "shared_name" : "O61661 (pp) Q8SYH8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2489",
        "source" : "1567",
        "target" : "1977",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2489,
        "name" : "Q9NHA8 (pp) Q9VZ45",
        "interaction" : "pp",
        "shared_name" : "Q9NHA8 (pp) Q9VZ45",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2488",
        "source" : "1563",
        "target" : "1926",
        "selected" : false,
        "EdgeBetweenness" : 921.44579824,
        "SUID" : 2488,
        "name" : "Q9VDH8 (pp) Q9W290",
        "interaction" : "pp",
        "shared_name" : "Q9VDH8 (pp) Q9W290",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2487",
        "source" : "1563",
        "target" : "1669",
        "selected" : false,
        "EdgeBetweenness" : 556.80849057,
        "SUID" : 2487,
        "name" : "Q9VDH8 (pp) A1Z714",
        "interaction" : "pp",
        "shared_name" : "Q9VDH8 (pp) A1Z714",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2486",
        "source" : "1563",
        "target" : "1661",
        "selected" : false,
        "EdgeBetweenness" : 720.05090401,
        "SUID" : 2486,
        "name" : "Q9VDH8 (pp) Q8SXG7",
        "interaction" : "pp",
        "shared_name" : "Q9VDH8 (pp) Q8SXG7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2485",
        "source" : "1558",
        "target" : "1694",
        "selected" : false,
        "EdgeBetweenness" : 1717.55083935,
        "SUID" : 2485,
        "name" : "P05389 (pp) Q9VG82",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) Q9VG82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2484",
        "source" : "1558",
        "target" : "1758",
        "selected" : false,
        "EdgeBetweenness" : 1381.29006498,
        "SUID" : 2484,
        "name" : "P05389 (pp) Q9VVR6",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) Q9VVR6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2483",
        "source" : "1558",
        "target" : "1468",
        "selected" : false,
        "EdgeBetweenness" : 1883.13798929,
        "SUID" : 2483,
        "name" : "P05389 (pp) Q9VU59",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) Q9VU59",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2482",
        "source" : "1558",
        "target" : "1691",
        "selected" : false,
        "EdgeBetweenness" : 1524.94597485,
        "SUID" : 2482,
        "name" : "P05389 (pp) Q8SWW4",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) Q8SWW4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2481",
        "source" : "1558",
        "target" : "1815",
        "selected" : false,
        "EdgeBetweenness" : 2846.06906256,
        "SUID" : 2481,
        "name" : "P05389 (pp) P33244",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) P33244",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2480",
        "source" : "1558",
        "target" : "2013",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2480,
        "name" : "P05389 (pp) Q9VGC7",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) Q9VGC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2479",
        "source" : "1558",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 4173.93135994,
        "SUID" : 2479,
        "name" : "P05389 (pp) Q7KML2",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) Q7KML2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2478",
        "source" : "1558",
        "target" : "1927",
        "selected" : false,
        "EdgeBetweenness" : 3470.91688491,
        "SUID" : 2478,
        "name" : "P05389 (pp) P15330",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) P15330",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2477",
        "source" : "1558",
        "target" : "1798",
        "selected" : false,
        "EdgeBetweenness" : 1987.94129223,
        "SUID" : 2477,
        "name" : "P05389 (pp) A1Z8L7",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) A1Z8L7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2476",
        "source" : "1558",
        "target" : "2142",
        "selected" : false,
        "EdgeBetweenness" : 1343.54761643,
        "SUID" : 2476,
        "name" : "P05389 (pp) A1Z6R4",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) A1Z6R4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2475",
        "source" : "1558",
        "target" : "1599",
        "selected" : false,
        "EdgeBetweenness" : 1630.24663576,
        "SUID" : 2475,
        "name" : "P05389 (pp) Q9VAU6",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) Q9VAU6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2474",
        "source" : "1558",
        "target" : "1526",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2474,
        "name" : "P05389 (pp) P08645",
        "interaction" : "pp",
        "shared_name" : "P05389 (pp) P08645",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2473",
        "source" : "1557",
        "target" : "1751",
        "selected" : false,
        "EdgeBetweenness" : 1393.54347899,
        "SUID" : 2473,
        "name" : "Q9VD29 (pp) Q9V3G9",
        "interaction" : "pp",
        "shared_name" : "Q9VD29 (pp) Q9V3G9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2472",
        "source" : "1557",
        "target" : "1556",
        "selected" : false,
        "EdgeBetweenness" : 810.47968653,
        "SUID" : 2472,
        "name" : "Q9VD29 (pp) A1ZAZ7",
        "interaction" : "pp",
        "shared_name" : "Q9VD29 (pp) A1ZAZ7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2471",
        "source" : "1557",
        "target" : "1950",
        "selected" : false,
        "EdgeBetweenness" : 887.87812846,
        "SUID" : 2471,
        "name" : "Q9VD29 (pp) Q8IPW1",
        "interaction" : "pp",
        "shared_name" : "Q9VD29 (pp) Q8IPW1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2470",
        "source" : "1557",
        "target" : "1583",
        "selected" : false,
        "EdgeBetweenness" : 743.2278806,
        "SUID" : 2470,
        "name" : "Q9VD29 (pp) Q4V480",
        "interaction" : "pp",
        "shared_name" : "Q9VD29 (pp) Q4V480",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2469",
        "source" : "1557",
        "target" : "1830",
        "selected" : false,
        "EdgeBetweenness" : 997.85827239,
        "SUID" : 2469,
        "name" : "Q9VD29 (pp) Q9VCU8",
        "interaction" : "pp",
        "shared_name" : "Q9VD29 (pp) Q9VCU8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2468",
        "source" : "1557",
        "target" : "1995",
        "selected" : false,
        "EdgeBetweenness" : 992.56147924,
        "SUID" : 2468,
        "name" : "Q9VD29 (pp) Q9VVQ1",
        "interaction" : "pp",
        "shared_name" : "Q9VD29 (pp) Q9VVQ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2467",
        "source" : "1553",
        "target" : "1876",
        "selected" : false,
        "EdgeBetweenness" : 865.38772029,
        "SUID" : 2467,
        "name" : "Q7KN62 (pp) A1Z8H7",
        "interaction" : "pp",
        "shared_name" : "Q7KN62 (pp) A1Z8H7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2466",
        "source" : "1553",
        "target" : "1690",
        "selected" : false,
        "EdgeBetweenness" : 1095.27354513,
        "SUID" : 2466,
        "name" : "Q7KN62 (pp) P05812",
        "interaction" : "pp",
        "shared_name" : "Q7KN62 (pp) P05812",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2465",
        "source" : "1553",
        "target" : "1504",
        "selected" : false,
        "EdgeBetweenness" : 697.21134123,
        "SUID" : 2465,
        "name" : "Q7KN62 (pp) Q9VUF3",
        "interaction" : "pp",
        "shared_name" : "Q7KN62 (pp) Q9VUF3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2464",
        "source" : "1551",
        "target" : "1550",
        "selected" : false,
        "EdgeBetweenness" : 652.9334582,
        "SUID" : 2464,
        "name" : "P48148 (pp) Q9VDD8",
        "interaction" : "pp",
        "shared_name" : "P48148 (pp) Q9VDD8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2463",
        "source" : "1551",
        "target" : "1549",
        "selected" : false,
        "EdgeBetweenness" : 963.10476004,
        "SUID" : 2463,
        "name" : "P48148 (pp) Q8SX78",
        "interaction" : "pp",
        "shared_name" : "P48148 (pp) Q8SX78",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2462",
        "source" : "1548",
        "target" : "2120",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2462,
        "name" : "Q9VX62 (pp) Q9VRX7",
        "interaction" : "pp",
        "shared_name" : "Q9VX62 (pp) Q9VRX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2461",
        "source" : "1547",
        "target" : "1546",
        "selected" : false,
        "EdgeBetweenness" : 732.84725614,
        "SUID" : 2461,
        "name" : "Q9VJ19 (pp) Q9V3M2",
        "interaction" : "pp",
        "shared_name" : "Q9VJ19 (pp) Q9V3M2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2460",
        "source" : "1547",
        "target" : "1685",
        "selected" : false,
        "EdgeBetweenness" : 1138.36531243,
        "SUID" : 2460,
        "name" : "Q9VJ19 (pp) Q8IH18",
        "interaction" : "pp",
        "shared_name" : "Q9VJ19 (pp) Q8IH18",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2459",
        "source" : "1547",
        "target" : "1690",
        "selected" : false,
        "EdgeBetweenness" : 750.1426355,
        "SUID" : 2459,
        "name" : "Q9VJ19 (pp) P05812",
        "interaction" : "pp",
        "shared_name" : "Q9VJ19 (pp) P05812",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2458",
        "source" : "1547",
        "target" : "2129",
        "selected" : false,
        "EdgeBetweenness" : 1175.23186004,
        "SUID" : 2458,
        "name" : "Q9VJ19 (pp) P52654",
        "interaction" : "pp",
        "shared_name" : "Q9VJ19 (pp) P52654",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2457",
        "source" : "1539",
        "target" : "1720",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2457,
        "name" : "Q8IPG9 (pp) Q9VMJ2",
        "interaction" : "pp",
        "shared_name" : "Q8IPG9 (pp) Q9VMJ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2456",
        "source" : "1532",
        "target" : "2117",
        "selected" : false,
        "EdgeBetweenness" : 808.54666966,
        "SUID" : 2456,
        "name" : "Q9W1C6 (pp) Q9V3G6",
        "interaction" : "pp",
        "shared_name" : "Q9W1C6 (pp) Q9V3G6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2455",
        "source" : "1532",
        "target" : "2181",
        "selected" : false,
        "EdgeBetweenness" : 2015.60124901,
        "SUID" : 2455,
        "name" : "Q9W1C6 (pp) Q8T6B9",
        "interaction" : "pp",
        "shared_name" : "Q9W1C6 (pp) Q8T6B9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2454",
        "source" : "1532",
        "target" : "1925",
        "selected" : false,
        "EdgeBetweenness" : 829.40891875,
        "SUID" : 2454,
        "name" : "Q9W1C6 (pp) Q9VQK1",
        "interaction" : "pp",
        "shared_name" : "Q9W1C6 (pp) Q9VQK1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2453",
        "source" : "1531",
        "target" : "1751",
        "selected" : false,
        "EdgeBetweenness" : 1406.12334,
        "SUID" : 2453,
        "name" : "Q9W0J2 (pp) Q9V3G9",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) Q9V3G9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2452",
        "source" : "1531",
        "target" : "1945",
        "selected" : false,
        "EdgeBetweenness" : 1578.27747997,
        "SUID" : 2452,
        "name" : "Q9W0J2 (pp) O18413",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) O18413",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2451",
        "source" : "1531",
        "target" : "1575",
        "selected" : false,
        "EdgeBetweenness" : 1013.74324424,
        "SUID" : 2451,
        "name" : "Q9W0J2 (pp) O76908",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) O76908",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2450",
        "source" : "1531",
        "target" : "1623",
        "selected" : false,
        "EdgeBetweenness" : 1831.89085935,
        "SUID" : 2450,
        "name" : "Q9W0J2 (pp) Q9W3N6",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) Q9W3N6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2449",
        "source" : "1531",
        "target" : "1576",
        "selected" : false,
        "EdgeBetweenness" : 852.63295392,
        "SUID" : 2449,
        "name" : "Q9W0J2 (pp) A1Z6Q1",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) A1Z6Q1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2448",
        "source" : "1531",
        "target" : "1749",
        "selected" : false,
        "EdgeBetweenness" : 823.26963392,
        "SUID" : 2448,
        "name" : "Q9W0J2 (pp) P18432",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) P18432",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2447",
        "source" : "1531",
        "target" : "2133",
        "selected" : false,
        "EdgeBetweenness" : 1758.37548843,
        "SUID" : 2447,
        "name" : "Q9W0J2 (pp) P17886",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) P17886",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2446",
        "source" : "1531",
        "target" : "1988",
        "selected" : false,
        "EdgeBetweenness" : 995.9845312,
        "SUID" : 2446,
        "name" : "Q9W0J2 (pp) Q9VK57",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) Q9VK57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2445",
        "source" : "1531",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 2155.90527742,
        "SUID" : 2445,
        "name" : "Q9W0J2 (pp) Q24564",
        "interaction" : "pp",
        "shared_name" : "Q9W0J2 (pp) Q24564",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2444",
        "source" : "1530",
        "target" : "2151",
        "selected" : false,
        "EdgeBetweenness" : 668.14490703,
        "SUID" : 2444,
        "name" : "P55035 (pp) Q02361",
        "interaction" : "pp",
        "shared_name" : "P55035 (pp) Q02361",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2443",
        "source" : "1530",
        "target" : "1540",
        "selected" : false,
        "EdgeBetweenness" : 752.55939466,
        "SUID" : 2443,
        "name" : "P55035 (pp) Q9VGP6",
        "interaction" : "pp",
        "shared_name" : "P55035 (pp) Q9VGP6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2442",
        "source" : "1530",
        "target" : "1895",
        "selected" : false,
        "EdgeBetweenness" : 812.84468704,
        "SUID" : 2442,
        "name" : "P55035 (pp) Q9VWD9",
        "interaction" : "pp",
        "shared_name" : "P55035 (pp) Q9VWD9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2441",
        "source" : "1529",
        "target" : "1688",
        "selected" : false,
        "EdgeBetweenness" : 1127.78553782,
        "SUID" : 2441,
        "name" : "Q9VCX1 (pp) Q7JX82",
        "interaction" : "pp",
        "shared_name" : "Q9VCX1 (pp) Q7JX82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2440",
        "source" : "1529",
        "target" : "1528",
        "selected" : false,
        "EdgeBetweenness" : 700.618117,
        "SUID" : 2440,
        "name" : "Q9VCX1 (pp) Q7K3Z6",
        "interaction" : "pp",
        "shared_name" : "Q9VCX1 (pp) Q7K3Z6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2439",
        "source" : "1529",
        "target" : "2087",
        "selected" : false,
        "EdgeBetweenness" : 511.27058941,
        "SUID" : 2439,
        "name" : "Q9VCX1 (pp) Q8IP72",
        "interaction" : "pp",
        "shared_name" : "Q9VCX1 (pp) Q8IP72",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2438",
        "source" : "1527",
        "target" : "1526",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2438,
        "name" : "Q9VCX2 (pp) P08645",
        "interaction" : "pp",
        "shared_name" : "Q9VCX2 (pp) P08645",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2437",
        "source" : "1525",
        "target" : "1524",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2437,
        "name" : "Q9VWA6 (pp) Q9W2E3",
        "interaction" : "pp",
        "shared_name" : "Q9VWA6 (pp) Q9W2E3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2436",
        "source" : "1523",
        "target" : "1522",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2436,
        "name" : "Q9V3G1 (pp) Q9VRZ3",
        "interaction" : "pp",
        "shared_name" : "Q9V3G1 (pp) Q9VRZ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2435",
        "source" : "1523",
        "target" : "1682",
        "selected" : false,
        "EdgeBetweenness" : 3034.1802992,
        "SUID" : 2435,
        "name" : "Q9V3G1 (pp) P29310",
        "interaction" : "pp",
        "shared_name" : "Q9V3G1 (pp) P29310",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2434",
        "source" : "1523",
        "target" : "2104",
        "selected" : false,
        "EdgeBetweenness" : 1812.11551943,
        "SUID" : 2434,
        "name" : "Q9V3G1 (pp) Q9W3J9",
        "interaction" : "pp",
        "shared_name" : "Q9V3G1 (pp) Q9W3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2433",
        "source" : "1523",
        "target" : "1825",
        "selected" : false,
        "EdgeBetweenness" : 1410.60558242,
        "SUID" : 2433,
        "name" : "Q9V3G1 (pp) Q9VTS9",
        "interaction" : "pp",
        "shared_name" : "Q9V3G1 (pp) Q9VTS9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2432",
        "source" : "1523",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 1757.26414305,
        "SUID" : 2432,
        "name" : "Q9V3G1 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "Q9V3G1 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2431",
        "source" : "1523",
        "target" : "1521",
        "selected" : false,
        "EdgeBetweenness" : 1179.10990854,
        "SUID" : 2431,
        "name" : "Q9V3G1 (pp) Q9VK43",
        "interaction" : "pp",
        "shared_name" : "Q9V3G1 (pp) Q9VK43",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2430",
        "source" : "1520",
        "target" : "1784",
        "selected" : false,
        "EdgeBetweenness" : 563.97911213,
        "SUID" : 2430,
        "name" : "P51140 (pp) P83949",
        "interaction" : "pp",
        "shared_name" : "P51140 (pp) P83949",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2429",
        "source" : "1520",
        "target" : "1954",
        "selected" : false,
        "EdgeBetweenness" : 597.59585938,
        "SUID" : 2429,
        "name" : "P51140 (pp) Q9VML8",
        "interaction" : "pp",
        "shared_name" : "P51140 (pp) Q9VML8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2428",
        "source" : "1520",
        "target" : "1668",
        "selected" : false,
        "EdgeBetweenness" : 803.88639478,
        "SUID" : 2428,
        "name" : "P51140 (pp) O18381",
        "interaction" : "pp",
        "shared_name" : "P51140 (pp) O18381",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2427",
        "source" : "1519",
        "target" : "1983",
        "selected" : false,
        "EdgeBetweenness" : 806.58446806,
        "SUID" : 2427,
        "name" : "Q9I7T7 (pp) Q9VU72",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) Q9VU72",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2426",
        "source" : "1519",
        "target" : "1596",
        "selected" : false,
        "EdgeBetweenness" : 891.0862925,
        "SUID" : 2426,
        "name" : "Q9I7T7 (pp) Q9VYL7",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) Q9VYL7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2425",
        "source" : "1519",
        "target" : "2106",
        "selected" : false,
        "EdgeBetweenness" : 774.15247279,
        "SUID" : 2425,
        "name" : "Q9I7T7 (pp) Q9VFU2",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) Q9VFU2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2424",
        "source" : "1519",
        "target" : "1594",
        "selected" : false,
        "EdgeBetweenness" : 891.0862925,
        "SUID" : 2424,
        "name" : "Q9I7T7 (pp) Q9W5Y4",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) Q9W5Y4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2423",
        "source" : "1519",
        "target" : "1893",
        "selected" : false,
        "EdgeBetweenness" : 1482.64492413,
        "SUID" : 2423,
        "name" : "Q9I7T7 (pp) A1Z743",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) A1Z743",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2422",
        "source" : "1519",
        "target" : "1537",
        "selected" : false,
        "EdgeBetweenness" : 1009.15738981,
        "SUID" : 2422,
        "name" : "Q9I7T7 (pp) P20439",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) P20439",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2421",
        "source" : "1519",
        "target" : "1518",
        "selected" : false,
        "EdgeBetweenness" : 592.4994615,
        "SUID" : 2421,
        "name" : "Q9I7T7 (pp) P10987",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) P10987",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2420",
        "source" : "1519",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 1378.85257788,
        "SUID" : 2420,
        "name" : "Q9I7T7 (pp) Q9VV44",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) Q9VV44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2419",
        "source" : "1519",
        "target" : "1856",
        "selected" : false,
        "EdgeBetweenness" : 1551.18984458,
        "SUID" : 2419,
        "name" : "Q9I7T7 (pp) P36872",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) P36872",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2418",
        "source" : "1519",
        "target" : "2158",
        "selected" : false,
        "EdgeBetweenness" : 1373.23389203,
        "SUID" : 2418,
        "name" : "Q9I7T7 (pp) O97059",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) O97059",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2417",
        "source" : "1519",
        "target" : "2043",
        "selected" : false,
        "EdgeBetweenness" : 1183.28055791,
        "SUID" : 2417,
        "name" : "Q9I7T7 (pp) O16011",
        "interaction" : "pp",
        "shared_name" : "Q9I7T7 (pp) O16011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2416",
        "source" : "1517",
        "target" : "1896",
        "selected" : false,
        "EdgeBetweenness" : 966.79577665,
        "SUID" : 2416,
        "name" : "Q9VVU2 (pp) Q9VI55",
        "interaction" : "pp",
        "shared_name" : "Q9VVU2 (pp) Q9VI55",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2415",
        "source" : "1517",
        "target" : "1694",
        "selected" : false,
        "EdgeBetweenness" : 703.26240433,
        "SUID" : 2415,
        "name" : "Q9VVU2 (pp) Q9VG82",
        "interaction" : "pp",
        "shared_name" : "Q9VVU2 (pp) Q9VG82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2414",
        "source" : "1517",
        "target" : "2104",
        "selected" : false,
        "EdgeBetweenness" : 722.70683416,
        "SUID" : 2414,
        "name" : "Q9VVU2 (pp) Q9W3J9",
        "interaction" : "pp",
        "shared_name" : "Q9VVU2 (pp) Q9W3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2413",
        "source" : "1517",
        "target" : "2022",
        "selected" : false,
        "EdgeBetweenness" : 630.48836473,
        "SUID" : 2413,
        "name" : "Q9VVU2 (pp) P20354",
        "interaction" : "pp",
        "shared_name" : "Q9VVU2 (pp) P20354",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2412",
        "source" : "1517",
        "target" : "1568",
        "selected" : false,
        "EdgeBetweenness" : 500.14834932,
        "SUID" : 2412,
        "name" : "Q9VVU2 (pp) Q868Z9",
        "interaction" : "pp",
        "shared_name" : "Q9VVU2 (pp) Q868Z9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2411",
        "source" : "1516",
        "target" : "1974",
        "selected" : false,
        "EdgeBetweenness" : 2005.10345881,
        "SUID" : 2411,
        "name" : "Q7KMJ6 (pp) A1ZAC8",
        "interaction" : "pp",
        "shared_name" : "Q7KMJ6 (pp) A1ZAC8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2410",
        "source" : "1516",
        "target" : "1584",
        "selected" : false,
        "EdgeBetweenness" : 1208.62715992,
        "SUID" : 2410,
        "name" : "Q7KMJ6 (pp) Q960H6",
        "interaction" : "pp",
        "shared_name" : "Q7KMJ6 (pp) Q960H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2409",
        "source" : "1516",
        "target" : "1932",
        "selected" : false,
        "EdgeBetweenness" : 1305.77246048,
        "SUID" : 2409,
        "name" : "Q7KMJ6 (pp) Q9VUL2",
        "interaction" : "pp",
        "shared_name" : "Q7KMJ6 (pp) Q9VUL2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2408",
        "source" : "1516",
        "target" : "2024",
        "selected" : false,
        "EdgeBetweenness" : 688.47819114,
        "SUID" : 2408,
        "name" : "Q7KMJ6 (pp) A1Z9C2",
        "interaction" : "pp",
        "shared_name" : "Q7KMJ6 (pp) A1Z9C2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2407",
        "source" : "1516",
        "target" : "1515",
        "selected" : false,
        "EdgeBetweenness" : 745.98529838,
        "SUID" : 2407,
        "name" : "Q7KMJ6 (pp) Q9W3Z4",
        "interaction" : "pp",
        "shared_name" : "Q7KMJ6 (pp) Q9W3Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2406",
        "source" : "1516",
        "target" : "1585",
        "selected" : false,
        "EdgeBetweenness" : 615.57346899,
        "SUID" : 2406,
        "name" : "Q7KMJ6 (pp) Q9VJN5",
        "interaction" : "pp",
        "shared_name" : "Q7KMJ6 (pp) Q9VJN5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2405",
        "source" : "1516",
        "target" : "1514",
        "selected" : false,
        "EdgeBetweenness" : 769.63643404,
        "SUID" : 2405,
        "name" : "Q7KMJ6 (pp) P40427",
        "interaction" : "pp",
        "shared_name" : "Q7KMJ6 (pp) P40427",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2404",
        "source" : "1513",
        "target" : "1577",
        "selected" : false,
        "EdgeBetweenness" : 1867.55741109,
        "SUID" : 2404,
        "name" : "P04357 (pp) Q9W5A9",
        "interaction" : "pp",
        "shared_name" : "P04357 (pp) Q9W5A9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2403",
        "source" : "1513",
        "target" : "2173",
        "selected" : false,
        "EdgeBetweenness" : 446.69216936,
        "SUID" : 2403,
        "name" : "P04357 (pp) Q9VXX1",
        "interaction" : "pp",
        "shared_name" : "P04357 (pp) Q9VXX1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2402",
        "source" : "1513",
        "target" : "1733",
        "selected" : false,
        "EdgeBetweenness" : 717.3908229,
        "SUID" : 2402,
        "name" : "P04357 (pp) Q9VCT5",
        "interaction" : "pp",
        "shared_name" : "P04357 (pp) Q9VCT5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2401",
        "source" : "1513",
        "target" : "1867",
        "selected" : false,
        "EdgeBetweenness" : 660.09673335,
        "SUID" : 2401,
        "name" : "P04357 (pp) Q0E961",
        "interaction" : "pp",
        "shared_name" : "P04357 (pp) Q0E961",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2400",
        "source" : "1513",
        "target" : "2160",
        "selected" : false,
        "EdgeBetweenness" : 446.69216936,
        "SUID" : 2400,
        "name" : "P04357 (pp) Q6NR36",
        "interaction" : "pp",
        "shared_name" : "P04357 (pp) Q6NR36",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2399",
        "source" : "1512",
        "target" : "1967",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2399,
        "name" : "Q9V3G7 (pp) Q9VW57",
        "interaction" : "pp",
        "shared_name" : "Q9V3G7 (pp) Q9VW57",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2398",
        "source" : "1511",
        "target" : "1914",
        "selected" : false,
        "EdgeBetweenness" : 1221.32142024,
        "SUID" : 2398,
        "name" : "P50882 (pp) P21461",
        "interaction" : "pp",
        "shared_name" : "P50882 (pp) P21461",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2397",
        "source" : "1511",
        "target" : "1991",
        "selected" : false,
        "EdgeBetweenness" : 1238.69826047,
        "SUID" : 2397,
        "name" : "P50882 (pp) Q9W5C2",
        "interaction" : "pp",
        "shared_name" : "P50882 (pp) Q9W5C2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2396",
        "source" : "1511",
        "target" : "1752",
        "selected" : false,
        "EdgeBetweenness" : 1197.9680977,
        "SUID" : 2396,
        "name" : "P50882 (pp) Q9VHT8",
        "interaction" : "pp",
        "shared_name" : "P50882 (pp) Q9VHT8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2395",
        "source" : "1511",
        "target" : "1668",
        "selected" : false,
        "EdgeBetweenness" : 841.40485623,
        "SUID" : 2395,
        "name" : "P50882 (pp) O18381",
        "interaction" : "pp",
        "shared_name" : "P50882 (pp) O18381",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2394",
        "source" : "1511",
        "target" : "1672",
        "selected" : false,
        "EdgeBetweenness" : 1310.25843449,
        "SUID" : 2394,
        "name" : "P50882 (pp) Q9V4B8",
        "interaction" : "pp",
        "shared_name" : "P50882 (pp) Q9V4B8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2393",
        "source" : "1511",
        "target" : "1867",
        "selected" : false,
        "EdgeBetweenness" : 719.98470762,
        "SUID" : 2393,
        "name" : "P50882 (pp) Q0E961",
        "interaction" : "pp",
        "shared_name" : "P50882 (pp) Q0E961",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2392",
        "source" : "1511",
        "target" : "1510",
        "selected" : false,
        "EdgeBetweenness" : 1077.66297244,
        "SUID" : 2392,
        "name" : "P50882 (pp) Q9U9Q2",
        "interaction" : "pp",
        "shared_name" : "P50882 (pp) Q9U9Q2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2391",
        "source" : "1511",
        "target" : "1910",
        "selected" : false,
        "EdgeBetweenness" : 1561.45682744,
        "SUID" : 2391,
        "name" : "P50882 (pp) Q9VME1",
        "interaction" : "pp",
        "shared_name" : "P50882 (pp) Q9VME1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2390",
        "source" : "1509",
        "target" : "1922",
        "selected" : false,
        "EdgeBetweenness" : 698.62430791,
        "SUID" : 2390,
        "name" : "P48462 (pp) Q8IQB4",
        "interaction" : "pp",
        "shared_name" : "P48462 (pp) Q8IQB4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2389",
        "source" : "1509",
        "target" : "1508",
        "selected" : false,
        "EdgeBetweenness" : 603.89145651,
        "SUID" : 2389,
        "name" : "P48462 (pp) Q9V3C7",
        "interaction" : "pp",
        "shared_name" : "P48462 (pp) Q9V3C7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2388",
        "source" : "1509",
        "target" : "1958",
        "selected" : false,
        "EdgeBetweenness" : 1298.2035121,
        "SUID" : 2388,
        "name" : "P48462 (pp) P12982",
        "interaction" : "pp",
        "shared_name" : "P48462 (pp) P12982",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2387",
        "source" : "1507",
        "target" : "2079",
        "selected" : false,
        "EdgeBetweenness" : 732.21833962,
        "SUID" : 2387,
        "name" : "P14130 (pp) Q9VHP1",
        "interaction" : "pp",
        "shared_name" : "P14130 (pp) Q9VHP1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2386",
        "source" : "1507",
        "target" : "1546",
        "selected" : false,
        "EdgeBetweenness" : 849.2715234,
        "SUID" : 2386,
        "name" : "P14130 (pp) Q9V3M2",
        "interaction" : "pp",
        "shared_name" : "P14130 (pp) Q9V3M2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2385",
        "source" : "1507",
        "target" : "1971",
        "selected" : false,
        "EdgeBetweenness" : 1802.64713333,
        "SUID" : 2385,
        "name" : "P14130 (pp) Q9VBP2",
        "interaction" : "pp",
        "shared_name" : "P14130 (pp) Q9VBP2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2384",
        "source" : "1507",
        "target" : "1765",
        "selected" : false,
        "EdgeBetweenness" : 728.13155593,
        "SUID" : 2384,
        "name" : "P14130 (pp) Q9VEA2",
        "interaction" : "pp",
        "shared_name" : "P14130 (pp) Q9VEA2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2383",
        "source" : "1507",
        "target" : "1612",
        "selected" : false,
        "EdgeBetweenness" : 856.63522455,
        "SUID" : 2383,
        "name" : "P14130 (pp) Q9VMI8",
        "interaction" : "pp",
        "shared_name" : "P14130 (pp) Q9VMI8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2382",
        "source" : "1507",
        "target" : "1533",
        "selected" : false,
        "EdgeBetweenness" : 486.73949164,
        "SUID" : 2382,
        "name" : "P14130 (pp) Q7KU88",
        "interaction" : "pp",
        "shared_name" : "P14130 (pp) Q7KU88",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2381",
        "source" : "1506",
        "target" : "1545",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2381,
        "name" : "O96689 (pp) P54611",
        "interaction" : "pp",
        "shared_name" : "O96689 (pp) P54611",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2380",
        "source" : "1503",
        "target" : "1758",
        "selected" : false,
        "EdgeBetweenness" : 767.33177027,
        "SUID" : 2380,
        "name" : "Q94899 (pp) Q9VVR6",
        "interaction" : "pp",
        "shared_name" : "Q94899 (pp) Q9VVR6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2379",
        "source" : "1503",
        "target" : "1989",
        "selected" : false,
        "EdgeBetweenness" : 728.68080553,
        "SUID" : 2379,
        "name" : "Q94899 (pp) Q9W4I4",
        "interaction" : "pp",
        "shared_name" : "Q94899 (pp) Q9W4I4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2378",
        "source" : "1503",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 1143.01742376,
        "SUID" : 2378,
        "name" : "Q94899 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "Q94899 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2377",
        "source" : "1503",
        "target" : "1832",
        "selected" : false,
        "EdgeBetweenness" : 819.28904141,
        "SUID" : 2377,
        "name" : "Q94899 (pp) P34021",
        "interaction" : "pp",
        "shared_name" : "Q94899 (pp) P34021",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2376",
        "source" : "1502",
        "target" : "1522",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2376,
        "name" : "Q9W392 (pp) Q9VRZ3",
        "interaction" : "pp",
        "shared_name" : "Q9W392 (pp) Q9VRZ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2375",
        "source" : "1501",
        "target" : "1570",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2375,
        "name" : "O76454 (pp) Q9VHA7",
        "interaction" : "pp",
        "shared_name" : "O76454 (pp) Q9VHA7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2374",
        "source" : "1500",
        "target" : "1528",
        "selected" : false,
        "EdgeBetweenness" : 2174.06408664,
        "SUID" : 2374,
        "name" : "P54350 (pp) Q7K3Z6",
        "interaction" : "pp",
        "shared_name" : "P54350 (pp) Q7K3Z6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2373",
        "source" : "1500",
        "target" : "1584",
        "selected" : false,
        "EdgeBetweenness" : 2058.49211495,
        "SUID" : 2373,
        "name" : "P54350 (pp) Q960H6",
        "interaction" : "pp",
        "shared_name" : "P54350 (pp) Q960H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2372",
        "source" : "1500",
        "target" : "1644",
        "selected" : false,
        "EdgeBetweenness" : 1460.23919054,
        "SUID" : 2372,
        "name" : "P54350 (pp) P92208",
        "interaction" : "pp",
        "shared_name" : "P54350 (pp) P92208",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2371",
        "source" : "1500",
        "target" : "1970",
        "selected" : false,
        "EdgeBetweenness" : 3429.2792505,
        "SUID" : 2371,
        "name" : "P54350 (pp) O97365",
        "interaction" : "pp",
        "shared_name" : "P54350 (pp) O97365",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2370",
        "source" : "1500",
        "target" : "1510",
        "selected" : false,
        "EdgeBetweenness" : 1645.11670442,
        "SUID" : 2370,
        "name" : "P54350 (pp) Q9U9Q2",
        "interaction" : "pp",
        "shared_name" : "P54350 (pp) Q9U9Q2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2369",
        "source" : "1500",
        "target" : "1657",
        "selected" : false,
        "EdgeBetweenness" : 2503.56405824,
        "SUID" : 2369,
        "name" : "P54350 (pp) Q9VJW5",
        "interaction" : "pp",
        "shared_name" : "P54350 (pp) Q9VJW5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2368",
        "source" : "1500",
        "target" : "1565",
        "selected" : false,
        "EdgeBetweenness" : 1083.99714517,
        "SUID" : 2368,
        "name" : "P54350 (pp) Q7KNM2",
        "interaction" : "pp",
        "shared_name" : "P54350 (pp) Q7KNM2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2367",
        "source" : "1500",
        "target" : "1892",
        "selected" : false,
        "EdgeBetweenness" : 3223.43097724,
        "SUID" : 2367,
        "name" : "P54350 (pp) P23572",
        "interaction" : "pp",
        "shared_name" : "P54350 (pp) P23572",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2366",
        "source" : "1499",
        "target" : "1926",
        "selected" : false,
        "EdgeBetweenness" : 587.16388581,
        "SUID" : 2366,
        "name" : "Q9VT70 (pp) Q9W290",
        "interaction" : "pp",
        "shared_name" : "Q9VT70 (pp) Q9W290",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2365",
        "source" : "1499",
        "target" : "1586",
        "selected" : false,
        "EdgeBetweenness" : 351.12147086,
        "SUID" : 2365,
        "name" : "Q9VT70 (pp) Q9W4M8",
        "interaction" : "pp",
        "shared_name" : "Q9VT70 (pp) Q9W4M8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2364",
        "source" : "1499",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 1248.42620194,
        "SUID" : 2364,
        "name" : "Q9VT70 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "Q9VT70 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2363",
        "source" : "1498",
        "target" : "2010",
        "selected" : false,
        "EdgeBetweenness" : 1939.36441749,
        "SUID" : 2363,
        "name" : "Q9VJQ6 (pp) Q9VIZ1",
        "interaction" : "pp",
        "shared_name" : "Q9VJQ6 (pp) Q9VIZ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2362",
        "source" : "1498",
        "target" : "1593",
        "selected" : false,
        "EdgeBetweenness" : 3852.11581754,
        "SUID" : 2362,
        "name" : "Q9VJQ6 (pp) Q9W3W8",
        "interaction" : "pp",
        "shared_name" : "Q9VJQ6 (pp) Q9W3W8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2361",
        "source" : "1498",
        "target" : "1497",
        "selected" : false,
        "EdgeBetweenness" : 1155.22385698,
        "SUID" : 2361,
        "name" : "Q9VJQ6 (pp) Q9VNZ7",
        "interaction" : "pp",
        "shared_name" : "Q9VJQ6 (pp) Q9VNZ7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2360",
        "source" : "1498",
        "target" : "2132",
        "selected" : false,
        "EdgeBetweenness" : 898.16523825,
        "SUID" : 2360,
        "name" : "Q9VJQ6 (pp) Q9VQV0",
        "interaction" : "pp",
        "shared_name" : "Q9VJQ6 (pp) Q9VQV0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2359",
        "source" : "1498",
        "target" : "1924",
        "selected" : false,
        "EdgeBetweenness" : 1055.08707965,
        "SUID" : 2359,
        "name" : "Q9VJQ6 (pp) P54623",
        "interaction" : "pp",
        "shared_name" : "Q9VJQ6 (pp) P54623",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2358",
        "source" : "1494",
        "target" : "1666",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2358,
        "name" : "Q7JVY2 (pp) O76924",
        "interaction" : "pp",
        "shared_name" : "Q7JVY2 (pp) O76924",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2357",
        "source" : "1493",
        "target" : "1627",
        "selected" : false,
        "EdgeBetweenness" : 726.48708097,
        "SUID" : 2357,
        "name" : "P41126 (pp) Q9VZJ3",
        "interaction" : "pp",
        "shared_name" : "P41126 (pp) Q9VZJ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2356",
        "source" : "1493",
        "target" : "2090",
        "selected" : false,
        "EdgeBetweenness" : 1233.02099304,
        "SUID" : 2356,
        "name" : "P41126 (pp) Q9VWG6",
        "interaction" : "pp",
        "shared_name" : "P41126 (pp) Q9VWG6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2355",
        "source" : "1493",
        "target" : "1946",
        "selected" : false,
        "EdgeBetweenness" : 1097.23056241,
        "SUID" : 2355,
        "name" : "P41126 (pp) Q8IQG0",
        "interaction" : "pp",
        "shared_name" : "P41126 (pp) Q8IQG0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2354",
        "source" : "1493",
        "target" : "1542",
        "selected" : false,
        "EdgeBetweenness" : 894.92773449,
        "SUID" : 2354,
        "name" : "P41126 (pp) Q9VYG2",
        "interaction" : "pp",
        "shared_name" : "P41126 (pp) Q9VYG2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2353",
        "source" : "1493",
        "target" : "1492",
        "selected" : false,
        "EdgeBetweenness" : 780.49357801,
        "SUID" : 2353,
        "name" : "P41126 (pp) Q9VDS5",
        "interaction" : "pp",
        "shared_name" : "P41126 (pp) Q9VDS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2352",
        "source" : "1493",
        "target" : "2120",
        "selected" : false,
        "EdgeBetweenness" : 2051.56937659,
        "SUID" : 2352,
        "name" : "P41126 (pp) Q9VRX7",
        "interaction" : "pp",
        "shared_name" : "P41126 (pp) Q9VRX7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2351",
        "source" : "1493",
        "target" : "1552",
        "selected" : false,
        "EdgeBetweenness" : 843.4434885,
        "SUID" : 2351,
        "name" : "P41126 (pp) Q9VPJ0",
        "interaction" : "pp",
        "shared_name" : "P41126 (pp) Q9VPJ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2350",
        "source" : "1491",
        "target" : "1984",
        "selected" : false,
        "EdgeBetweenness" : 1891.9061606,
        "SUID" : 2350,
        "name" : "P06603 (pp) Q9VI89",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9VI89",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2349",
        "source" : "1491",
        "target" : "1896",
        "selected" : false,
        "EdgeBetweenness" : 1892.57898611,
        "SUID" : 2349,
        "name" : "P06603 (pp) Q9VI55",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9VI55",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2348",
        "source" : "1491",
        "target" : "1789",
        "selected" : false,
        "EdgeBetweenness" : 2370.35354534,
        "SUID" : 2348,
        "name" : "P06603 (pp) Q9VTE0",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9VTE0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2347",
        "source" : "1491",
        "target" : "1737",
        "selected" : false,
        "EdgeBetweenness" : 1423.06336436,
        "SUID" : 2347,
        "name" : "P06603 (pp) Q9Y165",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9Y165",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2346",
        "source" : "1491",
        "target" : "1661",
        "selected" : false,
        "EdgeBetweenness" : 1659.14027863,
        "SUID" : 2346,
        "name" : "P06603 (pp) Q8SXG7",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q8SXG7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2345",
        "source" : "1491",
        "target" : "1780",
        "selected" : false,
        "EdgeBetweenness" : 1573.6236739,
        "SUID" : 2345,
        "name" : "P06603 (pp) Q9VCR6",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9VCR6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2344",
        "source" : "1491",
        "target" : "1584",
        "selected" : false,
        "EdgeBetweenness" : 2205.85960566,
        "SUID" : 2344,
        "name" : "P06603 (pp) Q960H6",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q960H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2343",
        "source" : "1491",
        "target" : "2020",
        "selected" : false,
        "EdgeBetweenness" : 940.88668189,
        "SUID" : 2343,
        "name" : "P06603 (pp) Q9VV49",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9VV49",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2342",
        "source" : "1491",
        "target" : "1536",
        "selected" : false,
        "EdgeBetweenness" : 1272.36022134,
        "SUID" : 2342,
        "name" : "P06603 (pp) Q9V3M9",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9V3M9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2341",
        "source" : "1491",
        "target" : "1923",
        "selected" : false,
        "EdgeBetweenness" : 1059.83667286,
        "SUID" : 2341,
        "name" : "P06603 (pp) Q9XYW6",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9XYW6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2340",
        "source" : "1491",
        "target" : "2093",
        "selected" : false,
        "EdgeBetweenness" : 1847.68812616,
        "SUID" : 2340,
        "name" : "P06603 (pp) Q9VVN4",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q9VVN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2339",
        "source" : "1491",
        "target" : "2082",
        "selected" : false,
        "EdgeBetweenness" : 2442.30042538,
        "SUID" : 2339,
        "name" : "P06603 (pp) P23647",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) P23647",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2338",
        "source" : "1491",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 2347.73895064,
        "SUID" : 2338,
        "name" : "P06603 (pp) Q24564",
        "interaction" : "pp",
        "shared_name" : "P06603 (pp) Q24564",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2337",
        "source" : "1489",
        "target" : "1850",
        "selected" : false,
        "EdgeBetweenness" : 1695.74074241,
        "SUID" : 2337,
        "name" : "P38979 (pp) Q95TJ9",
        "interaction" : "pp",
        "shared_name" : "P38979 (pp) Q95TJ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2336",
        "source" : "1489",
        "target" : "1998",
        "selected" : false,
        "EdgeBetweenness" : 612.04567828,
        "SUID" : 2336,
        "name" : "P38979 (pp) Q7JXC4",
        "interaction" : "pp",
        "shared_name" : "P38979 (pp) Q7JXC4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2335",
        "source" : "1489",
        "target" : "1804",
        "selected" : false,
        "EdgeBetweenness" : 850.48415699,
        "SUID" : 2335,
        "name" : "P38979 (pp) P23757",
        "interaction" : "pp",
        "shared_name" : "P38979 (pp) P23757",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2334",
        "source" : "1489",
        "target" : "1964",
        "selected" : false,
        "EdgeBetweenness" : 521.68512177,
        "SUID" : 2334,
        "name" : "P38979 (pp) Q9VBN1",
        "interaction" : "pp",
        "shared_name" : "P38979 (pp) Q9VBN1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2333",
        "source" : "1486",
        "target" : "1650",
        "selected" : false,
        "EdgeBetweenness" : 1199.24667241,
        "SUID" : 2333,
        "name" : "P09180 (pp) Q9W0V5",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9W0V5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2332",
        "source" : "1486",
        "target" : "2174",
        "selected" : false,
        "EdgeBetweenness" : 1940.21809581,
        "SUID" : 2332,
        "name" : "P09180 (pp) A1Z813",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) A1Z813",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2331",
        "source" : "1486",
        "target" : "2011",
        "selected" : false,
        "EdgeBetweenness" : 3753.09218343,
        "SUID" : 2331,
        "name" : "P09180 (pp) P08099",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) P08099",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2330",
        "source" : "1486",
        "target" : "1674",
        "selected" : false,
        "EdgeBetweenness" : 1362.36194227,
        "SUID" : 2330,
        "name" : "P09180 (pp) Q8IR79",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q8IR79",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2329",
        "source" : "1486",
        "target" : "1977",
        "selected" : false,
        "EdgeBetweenness" : 4112.7479149,
        "SUID" : 2329,
        "name" : "P09180 (pp) Q9VZ45",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9VZ45",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2328",
        "source" : "1486",
        "target" : "1996",
        "selected" : false,
        "EdgeBetweenness" : 1984.78802372,
        "SUID" : 2328,
        "name" : "P09180 (pp) A1Z9U0",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) A1Z9U0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2327",
        "source" : "1486",
        "target" : "1825",
        "selected" : false,
        "EdgeBetweenness" : 1964.24154632,
        "SUID" : 2327,
        "name" : "P09180 (pp) Q9VTS9",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9VTS9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2326",
        "source" : "1486",
        "target" : "1882",
        "selected" : false,
        "EdgeBetweenness" : 1744.77432711,
        "SUID" : 2326,
        "name" : "P09180 (pp) Q9VSB2",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9VSB2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2325",
        "source" : "1486",
        "target" : "1475",
        "selected" : false,
        "EdgeBetweenness" : 1926.88288552,
        "SUID" : 2325,
        "name" : "P09180 (pp) Q9W236",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9W236",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2324",
        "source" : "1486",
        "target" : "1950",
        "selected" : false,
        "EdgeBetweenness" : 1770.02334402,
        "SUID" : 2324,
        "name" : "P09180 (pp) Q8IPW1",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q8IPW1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2323",
        "source" : "1486",
        "target" : "2088",
        "selected" : false,
        "EdgeBetweenness" : 4236.4647568,
        "SUID" : 2323,
        "name" : "P09180 (pp) Q9W3S4",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9W3S4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2322",
        "source" : "1486",
        "target" : "1492",
        "selected" : false,
        "EdgeBetweenness" : 1630.13621908,
        "SUID" : 2322,
        "name" : "P09180 (pp) Q9VDS5",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9VDS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2321",
        "source" : "1486",
        "target" : "1535",
        "selected" : false,
        "EdgeBetweenness" : 1086.13863989,
        "SUID" : 2321,
        "name" : "P09180 (pp) Q9VPY0",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9VPY0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2320",
        "source" : "1486",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 3853.50359253,
        "SUID" : 2320,
        "name" : "P09180 (pp) Q7KML2",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q7KML2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2319",
        "source" : "1486",
        "target" : "2093",
        "selected" : false,
        "EdgeBetweenness" : 2887.0696735,
        "SUID" : 2319,
        "name" : "P09180 (pp) Q9VVN4",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9VVN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2318",
        "source" : "1486",
        "target" : "1725",
        "selected" : false,
        "EdgeBetweenness" : 1517.51579949,
        "SUID" : 2318,
        "name" : "P09180 (pp) Q9VHM3",
        "interaction" : "pp",
        "shared_name" : "P09180 (pp) Q9VHM3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2317",
        "source" : "1485",
        "target" : "1808",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2317,
        "name" : "P91927 (pp) Q9VDE3",
        "interaction" : "pp",
        "shared_name" : "P91927 (pp) Q9VDE3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2316",
        "source" : "1484",
        "target" : "1528",
        "selected" : false,
        "EdgeBetweenness" : 651.53197917,
        "SUID" : 2316,
        "name" : "Q03019 (pp) Q7K3Z6",
        "interaction" : "pp",
        "shared_name" : "Q03019 (pp) Q7K3Z6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2315",
        "source" : "1484",
        "target" : "1889",
        "selected" : false,
        "EdgeBetweenness" : 366.57025045,
        "SUID" : 2315,
        "name" : "Q03019 (pp) Q9VIH1",
        "interaction" : "pp",
        "shared_name" : "Q03019 (pp) Q9VIH1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2314",
        "source" : "1483",
        "target" : "2112",
        "selected" : false,
        "EdgeBetweenness" : 1589.9097147,
        "SUID" : 2314,
        "name" : "P55935 (pp) Q9W4F9",
        "interaction" : "pp",
        "shared_name" : "P55935 (pp) Q9W4F9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2313",
        "source" : "1483",
        "target" : "1528",
        "selected" : false,
        "EdgeBetweenness" : 1343.80230471,
        "SUID" : 2313,
        "name" : "P55935 (pp) Q7K3Z6",
        "interaction" : "pp",
        "shared_name" : "P55935 (pp) Q7K3Z6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2312",
        "source" : "1483",
        "target" : "1482",
        "selected" : false,
        "EdgeBetweenness" : 741.42342427,
        "SUID" : 2312,
        "name" : "P55935 (pp) Q9VCM6",
        "interaction" : "pp",
        "shared_name" : "P55935 (pp) Q9VCM6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2311",
        "source" : "1483",
        "target" : "1481",
        "selected" : false,
        "EdgeBetweenness" : 772.30348501,
        "SUID" : 2311,
        "name" : "P55935 (pp) Q9NDR1",
        "interaction" : "pp",
        "shared_name" : "P55935 (pp) Q9NDR1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2310",
        "source" : "1483",
        "target" : "1952",
        "selected" : false,
        "EdgeBetweenness" : 1093.99885336,
        "SUID" : 2310,
        "name" : "P55935 (pp) Q9XTN4",
        "interaction" : "pp",
        "shared_name" : "P55935 (pp) Q9XTN4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2309",
        "source" : "1483",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 2074.74120836,
        "SUID" : 2309,
        "name" : "P55935 (pp) Q24564",
        "interaction" : "pp",
        "shared_name" : "P55935 (pp) Q24564",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2308",
        "source" : "1480",
        "target" : "1687",
        "selected" : false,
        "EdgeBetweenness" : 507.32203162,
        "SUID" : 2308,
        "name" : "Q9VJA1 (pp) Q9W4K1",
        "interaction" : "pp",
        "shared_name" : "Q9VJA1 (pp) Q9W4K1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2307",
        "source" : "1480",
        "target" : "2139",
        "selected" : false,
        "EdgeBetweenness" : 721.29937062,
        "SUID" : 2307,
        "name" : "Q9VJA1 (pp) Q9VVV6",
        "interaction" : "pp",
        "shared_name" : "Q9VJA1 (pp) Q9VVV6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2306",
        "source" : "1480",
        "target" : "1968",
        "selected" : false,
        "EdgeBetweenness" : 668.83973358,
        "SUID" : 2306,
        "name" : "Q9VJA1 (pp) P00528",
        "interaction" : "pp",
        "shared_name" : "Q9VJA1 (pp) P00528",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2305",
        "source" : "1480",
        "target" : "1495",
        "selected" : false,
        "EdgeBetweenness" : 483.91427505,
        "SUID" : 2305,
        "name" : "Q9VJA1 (pp) Q9VH89",
        "interaction" : "pp",
        "shared_name" : "Q9VJA1 (pp) Q9VH89",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2304",
        "source" : "1479",
        "target" : "1528",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2304,
        "name" : "Q9V3L4 (pp) Q7K3Z6",
        "interaction" : "pp",
        "shared_name" : "Q9V3L4 (pp) Q7K3Z6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2303",
        "source" : "1478",
        "target" : "1749",
        "selected" : false,
        "EdgeBetweenness" : 668.52066397,
        "SUID" : 2303,
        "name" : "Q9NCC3 (pp) P18432",
        "interaction" : "pp",
        "shared_name" : "Q9NCC3 (pp) P18432",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2302",
        "source" : "1478",
        "target" : "1915",
        "selected" : false,
        "EdgeBetweenness" : 1004.42507968,
        "SUID" : 2302,
        "name" : "Q9NCC3 (pp) Q6NQZ7",
        "interaction" : "pp",
        "shared_name" : "Q9NCC3 (pp) Q6NQZ7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2301",
        "source" : "1478",
        "target" : "1932",
        "selected" : false,
        "EdgeBetweenness" : 919.81447348,
        "SUID" : 2301,
        "name" : "Q9NCC3 (pp) Q9VUL2",
        "interaction" : "pp",
        "shared_name" : "Q9NCC3 (pp) Q9VUL2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2300",
        "source" : "1478",
        "target" : "1858",
        "selected" : false,
        "EdgeBetweenness" : 1246.13709916,
        "SUID" : 2300,
        "name" : "Q9NCC3 (pp) Q05856",
        "interaction" : "pp",
        "shared_name" : "Q9NCC3 (pp) Q05856",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2299",
        "source" : "1478",
        "target" : "1564",
        "selected" : false,
        "EdgeBetweenness" : 565.07219012,
        "SUID" : 2299,
        "name" : "Q9NCC3 (pp) Q8SYH8",
        "interaction" : "pp",
        "shared_name" : "Q9NCC3 (pp) Q8SYH8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2298",
        "source" : "1477",
        "target" : "2089",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2298,
        "name" : "Q9VEA1 (pp) Q8IRH5",
        "interaction" : "pp",
        "shared_name" : "Q9VEA1 (pp) Q8IRH5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2297",
        "source" : "1476",
        "target" : "1562",
        "selected" : false,
        "EdgeBetweenness" : 556.55850378,
        "SUID" : 2297,
        "name" : "Q24151 (pp) P42282",
        "interaction" : "pp",
        "shared_name" : "Q24151 (pp) P42282",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2296",
        "source" : "1476",
        "target" : "2131",
        "selected" : false,
        "EdgeBetweenness" : 1631.34586885,
        "SUID" : 2296,
        "name" : "Q24151 (pp) Q9VJR9",
        "interaction" : "pp",
        "shared_name" : "Q24151 (pp) Q9VJR9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2295",
        "source" : "1473",
        "target" : "1926",
        "selected" : false,
        "EdgeBetweenness" : 1120.83868922,
        "SUID" : 2295,
        "name" : "Q9VID4 (pp) Q9W290",
        "interaction" : "pp",
        "shared_name" : "Q9VID4 (pp) Q9W290",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2294",
        "source" : "1473",
        "target" : "1497",
        "selected" : false,
        "EdgeBetweenness" : 670.9678638,
        "SUID" : 2294,
        "name" : "Q9VID4 (pp) Q9VNZ7",
        "interaction" : "pp",
        "shared_name" : "Q9VID4 (pp) Q9VNZ7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2293",
        "source" : "1473",
        "target" : "1930",
        "selected" : false,
        "EdgeBetweenness" : 450.20316884,
        "SUID" : 2293,
        "name" : "Q9VID4 (pp) Q9VNK8",
        "interaction" : "pp",
        "shared_name" : "Q9VID4 (pp) Q9VNK8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2292",
        "source" : "1473",
        "target" : "1925",
        "selected" : false,
        "EdgeBetweenness" : 825.7658121,
        "SUID" : 2292,
        "name" : "Q9VID4 (pp) Q9VQK1",
        "interaction" : "pp",
        "shared_name" : "Q9VID4 (pp) Q9VQK1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2291",
        "source" : "1473",
        "target" : "1475",
        "selected" : false,
        "EdgeBetweenness" : 925.39543226,
        "SUID" : 2291,
        "name" : "Q9VID4 (pp) Q9W236",
        "interaction" : "pp",
        "shared_name" : "Q9VID4 (pp) Q9W236",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2290",
        "source" : "1473",
        "target" : "1938",
        "selected" : false,
        "EdgeBetweenness" : 1129.94616922,
        "SUID" : 2290,
        "name" : "Q9VID4 (pp) Q9VD71",
        "interaction" : "pp",
        "shared_name" : "Q9VID4 (pp) Q9VD71",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2289",
        "source" : "1473",
        "target" : "1510",
        "selected" : false,
        "EdgeBetweenness" : 1023.18667229,
        "SUID" : 2289,
        "name" : "Q9VID4 (pp) Q9U9Q2",
        "interaction" : "pp",
        "shared_name" : "Q9VID4 (pp) Q9U9Q2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2288",
        "source" : "1472",
        "target" : "1471",
        "selected" : false,
        "EdgeBetweenness" : 1466.0,
        "SUID" : 2288,
        "name" : "Q9VH07 (pp) Q9V3K3",
        "interaction" : "pp",
        "shared_name" : "Q9VH07 (pp) Q9V3K3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2287",
        "source" : "1472",
        "target" : "1474",
        "selected" : false,
        "EdgeBetweenness" : 2306.24172295,
        "SUID" : 2287,
        "name" : "Q9VH07 (pp) P39572",
        "interaction" : "pp",
        "shared_name" : "Q9VH07 (pp) P39572",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2286",
        "source" : "1472",
        "target" : "1920",
        "selected" : false,
        "EdgeBetweenness" : 2206.77685076,
        "SUID" : 2286,
        "name" : "Q9VH07 (pp) Q9VFP5",
        "interaction" : "pp",
        "shared_name" : "Q9VH07 (pp) Q9VFP5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2285",
        "source" : "1472",
        "target" : "1470",
        "selected" : false,
        "EdgeBetweenness" : 1466.0,
        "SUID" : 2285,
        "name" : "Q9VH07 (pp) Q8ST83",
        "interaction" : "pp",
        "shared_name" : "Q9VH07 (pp) Q8ST83",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2284",
        "source" : "1471",
        "target" : "1470",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2284,
        "name" : "Q9V3K3 (pp) Q8ST83",
        "interaction" : "pp",
        "shared_name" : "Q9V3K3 (pp) Q8ST83",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2283",
        "source" : "1469",
        "target" : "1640",
        "selected" : false,
        "EdgeBetweenness" : 454.7696242,
        "SUID" : 2283,
        "name" : "P08761 (pp) Q9VI24",
        "interaction" : "pp",
        "shared_name" : "P08761 (pp) Q9VI24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2282",
        "source" : "1469",
        "target" : "1542",
        "selected" : false,
        "EdgeBetweenness" : 802.44430877,
        "SUID" : 2282,
        "name" : "P08761 (pp) Q9VYG2",
        "interaction" : "pp",
        "shared_name" : "P08761 (pp) Q9VYG2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2281",
        "source" : "1469",
        "target" : "1666",
        "selected" : false,
        "EdgeBetweenness" : 1044.23412196,
        "SUID" : 2281,
        "name" : "P08761 (pp) O76924",
        "interaction" : "pp",
        "shared_name" : "P08761 (pp) O76924",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2280",
        "source" : "1467",
        "target" : "1685",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2280,
        "name" : "Q8I937 (pp) Q8IH18",
        "interaction" : "pp",
        "shared_name" : "Q8I937 (pp) Q8IH18",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2279",
        "source" : "1466",
        "target" : "1791",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2279,
        "name" : "P04052 (pp) Q9VEF5",
        "interaction" : "pp",
        "shared_name" : "P04052 (pp) Q9VEF5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2278",
        "source" : "1465",
        "target" : "2030",
        "selected" : false,
        "EdgeBetweenness" : 990.95341282,
        "SUID" : 2278,
        "name" : "Q8I0G5 (pp) P13008",
        "interaction" : "pp",
        "shared_name" : "Q8I0G5 (pp) P13008",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2277",
        "source" : "1465",
        "target" : "1580",
        "selected" : false,
        "EdgeBetweenness" : 616.13252797,
        "SUID" : 2277,
        "name" : "Q8I0G5 (pp) Q9VGI8",
        "interaction" : "pp",
        "shared_name" : "Q8I0G5 (pp) Q9VGI8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2276",
        "source" : "1465",
        "target" : "1659",
        "selected" : false,
        "EdgeBetweenness" : 783.98290853,
        "SUID" : 2276,
        "name" : "Q8I0G5 (pp) Q9XTM1",
        "interaction" : "pp",
        "shared_name" : "Q8I0G5 (pp) Q9XTM1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2275",
        "source" : "1464",
        "target" : "1877",
        "selected" : false,
        "EdgeBetweenness" : 1007.56171418,
        "SUID" : 2275,
        "name" : "Q9VNB9 (pp) O96607",
        "interaction" : "pp",
        "shared_name" : "Q9VNB9 (pp) O96607",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2274",
        "source" : "1464",
        "target" : "1482",
        "selected" : false,
        "EdgeBetweenness" : 1041.27205935,
        "SUID" : 2274,
        "name" : "Q9VNB9 (pp) Q9VCM6",
        "interaction" : "pp",
        "shared_name" : "Q9VNB9 (pp) Q9VCM6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2273",
        "source" : "1464",
        "target" : "1584",
        "selected" : false,
        "EdgeBetweenness" : 1439.71182311,
        "SUID" : 2273,
        "name" : "Q9VNB9 (pp) Q960H6",
        "interaction" : "pp",
        "shared_name" : "Q9VNB9 (pp) Q960H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2272",
        "source" : "1464",
        "target" : "1534",
        "selected" : false,
        "EdgeBetweenness" : 549.82236537,
        "SUID" : 2272,
        "name" : "Q9VNB9 (pp) Q9VSP8",
        "interaction" : "pp",
        "shared_name" : "Q9VNB9 (pp) Q9VSP8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2271",
        "source" : "1464",
        "target" : "1995",
        "selected" : false,
        "EdgeBetweenness" : 1221.48916334,
        "SUID" : 2271,
        "name" : "Q9VNB9 (pp) Q9VVQ1",
        "interaction" : "pp",
        "shared_name" : "Q9VNB9 (pp) Q9VVQ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2270",
        "source" : "1464",
        "target" : "1966",
        "selected" : false,
        "EdgeBetweenness" : 1892.30374434,
        "SUID" : 2270,
        "name" : "Q9VNB9 (pp) Q9VJU5",
        "interaction" : "pp",
        "shared_name" : "Q9VNB9 (pp) Q9VJU5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2269",
        "source" : "1464",
        "target" : "1804",
        "selected" : false,
        "EdgeBetweenness" : 1177.87177594,
        "SUID" : 2269,
        "name" : "Q9VNB9 (pp) P23757",
        "interaction" : "pp",
        "shared_name" : "Q9VNB9 (pp) P23757",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2268",
        "source" : "1463",
        "target" : "1555",
        "selected" : false,
        "EdgeBetweenness" : 432.92246922,
        "SUID" : 2268,
        "name" : "Q9V3Y8 (pp) Q9V9Y9",
        "interaction" : "pp",
        "shared_name" : "Q9V3Y8 (pp) Q9V9Y9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2267",
        "source" : "1463",
        "target" : "1544",
        "selected" : false,
        "EdgeBetweenness" : 521.94956268,
        "SUID" : 2267,
        "name" : "Q9V3Y8 (pp) Q9VG03",
        "interaction" : "pp",
        "shared_name" : "Q9V3Y8 (pp) Q9VG03",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2266",
        "source" : "1463",
        "target" : "1778",
        "selected" : false,
        "EdgeBetweenness" : 1300.82241591,
        "SUID" : 2266,
        "name" : "Q9V3Y8 (pp) Q9VF74",
        "interaction" : "pp",
        "shared_name" : "Q9V3Y8 (pp) Q9VF74",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2265",
        "source" : "1462",
        "target" : "1602",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2265,
        "name" : "O62621 (pp) Q9VK23",
        "interaction" : "pp",
        "shared_name" : "O62621 (pp) Q9VK23",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2264",
        "source" : "1461",
        "target" : "1572",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2264,
        "name" : "Q9VLN1 (pp) P22293",
        "interaction" : "pp",
        "shared_name" : "Q9VLN1 (pp) P22293",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2263",
        "source" : "1460",
        "target" : "1488",
        "selected" : false,
        "EdgeBetweenness" : 650.05031342,
        "SUID" : 2263,
        "name" : "P04197 (pp) Q9W4R3",
        "interaction" : "pp",
        "shared_name" : "P04197 (pp) Q9W4R3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2262",
        "source" : "1460",
        "target" : "1960",
        "selected" : false,
        "EdgeBetweenness" : 824.58224749,
        "SUID" : 2262,
        "name" : "P04197 (pp) P07666",
        "interaction" : "pp",
        "shared_name" : "P04197 (pp) P07666",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2261",
        "source" : "1460",
        "target" : "1950",
        "selected" : false,
        "EdgeBetweenness" : 800.10590228,
        "SUID" : 2261,
        "name" : "P04197 (pp) Q8IPW1",
        "interaction" : "pp",
        "shared_name" : "P04197 (pp) Q8IPW1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2260",
        "source" : "1460",
        "target" : "1924",
        "selected" : false,
        "EdgeBetweenness" : 1002.0814053,
        "SUID" : 2260,
        "name" : "P04197 (pp) P54623",
        "interaction" : "pp",
        "shared_name" : "P04197 (pp) P54623",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2259",
        "source" : "1460",
        "target" : "1778",
        "selected" : false,
        "EdgeBetweenness" : 1133.14336793,
        "SUID" : 2259,
        "name" : "P04197 (pp) Q9VF74",
        "interaction" : "pp",
        "shared_name" : "P04197 (pp) Q9VF74",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2258",
        "source" : "1460",
        "target" : "1683",
        "selected" : false,
        "EdgeBetweenness" : 970.68494838,
        "SUID" : 2258,
        "name" : "P04197 (pp) Q9W0Y8",
        "interaction" : "pp",
        "shared_name" : "P04197 (pp) Q9W0Y8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2257",
        "source" : "1459",
        "target" : "2030",
        "selected" : false,
        "EdgeBetweenness" : 1275.07866012,
        "SUID" : 2257,
        "name" : "Q9W115 (pp) P13008",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) P13008",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2256",
        "source" : "1459",
        "target" : "1505",
        "selected" : false,
        "EdgeBetweenness" : 842.93068372,
        "SUID" : 2256,
        "name" : "Q9W115 (pp) Q9VTZ0",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) Q9VTZ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2255",
        "source" : "1459",
        "target" : "1926",
        "selected" : false,
        "EdgeBetweenness" : 1455.22575551,
        "SUID" : 2255,
        "name" : "Q9W115 (pp) Q9W290",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) Q9W290",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2254",
        "source" : "1459",
        "target" : "1538",
        "selected" : false,
        "EdgeBetweenness" : 1207.77829973,
        "SUID" : 2254,
        "name" : "Q9W115 (pp) Q867Z4",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) Q867Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2253",
        "source" : "1459",
        "target" : "1925",
        "selected" : false,
        "EdgeBetweenness" : 1019.844788,
        "SUID" : 2253,
        "name" : "Q9W115 (pp) Q9VQK1",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) Q9VQK1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2252",
        "source" : "1459",
        "target" : "1680",
        "selected" : false,
        "EdgeBetweenness" : 887.09406619,
        "SUID" : 2252,
        "name" : "Q9W115 (pp) Q9VNE2",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) Q9VNE2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2251",
        "source" : "1459",
        "target" : "1458",
        "selected" : false,
        "EdgeBetweenness" : 2671.96660926,
        "SUID" : 2251,
        "name" : "Q9W115 (pp) O16130",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) O16130",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2250",
        "source" : "1459",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 2220.87563311,
        "SUID" : 2250,
        "name" : "Q9W115 (pp) Q9VV44",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) Q9VV44",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2249",
        "source" : "1459",
        "target" : "1924",
        "selected" : false,
        "EdgeBetweenness" : 1232.45756399,
        "SUID" : 2249,
        "name" : "Q9W115 (pp) P54623",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) P54623",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2248",
        "source" : "1459",
        "target" : "1817",
        "selected" : false,
        "EdgeBetweenness" : 1372.1117683,
        "SUID" : 2248,
        "name" : "Q9W115 (pp) Q9U8L5",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) Q9U8L5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2247",
        "source" : "1459",
        "target" : "1753",
        "selected" : false,
        "EdgeBetweenness" : 1044.46914666,
        "SUID" : 2247,
        "name" : "Q9W115 (pp) Q9VKQ3",
        "interaction" : "pp",
        "shared_name" : "Q9W115 (pp) Q9VKQ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2246",
        "source" : "1458",
        "target" : "1897",
        "selected" : false,
        "EdgeBetweenness" : 1511.81713459,
        "SUID" : 2246,
        "name" : "O16130 (pp) Q9W3I9",
        "interaction" : "pp",
        "shared_name" : "O16130 (pp) Q9W3I9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2245",
        "source" : "1458",
        "target" : "2040",
        "selected" : false,
        "EdgeBetweenness" : 1076.1432296,
        "SUID" : 2245,
        "name" : "O16130 (pp) Q9W1K2",
        "interaction" : "pp",
        "shared_name" : "O16130 (pp) Q9W1K2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2244",
        "source" : "1458",
        "target" : "1980",
        "selected" : false,
        "EdgeBetweenness" : 2032.09778362,
        "SUID" : 2244,
        "name" : "O16130 (pp) Q9VIY9",
        "interaction" : "pp",
        "shared_name" : "O16130 (pp) Q9VIY9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2243",
        "source" : "1458",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 2937.2209814,
        "SUID" : 2243,
        "name" : "O16130 (pp) Q9VYC7",
        "interaction" : "pp",
        "shared_name" : "O16130 (pp) Q9VYC7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2242",
        "source" : "1458",
        "target" : "1456",
        "selected" : false,
        "EdgeBetweenness" : 1050.24702508,
        "SUID" : 2242,
        "name" : "O16130 (pp) Q8IQB8",
        "interaction" : "pp",
        "shared_name" : "O16130 (pp) Q8IQB8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2241",
        "source" : "1458",
        "target" : "1786",
        "selected" : false,
        "EdgeBetweenness" : 2932.0,
        "SUID" : 2241,
        "name" : "O16130 (pp) Q24533",
        "interaction" : "pp",
        "shared_name" : "O16130 (pp) Q24533",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2240",
        "source" : "1458",
        "target" : "1998",
        "selected" : false,
        "EdgeBetweenness" : 1269.776833,
        "SUID" : 2240,
        "name" : "O16130 (pp) Q7JXC4",
        "interaction" : "pp",
        "shared_name" : "O16130 (pp) Q7JXC4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2239",
        "source" : "1458",
        "target" : "1791",
        "selected" : false,
        "EdgeBetweenness" : 1791.69688885,
        "SUID" : 2239,
        "name" : "O16130 (pp) Q9VEF5",
        "interaction" : "pp",
        "shared_name" : "O16130 (pp) Q9VEF5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2238",
        "source" : "1457",
        "target" : "1877",
        "selected" : false,
        "EdgeBetweenness" : 1468.0,
        "SUID" : 2238,
        "name" : "O44226 (pp) O96607",
        "interaction" : "pp",
        "shared_name" : "O44226 (pp) O96607",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2237",
        "source" : "1455",
        "target" : "2063",
        "selected" : false,
        "EdgeBetweenness" : 754.03871271,
        "SUID" : 2237,
        "name" : "Q9W374 (pp) Q9VYA4",
        "interaction" : "pp",
        "shared_name" : "Q9W374 (pp) Q9VYA4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2236",
        "source" : "1455",
        "target" : "1875",
        "selected" : false,
        "EdgeBetweenness" : 570.33166861,
        "SUID" : 2236,
        "name" : "Q9W374 (pp) Q9W4B3",
        "interaction" : "pp",
        "shared_name" : "Q9W374 (pp) Q9W4B3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2235",
        "source" : "1455",
        "target" : "1750",
        "selected" : false,
        "EdgeBetweenness" : 831.82725063,
        "SUID" : 2235,
        "name" : "Q9W374 (pp) Q9VKQ2",
        "interaction" : "pp",
        "shared_name" : "Q9W374 (pp) Q9VKQ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2234",
        "source" : "1454",
        "target" : "1468",
        "selected" : false,
        "EdgeBetweenness" : 637.55554889,
        "SUID" : 2234,
        "name" : "P41042 (pp) Q9VU59",
        "interaction" : "pp",
        "shared_name" : "P41042 (pp) Q9VU59",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2233",
        "source" : "1454",
        "target" : "2051",
        "selected" : false,
        "EdgeBetweenness" : 807.35262634,
        "SUID" : 2233,
        "name" : "P41042 (pp) Q9VF82",
        "interaction" : "pp",
        "shared_name" : "P41042 (pp) Q9VF82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2232",
        "source" : "1454",
        "target" : "2164",
        "selected" : false,
        "EdgeBetweenness" : 933.49445884,
        "SUID" : 2232,
        "name" : "P41042 (pp) Q8SXC2",
        "interaction" : "pp",
        "shared_name" : "P41042 (pp) Q8SXC2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2231",
        "source" : "1454",
        "target" : "1765",
        "selected" : false,
        "EdgeBetweenness" : 745.38497765,
        "SUID" : 2231,
        "name" : "P41042 (pp) Q9VEA2",
        "interaction" : "pp",
        "shared_name" : "P41042 (pp) Q9VEA2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2230",
        "source" : "1453",
        "target" : "1692",
        "selected" : false,
        "EdgeBetweenness" : 1294.79896044,
        "SUID" : 2230,
        "name" : "Q9VTP4 (pp) Q9VIT3",
        "interaction" : "pp",
        "shared_name" : "Q9VTP4 (pp) Q9VIT3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2229",
        "source" : "1453",
        "target" : "1950",
        "selected" : false,
        "EdgeBetweenness" : 578.68170536,
        "SUID" : 2229,
        "name" : "Q9VTP4 (pp) Q8IPW1",
        "interaction" : "pp",
        "shared_name" : "Q9VTP4 (pp) Q8IPW1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2228",
        "source" : "1453",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 1406.47185584,
        "SUID" : 2228,
        "name" : "Q9VTP4 (pp) Q7KML2",
        "interaction" : "pp",
        "shared_name" : "Q9VTP4 (pp) Q7KML2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2227",
        "source" : "1453",
        "target" : "2019",
        "selected" : false,
        "EdgeBetweenness" : 529.98500155,
        "SUID" : 2227,
        "name" : "Q9VTP4 (pp) Q9VVL6",
        "interaction" : "pp",
        "shared_name" : "Q9VTP4 (pp) Q9VVL6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2226",
        "source" : "1453",
        "target" : "1755",
        "selected" : false,
        "EdgeBetweenness" : 728.39594277,
        "SUID" : 2226,
        "name" : "Q9VTP4 (pp) Q5BI03",
        "interaction" : "pp",
        "shared_name" : "Q9VTP4 (pp) Q5BI03",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2225",
        "source" : "1452",
        "target" : "2126",
        "selected" : false,
        "EdgeBetweenness" : 955.88883935,
        "SUID" : 2225,
        "name" : "Q9VN50 (pp) P07183",
        "interaction" : "pp",
        "shared_name" : "Q9VN50 (pp) P07183",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2224",
        "source" : "1452",
        "target" : "1673",
        "selected" : false,
        "EdgeBetweenness" : 734.71442779,
        "SUID" : 2224,
        "name" : "Q9VN50 (pp) Q7KTA8",
        "interaction" : "pp",
        "shared_name" : "Q9VN50 (pp) Q7KTA8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2223",
        "source" : "1452",
        "target" : "1906",
        "selected" : false,
        "EdgeBetweenness" : 826.6277995,
        "SUID" : 2223,
        "name" : "Q9VN50 (pp) Q9VPY4",
        "interaction" : "pp",
        "shared_name" : "Q9VN50 (pp) Q9VPY4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2222",
        "source" : "1452",
        "target" : "1994",
        "selected" : false,
        "EdgeBetweenness" : 895.96247421,
        "SUID" : 2222,
        "name" : "Q9VN50 (pp) A1Z7K9",
        "interaction" : "pp",
        "shared_name" : "Q9VN50 (pp) A1Z7K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2221",
        "source" : "1452",
        "target" : "1659",
        "selected" : false,
        "EdgeBetweenness" : 1203.10162637,
        "SUID" : 2221,
        "name" : "Q9VN50 (pp) Q9XTM1",
        "interaction" : "pp",
        "shared_name" : "Q9VN50 (pp) Q9XTM1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2220",
        "source" : "1451",
        "target" : "1761",
        "selected" : false,
        "EdgeBetweenness" : 1033.95053057,
        "SUID" : 2220,
        "name" : "Q9VH69 (pp) Q9VRV3",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q9VRV3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2219",
        "source" : "1451",
        "target" : "1758",
        "selected" : false,
        "EdgeBetweenness" : 1465.52298588,
        "SUID" : 2219,
        "name" : "Q9VH69 (pp) Q9VVR6",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q9VVR6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2218",
        "source" : "1451",
        "target" : "1661",
        "selected" : false,
        "EdgeBetweenness" : 2116.65547757,
        "SUID" : 2218,
        "name" : "Q9VH69 (pp) Q8SXG7",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q8SXG7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2217",
        "source" : "1451",
        "target" : "1980",
        "selected" : false,
        "EdgeBetweenness" : 2114.10998409,
        "SUID" : 2217,
        "name" : "Q9VH69 (pp) Q9VIY9",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q9VIY9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2216",
        "source" : "1451",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 2831.70249272,
        "SUID" : 2216,
        "name" : "Q9VH69 (pp) A1Z6E0",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) A1Z6E0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2215",
        "source" : "1451",
        "target" : "2134",
        "selected" : false,
        "EdgeBetweenness" : 1159.90857153,
        "SUID" : 2215,
        "name" : "Q9VH69 (pp) Q9VI35",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q9VI35",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2214",
        "source" : "1451",
        "target" : "1882",
        "selected" : false,
        "EdgeBetweenness" : 1466.23475199,
        "SUID" : 2214,
        "name" : "Q9VH69 (pp) Q9VSB2",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q9VSB2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2213",
        "source" : "1451",
        "target" : "1496",
        "selected" : false,
        "EdgeBetweenness" : 1202.82883135,
        "SUID" : 2213,
        "name" : "Q9VH69 (pp) Q24432",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q24432",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2212",
        "source" : "1451",
        "target" : "1848",
        "selected" : false,
        "EdgeBetweenness" : 2874.64194749,
        "SUID" : 2212,
        "name" : "Q9VH69 (pp) Q7K0S9",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q7K0S9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2211",
        "source" : "1451",
        "target" : "1815",
        "selected" : false,
        "EdgeBetweenness" : 2435.60317983,
        "SUID" : 2211,
        "name" : "Q9VH69 (pp) P33244",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) P33244",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2210",
        "source" : "1451",
        "target" : "2131",
        "selected" : false,
        "EdgeBetweenness" : 1757.98804611,
        "SUID" : 2210,
        "name" : "Q9VH69 (pp) Q9VJR9",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q9VJR9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2209",
        "source" : "1451",
        "target" : "1456",
        "selected" : false,
        "EdgeBetweenness" : 1979.1812793,
        "SUID" : 2209,
        "name" : "Q9VH69 (pp) Q8IQB8",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q8IQB8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2208",
        "source" : "1451",
        "target" : "1969",
        "selected" : false,
        "EdgeBetweenness" : 1190.6201573,
        "SUID" : 2208,
        "name" : "Q9VH69 (pp) Q8T3J9",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q8T3J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2207",
        "source" : "1451",
        "target" : "1571",
        "selected" : false,
        "EdgeBetweenness" : 1247.88721409,
        "SUID" : 2207,
        "name" : "Q9VH69 (pp) Q9VXT7",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q9VXT7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2206",
        "source" : "1451",
        "target" : "2099",
        "selected" : false,
        "EdgeBetweenness" : 1486.33646649,
        "SUID" : 2206,
        "name" : "Q9VH69 (pp) Q29R10",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q29R10",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2205",
        "source" : "1451",
        "target" : "1549",
        "selected" : false,
        "EdgeBetweenness" : 2360.4275553,
        "SUID" : 2205,
        "name" : "Q9VH69 (pp) Q8SX78",
        "interaction" : "pp",
        "shared_name" : "Q9VH69 (pp) Q8SX78",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2204",
        "source" : "1450",
        "target" : "1579",
        "selected" : false,
        "EdgeBetweenness" : 834.82354402,
        "SUID" : 2204,
        "name" : "O18640 (pp) Q03043",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q03043",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2203",
        "source" : "1450",
        "target" : "2029",
        "selected" : false,
        "EdgeBetweenness" : 1384.50909768,
        "SUID" : 2203,
        "name" : "O18640 (pp) Q8SXP8",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q8SXP8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2202",
        "source" : "1450",
        "target" : "2178",
        "selected" : false,
        "EdgeBetweenness" : 1516.12854656,
        "SUID" : 2202,
        "name" : "O18640 (pp) Q8T0S6",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q8T0S6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2201",
        "source" : "1450",
        "target" : "1577",
        "selected" : false,
        "EdgeBetweenness" : 1725.46100382,
        "SUID" : 2201,
        "name" : "O18640 (pp) Q9W5A9",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q9W5A9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2200",
        "source" : "1450",
        "target" : "1694",
        "selected" : false,
        "EdgeBetweenness" : 1423.13708684,
        "SUID" : 2200,
        "name" : "O18640 (pp) Q9VG82",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q9VG82",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2199",
        "source" : "1450",
        "target" : "1758",
        "selected" : false,
        "EdgeBetweenness" : 2029.08676539,
        "SUID" : 2199,
        "name" : "O18640 (pp) Q9VVR6",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q9VVR6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2198",
        "source" : "1450",
        "target" : "1618",
        "selected" : false,
        "EdgeBetweenness" : 1000.72415061,
        "SUID" : 2198,
        "name" : "O18640 (pp) Q9VZZ6",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q9VZZ6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2197",
        "source" : "1450",
        "target" : "1960",
        "selected" : false,
        "EdgeBetweenness" : 1472.29780376,
        "SUID" : 2197,
        "name" : "O18640 (pp) P07666",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) P07666",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2196",
        "source" : "1450",
        "target" : "1941",
        "selected" : false,
        "EdgeBetweenness" : 2731.88224409,
        "SUID" : 2196,
        "name" : "O18640 (pp) P40301",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) P40301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2195",
        "source" : "1450",
        "target" : "2165",
        "selected" : false,
        "EdgeBetweenness" : 1697.68893194,
        "SUID" : 2195,
        "name" : "O18640 (pp) Q7K4Z4",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q7K4Z4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2194",
        "source" : "1450",
        "target" : "1550",
        "selected" : false,
        "EdgeBetweenness" : 2031.5724447,
        "SUID" : 2194,
        "name" : "O18640 (pp) Q9VDD8",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q9VDD8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2193",
        "source" : "1450",
        "target" : "1928",
        "selected" : false,
        "EdgeBetweenness" : 1893.72700297,
        "SUID" : 2193,
        "name" : "O18640 (pp) A1Z9I0",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) A1Z9I0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2192",
        "source" : "1450",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 1766.42336714,
        "SUID" : 2192,
        "name" : "O18640 (pp) Q9VCT3",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q9VCT3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2191",
        "source" : "1450",
        "target" : "2164",
        "selected" : false,
        "EdgeBetweenness" : 1492.1909839,
        "SUID" : 2191,
        "name" : "O18640 (pp) Q8SXC2",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q8SXC2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2190",
        "source" : "1450",
        "target" : "1994",
        "selected" : false,
        "EdgeBetweenness" : 1833.98854057,
        "SUID" : 2190,
        "name" : "O18640 (pp) A1Z7K9",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) A1Z7K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2189",
        "source" : "1450",
        "target" : "1514",
        "selected" : false,
        "EdgeBetweenness" : 1201.30850136,
        "SUID" : 2189,
        "name" : "O18640 (pp) P40427",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) P40427",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2188",
        "source" : "1450",
        "target" : "1569",
        "selected" : false,
        "EdgeBetweenness" : 834.82354402,
        "SUID" : 2188,
        "name" : "O18640 (pp) Q9VVC3",
        "interaction" : "pp",
        "shared_name" : "O18640 (pp) Q9VVC3",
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

<p>Download as <a href="_includes/download.php?file=_query/jsonquery_140708_084207_69.txt"> CSV file</A>.</p>
<script type="text/javascript">

$(document).ready(function() {
    $('#research').dataTable( {
        "bProcessing": true,
      "bJQueryUI": true,
    //"sDom":'T<"clear">',
    "sPaginationType": "full_numbers",
    //"sDom": 'T<"fg-toolbar ui-widget-header ui-corner-tl ui-corner-tr ui-helper-clearfix"lfr>t<"fg-toolbar ui-widget-header ui-corner-bl ui-corner-br ui-helper-clearfix"ip>',
        "aLengthMenu": [[10, 20, 50, 100, 200, 300, 400, 3000], [10, 20, 50, 100, 200, 300, 400, 3000]],
        "sAjaxSource": '_query/jsonquery_140708_084207_69.txt'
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