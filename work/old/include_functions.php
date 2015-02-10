<?php

/* 
Ortholog Project
(2) Include function
(c) 2014 Dul Zoltan
*/

class Ellenorzes {

	public $ertekek;

	public function Ellenorzes(){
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

	 	global $_POST;
		global $_GET;
		global $this_page;
		
		$e1 = ( (isset($_POST["q"])) ? strtolower(trim($_POST["q"])) : "zero");
		$f1 = array("zero", "all", "two");
		$e2 = ( (isset($_POST["h"])) ? strtolower(trim($_POST["h"])) : "zero");
		$f2 = array("zero", "pom", "hsa", "tha", "dma");
		$e3 = ( (isset($_POST["p"])) ? strtolower(trim($_POST["p"])) : "zero");
		$f3 = array("zero", "all", "pombase");
		$e4 = ( (isset($_POST["db1"])) ? strtolower(trim($_POST["db1"])) : "zero");
		$f4 = array("zero", "100", "90", "80");
		$e5 = ( (isset($_POST["a"])) ? strtolower(trim($_POST["a"])) : "zero");
		$f5 = array("zero", "all", "none");

		$e6 = ( (isset($_POST["t"])) ? strtolower(trim($_POST["t"])) : false);
		$e7 = ( (isset($_POST["txt"])) ? strtoupper(trim($_POST["txt"])) : false);

		$back = array();
		
		if(($e1 == "zero") OR (!in_array($e1, $f1))) $back[0] = "all";
		else $back[0] = $e1;

		if(($e2 == "zero") OR (!in_array($e2, $f2))) $back[1] = "pom";
		else $back[1] = $e2;	
		
		if(($e3 == "zero") OR (!in_array($e3, $f3))) $back[2] = "all";
		else $back[2] = $e3;	

		if(($e4 == "zero") OR (!in_array($e4, $f4))) $back[3] = 80;
		else $back[3] = (int) $e4;	
		
		if(($e5 == "zero" OR $e5 == "all") OR (!in_array($e5, $f5))) $back[4] = true;
		else $back[4] = false;
		
		$d = array();
		if(isset($_POST["more_int"])) $d[] = "int";
		if(isset($_POST["more_bcc"])) $d[] = "bcc"; 
		if(isset($_POST["more_jorg"])) $d[] = "jorg";
		if(count($d) == 0) $d = array();
		
		$back[5] = $d;

		if(($e6 == "no") OR !$e6) $back[6] = false;
		else $back[6] = true;

		if($e7) {

			if(!empty($e7)) {

				$e7_array = array();
				$e7_explode = explode("\n", $e7);
				if(count($e7_explode) < 2) $e7_explode = explode("\r", $e7);
			
				foreach ($e7_explode as $k => $v) $e7_array[] = trim($v);

				$back[7] = $e7_array;
			}
			else $back[7] = false;
		} 
		else $back[7] = false;

		$_SESSION['query'] = $back;		
		$this->ertekek = $back;

	}
}

class FajlBeolvas {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $fajl_teljes;
	public $fajl_tomb;

	public function FajlBeolvas($fajl, $separator = ";") {

		$hiba = "";
		
		$fajl_beolvas = fopen($fajl,"r");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $fajl ."</b> fájlt (lekérő) hozzáadásra!";

		if($hiba != "") die($hiba);

		$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
		$ujsor = explode($this->szetszed1, $fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2, $fajl_tartalom);
		
		$sor = 0;
		$lekeres_lista = array();
		
		foreach ($ujsor as $sor_id => $sor_tartalom) {
		
			$sor++;				
			if ( empty($sor_tartalom) ) continue;
			else {			
				$mezo = explode($separator, $sor_tartalom);
				$lekeres_lista = array();
				foreach ($mezo as $key => $value) $lekeres_lista[$sor][] = $value;
			}	
		}
		fclose($fajl_beolvas);
		$this->fajl_teljes = $fajl_tartalom;
		$this->fajl_tomb = $lekeres_lista;
	}

}	

class Lekeres {

	public $return;
	public $json;
	public $jsonfile;
	public $headers;
	public $ertekek;
	public $arab_reg = array();
	public $tair = array();
	public $drosi_up = array();
	public $flybase_id = array();
	public $flybase_reg = array();
	public $flybase_sizemutant = array();
	public $flybase_sizemutant_list = array();
	public $pombe_sizemutant = array();
	public $pombe_sizemutant_list = array();
	public $mitocheck_sizemutant = array();
	public $mitocheck_sizemutant_list = array();
	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	private $tha = "A.thaliana";
	private $hsa = "H.sapiens";
	private $cer = "S.cerevisiae";
	private $pom = "S.pombe";

