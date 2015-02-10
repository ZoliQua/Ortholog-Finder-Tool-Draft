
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
<div id="center"><H1>Homo sapiens Orthologs</H1>
 <BR>
 <div id="cy_box">
   <div id="cy"></div>
</div>

 <BR>
<table cellpadding="0" cellspacing="0" border="0" class="display" id="research">
  <thead>
    <tr>
        <th width="5.88235294118%">H.sapiens <BR> (UniProt id)</th>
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
    <th width="5.88235294118%">S.pombe <BR> (UniProt id)</th>
    <th width="5.88235294118%">Paths</th>
    </tr>
  </thead>
  <tbody>
    
  </tbody>
  <tfoot>
    <tr>
    <th width="5.88235294118%">H.sapiens <BR> (UniProt id)</th>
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
    <th width="5.88235294118%">S.pombe <BR> (UniProt id)</th>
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
        "id" : "1272",
        "selected" : false,
        "regular" : "SUPT5H",
        "shared_name" : "O00267",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1272,
        "name" : "O00267"
      }
    }, {
      "data" : {
        "id" : "1271",
        "selected" : false,
        "regular" : "PRMT5",
        "shared_name" : "O14744",
        "Column_2" : "",
        "SUID" : 1271,
        "name" : "O14744"
      }
    }, {
      "data" : {
        "id" : "1270",
        "selected" : false,
        "regular" : "PIN1",
        "shared_name" : "Q13526",
        "Column_2" : "",
        "SUID" : 1270,
        "name" : "Q13526"
      }
    }, {
      "data" : {
        "id" : "1269",
        "selected" : false,
        "regular" : "FN1",
        "shared_name" : "P02751",
        "Column_2" : "",
        "SUID" : 1269,
        "name" : "P02751"
      }
    }, {
      "data" : {
        "id" : "1268",
        "selected" : false,
        "regular" : "CSNK2A1",
        "shared_name" : "P68400",
        "Column_2" : "",
        "SUID" : 1268,
        "name" : "P68400"
      }
    }, {
      "data" : {
        "id" : "1267",
        "selected" : false,
        "regular" : "ZFYVE9",
        "shared_name" : "O95405",
        "Column_2" : "",
        "SUID" : 1267,
        "name" : "O95405"
      }
    }, {
      "data" : {
        "id" : "1266",
        "selected" : false,
        "regular" : "PEX7",
        "shared_name" : "O00628",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1266,
        "name" : "O00628"
      }
    }, {
      "data" : {
        "id" : "1265",
        "selected" : false,
        "regular" : "KDM1A",
        "shared_name" : "O60341",
        "Column_2" : "",
        "SUID" : 1265,
        "name" : "O60341"
      }
    }, {
      "data" : {
        "id" : "1264",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "O15381",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1264,
        "name" : "O15381"
      }
    }, {
      "data" : {
        "id" : "1263",
        "selected" : false,
        "regular" : "CRMP1",
        "shared_name" : "Q14194",
        "Column_2" : "",
        "SUID" : 1263,
        "name" : "Q14194"
      }
    }, {
      "data" : {
        "id" : "1262",
        "selected" : false,
        "regular" : "OSGEP",
        "shared_name" : "Q9NPF4",
        "Column_2" : "",
        "SUID" : 1262,
        "name" : "Q9NPF4"
      }
    }, {
      "data" : {
        "id" : "1261",
        "selected" : false,
        "regular" : "TADA2A",
        "shared_name" : "O75478",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1261,
        "name" : "O75478"
      }
    }, {
      "data" : {
        "id" : "1260",
        "selected" : false,
        "regular" : "EXOC8",
        "shared_name" : "Q8IYI6",
        "Column_2" : "",
        "SUID" : 1260,
        "name" : "Q8IYI6"
      }
    }, {
      "data" : {
        "id" : "1259",
        "selected" : false,
        "regular" : "HGS",
        "shared_name" : "O14964",
        "Column_2" : "",
        "SUID" : 1259,
        "name" : "O14964"
      }
    }, {
      "data" : {
        "id" : "1258",
        "selected" : false,
        "regular" : "MED1",
        "shared_name" : "Q15648",
        "Column_2" : "",
        "SUID" : 1258,
        "name" : "Q15648"
      }
    }, {
      "data" : {
        "id" : "1257",
        "selected" : false,
        "regular" : "PRKCB",
        "shared_name" : "P05771",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1257,
        "name" : "P05771"
      }
    }, {
      "data" : {
        "id" : "1256",
        "selected" : false,
        "regular" : "GNB2L1",
        "shared_name" : "P63244",
        "Column_2" : "",
        "SUID" : 1256,
        "name" : "P63244"
      }
    }, {
      "data" : {
        "id" : "1255",
        "selected" : false,
        "regular" : "IKBKG",
        "shared_name" : "Q9Y6K9",
        "Column_2" : "",
        "SUID" : 1255,
        "name" : "Q9Y6K9"
      }
    }, {
      "data" : {
        "id" : "1254",
        "selected" : false,
        "regular" : "CYC1",
        "shared_name" : "P08574",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1254,
        "name" : "P08574"
      }
    }, {
      "data" : {
        "id" : "1253",
        "selected" : false,
        "regular" : "CLN3",
        "shared_name" : "Q13286",
        "Column_2" : "",
        "SUID" : 1253,
        "name" : "Q13286"
      }
    }, {
      "data" : {
        "id" : "1252",
        "selected" : false,
        "regular" : "MYC",
        "shared_name" : "P01106",
        "Column_2" : "",
        "SUID" : 1252,
        "name" : "P01106"
      }
    }, {
      "data" : {
        "id" : "1251",
        "selected" : false,
        "regular" : "ATF2",
        "shared_name" : "P15336",
        "Column_2" : "",
        "SUID" : 1251,
        "name" : "P15336"
      }
    }, {
      "data" : {
        "id" : "1250",
        "selected" : false,
        "regular" : "RRM1",
        "shared_name" : "P23921",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1250,
        "name" : "P23921"
      }
    }, {
      "data" : {
        "id" : "1249",
        "selected" : false,
        "regular" : "RRM2",
        "shared_name" : "P31350",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1249,
        "name" : "P31350"
      }
    }, {
      "data" : {
        "id" : "1248",
        "selected" : false,
        "regular" : "PPP1CC",
        "shared_name" : "P36873",
        "Column_2" : "",
        "SUID" : 1248,
        "name" : "P36873"
      }
    }, {
      "data" : {
        "id" : "1247",
        "selected" : false,
        "regular" : "PSMB8",
        "shared_name" : "P28062",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1247,
        "name" : "P28062"
      }
    }, {
      "data" : {
        "id" : "1246",
        "selected" : false,
        "regular" : "PSMA2",
        "shared_name" : "P25787",
        "Column_2" : "",
        "SUID" : 1246,
        "name" : "P25787"
      }
    }, {
      "data" : {
        "id" : "1245",
        "selected" : false,
        "regular" : "LSM1",
        "shared_name" : "O15116",
        "Column_2" : "",
        "SUID" : 1245,
        "name" : "O15116"
      }
    }, {
      "data" : {
        "id" : "1244",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "P35658",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1244,
        "name" : "P35658"
      }
    }, {
      "data" : {
        "id" : "1243",
        "selected" : false,
        "regular" : "NXF1",
        "shared_name" : "Q9UBU9",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1243,
        "name" : "Q9UBU9"
      }
    }, {
      "data" : {
        "id" : "1242",
        "selected" : false,
        "regular" : "G3BP1",
        "shared_name" : "Q13283",
        "Column_2" : "",
        "SUID" : 1242,
        "name" : "Q13283"
      }
    }, {
      "data" : {
        "id" : "1241",
        "selected" : false,
        "regular" : "APC",
        "shared_name" : "P25054",
        "Column_2" : "",
        "SUID" : 1241,
        "name" : "P25054"
      }
    }, {
      "data" : {
        "id" : "1240",
        "selected" : false,
        "regular" : "RFC5",
        "shared_name" : "P40937",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1240,
        "name" : "P40937"
      }
    }, {
      "data" : {
        "id" : "1239",
        "selected" : false,
        "regular" : "MED31",
        "shared_name" : "Q9Y3C7",
        "Column_2" : "",
        "SUID" : 1239,
        "name" : "Q9Y3C7"
      }
    }, {
      "data" : {
        "id" : "1238",
        "selected" : false,
        "regular" : "COPS6",
        "shared_name" : "Q7L5N1",
        "Column_2" : "",
        "SUID" : 1238,
        "name" : "Q7L5N1"
      }
    }, {
      "data" : {
        "id" : "1237",
        "selected" : false,
        "regular" : "EEF1A1",
        "shared_name" : "P68104",
        "Column_2" : "",
        "SUID" : 1237,
        "name" : "P68104"
      }
    }, {
      "data" : {
        "id" : "1236",
        "selected" : false,
        "regular" : "UNC119",
        "shared_name" : "Q13432",
        "Column_2" : "",
        "SUID" : 1236,
        "name" : "Q13432"
      }
    }, {
      "data" : {
        "id" : "1235",
        "selected" : false,
        "regular" : "HDGF",
        "shared_name" : "P51858",
        "Column_2" : "",
        "SUID" : 1235,
        "name" : "P51858"
      }
    }, {
      "data" : {
        "id" : "1234",
        "selected" : false,
        "regular" : "MTHFR",
        "shared_name" : "P42898",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1234,
        "name" : "P42898"
      }
    }, {
      "data" : {
        "id" : "1233",
        "selected" : false,
        "regular" : "LSM8",
        "shared_name" : "O95777",
        "Column_2" : "",
        "SUID" : 1233,
        "name" : "O95777"
      }
    }, {
      "data" : {
        "id" : "1232",
        "selected" : false,
        "regular" : "NHP2L1",
        "shared_name" : "P55769",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1232,
        "name" : "P55769"
      }
    }, {
      "data" : {
        "id" : "1231",
        "selected" : false,
        "regular" : "RBM10",
        "shared_name" : "P98175",
        "Column_2" : "",
        "SUID" : 1231,
        "name" : "P98175"
      }
    }, {
      "data" : {
        "id" : "1230",
        "selected" : false,
        "regular" : "GTF3C1",
        "shared_name" : "Q12789",
        "Column_2" : "",
        "SUID" : 1230,
        "name" : "Q12789"
      }
    }, {
      "data" : {
        "id" : "1229",
        "selected" : false,
        "regular" : "POLA2",
        "shared_name" : "Q14181",
        "Column_2" : "",
        "SUID" : 1229,
        "name" : "Q14181"
      }
    }, {
      "data" : {
        "id" : "1228",
        "selected" : false,
        "regular" : "VCAM1",
        "shared_name" : "P19320",
        "Column_2" : "",
        "SUID" : 1228,
        "name" : "P19320"
      }
    }, {
      "data" : {
        "id" : "1227",
        "selected" : false,
        "regular" : "SNW1",
        "shared_name" : "Q13573",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1227,
        "name" : "Q13573"
      }
    }, {
      "data" : {
        "id" : "1226",
        "selected" : false,
        "regular" : "MAP1LC3B",
        "shared_name" : "Q9GZQ8",
        "Column_2" : "",
        "SUID" : 1226,
        "name" : "Q9GZQ8"
      }
    }, {
      "data" : {
        "id" : "1225",
        "selected" : false,
        "regular" : "SRPK3",
        "shared_name" : "Q9UPE1",
        "Column_2" : "",
        "SUID" : 1225,
        "name" : "Q9UPE1"
      }
    }, {
      "data" : {
        "id" : "1224",
        "selected" : false,
        "regular" : "CKS1B",
        "shared_name" : "P61024",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1224,
        "name" : "P61024"
      }
    }, {
      "data" : {
        "id" : "1223",
        "selected" : false,
        "regular" : "SKP1",
        "shared_name" : "P63208",
        "Column_2" : "",
        "SUID" : 1223,
        "name" : "P63208"
      }
    }, {
      "data" : {
        "id" : "1222",
        "selected" : false,
        "regular" : "IGBP1",
        "shared_name" : "P78318",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1222,
        "name" : "P78318"
      }
    }, {
      "data" : {
        "id" : "1221",
        "selected" : false,
        "regular" : "PPP4C",
        "shared_name" : "P60510",
        "Column_2" : "",
        "SUID" : 1221,
        "name" : "P60510"
      }
    }, {
      "data" : {
        "id" : "1220",
        "selected" : false,
        "regular" : "PPP2CA",
        "shared_name" : "P67775",
        "Column_2" : "",
        "SUID" : 1220,
        "name" : "P67775"
      }
    }, {
      "data" : {
        "id" : "1219",
        "selected" : false,
        "regular" : "PPP2CB",
        "shared_name" : "P62714",
        "Column_2" : "",
        "SUID" : 1219,
        "name" : "P62714"
      }
    }, {
      "data" : {
        "id" : "1218",
        "selected" : false,
        "regular" : "RAE1",
        "shared_name" : "P78406",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1218,
        "name" : "P78406"
      }
    }, {
      "data" : {
        "id" : "1217",
        "selected" : false,
        "regular" : "USP7",
        "shared_name" : "Q93009",
        "Column_2" : "",
        "SUID" : 1217,
        "name" : "Q93009"
      }
    }, {
      "data" : {
        "id" : "1216",
        "selected" : false,
        "regular" : "HNRNPUL1",
        "shared_name" : "Q9BUJ2",
        "Column_2" : "",
        "SUID" : 1216,
        "name" : "Q9BUJ2"
      }
    }, {
      "data" : {
        "id" : "1215",
        "selected" : false,
        "regular" : "EEF2K",
        "shared_name" : "O00418",
        "Column_2" : "",
        "SUID" : 1215,
        "name" : "O00418"
      }
    }, {
      "data" : {
        "id" : "1214",
        "selected" : false,
        "regular" : "HDAC2",
        "shared_name" : "Q92769",
        "Column_2" : "",
        "SUID" : 1214,
        "name" : "Q92769"
      }
    }, {
      "data" : {
        "id" : "1213",
        "selected" : false,
        "regular" : "NOTCH1",
        "shared_name" : "P46531",
        "Column_2" : "",
        "SUID" : 1213,
        "name" : "P46531"
      }
    }, {
      "data" : {
        "id" : "1212",
        "selected" : false,
        "regular" : "SMAD2",
        "shared_name" : "Q15796",
        "Column_2" : "",
        "SUID" : 1212,
        "name" : "Q15796"
      }
    }, {
      "data" : {
        "id" : "1211",
        "selected" : false,
        "regular" : "SMAD3",
        "shared_name" : "P84022",
        "Column_2" : "",
        "SUID" : 1211,
        "name" : "P84022"
      }
    }, {
      "data" : {
        "id" : "1210",
        "selected" : false,
        "regular" : "NCOR1",
        "shared_name" : "O75376",
        "Column_2" : "",
        "SUID" : 1210,
        "name" : "O75376"
      }
    }, {
      "data" : {
        "id" : "1209",
        "selected" : false,
        "regular" : "EP300",
        "shared_name" : "Q09472",
        "Column_2" : "",
        "SUID" : 1209,
        "name" : "Q09472"
      }
    }, {
      "data" : {
        "id" : "1208",
        "selected" : false,
        "regular" : "PRPF8",
        "shared_name" : "Q6P2Q9",
        "Column_2" : "",
        "SUID" : 1208,
        "name" : "Q6P2Q9"
      }
    }, {
      "data" : {
        "id" : "1207",
        "selected" : false,
        "regular" : "CDC5L",
        "shared_name" : "Q99459",
        "Column_2" : "",
        "SUID" : 1207,
        "name" : "Q99459"
      }
    }, {
      "data" : {
        "id" : "1206",
        "selected" : false,
        "regular" : "EEF1G",
        "shared_name" : "P26641",
        "Column_2" : "",
        "SUID" : 1206,
        "name" : "P26641"
      }
    }, {
      "data" : {
        "id" : "1205",
        "selected" : false,
        "regular" : "MAPK6",
        "shared_name" : "Q16659",
        "Column_2" : "",
        "SUID" : 1205,
        "name" : "Q16659"
      }
    }, {
      "data" : {
        "id" : "1204",
        "selected" : false,
        "regular" : "PABPC1",
        "shared_name" : "P11940",
        "Column_2" : "",
        "SUID" : 1204,
        "name" : "P11940"
      }
    }, {
      "data" : {
        "id" : "1203",
        "selected" : false,
        "regular" : "RAD21",
        "shared_name" : "O60216",
        "Column_2" : "",
        "SUID" : 1203,
        "name" : "O60216"
      }
    }, {
      "data" : {
        "id" : "1202",
        "selected" : false,
        "regular" : "EIF4A3",
        "shared_name" : "P38919",
        "Column_2" : "",
        "SUID" : 1202,
        "name" : "P38919"
      }
    }, {
      "data" : {
        "id" : "1201",
        "selected" : false,
        "regular" : "MAGOH",
        "shared_name" : "P61326",
        "Column_2" : "",
        "SUID" : 1201,
        "name" : "P61326"
      }
    }, {
      "data" : {
        "id" : "1200",
        "selected" : false,
        "regular" : "SART1",
        "shared_name" : "O43290",
        "Column_2" : "",
        "SUID" : 1200,
        "name" : "O43290"
      }
    }, {
      "data" : {
        "id" : "1199",
        "selected" : false,
        "regular" : "CTNNBL1",
        "shared_name" : "Q8WYA6",
        "Column_2" : "",
        "SUID" : 1199,
        "name" : "Q8WYA6"
      }
    }, {
      "data" : {
        "id" : "1198",
        "selected" : false,
        "regular" : "SNIP1",
        "shared_name" : "Q8TAD8",
        "Column_2" : "",
        "SUID" : 1198,
        "name" : "Q8TAD8"
      }
    }, {
      "data" : {
        "id" : "1197",
        "selected" : false,
        "regular" : "MFAP1",
        "shared_name" : "P55081",
        "Column_2" : "",
        "SUID" : 1197,
        "name" : "P55081"
      }
    }, {
      "data" : {
        "id" : "1196",
        "selected" : false,
        "regular" : "HDAC11",
        "shared_name" : "Q96DB2",
        "Column_2" : "",
        "SUID" : 1196,
        "name" : "Q96DB2"
      }
    }, {
      "data" : {
        "id" : "1195",
        "selected" : false,
        "regular" : "PPP2R5D",
        "shared_name" : "Q14738",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1195,
        "name" : "Q14738"
      }
    }, {
      "data" : {
        "id" : "1194",
        "selected" : false,
        "regular" : "PPP2R1A",
        "shared_name" : "P30153",
        "Column_2" : "",
        "SUID" : 1194,
        "name" : "P30153"
      }
    }, {
      "data" : {
        "id" : "1193",
        "selected" : false,
        "regular" : "YWHAB",
        "shared_name" : "P31946",
        "Column_2" : "",
        "SUID" : 1193,
        "name" : "P31946"
      }
    }, {
      "data" : {
        "id" : "1192",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "Q16875",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1192,
        "name" : "Q16875"
      }
    }, {
      "data" : {
        "id" : "1191",
        "selected" : false,
        "regular" : "ARRB1",
        "shared_name" : "P49407",
        "Column_2" : "",
        "SUID" : 1191,
        "name" : "P49407"
      }
    }, {
      "data" : {
        "id" : "1190",
        "selected" : false,
        "regular" : "ARRB2",
        "shared_name" : "P32121",
        "Column_2" : "",
        "SUID" : 1190,
        "name" : "P32121"
      }
    }, {
      "data" : {
        "id" : "1189",
        "selected" : false,
        "regular" : "RARS2",
        "shared_name" : "Q5T160",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1189,
        "name" : "Q5T160"
      }
    }, {
      "data" : {
        "id" : "1188",
        "selected" : false,
        "regular" : "PHLDA3",
        "shared_name" : "Q9Y5J5",
        "Column_2" : "",
        "SUID" : 1188,
        "name" : "Q9Y5J5"
      }
    }, {
      "data" : {
        "id" : "1187",
        "selected" : false,
        "regular" : "STXBP5",
        "shared_name" : "Q5T5C0",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1187,
        "name" : "Q5T5C0"
      }
    }, {
      "data" : {
        "id" : "1186",
        "selected" : false,
        "regular" : "MRPL2",
        "shared_name" : "Q5T653",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1186,
        "name" : "Q5T653"
      }
    }, {
      "data" : {
        "id" : "1185",
        "selected" : false,
        "regular" : "ICT1",
        "shared_name" : "Q14197",
        "Column_2" : "",
        "SUID" : 1185,
        "name" : "Q14197"
      }
    }, {
      "data" : {
        "id" : "1184",
        "selected" : false,
        "regular" : "MCM10",
        "shared_name" : "Q7L590",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1184,
        "name" : "Q7L590"
      }
    }, {
      "data" : {
        "id" : "1183",
        "selected" : false,
        "regular" : "KRT15",
        "shared_name" : "P19012",
        "Column_2" : "",
        "SUID" : 1183,
        "name" : "P19012"
      }
    }, {
      "data" : {
        "id" : "1182",
        "selected" : false,
        "regular" : "CCDC85B",
        "shared_name" : "Q15834",
        "Column_2" : "",
        "SUID" : 1182,
        "name" : "Q15834"
      }
    }, {
      "data" : {
        "id" : "1181",
        "selected" : false,
        "regular" : "CALCOCO2",
        "shared_name" : "Q13137",
        "Column_2" : "",
        "SUID" : 1181,
        "name" : "Q13137"
      }
    }, {
      "data" : {
        "id" : "1180",
        "selected" : false,
        "regular" : "DPPA2",
        "shared_name" : "Q7Z7J5",
        "Column_2" : "",
        "SUID" : 1180,
        "name" : "Q7Z7J5"
      }
    }, {
      "data" : {
        "id" : "1179",
        "selected" : false,
        "regular" : "MCM6",
        "shared_name" : "Q14566",
        "Column_2" : "MitoCheck",
        "SUID" : 1179,
        "name" : "Q14566"
      }
    }, {
      "data" : {
        "id" : "1178",
        "selected" : false,
        "regular" : "MCM7",
        "shared_name" : "P33993",
        "Column_2" : "",
        "SUID" : 1178,
        "name" : "P33993"
      }
    }, {
      "data" : {
        "id" : "1177",
        "selected" : false,
        "regular" : "ORC4",
        "shared_name" : "O43929",
        "Column_2" : "",
        "SUID" : 1177,
        "name" : "O43929"
      }
    }, {
      "data" : {
        "id" : "1176",
        "selected" : false,
        "regular" : "MCM2",
        "shared_name" : "P49736",
        "Column_2" : "",
        "SUID" : 1176,
        "name" : "P49736"
      }
    }, {
      "data" : {
        "id" : "1175",
        "selected" : false,
        "regular" : "MCM3",
        "shared_name" : "P25205",
        "Column_2" : "",
        "SUID" : 1175,
        "name" : "P25205"
      }
    }, {
      "data" : {
        "id" : "1174",
        "selected" : false,
        "regular" : "CDK6",
        "shared_name" : "Q00534",
        "Column_2" : "",
        "SUID" : 1174,
        "name" : "Q00534"
      }
    }, {
      "data" : {
        "id" : "1173",
        "selected" : false,
        "regular" : "CDKN2A",
        "shared_name" : "P42771",
        "Column_2" : "",
        "SUID" : 1173,
        "name" : "P42771"
      }
    }, {
      "data" : {
        "id" : "1172",
        "selected" : false,
        "regular" : "DDX27",
        "shared_name" : "Q96GQ7",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1172,
        "name" : "Q96GQ7"
      }
    }, {
      "data" : {
        "id" : "1171",
        "selected" : false,
        "regular" : "LYAR",
        "shared_name" : "Q9NX58",
        "Column_2" : "",
        "SUID" : 1171,
        "name" : "Q9NX58"
      }
    }, {
      "data" : {
        "id" : "1170",
        "selected" : false,
        "regular" : "YWHAG",
        "shared_name" : "P61981",
        "Column_2" : "",
        "SUID" : 1170,
        "name" : "P61981"
      }
    }, {
      "data" : {
        "id" : "1169",
        "selected" : false,
        "regular" : "ESR1",
        "shared_name" : "P03372",
        "Column_2" : "",
        "SUID" : 1169,
        "name" : "P03372"
      }
    }, {
      "data" : {
        "id" : "1168",
        "selected" : false,
        "regular" : "UBQLN4",
        "shared_name" : "Q9NRR5",
        "Column_2" : "",
        "SUID" : 1168,
        "name" : "Q9NRR5"
      }
    }, {
      "data" : {
        "id" : "1167",
        "selected" : false,
        "regular" : "SRSF1",
        "shared_name" : "Q07955",
        "Column_2" : "",
        "SUID" : 1167,
        "name" : "Q07955"
      }
    }, {
      "data" : {
        "id" : "1166",
        "selected" : false,
        "regular" : "RNPS1",
        "shared_name" : "Q15287",
        "Column_2" : "",
        "SUID" : 1166,
        "name" : "Q15287"
      }
    }, {
      "data" : {
        "id" : "1165",
        "selected" : false,
        "regular" : "DDX19B",
        "shared_name" : "Q9UMR2",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1165,
        "name" : "Q9UMR2"
      }
    }, {
      "data" : {
        "id" : "1164",
        "selected" : false,
        "regular" : "SCAF8",
        "shared_name" : "Q9UPN6",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1164,
        "name" : "Q9UPN6"
      }
    }, {
      "data" : {
        "id" : "1163",
        "selected" : false,
        "regular" : "LSM4",
        "shared_name" : "Q9Y4Z0",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1163,
        "name" : "Q9Y4Z0"
      }
    }, {
      "data" : {
        "id" : "1162",
        "selected" : false,
        "regular" : "SNRPE",
        "shared_name" : "P62304",
        "Column_2" : "",
        "SUID" : 1162,
        "name" : "P62304"
      }
    }, {
      "data" : {
        "id" : "1161",
        "selected" : false,
        "regular" : "PRPF4",
        "shared_name" : "O43172",
        "Column_2" : "",
        "SUID" : 1161,
        "name" : "O43172"
      }
    }, {
      "data" : {
        "id" : "1160",
        "selected" : false,
        "regular" : "TOE1",
        "shared_name" : "Q96GM8",
        "Column_2" : "",
        "SUID" : 1160,
        "name" : "Q96GM8"
      }
    }, {
      "data" : {
        "id" : "1159",
        "selected" : false,
        "regular" : "RHOXF2",
        "shared_name" : "Q9BQY4",
        "Column_2" : "",
        "SUID" : 1159,
        "name" : "Q9BQY4"
      }
    }, {
      "data" : {
        "id" : "1158",
        "selected" : false,
        "regular" : "ABCB11",
        "shared_name" : "O95342",
        "Column_2" : "MitoCheck",
        "SUID" : 1158,
        "name" : "O95342"
      }
    }, {
      "data" : {
        "id" : "1157",
        "selected" : false,
        "regular" : "NR4A1",
        "shared_name" : "P22736",
        "Column_2" : "",
        "SUID" : 1157,
        "name" : "P22736"
      }
    }, {
      "data" : {
        "id" : "1156",
        "selected" : false,
        "regular" : "ABCG2",
        "shared_name" : "Q9UNQ0",
        "Column_2" : "MitoCheck",
        "SUID" : 1156,
        "name" : "Q9UNQ0"
      }
    }, {
      "data" : {
        "id" : "1155",
        "selected" : false,
        "regular" : "UBC",
        "shared_name" : "P0CG48",
        "Column_2" : "",
        "SUID" : 1155,
        "name" : "P0CG48"
      }
    }, {
      "data" : {
        "id" : "1154",
        "selected" : false,
        "regular" : "AHSA1",
        "shared_name" : "O95433",
        "Column_2" : "MitoCheck",
        "SUID" : 1154,
        "name" : "O95433"
      }
    }, {
      "data" : {
        "id" : "1153",
        "selected" : false,
        "regular" : "HSP90AA1",
        "shared_name" : "P07900",
        "Column_2" : "",
        "SUID" : 1153,
        "name" : "P07900"
      }
    }, {
      "data" : {
        "id" : "1152",
        "selected" : false,
        "regular" : "EGFR",
        "shared_name" : "P00533",
        "Column_2" : "",
        "SUID" : 1152,
        "name" : "P00533"
      }
    }, {
      "data" : {
        "id" : "1151",
        "selected" : false,
        "regular" : "CFTR",
        "shared_name" : "P13569",
        "Column_2" : "",
        "SUID" : 1151,
        "name" : "P13569"
      }
    }, {
      "data" : {
        "id" : "1150",
        "selected" : false,
        "regular" : "HSP90AB1",
        "shared_name" : "P08238",
        "Column_2" : "",
        "SUID" : 1150,
        "name" : "P08238"
      }
    }, {
      "data" : {
        "id" : "1149",
        "selected" : false,
        "regular" : "ATP9A",
        "shared_name" : "O75110",
        "Column_2" : "MitoCheck",
        "SUID" : 1149,
        "name" : "O75110"
      }
    }, {
      "data" : {
        "id" : "1148",
        "selected" : false,
        "regular" : "VSTM4",
        "shared_name" : "Q8IW00",
        "Column_2" : "MitoCheck",
        "SUID" : 1148,
        "name" : "Q8IW00"
      }
    }, {
      "data" : {
        "id" : "1147",
        "selected" : false,
        "regular" : "PAGR1",
        "shared_name" : "Q9BTK6",
        "Column_2" : "MitoCheck",
        "SUID" : 1147,
        "name" : "Q9BTK6"
      }
    }, {
      "data" : {
        "id" : "1146",
        "selected" : false,
        "regular" : "SLX1A",
        "shared_name" : "Q9BQ83",
        "Column_2" : "",
        "SUID" : 1146,
        "name" : "Q9BQ83"
      }
    }, {
      "data" : {
        "id" : "1145",
        "selected" : false,
        "regular" : "WDR5",
        "shared_name" : "P61964",
        "Column_2" : "",
        "SUID" : 1145,
        "name" : "P61964"
      }
    }, {
      "data" : {
        "id" : "1144",
        "selected" : false,
        "regular" : "NCOA1",
        "shared_name" : "Q15788",
        "Column_2" : "",
        "SUID" : 1144,
        "name" : "Q15788"
      }
    }, {
      "data" : {
        "id" : "1143",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "Q68CL5",
        "Column_2" : "MitoCheck",
        "SUID" : 1143,
        "name" : "Q68CL5"
      }
    }, {
      "data" : {
        "id" : "1142",
        "selected" : false,
        "regular" : "EWSR1",
        "shared_name" : "Q01844",
        "Column_2" : "",
        "SUID" : 1142,
        "name" : "Q01844"
      }
    }, {
      "data" : {
        "id" : "1141",
        "selected" : false,
        "regular" : "SYNE4",
        "shared_name" : "Q8N205",
        "Column_2" : "MitoCheck",
        "SUID" : 1141,
        "name" : "Q8N205"
      }
    }, {
      "data" : {
        "id" : "1140",
        "selected" : false,
        "regular" : "GSK3B",
        "shared_name" : "P49841",
        "Column_2" : "",
        "SUID" : 1140,
        "name" : "P49841"
      }
    }, {
      "data" : {
        "id" : "1139",
        "selected" : false,
        "regular" : "CSNK2B",
        "shared_name" : "P67870",
        "Column_2" : "",
        "SUID" : 1139,
        "name" : "P67870"
      }
    }, {
      "data" : {
        "id" : "1138",
        "selected" : false,
        "regular" : "PRR14L",
        "shared_name" : "Q5THK1",
        "Column_2" : "MitoCheck",
        "SUID" : 1138,
        "name" : "Q5THK1"
      }
    }, {
      "data" : {
        "id" : "1137",
        "selected" : false,
        "regular" : "CCDC126",
        "shared_name" : "Q96EE4",
        "Column_2" : "MitoCheck",
        "SUID" : 1137,
        "name" : "Q96EE4"
      }
    }, {
      "data" : {
        "id" : "1136",
        "selected" : false,
        "regular" : "HTT",
        "shared_name" : "P42858",
        "Column_2" : "",
        "SUID" : 1136,
        "name" : "P42858"
      }
    }, {
      "data" : {
        "id" : "1135",
        "selected" : false,
        "regular" : "CDYL",
        "shared_name" : "Q9Y232",
        "Column_2" : "MitoCheck",
        "SUID" : 1135,
        "name" : "Q9Y232"
      }
    }, {
      "data" : {
        "id" : "1134",
        "selected" : false,
        "regular" : "HDAC1",
        "shared_name" : "Q13547",
        "Column_2" : "",
        "SUID" : 1134,
        "name" : "Q13547"
      }
    }, {
      "data" : {
        "id" : "1133",
        "selected" : false,
        "regular" : "RBBP4",
        "shared_name" : "Q09028",
        "Column_2" : "",
        "SUID" : 1133,
        "name" : "Q09028"
      }
    }, {
      "data" : {
        "id" : "1132",
        "selected" : false,
        "regular" : "CECR5",
        "shared_name" : "Q9BXW7",
        "Column_2" : "MitoCheck",
        "SUID" : 1132,
        "name" : "Q9BXW7"
      }
    }, {
      "data" : {
        "id" : "1131",
        "selected" : false,
        "regular" : "CLIC4",
        "shared_name" : "Q9Y696",
        "Column_2" : "MitoCheck",
        "SUID" : 1131,
        "name" : "Q9Y696"
      }
    }, {
      "data" : {
        "id" : "1130",
        "selected" : false,
        "regular" : "REL",
        "shared_name" : "Q04864",
        "Column_2" : "",
        "SUID" : 1130,
        "name" : "Q04864"
      }
    }, {
      "data" : {
        "id" : "1129",
        "selected" : false,
        "regular" : "CLNS1A",
        "shared_name" : "P54105",
        "Column_2" : "MitoCheck",
        "SUID" : 1129,
        "name" : "P54105"
      }
    }, {
      "data" : {
        "id" : "1128",
        "selected" : false,
        "regular" : "SNRPD1",
        "shared_name" : "P62314",
        "Column_2" : "",
        "SUID" : 1128,
        "name" : "P62314"
      }
    }, {
      "data" : {
        "id" : "1127",
        "selected" : false,
        "regular" : "SNRPB",
        "shared_name" : "P14678",
        "Column_2" : "",
        "SUID" : 1127,
        "name" : "P14678"
      }
    }, {
      "data" : {
        "id" : "1126",
        "selected" : false,
        "regular" : "SNRPD2",
        "shared_name" : "P62316",
        "Column_2" : "",
        "SUID" : 1126,
        "name" : "P62316"
      }
    }, {
      "data" : {
        "id" : "1125",
        "selected" : false,
        "regular" : "SNRPF",
        "shared_name" : "P62306",
        "Column_2" : "",
        "SUID" : 1125,
        "name" : "P62306"
      }
    }, {
      "data" : {
        "id" : "1124",
        "selected" : false,
        "regular" : "CTNNB1",
        "shared_name" : "P35222",
        "Column_2" : "MitoCheck",
        "SUID" : 1124,
        "name" : "P35222"
      }
    }, {
      "data" : {
        "id" : "1123",
        "selected" : false,
        "regular" : "AR",
        "shared_name" : "P10275",
        "Column_2" : "",
        "SUID" : 1123,
        "name" : "P10275"
      }
    }, {
      "data" : {
        "id" : "1122",
        "selected" : false,
        "regular" : "TCF7L2",
        "shared_name" : "Q9NQB0",
        "Column_2" : "",
        "SUID" : 1122,
        "name" : "Q9NQB0"
      }
    }, {
      "data" : {
        "id" : "1121",
        "selected" : false,
        "regular" : "BTRC",
        "shared_name" : "Q9Y297",
        "Column_2" : "",
        "SUID" : 1121,
        "name" : "Q9Y297"
      }
    }, {
      "data" : {
        "id" : "1120",
        "selected" : false,
        "regular" : "CUL1",
        "shared_name" : "Q13616",
        "Column_2" : "",
        "SUID" : 1120,
        "name" : "Q13616"
      }
    }, {
      "data" : {
        "id" : "1119",
        "selected" : false,
        "regular" : "NFKB1",
        "shared_name" : "P19838",
        "Column_2" : "MitoCheck",
        "SUID" : 1119,
        "name" : "P19838"
      }
    }, {
      "data" : {
        "id" : "1118",
        "selected" : false,
        "regular" : "CDC73",
        "shared_name" : "Q6P1J9",
        "Column_2" : "",
        "SUID" : 1118,
        "name" : "Q6P1J9"
      }
    }, {
      "data" : {
        "id" : "1117",
        "selected" : false,
        "regular" : "YWHAZ",
        "shared_name" : "P63104",
        "Column_2" : "",
        "SUID" : 1117,
        "name" : "P63104"
      }
    }, {
      "data" : {
        "id" : "1116",
        "selected" : false,
        "regular" : "AMOT",
        "shared_name" : "Q4VCS5",
        "Column_2" : "",
        "SUID" : 1116,
        "name" : "Q4VCS5"
      }
    }, {
      "data" : {
        "id" : "1115",
        "selected" : false,
        "regular" : "CUEDC2",
        "shared_name" : "Q9H467",
        "Column_2" : "MitoCheck",
        "SUID" : 1115,
        "name" : "Q9H467"
      }
    }, {
      "data" : {
        "id" : "1114",
        "selected" : false,
        "regular" : "CXXC1",
        "shared_name" : "Q9P0U4",
        "Column_2" : "MitoCheck",
        "SUID" : 1114,
        "name" : "Q9P0U4"
      }
    }, {
      "data" : {
        "id" : "1113",
        "selected" : false,
        "regular" : "PPP1CA",
        "shared_name" : "P62136",
        "Column_2" : "",
        "SUID" : 1113,
        "name" : "P62136"
      }
    }, {
      "data" : {
        "id" : "1112",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "Q6IQ26",
        "Column_2" : "MitoCheck",
        "SUID" : 1112,
        "name" : "Q6IQ26"
      }
    }, {
      "data" : {
        "id" : "1111",
        "selected" : false,
        "regular" : "DFNA5",
        "shared_name" : "O60443",
        "Column_2" : "MitoCheck",
        "SUID" : 1111,
        "name" : "O60443"
      }
    }, {
      "data" : {
        "id" : "1110",
        "selected" : false,
        "regular" : "PTN",
        "shared_name" : "P21246",
        "Column_2" : "",
        "SUID" : 1110,
        "name" : "P21246"
      }
    }, {
      "data" : {
        "id" : "1109",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "Q99615",
        "Column_2" : "MitoCheck",
        "SUID" : 1109,
        "name" : "Q99615"
      }
    }, {
      "data" : {
        "id" : "1108",
        "selected" : false,
        "regular" : "SMAD9",
        "shared_name" : "O15198",
        "Column_2" : "",
        "SUID" : 1108,
        "name" : "O15198"
      }
    }, {
      "data" : {
        "id" : "1107",
        "selected" : false,
        "regular" : "ERC1",
        "shared_name" : "Q8IUD2",
        "Column_2" : "MitoCheck",
        "SUID" : 1107,
        "name" : "Q8IUD2"
      }
    }, {
      "data" : {
        "id" : "1106",
        "selected" : false,
        "regular" : "KBTBD7",
        "shared_name" : "Q8WVZ9",
        "Column_2" : "",
        "SUID" : 1106,
        "name" : "Q8WVZ9"
      }
    }, {
      "data" : {
        "id" : "1105",
        "selected" : false,
        "regular" : "FBXO5",
        "shared_name" : "Q9UKT4",
        "Column_2" : "MitoCheck",
        "SUID" : 1105,
        "name" : "Q9UKT4"
      }
    }, {
      "data" : {
        "id" : "1104",
        "selected" : false,
        "regular" : "FBXO6",
        "shared_name" : "Q9NRD1",
        "Column_2" : "MitoCheck",
        "SUID" : 1104,
        "name" : "Q9NRD1"
      }
    }, {
      "data" : {
        "id" : "1103",
        "selected" : false,
        "regular" : "FGD5",
        "shared_name" : "Q6ZNL6",
        "Column_2" : "MitoCheck",
        "SUID" : 1103,
        "name" : "Q6ZNL6"
      }
    }, {
      "data" : {
        "id" : "1102",
        "selected" : false,
        "regular" : "SUV39H1",
        "shared_name" : "O43463",
        "Column_2" : "",
        "SUID" : 1102,
        "name" : "O43463"
      }
    }, {
      "data" : {
        "id" : "1101",
        "selected" : false,
        "regular" : "JMJD6",
        "shared_name" : "Q6NYC1",
        "Column_2" : "",
        "SUID" : 1101,
        "name" : "Q6NYC1"
      }
    }, {
      "data" : {
        "id" : "1100",
        "selected" : false,
        "regular" : "FGFR3",
        "shared_name" : "P22607",
        "Column_2" : "MitoCheck",
        "SUID" : 1100,
        "name" : "P22607"
      }
    }, {
      "data" : {
        "id" : "1099",
        "selected" : false,
        "regular" : "KRT8",
        "shared_name" : "P05787",
        "Column_2" : "",
        "SUID" : 1099,
        "name" : "P05787"
      }
    }, {
      "data" : {
        "id" : "1098",
        "selected" : false,
        "regular" : "SLC25A6",
        "shared_name" : "P12236",
        "Column_2" : "",
        "SUID" : 1098,
        "name" : "P12236"
      }
    }, {
      "data" : {
        "id" : "1097",
        "selected" : false,
        "regular" : "FLNC",
        "shared_name" : "Q14315",
        "Column_2" : "MitoCheck",
        "SUID" : 1097,
        "name" : "Q14315"
      }
    }, {
      "data" : {
        "id" : "1096",
        "selected" : false,
        "regular" : "IQCB1",
        "shared_name" : "Q15051",
        "Column_2" : "",
        "SUID" : 1096,
        "name" : "Q15051"
      }
    }, {
      "data" : {
        "id" : "1095",
        "selected" : false,
        "regular" : "GAS8",
        "shared_name" : "O95995",
        "Column_2" : "MitoCheck",
        "SUID" : 1095,
        "name" : "O95995"
      }
    }, {
      "data" : {
        "id" : "1094",
        "selected" : false,
        "regular" : "GP2",
        "shared_name" : "P55259",
        "Column_2" : "MitoCheck",
        "SUID" : 1094,
        "name" : "P55259"
      }
    }, {
      "data" : {
        "id" : "1093",
        "selected" : false,
        "regular" : "TSSK3",
        "shared_name" : "Q96PN8",
        "Column_2" : "MitoCheck",
        "SUID" : 1093,
        "name" : "Q96PN8"
      }
    }, {
      "data" : {
        "id" : "1092",
        "selected" : false,
        "regular" : "GPBP1L1",
        "shared_name" : "Q9HC44",
        "Column_2" : "MitoCheck",
        "SUID" : 1092,
        "name" : "Q9HC44"
      }
    }, {
      "data" : {
        "id" : "1091",
        "selected" : false,
        "regular" : "PLEKHF2",
        "shared_name" : "Q9H8W4",
        "Column_2" : "",
        "SUID" : 1091,
        "name" : "Q9H8W4"
      }
    }, {
      "data" : {
        "id" : "1090",
        "selected" : false,
        "regular" : "GSTA4",
        "shared_name" : "O15217",
        "Column_2" : "MitoCheck",
        "SUID" : 1090,
        "name" : "O15217"
      }
    }, {
      "data" : {
        "id" : "1089",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "O00178",
        "Column_2" : "MitoCheck",
        "SUID" : 1089,
        "name" : "O00178"
      }
    }, {
      "data" : {
        "id" : "1088",
        "selected" : false,
        "regular" : "JARID2",
        "shared_name" : "Q92833",
        "Column_2" : "MitoCheck",
        "SUID" : 1088,
        "name" : "Q92833"
      }
    }, {
      "data" : {
        "id" : "1087",
        "selected" : false,
        "regular" : "ALB",
        "shared_name" : "P02768",
        "Column_2" : "",
        "SUID" : 1087,
        "name" : "P02768"
      }
    }, {
      "data" : {
        "id" : "1086",
        "selected" : false,
        "regular" : "KCTD13",
        "shared_name" : "Q8WZ19",
        "Column_2" : "MitoCheck",
        "SUID" : 1086,
        "name" : "Q8WZ19"
      }
    }, {
      "data" : {
        "id" : "1085",
        "selected" : false,
        "regular" : "LNX1",
        "shared_name" : "Q8TBB1",
        "Column_2" : "",
        "SUID" : 1085,
        "name" : "Q8TBB1"
      }
    }, {
      "data" : {
        "id" : "1084",
        "selected" : false,
        "regular" : "MTUS2",
        "shared_name" : "Q5JR59",
        "Column_2" : "MitoCheck",
        "SUID" : 1084,
        "name" : "Q5JR59"
      }
    }, {
      "data" : {
        "id" : "1083",
        "selected" : false,
        "regular" : "ZNF655",
        "shared_name" : "Q8N720",
        "Column_2" : "",
        "SUID" : 1083,
        "name" : "Q8N720"
      }
    }, {
      "data" : {
        "id" : "1082",
        "selected" : false,
        "regular" : "PSMA1",
        "shared_name" : "P25786",
        "Column_2" : "",
        "SUID" : 1082,
        "name" : "P25786"
      }
    }, {
      "data" : {
        "id" : "1081",
        "selected" : false,
        "regular" : "KNDC1",
        "shared_name" : "Q76NI1",
        "Column_2" : "MitoCheck",
        "SUID" : 1081,
        "name" : "Q76NI1"
      }
    }, {
      "data" : {
        "id" : "1080",
        "selected" : false,
        "regular" : "KRT10",
        "shared_name" : "P13645",
        "Column_2" : "MitoCheck",
        "SUID" : 1080,
        "name" : "P13645"
      }
    }, {
      "data" : {
        "id" : "1079",
        "selected" : false,
        "regular" : "KRT18",
        "shared_name" : "P05783",
        "Column_2" : "MitoCheck",
        "SUID" : 1079,
        "name" : "P05783"
      }
    }, {
      "data" : {
        "id" : "1078",
        "selected" : false,
        "regular" : "NME7",
        "shared_name" : "Q9Y5B8",
        "Column_2" : "",
        "SUID" : 1078,
        "name" : "Q9Y5B8"
      }
    }, {
      "data" : {
        "id" : "1077",
        "selected" : false,
        "regular" : "YWHAQ",
        "shared_name" : "P27348",
        "Column_2" : "",
        "SUID" : 1077,
        "name" : "P27348"
      }
    }, {
      "data" : {
        "id" : "1076",
        "selected" : false,
        "regular" : "USP32",
        "shared_name" : "Q8NFA0",
        "Column_2" : "",
        "SUID" : 1076,
        "name" : "Q8NFA0"
      }
    }, {
      "data" : {
        "id" : "1075",
        "selected" : false,
        "regular" : "FRAT1",
        "shared_name" : "Q92837",
        "Column_2" : "",
        "SUID" : 1075,
        "name" : "Q92837"
      }
    }, {
      "data" : {
        "id" : "1074",
        "selected" : false,
        "regular" : "PIAS4",
        "shared_name" : "Q8N2W9",
        "Column_2" : "",
        "SUID" : 1074,
        "name" : "Q8N2W9"
      }
    }, {
      "data" : {
        "id" : "1073",
        "selected" : false,
        "regular" : "GIT2",
        "shared_name" : "Q14161",
        "Column_2" : "",
        "SUID" : 1073,
        "name" : "Q14161"
      }
    }, {
      "data" : {
        "id" : "1072",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "Q16363",
        "Column_2" : "MitoCheck",
        "SUID" : 1072,
        "name" : "Q16363"
      }
    }, {
      "data" : {
        "id" : "1071",
        "selected" : false,
        "regular" : "TP53",
        "shared_name" : "P04637",
        "Column_2" : "",
        "SUID" : 1071,
        "name" : "P04637"
      }
    }, {
      "data" : {
        "id" : "1070",
        "selected" : false,
        "regular" : "LEMD3",
        "shared_name" : "Q9Y2U8",
        "Column_2" : "MitoCheck",
        "SUID" : 1070,
        "name" : "Q9Y2U8"
      }
    }, {
      "data" : {
        "id" : "1069",
        "selected" : false,
        "regular" : "SMAD1",
        "shared_name" : "Q15797",
        "Column_2" : "",
        "SUID" : 1069,
        "name" : "Q15797"
      }
    }, {
      "data" : {
        "id" : "1068",
        "selected" : false,
        "regular" : "LRRFIP2",
        "shared_name" : "Q9Y608",
        "Column_2" : "MitoCheck",
        "SUID" : 1068,
        "name" : "Q9Y608"
      }
    }, {
      "data" : {
        "id" : "1067",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "O95819",
        "Column_2" : "MitoCheck",
        "SUID" : 1067,
        "name" : "O95819"
      }
    }, {
      "data" : {
        "id" : "1066",
        "selected" : false,
        "regular" : "MARCH5",
        "shared_name" : "Q9NX47",
        "Column_2" : "MitoCheck",
        "SUID" : 1066,
        "name" : "Q9NX47"
      }
    }, {
      "data" : {
        "id" : "1065",
        "selected" : false,
        "regular" : "UBE2N",
        "shared_name" : "P61088",
        "Column_2" : "",
        "SUID" : 1065,
        "name" : "P61088"
      }
    }, {
      "data" : {
        "id" : "1064",
        "selected" : false,
        "regular" : "UBE2W",
        "shared_name" : "Q96B02",
        "Column_2" : "",
        "SUID" : 1064,
        "name" : "Q96B02"
      }
    }, {
      "data" : {
        "id" : "1063",
        "selected" : false,
        "regular" : "SMC1A",
        "shared_name" : "Q14683",
        "Column_2" : "",
        "SUID" : 1063,
        "name" : "Q14683"
      }
    }, {
      "data" : {
        "id" : "1062",
        "selected" : false,
        "regular" : "MEAF6",
        "shared_name" : "Q9HAF1",
        "Column_2" : "MitoCheck",
        "SUID" : 1062,
        "name" : "Q9HAF1"
      }
    }, {
      "data" : {
        "id" : "1061",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "P26572",
        "Column_2" : "MitoCheck",
        "SUID" : 1061,
        "name" : "P26572"
      }
    }, {
      "data" : {
        "id" : "1060",
        "selected" : false,
        "regular" : "MMRN1",
        "shared_name" : "Q13201",
        "Column_2" : "MitoCheck",
        "SUID" : 1060,
        "name" : "Q13201"
      }
    }, {
      "data" : {
        "id" : "1059",
        "selected" : false,
        "regular" : "MTA2",
        "shared_name" : "O94776",
        "Column_2" : "MitoCheck",
        "SUID" : 1059,
        "name" : "O94776"
      }
    }, {
      "data" : {
        "id" : "1058",
        "selected" : false,
        "regular" : "APPL2",
        "shared_name" : "Q8NEU8",
        "Column_2" : "",
        "SUID" : 1058,
        "name" : "Q8NEU8"
      }
    }, {
      "data" : {
        "id" : "1057",
        "selected" : false,
        "regular" : "NCOA4",
        "shared_name" : "Q13772",
        "Column_2" : "MitoCheck",
        "SUID" : 1057,
        "name" : "Q13772"
      }
    }, {
      "data" : {
        "id" : "1056",
        "selected" : false,
        "regular" : "AKT1",
        "shared_name" : "P31749",
        "Column_2" : "",
        "SUID" : 1056,
        "name" : "P31749"
      }
    }, {
      "data" : {
        "id" : "1055",
        "selected" : false,
        "regular" : "PML",
        "shared_name" : "P29590",
        "Column_2" : "",
        "SUID" : 1055,
        "name" : "P29590"
      }
    }, {
      "data" : {
        "id" : "1054",
        "selected" : false,
        "regular" : "NR2F2",
        "shared_name" : "P24468",
        "Column_2" : "MitoCheck",
        "SUID" : 1054,
        "name" : "P24468"
      }
    }, {
      "data" : {
        "id" : "1053",
        "selected" : false,
        "regular" : "SETD7",
        "shared_name" : "Q8WTS6",
        "Column_2" : "",
        "SUID" : 1053,
        "name" : "Q8WTS6"
      }
    }, {
      "data" : {
        "id" : "1052",
        "selected" : false,
        "regular" : "PDRG1",
        "shared_name" : "Q9NUG6",
        "Column_2" : "MitoCheck",
        "SUID" : 1052,
        "name" : "Q9NUG6"
      }
    }, {
      "data" : {
        "id" : "1051",
        "selected" : false,
        "regular" : "PLEKHA4",
        "shared_name" : "Q9H4M7",
        "Column_2" : "MitoCheck",
        "SUID" : 1051,
        "name" : "Q9H4M7"
      }
    }, {
      "data" : {
        "id" : "1050",
        "selected" : false,
        "regular" : "PPP1R9A",
        "shared_name" : "Q9ULJ8",
        "Column_2" : "MitoCheck",
        "SUID" : 1050,
        "name" : "Q9ULJ8"
      }
    }, {
      "data" : {
        "id" : "1049",
        "selected" : false,
        "regular" : "WDR48",
        "shared_name" : "Q8TAF3",
        "Column_2" : "",
        "SUID" : 1049,
        "name" : "Q8TAF3"
      }
    }, {
      "data" : {
        "id" : "1048",
        "selected" : false,
        "regular" : "PRPF19",
        "shared_name" : "Q9UMS4",
        "Column_2" : "MitoCheck",
        "SUID" : 1048,
        "name" : "Q9UMS4"
      }
    }, {
      "data" : {
        "id" : "1047",
        "selected" : false,
        "regular" : "PLRG1",
        "shared_name" : "O43660",
        "Column_2" : "",
        "SUID" : 1047,
        "name" : "O43660"
      }
    }, {
      "data" : {
        "id" : "1046",
        "selected" : false,
        "regular" : "SF3A2",
        "shared_name" : "Q15428",
        "Column_2" : "",
        "SUID" : 1046,
        "name" : "Q15428"
      }
    }, {
      "data" : {
        "id" : "1045",
        "selected" : false,
        "regular" : "U2AF1",
        "shared_name" : "Q01081",
        "Column_2" : "MitoCheck",
        "SUID" : 1045,
        "name" : "Q01081"
      }
    }, {
      "data" : {
        "id" : "1044",
        "selected" : false,
        "regular" : "PRSS23",
        "shared_name" : "O95084",
        "Column_2" : "MitoCheck",
        "SUID" : 1044,
        "name" : "O95084"
      }
    }, {
      "data" : {
        "id" : "1043",
        "selected" : false,
        "regular" : "PSMA3",
        "shared_name" : "P25788",
        "Column_2" : "MitoCheck",
        "SUID" : 1043,
        "name" : "P25788"
      }
    }, {
      "data" : {
        "id" : "1042",
        "selected" : false,
        "regular" : "STX11",
        "shared_name" : "O75558",
        "Column_2" : "",
        "SUID" : 1042,
        "name" : "O75558"
      }
    }, {
      "data" : {
        "id" : "1041",
        "selected" : false,
        "regular" : "SRPK2",
        "shared_name" : "P78362",
        "Column_2" : "",
        "SUID" : 1041,
        "name" : "P78362"
      }
    }, {
      "data" : {
        "id" : "1040",
        "selected" : false,
        "regular" : "RAB22A",
        "shared_name" : "Q9UL26",
        "Column_2" : "MitoCheck",
        "SUID" : 1040,
        "name" : "Q9UL26"
      }
    }, {
      "data" : {
        "id" : "1039",
        "selected" : false,
        "regular" : "RARA",
        "shared_name" : "P10276",
        "Column_2" : "MitoCheck",
        "SUID" : 1039,
        "name" : "P10276"
      }
    }, {
      "data" : {
        "id" : "1038",
        "selected" : false,
        "regular" : "RDH11",
        "shared_name" : "Q8TC12",
        "Column_2" : "MitoCheck",
        "SUID" : 1038,
        "name" : "Q8TC12"
      }
    }, {
      "data" : {
        "id" : "1037",
        "selected" : false,
        "regular" : "RNF167",
        "shared_name" : "Q9H6Y7",
        "Column_2" : "MitoCheck",
        "SUID" : 1037,
        "name" : "Q9H6Y7"
      }
    }, {
      "data" : {
        "id" : "1036",
        "selected" : false,
        "regular" : "RPL19",
        "shared_name" : "P84098",
        "Column_2" : "MitoCheck",
        "SUID" : 1036,
        "name" : "P84098"
      }
    }, {
      "data" : {
        "id" : "1035",
        "selected" : false,
        "regular" : "RSPO2",
        "shared_name" : "Q6UXX9",
        "Column_2" : "MitoCheck",
        "SUID" : 1035,
        "name" : "Q6UXX9"
      }
    }, {
      "data" : {
        "id" : "1034",
        "selected" : false,
        "regular" : "RUFY1",
        "shared_name" : "Q96T51",
        "Column_2" : "MitoCheck",
        "SUID" : 1034,
        "name" : "Q96T51"
      }
    }, {
      "data" : {
        "id" : "1033",
        "selected" : false,
        "regular" : "SAMD4A",
        "shared_name" : "Q9UPU9",
        "Column_2" : "MitoCheck",
        "SUID" : 1033,
        "name" : "Q9UPU9"
      }
    }, {
      "data" : {
        "id" : "1032",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "P05154",
        "Column_2" : "MitoCheck",
        "SUID" : 1032,
        "name" : "P05154"
      }
    }, {
      "data" : {
        "id" : "1031",
        "selected" : false,
        "regular" : "SF3B1",
        "shared_name" : "O75533",
        "Column_2" : "MitoCheck",
        "SUID" : 1031,
        "name" : "O75533"
      }
    }, {
      "data" : {
        "id" : "1030",
        "selected" : false,
        "regular" : "SF3B2",
        "shared_name" : "Q13435",
        "Column_2" : "",
        "SUID" : 1030,
        "name" : "Q13435"
      }
    }, {
      "data" : {
        "id" : "1029",
        "selected" : false,
        "regular" : "SFXN3",
        "shared_name" : "Q9BWM7",
        "Column_2" : "MitoCheck",
        "SUID" : 1029,
        "name" : "Q9BWM7"
      }
    }, {
      "data" : {
        "id" : "1028",
        "selected" : false,
        "regular" : "SLC1A5",
        "shared_name" : "Q15758",
        "Column_2" : "MitoCheck",
        "SUID" : 1028,
        "name" : "Q15758"
      }
    }, {
      "data" : {
        "id" : "1027",
        "selected" : false,
        "regular" : "SLC38A2",
        "shared_name" : "Q96QD8",
        "Column_2" : "MitoCheck",
        "SUID" : 1027,
        "name" : "Q96QD8"
      }
    }, {
      "data" : {
        "id" : "1026",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "Q15772",
        "Column_2" : "MitoCheck",
        "SUID" : 1026,
        "name" : "Q15772"
      }
    }, {
      "data" : {
        "id" : "1025",
        "selected" : false,
        "regular" : "SRP14",
        "shared_name" : "P37108",
        "Column_2" : "MitoCheck",
        "SUID" : 1025,
        "name" : "P37108"
      }
    }, {
      "data" : {
        "id" : "1024",
        "selected" : false,
        "regular" : "STEAP3",
        "shared_name" : "Q658P3",
        "Column_2" : "MitoCheck",
        "SUID" : 1024,
        "name" : "Q658P3"
      }
    }, {
      "data" : {
        "id" : "1023",
        "selected" : false,
        "regular" : "SUB1",
        "shared_name" : "P53999",
        "Column_2" : "MitoCheck",
        "SUID" : 1023,
        "name" : "P53999"
      }
    }, {
      "data" : {
        "id" : "1022",
        "selected" : false,
        "regular" : "TFF1",
        "shared_name" : "P04155",
        "Column_2" : "MitoCheck",
        "SUID" : 1022,
        "name" : "P04155"
      }
    }, {
      "data" : {
        "id" : "1021",
        "selected" : false,
        "regular" : "TMEM160",
        "shared_name" : "Q9NX00",
        "Column_2" : "MitoCheck",
        "SUID" : 1021,
        "name" : "Q9NX00"
      }
    }, {
      "data" : {
        "id" : "1020",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "Q9HBL0",
        "Column_2" : "MitoCheck",
        "SUID" : 1020,
        "name" : "Q9HBL0"
      }
    }, {
      "data" : {
        "id" : "1019",
        "selected" : false,
        "regular" : "TRIP13",
        "shared_name" : "Q15645",
        "Column_2" : "MitoCheck",
        "SUID" : 1019,
        "name" : "Q15645"
      }
    }, {
      "data" : {
        "id" : "1018",
        "selected" : false,
        "regular" : "PRPF40A",
        "shared_name" : "O75400",
        "Column_2" : "",
        "SUID" : 1018,
        "name" : "O75400"
      }
    }, {
      "data" : {
        "id" : "1017",
        "selected" : false,
        "regular" : "PRPF38A",
        "shared_name" : "Q8NAV1",
        "Column_2" : "",
        "SUID" : 1017,
        "name" : "Q8NAV1"
      }
    }, {
      "data" : {
        "id" : "1016",
        "selected" : false,
        "regular" : "FRA10AC1",
        "shared_name" : "Q70Z53",
        "Column_2" : "",
        "SUID" : 1016,
        "name" : "Q70Z53"
      }
    }, {
      "data" : {
        "id" : "1015",
        "selected" : false,
        "regular" : "ZCCHC10",
        "shared_name" : "Q8TBK6",
        "Column_2" : "MitoCheck",
        "SUID" : 1015,
        "name" : "Q8TBK6"
      }
    }, {
      "data" : {
        "id" : "1014",
        "selected" : false,
        "regular" : "UBQLN2",
        "shared_name" : "Q9UHD9",
        "Column_2" : "MitoCheck",
        "SUID" : 1014,
        "name" : "Q9UHD9"
      }
    }, {
      "data" : {
        "id" : "1013",
        "selected" : false,
        "regular" : "WAPAL",
        "shared_name" : "Q7Z5K2",
        "Column_2" : "MitoCheck",
        "SUID" : 1013,
        "name" : "Q7Z5K2"
      }
    }, {
      "data" : {
        "id" : "1012",
        "selected" : false,
        "regular" : "WWC1",
        "shared_name" : "Q8IX03",
        "Column_2" : "MitoCheck",
        "SUID" : 1012,
        "name" : "Q8IX03"
      }
    }, {
      "data" : {
        "id" : "1011",
        "selected" : false,
        "regular" : "ZNF639",
        "shared_name" : "Q9UID6",
        "Column_2" : "MitoCheck",
        "SUID" : 1011,
        "name" : "Q9UID6"
      }
    }, {
      "data" : {
        "id" : "1010",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "P51522",
        "Column_2" : "MitoCheck",
        "SUID" : 1010,
        "name" : "P51522"
      }
    }, {
      "data" : {
        "id" : "1009",
        "selected" : false,
        "regular" : "ZSCAN1",
        "shared_name" : "Q8NBB4",
        "Column_2" : "MitoCheck",
        "SUID" : 1009,
        "name" : "Q8NBB4"
      }
    }, {
      "data" : {
        "id" : "1008",
        "selected" : false,
        "regular" : "SCAF8",
        "shared_name" : "B7Z888",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1008,
        "name" : "B7Z888"
      }
    }, {
      "data" : {
        "id" : "1007",
        "selected" : false,
        "regular" : "MRPL2",
        "shared_name" : "C9IY40",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1007,
        "name" : "C9IY40"
      }
    }, {
      "data" : {
        "id" : "1006",
        "selected" : false,
        "regular" : "RRM1",
        "shared_name" : "E9PD78",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1006,
        "name" : "E9PD78"
      }
    }, {
      "data" : {
        "id" : "1005",
        "selected" : false,
        "regular" : "RFC5",
        "shared_name" : "F8W9B4",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1005,
        "name" : "F8W9B4"
      }
    }, {
      "data" : {
        "id" : "1004",
        "selected" : false,
        "regular" : "SNW1",
        "shared_name" : "G3V3A4",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1004,
        "name" : "G3V3A4"
      }
    }, {
      "data" : {
        "id" : "1003",
        "selected" : false,
        "regular" : "TIPIN",
        "shared_name" : "G8JLE5",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1003,
        "name" : "G8JLE5"
      }
    }, {
      "data" : {
        "id" : "1002",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "Q5VX20",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1002,
        "name" : "Q5VX20"
      }
    }, {
      "data" : {
        "id" : "1001",
        "selected" : false,
        "regular" : "WDR75",
        "shared_name" : "Q8IWA0",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1001,
        "name" : "Q8IWA0"
      }
    }, {
      "data" : {
        "id" : "1000",
        "selected" : false,
        "regular" : "RASGEF1A",
        "shared_name" : "Q8N9B8",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 1000,
        "name" : "Q8N9B8"
      }
    }, {
      "data" : {
        "id" : "999",
        "selected" : false,
        "regular" : "MOB3A",
        "shared_name" : "Q96BX8",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 999,
        "name" : "Q96BX8"
      }
    }, {
      "data" : {
        "id" : "998",
        "selected" : false,
        "regular" : "PDXP",
        "shared_name" : "Q96GD0",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 998,
        "name" : "Q96GD0"
      }
    }, {
      "data" : {
        "id" : "997",
        "selected" : false,
        "regular" : "POLR3C",
        "shared_name" : "Q9BUI4",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 997,
        "name" : "Q9BUI4"
      }
    }, {
      "data" : {
        "id" : "996",
        "selected" : false,
        "regular" : "TIPIN",
        "shared_name" : "Q9BVW5",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 996,
        "name" : "Q9BVW5"
      }
    }, {
      "data" : {
        "id" : "995",
        "selected" : false,
        "regular" : "SLC25A37",
        "shared_name" : "Q9NYZ2",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 995,
        "name" : "Q9NYZ2"
      }
    }, {
      "data" : {
        "id" : "994",
        "selected" : false,
        "regular" : "OGDHL",
        "shared_name" : "Q9ULD0",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 994,
        "name" : "Q9ULD0"
      }
    }, {
      "data" : {
        "id" : "993",
        "selected" : false,
        "regular" : "ATP8A1",
        "shared_name" : "Q9Y2Q0",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 993,
        "name" : "Q9Y2Q0"
      }
    }, {
      "data" : {
        "id" : "992",
        "selected" : false,
        "regular" : "LSM4",
        "shared_name" : "U3KQK1",
        "Column_2" : "PomBase, MitoCheck",
        "SUID" : 992,
        "name" : "U3KQK1"
      }
    }, {
      "data" : {
        "id" : "991",
        "selected" : false,
        "regular" : "ABCB11",
        "shared_name" : "H7C486",
        "Column_2" : "MitoCheck",
        "SUID" : 991,
        "name" : "H7C486"
      }
    }, {
      "data" : {
        "id" : "990",
        "selected" : false,
        "regular" : "ABCC9",
        "shared_name" : "H0YFV4",
        "Column_2" : "MitoCheck",
        "SUID" : 990,
        "name" : "H0YFV4"
      }
    }, {
      "data" : {
        "id" : "989",
        "selected" : false,
        "regular" : "ABCC9",
        "shared_name" : "K4DI86",
        "Column_2" : "MitoCheck",
        "SUID" : 989,
        "name" : "K4DI86"
      }
    }, {
      "data" : {
        "id" : "988",
        "selected" : false,
        "regular" : "ABCC9",
        "shared_name" : "G3V1N6",
        "Column_2" : "MitoCheck",
        "SUID" : 988,
        "name" : "G3V1N6"
      }
    }, {
      "data" : {
        "id" : "987",
        "selected" : false,
        "regular" : "ABCC9",
        "shared_name" : "O60706",
        "Column_2" : "MitoCheck",
        "SUID" : 987,
        "name" : "O60706"
      }
    }, {
      "data" : {
        "id" : "986",
        "selected" : false,
        "regular" : "ABCC9",
        "shared_name" : "Q8N4N7",
        "Column_2" : "MitoCheck",
        "SUID" : 986,
        "name" : "Q8N4N7"
      }
    }, {
      "data" : {
        "id" : "985",
        "selected" : false,
        "regular" : "ABCG2",
        "shared_name" : "H0YAF1",
        "Column_2" : "MitoCheck",
        "SUID" : 985,
        "name" : "H0YAF1"
      }
    }, {
      "data" : {
        "id" : "984",
        "selected" : false,
        "regular" : "ABCG2",
        "shared_name" : "H0YAF3",
        "Column_2" : "MitoCheck",
        "SUID" : 984,
        "name" : "H0YAF3"
      }
    }, {
      "data" : {
        "id" : "983",
        "selected" : false,
        "regular" : "ABHD16B",
        "shared_name" : "Q9H3Z7",
        "Column_2" : "MitoCheck",
        "SUID" : 983,
        "name" : "Q9H3Z7"
      }
    }, {
      "data" : {
        "id" : "982",
        "selected" : false,
        "regular" : "ACTRT1",
        "shared_name" : "Q8TDG2",
        "Column_2" : "MitoCheck",
        "SUID" : 982,
        "name" : "Q8TDG2"
      }
    }, {
      "data" : {
        "id" : "981",
        "selected" : false,
        "regular" : "ACTRT2",
        "shared_name" : "Q8TDY3",
        "Column_2" : "MitoCheck",
        "SUID" : 981,
        "name" : "Q8TDY3"
      }
    }, {
      "data" : {
        "id" : "980",
        "selected" : false,
        "regular" : "ADRA2B",
        "shared_name" : "P18089",
        "Column_2" : "MitoCheck",
        "SUID" : 980,
        "name" : "P18089"
      }
    }, {
      "data" : {
        "id" : "979",
        "selected" : false,
        "regular" : "AFAP1L1",
        "shared_name" : "Q8TED9",
        "Column_2" : "MitoCheck",
        "SUID" : 979,
        "name" : "Q8TED9"
      }
    }, {
      "data" : {
        "id" : "978",
        "selected" : false,
        "regular" : "AHSA1",
        "shared_name" : "B4DUR9",
        "Column_2" : "MitoCheck",
        "SUID" : 978,
        "name" : "B4DUR9"
      }
    }, {
      "data" : {
        "id" : "977",
        "selected" : false,
        "regular" : "AHSA1",
        "shared_name" : "H0YJU2",
        "Column_2" : "MitoCheck",
        "SUID" : 977,
        "name" : "H0YJU2"
      }
    }, {
      "data" : {
        "id" : "976",
        "selected" : false,
        "regular" : "AHSA1",
        "shared_name" : "H0YJG6",
        "Column_2" : "MitoCheck",
        "SUID" : 976,
        "name" : "H0YJG6"
      }
    }, {
      "data" : {
        "id" : "975",
        "selected" : false,
        "regular" : "AHSA1",
        "shared_name" : "G3V438",
        "Column_2" : "MitoCheck",
        "SUID" : 975,
        "name" : "G3V438"
      }
    }, {
      "data" : {
        "id" : "974",
        "selected" : false,
        "regular" : "AHSA1",
        "shared_name" : "H0YJG7",
        "Column_2" : "MitoCheck",
        "SUID" : 974,
        "name" : "H0YJG7"
      }
    }, {
      "data" : {
        "id" : "973",
        "selected" : false,
        "regular" : "AHSA1",
        "shared_name" : "G3V3W9",
        "Column_2" : "MitoCheck",
        "SUID" : 973,
        "name" : "G3V3W9"
      }
    }, {
      "data" : {
        "id" : "972",
        "selected" : false,
        "regular" : "AHSA1",
        "shared_name" : "H0YJ63",
        "Column_2" : "MitoCheck",
        "SUID" : 972,
        "name" : "H0YJ63"
      }
    }, {
      "data" : {
        "id" : "971",
        "selected" : false,
        "regular" : "AJAP1",
        "shared_name" : "Q9UKB5",
        "Column_2" : "MitoCheck",
        "SUID" : 971,
        "name" : "Q9UKB5"
      }
    }, {
      "data" : {
        "id" : "970",
        "selected" : false,
        "regular" : "ANKFN1",
        "shared_name" : "I3L0N6",
        "Column_2" : "MitoCheck",
        "SUID" : 970,
        "name" : "I3L0N6"
      }
    }, {
      "data" : {
        "id" : "969",
        "selected" : false,
        "regular" : "ANKFN1",
        "shared_name" : "H3BM45",
        "Column_2" : "MitoCheck",
        "SUID" : 969,
        "name" : "H3BM45"
      }
    }, {
      "data" : {
        "id" : "968",
        "selected" : false,
        "regular" : "ANKFN1",
        "shared_name" : "Q8N957",
        "Column_2" : "MitoCheck",
        "SUID" : 968,
        "name" : "Q8N957"
      }
    }, {
      "data" : {
        "id" : "967",
        "selected" : false,
        "regular" : "APOOL",
        "shared_name" : "Q6UXV4",
        "Column_2" : "MitoCheck",
        "SUID" : 967,
        "name" : "Q6UXV4"
      }
    }, {
      "data" : {
        "id" : "966",
        "selected" : false,
        "regular" : "AQP8",
        "shared_name" : "O94778",
        "Column_2" : "MitoCheck",
        "SUID" : 966,
        "name" : "O94778"
      }
    }, {
      "data" : {
        "id" : "965",
        "selected" : false,
        "regular" : "ARMC1",
        "shared_name" : "E9PR92",
        "Column_2" : "MitoCheck",
        "SUID" : 965,
        "name" : "E9PR92"
      }
    }, {
      "data" : {
        "id" : "964",
        "selected" : false,
        "regular" : "ARMC1",
        "shared_name" : "E5RHK3",
        "Column_2" : "MitoCheck",
        "SUID" : 964,
        "name" : "E5RHK3"
      }
    }, {
      "data" : {
        "id" : "963",
        "selected" : false,
        "regular" : "ARMC1",
        "shared_name" : "E5RJ86",
        "Column_2" : "MitoCheck",
        "SUID" : 963,
        "name" : "E5RJ86"
      }
    }, {
      "data" : {
        "id" : "962",
        "selected" : false,
        "regular" : "ARMC1",
        "shared_name" : "Q9NVT9",
        "Column_2" : "MitoCheck",
        "SUID" : 962,
        "name" : "Q9NVT9"
      }
    }, {
      "data" : {
        "id" : "961",
        "selected" : false,
        "regular" : "ARMCX1",
        "shared_name" : "Q9P291",
        "Column_2" : "MitoCheck",
        "SUID" : 961,
        "name" : "Q9P291"
      }
    }, {
      "data" : {
        "id" : "960",
        "selected" : false,
        "regular" : "ATP8A1",
        "shared_name" : "H0YAA1",
        "Column_2" : "MitoCheck",
        "SUID" : 960,
        "name" : "H0YAA1"
      }
    }, {
      "data" : {
        "id" : "959",
        "selected" : false,
        "regular" : "ATP8A1",
        "shared_name" : "H0Y8I6",
        "Column_2" : "MitoCheck",
        "SUID" : 959,
        "name" : "H0Y8I6"
      }
    }, {
      "data" : {
        "id" : "958",
        "selected" : false,
        "regular" : "ATP8A1",
        "shared_name" : "H0YAF4",
        "Column_2" : "MitoCheck",
        "SUID" : 958,
        "name" : "H0YAF4"
      }
    }, {
      "data" : {
        "id" : "957",
        "selected" : false,
        "regular" : "ATP8A1",
        "shared_name" : "H0YAJ4",
        "Column_2" : "MitoCheck",
        "SUID" : 957,
        "name" : "H0YAJ4"
      }
    }, {
      "data" : {
        "id" : "956",
        "selected" : false,
        "regular" : "ATP8A1",
        "shared_name" : "Q4G1C1",
        "Column_2" : "MitoCheck",
        "SUID" : 956,
        "name" : "Q4G1C1"
      }
    }, {
      "data" : {
        "id" : "955",
        "selected" : false,
        "regular" : "BARX2",
        "shared_name" : "G3V222",
        "Column_2" : "MitoCheck",
        "SUID" : 955,
        "name" : "G3V222"
      }
    }, {
      "data" : {
        "id" : "954",
        "selected" : false,
        "regular" : "BARX2",
        "shared_name" : "G3V397",
        "Column_2" : "MitoCheck",
        "SUID" : 954,
        "name" : "G3V397"
      }
    }, {
      "data" : {
        "id" : "953",
        "selected" : false,
        "regular" : "BARX2",
        "shared_name" : "Q9UMQ3",
        "Column_2" : "MitoCheck",
        "SUID" : 953,
        "name" : "Q9UMQ3"
      }
    }, {
      "data" : {
        "id" : "952",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7EJU7",
        "Column_2" : "MitoCheck",
        "SUID" : 952,
        "name" : "K7EJU7"
      }
    }, {
      "data" : {
        "id" : "951",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7EKB0",
        "Column_2" : "MitoCheck",
        "SUID" : 951,
        "name" : "K7EKB0"
      }
    }, {
      "data" : {
        "id" : "950",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7EIE2",
        "Column_2" : "MitoCheck",
        "SUID" : 950,
        "name" : "K7EIE2"
      }
    }, {
      "data" : {
        "id" : "949",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7EIR7",
        "Column_2" : "MitoCheck",
        "SUID" : 949,
        "name" : "K7EIR7"
      }
    }, {
      "data" : {
        "id" : "948",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7ESE9",
        "Column_2" : "MitoCheck",
        "SUID" : 948,
        "name" : "K7ESE9"
      }
    }, {
      "data" : {
        "id" : "947",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7ELH0",
        "Column_2" : "MitoCheck",
        "SUID" : 947,
        "name" : "K7ELH0"
      }
    }, {
      "data" : {
        "id" : "946",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7EJH7",
        "Column_2" : "MitoCheck",
        "SUID" : 946,
        "name" : "K7EJH7"
      }
    }, {
      "data" : {
        "id" : "945",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "Q9H6U6",
        "Column_2" : "MitoCheck",
        "SUID" : 945,
        "name" : "Q9H6U6"
      }
    }, {
      "data" : {
        "id" : "944",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7EQA6",
        "Column_2" : "MitoCheck",
        "SUID" : 944,
        "name" : "K7EQA6"
      }
    }, {
      "data" : {
        "id" : "943",
        "selected" : false,
        "regular" : "BCAS3",
        "shared_name" : "K7EML5",
        "Column_2" : "MitoCheck",
        "SUID" : 943,
        "name" : "K7EML5"
      }
    }, {
      "data" : {
        "id" : "942",
        "selected" : false,
        "regular" : "FAM178A",
        "shared_name" : "B1AL16",
        "Column_2" : "MitoCheck",
        "SUID" : 942,
        "name" : "B1AL16"
      }
    }, {
      "data" : {
        "id" : "941",
        "selected" : false,
        "shared_name" : "Q6GMU6",
        "Column_2" : "MitoCheck",
        "SUID" : 941,
        "name" : "Q6GMU6"
      }
    }, {
      "data" : {
        "id" : "940",
        "selected" : false,
        "regular" : "FAM178A",
        "shared_name" : "Q8IX21",
        "Column_2" : "MitoCheck",
        "SUID" : 940,
        "name" : "Q8IX21"
      }
    }, {
      "data" : {
        "id" : "939",
        "selected" : false,
        "regular" : "C11orf68",
        "shared_name" : "Q9H3H3",
        "Column_2" : "MitoCheck",
        "SUID" : 939,
        "name" : "Q9H3H3"
      }
    }, {
      "data" : {
        "id" : "938",
        "selected" : false,
        "regular" : "C15orf27",
        "shared_name" : "H0YNC9",
        "Column_2" : "MitoCheck",
        "SUID" : 938,
        "name" : "H0YNC9"
      }
    }, {
      "data" : {
        "id" : "937",
        "selected" : false,
        "regular" : "C15orf27",
        "shared_name" : "H3BM28",
        "Column_2" : "MitoCheck",
        "SUID" : 937,
        "name" : "H3BM28"
      }
    }, {
      "data" : {
        "id" : "936",
        "selected" : false,
        "regular" : "C15orf27",
        "shared_name" : "Q2M3C6",
        "Column_2" : "MitoCheck",
        "SUID" : 936,
        "name" : "Q2M3C6"
      }
    }, {
      "data" : {
        "id" : "935",
        "selected" : false,
        "regular" : "PAGR1",
        "shared_name" : "H3BTX0",
        "Column_2" : "MitoCheck",
        "SUID" : 935,
        "name" : "H3BTX0"
      }
    }, {
      "data" : {
        "id" : "934",
        "selected" : false,
        "regular" : "C16orf89",
        "shared_name" : "G3V0F0",
        "Column_2" : "MitoCheck",
        "SUID" : 934,
        "name" : "G3V0F0"
      }
    }, {
      "data" : {
        "id" : "933",
        "selected" : false,
        "regular" : "C16orf89",
        "shared_name" : "Q6UX73",
        "Column_2" : "MitoCheck",
        "SUID" : 933,
        "name" : "Q6UX73"
      }
    }, {
      "data" : {
        "id" : "932",
        "selected" : false,
        "regular" : "CTC1",
        "shared_name" : "J3KSZ1",
        "Column_2" : "MitoCheck",
        "SUID" : 932,
        "name" : "J3KSZ1"
      }
    }, {
      "data" : {
        "id" : "931",
        "selected" : false,
        "regular" : "CTC1",
        "shared_name" : "J3QKT7",
        "Column_2" : "MitoCheck",
        "SUID" : 931,
        "name" : "J3QKT7"
      }
    }, {
      "data" : {
        "id" : "930",
        "selected" : false,
        "regular" : "CTC1",
        "shared_name" : "J3KSR1",
        "Column_2" : "MitoCheck",
        "SUID" : 930,
        "name" : "J3KSR1"
      }
    }, {
      "data" : {
        "id" : "929",
        "selected" : false,
        "regular" : "CTC1",
        "shared_name" : "Q2NKJ3",
        "Column_2" : "MitoCheck",
        "SUID" : 929,
        "name" : "Q2NKJ3"
      }
    }, {
      "data" : {
        "id" : "928",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7EKC0",
        "Column_2" : "MitoCheck",
        "SUID" : 928,
        "name" : "K7EKC0"
      }
    }, {
      "data" : {
        "id" : "927",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7EJA6",
        "Column_2" : "MitoCheck",
        "SUID" : 927,
        "name" : "K7EJA6"
      }
    }, {
      "data" : {
        "id" : "926",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7EK44",
        "Column_2" : "MitoCheck",
        "SUID" : 926,
        "name" : "K7EK44"
      }
    }, {
      "data" : {
        "id" : "925",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7ELA6",
        "Column_2" : "MitoCheck",
        "SUID" : 925,
        "name" : "K7ELA6"
      }
    }, {
      "data" : {
        "id" : "924",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7ERK3",
        "Column_2" : "MitoCheck",
        "SUID" : 924,
        "name" : "K7ERK3"
      }
    }, {
      "data" : {
        "id" : "923",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7EN50",
        "Column_2" : "MitoCheck",
        "SUID" : 923,
        "name" : "K7EN50"
      }
    }, {
      "data" : {
        "id" : "922",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7EIJ9",
        "Column_2" : "MitoCheck",
        "SUID" : 922,
        "name" : "K7EIJ9"
      }
    }, {
      "data" : {
        "id" : "921",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7EP30",
        "Column_2" : "MitoCheck",
        "SUID" : 921,
        "name" : "K7EP30"
      }
    }, {
      "data" : {
        "id" : "920",
        "selected" : false,
        "regular" : "TPGS2",
        "shared_name" : "K7ENZ9",
        "Column_2" : "MitoCheck",
        "SUID" : 920,
        "name" : "K7ENZ9"
      }
    }, {
      "data" : {
        "id" : "919",
        "selected" : false,
        "regular" : "DYNAP",
        "shared_name" : "K7EMN5",
        "Column_2" : "MitoCheck",
        "SUID" : 919,
        "name" : "K7EMN5"
      }
    }, {
      "data" : {
        "id" : "918",
        "selected" : false,
        "regular" : "DYNAP",
        "shared_name" : "Q8N1N2",
        "Column_2" : "MitoCheck",
        "SUID" : 918,
        "name" : "Q8N1N2"
      }
    }, {
      "data" : {
        "id" : "917",
        "selected" : false,
        "regular" : "SYNE4",
        "shared_name" : "H0Y9Z1",
        "Column_2" : "MitoCheck",
        "SUID" : 917,
        "name" : "H0Y9Z1"
      }
    }, {
      "data" : {
        "id" : "916",
        "selected" : false,
        "regular" : "SYNE4",
        "shared_name" : "D6RAE3",
        "Column_2" : "MitoCheck",
        "SUID" : 916,
        "name" : "D6RAE3"
      }
    }, {
      "data" : {
        "id" : "915",
        "selected" : false,
        "regular" : "SYNE4",
        "shared_name" : "H9KVA3",
        "Column_2" : "MitoCheck",
        "SUID" : 915,
        "name" : "H9KVA3"
      }
    }, {
      "data" : {
        "id" : "914",
        "selected" : false,
        "regular" : "C1orf210",
        "shared_name" : "Q8IVY1",
        "Column_2" : "MitoCheck",
        "SUID" : 914,
        "name" : "Q8IVY1"
      }
    }, {
      "data" : {
        "id" : "913",
        "selected" : false,
        "regular" : "C1orf74",
        "shared_name" : "Q96LT6",
        "Column_2" : "MitoCheck",
        "SUID" : 913,
        "name" : "Q96LT6"
      }
    }, {
      "data" : {
        "id" : "912",
        "selected" : false,
        "regular" : "BPIFB3",
        "shared_name" : "P59826",
        "Column_2" : "MitoCheck",
        "SUID" : 912,
        "name" : "P59826"
      }
    }, {
      "data" : {
        "id" : "911",
        "selected" : false,
        "regular" : "PRR14L",
        "shared_name" : "C9J9V0",
        "Column_2" : "MitoCheck",
        "SUID" : 911,
        "name" : "C9J9V0"
      }
    }, {
      "data" : {
        "id" : "910",
        "selected" : false,
        "regular" : "PRR14L",
        "shared_name" : "H7BZH1",
        "Column_2" : "MitoCheck",
        "SUID" : 910,
        "name" : "H7BZH1"
      }
    }, {
      "data" : {
        "id" : "909",
        "selected" : false,
        "regular" : "PRR14L",
        "shared_name" : "H3BLU3",
        "Column_2" : "MitoCheck",
        "SUID" : 909,
        "name" : "H3BLU3"
      }
    }, {
      "data" : {
        "id" : "908",
        "selected" : false,
        "regular" : "PRR14L",
        "shared_name" : "H7C1B0",
        "Column_2" : "MitoCheck",
        "SUID" : 908,
        "name" : "H7C1B0"
      }
    }, {
      "data" : {
        "id" : "907",
        "selected" : false,
        "regular" : "C2orf82",
        "shared_name" : "H7C356",
        "Column_2" : "MitoCheck",
        "SUID" : 907,
        "name" : "H7C356"
      }
    }, {
      "data" : {
        "id" : "906",
        "selected" : false,
        "regular" : "C2orf82",
        "shared_name" : "C9K0N5",
        "Column_2" : "MitoCheck",
        "SUID" : 906,
        "name" : "C9K0N5"
      }
    }, {
      "data" : {
        "id" : "905",
        "selected" : false,
        "regular" : "C2orf82",
        "shared_name" : "Q6UX34",
        "Column_2" : "MitoCheck",
        "SUID" : 905,
        "name" : "Q6UX34"
      }
    }, {
      "data" : {
        "id" : "904",
        "selected" : false,
        "regular" : "C3",
        "shared_name" : "M0QYC8",
        "Column_2" : "MitoCheck",
        "SUID" : 904,
        "name" : "M0QYC8"
      }
    }, {
      "data" : {
        "id" : "903",
        "selected" : false,
        "regular" : "C3",
        "shared_name" : "M0R0Q9",
        "Column_2" : "MitoCheck",
        "SUID" : 903,
        "name" : "M0R0Q9"
      }
    }, {
      "data" : {
        "id" : "902",
        "selected" : false,
        "regular" : "C3",
        "shared_name" : "M0R1Q1",
        "Column_2" : "MitoCheck",
        "SUID" : 902,
        "name" : "M0R1Q1"
      }
    }, {
      "data" : {
        "id" : "901",
        "selected" : false,
        "regular" : "C3",
        "shared_name" : "M0QXZ3",
        "Column_2" : "MitoCheck",
        "SUID" : 901,
        "name" : "M0QXZ3"
      }
    }, {
      "data" : {
        "id" : "900",
        "selected" : false,
        "regular" : "C3",
        "shared_name" : "P01024",
        "Column_2" : "MitoCheck",
        "SUID" : 900,
        "name" : "P01024"
      }
    }, {
      "data" : {
        "id" : "899",
        "selected" : false,
        "regular" : "FANCD2OS",
        "shared_name" : "Q96PS1",
        "Column_2" : "MitoCheck",
        "SUID" : 899,
        "name" : "Q96PS1"
      }
    }, {
      "data" : {
        "id" : "898",
        "selected" : false,
        "regular" : "FANCD2OS",
        "shared_name" : "H0YBI7",
        "Column_2" : "MitoCheck",
        "SUID" : 898,
        "name" : "H0YBI7"
      }
    }, {
      "data" : {
        "id" : "897",
        "selected" : false,
        "regular" : "C3orf52",
        "shared_name" : "H7C5J7",
        "Column_2" : "MitoCheck",
        "SUID" : 897,
        "name" : "H7C5J7"
      }
    }, {
      "data" : {
        "id" : "896",
        "selected" : false,
        "regular" : "TTMP",
        "shared_name" : "Q5BVD1",
        "Column_2" : "MitoCheck",
        "SUID" : 896,
        "name" : "Q5BVD1"
      }
    }, {
      "data" : {
        "id" : "895",
        "selected" : false,
        "regular" : "TMEM242",
        "shared_name" : "Q5T2S1",
        "Column_2" : "MitoCheck",
        "SUID" : 895,
        "name" : "Q5T2S1"
      }
    }, {
      "data" : {
        "id" : "894",
        "selected" : false,
        "regular" : "TMEM242",
        "shared_name" : "Q9NWH2",
        "Column_2" : "MitoCheck",
        "SUID" : 894,
        "name" : "Q9NWH2"
      }
    }, {
      "data" : {
        "id" : "893",
        "selected" : false,
        "regular" : "C9orf139",
        "shared_name" : "Q6ZV77",
        "Column_2" : "MitoCheck",
        "SUID" : 893,
        "name" : "Q6ZV77"
      }
    }, {
      "data" : {
        "id" : "892",
        "selected" : false,
        "regular" : "CAPN5",
        "shared_name" : "K7EP62",
        "Column_2" : "MitoCheck",
        "SUID" : 892,
        "name" : "K7EP62"
      }
    }, {
      "data" : {
        "id" : "891",
        "selected" : false,
        "regular" : "CAPN5",
        "shared_name" : "E7EV01",
        "Column_2" : "MitoCheck",
        "SUID" : 891,
        "name" : "E7EV01"
      }
    }, {
      "data" : {
        "id" : "890",
        "selected" : false,
        "regular" : "CAPN5",
        "shared_name" : "E9PS73",
        "Column_2" : "MitoCheck",
        "SUID" : 890,
        "name" : "E9PS73"
      }
    }, {
      "data" : {
        "id" : "889",
        "selected" : false,
        "regular" : "CAPN5",
        "shared_name" : "O15484",
        "Column_2" : "MitoCheck",
        "SUID" : 889,
        "name" : "O15484"
      }
    }, {
      "data" : {
        "id" : "888",
        "selected" : false,
        "regular" : "CCDC126",
        "shared_name" : "C9J0J0",
        "Column_2" : "MitoCheck",
        "SUID" : 888,
        "name" : "C9J0J0"
      }
    }, {
      "data" : {
        "id" : "887",
        "selected" : false,
        "regular" : "CCDC150",
        "shared_name" : "B8ZZI4",
        "Column_2" : "MitoCheck",
        "SUID" : 887,
        "name" : "B8ZZI4"
      }
    }, {
      "data" : {
        "id" : "886",
        "selected" : false,
        "regular" : "CCDC150",
        "shared_name" : "B4E060",
        "Column_2" : "MitoCheck",
        "SUID" : 886,
        "name" : "B4E060"
      }
    }, {
      "data" : {
        "id" : "885",
        "selected" : false,
        "regular" : "CCDC150",
        "shared_name" : "F8WCU1",
        "Column_2" : "MitoCheck",
        "SUID" : 885,
        "name" : "F8WCU1"
      }
    }, {
      "data" : {
        "id" : "884",
        "selected" : false,
        "regular" : "CCDC150",
        "shared_name" : "B4DZ03",
        "Column_2" : "MitoCheck",
        "SUID" : 884,
        "name" : "B4DZ03"
      }
    }, {
      "data" : {
        "id" : "883",
        "selected" : false,
        "regular" : "CCDC150",
        "shared_name" : "E9PCV3",
        "Column_2" : "MitoCheck",
        "SUID" : 883,
        "name" : "E9PCV3"
      }
    }, {
      "data" : {
        "id" : "882",
        "selected" : false,
        "regular" : "CCDC150",
        "shared_name" : "Q8NCX0",
        "Column_2" : "MitoCheck",
        "SUID" : 882,
        "name" : "Q8NCX0"
      }
    }, {
      "data" : {
        "id" : "881",
        "selected" : false,
        "regular" : "CCDC150",
        "shared_name" : "B4DRE1",
        "Column_2" : "MitoCheck",
        "SUID" : 881,
        "name" : "B4DRE1"
      }
    }, {
      "data" : {
        "id" : "880",
        "selected" : false,
        "regular" : "COA3",
        "shared_name" : "K7EPV0",
        "Column_2" : "MitoCheck",
        "SUID" : 880,
        "name" : "K7EPV0"
      }
    }, {
      "data" : {
        "id" : "879",
        "selected" : false,
        "regular" : "COA3",
        "shared_name" : "Q9Y2R0",
        "Column_2" : "MitoCheck",
        "SUID" : 879,
        "name" : "Q9Y2R0"
      }
    }, {
      "data" : {
        "id" : "878",
        "selected" : false,
        "regular" : "CD163",
        "shared_name" : "H0YFM0",
        "Column_2" : "MitoCheck",
        "SUID" : 878,
        "name" : "H0YFM0"
      }
    }, {
      "data" : {
        "id" : "877",
        "selected" : false,
        "regular" : "CD163",
        "shared_name" : "C9JHR8",
        "Column_2" : "MitoCheck",
        "SUID" : 877,
        "name" : "C9JHR8"
      }
    }, {
      "data" : {
        "id" : "876",
        "selected" : false,
        "regular" : "CD163",
        "shared_name" : "H0YGZ7",
        "Column_2" : "MitoCheck",
        "SUID" : 876,
        "name" : "H0YGZ7"
      }
    }, {
      "data" : {
        "id" : "875",
        "selected" : false,
        "regular" : "CD163",
        "shared_name" : "Q86VB7",
        "Column_2" : "MitoCheck",
        "SUID" : 875,
        "name" : "Q86VB7"
      }
    }, {
      "data" : {
        "id" : "874",
        "selected" : false,
        "regular" : "CD163",
        "shared_name" : "F5GZZ9",
        "Column_2" : "MitoCheck",
        "SUID" : 874,
        "name" : "F5GZZ9"
      }
    }, {
      "data" : {
        "id" : "873",
        "selected" : false,
        "regular" : "CDHR1",
        "shared_name" : "Q96JP9",
        "Column_2" : "MitoCheck",
        "SUID" : 873,
        "name" : "Q96JP9"
      }
    }, {
      "data" : {
        "id" : "872",
        "selected" : false,
        "regular" : "CDHR1",
        "shared_name" : "E7EN47",
        "Column_2" : "MitoCheck",
        "SUID" : 872,
        "name" : "E7EN47"
      }
    }, {
      "data" : {
        "id" : "871",
        "selected" : false,
        "regular" : "CDYL",
        "shared_name" : "C9JQG7",
        "Column_2" : "MitoCheck",
        "SUID" : 871,
        "name" : "C9JQG7"
      }
    }, {
      "data" : {
        "id" : "870",
        "selected" : false,
        "regular" : "CECR5",
        "shared_name" : "A8MYZ9",
        "Column_2" : "MitoCheck",
        "SUID" : 870,
        "name" : "A8MYZ9"
      }
    }, {
      "data" : {
        "id" : "869",
        "selected" : false,
        "regular" : "CHRM1",
        "shared_name" : "Q96RH1",
        "Column_2" : "MitoCheck",
        "SUID" : 869,
        "name" : "Q96RH1"
      }
    }, {
      "data" : {
        "id" : "868",
        "selected" : false,
        "regular" : "CHRM1",
        "shared_name" : "F5GZF8",
        "Column_2" : "MitoCheck",
        "SUID" : 868,
        "name" : "F5GZF8"
      }
    }, {
      "data" : {
        "id" : "867",
        "selected" : false,
        "regular" : "CHRM1",
        "shared_name" : "P11229",
        "Column_2" : "MitoCheck",
        "SUID" : 867,
        "name" : "P11229"
      }
    }, {
      "data" : {
        "id" : "866",
        "selected" : false,
        "regular" : "CIB3",
        "shared_name" : "M0QZ29",
        "Column_2" : "MitoCheck",
        "SUID" : 866,
        "name" : "M0QZ29"
      }
    }, {
      "data" : {
        "id" : "865",
        "selected" : false,
        "regular" : "CIB3",
        "shared_name" : "E7EUX1",
        "Column_2" : "MitoCheck",
        "SUID" : 865,
        "name" : "E7EUX1"
      }
    }, {
      "data" : {
        "id" : "864",
        "selected" : false,
        "regular" : "CIB3",
        "shared_name" : "Q96Q77",
        "Column_2" : "MitoCheck",
        "SUID" : 864,
        "name" : "Q96Q77"
      }
    }, {
      "data" : {
        "id" : "863",
        "selected" : false,
        "regular" : "CKS1B",
        "shared_name" : "Q9BZU3",
        "Column_2" : "MitoCheck",
        "SUID" : 863,
        "name" : "Q9BZU3"
      }
    }, {
      "data" : {
        "id" : "862",
        "selected" : false,
        "regular" : "CKS1B",
        "shared_name" : "Q5T179",
        "Column_2" : "MitoCheck",
        "SUID" : 862,
        "name" : "Q5T179"
      }
    }, {
      "data" : {
        "id" : "861",
        "selected" : false,
        "regular" : "CLEC4A",
        "shared_name" : "H0YGF9",
        "Column_2" : "MitoCheck",
        "SUID" : 861,
        "name" : "H0YGF9"
      }
    }, {
      "data" : {
        "id" : "860",
        "selected" : false,
        "regular" : "CLEC4A",
        "shared_name" : "Q9UMR7",
        "Column_2" : "MitoCheck",
        "SUID" : 860,
        "name" : "Q9UMR7"
      }
    }, {
      "data" : {
        "id" : "859",
        "selected" : false,
        "regular" : "CLECL1",
        "shared_name" : "H0YFK3",
        "Column_2" : "MitoCheck",
        "SUID" : 859,
        "name" : "H0YFK3"
      }
    }, {
      "data" : {
        "id" : "858",
        "selected" : false,
        "regular" : "CLECL1",
        "shared_name" : "H0YGV3",
        "Column_2" : "MitoCheck",
        "SUID" : 858,
        "name" : "H0YGV3"
      }
    }, {
      "data" : {
        "id" : "857",
        "selected" : false,
        "regular" : "CLECL1",
        "shared_name" : "Q8IZS7",
        "Column_2" : "MitoCheck",
        "SUID" : 857,
        "name" : "Q8IZS7"
      }
    }, {
      "data" : {
        "id" : "856",
        "selected" : false,
        "regular" : "CLNS1A",
        "shared_name" : "H0YEN9",
        "Column_2" : "MitoCheck",
        "SUID" : 856,
        "name" : "H0YEN9"
      }
    }, {
      "data" : {
        "id" : "855",
        "selected" : false,
        "regular" : "CLNS1A",
        "shared_name" : "J3KN38",
        "Column_2" : "MitoCheck",
        "SUID" : 855,
        "name" : "J3KN38"
      }
    }, {
      "data" : {
        "id" : "854",
        "selected" : false,
        "regular" : "CLNS1A",
        "shared_name" : "E9PMI6",
        "Column_2" : "MitoCheck",
        "SUID" : 854,
        "name" : "E9PMI6"
      }
    }, {
      "data" : {
        "id" : "853",
        "selected" : false,
        "regular" : "CLNS1A",
        "shared_name" : "U3KPU0",
        "Column_2" : "MitoCheck",
        "SUID" : 853,
        "name" : "U3KPU0"
      }
    }, {
      "data" : {
        "id" : "852",
        "selected" : false,
        "regular" : "CLNS1A",
        "shared_name" : "E9PQ83",
        "Column_2" : "MitoCheck",
        "SUID" : 852,
        "name" : "E9PQ83"
      }
    }, {
      "data" : {
        "id" : "851",
        "selected" : false,
        "regular" : "CLNS1A",
        "shared_name" : "E9PJF4",
        "Column_2" : "MitoCheck",
        "SUID" : 851,
        "name" : "E9PJF4"
      }
    }, {
      "data" : {
        "id" : "850",
        "selected" : false,
        "regular" : "CMA1",
        "shared_name" : "Q3SY37",
        "Column_2" : "MitoCheck",
        "SUID" : 850,
        "name" : "Q3SY37"
      }
    }, {
      "data" : {
        "id" : "849",
        "selected" : false,
        "regular" : "CMA1",
        "shared_name" : "P23946",
        "Column_2" : "MitoCheck",
        "SUID" : 849,
        "name" : "P23946"
      }
    }, {
      "data" : {
        "id" : "848",
        "selected" : false,
        "regular" : "CNPY1",
        "shared_name" : "Q3B7I2",
        "Column_2" : "MitoCheck",
        "SUID" : 848,
        "name" : "Q3B7I2"
      }
    }, {
      "data" : {
        "id" : "847",
        "selected" : false,
        "regular" : "COQ2",
        "shared_name" : "E2QRG7",
        "Column_2" : "MitoCheck",
        "SUID" : 847,
        "name" : "E2QRG7"
      }
    }, {
      "data" : {
        "id" : "846",
        "selected" : false,
        "regular" : "COQ2",
        "shared_name" : "E7EPM7",
        "Column_2" : "MitoCheck",
        "SUID" : 846,
        "name" : "E7EPM7"
      }
    }, {
      "data" : {
        "id" : "845",
        "selected" : false,
        "regular" : "COQ2",
        "shared_name" : "H0YAI0",
        "Column_2" : "MitoCheck",
        "SUID" : 845,
        "name" : "H0YAI0"
      }
    }, {
      "data" : {
        "id" : "844",
        "selected" : false,
        "regular" : "COQ2",
        "shared_name" : "Q96H96",
        "Column_2" : "MitoCheck",
        "SUID" : 844,
        "name" : "Q96H96"
      }
    }, {
      "data" : {
        "id" : "843",
        "selected" : false,
        "regular" : "CTNNB1",
        "shared_name" : "E9PDF9",
        "Column_2" : "MitoCheck",
        "SUID" : 843,
        "name" : "E9PDF9"
      }
    }, {
      "data" : {
        "id" : "842",
        "selected" : false,
        "regular" : "CTNNB1",
        "shared_name" : "E7EMJ5",
        "Column_2" : "MitoCheck",
        "SUID" : 842,
        "name" : "E7EMJ5"
      }
    }, {
      "data" : {
        "id" : "841",
        "selected" : false,
        "regular" : "CTNNB1",
        "shared_name" : "B4DGU4",
        "Column_2" : "MitoCheck",
        "SUID" : 841,
        "name" : "B4DGU4"
      }
    }, {
      "data" : {
        "id" : "840",
        "selected" : false,
        "regular" : "CTNNB1",
        "shared_name" : "C9JV16",
        "Column_2" : "MitoCheck",
        "SUID" : 840,
        "name" : "C9JV16"
      }
    }, {
      "data" : {
        "id" : "839",
        "selected" : false,
        "regular" : "CTNNB1",
        "shared_name" : "C9IZ65",
        "Column_2" : "MitoCheck",
        "SUID" : 839,
        "name" : "C9IZ65"
      }
    }, {
      "data" : {
        "id" : "838",
        "selected" : false,
        "regular" : "CTNNB1",
        "shared_name" : "E7EV28",
        "Column_2" : "MitoCheck",
        "SUID" : 838,
        "name" : "E7EV28"
      }
    }, {
      "data" : {
        "id" : "837",
        "selected" : false,
        "regular" : "CTRC",
        "shared_name" : "Q99895",
        "Column_2" : "MitoCheck",
        "SUID" : 837,
        "name" : "Q99895"
      }
    }, {
      "data" : {
        "id" : "836",
        "selected" : false,
        "regular" : "DKFZp779K0837",
        "shared_name" : "Q68DR9",
        "Column_2" : "MitoCheck",
        "SUID" : 836,
        "name" : "Q68DR9"
      }
    }, {
      "data" : {
        "id" : "835",
        "selected" : false,
        "regular" : "CWF19L2",
        "shared_name" : "H0YE03",
        "Column_2" : "MitoCheck",
        "SUID" : 835,
        "name" : "H0YE03"
      }
    }, {
      "data" : {
        "id" : "834",
        "selected" : false,
        "regular" : "CWF19L2",
        "shared_name" : "H7C3G7",
        "Column_2" : "MitoCheck",
        "SUID" : 834,
        "name" : "H7C3G7"
      }
    }, {
      "data" : {
        "id" : "833",
        "selected" : false,
        "regular" : "CWF19L2",
        "shared_name" : "Q2TBE0",
        "Column_2" : "MitoCheck",
        "SUID" : 833,
        "name" : "Q2TBE0"
      }
    }, {
      "data" : {
        "id" : "832",
        "selected" : false,
        "regular" : "CXXC1",
        "shared_name" : "K7EQZ1",
        "Column_2" : "MitoCheck",
        "SUID" : 832,
        "name" : "K7EQZ1"
      }
    }, {
      "data" : {
        "id" : "831",
        "selected" : false,
        "regular" : "CXXC1",
        "shared_name" : "K7EKZ6",
        "Column_2" : "MitoCheck",
        "SUID" : 831,
        "name" : "K7EKZ6"
      }
    }, {
      "data" : {
        "id" : "830",
        "selected" : false,
        "regular" : "CXXC1",
        "shared_name" : "K7EQ21",
        "Column_2" : "MitoCheck",
        "SUID" : 830,
        "name" : "K7EQ21"
      }
    }, {
      "data" : {
        "id" : "829",
        "selected" : false,
        "regular" : "CXXC1",
        "shared_name" : "K7EJR0",
        "Column_2" : "MitoCheck",
        "SUID" : 829,
        "name" : "K7EJR0"
      }
    }, {
      "data" : {
        "id" : "828",
        "selected" : false,
        "regular" : "CXorf24",
        "shared_name" : "Q8TB33",
        "Column_2" : "MitoCheck",
        "SUID" : 828,
        "name" : "Q8TB33"
      }
    }, {
      "data" : {
        "id" : "827",
        "selected" : false,
        "regular" : "CYP4A22",
        "shared_name" : "Q5TCH5",
        "Column_2" : "MitoCheck",
        "SUID" : 827,
        "name" : "Q5TCH5"
      }
    }, {
      "data" : {
        "id" : "826",
        "selected" : false,
        "regular" : "CYP4A22",
        "shared_name" : "Q5TCH4",
        "Column_2" : "MitoCheck",
        "SUID" : 826,
        "name" : "Q5TCH4"
      }
    }, {
      "data" : {
        "id" : "825",
        "selected" : false,
        "regular" : "DCT",
        "shared_name" : "P40126",
        "Column_2" : "MitoCheck",
        "SUID" : 825,
        "name" : "P40126"
      }
    }, {
      "data" : {
        "id" : "824",
        "selected" : false,
        "regular" : "DDX19B",
        "shared_name" : "H3BMQ5",
        "Column_2" : "MitoCheck",
        "SUID" : 824,
        "name" : "H3BMQ5"
      }
    }, {
      "data" : {
        "id" : "823",
        "selected" : false,
        "regular" : "DDX19B",
        "shared_name" : "H3BPV3",
        "Column_2" : "MitoCheck",
        "SUID" : 823,
        "name" : "H3BPV3"
      }
    }, {
      "data" : {
        "id" : "822",
        "selected" : false,
        "regular" : "DDX19B",
        "shared_name" : "H3BUH0",
        "Column_2" : "MitoCheck",
        "SUID" : 822,
        "name" : "H3BUH0"
      }
    }, {
      "data" : {
        "id" : "821",
        "selected" : false,
        "regular" : "DDX19B",
        "shared_name" : "H3BQK0",
        "Column_2" : "MitoCheck",
        "SUID" : 821,
        "name" : "H3BQK0"
      }
    }, {
      "data" : {
        "id" : "820",
        "selected" : false,
        "regular" : "DDX19B",
        "shared_name" : "H3BMV7",
        "Column_2" : "MitoCheck",
        "SUID" : 820,
        "name" : "H3BMV7"
      }
    }, {
      "data" : {
        "id" : "819",
        "selected" : false,
        "regular" : "DDX19B",
        "shared_name" : "H3BTX1",
        "Column_2" : "MitoCheck",
        "SUID" : 819,
        "name" : "H3BTX1"
      }
    }, {
      "data" : {
        "id" : "818",
        "selected" : false,
        "regular" : "DDX60",
        "shared_name" : "H0Y9B2",
        "Column_2" : "MitoCheck",
        "SUID" : 818,
        "name" : "H0Y9B2"
      }
    }, {
      "data" : {
        "id" : "817",
        "selected" : false,
        "regular" : "DDX60",
        "shared_name" : "D6R944",
        "Column_2" : "MitoCheck",
        "SUID" : 817,
        "name" : "D6R944"
      }
    }, {
      "data" : {
        "id" : "816",
        "selected" : false,
        "regular" : "DDX60",
        "shared_name" : "H0Y8Z7",
        "Column_2" : "MitoCheck",
        "SUID" : 816,
        "name" : "H0Y8Z7"
      }
    }, {
      "data" : {
        "id" : "815",
        "selected" : false,
        "regular" : "DDX60",
        "shared_name" : "Q8IY21",
        "Column_2" : "MitoCheck",
        "SUID" : 815,
        "name" : "Q8IY21"
      }
    }, {
      "data" : {
        "id" : "814",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "B3KWN5",
        "Column_2" : "MitoCheck",
        "SUID" : 814,
        "name" : "B3KWN5"
      }
    }, {
      "data" : {
        "id" : "813",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "E9PIS3",
        "Column_2" : "MitoCheck",
        "SUID" : 813,
        "name" : "E9PIS3"
      }
    }, {
      "data" : {
        "id" : "812",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "H0YDV6",
        "Column_2" : "MitoCheck",
        "SUID" : 812,
        "name" : "H0YDV6"
      }
    }, {
      "data" : {
        "id" : "811",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "H0YDE6",
        "Column_2" : "MitoCheck",
        "SUID" : 811,
        "name" : "H0YDE6"
      }
    }, {
      "data" : {
        "id" : "810",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "H0YEA8",
        "Column_2" : "MitoCheck",
        "SUID" : 810,
        "name" : "H0YEA8"
      }
    }, {
      "data" : {
        "id" : "809",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "H0YDS8",
        "Column_2" : "MitoCheck",
        "SUID" : 809,
        "name" : "H0YDS8"
      }
    }, {
      "data" : {
        "id" : "808",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "B4DFB6",
        "Column_2" : "MitoCheck",
        "SUID" : 808,
        "name" : "B4DFB6"
      }
    }, {
      "data" : {
        "id" : "807",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "H0YE63",
        "Column_2" : "MitoCheck",
        "SUID" : 807,
        "name" : "H0YE63"
      }
    }, {
      "data" : {
        "id" : "806",
        "selected" : false,
        "regular" : "DENND5A",
        "shared_name" : "H0YCW5",
        "Column_2" : "MitoCheck",
        "SUID" : 806,
        "name" : "H0YCW5"
      }
    }, {
      "data" : {
        "id" : "805",
        "selected" : false,
        "regular" : "DFNA5",
        "shared_name" : "H7C3W1",
        "Column_2" : "MitoCheck",
        "SUID" : 805,
        "name" : "H7C3W1"
      }
    }, {
      "data" : {
        "id" : "804",
        "selected" : false,
        "regular" : "DFNA5",
        "shared_name" : "H7BZJ0",
        "Column_2" : "MitoCheck",
        "SUID" : 804,
        "name" : "H7BZJ0"
      }
    }, {
      "data" : {
        "id" : "803",
        "selected" : false,
        "regular" : "DFNA5",
        "shared_name" : "H7C147",
        "Column_2" : "MitoCheck",
        "SUID" : 803,
        "name" : "H7C147"
      }
    }, {
      "data" : {
        "id" : "802",
        "selected" : false,
        "regular" : "DFNA5",
        "shared_name" : "H7C0L2",
        "Column_2" : "MitoCheck",
        "SUID" : 802,
        "name" : "H7C0L2"
      }
    }, {
      "data" : {
        "id" : "801",
        "selected" : false,
        "regular" : "DFNA5",
        "shared_name" : "C9JSR4",
        "Column_2" : "MitoCheck",
        "SUID" : 801,
        "name" : "C9JSR4"
      }
    }, {
      "data" : {
        "id" : "800",
        "selected" : false,
        "regular" : "DNAJB7",
        "shared_name" : "Q7Z6W7",
        "Column_2" : "MitoCheck",
        "SUID" : 800,
        "name" : "Q7Z6W7"
      }
    }, {
      "data" : {
        "id" : "799",
        "selected" : false,
        "regular" : "DNAJC5",
        "shared_name" : "Q9H3Z4",
        "Column_2" : "MitoCheck",
        "SUID" : 799,
        "name" : "Q9H3Z4"
      }
    }, {
      "data" : {
        "id" : "798",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7ELJ8",
        "Column_2" : "MitoCheck",
        "SUID" : 798,
        "name" : "K7ELJ8"
      }
    }, {
      "data" : {
        "id" : "797",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EN19",
        "Column_2" : "MitoCheck",
        "SUID" : 797,
        "name" : "K7EN19"
      }
    }, {
      "data" : {
        "id" : "796",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EPP7",
        "Column_2" : "MitoCheck",
        "SUID" : 796,
        "name" : "K7EPP7"
      }
    }, {
      "data" : {
        "id" : "795",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EJL5",
        "Column_2" : "MitoCheck",
        "SUID" : 795,
        "name" : "K7EJL5"
      }
    }, {
      "data" : {
        "id" : "794",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EJ24",
        "Column_2" : "MitoCheck",
        "SUID" : 794,
        "name" : "K7EJ24"
      }
    }, {
      "data" : {
        "id" : "793",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EQ73",
        "Column_2" : "MitoCheck",
        "SUID" : 793,
        "name" : "K7EQ73"
      }
    }, {
      "data" : {
        "id" : "792",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EJE9",
        "Column_2" : "MitoCheck",
        "SUID" : 792,
        "name" : "K7EJE9"
      }
    }, {
      "data" : {
        "id" : "791",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7ENB7",
        "Column_2" : "MitoCheck",
        "SUID" : 791,
        "name" : "K7ENB7"
      }
    }, {
      "data" : {
        "id" : "790",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EJV7",
        "Column_2" : "MitoCheck",
        "SUID" : 790,
        "name" : "K7EJV7"
      }
    }, {
      "data" : {
        "id" : "789",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7ER44",
        "Column_2" : "MitoCheck",
        "SUID" : 789,
        "name" : "K7ER44"
      }
    }, {
      "data" : {
        "id" : "788",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7ESP1",
        "Column_2" : "MitoCheck",
        "SUID" : 788,
        "name" : "K7ESP1"
      }
    }, {
      "data" : {
        "id" : "787",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EK03",
        "Column_2" : "MitoCheck",
        "SUID" : 787,
        "name" : "K7EK03"
      }
    }, {
      "data" : {
        "id" : "786",
        "selected" : false,
        "regular" : "DNAJC7",
        "shared_name" : "K7EIH8",
        "Column_2" : "MitoCheck",
        "SUID" : 786,
        "name" : "K7EIH8"
      }
    }, {
      "data" : {
        "id" : "785",
        "selected" : false,
        "regular" : "DPEP1",
        "shared_name" : "H3BP43",
        "Column_2" : "MitoCheck",
        "SUID" : 785,
        "name" : "H3BP43"
      }
    }, {
      "data" : {
        "id" : "784",
        "selected" : false,
        "regular" : "DPEP1",
        "shared_name" : "H3BQS5",
        "Column_2" : "MitoCheck",
        "SUID" : 784,
        "name" : "H3BQS5"
      }
    }, {
      "data" : {
        "id" : "783",
        "selected" : false,
        "regular" : "DPEP1",
        "shared_name" : "P16444",
        "Column_2" : "MitoCheck",
        "SUID" : 783,
        "name" : "P16444"
      }
    }, {
      "data" : {
        "id" : "782",
        "selected" : false,
        "regular" : "ELMOD2",
        "shared_name" : "D6RHX2",
        "Column_2" : "MitoCheck",
        "SUID" : 782,
        "name" : "D6RHX2"
      }
    }, {
      "data" : {
        "id" : "781",
        "selected" : false,
        "regular" : "ELMOD2",
        "shared_name" : "D6RBS5",
        "Column_2" : "MitoCheck",
        "SUID" : 781,
        "name" : "D6RBS5"
      }
    }, {
      "data" : {
        "id" : "780",
        "selected" : false,
        "regular" : "ELMOD2",
        "shared_name" : "V9GY58",
        "Column_2" : "MitoCheck",
        "SUID" : 780,
        "name" : "V9GY58"
      }
    }, {
      "data" : {
        "id" : "779",
        "selected" : false,
        "regular" : "ELMOD2",
        "shared_name" : "Q8IZ81",
        "Column_2" : "MitoCheck",
        "SUID" : 779,
        "name" : "Q8IZ81"
      }
    }, {
      "data" : {
        "id" : "778",
        "selected" : false,
        "regular" : "ELMOD2",
        "shared_name" : "D6RJB5",
        "Column_2" : "MitoCheck",
        "SUID" : 778,
        "name" : "D6RJB5"
      }
    }, {
      "data" : {
        "id" : "777",
        "selected" : false,
        "regular" : "GOLGA8M",
        "shared_name" : "H3BSY2",
        "Column_2" : "MitoCheck",
        "SUID" : 777,
        "name" : "H3BSY2"
      }
    }, {
      "data" : {
        "id" : "776",
        "selected" : false,
        "regular" : "ERC1",
        "shared_name" : "K7EPD6",
        "Column_2" : "MitoCheck",
        "SUID" : 776,
        "name" : "K7EPD6"
      }
    }, {
      "data" : {
        "id" : "775",
        "selected" : false,
        "regular" : "ERC1",
        "shared_name" : "K7EKH8",
        "Column_2" : "MitoCheck",
        "SUID" : 775,
        "name" : "K7EKH8"
      }
    }, {
      "data" : {
        "id" : "774",
        "selected" : false,
        "regular" : "ERC1",
        "shared_name" : "K7EIZ7",
        "Column_2" : "MitoCheck",
        "SUID" : 774,
        "name" : "K7EIZ7"
      }
    }, {
      "data" : {
        "id" : "773",
        "selected" : false,
        "regular" : "ERC1",
        "shared_name" : "G8JLD3",
        "Column_2" : "MitoCheck",
        "SUID" : 773,
        "name" : "G8JLD3"
      }
    }, {
      "data" : {
        "id" : "772",
        "selected" : false,
        "regular" : "ERC1",
        "shared_name" : "K7EPP6",
        "Column_2" : "MitoCheck",
        "SUID" : 772,
        "name" : "K7EPP6"
      }
    }, {
      "data" : {
        "id" : "771",
        "selected" : false,
        "regular" : "ERC1",
        "shared_name" : "K7EP25",
        "Column_2" : "MitoCheck",
        "SUID" : 771,
        "name" : "K7EP25"
      }
    }, {
      "data" : {
        "id" : "770",
        "selected" : false,
        "regular" : "EXTL3",
        "shared_name" : "E5RK02",
        "Column_2" : "MitoCheck",
        "SUID" : 770,
        "name" : "E5RK02"
      }
    }, {
      "data" : {
        "id" : "769",
        "selected" : false,
        "regular" : "EXTL3",
        "shared_name" : "E7ET85",
        "Column_2" : "MitoCheck",
        "SUID" : 769,
        "name" : "E7ET85"
      }
    }, {
      "data" : {
        "id" : "768",
        "selected" : false,
        "regular" : "EXTL3",
        "shared_name" : "H0YBJ7",
        "Column_2" : "MitoCheck",
        "SUID" : 768,
        "name" : "H0YBJ7"
      }
    }, {
      "data" : {
        "id" : "767",
        "selected" : false,
        "regular" : "EXTL3",
        "shared_name" : "H0YB01",
        "Column_2" : "MitoCheck",
        "SUID" : 767,
        "name" : "H0YB01"
      }
    }, {
      "data" : {
        "id" : "766",
        "selected" : false,
        "regular" : "EXTL3",
        "shared_name" : "O43909",
        "Column_2" : "MitoCheck",
        "SUID" : 766,
        "name" : "O43909"
      }
    }, {
      "data" : {
        "id" : "765",
        "selected" : false,
        "regular" : "EXTL3",
        "shared_name" : "E5RIV6",
        "Column_2" : "MitoCheck",
        "SUID" : 765,
        "name" : "E5RIV6"
      }
    }, {
      "data" : {
        "id" : "764",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "K7EJU6",
        "Column_2" : "MitoCheck",
        "SUID" : 764,
        "name" : "K7EJU6"
      }
    }, {
      "data" : {
        "id" : "763",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "K7ENP2",
        "Column_2" : "MitoCheck",
        "SUID" : 763,
        "name" : "K7ENP2"
      }
    }, {
      "data" : {
        "id" : "762",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "K7ESB9",
        "Column_2" : "MitoCheck",
        "SUID" : 762,
        "name" : "K7ESB9"
      }
    }, {
      "data" : {
        "id" : "761",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "K7EK66",
        "Column_2" : "MitoCheck",
        "SUID" : 761,
        "name" : "K7EK66"
      }
    }, {
      "data" : {
        "id" : "760",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "K7EPC0",
        "Column_2" : "MitoCheck",
        "SUID" : 760,
        "name" : "K7EPC0"
      }
    }, {
      "data" : {
        "id" : "759",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "K7EK26",
        "Column_2" : "MitoCheck",
        "SUID" : 759,
        "name" : "K7EK26"
      }
    }, {
      "data" : {
        "id" : "758",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "K7EM79",
        "Column_2" : "MitoCheck",
        "SUID" : 758,
        "name" : "K7EM79"
      }
    }, {
      "data" : {
        "id" : "757",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "K7EIH5",
        "Column_2" : "MitoCheck",
        "SUID" : 757,
        "name" : "K7EIH5"
      }
    }, {
      "data" : {
        "id" : "756",
        "selected" : false,
        "regular" : "EZH1",
        "shared_name" : "Q92800",
        "Column_2" : "MitoCheck",
        "SUID" : 756,
        "name" : "Q92800"
      }
    }, {
      "data" : {
        "id" : "755",
        "selected" : false,
        "regular" : "F12",
        "shared_name" : "P00748",
        "Column_2" : "MitoCheck",
        "SUID" : 755,
        "name" : "P00748"
      }
    }, {
      "data" : {
        "id" : "754",
        "selected" : false,
        "regular" : "ABHD17B",
        "shared_name" : "Q5VST6",
        "Column_2" : "MitoCheck",
        "SUID" : 754,
        "name" : "Q5VST6"
      }
    }, {
      "data" : {
        "id" : "753",
        "selected" : false,
        "regular" : "FAM184B",
        "shared_name" : "Q9ULE4",
        "Column_2" : "MitoCheck",
        "SUID" : 753,
        "name" : "Q9ULE4"
      }
    }, {
      "data" : {
        "id" : "752",
        "selected" : false,
        "regular" : "FAM198A",
        "shared_name" : "Q9UFP1",
        "Column_2" : "MitoCheck",
        "SUID" : 752,
        "name" : "Q9UFP1"
      }
    }, {
      "data" : {
        "id" : "751",
        "selected" : false,
        "regular" : "FAM198A",
        "shared_name" : "F5H4W4",
        "Column_2" : "MitoCheck",
        "SUID" : 751,
        "name" : "F5H4W4"
      }
    }, {
      "data" : {
        "id" : "750",
        "selected" : false,
        "regular" : "FAM25A",
        "shared_name" : "B3EWG3",
        "Column_2" : "MitoCheck",
        "SUID" : 750,
        "name" : "B3EWG3"
      }
    }, {
      "data" : {
        "id" : "749",
        "selected" : false,
        "regular" : "FAM32A",
        "shared_name" : "K7ELZ8",
        "Column_2" : "MitoCheck",
        "SUID" : 749,
        "name" : "K7ELZ8"
      }
    }, {
      "data" : {
        "id" : "748",
        "selected" : false,
        "regular" : "FAM32A",
        "shared_name" : "K7EIY1",
        "Column_2" : "MitoCheck",
        "SUID" : 748,
        "name" : "K7EIY1"
      }
    }, {
      "data" : {
        "id" : "747",
        "selected" : false,
        "regular" : "FAM32A",
        "shared_name" : "K7ENN5",
        "Column_2" : "MitoCheck",
        "SUID" : 747,
        "name" : "K7ENN5"
      }
    }, {
      "data" : {
        "id" : "746",
        "selected" : false,
        "regular" : "FAM32A",
        "shared_name" : "Q9Y421",
        "Column_2" : "MitoCheck",
        "SUID" : 746,
        "name" : "Q9Y421"
      }
    }, {
      "data" : {
        "id" : "745",
        "selected" : false,
        "regular" : "FAM43B",
        "shared_name" : "Q6ZT52",
        "Column_2" : "MitoCheck",
        "SUID" : 745,
        "name" : "Q6ZT52"
      }
    }, {
      "data" : {
        "id" : "744",
        "selected" : false,
        "regular" : "TMEM255A",
        "shared_name" : "E5RFR0",
        "Column_2" : "MitoCheck",
        "SUID" : 744,
        "name" : "E5RFR0"
      }
    }, {
      "data" : {
        "id" : "743",
        "selected" : false,
        "regular" : "TMEM255A",
        "shared_name" : "Q5JRV8",
        "Column_2" : "MitoCheck",
        "SUID" : 743,
        "name" : "Q5JRV8"
      }
    }, {
      "data" : {
        "id" : "742",
        "selected" : false,
        "regular" : "FAM71C",
        "shared_name" : "Q8NEG0",
        "Column_2" : "MitoCheck",
        "SUID" : 742,
        "name" : "Q8NEG0"
      }
    }, {
      "data" : {
        "id" : "741",
        "selected" : false,
        "regular" : "FAM78A",
        "shared_name" : "Q5JUQ2",
        "Column_2" : "MitoCheck",
        "SUID" : 741,
        "name" : "Q5JUQ2"
      }
    }, {
      "data" : {
        "id" : "740",
        "selected" : false,
        "regular" : "FAM78A",
        "shared_name" : "Q5JUQ1",
        "Column_2" : "MitoCheck",
        "SUID" : 740,
        "name" : "Q5JUQ1"
      }
    }, {
      "data" : {
        "id" : "739",
        "selected" : false,
        "regular" : "FAM78A",
        "shared_name" : "Q5JUQ0",
        "Column_2" : "MitoCheck",
        "SUID" : 739,
        "name" : "Q5JUQ0"
      }
    }, {
      "data" : {
        "id" : "738",
        "selected" : false,
        "regular" : "FBXO6",
        "shared_name" : "J3KQ72",
        "Column_2" : "MitoCheck",
        "SUID" : 738,
        "name" : "J3KQ72"
      }
    }, {
      "data" : {
        "id" : "737",
        "selected" : false,
        "regular" : "FGD5",
        "shared_name" : "B7ZM68",
        "Column_2" : "MitoCheck",
        "SUID" : 737,
        "name" : "B7ZM68"
      }
    }, {
      "data" : {
        "id" : "736",
        "selected" : false,
        "regular" : "FGD5",
        "shared_name" : "H7C0G2",
        "Column_2" : "MitoCheck",
        "SUID" : 736,
        "name" : "H7C0G2"
      }
    }, {
      "data" : {
        "id" : "735",
        "selected" : false,
        "regular" : "FGFR3",
        "shared_name" : "F8W9L4",
        "Column_2" : "MitoCheck",
        "SUID" : 735,
        "name" : "F8W9L4"
      }
    }, {
      "data" : {
        "id" : "734",
        "selected" : false,
        "regular" : "FGFR3",
        "shared_name" : "Q96T34",
        "Column_2" : "MitoCheck",
        "SUID" : 734,
        "name" : "Q96T34"
      }
    }, {
      "data" : {
        "id" : "733",
        "selected" : false,
        "regular" : "FZD8",
        "shared_name" : "Q9H461",
        "Column_2" : "MitoCheck",
        "SUID" : 733,
        "name" : "Q9H461"
      }
    }, {
      "data" : {
        "id" : "732",
        "selected" : false,
        "regular" : "GALR3",
        "shared_name" : "O60755",
        "Column_2" : "MitoCheck",
        "SUID" : 732,
        "name" : "O60755"
      }
    }, {
      "data" : {
        "id" : "731",
        "selected" : false,
        "regular" : "GAS8",
        "shared_name" : "H3BQT7",
        "Column_2" : "MitoCheck",
        "SUID" : 731,
        "name" : "H3BQT7"
      }
    }, {
      "data" : {
        "id" : "730",
        "selected" : false,
        "regular" : "GAS8",
        "shared_name" : "H3BP65",
        "Column_2" : "MitoCheck",
        "SUID" : 730,
        "name" : "H3BP65"
      }
    }, {
      "data" : {
        "id" : "729",
        "selected" : false,
        "regular" : "GAS8",
        "shared_name" : "H3BUA7",
        "Column_2" : "MitoCheck",
        "SUID" : 729,
        "name" : "H3BUA7"
      }
    }, {
      "data" : {
        "id" : "728",
        "selected" : false,
        "regular" : "GAS8",
        "shared_name" : "H3BNL3",
        "Column_2" : "MitoCheck",
        "SUID" : 728,
        "name" : "H3BNL3"
      }
    }, {
      "data" : {
        "id" : "727",
        "selected" : false,
        "regular" : "GAS8",
        "shared_name" : "H3BME0",
        "Column_2" : "MitoCheck",
        "SUID" : 727,
        "name" : "H3BME0"
      }
    }, {
      "data" : {
        "id" : "726",
        "selected" : false,
        "regular" : "GBX2",
        "shared_name" : "F8VY47",
        "Column_2" : "MitoCheck",
        "SUID" : 726,
        "name" : "F8VY47"
      }
    }, {
      "data" : {
        "id" : "725",
        "selected" : false,
        "regular" : "GBX2",
        "shared_name" : "P52951",
        "Column_2" : "MitoCheck",
        "SUID" : 725,
        "name" : "P52951"
      }
    }, {
      "data" : {
        "id" : "724",
        "selected" : false,
        "regular" : "GDAP1",
        "shared_name" : "E5RGI2",
        "Column_2" : "MitoCheck",
        "SUID" : 724,
        "name" : "E5RGI2"
      }
    }, {
      "data" : {
        "id" : "723",
        "selected" : false,
        "regular" : "GDAP1",
        "shared_name" : "Q8TB36",
        "Column_2" : "MitoCheck",
        "SUID" : 723,
        "name" : "Q8TB36"
      }
    }, {
      "data" : {
        "id" : "722",
        "selected" : false,
        "regular" : "GDF3",
        "shared_name" : "Q9NR23",
        "Column_2" : "MitoCheck",
        "SUID" : 722,
        "name" : "Q9NR23"
      }
    }, {
      "data" : {
        "id" : "721",
        "selected" : false,
        "regular" : "GGTLC1",
        "shared_name" : "Q9BX51",
        "Column_2" : "MitoCheck",
        "SUID" : 721,
        "name" : "Q9BX51"
      }
    }, {
      "data" : {
        "id" : "720",
        "selected" : false,
        "regular" : "GLRA4",
        "shared_name" : "F8WCE1",
        "Column_2" : "MitoCheck",
        "SUID" : 720,
        "name" : "F8WCE1"
      }
    }, {
      "data" : {
        "id" : "719",
        "selected" : false,
        "regular" : "GLRA4",
        "shared_name" : "Q5JXX5",
        "Column_2" : "MitoCheck",
        "SUID" : 719,
        "name" : "Q5JXX5"
      }
    }, {
      "data" : {
        "id" : "718",
        "selected" : false,
        "regular" : "GNPAT",
        "shared_name" : "Q5TBH6",
        "Column_2" : "MitoCheck",
        "SUID" : 718,
        "name" : "Q5TBH6"
      }
    }, {
      "data" : {
        "id" : "717",
        "selected" : false,
        "regular" : "GNPAT",
        "shared_name" : "B4DNM9",
        "Column_2" : "MitoCheck",
        "SUID" : 717,
        "name" : "B4DNM9"
      }
    }, {
      "data" : {
        "id" : "716",
        "selected" : false,
        "regular" : "GNPAT",
        "shared_name" : "Q5TBH8",
        "Column_2" : "MitoCheck",
        "SUID" : 716,
        "name" : "Q5TBH8"
      }
    }, {
      "data" : {
        "id" : "715",
        "selected" : false,
        "regular" : "GNPAT",
        "shared_name" : "O15228",
        "Column_2" : "MitoCheck",
        "SUID" : 715,
        "name" : "O15228"
      }
    }, {
      "data" : {
        "id" : "714",
        "selected" : false,
        "regular" : "GP2",
        "shared_name" : "I3L2Z7",
        "Column_2" : "MitoCheck",
        "SUID" : 714,
        "name" : "I3L2Z7"
      }
    }, {
      "data" : {
        "id" : "713",
        "selected" : false,
        "regular" : "GP2",
        "shared_name" : "I3L4Y3",
        "Column_2" : "MitoCheck",
        "SUID" : 713,
        "name" : "I3L4Y3"
      }
    }, {
      "data" : {
        "id" : "712",
        "selected" : false,
        "regular" : "GP2",
        "shared_name" : "I3L3I2",
        "Column_2" : "MitoCheck",
        "SUID" : 712,
        "name" : "I3L3I2"
      }
    }, {
      "data" : {
        "id" : "711",
        "selected" : false,
        "regular" : "GP2",
        "shared_name" : "I3L486",
        "Column_2" : "MitoCheck",
        "SUID" : 711,
        "name" : "I3L486"
      }
    }, {
      "data" : {
        "id" : "710",
        "selected" : false,
        "regular" : "GP2",
        "shared_name" : "I3L324",
        "Column_2" : "MitoCheck",
        "SUID" : 710,
        "name" : "I3L324"
      }
    }, {
      "data" : {
        "id" : "709",
        "selected" : false,
        "regular" : "GPR1",
        "shared_name" : "C9JKF3",
        "Column_2" : "MitoCheck",
        "SUID" : 709,
        "name" : "C9JKF3"
      }
    }, {
      "data" : {
        "id" : "708",
        "selected" : false,
        "regular" : "GPR1",
        "shared_name" : "C9JQB7",
        "Column_2" : "MitoCheck",
        "SUID" : 708,
        "name" : "C9JQB7"
      }
    }, {
      "data" : {
        "id" : "707",
        "selected" : false,
        "regular" : "GPR1",
        "shared_name" : "C9J456",
        "Column_2" : "MitoCheck",
        "SUID" : 707,
        "name" : "C9J456"
      }
    }, {
      "data" : {
        "id" : "706",
        "selected" : false,
        "regular" : "GPR1",
        "shared_name" : "C9JCK1",
        "Column_2" : "MitoCheck",
        "SUID" : 706,
        "name" : "C9JCK1"
      }
    }, {
      "data" : {
        "id" : "705",
        "selected" : false,
        "regular" : "GPR1",
        "shared_name" : "C9JFR8",
        "Column_2" : "MitoCheck",
        "SUID" : 705,
        "name" : "C9JFR8"
      }
    }, {
      "data" : {
        "id" : "704",
        "selected" : false,
        "regular" : "GPR1",
        "shared_name" : "C9JSU0",
        "Column_2" : "MitoCheck",
        "SUID" : 704,
        "name" : "C9JSU0"
      }
    }, {
      "data" : {
        "id" : "703",
        "selected" : false,
        "regular" : "GPR1",
        "shared_name" : "P46091",
        "Column_2" : "MitoCheck",
        "SUID" : 703,
        "name" : "P46091"
      }
    }, {
      "data" : {
        "id" : "702",
        "selected" : false,
        "regular" : "GPR143",
        "shared_name" : "H7BZN6",
        "Column_2" : "MitoCheck",
        "SUID" : 702,
        "name" : "H7BZN6"
      }
    }, {
      "data" : {
        "id" : "701",
        "selected" : false,
        "regular" : "GPR143",
        "shared_name" : "P51810",
        "Column_2" : "MitoCheck",
        "SUID" : 701,
        "name" : "P51810"
      }
    }, {
      "data" : {
        "id" : "700",
        "selected" : false,
        "regular" : "GPR143",
        "shared_name" : "C9J9N1",
        "Column_2" : "MitoCheck",
        "SUID" : 700,
        "name" : "C9J9N1"
      }
    }, {
      "data" : {
        "id" : "699",
        "selected" : false,
        "regular" : "GSTA4",
        "shared_name" : "Q6P4G1",
        "Column_2" : "MitoCheck",
        "SUID" : 699,
        "name" : "Q6P4G1"
      }
    }, {
      "data" : {
        "id" : "698",
        "selected" : false,
        "regular" : "GSTA4",
        "shared_name" : "Q5JW88",
        "Column_2" : "MitoCheck",
        "SUID" : 698,
        "name" : "Q5JW88"
      }
    }, {
      "data" : {
        "id" : "697",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "F5H7C0",
        "Column_2" : "MitoCheck",
        "SUID" : 697,
        "name" : "F5H7C0"
      }
    }, {
      "data" : {
        "id" : "696",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "F5H257",
        "Column_2" : "MitoCheck",
        "SUID" : 696,
        "name" : "F5H257"
      }
    }, {
      "data" : {
        "id" : "695",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "H0YH10",
        "Column_2" : "MitoCheck",
        "SUID" : 695,
        "name" : "H0YH10"
      }
    }, {
      "data" : {
        "id" : "694",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "H0YF75",
        "Column_2" : "MitoCheck",
        "SUID" : 694,
        "name" : "H0YF75"
      }
    }, {
      "data" : {
        "id" : "693",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "F5H716",
        "Column_2" : "MitoCheck",
        "SUID" : 693,
        "name" : "F5H716"
      }
    }, {
      "data" : {
        "id" : "692",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "B0QY59",
        "Column_2" : "MitoCheck",
        "SUID" : 692,
        "name" : "B0QY59"
      }
    }, {
      "data" : {
        "id" : "691",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "F8WAZ4",
        "Column_2" : "MitoCheck",
        "SUID" : 691,
        "name" : "F8WAZ4"
      }
    }, {
      "data" : {
        "id" : "690",
        "selected" : false,
        "regular" : "GTPBP1",
        "shared_name" : "H0YGA8",
        "Column_2" : "MitoCheck",
        "SUID" : 690,
        "name" : "H0YGA8"
      }
    }, {
      "data" : {
        "id" : "689",
        "selected" : false,
        "regular" : "HAS2",
        "shared_name" : "Q92819",
        "Column_2" : "MitoCheck",
        "SUID" : 689,
        "name" : "Q92819"
      }
    }, {
      "data" : {
        "id" : "688",
        "selected" : false,
        "regular" : "MROH2A",
        "shared_name" : "F8VUA0",
        "Column_2" : "MitoCheck",
        "SUID" : 688,
        "name" : "F8VUA0"
      }
    }, {
      "data" : {
        "id" : "687",
        "selected" : false,
        "regular" : "MROH2A",
        "shared_name" : "C9IYW5",
        "Column_2" : "MitoCheck",
        "SUID" : 687,
        "name" : "C9IYW5"
      }
    }, {
      "data" : {
        "id" : "686",
        "selected" : false,
        "regular" : "HELQ",
        "shared_name" : "E3W980",
        "Column_2" : "MitoCheck",
        "SUID" : 686,
        "name" : "E3W980"
      }
    }, {
      "data" : {
        "id" : "685",
        "selected" : false,
        "regular" : "HELQ",
        "shared_name" : "E3W982",
        "Column_2" : "MitoCheck",
        "SUID" : 685,
        "name" : "E3W982"
      }
    }, {
      "data" : {
        "id" : "684",
        "selected" : false,
        "regular" : "HELQ",
        "shared_name" : "Q8TDG4",
        "Column_2" : "MitoCheck",
        "SUID" : 684,
        "name" : "Q8TDG4"
      }
    }, {
      "data" : {
        "id" : "683",
        "selected" : false,
        "regular" : "HINT3",
        "shared_name" : "Q9NQE9",
        "Column_2" : "MitoCheck",
        "SUID" : 683,
        "name" : "Q9NQE9"
      }
    }, {
      "data" : {
        "id" : "682",
        "selected" : false,
        "regular" : "HMGCLL1",
        "shared_name" : "B7Z212",
        "Column_2" : "MitoCheck",
        "SUID" : 682,
        "name" : "B7Z212"
      }
    }, {
      "data" : {
        "id" : "681",
        "selected" : false,
        "regular" : "HMGCLL1",
        "shared_name" : "G5E9S9",
        "Column_2" : "MitoCheck",
        "SUID" : 681,
        "name" : "G5E9S9"
      }
    }, {
      "data" : {
        "id" : "680",
        "selected" : false,
        "regular" : "HMGCLL1",
        "shared_name" : "B7Z4D4",
        "Column_2" : "MitoCheck",
        "SUID" : 680,
        "name" : "B7Z4D4"
      }
    }, {
      "data" : {
        "id" : "679",
        "selected" : false,
        "regular" : "HMGCLL1",
        "shared_name" : "D6RHJ2",
        "Column_2" : "MitoCheck",
        "SUID" : 679,
        "name" : "D6RHJ2"
      }
    }, {
      "data" : {
        "id" : "678",
        "selected" : false,
        "regular" : "HMGCLL1",
        "shared_name" : "Q8TB92",
        "Column_2" : "MitoCheck",
        "SUID" : 678,
        "name" : "Q8TB92"
      }
    }, {
      "data" : {
        "id" : "677",
        "selected" : false,
        "regular" : "IDO2",
        "shared_name" : "F5H5G0",
        "Column_2" : "MitoCheck",
        "SUID" : 677,
        "name" : "F5H5G0"
      }
    }, {
      "data" : {
        "id" : "676",
        "selected" : false,
        "regular" : "IDO2",
        "shared_name" : "Q6ZQW0",
        "Column_2" : "MitoCheck",
        "SUID" : 676,
        "name" : "Q6ZQW0"
      }
    }, {
      "data" : {
        "id" : "675",
        "selected" : false,
        "regular" : "IFNE",
        "shared_name" : "Q86WN2",
        "Column_2" : "MitoCheck",
        "SUID" : 675,
        "name" : "Q86WN2"
      }
    }, {
      "data" : {
        "id" : "674",
        "selected" : false,
        "regular" : "IL22",
        "shared_name" : "Q9GZX6",
        "Column_2" : "MitoCheck",
        "SUID" : 674,
        "name" : "Q9GZX6"
      }
    }, {
      "data" : {
        "id" : "673",
        "selected" : false,
        "regular" : "INHBA",
        "shared_name" : "P08476",
        "Column_2" : "MitoCheck",
        "SUID" : 673,
        "name" : "P08476"
      }
    }, {
      "data" : {
        "id" : "672",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "E5RJL5",
        "Column_2" : "MitoCheck",
        "SUID" : 672,
        "name" : "E5RJL5"
      }
    }, {
      "data" : {
        "id" : "671",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "E5RIN8",
        "Column_2" : "MitoCheck",
        "SUID" : 671,
        "name" : "E5RIN8"
      }
    }, {
      "data" : {
        "id" : "670",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "H0YC12",
        "Column_2" : "MitoCheck",
        "SUID" : 670,
        "name" : "H0YC12"
      }
    }, {
      "data" : {
        "id" : "669",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "H0YBS1",
        "Column_2" : "MitoCheck",
        "SUID" : 669,
        "name" : "H0YBS1"
      }
    }, {
      "data" : {
        "id" : "668",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "E5RJF0",
        "Column_2" : "MitoCheck",
        "SUID" : 668,
        "name" : "E5RJF0"
      }
    }, {
      "data" : {
        "id" : "667",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "H0YBQ1",
        "Column_2" : "MitoCheck",
        "SUID" : 667,
        "name" : "H0YBQ1"
      }
    }, {
      "data" : {
        "id" : "666",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "E5RH10",
        "Column_2" : "MitoCheck",
        "SUID" : 666,
        "name" : "E5RH10"
      }
    }, {
      "data" : {
        "id" : "665",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "Q75QN2",
        "Column_2" : "MitoCheck",
        "SUID" : 665,
        "name" : "Q75QN2"
      }
    }, {
      "data" : {
        "id" : "664",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "J3KNV5",
        "Column_2" : "MitoCheck",
        "SUID" : 664,
        "name" : "J3KNV5"
      }
    }, {
      "data" : {
        "id" : "663",
        "selected" : false,
        "regular" : "INTS8",
        "shared_name" : "E5RG48",
        "Column_2" : "MitoCheck",
        "SUID" : 663,
        "name" : "E5RG48"
      }
    }, {
      "data" : {
        "id" : "662",
        "selected" : false,
        "regular" : "ITGA3",
        "shared_name" : "H0YA32",
        "Column_2" : "MitoCheck",
        "SUID" : 662,
        "name" : "H0YA32"
      }
    }, {
      "data" : {
        "id" : "661",
        "selected" : false,
        "regular" : "ITGA3",
        "shared_name" : "B4DDT0",
        "Column_2" : "MitoCheck",
        "SUID" : 661,
        "name" : "B4DDT0"
      }
    }, {
      "data" : {
        "id" : "660",
        "selected" : false,
        "regular" : "ITGA3",
        "shared_name" : "D6R9X8",
        "Column_2" : "MitoCheck",
        "SUID" : 660,
        "name" : "D6R9X8"
      }
    }, {
      "data" : {
        "id" : "659",
        "selected" : false,
        "regular" : "ITGA3",
        "shared_name" : "K7EMU3",
        "Column_2" : "MitoCheck",
        "SUID" : 659,
        "name" : "K7EMU3"
      }
    }, {
      "data" : {
        "id" : "658",
        "selected" : false,
        "regular" : "ITGA3",
        "shared_name" : "H0YA49",
        "Column_2" : "MitoCheck",
        "SUID" : 658,
        "name" : "H0YA49"
      }
    }, {
      "data" : {
        "id" : "657",
        "selected" : false,
        "regular" : "ITGA3",
        "shared_name" : "K7EQJ2",
        "Column_2" : "MitoCheck",
        "SUID" : 657,
        "name" : "K7EQJ2"
      }
    }, {
      "data" : {
        "id" : "656",
        "selected" : false,
        "regular" : "ITGA3",
        "shared_name" : "P26006",
        "Column_2" : "MitoCheck",
        "SUID" : 656,
        "name" : "P26006"
      }
    }, {
      "data" : {
        "id" : "655",
        "selected" : false,
        "regular" : "ITM2B",
        "shared_name" : "U3KQ52",
        "Column_2" : "MitoCheck",
        "SUID" : 655,
        "name" : "U3KQ52"
      }
    }, {
      "data" : {
        "id" : "654",
        "selected" : false,
        "regular" : "ITM2B",
        "shared_name" : "Q5W0A2",
        "Column_2" : "MitoCheck",
        "SUID" : 654,
        "name" : "Q5W0A2"
      }
    }, {
      "data" : {
        "id" : "653",
        "selected" : false,
        "regular" : "ITM2B",
        "shared_name" : "Q9Y287",
        "Column_2" : "MitoCheck",
        "SUID" : 653,
        "name" : "Q9Y287"
      }
    }, {
      "data" : {
        "id" : "652",
        "selected" : false,
        "regular" : "ITM2B",
        "shared_name" : "U3KQL7",
        "Column_2" : "MitoCheck",
        "SUID" : 652,
        "name" : "U3KQL7"
      }
    }, {
      "data" : {
        "id" : "651",
        "selected" : false,
        "regular" : "JARID2",
        "shared_name" : "F5H590",
        "Column_2" : "MitoCheck",
        "SUID" : 651,
        "name" : "F5H590"
      }
    }, {
      "data" : {
        "id" : "650",
        "selected" : false,
        "regular" : "KCTD13",
        "shared_name" : "I3L108",
        "Column_2" : "MitoCheck",
        "SUID" : 650,
        "name" : "I3L108"
      }
    }, {
      "data" : {
        "id" : "649",
        "selected" : false,
        "regular" : "KCTD13",
        "shared_name" : "I3L1U2",
        "Column_2" : "MitoCheck",
        "SUID" : 649,
        "name" : "I3L1U2"
      }
    }, {
      "data" : {
        "id" : "648",
        "selected" : false,
        "regular" : "KCTD13",
        "shared_name" : "I3L3K4",
        "Column_2" : "MitoCheck",
        "SUID" : 648,
        "name" : "I3L3K4"
      }
    }, {
      "data" : {
        "id" : "647",
        "selected" : false,
        "regular" : "KCTD13",
        "shared_name" : "H3BM90",
        "Column_2" : "MitoCheck",
        "SUID" : 647,
        "name" : "H3BM90"
      }
    }, {
      "data" : {
        "id" : "646",
        "selected" : false,
        "regular" : "MTUS2",
        "shared_name" : "J3KQA9",
        "Column_2" : "MitoCheck",
        "SUID" : 646,
        "name" : "J3KQA9"
      }
    }, {
      "data" : {
        "id" : "645",
        "selected" : false,
        "regular" : "KLK15",
        "shared_name" : "M0QX22",
        "Column_2" : "MitoCheck",
        "SUID" : 645,
        "name" : "M0QX22"
      }
    }, {
      "data" : {
        "id" : "644",
        "selected" : false,
        "regular" : "KLK15",
        "shared_name" : "M0R2F7",
        "Column_2" : "MitoCheck",
        "SUID" : 644,
        "name" : "M0R2F7"
      }
    }, {
      "data" : {
        "id" : "643",
        "selected" : false,
        "regular" : "KLK15",
        "shared_name" : "M0R0D7",
        "Column_2" : "MitoCheck",
        "SUID" : 643,
        "name" : "M0R0D7"
      }
    }, {
      "data" : {
        "id" : "642",
        "selected" : false,
        "regular" : "KLK15",
        "shared_name" : "Q9H2R5",
        "Column_2" : "MitoCheck",
        "SUID" : 642,
        "name" : "Q9H2R5"
      }
    }, {
      "data" : {
        "id" : "641",
        "selected" : false,
        "regular" : "KNDC1",
        "shared_name" : "E7ETM1",
        "Column_2" : "MitoCheck",
        "SUID" : 641,
        "name" : "E7ETM1"
      }
    }, {
      "data" : {
        "id" : "640",
        "selected" : false,
        "regular" : "KRT18",
        "shared_name" : "F8VZY9",
        "Column_2" : "MitoCheck",
        "SUID" : 640,
        "name" : "F8VZY9"
      }
    }, {
      "data" : {
        "id" : "639",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "E5RK79",
        "Column_2" : "MitoCheck",
        "SUID" : 639,
        "name" : "E5RK79"
      }
    }, {
      "data" : {
        "id" : "638",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "H0Y351",
        "Column_2" : "MitoCheck",
        "SUID" : 638,
        "name" : "H0Y351"
      }
    }, {
      "data" : {
        "id" : "637",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "E5RFQ2",
        "Column_2" : "MitoCheck",
        "SUID" : 637,
        "name" : "E5RFQ2"
      }
    }, {
      "data" : {
        "id" : "636",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "H0YAP9",
        "Column_2" : "MitoCheck",
        "SUID" : 636,
        "name" : "H0YAP9"
      }
    }, {
      "data" : {
        "id" : "635",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "E5RFD7",
        "Column_2" : "MitoCheck",
        "SUID" : 635,
        "name" : "E5RFD7"
      }
    }, {
      "data" : {
        "id" : "634",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "Q6LET9",
        "Column_2" : "MitoCheck",
        "SUID" : 634,
        "name" : "Q6LET9"
      }
    }, {
      "data" : {
        "id" : "633",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "E5RHF3",
        "Column_2" : "MitoCheck",
        "SUID" : 633,
        "name" : "E5RHF3"
      }
    }, {
      "data" : {
        "id" : "632",
        "selected" : false,
        "regular" : "LAMA4",
        "shared_name" : "H0YAQ5",
        "Column_2" : "MitoCheck",
        "SUID" : 632,
        "name" : "H0YAQ5"
      }
    }, {
      "data" : {
        "id" : "631",
        "selected" : false,
        "regular" : "LCE1D",
        "shared_name" : "Q5T752",
        "Column_2" : "MitoCheck",
        "SUID" : 631,
        "name" : "Q5T752"
      }
    }, {
      "data" : {
        "id" : "630",
        "selected" : false,
        "regular" : "LEMD1",
        "shared_name" : "Q68G75",
        "Column_2" : "MitoCheck",
        "SUID" : 630,
        "name" : "Q68G75"
      }
    }, {
      "data" : {
        "id" : "629",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "H0YNK7",
        "Column_2" : "MitoCheck",
        "SUID" : 629,
        "name" : "H0YNK7"
      }
    }, {
      "data" : {
        "id" : "628",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "H3BMW2",
        "Column_2" : "MitoCheck",
        "SUID" : 628,
        "name" : "H3BMW2"
      }
    }, {
      "data" : {
        "id" : "627",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "H3BM59",
        "Column_2" : "MitoCheck",
        "SUID" : 627,
        "name" : "H3BM59"
      }
    }, {
      "data" : {
        "id" : "626",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "H3BS32",
        "Column_2" : "MitoCheck",
        "SUID" : 626,
        "name" : "H3BS32"
      }
    }, {
      "data" : {
        "id" : "625",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "H0YMX3",
        "Column_2" : "MitoCheck",
        "SUID" : 625,
        "name" : "H0YMX3"
      }
    }, {
      "data" : {
        "id" : "624",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "H3BQ49",
        "Column_2" : "MitoCheck",
        "SUID" : 624,
        "name" : "H3BQ49"
      }
    }, {
      "data" : {
        "id" : "623",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "H3BMN3",
        "Column_2" : "MitoCheck",
        "SUID" : 623,
        "name" : "H3BMN3"
      }
    }, {
      "data" : {
        "id" : "622",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "H3BN48",
        "Column_2" : "MitoCheck",
        "SUID" : 622,
        "name" : "H3BN48"
      }
    }, {
      "data" : {
        "id" : "621",
        "selected" : false,
        "regular" : "LINGO1",
        "shared_name" : "Q96FE5",
        "Column_2" : "MitoCheck",
        "SUID" : 621,
        "name" : "Q96FE5"
      }
    }, {
      "data" : {
        "id" : "620",
        "selected" : false,
        "regular" : "LIX1L",
        "shared_name" : "Q8IVB5",
        "Column_2" : "MitoCheck",
        "SUID" : 620,
        "name" : "Q8IVB5"
      }
    }, {
      "data" : {
        "id" : "619",
        "selected" : false,
        "regular" : "LRRC27",
        "shared_name" : "B4DJ72",
        "Column_2" : "MitoCheck",
        "SUID" : 619,
        "name" : "B4DJ72"
      }
    }, {
      "data" : {
        "id" : "618",
        "selected" : false,
        "regular" : "LRRC27",
        "shared_name" : "B4DW88",
        "Column_2" : "MitoCheck",
        "SUID" : 618,
        "name" : "B4DW88"
      }
    }, {
      "data" : {
        "id" : "617",
        "selected" : false,
        "regular" : "LRRC27",
        "shared_name" : "Q9C0I9",
        "Column_2" : "MitoCheck",
        "SUID" : 617,
        "name" : "Q9C0I9"
      }
    }, {
      "data" : {
        "id" : "616",
        "selected" : false,
        "regular" : "LRRC27",
        "shared_name" : "H0Y4N5",
        "Column_2" : "MitoCheck",
        "SUID" : 616,
        "name" : "H0Y4N5"
      }
    }, {
      "data" : {
        "id" : "615",
        "selected" : false,
        "regular" : "LRRFIP2",
        "shared_name" : "C9J0U5",
        "Column_2" : "MitoCheck",
        "SUID" : 615,
        "name" : "C9J0U5"
      }
    }, {
      "data" : {
        "id" : "614",
        "selected" : false,
        "regular" : "LRRFIP2",
        "shared_name" : "H7C3N9",
        "Column_2" : "MitoCheck",
        "SUID" : 614,
        "name" : "H7C3N9"
      }
    }, {
      "data" : {
        "id" : "613",
        "selected" : false,
        "regular" : "LRRFIP2",
        "shared_name" : "C9JSU1",
        "Column_2" : "MitoCheck",
        "SUID" : 613,
        "name" : "C9JSU1"
      }
    }, {
      "data" : {
        "id" : "612",
        "selected" : false,
        "regular" : "LRRFIP2",
        "shared_name" : "A8MXR0",
        "Column_2" : "MitoCheck",
        "SUID" : 612,
        "name" : "A8MXR0"
      }
    }, {
      "data" : {
        "id" : "611",
        "selected" : false,
        "regular" : "LRRFIP2",
        "shared_name" : "C9JJC9",
        "Column_2" : "MitoCheck",
        "SUID" : 611,
        "name" : "C9JJC9"
      }
    }, {
      "data" : {
        "id" : "610",
        "selected" : false,
        "regular" : "LRRFIP2",
        "shared_name" : "C9J321",
        "Column_2" : "MitoCheck",
        "SUID" : 610,
        "name" : "C9J321"
      }
    }, {
      "data" : {
        "id" : "609",
        "selected" : false,
        "regular" : "LRRFIP2",
        "shared_name" : "C9JC17",
        "Column_2" : "MitoCheck",
        "SUID" : 609,
        "name" : "C9JC17"
      }
    }, {
      "data" : {
        "id" : "608",
        "selected" : false,
        "regular" : "LRRTM2",
        "shared_name" : "E5RIQ2",
        "Column_2" : "MitoCheck",
        "SUID" : 608,
        "name" : "E5RIQ2"
      }
    }, {
      "data" : {
        "id" : "607",
        "selected" : false,
        "regular" : "LRRTM2",
        "shared_name" : "E5RHE5",
        "Column_2" : "MitoCheck",
        "SUID" : 607,
        "name" : "E5RHE5"
      }
    }, {
      "data" : {
        "id" : "606",
        "selected" : false,
        "regular" : "LRRTM2",
        "shared_name" : "O43300",
        "Column_2" : "MitoCheck",
        "SUID" : 606,
        "name" : "O43300"
      }
    }, {
      "data" : {
        "id" : "605",
        "selected" : false,
        "regular" : "LSM4",
        "shared_name" : "U3KQS7",
        "Column_2" : "MitoCheck",
        "SUID" : 605,
        "name" : "U3KQS7"
      }
    }, {
      "data" : {
        "id" : "604",
        "selected" : false,
        "regular" : "LSM4",
        "shared_name" : "M0QXB0",
        "Column_2" : "MitoCheck",
        "SUID" : 604,
        "name" : "M0QXB0"
      }
    }, {
      "data" : {
        "id" : "603",
        "selected" : false,
        "regular" : "LSM4",
        "shared_name" : "V9GZ56",
        "Column_2" : "MitoCheck",
        "SUID" : 603,
        "name" : "V9GZ56"
      }
    }, {
      "data" : {
        "id" : "602",
        "selected" : false,
        "regular" : "LY9",
        "shared_name" : "R4GNG7",
        "Column_2" : "MitoCheck",
        "SUID" : 602,
        "name" : "R4GNG7"
      }
    }, {
      "data" : {
        "id" : "601",
        "selected" : false,
        "regular" : "LY9",
        "shared_name" : "Q5VYH9",
        "Column_2" : "MitoCheck",
        "SUID" : 601,
        "name" : "Q5VYH9"
      }
    }, {
      "data" : {
        "id" : "600",
        "selected" : false,
        "regular" : "LY9",
        "shared_name" : "V9GY30",
        "Column_2" : "MitoCheck",
        "SUID" : 600,
        "name" : "V9GY30"
      }
    }, {
      "data" : {
        "id" : "599",
        "selected" : false,
        "regular" : "LY9",
        "shared_name" : "Q5VYI1",
        "Column_2" : "MitoCheck",
        "SUID" : 599,
        "name" : "Q5VYI1"
      }
    }, {
      "data" : {
        "id" : "598",
        "selected" : false,
        "regular" : "LY9",
        "shared_name" : "E7EME5",
        "Column_2" : "MitoCheck",
        "SUID" : 598,
        "name" : "E7EME5"
      }
    }, {
      "data" : {
        "id" : "597",
        "selected" : false,
        "regular" : "LY9",
        "shared_name" : "F6W597",
        "Column_2" : "MitoCheck",
        "SUID" : 597,
        "name" : "F6W597"
      }
    }, {
      "data" : {
        "id" : "596",
        "selected" : false,
        "regular" : "LY9",
        "shared_name" : "Q9HBG7",
        "Column_2" : "MitoCheck",
        "SUID" : 596,
        "name" : "Q9HBG7"
      }
    }, {
      "data" : {
        "id" : "595",
        "selected" : false,
        "regular" : "LY9",
        "shared_name" : "Q5VYH8",
        "Column_2" : "MitoCheck",
        "SUID" : 595,
        "name" : "Q5VYH8"
      }
    }, {
      "data" : {
        "id" : "594",
        "selected" : false,
        "regular" : "LYZL2",
        "shared_name" : "Q7Z4W2",
        "Column_2" : "MitoCheck",
        "SUID" : 594,
        "name" : "Q7Z4W2"
      }
    }, {
      "data" : {
        "id" : "593",
        "selected" : false,
        "regular" : "MAGEB16",
        "shared_name" : "A2A368",
        "Column_2" : "MitoCheck",
        "SUID" : 593,
        "name" : "A2A368"
      }
    }, {
      "data" : {
        "id" : "592",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "G3XAA2",
        "Column_2" : "MitoCheck",
        "SUID" : 592,
        "name" : "G3XAA2"
      }
    }, {
      "data" : {
        "id" : "591",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "E7EN19",
        "Column_2" : "MitoCheck",
        "SUID" : 591,
        "name" : "E7EN19"
      }
    }, {
      "data" : {
        "id" : "590",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "E7EX83",
        "Column_2" : "MitoCheck",
        "SUID" : 590,
        "name" : "E7EX83"
      }
    }, {
      "data" : {
        "id" : "589",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "E7ENQ1",
        "Column_2" : "MitoCheck",
        "SUID" : 589,
        "name" : "E7ENQ1"
      }
    }, {
      "data" : {
        "id" : "588",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "E7ESS2",
        "Column_2" : "MitoCheck",
        "SUID" : 588,
        "name" : "E7ESS2"
      }
    }, {
      "data" : {
        "id" : "587",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "C9J840",
        "Column_2" : "MitoCheck",
        "SUID" : 587,
        "name" : "C9J840"
      }
    }, {
      "data" : {
        "id" : "586",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "H7C360",
        "Column_2" : "MitoCheck",
        "SUID" : 586,
        "name" : "H7C360"
      }
    }, {
      "data" : {
        "id" : "585",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "H7C0P6",
        "Column_2" : "MitoCheck",
        "SUID" : 585,
        "name" : "H7C0P6"
      }
    }, {
      "data" : {
        "id" : "584",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "E7ETN6",
        "Column_2" : "MitoCheck",
        "SUID" : 584,
        "name" : "E7ETN6"
      }
    }, {
      "data" : {
        "id" : "583",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "H7C3Z6",
        "Column_2" : "MitoCheck",
        "SUID" : 583,
        "name" : "H7C3Z6"
      }
    }, {
      "data" : {
        "id" : "582",
        "selected" : false,
        "regular" : "MAP4K4",
        "shared_name" : "G5E948",
        "Column_2" : "MitoCheck",
        "SUID" : 582,
        "name" : "G5E948"
      }
    }, {
      "data" : {
        "id" : "581",
        "selected" : false,
        "regular" : "MAP6D1",
        "shared_name" : "C9JPF8",
        "Column_2" : "MitoCheck",
        "SUID" : 581,
        "name" : "C9JPF8"
      }
    }, {
      "data" : {
        "id" : "580",
        "selected" : false,
        "regular" : "MAP6D1",
        "shared_name" : "H7BZQ6",
        "Column_2" : "MitoCheck",
        "SUID" : 580,
        "name" : "H7BZQ6"
      }
    }, {
      "data" : {
        "id" : "579",
        "selected" : false,
        "regular" : "MAP6D1",
        "shared_name" : "Q9H9H5",
        "Column_2" : "MitoCheck",
        "SUID" : 579,
        "name" : "Q9H9H5"
      }
    }, {
      "data" : {
        "id" : "578",
        "selected" : false,
        "regular" : "MCM10",
        "shared_name" : "C9J600",
        "Column_2" : "MitoCheck",
        "SUID" : 578,
        "name" : "C9J600"
      }
    }, {
      "data" : {
        "id" : "577",
        "selected" : false,
        "regular" : "MCM10",
        "shared_name" : "Q5T670",
        "Column_2" : "MitoCheck",
        "SUID" : 577,
        "name" : "Q5T670"
      }
    }, {
      "data" : {
        "id" : "576",
        "selected" : false,
        "regular" : "MEAF6",
        "shared_name" : "B1AK63",
        "Column_2" : "MitoCheck",
        "SUID" : 576,
        "name" : "B1AK63"
      }
    }, {
      "data" : {
        "id" : "575",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6RBS3",
        "Column_2" : "MitoCheck",
        "SUID" : 575,
        "name" : "D6RBS3"
      }
    }, {
      "data" : {
        "id" : "574",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6R9U2",
        "Column_2" : "MitoCheck",
        "SUID" : 574,
        "name" : "D6R9U2"
      }
    }, {
      "data" : {
        "id" : "573",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6RA48",
        "Column_2" : "MitoCheck",
        "SUID" : 573,
        "name" : "D6RA48"
      }
    }, {
      "data" : {
        "id" : "572",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6RAK2",
        "Column_2" : "MitoCheck",
        "SUID" : 572,
        "name" : "D6RAK2"
      }
    }, {
      "data" : {
        "id" : "571",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6RB69",
        "Column_2" : "MitoCheck",
        "SUID" : 571,
        "name" : "D6RB69"
      }
    }, {
      "data" : {
        "id" : "570",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6RF69",
        "Column_2" : "MitoCheck",
        "SUID" : 570,
        "name" : "D6RF69"
      }
    }, {
      "data" : {
        "id" : "569",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6RD15",
        "Column_2" : "MitoCheck",
        "SUID" : 569,
        "name" : "D6RD15"
      }
    }, {
      "data" : {
        "id" : "568",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6RHZ8",
        "Column_2" : "MitoCheck",
        "SUID" : 568,
        "name" : "D6RHZ8"
      }
    }, {
      "data" : {
        "id" : "567",
        "selected" : false,
        "regular" : "MGAT1",
        "shared_name" : "D6RIS2",
        "Column_2" : "MitoCheck",
        "SUID" : 567,
        "name" : "D6RIS2"
      }
    }, {
      "data" : {
        "id" : "566",
        "selected" : false,
        "regular" : "MIA3",
        "shared_name" : "H7C0T4",
        "Column_2" : "MitoCheck",
        "SUID" : 566,
        "name" : "H7C0T4"
      }
    }, {
      "data" : {
        "id" : "565",
        "selected" : false,
        "regular" : "MIA3",
        "shared_name" : "G8JLC6",
        "Column_2" : "MitoCheck",
        "SUID" : 565,
        "name" : "G8JLC6"
      }
    }, {
      "data" : {
        "id" : "564",
        "selected" : false,
        "regular" : "MIA3",
        "shared_name" : "Q5JRA6",
        "Column_2" : "MitoCheck",
        "SUID" : 564,
        "name" : "Q5JRA6"
      }
    }, {
      "data" : {
        "id" : "563",
        "selected" : false,
        "regular" : "MMRN1",
        "shared_name" : "E7EPG1",
        "Column_2" : "MitoCheck",
        "SUID" : 563,
        "name" : "E7EPG1"
      }
    }, {
      "data" : {
        "id" : "562",
        "selected" : false,
        "regular" : "MNT",
        "shared_name" : "V9GY02",
        "Column_2" : "MitoCheck",
        "SUID" : 562,
        "name" : "V9GY02"
      }
    }, {
      "data" : {
        "id" : "561",
        "selected" : false,
        "regular" : "MNT",
        "shared_name" : "Q99583",
        "Column_2" : "MitoCheck",
        "SUID" : 561,
        "name" : "Q99583"
      }
    }, {
      "data" : {
        "id" : "560",
        "selected" : false,
        "regular" : "MOB3A",
        "shared_name" : "K7ESA9",
        "Column_2" : "MitoCheck",
        "SUID" : 560,
        "name" : "K7ESA9"
      }
    }, {
      "data" : {
        "id" : "559",
        "selected" : false,
        "regular" : "MOB3A",
        "shared_name" : "K7EPX7",
        "Column_2" : "MitoCheck",
        "SUID" : 559,
        "name" : "K7EPX7"
      }
    }, {
      "data" : {
        "id" : "558",
        "selected" : false,
        "regular" : "MOB3A",
        "shared_name" : "K7EKK6",
        "Column_2" : "MitoCheck",
        "SUID" : 558,
        "name" : "K7EKK6"
      }
    }, {
      "data" : {
        "id" : "557",
        "selected" : false,
        "regular" : "MOB3A",
        "shared_name" : "K7ELS3",
        "Column_2" : "MitoCheck",
        "SUID" : 557,
        "name" : "K7ELS3"
      }
    }, {
      "data" : {
        "id" : "556",
        "selected" : false,
        "regular" : "MOB3A",
        "shared_name" : "K7ELH3",
        "Column_2" : "MitoCheck",
        "SUID" : 556,
        "name" : "K7ELH3"
      }
    }, {
      "data" : {
        "id" : "555",
        "selected" : false,
        "regular" : "MOB3A",
        "shared_name" : "K7ESI3",
        "Column_2" : "MitoCheck",
        "SUID" : 555,
        "name" : "K7ESI3"
      }
    }, {
      "data" : {
        "id" : "554",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "A8MPV4",
        "Column_2" : "MitoCheck",
        "SUID" : 554,
        "name" : "A8MPV4"
      }
    }, {
      "data" : {
        "id" : "553",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "G5E9F5",
        "Column_2" : "MitoCheck",
        "SUID" : 553,
        "name" : "G5E9F5"
      }
    }, {
      "data" : {
        "id" : "552",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "A8MTD3",
        "Column_2" : "MitoCheck",
        "SUID" : 552,
        "name" : "A8MTD3"
      }
    }, {
      "data" : {
        "id" : "551",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "H0Y6M5",
        "Column_2" : "MitoCheck",
        "SUID" : 551,
        "name" : "H0Y6M5"
      }
    }, {
      "data" : {
        "id" : "550",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "B5MC10",
        "Column_2" : "MitoCheck",
        "SUID" : 550,
        "name" : "B5MC10"
      }
    }, {
      "data" : {
        "id" : "549",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "H0Y7B6",
        "Column_2" : "MitoCheck",
        "SUID" : 549,
        "name" : "H0Y7B6"
      }
    }, {
      "data" : {
        "id" : "548",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "E7EX18",
        "Column_2" : "MitoCheck",
        "SUID" : 548,
        "name" : "E7EX18"
      }
    }, {
      "data" : {
        "id" : "547",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "C9J473",
        "Column_2" : "MitoCheck",
        "SUID" : 547,
        "name" : "C9J473"
      }
    }, {
      "data" : {
        "id" : "546",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "F8WEL3",
        "Column_2" : "MitoCheck",
        "SUID" : 546,
        "name" : "F8WEL3"
      }
    }, {
      "data" : {
        "id" : "545",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "P39210",
        "Column_2" : "MitoCheck",
        "SUID" : 545,
        "name" : "P39210"
      }
    }, {
      "data" : {
        "id" : "544",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "B5MCF8",
        "Column_2" : "MitoCheck",
        "SUID" : 544,
        "name" : "B5MCF8"
      }
    }, {
      "data" : {
        "id" : "543",
        "selected" : false,
        "regular" : "MPV17",
        "shared_name" : "B5MC53",
        "Column_2" : "MitoCheck",
        "SUID" : 543,
        "name" : "B5MC53"
      }
    }, {
      "data" : {
        "id" : "542",
        "selected" : false,
        "regular" : "MRPL2",
        "shared_name" : "C9J5E0",
        "Column_2" : "MitoCheck",
        "SUID" : 542,
        "name" : "C9J5E0"
      }
    }, {
      "data" : {
        "id" : "541",
        "selected" : false,
        "regular" : "MRPL2",
        "shared_name" : "C9JZW2",
        "Column_2" : "MitoCheck",
        "SUID" : 541,
        "name" : "C9JZW2"
      }
    }, {
      "data" : {
        "id" : "540",
        "selected" : false,
        "regular" : "MRPL2",
        "shared_name" : "C9JZG7",
        "Column_2" : "MitoCheck",
        "SUID" : 540,
        "name" : "C9JZG7"
      }
    }, {
      "data" : {
        "id" : "539",
        "selected" : false,
        "regular" : "DKFZp686F2281",
        "shared_name" : "Q68DB1",
        "Column_2" : "MitoCheck",
        "SUID" : 539,
        "name" : "Q68DB1"
      }
    }, {
      "data" : {
        "id" : "538",
        "selected" : false,
        "regular" : "MTHFR",
        "shared_name" : "Q5SNW5",
        "Column_2" : "MitoCheck",
        "SUID" : 538,
        "name" : "Q5SNW5"
      }
    }, {
      "data" : {
        "id" : "537",
        "selected" : false,
        "regular" : "MTHFR",
        "shared_name" : "Q5SNW7",
        "Column_2" : "MitoCheck",
        "SUID" : 537,
        "name" : "Q5SNW7"
      }
    }, {
      "data" : {
        "id" : "536",
        "selected" : false,
        "regular" : "MTHFR",
        "shared_name" : "F6XU28",
        "Column_2" : "MitoCheck",
        "SUID" : 536,
        "name" : "F6XU28"
      }
    }, {
      "data" : {
        "id" : "535",
        "selected" : false,
        "regular" : "N6AMT1",
        "shared_name" : "Q9Y5N5",
        "Column_2" : "MitoCheck",
        "SUID" : 535,
        "name" : "Q9Y5N5"
      }
    }, {
      "data" : {
        "id" : "534",
        "selected" : false,
        "regular" : "NCOA4",
        "shared_name" : "Q96E88",
        "Column_2" : "MitoCheck",
        "SUID" : 534,
        "name" : "Q96E88"
      }
    }, {
      "data" : {
        "id" : "533",
        "selected" : false,
        "regular" : "NCOA4",
        "shared_name" : "H0Y5U8",
        "Column_2" : "MitoCheck",
        "SUID" : 533,
        "name" : "H0Y5U8"
      }
    }, {
      "data" : {
        "id" : "532",
        "selected" : false,
        "regular" : "NCOA4",
        "shared_name" : "B4DZ85",
        "Column_2" : "MitoCheck",
        "SUID" : 532,
        "name" : "B4DZ85"
      }
    }, {
      "data" : {
        "id" : "531",
        "selected" : false,
        "regular" : "NCOA4",
        "shared_name" : "B4DF87",
        "Column_2" : "MitoCheck",
        "SUID" : 531,
        "name" : "B4DF87"
      }
    }, {
      "data" : {
        "id" : "530",
        "selected" : false,
        "regular" : "NETO1",
        "shared_name" : "J3QRF5",
        "Column_2" : "MitoCheck",
        "SUID" : 530,
        "name" : "J3QRF5"
      }
    }, {
      "data" : {
        "id" : "529",
        "selected" : false,
        "regular" : "NETO1",
        "shared_name" : "Q8TDF5",
        "Column_2" : "MitoCheck",
        "SUID" : 529,
        "name" : "Q8TDF5"
      }
    }, {
      "data" : {
        "id" : "528",
        "selected" : false,
        "regular" : "NEURL2",
        "shared_name" : "H0YGA6",
        "Column_2" : "MitoCheck",
        "SUID" : 528,
        "name" : "H0YGA6"
      }
    }, {
      "data" : {
        "id" : "527",
        "selected" : false,
        "regular" : "NEURL2",
        "shared_name" : "Q9BR09",
        "Column_2" : "MitoCheck",
        "SUID" : 527,
        "name" : "Q9BR09"
      }
    }, {
      "data" : {
        "id" : "526",
        "selected" : false,
        "regular" : "NFKB1",
        "shared_name" : "D6RF93",
        "Column_2" : "MitoCheck",
        "SUID" : 526,
        "name" : "D6RF93"
      }
    }, {
      "data" : {
        "id" : "525",
        "selected" : false,
        "regular" : "NFKB1",
        "shared_name" : "D6RH30",
        "Column_2" : "MitoCheck",
        "SUID" : 525,
        "name" : "D6RH30"
      }
    }, {
      "data" : {
        "id" : "524",
        "selected" : false,
        "regular" : "NFKB1",
        "shared_name" : "D6RC45",
        "Column_2" : "MitoCheck",
        "SUID" : 524,
        "name" : "D6RC45"
      }
    }, {
      "data" : {
        "id" : "523",
        "selected" : false,
        "regular" : "NFKB1",
        "shared_name" : "D6RDI9",
        "Column_2" : "MitoCheck",
        "SUID" : 523,
        "name" : "D6RDI9"
      }
    }, {
      "data" : {
        "id" : "522",
        "selected" : false,
        "regular" : "NHP2L1",
        "shared_name" : "B1AHD1",
        "Column_2" : "MitoCheck",
        "SUID" : 522,
        "name" : "B1AHD1"
      }
    }, {
      "data" : {
        "id" : "521",
        "selected" : false,
        "regular" : "NMRAL1",
        "shared_name" : "I3L3I6",
        "Column_2" : "MitoCheck",
        "SUID" : 521,
        "name" : "I3L3I6"
      }
    }, {
      "data" : {
        "id" : "520",
        "selected" : false,
        "regular" : "NMRAL1",
        "shared_name" : "I3L3Z0",
        "Column_2" : "MitoCheck",
        "SUID" : 520,
        "name" : "I3L3Z0"
      }
    }, {
      "data" : {
        "id" : "519",
        "selected" : false,
        "regular" : "NMRAL1",
        "shared_name" : "I3L543",
        "Column_2" : "MitoCheck",
        "SUID" : 519,
        "name" : "I3L543"
      }
    }, {
      "data" : {
        "id" : "518",
        "selected" : false,
        "regular" : "NMRAL1",
        "shared_name" : "I3L0Y6",
        "Column_2" : "MitoCheck",
        "SUID" : 518,
        "name" : "I3L0Y6"
      }
    }, {
      "data" : {
        "id" : "517",
        "selected" : false,
        "regular" : "NMRAL1",
        "shared_name" : "I3L1Y8",
        "Column_2" : "MitoCheck",
        "SUID" : 517,
        "name" : "I3L1Y8"
      }
    }, {
      "data" : {
        "id" : "516",
        "selected" : false,
        "regular" : "NMRAL1",
        "shared_name" : "I3L2U0",
        "Column_2" : "MitoCheck",
        "SUID" : 516,
        "name" : "I3L2U0"
      }
    }, {
      "data" : {
        "id" : "515",
        "selected" : false,
        "regular" : "NMRAL1",
        "shared_name" : "Q9HBL8",
        "Column_2" : "MitoCheck",
        "SUID" : 515,
        "name" : "Q9HBL8"
      }
    }, {
      "data" : {
        "id" : "514",
        "selected" : false,
        "regular" : "NMRAL1",
        "shared_name" : "I3L1Q7",
        "Column_2" : "MitoCheck",
        "SUID" : 514,
        "name" : "I3L1Q7"
      }
    }, {
      "data" : {
        "id" : "513",
        "selected" : false,
        "regular" : "NOL11",
        "shared_name" : "J3QLQ6",
        "Column_2" : "MitoCheck",
        "SUID" : 513,
        "name" : "J3QLQ6"
      }
    }, {
      "data" : {
        "id" : "512",
        "selected" : false,
        "regular" : "NOL11",
        "shared_name" : "J3QR28",
        "Column_2" : "MitoCheck",
        "SUID" : 512,
        "name" : "J3QR28"
      }
    }, {
      "data" : {
        "id" : "511",
        "selected" : false,
        "regular" : "NOL11",
        "shared_name" : "Q9H8H0",
        "Column_2" : "MitoCheck",
        "SUID" : 511,
        "name" : "Q9H8H0"
      }
    }, {
      "data" : {
        "id" : "510",
        "selected" : false,
        "regular" : "NOL11",
        "shared_name" : "J3QKV1",
        "Column_2" : "MitoCheck",
        "SUID" : 510,
        "name" : "J3QKV1"
      }
    }, {
      "data" : {
        "id" : "509",
        "selected" : false,
        "regular" : "C5orf64",
        "shared_name" : "Q2M2E5",
        "Column_2" : "MitoCheck",
        "SUID" : 509,
        "name" : "Q2M2E5"
      }
    }, {
      "data" : {
        "id" : "508",
        "selected" : false,
        "regular" : "NR2C2AP",
        "shared_name" : "U3KQN8",
        "Column_2" : "MitoCheck",
        "SUID" : 508,
        "name" : "U3KQN8"
      }
    }, {
      "data" : {
        "id" : "507",
        "selected" : false,
        "regular" : "NR2C2AP",
        "shared_name" : "U3KQ53",
        "Column_2" : "MitoCheck",
        "SUID" : 507,
        "name" : "U3KQ53"
      }
    }, {
      "data" : {
        "id" : "506",
        "selected" : false,
        "regular" : "NR2C2AP",
        "shared_name" : "B4DW92",
        "Column_2" : "MitoCheck",
        "SUID" : 506,
        "name" : "B4DW92"
      }
    }, {
      "data" : {
        "id" : "505",
        "selected" : false,
        "regular" : "NR2C2AP",
        "shared_name" : "F5H0B6",
        "Column_2" : "MitoCheck",
        "SUID" : 505,
        "name" : "F5H0B6"
      }
    }, {
      "data" : {
        "id" : "504",
        "selected" : false,
        "regular" : "NR2C2AP",
        "shared_name" : "Q86WQ0",
        "Column_2" : "MitoCheck",
        "SUID" : 504,
        "name" : "Q86WQ0"
      }
    }, {
      "data" : {
        "id" : "503",
        "selected" : false,
        "regular" : "NR2F2",
        "shared_name" : "H3BTC2",
        "Column_2" : "MitoCheck",
        "SUID" : 503,
        "name" : "H3BTC2"
      }
    }, {
      "data" : {
        "id" : "502",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "H0YF36",
        "Column_2" : "MitoCheck",
        "SUID" : 502,
        "name" : "H0YF36"
      }
    }, {
      "data" : {
        "id" : "501",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "H0YDH2",
        "Column_2" : "MitoCheck",
        "SUID" : 501,
        "name" : "H0YDH2"
      }
    }, {
      "data" : {
        "id" : "500",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "H0Y837",
        "Column_2" : "MitoCheck",
        "SUID" : 500,
        "name" : "H0Y837"
      }
    }, {
      "data" : {
        "id" : "499",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "E9PS86",
        "Column_2" : "MitoCheck",
        "SUID" : 499,
        "name" : "E9PS86"
      }
    }, {
      "data" : {
        "id" : "498",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "B7ZAV2",
        "Column_2" : "MitoCheck",
        "SUID" : 498,
        "name" : "B7ZAV2"
      }
    }, {
      "data" : {
        "id" : "497",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "E9PKD2",
        "Column_2" : "MitoCheck",
        "SUID" : 497,
        "name" : "E9PKD2"
      }
    }, {
      "data" : {
        "id" : "496",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "H0YDI2",
        "Column_2" : "MitoCheck",
        "SUID" : 496,
        "name" : "H0YDI2"
      }
    }, {
      "data" : {
        "id" : "495",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "H0YDS4",
        "Column_2" : "MitoCheck",
        "SUID" : 495,
        "name" : "H0YDS4"
      }
    }, {
      "data" : {
        "id" : "494",
        "selected" : false,
        "regular" : "NUP214",
        "shared_name" : "H0YED3",
        "Column_2" : "MitoCheck",
        "SUID" : 494,
        "name" : "H0YED3"
      }
    }, {
      "data" : {
        "id" : "493",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "H0Y8B6",
        "Column_2" : "MitoCheck",
        "SUID" : 493,
        "name" : "H0Y8B6"
      }
    }, {
      "data" : {
        "id" : "492",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "F8WF01",
        "Column_2" : "MitoCheck",
        "SUID" : 492,
        "name" : "F8WF01"
      }
    }, {
      "data" : {
        "id" : "491",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "F8W938",
        "Column_2" : "MitoCheck",
        "SUID" : 491,
        "name" : "F8W938"
      }
    }, {
      "data" : {
        "id" : "490",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "C9J6P7",
        "Column_2" : "MitoCheck",
        "SUID" : 490,
        "name" : "C9J6P7"
      }
    }, {
      "data" : {
        "id" : "489",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "E9PH71",
        "Column_2" : "MitoCheck",
        "SUID" : 489,
        "name" : "E9PH71"
      }
    }, {
      "data" : {
        "id" : "488",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "E7EWK7",
        "Column_2" : "MitoCheck",
        "SUID" : 488,
        "name" : "E7EWK7"
      }
    }, {
      "data" : {
        "id" : "487",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "E9PGD8",
        "Column_2" : "MitoCheck",
        "SUID" : 487,
        "name" : "E9PGD8"
      }
    }, {
      "data" : {
        "id" : "486",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "E7ERY0",
        "Column_2" : "MitoCheck",
        "SUID" : 486,
        "name" : "E7ERY0"
      }
    }, {
      "data" : {
        "id" : "485",
        "selected" : false,
        "regular" : "NVL",
        "shared_name" : "C9JP83",
        "Column_2" : "MitoCheck",
        "SUID" : 485,
        "name" : "C9JP83"
      }
    }, {
      "data" : {
        "id" : "484",
        "selected" : false,
        "regular" : "NXF1",
        "shared_name" : "E9PIN3",
        "Column_2" : "MitoCheck",
        "SUID" : 484,
        "name" : "E9PIN3"
      }
    }, {
      "data" : {
        "id" : "483",
        "selected" : false,
        "regular" : "NXF1",
        "shared_name" : "B4E227",
        "Column_2" : "MitoCheck",
        "SUID" : 483,
        "name" : "B4E227"
      }
    }, {
      "data" : {
        "id" : "482",
        "selected" : false,
        "regular" : "NXF1",
        "shared_name" : "H0YDU0",
        "Column_2" : "MitoCheck",
        "SUID" : 482,
        "name" : "H0YDU0"
      }
    }, {
      "data" : {
        "id" : "481",
        "selected" : false,
        "regular" : "NXF1",
        "shared_name" : "E9PQA4",
        "Column_2" : "MitoCheck",
        "SUID" : 481,
        "name" : "E9PQA4"
      }
    }, {
      "data" : {
        "id" : "480",
        "selected" : false,
        "regular" : "NXF1",
        "shared_name" : "E9PLA7",
        "Column_2" : "MitoCheck",
        "SUID" : 480,
        "name" : "E9PLA7"
      }
    }, {
      "data" : {
        "id" : "479",
        "selected" : false,
        "regular" : "NXF1",
        "shared_name" : "E9PMV7",
        "Column_2" : "MitoCheck",
        "SUID" : 479,
        "name" : "E9PMV7"
      }
    }, {
      "data" : {
        "id" : "478",
        "selected" : false,
        "regular" : "OMD",
        "shared_name" : "Q99983",
        "Column_2" : "MitoCheck",
        "SUID" : 478,
        "name" : "Q99983"
      }
    }, {
      "data" : {
        "id" : "477",
        "selected" : false,
        "regular" : "OR14C36",
        "shared_name" : "Q8NHC7",
        "Column_2" : "MitoCheck",
        "SUID" : 477,
        "name" : "Q8NHC7"
      }
    }, {
      "data" : {
        "id" : "476",
        "selected" : false,
        "regular" : "OR51E1",
        "shared_name" : "E9PKL6",
        "Column_2" : "MitoCheck",
        "SUID" : 476,
        "name" : "E9PKL6"
      }
    }, {
      "data" : {
        "id" : "475",
        "selected" : false,
        "regular" : "OR51E1",
        "shared_name" : "Q8TCB6",
        "Column_2" : "MitoCheck",
        "SUID" : 475,
        "name" : "Q8TCB6"
      }
    }, {
      "data" : {
        "id" : "474",
        "selected" : false,
        "regular" : "OR52K2",
        "shared_name" : "Q8NGK3",
        "Column_2" : "MitoCheck",
        "SUID" : 474,
        "name" : "Q8NGK3"
      }
    }, {
      "data" : {
        "id" : "473",
        "selected" : false,
        "regular" : "OR9G1",
        "shared_name" : "Q8NH87",
        "Column_2" : "MitoCheck",
        "SUID" : 473,
        "name" : "Q8NH87"
      }
    }, {
      "data" : {
        "id" : "472",
        "selected" : false,
        "regular" : "OTUD6B",
        "shared_name" : "Q8N6M0",
        "Column_2" : "MitoCheck",
        "SUID" : 472,
        "name" : "Q8N6M0"
      }
    }, {
      "data" : {
        "id" : "471",
        "selected" : false,
        "regular" : "OTUD6B",
        "shared_name" : "H0YB21",
        "Column_2" : "MitoCheck",
        "SUID" : 471,
        "name" : "H0YB21"
      }
    }, {
      "data" : {
        "id" : "470",
        "selected" : false,
        "regular" : "PARP14",
        "shared_name" : "H7C5R8",
        "Column_2" : "MitoCheck",
        "SUID" : 470,
        "name" : "H7C5R8"
      }
    }, {
      "data" : {
        "id" : "469",
        "selected" : false,
        "regular" : "PARP14",
        "shared_name" : "H7C4Y3",
        "Column_2" : "MitoCheck",
        "SUID" : 469,
        "name" : "H7C4Y3"
      }
    }, {
      "data" : {
        "id" : "468",
        "selected" : false,
        "regular" : "PARP14",
        "shared_name" : "Q460N5",
        "Column_2" : "MitoCheck",
        "SUID" : 468,
        "name" : "Q460N5"
      }
    }, {
      "data" : {
        "id" : "467",
        "selected" : false,
        "regular" : "PBX3",
        "shared_name" : "H3BLX0",
        "Column_2" : "MitoCheck",
        "SUID" : 467,
        "name" : "H3BLX0"
      }
    }, {
      "data" : {
        "id" : "466",
        "selected" : false,
        "regular" : "PBX3",
        "shared_name" : "U3KQA2",
        "Column_2" : "MitoCheck",
        "SUID" : 466,
        "name" : "U3KQA2"
      }
    }, {
      "data" : {
        "id" : "465",
        "selected" : false,
        "regular" : "PBX3",
        "shared_name" : "P40426",
        "Column_2" : "MitoCheck",
        "SUID" : 465,
        "name" : "P40426"
      }
    }, {
      "data" : {
        "id" : "464",
        "selected" : false,
        "regular" : "PBX3",
        "shared_name" : "Q5JS98",
        "Column_2" : "MitoCheck",
        "SUID" : 464,
        "name" : "Q5JS98"
      }
    }, {
      "data" : {
        "id" : "463",
        "selected" : false,
        "regular" : "PBX3",
        "shared_name" : "H0Y5D0",
        "Column_2" : "MitoCheck",
        "SUID" : 463,
        "name" : "H0Y5D0"
      }
    }, {
      "data" : {
        "id" : "462",
        "selected" : false,
        "regular" : "PCDH20",
        "shared_name" : "Q8N6Y1",
        "Column_2" : "MitoCheck",
        "SUID" : 462,
        "name" : "Q8N6Y1"
      }
    }, {
      "data" : {
        "id" : "461",
        "selected" : false,
        "regular" : "PCDHB7",
        "shared_name" : "Q9Y5E2",
        "Column_2" : "MitoCheck",
        "SUID" : 461,
        "name" : "Q9Y5E2"
      }
    }, {
      "data" : {
        "id" : "460",
        "selected" : false,
        "regular" : "PDXP",
        "shared_name" : "B1AHD3",
        "Column_2" : "MitoCheck",
        "SUID" : 460,
        "name" : "B1AHD3"
      }
    }, {
      "data" : {
        "id" : "459",
        "selected" : false,
        "regular" : "PEX7",
        "shared_name" : "C0H5X6",
        "Column_2" : "MitoCheck",
        "SUID" : 459,
        "name" : "C0H5X6"
      }
    }, {
      "data" : {
        "id" : "458",
        "selected" : false,
        "regular" : "PEX7",
        "shared_name" : "Q5TDQ5",
        "Column_2" : "MitoCheck",
        "SUID" : 458,
        "name" : "Q5TDQ5"
      }
    }, {
      "data" : {
        "id" : "457",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "Q9H178",
        "Column_2" : "MitoCheck",
        "SUID" : 457,
        "name" : "Q9H178"
      }
    }, {
      "data" : {
        "id" : "456",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "H0Y483",
        "Column_2" : "MitoCheck",
        "SUID" : 456,
        "name" : "H0Y483"
      }
    }, {
      "data" : {
        "id" : "455",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "Q9BQU1",
        "Column_2" : "MitoCheck",
        "SUID" : 455,
        "name" : "Q9BQU1"
      }
    }, {
      "data" : {
        "id" : "454",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "F5H5L1",
        "Column_2" : "MitoCheck",
        "SUID" : 454,
        "name" : "F5H5L1"
      }
    }, {
      "data" : {
        "id" : "453",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "Q5W015",
        "Column_2" : "MitoCheck",
        "SUID" : 453,
        "name" : "Q5W015"
      }
    }, {
      "data" : {
        "id" : "452",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "H0YDV0",
        "Column_2" : "MitoCheck",
        "SUID" : 452,
        "name" : "H0YDV0"
      }
    }, {
      "data" : {
        "id" : "451",
        "selected" : false,
        "regular" : "PFKFB3",
        "shared_name" : "F2Z2I2",
        "Column_2" : "MitoCheck",
        "SUID" : 451,
        "name" : "F2Z2I2"
      }
    }, {
      "data" : {
        "id" : "450",
        "selected" : false,
        "regular" : "PGAP1",
        "shared_name" : "A6NI33",
        "Column_2" : "MitoCheck",
        "SUID" : 450,
        "name" : "A6NI33"
      }
    }, {
      "data" : {
        "id" : "449",
        "selected" : false,
        "regular" : "PGAP1",
        "shared_name" : "B4DYY6",
        "Column_2" : "MitoCheck",
        "SUID" : 449,
        "name" : "B4DYY6"
      }
    }, {
      "data" : {
        "id" : "448",
        "selected" : false,
        "regular" : "PGAP1",
        "shared_name" : "Q75T13",
        "Column_2" : "MitoCheck",
        "SUID" : 448,
        "name" : "Q75T13"
      }
    }, {
      "data" : {
        "id" : "447",
        "selected" : false,
        "regular" : "PGAP1",
        "shared_name" : "H7BZN8",
        "Column_2" : "MitoCheck",
        "SUID" : 447,
        "name" : "H7BZN8"
      }
    }, {
      "data" : {
        "id" : "446",
        "selected" : false,
        "regular" : "PGAP1",
        "shared_name" : "F8WD75",
        "Column_2" : "MitoCheck",
        "SUID" : 446,
        "name" : "F8WD75"
      }
    }, {
      "data" : {
        "id" : "445",
        "selected" : false,
        "regular" : "PIPOX",
        "shared_name" : "K7EJU8",
        "Column_2" : "MitoCheck",
        "SUID" : 445,
        "name" : "K7EJU8"
      }
    }, {
      "data" : {
        "id" : "444",
        "selected" : false,
        "regular" : "PIPOX",
        "shared_name" : "K7EK30",
        "Column_2" : "MitoCheck",
        "SUID" : 444,
        "name" : "K7EK30"
      }
    }, {
      "data" : {
        "id" : "443",
        "selected" : false,
        "regular" : "PIPOX",
        "shared_name" : "Q9P0Z9",
        "Column_2" : "MitoCheck",
        "SUID" : 443,
        "name" : "Q9P0Z9"
      }
    }, {
      "data" : {
        "id" : "442",
        "selected" : false,
        "regular" : "PITPNM1",
        "shared_name" : "E9PMZ6",
        "Column_2" : "MitoCheck",
        "SUID" : 442,
        "name" : "E9PMZ6"
      }
    }, {
      "data" : {
        "id" : "441",
        "selected" : false,
        "regular" : "PITPNM1",
        "shared_name" : "E9PSD1",
        "Column_2" : "MitoCheck",
        "SUID" : 441,
        "name" : "E9PSD1"
      }
    }, {
      "data" : {
        "id" : "440",
        "selected" : false,
        "regular" : "PITPNM1",
        "shared_name" : "E9PNU6",
        "Column_2" : "MitoCheck",
        "SUID" : 440,
        "name" : "E9PNU6"
      }
    }, {
      "data" : {
        "id" : "439",
        "selected" : false,
        "regular" : "PITPNM1",
        "shared_name" : "E9PMS0",
        "Column_2" : "MitoCheck",
        "SUID" : 439,
        "name" : "E9PMS0"
      }
    }, {
      "data" : {
        "id" : "438",
        "selected" : false,
        "regular" : "PITPNM1",
        "shared_name" : "O00562",
        "Column_2" : "MitoCheck",
        "SUID" : 438,
        "name" : "O00562"
      }
    }, {
      "data" : {
        "id" : "437",
        "selected" : false,
        "regular" : "PLA2G2D",
        "shared_name" : "Q9UNK4",
        "Column_2" : "MitoCheck",
        "SUID" : 437,
        "name" : "Q9UNK4"
      }
    }, {
      "data" : {
        "id" : "436",
        "selected" : false,
        "regular" : "PLEKHA4",
        "shared_name" : "M0R0J1",
        "Column_2" : "MitoCheck",
        "SUID" : 436,
        "name" : "M0R0J1"
      }
    }, {
      "data" : {
        "id" : "435",
        "selected" : false,
        "regular" : "PLEKHA4",
        "shared_name" : "M0QXD9",
        "Column_2" : "MitoCheck",
        "SUID" : 435,
        "name" : "M0QXD9"
      }
    }, {
      "data" : {
        "id" : "434",
        "selected" : false,
        "regular" : "PLEKHA4",
        "shared_name" : "M0R0V1",
        "Column_2" : "MitoCheck",
        "SUID" : 434,
        "name" : "M0R0V1"
      }
    }, {
      "data" : {
        "id" : "433",
        "selected" : false,
        "regular" : "PLEKHA4",
        "shared_name" : "M0QXJ3",
        "Column_2" : "MitoCheck",
        "SUID" : 433,
        "name" : "M0QXJ3"
      }
    }, {
      "data" : {
        "id" : "432",
        "selected" : false,
        "regular" : "PLEKHA4",
        "shared_name" : "M0R2K5",
        "Column_2" : "MitoCheck",
        "SUID" : 432,
        "name" : "M0R2K5"
      }
    }, {
      "data" : {
        "id" : "431",
        "selected" : false,
        "regular" : "PNPLA3",
        "shared_name" : "F8W8E5",
        "Column_2" : "MitoCheck",
        "SUID" : 431,
        "name" : "F8W8E5"
      }
    }, {
      "data" : {
        "id" : "430",
        "selected" : false,
        "regular" : "PNPLA3",
        "shared_name" : "Q9NST1",
        "Column_2" : "MitoCheck",
        "SUID" : 430,
        "name" : "Q9NST1"
      }
    }, {
      "data" : {
        "id" : "429",
        "selected" : false,
        "regular" : "POLE3",
        "shared_name" : "Q9NRF9",
        "Column_2" : "MitoCheck",
        "SUID" : 429,
        "name" : "Q9NRF9"
      }
    }, {
      "data" : {
        "id" : "428",
        "selected" : false,
        "regular" : "POLR3C",
        "shared_name" : "E9PHH9",
        "Column_2" : "MitoCheck",
        "SUID" : 428,
        "name" : "E9PHH9"
      }
    }, {
      "data" : {
        "id" : "427",
        "selected" : false,
        "regular" : "POU6F2",
        "shared_name" : "H0YK27",
        "Column_2" : "MitoCheck",
        "SUID" : 427,
        "name" : "H0YK27"
      }
    }, {
      "data" : {
        "id" : "426",
        "selected" : false,
        "regular" : "POU6F2",
        "shared_name" : "C9JSC0",
        "Column_2" : "MitoCheck",
        "SUID" : 426,
        "name" : "C9JSC0"
      }
    }, {
      "data" : {
        "id" : "425",
        "selected" : false,
        "regular" : "POU6F2",
        "shared_name" : "H0YL15",
        "Column_2" : "MitoCheck",
        "SUID" : 425,
        "name" : "H0YL15"
      }
    }, {
      "data" : {
        "id" : "424",
        "selected" : false,
        "regular" : "POU6F2",
        "shared_name" : "H0YKR5",
        "Column_2" : "MitoCheck",
        "SUID" : 424,
        "name" : "H0YKR5"
      }
    }, {
      "data" : {
        "id" : "423",
        "selected" : false,
        "regular" : "POU6F2",
        "shared_name" : "U3KQC3",
        "Column_2" : "MitoCheck",
        "SUID" : 423,
        "name" : "U3KQC3"
      }
    }, {
      "data" : {
        "id" : "422",
        "selected" : false,
        "regular" : "POU6F2",
        "shared_name" : "H7C2B2",
        "Column_2" : "MitoCheck",
        "SUID" : 422,
        "name" : "H7C2B2"
      }
    }, {
      "data" : {
        "id" : "421",
        "selected" : false,
        "regular" : "POU6F2",
        "shared_name" : "P78424",
        "Column_2" : "MitoCheck",
        "SUID" : 421,
        "name" : "P78424"
      }
    }, {
      "data" : {
        "id" : "420",
        "selected" : false,
        "regular" : "PPP1R9A",
        "shared_name" : "C9J3G5",
        "Column_2" : "MitoCheck",
        "SUID" : 420,
        "name" : "C9J3G5"
      }
    }, {
      "data" : {
        "id" : "419",
        "selected" : false,
        "regular" : "PPP1R9A",
        "shared_name" : "C9J730",
        "Column_2" : "MitoCheck",
        "SUID" : 419,
        "name" : "C9J730"
      }
    }, {
      "data" : {
        "id" : "418",
        "selected" : false,
        "regular" : "PPP2R5D",
        "shared_name" : "H7C5Q9",
        "Column_2" : "MitoCheck",
        "SUID" : 418,
        "name" : "H7C5Q9"
      }
    }, {
      "data" : {
        "id" : "417",
        "selected" : false,
        "regular" : "PPP2R5D",
        "shared_name" : "E9PFR3",
        "Column_2" : "MitoCheck",
        "SUID" : 417,
        "name" : "E9PFR3"
      }
    }, {
      "data" : {
        "id" : "416",
        "selected" : false,
        "regular" : "PPP2R5D",
        "shared_name" : "H7C5Z1",
        "Column_2" : "MitoCheck",
        "SUID" : 416,
        "name" : "H7C5Z1"
      }
    }, {
      "data" : {
        "id" : "415",
        "selected" : false,
        "regular" : "PPP2R5D",
        "shared_name" : "H0Y8C4",
        "Column_2" : "MitoCheck",
        "SUID" : 415,
        "name" : "H0Y8C4"
      }
    }, {
      "data" : {
        "id" : "414",
        "selected" : false,
        "regular" : "PRKCB",
        "shared_name" : "H3BV73",
        "Column_2" : "MitoCheck",
        "SUID" : 414,
        "name" : "H3BV73"
      }
    }, {
      "data" : {
        "id" : "413",
        "selected" : false,
        "regular" : "PRKCB",
        "shared_name" : "I3L1Z0",
        "Column_2" : "MitoCheck",
        "SUID" : 413,
        "name" : "I3L1Z0"
      }
    }, {
      "data" : {
        "id" : "412",
        "selected" : false,
        "regular" : "PRKCB",
        "shared_name" : "I3L148",
        "Column_2" : "MitoCheck",
        "SUID" : 412,
        "name" : "I3L148"
      }
    }, {
      "data" : {
        "id" : "411",
        "selected" : false,
        "regular" : "PROKR1",
        "shared_name" : "Q8TCW9",
        "Column_2" : "MitoCheck",
        "SUID" : 411,
        "name" : "Q8TCW9"
      }
    }, {
      "data" : {
        "id" : "410",
        "selected" : false,
        "regular" : "PRPF19",
        "shared_name" : "H0YGF3",
        "Column_2" : "MitoCheck",
        "SUID" : 410,
        "name" : "H0YGF3"
      }
    }, {
      "data" : {
        "id" : "409",
        "selected" : false,
        "regular" : "PRPF19",
        "shared_name" : "F5GY56",
        "Column_2" : "MitoCheck",
        "SUID" : 409,
        "name" : "F5GY56"
      }
    }, {
      "data" : {
        "id" : "408",
        "selected" : false,
        "regular" : "PRPF19",
        "shared_name" : "F5H2I0",
        "Column_2" : "MitoCheck",
        "SUID" : 408,
        "name" : "F5H2I0"
      }
    }, {
      "data" : {
        "id" : "407",
        "selected" : false,
        "regular" : "PRPF19",
        "shared_name" : "H0YGZ5",
        "Column_2" : "MitoCheck",
        "SUID" : 407,
        "name" : "H0YGZ5"
      }
    }, {
      "data" : {
        "id" : "406",
        "selected" : false,
        "regular" : "PRR25",
        "shared_name" : "Q96S07",
        "Column_2" : "MitoCheck",
        "SUID" : 406,
        "name" : "Q96S07"
      }
    }, {
      "data" : {
        "id" : "405",
        "selected" : false,
        "regular" : "PRSS23",
        "shared_name" : "E9PMX2",
        "Column_2" : "MitoCheck",
        "SUID" : 405,
        "name" : "E9PMX2"
      }
    }, {
      "data" : {
        "id" : "404",
        "selected" : false,
        "regular" : "PRSS23",
        "shared_name" : "E9PRR2",
        "Column_2" : "MitoCheck",
        "SUID" : 404,
        "name" : "E9PRR2"
      }
    }, {
      "data" : {
        "id" : "403",
        "selected" : false,
        "regular" : "PRSS23",
        "shared_name" : "B4E2J3",
        "Column_2" : "MitoCheck",
        "SUID" : 403,
        "name" : "B4E2J3"
      }
    }, {
      "data" : {
        "id" : "402",
        "selected" : false,
        "regular" : "PRSS23",
        "shared_name" : "E9PIB7",
        "Column_2" : "MitoCheck",
        "SUID" : 402,
        "name" : "E9PIB7"
      }
    }, {
      "data" : {
        "id" : "401",
        "selected" : false,
        "regular" : "PSMA3",
        "shared_name" : "H0YJ03",
        "Column_2" : "MitoCheck",
        "SUID" : 401,
        "name" : "H0YJ03"
      }
    }, {
      "data" : {
        "id" : "400",
        "selected" : false,
        "regular" : "PSMA3",
        "shared_name" : "G3V4X5",
        "Column_2" : "MitoCheck",
        "SUID" : 400,
        "name" : "G3V4X5"
      }
    }, {
      "data" : {
        "id" : "399",
        "selected" : false,
        "regular" : "PSMA3",
        "shared_name" : "G3V5N4",
        "Column_2" : "MitoCheck",
        "SUID" : 399,
        "name" : "G3V5N4"
      }
    }, {
      "data" : {
        "id" : "398",
        "selected" : false,
        "regular" : "PSMA3",
        "shared_name" : "G3V3W4",
        "Column_2" : "MitoCheck",
        "SUID" : 398,
        "name" : "G3V3W4"
      }
    }, {
      "data" : {
        "id" : "397",
        "selected" : false,
        "regular" : "PSMB8",
        "shared_name" : "Q5JNW7",
        "Column_2" : "MitoCheck",
        "SUID" : 397,
        "name" : "Q5JNW7"
      }
    }, {
      "data" : {
        "id" : "396",
        "selected" : false,
        "regular" : "PTGER4",
        "shared_name" : "P35408",
        "Column_2" : "MitoCheck",
        "SUID" : 396,
        "name" : "P35408"
      }
    }, {
      "data" : {
        "id" : "395",
        "selected" : false,
        "regular" : "RAE1",
        "shared_name" : "E9PPG9",
        "Column_2" : "MitoCheck",
        "SUID" : 395,
        "name" : "E9PPG9"
      }
    }, {
      "data" : {
        "id" : "394",
        "selected" : false,
        "regular" : "RAE1",
        "shared_name" : "B0QZ37",
        "Column_2" : "MitoCheck",
        "SUID" : 394,
        "name" : "B0QZ37"
      }
    }, {
      "data" : {
        "id" : "393",
        "selected" : false,
        "regular" : "RAE1",
        "shared_name" : "E9PQ57",
        "Column_2" : "MitoCheck",
        "SUID" : 393,
        "name" : "E9PQ57"
      }
    }, {
      "data" : {
        "id" : "392",
        "selected" : false,
        "regular" : "RAE1",
        "shared_name" : "B0QZ36",
        "Column_2" : "MitoCheck",
        "SUID" : 392,
        "name" : "B0QZ36"
      }
    }, {
      "data" : {
        "id" : "391",
        "selected" : false,
        "regular" : "RARA",
        "shared_name" : "J3QRM2",
        "Column_2" : "MitoCheck",
        "SUID" : 391,
        "name" : "J3QRM2"
      }
    }, {
      "data" : {
        "id" : "390",
        "selected" : false,
        "regular" : "RARA",
        "shared_name" : "A8MUP8",
        "Column_2" : "MitoCheck",
        "SUID" : 390,
        "name" : "A8MUP8"
      }
    }, {
      "data" : {
        "id" : "389",
        "selected" : false,
        "regular" : "RARA",
        "shared_name" : "J3KSJ4",
        "Column_2" : "MitoCheck",
        "SUID" : 389,
        "name" : "J3KSJ4"
      }
    }, {
      "data" : {
        "id" : "388",
        "selected" : false,
        "regular" : "RARS2",
        "shared_name" : "H0Y450",
        "Column_2" : "MitoCheck",
        "SUID" : 388,
        "name" : "H0Y450"
      }
    }, {
      "data" : {
        "id" : "387",
        "selected" : false,
        "regular" : "RASGEF1A",
        "shared_name" : "H7BYA3",
        "Column_2" : "MitoCheck",
        "SUID" : 387,
        "name" : "H7BYA3"
      }
    }, {
      "data" : {
        "id" : "386",
        "selected" : false,
        "regular" : "RBM24",
        "shared_name" : "H0Y8S7",
        "Column_2" : "MitoCheck",
        "SUID" : 386,
        "name" : "H0Y8S7"
      }
    }, {
      "data" : {
        "id" : "385",
        "selected" : false,
        "regular" : "RBM24",
        "shared_name" : "H0YA61",
        "Column_2" : "MitoCheck",
        "SUID" : 385,
        "name" : "H0YA61"
      }
    }, {
      "data" : {
        "id" : "384",
        "selected" : false,
        "regular" : "RBM24",
        "shared_name" : "Q9BX46",
        "Column_2" : "MitoCheck",
        "SUID" : 384,
        "name" : "Q9BX46"
      }
    }, {
      "data" : {
        "id" : "383",
        "selected" : false,
        "regular" : "RBMXL3",
        "shared_name" : "Q8N7X1",
        "Column_2" : "MitoCheck",
        "SUID" : 383,
        "name" : "Q8N7X1"
      }
    }, {
      "data" : {
        "id" : "382",
        "selected" : false,
        "regular" : "RDH11",
        "shared_name" : "H0YJ46",
        "Column_2" : "MitoCheck",
        "SUID" : 382,
        "name" : "H0YJ46"
      }
    }, {
      "data" : {
        "id" : "381",
        "selected" : false,
        "regular" : "RDH11",
        "shared_name" : "G3V2G6",
        "Column_2" : "MitoCheck",
        "SUID" : 381,
        "name" : "G3V2G6"
      }
    }, {
      "data" : {
        "id" : "380",
        "selected" : false,
        "regular" : "RDH11",
        "shared_name" : "G3V510",
        "Column_2" : "MitoCheck",
        "SUID" : 380,
        "name" : "G3V510"
      }
    }, {
      "data" : {
        "id" : "379",
        "selected" : false,
        "regular" : "RDH11",
        "shared_name" : "G3V3K0",
        "Column_2" : "MitoCheck",
        "SUID" : 379,
        "name" : "G3V3K0"
      }
    }, {
      "data" : {
        "id" : "378",
        "selected" : false,
        "regular" : "RDH11",
        "shared_name" : "G3V234",
        "Column_2" : "MitoCheck",
        "SUID" : 378,
        "name" : "G3V234"
      }
    }, {
      "data" : {
        "id" : "377",
        "selected" : false,
        "regular" : "RDH16",
        "shared_name" : "O75452",
        "Column_2" : "MitoCheck",
        "SUID" : 377,
        "name" : "O75452"
      }
    }, {
      "data" : {
        "id" : "376",
        "selected" : false,
        "regular" : "RFC5",
        "shared_name" : "F5H304",
        "Column_2" : "MitoCheck",
        "SUID" : 376,
        "name" : "F5H304"
      }
    }, {
      "data" : {
        "id" : "375",
        "selected" : false,
        "regular" : "RFC5",
        "shared_name" : "F5H0U6",
        "Column_2" : "MitoCheck",
        "SUID" : 375,
        "name" : "F5H0U6"
      }
    }, {
      "data" : {
        "id" : "374",
        "selected" : false,
        "regular" : "RFC5",
        "shared_name" : "F5H5S0",
        "Column_2" : "MitoCheck",
        "SUID" : 374,
        "name" : "F5H5S0"
      }
    }, {
      "data" : {
        "id" : "373",
        "selected" : false,
        "regular" : "RFC5",
        "shared_name" : "C9JH72",
        "Column_2" : "MitoCheck",
        "SUID" : 373,
        "name" : "C9JH72"
      }
    }, {
      "data" : {
        "id" : "372",
        "selected" : false,
        "regular" : "RFC5",
        "shared_name" : "E9PEP3",
        "Column_2" : "MitoCheck",
        "SUID" : 372,
        "name" : "E9PEP3"
      }
    }, {
      "data" : {
        "id" : "371",
        "selected" : false,
        "regular" : "RNF167",
        "shared_name" : "I3L462",
        "Column_2" : "MitoCheck",
        "SUID" : 371,
        "name" : "I3L462"
      }
    }, {
      "data" : {
        "id" : "370",
        "selected" : false,
        "regular" : "RNF167",
        "shared_name" : "I3L2D4",
        "Column_2" : "MitoCheck",
        "SUID" : 370,
        "name" : "I3L2D4"
      }
    }, {
      "data" : {
        "id" : "369",
        "selected" : false,
        "regular" : "RNF167",
        "shared_name" : "I3L1K4",
        "Column_2" : "MitoCheck",
        "SUID" : 369,
        "name" : "I3L1K4"
      }
    }, {
      "data" : {
        "id" : "368",
        "selected" : false,
        "regular" : "RNF167",
        "shared_name" : "I3L2Y3",
        "Column_2" : "MitoCheck",
        "SUID" : 368,
        "name" : "I3L2Y3"
      }
    }, {
      "data" : {
        "id" : "367",
        "selected" : false,
        "regular" : "RNF167",
        "shared_name" : "K7EN24",
        "Column_2" : "MitoCheck",
        "SUID" : 367,
        "name" : "K7EN24"
      }
    }, {
      "data" : {
        "id" : "366",
        "selected" : false,
        "regular" : "RNF167",
        "shared_name" : "I3L0V7",
        "Column_2" : "MitoCheck",
        "SUID" : 366,
        "name" : "I3L0V7"
      }
    }, {
      "data" : {
        "id" : "365",
        "selected" : false,
        "regular" : "RNF167",
        "shared_name" : "I3L0L6",
        "Column_2" : "MitoCheck",
        "SUID" : 365,
        "name" : "I3L0L6"
      }
    }, {
      "data" : {
        "id" : "364",
        "selected" : false,
        "regular" : "RPL19",
        "shared_name" : "J3QR09",
        "Column_2" : "MitoCheck",
        "SUID" : 364,
        "name" : "J3QR09"
      }
    }, {
      "data" : {
        "id" : "363",
        "selected" : false,
        "regular" : "RPL19",
        "shared_name" : "J3QL15",
        "Column_2" : "MitoCheck",
        "SUID" : 363,
        "name" : "J3QL15"
      }
    }, {
      "data" : {
        "id" : "362",
        "selected" : false,
        "regular" : "RPL19",
        "shared_name" : "J3KTE4",
        "Column_2" : "MitoCheck",
        "SUID" : 362,
        "name" : "J3KTE4"
      }
    }, {
      "data" : {
        "id" : "361",
        "selected" : false,
        "regular" : "RPP38",
        "shared_name" : "Q5VUC9",
        "Column_2" : "MitoCheck",
        "SUID" : 361,
        "name" : "Q5VUC9"
      }
    }, {
      "data" : {
        "id" : "360",
        "selected" : false,
        "regular" : "RPP38",
        "shared_name" : "Q5VUC3",
        "Column_2" : "MitoCheck",
        "SUID" : 360,
        "name" : "Q5VUC3"
      }
    }, {
      "data" : {
        "id" : "359",
        "selected" : false,
        "regular" : "RPP38",
        "shared_name" : "P78345",
        "Column_2" : "MitoCheck",
        "SUID" : 359,
        "name" : "P78345"
      }
    }, {
      "data" : {
        "id" : "358",
        "selected" : false,
        "regular" : "RRM1",
        "shared_name" : "E9PJ62",
        "Column_2" : "MitoCheck",
        "SUID" : 358,
        "name" : "E9PJ62"
      }
    }, {
      "data" : {
        "id" : "357",
        "selected" : false,
        "regular" : "RRM1",
        "shared_name" : "E9PL69",
        "Column_2" : "MitoCheck",
        "SUID" : 357,
        "name" : "E9PL69"
      }
    }, {
      "data" : {
        "id" : "356",
        "selected" : false,
        "regular" : "RRM1",
        "shared_name" : "E9PP77",
        "Column_2" : "MitoCheck",
        "SUID" : 356,
        "name" : "E9PP77"
      }
    }, {
      "data" : {
        "id" : "355",
        "selected" : false,
        "regular" : "RRM1",
        "shared_name" : "E9PRY9",
        "Column_2" : "MitoCheck",
        "SUID" : 355,
        "name" : "E9PRY9"
      }
    }, {
      "data" : {
        "id" : "354",
        "selected" : false,
        "regular" : "RRM1",
        "shared_name" : "F5H861",
        "Column_2" : "MitoCheck",
        "SUID" : 354,
        "name" : "F5H861"
      }
    }, {
      "data" : {
        "id" : "353",
        "selected" : false,
        "regular" : "RRM1",
        "shared_name" : "H0YCY7",
        "Column_2" : "MitoCheck",
        "SUID" : 353,
        "name" : "H0YCY7"
      }
    }, {
      "data" : {
        "id" : "352",
        "selected" : false,
        "regular" : "RRM2",
        "shared_name" : "C9JXC1",
        "Column_2" : "MitoCheck",
        "SUID" : 352,
        "name" : "C9JXC1"
      }
    }, {
      "data" : {
        "id" : "351",
        "selected" : false,
        "regular" : "RSPO2",
        "shared_name" : "E5RGU9",
        "Column_2" : "MitoCheck",
        "SUID" : 351,
        "name" : "E5RGU9"
      }
    }, {
      "data" : {
        "id" : "350",
        "selected" : false,
        "regular" : "RSPO2",
        "shared_name" : "E5RJU7",
        "Column_2" : "MitoCheck",
        "SUID" : 350,
        "name" : "E5RJU7"
      }
    }, {
      "data" : {
        "id" : "349",
        "selected" : false,
        "regular" : "RSPO2",
        "shared_name" : "E5RHC3",
        "Column_2" : "MitoCheck",
        "SUID" : 349,
        "name" : "E5RHC3"
      }
    }, {
      "data" : {
        "id" : "348",
        "selected" : false,
        "regular" : "RSPO2",
        "shared_name" : "E5RH25",
        "Column_2" : "MitoCheck",
        "SUID" : 348,
        "name" : "E5RH25"
      }
    }, {
      "data" : {
        "id" : "347",
        "selected" : false,
        "regular" : "RSPO2",
        "shared_name" : "E5RJA2",
        "Column_2" : "MitoCheck",
        "SUID" : 347,
        "name" : "E5RJA2"
      }
    }, {
      "data" : {
        "id" : "346",
        "selected" : false,
        "regular" : "RUFY1",
        "shared_name" : "J3KPP6",
        "Column_2" : "MitoCheck",
        "SUID" : 346,
        "name" : "J3KPP6"
      }
    }, {
      "data" : {
        "id" : "345",
        "selected" : false,
        "regular" : "RUFY1",
        "shared_name" : "H0Y9Y8",
        "Column_2" : "MitoCheck",
        "SUID" : 345,
        "name" : "H0Y9Y8"
      }
    }, {
      "data" : {
        "id" : "344",
        "selected" : false,
        "regular" : "RUFY1",
        "shared_name" : "H0YAC8",
        "Column_2" : "MitoCheck",
        "SUID" : 344,
        "name" : "H0YAC8"
      }
    }, {
      "data" : {
        "id" : "343",
        "selected" : false,
        "regular" : "RUFY1",
        "shared_name" : "H0YA47",
        "Column_2" : "MitoCheck",
        "SUID" : 343,
        "name" : "H0YA47"
      }
    }, {
      "data" : {
        "id" : "342",
        "selected" : false,
        "regular" : "S100A16",
        "shared_name" : "Q96FQ6",
        "Column_2" : "MitoCheck",
        "SUID" : 342,
        "name" : "Q96FQ6"
      }
    }, {
      "data" : {
        "id" : "341",
        "selected" : false,
        "regular" : "S100G",
        "shared_name" : "P29377",
        "Column_2" : "MitoCheck",
        "SUID" : 341,
        "name" : "P29377"
      }
    }, {
      "data" : {
        "id" : "340",
        "selected" : false,
        "regular" : "SAMD4A",
        "shared_name" : "G3V2R1",
        "Column_2" : "MitoCheck",
        "SUID" : 340,
        "name" : "G3V2R1"
      }
    }, {
      "data" : {
        "id" : "339",
        "selected" : false,
        "regular" : "SAMD4A",
        "shared_name" : "J3QSW1",
        "Column_2" : "MitoCheck",
        "SUID" : 339,
        "name" : "J3QSW1"
      }
    }, {
      "data" : {
        "id" : "338",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BNW6",
        "Column_2" : "MitoCheck",
        "SUID" : 338,
        "name" : "H3BNW6"
      }
    }, {
      "data" : {
        "id" : "337",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BTD1",
        "Column_2" : "MitoCheck",
        "SUID" : 337,
        "name" : "H3BTD1"
      }
    }, {
      "data" : {
        "id" : "336",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BMY4",
        "Column_2" : "MitoCheck",
        "SUID" : 336,
        "name" : "H3BMY4"
      }
    }, {
      "data" : {
        "id" : "335",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BP89",
        "Column_2" : "MitoCheck",
        "SUID" : 335,
        "name" : "H3BP89"
      }
    }, {
      "data" : {
        "id" : "334",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BT30",
        "Column_2" : "MitoCheck",
        "SUID" : 334,
        "name" : "H3BT30"
      }
    }, {
      "data" : {
        "id" : "333",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BNB3",
        "Column_2" : "MitoCheck",
        "SUID" : 333,
        "name" : "H3BNB3"
      }
    }, {
      "data" : {
        "id" : "332",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BU33",
        "Column_2" : "MitoCheck",
        "SUID" : 332,
        "name" : "H3BU33"
      }
    }, {
      "data" : {
        "id" : "331",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BS22",
        "Column_2" : "MitoCheck",
        "SUID" : 331,
        "name" : "H3BS22"
      }
    }, {
      "data" : {
        "id" : "330",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "Q8TAC9",
        "Column_2" : "MitoCheck",
        "SUID" : 330,
        "name" : "Q8TAC9"
      }
    }, {
      "data" : {
        "id" : "329",
        "selected" : false,
        "regular" : "SCAMP5",
        "shared_name" : "H3BNH7",
        "Column_2" : "MitoCheck",
        "SUID" : 329,
        "name" : "H3BNH7"
      }
    }, {
      "data" : {
        "id" : "328",
        "selected" : false,
        "regular" : "DKFZp686L1432",
        "shared_name" : "Q6N001",
        "Column_2" : "MitoCheck",
        "SUID" : 328,
        "name" : "Q6N001"
      }
    }, {
      "data" : {
        "id" : "327",
        "selected" : false,
        "regular" : "SENP1",
        "shared_name" : "F8VRZ8",
        "Column_2" : "MitoCheck",
        "SUID" : 327,
        "name" : "F8VRZ8"
      }
    }, {
      "data" : {
        "id" : "326",
        "selected" : false,
        "regular" : "SENP1",
        "shared_name" : "F8W0I8",
        "Column_2" : "MitoCheck",
        "SUID" : 326,
        "name" : "F8W0I8"
      }
    }, {
      "data" : {
        "id" : "325",
        "selected" : false,
        "regular" : "SENP1",
        "shared_name" : "Q9P0U3",
        "Column_2" : "MitoCheck",
        "SUID" : 325,
        "name" : "Q9P0U3"
      }
    }, {
      "data" : {
        "id" : "324",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "G3V2M1",
        "Column_2" : "MitoCheck",
        "SUID" : 324,
        "name" : "G3V2M1"
      }
    }, {
      "data" : {
        "id" : "323",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "G3V482",
        "Column_2" : "MitoCheck",
        "SUID" : 323,
        "name" : "G3V482"
      }
    }, {
      "data" : {
        "id" : "322",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "G3V3F5",
        "Column_2" : "MitoCheck",
        "SUID" : 322,
        "name" : "G3V3F5"
      }
    }, {
      "data" : {
        "id" : "321",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "G3V5Q9",
        "Column_2" : "MitoCheck",
        "SUID" : 321,
        "name" : "G3V5Q9"
      }
    }, {
      "data" : {
        "id" : "320",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "G3V265",
        "Column_2" : "MitoCheck",
        "SUID" : 320,
        "name" : "G3V265"
      }
    }, {
      "data" : {
        "id" : "319",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "G3V4B4",
        "Column_2" : "MitoCheck",
        "SUID" : 319,
        "name" : "G3V4B4"
      }
    }, {
      "data" : {
        "id" : "318",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "G3V3Y3",
        "Column_2" : "MitoCheck",
        "SUID" : 318,
        "name" : "G3V3Y3"
      }
    }, {
      "data" : {
        "id" : "317",
        "selected" : false,
        "regular" : "SERPINA5",
        "shared_name" : "G3V264",
        "Column_2" : "MitoCheck",
        "SUID" : 317,
        "name" : "G3V264"
      }
    }, {
      "data" : {
        "id" : "316",
        "selected" : false,
        "regular" : "SF3B1",
        "shared_name" : "H7C341",
        "Column_2" : "MitoCheck",
        "SUID" : 316,
        "name" : "H7C341"
      }
    }, {
      "data" : {
        "id" : "315",
        "selected" : false,
        "regular" : "SF3B1",
        "shared_name" : "B4DGZ4",
        "Column_2" : "MitoCheck",
        "SUID" : 315,
        "name" : "B4DGZ4"
      }
    }, {
      "data" : {
        "id" : "314",
        "selected" : false,
        "regular" : "SF3B1",
        "shared_name" : "F8WC19",
        "Column_2" : "MitoCheck",
        "SUID" : 314,
        "name" : "F8WC19"
      }
    }, {
      "data" : {
        "id" : "313",
        "selected" : false,
        "regular" : "SFXN3",
        "shared_name" : "S4R3N9",
        "Column_2" : "MitoCheck",
        "SUID" : 313,
        "name" : "S4R3N9"
      }
    }, {
      "data" : {
        "id" : "312",
        "selected" : false,
        "regular" : "EHBP1L1",
        "shared_name" : "H0YDZ9",
        "Column_2" : "MitoCheck",
        "SUID" : 312,
        "name" : "H0YDZ9"
      }
    }, {
      "data" : {
        "id" : "311",
        "selected" : false,
        "regular" : "EHBP1L1",
        "shared_name" : "E9PIH6",
        "Column_2" : "MitoCheck",
        "SUID" : 311,
        "name" : "E9PIH6"
      }
    }, {
      "data" : {
        "id" : "310",
        "selected" : false,
        "regular" : "EHBP1L1",
        "shared_name" : "Q8N3D4",
        "Column_2" : "MitoCheck",
        "SUID" : 310,
        "name" : "Q8N3D4"
      }
    }, {
      "data" : {
        "id" : "309",
        "selected" : false,
        "regular" : "EHBP1L1",
        "shared_name" : "E9PSB0",
        "Column_2" : "MitoCheck",
        "SUID" : 309,
        "name" : "E9PSB0"
      }
    }, {
      "data" : {
        "id" : "308",
        "selected" : false,
        "regular" : "SLC10A4",
        "shared_name" : "Q96EP9",
        "Column_2" : "MitoCheck",
        "SUID" : 308,
        "name" : "Q96EP9"
      }
    }, {
      "data" : {
        "id" : "307",
        "selected" : false,
        "regular" : "SLC15A2",
        "shared_name" : "C9IZ38",
        "Column_2" : "MitoCheck",
        "SUID" : 307,
        "name" : "C9IZ38"
      }
    }, {
      "data" : {
        "id" : "306",
        "selected" : false,
        "regular" : "SLC15A2",
        "shared_name" : "Q16348",
        "Column_2" : "MitoCheck",
        "SUID" : 306,
        "name" : "Q16348"
      }
    }, {
      "data" : {
        "id" : "305",
        "selected" : false,
        "regular" : "SLC17A8",
        "shared_name" : "Q8NDX2",
        "Column_2" : "MitoCheck",
        "SUID" : 305,
        "name" : "Q8NDX2"
      }
    }, {
      "data" : {
        "id" : "304",
        "selected" : false,
        "regular" : "SLC19A3",
        "shared_name" : "C9J4J5",
        "Column_2" : "MitoCheck",
        "SUID" : 304,
        "name" : "C9J4J5"
      }
    }, {
      "data" : {
        "id" : "303",
        "selected" : false,
        "regular" : "SLC19A3",
        "shared_name" : "B8ZZW1",
        "Column_2" : "MitoCheck",
        "SUID" : 303,
        "name" : "B8ZZW1"
      }
    }, {
      "data" : {
        "id" : "302",
        "selected" : false,
        "regular" : "SLC19A3",
        "shared_name" : "E7EM61",
        "Column_2" : "MitoCheck",
        "SUID" : 302,
        "name" : "E7EM61"
      }
    }, {
      "data" : {
        "id" : "301",
        "selected" : false,
        "regular" : "SLC19A3",
        "shared_name" : "F5H2M8",
        "Column_2" : "MitoCheck",
        "SUID" : 301,
        "name" : "F5H2M8"
      }
    }, {
      "data" : {
        "id" : "300",
        "selected" : false,
        "regular" : "SLC19A3",
        "shared_name" : "C9IZI1",
        "Column_2" : "MitoCheck",
        "SUID" : 300,
        "name" : "C9IZI1"
      }
    }, {
      "data" : {
        "id" : "299",
        "selected" : false,
        "regular" : "SLC19A3",
        "shared_name" : "B8ZZ39",
        "Column_2" : "MitoCheck",
        "SUID" : 299,
        "name" : "B8ZZ39"
      }
    }, {
      "data" : {
        "id" : "298",
        "selected" : false,
        "regular" : "SLC19A3",
        "shared_name" : "Q9BZV2",
        "Column_2" : "MitoCheck",
        "SUID" : 298,
        "name" : "Q9BZV2"
      }
    }, {
      "data" : {
        "id" : "297",
        "selected" : false,
        "regular" : "SLC1A3",
        "shared_name" : "E7EUS7",
        "Column_2" : "MitoCheck",
        "SUID" : 297,
        "name" : "E7EUS7"
      }
    }, {
      "data" : {
        "id" : "296",
        "selected" : false,
        "regular" : "SLC1A3",
        "shared_name" : "E7EUV6",
        "Column_2" : "MitoCheck",
        "SUID" : 296,
        "name" : "E7EUV6"
      }
    }, {
      "data" : {
        "id" : "295",
        "selected" : false,
        "regular" : "SLC1A3",
        "shared_name" : "E7EPV5",
        "Column_2" : "MitoCheck",
        "SUID" : 295,
        "name" : "E7EPV5"
      }
    }, {
      "data" : {
        "id" : "294",
        "selected" : false,
        "regular" : "SLC1A3",
        "shared_name" : "P43003",
        "Column_2" : "MitoCheck",
        "SUID" : 294,
        "name" : "P43003"
      }
    }, {
      "data" : {
        "id" : "293",
        "selected" : false,
        "regular" : "SLC1A5",
        "shared_name" : "M0R144",
        "Column_2" : "MitoCheck",
        "SUID" : 293,
        "name" : "M0R144"
      }
    }, {
      "data" : {
        "id" : "292",
        "selected" : false,
        "regular" : "SLC1A5",
        "shared_name" : "M0QX44",
        "Column_2" : "MitoCheck",
        "SUID" : 292,
        "name" : "M0QX44"
      }
    }, {
      "data" : {
        "id" : "291",
        "selected" : false,
        "regular" : "SLC1A5",
        "shared_name" : "M0QXM4",
        "Column_2" : "MitoCheck",
        "SUID" : 291,
        "name" : "M0QXM4"
      }
    }, {
      "data" : {
        "id" : "290",
        "selected" : false,
        "regular" : "SLC25A37",
        "shared_name" : "F8W9Q7",
        "Column_2" : "MitoCheck",
        "SUID" : 290,
        "name" : "F8W9Q7"
      }
    }, {
      "data" : {
        "id" : "289",
        "selected" : false,
        "regular" : "SLC25A37",
        "shared_name" : "H0YAT5",
        "Column_2" : "MitoCheck",
        "SUID" : 289,
        "name" : "H0YAT5"
      }
    }, {
      "data" : {
        "id" : "288",
        "selected" : false,
        "regular" : "SLC35D1",
        "shared_name" : "B7Z3X2",
        "Column_2" : "MitoCheck",
        "SUID" : 288,
        "name" : "B7Z3X2"
      }
    }, {
      "data" : {
        "id" : "287",
        "selected" : false,
        "regular" : "SLC35D1",
        "shared_name" : "Q9NTN3",
        "Column_2" : "MitoCheck",
        "SUID" : 287,
        "name" : "Q9NTN3"
      }
    }, {
      "data" : {
        "id" : "286",
        "selected" : false,
        "regular" : "SLC38A2",
        "shared_name" : "F8VQW8",
        "Column_2" : "MitoCheck",
        "SUID" : 286,
        "name" : "F8VQW8"
      }
    }, {
      "data" : {
        "id" : "285",
        "selected" : false,
        "regular" : "SLC38A2",
        "shared_name" : "F8VUY8",
        "Column_2" : "MitoCheck",
        "SUID" : 285,
        "name" : "F8VUY8"
      }
    }, {
      "data" : {
        "id" : "284",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "E7ETF2",
        "Column_2" : "MitoCheck",
        "SUID" : 284,
        "name" : "E7ETF2"
      }
    }, {
      "data" : {
        "id" : "283",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "H0YJ85",
        "Column_2" : "MitoCheck",
        "SUID" : 283,
        "name" : "H0YJ85"
      }
    }, {
      "data" : {
        "id" : "282",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "E9PM79",
        "Column_2" : "MitoCheck",
        "SUID" : 282,
        "name" : "E9PM79"
      }
    }, {
      "data" : {
        "id" : "281",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "E9PMA3",
        "Column_2" : "MitoCheck",
        "SUID" : 281,
        "name" : "E9PMA3"
      }
    }, {
      "data" : {
        "id" : "280",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "H0YJG2",
        "Column_2" : "MitoCheck",
        "SUID" : 280,
        "name" : "H0YJG2"
      }
    }, {
      "data" : {
        "id" : "279",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "H0YF42",
        "Column_2" : "MitoCheck",
        "SUID" : 279,
        "name" : "H0YF42"
      }
    }, {
      "data" : {
        "id" : "278",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "H0YE10",
        "Column_2" : "MitoCheck",
        "SUID" : 278,
        "name" : "H0YE10"
      }
    }, {
      "data" : {
        "id" : "277",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "H0YDY0",
        "Column_2" : "MitoCheck",
        "SUID" : 277,
        "name" : "H0YDY0"
      }
    }, {
      "data" : {
        "id" : "276",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "H0YJU1",
        "Column_2" : "MitoCheck",
        "SUID" : 276,
        "name" : "H0YJU1"
      }
    }, {
      "data" : {
        "id" : "275",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "H0YEH3",
        "Column_2" : "MitoCheck",
        "SUID" : 275,
        "name" : "H0YEH3"
      }
    }, {
      "data" : {
        "id" : "274",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "Q8IZM9",
        "Column_2" : "MitoCheck",
        "SUID" : 274,
        "name" : "Q8IZM9"
      }
    }, {
      "data" : {
        "id" : "273",
        "selected" : false,
        "regular" : "SLC38A6",
        "shared_name" : "G3V3H5",
        "Column_2" : "MitoCheck",
        "SUID" : 273,
        "name" : "G3V3H5"
      }
    }, {
      "data" : {
        "id" : "272",
        "selected" : false,
        "regular" : "SLC4A5",
        "shared_name" : "C9JU12",
        "Column_2" : "MitoCheck",
        "SUID" : 272,
        "name" : "C9JU12"
      }
    }, {
      "data" : {
        "id" : "271",
        "selected" : false,
        "regular" : "SLC4A5",
        "shared_name" : "C9JW32",
        "Column_2" : "MitoCheck",
        "SUID" : 271,
        "name" : "C9JW32"
      }
    }, {
      "data" : {
        "id" : "270",
        "selected" : false,
        "regular" : "SLC4A5",
        "shared_name" : "E7ETM3",
        "Column_2" : "MitoCheck",
        "SUID" : 270,
        "name" : "E7ETM3"
      }
    }, {
      "data" : {
        "id" : "269",
        "selected" : false,
        "regular" : "SLC4A5",
        "shared_name" : "C9JNL6",
        "Column_2" : "MitoCheck",
        "SUID" : 269,
        "name" : "C9JNL6"
      }
    }, {
      "data" : {
        "id" : "268",
        "selected" : false,
        "regular" : "SLC4A5",
        "shared_name" : "E7EQT3",
        "Column_2" : "MitoCheck",
        "SUID" : 268,
        "name" : "E7EQT3"
      }
    }, {
      "data" : {
        "id" : "267",
        "selected" : false,
        "regular" : "SLC4A5",
        "shared_name" : "Q9BY07",
        "Column_2" : "MitoCheck",
        "SUID" : 267,
        "name" : "Q9BY07"
      }
    }, {
      "data" : {
        "id" : "266",
        "selected" : false,
        "regular" : "SLCO2B1",
        "shared_name" : "E9PRW4",
        "Column_2" : "MitoCheck",
        "SUID" : 266,
        "name" : "E9PRW4"
      }
    }, {
      "data" : {
        "id" : "265",
        "selected" : false,
        "regular" : "SLCO2B1",
        "shared_name" : "E9PN87",
        "Column_2" : "MitoCheck",
        "SUID" : 265,
        "name" : "E9PN87"
      }
    }, {
      "data" : {
        "id" : "264",
        "selected" : false,
        "regular" : "SLCO2B1",
        "shared_name" : "E9PIU9",
        "Column_2" : "MitoCheck",
        "SUID" : 264,
        "name" : "E9PIU9"
      }
    }, {
      "data" : {
        "id" : "263",
        "selected" : false,
        "regular" : "SLCO2B1",
        "shared_name" : "F6V7H5",
        "Column_2" : "MitoCheck",
        "SUID" : 263,
        "name" : "F6V7H5"
      }
    }, {
      "data" : {
        "id" : "262",
        "selected" : false,
        "regular" : "SLCO2B1",
        "shared_name" : "O94956",
        "Column_2" : "MitoCheck",
        "SUID" : 262,
        "name" : "O94956"
      }
    }, {
      "data" : {
        "id" : "261",
        "selected" : false,
        "regular" : "SLCO2B1",
        "shared_name" : "H0YE11",
        "Column_2" : "MitoCheck",
        "SUID" : 261,
        "name" : "H0YE11"
      }
    }, {
      "data" : {
        "id" : "260",
        "selected" : false,
        "regular" : "SLCO2B1",
        "shared_name" : "E9PPJ4",
        "Column_2" : "MitoCheck",
        "SUID" : 260,
        "name" : "E9PPJ4"
      }
    }, {
      "data" : {
        "id" : "259",
        "selected" : false,
        "regular" : "SLCO2B1",
        "shared_name" : "E9PI53",
        "Column_2" : "MitoCheck",
        "SUID" : 259,
        "name" : "E9PI53"
      }
    }, {
      "data" : {
        "id" : "258",
        "selected" : false,
        "regular" : "SNW1",
        "shared_name" : "G3V4E0",
        "Column_2" : "MitoCheck",
        "SUID" : 258,
        "name" : "G3V4E0"
      }
    }, {
      "data" : {
        "id" : "257",
        "selected" : false,
        "regular" : "SNW1",
        "shared_name" : "G3V4X8",
        "Column_2" : "MitoCheck",
        "SUID" : 257,
        "name" : "G3V4X8"
      }
    }, {
      "data" : {
        "id" : "256",
        "selected" : false,
        "regular" : "SNW1",
        "shared_name" : "G3V5R3",
        "Column_2" : "MitoCheck",
        "SUID" : 256,
        "name" : "G3V5R3"
      }
    }, {
      "data" : {
        "id" : "255",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "E9PC64",
        "Column_2" : "MitoCheck",
        "SUID" : 255,
        "name" : "E9PC64"
      }
    }, {
      "data" : {
        "id" : "254",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "F5H4Y3",
        "Column_2" : "MitoCheck",
        "SUID" : 254,
        "name" : "F5H4Y3"
      }
    }, {
      "data" : {
        "id" : "253",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "F5H331",
        "Column_2" : "MitoCheck",
        "SUID" : 253,
        "name" : "F5H331"
      }
    }, {
      "data" : {
        "id" : "252",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "C9JJR8",
        "Column_2" : "MitoCheck",
        "SUID" : 252,
        "name" : "C9JJR8"
      }
    }, {
      "data" : {
        "id" : "251",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "E7EU82",
        "Column_2" : "MitoCheck",
        "SUID" : 251,
        "name" : "E7EU82"
      }
    }, {
      "data" : {
        "id" : "250",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "F5H1Y9",
        "Column_2" : "MitoCheck",
        "SUID" : 250,
        "name" : "F5H1Y9"
      }
    }, {
      "data" : {
        "id" : "249",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "D6RA29",
        "Column_2" : "MitoCheck",
        "SUID" : 249,
        "name" : "D6RA29"
      }
    }, {
      "data" : {
        "id" : "248",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "Q14515",
        "Column_2" : "MitoCheck",
        "SUID" : 248,
        "name" : "Q14515"
      }
    }, {
      "data" : {
        "id" : "247",
        "selected" : false,
        "regular" : "SPARCL1",
        "shared_name" : "B4E2Z0",
        "Column_2" : "MitoCheck",
        "SUID" : 247,
        "name" : "B4E2Z0"
      }
    }, {
      "data" : {
        "id" : "246",
        "selected" : false,
        "regular" : "SPATA16",
        "shared_name" : "Q9BXB7",
        "Column_2" : "MitoCheck",
        "SUID" : 246,
        "name" : "Q9BXB7"
      }
    }, {
      "data" : {
        "id" : "245",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "H7C3Y5",
        "Column_2" : "MitoCheck",
        "SUID" : 245,
        "name" : "H7C3Y5"
      }
    }, {
      "data" : {
        "id" : "244",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "B9ZVR7",
        "Column_2" : "MitoCheck",
        "SUID" : 244,
        "name" : "B9ZVR7"
      }
    }, {
      "data" : {
        "id" : "243",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "C9JWU5",
        "Column_2" : "MitoCheck",
        "SUID" : 243,
        "name" : "C9JWU5"
      }
    }, {
      "data" : {
        "id" : "242",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "H0Y3W0",
        "Column_2" : "MitoCheck",
        "SUID" : 242,
        "name" : "H0Y3W0"
      }
    }, {
      "data" : {
        "id" : "241",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "G5E9J7",
        "Column_2" : "MitoCheck",
        "SUID" : 241,
        "name" : "G5E9J7"
      }
    }, {
      "data" : {
        "id" : "240",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "F8WCA7",
        "Column_2" : "MitoCheck",
        "SUID" : 240,
        "name" : "F8WCA7"
      }
    }, {
      "data" : {
        "id" : "239",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "H7BZM6",
        "Column_2" : "MitoCheck",
        "SUID" : 239,
        "name" : "H7BZM6"
      }
    }, {
      "data" : {
        "id" : "238",
        "selected" : false,
        "regular" : "SPEG",
        "shared_name" : "C9J8D8",
        "Column_2" : "MitoCheck",
        "SUID" : 238,
        "name" : "C9J8D8"
      }
    }, {
      "data" : {
        "id" : "237",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "E7EMP8",
        "Column_2" : "MitoCheck",
        "SUID" : 237,
        "name" : "E7EMP8"
      }
    }, {
      "data" : {
        "id" : "236",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "H0YA19",
        "Column_2" : "MitoCheck",
        "SUID" : 236,
        "name" : "H0YA19"
      }
    }, {
      "data" : {
        "id" : "235",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "E7EVH4",
        "Column_2" : "MitoCheck",
        "SUID" : 235,
        "name" : "E7EVH4"
      }
    }, {
      "data" : {
        "id" : "234",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "E7ESN1",
        "Column_2" : "MitoCheck",
        "SUID" : 234,
        "name" : "E7ESN1"
      }
    }, {
      "data" : {
        "id" : "233",
        "selected" : false,
        "regular" : "tmp_locus_3",
        "shared_name" : "Q4W5S3",
        "Column_2" : "MitoCheck",
        "SUID" : 233,
        "name" : "Q4W5S3"
      }
    }, {
      "data" : {
        "id" : "232",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "E7ENM6",
        "Column_2" : "MitoCheck",
        "SUID" : 232,
        "name" : "E7ENM6"
      }
    }, {
      "data" : {
        "id" : "231",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "E7EQ24",
        "Column_2" : "MitoCheck",
        "SUID" : 231,
        "name" : "E7EQ24"
      }
    }, {
      "data" : {
        "id" : "230",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "E7ENY3",
        "Column_2" : "MitoCheck",
        "SUID" : 230,
        "name" : "E7ENY3"
      }
    }, {
      "data" : {
        "id" : "229",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "B4DG04",
        "Column_2" : "MitoCheck",
        "SUID" : 229,
        "name" : "B4DG04"
      }
    }, {
      "data" : {
        "id" : "228",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "E7ENT7",
        "Column_2" : "MitoCheck",
        "SUID" : 228,
        "name" : "E7ENT7"
      }
    }, {
      "data" : {
        "id" : "227",
        "selected" : false,
        "regular" : "SPOCK3",
        "shared_name" : "Q9BQ16",
        "Column_2" : "MitoCheck",
        "SUID" : 227,
        "name" : "Q9BQ16"
      }
    }, {
      "data" : {
        "id" : "226",
        "selected" : false,
        "regular" : "SRP14",
        "shared_name" : "H0YLW0",
        "Column_2" : "MitoCheck",
        "SUID" : 226,
        "name" : "H0YLW0"
      }
    }, {
      "data" : {
        "id" : "225",
        "selected" : false,
        "regular" : "SRP14",
        "shared_name" : "H0YLA2",
        "Column_2" : "MitoCheck",
        "SUID" : 225,
        "name" : "H0YLA2"
      }
    }, {
      "data" : {
        "id" : "224",
        "selected" : false,
        "regular" : "SSTR4",
        "shared_name" : "P31391",
        "Column_2" : "MitoCheck",
        "SUID" : 224,
        "name" : "P31391"
      }
    }, {
      "data" : {
        "id" : "223",
        "selected" : false,
        "regular" : "STEAP3",
        "shared_name" : "B8ZZX6",
        "Column_2" : "MitoCheck",
        "SUID" : 223,
        "name" : "B8ZZX6"
      }
    }, {
      "data" : {
        "id" : "222",
        "selected" : false,
        "regular" : "STRA6",
        "shared_name" : "J3KQI6",
        "Column_2" : "MitoCheck",
        "SUID" : 222,
        "name" : "J3KQI6"
      }
    }, {
      "data" : {
        "id" : "221",
        "selected" : false,
        "regular" : "STRA6",
        "shared_name" : "I3L0M6",
        "Column_2" : "MitoCheck",
        "SUID" : 221,
        "name" : "I3L0M6"
      }
    }, {
      "data" : {
        "id" : "220",
        "selected" : false,
        "regular" : "STRA6",
        "shared_name" : "I3L1C7",
        "Column_2" : "MitoCheck",
        "SUID" : 220,
        "name" : "I3L1C7"
      }
    }, {
      "data" : {
        "id" : "219",
        "selected" : false,
        "regular" : "STRA6",
        "shared_name" : "I3L2B6",
        "Column_2" : "MitoCheck",
        "SUID" : 219,
        "name" : "I3L2B6"
      }
    }, {
      "data" : {
        "id" : "218",
        "selected" : false,
        "regular" : "STRA6",
        "shared_name" : "Q9BX79",
        "Column_2" : "MitoCheck",
        "SUID" : 218,
        "name" : "Q9BX79"
      }
    }, {
      "data" : {
        "id" : "217",
        "selected" : false,
        "regular" : "STRA6",
        "shared_name" : "I3NI08",
        "Column_2" : "MitoCheck",
        "SUID" : 217,
        "name" : "I3NI08"
      }
    }, {
      "data" : {
        "id" : "216",
        "selected" : false,
        "regular" : "STXBP5",
        "shared_name" : "H7BXC4",
        "Column_2" : "MitoCheck",
        "SUID" : 216,
        "name" : "H7BXC4"
      }
    }, {
      "data" : {
        "id" : "215",
        "selected" : false,
        "regular" : "STXBP5",
        "shared_name" : "H0Y332",
        "Column_2" : "MitoCheck",
        "SUID" : 215,
        "name" : "H0Y332"
      }
    }, {
      "data" : {
        "id" : "214",
        "selected" : false,
        "regular" : "STXBP5",
        "shared_name" : "Q5JRH0",
        "Column_2" : "MitoCheck",
        "SUID" : 214,
        "name" : "Q5JRH0"
      }
    }, {
      "data" : {
        "id" : "213",
        "selected" : false,
        "regular" : "STXBP5",
        "shared_name" : "Q3B794",
        "Column_2" : "MitoCheck",
        "SUID" : 213,
        "name" : "Q3B794"
      }
    }, {
      "data" : {
        "id" : "212",
        "selected" : false,
        "regular" : "SUB1",
        "shared_name" : "D6RC37",
        "Column_2" : "MitoCheck",
        "SUID" : 212,
        "name" : "D6RC37"
      }
    }, {
      "data" : {
        "id" : "211",
        "selected" : false,
        "regular" : "SUB1",
        "shared_name" : "D6R970",
        "Column_2" : "MitoCheck",
        "SUID" : 211,
        "name" : "D6R970"
      }
    }, {
      "data" : {
        "id" : "210",
        "selected" : false,
        "regular" : "SUPT5H",
        "shared_name" : "M0R105",
        "Column_2" : "MitoCheck",
        "SUID" : 210,
        "name" : "M0R105"
      }
    }, {
      "data" : {
        "id" : "209",
        "selected" : false,
        "regular" : "SUPT5H",
        "shared_name" : "M0R2M5",
        "Column_2" : "MitoCheck",
        "SUID" : 209,
        "name" : "M0R2M5"
      }
    }, {
      "data" : {
        "id" : "208",
        "selected" : false,
        "regular" : "SUPT5H",
        "shared_name" : "M0QYL9",
        "Column_2" : "MitoCheck",
        "SUID" : 208,
        "name" : "M0QYL9"
      }
    }, {
      "data" : {
        "id" : "207",
        "selected" : false,
        "regular" : "TADA2A",
        "shared_name" : "K7EK94",
        "Column_2" : "MitoCheck",
        "SUID" : 207,
        "name" : "K7EK94"
      }
    }, {
      "data" : {
        "id" : "206",
        "selected" : false,
        "regular" : "TADA2A",
        "shared_name" : "K7EKE3",
        "Column_2" : "MitoCheck",
        "SUID" : 206,
        "name" : "K7EKE3"
      }
    }, {
      "data" : {
        "id" : "205",
        "selected" : false,
        "regular" : "TADA2A",
        "shared_name" : "K7ER71",
        "Column_2" : "MitoCheck",
        "SUID" : 205,
        "name" : "K7ER71"
      }
    }, {
      "data" : {
        "id" : "204",
        "selected" : false,
        "regular" : "TADA2A",
        "shared_name" : "K7EJX2",
        "Column_2" : "MitoCheck",
        "SUID" : 204,
        "name" : "K7EJX2"
      }
    }, {
      "data" : {
        "id" : "203",
        "selected" : false,
        "regular" : "TADA2A",
        "shared_name" : "K7EME2",
        "Column_2" : "MitoCheck",
        "SUID" : 203,
        "name" : "K7EME2"
      }
    }, {
      "data" : {
        "id" : "202",
        "selected" : false,
        "regular" : "TCERG1L",
        "shared_name" : "Q5VWI1",
        "Column_2" : "MitoCheck",
        "SUID" : 202,
        "name" : "Q5VWI1"
      }
    }, {
      "data" : {
        "id" : "201",
        "selected" : false,
        "regular" : "TECTB",
        "shared_name" : "Q96PL2",
        "Column_2" : "MitoCheck",
        "SUID" : 201,
        "name" : "Q96PL2"
      }
    }, {
      "data" : {
        "id" : "200",
        "selected" : false,
        "regular" : "TIGD5",
        "shared_name" : "Q53EQ6",
        "Column_2" : "MitoCheck",
        "SUID" : 200,
        "name" : "Q53EQ6"
      }
    }, {
      "data" : {
        "id" : "199",
        "selected" : false,
        "regular" : "TIMD4",
        "shared_name" : "Q96H15",
        "Column_2" : "MitoCheck",
        "SUID" : 199,
        "name" : "Q96H15"
      }
    }, {
      "data" : {
        "id" : "198",
        "selected" : false,
        "regular" : "TIMD4",
        "shared_name" : "B5MCV9",
        "Column_2" : "MitoCheck",
        "SUID" : 198,
        "name" : "B5MCV9"
      }
    }, {
      "data" : {
        "id" : "197",
        "selected" : false,
        "regular" : "TIPIN",
        "shared_name" : "H3BU04",
        "Column_2" : "MitoCheck",
        "SUID" : 197,
        "name" : "H3BU04"
      }
    }, {
      "data" : {
        "id" : "196",
        "selected" : false,
        "regular" : "TIPIN",
        "shared_name" : "H3BVG9",
        "Column_2" : "MitoCheck",
        "SUID" : 196,
        "name" : "H3BVG9"
      }
    }, {
      "data" : {
        "id" : "195",
        "selected" : false,
        "regular" : "TIPIN",
        "shared_name" : "H3BTH1",
        "Column_2" : "MitoCheck",
        "SUID" : 195,
        "name" : "H3BTH1"
      }
    }, {
      "data" : {
        "id" : "194",
        "selected" : false,
        "regular" : "TIPIN",
        "shared_name" : "H3BQ83",
        "Column_2" : "MitoCheck",
        "SUID" : 194,
        "name" : "H3BQ83"
      }
    }, {
      "data" : {
        "id" : "193",
        "selected" : false,
        "regular" : "TMEM190",
        "shared_name" : "Q8WZ59",
        "Column_2" : "MitoCheck",
        "SUID" : 193,
        "name" : "Q8WZ59"
      }
    }, {
      "data" : {
        "id" : "192",
        "selected" : false,
        "regular" : "TMEM217",
        "shared_name" : "Q8N7C4",
        "Column_2" : "MitoCheck",
        "SUID" : 192,
        "name" : "Q8N7C4"
      }
    }, {
      "data" : {
        "id" : "191",
        "selected" : false,
        "regular" : "TMEM78",
        "shared_name" : "Q5T7P6",
        "Column_2" : "MitoCheck",
        "SUID" : 191,
        "name" : "Q5T7P6"
      }
    }, {
      "data" : {
        "id" : "190",
        "selected" : false,
        "regular" : "TMEM95",
        "shared_name" : "Q3KNT9",
        "Column_2" : "MitoCheck",
        "SUID" : 190,
        "name" : "Q3KNT9"
      }
    }, {
      "data" : {
        "id" : "189",
        "selected" : false,
        "regular" : "TMPRSS11A",
        "shared_name" : "B5MDI9",
        "Column_2" : "MitoCheck",
        "SUID" : 189,
        "name" : "B5MDI9"
      }
    }, {
      "data" : {
        "id" : "188",
        "selected" : false,
        "regular" : "TMPRSS11A",
        "shared_name" : "H0YAL9",
        "Column_2" : "MitoCheck",
        "SUID" : 188,
        "name" : "H0YAL9"
      }
    }, {
      "data" : {
        "id" : "187",
        "selected" : false,
        "regular" : "TMPRSS11A",
        "shared_name" : "Q6ZMR5",
        "Column_2" : "MitoCheck",
        "SUID" : 187,
        "name" : "Q6ZMR5"
      }
    }, {
      "data" : {
        "id" : "186",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "E7ERH1",
        "Column_2" : "MitoCheck",
        "SUID" : 186,
        "name" : "E7ERH1"
      }
    }, {
      "data" : {
        "id" : "185",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "C9JFT7",
        "Column_2" : "MitoCheck",
        "SUID" : 185,
        "name" : "C9JFT7"
      }
    }, {
      "data" : {
        "id" : "184",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "Q59G71",
        "Column_2" : "MitoCheck",
        "SUID" : 184,
        "name" : "Q59G71"
      }
    }, {
      "data" : {
        "id" : "183",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "E9PGF5",
        "Column_2" : "MitoCheck",
        "SUID" : 183,
        "name" : "E9PGF5"
      }
    }, {
      "data" : {
        "id" : "182",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "E7EMG1",
        "Column_2" : "MitoCheck",
        "SUID" : 182,
        "name" : "E7EMG1"
      }
    }, {
      "data" : {
        "id" : "181",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "Q6IPI5",
        "Column_2" : "MitoCheck",
        "SUID" : 181,
        "name" : "Q6IPI5"
      }
    }, {
      "data" : {
        "id" : "180",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "C9JI43",
        "Column_2" : "MitoCheck",
        "SUID" : 180,
        "name" : "C9JI43"
      }
    }, {
      "data" : {
        "id" : "179",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "C9J8K5",
        "Column_2" : "MitoCheck",
        "SUID" : 179,
        "name" : "C9J8K5"
      }
    }, {
      "data" : {
        "id" : "178",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "C9JZT0",
        "Column_2" : "MitoCheck",
        "SUID" : 178,
        "name" : "C9JZT0"
      }
    }, {
      "data" : {
        "id" : "177",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "H7C3Z4",
        "Column_2" : "MitoCheck",
        "SUID" : 177,
        "name" : "H7C3Z4"
      }
    }, {
      "data" : {
        "id" : "176",
        "selected" : false,
        "regular" : "TNS1",
        "shared_name" : "E9PF55",
        "Column_2" : "MitoCheck",
        "SUID" : 176,
        "name" : "E9PF55"
      }
    }, {
      "data" : {
        "id" : "175",
        "selected" : false,
        "regular" : "TPST2",
        "shared_name" : "B1AHJ5",
        "Column_2" : "MitoCheck",
        "SUID" : 175,
        "name" : "B1AHJ5"
      }
    }, {
      "data" : {
        "id" : "174",
        "selected" : false,
        "regular" : "TPST2",
        "shared_name" : "B1AHJ8",
        "Column_2" : "MitoCheck",
        "SUID" : 174,
        "name" : "B1AHJ8"
      }
    }, {
      "data" : {
        "id" : "173",
        "selected" : false,
        "regular" : "TPST2",
        "shared_name" : "B1AHJ9",
        "Column_2" : "MitoCheck",
        "SUID" : 173,
        "name" : "B1AHJ9"
      }
    }, {
      "data" : {
        "id" : "172",
        "selected" : false,
        "regular" : "TPST2",
        "shared_name" : "B1AHJ7",
        "Column_2" : "MitoCheck",
        "SUID" : 172,
        "name" : "B1AHJ7"
      }
    }, {
      "data" : {
        "id" : "171",
        "selected" : false,
        "regular" : "TPST2",
        "shared_name" : "B1AHK0",
        "Column_2" : "MitoCheck",
        "SUID" : 171,
        "name" : "B1AHK0"
      }
    }, {
      "data" : {
        "id" : "170",
        "selected" : false,
        "regular" : "TPST2",
        "shared_name" : "O60704",
        "Column_2" : "MitoCheck",
        "SUID" : 170,
        "name" : "O60704"
      }
    }, {
      "data" : {
        "id" : "169",
        "selected" : false,
        "regular" : "TPST2",
        "shared_name" : "B1AHJ6",
        "Column_2" : "MitoCheck",
        "SUID" : 169,
        "name" : "B1AHJ6"
      }
    }, {
      "data" : {
        "id" : "168",
        "selected" : false,
        "regular" : "TREML1",
        "shared_name" : "Q86YW5",
        "Column_2" : "MitoCheck",
        "SUID" : 168,
        "name" : "Q86YW5"
      }
    }, {
      "data" : {
        "id" : "167",
        "selected" : false,
        "regular" : "TRIP13",
        "shared_name" : "H0YAL2",
        "Column_2" : "MitoCheck",
        "SUID" : 167,
        "name" : "H0YAL2"
      }
    }, {
      "data" : {
        "id" : "166",
        "selected" : false,
        "regular" : "TSKS",
        "shared_name" : "C9K0I0",
        "Column_2" : "MitoCheck",
        "SUID" : 166,
        "name" : "C9K0I0"
      }
    }, {
      "data" : {
        "id" : "165",
        "selected" : false,
        "regular" : "TSKS",
        "shared_name" : "Q9UJT2",
        "Column_2" : "MitoCheck",
        "SUID" : 165,
        "name" : "Q9UJT2"
      }
    }, {
      "data" : {
        "id" : "164",
        "selected" : false,
        "regular" : "TSSK3",
        "shared_name" : "I3L1X4",
        "Column_2" : "MitoCheck",
        "SUID" : 164,
        "name" : "I3L1X4"
      }
    }, {
      "data" : {
        "id" : "163",
        "selected" : false,
        "regular" : "TXNIP",
        "shared_name" : "Q9H3M7",
        "Column_2" : "MitoCheck",
        "SUID" : 163,
        "name" : "Q9H3M7"
      }
    }, {
      "data" : {
        "id" : "162",
        "selected" : false,
        "regular" : "TXNIP",
        "shared_name" : "F6RIS4",
        "Column_2" : "MitoCheck",
        "SUID" : 162,
        "name" : "F6RIS4"
      }
    }, {
      "data" : {
        "id" : "161",
        "selected" : false,
        "regular" : "TYMP",
        "shared_name" : "C9JGI3",
        "Column_2" : "MitoCheck",
        "SUID" : 161,
        "name" : "C9JGI3"
      }
    }, {
      "data" : {
        "id" : "160",
        "selected" : false,
        "regular" : "TYMP",
        "shared_name" : "P19971",
        "Column_2" : "MitoCheck",
        "SUID" : 160,
        "name" : "P19971"
      }
    }, {
      "data" : {
        "id" : "159",
        "selected" : false,
        "regular" : "TYRP1",
        "shared_name" : "C9JZ52",
        "Column_2" : "MitoCheck",
        "SUID" : 159,
        "name" : "C9JZ52"
      }
    }, {
      "data" : {
        "id" : "158",
        "selected" : false,
        "regular" : "TYRP1",
        "shared_name" : "Q5W0M5",
        "Column_2" : "MitoCheck",
        "SUID" : 158,
        "name" : "Q5W0M5"
      }
    }, {
      "data" : {
        "id" : "157",
        "selected" : false,
        "regular" : "TYRP1",
        "shared_name" : "E7EQI3",
        "Column_2" : "MitoCheck",
        "SUID" : 157,
        "name" : "E7EQI3"
      }
    }, {
      "data" : {
        "id" : "156",
        "selected" : false,
        "regular" : "TYRP1",
        "shared_name" : "P17643",
        "Column_2" : "MitoCheck",
        "SUID" : 156,
        "name" : "P17643"
      }
    }, {
      "data" : {
        "id" : "155",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "S4R353",
        "Column_2" : "MitoCheck",
        "SUID" : 155,
        "name" : "S4R353"
      }
    }, {
      "data" : {
        "id" : "154",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "M0QYK5",
        "Column_2" : "MitoCheck",
        "SUID" : 154,
        "name" : "M0QYK5"
      }
    }, {
      "data" : {
        "id" : "153",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "S4R443",
        "Column_2" : "MitoCheck",
        "SUID" : 153,
        "name" : "S4R443"
      }
    }, {
      "data" : {
        "id" : "152",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "K7EJH3",
        "Column_2" : "MitoCheck",
        "SUID" : 152,
        "name" : "K7EJH3"
      }
    }, {
      "data" : {
        "id" : "151",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "M0R1E1",
        "Column_2" : "MitoCheck",
        "SUID" : 151,
        "name" : "M0R1E1"
      }
    }, {
      "data" : {
        "id" : "150",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "K7EPL9",
        "Column_2" : "MitoCheck",
        "SUID" : 150,
        "name" : "K7EPL9"
      }
    }, {
      "data" : {
        "id" : "149",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "S4R3L8",
        "Column_2" : "MitoCheck",
        "SUID" : 149,
        "name" : "S4R3L8"
      }
    }, {
      "data" : {
        "id" : "148",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "K7EJM7",
        "Column_2" : "MitoCheck",
        "SUID" : 148,
        "name" : "K7EJM7"
      }
    }, {
      "data" : {
        "id" : "147",
        "selected" : false,
        "regular" : "U2AF1L4",
        "shared_name" : "Q8WU68",
        "Column_2" : "MitoCheck",
        "SUID" : 147,
        "name" : "Q8WU68"
      }
    }, {
      "data" : {
        "id" : "146",
        "selected" : false,
        "regular" : "URM1",
        "shared_name" : "Q5T4A9",
        "Column_2" : "MitoCheck",
        "SUID" : 146,
        "name" : "Q5T4A9"
      }
    }, {
      "data" : {
        "id" : "145",
        "selected" : false,
        "regular" : "URM1",
        "shared_name" : "Q9BTM9",
        "Column_2" : "MitoCheck",
        "SUID" : 145,
        "name" : "Q9BTM9"
      }
    }, {
      "data" : {
        "id" : "144",
        "selected" : false,
        "regular" : "USP34",
        "shared_name" : "H7C150",
        "Column_2" : "MitoCheck",
        "SUID" : 144,
        "name" : "H7C150"
      }
    }, {
      "data" : {
        "id" : "143",
        "selected" : false,
        "regular" : "USP34",
        "shared_name" : "Q70CQ2",
        "Column_2" : "MitoCheck",
        "SUID" : 143,
        "name" : "Q70CQ2"
      }
    }, {
      "data" : {
        "id" : "142",
        "selected" : false,
        "regular" : "USP34",
        "shared_name" : "H7C183",
        "Column_2" : "MitoCheck",
        "SUID" : 142,
        "name" : "H7C183"
      }
    }, {
      "data" : {
        "id" : "141",
        "selected" : false,
        "regular" : "USP34",
        "shared_name" : "H7BZ73",
        "Column_2" : "MitoCheck",
        "SUID" : 141,
        "name" : "H7BZ73"
      }
    }, {
      "data" : {
        "id" : "140",
        "selected" : false,
        "regular" : "VEZF1",
        "shared_name" : "J3QSH4",
        "Column_2" : "MitoCheck",
        "SUID" : 140,
        "name" : "J3QSH4"
      }
    }, {
      "data" : {
        "id" : "139",
        "selected" : false,
        "regular" : "VEZF1",
        "shared_name" : "J3QLN5",
        "Column_2" : "MitoCheck",
        "SUID" : 139,
        "name" : "J3QLN5"
      }
    }, {
      "data" : {
        "id" : "138",
        "selected" : false,
        "regular" : "VEZF1",
        "shared_name" : "Q14119",
        "Column_2" : "MitoCheck",
        "SUID" : 138,
        "name" : "Q14119"
      }
    }, {
      "data" : {
        "id" : "137",
        "selected" : false,
        "regular" : "VEZF1",
        "shared_name" : "J9JIC7",
        "Column_2" : "MitoCheck",
        "SUID" : 137,
        "name" : "J9JIC7"
      }
    }, {
      "data" : {
        "id" : "136",
        "selected" : false,
        "regular" : "WAPAL",
        "shared_name" : "Q8WVX6",
        "Column_2" : "MitoCheck",
        "SUID" : 136,
        "name" : "Q8WVX6"
      }
    }, {
      "data" : {
        "id" : "135",
        "selected" : false,
        "regular" : "WDR31",
        "shared_name" : "C9JWF1",
        "Column_2" : "MitoCheck",
        "SUID" : 135,
        "name" : "C9JWF1"
      }
    }, {
      "data" : {
        "id" : "134",
        "selected" : false,
        "regular" : "WDR31",
        "shared_name" : "F8WDK4",
        "Column_2" : "MitoCheck",
        "SUID" : 134,
        "name" : "F8WDK4"
      }
    }, {
      "data" : {
        "id" : "133",
        "selected" : false,
        "regular" : "WDR31",
        "shared_name" : "G5E996",
        "Column_2" : "MitoCheck",
        "SUID" : 133,
        "name" : "G5E996"
      }
    }, {
      "data" : {
        "id" : "132",
        "selected" : false,
        "regular" : "WDR31",
        "shared_name" : "Q8NA23",
        "Column_2" : "MitoCheck",
        "SUID" : 132,
        "name" : "Q8NA23"
      }
    }, {
      "data" : {
        "id" : "131",
        "selected" : false,
        "regular" : "WDR75",
        "shared_name" : "F8WE20",
        "Column_2" : "MitoCheck",
        "SUID" : 131,
        "name" : "F8WE20"
      }
    }, {
      "data" : {
        "id" : "130",
        "selected" : false,
        "regular" : "WDR75",
        "shared_name" : "F8WC81",
        "Column_2" : "MitoCheck",
        "SUID" : 130,
        "name" : "F8WC81"
      }
    }, {
      "data" : {
        "id" : "129",
        "selected" : false,
        "regular" : "WFDC6",
        "shared_name" : "Q5JYQ5",
        "Column_2" : "MitoCheck",
        "SUID" : 129,
        "name" : "Q5JYQ5"
      }
    }, {
      "data" : {
        "id" : "128",
        "selected" : false,
        "regular" : "WFDC6",
        "shared_name" : "Q9BQY6",
        "Column_2" : "MitoCheck",
        "SUID" : 128,
        "name" : "Q9BQY6"
      }
    }, {
      "data" : {
        "id" : "127",
        "selected" : false,
        "regular" : "WNT4",
        "shared_name" : "B1AJZ6",
        "Column_2" : "MitoCheck",
        "SUID" : 127,
        "name" : "B1AJZ6"
      }
    }, {
      "data" : {
        "id" : "126",
        "selected" : false,
        "regular" : "WNT4",
        "shared_name" : "P56705",
        "Column_2" : "MitoCheck",
        "SUID" : 126,
        "name" : "P56705"
      }
    }, {
      "data" : {
        "id" : "125",
        "selected" : false,
        "regular" : "WNT4",
        "shared_name" : "H0Y663",
        "Column_2" : "MitoCheck",
        "SUID" : 125,
        "name" : "H0Y663"
      }
    }, {
      "data" : {
        "id" : "124",
        "selected" : false,
        "regular" : "WWC1",
        "shared_name" : "H0YBE8",
        "Column_2" : "MitoCheck",
        "SUID" : 124,
        "name" : "H0YBE8"
      }
    }, {
      "data" : {
        "id" : "123",
        "selected" : false,
        "regular" : "WWC1",
        "shared_name" : "H3BLZ3",
        "Column_2" : "MitoCheck",
        "SUID" : 123,
        "name" : "H3BLZ3"
      }
    }, {
      "data" : {
        "id" : "122",
        "selected" : false,
        "regular" : "WWC1",
        "shared_name" : "H0YAU4",
        "Column_2" : "MitoCheck",
        "SUID" : 122,
        "name" : "H0YAU4"
      }
    }, {
      "data" : {
        "id" : "121",
        "selected" : false,
        "regular" : "ZAR1L",
        "shared_name" : "A6NP61",
        "Column_2" : "MitoCheck",
        "SUID" : 121,
        "name" : "A6NP61"
      }
    }, {
      "data" : {
        "id" : "120",
        "selected" : false,
        "regular" : "ZCCHC10",
        "shared_name" : "B3KVL5",
        "Column_2" : "MitoCheck",
        "SUID" : 120,
        "name" : "B3KVL5"
      }
    }, {
      "data" : {
        "id" : "119",
        "selected" : false,
        "regular" : "ZCCHC10",
        "shared_name" : "D6R9G7",
        "Column_2" : "MitoCheck",
        "SUID" : 119,
        "name" : "D6R9G7"
      }
    }, {
      "data" : {
        "id" : "118",
        "selected" : false,
        "regular" : "ZCCHC10",
        "shared_name" : "G3XAM1",
        "Column_2" : "MitoCheck",
        "SUID" : 118,
        "name" : "G3XAM1"
      }
    }, {
      "data" : {
        "id" : "117",
        "selected" : false,
        "regular" : "ZCCHC10",
        "shared_name" : "D6RHC2",
        "Column_2" : "MitoCheck",
        "SUID" : 117,
        "name" : "D6RHC2"
      }
    }, {
      "data" : {
        "id" : "116",
        "selected" : false,
        "regular" : "ZCCHC10",
        "shared_name" : "D6RIV3",
        "Column_2" : "MitoCheck",
        "SUID" : 116,
        "name" : "D6RIV3"
      }
    }, {
      "data" : {
        "id" : "115",
        "selected" : false,
        "regular" : "ZFYVE27",
        "shared_name" : "Q5T4F4",
        "Column_2" : "MitoCheck",
        "SUID" : 115,
        "name" : "Q5T4F4"
      }
    }, {
      "data" : {
        "id" : "114",
        "selected" : false,
        "regular" : "ZFYVE27",
        "shared_name" : "B7Z6J9",
        "Column_2" : "MitoCheck",
        "SUID" : 114,
        "name" : "B7Z6J9"
      }
    }, {
      "data" : {
        "id" : "113",
        "selected" : false,
        "regular" : "ZNF394",
        "shared_name" : "Q05DA6",
        "Column_2" : "MitoCheck",
        "SUID" : 113,
        "name" : "Q05DA6"
      }
    }, {
      "data" : {
        "id" : "112",
        "selected" : false,
        "regular" : "ZNF394",
        "shared_name" : "Q53GI3",
        "Column_2" : "MitoCheck",
        "SUID" : 112,
        "name" : "Q53GI3"
      }
    }, {
      "data" : {
        "id" : "111",
        "selected" : false,
        "regular" : "ZNF407",
        "shared_name" : "Q9C0G0",
        "Column_2" : "MitoCheck",
        "SUID" : 111,
        "name" : "Q9C0G0"
      }
    }, {
      "data" : {
        "id" : "110",
        "selected" : false,
        "regular" : "ZNF547",
        "shared_name" : "M0QYW2",
        "Column_2" : "MitoCheck",
        "SUID" : 110,
        "name" : "M0QYW2"
      }
    }, {
      "data" : {
        "id" : "109",
        "selected" : false,
        "regular" : "ZNF547",
        "shared_name" : "M0QX63",
        "Column_2" : "MitoCheck",
        "SUID" : 109,
        "name" : "M0QX63"
      }
    }, {
      "data" : {
        "id" : "108",
        "selected" : false,
        "regular" : "ZNF547",
        "shared_name" : "M0QZZ8",
        "Column_2" : "MitoCheck",
        "SUID" : 108,
        "name" : "M0QZZ8"
      }
    }, {
      "data" : {
        "id" : "107",
        "selected" : false,
        "regular" : "ZNF547",
        "shared_name" : "Q8IVP9",
        "Column_2" : "MitoCheck",
        "SUID" : 107,
        "name" : "Q8IVP9"
      }
    }, {
      "data" : {
        "id" : "106",
        "selected" : false,
        "regular" : "ZNF556",
        "shared_name" : "K7EKA5",
        "Column_2" : "MitoCheck",
        "SUID" : 106,
        "name" : "K7EKA5"
      }
    }, {
      "data" : {
        "id" : "105",
        "selected" : false,
        "regular" : "ZNF556",
        "shared_name" : "Q9HAH1",
        "Column_2" : "MitoCheck",
        "SUID" : 105,
        "name" : "Q9HAH1"
      }
    }, {
      "data" : {
        "id" : "104",
        "selected" : false,
        "regular" : "ZNF765",
        "shared_name" : "E9PDE6",
        "Column_2" : "MitoCheck",
        "SUID" : 104,
        "name" : "E9PDE6"
      }
    }, {
      "data" : {
        "id" : "103",
        "selected" : false,
        "regular" : "ZNF765",
        "shared_name" : "D6RF03",
        "Column_2" : "MitoCheck",
        "SUID" : 103,
        "name" : "D6RF03"
      }
    }, {
      "data" : {
        "id" : "102",
        "selected" : false,
        "regular" : "ZNF765",
        "shared_name" : "Q7L2R6",
        "Column_2" : "MitoCheck",
        "SUID" : 102,
        "name" : "Q7L2R6"
      }
    }, {
      "data" : {
        "id" : "101",
        "selected" : false,
        "regular" : "ZNF639",
        "shared_name" : "J3KR59",
        "Column_2" : "MitoCheck",
        "SUID" : 101,
        "name" : "J3KR59"
      }
    }, {
      "data" : {
        "id" : "100",
        "selected" : false,
        "regular" : "ZNF639",
        "shared_name" : "C9J3R1",
        "Column_2" : "MitoCheck",
        "SUID" : 100,
        "name" : "C9J3R1"
      }
    }, {
      "data" : {
        "id" : "99",
        "selected" : false,
        "regular" : "ZNF639",
        "shared_name" : "J3KR68",
        "Column_2" : "MitoCheck",
        "SUID" : 99,
        "name" : "J3KR68"
      }
    }, {
      "data" : {
        "id" : "98",
        "selected" : false,
        "regular" : "ZNF639",
        "shared_name" : "C9IZP0",
        "Column_2" : "MitoCheck",
        "SUID" : 98,
        "name" : "C9IZP0"
      }
    }, {
      "data" : {
        "id" : "97",
        "selected" : false,
        "regular" : "ZNF684",
        "shared_name" : "Q5T5D9",
        "Column_2" : "MitoCheck",
        "SUID" : 97,
        "name" : "Q5T5D9"
      }
    }, {
      "data" : {
        "id" : "96",
        "selected" : false,
        "regular" : "ZNF684",
        "shared_name" : "Q5T5D8",
        "Column_2" : "MitoCheck",
        "SUID" : 96,
        "name" : "Q5T5D8"
      }
    }, {
      "data" : {
        "id" : "95",
        "selected" : false,
        "regular" : "ZNF684",
        "shared_name" : "Q5T5D7",
        "Column_2" : "MitoCheck",
        "SUID" : 95,
        "name" : "Q5T5D7"
      }
    }, {
      "data" : {
        "id" : "94",
        "selected" : false,
        "regular" : "ZNF689",
        "shared_name" : "Q96CS4",
        "Column_2" : "MitoCheck",
        "SUID" : 94,
        "name" : "Q96CS4"
      }
    }, {
      "data" : {
        "id" : "93",
        "selected" : false,
        "regular" : "ZNF79",
        "shared_name" : "F5H032",
        "Column_2" : "MitoCheck",
        "SUID" : 93,
        "name" : "F5H032"
      }
    }, {
      "data" : {
        "id" : "92",
        "selected" : false,
        "regular" : "ZNF79",
        "shared_name" : "Q15937",
        "Column_2" : "MitoCheck",
        "SUID" : 92,
        "name" : "Q15937"
      }
    }, {
      "data" : {
        "id" : "91",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "M0R1T0",
        "Column_2" : "MitoCheck",
        "SUID" : 91,
        "name" : "M0R1T0"
      }
    }, {
      "data" : {
        "id" : "90",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "M0R3A5",
        "Column_2" : "MitoCheck",
        "SUID" : 90,
        "name" : "M0R3A5"
      }
    }, {
      "data" : {
        "id" : "89",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "L0R8M2",
        "Column_2" : "MitoCheck",
        "SUID" : 89,
        "name" : "L0R8M2"
      }
    }, {
      "data" : {
        "id" : "88",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "M0R183",
        "Column_2" : "MitoCheck",
        "SUID" : 88,
        "name" : "M0R183"
      }
    }, {
      "data" : {
        "id" : "87",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "M0R0P3",
        "Column_2" : "MitoCheck",
        "SUID" : 87,
        "name" : "M0R0P3"
      }
    }, {
      "data" : {
        "id" : "86",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "M0R099",
        "Column_2" : "MitoCheck",
        "SUID" : 86,
        "name" : "M0R099"
      }
    }, {
      "data" : {
        "id" : "85",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "M0R287",
        "Column_2" : "MitoCheck",
        "SUID" : 85,
        "name" : "M0R287"
      }
    }, {
      "data" : {
        "id" : "84",
        "selected" : false,
        "regular" : "ZNF83",
        "shared_name" : "M0QXM0",
        "Column_2" : "MitoCheck",
        "SUID" : 84,
        "name" : "M0QXM0"
      }
    }, {
      "data" : {
        "id" : "83",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0QZ75",
        "Column_2" : "MitoCheck",
        "SUID" : 83,
        "name" : "M0QZ75"
      }
    }, {
      "data" : {
        "id" : "82",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0R1W3",
        "Column_2" : "MitoCheck",
        "SUID" : 82,
        "name" : "M0R1W3"
      }
    }, {
      "data" : {
        "id" : "81",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0R385",
        "Column_2" : "MitoCheck",
        "SUID" : 81,
        "name" : "M0R385"
      }
    }, {
      "data" : {
        "id" : "80",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0R0J7",
        "Column_2" : "MitoCheck",
        "SUID" : 80,
        "name" : "M0R0J7"
      }
    }, {
      "data" : {
        "id" : "79",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0R120",
        "Column_2" : "MitoCheck",
        "SUID" : 79,
        "name" : "M0R120"
      }
    }, {
      "data" : {
        "id" : "78",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0QXL2",
        "Column_2" : "MitoCheck",
        "SUID" : 78,
        "name" : "M0QXL2"
      }
    }, {
      "data" : {
        "id" : "77",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0QZN6",
        "Column_2" : "MitoCheck",
        "SUID" : 77,
        "name" : "M0QZN6"
      }
    }, {
      "data" : {
        "id" : "76",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "Q49A12",
        "Column_2" : "MitoCheck",
        "SUID" : 76,
        "name" : "Q49A12"
      }
    }, {
      "data" : {
        "id" : "75",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0QY93",
        "Column_2" : "MitoCheck",
        "SUID" : 75,
        "name" : "M0QY93"
      }
    }, {
      "data" : {
        "id" : "74",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "Q03923",
        "Column_2" : "MitoCheck",
        "SUID" : 74,
        "name" : "Q03923"
      }
    }, {
      "data" : {
        "id" : "73",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "M0R0V3",
        "Column_2" : "MitoCheck",
        "SUID" : 73,
        "name" : "M0R0V3"
      }
    }, {
      "data" : {
        "id" : "72",
        "selected" : false,
        "regular" : "ZNF85",
        "shared_name" : "Q96HE0",
        "Column_2" : "MitoCheck",
        "SUID" : 72,
        "name" : "Q96HE0"
      }
    } ],
    "edges" : [ {
      "data" : {
        "id" : "1687",
        "source" : "1272",
        "target" : "1271",
        "selected" : false,
        "EdgeBetweenness" : 250.96856687,
        "SUID" : 1687,
        "name" : "O00267 (pp) O14744",
        "interaction" : "pp",
        "shared_name" : "O00267 (pp) O14744",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1686",
        "source" : "1272",
        "target" : "1270",
        "selected" : false,
        "EdgeBetweenness" : 353.86087698,
        "SUID" : 1686,
        "name" : "O00267 (pp) Q13526",
        "interaction" : "pp",
        "shared_name" : "O00267 (pp) Q13526",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1685",
        "source" : "1272",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 830.51859632,
        "SUID" : 1685,
        "name" : "O00267 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "O00267 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1684",
        "source" : "1272",
        "target" : "1268",
        "selected" : false,
        "EdgeBetweenness" : 254.54347214,
        "SUID" : 1684,
        "name" : "O00267 (pp) P68400",
        "interaction" : "pp",
        "shared_name" : "O00267 (pp) P68400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1683",
        "source" : "1272",
        "target" : "1267",
        "selected" : false,
        "EdgeBetweenness" : 547.11442128,
        "SUID" : 1683,
        "name" : "O00267 (pp) O95405",
        "interaction" : "pp",
        "shared_name" : "O00267 (pp) O95405",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1682",
        "source" : "1266",
        "target" : "1265",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1682,
        "name" : "O00628 (pp) O60341",
        "interaction" : "pp",
        "shared_name" : "O00628 (pp) O60341",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1681",
        "source" : "1264",
        "target" : "1263",
        "selected" : false,
        "EdgeBetweenness" : 892.29111624,
        "SUID" : 1681,
        "name" : "O15381 (pp) Q14194",
        "interaction" : "pp",
        "shared_name" : "O15381 (pp) Q14194",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1680",
        "source" : "1264",
        "target" : "1262",
        "selected" : false,
        "EdgeBetweenness" : 442.55778291,
        "SUID" : 1680,
        "name" : "O15381 (pp) Q9NPF4",
        "interaction" : "pp",
        "shared_name" : "O15381 (pp) Q9NPF4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1679",
        "source" : "1261",
        "target" : "1260",
        "selected" : false,
        "EdgeBetweenness" : 259.40916946,
        "SUID" : 1679,
        "name" : "O75478 (pp) Q8IYI6",
        "interaction" : "pp",
        "shared_name" : "O75478 (pp) Q8IYI6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1678",
        "source" : "1261",
        "target" : "1259",
        "selected" : false,
        "EdgeBetweenness" : 259.40916946,
        "SUID" : 1678,
        "name" : "O75478 (pp) O14964",
        "interaction" : "pp",
        "shared_name" : "O75478 (pp) O14964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1677",
        "source" : "1261",
        "target" : "1258",
        "selected" : false,
        "EdgeBetweenness" : 175.35170986,
        "SUID" : 1677,
        "name" : "O75478 (pp) Q15648",
        "interaction" : "pp",
        "shared_name" : "O75478 (pp) Q15648",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1676",
        "source" : "1257",
        "target" : "1256",
        "selected" : false,
        "EdgeBetweenness" : 428.82452077,
        "SUID" : 1676,
        "name" : "P05771 (pp) P63244",
        "interaction" : "pp",
        "shared_name" : "P05771 (pp) P63244",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1675",
        "source" : "1257",
        "target" : "1255",
        "selected" : false,
        "EdgeBetweenness" : 290.81621384,
        "SUID" : 1675,
        "name" : "P05771 (pp) Q9Y6K9",
        "interaction" : "pp",
        "shared_name" : "P05771 (pp) Q9Y6K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1674",
        "source" : "1257",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 750.54001487,
        "SUID" : 1674,
        "name" : "P05771 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P05771 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1673",
        "source" : "1254",
        "target" : "1253",
        "selected" : false,
        "EdgeBetweenness" : 1011.16281889,
        "SUID" : 1673,
        "name" : "P08574 (pp) Q13286",
        "interaction" : "pp",
        "shared_name" : "P08574 (pp) Q13286",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1672",
        "source" : "1254",
        "target" : "1252",
        "selected" : false,
        "EdgeBetweenness" : 1011.17299393,
        "SUID" : 1672,
        "name" : "P08574 (pp) P01106",
        "interaction" : "pp",
        "shared_name" : "P08574 (pp) P01106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1671",
        "source" : "1254",
        "target" : "1251",
        "selected" : false,
        "EdgeBetweenness" : 572.11895404,
        "SUID" : 1671,
        "name" : "P08574 (pp) P15336",
        "interaction" : "pp",
        "shared_name" : "P08574 (pp) P15336",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1670",
        "source" : "1250",
        "target" : "1249",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1670,
        "name" : "P23921 (pp) P31350",
        "interaction" : "pp",
        "shared_name" : "P23921 (pp) P31350",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1669",
        "source" : "1250",
        "target" : "1248",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1669,
        "name" : "P23921 (pp) P36873",
        "interaction" : "pp",
        "shared_name" : "P23921 (pp) P36873",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1668",
        "source" : "1247",
        "target" : "1246",
        "selected" : false,
        "EdgeBetweenness" : 556.15076722,
        "SUID" : 1668,
        "name" : "P28062 (pp) P25787",
        "interaction" : "pp",
        "shared_name" : "P28062 (pp) P25787",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1667",
        "source" : "1247",
        "target" : "1245",
        "selected" : false,
        "EdgeBetweenness" : 252.13912541,
        "SUID" : 1667,
        "name" : "P28062 (pp) O15116",
        "interaction" : "pp",
        "shared_name" : "P28062 (pp) O15116",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1666",
        "source" : "1244",
        "target" : "1243",
        "selected" : false,
        "EdgeBetweenness" : 655.45392888,
        "SUID" : 1666,
        "name" : "P35658 (pp) Q9UBU9",
        "interaction" : "pp",
        "shared_name" : "P35658 (pp) Q9UBU9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1665",
        "source" : "1244",
        "target" : "1242",
        "selected" : false,
        "EdgeBetweenness" : 218.66677487,
        "SUID" : 1665,
        "name" : "P35658 (pp) Q13283",
        "interaction" : "pp",
        "shared_name" : "P35658 (pp) Q13283",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1664",
        "source" : "1244",
        "target" : "1241",
        "selected" : false,
        "EdgeBetweenness" : 705.03975136,
        "SUID" : 1664,
        "name" : "P35658 (pp) P25054",
        "interaction" : "pp",
        "shared_name" : "P35658 (pp) P25054",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1663",
        "source" : "1243",
        "target" : "1202",
        "selected" : false,
        "EdgeBetweenness" : 593.04606696,
        "SUID" : 1663,
        "name" : "Q9UBU9 (pp) P38919",
        "interaction" : "pp",
        "shared_name" : "Q9UBU9 (pp) P38919",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1662",
        "source" : "1243",
        "target" : "1216",
        "selected" : false,
        "EdgeBetweenness" : 263.2141847,
        "SUID" : 1662,
        "name" : "Q9UBU9 (pp) Q9BUJ2",
        "interaction" : "pp",
        "shared_name" : "Q9UBU9 (pp) Q9BUJ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1661",
        "source" : "1243",
        "target" : "1168",
        "selected" : false,
        "EdgeBetweenness" : 1022.73733739,
        "SUID" : 1661,
        "name" : "Q9UBU9 (pp) Q9NRR5",
        "interaction" : "pp",
        "shared_name" : "Q9UBU9 (pp) Q9NRR5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1660",
        "source" : "1243",
        "target" : "1167",
        "selected" : false,
        "EdgeBetweenness" : 214.27644014,
        "SUID" : 1660,
        "name" : "Q9UBU9 (pp) Q07955",
        "interaction" : "pp",
        "shared_name" : "Q9UBU9 (pp) Q07955",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1659",
        "source" : "1243",
        "target" : "1166",
        "selected" : false,
        "EdgeBetweenness" : 239.81034169,
        "SUID" : 1659,
        "name" : "Q9UBU9 (pp) Q15287",
        "interaction" : "pp",
        "shared_name" : "Q9UBU9 (pp) Q15287",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1658",
        "source" : "1243",
        "target" : "1268",
        "selected" : false,
        "EdgeBetweenness" : 568.39836066,
        "SUID" : 1658,
        "name" : "Q9UBU9 (pp) P68400",
        "interaction" : "pp",
        "shared_name" : "Q9UBU9 (pp) P68400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1657",
        "source" : "1240",
        "target" : "1239",
        "selected" : false,
        "EdgeBetweenness" : 373.68588778,
        "SUID" : 1657,
        "name" : "P40937 (pp) Q9Y3C7",
        "interaction" : "pp",
        "shared_name" : "P40937 (pp) Q9Y3C7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1656",
        "source" : "1240",
        "target" : "1238",
        "selected" : false,
        "EdgeBetweenness" : 526.22311229,
        "SUID" : 1656,
        "name" : "P40937 (pp) Q7L5N1",
        "interaction" : "pp",
        "shared_name" : "P40937 (pp) Q7L5N1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1655",
        "source" : "1240",
        "target" : "1237",
        "selected" : false,
        "EdgeBetweenness" : 443.5137733,
        "SUID" : 1655,
        "name" : "P40937 (pp) P68104",
        "interaction" : "pp",
        "shared_name" : "P40937 (pp) P68104",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1654",
        "source" : "1240",
        "target" : "1236",
        "selected" : false,
        "EdgeBetweenness" : 373.68588778,
        "SUID" : 1654,
        "name" : "P40937 (pp) Q13432",
        "interaction" : "pp",
        "shared_name" : "P40937 (pp) Q13432",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1653",
        "source" : "1240",
        "target" : "1252",
        "selected" : false,
        "EdgeBetweenness" : 1146.999663,
        "SUID" : 1653,
        "name" : "P40937 (pp) P01106",
        "interaction" : "pp",
        "shared_name" : "P40937 (pp) P01106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1652",
        "source" : "1240",
        "target" : "1235",
        "selected" : false,
        "EdgeBetweenness" : 587.10628423,
        "SUID" : 1652,
        "name" : "P40937 (pp) P51858",
        "interaction" : "pp",
        "shared_name" : "P40937 (pp) P51858",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1651",
        "source" : "1234",
        "target" : "1233",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1651,
        "name" : "P42898 (pp) O95777",
        "interaction" : "pp",
        "shared_name" : "P42898 (pp) O95777",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1650",
        "source" : "1232",
        "target" : "1231",
        "selected" : false,
        "EdgeBetweenness" : 334.99788699,
        "SUID" : 1650,
        "name" : "P55769 (pp) P98175",
        "interaction" : "pp",
        "shared_name" : "P55769 (pp) P98175",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1649",
        "source" : "1232",
        "target" : "1230",
        "selected" : false,
        "EdgeBetweenness" : 958.64141619,
        "SUID" : 1649,
        "name" : "P55769 (pp) Q12789",
        "interaction" : "pp",
        "shared_name" : "P55769 (pp) Q12789",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1648",
        "source" : "1232",
        "target" : "1229",
        "selected" : false,
        "EdgeBetweenness" : 958.64141619,
        "SUID" : 1648,
        "name" : "P55769 (pp) Q14181",
        "interaction" : "pp",
        "shared_name" : "P55769 (pp) Q14181",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1647",
        "source" : "1232",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 1519.9661118,
        "SUID" : 1647,
        "name" : "P55769 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P55769 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1646",
        "source" : "1232",
        "target" : "1228",
        "selected" : false,
        "EdgeBetweenness" : 1065.74041072,
        "SUID" : 1646,
        "name" : "P55769 (pp) P19320",
        "interaction" : "pp",
        "shared_name" : "P55769 (pp) P19320",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1645",
        "source" : "1232",
        "target" : "1227",
        "selected" : false,
        "EdgeBetweenness" : 1945.26362516,
        "SUID" : 1645,
        "name" : "P55769 (pp) Q13573",
        "interaction" : "pp",
        "shared_name" : "P55769 (pp) Q13573",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1644",
        "source" : "1232",
        "target" : "1226",
        "selected" : false,
        "EdgeBetweenness" : 900.64029847,
        "SUID" : 1644,
        "name" : "P55769 (pp) Q9GZQ8",
        "interaction" : "pp",
        "shared_name" : "P55769 (pp) Q9GZQ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1643",
        "source" : "1232",
        "target" : "1225",
        "selected" : false,
        "EdgeBetweenness" : 349.93170647,
        "SUID" : 1643,
        "name" : "P55769 (pp) Q9UPE1",
        "interaction" : "pp",
        "shared_name" : "P55769 (pp) Q9UPE1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1642",
        "source" : "1227",
        "target" : "1214",
        "selected" : false,
        "EdgeBetweenness" : 1344.33509642,
        "SUID" : 1642,
        "name" : "Q13573 (pp) Q92769",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q92769",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1641",
        "source" : "1227",
        "target" : "1213",
        "selected" : false,
        "EdgeBetweenness" : 1115.42199569,
        "SUID" : 1641,
        "name" : "Q13573 (pp) P46531",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) P46531",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1640",
        "source" : "1227",
        "target" : "1212",
        "selected" : false,
        "EdgeBetweenness" : 734.46360621,
        "SUID" : 1640,
        "name" : "Q13573 (pp) Q15796",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q15796",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1639",
        "source" : "1227",
        "target" : "1211",
        "selected" : false,
        "EdgeBetweenness" : 734.46360621,
        "SUID" : 1639,
        "name" : "Q13573 (pp) P84022",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) P84022",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1638",
        "source" : "1227",
        "target" : "1210",
        "selected" : false,
        "EdgeBetweenness" : 502.19140248,
        "SUID" : 1638,
        "name" : "Q13573 (pp) O75376",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) O75376",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1637",
        "source" : "1227",
        "target" : "1209",
        "selected" : false,
        "EdgeBetweenness" : 878.72251232,
        "SUID" : 1637,
        "name" : "Q13573 (pp) Q09472",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q09472",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1636",
        "source" : "1227",
        "target" : "1208",
        "selected" : false,
        "EdgeBetweenness" : 301.1688813,
        "SUID" : 1636,
        "name" : "Q13573 (pp) Q6P2Q9",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q6P2Q9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1635",
        "source" : "1227",
        "target" : "1207",
        "selected" : false,
        "EdgeBetweenness" : 1819.65783941,
        "SUID" : 1635,
        "name" : "Q13573 (pp) Q99459",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q99459",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1634",
        "source" : "1227",
        "target" : "1206",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1634,
        "name" : "Q13573 (pp) P26641",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) P26641",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1633",
        "source" : "1227",
        "target" : "1237",
        "selected" : false,
        "EdgeBetweenness" : 1173.22630117,
        "SUID" : 1633,
        "name" : "Q13573 (pp) P68104",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) P68104",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1632",
        "source" : "1227",
        "target" : "1205",
        "selected" : false,
        "EdgeBetweenness" : 888.03567612,
        "SUID" : 1632,
        "name" : "Q13573 (pp) Q16659",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q16659",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1631",
        "source" : "1227",
        "target" : "1204",
        "selected" : false,
        "EdgeBetweenness" : 446.0412702,
        "SUID" : 1631,
        "name" : "Q13573 (pp) P11940",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) P11940",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1630",
        "source" : "1227",
        "target" : "1203",
        "selected" : false,
        "EdgeBetweenness" : 823.74290867,
        "SUID" : 1630,
        "name" : "Q13573 (pp) O60216",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) O60216",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1629",
        "source" : "1227",
        "target" : "1202",
        "selected" : false,
        "EdgeBetweenness" : 650.76277221,
        "SUID" : 1629,
        "name" : "Q13573 (pp) P38919",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) P38919",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1628",
        "source" : "1227",
        "target" : "1201",
        "selected" : false,
        "EdgeBetweenness" : 362.18170316,
        "SUID" : 1628,
        "name" : "Q13573 (pp) P61326",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) P61326",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1627",
        "source" : "1227",
        "target" : "1200",
        "selected" : false,
        "EdgeBetweenness" : 436.54424973,
        "SUID" : 1627,
        "name" : "Q13573 (pp) O43290",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) O43290",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1626",
        "source" : "1227",
        "target" : "1199",
        "selected" : false,
        "EdgeBetweenness" : 436.54424973,
        "SUID" : 1626,
        "name" : "Q13573 (pp) Q8WYA6",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q8WYA6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1625",
        "source" : "1227",
        "target" : "1198",
        "selected" : false,
        "EdgeBetweenness" : 343.68802654,
        "SUID" : 1625,
        "name" : "Q13573 (pp) Q8TAD8",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q8TAD8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1624",
        "source" : "1227",
        "target" : "1197",
        "selected" : false,
        "EdgeBetweenness" : 446.0412702,
        "SUID" : 1624,
        "name" : "Q13573 (pp) P55081",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) P55081",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1623",
        "source" : "1227",
        "target" : "1196",
        "selected" : false,
        "EdgeBetweenness" : 599.19386857,
        "SUID" : 1623,
        "name" : "Q13573 (pp) Q96DB2",
        "interaction" : "pp",
        "shared_name" : "Q13573 (pp) Q96DB2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1622",
        "source" : "1224",
        "target" : "1238",
        "selected" : false,
        "EdgeBetweenness" : 307.97737061,
        "SUID" : 1622,
        "name" : "P61024 (pp) Q7L5N1",
        "interaction" : "pp",
        "shared_name" : "P61024 (pp) Q7L5N1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1621",
        "source" : "1224",
        "target" : "1223",
        "selected" : false,
        "EdgeBetweenness" : 374.64003385,
        "SUID" : 1621,
        "name" : "P61024 (pp) P63208",
        "interaction" : "pp",
        "shared_name" : "P61024 (pp) P63208",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1620",
        "source" : "1222",
        "target" : "1221",
        "selected" : false,
        "EdgeBetweenness" : 134.7502261,
        "SUID" : 1620,
        "name" : "P78318 (pp) P60510",
        "interaction" : "pp",
        "shared_name" : "P78318 (pp) P60510",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1619",
        "source" : "1222",
        "target" : "1220",
        "selected" : false,
        "EdgeBetweenness" : 617.53204605,
        "SUID" : 1619,
        "name" : "P78318 (pp) P67775",
        "interaction" : "pp",
        "shared_name" : "P78318 (pp) P67775",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1618",
        "source" : "1222",
        "target" : "1219",
        "selected" : false,
        "EdgeBetweenness" : 111.0057406,
        "SUID" : 1618,
        "name" : "P78318 (pp) P62714",
        "interaction" : "pp",
        "shared_name" : "P78318 (pp) P62714",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1617",
        "source" : "1218",
        "target" : "1217",
        "selected" : false,
        "EdgeBetweenness" : 247.93017024,
        "SUID" : 1617,
        "name" : "P78406 (pp) Q93009",
        "interaction" : "pp",
        "shared_name" : "P78406 (pp) Q93009",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1616",
        "source" : "1218",
        "target" : "1243",
        "selected" : false,
        "EdgeBetweenness" : 551.96376591,
        "SUID" : 1616,
        "name" : "P78406 (pp) Q9UBU9",
        "interaction" : "pp",
        "shared_name" : "P78406 (pp) Q9UBU9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1615",
        "source" : "1218",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 1277.14682988,
        "SUID" : 1615,
        "name" : "P78406 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P78406 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1614",
        "source" : "1218",
        "target" : "1216",
        "selected" : false,
        "EdgeBetweenness" : 228.7858153,
        "SUID" : 1614,
        "name" : "P78406 (pp) Q9BUJ2",
        "interaction" : "pp",
        "shared_name" : "P78406 (pp) Q9BUJ2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1613",
        "source" : "1218",
        "target" : "1215",
        "selected" : false,
        "EdgeBetweenness" : 285.39510885,
        "SUID" : 1613,
        "name" : "P78406 (pp) O00418",
        "interaction" : "pp",
        "shared_name" : "P78406 (pp) O00418",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1612",
        "source" : "1195",
        "target" : "1221",
        "selected" : false,
        "EdgeBetweenness" : 376.5519306,
        "SUID" : 1612,
        "name" : "Q14738 (pp) P60510",
        "interaction" : "pp",
        "shared_name" : "Q14738 (pp) P60510",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1611",
        "source" : "1195",
        "target" : "1220",
        "selected" : false,
        "EdgeBetweenness" : 520.64648709,
        "SUID" : 1611,
        "name" : "Q14738 (pp) P67775",
        "interaction" : "pp",
        "shared_name" : "Q14738 (pp) P67775",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1610",
        "source" : "1195",
        "target" : "1194",
        "selected" : false,
        "EdgeBetweenness" : 317.25860795,
        "SUID" : 1610,
        "name" : "Q14738 (pp) P30153",
        "interaction" : "pp",
        "shared_name" : "Q14738 (pp) P30153",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1609",
        "source" : "1195",
        "target" : "1219",
        "selected" : false,
        "EdgeBetweenness" : 286.014464,
        "SUID" : 1609,
        "name" : "Q14738 (pp) P62714",
        "interaction" : "pp",
        "shared_name" : "Q14738 (pp) P62714",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1608",
        "source" : "1195",
        "target" : "1193",
        "selected" : false,
        "EdgeBetweenness" : 995.13948981,
        "SUID" : 1608,
        "name" : "Q14738 (pp) P31946",
        "interaction" : "pp",
        "shared_name" : "Q14738 (pp) P31946",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1607",
        "source" : "1192",
        "target" : "1191",
        "selected" : false,
        "EdgeBetweenness" : 153.91803982,
        "SUID" : 1607,
        "name" : "Q16875 (pp) P49407",
        "interaction" : "pp",
        "shared_name" : "Q16875 (pp) P49407",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1606",
        "source" : "1192",
        "target" : "1190",
        "selected" : false,
        "EdgeBetweenness" : 541.62785249,
        "SUID" : 1606,
        "name" : "Q16875 (pp) P32121",
        "interaction" : "pp",
        "shared_name" : "Q16875 (pp) P32121",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1605",
        "source" : "1189",
        "target" : "1188",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1605,
        "name" : "Q5T160 (pp) Q9Y5J5",
        "interaction" : "pp",
        "shared_name" : "Q5T160 (pp) Q9Y5J5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1604",
        "source" : "1187",
        "target" : "1191",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1604,
        "name" : "Q5T5C0 (pp) P49407",
        "interaction" : "pp",
        "shared_name" : "Q5T5C0 (pp) P49407",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1603",
        "source" : "1186",
        "target" : "1185",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 1603,
        "name" : "Q5T653 (pp) Q14197",
        "interaction" : "pp",
        "shared_name" : "Q5T653 (pp) Q14197",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1602",
        "source" : "1184",
        "target" : "1183",
        "selected" : false,
        "EdgeBetweenness" : 360.12982849,
        "SUID" : 1602,
        "name" : "Q7L590 (pp) P19012",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) P19012",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1601",
        "source" : "1184",
        "target" : "1182",
        "selected" : false,
        "EdgeBetweenness" : 659.06597779,
        "SUID" : 1601,
        "name" : "Q7L590 (pp) Q15834",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) Q15834",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1600",
        "source" : "1184",
        "target" : "1181",
        "selected" : false,
        "EdgeBetweenness" : 897.22995388,
        "SUID" : 1600,
        "name" : "Q7L590 (pp) Q13137",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) Q13137",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1599",
        "source" : "1184",
        "target" : "1180",
        "selected" : false,
        "EdgeBetweenness" : 582.51194976,
        "SUID" : 1599,
        "name" : "Q7L590 (pp) Q7Z7J5",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) Q7Z7J5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1598",
        "source" : "1184",
        "target" : "1179",
        "selected" : false,
        "EdgeBetweenness" : 668.02554814,
        "SUID" : 1598,
        "name" : "Q7L590 (pp) Q14566",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) Q14566",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1597",
        "source" : "1184",
        "target" : "1178",
        "selected" : false,
        "EdgeBetweenness" : 268.14743727,
        "SUID" : 1597,
        "name" : "Q7L590 (pp) P33993",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) P33993",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1596",
        "source" : "1184",
        "target" : "1255",
        "selected" : false,
        "EdgeBetweenness" : 830.0549296,
        "SUID" : 1596,
        "name" : "Q7L590 (pp) Q9Y6K9",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) Q9Y6K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1595",
        "source" : "1184",
        "target" : "1177",
        "selected" : false,
        "EdgeBetweenness" : 1040.45945441,
        "SUID" : 1595,
        "name" : "Q7L590 (pp) O43929",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) O43929",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1594",
        "source" : "1184",
        "target" : "1176",
        "selected" : false,
        "EdgeBetweenness" : 268.14743727,
        "SUID" : 1594,
        "name" : "Q7L590 (pp) P49736",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) P49736",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1593",
        "source" : "1184",
        "target" : "1175",
        "selected" : false,
        "EdgeBetweenness" : 268.14743727,
        "SUID" : 1593,
        "name" : "Q7L590 (pp) P25205",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) P25205",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1592",
        "source" : "1184",
        "target" : "1207",
        "selected" : false,
        "EdgeBetweenness" : 1920.29818156,
        "SUID" : 1592,
        "name" : "Q7L590 (pp) Q99459",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) Q99459",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1591",
        "source" : "1184",
        "target" : "1174",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1591,
        "name" : "Q7L590 (pp) Q00534",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) Q00534",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1590",
        "source" : "1184",
        "target" : "1173",
        "selected" : false,
        "EdgeBetweenness" : 534.29487453,
        "SUID" : 1590,
        "name" : "Q7L590 (pp) P42771",
        "interaction" : "pp",
        "shared_name" : "Q7L590 (pp) P42771",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1589",
        "source" : "1179",
        "target" : "1179",
        "selected" : false,
        "SUID" : 1589,
        "name" : "Q14566 (pp) Q14566",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) Q14566",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1588",
        "source" : "1179",
        "target" : "1082",
        "selected" : false,
        "EdgeBetweenness" : 623.24320129,
        "SUID" : 1588,
        "name" : "Q14566 (pp) P25786",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) P25786",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1587",
        "source" : "1179",
        "target" : "1176",
        "selected" : false,
        "EdgeBetweenness" : 223.85256273,
        "SUID" : 1587,
        "name" : "Q14566 (pp) P49736",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) P49736",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1586",
        "source" : "1179",
        "target" : "1178",
        "selected" : false,
        "EdgeBetweenness" : 223.85256273,
        "SUID" : 1586,
        "name" : "Q14566 (pp) P33993",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) P33993",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1585",
        "source" : "1179",
        "target" : "1217",
        "selected" : false,
        "EdgeBetweenness" : 395.05044228,
        "SUID" : 1585,
        "name" : "Q14566 (pp) Q93009",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) Q93009",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1584",
        "source" : "1179",
        "target" : "1173",
        "selected" : false,
        "EdgeBetweenness" : 445.70512547,
        "SUID" : 1584,
        "name" : "Q14566 (pp) P42771",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) P42771",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1583",
        "source" : "1179",
        "target" : "1175",
        "selected" : false,
        "EdgeBetweenness" : 223.85256273,
        "SUID" : 1583,
        "name" : "Q14566 (pp) P25205",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) P25205",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1582",
        "source" : "1179",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 1813.329197,
        "SUID" : 1582,
        "name" : "Q14566 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1581",
        "source" : "1179",
        "target" : "1228",
        "selected" : false,
        "EdgeBetweenness" : 692.1198,
        "SUID" : 1581,
        "name" : "Q14566 (pp) P19320",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) P19320",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1580",
        "source" : "1179",
        "target" : "1063",
        "selected" : false,
        "EdgeBetweenness" : 640.25709133,
        "SUID" : 1580,
        "name" : "Q14566 (pp) Q14683",
        "interaction" : "pp",
        "shared_name" : "Q14566 (pp) Q14683",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1579",
        "source" : "1172",
        "target" : "1190",
        "selected" : false,
        "EdgeBetweenness" : 409.23127077,
        "SUID" : 1579,
        "name" : "Q96GQ7 (pp) P32121",
        "interaction" : "pp",
        "shared_name" : "Q96GQ7 (pp) P32121",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1578",
        "source" : "1172",
        "target" : "1191",
        "selected" : false,
        "EdgeBetweenness" : 922.37214751,
        "SUID" : 1578,
        "name" : "Q96GQ7 (pp) P49407",
        "interaction" : "pp",
        "shared_name" : "Q96GQ7 (pp) P49407",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1577",
        "source" : "1172",
        "target" : "1171",
        "selected" : false,
        "EdgeBetweenness" : 347.29074855,
        "SUID" : 1577,
        "name" : "Q96GQ7 (pp) Q9NX58",
        "interaction" : "pp",
        "shared_name" : "Q96GQ7 (pp) Q9NX58",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1576",
        "source" : "1172",
        "target" : "1170",
        "selected" : false,
        "EdgeBetweenness" : 1110.41708026,
        "SUID" : 1576,
        "name" : "Q96GQ7 (pp) P61981",
        "interaction" : "pp",
        "shared_name" : "Q96GQ7 (pp) P61981",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1575",
        "source" : "1172",
        "target" : "1169",
        "selected" : false,
        "EdgeBetweenness" : 1179.31707126,
        "SUID" : 1575,
        "name" : "Q96GQ7 (pp) P03372",
        "interaction" : "pp",
        "shared_name" : "Q96GQ7 (pp) P03372",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1574",
        "source" : "1172",
        "target" : "1196",
        "selected" : false,
        "EdgeBetweenness" : 427.1312645,
        "SUID" : 1574,
        "name" : "Q96GQ7 (pp) Q96DB2",
        "interaction" : "pp",
        "shared_name" : "Q96GQ7 (pp) Q96DB2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1573",
        "source" : "1165",
        "target" : "1256",
        "selected" : false,
        "EdgeBetweenness" : 116.88501897,
        "SUID" : 1573,
        "name" : "Q9UMR2 (pp) P63244",
        "interaction" : "pp",
        "shared_name" : "Q9UMR2 (pp) P63244",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1572",
        "source" : "1165",
        "target" : "1255",
        "selected" : false,
        "EdgeBetweenness" : 551.17547923,
        "SUID" : 1572,
        "name" : "Q9UMR2 (pp) Q9Y6K9",
        "interaction" : "pp",
        "shared_name" : "Q9UMR2 (pp) Q9Y6K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1571",
        "source" : "1164",
        "target" : "1207",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1571,
        "name" : "Q9UPN6 (pp) Q99459",
        "interaction" : "pp",
        "shared_name" : "Q9UPN6 (pp) Q99459",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1570",
        "source" : "1163",
        "target" : "1162",
        "selected" : false,
        "EdgeBetweenness" : 520.60750188,
        "SUID" : 1570,
        "name" : "Q9Y4Z0 (pp) P62304",
        "interaction" : "pp",
        "shared_name" : "Q9Y4Z0 (pp) P62304",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1569",
        "source" : "1163",
        "target" : "1181",
        "selected" : false,
        "EdgeBetweenness" : 596.60329633,
        "SUID" : 1569,
        "name" : "Q9Y4Z0 (pp) Q13137",
        "interaction" : "pp",
        "shared_name" : "Q9Y4Z0 (pp) Q13137",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1568",
        "source" : "1163",
        "target" : "1245",
        "selected" : false,
        "EdgeBetweenness" : 481.75756159,
        "SUID" : 1568,
        "name" : "Q9Y4Z0 (pp) O15116",
        "interaction" : "pp",
        "shared_name" : "Q9Y4Z0 (pp) O15116",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1567",
        "source" : "1163",
        "target" : "1233",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1567,
        "name" : "Q9Y4Z0 (pp) O95777",
        "interaction" : "pp",
        "shared_name" : "Q9Y4Z0 (pp) O95777",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1566",
        "source" : "1163",
        "target" : "1161",
        "selected" : false,
        "EdgeBetweenness" : 708.30693785,
        "SUID" : 1566,
        "name" : "Q9Y4Z0 (pp) O43172",
        "interaction" : "pp",
        "shared_name" : "Q9Y4Z0 (pp) O43172",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1565",
        "source" : "1163",
        "target" : "1160",
        "selected" : false,
        "EdgeBetweenness" : 708.30693785,
        "SUID" : 1565,
        "name" : "Q9Y4Z0 (pp) Q96GM8",
        "interaction" : "pp",
        "shared_name" : "Q9Y4Z0 (pp) Q96GM8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1564",
        "source" : "1163",
        "target" : "1159",
        "selected" : false,
        "EdgeBetweenness" : 930.33227018,
        "SUID" : 1564,
        "name" : "Q9Y4Z0 (pp) Q9BQY4",
        "interaction" : "pp",
        "shared_name" : "Q9Y4Z0 (pp) Q9BQY4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1563",
        "source" : "1158",
        "target" : "1157",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1563,
        "name" : "O95342 (pp) P22736",
        "interaction" : "pp",
        "shared_name" : "O95342 (pp) P22736",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1562",
        "source" : "1156",
        "target" : "1155",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 1562,
        "name" : "Q9UNQ0 (pp) P0CG48",
        "interaction" : "pp",
        "shared_name" : "Q9UNQ0 (pp) P0CG48",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1561",
        "source" : "1154",
        "target" : "1188",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1561,
        "name" : "O95433 (pp) Q9Y5J5",
        "interaction" : "pp",
        "shared_name" : "O95433 (pp) Q9Y5J5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1560",
        "source" : "1154",
        "target" : "1153",
        "selected" : false,
        "EdgeBetweenness" : 1569.40638342,
        "SUID" : 1560,
        "name" : "O95433 (pp) P07900",
        "interaction" : "pp",
        "shared_name" : "O95433 (pp) P07900",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1559",
        "source" : "1154",
        "target" : "1152",
        "selected" : false,
        "EdgeBetweenness" : 3003.20795917,
        "SUID" : 1559,
        "name" : "O95433 (pp) P00533",
        "interaction" : "pp",
        "shared_name" : "O95433 (pp) P00533",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1558",
        "source" : "1154",
        "target" : "1151",
        "selected" : false,
        "EdgeBetweenness" : 1464.0,
        "SUID" : 1558,
        "name" : "O95433 (pp) P13569",
        "interaction" : "pp",
        "shared_name" : "O95433 (pp) P13569",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1557",
        "source" : "1154",
        "target" : "1150",
        "selected" : false,
        "EdgeBetweenness" : 1151.50262914,
        "SUID" : 1557,
        "name" : "O95433 (pp) P08238",
        "interaction" : "pp",
        "shared_name" : "O95433 (pp) P08238",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1556",
        "source" : "1149",
        "target" : "1169",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1556,
        "name" : "O75110 (pp) P03372",
        "interaction" : "pp",
        "shared_name" : "O75110 (pp) P03372",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1555",
        "source" : "1148",
        "target" : "1248",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1555,
        "name" : "Q8IW00 (pp) P36873",
        "interaction" : "pp",
        "shared_name" : "Q8IW00 (pp) P36873",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1554",
        "source" : "1147",
        "target" : "1146",
        "selected" : false,
        "EdgeBetweenness" : 442.96710185,
        "SUID" : 1554,
        "name" : "Q9BTK6 (pp) Q9BQ83",
        "interaction" : "pp",
        "shared_name" : "Q9BTK6 (pp) Q9BQ83",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1553",
        "source" : "1147",
        "target" : "1145",
        "selected" : false,
        "EdgeBetweenness" : 943.87963858,
        "SUID" : 1553,
        "name" : "Q9BTK6 (pp) P61964",
        "interaction" : "pp",
        "shared_name" : "Q9BTK6 (pp) P61964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1552",
        "source" : "1147",
        "target" : "1169",
        "selected" : false,
        "EdgeBetweenness" : 1259.9839457,
        "SUID" : 1552,
        "name" : "Q9BTK6 (pp) P03372",
        "interaction" : "pp",
        "shared_name" : "Q9BTK6 (pp) P03372",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1551",
        "source" : "1147",
        "target" : "1144",
        "selected" : false,
        "EdgeBetweenness" : 352.30672847,
        "SUID" : 1551,
        "name" : "Q9BTK6 (pp) Q15788",
        "interaction" : "pp",
        "shared_name" : "Q9BTK6 (pp) Q15788",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1550",
        "source" : "1143",
        "target" : "1142",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1550,
        "name" : "Q68CL5 (pp) Q01844",
        "interaction" : "pp",
        "shared_name" : "Q68CL5 (pp) Q01844",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1549",
        "source" : "1141",
        "target" : "1140",
        "selected" : false,
        "EdgeBetweenness" : 1464.0,
        "SUID" : 1549,
        "name" : "Q8N205 (pp) P49841",
        "interaction" : "pp",
        "shared_name" : "Q8N205 (pp) P49841",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1548",
        "source" : "1141",
        "target" : "1139",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1548,
        "name" : "Q8N205 (pp) P67870",
        "interaction" : "pp",
        "shared_name" : "Q8N205 (pp) P67870",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1547",
        "source" : "1138",
        "target" : "1220",
        "selected" : false,
        "EdgeBetweenness" : 825.0329101,
        "SUID" : 1547,
        "name" : "Q5THK1 (pp) P67775",
        "interaction" : "pp",
        "shared_name" : "Q5THK1 (pp) P67775",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1546",
        "source" : "1138",
        "target" : "1219",
        "selected" : false,
        "EdgeBetweenness" : 267.5112397,
        "SUID" : 1546,
        "name" : "Q5THK1 (pp) P62714",
        "interaction" : "pp",
        "shared_name" : "Q5THK1 (pp) P62714",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1545",
        "source" : "1138",
        "target" : "1194",
        "selected" : false,
        "EdgeBetweenness" : 256.35107241,
        "SUID" : 1545,
        "name" : "Q5THK1 (pp) P30153",
        "interaction" : "pp",
        "shared_name" : "Q5THK1 (pp) P30153",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1544",
        "source" : "1138",
        "target" : "1153",
        "selected" : false,
        "EdgeBetweenness" : 908.34729725,
        "SUID" : 1544,
        "name" : "Q5THK1 (pp) P07900",
        "interaction" : "pp",
        "shared_name" : "Q5THK1 (pp) P07900",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1543",
        "source" : "1137",
        "target" : "1136",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1543,
        "name" : "Q96EE4 (pp) P42858",
        "interaction" : "pp",
        "shared_name" : "Q96EE4 (pp) P42858",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1542",
        "source" : "1135",
        "target" : "1134",
        "selected" : false,
        "EdgeBetweenness" : 395.14881128,
        "SUID" : 1542,
        "name" : "Q9Y232 (pp) Q13547",
        "interaction" : "pp",
        "shared_name" : "Q9Y232 (pp) Q13547",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1541",
        "source" : "1135",
        "target" : "1214",
        "selected" : false,
        "EdgeBetweenness" : 407.59959531,
        "SUID" : 1541,
        "name" : "Q9Y232 (pp) Q92769",
        "interaction" : "pp",
        "shared_name" : "Q9Y232 (pp) Q92769",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1540",
        "source" : "1135",
        "target" : "1252",
        "selected" : false,
        "EdgeBetweenness" : 1094.88615087,
        "SUID" : 1540,
        "name" : "Q9Y232 (pp) P01106",
        "interaction" : "pp",
        "shared_name" : "Q9Y232 (pp) P01106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1539",
        "source" : "1135",
        "target" : "1133",
        "selected" : false,
        "EdgeBetweenness" : 837.5372761,
        "SUID" : 1539,
        "name" : "Q9Y232 (pp) Q09028",
        "interaction" : "pp",
        "shared_name" : "Q9Y232 (pp) Q09028",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1538",
        "source" : "1132",
        "target" : "1185",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 1538,
        "name" : "Q9BXW7 (pp) Q14197",
        "interaction" : "pp",
        "shared_name" : "Q9BXW7 (pp) Q14197",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1537",
        "source" : "1131",
        "target" : "1150",
        "selected" : false,
        "EdgeBetweenness" : 251.7170401,
        "SUID" : 1537,
        "name" : "Q9Y696 (pp) P08238",
        "interaction" : "pp",
        "shared_name" : "Q9Y696 (pp) P08238",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1536",
        "source" : "1131",
        "target" : "1130",
        "selected" : false,
        "EdgeBetweenness" : 390.53418672,
        "SUID" : 1536,
        "name" : "Q9Y696 (pp) Q04864",
        "interaction" : "pp",
        "shared_name" : "Q9Y696 (pp) Q04864",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1535",
        "source" : "1129",
        "target" : "1271",
        "selected" : false,
        "EdgeBetweenness" : 284.11786436,
        "SUID" : 1535,
        "name" : "P54105 (pp) O14744",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) O14744",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1534",
        "source" : "1129",
        "target" : "1128",
        "selected" : false,
        "EdgeBetweenness" : 244.07526781,
        "SUID" : 1534,
        "name" : "P54105 (pp) P62314",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) P62314",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1533",
        "source" : "1129",
        "target" : "1127",
        "selected" : false,
        "EdgeBetweenness" : 317.44208297,
        "SUID" : 1533,
        "name" : "P54105 (pp) P14678",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) P14678",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1532",
        "source" : "1129",
        "target" : "1126",
        "selected" : false,
        "EdgeBetweenness" : 410.63376852,
        "SUID" : 1532,
        "name" : "P54105 (pp) P62316",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) P62316",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1531",
        "source" : "1129",
        "target" : "1162",
        "selected" : false,
        "EdgeBetweenness" : 820.46961616,
        "SUID" : 1531,
        "name" : "P54105 (pp) P62304",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) P62304",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1530",
        "source" : "1129",
        "target" : "1242",
        "selected" : false,
        "EdgeBetweenness" : 481.20790041,
        "SUID" : 1530,
        "name" : "P54105 (pp) Q13283",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) Q13283",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1529",
        "source" : "1129",
        "target" : "1125",
        "selected" : false,
        "EdgeBetweenness" : 317.44208297,
        "SUID" : 1529,
        "name" : "P54105 (pp) P62306",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) P62306",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1528",
        "source" : "1129",
        "target" : "1190",
        "selected" : false,
        "EdgeBetweenness" : 622.16612446,
        "SUID" : 1528,
        "name" : "P54105 (pp) P32121",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) P32121",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1527",
        "source" : "1129",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 1442.46643964,
        "SUID" : 1527,
        "name" : "P54105 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1526",
        "source" : "1129",
        "target" : "1268",
        "selected" : false,
        "EdgeBetweenness" : 395.84878314,
        "SUID" : 1526,
        "name" : "P54105 (pp) P68400",
        "interaction" : "pp",
        "shared_name" : "P54105 (pp) P68400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1525",
        "source" : "1124",
        "target" : "1241",
        "selected" : false,
        "EdgeBetweenness" : 1647.14263385,
        "SUID" : 1525,
        "name" : "P35222 (pp) P25054",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P25054",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1524",
        "source" : "1124",
        "target" : "1123",
        "selected" : false,
        "EdgeBetweenness" : 833.18600531,
        "SUID" : 1524,
        "name" : "P35222 (pp) P10275",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P10275",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1523",
        "source" : "1124",
        "target" : "1140",
        "selected" : false,
        "EdgeBetweenness" : 1180.08355733,
        "SUID" : 1523,
        "name" : "P35222 (pp) P49841",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P49841",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1522",
        "source" : "1124",
        "target" : "1152",
        "selected" : false,
        "EdgeBetweenness" : 3388.37473422,
        "SUID" : 1522,
        "name" : "P35222 (pp) P00533",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P00533",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1521",
        "source" : "1124",
        "target" : "1169",
        "selected" : false,
        "EdgeBetweenness" : 2722.34576233,
        "SUID" : 1521,
        "name" : "P35222 (pp) P03372",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P03372",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1520",
        "source" : "1124",
        "target" : "1122",
        "selected" : false,
        "EdgeBetweenness" : 813.87849847,
        "SUID" : 1520,
        "name" : "P35222 (pp) Q9NQB0",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) Q9NQB0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1519",
        "source" : "1124",
        "target" : "1223",
        "selected" : false,
        "EdgeBetweenness" : 1264.91586393,
        "SUID" : 1519,
        "name" : "P35222 (pp) P63208",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P63208",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1518",
        "source" : "1124",
        "target" : "1121",
        "selected" : false,
        "EdgeBetweenness" : 813.87849847,
        "SUID" : 1518,
        "name" : "P35222 (pp) Q9Y297",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) Q9Y297",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1517",
        "source" : "1124",
        "target" : "1134",
        "selected" : false,
        "EdgeBetweenness" : 839.21434772,
        "SUID" : 1517,
        "name" : "P35222 (pp) Q13547",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) Q13547",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1516",
        "source" : "1124",
        "target" : "1120",
        "selected" : false,
        "EdgeBetweenness" : 784.90091359,
        "SUID" : 1516,
        "name" : "P35222 (pp) Q13616",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) Q13616",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1515",
        "source" : "1124",
        "target" : "1119",
        "selected" : false,
        "EdgeBetweenness" : 1310.77915311,
        "SUID" : 1515,
        "name" : "P35222 (pp) P19838",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P19838",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1514",
        "source" : "1124",
        "target" : "1118",
        "selected" : false,
        "EdgeBetweenness" : 567.91575595,
        "SUID" : 1514,
        "name" : "P35222 (pp) Q6P1J9",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) Q6P1J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1513",
        "source" : "1124",
        "target" : "1136",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1513,
        "name" : "P35222 (pp) P42858",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P42858",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1512",
        "source" : "1124",
        "target" : "1117",
        "selected" : false,
        "EdgeBetweenness" : 1667.00609,
        "SUID" : 1512,
        "name" : "P35222 (pp) P63104",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P63104",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1511",
        "source" : "1124",
        "target" : "1251",
        "selected" : false,
        "EdgeBetweenness" : 1532.31342514,
        "SUID" : 1511,
        "name" : "P35222 (pp) P15336",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) P15336",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1510",
        "source" : "1124",
        "target" : "1267",
        "selected" : false,
        "EdgeBetweenness" : 602.06608074,
        "SUID" : 1510,
        "name" : "P35222 (pp) O95405",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) O95405",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1509",
        "source" : "1124",
        "target" : "1116",
        "selected" : false,
        "EdgeBetweenness" : 567.91575595,
        "SUID" : 1509,
        "name" : "P35222 (pp) Q4VCS5",
        "interaction" : "pp",
        "shared_name" : "P35222 (pp) Q4VCS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1508",
        "source" : "1119",
        "target" : "1130",
        "selected" : false,
        "EdgeBetweenness" : 786.01998758,
        "SUID" : 1508,
        "name" : "P19838 (pp) Q04864",
        "interaction" : "pp",
        "shared_name" : "P19838 (pp) Q04864",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1507",
        "source" : "1119",
        "target" : "1119",
        "selected" : false,
        "SUID" : 1507,
        "name" : "P19838 (pp) P19838",
        "interaction" : "pp",
        "shared_name" : "P19838 (pp) P19838",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1506",
        "source" : "1119",
        "target" : "1134",
        "selected" : false,
        "EdgeBetweenness" : 296.83608733,
        "SUID" : 1506,
        "name" : "P19838 (pp) Q13547",
        "interaction" : "pp",
        "shared_name" : "P19838 (pp) Q13547",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1505",
        "source" : "1119",
        "target" : "1213",
        "selected" : false,
        "EdgeBetweenness" : 966.48974461,
        "SUID" : 1505,
        "name" : "P19838 (pp) P46531",
        "interaction" : "pp",
        "shared_name" : "P19838 (pp) P46531",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1504",
        "source" : "1119",
        "target" : "1157",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1504,
        "name" : "P19838 (pp) P22736",
        "interaction" : "pp",
        "shared_name" : "P19838 (pp) P22736",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1503",
        "source" : "1119",
        "target" : "1055",
        "selected" : false,
        "EdgeBetweenness" : 553.2330171,
        "SUID" : 1503,
        "name" : "P19838 (pp) P29590",
        "interaction" : "pp",
        "shared_name" : "P19838 (pp) P29590",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1502",
        "source" : "1119",
        "target" : "1077",
        "selected" : false,
        "EdgeBetweenness" : 805.25993777,
        "SUID" : 1502,
        "name" : "P19838 (pp) P27348",
        "interaction" : "pp",
        "shared_name" : "P19838 (pp) P27348",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1501",
        "source" : "1115",
        "target" : "1142",
        "selected" : false,
        "EdgeBetweenness" : 1283.66597703,
        "SUID" : 1501,
        "name" : "Q9H467 (pp) Q01844",
        "interaction" : "pp",
        "shared_name" : "Q9H467 (pp) Q01844",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1500",
        "source" : "1115",
        "target" : "1169",
        "selected" : false,
        "EdgeBetweenness" : 1755.16597703,
        "SUID" : 1500,
        "name" : "Q9H467 (pp) P03372",
        "interaction" : "pp",
        "shared_name" : "Q9H467 (pp) P03372",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1499",
        "source" : "1114",
        "target" : "1145",
        "selected" : false,
        "EdgeBetweenness" : 502.52959484,
        "SUID" : 1499,
        "name" : "Q9P0U4 (pp) P61964",
        "interaction" : "pp",
        "shared_name" : "Q9P0U4 (pp) P61964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1498",
        "source" : "1114",
        "target" : "1113",
        "selected" : false,
        "EdgeBetweenness" : 275.35171751,
        "SUID" : 1498,
        "name" : "Q9P0U4 (pp) P62136",
        "interaction" : "pp",
        "shared_name" : "Q9P0U4 (pp) P62136",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1497",
        "source" : "1112",
        "target" : "1139",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1497,
        "name" : "Q6IQ26 (pp) P67870",
        "interaction" : "pp",
        "shared_name" : "Q6IQ26 (pp) P67870",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1496",
        "source" : "1111",
        "target" : "1110",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1496,
        "name" : "O60443 (pp) P21246",
        "interaction" : "pp",
        "shared_name" : "O60443 (pp) P21246",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1495",
        "source" : "1109",
        "target" : "1108",
        "selected" : false,
        "EdgeBetweenness" : 326.11626568,
        "SUID" : 1495,
        "name" : "Q99615 (pp) O15198",
        "interaction" : "pp",
        "shared_name" : "Q99615 (pp) O15198",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1494",
        "source" : "1109",
        "target" : "1212",
        "selected" : false,
        "EdgeBetweenness" : 187.86676796,
        "SUID" : 1494,
        "name" : "Q99615 (pp) Q15796",
        "interaction" : "pp",
        "shared_name" : "Q99615 (pp) Q15796",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1493",
        "source" : "1107",
        "target" : "1170",
        "selected" : false,
        "EdgeBetweenness" : 681.56750224,
        "SUID" : 1493,
        "name" : "Q8IUD2 (pp) P61981",
        "interaction" : "pp",
        "shared_name" : "Q8IUD2 (pp) P61981",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1492",
        "source" : "1107",
        "target" : "1106",
        "selected" : false,
        "EdgeBetweenness" : 564.9311301,
        "SUID" : 1492,
        "name" : "Q8IUD2 (pp) Q8WVZ9",
        "interaction" : "pp",
        "shared_name" : "Q8IUD2 (pp) Q8WVZ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1491",
        "source" : "1107",
        "target" : "1252",
        "selected" : false,
        "EdgeBetweenness" : 714.46454773,
        "SUID" : 1491,
        "name" : "Q8IUD2 (pp) P01106",
        "interaction" : "pp",
        "shared_name" : "Q8IUD2 (pp) P01106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1490",
        "source" : "1105",
        "target" : "1223",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1490,
        "name" : "Q9UKT4 (pp) P63208",
        "interaction" : "pp",
        "shared_name" : "Q9UKT4 (pp) P63208",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1489",
        "source" : "1104",
        "target" : "1120",
        "selected" : false,
        "EdgeBetweenness" : 438.59551445,
        "SUID" : 1489,
        "name" : "Q9NRD1 (pp) Q13616",
        "interaction" : "pp",
        "shared_name" : "Q9NRD1 (pp) Q13616",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1488",
        "source" : "1104",
        "target" : "1177",
        "selected" : false,
        "EdgeBetweenness" : 759.53967419,
        "SUID" : 1488,
        "name" : "Q9NRD1 (pp) O43929",
        "interaction" : "pp",
        "shared_name" : "Q9NRD1 (pp) O43929",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1487",
        "source" : "1104",
        "target" : "1150",
        "selected" : false,
        "EdgeBetweenness" : 610.67949986,
        "SUID" : 1487,
        "name" : "Q9NRD1 (pp) P08238",
        "interaction" : "pp",
        "shared_name" : "Q9NRD1 (pp) P08238",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1486",
        "source" : "1103",
        "target" : "1102",
        "selected" : false,
        "EdgeBetweenness" : 246.66666667,
        "SUID" : 1486,
        "name" : "Q6ZNL6 (pp) O43463",
        "interaction" : "pp",
        "shared_name" : "Q6ZNL6 (pp) O43463",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1485",
        "source" : "1103",
        "target" : "1101",
        "selected" : false,
        "EdgeBetweenness" : 246.66666667,
        "SUID" : 1485,
        "name" : "Q6ZNL6 (pp) Q6NYC1",
        "interaction" : "pp",
        "shared_name" : "Q6ZNL6 (pp) Q6NYC1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1484",
        "source" : "1100",
        "target" : "1230",
        "selected" : false,
        "EdgeBetweenness" : 620.56912181,
        "SUID" : 1484,
        "name" : "P22607 (pp) Q12789",
        "interaction" : "pp",
        "shared_name" : "P22607 (pp) Q12789",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1483",
        "source" : "1100",
        "target" : "1099",
        "selected" : false,
        "EdgeBetweenness" : 1046.01537425,
        "SUID" : 1483,
        "name" : "P22607 (pp) P05787",
        "interaction" : "pp",
        "shared_name" : "P22607 (pp) P05787",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1482",
        "source" : "1100",
        "target" : "1229",
        "selected" : false,
        "EdgeBetweenness" : 620.56912181,
        "SUID" : 1482,
        "name" : "P22607 (pp) Q14181",
        "interaction" : "pp",
        "shared_name" : "P22607 (pp) Q14181",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1481",
        "source" : "1100",
        "target" : "1098",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1481,
        "name" : "P22607 (pp) P12236",
        "interaction" : "pp",
        "shared_name" : "P22607 (pp) P12236",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1480",
        "source" : "1100",
        "target" : "1150",
        "selected" : false,
        "EdgeBetweenness" : 1081.21723753,
        "SUID" : 1480,
        "name" : "P22607 (pp) P08238",
        "interaction" : "pp",
        "shared_name" : "P22607 (pp) P08238",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1479",
        "source" : "1100",
        "target" : "1100",
        "selected" : false,
        "SUID" : 1479,
        "name" : "P22607 (pp) P22607",
        "interaction" : "pp",
        "shared_name" : "P22607 (pp) P22607",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1478",
        "source" : "1097",
        "target" : "1228",
        "selected" : false,
        "EdgeBetweenness" : 518.24042593,
        "SUID" : 1478,
        "name" : "Q14315 (pp) P19320",
        "interaction" : "pp",
        "shared_name" : "Q14315 (pp) P19320",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1477",
        "source" : "1097",
        "target" : "1096",
        "selected" : false,
        "EdgeBetweenness" : 176.28804636,
        "SUID" : 1477,
        "name" : "Q14315 (pp) Q15051",
        "interaction" : "pp",
        "shared_name" : "Q14315 (pp) Q15051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1476",
        "source" : "1095",
        "target" : "1096",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1476,
        "name" : "O95995 (pp) Q15051",
        "interaction" : "pp",
        "shared_name" : "O95995 (pp) Q15051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1475",
        "source" : "1094",
        "target" : "1093",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1475,
        "name" : "P55259 (pp) Q96PN8",
        "interaction" : "pp",
        "shared_name" : "P55259 (pp) Q96PN8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1474",
        "source" : "1093",
        "target" : "1133",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1474,
        "name" : "Q96PN8 (pp) Q09028",
        "interaction" : "pp",
        "shared_name" : "Q96PN8 (pp) Q09028",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1473",
        "source" : "1092",
        "target" : "1091",
        "selected" : false,
        "EdgeBetweenness" : 307.11952636,
        "SUID" : 1473,
        "name" : "Q9HC44 (pp) Q9H8W4",
        "interaction" : "pp",
        "shared_name" : "Q9HC44 (pp) Q9H8W4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1472",
        "source" : "1092",
        "target" : "1142",
        "selected" : false,
        "EdgeBetweenness" : 405.22413535,
        "SUID" : 1472,
        "name" : "Q9HC44 (pp) Q01844",
        "interaction" : "pp",
        "shared_name" : "Q9HC44 (pp) Q01844",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1471",
        "source" : "1090",
        "target" : "1090",
        "selected" : false,
        "SUID" : 1471,
        "name" : "O15217 (pp) O15217",
        "interaction" : "pp",
        "shared_name" : "O15217 (pp) O15217",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1470",
        "source" : "1089",
        "target" : "1235",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1470,
        "name" : "O00178 (pp) P51858",
        "interaction" : "pp",
        "shared_name" : "O00178 (pp) P51858",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1469",
        "source" : "1088",
        "target" : "1087",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1469,
        "name" : "Q92833 (pp) P02768",
        "interaction" : "pp",
        "shared_name" : "Q92833 (pp) P02768",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1468",
        "source" : "1086",
        "target" : "1085",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1468,
        "name" : "Q8WZ19 (pp) Q8TBB1",
        "interaction" : "pp",
        "shared_name" : "Q8WZ19 (pp) Q8TBB1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1467",
        "source" : "1084",
        "target" : "1083",
        "selected" : false,
        "EdgeBetweenness" : 370.31758068,
        "SUID" : 1467,
        "name" : "Q5JR59 (pp) Q8N720",
        "interaction" : "pp",
        "shared_name" : "Q5JR59 (pp) Q8N720",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1466",
        "source" : "1084",
        "target" : "1082",
        "selected" : false,
        "EdgeBetweenness" : 733.27294295,
        "SUID" : 1466,
        "name" : "Q5JR59 (pp) P25786",
        "interaction" : "pp",
        "shared_name" : "Q5JR59 (pp) P25786",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1465",
        "source" : "1081",
        "target" : "1252",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1465,
        "name" : "Q76NI1 (pp) P01106",
        "interaction" : "pp",
        "shared_name" : "Q76NI1 (pp) P01106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1464",
        "source" : "1080",
        "target" : "1087",
        "selected" : false,
        "EdgeBetweenness" : 1464.0,
        "SUID" : 1464,
        "name" : "P13645 (pp) P02768",
        "interaction" : "pp",
        "shared_name" : "P13645 (pp) P02768",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1463",
        "source" : "1080",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 1360.63462325,
        "SUID" : 1463,
        "name" : "P13645 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P13645 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1462",
        "source" : "1080",
        "target" : "1228",
        "selected" : false,
        "EdgeBetweenness" : 655.590756,
        "SUID" : 1462,
        "name" : "P13645 (pp) P19320",
        "interaction" : "pp",
        "shared_name" : "P13645 (pp) P19320",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1461",
        "source" : "1079",
        "target" : "1183",
        "selected" : false,
        "EdgeBetweenness" : 612.12961926,
        "SUID" : 1461,
        "name" : "P05783 (pp) P19012",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) P19012",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1460",
        "source" : "1079",
        "target" : "1260",
        "selected" : false,
        "EdgeBetweenness" : 730.64077119,
        "SUID" : 1460,
        "name" : "P05783 (pp) Q8IYI6",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q8IYI6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1459",
        "source" : "1079",
        "target" : "1182",
        "selected" : false,
        "EdgeBetweenness" : 1429.52749293,
        "SUID" : 1459,
        "name" : "P05783 (pp) Q15834",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q15834",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1458",
        "source" : "1079",
        "target" : "1259",
        "selected" : false,
        "EdgeBetweenness" : 730.64077119,
        "SUID" : 1458,
        "name" : "P05783 (pp) O14964",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) O14964",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1457",
        "source" : "1079",
        "target" : "1078",
        "selected" : false,
        "EdgeBetweenness" : 3805.82924518,
        "SUID" : 1457,
        "name" : "P05783 (pp) Q9Y5B8",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q9Y5B8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1456",
        "source" : "1079",
        "target" : "1077",
        "selected" : false,
        "EdgeBetweenness" : 1010.4365951,
        "SUID" : 1456,
        "name" : "P05783 (pp) P27348",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) P27348",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1455",
        "source" : "1079",
        "target" : "1099",
        "selected" : false,
        "EdgeBetweenness" : 1456.92648536,
        "SUID" : 1455,
        "name" : "P05783 (pp) P05787",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) P05787",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1454",
        "source" : "1079",
        "target" : "1076",
        "selected" : false,
        "EdgeBetweenness" : 3721.06722475,
        "SUID" : 1454,
        "name" : "P05783 (pp) Q8NFA0",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q8NFA0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1453",
        "source" : "1079",
        "target" : "1170",
        "selected" : false,
        "EdgeBetweenness" : 1695.87599859,
        "SUID" : 1453,
        "name" : "P05783 (pp) P61981",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) P61981",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1452",
        "source" : "1079",
        "target" : "1117",
        "selected" : false,
        "EdgeBetweenness" : 1636.5681107,
        "SUID" : 1452,
        "name" : "P05783 (pp) P63104",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) P63104",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1451",
        "source" : "1079",
        "target" : "1228",
        "selected" : false,
        "EdgeBetweenness" : 1358.09339924,
        "SUID" : 1451,
        "name" : "P05783 (pp) P19320",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) P19320",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1450",
        "source" : "1079",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 3920.52622147,
        "SUID" : 1450,
        "name" : "P05783 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1449",
        "source" : "1079",
        "target" : "1251",
        "selected" : false,
        "EdgeBetweenness" : 1545.30875714,
        "SUID" : 1449,
        "name" : "P05783 (pp) P15336",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) P15336",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1448",
        "source" : "1079",
        "target" : "1255",
        "selected" : false,
        "EdgeBetweenness" : 1154.63005293,
        "SUID" : 1448,
        "name" : "P05783 (pp) Q9Y6K9",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q9Y6K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1447",
        "source" : "1079",
        "target" : "1075",
        "selected" : false,
        "EdgeBetweenness" : 650.6976506,
        "SUID" : 1447,
        "name" : "P05783 (pp) Q92837",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q92837",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1446",
        "source" : "1079",
        "target" : "1209",
        "selected" : false,
        "EdgeBetweenness" : 987.92067458,
        "SUID" : 1446,
        "name" : "P05783 (pp) Q09472",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q09472",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1445",
        "source" : "1079",
        "target" : "1207",
        "selected" : false,
        "EdgeBetweenness" : 2357.83078203,
        "SUID" : 1445,
        "name" : "P05783 (pp) Q99459",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q99459",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1444",
        "source" : "1079",
        "target" : "1074",
        "selected" : false,
        "EdgeBetweenness" : 972.13168712,
        "SUID" : 1444,
        "name" : "P05783 (pp) Q8N2W9",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q8N2W9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1443",
        "source" : "1079",
        "target" : "1073",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1443,
        "name" : "P05783 (pp) Q14161",
        "interaction" : "pp",
        "shared_name" : "P05783 (pp) Q14161",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1442",
        "source" : "1072",
        "target" : "1238",
        "selected" : false,
        "EdgeBetweenness" : 320.53591378,
        "SUID" : 1442,
        "name" : "Q16363 (pp) Q7L5N1",
        "interaction" : "pp",
        "shared_name" : "Q16363 (pp) Q7L5N1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1441",
        "source" : "1072",
        "target" : "1110",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1441,
        "name" : "Q16363 (pp) P21246",
        "interaction" : "pp",
        "shared_name" : "Q16363 (pp) P21246",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1440",
        "source" : "1072",
        "target" : "1239",
        "selected" : false,
        "EdgeBetweenness" : 217.93340965,
        "SUID" : 1440,
        "name" : "Q16363 (pp) Q9Y3C7",
        "interaction" : "pp",
        "shared_name" : "Q16363 (pp) Q9Y3C7",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1439",
        "source" : "1072",
        "target" : "1071",
        "selected" : false,
        "EdgeBetweenness" : 327.96017419,
        "SUID" : 1439,
        "name" : "Q16363 (pp) P04637",
        "interaction" : "pp",
        "shared_name" : "Q16363 (pp) P04637",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1438",
        "source" : "1072",
        "target" : "1236",
        "selected" : false,
        "EdgeBetweenness" : 217.93340965,
        "SUID" : 1438,
        "name" : "Q16363 (pp) Q13432",
        "interaction" : "pp",
        "shared_name" : "Q16363 (pp) Q13432",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1437",
        "source" : "1072",
        "target" : "1237",
        "selected" : false,
        "EdgeBetweenness" : 900.07923334,
        "SUID" : 1437,
        "name" : "Q16363 (pp) P68104",
        "interaction" : "pp",
        "shared_name" : "Q16363 (pp) P68104",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1436",
        "source" : "1072",
        "target" : "1241",
        "selected" : false,
        "EdgeBetweenness" : 1038.32177635,
        "SUID" : 1436,
        "name" : "Q16363 (pp) P25054",
        "interaction" : "pp",
        "shared_name" : "Q16363 (pp) P25054",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1435",
        "source" : "1070",
        "target" : "1212",
        "selected" : false,
        "EdgeBetweenness" : 115.91044132,
        "SUID" : 1435,
        "name" : "Q9Y2U8 (pp) Q15796",
        "interaction" : "pp",
        "shared_name" : "Q9Y2U8 (pp) Q15796",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1434",
        "source" : "1070",
        "target" : "1211",
        "selected" : false,
        "EdgeBetweenness" : 115.91044132,
        "SUID" : 1434,
        "name" : "Q9Y2U8 (pp) P84022",
        "interaction" : "pp",
        "shared_name" : "Q9Y2U8 (pp) P84022",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1433",
        "source" : "1070",
        "target" : "1108",
        "selected" : false,
        "EdgeBetweenness" : 185.43580285,
        "SUID" : 1433,
        "name" : "Q9Y2U8 (pp) O15198",
        "interaction" : "pp",
        "shared_name" : "Q9Y2U8 (pp) O15198",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1432",
        "source" : "1070",
        "target" : "1069",
        "selected" : false,
        "EdgeBetweenness" : 182.64825271,
        "SUID" : 1432,
        "name" : "Q9Y2U8 (pp) Q15797",
        "interaction" : "pp",
        "shared_name" : "Q9Y2U8 (pp) Q15797",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1431",
        "source" : "1068",
        "target" : "1151",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1431,
        "name" : "Q9Y608 (pp) P13569",
        "interaction" : "pp",
        "shared_name" : "Q9Y608 (pp) P13569",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1430",
        "source" : "1067",
        "target" : "1113",
        "selected" : false,
        "EdgeBetweenness" : 600.46727479,
        "SUID" : 1430,
        "name" : "O95819 (pp) P62136",
        "interaction" : "pp",
        "shared_name" : "O95819 (pp) P62136",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1429",
        "source" : "1067",
        "target" : "1248",
        "selected" : false,
        "EdgeBetweenness" : 2473.95888376,
        "SUID" : 1429,
        "name" : "O95819 (pp) P36873",
        "interaction" : "pp",
        "shared_name" : "O95819 (pp) P36873",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1428",
        "source" : "1067",
        "target" : "1078",
        "selected" : false,
        "EdgeBetweenness" : 3356.19288154,
        "SUID" : 1428,
        "name" : "O95819 (pp) Q9Y5B8",
        "interaction" : "pp",
        "shared_name" : "O95819 (pp) Q9Y5B8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1427",
        "source" : "1066",
        "target" : "1065",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 1427,
        "name" : "Q9NX47 (pp) P61088",
        "interaction" : "pp",
        "shared_name" : "Q9NX47 (pp) P61088",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1426",
        "source" : "1066",
        "target" : "1064",
        "selected" : false,
        "EdgeBetweenness" : 10.0,
        "SUID" : 1426,
        "name" : "Q9NX47 (pp) Q96B02",
        "interaction" : "pp",
        "shared_name" : "Q9NX47 (pp) Q96B02",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1425",
        "source" : "1066",
        "target" : "1155",
        "selected" : false,
        "EdgeBetweenness" : 16.0,
        "SUID" : 1425,
        "name" : "Q9NX47 (pp) P0CG48",
        "interaction" : "pp",
        "shared_name" : "Q9NX47 (pp) P0CG48",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1424",
        "source" : "1062",
        "target" : "1182",
        "selected" : false,
        "EdgeBetweenness" : 1136.83402297,
        "SUID" : 1424,
        "name" : "Q9HAF1 (pp) Q15834",
        "interaction" : "pp",
        "shared_name" : "Q9HAF1 (pp) Q15834",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1423",
        "source" : "1062",
        "target" : "1091",
        "selected" : false,
        "EdgeBetweenness" : 668.356001,
        "SUID" : 1423,
        "name" : "Q9HAF1 (pp) Q9H8W4",
        "interaction" : "pp",
        "shared_name" : "Q9HAF1 (pp) Q9H8W4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1422",
        "source" : "1061",
        "target" : "1205",
        "selected" : false,
        "EdgeBetweenness" : 269.79937436,
        "SUID" : 1422,
        "name" : "P26572 (pp) Q16659",
        "interaction" : "pp",
        "shared_name" : "P26572 (pp) Q16659",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1421",
        "source" : "1061",
        "target" : "1108",
        "selected" : false,
        "EdgeBetweenness" : 287.79342218,
        "SUID" : 1421,
        "name" : "P26572 (pp) O15198",
        "interaction" : "pp",
        "shared_name" : "P26572 (pp) O15198",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1420",
        "source" : "1060",
        "target" : "1173",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1420,
        "name" : "Q13201 (pp) P42771",
        "interaction" : "pp",
        "shared_name" : "Q13201 (pp) P42771",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1419",
        "source" : "1059",
        "target" : "1134",
        "selected" : false,
        "EdgeBetweenness" : 626.96198966,
        "SUID" : 1419,
        "name" : "O94776 (pp) Q13547",
        "interaction" : "pp",
        "shared_name" : "O94776 (pp) Q13547",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1418",
        "source" : "1059",
        "target" : "1214",
        "selected" : false,
        "EdgeBetweenness" : 870.67577857,
        "SUID" : 1418,
        "name" : "O94776 (pp) Q92769",
        "interaction" : "pp",
        "shared_name" : "O94776 (pp) Q92769",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1417",
        "source" : "1059",
        "target" : "1133",
        "selected" : false,
        "EdgeBetweenness" : 715.99884995,
        "SUID" : 1417,
        "name" : "O94776 (pp) Q09028",
        "interaction" : "pp",
        "shared_name" : "O94776 (pp) Q09028",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1416",
        "source" : "1059",
        "target" : "1169",
        "selected" : false,
        "EdgeBetweenness" : 1812.61528221,
        "SUID" : 1416,
        "name" : "O94776 (pp) P03372",
        "interaction" : "pp",
        "shared_name" : "O94776 (pp) P03372",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1415",
        "source" : "1059",
        "target" : "1265",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1415,
        "name" : "O94776 (pp) O60341",
        "interaction" : "pp",
        "shared_name" : "O94776 (pp) O60341",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1414",
        "source" : "1059",
        "target" : "1058",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1414,
        "name" : "O94776 (pp) Q8NEU8",
        "interaction" : "pp",
        "shared_name" : "O94776 (pp) Q8NEU8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1413",
        "source" : "1057",
        "target" : "1123",
        "selected" : false,
        "EdgeBetweenness" : 376.60544743,
        "SUID" : 1413,
        "name" : "Q13772 (pp) P10275",
        "interaction" : "pp",
        "shared_name" : "Q13772 (pp) P10275",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1412",
        "source" : "1057",
        "target" : "1056",
        "selected" : false,
        "EdgeBetweenness" : 320.29838782,
        "SUID" : 1412,
        "name" : "Q13772 (pp) P31749",
        "interaction" : "pp",
        "shared_name" : "Q13772 (pp) P31749",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1411",
        "source" : "1054",
        "target" : "1053",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 1411,
        "name" : "P24468 (pp) Q8WTS6",
        "interaction" : "pp",
        "shared_name" : "P24468 (pp) Q8WTS6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1410",
        "source" : "1052",
        "target" : "1153",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1410,
        "name" : "Q9NUG6 (pp) P07900",
        "interaction" : "pp",
        "shared_name" : "Q9NUG6 (pp) P07900",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1409",
        "source" : "1051",
        "target" : "1206",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1409,
        "name" : "Q9H4M7 (pp) P26641",
        "interaction" : "pp",
        "shared_name" : "Q9H4M7 (pp) P26641",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1408",
        "source" : "1050",
        "target" : "1049",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 1408,
        "name" : "Q9ULJ8 (pp) Q8TAF3",
        "interaction" : "pp",
        "shared_name" : "Q9ULJ8 (pp) Q8TAF3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1407",
        "source" : "1048",
        "target" : "1047",
        "selected" : false,
        "EdgeBetweenness" : 208.63299676,
        "SUID" : 1407,
        "name" : "Q9UMS4 (pp) O43660",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) O43660",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1406",
        "source" : "1048",
        "target" : "1207",
        "selected" : false,
        "EdgeBetweenness" : 315.07922345,
        "SUID" : 1406,
        "name" : "Q9UMS4 (pp) Q99459",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) Q99459",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1405",
        "source" : "1048",
        "target" : "1170",
        "selected" : false,
        "EdgeBetweenness" : 1169.28084472,
        "SUID" : 1405,
        "name" : "Q9UMS4 (pp) P61981",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) P61981",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1404",
        "source" : "1048",
        "target" : "1046",
        "selected" : false,
        "EdgeBetweenness" : 120.8153738,
        "SUID" : 1404,
        "name" : "Q9UMS4 (pp) Q15428",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) Q15428",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1403",
        "source" : "1048",
        "target" : "1208",
        "selected" : false,
        "EdgeBetweenness" : 278.33765698,
        "SUID" : 1403,
        "name" : "Q9UMS4 (pp) Q6P2Q9",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) Q6P2Q9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1402",
        "source" : "1048",
        "target" : "1045",
        "selected" : false,
        "EdgeBetweenness" : 772.11282515,
        "SUID" : 1402,
        "name" : "Q9UMS4 (pp) Q01081",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) Q01081",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1401",
        "source" : "1048",
        "target" : "1202",
        "selected" : false,
        "EdgeBetweenness" : 298.45194619,
        "SUID" : 1401,
        "name" : "Q9UMS4 (pp) P38919",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) P38919",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1400",
        "source" : "1048",
        "target" : "1201",
        "selected" : false,
        "EdgeBetweenness" : 217.53093766,
        "SUID" : 1400,
        "name" : "Q9UMS4 (pp) P61326",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) P61326",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1399",
        "source" : "1048",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 552.79984566,
        "SUID" : 1399,
        "name" : "Q9UMS4 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1398",
        "source" : "1048",
        "target" : "1231",
        "selected" : false,
        "EdgeBetweenness" : 151.22417044,
        "SUID" : 1398,
        "name" : "Q9UMS4 (pp) P98175",
        "interaction" : "pp",
        "shared_name" : "Q9UMS4 (pp) P98175",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1397",
        "source" : "1045",
        "target" : "1167",
        "selected" : false,
        "EdgeBetweenness" : 460.69677763,
        "SUID" : 1397,
        "name" : "Q01081 (pp) Q07955",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q07955",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1396",
        "source" : "1045",
        "target" : "1046",
        "selected" : false,
        "EdgeBetweenness" : 361.24166756,
        "SUID" : 1396,
        "name" : "Q01081 (pp) Q15428",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q15428",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1395",
        "source" : "1045",
        "target" : "1235",
        "selected" : false,
        "EdgeBetweenness" : 934.85889536,
        "SUID" : 1395,
        "name" : "Q01081 (pp) P51858",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) P51858",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1394",
        "source" : "1045",
        "target" : "1207",
        "selected" : false,
        "EdgeBetweenness" : 1550.04315732,
        "SUID" : 1394,
        "name" : "Q01081 (pp) Q99459",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q99459",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1393",
        "source" : "1045",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 2355.98522139,
        "SUID" : 1393,
        "name" : "Q01081 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1392",
        "source" : "1045",
        "target" : "1128",
        "selected" : false,
        "EdgeBetweenness" : 402.93808519,
        "SUID" : 1392,
        "name" : "Q01081 (pp) P62314",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) P62314",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1391",
        "source" : "1045",
        "target" : "1018",
        "selected" : false,
        "EdgeBetweenness" : 704.05128399,
        "SUID" : 1391,
        "name" : "Q01081 (pp) O75400",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) O75400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1390",
        "source" : "1045",
        "target" : "1030",
        "selected" : false,
        "EdgeBetweenness" : 374.53612374,
        "SUID" : 1390,
        "name" : "Q01081 (pp) Q13435",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q13435",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1389",
        "source" : "1045",
        "target" : "1231",
        "selected" : false,
        "EdgeBetweenness" : 311.08059231,
        "SUID" : 1389,
        "name" : "Q01081 (pp) P98175",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) P98175",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1388",
        "source" : "1045",
        "target" : "1161",
        "selected" : false,
        "EdgeBetweenness" : 1060.5391414,
        "SUID" : 1388,
        "name" : "Q01081 (pp) O43172",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) O43172",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1387",
        "source" : "1045",
        "target" : "1017",
        "selected" : false,
        "EdgeBetweenness" : 383.0465155,
        "SUID" : 1387,
        "name" : "Q01081 (pp) Q8NAV1",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q8NAV1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1386",
        "source" : "1045",
        "target" : "1197",
        "selected" : false,
        "EdgeBetweenness" : 451.5928915,
        "SUID" : 1386,
        "name" : "Q01081 (pp) P55081",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) P55081",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1385",
        "source" : "1045",
        "target" : "1166",
        "selected" : false,
        "EdgeBetweenness" : 485.61525911,
        "SUID" : 1385,
        "name" : "Q01081 (pp) Q15287",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q15287",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1384",
        "source" : "1045",
        "target" : "1016",
        "selected" : false,
        "EdgeBetweenness" : 383.0465155,
        "SUID" : 1384,
        "name" : "Q01081 (pp) Q70Z53",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q70Z53",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1383",
        "source" : "1045",
        "target" : "1160",
        "selected" : false,
        "EdgeBetweenness" : 1060.5391414,
        "SUID" : 1383,
        "name" : "Q01081 (pp) Q96GM8",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q96GM8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1382",
        "source" : "1045",
        "target" : "1015",
        "selected" : false,
        "EdgeBetweenness" : 917.93645153,
        "SUID" : 1382,
        "name" : "Q01081 (pp) Q8TBK6",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q8TBK6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1381",
        "source" : "1045",
        "target" : "1204",
        "selected" : false,
        "EdgeBetweenness" : 451.5928915,
        "SUID" : 1381,
        "name" : "Q01081 (pp) P11940",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) P11940",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1380",
        "source" : "1045",
        "target" : "1041",
        "selected" : false,
        "EdgeBetweenness" : 871.05538784,
        "SUID" : 1380,
        "name" : "Q01081 (pp) P78362",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) P78362",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1379",
        "source" : "1045",
        "target" : "1101",
        "selected" : false,
        "EdgeBetweenness" : 972.66666667,
        "SUID" : 1379,
        "name" : "Q01081 (pp) Q6NYC1",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q6NYC1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1378",
        "source" : "1045",
        "target" : "1102",
        "selected" : false,
        "EdgeBetweenness" : 972.66666667,
        "SUID" : 1378,
        "name" : "Q01081 (pp) O43463",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) O43463",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1377",
        "source" : "1045",
        "target" : "1225",
        "selected" : false,
        "EdgeBetweenness" : 399.62707727,
        "SUID" : 1377,
        "name" : "Q01081 (pp) Q9UPE1",
        "interaction" : "pp",
        "shared_name" : "Q01081 (pp) Q9UPE1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1376",
        "source" : "1044",
        "target" : "1098",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1376,
        "name" : "O95084 (pp) P12236",
        "interaction" : "pp",
        "shared_name" : "O95084 (pp) P12236",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1375",
        "source" : "1043",
        "target" : "1127",
        "selected" : false,
        "EdgeBetweenness" : 424.99272918,
        "SUID" : 1375,
        "name" : "P25788 (pp) P14678",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P14678",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1374",
        "source" : "1043",
        "target" : "1042",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1374,
        "name" : "P25788 (pp) O75558",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) O75558",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1373",
        "source" : "1043",
        "target" : "1125",
        "selected" : false,
        "EdgeBetweenness" : 424.99272918,
        "SUID" : 1373,
        "name" : "P25788 (pp) P62306",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P62306",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1372",
        "source" : "1043",
        "target" : "1082",
        "selected" : false,
        "EdgeBetweenness" : 873.8011379,
        "SUID" : 1372,
        "name" : "P25788 (pp) P25786",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P25786",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1371",
        "source" : "1043",
        "target" : "1146",
        "selected" : false,
        "EdgeBetweenness" : 737.8675503,
        "SUID" : 1371,
        "name" : "P25788 (pp) Q9BQ83",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) Q9BQ83",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1370",
        "source" : "1043",
        "target" : "1255",
        "selected" : false,
        "EdgeBetweenness" : 1110.14902869,
        "SUID" : 1370,
        "name" : "P25788 (pp) Q9Y6K9",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) Q9Y6K9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1369",
        "source" : "1043",
        "target" : "1252",
        "selected" : false,
        "EdgeBetweenness" : 1686.57691462,
        "SUID" : 1369,
        "name" : "P25788 (pp) P01106",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P01106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1368",
        "source" : "1043",
        "target" : "1246",
        "selected" : false,
        "EdgeBetweenness" : 1009.69521167,
        "SUID" : 1368,
        "name" : "P25788 (pp) P25787",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P25787",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1367",
        "source" : "1043",
        "target" : "1228",
        "selected" : false,
        "EdgeBetweenness" : 1299.52055227,
        "SUID" : 1367,
        "name" : "P25788 (pp) P19320",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P19320",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1366",
        "source" : "1043",
        "target" : "1268",
        "selected" : false,
        "EdgeBetweenness" : 993.82393504,
        "SUID" : 1366,
        "name" : "P25788 (pp) P68400",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P68400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1365",
        "source" : "1043",
        "target" : "1096",
        "selected" : false,
        "EdgeBetweenness" : 945.75957407,
        "SUID" : 1365,
        "name" : "P25788 (pp) Q15051",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) Q15051",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1364",
        "source" : "1043",
        "target" : "1055",
        "selected" : false,
        "EdgeBetweenness" : 676.90094656,
        "SUID" : 1364,
        "name" : "P25788 (pp) P29590",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P29590",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1363",
        "source" : "1043",
        "target" : "1121",
        "selected" : false,
        "EdgeBetweenness" : 867.14857416,
        "SUID" : 1363,
        "name" : "P25788 (pp) Q9Y297",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) Q9Y297",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1362",
        "source" : "1043",
        "target" : "1075",
        "selected" : false,
        "EdgeBetweenness" : 522.54734078,
        "SUID" : 1362,
        "name" : "P25788 (pp) Q92837",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) Q92837",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1361",
        "source" : "1043",
        "target" : "1122",
        "selected" : false,
        "EdgeBetweenness" : 867.14857416,
        "SUID" : 1361,
        "name" : "P25788 (pp) Q9NQB0",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) Q9NQB0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1360",
        "source" : "1043",
        "target" : "1041",
        "selected" : false,
        "EdgeBetweenness" : 843.26934055,
        "SUID" : 1360,
        "name" : "P25788 (pp) P78362",
        "interaction" : "pp",
        "shared_name" : "P25788 (pp) P78362",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1359",
        "source" : "1040",
        "target" : "1058",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1359,
        "name" : "Q9UL26 (pp) Q8NEU8",
        "interaction" : "pp",
        "shared_name" : "Q9UL26 (pp) Q8NEU8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1358",
        "source" : "1039",
        "target" : "1210",
        "selected" : false,
        "EdgeBetweenness" : 273.1601282,
        "SUID" : 1358,
        "name" : "P10276 (pp) O75376",
        "interaction" : "pp",
        "shared_name" : "P10276 (pp) O75376",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1357",
        "source" : "1039",
        "target" : "1258",
        "selected" : false,
        "EdgeBetweenness" : 484.71845762,
        "SUID" : 1357,
        "name" : "P10276 (pp) Q15648",
        "interaction" : "pp",
        "shared_name" : "P10276 (pp) Q15648",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1356",
        "source" : "1039",
        "target" : "1144",
        "selected" : false,
        "EdgeBetweenness" : 486.20362046,
        "SUID" : 1356,
        "name" : "P10276 (pp) Q15788",
        "interaction" : "pp",
        "shared_name" : "P10276 (pp) Q15788",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1355",
        "source" : "1039",
        "target" : "1205",
        "selected" : false,
        "EdgeBetweenness" : 442.37703395,
        "SUID" : 1355,
        "name" : "P10276 (pp) Q16659",
        "interaction" : "pp",
        "shared_name" : "P10276 (pp) Q16659",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1354",
        "source" : "1039",
        "target" : "1056",
        "selected" : false,
        "EdgeBetweenness" : 641.42155543,
        "SUID" : 1354,
        "name" : "P10276 (pp) P31749",
        "interaction" : "pp",
        "shared_name" : "P10276 (pp) P31749",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1353",
        "source" : "1039",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 1789.87140611,
        "SUID" : 1353,
        "name" : "P10276 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P10276 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1352",
        "source" : "1038",
        "target" : "1038",
        "selected" : false,
        "SUID" : 1352,
        "name" : "Q8TC12 (pp) Q8TC12",
        "interaction" : "pp",
        "shared_name" : "Q8TC12 (pp) Q8TC12",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1351",
        "source" : "1037",
        "target" : "1065",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 1351,
        "name" : "Q9H6Y7 (pp) P61088",
        "interaction" : "pp",
        "shared_name" : "Q9H6Y7 (pp) P61088",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1350",
        "source" : "1037",
        "target" : "1064",
        "selected" : false,
        "EdgeBetweenness" : 6.0,
        "SUID" : 1350,
        "name" : "Q9H6Y7 (pp) Q96B02",
        "interaction" : "pp",
        "shared_name" : "Q9H6Y7 (pp) Q96B02",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1349",
        "source" : "1036",
        "target" : "1235",
        "selected" : false,
        "EdgeBetweenness" : 485.48410185,
        "SUID" : 1349,
        "name" : "P84098 (pp) P51858",
        "interaction" : "pp",
        "shared_name" : "P84098 (pp) P51858",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1348",
        "source" : "1036",
        "target" : "1190",
        "selected" : false,
        "EdgeBetweenness" : 231.92243882,
        "SUID" : 1348,
        "name" : "P84098 (pp) P32121",
        "interaction" : "pp",
        "shared_name" : "P84098 (pp) P32121",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1347",
        "source" : "1036",
        "target" : "1169",
        "selected" : false,
        "EdgeBetweenness" : 692.41122923,
        "SUID" : 1347,
        "name" : "P84098 (pp) P03372",
        "interaction" : "pp",
        "shared_name" : "P84098 (pp) P03372",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1346",
        "source" : "1036",
        "target" : "1201",
        "selected" : false,
        "EdgeBetweenness" : 171.45063336,
        "SUID" : 1346,
        "name" : "P84098 (pp) P61326",
        "interaction" : "pp",
        "shared_name" : "P84098 (pp) P61326",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1345",
        "source" : "1036",
        "target" : "1202",
        "selected" : false,
        "EdgeBetweenness" : 232.58012498,
        "SUID" : 1345,
        "name" : "P84098 (pp) P38919",
        "interaction" : "pp",
        "shared_name" : "P84098 (pp) P38919",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1344",
        "source" : "1035",
        "target" : "1101",
        "selected" : false,
        "EdgeBetweenness" : 246.66666667,
        "SUID" : 1344,
        "name" : "Q6UXX9 (pp) Q6NYC1",
        "interaction" : "pp",
        "shared_name" : "Q6UXX9 (pp) Q6NYC1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1343",
        "source" : "1035",
        "target" : "1102",
        "selected" : false,
        "EdgeBetweenness" : 246.66666667,
        "SUID" : 1343,
        "name" : "Q6UXX9 (pp) O43463",
        "interaction" : "pp",
        "shared_name" : "Q6UXX9 (pp) O43463",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1342",
        "source" : "1034",
        "target" : "1073",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1342,
        "name" : "Q96T51 (pp) Q14161",
        "interaction" : "pp",
        "shared_name" : "Q96T51 (pp) Q14161",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1341",
        "source" : "1033",
        "target" : "1170",
        "selected" : false,
        "EdgeBetweenness" : 1779.37599775,
        "SUID" : 1341,
        "name" : "Q9UPU9 (pp) P61981",
        "interaction" : "pp",
        "shared_name" : "Q9UPU9 (pp) P61981",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1340",
        "source" : "1033",
        "target" : "1193",
        "selected" : false,
        "EdgeBetweenness" : 1354.43948981,
        "SUID" : 1340,
        "name" : "Q9UPU9 (pp) P31946",
        "interaction" : "pp",
        "shared_name" : "Q9UPU9 (pp) P31946",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1339",
        "source" : "1032",
        "target" : "1238",
        "selected" : false,
        "EdgeBetweenness" : 323.22381406,
        "SUID" : 1339,
        "name" : "P05154 (pp) Q7L5N1",
        "interaction" : "pp",
        "shared_name" : "P05154 (pp) Q7L5N1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1338",
        "source" : "1032",
        "target" : "1074",
        "selected" : false,
        "EdgeBetweenness" : 531.159767,
        "SUID" : 1338,
        "name" : "P05154 (pp) Q8N2W9",
        "interaction" : "pp",
        "shared_name" : "P05154 (pp) Q8N2W9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1337",
        "source" : "1031",
        "target" : "1140",
        "selected" : false,
        "EdgeBetweenness" : 1755.62472153,
        "SUID" : 1337,
        "name" : "O75533 (pp) P49841",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P49841",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1336",
        "source" : "1031",
        "target" : "1166",
        "selected" : false,
        "EdgeBetweenness" : 585.49146552,
        "SUID" : 1336,
        "name" : "O75533 (pp) Q15287",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) Q15287",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1335",
        "source" : "1031",
        "target" : "1117",
        "selected" : false,
        "EdgeBetweenness" : 1072.4163877,
        "SUID" : 1335,
        "name" : "O75533 (pp) P63104",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P63104",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1334",
        "source" : "1031",
        "target" : "1030",
        "selected" : false,
        "EdgeBetweenness" : 644.22503353,
        "SUID" : 1334,
        "name" : "O75533 (pp) Q13435",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) Q13435",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1333",
        "source" : "1031",
        "target" : "1046",
        "selected" : false,
        "EdgeBetweenness" : 480.98239725,
        "SUID" : 1333,
        "name" : "O75533 (pp) Q15428",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) Q15428",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1332",
        "source" : "1031",
        "target" : "1207",
        "selected" : false,
        "EdgeBetweenness" : 1501.33671009,
        "SUID" : 1332,
        "name" : "O75533 (pp) Q99459",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) Q99459",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1331",
        "source" : "1031",
        "target" : "1252",
        "selected" : false,
        "EdgeBetweenness" : 1918.47964712,
        "SUID" : 1331,
        "name" : "O75533 (pp) P01106",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P01106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1330",
        "source" : "1031",
        "target" : "1190",
        "selected" : false,
        "EdgeBetweenness" : 806.37997858,
        "SUID" : 1330,
        "name" : "O75533 (pp) P32121",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P32121",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1329",
        "source" : "1031",
        "target" : "1169",
        "selected" : false,
        "EdgeBetweenness" : 3021.87419216,
        "SUID" : 1329,
        "name" : "O75533 (pp) P03372",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P03372",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1328",
        "source" : "1031",
        "target" : "1201",
        "selected" : false,
        "EdgeBetweenness" : 354.10509216,
        "SUID" : 1328,
        "name" : "O75533 (pp) P61326",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P61326",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1327",
        "source" : "1031",
        "target" : "1202",
        "selected" : false,
        "EdgeBetweenness" : 442.63938679,
        "SUID" : 1327,
        "name" : "O75533 (pp) P38919",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P38919",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1326",
        "source" : "1031",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 2539.05832191,
        "SUID" : 1326,
        "name" : "O75533 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1325",
        "source" : "1031",
        "target" : "1047",
        "selected" : false,
        "EdgeBetweenness" : 337.90778015,
        "SUID" : 1325,
        "name" : "O75533 (pp) O43660",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) O43660",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1324",
        "source" : "1031",
        "target" : "1198",
        "selected" : false,
        "EdgeBetweenness" : 536.70518689,
        "SUID" : 1324,
        "name" : "O75533 (pp) Q8TAD8",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) Q8TAD8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1323",
        "source" : "1031",
        "target" : "1268",
        "selected" : false,
        "EdgeBetweenness" : 797.69150945,
        "SUID" : 1323,
        "name" : "O75533 (pp) P68400",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) P68400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1322",
        "source" : "1031",
        "target" : "1108",
        "selected" : false,
        "EdgeBetweenness" : 1478.34343396,
        "SUID" : 1322,
        "name" : "O75533 (pp) O15198",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) O15198",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1321",
        "source" : "1031",
        "target" : "1069",
        "selected" : false,
        "EdgeBetweenness" : 632.91845049,
        "SUID" : 1321,
        "name" : "O75533 (pp) Q15797",
        "interaction" : "pp",
        "shared_name" : "O75533 (pp) Q15797",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1320",
        "source" : "1029",
        "target" : "1151",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1320,
        "name" : "Q9BWM7 (pp) P13569",
        "interaction" : "pp",
        "shared_name" : "Q9BWM7 (pp) P13569",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1319",
        "source" : "1028",
        "target" : "1087",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1319,
        "name" : "Q15758 (pp) P02768",
        "interaction" : "pp",
        "shared_name" : "Q15758 (pp) P02768",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1318",
        "source" : "1027",
        "target" : "1042",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1318,
        "name" : "Q96QD8 (pp) O75558",
        "interaction" : "pp",
        "shared_name" : "Q96QD8 (pp) O75558",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1317",
        "source" : "1026",
        "target" : "1252",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1317,
        "name" : "Q15772 (pp) P01106",
        "interaction" : "pp",
        "shared_name" : "Q15772 (pp) P01106",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1316",
        "source" : "1025",
        "target" : "1171",
        "selected" : false,
        "EdgeBetweenness" : 289.58405133,
        "SUID" : 1316,
        "name" : "P37108 (pp) Q9NX58",
        "interaction" : "pp",
        "shared_name" : "P37108 (pp) Q9NX58",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1315",
        "source" : "1025",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 860.43871166,
        "SUID" : 1315,
        "name" : "P37108 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P37108 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1314",
        "source" : "1025",
        "target" : "1215",
        "selected" : false,
        "EdgeBetweenness" : 234.53758956,
        "SUID" : 1314,
        "name" : "P37108 (pp) O00418",
        "interaction" : "pp",
        "shared_name" : "P37108 (pp) O00418",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1313",
        "source" : "1024",
        "target" : "1053",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 1313,
        "name" : "Q658P3 (pp) Q8WTS6",
        "interaction" : "pp",
        "shared_name" : "Q658P3 (pp) Q8WTS6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1312",
        "source" : "1023",
        "target" : "1235",
        "selected" : false,
        "EdgeBetweenness" : 271.08101569,
        "SUID" : 1312,
        "name" : "P53999 (pp) P51858",
        "interaction" : "pp",
        "shared_name" : "P53999 (pp) P51858",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1311",
        "source" : "1023",
        "target" : "1269",
        "selected" : false,
        "EdgeBetweenness" : 490.29722348,
        "SUID" : 1311,
        "name" : "P53999 (pp) P02751",
        "interaction" : "pp",
        "shared_name" : "P53999 (pp) P02751",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1310",
        "source" : "1023",
        "target" : "1268",
        "selected" : false,
        "EdgeBetweenness" : 187.94248561,
        "SUID" : 1310,
        "name" : "P53999 (pp) P68400",
        "interaction" : "pp",
        "shared_name" : "P53999 (pp) P68400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1309",
        "source" : "1022",
        "target" : "1168",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1309,
        "name" : "P04155 (pp) Q9NRR5",
        "interaction" : "pp",
        "shared_name" : "P04155 (pp) Q9NRR5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1308",
        "source" : "1021",
        "target" : "1106",
        "selected" : false,
        "EdgeBetweenness" : 197.1813743,
        "SUID" : 1308,
        "name" : "Q9NX00 (pp) Q8WVZ9",
        "interaction" : "pp",
        "shared_name" : "Q9NX00 (pp) Q8WVZ9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1307",
        "source" : "1021",
        "target" : "1226",
        "selected" : false,
        "EdgeBetweenness" : 430.09892873,
        "SUID" : 1307,
        "name" : "Q9NX00 (pp) Q9GZQ8",
        "interaction" : "pp",
        "shared_name" : "Q9NX00 (pp) Q9GZQ8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1306",
        "source" : "1020",
        "target" : "1262",
        "selected" : false,
        "EdgeBetweenness" : 324.35548715,
        "SUID" : 1306,
        "name" : "Q9HBL0 (pp) Q9NPF4",
        "interaction" : "pp",
        "shared_name" : "Q9HBL0 (pp) Q9NPF4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1305",
        "source" : "1020",
        "target" : "1248",
        "selected" : false,
        "EdgeBetweenness" : 702.47490107,
        "SUID" : 1305,
        "name" : "Q9HBL0 (pp) P36873",
        "interaction" : "pp",
        "shared_name" : "Q9HBL0 (pp) P36873",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1304",
        "source" : "1019",
        "target" : "1220",
        "selected" : false,
        "EdgeBetweenness" : 2146.12182052,
        "SUID" : 1304,
        "name" : "Q15645 (pp) P67775",
        "interaction" : "pp",
        "shared_name" : "Q15645 (pp) P67775",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1303",
        "source" : "1019",
        "target" : "1019",
        "selected" : false,
        "SUID" : 1303,
        "name" : "Q15645 (pp) Q15645",
        "interaction" : "pp",
        "shared_name" : "Q15645 (pp) Q15645",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1302",
        "source" : "1019",
        "target" : "1083",
        "selected" : false,
        "EdgeBetweenness" : 485.18770727,
        "SUID" : 1302,
        "name" : "Q15645 (pp) Q8N720",
        "interaction" : "pp",
        "shared_name" : "Q15645 (pp) Q8N720",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1301",
        "source" : "1019",
        "target" : "1085",
        "selected" : false,
        "EdgeBetweenness" : 980.0,
        "SUID" : 1301,
        "name" : "Q15645 (pp) Q8TBB1",
        "interaction" : "pp",
        "shared_name" : "Q15645 (pp) Q8TBB1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1300",
        "source" : "1019",
        "target" : "1263",
        "selected" : false,
        "EdgeBetweenness" : 1350.04111624,
        "SUID" : 1300,
        "name" : "Q15645 (pp) Q14194",
        "interaction" : "pp",
        "shared_name" : "Q15645 (pp) Q14194",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1299",
        "source" : "1019",
        "target" : "1076",
        "selected" : false,
        "EdgeBetweenness" : 3342.96627237,
        "SUID" : 1299,
        "name" : "Q15645 (pp) Q8NFA0",
        "interaction" : "pp",
        "shared_name" : "Q15645 (pp) Q8NFA0",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1298",
        "source" : "1019",
        "target" : "1253",
        "selected" : false,
        "EdgeBetweenness" : 800.49793276,
        "SUID" : 1298,
        "name" : "Q15645 (pp) Q13286",
        "interaction" : "pp",
        "shared_name" : "Q15645 (pp) Q13286",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1297",
        "source" : "1019",
        "target" : "1159",
        "selected" : false,
        "EdgeBetweenness" : 892.162245,
        "SUID" : 1297,
        "name" : "Q15645 (pp) Q9BQY4",
        "interaction" : "pp",
        "shared_name" : "Q15645 (pp) Q9BQY4",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1296",
        "source" : "1015",
        "target" : "1180",
        "selected" : false,
        "EdgeBetweenness" : 524.27838141,
        "SUID" : 1296,
        "name" : "Q8TBK6 (pp) Q7Z7J5",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) Q7Z7J5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1295",
        "source" : "1015",
        "target" : "1270",
        "selected" : false,
        "EdgeBetweenness" : 257.47291361,
        "SUID" : 1295,
        "name" : "Q8TBK6 (pp) Q13526",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) Q13526",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1294",
        "source" : "1015",
        "target" : "1237",
        "selected" : false,
        "EdgeBetweenness" : 475.04103646,
        "SUID" : 1294,
        "name" : "Q8TBK6 (pp) P68104",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) P68104",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1293",
        "source" : "1015",
        "target" : "1071",
        "selected" : false,
        "EdgeBetweenness" : 566.62873896,
        "SUID" : 1293,
        "name" : "Q8TBK6 (pp) P04637",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) P04637",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1292",
        "source" : "1015",
        "target" : "1126",
        "selected" : false,
        "EdgeBetweenness" : 292.99901831,
        "SUID" : 1292,
        "name" : "Q8TBK6 (pp) P62316",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) P62316",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1291",
        "source" : "1015",
        "target" : "1018",
        "selected" : false,
        "EdgeBetweenness" : 217.21137862,
        "SUID" : 1291,
        "name" : "Q8TBK6 (pp) O75400",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) O75400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1290",
        "source" : "1015",
        "target" : "1030",
        "selected" : false,
        "EdgeBetweenness" : 214.25733406,
        "SUID" : 1290,
        "name" : "Q8TBK6 (pp) Q13435",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) Q13435",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1289",
        "source" : "1015",
        "target" : "1200",
        "selected" : false,
        "EdgeBetweenness" : 234.24342376,
        "SUID" : 1289,
        "name" : "Q8TBK6 (pp) O43290",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) O43290",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1288",
        "source" : "1015",
        "target" : "1017",
        "selected" : false,
        "EdgeBetweenness" : 108.9534845,
        "SUID" : 1288,
        "name" : "Q8TBK6 (pp) Q8NAV1",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) Q8NAV1",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1287",
        "source" : "1015",
        "target" : "1199",
        "selected" : false,
        "EdgeBetweenness" : 234.24342376,
        "SUID" : 1287,
        "name" : "Q8TBK6 (pp) Q8WYA6",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) Q8WYA6",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1286",
        "source" : "1015",
        "target" : "1198",
        "selected" : false,
        "EdgeBetweenness" : 331.95183969,
        "SUID" : 1286,
        "name" : "Q8TBK6 (pp) Q8TAD8",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) Q8TAD8",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1285",
        "source" : "1015",
        "target" : "1016",
        "selected" : false,
        "EdgeBetweenness" : 108.9534845,
        "SUID" : 1285,
        "name" : "Q8TBK6 (pp) Q70Z53",
        "interaction" : "pp",
        "shared_name" : "Q8TBK6 (pp) Q70Z53",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1284",
        "source" : "1014",
        "target" : "1168",
        "selected" : false,
        "EdgeBetweenness" : 171.91418861,
        "SUID" : 1284,
        "name" : "Q9UHD9 (pp) Q9NRR5",
        "interaction" : "pp",
        "shared_name" : "Q9UHD9 (pp) Q9NRR5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1283",
        "source" : "1014",
        "target" : "1018",
        "selected" : false,
        "EdgeBetweenness" : 445.1515515,
        "SUID" : 1283,
        "name" : "Q9UHD9 (pp) O75400",
        "interaction" : "pp",
        "shared_name" : "Q9UHD9 (pp) O75400",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1282",
        "source" : "1013",
        "target" : "1203",
        "selected" : false,
        "EdgeBetweenness" : 367.076242,
        "SUID" : 1282,
        "name" : "Q7Z5K2 (pp) O60216",
        "interaction" : "pp",
        "shared_name" : "Q7Z5K2 (pp) O60216",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1281",
        "source" : "1013",
        "target" : "1063",
        "selected" : false,
        "EdgeBetweenness" : 263.38308732,
        "SUID" : 1281,
        "name" : "Q7Z5K2 (pp) Q14683",
        "interaction" : "pp",
        "shared_name" : "Q7Z5K2 (pp) Q14683",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1280",
        "source" : "1013",
        "target" : "1013",
        "selected" : false,
        "SUID" : 1280,
        "name" : "Q7Z5K2 (pp) Q7Z5K2",
        "interaction" : "pp",
        "shared_name" : "Q7Z5K2 (pp) Q7Z5K2",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1279",
        "source" : "1012",
        "target" : "1118",
        "selected" : false,
        "EdgeBetweenness" : 218.58855716,
        "SUID" : 1279,
        "name" : "Q8IX03 (pp) Q6P1J9",
        "interaction" : "pp",
        "shared_name" : "Q8IX03 (pp) Q6P1J9",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1278",
        "source" : "1012",
        "target" : "1205",
        "selected" : false,
        "EdgeBetweenness" : 481.70981734,
        "SUID" : 1278,
        "name" : "Q8IX03 (pp) Q16659",
        "interaction" : "pp",
        "shared_name" : "Q8IX03 (pp) Q16659",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1277",
        "source" : "1012",
        "target" : "1116",
        "selected" : false,
        "EdgeBetweenness" : 218.58855716,
        "SUID" : 1277,
        "name" : "Q8IX03 (pp) Q4VCS5",
        "interaction" : "pp",
        "shared_name" : "Q8IX03 (pp) Q4VCS5",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1276",
        "source" : "1011",
        "target" : "1049",
        "selected" : false,
        "EdgeBetweenness" : 4.0,
        "SUID" : 1276,
        "name" : "Q9UID6 (pp) Q8TAF3",
        "interaction" : "pp",
        "shared_name" : "Q9UID6 (pp) Q8TAF3",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1275",
        "source" : "1010",
        "target" : "1108",
        "selected" : false,
        "EdgeBetweenness" : 326.11626568,
        "SUID" : 1275,
        "name" : "P51522 (pp) O15198",
        "interaction" : "pp",
        "shared_name" : "P51522 (pp) O15198",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1274",
        "source" : "1010",
        "target" : "1211",
        "selected" : false,
        "EdgeBetweenness" : 187.86676796,
        "SUID" : 1274,
        "name" : "P51522 (pp) P84022",
        "interaction" : "pp",
        "shared_name" : "P51522 (pp) P84022",
        "shared_interaction" : "pp"
      }
    }, {
      "data" : {
        "id" : "1273",
        "source" : "1009",
        "target" : "1174",
        "selected" : false,
        "EdgeBetweenness" : 492.0,
        "SUID" : 1273,
        "name" : "Q8NBB4 (pp) Q00534",
        "interaction" : "pp",
        "shared_name" : "Q8NBB4 (pp) Q00534",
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

<p>Download as <a href="_includes/download.php?file=_query/jsonquery_140708_084107_63.txt"> CSV file</A>.</p>
<script type="text/javascript">

$(document).ready(function() {
    $('#research').dataTable( {
        "bProcessing": true,
      "bJQueryUI": true,
    //"sDom":'T<"clear">',
    "sPaginationType": "full_numbers",
    //"sDom": 'T<"fg-toolbar ui-widget-header ui-corner-tl ui-corner-tr ui-helper-clearfix"lfr>t<"fg-toolbar ui-widget-header ui-corner-bl ui-corner-br ui-helper-clearfix"ip>',
        "aLengthMenu": [[10, 20, 50, 100, 200, 300, 400, 3000], [10, 20, 50, 100, 200, 300, 400, 3000]],
        "sAjaxSource": '_query/jsonquery_140708_084107_63.txt'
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