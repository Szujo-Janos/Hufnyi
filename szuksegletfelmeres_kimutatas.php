<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
	print "<p align='center'><div class='kimutatas'>";
	print "<h1>Szükségletfelmérés kimutatás</h1>";
		

$valaszok = '181';

		$i=1;

print "</div><div class='kimutatas_no'><table border='0' width='100%'><tr>";
		
	
//$data = mysql_query("SELECT * FROM szuksegletfelmeres INNER JOIN hufnyi ON szuksegletfelmeres.id = hufnyi.id WHERE szuksegletfelmeres.frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]' GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());

$data = mysql_query("SELECT * FROM szuksegletfelmeres INNER JOIN hufnyi ON szuksegletfelmeres.hid = hufnyi.id GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());

while($hufnyi = mysql_fetch_array( $data )) {	

		$szuks = mysql_fetch_array(mysql_query("SELECT * FROM szuksegletfelmeres WHERE hid = '".$hufnyi['id']."'")) or die(mysql_error());
		
		$szamolok = mysql_fetch_assoc(mysql_query("SELECT 
														SUM(jelenleg_lakas!= 'n/a') AS xx1, 
														SUM(jelenleg_intezmeny!= 'n/a') AS xx2, 
														SUM(jelenleg_haz!= 'n/a') AS xx3, 
														SUM(jelenleg_kiskert!= 'n/a') AS xx4, 
														SUM(jelenleg_pince!= 'n/a') AS xx5, 
														SUM(jelenleg_sator!= 'n/a') AS xx6, 
														SUM(jelenleg_utca_all!= 'n/a') AS xx7, 
														SUM(jelenleg_utca_valt!= 'n/a') AS xx8, 
														SUM(jogcim_tulajdonos!= 'n/a') AS xx9, 
														SUM(jogcim_berlo!= 'n/a') AS xx10, 
														SUM(jogcim_szivesseg!= 'n/a') AS xx11, 
														SUM(jogcim_lakasfoglalo!= 'n/a') AS xx12, 
														SUM(jogcim_teruletfoglalo!= 'n/a') AS xx13, 
														SUM(komfort_garzon != 'n/a') AS xx14, 
														SUM(komfort_felszoba != 'n/a') AS xx15, 
														SUM(komfort_szukseglakas != 'n/a') AS xx16, 
														SUM(komfort_nemkomfort != 'n/a') AS xx17, 
														SUM(komfort_felkomfort != 'n/a') AS xx18, 
														SUM(komfort_komfort != 'n/a') AS xx19, 
														SUM(komfort_osszkomfort != 'n/a') AS xx20, 
														SUM(van_viz != 'n/a') AS xx21, 
														SUM(van_villany != 'n/a') AS xx22, 
														SUM(van_futes != 'n/a') AS xx23, 
														SUM(van_butor != 'n/a') AS xx24, 
														SUM(van_elektronika != 'n/a') AS xx25, 
														SUM(van_szennyviz != 'n/a') AS xx26, 
														SUM(van_wc!= 'n/a') AS xx27, 
														SUM(van_arnyekszek!= 'n/a') AS xx28, 
														SUM(van_bojler!= 'n/a') AS xx29, 
														SUM(van_furdo!= 'n/a') AS xx30, 
														SUM(van_telefon!= 'n/a') AS xx31, 
														SUM(van_mobil!= 'n/a') AS xx32, 
														SUM(van_internet!= 'n/a') AS xx33, 
														SUM(megtalalhato_buszmegallo!= 'n/a') AS xx34, 
														SUM(megtalalhato_vasutallomas!= 'n/a') AS xx35, 
														SUM(megtalalhato_vegyesbolt!= 'n/a') AS xx36, 
														SUM(megtalalhato_gyogyszertar!= 'n/a') AS xx37, 
														SUM(megtalalhato_korhaz!= 'n/a') AS xx38, 
														SUM(megtalalhato_haziorvos != 'n/a') AS xx39, 
														SUM(megtalalhato_fodrasz!= 'n/a') AS xx40, 
														SUM(megtalalhato_kormanyhivatal!= 'n/a') AS xx41, 
														SUM(megtalalhato_emh!= 'n/a') AS xx42, 
														SUM(megtalalhato_nappalimelegedo!= 'n/a') AS xx43, 
														SUM(megtalalhato_nepkonyha!= 'n/a') AS xx44, 
														SUM(megtalalhato_csao!= 'n/a') AS xx45, 
														SUM(megtalalhato_hasz!= 'n/a') AS xx46, 
														SUM(megtalalhato_hajlektalanotthon!= 'n/a') AS xx47, 
														SUM(megtalalhato_rendorseg!= 'n/a') AS xx48, 
														SUM(megtalalhato_katasztrofavedelem!= 'n/a') AS xx49, 
														SUM(megtalalhato_mento!= 'n/a') AS xx50, 
														SUM(lakhely_elegedett!= 'n/a') AS xx51, 
														SUM(tud_pihenni!= 'n/a') AS xx52, 
														SUM(tud_tisztalkodni!= 'n/a') AS xx53, 
														SUM(allasinterju_ruha!= 'n/a') AS xx54, 
														SUM(hatraltato_lakhely!= 'n/a') AS xx55, 
														SUM(kivel_el_egyedul!= 'n/a') AS xx56, 
														SUM(kivel_el_feleseg!= 'n/a') AS xx57, 
														SUM(kivel_el_gyermek!= 'n/a') AS xx58, 
														SUM(kivel_el_elettars!= 'n/a') AS xx59, 
														SUM(kivel_el_szulo!= 'n/a') AS xx60, 
														SUM(kivel_el_testver!= 'n/a') AS xx61, 
														SUM(kivel_el_nagyszulo!= 'n/a') AS xx62, 
														SUM(kivel_el_keresztszulo!= 'n/a' ) AS xx63, 
														SUM(kivel_el_rokon!= 'n/a') AS xx64, 
														SUM(kivel_el_ismeros!= 'n/a') AS xx65, 
														SUM(kivel_el_foberlo!= 'n/a') AS xx66, 
														SUM(kivel_el_tarsberlo!= 'n/a') AS xx67, 
														SUM(kivel_el_kapcsolatuk_nagyonjo!= 'n/a') AS xx68, 
														SUM(kivel_el_kapcsolatuk_jo!= 'n/a') AS xx69, 
														SUM(kivel_el_kapcsolatuk_elviselheto!= 'n/a') AS xx70, 
														SUM(kivel_el_kapcsolatuk_rossz!= 'n/a') AS xx71, 
														SUM(kivel_el_kapcsolatuk_nagyonrossz!= 'n/a') AS xx72, 
														SUM(egyedul_rokonai!= 'n/a') AS xx73, 
														SUM(ice_kapcsolat_rendszeres!= 'n/a') AS xx74, 
														SUM(ice_kapcsolat_rendszertelen != 'n/a') AS xx75, 
														SUM(ice_kapcsolat_nemtartja!= 'n/a') AS xx76, 
														SUM(van_gyerek!= 'n/a') AS xx77, 
														SUM(gyerek_kapcsolat_rendszeres!= 'n/a') AS xx78, 
														SUM(gyerek_kapcsolat_rendszertelen!= 'n/a') AS xx79, 
														SUM(gyerek_kapcsolat_nemtartja!= 'n/a') AS xx80, 
														SUM(miota_allaskereso_foglalkoztatott!= 'n/a') AS xx81, 
														SUM(miota_allaskereso_13!= 'n/a') AS xx82, 
														SUM(miota_allaskereso_36!= 'n/a') AS xx83, 
														SUM(miota_allaskereso_612!= 'n/a') AS xx84, 
														SUM(miota_allaskereso_12!= 'n/a') AS xx85, 
														SUM(miota_allaskereso_2!= 'n/a')AS cnt, 86, 
														SUM(egyuttmukodik_kirendeltseg!= 'n/a') AS xx87, 
														SUM(mivel_foglalkozott_szellemi!= 'n/a') AS xx88, 
														SUM(mivel_foglalkozott_betanitott!= 'n/a') AS xx89, 
														SUM(mivel_foglalkozott_szakmunka!= 'n/a') AS xx90, 
														SUM(egyeb_tapasztalat_multi!= 'n/a') AS xx91, 
														SUM(egyeb_tapasztalat_epitoipar!= 'n/a') AS xx92, 
														SUM(egyeb_tapasztalat_nehezipar!= 'n/a') AS xx93, 
														SUM(egyeb_tapasztalat_konnyuipar!= 'n/a') AS xx94, 
														SUM(egyeb_tapasztalat_vegyipar!= 'n/a') AS xx95, 
														SUM(egyeb_tapasztalat_autoipar!= 'n/a') AS xx96, 
														SUM(egyeb_tapasztalat_elelmiszeripar != 'n/a') AS xx97, 
														SUM(egyeb_tapasztalat_vagyonvedelem!= 'n/a') AS xx98, 
														SUM(egyeb_tapasztalat_raktarozas!= 'n/a') AS xx99, 
														SUM(szenvedely_alkohol!= 'n/a') AS xx100, 
														SUM(szenvedely_drog!= 'n/a') AS xx101, 
														SUM(szenvedely_szerencsejatek!= 'n/a') AS xx102, 
														SUM(szenvedely_kave!= 'n/a') AS xx103, 
														SUM(szenvedely_cigaretta!= 'n/a') AS xx104, 
														SUM(ismerettseg_szeles!= 'n/a') AS xx105, 
														SUM(ismerettseg_kevesbe!= 'n/a') AS xx106, 
														SUM(ismerettseg_nincs!= 'n/a') AS xx107, 
														SUM(tudnak_segiteni!= 'n/a') AS xx108, 
														SUM(utoljara_allasinterju_heten != 'n/a') AS xx109, 
														SUM(utoljara_allasinterju_14!= 'n/a') AS xx110, 
														SUM(utoljara_allasinterju_26!= 'n/a') AS xx111, 
														SUM(utoljara_allasinterju_712!= 'n/a') AS xx112, 
														SUM(utoljara_allasinterju_1!= 'n/a') AS xx113, 
														SUM(interju_tapasztalat_nagyonjo!= 'n/a') AS xx114, 
														SUM(interju_tapasztalat_inkabbjo!= 'n/a') AS xx115, 
														SUM(interju_tapasztalat_inkabbrossz!= 'n/a') AS xx116, 
														SUM(interju_tapasztalat_nagyonrossz!= 'n/a') AS xx117, 
														SUM(bejelentve!= 'n/a') AS xx118, 
														SUM(munkaero_kolcsonzes_prohuman!= 'n/a') AS xx119, 
														SUM(munkaero_kolcsonzes_getwork!= 'n/a') AS xx120, 
														SUM(munkaero_kolcsonzes_manatwork!= 'n/a') AS xx121, 
														SUM(munkaero_kolcsonzes_humanlabor!= 'n/a') AS xx122, 
														SUM(munkaero_kolcsonzes_grafton!= 'n/a') AS xx123, 
														SUM(munkaero_kolcsonzes_pannonwork!= 'n/a') AS xx124, 
														SUM(munkaero_kolcsonzes_trenkwalder!= 'n/a') AS xx125, 
														SUM(munkaero_kolcsonzes_thr!= 'n/a') AS xx126, 
														SUM(munkaero_kolcsonzes_innos!= 'n/a') AS xx127, 
														SUM(munkaero_kolcsonzes_hrcv!= 'n/a') AS xx128, 
														SUM(munkaero_kolcsonzes_wh!= 'n/a') AS xx129, 
														SUM(munkaero_kolcsonzes_humber != 'n/a') AS xx130, 
														SUM(kozfoglalkoztatott!= 'n/a') AS xx131, 
														SUM(hallott_onkentes!= 'n/a') AS xx132, 
														SUM(vallalna_onkentes!= 'n/a') AS xx133, 
														SUM(tanfolyam_kepzes!= 'n/a') AS xx134, 
														SUM(tanulna!= 'n/a') AS xx135, 
														SUM(nyelvtudas!= 'n/a') AS xx136, 
														SUM(milyen_nyelv_angol!= 'n/a') AS xx137, 
														SUM(milyen_nyelv_nemet!= 'n/a') AS xx138, 
														SUM(milyen_nyelv_orosz!= 'n/a') AS xx139, 
														SUM(milyen_nyelv_francia!= 'n/a') AS xx140, 
														SUM(milyen_nyelv_olasz!= 'n/a') AS xx141, 
														SUM(milyen_nyelv_szlovak!= 'n/a') AS xx142, 
														SUM(milyen_nyelv_szerb != 'n/a') AS xx143, 
														SUM(milyen_nyelv_cseh!= 'n/a') AS xx144, 
														SUM(milyen_nyelv_roman!= 'n/a') AS xx145, 
														SUM(milyen_nyelv_cigany!= 'n/a') AS xx146, 
														SUM(nyelvtudas_szintje_alap!= 'n/a') AS xx147, 
														SUM(nyelvtudas_szintje_alapfok!= 'n/a') AS xx148, 
														SUM(nyelvtudas_szintje_tars!= 'n/a') AS xx149, 
														SUM(nyelvtudas_szintje_kozep!= 'n/a') AS xx150, 
														SUM(nyelvtudas_szintje_targyalasi!= 'n/a') AS xx151, 
														SUM(nyelvtudas_szintje_felso!= 'n/a') AS xx152, 
														SUM(nyelvtudas_szintje_anyanyelv!= 'n/a') AS xx153, 
														SUM(jogositvany_a!= 'n/a') AS xx154, 
														SUM(jogositvany_akorl!= 'n/a') AS xx155, 
														SUM(jogositvany_a1!= 'n/a') AS xx156, 
														SUM(jogositvany_b!= 'n/a') AS xx157, 
														SUM(jogositvany_c!= 'n/a') AS xx158, 
														SUM(jogositvany_c1!= 'n/a') AS xx159, 
														SUM(jogositvany_d!= 'n/a') AS xx160, 
														SUM(jogositvany_d1!= 'n/a') AS xx161, 
														SUM(jogositvany_e!= 'n/a') AS xx162, 
														SUM(jogositvany_pav1!= 'n/a') AS xx163, 
														SUM(jogositvany_pav2!= 'n/a') AS xx164, 
														SUM(jogositvany_nincs!= 'n/a') AS xx165, 
														SUM(tudja_hasznalni_pc!= 'n/a') AS xx166, 
														SUM(pc_ismeret_alap!= 'n/a') AS xx167, 
														SUM(pc_ismeret_felh != 'n/a') AS xx168, 
														SUM(pc_ismeret_halado!= 'n/a') AS xx169, 
														SUM(pc_ismeret_vizsga!= 'n/a') AS xx170, 
														SUM(milyen_progr_word!= 'n/a') AS xx171, 
														SUM(milyen_progr_excel!= 'n/a') AS xx172, 
														SUM(milyen_progr_internet!= 'n/a') AS xx173, 
														SUM(milyen_progr_levelezo!= 'n/a') AS xx174, 
														SUM(onallo_oneletrajz!= 'n/a') AS xx175, 
														SUM(allaskeresesi_technikak!= 'n/a') AS xx176, 
														SUM(interju_felkeszito!= 'n/a') AS xx177
																									FROM szuksegletfelmeres WHERE  hid = '".$hufnyi['id']."'")) or die(mysql_error());
																									
$osszx = ($szamolok['xx1']+$szamolok['xx2']+$szamolok['xx3']+$szamolok['xx4']+$szamolok['xx5']+$szamolok['xx6']+$szamolok['xx7']+$szamolok['xx8']+$szamolok['xx9']+$szamolok['xx10']+$szamolok['xx11']+$szamolok['xx12']+$szamolok['xx13']+$szamolok['xx14']+$szamolok['xx15']+$szamolok['xx16']+$szamolok['xx17']+$szamolok['xx18']+$szamolok['xx19']+$szamolok['xx20']+$szamolok['xx21']+$szamolok['xx22']+$szamolok['xx23']+$szamolok['xx24']+$szamolok['xx25']+$szamolok['xx26']+$szamolok['xx27']+$szamolok['xx28']+$szamolok['xx29']+$szamolok['xx30']+$szamolok['xx31
']+$szamolok['xx32']+$szamolok['xx33']+$szamolok['xx34']+$szamolok['xx35']+$szamolok['xx36']+$szamolok['xx37']+$szamolok['xx38']+$szamolok['xx39']+$szamolok['xx40']+$szamolok['xx41']+$szamolok['xx42']+$szamolok['xx43']+$szamolok['xx44']+$szamolok['xx45']+$szamolok['xx46']+$szamolok['xx47']+$szamolok['xx48']+$szamolok['xx49']+$szamolok['xx50']+$szamolok['xx51']+$szamolok['xx52']+$szamolok['xx53']+$szamolok['xx54']+$szamolok['xx55']+$szamolok['xx56']+$szamolok['xx57']+$szamolok['xx58']+$szamolok['xx59']+$szamolok['xx60']+$szamolok['xx61']+$szamolok['xx62
']+$szamolok['xx63']+$szamolok['xx64']+$szamolok['xx65']+$szamolok['xx66']+$szamolok['xx67']+$szamolok['xx68']+$szamolok['xx69']+$szamolok['xx70']+$szamolok['xx71']+$szamolok['xx72']+$szamolok['xx73']+$szamolok['xx74']+$szamolok['xx75 ']+$szamolok['xx76']+$szamolok['xx77']+$szamolok['xx78']+$szamolok['xx79']+$szamolok['xx80']+$szamolok['xx81']+$szamolok['xx82']+$szamolok['xx83']+$szamolok['xx84']+$szamolok['xx85']+$szamolok['xx86']+$szamolok['xx87']+$szamolok['xx88 ']+$szamolok['xx89']+$szamolok['xx90']+$szamolok['xx91']+$szamolok['xx92']+$szamolok['xx93']+$szamolok['xx94']+$szamolok['xx95']+$szamolok['xx96']+$szamolok['xx97']+$szamolok['xx98']+$szamolok['xx99']+$szamolok['xx100']+$szamolok['xx101']+$szamolok['xx102']+$szamolok['xx103']+$szamolok['xx104']+$szamolok['xx105']+$szamolok['xx106']+$szamolok['xx107']+$szamolok['xx108']+$szamolok['xx109']+$szamolok['xx110']+$szamolok['xx111']+$szamolok['xx112']+$szamolok['xx113']+$szamolok['xx114']+$szamolok['xx115']+$szamolok['xx116']+$szamolok['xx117']+$szamolok['xx118
']+$szamolok['xx119']+$szamolok['xx120']+$szamolok['xx121']+$szamolok['xx122']+$szamolok['xx123']+$szamolok['xx124']+$szamolok['xx125']+$szamolok['xx126']+$szamolok['xx127']+$szamolok['xx128']+$szamolok['xx129']+$szamolok['xx130']+$szamolok['xx131']+$szamolok['xx132']+$szamolok['xx133']+$szamolok['xx134']+$szamolok['xx135']+$szamolok['xx136']+$szamolok['xx137']+$szamolok['xx138']+$szamolok['xx139']+$szamolok['xx140']+$szamolok['xx141']+$szamolok['xx142']+$szamolok['xx143']+$szamolok['xx144']+$szamolok['xx145']+$szamolok['xx146']+$szamolok['xx147
']+$szamolok['xx148']+$szamolok['xx149']+$szamolok['xx150']+$szamolok['xx151']+$szamolok['xx152']+$szamolok['xx153']+$szamolok['xx154 ']+$szamolok['xx155']+$szamolok['xx156']+$szamolok['xx157']+$szamolok['xx158']+$szamolok['xx159']+$szamolok['xx160']+$szamolok['xx161']+$szamolok['xx162']+$szamolok['xx163 ']+$szamolok['xx164']+$szamolok['xx165']+$szamolok['xx166']+$szamolok['xx167']+$szamolok['xx168']+$szamolok['xx169']+$szamolok['xx170']+$szamolok['xx171']+$szamolok['xx172']+$szamolok['xx173']+$szamolok['xx174']+$szamolok['xx175']+$szamolok['xx176']+$szamolok['xx177']);

$osszy = 177 - $osszx;
$ossz = ($osszx/177)*100;
$ossz = round($ossz);
$ossz = $ossz."%";

$mod = mysql_fetch_array(mysql_query("SELECT * FROM szuksegletfelmeres_modositas WHERE hid = '".$szuks['hid']."' ORDER BY frissites_datum DESC LIMIT 1 "));

if (!ISSET($mod['esetkezelo'])) { $mod['esetkezelo']= "Még nem lett módosítva"; $modicon = ""; } else { $modicon = "<img src='kepek/k/exclamation.png' align='absmiddle' width='12' title='Módosított szükségletfelmérés'>"; }

if (($ossz < 80) AND ($ossz > 50)) $ossz = "<font color='blue'>".$ossz."</font>";
if (($ossz < 51) AND ($ossz > 0)) $ossz = "<font color='red'>".$ossz."</font>";
if ($ossz > 80) $ossz = "<font color='green'>".$ossz."</font>";

					
					$s ++;
   					if ($s<=4)
   					{
					
	print "<td width='25%'>";
	print $i++.". <a href='szuksegletfelmeres.php?id=".$hufnyi['id']."' title='Azonosító: [USZ/".$hufnyi['id']."] - [".$szuks['frissites_datum']."] - \nMódosította: ".$mod['esetkezelo']."'><b>".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."</b>&nbsp;[".$szuks['esetkezelo']."".$rows."]</a> ~<b>".$ossz."</b> ".$modicon."<br />";
	print "</td>";
											} else {
	echo '</tr><tr>';
	print "<td width='25%'>";
	print $i++.". <a href='szuksegletfelmeres.php?id=".$hufnyi['id']."' title='Azonosító: [USZ/".$hufnyi['id']."] - [".$szuks['frissites_datum']."] - \nMódosította: ".$mod['esetkezelo']."'><b>".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."</b>&nbsp;[".$szuks['esetkezelo']."".$rows."]</a> ~<b>".$ossz."</b> ".$modicon."<br />";
	print "</td>";
	$s = 1;
	
													} }
										echo '</tr></table></div>';
	
print "<div class='kimutatas_no'>";	
$szuks = mysql_query("SELECT * FROM members WHERE username != 'USZSE' ORDER BY aktiv DESC, username ASC");
while($szuksf = mysql_fetch_array($szuks))	{

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM szuksegletfelmeres WHERE esetkezelo = '".$szuksf['username']."'");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$szuk = $rows;
		

		if ($szuk<1) { print "<a href='kimutatas_felhasznalo.php?ki=".$szuksf['id']."'><b>".$szuksf['username']." </b>még nem töltött ki szükségletfelmérést.</a><br>"; }
		else {
print "<a href='kimutatas_felhasznalo.php?ki=".$szuksf['id']."'><b>".$szuksf['username']." </b>összesen <b>".$szuk."</b> ügyféllel töltött ki szükségletfelmérést.</a><br>";
		} }
print "</div>";
print "<p align='left' class='noPrint'>".$vissza."&nbsp;".$nyomtat."</p>";

	
	include("footer.php");
?>