	public function Lekeres ($files){
		
		$sor = 0;
		$ert = new Ellenorzes();
		$this->ertekek = $ert->ertekek;
		$ertekek = $this->ertekek;

// JORGENSEN

		$sc_beolv = $files["sc"]->fajl_teljes;

		$jorgensen = array();
		$ujsor = explode($this->szetszed1,$sc_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$sc_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
				
			if ( empty($sor_tartalom) ) continue;
			else {
			
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$entrez = trim($mezo[0]); //entrez
				$unip = trim($mezo[1]); //unip
				$sgd = trim($mezo[2]); //sgd
				$regular = trim($mezo[3]); //regular
				$bc1 = str_pad(trim($mezo[4]), 10, "0", STR_PAD_LEFT); //betweenness
				$bc2 = str_pad(trim($mezo[5]), 3, "0", STR_PAD_LEFT); //bc
				$cc1 = str_pad(trim($mezo[6]), 10, "0", STR_PAD_LEFT); //closeness
				$cc2 = str_pad(trim($mezo[7]), 4, "0", STR_PAD_LEFT); //cc
				$conn = trim($mezo[8]); //regular
				$mor = trim($mezo[9]); //mor
				$jorg1 = trim($mezo[10]); //j1
				$jorg2 = trim($mezo[11]); //j2
				$type = trim($mezo[12]); //gene type

				if(!array_key_exists($unip, $jorgensen)) $jorgensen[$entrez] = array("ent" => $entrez, "sgd" => self::tombosites($sgd), "unip" => self::tombosites($unip), "reg" => self::tombosites($regular), "conn" => $conn, "bc1" => $bc1, "bc2" => $bc2, "cc1" => $cc1, "cc2" => $cc2, "jorg" => $jorg1." - ".$jorg2, "mor" => $mor, "type" => $type);
			}	
		}
			
//  POMBE

		$sp_beolv = $files["sp"]->fajl_teljes;

		$pombe = array();
		$ujsor = explode($this->szetszed1,$sp_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$sp_beolv);

			foreach ($ujsor as $sor_id => $sor_tartalom) {
					
				if ( empty($sor_tartalom) ) continue;
				else {
				
					$sor++;
					$mezo = explode(";",$sor_tartalom);

					$sgd = trim($mezo[0]); //sgd
					$orf = trim($mezo[1]); //unip
					$regular = trim($mezo[2]); //regular
					$unip = trim($mezo[3]); //regular
					$entrez = trim($mezo[4]); //regular

					if(!array_key_exists($sgd, $pombe)) $pombe[$sgd] = array( array("sgd" => $sgd, "orf" => $orf, "unip" => $unip, "reg" => $regular, "ent" => $entrez) );
					else $pombe[$sgd][] = array("sgd" => $sgd, "orf" => $orf, "unip" => $unip, "reg" => $regular, "ent" => $entrez);


				}	
			}

// POMBE HAYLES

		$sph_beolv = $files["hayles"]->fajl_teljes;

		$hayles = array();
		$ujsor = explode($this->szetszed1,$sph_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$sph_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$orf = trim($mezo[0]); //unip
				$hay = trim($mezo[1]); //orf

				if(!array_key_exists($orf, $hayles)) $hayles[$orf] = $hay;

			}	
		}

// HUMAN

		$hs_beolv = $files["hs"]->fajl_teljes;

		$human = array();
		$ujsor = explode($this->szetszed1,$hs_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$hs_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$orf = trim($mezo[0]); //unip
				$regular = trim($mezo[1]); //regular
				$entrez = trim($mezo[2]); //entrez
				$unip = trim($mezo[3]); //unip

				if(!array_key_exists($orf, $human)) $human[$orf] = array( array("orf" => $orf, "reg" => $regular, "unip" => self::tombosites($unip), "ent" => $entrez) );
				else $human[$orf][] = array("orf" => $orf, "reg" => $regular, "unip" => self::tombosites($unip), "ent" => $entrez);

			}	
		}

// DROSOPHILA

		$dm_beolv = $files["dm"]->fajl_teljes;

		$drosi = array();
		$flybase = array();
		$flybase_list = array();
		$ujsor = explode($this->szetszed1,$dm_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$dm_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$orf = trim($mezo[0]); //orf by flybase
				$unip = trim($mezo[1]); //UNIPROT
				$sgd = trim($mezo[2]); //yeast sgd

				if(!array_key_exists($sgd, $drosi)) $drosi[$sgd] = array($orf, $unip);

				$unip_arr = self::tombosites($unip);

				foreach ($unip_arr as $k => $v) {
					if(!in_array($v, $flybase_list)) $flybase_list[] = trim($v);

					if(!array_key_exists($unip, $flybase)) $flybase[$unip] = array("<font style='color: #EF1314; background-color: #1917FE; font-weight: 700;'>DM. Publ</font>");
					else $flybase[$unip][] = "<font style='color: #EF1314; background-color: #1917FE; font-weight: 700;'>DM. Publ</font>";
				}
			}	
		}
		
// AT to names beolvasás

		$at_beolv = $files["at"]->fajl_teljes;

		$tair = array();
		$arab_reg = array();
		$ujsor = explode($this->szetszed1,$at_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$at_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$unip = trim($mezo[0]); //UNIPROT
				$tair_ertek = trim($mezo[1]); //TAIR
				$reg = trim($mezo[2]); //REGULAR

				if(!array_key_exists($unip, $tair)) $tair[$unip] = array($tair_ertek);
				else $tair[$unip][] = $tair_ertek;

				if(!array_key_exists($unip, $arab_reg)) $arab_reg[$unip] = array($reg);
				else $arab_reg[$unip][] = $reg;
			}	
		}

		$this->arab_reg = $arab_reg;
		$this->tair = $tair;

// DATABASES beolv

		$db_beolv = $files["dbs"]->fajl_teljes;

		$dbs = array();
		$ujsor = explode($this->szetszed1,$db_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$db_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);
				
				$unip1 = trim($mezo[0]); //UNIPROT1
				$faj = trim($mezo[1]); //faj
				$unip2 = trim($mezo[2]); //UNIPROT2

				$db_array = array();

				for ($i=3 ; $i < count($mezo); $i++ ) $db_array[] = trim($mezo[$i]);

				if(!array_key_exists($unip1, $dbs)) $dbs[$unip1] = array($faj => array($unip2 => $db_array ));
				elseif(!array_key_exists($faj, $dbs[$unip1])) $dbs[$unip1][$faj] = array($unip2 => $db_array );
				elseif(!array_key_exists($unip2, $dbs[$unip1][$faj])) $dbs[$unip1][$faj][$unip2] = $db_array;

			}	
		}

// DM to names beolvasás

		$dm2_beolv = $files["dm2"]->fajl_teljes;

		$flybase_id = array();
		$flybase_reg = array();
		$ujsor = explode($this->szetszed1,$dm2_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$dm2_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$unip = trim($mezo[0]); //UNIPROT
				$flybaseid = trim($mezo[1]); //TAIR
				$reg = trim($mezo[2]); //REGULAR

				if(!array_key_exists($unip, $flybase_id)) $flybase_id[$unip] = array($flybaseid);
				else $flybase_id[$unip][] = $flybaseid;

				if(!array_key_exists($unip, $flybase_reg)) $flybase_reg[$unip] = array($reg);
				else $flybase_reg[$unip][] = $reg;
			}	
		}

		$this->flybase_reg = $flybase_reg;
		$this->flybase_id = $flybase_id;

