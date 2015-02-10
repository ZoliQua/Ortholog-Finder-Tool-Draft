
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
<div id="center"><H1>Schizosaccharomyces pombe Orthologs</H1>
 <BR>
 <div id="cy_box">
   <div id="cy"></div>
</div>

 <BR>
<table cellpadding="0" cellspacing="0" border="0" class="display" id="research">
  <thead>
    <tr>
        <th width="5.88235294118%">S.pombe <BR> (UniProt id)</th>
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
    <th width="5.88235294118%">D.melanogaster <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">S.cerevisiae <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">H.sapiens <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    </tr>
  </thead>
  <tbody>
    
  </tbody>
  <tfoot>
    <tr>
    <th width="5.88235294118%">S.pombe <BR> (UniProt id)</th>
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
    <th width="5.88235294118%">D.melanogaster <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    <th width="5.88235294118%">S.cerevisiae <BR> (UniProt id)</th>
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
        "id" : "2284",
        "selected" : false,
        "regular" : "csn2",
        "shared_name" : "Q9HFR0",
        "Type" : "Hannah list",
        "SUID" : 2284,
        "name" : "Q9HFR0"
      }
    }, {
      "data" : {
        "id" : "2283",
        "selected" : false,
        "regular" : "cdt2",
        "shared_name" : "Q10990",
        "Type" : "Hannah list",
        "SUID" : 2283,
        "name" : "Q10990"
      }
    }, {
      "data" : {
        "id" : "2282",
        "selected" : false,
        "regular" : "rpn10",
        "shared_name" : "O94444",
        "Type" : "Hannah list",
        "SUID" : 2282,
        "name" : "O94444"
      }
    }, {
      "data" : {
        "id" : "2281",
        "selected" : false,
        "regular" : "rpn1",
        "shared_name" : "P87048",
        "Type" : "",
        "SUID" : 2281,
        "name" : "P87048"
      }
    }, {
      "data" : {
        "id" : "2280",
        "selected" : false,
        "regular" : "csn1",
        "shared_name" : "O94308",
        "Type" : "Hannah list",
        "SUID" : 2280,
        "name" : "O94308"
      }
    }, {
      "data" : {
        "id" : "2279",
        "selected" : false,
        "regular" : "ddb1",
        "shared_name" : "O13807",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2279,
        "name" : "O13807"
      }
    }, {
      "data" : {
        "id" : "2278",
        "selected" : false,
        "regular" : "cul4",
        "shared_name" : "O14122",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2278,
        "name" : "O14122"
      }
    }, {
      "data" : {
        "id" : "2277",
        "selected" : false,
        "regular" : "rhp57",
        "shared_name" : "Q9UUL2",
        "Type" : "Hannah list",
        "SUID" : 2277,
        "name" : "Q9UUL2"
      }
    }, {
      "data" : {
        "id" : "2276",
        "selected" : false,
        "regular" : "rhp55",
        "shared_name" : "O14129",
        "Type" : "Hannah list",
        "SUID" : 2276,
        "name" : "O14129"
      }
    }, {
      "data" : {
        "id" : "2275",
        "selected" : false,
        "regular" : "ctp1",
        "shared_name" : "O74986",
        "Type" : "Hannah list",
        "SUID" : 2275,
        "name" : "O74986"
      }
    }, {
      "data" : {
        "id" : "2274",
        "selected" : false,
        "regular" : "nbs1",
        "shared_name" : "O43070",
        "Type" : "",
        "SUID" : 2274,
        "name" : "O43070"
      }
    }, {
      "data" : {
        "id" : "2273",
        "selected" : false,
        "regular" : "cwf12",
        "shared_name" : "O74370",
        "Type" : "Hannah list",
        "SUID" : 2273,
        "name" : "O74370"
      }
    }, {
      "data" : {
        "id" : "2272",
        "selected" : false,
        "regular" : "cdc5",
        "shared_name" : "P39964",
        "Type" : "PomBase",
        "SUID" : 2272,
        "name" : "P39964"
      }
    }, {
      "data" : {
        "id" : "2271",
        "selected" : false,
        "regular" : "cwf2",
        "shared_name" : "P87126",
        "Type" : "PomBase",
        "SUID" : 2271,
        "name" : "P87126"
      }
    }, {
      "data" : {
        "id" : "2270",
        "selected" : false,
        "regular" : "prp17",
        "shared_name" : "O43071",
        "Type" : "",
        "SUID" : 2270,
        "name" : "O43071"
      }
    }, {
      "data" : {
        "id" : "2269",
        "selected" : false,
        "regular" : "cwf8",
        "shared_name" : "O14011",
        "Type" : "PomBase",
        "SUID" : 2269,
        "name" : "O14011"
      }
    }, {
      "data" : {
        "id" : "2268",
        "selected" : false,
        "regular" : "zfs1",
        "shared_name" : "P47979",
        "Type" : "Hannah list",
        "SUID" : 2268,
        "name" : "P47979"
      }
    }, {
      "data" : {
        "id" : "2267",
        "selected" : false,
        "regular" : "SPAC1F8.07c",
        "shared_name" : "Q92345",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2267,
        "name" : "Q92345"
      }
    }, {
      "data" : {
        "id" : "2266",
        "selected" : false,
        "regular" : "tdh1",
        "shared_name" : "P78958",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2266,
        "name" : "P78958"
      }
    }, {
      "data" : {
        "id" : "2265",
        "selected" : false,
        "regular" : "mse1",
        "shared_name" : "Q9HDX9",
        "Type" : "PomBase",
        "SUID" : 2265,
        "name" : "Q9HDX9"
      }
    }, {
      "data" : {
        "id" : "2264",
        "selected" : false,
        "regular" : "ebp2",
        "shared_name" : "O13802",
        "Type" : "",
        "SUID" : 2264,
        "name" : "O13802"
      }
    }, {
      "data" : {
        "id" : "2263",
        "selected" : false,
        "regular" : "psu1",
        "shared_name" : "Q9UR09",
        "Type" : "Hayles rounded",
        "SUID" : 2263,
        "name" : "Q9UR09"
      }
    }, {
      "data" : {
        "id" : "2262",
        "selected" : false,
        "regular" : "pom1",
        "shared_name" : "Q09690",
        "Type" : "Hannah list",
        "SUID" : 2262,
        "name" : "Q09690"
      }
    }, {
      "data" : {
        "id" : "2261",
        "selected" : false,
        "regular" : "tea4",
        "shared_name" : "O60132",
        "Type" : "PomBase",
        "SUID" : 2261,
        "name" : "O60132"
      }
    }, {
      "data" : {
        "id" : "2260",
        "selected" : false,
        "regular" : "cdr2",
        "shared_name" : "P87050",
        "Type" : "PomBase",
        "SUID" : 2260,
        "name" : "P87050"
      }
    }, {
      "data" : {
        "id" : "2259",
        "selected" : false,
        "regular" : "dis2",
        "shared_name" : "P13681",
        "Type" : "",
        "SUID" : 2259,
        "name" : "P13681"
      }
    }, {
      "data" : {
        "id" : "2258",
        "selected" : false,
        "regular" : "med8",
        "shared_name" : "O94646",
        "Type" : "Hayles curved",
        "SUID" : 2258,
        "name" : "O94646"
      }
    }, {
      "data" : {
        "id" : "2257",
        "selected" : false,
        "regular" : "ace2",
        "shared_name" : "O14258",
        "Type" : "PomBase",
        "SUID" : 2257,
        "name" : "O14258"
      }
    }, {
      "data" : {
        "id" : "2256",
        "selected" : false,
        "regular" : "alp14",
        "shared_name" : "O94534",
        "Type" : "Hayles curved",
        "SUID" : 2256,
        "name" : "O94534"
      }
    }, {
      "data" : {
        "id" : "2255",
        "selected" : false,
        "regular" : "alp7",
        "shared_name" : "Q9URY2",
        "Type" : "",
        "SUID" : 2255,
        "name" : "Q9URY2"
      }
    }, {
      "data" : {
        "id" : "2254",
        "selected" : false,
        "regular" : "pmh1",
        "shared_name" : "O94684",
        "Type" : "Hayles long branched",
        "SUID" : 2254,
        "name" : "O94684"
      }
    }, {
      "data" : {
        "id" : "2253",
        "selected" : false,
        "regular" : "crk1",
        "shared_name" : "Q12126",
        "Type" : "",
        "SUID" : 2253,
        "name" : "Q12126"
      }
    }, {
      "data" : {
        "id" : "2252",
        "selected" : false,
        "regular" : "mcs2",
        "shared_name" : "P36613",
        "Type" : "PomBase",
        "SUID" : 2252,
        "name" : "P36613"
      }
    }, {
      "data" : {
        "id" : "2251",
        "selected" : false,
        "regular" : "skp1",
        "shared_name" : "Q9Y709",
        "Type" : "",
        "SUID" : 2251,
        "name" : "Q9Y709"
      }
    }, {
      "data" : {
        "id" : "2250",
        "selected" : false,
        "regular" : "byr4",
        "shared_name" : "Q10951",
        "Type" : "Hayles long branched",
        "SUID" : 2250,
        "name" : "Q10951"
      }
    }, {
      "data" : {
        "id" : "2249",
        "selected" : false,
        "regular" : "cdc16",
        "shared_name" : "P36618",
        "Type" : "",
        "SUID" : 2249,
        "name" : "P36618"
      }
    }, {
      "data" : {
        "id" : "2248",
        "selected" : false,
        "regular" : "spg1",
        "shared_name" : "P87027",
        "Type" : "PomBase",
        "SUID" : 2248,
        "name" : "P87027"
      }
    }, {
      "data" : {
        "id" : "2247",
        "selected" : false,
        "regular" : "plo1",
        "shared_name" : "P50528",
        "Type" : "PomBase",
        "SUID" : 2247,
        "name" : "P50528"
      }
    }, {
      "data" : {
        "id" : "2246",
        "selected" : false,
        "regular" : "dpb3",
        "shared_name" : "Q10315",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2246,
        "name" : "Q10315"
      }
    }, {
      "data" : {
        "id" : "2245",
        "selected" : false,
        "regular" : "dpb2",
        "shared_name" : "O94263",
        "Type" : "PomBase",
        "SUID" : 2245,
        "name" : "O94263"
      }
    }, {
      "data" : {
        "id" : "2244",
        "selected" : false,
        "regular" : "pri1",
        "shared_name" : "O14215",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2244,
        "name" : "O14215"
      }
    }, {
      "data" : {
        "id" : "2243",
        "selected" : false,
        "regular" : "pol12",
        "shared_name" : "O74946",
        "Type" : "PomBase",
        "SUID" : 2243,
        "name" : "O74946"
      }
    }, {
      "data" : {
        "id" : "2242",
        "selected" : false,
        "regular" : "pol1",
        "shared_name" : "P28040",
        "Type" : "",
        "SUID" : 2242,
        "name" : "P28040"
      }
    }, {
      "data" : {
        "id" : "2241",
        "selected" : false,
        "regular" : "cdc1",
        "shared_name" : "P87324",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2241,
        "name" : "P87324"
      }
    }, {
      "data" : {
        "id" : "2240",
        "selected" : false,
        "regular" : "pcn1",
        "shared_name" : "Q03392",
        "Type" : "PomBase",
        "SUID" : 2240,
        "name" : "Q03392"
      }
    }, {
      "data" : {
        "id" : "2239",
        "selected" : false,
        "regular" : "cdc27",
        "shared_name" : "P30261",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2239,
        "name" : "P30261"
      }
    }, {
      "data" : {
        "id" : "2238",
        "selected" : false,
        "regular" : "pol3",
        "shared_name" : "P30316",
        "Type" : "PomBase",
        "SUID" : 2238,
        "name" : "P30316"
      }
    }, {
      "data" : {
        "id" : "2237",
        "selected" : false,
        "regular" : "nse6",
        "shared_name" : "O13688",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2237,
        "name" : "O13688"
      }
    }, {
      "data" : {
        "id" : "2236",
        "selected" : false,
        "regular" : "smc5",
        "shared_name" : "O13710",
        "Type" : "PomBase",
        "SUID" : 2236,
        "name" : "O13710"
      }
    }, {
      "data" : {
        "id" : "2235",
        "selected" : false,
        "regular" : "nse4",
        "shared_name" : "Q6BDR8",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2235,
        "name" : "Q6BDR8"
      }
    }, {
      "data" : {
        "id" : "2234",
        "selected" : false,
        "regular" : "nse1",
        "shared_name" : "Q53EK2",
        "Type" : "PomBase",
        "SUID" : 2234,
        "name" : "Q53EK2"
      }
    }, {
      "data" : {
        "id" : "2233",
        "selected" : false,
        "regular" : "nse2",
        "shared_name" : "Q4PIR3",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2233,
        "name" : "Q4PIR3"
      }
    }, {
      "data" : {
        "id" : "2232",
        "selected" : false,
        "regular" : "smc6",
        "shared_name" : "P53692",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2232,
        "name" : "P53692"
      }
    }, {
      "data" : {
        "id" : "2231",
        "selected" : false,
        "regular" : "nse5",
        "shared_name" : "O94668",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2231,
        "name" : "O94668"
      }
    }, {
      "data" : {
        "id" : "2230",
        "selected" : false,
        "regular" : "nse3",
        "shared_name" : "Q9Y7U4",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2230,
        "name" : "Q9Y7U4"
      }
    }, {
      "data" : {
        "id" : "2229",
        "selected" : false,
        "regular" : "kms2",
        "shared_name" : "O43087",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2229,
        "name" : "O43087"
      }
    }, {
      "data" : {
        "id" : "2228",
        "selected" : false,
        "regular" : "sad1",
        "shared_name" : "Q09825",
        "Type" : "PomBase",
        "SUID" : 2228,
        "name" : "Q09825"
      }
    }, {
      "data" : {
        "id" : "2227",
        "selected" : false,
        "regular" : "fbh1",
        "shared_name" : "Q9USU3",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2227,
        "name" : "Q9USU3"
      }
    }, {
      "data" : {
        "id" : "2226",
        "selected" : false,
        "regular" : "cwf29",
        "shared_name" : "O94290",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2226,
        "name" : "O94290"
      }
    }, {
      "data" : {
        "id" : "2225",
        "selected" : false,
        "regular" : "dre4",
        "shared_name" : "Q09685",
        "Type" : "PomBase",
        "SUID" : 2225,
        "name" : "Q09685"
      }
    }, {
      "data" : {
        "id" : "2224",
        "selected" : false,
        "regular" : "hip3",
        "shared_name" : "P87315",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2224,
        "name" : "P87315"
      }
    }, {
      "data" : {
        "id" : "2223",
        "selected" : false,
        "regular" : "hip1",
        "shared_name" : "P87314",
        "Type" : "",
        "SUID" : 2223,
        "name" : "P87314"
      }
    }, {
      "data" : {
        "id" : "2222",
        "selected" : false,
        "regular" : "slm9",
        "shared_name" : "O74309",
        "Type" : "PomBase",
        "SUID" : 2222,
        "name" : "O74309"
      }
    }, {
      "data" : {
        "id" : "2221",
        "selected" : false,
        "regular" : "rfc1",
        "shared_name" : "O60182",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2221,
        "name" : "O60182"
      }
    }, {
      "data" : {
        "id" : "2220",
        "selected" : false,
        "regular" : "cdc24",
        "shared_name" : "O75004",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2220,
        "name" : "O75004"
      }
    }, {
      "data" : {
        "id" : "2219",
        "selected" : false,
        "regular" : "pgk1",
        "shared_name" : "O60101",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2219,
        "name" : "O60101"
      }
    }, {
      "data" : {
        "id" : "2218",
        "selected" : false,
        "regular" : "uap2",
        "shared_name" : "O43120",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2218,
        "name" : "O43120"
      }
    }, {
      "data" : {
        "id" : "2217",
        "selected" : false,
        "regular" : "prp2",
        "shared_name" : "P36629",
        "Type" : "",
        "SUID" : 2217,
        "name" : "P36629"
      }
    }, {
      "data" : {
        "id" : "2216",
        "selected" : false,
        "regular" : "cwf20",
        "shared_name" : "Q9USK4",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2216,
        "name" : "Q9USK4"
      }
    }, {
      "data" : {
        "id" : "2215",
        "selected" : false,
        "regular" : "cwf5",
        "shared_name" : "O59800",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2215,
        "name" : "O59800"
      }
    }, {
      "data" : {
        "id" : "2214",
        "selected" : false,
        "regular" : "saf1",
        "shared_name" : "O74517",
        "Type" : "PomBase",
        "SUID" : 2214,
        "name" : "O74517"
      }
    }, {
      "data" : {
        "id" : "2213",
        "selected" : false,
        "regular" : "cwf26",
        "shared_name" : "O94417",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2213,
        "name" : "O94417"
      }
    }, {
      "data" : {
        "id" : "2212",
        "selected" : false,
        "regular" : "SPAC2F3.14c",
        "shared_name" : "O14097",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2212,
        "name" : "O14097"
      }
    }, {
      "data" : {
        "id" : "2211",
        "selected" : false,
        "regular" : "SPAC1782.03",
        "shared_name" : "Q9P7H6",
        "Type" : "",
        "SUID" : 2211,
        "name" : "Q9P7H6"
      }
    }, {
      "data" : {
        "id" : "2210",
        "selected" : false,
        "regular" : "sds23",
        "shared_name" : "Q09826",
        "Type" : "",
        "SUID" : 2210,
        "name" : "Q09826"
      }
    }, {
      "data" : {
        "id" : "2209",
        "selected" : false,
        "regular" : "moc3",
        "shared_name" : "Q9UT46",
        "Type" : "",
        "SUID" : 2209,
        "name" : "Q9UT46"
      }
    }, {
      "data" : {
        "id" : "2208",
        "selected" : false,
        "regular" : "SPAC1687.04",
        "shared_name" : "O94450",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2208,
        "name" : "O94450"
      }
    }, {
      "data" : {
        "id" : "2207",
        "selected" : false,
        "regular" : "mcm6",
        "shared_name" : "P49731",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2207,
        "name" : "P49731"
      }
    }, {
      "data" : {
        "id" : "2206",
        "selected" : false,
        "regular" : "mcm7",
        "shared_name" : "O75001",
        "Type" : "PomBase",
        "SUID" : 2206,
        "name" : "O75001"
      }
    }, {
      "data" : {
        "id" : "2205",
        "selected" : false,
        "regular" : "mcm3",
        "shared_name" : "P30666",
        "Type" : "PomBase",
        "SUID" : 2205,
        "name" : "P30666"
      }
    }, {
      "data" : {
        "id" : "2204",
        "selected" : false,
        "regular" : "eme1",
        "shared_name" : "Q9C103",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2204,
        "name" : "Q9C103"
      }
    }, {
      "data" : {
        "id" : "2203",
        "selected" : false,
        "regular" : "mus81",
        "shared_name" : "P87231",
        "Type" : "PomBase",
        "SUID" : 2203,
        "name" : "P87231"
      }
    }, {
      "data" : {
        "id" : "2202",
        "selected" : false,
        "regular" : "rik1",
        "shared_name" : "Q10426",
        "Type" : "",
        "SUID" : 2202,
        "name" : "Q10426"
      }
    }, {
      "data" : {
        "id" : "2201",
        "selected" : false,
        "regular" : "SPBP8B7.28c",
        "shared_name" : "O94276",
        "Type" : "",
        "SUID" : 2201,
        "name" : "O94276"
      }
    }, {
      "data" : {
        "id" : "2200",
        "selected" : false,
        "regular" : "prw1",
        "shared_name" : "O14021",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2200,
        "name" : "O14021"
      }
    }, {
      "data" : {
        "id" : "2199",
        "selected" : false,
        "regular" : "clr6",
        "shared_name" : "O59702",
        "Type" : "PomBase",
        "SUID" : 2199,
        "name" : "O59702"
      }
    }, {
      "data" : {
        "id" : "2198",
        "selected" : false,
        "regular" : "pst2",
        "shared_name" : "O13919",
        "Type" : "",
        "SUID" : 2198,
        "name" : "O13919"
      }
    }, {
      "data" : {
        "id" : "2197",
        "selected" : false,
        "regular" : "alp13",
        "shared_name" : "O13953",
        "Type" : "PomBase",
        "SUID" : 2197,
        "name" : "O13953"
      }
    }, {
      "data" : {
        "id" : "2196",
        "selected" : false,
        "regular" : "cwf15",
        "shared_name" : "P78794",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2196,
        "name" : "P78794"
      }
    }, {
      "data" : {
        "id" : "2195",
        "selected" : false,
        "regular" : "msl1",
        "shared_name" : "Q7LL14",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2195,
        "name" : "Q7LL14"
      }
    }, {
      "data" : {
        "id" : "2194",
        "selected" : false,
        "regular" : "prp38",
        "shared_name" : "Q9UUD2",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2194,
        "name" : "Q9UUD2"
      }
    }, {
      "data" : {
        "id" : "2193",
        "selected" : false,
        "regular" : "orc2",
        "shared_name" : "Q09142",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2193,
        "name" : "Q09142"
      }
    }, {
      "data" : {
        "id" : "2192",
        "selected" : false,
        "regular" : "cdc18",
        "shared_name" : "P41411",
        "Type" : "",
        "SUID" : 2192,
        "name" : "P41411"
      }
    }, {
      "data" : {
        "id" : "2191",
        "selected" : false,
        "regular" : "cdc2",
        "shared_name" : "P04551",
        "Type" : "PomBase",
        "SUID" : 2191,
        "name" : "P04551"
      }
    }, {
      "data" : {
        "id" : "2190",
        "selected" : false,
        "regular" : "pri2",
        "shared_name" : "O74761",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2190,
        "name" : "O74761"
      }
    }, {
      "data" : {
        "id" : "2189",
        "selected" : false,
        "regular" : "mcm2",
        "shared_name" : "P40377",
        "Type" : "PomBase",
        "SUID" : 2189,
        "name" : "P40377"
      }
    }, {
      "data" : {
        "id" : "2188",
        "selected" : false,
        "regular" : "bis1",
        "shared_name" : "O59793",
        "Type" : "",
        "SUID" : 2188,
        "name" : "O59793"
      }
    }, {
      "data" : {
        "id" : "2187",
        "selected" : false,
        "regular" : "sna41",
        "shared_name" : "O74113",
        "Type" : "PomBase",
        "SUID" : 2187,
        "name" : "O74113"
      }
    }, {
      "data" : {
        "id" : "2186",
        "selected" : false,
        "regular" : "mcm10",
        "shared_name" : "O42709",
        "Type" : "",
        "SUID" : 2186,
        "name" : "O42709"
      }
    }, {
      "data" : {
        "id" : "2185",
        "selected" : false,
        "regular" : "psf2",
        "shared_name" : "O94329",
        "Type" : "PomBase",
        "SUID" : 2185,
        "name" : "O94329"
      }
    }, {
      "data" : {
        "id" : "2184",
        "selected" : false,
        "regular" : "sld3",
        "shared_name" : "Q09761",
        "Type" : "",
        "SUID" : 2184,
        "name" : "Q09761"
      }
    }, {
      "data" : {
        "id" : "2183",
        "selected" : false,
        "regular" : "pcm1",
        "shared_name" : "O74880",
        "Type" : "Hayles long high penetrance",
        "SUID" : 2183,
        "name" : "O74880"
      }
    }, {
      "data" : {
        "id" : "2182",
        "selected" : false,
        "regular" : "pch1",
        "shared_name" : "O74627",
        "Type" : "PomBase",
        "SUID" : 2182,
        "name" : "O74627"
      }
    }, {
      "data" : {
        "id" : "2181",
        "selected" : false,
        "regular" : "mis6",
        "shared_name" : "P87227",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2181,
        "name" : "P87227"
      }
    }, {
      "data" : {
        "id" : "2180",
        "selected" : false,
        "regular" : "sim4",
        "shared_name" : "O94494",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2180,
        "name" : "O94494"
      }
    }, {
      "data" : {
        "id" : "2179",
        "selected" : false,
        "regular" : "mis17",
        "shared_name" : "O94643",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2179,
        "name" : "O94643"
      }
    }, {
      "data" : {
        "id" : "2178",
        "selected" : false,
        "regular" : "SPAP8A3.06",
        "shared_name" : "Q09176",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2178,
        "name" : "Q09176"
      }
    }, {
      "data" : {
        "id" : "2177",
        "selected" : false,
        "regular" : "cwf11",
        "shared_name" : "O94508",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2177,
        "name" : "O94508"
      }
    }, {
      "data" : {
        "id" : "2176",
        "selected" : false,
        "regular" : "cut3",
        "shared_name" : "P41004",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2176,
        "name" : "P41004"
      }
    }, {
      "data" : {
        "id" : "2175",
        "selected" : false,
        "regular" : "cnd2",
        "shared_name" : "Q9Y7R3",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2175,
        "name" : "Q9Y7R3"
      }
    }, {
      "data" : {
        "id" : "2174",
        "selected" : false,
        "regular" : "mis12",
        "shared_name" : "Q9Y738",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2174,
        "name" : "Q9Y738"
      }
    }, {
      "data" : {
        "id" : "2173",
        "selected" : false,
        "regular" : "mis14",
        "shared_name" : "Q9P6M3",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2173,
        "name" : "Q9P6M3"
      }
    }, {
      "data" : {
        "id" : "2172",
        "selected" : false,
        "regular" : "nuf2",
        "shared_name" : "Q10173",
        "Type" : "PomBase",
        "SUID" : 2172,
        "name" : "Q10173"
      }
    }, {
      "data" : {
        "id" : "2171",
        "selected" : false,
        "regular" : "cul3",
        "shared_name" : "Q09760",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2171,
        "name" : "Q09760"
      }
    }, {
      "data" : {
        "id" : "2170",
        "selected" : false,
        "regular" : "pip1",
        "shared_name" : "O13959",
        "Type" : "PomBase",
        "SUID" : 2170,
        "name" : "O13959"
      }
    }, {
      "data" : {
        "id" : "2169",
        "selected" : false,
        "regular" : "ubl1",
        "shared_name" : "O14399",
        "Type" : "PomBase",
        "SUID" : 2169,
        "name" : "O14399"
      }
    }, {
      "data" : {
        "id" : "2168",
        "selected" : false,
        "regular" : "ubc4",
        "shared_name" : "P46595",
        "Type" : "PomBase",
        "SUID" : 2168,
        "name" : "P46595"
      }
    }, {
      "data" : {
        "id" : "2167",
        "selected" : false,
        "regular" : "btb1",
        "shared_name" : "O74881",
        "Type" : "",
        "SUID" : 2167,
        "name" : "O74881"
      }
    }, {
      "data" : {
        "id" : "2166",
        "selected" : false,
        "regular" : "btb2",
        "shared_name" : "O74778",
        "Type" : "",
        "SUID" : 2166,
        "name" : "O74778"
      }
    }, {
      "data" : {
        "id" : "2165",
        "selected" : false,
        "regular" : "btb3",
        "shared_name" : "Q10225",
        "Type" : "",
        "SUID" : 2165,
        "name" : "Q10225"
      }
    }, {
      "data" : {
        "id" : "2164",
        "selected" : false,
        "regular" : "rpn6",
        "shared_name" : "Q9P7S2",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2164,
        "name" : "Q9P7S2"
      }
    }, {
      "data" : {
        "id" : "2163",
        "selected" : false,
        "regular" : "psc3",
        "shared_name" : "O13816",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2163,
        "name" : "O13816"
      }
    }, {
      "data" : {
        "id" : "2162",
        "selected" : false,
        "regular" : "swi6",
        "shared_name" : "P40381",
        "Type" : "",
        "SUID" : 2162,
        "name" : "P40381"
      }
    }, {
      "data" : {
        "id" : "2161",
        "selected" : false,
        "regular" : "him1",
        "shared_name" : "O59836",
        "Type" : "PomBase",
        "SUID" : 2161,
        "name" : "O59836"
      }
    }, {
      "data" : {
        "id" : "2160",
        "selected" : false,
        "regular" : "sap61",
        "shared_name" : "O59706",
        "Type" : "PomBase",
        "SUID" : 2160,
        "name" : "O59706"
      }
    }, {
      "data" : {
        "id" : "2159",
        "selected" : false,
        "regular" : "sap145",
        "shared_name" : "Q9UUI3",
        "Type" : "",
        "SUID" : 2159,
        "name" : "Q9UUI3"
      }
    }, {
      "data" : {
        "id" : "2158",
        "selected" : false,
        "regular" : "prp45",
        "shared_name" : "Q09882",
        "Type" : "",
        "SUID" : 2158,
        "name" : "Q09882"
      }
    }, {
      "data" : {
        "id" : "2157",
        "selected" : false,
        "regular" : "spp42",
        "shared_name" : "O14187",
        "Type" : "",
        "SUID" : 2157,
        "name" : "O14187"
      }
    }, {
      "data" : {
        "id" : "2156",
        "selected" : false,
        "regular" : "cwf10",
        "shared_name" : "O94316",
        "Type" : "PomBase",
        "SUID" : 2156,
        "name" : "O94316"
      }
    }, {
      "data" : {
        "id" : "2155",
        "selected" : false,
        "regular" : "rhp18",
        "shared_name" : "O74747",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2155,
        "name" : "O74747"
      }
    }, {
      "data" : {
        "id" : "2154",
        "selected" : false,
        "regular" : "rfp1",
        "shared_name" : "O13826",
        "Type" : "",
        "SUID" : 2154,
        "name" : "O13826"
      }
    }, {
      "data" : {
        "id" : "2153",
        "selected" : false,
        "regular" : "smg1",
        "shared_name" : "O74966",
        "Type" : "Hayles long low penetrance",
        "SUID" : 2153,
        "name" : "O74966"
      }
    }, {
      "data" : {
        "id" : "2152",
        "selected" : false,
        "regular" : "ral2",
        "shared_name" : "P15258",
        "Type" : "Hayles rounded",
        "SUID" : 2152,
        "name" : "P15258"
      }
    }, {
      "data" : {
        "id" : "2151",
        "selected" : false,
        "regular" : "SPBC1604.17c",
        "shared_name" : "O94729",
        "Type" : "Hayles rounded",
        "SUID" : 2151,
        "name" : "O94729"
      }
    }, {
      "data" : {
        "id" : "2150",
        "selected" : false,
        "regular" : "tel2",
        "shared_name" : "Q9P3W5",
        "Type" : "",
        "SUID" : 2150,
        "name" : "Q9P3W5"
      }
    }, {
      "data" : {
        "id" : "2149",
        "selected" : false,
        "regular" : "tra1",
        "shared_name" : "Q9HFE8",
        "Type" : "",
        "SUID" : 2149,
        "name" : "Q9HFE8"
      }
    }, {
      "data" : {
        "id" : "2148",
        "selected" : false,
        "regular" : "asa1",
        "shared_name" : "Q9UTR9",
        "Type" : "Hayles small",
        "SUID" : 2148,
        "name" : "Q9UTR9"
      }
    }, {
      "data" : {
        "id" : "2147",
        "selected" : false,
        "regular" : "tad2",
        "shared_name" : "O94642",
        "Type" : "Hayles small",
        "SUID" : 2147,
        "name" : "O94642"
      }
    }, {
      "data" : {
        "id" : "2146",
        "selected" : false,
        "regular" : "tad3",
        "shared_name" : "Q9P7N4",
        "Type" : "Hayles small",
        "SUID" : 2146,
        "name" : "Q9P7N4"
      }
    }, {
      "data" : {
        "id" : "2145",
        "selected" : false,
        "regular" : "tti1",
        "shared_name" : "O94600",
        "Type" : "Hayles small",
        "SUID" : 2145,
        "name" : "O94600"
      }
    }, {
      "data" : {
        "id" : "2144",
        "selected" : false,
        "regular" : "tor1",
        "shared_name" : "O14356",
        "Type" : "",
        "SUID" : 2144,
        "name" : "O14356"
      }
    }, {
      "data" : {
        "id" : "2143",
        "selected" : false,
        "regular" : "tor2",
        "shared_name" : "Q9Y7K2",
        "Type" : "",
        "SUID" : 2143,
        "name" : "Q9Y7K2"
      }
    }, {
      "data" : {
        "id" : "2142",
        "selected" : false,
        "regular" : "rad24",
        "shared_name" : "P42656",
        "Type" : "Hayles stubby",
        "SUID" : 2142,
        "name" : "P42656"
      }
    }, {
      "data" : {
        "id" : "2141",
        "selected" : false,
        "regular" : "clp1",
        "shared_name" : "Q9P7H1",
        "Type" : "PomBase",
        "SUID" : 2141,
        "name" : "Q9P7H1"
      }
    }, {
      "data" : {
        "id" : "2140",
        "selected" : false,
        "regular" : "chk1",
        "shared_name" : "P34208",
        "Type" : "",
        "SUID" : 2140,
        "name" : "P34208"
      }
    }, {
      "data" : {
        "id" : "2139",
        "selected" : false,
        "regular" : "png1",
        "shared_name" : "O42871",
        "Type" : "PomBase",
        "SUID" : 2139,
        "name" : "O42871"
      }
    }, {
      "data" : {
        "id" : "2138",
        "selected" : false,
        "regular" : "SPAC1F5.11c",
        "shared_name" : "Q10064",
        "Type" : "PomBase",
        "SUID" : 2138,
        "name" : "Q10064"
      }
    }, {
      "data" : {
        "id" : "2137",
        "selected" : false,
        "regular" : "sgf29",
        "shared_name" : "Q9USW9",
        "Type" : "PomBase",
        "SUID" : 2137,
        "name" : "Q9USW9"
      }
    }, {
      "data" : {
        "id" : "2136",
        "selected" : false,
        "regular" : "hfi1",
        "shared_name" : "O94301",
        "Type" : "PomBase",
        "SUID" : 2136,
        "name" : "O94301"
      }
    }, {
      "data" : {
        "id" : "2135",
        "selected" : false,
        "regular" : "tea2",
        "shared_name" : "Q1MTQ1",
        "Type" : "PomBase",
        "SUID" : 2135,
        "name" : "Q1MTQ1"
      }
    }, {
      "data" : {
        "id" : "2134",
        "selected" : false,
        "regular" : "mal3",
        "shared_name" : "Q10113",
        "Type" : "PomBase",
        "SUID" : 2134,
        "name" : "Q10113"
      }
    }, {
      "data" : {
        "id" : "2133",
        "selected" : false,
        "regular" : "tip1",
        "shared_name" : "P79065",
        "Type" : "PomBase",
        "SUID" : 2133,
        "name" : "P79065"
      }
    }, {
      "data" : {
        "id" : "2132",
        "selected" : false,
        "regular" : "mcl1",
        "shared_name" : "Q9C107",
        "Type" : "PomBase",
        "SUID" : 2132,
        "name" : "Q9C107"
      }
    }, {
      "data" : {
        "id" : "2131",
        "selected" : false,
        "regular" : "pof3",
        "shared_name" : "O74991",
        "Type" : "PomBase",
        "SUID" : 2131,
        "name" : "O74991"
      }
    }, {
      "data" : {
        "id" : "2130",
        "selected" : false,
        "regular" : "brl2",
        "shared_name" : "O74563",
        "Type" : "PomBase",
        "SUID" : 2130,
        "name" : "O74563"
      }
    }, {
      "data" : {
        "id" : "2129",
        "selected" : false,
        "regular" : "rhp6",
        "shared_name" : "P23566",
        "Type" : "PomBase",
        "SUID" : 2129,
        "name" : "P23566"
      }
    }, {
      "data" : {
        "id" : "2128",
        "selected" : false,
        "regular" : "shf1",
        "shared_name" : "Q9UUI2",
        "Type" : "PomBase",
        "SUID" : 2128,
        "name" : "Q9UUI2"
      }
    }, {
      "data" : {
        "id" : "2127",
        "selected" : false,
        "regular" : "rad50",
        "shared_name" : "Q9UTJ8",
        "Type" : "PomBase",
        "SUID" : 2127,
        "name" : "Q9UTJ8"
      }
    }, {
      "data" : {
        "id" : "2126",
        "selected" : false,
        "regular" : "rad32",
        "shared_name" : "Q09683",
        "Type" : "PomBase",
        "SUID" : 2126,
        "name" : "Q09683"
      }
    }, {
      "data" : {
        "id" : "2125",
        "selected" : false,
        "regular" : "sin1",
        "shared_name" : "Q9P7Y9",
        "Type" : "PomBase",
        "SUID" : 2125,
        "name" : "Q9P7Y9"
      }
    }, {
      "data" : {
        "id" : "2124",
        "selected" : false,
        "regular" : "cul1",
        "shared_name" : "O13790",
        "Type" : "PomBase",
        "SUID" : 2124,
        "name" : "O13790"
      }
    }, {
      "data" : {
        "id" : "2123",
        "selected" : false,
        "regular" : "wat1",
        "shared_name" : "O74184",
        "Type" : "PomBase",
        "SUID" : 2123,
        "name" : "O74184"
      }
    }, {
      "data" : {
        "id" : "2122",
        "selected" : false,
        "regular" : "tea1",
        "shared_name" : "P87061",
        "Type" : "PomBase",
        "SUID" : 2122,
        "name" : "P87061"
      }
    }, {
      "data" : {
        "id" : "2121",
        "selected" : false,
        "regular" : "peg1",
        "shared_name" : "O42874",
        "Type" : "",
        "SUID" : 2121,
        "name" : "O42874"
      }
    }, {
      "data" : {
        "id" : "2120",
        "selected" : false,
        "regular" : "spc7",
        "shared_name" : "O59757",
        "Type" : "PomBase",
        "SUID" : 2120,
        "name" : "O59757"
      }
    }, {
      "data" : {
        "id" : "2119",
        "selected" : false,
        "regular" : "tub1",
        "shared_name" : "P04689",
        "Type" : "PomBase",
        "SUID" : 2119,
        "name" : "P04689"
      }
    }, {
      "data" : {
        "id" : "2118",
        "selected" : false,
        "regular" : "yaf9",
        "shared_name" : "Q10319",
        "Type" : "PomBase",
        "SUID" : 2118,
        "name" : "Q10319"
      }
    }, {
      "data" : {
        "id" : "2117",
        "selected" : false,
        "regular" : "mas5",
        "shared_name" : "O74752",
        "Type" : "PomBase",
        "SUID" : 2117,
        "name" : "O74752"
      }
    }, {
      "data" : {
        "id" : "2116",
        "selected" : false,
        "regular" : "for3",
        "shared_name" : "O94532",
        "Type" : "",
        "SUID" : 2116,
        "name" : "O94532"
      }
    }, {
      "data" : {
        "id" : "2115",
        "selected" : false,
        "regular" : "tfb4",
        "shared_name" : "O74366",
        "Type" : "PomBase",
        "SUID" : 2115,
        "name" : "O74366"
      }
    }, {
      "data" : {
        "id" : "2114",
        "selected" : false,
        "regular" : "tfb2",
        "shared_name" : "P87303",
        "Type" : "",
        "SUID" : 2114,
        "name" : "P87303"
      }
    }, {
      "data" : {
        "id" : "2113",
        "selected" : false,
        "regular" : "spt8",
        "shared_name" : "O60097",
        "Type" : "PomBase",
        "SUID" : 2113,
        "name" : "O60097"
      }
    }, {
      "data" : {
        "id" : "2112",
        "selected" : false,
        "regular" : "spt7",
        "shared_name" : "P87152",
        "Type" : "PomBase",
        "SUID" : 2112,
        "name" : "P87152"
      }
    }, {
      "data" : {
        "id" : "2111",
        "selected" : false,
        "regular" : "tfh47",
        "shared_name" : "O74995",
        "Type" : "PomBase",
        "SUID" : 2111,
        "name" : "O74995"
      }
    }, {
      "data" : {
        "id" : "2110",
        "selected" : false,
        "regular" : "vid21",
        "shared_name" : "O59773",
        "Type" : "PomBase",
        "SUID" : 2110,
        "name" : "O59773"
      }
    }, {
      "data" : {
        "id" : "2109",
        "selected" : false,
        "regular" : "swc4",
        "shared_name" : "O14308",
        "Type" : "PomBase",
        "SUID" : 2109,
        "name" : "O14308"
      }
    }, {
      "data" : {
        "id" : "2108",
        "selected" : false,
        "regular" : "tfb1",
        "shared_name" : "O13745",
        "Type" : "PomBase",
        "SUID" : 2108,
        "name" : "O13745"
      }
    }, {
      "data" : {
        "id" : "2107",
        "selected" : false,
        "regular" : "spt20",
        "shared_name" : "O14174",
        "Type" : "PomBase",
        "SUID" : 2107,
        "name" : "O14174"
      }
    }, {
      "data" : {
        "id" : "2106",
        "selected" : false,
        "regular" : "sgf73",
        "shared_name" : "O94397",
        "Type" : "PomBase",
        "SUID" : 2106,
        "name" : "O94397"
      }
    }, {
      "data" : {
        "id" : "2105",
        "selected" : false,
        "regular" : "sid2",
        "shared_name" : "Q09898",
        "Type" : "PomBase",
        "SUID" : 2105,
        "name" : "Q09898"
      }
    }, {
      "data" : {
        "id" : "2104",
        "selected" : false,
        "regular" : "mob1",
        "shared_name" : "O94360",
        "Type" : "PomBase",
        "SUID" : 2104,
        "name" : "O94360"
      }
    }, {
      "data" : {
        "id" : "2103",
        "selected" : false,
        "regular" : "smb1",
        "shared_name" : "Q10163",
        "Type" : "",
        "SUID" : 2103,
        "name" : "Q10163"
      }
    }, {
      "data" : {
        "id" : "2102",
        "selected" : false,
        "regular" : "smd1",
        "shared_name" : "O42661",
        "Type" : "",
        "SUID" : 2102,
        "name" : "O42661"
      }
    }, {
      "data" : {
        "id" : "2101",
        "selected" : false,
        "regular" : "sap114",
        "shared_name" : "O13900",
        "Type" : "",
        "SUID" : 2101,
        "name" : "O13900"
      }
    }, {
      "data" : {
        "id" : "2100",
        "selected" : false,
        "regular" : "prp5",
        "shared_name" : "O13615",
        "Type" : "PomBase",
        "SUID" : 2100,
        "name" : "O13615"
      }
    }, {
      "data" : {
        "id" : "2099",
        "selected" : false,
        "regular" : "prp10",
        "shared_name" : "Q10178",
        "Type" : "",
        "SUID" : 2099,
        "name" : "Q10178"
      }
    }, {
      "data" : {
        "id" : "2098",
        "selected" : false,
        "regular" : "prp12",
        "shared_name" : "Q9UTT2",
        "Type" : "",
        "SUID" : 2098,
        "name" : "Q9UTT2"
      }
    }, {
      "data" : {
        "id" : "2097",
        "selected" : false,
        "regular" : "lea1",
        "shared_name" : "Q9USX8",
        "Type" : "",
        "SUID" : 2097,
        "name" : "Q9USX8"
      }
    }, {
      "data" : {
        "id" : "2096",
        "selected" : false,
        "regular" : "brr2",
        "shared_name" : "Q9UT24",
        "Type" : "",
        "SUID" : 2096,
        "name" : "Q9UT24"
      }
    }, {
      "data" : {
        "id" : "2095",
        "selected" : false,
        "regular" : "cwf17",
        "shared_name" : "O94620",
        "Type" : "",
        "SUID" : 2095,
        "name" : "O94620"
      }
    }, {
      "data" : {
        "id" : "2094",
        "selected" : false,
        "regular" : "cwf4",
        "shared_name" : "P87312",
        "Type" : "PomBase",
        "SUID" : 2094,
        "name" : "P87312"
      }
    }, {
      "data" : {
        "id" : "2093",
        "selected" : false,
        "regular" : "cwf7",
        "shared_name" : "Q9USV3",
        "Type" : "PomBase",
        "SUID" : 2093,
        "name" : "Q9USV3"
      }
    }, {
      "data" : {
        "id" : "2092",
        "selected" : false,
        "regular" : "SPAC227.12",
        "shared_name" : "Q9UTC7",
        "Type" : "PomBase",
        "SUID" : 2092,
        "name" : "Q9UTC7"
      }
    }, {
      "data" : {
        "id" : "2091",
        "selected" : false,
        "regular" : "cdc15",
        "shared_name" : "Q09822",
        "Type" : "PomBase",
        "SUID" : 2091,
        "name" : "Q09822"
      }
    }, {
      "data" : {
        "id" : "2090",
        "selected" : false,
        "regular" : "myo1",
        "shared_name" : "Q9Y7Z8",
        "Type" : "PomBase",
        "SUID" : 2090,
        "name" : "Q9Y7Z8"
      }
    }, {
      "data" : {
        "id" : "2089",
        "selected" : false,
        "regular" : "cdc12",
        "shared_name" : "Q10059",
        "Type" : "PomBase",
        "SUID" : 2089,
        "name" : "Q10059"
      }
    }, {
      "data" : {
        "id" : "2088",
        "selected" : false,
        "regular" : "pop1",
        "shared_name" : "P87060",
        "Type" : "PomBase",
        "SUID" : 2088,
        "name" : "P87060"
      }
    }, {
      "data" : {
        "id" : "2087",
        "selected" : false,
        "regular" : "pop2",
        "shared_name" : "O14170",
        "Type" : "",
        "SUID" : 2087,
        "name" : "O14170"
      }
    }, {
      "data" : {
        "id" : "2086",
        "selected" : false,
        "regular" : "apc11",
        "shared_name" : "Q9UT86",
        "Type" : "PomBase",
        "SUID" : 2086,
        "name" : "Q9UT86"
      }
    }, {
      "data" : {
        "id" : "2085",
        "selected" : false,
        "regular" : "cut20",
        "shared_name" : "O42839",
        "Type" : "PomBase",
        "SUID" : 2085,
        "name" : "O42839"
      }
    }, {
      "data" : {
        "id" : "2084",
        "selected" : false,
        "regular" : "apc13",
        "shared_name" : "O74358",
        "Type" : "PomBase",
        "SUID" : 2084,
        "name" : "O74358"
      }
    }, {
      "data" : {
        "id" : "2083",
        "selected" : false,
        "regular" : "rkp1",
        "shared_name" : "Q10281",
        "Type" : "PomBase",
        "SUID" : 2083,
        "name" : "Q10281"
      }
    }, {
      "data" : {
        "id" : "2082",
        "selected" : false,
        "regular" : "ded1",
        "shared_name" : "O13370",
        "Type" : "",
        "SUID" : 2082,
        "name" : "O13370"
      }
    }, {
      "data" : {
        "id" : "2081",
        "selected" : false,
        "regular" : "dcp2",
        "shared_name" : "O13828",
        "Type" : "PomBase",
        "SUID" : 2081,
        "name" : "O13828"
      }
    }, {
      "data" : {
        "id" : "2080",
        "selected" : false,
        "regular" : "dcp1",
        "shared_name" : "Q9P805",
        "Type" : "PomBase",
        "SUID" : 2080,
        "name" : "Q9P805"
      }
    }, {
      "data" : {
        "id" : "2079",
        "selected" : false,
        "regular" : "cwf18",
        "shared_name" : "Q9UU80",
        "Type" : "",
        "SUID" : 2079,
        "name" : "Q9UU80"
      }
    }, {
      "data" : {
        "id" : "2078",
        "selected" : false,
        "regular" : "cwf19",
        "shared_name" : "Q09909",
        "Type" : "",
        "SUID" : 2078,
        "name" : "Q09909"
      }
    }, {
      "data" : {
        "id" : "2077",
        "selected" : false,
        "regular" : "cwf3",
        "shared_name" : "Q9P7R9",
        "Type" : "PomBase",
        "SUID" : 2077,
        "name" : "Q9P7R9"
      }
    }, {
      "data" : {
        "id" : "2076",
        "selected" : false,
        "regular" : "smd3",
        "shared_name" : "Q9UUC6",
        "Type" : "",
        "SUID" : 2076,
        "name" : "Q9UUC6"
      }
    }, {
      "data" : {
        "id" : "2075",
        "selected" : false,
        "regular" : "smf1",
        "shared_name" : "O59734",
        "Type" : "",
        "SUID" : 2075,
        "name" : "O59734"
      }
    }, {
      "data" : {
        "id" : "2074",
        "selected" : false,
        "regular" : "sap62",
        "shared_name" : "Q9P7L8",
        "Type" : "PomBase",
        "SUID" : 2074,
        "name" : "Q9P7L8"
      }
    }, {
      "data" : {
        "id" : "2073",
        "selected" : false,
        "regular" : "syf2",
        "shared_name" : "O59733",
        "Type" : "",
        "SUID" : 2073,
        "name" : "O59733"
      }
    }, {
      "data" : {
        "id" : "2072",
        "selected" : false,
        "regular" : "prp22",
        "shared_name" : "O42643",
        "Type" : "",
        "SUID" : 2072,
        "name" : "O42643"
      }
    }, {
      "data" : {
        "id" : "2071",
        "selected" : false,
        "regular" : "cwf21",
        "shared_name" : "O14161",
        "Type" : "",
        "SUID" : 2071,
        "name" : "O14161"
      }
    }, {
      "data" : {
        "id" : "2070",
        "selected" : false,
        "regular" : "cwf14",
        "shared_name" : "O74772",
        "Type" : "PomBase",
        "SUID" : 2070,
        "name" : "O74772"
      }
    }, {
      "data" : {
        "id" : "2069",
        "selected" : false,
        "regular" : "cwf16",
        "shared_name" : "Q9P7C5",
        "Type" : "",
        "SUID" : 2069,
        "name" : "Q9P7C5"
      }
    }, {
      "data" : {
        "id" : "2068",
        "selected" : false,
        "regular" : "cwf25",
        "shared_name" : "Q9Y805",
        "Type" : "",
        "SUID" : 2068,
        "name" : "Q9Y805"
      }
    }, {
      "data" : {
        "id" : "2067",
        "selected" : false,
        "regular" : "sap49",
        "shared_name" : "O14102",
        "Type" : "PomBase",
        "SUID" : 2067,
        "name" : "O14102"
      }
    }, {
      "data" : {
        "id" : "2066",
        "selected" : false,
        "regular" : "cut8",
        "shared_name" : "P38937",
        "Type" : "PomBase",
        "SUID" : 2066,
        "name" : "P38937"
      }
    }, {
      "data" : {
        "id" : "2065",
        "selected" : false,
        "regular" : "rpn12",
        "shared_name" : "P50524",
        "Type" : "",
        "SUID" : 2065,
        "name" : "P50524"
      }
    }, {
      "data" : {
        "id" : "2064",
        "selected" : false,
        "regular" : "rpn11",
        "shared_name" : "P41878",
        "Type" : "PomBase",
        "SUID" : 2064,
        "name" : "P41878"
      }
    }, {
      "data" : {
        "id" : "2063",
        "selected" : false,
        "regular" : "nuc2",
        "shared_name" : "P10505",
        "Type" : "PomBase",
        "SUID" : 2063,
        "name" : "P10505"
      }
    }, {
      "data" : {
        "id" : "2062",
        "selected" : false,
        "regular" : "rpb10",
        "shared_name" : "O13877",
        "Type" : "PomBase",
        "SUID" : 2062,
        "name" : "O13877"
      }
    }, {
      "data" : {
        "id" : "2061",
        "selected" : false,
        "regular" : "rpb1",
        "shared_name" : "P36594",
        "Type" : "",
        "SUID" : 2061,
        "name" : "P36594"
      }
    }, {
      "data" : {
        "id" : "2060",
        "selected" : false,
        "regular" : "sme1",
        "shared_name" : "Q9USZ3",
        "Type" : "",
        "SUID" : 2060,
        "name" : "Q9USZ3"
      }
    }, {
      "data" : {
        "id" : "2059",
        "selected" : false,
        "regular" : "prp43",
        "shared_name" : "O42945",
        "Type" : "PomBase",
        "SUID" : 2059,
        "name" : "O42945"
      }
    }, {
      "data" : {
        "id" : "2058",
        "selected" : false,
        "regular" : "prp16",
        "shared_name" : "Q9P774",
        "Type" : "PomBase",
        "SUID" : 2058,
        "name" : "Q9P774"
      }
    }, {
      "data" : {
        "id" : "2057",
        "selected" : false,
        "regular" : "prp31",
        "shared_name" : "O42904",
        "Type" : "PomBase",
        "SUID" : 2057,
        "name" : "O42904"
      }
    }, {
      "data" : {
        "id" : "2056",
        "selected" : false,
        "regular" : "pst1",
        "shared_name" : "Q09750",
        "Type" : "PomBase",
        "SUID" : 2056,
        "name" : "Q09750"
      }
    }, {
      "data" : {
        "id" : "2055",
        "selected" : false,
        "regular" : "hob3",
        "shared_name" : "Q9UUM7",
        "Type" : "PomBase",
        "SUID" : 2055,
        "name" : "Q9UUM7"
      }
    }, {
      "data" : {
        "id" : "2054",
        "selected" : false,
        "regular" : "cdc42",
        "shared_name" : "Q01112",
        "Type" : "",
        "SUID" : 2054,
        "name" : "Q01112"
      }
    }, {
      "data" : {
        "id" : "2053",
        "selected" : false,
        "regular" : "res1",
        "shared_name" : "P33520",
        "Type" : "PomBase",
        "SUID" : 2053,
        "name" : "P33520"
      }
    }, {
      "data" : {
        "id" : "2052",
        "selected" : false,
        "regular" : "cdc10",
        "shared_name" : "P01129",
        "Type" : "PomBase",
        "SUID" : 2052,
        "name" : "P01129"
      }
    }, {
      "data" : {
        "id" : "2051",
        "selected" : false,
        "regular" : "res2",
        "shared_name" : "P41412",
        "Type" : "",
        "SUID" : 2051,
        "name" : "P41412"
      }
    }, {
      "data" : {
        "id" : "2050",
        "selected" : false,
        "regular" : "slx8",
        "shared_name" : "P87176",
        "Type" : "PomBase",
        "SUID" : 2050,
        "name" : "P87176"
      }
    }, {
      "data" : {
        "id" : "2049",
        "selected" : false,
        "regular" : "rad60",
        "shared_name" : "Q9USX3",
        "Type" : "PomBase",
        "SUID" : 2049,
        "name" : "Q9USX3"
      }
    }, {
      "data" : {
        "id" : "2048",
        "selected" : false,
        "regular" : "yox1",
        "shared_name" : "P40923",
        "Type" : "PomBase",
        "SUID" : 2048,
        "name" : "P40923"
      }
    }, {
      "data" : {
        "id" : "2047",
        "selected" : false,
        "regular" : "sfh1",
        "shared_name" : "Q9USM3",
        "Type" : "PomBase",
        "SUID" : 2047,
        "name" : "Q9USM3"
      }
    }, {
      "data" : {
        "id" : "2046",
        "selected" : false,
        "regular" : "sid4",
        "shared_name" : "O60187",
        "Type" : "PomBase",
        "SUID" : 2046,
        "name" : "O60187"
      }
    }, {
      "data" : {
        "id" : "2045",
        "selected" : false,
        "regular" : "pmt3",
        "shared_name" : "O13351",
        "Type" : "PomBase",
        "SUID" : 2045,
        "name" : "O13351"
      }
    }, {
      "data" : {
        "id" : "2044",
        "selected" : false,
        "regular" : "psm1",
        "shared_name" : "O94383",
        "Type" : "PomBase",
        "SUID" : 2044,
        "name" : "O94383"
      }
    }, {
      "data" : {
        "id" : "2043",
        "selected" : false,
        "regular" : "psm3",
        "shared_name" : "O42649",
        "Type" : "PomBase",
        "SUID" : 2043,
        "name" : "O42649"
      }
    }, {
      "data" : {
        "id" : "2042",
        "selected" : false,
        "regular" : "rad21",
        "shared_name" : "P30776",
        "Type" : "",
        "SUID" : 2042,
        "name" : "P30776"
      }
    }, {
      "data" : {
        "id" : "2041",
        "selected" : false,
        "regular" : "prp1",
        "shared_name" : "Q12381",
        "Type" : "PomBase",
        "SUID" : 2041,
        "name" : "Q12381"
      }
    }, {
      "data" : {
        "id" : "2040",
        "selected" : false,
        "regular" : "pol2",
        "shared_name" : "P87154",
        "Type" : "PomBase",
        "SUID" : 2040,
        "name" : "P87154"
      }
    }, {
      "data" : {
        "id" : "2039",
        "selected" : false,
        "regular" : "brl1",
        "shared_name" : "Q1MTQ0",
        "Type" : "PomBase",
        "SUID" : 2039,
        "name" : "Q1MTQ0"
      }
    }, {
      "data" : {
        "id" : "2038",
        "selected" : false,
        "regular" : "cdc25",
        "shared_name" : "P06652",
        "Type" : "PomBase",
        "SUID" : 2038,
        "name" : "P06652"
      }
    }, {
      "data" : {
        "id" : "2037",
        "selected" : false,
        "regular" : "hus5",
        "shared_name" : "P40984",
        "Type" : "PomBase",
        "SUID" : 2037,
        "name" : "P40984"
      }
    }, {
      "data" : {
        "id" : "2036",
        "selected" : false,
        "regular" : "rad22",
        "shared_name" : "P36592",
        "Type" : "PomBase",
        "SUID" : 2036,
        "name" : "P36592"
      }
    }, {
      "data" : {
        "id" : "2035",
        "selected" : false,
        "regular" : "rpb11",
        "shared_name" : "P87123",
        "Type" : "PomBase",
        "SUID" : 2035,
        "name" : "P87123"
      }
    }, {
      "data" : {
        "id" : "2034",
        "selected" : false,
        "regular" : "cut23",
        "shared_name" : "O94556",
        "Type" : "PomBase",
        "SUID" : 2034,
        "name" : "O94556"
      }
    }, {
      "data" : {
        "id" : "2033",
        "selected" : false,
        "regular" : "red1",
        "shared_name" : "Q9UTR8",
        "Type" : "",
        "SUID" : 2033,
        "name" : "Q9UTR8"
      }
    }, {
      "data" : {
        "id" : "2032",
        "selected" : false,
        "regular" : "pot1",
        "shared_name" : "O13988",
        "Type" : "PomBase",
        "SUID" : 2032,
        "name" : "O13988"
      }
    }, {
      "data" : {
        "id" : "2031",
        "selected" : false,
        "regular" : "dss1",
        "shared_name" : "O14140",
        "Type" : "PomBase",
        "SUID" : 2031,
        "name" : "O14140"
      }
    }, {
      "data" : {
        "id" : "2030",
        "selected" : false,
        "regular" : "cdc13",
        "shared_name" : "P10815",
        "Type" : "PomBase",
        "SUID" : 2030,
        "name" : "P10815"
      }
    }, {
      "data" : {
        "id" : "2029",
        "selected" : false,
        "regular" : "rum1",
        "shared_name" : "P40380",
        "Type" : "",
        "SUID" : 2029,
        "name" : "P40380"
      }
    }, {
      "data" : {
        "id" : "2028",
        "selected" : false,
        "regular" : "swi1",
        "shared_name" : "Q9UUM2",
        "Type" : "",
        "SUID" : 2028,
        "name" : "Q9UUM2"
      }
    }, {
      "data" : {
        "id" : "2027",
        "selected" : false,
        "regular" : "hsk1",
        "shared_name" : "P50582",
        "Type" : "PomBase",
        "SUID" : 2027,
        "name" : "P50582"
      }
    }, {
      "data" : {
        "id" : "2026",
        "selected" : false,
        "regular" : "cig2",
        "shared_name" : "P36630",
        "Type" : "",
        "SUID" : 2026,
        "name" : "P36630"
      }
    }, {
      "data" : {
        "id" : "2025",
        "selected" : false,
        "regular" : "lsm3",
        "shared_name" : "Q9Y7M4",
        "Type" : "PomBase",
        "SUID" : 2025,
        "name" : "Q9Y7M4"
      }
    }, {
      "data" : {
        "id" : "2024",
        "selected" : false,
        "regular" : "rpb3",
        "shared_name" : "P37382",
        "Type" : "PomBase",
        "SUID" : 2024,
        "name" : "P37382"
      }
    }, {
      "data" : {
        "id" : "2023",
        "selected" : false,
        "regular" : "psf3",
        "shared_name" : "Q9UTC3",
        "Type" : "PomBase",
        "SUID" : 2023,
        "name" : "Q9UTC3"
      }
    }, {
      "data" : {
        "id" : "2022",
        "selected" : false,
        "regular" : "apc5",
        "shared_name" : "Q9P4W7",
        "Type" : "PomBase",
        "SUID" : 2022,
        "name" : "Q9P4W7"
      }
    }, {
      "data" : {
        "id" : "2021",
        "selected" : false,
        "regular" : "ndc80",
        "shared_name" : "Q10198",
        "Type" : "",
        "SUID" : 2021,
        "name" : "Q10198"
      }
    }, {
      "data" : {
        "id" : "2020",
        "selected" : false,
        "regular" : "cut4",
        "shared_name" : "Q9URV2",
        "Type" : "PomBase",
        "SUID" : 2020,
        "name" : "Q9URV2"
      }
    }, {
      "data" : {
        "id" : "2019",
        "selected" : false,
        "regular" : "cut9",
        "shared_name" : "P41889",
        "Type" : "PomBase",
        "SUID" : 2019,
        "name" : "P41889"
      }
    }, {
      "data" : {
        "id" : "2018",
        "selected" : false,
        "regular" : "apc10",
        "shared_name" : "O42971",
        "Type" : "PomBase",
        "SUID" : 2018,
        "name" : "O42971"
      }
    }, {
      "data" : {
        "id" : "2017",
        "selected" : false,
        "regular" : "apc2",
        "shared_name" : "Q874R3",
        "Type" : "PomBase",
        "SUID" : 2017,
        "name" : "Q874R3"
      }
    }, {
      "data" : {
        "id" : "2016",
        "selected" : false,
        "regular" : "psf1",
        "shared_name" : "Q9P7X6",
        "Type" : "PomBase",
        "SUID" : 2016,
        "name" : "Q9P7X6"
      }
    }, {
      "data" : {
        "id" : "2015",
        "selected" : false,
        "regular" : "spc24",
        "shared_name" : "Q9UST6",
        "Type" : "PomBase",
        "SUID" : 2015,
        "name" : "Q9UST6"
      }
    }, {
      "data" : {
        "id" : "2014",
        "selected" : false,
        "regular" : "spc25",
        "shared_name" : "Q10430",
        "Type" : "PomBase",
        "SUID" : 2014,
        "name" : "Q10430"
      }
    }, {
      "data" : {
        "id" : "2013",
        "selected" : false,
        "regular" : "nup211",
        "shared_name" : "O74424",
        "Type" : "PomBase",
        "SUID" : 2013,
        "name" : "O74424"
      }
    }, {
      "data" : {
        "id" : "2012",
        "selected" : false,
        "regular" : "apc14",
        "shared_name" : "O42659",
        "Type" : "",
        "SUID" : 2012,
        "name" : "O42659"
      }
    }, {
      "data" : {
        "id" : "2011",
        "selected" : false,
        "regular" : "apc15",
        "shared_name" : "O94688",
        "Type" : "",
        "SUID" : 2011,
        "name" : "O94688"
      }
    }, {
      "data" : {
        "id" : "2010",
        "selected" : false,
        "regular" : "hcn1",
        "shared_name" : "O13916",
        "Type" : "",
        "SUID" : 2010,
        "name" : "O13916"
      }
    }, {
      "data" : {
        "id" : "2009",
        "selected" : false,
        "regular" : "rpl8",
        "shared_name" : "O13672",
        "Type" : "PomBase",
        "SUID" : 2009,
        "name" : "O13672"
      }
    }, {
      "data" : {
        "id" : "2008",
        "selected" : false,
        "regular" : "sld5",
        "shared_name" : "Q9P7C8",
        "Type" : "PomBase",
        "SUID" : 2008,
        "name" : "Q9P7C8"
      }
    }, {
      "data" : {
        "id" : "2007",
        "selected" : false,
        "regular" : "abp1",
        "shared_name" : "P49777",
        "Type" : "PomBase",
        "SUID" : 2007,
        "name" : "P49777"
      }
    }, {
      "data" : {
        "id" : "2006",
        "selected" : false,
        "regular" : "cnp1",
        "shared_name" : "Q9Y812",
        "Type" : "PomBase",
        "SUID" : 2006,
        "name" : "Q9Y812"
      }
    }, {
      "data" : {
        "id" : "2005",
        "selected" : false,
        "regular" : "ekc1",
        "shared_name" : "O74511",
        "Type" : "PomBase",
        "SUID" : 2005,
        "name" : "O74511"
      }
    }, {
      "data" : {
        "id" : "2004",
        "selected" : false,
        "regular" : "orb6",
        "shared_name" : "O13310",
        "Type" : "PomBase",
        "SUID" : 2004,
        "name" : "O13310"
      }
    }, {
      "data" : {
        "id" : "2003",
        "selected" : false,
        "regular" : "mob2",
        "shared_name" : "O74558",
        "Type" : "PomBase",
        "SUID" : 2003,
        "name" : "O74558"
      }
    }, {
      "data" : {
        "id" : "2002",
        "selected" : false,
        "regular" : "scd2",
        "shared_name" : "P40996",
        "Type" : "PomBase",
        "SUID" : 2002,
        "name" : "P40996"
      }
    }, {
      "data" : {
        "id" : "2001",
        "selected" : false,
        "regular" : "shk1",
        "shared_name" : "P50527",
        "Type" : "PomBase",
        "SUID" : 2001,
        "name" : "P50527"
      }
    }, {
      "data" : {
        "id" : "2000",
        "selected" : false,
        "regular" : "ppe1",
        "shared_name" : "P36614",
        "Type" : "PomBase",
        "SUID" : 2000,
        "name" : "P36614"
      }
    }, {
      "data" : {
        "id" : "1999",
        "selected" : false,
        "regular" : "cka1",
        "shared_name" : "P40231",
        "Type" : "PomBase",
        "SUID" : 1999,
        "name" : "P40231"
      }
    }, {
      "data" : {
        "id" : "1998",
        "selected" : false,
        "regular" : "pla1",
        "shared_name" : "Q10295",
        "Type" : "PomBase",
        "SUID" : 1998,
        "name" : "Q10295"
      }
    }, {
      "data" : {
        "id" : "1997",
        "selected" : false,
        "regular" : "wsp1",
        "shared_name" : "O36027",
        "Type" : "PomBase",
        "SUID" : 1997,
        "name" : "O36027"
      }
    }, {
      "data" : {
        "id" : "1996",
        "selected" : false,
        "regular" : "vrp1",
        "shared_name" : "Q9P6R1",
        "Type" : "",
        "SUID" : 1996,
        "name" : "Q9P6R1"
      }
    }, {
      "data" : {
        "id" : "1995",
        "selected" : false,
        "regular" : "arp2",
        "shared_name" : "Q9UUJ1",
        "Type" : "",
        "SUID" : 1995,
        "name" : "Q9UUJ1"
      }
    }, {
      "data" : {
        "id" : "1994",
        "selected" : false,
        "regular" : "act2",
        "shared_name" : "P32390",
        "Type" : "",
        "SUID" : 1994,
        "name" : "P32390"
      }
    }, {
      "data" : {
        "id" : "1993",
        "selected" : false,
        "regular" : "lcf2",
        "shared_name" : "Q9P7D7",
        "Type" : "PomBase",
        "SUID" : 1993,
        "name" : "Q9P7D7"
      }
    }, {
      "data" : {
        "id" : "1992",
        "selected" : false,
        "regular" : "met14",
        "shared_name" : "Q9P7G9",
        "Type" : "Hannah list",
        "SUID" : 1992,
        "name" : "Q9P7G9"
      }
    }, {
      "data" : {
        "id" : "1991",
        "selected" : false,
        "regular" : "cys11",
        "shared_name" : "O59701",
        "Type" : "Hannah list",
        "SUID" : 1991,
        "name" : "O59701"
      }
    }, {
      "data" : {
        "id" : "1990",
        "selected" : false,
        "regular" : "pmt1",
        "shared_name" : "P40999",
        "Type" : "Hannah list",
        "SUID" : 1990,
        "name" : "P40999"
      }
    }, {
      "data" : {
        "id" : "1989",
        "selected" : false,
        "regular" : "SPBC19C2.10",
        "shared_name" : "Q9UUD0",
        "Type" : "Hannah list",
        "SUID" : 1989,
        "name" : "Q9UUD0"
      }
    }, {
      "data" : {
        "id" : "1988",
        "selected" : false,
        "regular" : "ctu2",
        "shared_name" : "Q9UUC7",
        "Type" : "Hannah list",
        "SUID" : 1988,
        "name" : "Q9UUC7"
      }
    }, {
      "data" : {
        "id" : "1987",
        "selected" : false,
        "regular" : "sbh1",
        "shared_name" : "O43002",
        "Type" : "Hannah list",
        "SUID" : 1987,
        "name" : "O43002"
      }
    }, {
      "data" : {
        "id" : "1986",
        "selected" : false,
        "regular" : "arf6",
        "shared_name" : "Q9Y7Z2",
        "Type" : "Hannah list",
        "SUID" : 1986,
        "name" : "Q9Y7Z2"
      }
    }, {
      "data" : {
        "id" : "1985",
        "selected" : false,
        "regular" : "SPAC630.10",
        "shared_name" : "Q9UUH2",
        "Type" : "Hannah list",
        "SUID" : 1985,
        "name" : "Q9UUH2"
      }
    }, {
      "data" : {
        "id" : "1984",
        "selected" : false,
        "regular" : "SPAC227.17c",
        "shared_name" : "Q9UTC2",
        "Type" : "Hannah list",
        "SUID" : 1984,
        "name" : "Q9UTC2"
      }
    }, {
      "data" : {
        "id" : "1983",
        "selected" : false,
        "regular" : "cgs1",
        "shared_name" : "P36600",
        "Type" : "Hannah list",
        "SUID" : 1983,
        "name" : "P36600"
      }
    }, {
      "data" : {
        "id" : "1982",
        "selected" : false,
        "regular" : "SPAC25B8.19c",
        "shared_name" : "Q9UTA1",
        "Type" : "Hannah list",
        "SUID" : 1982,
        "name" : "Q9UTA1"
      }
    }, {
      "data" : {
        "id" : "1981",
        "selected" : false,
        "regular" : "SPAC27D7.06",
        "shared_name" : "P78790",
        "Type" : "Hannah list",
        "SUID" : 1981,
        "name" : "P78790"
      }
    }, {
      "data" : {
        "id" : "1980",
        "selected" : false,
        "regular" : "ccr1",
        "shared_name" : "P36587",
        "Type" : "Hannah list",
        "SUID" : 1980,
        "name" : "P36587"
      }
    }, {
      "data" : {
        "id" : "1979",
        "selected" : false,
        "regular" : "SPBC25H2.15",
        "shared_name" : "P87156",
        "Type" : "Hannah list",
        "SUID" : 1979,
        "name" : "P87156"
      }
    }, {
      "data" : {
        "id" : "1978",
        "selected" : false,
        "regular" : "vps36",
        "shared_name" : "O43038",
        "Type" : "Hannah list",
        "SUID" : 1978,
        "name" : "O43038"
      }
    }, {
      "data" : {
        "id" : "1977",
        "selected" : false,
        "regular" : "SPBC16G5.07c",
        "shared_name" : "O60121",
        "Type" : "Hannah list",
        "SUID" : 1977,
        "name" : "O60121"
      }
    }, {
      "data" : {
        "id" : "1976",
        "selected" : false,
        "regular" : "cbf12",
        "shared_name" : "O74412",
        "Type" : "Hannah list",
        "SUID" : 1976,
        "name" : "O74412"
      }
    }, {
      "data" : {
        "id" : "1975",
        "selected" : false,
        "regular" : "SPCC965.06",
        "shared_name" : "O59826",
        "Type" : "Hannah list",
        "SUID" : 1975,
        "name" : "O59826"
      }
    }, {
      "data" : {
        "id" : "1974",
        "selected" : false,
        "regular" : "apl4",
        "shared_name" : "Q9UU81",
        "Type" : "Hannah list",
        "SUID" : 1974,
        "name" : "Q9UU81"
      }
    }, {
      "data" : {
        "id" : "1973",
        "selected" : false,
        "regular" : "elp3",
        "shared_name" : "O14023",
        "Type" : "Hannah list",
        "SUID" : 1973,
        "name" : "O14023"
      }
    }, {
      "data" : {
        "id" : "1972",
        "selected" : false,
        "regular" : "pi041",
        "shared_name" : "O13633",
        "Type" : "Hannah list",
        "SUID" : 1972,
        "name" : "O13633"
      }
    }, {
      "data" : {
        "id" : "1971",
        "selected" : false,
        "regular" : "elp6",
        "shared_name" : "O74385",
        "Type" : "Hannah list",
        "SUID" : 1971,
        "name" : "O74385"
      }
    }, {
      "data" : {
        "id" : "1970",
        "selected" : false,
        "regular" : "elp4",
        "shared_name" : "Q9USP1",
        "Type" : "Hannah list",
        "SUID" : 1970,
        "name" : "Q9USP1"
      }
    }, {
      "data" : {
        "id" : "1969",
        "selected" : false,
        "regular" : "kti12",
        "shared_name" : "Q9P7V4",
        "Type" : "Hannah list",
        "SUID" : 1969,
        "name" : "Q9P7V4"
      }
    }, {
      "data" : {
        "id" : "1968",
        "selected" : false,
        "regular" : "rep2",
        "shared_name" : "Q09824",
        "Type" : "Hannah list",
        "SUID" : 1968,
        "name" : "Q09824"
      }
    }, {
      "data" : {
        "id" : "1967",
        "selected" : false,
        "regular" : "SPBC18H10.07",
        "shared_name" : "O60138",
        "Type" : "Hannah list",
        "SUID" : 1967,
        "name" : "O60138"
      }
    }, {
      "data" : {
        "id" : "1966",
        "selected" : false,
        "regular" : "sft1",
        "shared_name" : "Q09730",
        "Type" : "Hannah list",
        "SUID" : 1966,
        "name" : "Q09730"
      }
    }, {
      "data" : {
        "id" : "1965",
        "selected" : false,
        "regular" : "erd1",
        "shared_name" : "Q9UTD8",
        "Type" : "Hannah list",
        "SUID" : 1965,
        "name" : "Q9UTD8"
      }
    }, {
      "data" : {
        "id" : "1964",
        "selected" : false,
        "regular" : "lsd2",
        "shared_name" : "Q10135",
        "Type" : "Hayles curved",
        "SUID" : 1964,
        "name" : "Q10135"
      }
    }, {
      "data" : {
        "id" : "1963",
        "selected" : false,
        "regular" : "mug69",
        "shared_name" : "O14193",
        "Type" : "Hayles curved",
        "SUID" : 1963,
        "name" : "O14193"
      }
    }, {
      "data" : {
        "id" : "1962",
        "selected" : false,
        "regular" : "SPAC23H3.15c",
        "shared_name" : "P78890",
        "Type" : "Hayles curved",
        "SUID" : 1962,
        "name" : "P78890"
      }
    }, {
      "data" : {
        "id" : "1961",
        "selected" : false,
        "regular" : "alm1",
        "shared_name" : "Q9UTK5",
        "Type" : "Hayles curved",
        "SUID" : 1961,
        "name" : "Q9UTK5"
      }
    }, {
      "data" : {
        "id" : "1960",
        "selected" : false,
        "regular" : "SPBC902.06",
        "shared_name" : "Q9USP7",
        "Type" : "Hayles curved",
        "SUID" : 1960,
        "name" : "Q9USP7"
      }
    }, {
      "data" : {
        "id" : "1959",
        "selected" : false,
        "regular" : "rsp1",
        "shared_name" : "O13601",
        "Type" : "Hayles curved",
        "SUID" : 1959,
        "name" : "O13601"
      }
    }, {
      "data" : {
        "id" : "1958",
        "selected" : false,
        "regular" : "ers1",
        "shared_name" : "O94717",
        "Type" : "Hayles curved",
        "SUID" : 1958,
        "name" : "O94717"
      }
    }, {
      "data" : {
        "id" : "1957",
        "selected" : false,
        "regular" : "smn1",
        "shared_name" : "Q09808",
        "Type" : "Hayles curved",
        "SUID" : 1957,
        "name" : "Q09808"
      }
    }, {
      "data" : {
        "id" : "1956",
        "selected" : false,
        "regular" : "SPAC688.07c",
        "shared_name" : "Q9P6L9",
        "Type" : "Hayles curved",
        "SUID" : 1956,
        "name" : "Q9P6L9"
      }
    }, {
      "data" : {
        "id" : "1955",
        "selected" : false,
        "regular" : "alp31",
        "shared_name" : "Q9Y703",
        "Type" : "Hayles curved",
        "SUID" : 1955,
        "name" : "Q9Y703"
      }
    }, {
      "data" : {
        "id" : "1954",
        "selected" : false,
        "regular" : "cgr1",
        "shared_name" : "Q9UTJ4",
        "Type" : "Hayles curved",
        "SUID" : 1954,
        "name" : "Q9UTJ4"
      }
    }, {
      "data" : {
        "id" : "1953",
        "selected" : false,
        "regular" : "SPAC2F3.13c",
        "shared_name" : "O14096",
        "Type" : "Hayles curved",
        "SUID" : 1953,
        "name" : "O14096"
      }
    }, {
      "data" : {
        "id" : "1952",
        "selected" : false,
        "regular" : "plp1",
        "shared_name" : "O14095",
        "Type" : "Hayles curved",
        "SUID" : 1952,
        "name" : "O14095"
      }
    }, {
      "data" : {
        "id" : "1951",
        "selected" : false,
        "regular" : "MOE1",
        "shared_name" : "Q564N4",
        "Type" : "Hayles curved",
        "SUID" : 1951,
        "name" : "Q564N4"
      }
    }, {
      "data" : {
        "id" : "1950",
        "selected" : false,
        "regular" : "moe1",
        "shared_name" : "O94236",
        "Type" : "Hayles curved",
        "SUID" : 1950,
        "name" : "O94236"
      }
    }, {
      "data" : {
        "id" : "1949",
        "selected" : false,
        "regular" : "iec1",
        "shared_name" : "Q9UTM0",
        "Type" : "Hayles curved",
        "SUID" : 1949,
        "name" : "Q9UTM0"
      }
    }, {
      "data" : {
        "id" : "1948",
        "selected" : false,
        "regular" : "pht1",
        "shared_name" : "P48003",
        "Type" : "Hayles curved",
        "SUID" : 1948,
        "name" : "P48003"
      }
    }, {
      "data" : {
        "id" : "1947",
        "selected" : false,
        "regular" : "SPBC557.05",
        "shared_name" : "Q9USS1",
        "Type" : "Hayles curved",
        "SUID" : 1947,
        "name" : "Q9USS1"
      }
    }, {
      "data" : {
        "id" : "1946",
        "selected" : false,
        "regular" : "SPBC20F10.08c",
        "shared_name" : "O42977",
        "Type" : "Hayles curved",
        "SUID" : 1946,
        "name" : "O42977"
      }
    }, {
      "data" : {
        "id" : "1945",
        "selected" : false,
        "regular" : "SPBC21C3.07c",
        "shared_name" : "Q9P7L6",
        "Type" : "Hayles curved",
        "SUID" : 1945,
        "name" : "Q9P7L6"
      }
    }, {
      "data" : {
        "id" : "1944",
        "selected" : false,
        "regular" : "sua5",
        "shared_name" : "O94530",
        "Type" : "Hayles curved",
        "SUID" : 1944,
        "name" : "O94530"
      }
    }, {
      "data" : {
        "id" : "1943",
        "selected" : false,
        "regular" : "dcr1",
        "shared_name" : "Q09884",
        "Type" : "Hayles curved",
        "SUID" : 1943,
        "name" : "Q09884"
      }
    }, {
      "data" : {
        "id" : "1942",
        "selected" : false,
        "regular" : "SPAC24C9.04",
        "shared_name" : "O13964",
        "Type" : "Hayles long branched",
        "SUID" : 1942,
        "name" : "O13964"
      }
    }, {
      "data" : {
        "id" : "1941",
        "selected" : false,
        "regular" : "rrn5",
        "shared_name" : "O14013",
        "Type" : "Hayles long branched",
        "SUID" : 1941,
        "name" : "O14013"
      }
    }, {
      "data" : {
        "id" : "1940",
        "selected" : false,
        "regular" : "acr1",
        "shared_name" : "Q10204",
        "Type" : "Hayles long branched",
        "SUID" : 1940,
        "name" : "Q10204"
      }
    }, {
      "data" : {
        "id" : "1939",
        "selected" : false,
        "regular" : "cin2",
        "shared_name" : "Q9P3T8",
        "Type" : "Hayles long branched",
        "SUID" : 1939,
        "name" : "Q9P3T8"
      }
    }, {
      "data" : {
        "id" : "1938",
        "selected" : false,
        "regular" : "pi028",
        "shared_name" : "O13619",
        "Type" : "Hayles long branched",
        "SUID" : 1938,
        "name" : "O13619"
      }
    }, {
      "data" : {
        "id" : "1937",
        "selected" : false,
        "regular" : "jmj3",
        "shared_name" : "O94691",
        "Type" : "Hayles long branched",
        "SUID" : 1937,
        "name" : "O94691"
      }
    }, {
      "data" : {
        "id" : "1936",
        "selected" : false,
        "regular" : "SPBC15D4.02",
        "shared_name" : "O74308",
        "Type" : "Hayles long branched",
        "SUID" : 1936,
        "name" : "O74308"
      }
    }, {
      "data" : {
        "id" : "1935",
        "selected" : false,
        "shared_name" : "Q9URK6",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1935,
        "name" : "Q9URK6"
      }
    }, {
      "data" : {
        "id" : "1934",
        "selected" : false,
        "regular" : "eif3m",
        "shared_name" : "Q09722",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1934,
        "name" : "Q09722"
      }
    }, {
      "data" : {
        "id" : "1933",
        "selected" : false,
        "regular" : "uba3",
        "shared_name" : "Q09765",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1933,
        "name" : "Q09765"
      }
    }, {
      "data" : {
        "id" : "1932",
        "selected" : false,
        "regular" : "prh1",
        "shared_name" : "Q03319",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1932,
        "name" : "Q03319"
      }
    }, {
      "data" : {
        "id" : "1931",
        "selected" : false,
        "regular" : "dbr1",
        "shared_name" : "O13765",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1931,
        "name" : "O13765"
      }
    }, {
      "data" : {
        "id" : "1930",
        "selected" : false,
        "regular" : "sid1",
        "shared_name" : "O14305",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1930,
        "name" : "O14305"
      }
    }, {
      "data" : {
        "id" : "1929",
        "selected" : false,
        "regular" : "pnk1",
        "shared_name" : "O13911",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1929,
        "name" : "O13911"
      }
    }, {
      "data" : {
        "id" : "1928",
        "selected" : false,
        "regular" : "SPAC18G6.09c",
        "shared_name" : "Q10108",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1928,
        "name" : "Q10108"
      }
    }, {
      "data" : {
        "id" : "1927",
        "selected" : false,
        "regular" : "trm10",
        "shared_name" : "O14214",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1927,
        "name" : "O14214"
      }
    }, {
      "data" : {
        "id" : "1926",
        "selected" : false,
        "regular" : "SPAC823.11",
        "shared_name" : "Q9P6N5",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1926,
        "name" : "Q9P6N5"
      }
    }, {
      "data" : {
        "id" : "1925",
        "selected" : false,
        "regular" : "brr6",
        "shared_name" : "Q9UT30",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1925,
        "name" : "Q9UT30"
      }
    }, {
      "data" : {
        "id" : "1924",
        "selected" : false,
        "regular" : "SPAPB1A11.04c",
        "shared_name" : "Q9HDX1",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1924,
        "name" : "Q9HDX1"
      }
    }, {
      "data" : {
        "id" : "1923",
        "selected" : false,
        "regular" : "SPAC15A10.12c",
        "shared_name" : "O13732",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1923,
        "name" : "O13732"
      }
    }, {
      "data" : {
        "id" : "1922",
        "selected" : false,
        "regular" : "uba5",
        "shared_name" : "Q9UT93",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1922,
        "name" : "Q9UT93"
      }
    }, {
      "data" : {
        "id" : "1921",
        "selected" : false,
        "regular" : "rsd1",
        "shared_name" : "O13845",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1921,
        "name" : "O13845"
      }
    }, {
      "data" : {
        "id" : "1920",
        "selected" : false,
        "regular" : "pop1",
        "shared_name" : "Q9UTA4",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1920,
        "name" : "Q9UTA4"
      }
    }, {
      "data" : {
        "id" : "1919",
        "selected" : false,
        "regular" : "mid2",
        "shared_name" : "Q9P7Y8",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1919,
        "name" : "Q9P7Y8"
      }
    }, {
      "data" : {
        "id" : "1918",
        "selected" : false,
        "regular" : "SPAC22E12.02",
        "shared_name" : "Q10355",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1918,
        "name" : "Q10355"
      }
    }, {
      "data" : {
        "id" : "1917",
        "selected" : false,
        "regular" : "SPBC106.07c",
        "shared_name" : "Q9URV4",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1917,
        "name" : "Q9URV4"
      }
    }, {
      "data" : {
        "id" : "1916",
        "selected" : false,
        "regular" : "SPBC577.10",
        "shared_name" : "Q9USQ9",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1916,
        "name" : "Q9USQ9"
      }
    }, {
      "data" : {
        "id" : "1915",
        "selected" : false,
        "regular" : "usp103",
        "shared_name" : "Q9P794",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1915,
        "name" : "Q9P794"
      }
    }, {
      "data" : {
        "id" : "1914",
        "selected" : false,
        "regular" : "stn1",
        "shared_name" : "Q0E7J7",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1914,
        "name" : "Q0E7J7"
      }
    }, {
      "data" : {
        "id" : "1913",
        "selected" : false,
        "regular" : "SPBC1306.02",
        "shared_name" : "Q9USZ0",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1913,
        "name" : "Q9USZ0"
      }
    }, {
      "data" : {
        "id" : "1912",
        "selected" : false,
        "regular" : "SPBC725.08",
        "shared_name" : "O94326",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1912,
        "name" : "O94326"
      }
    }, {
      "data" : {
        "id" : "1911",
        "selected" : false,
        "regular" : "cdc14",
        "shared_name" : "P36589",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1911,
        "name" : "P36589"
      }
    }, {
      "data" : {
        "id" : "1910",
        "selected" : false,
        "regular" : "rga5",
        "shared_name" : "O74335",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1910,
        "name" : "O74335"
      }
    }, {
      "data" : {
        "id" : "1909",
        "selected" : false,
        "regular" : "pic1",
        "shared_name" : "Q1MTN3",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1909,
        "name" : "Q1MTN3"
      }
    }, {
      "data" : {
        "id" : "1908",
        "selected" : false,
        "regular" : "brf1",
        "shared_name" : "Q9P6R0",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1908,
        "name" : "Q9P6R0"
      }
    }, {
      "data" : {
        "id" : "1907",
        "selected" : false,
        "regular" : "eif3f",
        "shared_name" : "O43060",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1907,
        "name" : "O43060"
      }
    }, {
      "data" : {
        "id" : "1906",
        "selected" : false,
        "regular" : "hap5",
        "shared_name" : "P79007",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1906,
        "name" : "P79007"
      }
    }, {
      "data" : {
        "id" : "1905",
        "selected" : false,
        "regular" : "gpd1",
        "shared_name" : "P21696",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1905,
        "name" : "P21696"
      }
    }, {
      "data" : {
        "id" : "1904",
        "selected" : false,
        "regular" : "SPBC1861.04c",
        "shared_name" : "Q9USY2",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1904,
        "name" : "Q9USY2"
      }
    }, {
      "data" : {
        "id" : "1903",
        "selected" : false,
        "regular" : "mug174",
        "shared_name" : "O74434",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1903,
        "name" : "O74434"
      }
    }, {
      "data" : {
        "id" : "1902",
        "selected" : false,
        "regular" : "cwf23",
        "shared_name" : "Q9P7C6",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1902,
        "name" : "Q9P7C6"
      }
    }, {
      "data" : {
        "id" : "1901",
        "selected" : false,
        "regular" : "SPCC16C4.19",
        "shared_name" : "O94306",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1901,
        "name" : "O94306"
      }
    }, {
      "data" : {
        "id" : "1900",
        "selected" : false,
        "regular" : "SPCP25A2.03",
        "shared_name" : "Q9URT2",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1900,
        "name" : "Q9URT2"
      }
    }, {
      "data" : {
        "id" : "1899",
        "selected" : false,
        "regular" : "spf30",
        "shared_name" : "O94519",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1899,
        "name" : "O94519"
      }
    }, {
      "data" : {
        "id" : "1898",
        "selected" : false,
        "regular" : "prp4",
        "shared_name" : "Q07538",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1898,
        "name" : "Q07538"
      }
    }, {
      "data" : {
        "id" : "1897",
        "selected" : false,
        "regular" : "cgs2",
        "shared_name" : "P36599",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1897,
        "name" : "P36599"
      }
    }, {
      "data" : {
        "id" : "1896",
        "selected" : false,
        "shared_name" : "P78913",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1896,
        "name" : "P78913"
      }
    }, {
      "data" : {
        "id" : "1895",
        "selected" : false,
        "regular" : "tif412",
        "shared_name" : "Q10055",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1895,
        "name" : "Q10055"
      }
    }, {
      "data" : {
        "id" : "1894",
        "selected" : false,
        "regular" : "cdc17",
        "shared_name" : "P12000",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1894,
        "name" : "P12000"
      }
    }, {
      "data" : {
        "id" : "1893",
        "selected" : false,
        "regular" : "SPAC1610.01",
        "shared_name" : "O13777",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1893,
        "name" : "O13777"
      }
    }, {
      "data" : {
        "id" : "1892",
        "selected" : false,
        "regular" : "sgt1",
        "shared_name" : "Q9US49",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1892,
        "name" : "Q9US49"
      }
    }, {
      "data" : {
        "id" : "1891",
        "selected" : false,
        "regular" : "msh1",
        "shared_name" : "O13921",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1891,
        "name" : "O13921"
      }
    }, {
      "data" : {
        "id" : "1890",
        "selected" : false,
        "regular" : "shg1",
        "shared_name" : "Q10321",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1890,
        "name" : "Q10321"
      }
    }, {
      "data" : {
        "id" : "1889",
        "selected" : false,
        "regular" : "ini1",
        "shared_name" : "Q9UTB8",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1889,
        "name" : "Q9UTB8"
      }
    }, {
      "data" : {
        "id" : "1888",
        "selected" : false,
        "regular" : "SPAC23H3.03c",
        "shared_name" : "O42857",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1888,
        "name" : "O42857"
      }
    }, {
      "data" : {
        "id" : "1887",
        "selected" : false,
        "regular" : "SPAC24C9.06c",
        "shared_name" : "O13966",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1887,
        "name" : "O13966"
      }
    }, {
      "data" : {
        "id" : "1886",
        "selected" : false,
        "regular" : "SPAPB1E7.01c",
        "shared_name" : "Q9C108",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1886,
        "name" : "Q9C108"
      }
    }, {
      "data" : {
        "id" : "1885",
        "selected" : false,
        "regular" : "rmi1",
        "shared_name" : "Q10160",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1885,
        "name" : "Q10160"
      }
    }, {
      "data" : {
        "id" : "1884",
        "selected" : false,
        "regular" : "ppc89",
        "shared_name" : "Q10218",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1884,
        "name" : "Q10218"
      }
    }, {
      "data" : {
        "id" : "1883",
        "selected" : false,
        "regular" : "usp108",
        "shared_name" : "Q09848",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1883,
        "name" : "Q09848"
      }
    }, {
      "data" : {
        "id" : "1882",
        "selected" : false,
        "regular" : "wos2",
        "shared_name" : "Q11118",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1882,
        "name" : "Q11118"
      }
    }, {
      "data" : {
        "id" : "1881",
        "selected" : false,
        "regular" : "rhp41",
        "shared_name" : "Q10445",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1881,
        "name" : "Q10445"
      }
    }, {
      "data" : {
        "id" : "1880",
        "selected" : false,
        "regular" : "rrn10",
        "shared_name" : "Q10360",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1880,
        "name" : "Q10360"
      }
    }, {
      "data" : {
        "id" : "1879",
        "selected" : false,
        "regular" : "etd1",
        "shared_name" : "Q9UTR4",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1879,
        "name" : "Q9UTR4"
      }
    }, {
      "data" : {
        "id" : "1878",
        "selected" : false,
        "regular" : "hpc2",
        "shared_name" : "O43083",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1878,
        "name" : "O43083"
      }
    }, {
      "data" : {
        "id" : "1877",
        "selected" : false,
        "regular" : "ubp10",
        "shared_name" : "Q9USR2",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1877,
        "name" : "Q9USR2"
      }
    }, {
      "data" : {
        "id" : "1876",
        "selected" : false,
        "regular" : "sfc9",
        "shared_name" : "O13650",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1876,
        "name" : "O13650"
      }
    }, {
      "data" : {
        "id" : "1875",
        "selected" : false,
        "regular" : "shq1",
        "shared_name" : "O43076",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1875,
        "name" : "O43076"
      }
    }, {
      "data" : {
        "id" : "1874",
        "selected" : false,
        "regular" : "SPBC2F12.12c",
        "shared_name" : "O14342",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1874,
        "name" : "O14342"
      }
    }, {
      "data" : {
        "id" : "1873",
        "selected" : false,
        "regular" : "SPBC2F12.03c",
        "shared_name" : "O14338",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1873,
        "name" : "O14338"
      }
    }, {
      "data" : {
        "id" : "1872",
        "selected" : false,
        "regular" : "npl4",
        "shared_name" : "Q9P780",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1872,
        "name" : "Q9P780"
      }
    }, {
      "data" : {
        "id" : "1871",
        "selected" : false,
        "regular" : "SPBC16H5.15",
        "shared_name" : "Q9USY8",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1871,
        "name" : "Q9USY8"
      }
    }, {
      "data" : {
        "id" : "1870",
        "selected" : false,
        "regular" : "mug164",
        "shared_name" : "O74779",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1870,
        "name" : "O74779"
      }
    }, {
      "data" : {
        "id" : "1869",
        "selected" : false,
        "regular" : "ncb2",
        "shared_name" : "O14348",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1869,
        "name" : "O14348"
      }
    }, {
      "data" : {
        "id" : "1868",
        "selected" : false,
        "regular" : "cdc7",
        "shared_name" : "P41892",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1868,
        "name" : "P41892"
      }
    }, {
      "data" : {
        "id" : "1867",
        "selected" : false,
        "shared_name" : "Q9US83",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1867,
        "name" : "Q9US83"
      }
    }, {
      "data" : {
        "id" : "1866",
        "selected" : false,
        "shared_name" : "Q9UTZ6",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1866,
        "name" : "Q9UTZ6"
      }
    }, {
      "data" : {
        "id" : "1865",
        "selected" : false,
        "regular" : "mcs4",
        "shared_name" : "P87323",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1865,
        "name" : "P87323"
      }
    }, {
      "data" : {
        "id" : "1864",
        "selected" : false,
        "regular" : "dna2",
        "shared_name" : "Q9URU2",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1864,
        "name" : "Q9URU2"
      }
    }, {
      "data" : {
        "id" : "1863",
        "selected" : false,
        "regular" : "SPBP8B7.17c",
        "shared_name" : "O94265",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1863,
        "name" : "O94265"
      }
    }, {
      "data" : {
        "id" : "1862",
        "selected" : false,
        "regular" : "mug135",
        "shared_name" : "O74876",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1862,
        "name" : "O74876"
      }
    }, {
      "data" : {
        "id" : "1861",
        "selected" : false,
        "regular" : "prp11",
        "shared_name" : "Q9P7C7",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1861,
        "name" : "Q9P7C7"
      }
    }, {
      "data" : {
        "id" : "1860",
        "selected" : false,
        "regular" : "cut1",
        "shared_name" : "P18296",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1860,
        "name" : "P18296"
      }
    }, {
      "data" : {
        "id" : "1859",
        "selected" : false,
        "regular" : "SPCC16C4.20c",
        "shared_name" : "Q9P7Z9",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1859,
        "name" : "Q9P7Z9"
      }
    }, {
      "data" : {
        "id" : "1858",
        "selected" : false,
        "regular" : "SPCC16C4.02c",
        "shared_name" : "O74447",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1858,
        "name" : "O74447"
      }
    }, {
      "data" : {
        "id" : "1857",
        "selected" : false,
        "regular" : "usp106",
        "shared_name" : "Q9USM4",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1857,
        "name" : "Q9USM4"
      }
    }, {
      "data" : {
        "id" : "1856",
        "selected" : false,
        "regular" : "ubc12",
        "shared_name" : "O74549",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1856,
        "name" : "O74549"
      }
    }, {
      "data" : {
        "id" : "1855",
        "selected" : false,
        "regular" : "utp23",
        "shared_name" : "O74862",
        "Type" : "Hayles long high penetrance",
        "SUID" : 1855,
        "name" : "O74862"
      }
    }, {
      "data" : {
        "id" : "1854",
        "selected" : false,
        "regular" : "mis4",
        "shared_name" : "Q09725",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1854,
        "name" : "Q09725"
      }
    }, {
      "data" : {
        "id" : "1853",
        "selected" : false,
        "regular" : "rdh54",
        "shared_name" : "Q09772",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1853,
        "name" : "Q09772"
      }
    }, {
      "data" : {
        "id" : "1852",
        "selected" : false,
        "regular" : "rqh1",
        "shared_name" : "Q09811",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1852,
        "name" : "Q09811"
      }
    }, {
      "data" : {
        "id" : "1851",
        "selected" : false,
        "regular" : "nth1",
        "shared_name" : "Q09907",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1851,
        "name" : "Q09907"
      }
    }, {
      "data" : {
        "id" : "1850",
        "selected" : false,
        "regular" : "pso2",
        "shared_name" : "Q10264",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1850,
        "name" : "Q10264"
      }
    }, {
      "data" : {
        "id" : "1849",
        "selected" : false,
        "shared_name" : "P78793",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1849,
        "name" : "P78793"
      }
    }, {
      "data" : {
        "id" : "1848",
        "selected" : false,
        "regular" : "mug152",
        "shared_name" : "Q10274",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1848,
        "name" : "Q10274"
      }
    }, {
      "data" : {
        "id" : "1847",
        "selected" : false,
        "shared_name" : "P78849",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1847,
        "name" : "P78849"
      }
    }, {
      "data" : {
        "id" : "1846",
        "selected" : false,
        "regular" : "SPAC15E1.05c",
        "shared_name" : "Q9UTI6",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1846,
        "name" : "Q9UTI6"
      }
    }, {
      "data" : {
        "id" : "1845",
        "selected" : false,
        "regular" : "lcb2",
        "shared_name" : "Q09925",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1845,
        "name" : "Q09925"
      }
    }, {
      "data" : {
        "id" : "1844",
        "selected" : false,
        "regular" : "hub1",
        "shared_name" : "O94650",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1844,
        "name" : "O94650"
      }
    }, {
      "data" : {
        "id" : "1843",
        "selected" : false,
        "shared_name" : "Q9UTW4",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1843,
        "name" : "Q9UTW4"
      }
    }, {
      "data" : {
        "id" : "1842",
        "selected" : false,
        "regular" : "orc4",
        "shared_name" : "Q9Y794",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1842,
        "name" : "Q9Y794"
      }
    }, {
      "data" : {
        "id" : "1841",
        "selected" : false,
        "regular" : "uba2",
        "shared_name" : "O42939",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1841,
        "name" : "O42939"
      }
    }, {
      "data" : {
        "id" : "1840",
        "selected" : false,
        "regular" : "trf1",
        "shared_name" : "Q6E434",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1840,
        "name" : "Q6E434"
      }
    }, {
      "data" : {
        "id" : "1839",
        "selected" : false,
        "regular" : "lid2",
        "shared_name" : "Q9HDV4",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1839,
        "name" : "Q9HDV4"
      }
    }, {
      "data" : {
        "id" : "1838",
        "selected" : false,
        "regular" : "orc6",
        "shared_name" : "O74796",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1838,
        "name" : "O74796"
      }
    }, {
      "data" : {
        "id" : "1837",
        "selected" : false,
        "regular" : "cnd1",
        "shared_name" : "O94679",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1837,
        "name" : "O94679"
      }
    }, {
      "data" : {
        "id" : "1836",
        "selected" : false,
        "regular" : "nem1",
        "shared_name" : "O59718",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1836,
        "name" : "O59718"
      }
    }, {
      "data" : {
        "id" : "1835",
        "selected" : false,
        "regular" : "fta3",
        "shared_name" : "O94261",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1835,
        "name" : "O94261"
      }
    }, {
      "data" : {
        "id" : "1834",
        "selected" : false,
        "regular" : "top3",
        "shared_name" : "O60126",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1834,
        "name" : "O60126"
      }
    }, {
      "data" : {
        "id" : "1833",
        "selected" : false,
        "regular" : "vph2",
        "shared_name" : "O74920",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1833,
        "name" : "O74920"
      }
    }, {
      "data" : {
        "id" : "1832",
        "selected" : false,
        "regular" : "fta7",
        "shared_name" : "O74844",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1832,
        "name" : "O74844"
      }
    }, {
      "data" : {
        "id" : "1831",
        "selected" : false,
        "regular" : "rec7",
        "shared_name" : "P36625",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1831,
        "name" : "P36625"
      }
    }, {
      "data" : {
        "id" : "1830",
        "selected" : false,
        "regular" : "SPCC70.05c",
        "shared_name" : "O74526",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1830,
        "name" : "O74526"
      }
    }, {
      "data" : {
        "id" : "1829",
        "selected" : false,
        "regular" : "ssl3",
        "shared_name" : "O94459",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1829,
        "name" : "O94459"
      }
    }, {
      "data" : {
        "id" : "1828",
        "selected" : false,
        "regular" : "knd1",
        "shared_name" : "Q9P3A8",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1828,
        "name" : "Q9P3A8"
      }
    }, {
      "data" : {
        "id" : "1827",
        "selected" : false,
        "regular" : "mal2",
        "shared_name" : "Q10290",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1827,
        "name" : "Q10290"
      }
    }, {
      "data" : {
        "id" : "1826",
        "selected" : false,
        "regular" : "fta1",
        "shared_name" : "O36024",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1826,
        "name" : "O36024"
      }
    }, {
      "data" : {
        "id" : "1825",
        "selected" : false,
        "regular" : "vht1",
        "shared_name" : "O13880",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1825,
        "name" : "O13880"
      }
    }, {
      "data" : {
        "id" : "1824",
        "selected" : false,
        "regular" : "SPAC29A4.06c",
        "shared_name" : "O14009",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1824,
        "name" : "O14009"
      }
    }, {
      "data" : {
        "id" : "1823",
        "selected" : false,
        "regular" : "aah1",
        "shared_name" : "Q9P6I7",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1823,
        "name" : "Q9P6I7"
      }
    }, {
      "data" : {
        "id" : "1822",
        "selected" : false,
        "regular" : "sfi1",
        "shared_name" : "O13652",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1822,
        "name" : "O13652"
      }
    }, {
      "data" : {
        "id" : "1821",
        "selected" : false,
        "regular" : "trs31",
        "shared_name" : "Q9P7N9",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1821,
        "name" : "Q9P7N9"
      }
    }, {
      "data" : {
        "id" : "1820",
        "selected" : false,
        "regular" : "usp109",
        "shared_name" : "O94621",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1820,
        "name" : "O94621"
      }
    }, {
      "data" : {
        "id" : "1819",
        "selected" : false,
        "regular" : "SPBC1289.14",
        "shared_name" : "Q7LKY2",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1819,
        "name" : "Q7LKY2"
      }
    }, {
      "data" : {
        "id" : "1818",
        "selected" : false,
        "regular" : "SPAC750.02c",
        "shared_name" : "Q9P3E8",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1818,
        "name" : "Q9P3E8"
      }
    }, {
      "data" : {
        "id" : "1817",
        "selected" : false,
        "regular" : "fta4",
        "shared_name" : "O94716",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1817,
        "name" : "O94716"
      }
    }, {
      "data" : {
        "id" : "1816",
        "selected" : false,
        "regular" : "cnd3",
        "shared_name" : "Q10429",
        "Type" : "Hayles long low penetrance",
        "SUID" : 1816,
        "name" : "Q10429"
      }
    }, {
      "data" : {
        "id" : "1815",
        "selected" : false,
        "regular" : "SPAC806.06c",
        "shared_name" : "Q9UT53",
        "Type" : "Hayles rounded",
        "SUID" : 1815,
        "name" : "Q9UT53"
      }
    }, {
      "data" : {
        "id" : "1814",
        "selected" : false,
        "regular" : "sen2",
        "shared_name" : "Q8TFH7",
        "Type" : "Hayles rounded",
        "SUID" : 1814,
        "name" : "Q8TFH7"
      }
    }, {
      "data" : {
        "id" : "1813",
        "selected" : false,
        "regular" : "tnr3",
        "shared_name" : "P41888",
        "Type" : "Hayles rounded",
        "SUID" : 1813,
        "name" : "P41888"
      }
    }, {
      "data" : {
        "id" : "1812",
        "selected" : false,
        "regular" : "SPAC17G8.02",
        "shared_name" : "Q10314",
        "Type" : "Hayles rounded",
        "SUID" : 1812,
        "name" : "Q10314"
      }
    }, {
      "data" : {
        "id" : "1811",
        "selected" : false,
        "regular" : "ost4",
        "shared_name" : "Q96VG2",
        "Type" : "Hayles rounded",
        "SUID" : 1811,
        "name" : "Q96VG2"
      }
    }, {
      "data" : {
        "id" : "1810",
        "selected" : false,
        "regular" : "rot1",
        "shared_name" : "O14103",
        "Type" : "Hayles rounded",
        "SUID" : 1810,
        "name" : "O14103"
      }
    }, {
      "data" : {
        "id" : "1809",
        "selected" : false,
        "regular" : "SPAC31G5.05c",
        "shared_name" : "O14105",
        "Type" : "Hayles rounded",
        "SUID" : 1809,
        "name" : "O14105"
      }
    }, {
      "data" : {
        "id" : "1808",
        "selected" : false,
        "regular" : "cwh43",
        "shared_name" : "Q9HDZ2",
        "Type" : "Hayles rounded",
        "SUID" : 1808,
        "name" : "Q9HDZ2"
      }
    }, {
      "data" : {
        "id" : "1807",
        "selected" : false,
        "regular" : "cpp1",
        "shared_name" : "O13782",
        "Type" : "Hayles rounded",
        "SUID" : 1807,
        "name" : "O13782"
      }
    }, {
      "data" : {
        "id" : "1806",
        "selected" : false,
        "regular" : "atm1",
        "shared_name" : "O14286",
        "Type" : "Hayles rounded",
        "SUID" : 1806,
        "name" : "O14286"
      }
    }, {
      "data" : {
        "id" : "1805",
        "selected" : false,
        "shared_name" : "Q9URI6",
        "Type" : "Hayles rounded",
        "SUID" : 1805,
        "name" : "Q9URI6"
      }
    }, {
      "data" : {
        "id" : "1804",
        "selected" : false,
        "regular" : "rpl25a",
        "shared_name" : "Q10330",
        "Type" : "Hayles rounded",
        "SUID" : 1804,
        "name" : "Q10330"
      }
    }, {
      "data" : {
        "id" : "1803",
        "selected" : false,
        "regular" : "pop8",
        "shared_name" : "Q7Z996",
        "Type" : "Hayles rounded",
        "SUID" : 1803,
        "name" : "Q7Z996"
      }
    }, {
      "data" : {
        "id" : "1802",
        "selected" : false,
        "regular" : "sog2",
        "shared_name" : "O94294",
        "Type" : "Hayles rounded",
        "SUID" : 1802,
        "name" : "O94294"
      }
    }, {
      "data" : {
        "id" : "1801",
        "selected" : false,
        "regular" : "adn2",
        "shared_name" : "O94619",
        "Type" : "Hayles rounded",
        "SUID" : 1801,
        "name" : "O94619"
      }
    }, {
      "data" : {
        "id" : "1800",
        "selected" : false,
        "regular" : "ero12",
        "shared_name" : "Q9Y7P1",
        "Type" : "Hayles rounded",
        "SUID" : 1800,
        "name" : "Q9Y7P1"
      }
    }, {
      "data" : {
        "id" : "1799",
        "selected" : false,
        "regular" : "gpi18",
        "shared_name" : "Q09712",
        "Type" : "Hayles rounded",
        "SUID" : 1799,
        "name" : "Q09712"
      }
    }, {
      "data" : {
        "id" : "1798",
        "selected" : false,
        "regular" : "rdr1",
        "shared_name" : "O14227",
        "Type" : "Hayles rounded",
        "SUID" : 1798,
        "name" : "O14227"
      }
    }, {
      "data" : {
        "id" : "1797",
        "selected" : false,
        "regular" : "not1",
        "shared_name" : "P87112",
        "Type" : "Hayles rounded",
        "SUID" : 1797,
        "name" : "P87112"
      }
    }, {
      "data" : {
        "id" : "1796",
        "selected" : false,
        "regular" : "ggt1",
        "shared_name" : "Q9US04",
        "Type" : "Hayles rounded",
        "SUID" : 1796,
        "name" : "Q9US04"
      }
    }, {
      "data" : {
        "id" : "1795",
        "selected" : false,
        "regular" : "SPAC17A5.13",
        "shared_name" : "O13774",
        "Type" : "Hayles rounded",
        "SUID" : 1795,
        "name" : "O13774"
      }
    }, {
      "data" : {
        "id" : "1794",
        "selected" : false,
        "regular" : "pss1",
        "shared_name" : "O59838",
        "Type" : "Hayles rounded",
        "SUID" : 1794,
        "name" : "O59838"
      }
    }, {
      "data" : {
        "id" : "1793",
        "selected" : false,
        "regular" : "SPAC607.04",
        "shared_name" : "Q9US14",
        "Type" : "Hayles rounded",
        "SUID" : 1793,
        "name" : "Q9US14"
      }
    }, {
      "data" : {
        "id" : "1792",
        "selected" : false,
        "regular" : "meu29",
        "shared_name" : "O13980",
        "Type" : "Hayles rounded",
        "SUID" : 1792,
        "name" : "O13980"
      }
    }, {
      "data" : {
        "id" : "1791",
        "selected" : false,
        "regular" : "SPAC4H3.09",
        "shared_name" : "Q10217",
        "Type" : "Hayles rounded",
        "SUID" : 1791,
        "name" : "Q10217"
      }
    }, {
      "data" : {
        "id" : "1790",
        "selected" : false,
        "regular" : "vrg4",
        "shared_name" : "Q9UTK8",
        "Type" : "Hayles rounded",
        "SUID" : 1790,
        "name" : "Q9UTK8"
      }
    }, {
      "data" : {
        "id" : "1789",
        "selected" : false,
        "regular" : "pmo25",
        "shared_name" : "Q9P7Q8",
        "Type" : "Hayles rounded",
        "SUID" : 1789,
        "name" : "Q9P7Q8"
      }
    }, {
      "data" : {
        "id" : "1788",
        "selected" : false,
        "regular" : "SPBC1198.05",
        "shared_name" : "Q9P6I5",
        "Type" : "Hayles rounded",
        "SUID" : 1788,
        "name" : "Q9P6I5"
      }
    }, {
      "data" : {
        "id" : "1787",
        "selected" : false,
        "regular" : "fol1",
        "shared_name" : "Q4LB35",
        "Type" : "Hayles rounded",
        "SUID" : 1787,
        "name" : "Q4LB35"
      }
    }, {
      "data" : {
        "id" : "1786",
        "selected" : false,
        "regular" : "SPBP23A10.06",
        "shared_name" : "Q9P7X9",
        "Type" : "Hayles rounded",
        "SUID" : 1786,
        "name" : "Q9P7X9"
      }
    }, {
      "data" : {
        "id" : "1785",
        "selected" : false,
        "regular" : "mor2",
        "shared_name" : "Q9HDV6",
        "Type" : "Hayles rounded",
        "SUID" : 1785,
        "name" : "Q9HDV6"
      }
    }, {
      "data" : {
        "id" : "1784",
        "selected" : false,
        "regular" : "mmf1",
        "shared_name" : "O43003",
        "Type" : "Hayles rounded",
        "SUID" : 1784,
        "name" : "O43003"
      }
    }, {
      "data" : {
        "id" : "1783",
        "selected" : false,
        "regular" : "SPBC31F10.10c",
        "shared_name" : "P87311",
        "Type" : "Hayles rounded",
        "SUID" : 1783,
        "name" : "P87311"
      }
    }, {
      "data" : {
        "id" : "1782",
        "selected" : false,
        "shared_name" : "Q9US82",
        "Type" : "Hayles rounded",
        "SUID" : 1782,
        "name" : "Q9US82"
      }
    }, {
      "data" : {
        "id" : "1781",
        "selected" : false,
        "regular" : "ogm4",
        "shared_name" : "O42933",
        "Type" : "Hayles rounded",
        "SUID" : 1781,
        "name" : "O42933"
      }
    }, {
      "data" : {
        "id" : "1780",
        "selected" : false,
        "regular" : "sec59",
        "shared_name" : "Q9Y7T6",
        "Type" : "Hayles rounded",
        "SUID" : 1780,
        "name" : "Q9Y7T6"
      }
    }, {
      "data" : {
        "id" : "1779",
        "selected" : false,
        "regular" : "hsp10",
        "shared_name" : "O59804",
        "Type" : "Hayles rounded",
        "SUID" : 1779,
        "name" : "O59804"
      }
    }, {
      "data" : {
        "id" : "1778",
        "selected" : false,
        "regular" : "SPCC4F11.04c",
        "shared_name" : "Q9UT67",
        "Type" : "Hayles rounded",
        "SUID" : 1778,
        "name" : "Q9UT67"
      }
    }, {
      "data" : {
        "id" : "1777",
        "selected" : false,
        "regular" : "SPAPB17E12.10c",
        "shared_name" : "Q8TFH4",
        "Type" : "Hayles skittle",
        "SUID" : 1777,
        "name" : "Q8TFH4"
      }
    }, {
      "data" : {
        "id" : "1776",
        "selected" : false,
        "regular" : "tom20",
        "shared_name" : "O14225",
        "Type" : "Hayles skittle",
        "SUID" : 1776,
        "name" : "O14225"
      }
    }, {
      "data" : {
        "id" : "1775",
        "selected" : false,
        "regular" : "SPAC343.13",
        "shared_name" : "Q9UT77",
        "Type" : "Hayles skittle",
        "SUID" : 1775,
        "name" : "Q9UT77"
      }
    }, {
      "data" : {
        "id" : "1774",
        "selected" : false,
        "regular" : "tom22",
        "shared_name" : "O13813",
        "Type" : "Hayles skittle",
        "SUID" : 1774,
        "name" : "O13813"
      }
    }, {
      "data" : {
        "id" : "1773",
        "selected" : false,
        "regular" : "mrp2",
        "shared_name" : "O42859",
        "Type" : "Hayles skittle",
        "SUID" : 1773,
        "name" : "O42859"
      }
    }, {
      "data" : {
        "id" : "1772",
        "selected" : false,
        "regular" : "SPAPB24D3.06c",
        "shared_name" : "Q9C0Y8",
        "Type" : "Hayles skittle",
        "SUID" : 1772,
        "name" : "Q9C0Y8"
      }
    }, {
      "data" : {
        "id" : "1771",
        "selected" : false,
        "regular" : "SPAC688.09",
        "shared_name" : "Q9P6L7",
        "Type" : "Hayles skittle",
        "SUID" : 1771,
        "name" : "Q9P6L7"
      }
    }, {
      "data" : {
        "id" : "1770",
        "selected" : false,
        "regular" : "msw1",
        "shared_name" : "O42875",
        "Type" : "Hayles skittle",
        "SUID" : 1770,
        "name" : "O42875"
      }
    }, {
      "data" : {
        "id" : "1769",
        "selected" : false,
        "regular" : "rpo41",
        "shared_name" : "O13993",
        "Type" : "Hayles skittle",
        "SUID" : 1769,
        "name" : "O13993"
      }
    }, {
      "data" : {
        "id" : "1768",
        "selected" : false,
        "regular" : "SPAC12B10.08c",
        "shared_name" : "Q10441",
        "Type" : "Hayles skittle",
        "SUID" : 1768,
        "name" : "Q10441"
      }
    }, {
      "data" : {
        "id" : "1767",
        "selected" : false,
        "regular" : "SPAC30C2.03",
        "shared_name" : "Q9P6K8",
        "Type" : "Hayles skittle",
        "SUID" : 1767,
        "name" : "Q9P6K8"
      }
    }, {
      "data" : {
        "id" : "1766",
        "selected" : false,
        "regular" : "mrpl25",
        "shared_name" : "Q9UUJ5",
        "Type" : "Hayles skittle",
        "SUID" : 1766,
        "name" : "Q9UUJ5"
      }
    }, {
      "data" : {
        "id" : "1765",
        "selected" : false,
        "regular" : "erv1",
        "shared_name" : "O14144",
        "Type" : "Hayles skittle",
        "SUID" : 1765,
        "name" : "O14144"
      }
    }, {
      "data" : {
        "id" : "1764",
        "selected" : false,
        "regular" : "cym1",
        "shared_name" : "O42908",
        "Type" : "Hayles skittle",
        "SUID" : 1764,
        "name" : "O42908"
      }
    }, {
      "data" : {
        "id" : "1763",
        "selected" : false,
        "regular" : "SPBC646.03",
        "shared_name" : "O94509",
        "Type" : "Hayles skittle",
        "SUID" : 1763,
        "name" : "O94509"
      }
    }, {
      "data" : {
        "id" : "1762",
        "selected" : false,
        "regular" : "pgr1",
        "shared_name" : "P78965",
        "Type" : "Hayles skittle",
        "SUID" : 1762,
        "name" : "P78965"
      }
    }, {
      "data" : {
        "id" : "1761",
        "selected" : false,
        "regular" : "tam41",
        "shared_name" : "O74339",
        "Type" : "Hayles skittle",
        "SUID" : 1761,
        "name" : "O74339"
      }
    }, {
      "data" : {
        "id" : "1760",
        "selected" : false,
        "regular" : "mrpl32",
        "shared_name" : "O94379",
        "Type" : "Hayles skittle",
        "SUID" : 1760,
        "name" : "O94379"
      }
    }, {
      "data" : {
        "id" : "1759",
        "selected" : false,
        "regular" : "SPBC1861.05",
        "shared_name" : "Q9USY1",
        "Type" : "Hayles skittle",
        "SUID" : 1759,
        "name" : "Q9USY1"
      }
    }, {
      "data" : {
        "id" : "1758",
        "selected" : false,
        "regular" : "rsm18",
        "shared_name" : "Q9USL7",
        "Type" : "Hayles skittle",
        "SUID" : 1758,
        "name" : "Q9USL7"
      }
    }, {
      "data" : {
        "id" : "1757",
        "selected" : false,
        "regular" : "SPCC24B10.04",
        "shared_name" : "Q9P7K1",
        "Type" : "Hayles skittle",
        "SUID" : 1757,
        "name" : "Q9P7K1"
      }
    }, {
      "data" : {
        "id" : "1756",
        "selected" : false,
        "regular" : "tim9",
        "shared_name" : "Q9P7K0",
        "Type" : "Hayles skittle",
        "SUID" : 1756,
        "name" : "Q9P7K0"
      }
    }, {
      "data" : {
        "id" : "1755",
        "selected" : false,
        "regular" : "SPAC806.05",
        "shared_name" : "Q9UT54",
        "Type" : "Hayles skittle",
        "SUID" : 1755,
        "name" : "Q9UT54"
      }
    }, {
      "data" : {
        "id" : "1754",
        "selected" : false,
        "regular" : "oct1",
        "shared_name" : "Q10415",
        "Type" : "Hayles skittle",
        "SUID" : 1754,
        "name" : "Q10415"
      }
    }, {
      "data" : {
        "id" : "1753",
        "selected" : false,
        "regular" : "SPAC22A12.08c",
        "shared_name" : "O13899",
        "Type" : "Hayles skittle",
        "SUID" : 1753,
        "name" : "O13899"
      }
    }, {
      "data" : {
        "id" : "1752",
        "selected" : false,
        "regular" : "SPAPB17E12.09",
        "shared_name" : "Q8TFH5",
        "Type" : "Hayles skittle",
        "SUID" : 1752,
        "name" : "Q8TFH5"
      }
    }, {
      "data" : {
        "id" : "1751",
        "selected" : false,
        "regular" : "SPAC3A12.02",
        "shared_name" : "P87118",
        "Type" : "Hayles skittle",
        "SUID" : 1751,
        "name" : "P87118"
      }
    }, {
      "data" : {
        "id" : "1750",
        "selected" : false,
        "regular" : "SPAC23H4.04",
        "shared_name" : "O13947",
        "Type" : "Hayles skittle",
        "SUID" : 1750,
        "name" : "O13947"
      }
    }, {
      "data" : {
        "id" : "1749",
        "selected" : false,
        "regular" : "pam18",
        "shared_name" : "Q9UT37",
        "Type" : "Hayles skittle",
        "SUID" : 1749,
        "name" : "Q9UT37"
      }
    }, {
      "data" : {
        "id" : "1748",
        "selected" : false,
        "regular" : "mtf1",
        "shared_name" : "Q9US51",
        "Type" : "Hayles skittle",
        "SUID" : 1748,
        "name" : "Q9US51"
      }
    }, {
      "data" : {
        "id" : "1747",
        "selected" : false,
        "regular" : "rgg8",
        "shared_name" : "O14106",
        "Type" : "Hayles skittle",
        "SUID" : 1747,
        "name" : "O14106"
      }
    }, {
      "data" : {
        "id" : "1746",
        "selected" : false,
        "regular" : "SPAC24C9.09",
        "shared_name" : "O13969",
        "Type" : "Hayles skittle",
        "SUID" : 1746,
        "name" : "O13969"
      }
    }, {
      "data" : {
        "id" : "1745",
        "selected" : false,
        "regular" : "jac1",
        "shared_name" : "Q9UTL6",
        "Type" : "Hayles skittle",
        "SUID" : 1745,
        "name" : "Q9UTL6"
      }
    }, {
      "data" : {
        "id" : "1744",
        "selected" : false,
        "regular" : "SPAP8A3.10",
        "shared_name" : "Q9UT07",
        "Type" : "Hayles skittle",
        "SUID" : 1744,
        "name" : "Q9UT07"
      }
    }, {
      "data" : {
        "id" : "1743",
        "selected" : false,
        "regular" : "SPAP8A3.11c",
        "shared_name" : "Q9UT06",
        "Type" : "Hayles skittle",
        "SUID" : 1743,
        "name" : "Q9UT06"
      }
    }, {
      "data" : {
        "id" : "1742",
        "selected" : false,
        "regular" : "SPBC119.18",
        "shared_name" : "Q96VG1",
        "Type" : "Hayles skittle",
        "SUID" : 1742,
        "name" : "Q96VG1"
      }
    }, {
      "data" : {
        "id" : "1741",
        "selected" : false,
        "regular" : "trz2",
        "shared_name" : "P87168",
        "Type" : "Hayles skittle",
        "SUID" : 1741,
        "name" : "P87168"
      }
    }, {
      "data" : {
        "id" : "1740",
        "selected" : false,
        "regular" : "tim50",
        "shared_name" : "O13636",
        "Type" : "Hayles skittle",
        "SUID" : 1740,
        "name" : "O13636"
      }
    }, {
      "data" : {
        "id" : "1739",
        "selected" : false,
        "regular" : "SPBC83.06c",
        "shared_name" : "O94690",
        "Type" : "Hayles skittle",
        "SUID" : 1739,
        "name" : "O94690"
      }
    }, {
      "data" : {
        "id" : "1738",
        "selected" : false,
        "regular" : "SPBC609.01",
        "shared_name" : "O94525",
        "Type" : "Hayles skittle",
        "SUID" : 1738,
        "name" : "O94525"
      }
    }, {
      "data" : {
        "id" : "1737",
        "selected" : false,
        "regular" : "SPBC19F8.05",
        "shared_name" : "O60169",
        "Type" : "Hayles skittle",
        "SUID" : 1737,
        "name" : "O60169"
      }
    }, {
      "data" : {
        "id" : "1736",
        "selected" : false,
        "regular" : "tim22",
        "shared_name" : "P87146",
        "Type" : "Hayles skittle",
        "SUID" : 1736,
        "name" : "P87146"
      }
    }, {
      "data" : {
        "id" : "1735",
        "selected" : false,
        "regular" : "isd11",
        "shared_name" : "O60068",
        "Type" : "Hayles skittle",
        "SUID" : 1735,
        "name" : "O60068"
      }
    }, {
      "data" : {
        "id" : "1734",
        "selected" : false,
        "regular" : "tim54",
        "shared_name" : "O94624",
        "Type" : "Hayles skittle",
        "SUID" : 1734,
        "name" : "O94624"
      }
    }, {
      "data" : {
        "id" : "1733",
        "selected" : false,
        "regular" : "SPCC1682.09c",
        "shared_name" : "O74439",
        "Type" : "Hayles skittle",
        "SUID" : 1733,
        "name" : "O74439"
      }
    }, {
      "data" : {
        "id" : "1732",
        "selected" : false,
        "regular" : "SPCC2H8.04",
        "shared_name" : "Q9Y7R1",
        "Type" : "Hayles skittle",
        "SUID" : 1732,
        "name" : "Q9Y7R1"
      }
    }, {
      "data" : {
        "id" : "1731",
        "selected" : false,
        "regular" : "coq10",
        "shared_name" : "Q9USM9",
        "Type" : "Hayles skittle",
        "SUID" : 1731,
        "name" : "Q9USM9"
      }
    }, {
      "data" : {
        "id" : "1730",
        "selected" : false,
        "regular" : "SPCC777.11",
        "shared_name" : "O74550",
        "Type" : "Hayles skittle",
        "SUID" : 1730,
        "name" : "O74550"
      }
    }, {
      "data" : {
        "id" : "1729",
        "selected" : false,
        "regular" : "mrpl22",
        "shared_name" : "O74464",
        "Type" : "Hayles skittle",
        "SUID" : 1729,
        "name" : "O74464"
      }
    }, {
      "data" : {
        "id" : "1728",
        "selected" : false,
        "regular" : "msy1",
        "shared_name" : "O74890",
        "Type" : "Hayles skittle",
        "SUID" : 1728,
        "name" : "O74890"
      }
    }, {
      "data" : {
        "id" : "1727",
        "selected" : false,
        "regular" : "mrpl33",
        "shared_name" : "O59856",
        "Type" : "Hayles skittle",
        "SUID" : 1727,
        "name" : "O59856"
      }
    }, {
      "data" : {
        "id" : "1726",
        "selected" : false,
        "regular" : "SPAC4F10.03c",
        "shared_name" : "O36015",
        "Type" : "Hayles small",
        "SUID" : 1726,
        "name" : "O36015"
      }
    }, {
      "data" : {
        "id" : "1725",
        "selected" : false,
        "regular" : "pyp1",
        "shared_name" : "P27574",
        "Type" : "Hayles small",
        "SUID" : 1725,
        "name" : "P27574"
      }
    }, {
      "data" : {
        "id" : "1724",
        "selected" : false,
        "regular" : "arh1",
        "shared_name" : "O59710",
        "Type" : "Hayles small",
        "SUID" : 1724,
        "name" : "O59710"
      }
    }, {
      "data" : {
        "id" : "1723",
        "selected" : false,
        "regular" : "rpr2",
        "shared_name" : "Q9Y813",
        "Type" : "Hayles small",
        "SUID" : 1723,
        "name" : "Q9Y813"
      }
    }, {
      "data" : {
        "id" : "1722",
        "selected" : false,
        "regular" : "pop7",
        "shared_name" : "O94251",
        "Type" : "Hayles small",
        "SUID" : 1722,
        "name" : "O94251"
      }
    }, {
      "data" : {
        "id" : "1721",
        "selected" : false,
        "regular" : "sen54",
        "shared_name" : "O74908",
        "Type" : "Hayles small",
        "SUID" : 1721,
        "name" : "O74908"
      }
    }, {
      "data" : {
        "id" : "1720",
        "selected" : false,
        "regular" : "pop3",
        "shared_name" : "O74450",
        "Type" : "Hayles small",
        "SUID" : 1720,
        "name" : "O74450"
      }
    }, {
      "data" : {
        "id" : "1719",
        "selected" : false,
        "regular" : "SPCC18.17c",
        "shared_name" : "O74867",
        "Type" : "Hayles small",
        "SUID" : 1719,
        "name" : "O74867"
      }
    }, {
      "data" : {
        "id" : "1718",
        "selected" : false,
        "regular" : "SPAC1F12.08",
        "shared_name" : "Q10350",
        "Type" : "Hayles small",
        "SUID" : 1718,
        "name" : "Q10350"
      }
    }, {
      "data" : {
        "id" : "1717",
        "selected" : false,
        "regular" : "dml1",
        "shared_name" : "Q9P6K5",
        "Type" : "Hayles small",
        "SUID" : 1717,
        "name" : "Q9P6K5"
      }
    }, {
      "data" : {
        "id" : "1716",
        "selected" : false,
        "regular" : "sen34",
        "shared_name" : "O60156",
        "Type" : "Hayles small",
        "SUID" : 1716,
        "name" : "O60156"
      }
    }, {
      "data" : {
        "id" : "1715",
        "selected" : false,
        "regular" : "SPBC1703.01c",
        "shared_name" : "Q9P7W9",
        "Type" : "Hayles small",
        "SUID" : 1715,
        "name" : "Q9P7W9"
      }
    }, {
      "data" : {
        "id" : "1714",
        "selected" : false,
        "regular" : "SPCC830.09c",
        "shared_name" : "Q9UU90",
        "Type" : "Hayles small",
        "SUID" : 1714,
        "name" : "Q9UU90"
      }
    }, {
      "data" : {
        "id" : "1713",
        "selected" : false,
        "regular" : "fta2",
        "shared_name" : "Q9US26",
        "Type" : "Hayles stubby",
        "SUID" : 1713,
        "name" : "Q9US26"
      }
    }, {
      "data" : {
        "id" : "1712",
        "selected" : false,
        "regular" : "alg3",
        "shared_name" : "Q9Y7I4",
        "Type" : "Hayles stubby",
        "SUID" : 1712,
        "name" : "Q9Y7I4"
      }
    }, {
      "data" : {
        "id" : "1711",
        "selected" : false,
        "regular" : "omh6",
        "shared_name" : "Q9P4X2",
        "Type" : "Hayles stubby",
        "SUID" : 1711,
        "name" : "Q9P4X2"
      }
    }, {
      "data" : {
        "id" : "1710",
        "selected" : false,
        "regular" : "spc2",
        "shared_name" : "Q9UTQ9",
        "Type" : "Hayles stubby",
        "SUID" : 1710,
        "name" : "Q9UTQ9"
      }
    }, {
      "data" : {
        "id" : "1709",
        "selected" : false,
        "regular" : "SPAC1039.11c",
        "shared_name" : "Q9URX4",
        "Type" : "Hayles stubby",
        "SUID" : 1709,
        "name" : "Q9URX4"
      }
    }, {
      "data" : {
        "id" : "1708",
        "selected" : false,
        "regular" : "rga6",
        "shared_name" : "O43027",
        "Type" : "Hayles stubby",
        "SUID" : 1708,
        "name" : "O43027"
      }
    }, {
      "data" : {
        "id" : "1707",
        "selected" : false,
        "regular" : "mpr1",
        "shared_name" : "O94321",
        "Type" : "Hayles stubby",
        "SUID" : 1707,
        "name" : "O94321"
      }
    }, {
      "data" : {
        "id" : "1706",
        "selected" : false,
        "regular" : "uge1",
        "shared_name" : "Q9Y7X5",
        "Type" : "Hayles stubby",
        "SUID" : 1706,
        "name" : "Q9Y7X5"
      }
    }, {
      "data" : {
        "id" : "1705",
        "selected" : false,
        "regular" : "alg5",
        "shared_name" : "O60061",
        "Type" : "Hayles stubby",
        "SUID" : 1705,
        "name" : "O60061"
      }
    }, {
      "data" : {
        "id" : "1704",
        "selected" : false,
        "regular" : "efr3",
        "shared_name" : "O59817",
        "Type" : "Hayles stubby",
        "SUID" : 1704,
        "name" : "O59817"
      }
    }, {
      "data" : {
        "id" : "1703",
        "selected" : false,
        "regular" : "asl1",
        "shared_name" : "Q09788",
        "Type" : "Hayles stubby",
        "SUID" : 1703,
        "name" : "Q09788"
      }
    }, {
      "data" : {
        "id" : "1702",
        "selected" : false,
        "regular" : "SPAC1F5.05c",
        "shared_name" : "Q10060",
        "Type" : "Hayles stubby",
        "SUID" : 1702,
        "name" : "Q10060"
      }
    }, {
      "data" : {
        "id" : "1701",
        "selected" : false,
        "regular" : "vps45",
        "shared_name" : "Q09805",
        "Type" : "Hayles stubby",
        "SUID" : 1701,
        "name" : "Q09805"
      }
    }, {
      "data" : {
        "id" : "1700",
        "selected" : false,
        "regular" : "eif3h",
        "shared_name" : "Q9UT48",
        "Type" : "Hayles stubby",
        "SUID" : 1700,
        "name" : "Q9UT48"
      }
    }, {
      "data" : {
        "id" : "1699",
        "selected" : false,
        "regular" : "cal1",
        "shared_name" : "P36581",
        "Type" : "Hayles stubby",
        "SUID" : 1699,
        "name" : "P36581"
      }
    }, {
      "data" : {
        "id" : "1698",
        "selected" : false,
        "regular" : "SPAPB1E7.04c",
        "shared_name" : "Q9C105",
        "Type" : "Hayles stubby",
        "SUID" : 1698,
        "name" : "Q9C105"
      }
    }, {
      "data" : {
        "id" : "1697",
        "selected" : false,
        "regular" : "sft2",
        "shared_name" : "Q9P6K1",
        "Type" : "Hayles stubby",
        "SUID" : 1697,
        "name" : "Q9P6K1"
      }
    }, {
      "data" : {
        "id" : "1696",
        "selected" : false,
        "regular" : "alg6",
        "shared_name" : "O43053",
        "Type" : "Hayles stubby",
        "SUID" : 1696,
        "name" : "O43053"
      }
    }, {
      "data" : {
        "id" : "1695",
        "selected" : false,
        "regular" : "aah3",
        "shared_name" : "Q9Y7S9",
        "Type" : "Hayles stubby",
        "SUID" : 1695,
        "name" : "Q9Y7S9"
      }
    }, {
      "data" : {
        "id" : "1694",
        "selected" : false,
        "regular" : "cuf1",
        "shared_name" : "Q09728",
        "Type" : "PomBase",
        "SUID" : 1694,
        "name" : "Q09728"
      }
    }, {
      "data" : {
        "id" : "1693",
        "selected" : false,
        "regular" : "SPAC2F7.07c",
        "shared_name" : "Q09698",
        "Type" : "PomBase",
        "SUID" : 1693,
        "name" : "Q09698"
      }
    }, {
      "data" : {
        "id" : "1692",
        "selected" : false,
        "regular" : "SPAC3H8.09c",
        "shared_name" : "Q10145",
        "Type" : "PomBase",
        "SUID" : 1692,
        "name" : "Q10145"
      }
    }, {
      "data" : {
        "id" : "1691",
        "selected" : false,
        "regular" : "upf1",
        "shared_name" : "Q09820",
        "Type" : "PomBase",
        "SUID" : 1691,
        "name" : "Q09820"
      }
    }, {
      "data" : {
        "id" : "1690",
        "selected" : false,
        "regular" : "swd1",
        "shared_name" : "O42858",
        "Type" : "PomBase",
        "SUID" : 1690,
        "name" : "O42858"
      }
    }, {
      "data" : {
        "id" : "1689",
        "selected" : false,
        "regular" : "did4",
        "shared_name" : "O14177",
        "Type" : "PomBase",
        "SUID" : 1689,
        "name" : "O14177"
      }
    }, {
      "data" : {
        "id" : "1688",
        "selected" : false,
        "regular" : "SPAC328.04",
        "shared_name" : "Q9P3U2",
        "Type" : "PomBase",
        "SUID" : 1688,
        "name" : "Q9P3U2"
      }
    }, {
      "data" : {
        "id" : "1687",
        "selected" : false,
        "regular" : "csx1",
        "shared_name" : "O13759",
        "Type" : "PomBase",
        "SUID" : 1687,
        "name" : "O13759"
      }
    }, {
      "data" : {
        "id" : "1686",
        "selected" : false,
        "regular" : "rrd1",
        "shared_name" : "O36016",
        "Type" : "PomBase",
        "SUID" : 1686,
        "name" : "O36016"
      }
    }, {
      "data" : {
        "id" : "1685",
        "selected" : false,
        "regular" : "rps10b",
        "shared_name" : "O13614",
        "Type" : "PomBase",
        "SUID" : 1685,
        "name" : "O13614"
      }
    }, {
      "data" : {
        "id" : "1684",
        "selected" : false,
        "regular" : "pep3",
        "shared_name" : "O74925",
        "Type" : "PomBase",
        "SUID" : 1684,
        "name" : "O74925"
      }
    }, {
      "data" : {
        "id" : "1683",
        "selected" : false,
        "regular" : "SPAC664.03",
        "shared_name" : "Q9US06",
        "Type" : "PomBase",
        "SUID" : 1683,
        "name" : "Q9US06"
      }
    }, {
      "data" : {
        "id" : "1682",
        "selected" : false,
        "regular" : "pit1",
        "shared_name" : "O14132",
        "Type" : "PomBase",
        "SUID" : 1682,
        "name" : "O14132"
      }
    }, {
      "data" : {
        "id" : "1681",
        "selected" : false,
        "regular" : "ubi1",
        "shared_name" : "P0CH06",
        "Type" : "PomBase",
        "SUID" : 1681,
        "name" : "P0CH06"
      }
    }, {
      "data" : {
        "id" : "1680",
        "selected" : false,
        "regular" : "ubi2",
        "shared_name" : "P0CH07",
        "Type" : "PomBase",
        "SUID" : 1680,
        "name" : "P0CH07"
      }
    }, {
      "data" : {
        "id" : "1679",
        "selected" : false,
        "regular" : "arp42",
        "shared_name" : "Q09849",
        "Type" : "PomBase",
        "SUID" : 1679,
        "name" : "Q09849"
      }
    }, {
      "data" : {
        "id" : "1678",
        "selected" : false,
        "regular" : "rsc4",
        "shared_name" : "Q09948",
        "Type" : "PomBase",
        "SUID" : 1678,
        "name" : "Q09948"
      }
    }, {
      "data" : {
        "id" : "1677",
        "selected" : false,
        "regular" : "sce3",
        "shared_name" : "O14369",
        "Type" : "PomBase",
        "SUID" : 1677,
        "name" : "O14369"
      }
    }, {
      "data" : {
        "id" : "1676",
        "selected" : false,
        "regular" : "SPBC23G7.06c",
        "shared_name" : "O94464",
        "Type" : "PomBase",
        "SUID" : 1676,
        "name" : "O94464"
      }
    }, {
      "data" : {
        "id" : "1675",
        "selected" : false,
        "regular" : "sec232",
        "shared_name" : "O94672",
        "Type" : "PomBase",
        "SUID" : 1675,
        "name" : "O94672"
      }
    }, {
      "data" : {
        "id" : "1674",
        "selected" : false,
        "regular" : "ria1",
        "shared_name" : "O74945",
        "Type" : "PomBase",
        "SUID" : 1674,
        "name" : "O74945"
      }
    }, {
      "data" : {
        "id" : "1673",
        "selected" : false,
        "regular" : "dph3",
        "shared_name" : "Q9UT33",
        "Type" : "PomBase",
        "SUID" : 1673,
        "name" : "Q9UT33"
      }
    }, {
      "data" : {
        "id" : "1672",
        "selected" : false,
        "regular" : "med18",
        "shared_name" : "O14198",
        "Type" : "PomBase",
        "SUID" : 1672,
        "name" : "O14198"
      }
    }, {
      "data" : {
        "id" : "1671",
        "selected" : false,
        "regular" : "med20",
        "shared_name" : "Q10317",
        "Type" : "PomBase",
        "SUID" : 1671,
        "name" : "Q10317"
      }
    }, {
      "data" : {
        "id" : "1670",
        "selected" : false,
        "regular" : "SPAC3H8.05c",
        "shared_name" : "Q10141",
        "Type" : "PomBase",
        "SUID" : 1670,
        "name" : "Q10141"
      }
    }, {
      "data" : {
        "id" : "1669",
        "selected" : false,
        "regular" : "SPAC31G5.19",
        "shared_name" : "O14114",
        "Type" : "PomBase",
        "SUID" : 1669,
        "name" : "O14114"
      }
    }, {
      "data" : {
        "id" : "1668",
        "selected" : false,
        "regular" : "sin1+",
        "shared_name" : "Q8X1T1",
        "Type" : "PomBase",
        "SUID" : 1668,
        "name" : "Q8X1T1"
      }
    }, {
      "data" : {
        "id" : "1667",
        "selected" : false,
        "regular" : "rtx2",
        "shared_name" : "O94355",
        "Type" : "PomBase",
        "SUID" : 1667,
        "name" : "O94355"
      }
    }, {
      "data" : {
        "id" : "1666",
        "selected" : false,
        "regular" : "wis1",
        "shared_name" : "P33886",
        "Type" : "PomBase",
        "SUID" : 1666,
        "name" : "P33886"
      }
    }, {
      "data" : {
        "id" : "1665",
        "selected" : false,
        "regular" : "SPCC1450.03",
        "shared_name" : "Q9Y7N1",
        "Type" : "PomBase",
        "SUID" : 1665,
        "name" : "Q9Y7N1"
      }
    }, {
      "data" : {
        "id" : "1664",
        "selected" : false,
        "regular" : "tup12",
        "shared_name" : "Q9UUG8",
        "Type" : "PomBase",
        "SUID" : 1664,
        "name" : "Q9UUG8"
      }
    }, {
      "data" : {
        "id" : "1663",
        "selected" : false,
        "regular" : "SPAC16C9.05",
        "shared_name" : "Q09819",
        "Type" : "PomBase",
        "SUID" : 1663,
        "name" : "Q09819"
      }
    }, {
      "data" : {
        "id" : "1662",
        "selected" : false,
        "regular" : "SPAC23A1.16c",
        "shared_name" : "O42853",
        "Type" : "PomBase",
        "SUID" : 1662,
        "name" : "O42853"
      }
    }, {
      "data" : {
        "id" : "1661",
        "selected" : false,
        "regular" : "dep1",
        "shared_name" : "Q9P7M1",
        "Type" : "PomBase",
        "SUID" : 1661,
        "name" : "Q9P7M1"
      }
    }, {
      "data" : {
        "id" : "1660",
        "selected" : false,
        "regular" : "spp1",
        "shared_name" : "O74508",
        "Type" : "PomBase",
        "SUID" : 1660,
        "name" : "O74508"
      }
    }, {
      "data" : {
        "id" : "1659",
        "selected" : false,
        "regular" : "set1",
        "shared_name" : "Q9Y7R4",
        "Type" : "PomBase",
        "SUID" : 1659,
        "name" : "Q9Y7R4"
      }
    }, {
      "data" : {
        "id" : "1658",
        "selected" : false,
        "regular" : "ccq1",
        "shared_name" : "Q10432",
        "Type" : "PomBase",
        "SUID" : 1658,
        "name" : "Q10432"
      }
    }, {
      "data" : {
        "id" : "1657",
        "selected" : false,
        "regular" : "sal3",
        "shared_name" : "O74476",
        "Type" : "PomBase",
        "SUID" : 1657,
        "name" : "O74476"
      }
    }, {
      "data" : {
        "id" : "1656",
        "selected" : false,
        "regular" : "rrd2",
        "shared_name" : "Q9P7H4",
        "Type" : "PomBase",
        "SUID" : 1656,
        "name" : "Q9P7H4"
      }
    }, {
      "data" : {
        "id" : "1655",
        "selected" : false,
        "regular" : "vps16",
        "shared_name" : "Q9UT38",
        "Type" : "PomBase",
        "SUID" : 1655,
        "name" : "Q9UT38"
      }
    }, {
      "data" : {
        "id" : "1654",
        "selected" : false,
        "regular" : "efc25",
        "shared_name" : "Q9USU1",
        "Type" : "PomBase",
        "SUID" : 1654,
        "name" : "Q9USU1"
      }
    }, {
      "data" : {
        "id" : "1653",
        "selected" : false,
        "regular" : "svf1",
        "shared_name" : "Q09885",
        "Type" : "PomBase",
        "SUID" : 1653,
        "name" : "Q09885"
      }
    }, {
      "data" : {
        "id" : "1652",
        "selected" : false,
        "regular" : "gpa2",
        "shared_name" : "Q04665",
        "Type" : "PomBase",
        "SUID" : 1652,
        "name" : "Q04665"
      }
    }, {
      "data" : {
        "id" : "1651",
        "selected" : false,
        "regular" : "pub1",
        "shared_name" : "Q92462",
        "Type" : "PomBase",
        "SUID" : 1651,
        "name" : "Q92462"
      }
    }, {
      "data" : {
        "id" : "1650",
        "selected" : false,
        "regular" : "SPAC10F6.08c",
        "shared_name" : "O42648",
        "Type" : "PomBase",
        "SUID" : 1650,
        "name" : "O42648"
      }
    }, {
      "data" : {
        "id" : "1649",
        "selected" : false,
        "regular" : "SPAC22H10.11c",
        "shared_name" : "Q10304",
        "Type" : "PomBase",
        "SUID" : 1649,
        "name" : "Q10304"
      }
    }, {
      "data" : {
        "id" : "1648",
        "selected" : false,
        "regular" : "cns1",
        "shared_name" : "O13754",
        "Type" : "PomBase",
        "SUID" : 1648,
        "name" : "O13754"
      }
    }, {
      "data" : {
        "id" : "1647",
        "selected" : false,
        "regular" : "spt6",
        "shared_name" : "Q09915",
        "Type" : "PomBase",
        "SUID" : 1647,
        "name" : "Q09915"
      }
    }, {
      "data" : {
        "id" : "1646",
        "selected" : false,
        "regular" : "swr1",
        "shared_name" : "O13682",
        "Type" : "PomBase",
        "SUID" : 1646,
        "name" : "O13682"
      }
    }, {
      "data" : {
        "id" : "1645",
        "selected" : false,
        "regular" : "swc2",
        "shared_name" : "Q9P790",
        "Type" : "PomBase",
        "SUID" : 1645,
        "name" : "Q9P790"
      }
    }, {
      "data" : {
        "id" : "1644",
        "selected" : false,
        "regular" : "mlo3",
        "shared_name" : "Q09330",
        "Type" : "PomBase",
        "SUID" : 1644,
        "name" : "Q09330"
      }
    }, {
      "data" : {
        "id" : "1643",
        "selected" : false,
        "regular" : "alp4",
        "shared_name" : "Q9Y705",
        "Type" : "PomBase",
        "SUID" : 1643,
        "name" : "Q9Y705"
      }
    }, {
      "data" : {
        "id" : "1642",
        "selected" : false,
        "regular" : "SPCC306.02c",
        "shared_name" : "Q9UUN5",
        "Type" : "PomBase",
        "SUID" : 1642,
        "name" : "Q9UUN5"
      }
    }, {
      "data" : {
        "id" : "1641",
        "selected" : false,
        "regular" : "arp6",
        "shared_name" : "O94241",
        "Type" : "PomBase",
        "SUID" : 1641,
        "name" : "O94241"
      }
    }, {
      "data" : {
        "id" : "1640",
        "selected" : false,
        "regular" : "SPAC3H8.07c",
        "shared_name" : "Q10143",
        "Type" : "PomBase",
        "SUID" : 1640,
        "name" : "Q10143"
      }
    }, {
      "data" : {
        "id" : "1639",
        "selected" : false,
        "regular" : "alp11",
        "shared_name" : "Q10235",
        "Type" : "PomBase",
        "SUID" : 1639,
        "name" : "Q10235"
      }
    }, {
      "data" : {
        "id" : "1638",
        "selected" : false,
        "regular" : "SPBC9B6.07",
        "shared_name" : "Q9Y7M6",
        "Type" : "PomBase",
        "SUID" : 1638,
        "name" : "Q9Y7M6"
      }
    }, {
      "data" : {
        "id" : "1637",
        "selected" : false,
        "regular" : "vps71",
        "shared_name" : "O59669",
        "Type" : "PomBase",
        "SUID" : 1637,
        "name" : "O59669"
      }
    }, {
      "data" : {
        "id" : "1636",
        "selected" : false,
        "regular" : "med4",
        "shared_name" : "Q9Y821",
        "Type" : "PomBase",
        "SUID" : 1636,
        "name" : "Q9Y821"
      }
    }, {
      "data" : {
        "id" : "1635",
        "selected" : false,
        "regular" : "par1",
        "shared_name" : "Q10428",
        "Type" : "PomBase",
        "SUID" : 1635,
        "name" : "Q10428"
      }
    }, {
      "data" : {
        "id" : "1634",
        "selected" : false,
        "regular" : "mbo1",
        "shared_name" : "O94488",
        "Type" : "PomBase",
        "SUID" : 1634,
        "name" : "O94488"
      }
    }, {
      "data" : {
        "id" : "1633",
        "selected" : false,
        "regular" : "med22",
        "shared_name" : "O14010",
        "Type" : "PomBase",
        "SUID" : 1633,
        "name" : "O14010"
      }
    }, {
      "data" : {
        "id" : "1632",
        "selected" : false,
        "regular" : "arm1",
        "shared_name" : "Q9Y809",
        "Type" : "PomBase",
        "SUID" : 1632,
        "name" : "Q9Y809"
      }
    }, {
      "data" : {
        "id" : "1631",
        "selected" : false,
        "regular" : "bgs1",
        "shared_name" : "Q10287",
        "Type" : "PomBase",
        "SUID" : 1631,
        "name" : "Q10287"
      }
    }, {
      "data" : {
        "id" : "1630",
        "selected" : false,
        "regular" : "med21",
        "shared_name" : "O94376",
        "Type" : "PomBase",
        "SUID" : 1630,
        "name" : "O94376"
      }
    }, {
      "data" : {
        "id" : "1629",
        "selected" : false,
        "regular" : "sep1",
        "shared_name" : "O43058",
        "Type" : "PomBase",
        "SUID" : 1629,
        "name" : "O43058"
      }
    }, {
      "data" : {
        "id" : "1628",
        "selected" : false,
        "regular" : "med7",
        "shared_name" : "O60104",
        "Type" : "PomBase",
        "SUID" : 1628,
        "name" : "O60104"
      }
    }, {
      "data" : {
        "id" : "1627",
        "selected" : false,
        "regular" : "skb15",
        "shared_name" : "O74453",
        "Type" : "PomBase",
        "SUID" : 1627,
        "name" : "O74453"
      }
    }, {
      "data" : {
        "id" : "1626",
        "selected" : false,
        "regular" : "myo2",
        "shared_name" : "Q9USI6",
        "Type" : "PomBase",
        "SUID" : 1626,
        "name" : "Q9USI6"
      }
    }, {
      "data" : {
        "id" : "1625",
        "selected" : false,
        "regular" : "SPAC13G6.05c",
        "shared_name" : "Q09784",
        "Type" : "PomBase",
        "SUID" : 1625,
        "name" : "Q09784"
      }
    }, {
      "data" : {
        "id" : "1624",
        "selected" : false,
        "regular" : "SPAC12G12.06c",
        "shared_name" : "Q09870",
        "Type" : "PomBase",
        "SUID" : 1624,
        "name" : "Q09870"
      }
    }, {
      "data" : {
        "id" : "1623",
        "selected" : false,
        "regular" : "rad15",
        "shared_name" : "P26659",
        "Type" : "PomBase",
        "SUID" : 1623,
        "name" : "P26659"
      }
    }, {
      "data" : {
        "id" : "1622",
        "selected" : false,
        "regular" : "tho2",
        "shared_name" : "Q09779",
        "Type" : "PomBase",
        "SUID" : 1622,
        "name" : "Q09779"
      }
    }, {
      "data" : {
        "id" : "1621",
        "selected" : false,
        "regular" : "nup45",
        "shared_name" : "Q09793",
        "Type" : "PomBase",
        "SUID" : 1621,
        "name" : "Q09793"
      }
    }, {
      "data" : {
        "id" : "1620",
        "selected" : false,
        "regular" : "gos1",
        "shared_name" : "Q09835",
        "Type" : "PomBase",
        "SUID" : 1620,
        "name" : "Q09835"
      }
    }, {
      "data" : {
        "id" : "1619",
        "selected" : false,
        "regular" : "rps8b",
        "shared_name" : "Q9P7B2",
        "Type" : "PomBase",
        "SUID" : 1619,
        "name" : "Q9P7B2"
      }
    }, {
      "data" : {
        "id" : "1618",
        "selected" : false,
        "regular" : "rpc19",
        "shared_name" : "Q09177",
        "Type" : "PomBase",
        "SUID" : 1618,
        "name" : "Q09177"
      }
    }, {
      "data" : {
        "id" : "1617",
        "selected" : false,
        "regular" : "drs1",
        "shared_name" : "Q09903",
        "Type" : "PomBase",
        "SUID" : 1617,
        "name" : "Q09903"
      }
    }, {
      "data" : {
        "id" : "1616",
        "selected" : false,
        "regular" : "SPAC56F8.03",
        "shared_name" : "Q10251",
        "Type" : "PomBase",
        "SUID" : 1616,
        "name" : "Q10251"
      }
    }, {
      "data" : {
        "id" : "1615",
        "selected" : false,
        "regular" : "rad31",
        "shared_name" : "P79064",
        "Type" : "PomBase",
        "SUID" : 1615,
        "name" : "P79064"
      }
    }, {
      "data" : {
        "id" : "1614",
        "selected" : false,
        "regular" : "exo2",
        "shared_name" : "P40383",
        "Type" : "PomBase",
        "SUID" : 1614,
        "name" : "P40383"
      }
    }, {
      "data" : {
        "id" : "1613",
        "selected" : false,
        "regular" : "spn4",
        "shared_name" : "P48009",
        "Type" : "PomBase",
        "SUID" : 1613,
        "name" : "P48009"
      }
    }, {
      "data" : {
        "id" : "1612",
        "selected" : false,
        "regular" : "elf1",
        "shared_name" : "O14134",
        "Type" : "PomBase",
        "SUID" : 1612,
        "name" : "O14134"
      }
    }, {
      "data" : {
        "id" : "1611",
        "selected" : false,
        "regular" : "utp5",
        "shared_name" : "Q9HE11",
        "Type" : "PomBase",
        "SUID" : 1611,
        "name" : "Q9HE11"
      }
    }, {
      "data" : {
        "id" : "1610",
        "selected" : false,
        "regular" : "hpt1",
        "shared_name" : "O13917",
        "Type" : "PomBase",
        "SUID" : 1610,
        "name" : "O13917"
      }
    }, {
      "data" : {
        "id" : "1609",
        "selected" : false,
        "regular" : "mra1",
        "shared_name" : "Q10107",
        "Type" : "PomBase",
        "SUID" : 1609,
        "name" : "Q10107"
      }
    }, {
      "data" : {
        "id" : "1608",
        "selected" : false,
        "regular" : "ntf2",
        "shared_name" : "Q10100",
        "Type" : "PomBase",
        "SUID" : 1608,
        "name" : "Q10100"
      }
    }, {
      "data" : {
        "id" : "1607",
        "selected" : false,
        "regular" : "mus7",
        "shared_name" : "O14207",
        "Type" : "PomBase",
        "SUID" : 1607,
        "name" : "O14207"
      }
    }, {
      "data" : {
        "id" : "1606",
        "selected" : false,
        "regular" : "ssr2",
        "shared_name" : "O14470",
        "Type" : "PomBase",
        "SUID" : 1606,
        "name" : "O14470"
      }
    }, {
      "data" : {
        "id" : "1605",
        "selected" : false,
        "regular" : "SPAC644.05c",
        "shared_name" : "Q9P6Q5",
        "Type" : "PomBase",
        "SUID" : 1605,
        "name" : "Q9P6Q5"
      }
    }, {
      "data" : {
        "id" : "1604",
        "selected" : false,
        "regular" : "rhp51",
        "shared_name" : "P36601",
        "Type" : "PomBase",
        "SUID" : 1604,
        "name" : "P36601"
      }
    }, {
      "data" : {
        "id" : "1603",
        "selected" : false,
        "regular" : "sgd1",
        "shared_name" : "O13971",
        "Type" : "PomBase",
        "SUID" : 1603,
        "name" : "O13971"
      }
    }, {
      "data" : {
        "id" : "1602",
        "selected" : false,
        "regular" : "SPAC1486.03c",
        "shared_name" : "Q9UTK6",
        "Type" : "PomBase",
        "SUID" : 1602,
        "name" : "Q9UTK6"
      }
    }, {
      "data" : {
        "id" : "1601",
        "selected" : false,
        "regular" : "cbc1",
        "shared_name" : "O14253",
        "Type" : "PomBase",
        "SUID" : 1601,
        "name" : "O14253"
      }
    }, {
      "data" : {
        "id" : "1600",
        "selected" : false,
        "regular" : "nop9",
        "shared_name" : "Q92347",
        "Type" : "PomBase",
        "SUID" : 1600,
        "name" : "Q92347"
      }
    }, {
      "data" : {
        "id" : "1599",
        "selected" : false,
        "regular" : "rga2",
        "shared_name" : "Q10164",
        "Type" : "PomBase",
        "SUID" : 1599,
        "name" : "Q10164"
      }
    }, {
      "data" : {
        "id" : "1598",
        "selected" : false,
        "regular" : "rhp54",
        "shared_name" : "P41410",
        "Type" : "PomBase",
        "SUID" : 1598,
        "name" : "P41410"
      }
    }, {
      "data" : {
        "id" : "1597",
        "selected" : false,
        "regular" : "SPAC4H3.13",
        "shared_name" : "Q10220",
        "Type" : "PomBase",
        "SUID" : 1597,
        "name" : "Q10220"
      }
    }, {
      "data" : {
        "id" : "1596",
        "selected" : false,
        "regular" : "lsm6",
        "shared_name" : "Q9UUI1",
        "Type" : "PomBase",
        "SUID" : 1596,
        "name" : "Q9UUI1"
      }
    }, {
      "data" : {
        "id" : "1595",
        "selected" : false,
        "regular" : "sds3",
        "shared_name" : "Q9UTB6",
        "Type" : "PomBase",
        "SUID" : 1595,
        "name" : "Q9UTB6"
      }
    }, {
      "data" : {
        "id" : "1594",
        "selected" : false,
        "regular" : "cut7",
        "shared_name" : "P24339",
        "Type" : "PomBase",
        "SUID" : 1594,
        "name" : "P24339"
      }
    }, {
      "data" : {
        "id" : "1593",
        "selected" : false,
        "regular" : "nup146",
        "shared_name" : "Q09847",
        "Type" : "PomBase",
        "SUID" : 1593,
        "name" : "Q09847"
      }
    }, {
      "data" : {
        "id" : "1592",
        "selected" : false,
        "regular" : "srp2",
        "shared_name" : "P78814",
        "Type" : "PomBase",
        "SUID" : 1592,
        "name" : "P78814"
      }
    }, {
      "data" : {
        "id" : "1591",
        "selected" : false,
        "regular" : "rps11a",
        "shared_name" : "P79013",
        "Type" : "PomBase",
        "SUID" : 1591,
        "name" : "P79013"
      }
    }, {
      "data" : {
        "id" : "1590",
        "selected" : false,
        "regular" : "cof1",
        "shared_name" : "P78929",
        "Type" : "PomBase",
        "SUID" : 1590,
        "name" : "P78929"
      }
    }, {
      "data" : {
        "id" : "1589",
        "selected" : false,
        "regular" : "spn1",
        "shared_name" : "O36023",
        "Type" : "PomBase",
        "SUID" : 1589,
        "name" : "O36023"
      }
    }, {
      "data" : {
        "id" : "1588",
        "selected" : false,
        "regular" : "snf21",
        "shared_name" : "Q9UTN6",
        "Type" : "PomBase",
        "SUID" : 1588,
        "name" : "Q9UTN6"
      }
    }, {
      "data" : {
        "id" : "1587",
        "selected" : false,
        "regular" : "cbf5",
        "shared_name" : "O14007",
        "Type" : "PomBase",
        "SUID" : 1587,
        "name" : "O14007"
      }
    }, {
      "data" : {
        "id" : "1586",
        "selected" : false,
        "regular" : "ptr1",
        "shared_name" : "O13834",
        "Type" : "PomBase",
        "SUID" : 1586,
        "name" : "O13834"
      }
    }, {
      "data" : {
        "id" : "1585",
        "selected" : false,
        "regular" : "swd3",
        "shared_name" : "O43017",
        "Type" : "PomBase",
        "SUID" : 1585,
        "name" : "O43017"
      }
    }, {
      "data" : {
        "id" : "1584",
        "selected" : false,
        "regular" : "SPBC3D6.12",
        "shared_name" : "P87177",
        "Type" : "PomBase",
        "SUID" : 1584,
        "name" : "P87177"
      }
    }, {
      "data" : {
        "id" : "1583",
        "selected" : false,
        "regular" : "nsa1",
        "shared_name" : "O94698",
        "Type" : "PomBase",
        "SUID" : 1583,
        "name" : "O94698"
      }
    }, {
      "data" : {
        "id" : "1582",
        "selected" : false,
        "regular" : "SPBC11G11.07",
        "shared_name" : "Q9USZ2",
        "Type" : "PomBase",
        "SUID" : 1582,
        "name" : "Q9USZ2"
      }
    }, {
      "data" : {
        "id" : "1581",
        "selected" : false,
        "shared_name" : "Q9URK4",
        "Type" : "PomBase",
        "SUID" : 1581,
        "name" : "Q9URK4"
      }
    }, {
      "data" : {
        "id" : "1580",
        "selected" : false,
        "regular" : "rps16a",
        "shared_name" : "O60144",
        "Type" : "PomBase",
        "SUID" : 1580,
        "name" : "O60144"
      }
    }, {
      "data" : {
        "id" : "1579",
        "selected" : false,
        "regular" : "trt1",
        "shared_name" : "O13339",
        "Type" : "PomBase",
        "SUID" : 1579,
        "name" : "O13339"
      }
    }, {
      "data" : {
        "id" : "1578",
        "selected" : false,
        "regular" : "rps21",
        "shared_name" : "P05764",
        "Type" : "PomBase",
        "SUID" : 1578,
        "name" : "P05764"
      }
    }, {
      "data" : {
        "id" : "1577",
        "selected" : false,
        "regular" : "cdc73",
        "shared_name" : "Q9UUE7",
        "Type" : "PomBase",
        "SUID" : 1577,
        "name" : "Q9UUE7"
      }
    }, {
      "data" : {
        "id" : "1576",
        "selected" : false,
        "shared_name" : "Q9USE5",
        "Type" : "PomBase",
        "SUID" : 1576,
        "name" : "Q9USE5"
      }
    }, {
      "data" : {
        "id" : "1575",
        "selected" : false,
        "shared_name" : "Q9UU40",
        "Type" : "PomBase",
        "SUID" : 1575,
        "name" : "Q9UU40"
      }
    }, {
      "data" : {
        "id" : "1574",
        "selected" : false,
        "regular" : "ulp1",
        "shared_name" : "O42957",
        "Type" : "PomBase",
        "SUID" : 1574,
        "name" : "O42957"
      }
    }, {
      "data" : {
        "id" : "1573",
        "selected" : false,
        "regular" : "nup44",
        "shared_name" : "O42963",
        "Type" : "PomBase",
        "SUID" : 1573,
        "name" : "O42963"
      }
    }, {
      "data" : {
        "id" : "1572",
        "selected" : false,
        "regular" : "swi10",
        "shared_name" : "Q06182",
        "Type" : "PomBase",
        "SUID" : 1572,
        "name" : "Q06182"
      }
    }, {
      "data" : {
        "id" : "1571",
        "selected" : false,
        "regular" : "gar1",
        "shared_name" : "Q06975",
        "Type" : "PomBase",
        "SUID" : 1571,
        "name" : "Q06975"
      }
    }, {
      "data" : {
        "id" : "1570",
        "selected" : false,
        "regular" : "SPBC3B8.11",
        "shared_name" : "O59719",
        "Type" : "PomBase",
        "SUID" : 1570,
        "name" : "O59719"
      }
    }, {
      "data" : {
        "id" : "1569",
        "selected" : false,
        "regular" : "cbc2",
        "shared_name" : "Q9P383",
        "Type" : "PomBase",
        "SUID" : 1569,
        "name" : "Q9P383"
      }
    }, {
      "data" : {
        "id" : "1568",
        "selected" : false,
        "regular" : "usp102",
        "shared_name" : "O74968",
        "Type" : "PomBase",
        "SUID" : 1568,
        "name" : "O74968"
      }
    }, {
      "data" : {
        "id" : "1567",
        "selected" : false,
        "regular" : "ker1",
        "shared_name" : "Q9P7P1",
        "Type" : "PomBase",
        "SUID" : 1567,
        "name" : "Q9P7P1"
      }
    }, {
      "data" : {
        "id" : "1566",
        "selected" : false,
        "regular" : "SPBC887.12",
        "shared_name" : "O94296",
        "Type" : "PomBase",
        "SUID" : 1566,
        "name" : "O94296"
      }
    }, {
      "data" : {
        "id" : "1565",
        "selected" : false,
        "regular" : "rps19a",
        "shared_name" : "P58234",
        "Type" : "PomBase",
        "SUID" : 1565,
        "name" : "P58234"
      }
    }, {
      "data" : {
        "id" : "1564",
        "selected" : false,
        "regular" : "rpa43",
        "shared_name" : "O43036",
        "Type" : "PomBase",
        "SUID" : 1564,
        "name" : "O43036"
      }
    }, {
      "data" : {
        "id" : "1563",
        "selected" : false,
        "regular" : "nop14",
        "shared_name" : "O43051",
        "Type" : "PomBase",
        "SUID" : 1563,
        "name" : "O43051"
      }
    }, {
      "data" : {
        "id" : "1562",
        "selected" : false,
        "regular" : "nrm1",
        "shared_name" : "O42913",
        "Type" : "PomBase",
        "SUID" : 1562,
        "name" : "O42913"
      }
    }, {
      "data" : {
        "id" : "1561",
        "selected" : false,
        "regular" : "rrp45",
        "shared_name" : "O74918",
        "Type" : "PomBase",
        "SUID" : 1561,
        "name" : "O74918"
      }
    }, {
      "data" : {
        "id" : "1560",
        "selected" : false,
        "regular" : "rng3",
        "shared_name" : "O74994",
        "Type" : "PomBase",
        "SUID" : 1560,
        "name" : "O74994"
      }
    }, {
      "data" : {
        "id" : "1559",
        "selected" : false,
        "regular" : "lat1",
        "shared_name" : "O59816",
        "Type" : "PomBase",
        "SUID" : 1559,
        "name" : "O59816"
      }
    }, {
      "data" : {
        "id" : "1558",
        "selected" : false,
        "regular" : "SPCC736.07c",
        "shared_name" : "O74953",
        "Type" : "PomBase",
        "SUID" : 1558,
        "name" : "O74953"
      }
    }, {
      "data" : {
        "id" : "1557",
        "selected" : false,
        "regular" : "mcm4",
        "shared_name" : "P29458",
        "Type" : "PomBase",
        "SUID" : 1557,
        "name" : "P29458"
      }
    }, {
      "data" : {
        "id" : "1556",
        "selected" : false,
        "regular" : "gad8",
        "shared_name" : "Q9P7J8",
        "Type" : "PomBase",
        "SUID" : 1556,
        "name" : "Q9P7J8"
      }
    }, {
      "data" : {
        "id" : "1555",
        "selected" : false,
        "regular" : "elp2",
        "shared_name" : "O94533",
        "Type" : "PomBase",
        "SUID" : 1555,
        "name" : "O94533"
      }
    }, {
      "data" : {
        "id" : "1554",
        "selected" : false,
        "regular" : "rxt3",
        "shared_name" : "O94707",
        "Type" : "PomBase",
        "SUID" : 1554,
        "name" : "O94707"
      }
    }, {
      "data" : {
        "id" : "1553",
        "selected" : false,
        "regular" : "ctk3",
        "shared_name" : "Q9USJ8",
        "Type" : "PomBase",
        "SUID" : 1553,
        "name" : "Q9USJ8"
      }
    }, {
      "data" : {
        "id" : "1552",
        "selected" : false,
        "regular" : "lsm7",
        "shared_name" : "O74499",
        "Type" : "PomBase",
        "SUID" : 1552,
        "name" : "O74499"
      }
    }, {
      "data" : {
        "id" : "1551",
        "selected" : false,
        "regular" : "cdc11",
        "shared_name" : "O74473",
        "Type" : "PomBase",
        "SUID" : 1551,
        "name" : "O74473"
      }
    }, {
      "data" : {
        "id" : "1550",
        "selected" : false,
        "regular" : "npp106",
        "shared_name" : "O14310",
        "Type" : "PomBase",
        "SUID" : 1550,
        "name" : "O14310"
      }
    }, {
      "data" : {
        "id" : "1549",
        "selected" : false,
        "regular" : "SPCC576.12c",
        "shared_name" : "O74896",
        "Type" : "PomBase",
        "SUID" : 1549,
        "name" : "O74896"
      }
    }, {
      "data" : {
        "id" : "1548",
        "selected" : false,
        "shared_name" : "Q9UTX8",
        "Type" : "PomBase",
        "SUID" : 1548,
        "name" : "Q9UTX8"
      }
    }, {
      "data" : {
        "id" : "1547",
        "selected" : false,
        "regular" : "prp18",
        "shared_name" : "O94406",
        "Type" : "PomBase",
        "SUID" : 1547,
        "name" : "O94406"
      }
    }, {
      "data" : {
        "id" : "1546",
        "selected" : false,
        "regular" : "lsm2",
        "shared_name" : "O94408",
        "Type" : "PomBase",
        "SUID" : 1546,
        "name" : "O94408"
      }
    }, {
      "data" : {
        "id" : "1545",
        "selected" : false,
        "regular" : "mog1",
        "shared_name" : "O75002",
        "Type" : "PomBase",
        "SUID" : 1545,
        "name" : "O75002"
      }
    }, {
      "data" : {
        "id" : "1544",
        "selected" : false,
        "regular" : "utp25",
        "shared_name" : "O74974",
        "Type" : "PomBase",
        "SUID" : 1544,
        "name" : "O74974"
      }
    }, {
      "data" : {
        "id" : "1543",
        "selected" : false,
        "regular" : "sty1",
        "shared_name" : "Q09892",
        "Type" : "PomBase",
        "SUID" : 1543,
        "name" : "Q09892"
      }
    }, {
      "data" : {
        "id" : "1542",
        "selected" : false,
        "regular" : "cid14",
        "shared_name" : "Q9UTN3",
        "Type" : "PomBase",
        "SUID" : 1542,
        "name" : "Q9UTN3"
      }
    }, {
      "data" : {
        "id" : "1541",
        "selected" : false,
        "regular" : "rrp4",
        "shared_name" : "Q09704",
        "Type" : "PomBase",
        "SUID" : 1541,
        "name" : "Q09704"
      }
    }, {
      "data" : {
        "id" : "1540",
        "selected" : false,
        "regular" : "ubx3",
        "shared_name" : "Q9UT81",
        "Type" : "PomBase",
        "SUID" : 1540,
        "name" : "Q9UT81"
      }
    }, {
      "data" : {
        "id" : "1539",
        "selected" : false,
        "regular" : "usb1",
        "shared_name" : "O13915",
        "Type" : "PomBase",
        "SUID" : 1539,
        "name" : "O13915"
      }
    }, {
      "data" : {
        "id" : "1538",
        "selected" : false,
        "regular" : "hst4",
        "shared_name" : "Q9UR39",
        "Type" : "PomBase",
        "SUID" : 1538,
        "name" : "Q9UR39"
      }
    }, {
      "data" : {
        "id" : "1537",
        "selected" : false,
        "regular" : "adk1",
        "shared_name" : "P33075",
        "Type" : "PomBase",
        "SUID" : 1537,
        "name" : "P33075"
      }
    }, {
      "data" : {
        "id" : "1536",
        "selected" : false,
        "shared_name" : "P78866",
        "Type" : "PomBase",
        "SUID" : 1536,
        "name" : "P78866"
      }
    }, {
      "data" : {
        "id" : "1535",
        "selected" : false,
        "shared_name" : "Q9URI5",
        "Type" : "PomBase",
        "SUID" : 1535,
        "name" : "Q9URI5"
      }
    }, {
      "data" : {
        "id" : "1534",
        "selected" : false,
        "regular" : "fas2",
        "shared_name" : "Q10289",
        "Type" : "PomBase",
        "SUID" : 1534,
        "name" : "Q10289"
      }
    }, {
      "data" : {
        "id" : "1533",
        "selected" : false,
        "regular" : "rng2",
        "shared_name" : "O14188",
        "Type" : "PomBase",
        "SUID" : 1533,
        "name" : "O14188"
      }
    }, {
      "data" : {
        "id" : "1532",
        "selected" : false,
        "regular" : "cdr1",
        "shared_name" : "P07334",
        "Type" : "PomBase",
        "SUID" : 1532,
        "name" : "P07334"
      }
    }, {
      "data" : {
        "id" : "1531",
        "selected" : false,
        "regular" : "tpz1",
        "shared_name" : "O14246",
        "Type" : "PomBase",
        "SUID" : 1531,
        "name" : "O14246"
      }
    }, {
      "data" : {
        "id" : "1530",
        "selected" : false,
        "regular" : "xpo1",
        "shared_name" : "P14068",
        "Type" : "PomBase",
        "SUID" : 1530,
        "name" : "P14068"
      }
    }, {
      "data" : {
        "id" : "1529",
        "selected" : false,
        "regular" : "mcm5",
        "shared_name" : "P41389",
        "Type" : "PomBase",
        "SUID" : 1529,
        "name" : "P41389"
      }
    }, {
      "data" : {
        "id" : "1528",
        "selected" : false,
        "regular" : "sak1",
        "shared_name" : "P48383",
        "Type" : "PomBase",
        "SUID" : 1528,
        "name" : "P48383"
      }
    }, {
      "data" : {
        "id" : "1527",
        "selected" : false,
        "regular" : "nob1",
        "shared_name" : "Q9UTK0",
        "Type" : "PomBase",
        "SUID" : 1527,
        "name" : "Q9UTK0"
      }
    }, {
      "data" : {
        "id" : "1526",
        "selected" : false,
        "regular" : "SPAC3H5.11",
        "shared_name" : "Q6LA56",
        "Type" : "PomBase",
        "SUID" : 1526,
        "name" : "Q6LA56"
      }
    }, {
      "data" : {
        "id" : "1525",
        "selected" : false,
        "shared_name" : "Q9USB3",
        "Type" : "PomBase",
        "SUID" : 1525,
        "name" : "Q9USB3"
      }
    }, {
      "data" : {
        "id" : "1524",
        "selected" : false,
        "regular" : "SPAC323.08",
        "shared_name" : "Q9UT91",
        "Type" : "PomBase",
        "SUID" : 1524,
        "name" : "Q9UT91"
      }
    }, {
      "data" : {
        "id" : "1523",
        "selected" : false,
        "regular" : "cdc22",
        "shared_name" : "P36602",
        "Type" : "PomBase",
        "SUID" : 1523,
        "name" : "P36602"
      }
    }, {
      "data" : {
        "id" : "1522",
        "selected" : false,
        "regular" : "prp3",
        "shared_name" : "Q09856",
        "Type" : "PomBase",
        "SUID" : 1522,
        "name" : "Q09856"
      }
    }, {
      "data" : {
        "id" : "1521",
        "selected" : false,
        "regular" : "tpr1",
        "shared_name" : "O42668",
        "Type" : "PomBase",
        "SUID" : 1521,
        "name" : "O42668"
      }
    }, {
      "data" : {
        "id" : "1520",
        "selected" : false,
        "regular" : "pro3",
        "shared_name" : "Q9P7Y7",
        "Type" : "PomBase",
        "SUID" : 1520,
        "name" : "Q9P7Y7"
      }
    }, {
      "data" : {
        "id" : "1519",
        "selected" : false,
        "regular" : "ned1",
        "shared_name" : "Q9UUJ6",
        "Type" : "PomBase",
        "SUID" : 1519,
        "name" : "Q9UUJ6"
      }
    }, {
      "data" : {
        "id" : "1518",
        "selected" : false,
        "regular" : "exo70",
        "shared_name" : "Q10339",
        "Type" : "PomBase",
        "SUID" : 1518,
        "name" : "Q10339"
      }
    }, {
      "data" : {
        "id" : "1517",
        "selected" : false,
        "regular" : "pho4",
        "shared_name" : "Q01682",
        "Type" : "PomBase",
        "SUID" : 1517,
        "name" : "Q01682"
      }
    }, {
      "data" : {
        "id" : "1516",
        "selected" : false,
        "regular" : "alp6",
        "shared_name" : "Q9USQ2",
        "Type" : "PomBase",
        "SUID" : 1516,
        "name" : "Q9USQ2"
      }
    }, {
      "data" : {
        "id" : "1515",
        "selected" : false,
        "regular" : "Q152U6",
        "shared_name" : "Q152U6",
        "Type" : "PomBase",
        "SUID" : 1515,
        "name" : "Q152U6"
      }
    }, {
      "data" : {
        "id" : "1514",
        "selected" : false,
        "regular" : "pac1",
        "shared_name" : "P22192",
        "Type" : "PomBase",
        "SUID" : 1514,
        "name" : "P22192"
      }
    }, {
      "data" : {
        "id" : "1513",
        "selected" : false,
        "regular" : "iki3",
        "shared_name" : "O59704",
        "Type" : "PomBase",
        "SUID" : 1513,
        "name" : "O59704"
      }
    }, {
      "data" : {
        "id" : "1512",
        "selected" : false,
        "regular" : "git7",
        "shared_name" : "O59709",
        "Type" : "PomBase",
        "SUID" : 1512,
        "name" : "O59709"
      }
    }, {
      "data" : {
        "id" : "1511",
        "selected" : false,
        "regular" : "pst3",
        "shared_name" : "O74755",
        "Type" : "PomBase",
        "SUID" : 1511,
        "name" : "O74755"
      }
    }, {
      "data" : {
        "id" : "1510",
        "selected" : false,
        "regular" : "SPBC651.09c",
        "shared_name" : "O94667",
        "Type" : "PomBase",
        "SUID" : 1510,
        "name" : "O94667"
      }
    }, {
      "data" : {
        "id" : "1509",
        "selected" : false,
        "regular" : "lsm1",
        "shared_name" : "P87173",
        "Type" : "PomBase",
        "SUID" : 1509,
        "name" : "P87173"
      }
    }, {
      "data" : {
        "id" : "1508",
        "selected" : false,
        "regular" : "cdc28",
        "shared_name" : "Q10752",
        "Type" : "PomBase",
        "SUID" : 1508,
        "name" : "Q10752"
      }
    }, {
      "data" : {
        "id" : "1507",
        "selected" : false,
        "regular" : "hhp1",
        "shared_name" : "P40235",
        "Type" : "PomBase",
        "SUID" : 1507,
        "name" : "P40235"
      }
    }, {
      "data" : {
        "id" : "1506",
        "selected" : false,
        "regular" : "spb4",
        "shared_name" : "O74764",
        "Type" : "PomBase",
        "SUID" : 1506,
        "name" : "O74764"
      }
    }, {
      "data" : {
        "id" : "1505",
        "selected" : false,
        "regular" : "ste16",
        "shared_name" : "Q09743",
        "Type" : "PomBase",
        "SUID" : 1505,
        "name" : "Q09743"
      }
    }, {
      "data" : {
        "id" : "1504",
        "selected" : false,
        "regular" : "rpl21a",
        "shared_name" : "Q9UUC1",
        "Type" : "PomBase",
        "SUID" : 1504,
        "name" : "Q9UUC1"
      }
    }, {
      "data" : {
        "id" : "1503",
        "selected" : false,
        "regular" : "lsm4",
        "shared_name" : "O14352",
        "Type" : "PomBase",
        "SUID" : 1503,
        "name" : "O14352"
      }
    }, {
      "data" : {
        "id" : "1502",
        "selected" : false,
        "regular" : "rsc1",
        "shared_name" : "O74964",
        "Type" : "PomBase",
        "SUID" : 1502,
        "name" : "O74964"
      }
    }, {
      "data" : {
        "id" : "1501",
        "selected" : false,
        "regular" : "pfh1",
        "shared_name" : "Q9UUA2",
        "Type" : "PomBase",
        "SUID" : 1501,
        "name" : "Q9UUA2"
      }
    }, {
      "data" : {
        "id" : "1500",
        "selected" : false,
        "regular" : "dbp2",
        "shared_name" : "P24782",
        "Type" : "PomBase",
        "SUID" : 1500,
        "name" : "P24782"
      }
    }, {
      "data" : {
        "id" : "1499",
        "selected" : false,
        "regular" : "suc22",
        "shared_name" : "P36603",
        "Type" : "PomBase",
        "SUID" : 1499,
        "name" : "P36603"
      }
    }, {
      "data" : {
        "id" : "1498",
        "selected" : false,
        "regular" : "dis3",
        "shared_name" : "P37202",
        "Type" : "PomBase",
        "SUID" : 1498,
        "name" : "P37202"
      }
    }, {
      "data" : {
        "id" : "1497",
        "selected" : false,
        "regular" : "med31",
        "shared_name" : "Q9USH1",
        "Type" : "PomBase",
        "SUID" : 1497,
        "name" : "Q9USH1"
      }
    }, {
      "data" : {
        "id" : "1496",
        "selected" : false,
        "regular" : "prp28",
        "shared_name" : "Q9Y7T7",
        "Type" : "PomBase",
        "SUID" : 1496,
        "name" : "Q9Y7T7"
      }
    }, {
      "data" : {
        "id" : "1495",
        "selected" : false,
        "regular" : "dim1",
        "shared_name" : "P87215",
        "Type" : "PomBase",
        "SUID" : 1495,
        "name" : "P87215"
      }
    }, {
      "data" : {
        "id" : "1494",
        "selected" : false,
        "regular" : "mft1",
        "shared_name" : "Q9P7J4",
        "Type" : "PomBase",
        "SUID" : 1494,
        "name" : "Q9P7J4"
      }
    }, {
      "data" : {
        "id" : "1493",
        "selected" : false,
        "regular" : "fuy1",
        "shared_name" : "P78811",
        "Type" : "PomBase",
        "SUID" : 1493,
        "name" : "P78811"
      }
    }, {
      "data" : {
        "id" : "1492",
        "selected" : false,
        "regular" : "rpl23a",
        "shared_name" : "O42867",
        "Type" : "PomBase",
        "SUID" : 1492,
        "name" : "O42867"
      }
    }, {
      "data" : {
        "id" : "1491",
        "selected" : false,
        "regular" : "rsc7",
        "shared_name" : "O94522",
        "Type" : "PomBase",
        "SUID" : 1491,
        "name" : "O94522"
      }
    }, {
      "data" : {
        "id" : "1490",
        "selected" : false,
        "regular" : "gdh1",
        "shared_name" : "P78804",
        "Type" : "PomBase",
        "SUID" : 1490,
        "name" : "P78804"
      }
    }, {
      "data" : {
        "id" : "1489",
        "selected" : false,
        "regular" : "ssb2",
        "shared_name" : "Q92373",
        "Type" : "PomBase",
        "SUID" : 1489,
        "name" : "Q92373"
      }
    }, {
      "data" : {
        "id" : "1488",
        "selected" : false,
        "shared_name" : "Q9UTZ4",
        "Type" : "PomBase",
        "SUID" : 1488,
        "name" : "Q9UTZ4"
      }
    }, {
      "data" : {
        "id" : "1487",
        "selected" : false,
        "regular" : "ssp1",
        "shared_name" : "P50526",
        "Type" : "PomBase",
        "SUID" : 1487,
        "name" : "P50526"
      }
    }, {
      "data" : {
        "id" : "1486",
        "selected" : false,
        "regular" : "tfg1",
        "shared_name" : "O94416",
        "Type" : "PomBase",
        "SUID" : 1486,
        "name" : "O94416"
      }
    }, {
      "data" : {
        "id" : "1485",
        "selected" : false,
        "regular" : "tmp1",
        "shared_name" : "P36590",
        "Type" : "PomBase",
        "SUID" : 1485,
        "name" : "P36590"
      }
    }, {
      "data" : {
        "id" : "1484",
        "selected" : false,
        "regular" : "SPAC18B11.06",
        "shared_name" : "Q09713",
        "Type" : "PomBase",
        "SUID" : 1484,
        "name" : "Q09713"
      }
    }, {
      "data" : {
        "id" : "1483",
        "selected" : false,
        "regular" : "SPAC23H4.15",
        "shared_name" : "O13956",
        "Type" : "PomBase",
        "SUID" : 1483,
        "name" : "O13956"
      }
    }, {
      "data" : {
        "id" : "1482",
        "selected" : false,
        "regular" : "nup184",
        "shared_name" : "Q9P7M8",
        "Type" : "PomBase",
        "SUID" : 1482,
        "name" : "Q9P7M8"
      }
    }, {
      "data" : {
        "id" : "1481",
        "selected" : false,
        "regular" : "bfr2",
        "shared_name" : "Q9US05",
        "Type" : "PomBase",
        "SUID" : 1481,
        "name" : "Q9US05"
      }
    }, {
      "data" : {
        "id" : "1480",
        "selected" : false,
        "regular" : "orc3",
        "shared_name" : "Q10067",
        "Type" : "PomBase",
        "SUID" : 1480,
        "name" : "Q10067"
      }
    }, {
      "data" : {
        "id" : "1479",
        "selected" : false,
        "regular" : "usp101",
        "shared_name" : "O13829",
        "Type" : "PomBase",
        "SUID" : 1479,
        "name" : "O13829"
      }
    }, {
      "data" : {
        "id" : "1478",
        "selected" : false,
        "regular" : "ssu72",
        "shared_name" : "O42868",
        "Type" : "PomBase",
        "SUID" : 1478,
        "name" : "O42868"
      }
    }, {
      "data" : {
        "id" : "1477",
        "selected" : false,
        "regular" : "SPAC17A2.08c",
        "shared_name" : "O13758",
        "Type" : "PomBase",
        "SUID" : 1477,
        "name" : "O13758"
      }
    }, {
      "data" : {
        "id" : "1476",
        "selected" : false,
        "regular" : "uap56",
        "shared_name" : "O13792",
        "Type" : "PomBase",
        "SUID" : 1476,
        "name" : "O13792"
      }
    }, {
      "data" : {
        "id" : "1475",
        "selected" : false,
        "regular" : "srs2",
        "shared_name" : "Q10213",
        "Type" : "PomBase",
        "SUID" : 1475,
        "name" : "Q10213"
      }
    }, {
      "data" : {
        "id" : "1474",
        "selected" : false,
        "regular" : "rpa49",
        "shared_name" : "O14086",
        "Type" : "PomBase",
        "SUID" : 1474,
        "name" : "O14086"
      }
    }, {
      "data" : {
        "id" : "1473",
        "selected" : false,
        "regular" : "utp17",
        "shared_name" : "O13878",
        "Type" : "PomBase",
        "SUID" : 1473,
        "name" : "O13878"
      }
    }, {
      "data" : {
        "id" : "1472",
        "selected" : false,
        "regular" : "prp40",
        "shared_name" : "O14176",
        "Type" : "PomBase",
        "SUID" : 1472,
        "name" : "O14176"
      }
    }, {
      "data" : {
        "id" : "1471",
        "selected" : false,
        "regular" : "ino80",
        "shared_name" : "O14148",
        "Type" : "PomBase",
        "SUID" : 1471,
        "name" : "O14148"
      }
    }, {
      "data" : {
        "id" : "1470",
        "selected" : false,
        "regular" : "SPBC660.15",
        "shared_name" : "O94432",
        "Type" : "PomBase",
        "SUID" : 1470,
        "name" : "O94432"
      }
    }, {
      "data" : {
        "id" : "1469",
        "selected" : false,
        "regular" : "nup107",
        "shared_name" : "Q10331",
        "Type" : "PomBase",
        "SUID" : 1469,
        "name" : "Q10331"
      }
    }, {
      "data" : {
        "id" : "1468",
        "selected" : false,
        "regular" : "rrp46",
        "shared_name" : "O42894",
        "Type" : "PomBase",
        "SUID" : 1468,
        "name" : "O42894"
      }
    }, {
      "data" : {
        "id" : "1467",
        "selected" : false,
        "regular" : "rtn1",
        "shared_name" : "P53694",
        "Type" : "PomBase",
        "SUID" : 1467,
        "name" : "P53694"
      }
    }, {
      "data" : {
        "id" : "1466",
        "selected" : false,
        "regular" : "sof1",
        "shared_name" : "O74340",
        "Type" : "PomBase",
        "SUID" : 1466,
        "name" : "O74340"
      }
    }, {
      "data" : {
        "id" : "1465",
        "selected" : false,
        "regular" : "nup85",
        "shared_name" : "Q9UUE5",
        "Type" : "PomBase",
        "SUID" : 1465,
        "name" : "Q9UUE5"
      }
    }, {
      "data" : {
        "id" : "1464",
        "selected" : false,
        "regular" : "rrn7",
        "shared_name" : "Q9UST5",
        "Type" : "PomBase",
        "SUID" : 1464,
        "name" : "Q9UST5"
      }
    }, {
      "data" : {
        "id" : "1463",
        "selected" : false,
        "regular" : "lsm5",
        "shared_name" : "O42978",
        "Type" : "PomBase",
        "SUID" : 1463,
        "name" : "O42978"
      }
    }, {
      "data" : {
        "id" : "1462",
        "selected" : false,
        "regular" : "utp10",
        "shared_name" : "O60179",
        "Type" : "PomBase",
        "SUID" : 1462,
        "name" : "O60179"
      }
    }, {
      "data" : {
        "id" : "1461",
        "selected" : false,
        "regular" : "fkh2",
        "shared_name" : "O60129",
        "Type" : "PomBase",
        "SUID" : 1461,
        "name" : "O60129"
      }
    }, {
      "data" : {
        "id" : "1460",
        "selected" : false,
        "regular" : "las1",
        "shared_name" : "O42936",
        "Type" : "PomBase",
        "SUID" : 1460,
        "name" : "O42936"
      }
    }, {
      "data" : {
        "id" : "1459",
        "selected" : false,
        "regular" : "cdc31",
        "shared_name" : "O74435",
        "Type" : "PomBase",
        "SUID" : 1459,
        "name" : "O74435"
      }
    }, {
      "data" : {
        "id" : "1458",
        "selected" : false,
        "regular" : "dfr1",
        "shared_name" : "P36591",
        "Type" : "PomBase",
        "SUID" : 1458,
        "name" : "P36591"
      }
    }, {
      "data" : {
        "id" : "1457",
        "selected" : false,
        "regular" : "SPCC576.05",
        "shared_name" : "O74889",
        "Type" : "PomBase",
        "SUID" : 1457,
        "name" : "O74889"
      }
    }, {
      "data" : {
        "id" : "1456",
        "selected" : false,
        "regular" : "SPCC830.11c",
        "shared_name" : "Q9UU88",
        "Type" : "PomBase",
        "SUID" : 1456,
        "name" : "Q9UU88"
      }
    }, {
      "data" : {
        "id" : "1455",
        "selected" : false,
        "regular" : "uba4",
        "shared_name" : "Q09810",
        "Type" : "PomBase",
        "SUID" : 1455,
        "name" : "Q09810"
      }
    }, {
      "data" : {
        "id" : "1454",
        "selected" : false,
        "regular" : "cnl2",
        "shared_name" : "O13952",
        "Type" : "PomBase",
        "SUID" : 1454,
        "name" : "O13952"
      }
    }, {
      "data" : {
        "id" : "1453",
        "selected" : false,
        "regular" : "SPAP27G11.07c",
        "shared_name" : "Q9P7N1",
        "Type" : "PomBase",
        "SUID" : 1453,
        "name" : "Q9P7N1"
      }
    }, {
      "data" : {
        "id" : "1452",
        "selected" : false,
        "regular" : "nop10",
        "shared_name" : "Q9P7M5",
        "Type" : "PomBase",
        "SUID" : 1452,
        "name" : "Q9P7M5"
      }
    }, {
      "data" : {
        "id" : "1451",
        "selected" : false,
        "regular" : "imp4",
        "shared_name" : "O13823",
        "Type" : "PomBase",
        "SUID" : 1451,
        "name" : "O13823"
      }
    }, {
      "data" : {
        "id" : "1450",
        "selected" : false,
        "regular" : "sds22",
        "shared_name" : "P22194",
        "Type" : "PomBase",
        "SUID" : 1450,
        "name" : "P22194"
      }
    }, {
      "data" : {
        "id" : "1449",
        "selected" : false,
        "regular" : "SPAC637.09",
        "shared_name" : "O94443",
        "Type" : "PomBase",
        "SUID" : 1449,
        "name" : "O94443"
      }
    }, {
      "data" : {
        "id" : "1448",
        "selected" : false,
        "regular" : "brc1",
        "shared_name" : "Q10337",
        "Type" : "PomBase",
        "SUID" : 1448,
        "name" : "Q10337"
      }
    }, {
      "data" : {
        "id" : "1447",
        "selected" : false,
        "regular" : "utp15",
        "shared_name" : "O94365",
        "Type" : "PomBase",
        "SUID" : 1447,
        "name" : "O94365"
      }
    }, {
      "data" : {
        "id" : "1446",
        "selected" : false,
        "regular" : "sim3",
        "shared_name" : "Q9USQ4",
        "Type" : "PomBase",
        "SUID" : 1446,
        "name" : "Q9USQ4"
      }
    }, {
      "data" : {
        "id" : "1445",
        "selected" : false,
        "regular" : "orc5",
        "shared_name" : "O43114",
        "Type" : "PomBase",
        "SUID" : 1445,
        "name" : "O43114"
      }
    }, {
      "data" : {
        "id" : "1444",
        "selected" : false,
        "regular" : "rrn11",
        "shared_name" : "O94332",
        "Type" : "PomBase",
        "SUID" : 1444,
        "name" : "O94332"
      }
    }, {
      "data" : {
        "id" : "1443",
        "selected" : false,
        "regular" : "mad1",
        "shared_name" : "P87169",
        "Type" : "PomBase",
        "SUID" : 1443,
        "name" : "P87169"
      }
    }, {
      "data" : {
        "id" : "1442",
        "selected" : false,
        "regular" : "mrd1",
        "shared_name" : "O13620",
        "Type" : "PomBase",
        "SUID" : 1442,
        "name" : "O13620"
      }
    }, {
      "data" : {
        "id" : "1441",
        "selected" : false,
        "regular" : "rpb8",
        "shared_name" : "Q92399",
        "Type" : "PomBase",
        "SUID" : 1441,
        "name" : "Q92399"
      }
    }, {
      "data" : {
        "id" : "1440",
        "selected" : false,
        "regular" : "orc1",
        "shared_name" : "P54789",
        "Type" : "PomBase",
        "SUID" : 1440,
        "name" : "P54789"
      }
    }, {
      "data" : {
        "id" : "1439",
        "selected" : false,
        "regular" : "mis3",
        "shared_name" : "O74777",
        "Type" : "PomBase",
        "SUID" : 1439,
        "name" : "O74777"
      }
    }, {
      "data" : {
        "id" : "1438",
        "selected" : false,
        "regular" : "rsc9",
        "shared_name" : "Q9P7W8",
        "Type" : "PomBase",
        "SUID" : 1438,
        "name" : "Q9P7W8"
      }
    }, {
      "data" : {
        "id" : "1437",
        "selected" : false,
        "regular" : "naf1",
        "shared_name" : "O14360",
        "Type" : "PomBase",
        "SUID" : 1437,
        "name" : "O14360"
      }
    }, {
      "data" : {
        "id" : "1436",
        "selected" : false,
        "regular" : "eso1",
        "shared_name" : "O42917",
        "Type" : "PomBase",
        "SUID" : 1436,
        "name" : "O42917"
      }
    }, {
      "data" : {
        "id" : "1435",
        "selected" : false,
        "regular" : "ark1",
        "shared_name" : "O59790",
        "Type" : "PomBase",
        "SUID" : 1435,
        "name" : "O59790"
      }
    }, {
      "data" : {
        "id" : "1434",
        "selected" : false,
        "regular" : "gem1",
        "shared_name" : "O59781",
        "Type" : "PomBase",
        "SUID" : 1434,
        "name" : "O59781"
      }
    }, {
      "data" : {
        "id" : "1433",
        "selected" : false,
        "regular" : "nup186",
        "shared_name" : "P78847",
        "Type" : "PomBase",
        "SUID" : 1433,
        "name" : "P78847"
      }
    }, {
      "data" : {
        "id" : "1432",
        "selected" : false,
        "regular" : "SPAC1F5.02",
        "shared_name" : "Q10057",
        "Type" : "PomBase",
        "SUID" : 1432,
        "name" : "Q10057"
      }
    }, {
      "data" : {
        "id" : "1431",
        "selected" : false,
        "regular" : "SPAC13C5.01c",
        "shared_name" : "Q09682",
        "Type" : "PomBase",
        "SUID" : 1431,
        "name" : "Q09682"
      }
    }, {
      "data" : {
        "id" : "1430",
        "selected" : false,
        "regular" : "ucp7",
        "shared_name" : "O13773",
        "Type" : "PomBase",
        "SUID" : 1430,
        "name" : "O13773"
      }
    }, {
      "data" : {
        "id" : "1429",
        "selected" : false,
        "regular" : "ypt5",
        "shared_name" : "P36586",
        "Type" : "PomBase",
        "SUID" : 1429,
        "name" : "P36586"
      }
    }, {
      "data" : {
        "id" : "1428",
        "selected" : false,
        "regular" : "cwg2",
        "shared_name" : "P32434",
        "Type" : "PomBase",
        "SUID" : 1428,
        "name" : "P32434"
      }
    }, {
      "data" : {
        "id" : "1427",
        "selected" : false,
        "regular" : "SPAC9E9.09c",
        "shared_name" : "O14293",
        "Type" : "PomBase",
        "SUID" : 1427,
        "name" : "O14293"
      }
    }, {
      "data" : {
        "id" : "1426",
        "selected" : false,
        "regular" : "krp1",
        "shared_name" : "Q09175",
        "Type" : "PomBase",
        "SUID" : 1426,
        "name" : "Q09175"
      }
    }, {
      "data" : {
        "id" : "1425",
        "selected" : false,
        "regular" : "nak1",
        "shared_name" : "O75011",
        "Type" : "PomBase",
        "SUID" : 1425,
        "name" : "O75011"
      }
    }, {
      "data" : {
        "id" : "1424",
        "selected" : false,
        "regular" : "myo52",
        "shared_name" : "O94477",
        "Type" : "PomBase",
        "SUID" : 1424,
        "name" : "O94477"
      }
    }, {
      "data" : {
        "id" : "1423",
        "selected" : false,
        "regular" : "hsp60",
        "shared_name" : "Q09864",
        "Type" : "PomBase",
        "SUID" : 1423,
        "name" : "Q09864"
      }
    }, {
      "data" : {
        "id" : "1422",
        "selected" : false,
        "regular" : "trm112",
        "shared_name" : "Q09723",
        "Type" : "PomBase",
        "SUID" : 1422,
        "name" : "Q09723"
      }
    }, {
      "data" : {
        "id" : "1421",
        "selected" : false,
        "regular" : "pab1",
        "shared_name" : "Q12702",
        "Type" : "PomBase",
        "SUID" : 1421,
        "name" : "Q12702"
      }
    }, {
      "data" : {
        "id" : "1420",
        "selected" : false,
        "regular" : "vps4",
        "shared_name" : "Q09803",
        "Type" : "PomBase",
        "SUID" : 1420,
        "name" : "Q09803"
      }
    }, {
      "data" : {
        "id" : "1419",
        "selected" : false,
        "regular" : "vps41",
        "shared_name" : "Q9P7N3",
        "Type" : "PomBase",
        "SUID" : 1419,
        "name" : "Q9P7N3"
      }
    }, {
      "data" : {
        "id" : "1418",
        "selected" : false,
        "regular" : "mdm10",
        "shared_name" : "O13814",
        "Type" : "PomBase",
        "SUID" : 1418,
        "name" : "O13814"
      }
    }, {
      "data" : {
        "id" : "1417",
        "selected" : false,
        "regular" : "rpn9",
        "shared_name" : "Q9US13",
        "Type" : "PomBase",
        "SUID" : 1417,
        "name" : "Q9US13"
      }
    }, {
      "data" : {
        "id" : "1416",
        "selected" : false,
        "regular" : "SPAC17G6.11c",
        "shared_name" : "O13789",
        "Type" : "PomBase",
        "SUID" : 1416,
        "name" : "O13789"
      }
    }, {
      "data" : {
        "id" : "1415",
        "selected" : false,
        "regular" : "snf7",
        "shared_name" : "Q9P7F7",
        "Type" : "PomBase",
        "SUID" : 1415,
        "name" : "Q9P7F7"
      }
    }, {
      "data" : {
        "id" : "1414",
        "selected" : false,
        "regular" : "mtq2",
        "shared_name" : "Q9UT94",
        "Type" : "PomBase",
        "SUID" : 1414,
        "name" : "Q9UT94"
      }
    }, {
      "data" : {
        "id" : "1413",
        "selected" : false,
        "regular" : "ckb1",
        "shared_name" : "P40232",
        "Type" : "PomBase",
        "SUID" : 1413,
        "name" : "P40232"
      }
    }, {
      "data" : {
        "id" : "1412",
        "selected" : false,
        "regular" : "mnn9",
        "shared_name" : "O36022",
        "Type" : "PomBase",
        "SUID" : 1412,
        "name" : "O36022"
      }
    }, {
      "data" : {
        "id" : "1411",
        "selected" : false,
        "shared_name" : "Q9UU03",
        "Type" : "PomBase",
        "SUID" : 1411,
        "name" : "Q9UU03"
      }
    }, {
      "data" : {
        "id" : "1410",
        "selected" : false,
        "regular" : "bgs3",
        "shared_name" : "Q9P377",
        "Type" : "PomBase",
        "SUID" : 1410,
        "name" : "Q9P377"
      }
    }, {
      "data" : {
        "id" : "1409",
        "selected" : false,
        "regular" : "och1",
        "shared_name" : "Q9UTR6",
        "Type" : "PomBase",
        "SUID" : 1409,
        "name" : "Q9UTR6"
      }
    }, {
      "data" : {
        "id" : "1408",
        "selected" : false,
        "regular" : "SPBC1271.04c",
        "shared_name" : "O94337",
        "Type" : "PomBase",
        "SUID" : 1408,
        "name" : "O94337"
      }
    }, {
      "data" : {
        "id" : "1407",
        "selected" : false,
        "regular" : "its8",
        "shared_name" : "Q8WZK2",
        "Type" : "PomBase",
        "SUID" : 1407,
        "name" : "Q8WZK2"
      }
    }, {
      "data" : {
        "id" : "1406",
        "selected" : false,
        "regular" : "met7",
        "shared_name" : "O74742",
        "Type" : "PomBase",
        "SUID" : 1406,
        "name" : "O74742"
      }
    }, {
      "data" : {
        "id" : "1405",
        "selected" : false,
        "regular" : "SPBC409.19c",
        "shared_name" : "Q9UUA5",
        "Type" : "PomBase",
        "SUID" : 1405,
        "name" : "Q9UUA5"
      }
    }, {
      "data" : {
        "id" : "1404",
        "selected" : false,
        "regular" : "mdm34",
        "shared_name" : "Q9UUC9",
        "Type" : "PomBase",
        "SUID" : 1404,
        "name" : "Q9UUC9"
      }
    }, {
      "data" : {
        "id" : "1403",
        "selected" : false,
        "regular" : "pck2",
        "shared_name" : "P36583",
        "Type" : "PomBase",
        "SUID" : 1403,
        "name" : "P36583"
      }
    }, {
      "data" : {
        "id" : "1402",
        "selected" : false,
        "regular" : "ubr1",
        "shared_name" : "O60152",
        "Type" : "PomBase",
        "SUID" : 1402,
        "name" : "O60152"
      }
    }, {
      "data" : {
        "id" : "1401",
        "selected" : false,
        "regular" : "smi1",
        "shared_name" : "O14362",
        "Type" : "PomBase",
        "SUID" : 1401,
        "name" : "O14362"
      }
    }, {
      "data" : {
        "id" : "1400",
        "selected" : false,
        "regular" : "SPBC11C11.05",
        "shared_name" : "Q10196",
        "Type" : "PomBase",
        "SUID" : 1400,
        "name" : "Q10196"
      }
    }, {
      "data" : {
        "id" : "1399",
        "selected" : false,
        "regular" : "pob1",
        "shared_name" : "O74653",
        "Type" : "PomBase",
        "SUID" : 1399,
        "name" : "O74653"
      }
    }, {
      "data" : {
        "id" : "1398",
        "selected" : false,
        "regular" : "mae2",
        "shared_name" : "P40375",
        "Type" : "PomBase",
        "SUID" : 1398,
        "name" : "P40375"
      }
    }, {
      "data" : {
        "id" : "1397",
        "selected" : false,
        "regular" : "cap1",
        "shared_name" : "P36621",
        "Type" : "PomBase",
        "SUID" : 1397,
        "name" : "P36621"
      }
    }, {
      "data" : {
        "id" : "1396",
        "selected" : false,
        "regular" : "SPCC970.08",
        "shared_name" : "O74561",
        "Type" : "PomBase",
        "SUID" : 1396,
        "name" : "O74561"
      }
    }, {
      "data" : {
        "id" : "1395",
        "selected" : false,
        "regular" : "ump1",
        "shared_name" : "O74416",
        "Type" : "PomBase",
        "SUID" : 1395,
        "name" : "O74416"
      }
    }, {
      "data" : {
        "id" : "1394",
        "selected" : false,
        "regular" : "SPCC23B6.01c",
        "shared_name" : "Q9UUA1",
        "Type" : "PomBase",
        "SUID" : 1394,
        "name" : "Q9UUA1"
      }
    }, {
      "data" : {
        "id" : "1393",
        "selected" : false,
        "regular" : "mrpl6",
        "shared_name" : "Q09865",
        "Type" : "PomBase",
        "SUID" : 1393,
        "name" : "Q09865"
      }
    }, {
      "data" : {
        "id" : "1392",
        "selected" : false,
        "regular" : "mrpl11",
        "shared_name" : "Q09724",
        "Type" : "PomBase",
        "SUID" : 1392,
        "name" : "Q09724"
      }
    }, {
      "data" : {
        "id" : "1391",
        "selected" : false,
        "regular" : "mrp20",
        "shared_name" : "Q09727",
        "Type" : "PomBase",
        "SUID" : 1391,
        "name" : "Q09727"
      }
    }, {
      "data" : {
        "id" : "1390",
        "selected" : false,
        "regular" : "fol3",
        "shared_name" : "Q9UTD0",
        "Type" : "PomBase",
        "SUID" : 1390,
        "name" : "Q9UTD0"
      }
    }, {
      "data" : {
        "id" : "1389",
        "selected" : false,
        "regular" : "rsm24",
        "shared_name" : "Q09705",
        "Type" : "PomBase",
        "SUID" : 1389,
        "name" : "Q09705"
      }
    }, {
      "data" : {
        "id" : "1388",
        "selected" : false,
        "regular" : "SPAC4G8.09",
        "shared_name" : "Q09828",
        "Type" : "PomBase",
        "SUID" : 1388,
        "name" : "Q09828"
      }
    }, {
      "data" : {
        "id" : "1387",
        "selected" : false,
        "regular" : "mia40",
        "shared_name" : "P87059",
        "Type" : "PomBase",
        "SUID" : 1387,
        "name" : "P87059"
      }
    }, {
      "data" : {
        "id" : "1386",
        "selected" : false,
        "regular" : "mrpl27",
        "shared_name" : "Q5WRL1",
        "Type" : "PomBase",
        "SUID" : 1386,
        "name" : "Q5WRL1"
      }
    }, {
      "data" : {
        "id" : "1385",
        "selected" : false,
        "regular" : "img1",
        "shared_name" : "Q9UT87",
        "Type" : "PomBase",
        "SUID" : 1385,
        "name" : "Q9UT87"
      }
    }, {
      "data" : {
        "id" : "1384",
        "selected" : false,
        "regular" : "vas1",
        "shared_name" : "O14160",
        "Type" : "PomBase",
        "SUID" : 1384,
        "name" : "O14160"
      }
    }, {
      "data" : {
        "id" : "1383",
        "selected" : false,
        "regular" : "mrpl28",
        "shared_name" : "O14181",
        "Type" : "PomBase",
        "SUID" : 1383,
        "name" : "O14181"
      }
    }, {
      "data" : {
        "id" : "1382",
        "selected" : false,
        "regular" : "mrpl40",
        "shared_name" : "O14178",
        "Type" : "PomBase",
        "SUID" : 1382,
        "name" : "O14178"
      }
    }, {
      "data" : {
        "id" : "1381",
        "selected" : false,
        "regular" : "ugo1",
        "shared_name" : "Q9UTF8",
        "Type" : "PomBase",
        "SUID" : 1381,
        "name" : "Q9UTF8"
      }
    }, {
      "data" : {
        "id" : "1380",
        "selected" : false,
        "regular" : "mrp10",
        "shared_name" : "O13973",
        "Type" : "PomBase",
        "SUID" : 1380,
        "name" : "O13973"
      }
    }, {
      "data" : {
        "id" : "1379",
        "selected" : false,
        "regular" : "mtx1",
        "shared_name" : "Q9HE00",
        "Type" : "PomBase",
        "SUID" : 1379,
        "name" : "Q9HE00"
      }
    }, {
      "data" : {
        "id" : "1378",
        "selected" : false,
        "regular" : "mrpl19",
        "shared_name" : "Q9UTK2",
        "Type" : "PomBase",
        "SUID" : 1378,
        "name" : "Q9UTK2"
      }
    }, {
      "data" : {
        "id" : "1377",
        "selected" : false,
        "regular" : "rim1",
        "shared_name" : "O14087",
        "Type" : "PomBase",
        "SUID" : 1377,
        "name" : "O14087"
      }
    }, {
      "data" : {
        "id" : "1376",
        "selected" : false,
        "regular" : "dia4",
        "shared_name" : "Q9UTB2",
        "Type" : "PomBase",
        "SUID" : 1376,
        "name" : "Q9UTB2"
      }
    }, {
      "data" : {
        "id" : "1375",
        "selected" : false,
        "regular" : "mrps9",
        "shared_name" : "O14006",
        "Type" : "PomBase",
        "SUID" : 1375,
        "name" : "O14006"
      }
    }, {
      "data" : {
        "id" : "1374",
        "selected" : false,
        "regular" : "slm5",
        "shared_name" : "Q9P6I0",
        "Type" : "PomBase",
        "SUID" : 1374,
        "name" : "Q9P6I0"
      }
    }, {
      "data" : {
        "id" : "1373",
        "selected" : false,
        "regular" : "mrpl8",
        "shared_name" : "O94345",
        "Type" : "PomBase",
        "SUID" : 1373,
        "name" : "O94345"
      }
    }, {
      "data" : {
        "id" : "1372",
        "selected" : false,
        "regular" : "mim1",
        "shared_name" : "Q9C1W7",
        "Type" : "PomBase",
        "SUID" : 1372,
        "name" : "Q9C1W7"
      }
    }, {
      "data" : {
        "id" : "1371",
        "selected" : false,
        "regular" : "mef1",
        "shared_name" : "Q9USZ1",
        "Type" : "PomBase",
        "SUID" : 1371,
        "name" : "Q9USZ1"
      }
    }, {
      "data" : {
        "id" : "1370",
        "selected" : false,
        "regular" : "mrps28",
        "shared_name" : "O13602",
        "Type" : "PomBase",
        "SUID" : 1370,
        "name" : "O13602"
      }
    }, {
      "data" : {
        "id" : "1369",
        "selected" : false,
        "regular" : "SPBC2F12.10",
        "shared_name" : "O14341",
        "Type" : "PomBase",
        "SUID" : 1369,
        "name" : "O14341"
      }
    }, {
      "data" : {
        "id" : "1368",
        "selected" : false,
        "regular" : "mrpl7",
        "shared_name" : "O14337",
        "Type" : "PomBase",
        "SUID" : 1368,
        "name" : "O14337"
      }
    }, {
      "data" : {
        "id" : "1367",
        "selected" : false,
        "regular" : "tuf1",
        "shared_name" : "Q9Y700",
        "Type" : "PomBase",
        "SUID" : 1367,
        "name" : "Q9Y700"
      }
    }, {
      "data" : {
        "id" : "1366",
        "selected" : false,
        "regular" : "mrpl10",
        "shared_name" : "Q9Y7M5",
        "Type" : "PomBase",
        "SUID" : 1366,
        "name" : "Q9Y7M5"
      }
    }, {
      "data" : {
        "id" : "1365",
        "selected" : false,
        "regular" : "rsm23",
        "shared_name" : "O59677",
        "Type" : "PomBase",
        "SUID" : 1365,
        "name" : "O59677"
      }
    }, {
      "data" : {
        "id" : "1364",
        "selected" : false,
        "regular" : "mrpl24",
        "shared_name" : "O60091",
        "Type" : "PomBase",
        "SUID" : 1364,
        "name" : "O60091"
      }
    }, {
      "data" : {
        "id" : "1363",
        "selected" : false,
        "regular" : "mrp7",
        "shared_name" : "Q9HDV5",
        "Type" : "PomBase",
        "SUID" : 1363,
        "name" : "Q9HDV5"
      }
    }, {
      "data" : {
        "id" : "1362",
        "selected" : false,
        "regular" : "oxa102",
        "shared_name" : "O43092",
        "Type" : "PomBase",
        "SUID" : 1362,
        "name" : "O43092"
      }
    }, {
      "data" : {
        "id" : "1361",
        "selected" : false,
        "regular" : "SPBP4H10.15",
        "shared_name" : "Q9P7D4",
        "Type" : "PomBase",
        "SUID" : 1361,
        "name" : "Q9P7D4"
      }
    }, {
      "data" : {
        "id" : "1360",
        "selected" : false,
        "regular" : "rsm27",
        "shared_name" : "O14358",
        "Type" : "PomBase",
        "SUID" : 1360,
        "name" : "O14358"
      }
    }, {
      "data" : {
        "id" : "1359",
        "selected" : false,
        "regular" : "mrpl16",
        "shared_name" : "Q9Y822",
        "Type" : "PomBase",
        "SUID" : 1359,
        "name" : "Q9Y822"
      }
    }, {
      "data" : {
        "id" : "1358",
        "selected" : false,
        "regular" : "SPBC21C3.04c",
        "shared_name" : "Q9P7L9",
        "Type" : "PomBase",
        "SUID" : 1358,
        "name" : "Q9P7L9"
      }
    }, {
      "data" : {
        "id" : "1357",
        "selected" : false,
        "regular" : "SPBC1677.03c",
        "shared_name" : "O94634",
        "Type" : "PomBase",
        "SUID" : 1357,
        "name" : "O94634"
      }
    }, {
      "data" : {
        "id" : "1356",
        "selected" : false,
        "regular" : "mrpl23",
        "shared_name" : "O60118",
        "Type" : "PomBase",
        "SUID" : 1356,
        "name" : "O60118"
      }
    }, {
      "data" : {
        "id" : "1355",
        "selected" : false,
        "regular" : "msd1",
        "shared_name" : "O94242",
        "Type" : "PomBase",
        "SUID" : 1355,
        "name" : "O94242"
      }
    }, {
      "data" : {
        "id" : "1354",
        "selected" : false,
        "regular" : "mrps8",
        "shared_name" : "O74956",
        "Type" : "PomBase",
        "SUID" : 1354,
        "name" : "O74956"
      }
    }, {
      "data" : {
        "id" : "1353",
        "selected" : false,
        "regular" : "mdj1",
        "shared_name" : "P87239",
        "Type" : "PomBase",
        "SUID" : 1353,
        "name" : "P87239"
      }
    }, {
      "data" : {
        "id" : "1352",
        "selected" : false,
        "regular" : "rml2",
        "shared_name" : "Q9Y7P4",
        "Type" : "PomBase",
        "SUID" : 1352,
        "name" : "Q9Y7P4"
      }
    }, {
      "data" : {
        "id" : "1351",
        "selected" : false,
        "regular" : "ism1",
        "shared_name" : "Q9USL3",
        "Type" : "PomBase",
        "SUID" : 1351,
        "name" : "Q9USL3"
      }
    }, {
      "data" : {
        "id" : "1350",
        "selected" : false,
        "regular" : "sws2",
        "shared_name" : "O59772",
        "Type" : "PomBase",
        "SUID" : 1350,
        "name" : "O59772"
      }
    }, {
      "data" : {
        "id" : "1349",
        "selected" : false,
        "regular" : "mnp1",
        "shared_name" : "Q9USJ9",
        "Type" : "PomBase",
        "SUID" : 1349,
        "name" : "Q9USJ9"
      }
    }, {
      "data" : {
        "id" : "1348",
        "selected" : false,
        "regular" : "isa1",
        "shared_name" : "P78859",
        "Type" : "PomBase",
        "SUID" : 1348,
        "name" : "P78859"
      }
    }, {
      "data" : {
        "id" : "1347",
        "selected" : false,
        "regular" : "msk1",
        "shared_name" : "O74858",
        "Type" : "PomBase",
        "SUID" : 1347,
        "name" : "O74858"
      }
    }, {
      "data" : {
        "id" : "1346",
        "selected" : false,
        "regular" : "mrpl17",
        "shared_name" : "O94398",
        "Type" : "PomBase",
        "SUID" : 1346,
        "name" : "O94398"
      }
    }, {
      "data" : {
        "id" : "1345",
        "selected" : false,
        "regular" : "rsm19",
        "shared_name" : "Q9US30",
        "Type" : "PomBase",
        "SUID" : 1345,
        "name" : "Q9US30"
      }
    }, {
      "data" : {
        "id" : "1344",
        "selected" : false,
        "regular" : "tim10",
        "shared_name" : "Q9UTE9",
        "Type" : "PomBase",
        "SUID" : 1344,
        "name" : "Q9UTE9"
      }
    }, {
      "data" : {
        "id" : "1343",
        "selected" : false,
        "regular" : "mrp17",
        "shared_name" : "Q9UT82",
        "Type" : "PomBase",
        "SUID" : 1343,
        "name" : "Q9UT82"
      }
    }, {
      "data" : {
        "id" : "1342",
        "selected" : false,
        "regular" : "mrpl1",
        "shared_name" : "Q9P6M9",
        "Type" : "PomBase",
        "SUID" : 1342,
        "name" : "Q9P6M9"
      }
    }, {
      "data" : {
        "id" : "1341",
        "selected" : false,
        "regular" : "mrps5",
        "shared_name" : "Q10234",
        "Type" : "PomBase",
        "SUID" : 1341,
        "name" : "Q10234"
      }
    }, {
      "data" : {
        "id" : "1340",
        "selected" : false,
        "regular" : "mrps12",
        "shared_name" : "O14182",
        "Type" : "PomBase",
        "SUID" : 1340,
        "name" : "O14182"
      }
    }, {
      "data" : {
        "id" : "1339",
        "selected" : false,
        "regular" : "mrpl9",
        "shared_name" : "Q9P6P6",
        "Type" : "PomBase",
        "SUID" : 1339,
        "name" : "Q9P6P6"
      }
    }, {
      "data" : {
        "id" : "1338",
        "selected" : false,
        "regular" : "mrp4",
        "shared_name" : "O13970",
        "Type" : "PomBase",
        "SUID" : 1338,
        "name" : "O13970"
      }
    }, {
      "data" : {
        "id" : "1337",
        "selected" : false,
        "regular" : "SPAC16E8.10c",
        "shared_name" : "O13744",
        "Type" : "PomBase",
        "SUID" : 1337,
        "name" : "O13744"
      }
    }, {
      "data" : {
        "id" : "1336",
        "selected" : false,
        "regular" : "SPAC27E2.06c",
        "shared_name" : "O14000",
        "Type" : "PomBase",
        "SUID" : 1336,
        "name" : "O14000"
      }
    }, {
      "data" : {
        "id" : "1335",
        "selected" : false,
        "regular" : "mrp51",
        "shared_name" : "O42855",
        "Type" : "PomBase",
        "SUID" : 1335,
        "name" : "O42855"
      }
    }, {
      "data" : {
        "id" : "1334",
        "selected" : false,
        "regular" : "SPAC17C9.06",
        "shared_name" : "Q10478",
        "Type" : "PomBase",
        "SUID" : 1334,
        "name" : "Q10478"
      }
    }, {
      "data" : {
        "id" : "1333",
        "selected" : false,
        "regular" : "mrps18",
        "shared_name" : "O13882",
        "Type" : "PomBase",
        "SUID" : 1333,
        "name" : "O13882"
      }
    }, {
      "data" : {
        "id" : "1332",
        "selected" : false,
        "regular" : "SPBC1271.15c",
        "shared_name" : "O59683",
        "Type" : "PomBase",
        "SUID" : 1332,
        "name" : "O59683"
      }
    }, {
      "data" : {
        "id" : "1331",
        "selected" : false,
        "regular" : "mrp21",
        "shared_name" : "Q8WZK1",
        "Type" : "PomBase",
        "SUID" : 1331,
        "name" : "Q8WZK1"
      }
    }, {
      "data" : {
        "id" : "1330",
        "selected" : false,
        "regular" : "SPBC947.15c",
        "shared_name" : "O43090",
        "Type" : "PomBase",
        "SUID" : 1330,
        "name" : "O43090"
      }
    }, {
      "data" : {
        "id" : "1329",
        "selected" : false,
        "regular" : "mrps17",
        "shared_name" : "Q9UUB0",
        "Type" : "PomBase",
        "SUID" : 1329,
        "name" : "Q9UUB0"
      }
    }, {
      "data" : {
        "id" : "1328",
        "selected" : false,
        "regular" : "mss116",
        "shared_name" : "O13622",
        "Type" : "PomBase",
        "SUID" : 1328,
        "name" : "O13622"
      }
    }, {
      "data" : {
        "id" : "1327",
        "selected" : false,
        "regular" : "SPBC18H10.17c",
        "shared_name" : "O60147",
        "Type" : "PomBase",
        "SUID" : 1327,
        "name" : "O60147"
      }
    }, {
      "data" : {
        "id" : "1326",
        "selected" : false,
        "regular" : "SPBC3H7.04",
        "shared_name" : "O74379",
        "Type" : "PomBase",
        "SUID" : 1326,
        "name" : "O74379"
      }
    }, {
      "data" : {
        "id" : "1325",
        "selected" : false,
        "regular" : "pyr1",
        "shared_name" : "Q9UUE1",
        "Type" : "PomBase",
        "SUID" : 1325,
        "name" : "Q9UUE1"
      }
    }, {
      "data" : {
        "id" : "1324",
        "selected" : false,
        "regular" : "SPBC24C6.03",
        "shared_name" : "O74765",
        "Type" : "PomBase",
        "SUID" : 1324,
        "name" : "O74765"
      }
    }, {
      "data" : {
        "id" : "1323",
        "selected" : false,
        "regular" : "hsp78",
        "shared_name" : "O74402",
        "Type" : "PomBase",
        "SUID" : 1323,
        "name" : "O74402"
      }
    }, {
      "data" : {
        "id" : "1322",
        "selected" : false,
        "regular" : "yml6",
        "shared_name" : "O74801",
        "Type" : "PomBase",
        "SUID" : 1322,
        "name" : "O74801"
      }
    }, {
      "data" : {
        "id" : "1321",
        "selected" : false,
        "regular" : "SPBC15D4.11c",
        "shared_name" : "O74316",
        "Type" : "PomBase",
        "SUID" : 1321,
        "name" : "O74316"
      }
    }, {
      "data" : {
        "id" : "1320",
        "selected" : false,
        "regular" : "mgm101",
        "shared_name" : "O14354",
        "Type" : "PomBase",
        "SUID" : 1320,
        "name" : "O14354"
      }
    }, {
      "data" : {
        "id" : "1319",
        "selected" : false,
        "regular" : "SPBC776.07",
        "shared_name" : "O94675",
        "Type" : "PomBase",
        "SUID" : 1319,
        "name" : "O94675"
      }
    }, {
      "data" : {
        "id" : "1318",
        "selected" : false,
        "regular" : "mrpl38",
        "shared_name" : "O94292",
        "Type" : "PomBase",
        "SUID" : 1318,
        "name" : "O94292"
      }
    }, {
      "data" : {
        "id" : "1317",
        "selected" : false,
        "regular" : "SPBC13G1.01c",
        "shared_name" : "O60063",
        "Type" : "PomBase",
        "SUID" : 1317,
        "name" : "O60063"
      }
    }, {
      "data" : {
        "id" : "1316",
        "selected" : false,
        "regular" : "rsm10",
        "shared_name" : "O60186",
        "Type" : "PomBase",
        "SUID" : 1316,
        "name" : "O60186"
      }
    }, {
      "data" : {
        "id" : "1315",
        "selected" : false,
        "regular" : "grx4",
        "shared_name" : "O74790",
        "Type" : "PomBase",
        "SUID" : 1315,
        "name" : "O74790"
      }
    }, {
      "data" : {
        "id" : "1314",
        "selected" : false,
        "regular" : "mrpl3",
        "shared_name" : "O43042",
        "Type" : "PomBase",
        "SUID" : 1314,
        "name" : "O43042"
      }
    }, {
      "data" : {
        "id" : "1313",
        "selected" : false,
        "regular" : "rsm25",
        "shared_name" : "O42911",
        "Type" : "PomBase",
        "SUID" : 1313,
        "name" : "O42911"
      }
    }, {
      "data" : {
        "id" : "1312",
        "selected" : false,
        "regular" : "mrpl15",
        "shared_name" : "Q9Y7Z7",
        "Type" : "PomBase",
        "SUID" : 1312,
        "name" : "Q9Y7Z7"
      }
    }, {
      "data" : {
        "id" : "1311",
        "selected" : false,
        "regular" : "mfs1",
        "shared_name" : "O74952",
        "Type" : "PomBase",
        "SUID" : 1311,
        "name" : "O74952"
      }
    }, {
      "data" : {
        "id" : "1310",
        "selected" : false,
        "regular" : "mrpl4",
        "shared_name" : "P87232",
        "Type" : "PomBase",
        "SUID" : 1310,
        "name" : "P87232"
      }
    }, {
      "data" : {
        "id" : "1309",
        "selected" : false,
        "regular" : "mrpl20",
        "shared_name" : "O94723",
        "Type" : "PomBase",
        "SUID" : 1309,
        "name" : "O94723"
      }
    }, {
      "data" : {
        "id" : "1308",
        "selected" : false,
        "regular" : "mrpl31",
        "shared_name" : "Q9UR27",
        "Type" : "PomBase",
        "SUID" : 1308,
        "name" : "Q9UR27"
      }
    }, {
      "data" : {
        "id" : "1307",
        "selected" : false,
        "regular" : "mrpl37",
        "shared_name" : "Q9Y7U8",
        "Type" : "PomBase",
        "SUID" : 1307,
        "name" : "Q9Y7U8"
      }
    }, {
      "data" : {
        "id" : "1306",
        "selected" : false,
        "regular" : "pka1",
        "shared_name" : "P40376",
        "Type" : "PomBase",
        "SUID" : 1306,
        "name" : "P40376"
      }
    }, {
      "data" : {
        "id" : "1305",
        "selected" : false,
        "regular" : "sol1",
        "shared_name" : "O74365",
        "Type" : "PomBase",
        "SUID" : 1305,
        "name" : "O74365"
      }
    }, {
      "data" : {
        "id" : "1304",
        "selected" : false,
        "regular" : "ppa2",
        "shared_name" : "P23636",
        "Type" : "PomBase",
        "SUID" : 1304,
        "name" : "P23636"
      }
    }, {
      "data" : {
        "id" : "1303",
        "selected" : false,
        "shared_name" : "Q9UU00",
        "Type" : "PomBase",
        "SUID" : 1303,
        "name" : "Q9UU00"
      }
    }, {
      "data" : {
        "id" : "1302",
        "selected" : false,
        "regular" : "wee1",
        "shared_name" : "P07527",
        "Type" : "PomBase",
        "SUID" : 1302,
        "name" : "P07527"
      }
    }, {
      "data" : {
        "id" : "1301",
        "selected" : false,
        "regular" : "sec14",
        "shared_name" : "Q10137",
        "Type" : "PomBase",
        "SUID" : 1301,
        "name" : "Q10137"
      }
    }, {
      "data" : {
        "id" : "1300",
        "selected" : false,
        "regular" : "SPAC17A5.08",
        "shared_name" : "O13770",
        "Type" : "PomBase",
        "SUID" : 1300,
        "name" : "O13770"
      }
    }, {
      "data" : {
        "id" : "1299",
        "selected" : false,
        "regular" : "alo1",
        "shared_name" : "Q9HDX8",
        "Type" : "PomBase",
        "SUID" : 1299,
        "name" : "Q9HDX8"
      }
    }, {
      "data" : {
        "id" : "1298",
        "selected" : false,
        "regular" : "sdo1",
        "shared_name" : "O14179",
        "Type" : "PomBase",
        "SUID" : 1298,
        "name" : "O14179"
      }
    }, {
      "data" : {
        "id" : "1297",
        "selected" : false,
        "regular" : "scd1",
        "shared_name" : "P40995",
        "Type" : "PomBase",
        "SUID" : 1297,
        "name" : "P40995"
      }
    }, {
      "data" : {
        "id" : "1296",
        "selected" : false,
        "regular" : "SPAC637.06",
        "shared_name" : "P78817",
        "Type" : "PomBase",
        "SUID" : 1296,
        "name" : "P78817"
      }
    }, {
      "data" : {
        "id" : "1295",
        "selected" : false,
        "regular" : "pmp1",
        "shared_name" : "O13453",
        "Type" : "PomBase",
        "SUID" : 1295,
        "name" : "O13453"
      }
    }, {
      "data" : {
        "id" : "1294",
        "selected" : false,
        "regular" : "mbx1",
        "shared_name" : "O42954",
        "Type" : "PomBase",
        "SUID" : 1294,
        "name" : "O42954"
      }
    }, {
      "data" : {
        "id" : "1293",
        "selected" : false,
        "regular" : "fim1",
        "shared_name" : "O59945",
        "Type" : "PomBase",
        "SUID" : 1293,
        "name" : "O59945"
      }
    }, {
      "data" : {
        "id" : "1292",
        "selected" : false,
        "regular" : "ipk1",
        "shared_name" : "Q9USK0",
        "Type" : "PomBase",
        "SUID" : 1292,
        "name" : "Q9USK0"
      }
    }, {
      "data" : {
        "id" : "1291",
        "selected" : false,
        "regular" : "rga8",
        "shared_name" : "Q09697",
        "Type" : "PomBase",
        "SUID" : 1291,
        "name" : "Q09697"
      }
    }, {
      "data" : {
        "id" : "1290",
        "selected" : false,
        "regular" : "SPAC6F12.06",
        "shared_name" : "O14224",
        "Type" : "PomBase",
        "SUID" : 1290,
        "name" : "O14224"
      }
    }, {
      "data" : {
        "id" : "1289",
        "selected" : false,
        "regular" : "med6",
        "shared_name" : "Q9US45",
        "Type" : "PomBase",
        "SUID" : 1289,
        "name" : "Q9US45"
      }
    }, {
      "data" : {
        "id" : "1288",
        "selected" : false,
        "regular" : "hsr1",
        "shared_name" : "Q10076",
        "Type" : "PomBase",
        "SUID" : 1288,
        "name" : "Q10076"
      }
    }, {
      "data" : {
        "id" : "1287",
        "selected" : false,
        "regular" : "ras1",
        "shared_name" : "P08647",
        "Type" : "PomBase",
        "SUID" : 1287,
        "name" : "P08647"
      }
    }, {
      "data" : {
        "id" : "1286",
        "selected" : false,
        "regular" : "end4",
        "shared_name" : "Q9P6L5",
        "Type" : "PomBase",
        "SUID" : 1286,
        "name" : "Q9P6L5"
      }
    }, {
      "data" : {
        "id" : "1285",
        "selected" : false,
        "regular" : "sec66",
        "shared_name" : "Q9UUA4",
        "Type" : "PomBase",
        "SUID" : 1285,
        "name" : "Q9UUA4"
      }
    }, {
      "data" : {
        "id" : "1284",
        "selected" : false,
        "regular" : "ceg1",
        "shared_name" : "P40997",
        "Type" : "PomBase",
        "SUID" : 1284,
        "name" : "P40997"
      }
    }, {
      "data" : {
        "id" : "1283",
        "selected" : false,
        "regular" : "lac1",
        "shared_name" : "O59735",
        "Type" : "PomBase",
        "SUID" : 1283,
        "name" : "O59735"
      }
    }, {
      "data" : {
        "id" : "1282",
        "selected" : false,
        "regular" : "skh1",
        "shared_name" : "Q9Y884",
        "Type" : "PomBase",
        "SUID" : 1282,
        "name" : "Q9Y884"
      }
    }, {
      "data" : {
        "id" : "1281",
        "selected" : false,
        "regular" : "SPCC553.02",
        "shared_name" : "O74940",
        "Type" : "PomBase",
        "SUID" : 1281,
        "name" : "O74940"
      }
    }, {
      "data" : {
        "id" : "1280",
        "selected" : false,
        "regular" : "trm8",
        "shared_name" : "Q96WV1",
        "Type" : "PomBase",
        "SUID" : 1280,
        "name" : "Q96WV1"
      }
    }, {
      "data" : {
        "id" : "1279",
        "selected" : false,
        "regular" : "sti1",
        "shared_name" : "Q9USI5",
        "Type" : "PomBase",
        "SUID" : 1279,
        "name" : "Q9USI5"
      }
    } ],
    "edges" : [ {
      "data" : {
        "id" : "2789",
        "source" : "2284",
        "target" : "2283",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2789,
        "name" : "Q9HFR0 (pp) Q10990",
        "interaction" : "pp",
        "shared_name" : "Q9HFR0 (pp) Q10990",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2788",
        "source" : "2283",
        "target" : "2280",
        "selected" : false,
        "EdgeBetweenness" : 278.0,
        "SUID" : 2788,
        "name" : "Q10990 (pp) O94308",
        "interaction" : "pp",
        "shared_name" : "Q10990 (pp) O94308",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2787",
        "source" : "2283",
        "target" : "2279",
        "selected" : false,
        "EdgeBetweenness" : 278.0,
        "SUID" : 2787,
        "name" : "Q10990 (pp) O13807",
        "interaction" : "pp",
        "shared_name" : "Q10990 (pp) O13807",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2786",
        "source" : "2283",
        "target" : "2278",
        "selected" : false,
        "EdgeBetweenness" : 1096.0,
        "SUID" : 2786,
        "name" : "Q10990 (pp) O14122",
        "interaction" : "pp",
        "shared_name" : "Q10990 (pp) O14122",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2785",
        "source" : "2282",
        "target" : "2281",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 2785,
        "name" : "O94444 (pp) P87048",
        "interaction" : "pp",
        "shared_name" : "O94444 (pp) P87048",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2784",
        "source" : "2280",
        "target" : "2279",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2784,
        "name" : "O94308 (pp) O13807",
        "interaction" : "pp",
        "shared_name" : "O94308 (pp) O13807",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2783",
        "source" : "2278",
        "target" : "2202",
        "selected" : false,
        "EdgeBetweenness" : 1579.0,
        "SUID" : 2783,
        "name" : "O14122 (pp) Q10426",
        "interaction" : "pp",
        "shared_name" : "O14122 (pp) Q10426",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2782",
        "source" : "2278",
        "target" : "2201",
        "selected" : false,
        "EdgeBetweenness" : 299.0,
        "SUID" : 2782,
        "name" : "O14122 (pp) O94276",
        "interaction" : "pp",
        "shared_name" : "O14122 (pp) O94276",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2781",
        "source" : "2277",
        "target" : "2276",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2781,
        "name" : "Q9UUL2 (pp) O14129",
        "interaction" : "pp",
        "shared_name" : "Q9UUL2 (pp) O14129",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2780",
        "source" : "2275",
        "target" : "2274",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2780,
        "name" : "O74986 (pp) O43070",
        "interaction" : "pp",
        "shared_name" : "O74986 (pp) O43070",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2779",
        "source" : "2273",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 78.16666667,
        "SUID" : 2779,
        "name" : "O74370 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "O74370 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2778",
        "source" : "2273",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 64.5,
        "SUID" : 2778,
        "name" : "O74370 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "O74370 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2777",
        "source" : "2273",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 56.33333333,
        "SUID" : 2777,
        "name" : "O74370 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O74370 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2776",
        "source" : "2273",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 81.0,
        "SUID" : 2776,
        "name" : "O74370 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "O74370 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2775",
        "source" : "2272",
        "target" : "2095",
        "selected" : false,
        "EdgeBetweenness" : 73.5,
        "SUID" : 2775,
        "name" : "P39964 (pp) O94620",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O94620",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2774",
        "source" : "2272",
        "target" : "2079",
        "selected" : false,
        "EdgeBetweenness" : 96.16666667,
        "SUID" : 2774,
        "name" : "P39964 (pp) Q9UU80",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9UU80",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2773",
        "source" : "2272",
        "target" : "2078",
        "selected" : false,
        "EdgeBetweenness" : 96.16666667,
        "SUID" : 2773,
        "name" : "P39964 (pp) Q09909",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q09909",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2772",
        "source" : "2272",
        "target" : "2158",
        "selected" : false,
        "EdgeBetweenness" : 88.93333333,
        "SUID" : 2772,
        "name" : "P39964 (pp) Q09882",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q09882",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2771",
        "source" : "2272",
        "target" : "2093",
        "selected" : false,
        "EdgeBetweenness" : 72.73333333,
        "SUID" : 2771,
        "name" : "P39964 (pp) Q9USV3",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9USV3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2770",
        "source" : "2272",
        "target" : "2100",
        "selected" : false,
        "EdgeBetweenness" : 72.73333333,
        "SUID" : 2770,
        "name" : "P39964 (pp) O13615",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O13615",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2769",
        "source" : "2272",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 23.16666667,
        "SUID" : 2769,
        "name" : "P39964 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2768",
        "source" : "2272",
        "target" : "2077",
        "selected" : false,
        "EdgeBetweenness" : 2877.66666667,
        "SUID" : 2768,
        "name" : "P39964 (pp) Q9P7R9",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9P7R9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2767",
        "source" : "2272",
        "target" : "2094",
        "selected" : false,
        "EdgeBetweenness" : 72.73333333,
        "SUID" : 2767,
        "name" : "P39964 (pp) P87312",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) P87312",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2766",
        "source" : "2272",
        "target" : "2156",
        "selected" : false,
        "EdgeBetweenness" : 68.11298701,
        "SUID" : 2766,
        "name" : "P39964 (pp) O94316",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O94316",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2765",
        "source" : "2272",
        "target" : "2103",
        "selected" : false,
        "EdgeBetweenness" : 73.5,
        "SUID" : 2765,
        "name" : "P39964 (pp) Q10163",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q10163",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2764",
        "source" : "2272",
        "target" : "2102",
        "selected" : false,
        "EdgeBetweenness" : 89.83333333,
        "SUID" : 2764,
        "name" : "P39964 (pp) O42661",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O42661",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2763",
        "source" : "2272",
        "target" : "2076",
        "selected" : false,
        "EdgeBetweenness" : 96.16666667,
        "SUID" : 2763,
        "name" : "P39964 (pp) Q9UUC6",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9UUC6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2762",
        "source" : "2272",
        "target" : "2075",
        "selected" : false,
        "EdgeBetweenness" : 96.16666667,
        "SUID" : 2762,
        "name" : "P39964 (pp) O59734",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O59734",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2761",
        "source" : "2272",
        "target" : "2160",
        "selected" : false,
        "EdgeBetweenness" : 97.99393939,
        "SUID" : 2761,
        "name" : "P39964 (pp) O59706",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O59706",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2760",
        "source" : "2272",
        "target" : "2074",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2760,
        "name" : "P39964 (pp) Q9P7L8",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9P7L8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2759",
        "source" : "2272",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 126.33333333,
        "SUID" : 2759,
        "name" : "P39964 (pp) O13900",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O13900",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2758",
        "source" : "2272",
        "target" : "2159",
        "selected" : false,
        "EdgeBetweenness" : 261.16363636,
        "SUID" : 2758,
        "name" : "P39964 (pp) Q9UUI3",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9UUI3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2757",
        "source" : "2272",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 126.33333333,
        "SUID" : 2757,
        "name" : "P39964 (pp) Q9UTT2",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9UTT2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2756",
        "source" : "2272",
        "target" : "2099",
        "selected" : false,
        "EdgeBetweenness" : 126.33333333,
        "SUID" : 2756,
        "name" : "P39964 (pp) Q10178",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q10178",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2755",
        "source" : "2272",
        "target" : "2157",
        "selected" : false,
        "EdgeBetweenness" : 72.7,
        "SUID" : 2755,
        "name" : "P39964 (pp) O14187",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O14187",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2754",
        "source" : "2272",
        "target" : "2096",
        "selected" : false,
        "EdgeBetweenness" : 89.83333333,
        "SUID" : 2754,
        "name" : "P39964 (pp) Q9UT24",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9UT24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2753",
        "source" : "2272",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 35.59393939,
        "SUID" : 2753,
        "name" : "P39964 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2752",
        "source" : "2272",
        "target" : "2073",
        "selected" : false,
        "EdgeBetweenness" : 96.16666667,
        "SUID" : 2752,
        "name" : "P39964 (pp) O59733",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O59733",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2751",
        "source" : "2272",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 39.01478697,
        "SUID" : 2751,
        "name" : "P39964 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2750",
        "source" : "2272",
        "target" : "2072",
        "selected" : false,
        "EdgeBetweenness" : 96.16666667,
        "SUID" : 2750,
        "name" : "P39964 (pp) O42643",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O42643",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2749",
        "source" : "2272",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 96.16666667,
        "SUID" : 2749,
        "name" : "P39964 (pp) O14161",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O14161",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2748",
        "source" : "2272",
        "target" : "2070",
        "selected" : false,
        "EdgeBetweenness" : 78.16666667,
        "SUID" : 2748,
        "name" : "P39964 (pp) O74772",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O74772",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2747",
        "source" : "2272",
        "target" : "2069",
        "selected" : false,
        "EdgeBetweenness" : 135.66666667,
        "SUID" : 2747,
        "name" : "P39964 (pp) Q9P7C5",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9P7C5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2746",
        "source" : "2272",
        "target" : "2214",
        "selected" : false,
        "EdgeBetweenness" : 29.16666667,
        "SUID" : 2746,
        "name" : "P39964 (pp) O74517",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) O74517",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2745",
        "source" : "2272",
        "target" : "2097",
        "selected" : false,
        "EdgeBetweenness" : 89.83333333,
        "SUID" : 2745,
        "name" : "P39964 (pp) Q9USX8",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9USX8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2744",
        "source" : "2272",
        "target" : "2068",
        "selected" : false,
        "EdgeBetweenness" : 96.16666667,
        "SUID" : 2744,
        "name" : "P39964 (pp) Q9Y805",
        "interaction" : "pp",
        "shared_name" : "P39964 (pp) Q9Y805",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2743",
        "source" : "2271",
        "target" : "2076",
        "selected" : false,
        "EdgeBetweenness" : 82.16666667,
        "SUID" : 2743,
        "name" : "P87126 (pp) Q9UUC6",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q9UUC6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2742",
        "source" : "2271",
        "target" : "2102",
        "selected" : false,
        "EdgeBetweenness" : 78.5,
        "SUID" : 2742,
        "name" : "P87126 (pp) O42661",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O42661",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2741",
        "source" : "2271",
        "target" : "2095",
        "selected" : false,
        "EdgeBetweenness" : 63.0,
        "SUID" : 2741,
        "name" : "P87126 (pp) O94620",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O94620",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2740",
        "source" : "2271",
        "target" : "2100",
        "selected" : false,
        "EdgeBetweenness" : 61.4,
        "SUID" : 2740,
        "name" : "P87126 (pp) O13615",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O13615",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2739",
        "source" : "2271",
        "target" : "2079",
        "selected" : false,
        "EdgeBetweenness" : 82.16666667,
        "SUID" : 2739,
        "name" : "P87126 (pp) Q9UU80",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q9UU80",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2738",
        "source" : "2271",
        "target" : "2060",
        "selected" : false,
        "EdgeBetweenness" : 126.66666667,
        "SUID" : 2738,
        "name" : "P87126 (pp) Q9USZ3",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q9USZ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2737",
        "source" : "2271",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 15.4481203,
        "SUID" : 2737,
        "name" : "P87126 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2736",
        "source" : "2271",
        "target" : "2158",
        "selected" : false,
        "EdgeBetweenness" : 77.46666667,
        "SUID" : 2736,
        "name" : "P87126 (pp) Q09882",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q09882",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2735",
        "source" : "2271",
        "target" : "2077",
        "selected" : false,
        "EdgeBetweenness" : 1720.83333333,
        "SUID" : 2735,
        "name" : "P87126 (pp) Q9P7R9",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q9P7R9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2734",
        "source" : "2271",
        "target" : "2157",
        "selected" : false,
        "EdgeBetweenness" : 62.06666667,
        "SUID" : 2734,
        "name" : "P87126 (pp) O14187",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O14187",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2733",
        "source" : "2271",
        "target" : "2075",
        "selected" : false,
        "EdgeBetweenness" : 82.16666667,
        "SUID" : 2733,
        "name" : "P87126 (pp) O59734",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O59734",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2732",
        "source" : "2271",
        "target" : "2097",
        "selected" : false,
        "EdgeBetweenness" : 78.5,
        "SUID" : 2732,
        "name" : "P87126 (pp) Q9USX8",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q9USX8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2731",
        "source" : "2271",
        "target" : "2103",
        "selected" : false,
        "EdgeBetweenness" : 63.0,
        "SUID" : 2731,
        "name" : "P87126 (pp) Q10163",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q10163",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2730",
        "source" : "2271",
        "target" : "2078",
        "selected" : false,
        "EdgeBetweenness" : 82.16666667,
        "SUID" : 2730,
        "name" : "P87126 (pp) Q09909",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q09909",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2729",
        "source" : "2271",
        "target" : "2073",
        "selected" : false,
        "EdgeBetweenness" : 82.16666667,
        "SUID" : 2729,
        "name" : "P87126 (pp) O59733",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O59733",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2728",
        "source" : "2271",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 82.16666667,
        "SUID" : 2728,
        "name" : "P87126 (pp) O14161",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O14161",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2727",
        "source" : "2271",
        "target" : "2096",
        "selected" : false,
        "EdgeBetweenness" : 78.5,
        "SUID" : 2727,
        "name" : "P87126 (pp) Q9UT24",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q9UT24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2726",
        "source" : "2271",
        "target" : "2072",
        "selected" : false,
        "EdgeBetweenness" : 82.16666667,
        "SUID" : 2726,
        "name" : "P87126 (pp) O42643",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) O42643",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2725",
        "source" : "2271",
        "target" : "2058",
        "selected" : false,
        "EdgeBetweenness" : 90.46666667,
        "SUID" : 2725,
        "name" : "P87126 (pp) Q9P774",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q9P774",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2724",
        "source" : "2271",
        "target" : "2068",
        "selected" : false,
        "EdgeBetweenness" : 82.16666667,
        "SUID" : 2724,
        "name" : "P87126 (pp) Q9Y805",
        "interaction" : "pp",
        "shared_name" : "P87126 (pp) Q9Y805",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2723",
        "source" : "2269",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 9.96666667,
        "SUID" : 2723,
        "name" : "O14011 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2722",
        "source" : "2269",
        "target" : "2093",
        "selected" : false,
        "EdgeBetweenness" : 71.9,
        "SUID" : 2722,
        "name" : "O14011 (pp) Q9USV3",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9USV3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2721",
        "source" : "2269",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 18.18671679,
        "SUID" : 2721,
        "name" : "O14011 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2720",
        "source" : "2269",
        "target" : "2076",
        "selected" : false,
        "EdgeBetweenness" : 101.66666667,
        "SUID" : 2720,
        "name" : "O14011 (pp) Q9UUC6",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9UUC6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2719",
        "source" : "2269",
        "target" : "2060",
        "selected" : false,
        "EdgeBetweenness" : 153.33333333,
        "SUID" : 2719,
        "name" : "O14011 (pp) Q9USZ3",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9USZ3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2718",
        "source" : "2269",
        "target" : "2102",
        "selected" : false,
        "EdgeBetweenness" : 91.5,
        "SUID" : 2718,
        "name" : "O14011 (pp) O42661",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O42661",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2717",
        "source" : "2269",
        "target" : "2095",
        "selected" : false,
        "EdgeBetweenness" : 75.16666667,
        "SUID" : 2717,
        "name" : "O14011 (pp) O94620",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O94620",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2716",
        "source" : "2269",
        "target" : "2079",
        "selected" : false,
        "EdgeBetweenness" : 101.66666667,
        "SUID" : 2716,
        "name" : "O14011 (pp) Q9UU80",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9UU80",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2715",
        "source" : "2269",
        "target" : "2103",
        "selected" : false,
        "EdgeBetweenness" : 75.16666667,
        "SUID" : 2715,
        "name" : "O14011 (pp) Q10163",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q10163",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2714",
        "source" : "2269",
        "target" : "2100",
        "selected" : false,
        "EdgeBetweenness" : 71.9,
        "SUID" : 2714,
        "name" : "O14011 (pp) O13615",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O13615",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2713",
        "source" : "2269",
        "target" : "2077",
        "selected" : false,
        "EdgeBetweenness" : 3120.93333333,
        "SUID" : 2713,
        "name" : "O14011 (pp) Q9P7R9",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9P7R9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2712",
        "source" : "2269",
        "target" : "2075",
        "selected" : false,
        "EdgeBetweenness" : 101.66666667,
        "SUID" : 2712,
        "name" : "O14011 (pp) O59734",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O59734",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2711",
        "source" : "2269",
        "target" : "2157",
        "selected" : false,
        "EdgeBetweenness" : 73.9,
        "SUID" : 2711,
        "name" : "O14011 (pp) O14187",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O14187",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2710",
        "source" : "2269",
        "target" : "2156",
        "selected" : false,
        "EdgeBetweenness" : 56.91904762,
        "SUID" : 2710,
        "name" : "O14011 (pp) O94316",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O94316",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2709",
        "source" : "2269",
        "target" : "2158",
        "selected" : false,
        "EdgeBetweenness" : 90.13333333,
        "SUID" : 2709,
        "name" : "O14011 (pp) Q09882",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q09882",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2708",
        "source" : "2269",
        "target" : "2070",
        "selected" : false,
        "EdgeBetweenness" : 81.0,
        "SUID" : 2708,
        "name" : "O14011 (pp) O74772",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O74772",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2707",
        "source" : "2269",
        "target" : "2094",
        "selected" : false,
        "EdgeBetweenness" : 71.9,
        "SUID" : 2707,
        "name" : "O14011 (pp) P87312",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) P87312",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2706",
        "source" : "2269",
        "target" : "2097",
        "selected" : false,
        "EdgeBetweenness" : 91.5,
        "SUID" : 2706,
        "name" : "O14011 (pp) Q9USX8",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9USX8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2705",
        "source" : "2269",
        "target" : "2073",
        "selected" : false,
        "EdgeBetweenness" : 101.66666667,
        "SUID" : 2705,
        "name" : "O14011 (pp) O59733",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O59733",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2704",
        "source" : "2269",
        "target" : "2078",
        "selected" : false,
        "EdgeBetweenness" : 101.66666667,
        "SUID" : 2704,
        "name" : "O14011 (pp) Q09909",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q09909",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2703",
        "source" : "2269",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 130.33333333,
        "SUID" : 2703,
        "name" : "O14011 (pp) O13900",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O13900",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2702",
        "source" : "2269",
        "target" : "2072",
        "selected" : false,
        "EdgeBetweenness" : 101.66666667,
        "SUID" : 2702,
        "name" : "O14011 (pp) O42643",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O42643",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2701",
        "source" : "2269",
        "target" : "2096",
        "selected" : false,
        "EdgeBetweenness" : 91.5,
        "SUID" : 2701,
        "name" : "O14011 (pp) Q9UT24",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9UT24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2700",
        "source" : "2269",
        "target" : "2071",
        "selected" : false,
        "EdgeBetweenness" : 101.66666667,
        "SUID" : 2700,
        "name" : "O14011 (pp) O14161",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O14161",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2699",
        "source" : "2269",
        "target" : "2099",
        "selected" : false,
        "EdgeBetweenness" : 130.33333333,
        "SUID" : 2699,
        "name" : "O14011 (pp) Q10178",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q10178",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2698",
        "source" : "2269",
        "target" : "2068",
        "selected" : false,
        "EdgeBetweenness" : 101.66666667,
        "SUID" : 2698,
        "name" : "O14011 (pp) Q9Y805",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9Y805",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2697",
        "source" : "2269",
        "target" : "2059",
        "selected" : false,
        "EdgeBetweenness" : 166.33333333,
        "SUID" : 2697,
        "name" : "O14011 (pp) O42945",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O42945",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2696",
        "source" : "2269",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 130.33333333,
        "SUID" : 2696,
        "name" : "O14011 (pp) Q9UTT2",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9UTT2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2695",
        "source" : "2269",
        "target" : "2160",
        "selected" : false,
        "EdgeBetweenness" : 88.13333333,
        "SUID" : 2695,
        "name" : "O14011 (pp) O59706",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O59706",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2694",
        "source" : "2269",
        "target" : "2058",
        "selected" : false,
        "EdgeBetweenness" : 112.13333333,
        "SUID" : 2694,
        "name" : "O14011 (pp) Q9P774",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9P774",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2693",
        "source" : "2269",
        "target" : "2069",
        "selected" : false,
        "EdgeBetweenness" : 144.33333333,
        "SUID" : 2693,
        "name" : "O14011 (pp) Q9P7C5",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9P7C5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2692",
        "source" : "2269",
        "target" : "2214",
        "selected" : false,
        "EdgeBetweenness" : 27.56666667,
        "SUID" : 2692,
        "name" : "O14011 (pp) O74517",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) O74517",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2691",
        "source" : "2269",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 968.09314195,
        "SUID" : 2691,
        "name" : "O14011 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "O14011 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2690",
        "source" : "2268",
        "target" : "2267",
        "selected" : false,
        "EdgeBetweenness" : 407.0,
        "SUID" : 2690,
        "name" : "P47979 (pp) Q92345",
        "interaction" : "pp",
        "shared_name" : "P47979 (pp) Q92345",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2689",
        "source" : "2268",
        "target" : "2266",
        "selected" : false,
        "EdgeBetweenness" : 407.0,
        "SUID" : 2689,
        "name" : "P47979 (pp) P78958",
        "interaction" : "pp",
        "shared_name" : "P47979 (pp) P78958",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2688",
        "source" : "2268",
        "target" : "2265",
        "selected" : false,
        "EdgeBetweenness" : 407.0,
        "SUID" : 2688,
        "name" : "P47979 (pp) Q9HDX9",
        "interaction" : "pp",
        "shared_name" : "P47979 (pp) Q9HDX9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2687",
        "source" : "2268",
        "target" : "2264",
        "selected" : false,
        "EdgeBetweenness" : 1360.0,
        "SUID" : 2687,
        "name" : "P47979 (pp) O13802",
        "interaction" : "pp",
        "shared_name" : "P47979 (pp) O13802",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2686",
        "source" : "2268",
        "target" : "2263",
        "selected" : false,
        "EdgeBetweenness" : 407.0,
        "SUID" : 2686,
        "name" : "P47979 (pp) Q9UR09",
        "interaction" : "pp",
        "shared_name" : "P47979 (pp) Q9UR09",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2685",
        "source" : "2267",
        "target" : "2210",
        "selected" : false,
        "EdgeBetweenness" : 329.83333333,
        "SUID" : 2685,
        "name" : "Q92345 (pp) Q09826",
        "interaction" : "pp",
        "shared_name" : "Q92345 (pp) Q09826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2684",
        "source" : "2267",
        "target" : "2209",
        "selected" : false,
        "EdgeBetweenness" : 329.83333333,
        "SUID" : 2684,
        "name" : "Q92345 (pp) Q9UT46",
        "interaction" : "pp",
        "shared_name" : "Q92345 (pp) Q9UT46",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2683",
        "source" : "2266",
        "target" : "2210",
        "selected" : false,
        "EdgeBetweenness" : 329.83333333,
        "SUID" : 2683,
        "name" : "P78958 (pp) Q09826",
        "interaction" : "pp",
        "shared_name" : "P78958 (pp) Q09826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2682",
        "source" : "2266",
        "target" : "2209",
        "selected" : false,
        "EdgeBetweenness" : 329.83333333,
        "SUID" : 2682,
        "name" : "P78958 (pp) Q9UT46",
        "interaction" : "pp",
        "shared_name" : "P78958 (pp) Q9UT46",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2681",
        "source" : "2265",
        "target" : "2210",
        "selected" : false,
        "EdgeBetweenness" : 329.83333333,
        "SUID" : 2681,
        "name" : "Q9HDX9 (pp) Q09826",
        "interaction" : "pp",
        "shared_name" : "Q9HDX9 (pp) Q09826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2680",
        "source" : "2265",
        "target" : "2209",
        "selected" : false,
        "EdgeBetweenness" : 329.83333333,
        "SUID" : 2680,
        "name" : "Q9HDX9 (pp) Q9UT46",
        "interaction" : "pp",
        "shared_name" : "Q9HDX9 (pp) Q9UT46",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2679",
        "source" : "2263",
        "target" : "2209",
        "selected" : false,
        "EdgeBetweenness" : 329.83333333,
        "SUID" : 2679,
        "name" : "Q9UR09 (pp) Q9UT46",
        "interaction" : "pp",
        "shared_name" : "Q9UR09 (pp) Q9UT46",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2678",
        "source" : "2263",
        "target" : "2210",
        "selected" : false,
        "EdgeBetweenness" : 329.83333333,
        "SUID" : 2678,
        "name" : "Q9UR09 (pp) Q09826",
        "interaction" : "pp",
        "shared_name" : "Q9UR09 (pp) Q09826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2677",
        "source" : "2262",
        "target" : "2261",
        "selected" : false,
        "EdgeBetweenness" : 36.0,
        "SUID" : 2677,
        "name" : "Q09690 (pp) O60132",
        "interaction" : "pp",
        "shared_name" : "Q09690 (pp) O60132",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2676",
        "source" : "2262",
        "target" : "2260",
        "selected" : false,
        "EdgeBetweenness" : 22.0,
        "SUID" : 2676,
        "name" : "Q09690 (pp) P87050",
        "interaction" : "pp",
        "shared_name" : "Q09690 (pp) P87050",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2675",
        "source" : "2262",
        "target" : "2259",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2675,
        "name" : "Q09690 (pp) P13681",
        "interaction" : "pp",
        "shared_name" : "Q09690 (pp) P13681",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2674",
        "source" : "2261",
        "target" : "2122",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2674,
        "name" : "O60132 (pp) P87061",
        "interaction" : "pp",
        "shared_name" : "O60132 (pp) P87061",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2673",
        "source" : "2261",
        "target" : "2259",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2673,
        "name" : "O60132 (pp) P13681",
        "interaction" : "pp",
        "shared_name" : "O60132 (pp) P13681",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2672",
        "source" : "2261",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 14.0,
        "SUID" : 2672,
        "name" : "O60132 (pp) O94532",
        "interaction" : "pp",
        "shared_name" : "O60132 (pp) O94532",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2671",
        "source" : "2258",
        "target" : "2257",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2671,
        "name" : "O94646 (pp) O14258",
        "interaction" : "pp",
        "shared_name" : "O94646 (pp) O14258",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2670",
        "source" : "2256",
        "target" : "2255",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2670,
        "name" : "O94534 (pp) Q9URY2",
        "interaction" : "pp",
        "shared_name" : "O94534 (pp) Q9URY2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2669",
        "source" : "2254",
        "target" : "2253",
        "selected" : false,
        "EdgeBetweenness" : 140.0,
        "SUID" : 2669,
        "name" : "O94684 (pp) Q12126",
        "interaction" : "pp",
        "shared_name" : "O94684 (pp) Q12126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2668",
        "source" : "2254",
        "target" : "2252",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2668,
        "name" : "O94684 (pp) P36613",
        "interaction" : "pp",
        "shared_name" : "O94684 (pp) P36613",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2667",
        "source" : "2254",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 414.0,
        "SUID" : 2667,
        "name" : "O94684 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "O94684 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2666",
        "source" : "2252",
        "target" : "2253",
        "selected" : false,
        "EdgeBetweenness" : 140.0,
        "SUID" : 2666,
        "name" : "P36613 (pp) Q12126",
        "interaction" : "pp",
        "shared_name" : "P36613 (pp) Q12126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2665",
        "source" : "2252",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 414.0,
        "SUID" : 2665,
        "name" : "P36613 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "P36613 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2664",
        "source" : "2250",
        "target" : "2249",
        "selected" : false,
        "EdgeBetweenness" : 34.0,
        "SUID" : 2664,
        "name" : "Q10951 (pp) P36618",
        "interaction" : "pp",
        "shared_name" : "Q10951 (pp) P36618",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2663",
        "source" : "2250",
        "target" : "2248",
        "selected" : false,
        "EdgeBetweenness" : 34.0,
        "SUID" : 2663,
        "name" : "Q10951 (pp) P87027",
        "interaction" : "pp",
        "shared_name" : "Q10951 (pp) P87027",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2662",
        "source" : "2250",
        "target" : "2247",
        "selected" : false,
        "EdgeBetweenness" : 96.0,
        "SUID" : 2662,
        "name" : "Q10951 (pp) P50528",
        "interaction" : "pp",
        "shared_name" : "Q10951 (pp) P50528",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2661",
        "source" : "2248",
        "target" : "2249",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2661,
        "name" : "P87027 (pp) P36618",
        "interaction" : "pp",
        "shared_name" : "P87027 (pp) P36618",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2660",
        "source" : "2247",
        "target" : "2034",
        "selected" : false,
        "EdgeBetweenness" : 156.0,
        "SUID" : 2660,
        "name" : "P50528 (pp) O94556",
        "interaction" : "pp",
        "shared_name" : "P50528 (pp) O94556",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2659",
        "source" : "2247",
        "target" : "2033",
        "selected" : false,
        "EdgeBetweenness" : 68.0,
        "SUID" : 2659,
        "name" : "P50528 (pp) Q9UTR8",
        "interaction" : "pp",
        "shared_name" : "P50528 (pp) Q9UTR8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2658",
        "source" : "2246",
        "target" : "2245",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2658,
        "name" : "Q10315 (pp) O94263",
        "interaction" : "pp",
        "shared_name" : "Q10315 (pp) O94263",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2657",
        "source" : "2245",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 556.0,
        "SUID" : 2657,
        "name" : "O94263 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "O94263 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2656",
        "source" : "2244",
        "target" : "2243",
        "selected" : false,
        "EdgeBetweenness" : 556.0,
        "SUID" : 2656,
        "name" : "O14215 (pp) O74946",
        "interaction" : "pp",
        "shared_name" : "O14215 (pp) O74946",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2655",
        "source" : "2244",
        "target" : "2242",
        "selected" : false,
        "EdgeBetweenness" : 828.0,
        "SUID" : 2655,
        "name" : "O14215 (pp) P28040",
        "interaction" : "pp",
        "shared_name" : "O14215 (pp) P28040",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2654",
        "source" : "2241",
        "target" : "2240",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2654,
        "name" : "P87324 (pp) Q03392",
        "interaction" : "pp",
        "shared_name" : "P87324 (pp) Q03392",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2653",
        "source" : "2241",
        "target" : "2239",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2653,
        "name" : "P87324 (pp) P30261",
        "interaction" : "pp",
        "shared_name" : "P87324 (pp) P30261",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2652",
        "source" : "2241",
        "target" : "2238",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 2652,
        "name" : "P87324 (pp) P30316",
        "interaction" : "pp",
        "shared_name" : "P87324 (pp) P30316",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2651",
        "source" : "2240",
        "target" : "2240",
        "selected" : false,
        "SUID" : 2651,
        "name" : "Q03392 (pp) Q03392",
        "interaction" : "pp",
        "shared_name" : "Q03392 (pp) Q03392",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2650",
        "source" : "2239",
        "target" : "2240",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2650,
        "name" : "P30261 (pp) Q03392",
        "interaction" : "pp",
        "shared_name" : "P30261 (pp) Q03392",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2649",
        "source" : "2237",
        "target" : "2236",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2649,
        "name" : "O13688 (pp) O13710",
        "interaction" : "pp",
        "shared_name" : "O13688 (pp) O13710",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2648",
        "source" : "2237",
        "target" : "2235",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2648,
        "name" : "O13688 (pp) Q6BDR8",
        "interaction" : "pp",
        "shared_name" : "O13688 (pp) Q6BDR8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2647",
        "source" : "2237",
        "target" : "2234",
        "selected" : false,
        "EdgeBetweenness" : 2.4,
        "SUID" : 2647,
        "name" : "O13688 (pp) Q53EK2",
        "interaction" : "pp",
        "shared_name" : "O13688 (pp) Q53EK2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2646",
        "source" : "2237",
        "target" : "2233",
        "selected" : false,
        "EdgeBetweenness" : 2.9,
        "SUID" : 2646,
        "name" : "O13688 (pp) Q4PIR3",
        "interaction" : "pp",
        "shared_name" : "O13688 (pp) Q4PIR3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2645",
        "source" : "2237",
        "target" : "2232",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2645,
        "name" : "O13688 (pp) P53692",
        "interaction" : "pp",
        "shared_name" : "O13688 (pp) P53692",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2644",
        "source" : "2237",
        "target" : "2231",
        "selected" : false,
        "EdgeBetweenness" : 2.9,
        "SUID" : 2644,
        "name" : "O13688 (pp) O94668",
        "interaction" : "pp",
        "shared_name" : "O13688 (pp) O94668",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2643",
        "source" : "2237",
        "target" : "2230",
        "selected" : false,
        "EdgeBetweenness" : 2.4,
        "SUID" : 2643,
        "name" : "O13688 (pp) Q9Y7U4",
        "interaction" : "pp",
        "shared_name" : "O13688 (pp) Q9Y7U4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2642",
        "source" : "2236",
        "target" : "2049",
        "selected" : false,
        "EdgeBetweenness" : 80.0,
        "SUID" : 2642,
        "name" : "O13710 (pp) Q9USX3",
        "interaction" : "pp",
        "shared_name" : "O13710 (pp) Q9USX3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2641",
        "source" : "2235",
        "target" : "2236",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2641,
        "name" : "Q6BDR8 (pp) O13710",
        "interaction" : "pp",
        "shared_name" : "Q6BDR8 (pp) O13710",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2640",
        "source" : "2235",
        "target" : "2232",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2640,
        "name" : "Q6BDR8 (pp) P53692",
        "interaction" : "pp",
        "shared_name" : "Q6BDR8 (pp) P53692",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2639",
        "source" : "2235",
        "target" : "2234",
        "selected" : false,
        "EdgeBetweenness" : 2.4,
        "SUID" : 2639,
        "name" : "Q6BDR8 (pp) Q53EK2",
        "interaction" : "pp",
        "shared_name" : "Q6BDR8 (pp) Q53EK2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2638",
        "source" : "2235",
        "target" : "2233",
        "selected" : false,
        "EdgeBetweenness" : 2.9,
        "SUID" : 2638,
        "name" : "Q6BDR8 (pp) Q4PIR3",
        "interaction" : "pp",
        "shared_name" : "Q6BDR8 (pp) Q4PIR3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2637",
        "source" : "2235",
        "target" : "2230",
        "selected" : false,
        "EdgeBetweenness" : 2.4,
        "SUID" : 2637,
        "name" : "Q6BDR8 (pp) Q9Y7U4",
        "interaction" : "pp",
        "shared_name" : "Q6BDR8 (pp) Q9Y7U4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2636",
        "source" : "2235",
        "target" : "2231",
        "selected" : false,
        "EdgeBetweenness" : 2.9,
        "SUID" : 2636,
        "name" : "Q6BDR8 (pp) O94668",
        "interaction" : "pp",
        "shared_name" : "Q6BDR8 (pp) O94668",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2635",
        "source" : "2234",
        "target" : "2236",
        "selected" : false,
        "EdgeBetweenness" : 12.4,
        "SUID" : 2635,
        "name" : "Q53EK2 (pp) O13710",
        "interaction" : "pp",
        "shared_name" : "Q53EK2 (pp) O13710",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2634",
        "source" : "2233",
        "target" : "2236",
        "selected" : false,
        "EdgeBetweenness" : 12.9,
        "SUID" : 2634,
        "name" : "Q4PIR3 (pp) O13710",
        "interaction" : "pp",
        "shared_name" : "Q4PIR3 (pp) O13710",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2633",
        "source" : "2232",
        "target" : "2236",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2633,
        "name" : "P53692 (pp) O13710",
        "interaction" : "pp",
        "shared_name" : "P53692 (pp) O13710",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2632",
        "source" : "2232",
        "target" : "2230",
        "selected" : false,
        "EdgeBetweenness" : 2.4,
        "SUID" : 2632,
        "name" : "P53692 (pp) Q9Y7U4",
        "interaction" : "pp",
        "shared_name" : "P53692 (pp) Q9Y7U4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2631",
        "source" : "2232",
        "target" : "2233",
        "selected" : false,
        "EdgeBetweenness" : 2.9,
        "SUID" : 2631,
        "name" : "P53692 (pp) Q4PIR3",
        "interaction" : "pp",
        "shared_name" : "P53692 (pp) Q4PIR3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2630",
        "source" : "2232",
        "target" : "2234",
        "selected" : false,
        "EdgeBetweenness" : 2.4,
        "SUID" : 2630,
        "name" : "P53692 (pp) Q53EK2",
        "interaction" : "pp",
        "shared_name" : "P53692 (pp) Q53EK2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2629",
        "source" : "2231",
        "target" : "2236",
        "selected" : false,
        "EdgeBetweenness" : 12.9,
        "SUID" : 2629,
        "name" : "O94668 (pp) O13710",
        "interaction" : "pp",
        "shared_name" : "O94668 (pp) O13710",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2628",
        "source" : "2231",
        "target" : "2234",
        "selected" : false,
        "EdgeBetweenness" : 2.4,
        "SUID" : 2628,
        "name" : "O94668 (pp) Q53EK2",
        "interaction" : "pp",
        "shared_name" : "O94668 (pp) Q53EK2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2627",
        "source" : "2231",
        "target" : "2232",
        "selected" : false,
        "EdgeBetweenness" : 2.9,
        "SUID" : 2627,
        "name" : "O94668 (pp) P53692",
        "interaction" : "pp",
        "shared_name" : "O94668 (pp) P53692",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2626",
        "source" : "2230",
        "target" : "2236",
        "selected" : false,
        "EdgeBetweenness" : 12.4,
        "SUID" : 2626,
        "name" : "Q9Y7U4 (pp) O13710",
        "interaction" : "pp",
        "shared_name" : "Q9Y7U4 (pp) O13710",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2625",
        "source" : "2230",
        "target" : "2234",
        "selected" : false,
        "EdgeBetweenness" : 2.8,
        "SUID" : 2625,
        "name" : "Q9Y7U4 (pp) Q53EK2",
        "interaction" : "pp",
        "shared_name" : "Q9Y7U4 (pp) Q53EK2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2624",
        "source" : "2230",
        "target" : "2233",
        "selected" : false,
        "EdgeBetweenness" : 2.4,
        "SUID" : 2624,
        "name" : "Q9Y7U4 (pp) Q4PIR3",
        "interaction" : "pp",
        "shared_name" : "Q9Y7U4 (pp) Q4PIR3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2623",
        "source" : "2229",
        "target" : "2228",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2623,
        "name" : "O43087 (pp) Q09825",
        "interaction" : "pp",
        "shared_name" : "O43087 (pp) Q09825",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2622",
        "source" : "2228",
        "target" : "2228",
        "selected" : false,
        "SUID" : 2622,
        "name" : "Q09825 (pp) Q09825",
        "interaction" : "pp",
        "shared_name" : "Q09825 (pp) Q09825",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2621",
        "source" : "2228",
        "target" : "2047",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2621,
        "name" : "Q09825 (pp) Q9USM3",
        "interaction" : "pp",
        "shared_name" : "Q09825 (pp) Q9USM3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2620",
        "source" : "2228",
        "target" : "2264",
        "selected" : false,
        "EdgeBetweenness" : 1096.0,
        "SUID" : 2620,
        "name" : "Q09825 (pp) O13802",
        "interaction" : "pp",
        "shared_name" : "Q09825 (pp) O13802",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2619",
        "source" : "2228",
        "target" : "2046",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2619,
        "name" : "Q09825 (pp) O60187",
        "interaction" : "pp",
        "shared_name" : "Q09825 (pp) O60187",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2618",
        "source" : "2227",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2618,
        "name" : "Q9USU3 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "Q9USU3 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2617",
        "source" : "2226",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 240.86666667,
        "SUID" : 2617,
        "name" : "O94290 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "O94290 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2616",
        "source" : "2226",
        "target" : "2225",
        "selected" : false,
        "EdgeBetweenness" : 39.13333333,
        "SUID" : 2616,
        "name" : "O94290 (pp) Q09685",
        "interaction" : "pp",
        "shared_name" : "O94290 (pp) Q09685",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2615",
        "source" : "2225",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 110.1481203,
        "SUID" : 2615,
        "name" : "Q09685 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2614",
        "source" : "2225",
        "target" : "2225",
        "selected" : false,
        "SUID" : 2614,
        "name" : "Q09685 (pp) Q09685",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q09685",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2613",
        "source" : "2225",
        "target" : "2214",
        "selected" : false,
        "EdgeBetweenness" : 96.48145363,
        "SUID" : 2613,
        "name" : "Q09685 (pp) O74517",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O74517",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2612",
        "source" : "2225",
        "target" : "2103",
        "selected" : false,
        "EdgeBetweenness" : 19.0,
        "SUID" : 2612,
        "name" : "Q09685 (pp) Q10163",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q10163",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2611",
        "source" : "2225",
        "target" : "2102",
        "selected" : false,
        "EdgeBetweenness" : 20.16666667,
        "SUID" : 2611,
        "name" : "Q09685 (pp) O42661",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O42661",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2610",
        "source" : "2225",
        "target" : "2156",
        "selected" : false,
        "EdgeBetweenness" : 12.16716792,
        "SUID" : 2610,
        "name" : "Q09685 (pp) O94316",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O94316",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2609",
        "source" : "2225",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 88.38787879,
        "SUID" : 2609,
        "name" : "Q09685 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2608",
        "source" : "2225",
        "target" : "2101",
        "selected" : false,
        "EdgeBetweenness" : 23.33333333,
        "SUID" : 2608,
        "name" : "Q09685 (pp) O13900",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O13900",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2607",
        "source" : "2225",
        "target" : "2157",
        "selected" : false,
        "EdgeBetweenness" : 17.83333333,
        "SUID" : 2607,
        "name" : "Q09685 (pp) O14187",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O14187",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2606",
        "source" : "2225",
        "target" : "2100",
        "selected" : false,
        "EdgeBetweenness" : 19.1481203,
        "SUID" : 2606,
        "name" : "Q09685 (pp) O13615",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O13615",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2605",
        "source" : "2225",
        "target" : "2160",
        "selected" : false,
        "EdgeBetweenness" : 15.0481203,
        "SUID" : 2605,
        "name" : "Q09685 (pp) O59706",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O59706",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2604",
        "source" : "2225",
        "target" : "2099",
        "selected" : false,
        "EdgeBetweenness" : 23.33333333,
        "SUID" : 2604,
        "name" : "Q09685 (pp) Q10178",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q10178",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2603",
        "source" : "2225",
        "target" : "2098",
        "selected" : false,
        "EdgeBetweenness" : 23.33333333,
        "SUID" : 2603,
        "name" : "Q09685 (pp) Q9UTT2",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q9UTT2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2602",
        "source" : "2225",
        "target" : "2097",
        "selected" : false,
        "EdgeBetweenness" : 20.16666667,
        "SUID" : 2602,
        "name" : "Q09685 (pp) Q9USX8",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q9USX8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2601",
        "source" : "2225",
        "target" : "2096",
        "selected" : false,
        "EdgeBetweenness" : 20.16666667,
        "SUID" : 2601,
        "name" : "Q09685 (pp) Q9UT24",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q9UT24",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2600",
        "source" : "2225",
        "target" : "2095",
        "selected" : false,
        "EdgeBetweenness" : 19.0,
        "SUID" : 2600,
        "name" : "Q09685 (pp) O94620",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) O94620",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2599",
        "source" : "2225",
        "target" : "2094",
        "selected" : false,
        "EdgeBetweenness" : 19.1481203,
        "SUID" : 2599,
        "name" : "Q09685 (pp) P87312",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) P87312",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2598",
        "source" : "2225",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 107.11478697,
        "SUID" : 2598,
        "name" : "Q09685 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2597",
        "source" : "2225",
        "target" : "2158",
        "selected" : false,
        "EdgeBetweenness" : 18.96666667,
        "SUID" : 2597,
        "name" : "Q09685 (pp) Q09882",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q09882",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2596",
        "source" : "2225",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 119.44205969,
        "SUID" : 2596,
        "name" : "Q09685 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2595",
        "source" : "2225",
        "target" : "2093",
        "selected" : false,
        "EdgeBetweenness" : 19.1481203,
        "SUID" : 2595,
        "name" : "Q09685 (pp) Q9USV3",
        "interaction" : "pp",
        "shared_name" : "Q09685 (pp) Q9USV3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2594",
        "source" : "2224",
        "target" : "2223",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2594,
        "name" : "P87315 (pp) P87314",
        "interaction" : "pp",
        "shared_name" : "P87315 (pp) P87314",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2593",
        "source" : "2224",
        "target" : "2222",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2593,
        "name" : "P87315 (pp) O74309",
        "interaction" : "pp",
        "shared_name" : "P87315 (pp) O74309",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2592",
        "source" : "2222",
        "target" : "2223",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2592,
        "name" : "O74309 (pp) P87314",
        "interaction" : "pp",
        "shared_name" : "O74309 (pp) P87314",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2591",
        "source" : "2221",
        "target" : "2220",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 2591,
        "name" : "O60182 (pp) O75004",
        "interaction" : "pp",
        "shared_name" : "O60182 (pp) O75004",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2590",
        "source" : "2220",
        "target" : "2240",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2590,
        "name" : "O75004 (pp) Q03392",
        "interaction" : "pp",
        "shared_name" : "O75004 (pp) Q03392",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2589",
        "source" : "2219",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2589,
        "name" : "O60101 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "O60101 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2588",
        "source" : "2218",
        "target" : "2217",
        "selected" : false,
        "EdgeBetweenness" : 46.0,
        "SUID" : 2588,
        "name" : "O43120 (pp) P36629",
        "interaction" : "pp",
        "shared_name" : "O43120 (pp) P36629",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2587",
        "source" : "2216",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2587,
        "name" : "Q9USK4 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "Q9USK4 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2586",
        "source" : "2215",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 62.8,
        "SUID" : 2586,
        "name" : "O59800 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "O59800 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2585",
        "source" : "2215",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 52.13333333,
        "SUID" : 2585,
        "name" : "O59800 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "O59800 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2584",
        "source" : "2215",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 45.68145363,
        "SUID" : 2584,
        "name" : "O59800 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O59800 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2583",
        "source" : "2215",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 61.96666667,
        "SUID" : 2583,
        "name" : "O59800 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "O59800 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2582",
        "source" : "2215",
        "target" : "2225",
        "selected" : false,
        "EdgeBetweenness" : 18.21478697,
        "SUID" : 2582,
        "name" : "O59800 (pp) Q09685",
        "interaction" : "pp",
        "shared_name" : "O59800 (pp) Q09685",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2581",
        "source" : "2215",
        "target" : "2214",
        "selected" : false,
        "EdgeBetweenness" : 40.03333333,
        "SUID" : 2581,
        "name" : "O59800 (pp) O74517",
        "interaction" : "pp",
        "shared_name" : "O59800 (pp) O74517",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2580",
        "source" : "2214",
        "target" : "2095",
        "selected" : false,
        "EdgeBetweenness" : 49.66666667,
        "SUID" : 2580,
        "name" : "O74517 (pp) O94620",
        "interaction" : "pp",
        "shared_name" : "O74517 (pp) O94620",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2579",
        "source" : "2214",
        "target" : "2077",
        "selected" : false,
        "EdgeBetweenness" : 534.16666667,
        "SUID" : 2579,
        "name" : "O74517 (pp) Q9P7R9",
        "interaction" : "pp",
        "shared_name" : "O74517 (pp) Q9P7R9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2578",
        "source" : "2214",
        "target" : "2157",
        "selected" : false,
        "EdgeBetweenness" : 49.9,
        "SUID" : 2578,
        "name" : "O74517 (pp) O14187",
        "interaction" : "pp",
        "shared_name" : "O74517 (pp) O14187",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2577",
        "source" : "2214",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 11.5481203,
        "SUID" : 2577,
        "name" : "O74517 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O74517 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2576",
        "source" : "2214",
        "target" : "2103",
        "selected" : false,
        "EdgeBetweenness" : 49.66666667,
        "SUID" : 2576,
        "name" : "O74517 (pp) Q10163",
        "interaction" : "pp",
        "shared_name" : "O74517 (pp) Q10163",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2575",
        "source" : "2213",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 72.75338346,
        "SUID" : 2575,
        "name" : "O94417 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O94417 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2574",
        "source" : "2213",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 88.13333333,
        "SUID" : 2574,
        "name" : "O94417 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "O94417 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2573",
        "source" : "2213",
        "target" : "2225",
        "selected" : false,
        "EdgeBetweenness" : 15.0481203,
        "SUID" : 2573,
        "name" : "O94417 (pp) Q09685",
        "interaction" : "pp",
        "shared_name" : "O94417 (pp) Q09685",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2572",
        "source" : "2213",
        "target" : "2212",
        "selected" : false,
        "EdgeBetweenness" : 8.19393939,
        "SUID" : 2572,
        "name" : "O94417 (pp) O14097",
        "interaction" : "pp",
        "shared_name" : "O94417 (pp) O14097",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2571",
        "source" : "2213",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 20.15980861,
        "SUID" : 2571,
        "name" : "O94417 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "O94417 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2570",
        "source" : "2213",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 97.99393939,
        "SUID" : 2570,
        "name" : "O94417 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "O94417 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2569",
        "source" : "2212",
        "target" : "2225",
        "selected" : false,
        "EdgeBetweenness" : 21.10872636,
        "SUID" : 2569,
        "name" : "O14097 (pp) Q09685",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) Q09685",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2568",
        "source" : "2212",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 92.69393939,
        "SUID" : 2568,
        "name" : "O14097 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2567",
        "source" : "2212",
        "target" : "2160",
        "selected" : false,
        "EdgeBetweenness" : 8.19393939,
        "SUID" : 2567,
        "name" : "O14097 (pp) O59706",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) O59706",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2566",
        "source" : "2212",
        "target" : "2159",
        "selected" : false,
        "EdgeBetweenness" : 20.43636364,
        "SUID" : 2566,
        "name" : "O14097 (pp) Q9UUI3",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) Q9UUI3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2565",
        "source" : "2212",
        "target" : "2158",
        "selected" : false,
        "EdgeBetweenness" : 6.1,
        "SUID" : 2565,
        "name" : "O14097 (pp) Q09882",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) Q09882",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2564",
        "source" : "2212",
        "target" : "2157",
        "selected" : false,
        "EdgeBetweenness" : 6.33333333,
        "SUID" : 2564,
        "name" : "O14097 (pp) O14187",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) O14187",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2563",
        "source" : "2212",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 82.76666667,
        "SUID" : 2563,
        "name" : "O14097 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2562",
        "source" : "2212",
        "target" : "2156",
        "selected" : false,
        "EdgeBetweenness" : 7.92727273,
        "SUID" : 2562,
        "name" : "O14097 (pp) O94316",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) O94316",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2561",
        "source" : "2212",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 73.68145363,
        "SUID" : 2561,
        "name" : "O14097 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O14097 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2560",
        "source" : "2208",
        "target" : "2207",
        "selected" : false,
        "EdgeBetweenness" : 3621.86666667,
        "SUID" : 2560,
        "name" : "O94450 (pp) P49731",
        "interaction" : "pp",
        "shared_name" : "O94450 (pp) P49731",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2559",
        "source" : "2208",
        "target" : "2206",
        "selected" : false,
        "EdgeBetweenness" : 45.23333333,
        "SUID" : 2559,
        "name" : "O94450 (pp) O75001",
        "interaction" : "pp",
        "shared_name" : "O94450 (pp) O75001",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2558",
        "source" : "2208",
        "target" : "2205",
        "selected" : false,
        "EdgeBetweenness" : 3555.56666667,
        "SUID" : 2558,
        "name" : "O94450 (pp) P30666",
        "interaction" : "pp",
        "shared_name" : "O94450 (pp) P30666",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2557",
        "source" : "2207",
        "target" : "2189",
        "selected" : false,
        "EdgeBetweenness" : 3855.8,
        "SUID" : 2557,
        "name" : "P49731 (pp) P40377",
        "interaction" : "pp",
        "shared_name" : "P49731 (pp) P40377",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2556",
        "source" : "2207",
        "target" : "2188",
        "selected" : false,
        "EdgeBetweenness" : 8767.0,
        "SUID" : 2556,
        "name" : "P49731 (pp) O59793",
        "interaction" : "pp",
        "shared_name" : "P49731 (pp) O59793",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2555",
        "source" : "2207",
        "target" : "2206",
        "selected" : false,
        "EdgeBetweenness" : 177.23333333,
        "SUID" : 2555,
        "name" : "P49731 (pp) O75001",
        "interaction" : "pp",
        "shared_name" : "P49731 (pp) O75001",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2554",
        "source" : "2207",
        "target" : "2187",
        "selected" : false,
        "EdgeBetweenness" : 264.86666667,
        "SUID" : 2554,
        "name" : "P49731 (pp) O74113",
        "interaction" : "pp",
        "shared_name" : "P49731 (pp) O74113",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2553",
        "source" : "2207",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 920.0,
        "SUID" : 2553,
        "name" : "P49731 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "P49731 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2552",
        "source" : "2207",
        "target" : "2185",
        "selected" : false,
        "EdgeBetweenness" : 223.16666667,
        "SUID" : 2552,
        "name" : "P49731 (pp) O94329",
        "interaction" : "pp",
        "shared_name" : "P49731 (pp) O94329",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2551",
        "source" : "2207",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 277.0,
        "SUID" : 2551,
        "name" : "P49731 (pp) Q09761",
        "interaction" : "pp",
        "shared_name" : "P49731 (pp) Q09761",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2550",
        "source" : "2206",
        "target" : "2189",
        "selected" : false,
        "EdgeBetweenness" : 62.0,
        "SUID" : 2550,
        "name" : "O75001 (pp) P40377",
        "interaction" : "pp",
        "shared_name" : "O75001 (pp) P40377",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2549",
        "source" : "2205",
        "target" : "2189",
        "selected" : false,
        "EdgeBetweenness" : 4648.9,
        "SUID" : 2549,
        "name" : "P30666 (pp) P40377",
        "interaction" : "pp",
        "shared_name" : "P30666 (pp) P40377",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2548",
        "source" : "2205",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 8080.0,
        "SUID" : 2548,
        "name" : "P30666 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "P30666 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2547",
        "source" : "2204",
        "target" : "2203",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2547,
        "name" : "Q9C103 (pp) P87231",
        "interaction" : "pp",
        "shared_name" : "Q9C103 (pp) P87231",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2546",
        "source" : "2200",
        "target" : "2199",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2546,
        "name" : "O14021 (pp) O59702",
        "interaction" : "pp",
        "shared_name" : "O14021 (pp) O59702",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2545",
        "source" : "2200",
        "target" : "2198",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2545,
        "name" : "O14021 (pp) O13919",
        "interaction" : "pp",
        "shared_name" : "O14021 (pp) O13919",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2544",
        "source" : "2200",
        "target" : "2197",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2544,
        "name" : "O14021 (pp) O13953",
        "interaction" : "pp",
        "shared_name" : "O14021 (pp) O13953",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2543",
        "source" : "2199",
        "target" : "2198",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2543,
        "name" : "O59702 (pp) O13919",
        "interaction" : "pp",
        "shared_name" : "O59702 (pp) O13919",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2542",
        "source" : "2199",
        "target" : "2056",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2542,
        "name" : "O59702 (pp) Q09750",
        "interaction" : "pp",
        "shared_name" : "O59702 (pp) Q09750",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2541",
        "source" : "2197",
        "target" : "2199",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2541,
        "name" : "O13953 (pp) O59702",
        "interaction" : "pp",
        "shared_name" : "O13953 (pp) O59702",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2540",
        "source" : "2197",
        "target" : "2198",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2540,
        "name" : "O13953 (pp) O13919",
        "interaction" : "pp",
        "shared_name" : "O13953 (pp) O13919",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2539",
        "source" : "2196",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 72.73333333,
        "SUID" : 2539,
        "name" : "P78794 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "P78794 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2538",
        "source" : "2196",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 61.4,
        "SUID" : 2538,
        "name" : "P78794 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "P78794 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2537",
        "source" : "2196",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 55.31478697,
        "SUID" : 2537,
        "name" : "P78794 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "P78794 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2536",
        "source" : "2196",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 71.9,
        "SUID" : 2536,
        "name" : "P78794 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "P78794 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2535",
        "source" : "2196",
        "target" : "2225",
        "selected" : false,
        "EdgeBetweenness" : 19.1481203,
        "SUID" : 2535,
        "name" : "P78794 (pp) Q09685",
        "interaction" : "pp",
        "shared_name" : "P78794 (pp) Q09685",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2534",
        "source" : "2195",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2534,
        "name" : "Q7LL14 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "Q7LL14 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2533",
        "source" : "2194",
        "target" : "2225",
        "selected" : false,
        "EdgeBetweenness" : 221.47368421,
        "SUID" : 2533,
        "name" : "Q9UUD2 (pp) Q09685",
        "interaction" : "pp",
        "shared_name" : "Q9UUD2 (pp) Q09685",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2532",
        "source" : "2194",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 58.52631579,
        "SUID" : 2532,
        "name" : "Q9UUD2 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "Q9UUD2 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2531",
        "source" : "2193",
        "target" : "2192",
        "selected" : false,
        "EdgeBetweenness" : 275.0,
        "SUID" : 2531,
        "name" : "Q09142 (pp) P41411",
        "interaction" : "pp",
        "shared_name" : "Q09142 (pp) P41411",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2530",
        "source" : "2193",
        "target" : "2191",
        "selected" : false,
        "EdgeBetweenness" : 19.0,
        "SUID" : 2530,
        "name" : "Q09142 (pp) P04551",
        "interaction" : "pp",
        "shared_name" : "Q09142 (pp) P04551",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2529",
        "source" : "2191",
        "target" : "2026",
        "selected" : false,
        "EdgeBetweenness" : 410.0,
        "SUID" : 2529,
        "name" : "P04551 (pp) P36630",
        "interaction" : "pp",
        "shared_name" : "P04551 (pp) P36630",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2528",
        "source" : "2191",
        "target" : "2029",
        "selected" : false,
        "EdgeBetweenness" : 408.0,
        "SUID" : 2528,
        "name" : "P04551 (pp) P40380",
        "interaction" : "pp",
        "shared_name" : "P04551 (pp) P40380",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2527",
        "source" : "2190",
        "target" : "2243",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2527,
        "name" : "O74761 (pp) O74946",
        "interaction" : "pp",
        "shared_name" : "O74761 (pp) O74946",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2526",
        "source" : "2189",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 763.73333333,
        "SUID" : 2526,
        "name" : "P40377 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "P40377 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2525",
        "source" : "2189",
        "target" : "2028",
        "selected" : false,
        "EdgeBetweenness" : 310.23333333,
        "SUID" : 2525,
        "name" : "P40377 (pp) Q9UUM2",
        "interaction" : "pp",
        "shared_name" : "P40377 (pp) Q9UUM2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2524",
        "source" : "2189",
        "target" : "2027",
        "selected" : false,
        "EdgeBetweenness" : 335.73333333,
        "SUID" : 2524,
        "name" : "P40377 (pp) P50582",
        "interaction" : "pp",
        "shared_name" : "P40377 (pp) P50582",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2523",
        "source" : "2187",
        "target" : "2184",
        "selected" : false,
        "EdgeBetweenness" : 3.0,
        "SUID" : 2523,
        "name" : "O74113 (pp) Q09761",
        "interaction" : "pp",
        "shared_name" : "O74113 (pp) Q09761",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2522",
        "source" : "2187",
        "target" : "2185",
        "selected" : false,
        "EdgeBetweenness" : 14.13333333,
        "SUID" : 2522,
        "name" : "O74113 (pp) O94329",
        "interaction" : "pp",
        "shared_name" : "O74113 (pp) O94329",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2521",
        "source" : "2185",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 64.96666667,
        "SUID" : 2521,
        "name" : "O94329 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "O94329 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2520",
        "source" : "2183",
        "target" : "2182",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2520,
        "name" : "O74880 (pp) O74627",
        "interaction" : "pp",
        "shared_name" : "O74880 (pp) O74627",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2519",
        "source" : "2182",
        "target" : "2191",
        "selected" : false,
        "EdgeBetweenness" : 556.0,
        "SUID" : 2519,
        "name" : "O74627 (pp) P04551",
        "interaction" : "pp",
        "shared_name" : "O74627 (pp) P04551",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2518",
        "source" : "2181",
        "target" : "2180",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2518,
        "name" : "P87227 (pp) O94494",
        "interaction" : "pp",
        "shared_name" : "P87227 (pp) O94494",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2517",
        "source" : "2181",
        "target" : "2179",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2517,
        "name" : "P87227 (pp) O94643",
        "interaction" : "pp",
        "shared_name" : "P87227 (pp) O94643",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2516",
        "source" : "2178",
        "target" : "2217",
        "selected" : false,
        "EdgeBetweenness" : 46.0,
        "SUID" : 2516,
        "name" : "Q09176 (pp) P36629",
        "interaction" : "pp",
        "shared_name" : "Q09176 (pp) P36629",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2515",
        "source" : "2177",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 67.53333333,
        "SUID" : 2515,
        "name" : "O94508 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "O94508 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2514",
        "source" : "2177",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 54.7,
        "SUID" : 2514,
        "name" : "O94508 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "O94508 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2513",
        "source" : "2177",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 46.46666667,
        "SUID" : 2513,
        "name" : "O94508 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O94508 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2512",
        "source" : "2177",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 70.26666667,
        "SUID" : 2512,
        "name" : "O94508 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "O94508 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2511",
        "source" : "2177",
        "target" : "2214",
        "selected" : false,
        "EdgeBetweenness" : 41.36666667,
        "SUID" : 2511,
        "name" : "O94508 (pp) O74517",
        "interaction" : "pp",
        "shared_name" : "O94508 (pp) O74517",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2510",
        "source" : "2176",
        "target" : "2175",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2510,
        "name" : "P41004 (pp) Q9Y7R3",
        "interaction" : "pp",
        "shared_name" : "P41004 (pp) Q9Y7R3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2509",
        "source" : "2174",
        "target" : "2173",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2509,
        "name" : "Q9Y738 (pp) Q9P6M3",
        "interaction" : "pp",
        "shared_name" : "Q9Y738 (pp) Q9P6M3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2508",
        "source" : "2174",
        "target" : "2172",
        "selected" : false,
        "EdgeBetweenness" : 556.0,
        "SUID" : 2508,
        "name" : "Q9Y738 (pp) Q10173",
        "interaction" : "pp",
        "shared_name" : "Q9Y738 (pp) Q10173",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2507",
        "source" : "2172",
        "target" : "2188",
        "selected" : false,
        "EdgeBetweenness" : 2128.0,
        "SUID" : 2507,
        "name" : "Q10173 (pp) O59793",
        "interaction" : "pp",
        "shared_name" : "Q10173 (pp) O59793",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2506",
        "source" : "2172",
        "target" : "2172",
        "selected" : false,
        "SUID" : 2506,
        "name" : "Q10173 (pp) Q10173",
        "interaction" : "pp",
        "shared_name" : "Q10173 (pp) Q10173",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2505",
        "source" : "2172",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 828.0,
        "SUID" : 2505,
        "name" : "Q10173 (pp) Q10198",
        "interaction" : "pp",
        "shared_name" : "Q10173 (pp) Q10198",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2504",
        "source" : "2172",
        "target" : "2255",
        "selected" : false,
        "EdgeBetweenness" : 556.0,
        "SUID" : 2504,
        "name" : "Q10173 (pp) Q9URY2",
        "interaction" : "pp",
        "shared_name" : "Q10173 (pp) Q9URY2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2503",
        "source" : "2171",
        "target" : "2170",
        "selected" : false,
        "EdgeBetweenness" : 1031.0,
        "SUID" : 2503,
        "name" : "Q09760 (pp) O13959",
        "interaction" : "pp",
        "shared_name" : "Q09760 (pp) O13959",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2502",
        "source" : "2171",
        "target" : "2169",
        "selected" : false,
        "EdgeBetweenness" : 549.0,
        "SUID" : 2502,
        "name" : "Q09760 (pp) O14399",
        "interaction" : "pp",
        "shared_name" : "Q09760 (pp) O14399",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2501",
        "source" : "2171",
        "target" : "2168",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2501,
        "name" : "Q09760 (pp) P46595",
        "interaction" : "pp",
        "shared_name" : "Q09760 (pp) P46595",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2500",
        "source" : "2171",
        "target" : "2167",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2500,
        "name" : "Q09760 (pp) O74881",
        "interaction" : "pp",
        "shared_name" : "Q09760 (pp) O74881",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2499",
        "source" : "2171",
        "target" : "2166",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2499,
        "name" : "Q09760 (pp) O74778",
        "interaction" : "pp",
        "shared_name" : "Q09760 (pp) O74778",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2498",
        "source" : "2171",
        "target" : "2165",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2498,
        "name" : "Q09760 (pp) Q10225",
        "interaction" : "pp",
        "shared_name" : "Q09760 (pp) Q10225",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2497",
        "source" : "2170",
        "target" : "2124",
        "selected" : false,
        "EdgeBetweenness" : 120.0,
        "SUID" : 2497,
        "name" : "O13959 (pp) O13790",
        "interaction" : "pp",
        "shared_name" : "O13959 (pp) O13790",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2496",
        "source" : "2170",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 3432.66666667,
        "SUID" : 2496,
        "name" : "O13959 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "O13959 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2495",
        "source" : "2170",
        "target" : "2088",
        "selected" : false,
        "EdgeBetweenness" : 270.0,
        "SUID" : 2495,
        "name" : "O13959 (pp) P87060",
        "interaction" : "pp",
        "shared_name" : "O13959 (pp) P87060",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2494",
        "source" : "2170",
        "target" : "2087",
        "selected" : false,
        "EdgeBetweenness" : 102.66666667,
        "SUID" : 2494,
        "name" : "O13959 (pp) O14170",
        "interaction" : "pp",
        "shared_name" : "O13959 (pp) O14170",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2493",
        "source" : "2170",
        "target" : "2202",
        "selected" : false,
        "EdgeBetweenness" : 1829.0,
        "SUID" : 2493,
        "name" : "O13959 (pp) Q10426",
        "interaction" : "pp",
        "shared_name" : "O13959 (pp) Q10426",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2492",
        "source" : "2170",
        "target" : "2167",
        "selected" : false,
        "EdgeBetweenness" : 268.0,
        "SUID" : 2492,
        "name" : "O13959 (pp) O74881",
        "interaction" : "pp",
        "shared_name" : "O13959 (pp) O74881",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2491",
        "source" : "2170",
        "target" : "2166",
        "selected" : false,
        "EdgeBetweenness" : 268.0,
        "SUID" : 2491,
        "name" : "O13959 (pp) O74778",
        "interaction" : "pp",
        "shared_name" : "O13959 (pp) O74778",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2490",
        "source" : "2170",
        "target" : "2165",
        "selected" : false,
        "EdgeBetweenness" : 268.0,
        "SUID" : 2490,
        "name" : "O13959 (pp) Q10225",
        "interaction" : "pp",
        "shared_name" : "O13959 (pp) Q10225",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2489",
        "source" : "2169",
        "target" : "2201",
        "selected" : false,
        "EdgeBetweenness" : 299.0,
        "SUID" : 2489,
        "name" : "O14399 (pp) O94276",
        "interaction" : "pp",
        "shared_name" : "O14399 (pp) O94276",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2488",
        "source" : "2164",
        "target" : "2188",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2488,
        "name" : "Q9P7S2 (pp) O59793",
        "interaction" : "pp",
        "shared_name" : "Q9P7S2 (pp) O59793",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2487",
        "source" : "2163",
        "target" : "2162",
        "selected" : false,
        "EdgeBetweenness" : 24.4,
        "SUID" : 2487,
        "name" : "O13816 (pp) P40381",
        "interaction" : "pp",
        "shared_name" : "O13816 (pp) P40381",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2486",
        "source" : "2163",
        "target" : "2161",
        "selected" : false,
        "EdgeBetweenness" : 255.6,
        "SUID" : 2486,
        "name" : "O13816 (pp) O59836",
        "interaction" : "pp",
        "shared_name" : "O13816 (pp) O59836",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2485",
        "source" : "2161",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 504.16666667,
        "SUID" : 2485,
        "name" : "O59836 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "O59836 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2484",
        "source" : "2161",
        "target" : "2162",
        "selected" : false,
        "EdgeBetweenness" : 78.53333333,
        "SUID" : 2484,
        "name" : "O59836 (pp) P40381",
        "interaction" : "pp",
        "shared_name" : "O59836 (pp) P40381",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2483",
        "source" : "2161",
        "target" : "2028",
        "selected" : false,
        "EdgeBetweenness" : 60.73333333,
        "SUID" : 2483,
        "name" : "O59836 (pp) Q9UUM2",
        "interaction" : "pp",
        "shared_name" : "O59836 (pp) Q9UUM2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2482",
        "source" : "2160",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 72.75338346,
        "SUID" : 2482,
        "name" : "O59706 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O59706 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2481",
        "source" : "2160",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 20.15980861,
        "SUID" : 2481,
        "name" : "O59706 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "O59706 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2480",
        "source" : "2156",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 53.41904762,
        "SUID" : 2480,
        "name" : "O94316 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "O94316 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2479",
        "source" : "2156",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 46.50576441,
        "SUID" : 2479,
        "name" : "O94316 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O94316 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2478",
        "source" : "2156",
        "target" : "2214",
        "selected" : false,
        "EdgeBetweenness" : 42.31904762,
        "SUID" : 2478,
        "name" : "O94316 (pp) O74517",
        "interaction" : "pp",
        "shared_name" : "O94316 (pp) O74517",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2477",
        "source" : "2156",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 24.0455229,
        "SUID" : 2477,
        "name" : "O94316 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "O94316 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2476",
        "source" : "2155",
        "target" : "2154",
        "selected" : false,
        "EdgeBetweenness" : 24.0,
        "SUID" : 2476,
        "name" : "O74747 (pp) O13826",
        "interaction" : "pp",
        "shared_name" : "O74747 (pp) O13826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2475",
        "source" : "2153",
        "target" : "2272",
        "selected" : false,
        "EdgeBetweenness" : 68.61298701,
        "SUID" : 2475,
        "name" : "O74966 (pp) P39964",
        "interaction" : "pp",
        "shared_name" : "O74966 (pp) P39964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2474",
        "source" : "2153",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 54.08571429,
        "SUID" : 2474,
        "name" : "O74966 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "O74966 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2473",
        "source" : "2153",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 47.13909774,
        "SUID" : 2473,
        "name" : "O74966 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O74966 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2472",
        "source" : "2153",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 57.71904762,
        "SUID" : 2472,
        "name" : "O74966 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "O74966 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2471",
        "source" : "2153",
        "target" : "2225",
        "selected" : false,
        "EdgeBetweenness" : 12.96716792,
        "SUID" : 2471,
        "name" : "O74966 (pp) Q09685",
        "interaction" : "pp",
        "shared_name" : "O74966 (pp) Q09685",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2470",
        "source" : "2153",
        "target" : "2214",
        "selected" : false,
        "EdgeBetweenness" : 41.98571429,
        "SUID" : 2470,
        "name" : "O74966 (pp) O74517",
        "interaction" : "pp",
        "shared_name" : "O74966 (pp) O74517",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2469",
        "source" : "2153",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 21.8515835,
        "SUID" : 2469,
        "name" : "O74966 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "O74966 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2468",
        "source" : "2152",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2468,
        "name" : "P15258 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "P15258 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2467",
        "source" : "2151",
        "target" : "2150",
        "selected" : false,
        "EdgeBetweenness" : 90.33333333,
        "SUID" : 2467,
        "name" : "O94729 (pp) Q9P3W5",
        "interaction" : "pp",
        "shared_name" : "O94729 (pp) Q9P3W5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2466",
        "source" : "2151",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 83.66666667,
        "SUID" : 2466,
        "name" : "O94729 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "O94729 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2465",
        "source" : "2148",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 46.0,
        "SUID" : 2465,
        "name" : "Q9UTR9 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "Q9UTR9 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2464",
        "source" : "2147",
        "target" : "2146",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2464,
        "name" : "O94642 (pp) Q9P7N4",
        "interaction" : "pp",
        "shared_name" : "O94642 (pp) Q9P7N4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2463",
        "source" : "2145",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 83.33333333,
        "SUID" : 2463,
        "name" : "O94600 (pp) O14356",
        "interaction" : "pp",
        "shared_name" : "O94600 (pp) O14356",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2462",
        "source" : "2145",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 58.0,
        "SUID" : 2462,
        "name" : "O94600 (pp) Q9Y7K2",
        "interaction" : "pp",
        "shared_name" : "O94600 (pp) Q9Y7K2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2461",
        "source" : "2145",
        "target" : "2150",
        "selected" : false,
        "EdgeBetweenness" : 106.33333333,
        "SUID" : 2461,
        "name" : "O94600 (pp) Q9P3W5",
        "interaction" : "pp",
        "shared_name" : "O94600 (pp) Q9P3W5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2460",
        "source" : "2145",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 179.66666667,
        "SUID" : 2460,
        "name" : "O94600 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "O94600 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2459",
        "source" : "2142",
        "target" : "2141",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2459,
        "name" : "P42656 (pp) Q9P7H1",
        "interaction" : "pp",
        "shared_name" : "P42656 (pp) Q9P7H1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2458",
        "source" : "2142",
        "target" : "2140",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 2458,
        "name" : "P42656 (pp) P34208",
        "interaction" : "pp",
        "shared_name" : "P42656 (pp) P34208",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2457",
        "source" : "2139",
        "target" : "2138",
        "selected" : false,
        "EdgeBetweenness" : 46.0,
        "SUID" : 2457,
        "name" : "O42871 (pp) Q10064",
        "interaction" : "pp",
        "shared_name" : "O42871 (pp) Q10064",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2456",
        "source" : "2138",
        "target" : "2150",
        "selected" : false,
        "EdgeBetweenness" : 190.0,
        "SUID" : 2456,
        "name" : "Q10064 (pp) Q9P3W5",
        "interaction" : "pp",
        "shared_name" : "Q10064 (pp) Q9P3W5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2455",
        "source" : "2138",
        "target" : "2110",
        "selected" : false,
        "EdgeBetweenness" : 46.0,
        "SUID" : 2455,
        "name" : "Q10064 (pp) O59773",
        "interaction" : "pp",
        "shared_name" : "Q10064 (pp) O59773",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2454",
        "source" : "2138",
        "target" : "2109",
        "selected" : false,
        "EdgeBetweenness" : 46.0,
        "SUID" : 2454,
        "name" : "Q10064 (pp) O14308",
        "interaction" : "pp",
        "shared_name" : "Q10064 (pp) O14308",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2453",
        "source" : "2137",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 40.0,
        "SUID" : 2453,
        "name" : "Q9USW9 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "Q9USW9 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2452",
        "source" : "2137",
        "target" : "2136",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2452,
        "name" : "Q9USW9 (pp) O94301",
        "interaction" : "pp",
        "shared_name" : "Q9USW9 (pp) O94301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2451",
        "source" : "2136",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 36.0,
        "SUID" : 2451,
        "name" : "O94301 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "O94301 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2450",
        "source" : "2136",
        "target" : "2106",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2450,
        "name" : "O94301 (pp) O94397",
        "interaction" : "pp",
        "shared_name" : "O94301 (pp) O94397",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2449",
        "source" : "2135",
        "target" : "2134",
        "selected" : false,
        "EdgeBetweenness" : 7.0,
        "SUID" : 2449,
        "name" : "Q1MTQ1 (pp) Q10113",
        "interaction" : "pp",
        "shared_name" : "Q1MTQ1 (pp) Q10113",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2448",
        "source" : "2135",
        "target" : "2133",
        "selected" : false,
        "EdgeBetweenness" : 15.0,
        "SUID" : 2448,
        "name" : "Q1MTQ1 (pp) P79065",
        "interaction" : "pp",
        "shared_name" : "Q1MTQ1 (pp) P79065",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2447",
        "source" : "2134",
        "target" : "2120",
        "selected" : false,
        "EdgeBetweenness" : 22.0,
        "SUID" : 2447,
        "name" : "Q10113 (pp) O59757",
        "interaction" : "pp",
        "shared_name" : "Q10113 (pp) O59757",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2446",
        "source" : "2134",
        "target" : "2121",
        "selected" : false,
        "EdgeBetweenness" : 7.0,
        "SUID" : 2446,
        "name" : "Q10113 (pp) O42874",
        "interaction" : "pp",
        "shared_name" : "Q10113 (pp) O42874",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2445",
        "source" : "2134",
        "target" : "2119",
        "selected" : false,
        "EdgeBetweenness" : 22.0,
        "SUID" : 2445,
        "name" : "Q10113 (pp) P04689",
        "interaction" : "pp",
        "shared_name" : "Q10113 (pp) P04689",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2444",
        "source" : "2134",
        "target" : "2134",
        "selected" : false,
        "SUID" : 2444,
        "name" : "Q10113 (pp) Q10113",
        "interaction" : "pp",
        "shared_name" : "Q10113 (pp) Q10113",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2443",
        "source" : "2133",
        "target" : "2134",
        "selected" : false,
        "EdgeBetweenness" : 42.0,
        "SUID" : 2443,
        "name" : "P79065 (pp) Q10113",
        "interaction" : "pp",
        "shared_name" : "P79065 (pp) Q10113",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2442",
        "source" : "2133",
        "target" : "2122",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2442,
        "name" : "P79065 (pp) P87061",
        "interaction" : "pp",
        "shared_name" : "P79065 (pp) P87061",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2441",
        "source" : "2133",
        "target" : "2121",
        "selected" : false,
        "EdgeBetweenness" : 15.0,
        "SUID" : 2441,
        "name" : "P79065 (pp) O42874",
        "interaction" : "pp",
        "shared_name" : "P79065 (pp) O42874",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2440",
        "source" : "2133",
        "target" : "2133",
        "selected" : false,
        "SUID" : 2440,
        "name" : "P79065 (pp) P79065",
        "interaction" : "pp",
        "shared_name" : "P79065 (pp) P79065",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2439",
        "source" : "2133",
        "target" : "2261",
        "selected" : false,
        "EdgeBetweenness" : 54.0,
        "SUID" : 2439,
        "name" : "P79065 (pp) O60132",
        "interaction" : "pp",
        "shared_name" : "P79065 (pp) O60132",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2438",
        "source" : "2132",
        "target" : "2242",
        "selected" : false,
        "EdgeBetweenness" : 1096.0,
        "SUID" : 2438,
        "name" : "Q9C107 (pp) P28040",
        "interaction" : "pp",
        "shared_name" : "Q9C107 (pp) P28040",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2437",
        "source" : "2132",
        "target" : "2131",
        "selected" : false,
        "EdgeBetweenness" : 1360.0,
        "SUID" : 2437,
        "name" : "Q9C107 (pp) O74991",
        "interaction" : "pp",
        "shared_name" : "Q9C107 (pp) O74991",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2436",
        "source" : "2131",
        "target" : "2124",
        "selected" : false,
        "EdgeBetweenness" : 168.0,
        "SUID" : 2436,
        "name" : "O74991 (pp) O13790",
        "interaction" : "pp",
        "shared_name" : "O74991 (pp) O13790",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2435",
        "source" : "2131",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 1452.0,
        "SUID" : 2435,
        "name" : "O74991 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "O74991 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2434",
        "source" : "2130",
        "target" : "2129",
        "selected" : false,
        "EdgeBetweenness" : 3.0,
        "SUID" : 2434,
        "name" : "O74563 (pp) P23566",
        "interaction" : "pp",
        "shared_name" : "O74563 (pp) P23566",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2433",
        "source" : "2130",
        "target" : "2128",
        "selected" : false,
        "EdgeBetweenness" : 3.0,
        "SUID" : 2433,
        "name" : "O74563 (pp) Q9UUI2",
        "interaction" : "pp",
        "shared_name" : "O74563 (pp) Q9UUI2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2432",
        "source" : "2129",
        "target" : "2039",
        "selected" : false,
        "EdgeBetweenness" : 3.0,
        "SUID" : 2432,
        "name" : "P23566 (pp) Q1MTQ0",
        "interaction" : "pp",
        "shared_name" : "P23566 (pp) Q1MTQ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2431",
        "source" : "2129",
        "target" : "2128",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2431,
        "name" : "P23566 (pp) Q9UUI2",
        "interaction" : "pp",
        "shared_name" : "P23566 (pp) Q9UUI2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2430",
        "source" : "2128",
        "target" : "2039",
        "selected" : false,
        "EdgeBetweenness" : 3.0,
        "SUID" : 2430,
        "name" : "Q9UUI2 (pp) Q1MTQ0",
        "interaction" : "pp",
        "shared_name" : "Q9UUI2 (pp) Q1MTQ0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2429",
        "source" : "2127",
        "target" : "2126",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2429,
        "name" : "Q9UTJ8 (pp) Q09683",
        "interaction" : "pp",
        "shared_name" : "Q9UTJ8 (pp) Q09683",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2428",
        "source" : "2126",
        "target" : "2274",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2428,
        "name" : "Q09683 (pp) O43070",
        "interaction" : "pp",
        "shared_name" : "Q09683 (pp) O43070",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2427",
        "source" : "2126",
        "target" : "2126",
        "selected" : false,
        "SUID" : 2427,
        "name" : "Q09683 (pp) Q09683",
        "interaction" : "pp",
        "shared_name" : "Q09683 (pp) Q09683",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2426",
        "source" : "2125",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 46.0,
        "SUID" : 2426,
        "name" : "Q9P7Y9 (pp) O14356",
        "interaction" : "pp",
        "shared_name" : "Q9P7Y9 (pp) O14356",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2425",
        "source" : "2124",
        "target" : "2088",
        "selected" : false,
        "EdgeBetweenness" : 72.0,
        "SUID" : 2425,
        "name" : "O13790 (pp) P87060",
        "interaction" : "pp",
        "shared_name" : "O13790 (pp) P87060",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2424",
        "source" : "2124",
        "target" : "2087",
        "selected" : false,
        "EdgeBetweenness" : 86.66666667,
        "SUID" : 2424,
        "name" : "O13790 (pp) O14170",
        "interaction" : "pp",
        "shared_name" : "O13790 (pp) O14170",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2423",
        "source" : "2124",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 290.66666667,
        "SUID" : 2423,
        "name" : "O13790 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "O13790 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2422",
        "source" : "2123",
        "target" : "2217",
        "selected" : false,
        "EdgeBetweenness" : 126.0,
        "SUID" : 2422,
        "name" : "O74184 (pp) P36629",
        "interaction" : "pp",
        "shared_name" : "O74184 (pp) P36629",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2421",
        "source" : "2123",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 56.66666667,
        "SUID" : 2421,
        "name" : "O74184 (pp) O14356",
        "interaction" : "pp",
        "shared_name" : "O74184 (pp) O14356",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2420",
        "source" : "2123",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 42.0,
        "SUID" : 2420,
        "name" : "O74184 (pp) Q9Y7K2",
        "interaction" : "pp",
        "shared_name" : "O74184 (pp) Q9Y7K2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2419",
        "source" : "2123",
        "target" : "2150",
        "selected" : false,
        "EdgeBetweenness" : 117.33333333,
        "SUID" : 2419,
        "name" : "O74184 (pp) Q9P3W5",
        "interaction" : "pp",
        "shared_name" : "O74184 (pp) Q9P3W5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2418",
        "source" : "2122",
        "target" : "2116",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2418,
        "name" : "P87061 (pp) O94532",
        "interaction" : "pp",
        "shared_name" : "P87061 (pp) O94532",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2417",
        "source" : "2122",
        "target" : "2122",
        "selected" : false,
        "SUID" : 2417,
        "name" : "P87061 (pp) P87061",
        "interaction" : "pp",
        "shared_name" : "P87061 (pp) P87061",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2416",
        "source" : "2118",
        "target" : "2138",
        "selected" : false,
        "EdgeBetweenness" : 46.0,
        "SUID" : 2416,
        "name" : "Q10319 (pp) Q10064",
        "interaction" : "pp",
        "shared_name" : "Q10319 (pp) Q10064",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2415",
        "source" : "2117",
        "target" : "2201",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2415,
        "name" : "O74752 (pp) O94276",
        "interaction" : "pp",
        "shared_name" : "O74752 (pp) O94276",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2414",
        "source" : "2115",
        "target" : "2114",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2414,
        "name" : "O74366 (pp) P87303",
        "interaction" : "pp",
        "shared_name" : "O74366 (pp) P87303",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2413",
        "source" : "2113",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 40.0,
        "SUID" : 2413,
        "name" : "O60097 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "O60097 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2412",
        "source" : "2113",
        "target" : "2136",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2412,
        "name" : "O60097 (pp) O94301",
        "interaction" : "pp",
        "shared_name" : "O60097 (pp) O94301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2411",
        "source" : "2112",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 40.0,
        "SUID" : 2411,
        "name" : "P87152 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "P87152 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2410",
        "source" : "2112",
        "target" : "2136",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2410,
        "name" : "P87152 (pp) O94301",
        "interaction" : "pp",
        "shared_name" : "P87152 (pp) O94301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2409",
        "source" : "2111",
        "target" : "2114",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2409,
        "name" : "O74995 (pp) P87303",
        "interaction" : "pp",
        "shared_name" : "O74995 (pp) P87303",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2408",
        "source" : "2108",
        "target" : "2114",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2408,
        "name" : "O13745 (pp) P87303",
        "interaction" : "pp",
        "shared_name" : "O13745 (pp) P87303",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2407",
        "source" : "2107",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 40.0,
        "SUID" : 2407,
        "name" : "O14174 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "O14174 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2406",
        "source" : "2107",
        "target" : "2136",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2406,
        "name" : "O14174 (pp) O94301",
        "interaction" : "pp",
        "shared_name" : "O14174 (pp) O94301",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2405",
        "source" : "2106",
        "target" : "2149",
        "selected" : false,
        "EdgeBetweenness" : 40.0,
        "SUID" : 2405,
        "name" : "O94397 (pp) Q9HFE8",
        "interaction" : "pp",
        "shared_name" : "O94397 (pp) Q9HFE8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2404",
        "source" : "2105",
        "target" : "2104",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2404,
        "name" : "Q09898 (pp) O94360",
        "interaction" : "pp",
        "shared_name" : "Q09898 (pp) O94360",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2403",
        "source" : "2100",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 55.31478697,
        "SUID" : 2403,
        "name" : "O13615 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O13615 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2402",
        "source" : "2094",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 61.4,
        "SUID" : 2402,
        "name" : "P87312 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "P87312 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2401",
        "source" : "2094",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 55.31478697,
        "SUID" : 2401,
        "name" : "P87312 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "P87312 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2400",
        "source" : "2093",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 61.4,
        "SUID" : 2400,
        "name" : "Q9USV3 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "Q9USV3 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2399",
        "source" : "2093",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 55.31478697,
        "SUID" : 2399,
        "name" : "Q9USV3 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "Q9USV3 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2398",
        "source" : "2092",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2398,
        "name" : "Q9UTC7 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "Q9UTC7 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2397",
        "source" : "2091",
        "target" : "2090",
        "selected" : false,
        "EdgeBetweenness" : 20.0,
        "SUID" : 2397,
        "name" : "Q09822 (pp) Q9Y7Z8",
        "interaction" : "pp",
        "shared_name" : "Q09822 (pp) Q9Y7Z8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2396",
        "source" : "2091",
        "target" : "2089",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2396,
        "name" : "Q09822 (pp) Q10059",
        "interaction" : "pp",
        "shared_name" : "Q09822 (pp) Q10059",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2395",
        "source" : "2090",
        "target" : "1996",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2395,
        "name" : "Q9Y7Z8 (pp) Q9P6R1",
        "interaction" : "pp",
        "shared_name" : "Q9Y7Z8 (pp) Q9P6R1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2394",
        "source" : "2090",
        "target" : "1994",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2394,
        "name" : "Q9Y7Z8 (pp) P32390",
        "interaction" : "pp",
        "shared_name" : "Q9Y7Z8 (pp) P32390",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2393",
        "source" : "2090",
        "target" : "1995",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2393,
        "name" : "Q9Y7Z8 (pp) Q9UUJ1",
        "interaction" : "pp",
        "shared_name" : "Q9Y7Z8 (pp) Q9UUJ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2392",
        "source" : "2088",
        "target" : "2087",
        "selected" : false,
        "EdgeBetweenness" : 90.66666667,
        "SUID" : 2392,
        "name" : "P87060 (pp) O14170",
        "interaction" : "pp",
        "shared_name" : "P87060 (pp) O14170",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2391",
        "source" : "2088",
        "target" : "2088",
        "selected" : false,
        "SUID" : 2391,
        "name" : "P87060 (pp) P87060",
        "interaction" : "pp",
        "shared_name" : "P87060 (pp) P87060",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2390",
        "source" : "2088",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 2088.66666667,
        "SUID" : 2390,
        "name" : "P87060 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "P87060 (pp) Q9Y709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2389",
        "source" : "2088",
        "target" : "2029",
        "selected" : false,
        "EdgeBetweenness" : 935.0,
        "SUID" : 2389,
        "name" : "P87060 (pp) P40380",
        "interaction" : "pp",
        "shared_name" : "P87060 (pp) P40380",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2388",
        "source" : "2088",
        "target" : "2026",
        "selected" : false,
        "EdgeBetweenness" : 668.0,
        "SUID" : 2388,
        "name" : "P87060 (pp) P36630",
        "interaction" : "pp",
        "shared_name" : "P87060 (pp) P36630",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2387",
        "source" : "2088",
        "target" : "2192",
        "selected" : false,
        "EdgeBetweenness" : 537.0,
        "SUID" : 2387,
        "name" : "P87060 (pp) P41411",
        "interaction" : "pp",
        "shared_name" : "P87060 (pp) P41411",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2386",
        "source" : "2086",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2386,
        "name" : "Q9UT86 (pp) O42839",
        "interaction" : "pp",
        "shared_name" : "Q9UT86 (pp) O42839",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2385",
        "source" : "2086",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2385,
        "name" : "Q9UT86 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "Q9UT86 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2384",
        "source" : "2085",
        "target" : "2010",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2384,
        "name" : "O42839 (pp) O13916",
        "interaction" : "pp",
        "shared_name" : "O42839 (pp) O13916",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2383",
        "source" : "2085",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2383,
        "name" : "O42839 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "O42839 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2382",
        "source" : "2085",
        "target" : "2012",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2382,
        "name" : "O42839 (pp) O42659",
        "interaction" : "pp",
        "shared_name" : "O42839 (pp) O42659",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2381",
        "source" : "2085",
        "target" : "2011",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2381,
        "name" : "O42839 (pp) O94688",
        "interaction" : "pp",
        "shared_name" : "O42839 (pp) O94688",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2380",
        "source" : "2084",
        "target" : "2010",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2380,
        "name" : "O74358 (pp) O13916",
        "interaction" : "pp",
        "shared_name" : "O74358 (pp) O13916",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2379",
        "source" : "2084",
        "target" : "2012",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2379,
        "name" : "O74358 (pp) O42659",
        "interaction" : "pp",
        "shared_name" : "O74358 (pp) O42659",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2378",
        "source" : "2084",
        "target" : "2011",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2378,
        "name" : "O74358 (pp) O94688",
        "interaction" : "pp",
        "shared_name" : "O74358 (pp) O94688",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2377",
        "source" : "2083",
        "target" : "2188",
        "selected" : false,
        "EdgeBetweenness" : 3780.0,
        "SUID" : 2377,
        "name" : "Q10281 (pp) O59793",
        "interaction" : "pp",
        "shared_name" : "Q10281 (pp) O59793",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2376",
        "source" : "2083",
        "target" : "2210",
        "selected" : false,
        "EdgeBetweenness" : 1615.0,
        "SUID" : 2376,
        "name" : "Q10281 (pp) Q09826",
        "interaction" : "pp",
        "shared_name" : "Q10281 (pp) Q09826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2375",
        "source" : "2083",
        "target" : "2209",
        "selected" : false,
        "EdgeBetweenness" : 1615.0,
        "SUID" : 2375,
        "name" : "Q10281 (pp) Q9UT46",
        "interaction" : "pp",
        "shared_name" : "Q10281 (pp) Q9UT46",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2374",
        "source" : "2083",
        "target" : "2082",
        "selected" : false,
        "EdgeBetweenness" : 350.66666667,
        "SUID" : 2374,
        "name" : "Q10281 (pp) O13370",
        "interaction" : "pp",
        "shared_name" : "Q10281 (pp) O13370",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2373",
        "source" : "2081",
        "target" : "2080",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 2373,
        "name" : "O13828 (pp) Q9P805",
        "interaction" : "pp",
        "shared_name" : "O13828 (pp) Q9P805",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2372",
        "source" : "2081",
        "target" : "2140",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2372,
        "name" : "O13828 (pp) P34208",
        "interaction" : "pp",
        "shared_name" : "O13828 (pp) P34208",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2371",
        "source" : "2077",
        "target" : "2188",
        "selected" : false,
        "EdgeBetweenness" : 9328.0,
        "SUID" : 2371,
        "name" : "Q9P7R9 (pp) O59793",
        "interaction" : "pp",
        "shared_name" : "Q9P7R9 (pp) O59793",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2370",
        "source" : "2077",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 1002.73333333,
        "SUID" : 2370,
        "name" : "Q9P7R9 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "Q9P7R9 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2369",
        "source" : "2070",
        "target" : "2271",
        "selected" : false,
        "EdgeBetweenness" : 64.5,
        "SUID" : 2369,
        "name" : "O74772 (pp) P87126",
        "interaction" : "pp",
        "shared_name" : "O74772 (pp) P87126",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2368",
        "source" : "2070",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 56.33333333,
        "SUID" : 2368,
        "name" : "O74772 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O74772 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2367",
        "source" : "2067",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 113.66666667,
        "SUID" : 2367,
        "name" : "O14102 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O14102 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2366",
        "source" : "2067",
        "target" : "2269",
        "selected" : false,
        "EdgeBetweenness" : 166.33333333,
        "SUID" : 2366,
        "name" : "O14102 (pp) O14011",
        "interaction" : "pp",
        "shared_name" : "O14102 (pp) O14011",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2365",
        "source" : "2066",
        "target" : "2065",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2365,
        "name" : "P38937 (pp) P50524",
        "interaction" : "pp",
        "shared_name" : "P38937 (pp) P50524",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2364",
        "source" : "2066",
        "target" : "2064",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 2364,
        "name" : "P38937 (pp) P41878",
        "interaction" : "pp",
        "shared_name" : "P38937 (pp) P41878",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2363",
        "source" : "2066",
        "target" : "2281",
        "selected" : false,
        "EdgeBetweenness" : 12.0,
        "SUID" : 2363,
        "name" : "P38937 (pp) P87048",
        "interaction" : "pp",
        "shared_name" : "P38937 (pp) P87048",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2362",
        "source" : "2063",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2362,
        "name" : "P10505 (pp) O42839",
        "interaction" : "pp",
        "shared_name" : "P10505 (pp) O42839",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2361",
        "source" : "2063",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2361,
        "name" : "P10505 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "P10505 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2360",
        "source" : "2062",
        "target" : "2061",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2360,
        "name" : "O13877 (pp) P36594",
        "interaction" : "pp",
        "shared_name" : "O13877 (pp) P36594",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2359",
        "source" : "2059",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 113.66666667,
        "SUID" : 2359,
        "name" : "O42945 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "O42945 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2358",
        "source" : "2058",
        "target" : "2270",
        "selected" : false,
        "EdgeBetweenness" : 77.4,
        "SUID" : 2358,
        "name" : "Q9P774 (pp) O43071",
        "interaction" : "pp",
        "shared_name" : "Q9P774 (pp) O43071",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2357",
        "source" : "2057",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2357,
        "name" : "O42904 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "O42904 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2356",
        "source" : "2055",
        "target" : "2054",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2356,
        "name" : "Q9UUM7 (pp) Q01112",
        "interaction" : "pp",
        "shared_name" : "Q9UUM7 (pp) Q01112",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2355",
        "source" : "2053",
        "target" : "2052",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2355,
        "name" : "P33520 (pp) P01129",
        "interaction" : "pp",
        "shared_name" : "P33520 (pp) P01129",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2354",
        "source" : "2053",
        "target" : "2051",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2354,
        "name" : "P33520 (pp) P41412",
        "interaction" : "pp",
        "shared_name" : "P33520 (pp) P41412",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2353",
        "source" : "2052",
        "target" : "2051",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2353,
        "name" : "P01129 (pp) P41412",
        "interaction" : "pp",
        "shared_name" : "P01129 (pp) P41412",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2352",
        "source" : "2050",
        "target" : "2049",
        "selected" : false,
        "EdgeBetweenness" : 72.0,
        "SUID" : 2352,
        "name" : "P87176 (pp) Q9USX3",
        "interaction" : "pp",
        "shared_name" : "P87176 (pp) Q9USX3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2351",
        "source" : "2050",
        "target" : "2154",
        "selected" : false,
        "EdgeBetweenness" : 60.0,
        "SUID" : 2351,
        "name" : "P87176 (pp) O13826",
        "interaction" : "pp",
        "shared_name" : "P87176 (pp) O13826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2350",
        "source" : "2048",
        "target" : "2052",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2350,
        "name" : "P40923 (pp) P01129",
        "interaction" : "pp",
        "shared_name" : "P40923 (pp) P01129",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2349",
        "source" : "2045",
        "target" : "2154",
        "selected" : false,
        "EdgeBetweenness" : 24.0,
        "SUID" : 2349,
        "name" : "O13351 (pp) O13826",
        "interaction" : "pp",
        "shared_name" : "O13351 (pp) O13826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2348",
        "source" : "2044",
        "target" : "2043",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2348,
        "name" : "O94383 (pp) O42649",
        "interaction" : "pp",
        "shared_name" : "O94383 (pp) O42649",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2347",
        "source" : "2044",
        "target" : "2042",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2347,
        "name" : "O94383 (pp) P30776",
        "interaction" : "pp",
        "shared_name" : "O94383 (pp) P30776",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2346",
        "source" : "2043",
        "target" : "2042",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2346,
        "name" : "O42649 (pp) P30776",
        "interaction" : "pp",
        "shared_name" : "O42649 (pp) P30776",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2345",
        "source" : "2041",
        "target" : "2211",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2345,
        "name" : "Q12381 (pp) Q9P7H6",
        "interaction" : "pp",
        "shared_name" : "Q12381 (pp) Q9P7H6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2344",
        "source" : "2040",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2344,
        "name" : "P87154 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "P87154 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2343",
        "source" : "2038",
        "target" : "2141",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2343,
        "name" : "P06652 (pp) Q9P7H1",
        "interaction" : "pp",
        "shared_name" : "P06652 (pp) Q9P7H1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2342",
        "source" : "2038",
        "target" : "2140",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 2342,
        "name" : "P06652 (pp) P34208",
        "interaction" : "pp",
        "shared_name" : "P06652 (pp) P34208",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2341",
        "source" : "2037",
        "target" : "2036",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2341,
        "name" : "P40984 (pp) P36592",
        "interaction" : "pp",
        "shared_name" : "P40984 (pp) P36592",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2340",
        "source" : "2036",
        "target" : "2036",
        "selected" : false,
        "SUID" : 2340,
        "name" : "P36592 (pp) P36592",
        "interaction" : "pp",
        "shared_name" : "P36592 (pp) P36592",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2339",
        "source" : "2035",
        "target" : "2061",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2339,
        "name" : "P87123 (pp) P36594",
        "interaction" : "pp",
        "shared_name" : "P87123 (pp) P36594",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2338",
        "source" : "2034",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 84.0,
        "SUID" : 2338,
        "name" : "O94556 (pp) O42839",
        "interaction" : "pp",
        "shared_name" : "O94556 (pp) O42839",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2337",
        "source" : "2034",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 84.0,
        "SUID" : 2337,
        "name" : "O94556 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "O94556 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2336",
        "source" : "2032",
        "target" : "2032",
        "selected" : false,
        "SUID" : 2336,
        "name" : "O13988 (pp) O13988",
        "interaction" : "pp",
        "shared_name" : "O13988 (pp) O13988",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2335",
        "source" : "2031",
        "target" : "2065",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2335,
        "name" : "O14140 (pp) P50524",
        "interaction" : "pp",
        "shared_name" : "O14140 (pp) P50524",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2334",
        "source" : "2031",
        "target" : "2281",
        "selected" : false,
        "EdgeBetweenness" : 8.0,
        "SUID" : 2334,
        "name" : "O14140 (pp) P87048",
        "interaction" : "pp",
        "shared_name" : "O14140 (pp) P87048",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2333",
        "source" : "2030",
        "target" : "2191",
        "selected" : false,
        "EdgeBetweenness" : 11.0,
        "SUID" : 2333,
        "name" : "P10815 (pp) P04551",
        "interaction" : "pp",
        "shared_name" : "P10815 (pp) P04551",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2332",
        "source" : "2030",
        "target" : "2029",
        "selected" : false,
        "EdgeBetweenness" : 269.0,
        "SUID" : 2332,
        "name" : "P10815 (pp) P40380",
        "interaction" : "pp",
        "shared_name" : "P10815 (pp) P40380",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2331",
        "source" : "2027",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 209.86666667,
        "SUID" : 2331,
        "name" : "P50582 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "P50582 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2330",
        "source" : "2027",
        "target" : "2162",
        "selected" : false,
        "EdgeBetweenness" : 221.86666667,
        "SUID" : 2330,
        "name" : "P50582 (pp) P40381",
        "interaction" : "pp",
        "shared_name" : "P50582 (pp) P40381",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2329",
        "source" : "2027",
        "target" : "2028",
        "selected" : false,
        "EdgeBetweenness" : 8.83333333,
        "SUID" : 2329,
        "name" : "P50582 (pp) Q9UUM2",
        "interaction" : "pp",
        "shared_name" : "P50582 (pp) Q9UUM2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2328",
        "source" : "2027",
        "target" : "2161",
        "selected" : false,
        "EdgeBetweenness" : 52.9,
        "SUID" : 2328,
        "name" : "P50582 (pp) O59836",
        "interaction" : "pp",
        "shared_name" : "P50582 (pp) O59836",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2327",
        "source" : "2025",
        "target" : "2188",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2327,
        "name" : "Q9Y7M4 (pp) O59793",
        "interaction" : "pp",
        "shared_name" : "Q9Y7M4 (pp) O59793",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2326",
        "source" : "2024",
        "target" : "2061",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2326,
        "name" : "P37382 (pp) P36594",
        "interaction" : "pp",
        "shared_name" : "P37382 (pp) P36594",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2325",
        "source" : "2023",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2325,
        "name" : "Q9UTC3 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "Q9UTC3 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2324",
        "source" : "2022",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2324,
        "name" : "Q9P4W7 (pp) O42839",
        "interaction" : "pp",
        "shared_name" : "Q9P4W7 (pp) O42839",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2323",
        "source" : "2022",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2323,
        "name" : "Q9P4W7 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "Q9P4W7 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2322",
        "source" : "2020",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2322,
        "name" : "Q9URV2 (pp) O42839",
        "interaction" : "pp",
        "shared_name" : "Q9URV2 (pp) O42839",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2321",
        "source" : "2020",
        "target" : "2019",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2321,
        "name" : "Q9URV2 (pp) P41889",
        "interaction" : "pp",
        "shared_name" : "Q9URV2 (pp) P41889",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2320",
        "source" : "2020",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 2320,
        "name" : "Q9URV2 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "Q9URV2 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2319",
        "source" : "2019",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 14.0,
        "SUID" : 2319,
        "name" : "P41889 (pp) O42839",
        "interaction" : "pp",
        "shared_name" : "P41889 (pp) O42839",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2318",
        "source" : "2019",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 14.0,
        "SUID" : 2318,
        "name" : "P41889 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "P41889 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2317",
        "source" : "2019",
        "target" : "2012",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2317,
        "name" : "P41889 (pp) O42659",
        "interaction" : "pp",
        "shared_name" : "P41889 (pp) O42659",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2316",
        "source" : "2019",
        "target" : "2011",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2316,
        "name" : "P41889 (pp) O94688",
        "interaction" : "pp",
        "shared_name" : "P41889 (pp) O94688",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2315",
        "source" : "2019",
        "target" : "2010",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2315,
        "name" : "P41889 (pp) O13916",
        "interaction" : "pp",
        "shared_name" : "P41889 (pp) O13916",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2314",
        "source" : "2018",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2314,
        "name" : "O42971 (pp) O42839",
        "interaction" : "pp",
        "shared_name" : "O42971 (pp) O42839",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2313",
        "source" : "2018",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2313,
        "name" : "O42971 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "O42971 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2312",
        "source" : "2017",
        "target" : "2085",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2312,
        "name" : "Q874R3 (pp) O42839",
        "interaction" : "pp",
        "shared_name" : "Q874R3 (pp) O42839",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2311",
        "source" : "2017",
        "target" : "2084",
        "selected" : false,
        "EdgeBetweenness" : 18.0,
        "SUID" : 2311,
        "name" : "Q874R3 (pp) O74358",
        "interaction" : "pp",
        "shared_name" : "Q874R3 (pp) O74358",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2310",
        "source" : "2016",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2310,
        "name" : "Q9P7X6 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "Q9P7X6 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2309",
        "source" : "2015",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 278.0,
        "SUID" : 2309,
        "name" : "Q9UST6 (pp) Q10198",
        "interaction" : "pp",
        "shared_name" : "Q9UST6 (pp) Q10198",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2308",
        "source" : "2015",
        "target" : "2014",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2308,
        "name" : "Q9UST6 (pp) Q10430",
        "interaction" : "pp",
        "shared_name" : "Q9UST6 (pp) Q10430",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2307",
        "source" : "2015",
        "target" : "2015",
        "selected" : false,
        "SUID" : 2307,
        "name" : "Q9UST6 (pp) Q9UST6",
        "interaction" : "pp",
        "shared_name" : "Q9UST6 (pp) Q9UST6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2306",
        "source" : "2014",
        "target" : "2021",
        "selected" : false,
        "EdgeBetweenness" : 278.0,
        "SUID" : 2306,
        "name" : "Q10430 (pp) Q10198",
        "interaction" : "pp",
        "shared_name" : "Q10430 (pp) Q10198",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2305",
        "source" : "2013",
        "target" : "2188",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2305,
        "name" : "O74424 (pp) O59793",
        "interaction" : "pp",
        "shared_name" : "O74424 (pp) O59793",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2304",
        "source" : "2009",
        "target" : "2082",
        "selected" : false,
        "EdgeBetweenness" : 98.66666667,
        "SUID" : 2304,
        "name" : "O13672 (pp) O13370",
        "interaction" : "pp",
        "shared_name" : "O13672 (pp) O13370",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2303",
        "source" : "2009",
        "target" : "2209",
        "selected" : false,
        "EdgeBetweenness" : 103.0,
        "SUID" : 2303,
        "name" : "O13672 (pp) Q9UT46",
        "interaction" : "pp",
        "shared_name" : "O13672 (pp) Q9UT46",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2302",
        "source" : "2009",
        "target" : "2210",
        "selected" : false,
        "EdgeBetweenness" : 103.0,
        "SUID" : 2302,
        "name" : "O13672 (pp) Q09826",
        "interaction" : "pp",
        "shared_name" : "O13672 (pp) Q09826",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2301",
        "source" : "2008",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2301,
        "name" : "Q9P7C8 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "Q9P7C8 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2300",
        "source" : "2007",
        "target" : "2188",
        "selected" : false,
        "EdgeBetweenness" : 1001.66666667,
        "SUID" : 2300,
        "name" : "P49777 (pp) O59793",
        "interaction" : "pp",
        "shared_name" : "P49777 (pp) O59793",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2299",
        "source" : "2007",
        "target" : "2186",
        "selected" : false,
        "EdgeBetweenness" : 953.0,
        "SUID" : 2299,
        "name" : "P49777 (pp) O42709",
        "interaction" : "pp",
        "shared_name" : "P49777 (pp) O42709",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2298",
        "source" : "2006",
        "target" : "2005",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2298,
        "name" : "Q9Y812 (pp) O74511",
        "interaction" : "pp",
        "shared_name" : "Q9Y812 (pp) O74511",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2297",
        "source" : "2005",
        "target" : "2000",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2297,
        "name" : "O74511 (pp) P36614",
        "interaction" : "pp",
        "shared_name" : "O74511 (pp) P36614",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2296",
        "source" : "2004",
        "target" : "2003",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2296,
        "name" : "O13310 (pp) O74558",
        "interaction" : "pp",
        "shared_name" : "O13310 (pp) O74558",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2295",
        "source" : "2002",
        "target" : "2054",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2295,
        "name" : "P40996 (pp) Q01112",
        "interaction" : "pp",
        "shared_name" : "P40996 (pp) Q01112",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2294",
        "source" : "2002",
        "target" : "2001",
        "selected" : false,
        "EdgeBetweenness" : 2.0,
        "SUID" : 2294,
        "name" : "P40996 (pp) P50527",
        "interaction" : "pp",
        "shared_name" : "P40996 (pp) P50527",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2293",
        "source" : "2001",
        "target" : "2054",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2293,
        "name" : "P50527 (pp) Q01112",
        "interaction" : "pp",
        "shared_name" : "P50527 (pp) Q01112",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2292",
        "source" : "1999",
        "target" : "2144",
        "selected" : false,
        "EdgeBetweenness" : 25.33333333,
        "SUID" : 2292,
        "name" : "P40231 (pp) O14356",
        "interaction" : "pp",
        "shared_name" : "P40231 (pp) O14356",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2291",
        "source" : "1999",
        "target" : "2143",
        "selected" : false,
        "EdgeBetweenness" : 23.33333333,
        "SUID" : 2291,
        "name" : "P40231 (pp) Q9Y7K2",
        "interaction" : "pp",
        "shared_name" : "P40231 (pp) Q9Y7K2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2290",
        "source" : "1998",
        "target" : "2033",
        "selected" : false,
        "EdgeBetweenness" : 36.0,
        "SUID" : 2290,
        "name" : "Q10295 (pp) Q9UTR8",
        "interaction" : "pp",
        "shared_name" : "Q10295 (pp) Q9UTR8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2289",
        "source" : "1997",
        "target" : "1996",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2289,
        "name" : "O36027 (pp) Q9P6R1",
        "interaction" : "pp",
        "shared_name" : "O36027 (pp) Q9P6R1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2288",
        "source" : "1997",
        "target" : "2090",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 2288,
        "name" : "O36027 (pp) Q9Y7Z8",
        "interaction" : "pp",
        "shared_name" : "O36027 (pp) Q9Y7Z8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2287",
        "source" : "1997",
        "target" : "1995",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2287,
        "name" : "O36027 (pp) Q9UUJ1",
        "interaction" : "pp",
        "shared_name" : "O36027 (pp) Q9UUJ1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2286",
        "source" : "1997",
        "target" : "1994",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 2286,
        "name" : "O36027 (pp) P32390",
        "interaction" : "pp",
        "shared_name" : "O36027 (pp) P32390",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "2285",
        "source" : "1993",
        "target" : "2251",
        "selected" : false,
        "EdgeBetweenness" : 280.0,
        "SUID" : 2285,
        "name" : "Q9P7D7 (pp) Q9Y709",
        "interaction" : "pp",
        "shared_name" : "Q9P7D7 (pp) Q9Y709",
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

<p>Download as <a href="_includes/download.php?file=_query/jsonquery_140708_084007_62.txt"> CSV file</A>.</p>
<script type="text/javascript">

$(document).ready(function() {
    $('#research').dataTable( {
        "bProcessing": true,
      "bJQueryUI": true,
    //"sDom":'T<"clear">',
    "sPaginationType": "full_numbers",
    //"sDom": 'T<"fg-toolbar ui-widget-header ui-corner-tl ui-corner-tr ui-helper-clearfix"lfr>t<"fg-toolbar ui-widget-header ui-corner-bl ui-corner-br ui-helper-clearfix"ip>',
        "aLengthMenu": [[10, 20, 50, 100, 200, 300, 400, 3000], [10, 20, 50, 100, 200, 300, 400, 3000]],
        "sAjaxSource": '_query/jsonquery_140708_084007_62.txt'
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