// DM / FLYBASE size control list

		$fly_beolv = $files["flybase"]->fajl_teljes;

		$ujsor = explode($this->szetszed1,$fly_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fly_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$unip = trim($mezo[0]); //UNIPROT
				$reg = trim($mezo[1]); //regular name
				$type = trim($mezo[2]); //type of cell size control

				if(!array_key_exists($unip, $flybase)) $flybase[$unip] = array("<font style='color: #EF1314; background-color: #1917FE; font-weight: 700;'>".$type."</font>");
				else $flybase[$unip][] = "<font style='color: #EF1314; background-color: #1917FE; font-weight: 700;'>".$type."</font>";

				if(!in_array($unip, $flybase_list)) $flybase_list[] = $unip;
			}	
		}

		$this->flybase_sizemutant = $flybase;
		$this->flybase_sizemutant_list = $flybase_list;

// SP / POMBASE HAYLES size control list

		$fly_beolv = $files["pombase"]->fajl_teljes;
		$flybase = array();
		$flybase_list = array();

		$ujsor = explode($this->szetszed1,$fly_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fly_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$unip = trim($mezo[0]); //UNIPROT
				$reg = trim($mezo[1]); //regular name
				$type = trim($mezo[2]); //type of cell size control

				if(!array_key_exists($unip, $flybase)) $flybase[$unip] = array("<font style='color: #EF1314; background-color: #1917FE; font-weight: 700;'>".$type."</font>");
				else $flybase[$unip][] = "<font style='color: #EF1314; background-color: #1917FE; font-weight: 700;'>".$type."</font>";

				if(!in_array($unip, $flybase_list)) $flybase_list[] = $unip;
			}	
		}

		$this->pombe_sizemutant = $flybase;
		$this->pombe_sizemutant_list = $flybase_list;


//
// MITOCHECK LIST

		$mito_beolv = $files["mitocheck"]->fajl_teljes;

		$mitocheck = array();
		$mitocheck_list = array();
		$ujsor = explode($this->szetszed1,$mito_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$mito_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {
				
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$unip = trim($mezo[0]); //UNIPROT
				$ensg = trim($mezo[1]); //ENSG

				if(!array_key_exists($unip, $mitocheck)) $mitocheck[$unip] = array($ensg);
				else $mitocheck[$unip][] = $ensg;

				if(!in_array($unip, $mitocheck_list)) $mitocheck_list[] = $unip;
			}	
		}

		$this->mitocheck_sizemutant = $mitocheck;
		$this->mitocheck_sizemutant_list = $mitocheck_list;

// InPara BEOLVASÁS

		$inpara_beolv = $files["inpara"]->fajl_teljes;

		$inpara_unips = array();
		$percentek = array($this->tha => array(), $this->hsa => array(), $this->cer => array(), $this->pom => array());
		$plusszok = array($this->tha => array(), $this->hsa => array(), $this->cer => array(), $this->pom => array());
		$pairing = array();
		$ujsor = explode($this->szetszed1,$inpara_beolv);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$inpara_beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
				
			if ( empty($sor_tartalom) ) continue;
			else {
			
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$unip1 = trim($mezo[0]); //unip1
				$perc1 = trim($mezo[1]); //percent
				$faj1 = trim($mezo[2]); //faj
				$unip2 = trim($mezo[3]); //unip2
				$perc2 = trim($mezo[4]); //percent
				$faj2 = trim($mezo[5]); //faj
				$plussz1 = trim($mezo[6]); //faj				
				$plussz2 = trim($mezo[7]); //faj

				$percent_most = (int) $ertekek[3] / 100;
				if( ($percent_most > floatval($perc2) ) OR ($percent_most > floatval($perc1) ) ) continue;

				if(!array_key_exists($unip2, $percentek[$faj2])) $percentek[$faj2][$unip2] = $perc2;
				if(!array_key_exists($unip1, $percentek[$faj1])) $percentek[$faj1][$unip1] = $perc1;
				// $percentek >> (1) fajX >> (2) unipX >> (3) percX

				if(!array_key_exists($unip2, $plusszok[$faj2])) $plusszok[$faj2][$unip2] = $plussz1 . ";" . $plussz2;

				if(!array_key_exists($unip1, $pairing)) $pairing[$unip1] = array($faj2 => array($unip2));
				else $pairing[$unip1][$faj2][] = $unip2;				
			
				if(!in_array($unip1, $inpara_unips)) $inpara_unips[] = $unip1;
				if(!in_array($unip2, $inpara_unips)) $inpara_unips[] = $unip2;
			}	
		}

		$inpara = array($pairing, $percentek, $plusszok);

		if($ertekek[0] == "two") {

			if($ertekek[1] == "pom") $ret = self::two( array($inpara, $jorgensen, $pombe, $hayles, "dbs" => $dbs), "sp");
			elseif($ertekek[1] == "hsa") $ret = self::two( array($inpara, $jorgensen, $pombe, $human, "dbs" => $dbs), "hs");
			elseif($ertekek[1] == "tha") $ret = self::two( array($inpara, $jorgensen, $tair, "dbs" => $dbs), "at");
			elseif($ertekek[1] == "dma") $ret = self::two( array($inpara, $jorgensen, $drosi, "dbs" => $dbs), "dm");

		}
		else $ret = self::overviewer(array($inpara, $jorgensen, $pombe, $human, $hayles, $drosi, "dbs" => $dbs));				

		$this->return = $ret;
		$this->json = json_encode($ret);
		self::KiirJSON("{\"aaData\": ".$this->json."}");
	}

//
// TWO FÜGGVÉNY
//

	private function two($files, $milesz) {

		$sor = 0;
		$tablazat = array();
		$ertekek = $this->ertekek;
		$this->headers = array("S. cerevisiae (ORF id)", "UniProt id", "Entrez id", "Source");

		$bt_array = array();
		if(in_array("int", $ertekek[5])) $bt_array = array("Nr of Ints");
		if(in_array("bcc", $ertekek[5])) $bt_array = array_merge($bt_array, array("Betweenness Centrality", "Closeness Centrality"));
		if(in_array("jorg", $ertekek[5])) $bt_array = array_merge($bt_array, array("Jorgensen Info", "Moretto Info"));

		$this->headers = array_merge($this->headers, $bt_array);			

		if($milesz == "sp") {

// S. POMBE
// $files = $inpara, $jorgensen, $pombe, $hayles

			$this->headers = array_merge($this->headers, array("S. pombe", "UniProt id", "Hayles Information", "inParanoid, orthoMCL, HomoloGene"));

			foreach ($files[1] as $entrez => $arr) {

					//itt volt

				foreach($arr["sgd"] as $n => $s) {

					if(array_key_exists($s, $files[2])) {

						$first_item = self::tombtelenit($arr["reg"], "no") . " (" . self::tombtelenit($arr["sgd"], "sgd") .")";
						$sor_array = array($first_item, self::tombtelenit($arr["unip"], "unip"), $entrez, $arr["type"]);
						if(in_array("int", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["conn"]));
						if(in_array("bcc", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["bc2"], $arr["cc2"]));
						if(in_array("jorg", $ertekek[5])) $sor_array = array_merge($sor_array, array( self::activecoloring(true, $arr["jorg"]), self::activecoloring(true, $arr["mor"])));

						$regs = "";
						$unips = "";

						foreach ($files[2][$s] as $n2 => $pmb) {					

							$regs .= strtolower( $pmb["reg"] ) . " (".self::activecoloring(false, $pmb["orf"], "pombase")."), ";
							$unips .= self::activecoloring(false, $pmb["unip"], "unip") . ",";

							//print $pmb["orf"] . ";" . $pmb["unip"] . "<BR>\n";	

						}

						$sor_array = array_merge($sor_array, array(substr($regs, 0, -2)), array(substr($unips, 0, -2)));

						if(array_key_exists(trim($pmb["orf"]), $files[3])) $sor_array = array_merge($sor_array, array( self::activecoloring(true, $files[3][$pmb["orf"]]) ));
						else $sor_array = array_merge($sor_array, array("n/a"));

						$this_pombe = "";
						foreach ($arr["unip"] as $n => $this_uniprot) {

							foreach ($files[2][$s] as $n2 => $pmb) {

								if($this_pombe != "") $this_pombe .= "<BR>";
								$this_pombe .= "<B>" . strtolower($pmb["reg"]) . "</B> [". self::activecoloring(false, $pmb["orf"], "pombase") . "] ";
								$pombe_unips = self::tombosites($pmb["unip"]);

								$k = self::mezotkeszit_db(trim($this_uniprot), trim($this->pom),  $pombe_unips, $files["dbs"]);
								$unip_szam = count($pombe_unips);
								$nevek = $k[1];
									
								$kozben = "(" .$unip_szam. "): <BR>" . $nevek . ",<BR> ";								
								$this_pombe .= substr($kozben, 0, -6);

							/*if(array_key_exists(trim($t), $files[0][0])){
								$v .= self::mezotkeszit($this->pom, $files[0][0][trim($t)], $files[0][1], $files[0][2]);
							}
							else $sor_array = array_merge($sor_array, array("NONE"));*/

							}

						}
						/*
						if($v == "") $sor_array = array_merge($sor_array, array("NONE"));
						else $sor_array = array_merge($sor_array, array($v));*/

						$sor_array = array_merge($sor_array, array($this_pombe));

						$sor++;

						$tablazat[] = $sor_array;

					}
					//else $sor_array = array_merge($sor_array, array("n/a", "n/a", "n/a", "n/a"));
				
				}
			}

		}

		elseif ($milesz == "hs") {

// H. SAPIENS
// $files = $inpara, $jorgensen, $pombe, $hayles

			$this->headers = array_merge($this->headers, array("S. pombe SGD", "H. sapiens", "UniProt id", "inParanoid"));

			foreach ($files[1] as $entrez => $arr) {

				foreach($arr["sgd"] as $n => $s) {

					if(array_key_exists($s, $files[2])) {

						foreach ($files[2][$s] as $n2 => $pmb) {

							if(array_key_exists($pmb["orf"], $files[3])) {	

								foreach ($files[3][$pmb["orf"]] as $n3 => $hum_arr) {

									$first_item = self::tombtelenit($arr["reg"], "no") . " (" . self::tombtelenit($arr["sgd"], "sgd") .")";
									$sor_array = array($first_item, self::tombtelenit($arr["unip"], "unip"), $entrez, $arr["type"]);
									if(in_array("int", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["conn"]));
									if(in_array("bcc", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["bc2"], $arr["cc2"]));
									if(in_array("jorg", $ertekek[5])) $sor_array = array_merge($sor_array, array( self::activecoloring(true, $arr["jorg"]), self::activecoloring(true, $arr["mor"])));

									$sor_array = array_merge($sor_array, array( strtolower($pmb["reg"]) . " (". self::activecoloring(false, $pmb["orf"], "pombase").")"));
									$sor_array = array_merge($sor_array, array(self::tombtelenit($hum_arr["reg"], "no"), self::tombtelenit($hum_arr["unip"], "unip")));
						
									//print self::tombtelenit($hum_arr["unip"], "unip") . "<BR>\n";	

									$v = "";
									foreach ($arr["unip"] as $n => $t) {

										if(array_key_exists(trim($t), $files[0][0])) $v .= self::mezotkeszit($this->hsa, $files[0][0][$t], $files[0][1], $files[0][2]) . ", ";	

										$mezo = explode(",", $t);
										foreach ($mezo as $n2 => $v2) {
											$v2 = trim($v2);

											if(array_key_exists(trim($v2), $files[0][0])) $v .= self::mezotkeszit($this->hsa, $files[0][0][$v2], $files[0][1], $files[0][2]) . ", ";
											
										}

									}

									if($v != "") $sor_array = array_merge($sor_array, array($v));
									else continue; //$sor_array = array_merge($sor_array, array("NONE"));


									$sor++;
									$tablazat[] = $sor_array;	
								}

							}
								
						}	

					}

				}

			}

		}

		elseif ($milesz == "dm") {

// D. MELANOGASTER
// $files = $inpara, $jorgensen, $drosi

			$this->headers = array_merge($this->headers, array("D. melanogaster", "UniProt id"));

			foreach ($files[1] as $entrez => $arr) {

				foreach($arr["sgd"] as $n => $s) {

					if(array_key_exists($s, $files[2])) {

						if($s == "NONE") continue;

						$first_item = self::tombtelenit($arr["reg"], "no") . " (" . self::tombtelenit($arr["sgd"], "no") .")";
						$sor_array = array($first_item, self::tombtelenit($arr["unip"], "unip"), $entrez, $arr["type"]);
						if(in_array("int", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["conn"]));
						if(in_array("bcc", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["bc2"], $arr["cc2"]));
						if(in_array("jorg", $ertekek[5])) $sor_array = array_merge($sor_array, array( self::activecoloring(true, $arr["jorg"]), self::activecoloring(true, $arr["mor"])));

						$unips = "";
						if(strpos($files[2][$s][1], ",") === true) {

							$reszletek = explode(",", $files[2][$s][1]);
							$unips = "";

							foreach ($reszletek as $n2 => $pmb) $unips .= self::activecoloring(false, $pmb, "unip") . ",";						

						}
						else $unips = self::activecoloring(false, $files[2][$s][1], "unip") . ",";

						$sor_array = array_merge($sor_array, array( self::activecoloring(false, $files[2][$s][0], "flybase")));
						$sor_array = array_merge($sor_array, array( substr($unips, 0, -2) ));

						$sor++;

						$tablazat[] = $sor_array;

					}				
				}
			}			
		}
		else {

// ARABIDOPSIS

			$this->headers = array_merge($this->headers, array("A. thaliana", "TAIR id", "UniProt id"));

			foreach ($files[1] as $entrez => $arr) {

				foreach($arr["unip"] as $n2 => $this_uniprot) {

					if(array_key_exists($this_uniprot, $files["dbs"])) {

						if(array_key_exists($this->tha, $files["dbs"][$this_uniprot])) {


							foreach ($files["dbs"][$this_uniprot][$this->tha] as $this_uniprot2 => $group_arri) {

							$first_item = self::tombtelenit($arr["reg"], "no") . " (" . self::tombtelenit($arr["sgd"], "no") .")";
							$sor_array = array($first_item, self::tombtelenit($arr["unip"], "unip"), $entrez, $arr["type"]);
							if(in_array("int", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["conn"]));
							if(in_array("bcc", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["bc2"], $arr["cc2"]));
							if(in_array("jorg", $ertekek[5])) $sor_array = array_merge($sor_array, array( self::activecoloring(true, $arr["jorg"]), self::activecoloring(true, $arr["mor"])));

							$this_arab = "";

							if(count($files["dbs"][$this_uniprot][$this->tha]) == 0) continue;
							if(count($files["dbs"][$this_uniprot][$this->tha]) == 1 and array_key_exists("n/a", $files["dbs"][$this_uniprot][$this->tha])) continue;

							print $this_uniprot2 . "<BR>";

								//print $this_uniprot . "-".$this_uniprot2."<BR>";

								if($this_arab != "") $this_arab .= "<BR>";
								$kozben = "";

								if(array_key_exists($this_uniprot2, $this->arab_reg)) {

									foreach ($this->arab_reg[$this_uniprot2] as $key => $v) {
										if($v == "n/a") continue;
										$arab_nev = $v;
										}
									}
								else $arab_nev = "n/a";
								//print $arab_nev . ";";

								if(array_key_exists($this_uniprot2, $this->tair)) {

									foreach ($this->tair[$this_uniprot2] as $key => $v) {
										if($v == "n/a") continue;
										$arab_id = $v;
									}
								}
								else $arab_id = "n/a";
								//print $arab_id . "<BR>";

								if(!isset($arab_nev)) $arab_nev = "n/a";

								$sor_array = array_merge($sor_array, array($arab_nev));
								if($arab_id != "n/a") $sor_array = array_merge($sor_array, array(self::activecoloring(false, $arab_id, "tair")));
								else $sor_array = array_merge($sor_array, array("n/a"));

								$arab_unips = self::tombosites($this_uniprot2);
								$k = self::mezotkeszit_db(trim($this_uniprot), trim($this->tha), $arab_unips, $files["dbs"]);

								$unip_szam = count($arab_unips);
								$nevek = $k[1];								
								$kozben .= $nevek . ",<BR> ";								
								$this_arab .= substr($kozben, 0, -6);

								if(trim($this_uniprot)  == "NONE") continue;

							$sor_array = array_merge($sor_array, array($this_arab));
							$tablazat[] = $sor_array;

							}

								
						}
					}
				}
			}

		}

		return $tablazat;
	}

	private function tombosites($mit) {

		if(strpos($mit, ",") == true) {

			$mit_array = array();
			$mit_explode = explode(",", $mit);

			foreach ($mit_explode as $k => $v) $mit_array[] = trim($v);

		}
		else $mit_array = array($mit);
		return $mit_array;
	}

	private function tombtelenit($mit, $type) {

		if(!is_array($mit)) return $mit;

		$return = "";
		foreach ($mit as $n => $v) {

			if(strpos($v, ",") === false) $return .= self::activecoloring(false, $v, $type).", ";
			else {

				$mezo = explode(",", $v);
				foreach ($mezo as $n2 => $v2) {
					if(strtolower($v2) == "none") continue;
					$return .= self::activecoloring(false, $v2, $type).", ";

				}

			}

		}

		if($return == "") $return = self::activecoloring(true, "NONE", "none");

		return substr($return, 0, -2);
	}

// ..........................................................................
// ..........................................................................
// OVERVIEW .. OVERVIEW .. OVERVIEW .. OVERVIEW .. OVERVIEW .. OVERVIEW .....
// ..........................................................................
// ..........................................................................

	private function overviewer($files) {

		$tha = "A.thaliana";
		$hsa = "H.sapiens";
		$cer = "S.cerevisiae";
		$pom = "S.pombe";
		$dro = "D.melanogaster";

		$sor = 0;
		$tablazat = array();
		$tablazat_check = array();
		$ertekek = $this->ertekek;
		$this->headers = array("S. cerevisiae <BR> (ORF id, UniProt id)", "Source");

		$bt_array = array();
		if(in_array("int", $ertekek[5])) $bt_array = array("Nr of Ints");
		if(in_array("bcc", $ertekek[5])) $bt_array = array_merge($bt_array, array("Betweenness Centrality", "Closeness Centrality"));
		if(in_array("jorg", $ertekek[5])) $bt_array = array_merge($bt_array, array("Jorgensen Info", "Moretto Info"));

		$this->headers = array_merge($this->headers, $bt_array);
		$this->headers = array_merge($this->headers, array("S. pombe <BR> (SGD id, UniProt id)", "H. sapiens <BR> (UniProt id)", "A. thaliana <BR> (TAIR id, UniProt id)", "D. melanogaster <BR> (FlyBase id, UniProt id)" ));

// OverVIEW TABLAZAT innen kezdődik
// minden történés 3 cikluson belül történik

			foreach ($files[1] as $entrez => $arr) { // JORGENSEN to entrez => többi

				foreach($arr["sgd"] as $n => $this_sgd) { // JORGI többi => SGD

					foreach($arr["unip"] as $n2 => $this_uniprot) { // JORGI többi => UNIPROT

						if($ertekek[6]) {
							// van-e filter & ha igen benne van-e
							$continue = true;

							foreach ($arr["reg"] as $k => $v) {								
								if( in_array($v, $ertekek[7]) ) {
									$continue = false;
									break;
								}
							}

							if($continue == true) continue;
						}

						$first_item = self::tombtelenit($arr["reg"], "no") . " (" . self::tombtelenit($arr["sgd"], "sgd") .", ". self::activecoloring(false, $this_uniprot, "unip") .")";
						$sor_array = array($first_item, $arr["type"]);
						if(in_array("int", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["conn"]));
						if(in_array("bcc", $ertekek[5])) $sor_array = array_merge($sor_array, array($arr["bc2"], $arr["cc2"]));
						if(in_array("jorg", $ertekek[5])) $sor_array = array_merge($sor_array, array( self::activecoloring(true, $arr["jorg"]), self::activecoloring(true, $arr["mor"])));
				
// OverVIEW POMBE & HUMAN innen

						if(array_key_exists($this_sgd, $files[2])) {

							$this_pombe = "";
							$this_human = "";

							foreach ($files[2][$this_sgd] as $n3 => $pmb) {

								if($this_pombe != "") $this_pombe .= "<BR>";
								$this_pombe .= "<B>" . strtolower($pmb["reg"]) . "</B> [". self::activecoloring(false, $pmb["orf"], "pombase") . "] ";
								$pombe_unips = self::tombosites($pmb["unip"]);

								$k = self::mezotkeszit_db(trim($this_uniprot), trim($pom), $pombe_unips, $files["dbs"]);
								//$k = self::mezotkeszit_db(trim($this_uniprot), trim($pom), $pombe_unips, $files["dbs"], $this->pombe_sizemutant_list, $this->pombe_sizemutant); 
								$unip_szam = count($pombe_unips);
								$nevek = $k[1];
								
								$kozben = "(" .$unip_szam. "): <BR>" . $nevek . ",<BR> ";								
								$this_pombe .= substr($kozben, 0, -6);
// OverVIEW HUMAN only innen
								if(array_key_exists($pmb["orf"], $files[3])) {

									if($this_human != "") $this_human .= "<BR>";

									$nevek = array();
									$nonee = array();
									$regular = array();
									$unip_szam = array();
									$soroz = 0;
									$kozben = "";												

									foreach ($files[3][$pmb["orf"]] as $n4 => $hum_arr) {										
							
										$k = self::mezotkeszit_db(trim($this_uniprot), trim($hsa), $hum_arr["unip"], $files["dbs"], $this->mitocheck_sizemutant_list, "<font style='color: #fdf600; background-color: #2f98dd; font-weight: 700;'> MitoCheck </font>");
										$regular[$soroz] = "<B>".self::tombtelenit($hum_arr["reg"], "no")."</B>";
										$unip_szam[$soroz] = count($hum_arr["unip"]);
										$nevek[$soroz] = $k[1];
										$nonee[$soroz] = $k[0];

										$soroz++;
									}

									foreach ($nevek as $num => $mezo) {
										if(!in_array(true, $nonee)) {
											$this_human = $nevek[0];
											break;
										}
										if(!$nonee[$num]) continue;

										$kozben .= $regular[$num]. " (" .$unip_szam[$num]. "): <BR>" . $mezo . ",<BR> ";

									}

									$this_human .= substr($kozben, 0, -6);
								}															
							}

							if($this_human == "") $this_human .= self::activecoloring(true, "NONE", "none");

							$sor_array = array_merge($sor_array, array($this_pombe, $this_human));	

						}
						else {

							$this_human = self::activecoloring(true, "NONE", "none");
							$this_pombe = self::activecoloring(true, "NONE", "none"); 
							$sor_array = array_merge($sor_array, array($this_pombe, $this_human));
						}

// OverVIEW ARABIDOPSIS & DROSOPHILA

						if(array_key_exists($this_uniprot, $files["dbs"])) {
// OverVIEW ARABIDOPSIS only innen
							if(array_key_exists($tha, $files["dbs"][$this_uniprot])) {

								$this_arab = "";

								foreach ($files["dbs"][$this_uniprot][$tha] as $this_uniprot2 => $group_arri) {

									if($this_arab != "") $this_arab .= "<BR>";
									$kozben = "";

									if(array_key_exists($this_uniprot2, $this->arab_reg)) {

										foreach ($this->arab_reg[$this_uniprot2] as $key => $v) {
											if($v == "n/a") continue;
											$arab_nev = $v;
										}
									}
									else $arab_nev = "n/a";

									if(array_key_exists($this_uniprot2, $this->tair)) {

										foreach ($this->tair[$this_uniprot2] as $key => $v) {
											if($v == "n/a") continue;
											$arab_id = $v;
										}
									}
									else $arab_id = "n/a";

									if(!isset($arab_nev)) $arab_nev = "n/a";
									$kozben .= "<B>" . $arab_nev . "</B> " . ( ($arab_id != "n/a") ? "[" . self::activecoloring(false, $arab_id, "tair") . "]" : "");
									$arab_unips = self::tombosites($this_uniprot2);

									$k = self::mezotkeszit_db(trim($this_uniprot), trim($tha), $arab_unips, $files["dbs"]);

									$unip_szam = count($arab_unips);
									$nevek = $k[1];								
									$kozben .= "(" .$unip_szam. "): <BR>" . $nevek . ",<BR> ";								
									$this_arab .= substr($kozben, 0, -6);

								}

								$sor_array = array_merge($sor_array, array($this_arab));	
							}
							else $sor_array = array_merge($sor_array, array(self::activecoloring(true, "NONE", "none")));
// OverVIEW DROSOPHILA only innen
							if(array_key_exists($dro, $files["dbs"][$this_uniprot])) {

								$this_drosi = "";

								foreach ($files["dbs"][$this_uniprot][$dro] as $this_uniprot2 => $group_arri) {

									if($this_drosi != "") $this_drosi .= "<BR>";
									$kozben = "";

									if(array_key_exists($this_uniprot2, $this->flybase_reg)) {

										foreach ($this->flybase_reg[$this_uniprot2] as $key => $v) {
											if($v == "n/a") continue;
											$fly_nev = $v;
										}
									}
									else $fly_nev = "n/a";

									if(array_key_exists($this_uniprot2, $this->flybase_id)) {

										foreach ($this->flybase_id[$this_uniprot2] as $key => $v) {
											if($v == "n/a") continue;
											$fly_id = $v;
										}
									}
									else $fly_id = "n/a";

									if(!isset($fly_nev)) $fly_nev = "n/a";
									$kozben .= "<B>" . $fly_nev . "</B> " . ( ($fly_id != "n/a") ? "[" . self::activecoloring(false, $fly_id, "flybase") . "]" : "");
									$fly_unips = self::tombosites($this_uniprot2);

									$k = self::mezotkeszit_db(trim($this_uniprot), trim($dro), $fly_unips, $files["dbs"], $this->flybase_sizemutant_list, $this->flybase_sizemutant);

									$unip_szam = count($fly_unips);
									$nevek = $k[1];								
									$kozben .= "(" .$unip_szam. "): <BR>" . $nevek . ",<BR> ";								
									$this_drosi .= substr($kozben, 0, -6);

								}

								$sor_array = array_merge($sor_array, array($this_drosi));	
							}
							else $sor_array = array_merge($sor_array, array(self::activecoloring(true, "NONE", "none")));

						}
						else $sor_array = array_merge($sor_array, array(self::activecoloring(true, "NONE", "none"), self::activecoloring(true, "NONE", "none")));
// OverVIEW TABLAZAT VEGE 
// 3 ciklus marad nyitva 
						$sor++;
						$tablazat[] = $sor_array;

					}

				}

			}
			return $tablazat;

	}


	private function mezotkeszit($faj, $arri, $percs, $splits){

		if(!array_key_exists($faj, $arri)) $v = self::activecoloring(true, "NONE", "none");
		else {
			
			$v1 = "";
			$v2 = "";
			$v3 = "";

			foreach ($arri[$faj] as $num => $unip2 ) {
	
				$ToSplit = explode(";",$splits[$faj][$unip2]);
				$v1 .= self::activecoloring(false, $unip2,"unip") . " (" . $percs[$faj][$unip2] . "), ";
				$v2 .= self::activecoloring(true, $ToSplit[0], "none") . ", ";
				$v3 .= self::activecoloring(true, $ToSplit[1], "none") . ", ";
			}
			$v = substr($v1, 0, -2);					
		}
		return $v;
	}

	private function mezotkeszit_db($uniprot1, $faj, $uniprot2_arri, $arri, $benne=false, $miben=false){

		// HOGY NÉZ KI: $dbs[$unip1][$faj][$unip2] = array("h" => $db1, "o" => $db2, "i" => $db3);

		$ret = "";
		$ret_array = array();
		$unip_array = array();

		foreach ($uniprot2_arri as $num => $uniprot2) {					

			
			if(strpos(strtolower($uniprot2), "none") == true) {
				$ret_array["NONE"] = false;
				continue;
			}
			if(trim(strtolower($uniprot2)) == "none") {
				$ret_array["NONE"] = false;
				continue;
			}
			if(strpos(strtolower($uniprot1), "none") == true) {
				$ret_array["NONE"] = false;
				continue;
			}
			if(trim(strtolower($uniprot1)) == "none") {
				$ret_array["NONE"] = false;
				continue;
			}

			$this_uniprot = $uniprot2;

			if(! array_key_exists($uniprot1, $arri)) {
				$ret_array[$this_uniprot] = false;
				continue;
			}
			if(! array_key_exists($faj, $arri[$uniprot1])) {
				$ret_array[$this_uniprot] = false;
				continue;
			}
			if(! array_key_exists($uniprot2, $arri[$uniprot1][$faj])) {
				$ret_array[$this_uniprot] = false;
				continue;
			}		

			$ret_array[$this_uniprot] = true;
			$unip_array[$this_uniprot] = array();

			foreach ($arri[$uniprot1][$faj][$uniprot2] as $k => $this_db) {
				if(empty($this_db)) continue;
				$unip_array[$this_uniprot][] = $this_db;
			}														
		}

		if(array_key_exists("NONE", $ret_array) and count($ret_array) == 1) {
			$ret = self::activecoloring(true, "NONE", "none");
			return array(false, $ret);
		}

		foreach ($ret_array as $unip => $tf) {
			if($unip == "NONE") continue;
			if(!$tf) {
				$ret .= self::activecoloring(false, $unip, "unip"). ",     ";
				if($benne) {
					//akkor ha plusz infot rakunk bele pl: mitocheck, flybase, dm cikk.
					if(in_array($unip, $benne) && !is_array($miben)) $ret .= $miben . ",     ";
					elseif(is_array($miben)) {
						if(!array_key_exists($unip, $miben)) {
							$mini_ret = "";
							foreach ($miben[$unip] as $num => $mi) {
								$mini_ret .= $mi . ", ";
							}
							$ret .= substr($mini_ret, 0, -2) . ",     ";
						}
					}
					//idáig
				}
			}
			else {

				$ret .= self::activecoloring(false, $unip, "unip") . " <i>(".count($unip_array[$unip]).")</i>: ";

				foreach ($unip_array[$unip] as $num2 => $this_db) $ret .= $this_db . ", ";
				if($benne) {
					//akkor ha plusz infot rakunk bele pl: mitocheck, flybase, dm cikk.
					if(in_array($unip, $benne) && !is_array($miben)) $ret .= $miben . ",     ";
					elseif( is_array($miben)) {
						if(array_key_exists($unip, $miben)) {
							$mini_ret = "";
							foreach ($miben[$unip] as $num => $mi) {
								$mini_ret .= $mi . ", ";
							}
							$ret .= substr($mini_ret, 0, -2) . ",     ";
						}
					}
					//idáig
				}
				$ret = substr($ret, 0, -2). ",<BR> ";
			}
		}
		
		return array(true, substr($ret,0,-6));
	}

	private function ups($unip, $ips){

		$return = "";

		if(strstr($unip, ",")) {

			$unips = explode(",", $unip);
			foreach ($unips as $key => $value) {
				$vv = trim($value);
				if(in_array($vv, $ips)) $return .= "<B>".self::activecoloring(false, $vv, "unip"). " (InPara)</B>, ";
				else$return .= self::activecoloring(false, $vv, "unip"). ", ";
			}
			$return = substr($return, 0, -2);
		}
		else {
			if(in_array($unip, $ips))	$return = "<B>".self::activecoloring(false, trim($unip), "unip")." (InPara)</B>";
			else $return = self::activecoloring(false, trim($unip), "unip");
		}

		return $return;
	}

	private function activecoloring($t, $name, $type=""){
		// $t értéke true or false true ha Moretto v Jorgensen v Hayles színezős
		$return = "";

		if($t) {

			if($type == "none" OR strtolower($name) == "none") {				
				if(strtolower($name) == "none") $return = "<div class=\"none\">NONE</a>";
				else $return = $name;				
				return $return;			
			}

			$m1 = "smaller";
			$m2 = "larger";
			$needles = array("small" => $m1, "NAM Hyper responsive" => $m1, "NAM Intermed responsive" => $m1, "NAM responsive" => $m1, "larger" => $m2, "long" => $m2, "DAB hyper responsive" => $m2, "DAB intermed responsive" => $m2, "DAB responsive" => $m2);
				
			foreach($needles as $n => $v) {					
				if(strstr($name, $n)) {
					$return = "<div class=\"".$v."\">XXXX</a>";
					break;
				}				
			}

			if ($return == "") $return = "<div class=\"neutral\">XXXX</a>";
			
		}
		else $return = "XXXX";

		if($this->ertekek[4]) {

			if($type == "none" OR strtolower($name) == "none") {				
				if(strtolower($name) == "none") $return = "<div class=\"none\">NONE</a>";
				else $return = $name;				
				return $return;			
			}

			$unip = "<a href=\"http://www.uniprot.org/uniprot/".$name."\" target=\"_blank\">".$name."</a>";
			$tair = "<a href=\"http://www.arabidopsis.org/servlets/Search?type=general&search_action=detail&method=1&show_obsolete=F&name=".$name."&sub_type=gene&SEARCH_EXACT=4&SEARCH_CONTAINS=1\" target=\"_blank\">$name</a>";
			$pombase = "<a href=\"http://www.pombase.org/spombe/result/".$name."\" target=\"_blank\">".$name."</a>";
			$sgd = "<a href=\"http://www.yeastgenome.org/cgi-bin/locus.fpl?locus=".$name."\" target=\"_blank\">".$name."</a>";
			$entrez = "<a href=\"http://www.ncbi.nlm.nih.gov/gene/".$name."\" target=\"_blank\">".$name."</a>";
			$flybase = "<a href=\"http://flybase.org/reports/FBgn".substr($name,4).".html\" target=\"_blank\">".$name."</a>";

			if($type == "unip") $return = str_replace("XXXX", $unip, $return);
			elseif($type == "tair") $return = str_replace("XXXX", $tair, $return);
			elseif($type == "pombase") $return = str_replace("XXXX", $pombase, $return);
			elseif($type == "sgd") $return = str_replace("XXXX", $sgd, $return);
			elseif($type == "entrez") $return = str_replace("XXXX", $entrez, $return);
			elseif($type == "flybase") $return = str_replace("XXXX", $flybase, $return);

		}

		if($return == "XXXX") $return = $name;
		elseif(strstr($return, "XXX")) $return = str_replace("XXXX", $name, $return);

		if($return == "") $return = "n/a";

		return $return;
	}

	private function KiirJSON($mitirjak){

		$date = date("ymd_Him");
 		$rand = rand(10,99);
 		$fajl = "_query/jsonquery_" . $date . "_" . $rand . ".txt";
 		$this->jsonfile = $fajl;

		$hiba = "";		
		
		$fajl_beolvas = fopen($fajl,"w");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $fajl ."</b> fájlt (lekérő) hozzáadásra!";
		if($hiba != "") die($hiba);

		fwrite($fajl_beolvas, $mitirjak);
	}
}


?>