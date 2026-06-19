<form name="szuksegletfelmeres" onSubmit="return defaultagree(this)" target="_self"  method="post" action="szuksegletfelvitel.php" enctype="multipart/form-data">
<table id="pattern-style-a" align="center" width="900">
        <thead>
        <tr>
            <td colspan="3" width="894">
                
                <p align="center">                <h2 align="center">SZÜKSÉGLETFELMÉRÉS</h2>
            </td>
        </tr></thead>
		<tbody>
        <tr>
            <td width="330">
                <p align="right"><b>Ügyfél neve:</b>
            </td>
            <td width="561" colspan="2">
<b>                <?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>
</b>               
            </td>
        </tr>
        <tr>
            <td width="330">
                <p align="right"><b>TAJ száma:</b>
            </td>
            <td width="561" colspan="2">
                <?= trim($hufnyi['tajszam']); ?><input type="hidden" name="hid" value="<?= $_GET['id']; ?>">
               
            </td>
        </tr>
    <tr>
            <td colspan="3" width="894"> </td>
    </tr>
    <tr>
           <thead> <td colspan="3" width="894">
                <p align="center"><b>LAKHATÁSSAL KAPCSOLATBAN</b>
            </thead></td>
    </tr>
    <tr>
        <td width="475">
            <b>Jelenleg hol él?</b>
        </td>
        <td colspan="2" width="415"> </td>
    </tr>
    <tr>
        <td rowspan="8" width="475"> </td>
        <td width="187">Lakásban</td>
        <td width="224">
                <select name="jelenleg_lakas" size="1">
                    <option <?= $jelenleg_lakas_na; ?> value="n/a">-</option>
                    <option <?= $jelenleg_lakas_igen; ?> value="igen">IGEN</option>
                    <option <?= $jelenleg_lakas_nem; ?> value="nem">NEM</option>
</select>
            
</td>
    </tr><tr>
        <td width="187">Intézményben</td>
            <td width="224">
                <select name="jelenleg_intezmeny" size="1">
                    <option <?= $jelenleg_intezmeny_na; ?> value="n/a">-</option>
                    <option <?= $jelenleg_intezmeny_igen; ?> value="igen">IGEN</option>
                    <option <?= $jelenleg_intezmeny_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Kiskertben</td>
            <td width="224">
                <select name="jelenleg_kiskert" size="1">
                    <option <?= $jelenleg_kiskert_na; ?> value="n/a">-</option>
                    <option <?= $jelenleg_kiskert_igen; ?> value="igen">IGEN</option>
                    <option <?= $jelenleg_kiskert_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Házban</td>
            <td width="224">
                <select name="jelenleg_haz" size="1">
                    <option <?= $jelenleg_haz_na; ?> value="n/a">-</option>
                    <option <?= $jelenleg_haz_igen; ?> value="igen">IGEN</option>
                    <option <?= $jelenleg_haz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Pincében</td>
            <td width="224">
                <select name="jelenleg_pince" size="1">
                    <option <?= $jelenleg_pince_na; ?> value="n/a">-</option>
                    <option <?= $jelenleg_pince_igen; ?> value="igen">IGEN</option>
                    <option <?= $jelenleg_pince_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Sátorban</td>
            <td width="224">
                <select name="jelenleg_sator" size="1">
                    <option <?= $jelenleg_sator_na; ?> value="n/a">-</option>
                    <option <?= $jelenleg_sator_igen; ?> value="igen">IGEN</option>
                    <option <?= $jelenleg_sator_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Az utcán, egy állandó helyen</td>
            <td width="224">
                <select name="jelenleg_utca_all" size="1">
                   <option <?= $jelenleg_utca_all_na; ?> value="n/a">-</option>
                    <option <?= $jelenleg_utca_all_igen; ?> value="igen">IGEN</option>
                    <option <?= $jelenleg_utca_all_nem; ?> value="nem">NEM</option>
</select>
            </td>
			
        </tr>
        <tr>
        <td width="475">Az utcán, változó helyen</td>
            <td width="187">
                <select name="jelenleg_utca_valt" size="1">
                    <option <?= $jelenleg_utca_valt_na; ?> value="n/a">-</option>
                    <option <?= $jelenleg_utca_valt_igen; ?> value="igen">IGEN</option>
                    <option <?= $jelenleg_utca_valt_nem; ?> value="nem">NEM</option>
</select>
            </td>
			 
        </tr>
    <tr>
        <td width="475"><b>Milyen jogcímen tartózkodik ott?</b></td>
        <td colspan="2" width="415"> </td>
    </tr>
        <tr>
        <td rowspan="5" width="475"> </td>
        <td width="187">Tulajdonosként</td>
            <td width="224">
                <select name="jogcim_tulajdonos" size="1">
                    <option <?= $jogcim_tulajdonos_na; ?> value="n/a">-</option>
                    <option <?= $jogcim_tulajdonos_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogcim_tulajdonos_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Bérlõként</td>
            <td width="224">
                <select name="jogcim_berlo" size="1">
                    <option <?= $jogcim_berlo_na; ?> value="n/a">-</option>
                    <option <?= $jogcim_berlo_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogcim_berlo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Szívességbõl</td>
            <td width="224">
                <select name="jogcim_szivesseg" size="1">
                      <option <?= $jogcim_szivesseg_na; ?> value="n/a">-</option>
                    <option <?= $jogcim_szivesseg_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogcim_szivesseg_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Lakásfoglalóként</td>
            <td width="224">
                <select name="jogcim_lakasfoglalo" size="1">
                    <option <?= $jogcim_lakasfoglalo_na; ?> value="n/a">-</option>
                    <option <?= $jogcim_lakasfoglalo_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogcim_lakasfoglalo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Területfoglalóként</td>
            <td width="224">
                <select name="jogcim_teruletfoglalo" size="1">
                   <option <?= $jogcim_teruletfoglalo_na; ?> value="n/a">-</option>
                    <option <?= $jogcim_teruletfoglalo_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogcim_teruletfoglalo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Milyen a lakhely komfortfokozata?</b></td>
        <td colspan="2" width="415"> </td>
    </tr>
        <tr>
        <td rowspan="7" width="475"> </td>
        <td width="187">Szükséglakás</td>
            <td width="224">
                <select name="komfort_szukseglakas" size="1">
                   <option <?= $komfort_szukseglakas_na; ?> value="n/a">-</option>
                    <option <?= $komfort_szukseglakas_igen; ?> value="igen">IGEN</option>
                    <option <?= $komfort_szukseglakas_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Komfort nélküli</td>
            <td width="224">
                <select name="komfort_nemkomfort" size="1">
                    <option <?= $komfort_nemkomfort_na; ?> value="n/a">-</option>
                    <option <?= $komfort_nemkomfort_igen; ?> value="igen">IGEN</option>
                    <option <?= $komfort_nemkomfort_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Félkomfort</td>
            <td width="224">
                <select name="komfort_felkomfort" size="1">
                     <option <?= $komfort_felkomfort_na; ?> value="n/a">-</option>
                    <option <?= $komfort_felkomfort_igen; ?> value="igen">IGEN</option>
                    <option <?= $komfort_felkomfort_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Komfort</td>
            <td width="224">
                <select name="komfort_komfort" size="1">
                   <option <?= $komfort_komfort_na; ?> value="n/a">-</option>
                    <option <?= $komfort_komfort_igen; ?> value="igen">IGEN</option>
                    <option <?= $komfort_komfort_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Összkomfort</td>
            <td width="224">
                <select name="komfort_osszkomfort" size="1">
                   <option <?= $komfort_osszkomfort_na; ?> value="n/a">-</option>
                    <option <?= $komfort_osszkomfort_igen; ?> value="igen">IGEN</option>
                    <option <?= $komfort_osszkomfort_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Garzon</td>
            <td width="224">
                <select name="komfort_garzon" size="1">
                    <option <?= $komfort_garzon_na; ?> value="n/a">-</option>
                    <option <?= $komfort_garzon_igen; ?> value="igen">IGEN</option>
                    <option <?= $komfort_garzon_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Félszoba</td>
            <td width="224">
                <select name="komfort_felszoba" size="1">
                   <option <?= $komfort_felszoba_na; ?> value="n/a">-</option>
                    <option <?= $komfort_felszoba_igen; ?> value="igen">IGEN</option>
                    <option <?= $komfort_felszoba_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Van az épületben?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="13" width="475"> </td>
        <td width="187">Víz</td>
            <td width="224">
                <select name="van_viz" size="1">
                    <option <?= $van_viz_na; ?> value="n/a">-</option>
                    <option <?= $van_viz_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_viz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Villany</td>
            <td width="224">
                <select name="van_villany" size="1">
                    <option <?= $van_villany_na; ?> value="n/a">-</option>
                    <option <?= $van_villany_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_villany_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Fûtés</td>
            <td width="224">
                <select name="van_futes" size="1">
                    <option <?= $van_futes_na; ?> value="n/a">-</option>
                    <option <?= $van_futes_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_futes_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">B&uacute;tor</td>
            <td width="224">
                <select name="van_butor" size="1">
                    <option <?= $van_butor_na; ?> value="n/a">-</option>
                    <option <?= $van_butor_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_butor_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Elektronikai cikk</td>
            <td width="224">
                <select name="van_elektronika" size="1">
                    <option <?= $van_elektronika_na; ?> value="n/a">-</option>
                    <option <?= $van_elektronika_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_elektronika_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Szennyvíz elvezetés</td>
            <td width="224">
                <select name="van_szennyviz" size="1">
                   <option <?= $van_szennyviz_na; ?> value="n/a">-</option>
                    <option <?= $van_szennyviz_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_szennyviz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">WC</td>
            <td width="224">
                <select name="van_wc" size="1">
                   <option <?= $van_wc_na; ?> value="n/a">-</option>
                    <option <?= $van_wc_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_wc_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Árnyékszék</td>
            <td width="224">
                <select name="van_arnyekszek" size="1">
                     <option <?= $van_arnyekszek_na; ?> value="n/a">-</option>
                    <option <?= $van_arnyekszek_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_arnyekszek_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Bojler</td>
            <td width="224">
                <select name="van_bojler" size="1">
                   <option <?= $van_bojler_na; ?> value="n/a">-</option>
                    <option <?= $van_bojler_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_bojler_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Fûrdõhelyiség</td>
            <td width="224">
                <select name="van_furdo" size="1">
                     <option <?= $van_furdo_na; ?> value="n/a">-</option>
                    <option <?= $van_furdo_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_furdo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Vezetékes telefon</td>
            <td width="224">
                <select name="van_telefon" size="1">
                    <option <?= $van_telefon_na; ?> value="n/a">-</option>
                    <option <?= $van_telefon_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_telefon_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Mobiltelefon</td>
            <td width="224">
                <select name="van_mobil" size="1">
                    <option <?= $van_mobil_na; ?> value="n/a">-</option>
                    <option <?= $van_mobil_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_mobil_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Internet</td>
            <td width="224">
                <select name="van_internet" size="1">
                    <option <?= $van_internet_na; ?> value="n/a">-</option>
                    <option <?= $van_internet_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_internet_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475">
            <b>A lakóhely környezetében (1km) megtalálható:</b>
        </td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="17" width="475"> </td>
        <td width="187">Buszmegálló</td>
            <td width="224">
                <select name="megtalalhato_buszmegallo" size="1">
                    <option <?= $megtalalhato_buszmegallo_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_buszmegallo_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_buszmegallo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Vas&uacute;tállomás</td>
            <td width="224">
                <select name="megtalalhato_vasutallomas" size="1">
                    <option <?= $megtalalhato_vasutallomas_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_vasutallomas_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_vasutallomas_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Vegyesbolt</td>
            <td width="224">
                <select name="megtalalhato_vegyesbolt" size="1">
                    <option <?= $megtalalhato_vegyesbolt_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_vegyesbolt_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_vegyesbolt_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Gyógyszertár</td>
            <td width="224">
                <select name="megtalalhato_gyogyszertar" size="1">
                    <option <?= $megtalalhato_gyogyszertar_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_gyogyszertar_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_gyogyszertar_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Kórház</td>
            <td width="224">
                <select name="megtalalhato_korhaz" size="1">
                    <option <?= $megtalalhato_korhaz_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_korhaz_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_korhaz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Háziorvos</td>
            <td width="224">
                <select name="megtalalhato_haziorvos" size="1">
                    <option <?= $megtalalhato_haziorvos_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_haziorvos_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_haziorvos_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Fodrász</td>
            <td width="224">
                <select name="megtalalhato_fodrasz" size="1">
                     <option <?= $megtalalhato_fodrasz_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_fodrasz_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_fodrasz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Kormányhivatal</td>
            <td width="224">
                <select name="megtalalhato_kormanyhivatal" size="1">
                    <option <?= $megtalalhato_kormanyhivatal_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_kormanyhivatal_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_kormanyhivatal_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">ÉMH</td>
            <td width="224">
                <select name="megtalalhato_emh" size="1">
                     <option <?= $megtalalhato_emh_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_emh_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_emh_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Népkonyha</td>
            <td width="224">
                <select name="megtalalhato_nepkonyha" size="1">
                    <option <?= $megtalalhato_nepkonyha_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_nepkonyha_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_nepkonyha_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nappali melegedõ</td>
            <td width="224">
                <select name="megtalalhato_nappalimelegedo" size="1">
                    <option <?= $megtalalhato_nappalimelegedo_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_nappalimelegedo_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_nappalimelegedo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">CSÁO</td>
            <td width="224">
                <select name="megtalalhato_csao" size="1">
                    <option <?= $megtalalhato_csao_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_csao_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_csao_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">HÁSZ</td>
            <td width="224">
                <select name="megtalalhato_hasz" size="1">
                    <option <?= $megtalalhato_hasz_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_hasz_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_hasz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Hajléktalanok otthona</td>
            <td width="224">
                <select name="megtalalhato_hajlektalanotthon" size="1">
                    <option <?= $megtalalhato_hajlektalanotthon_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_hajlektalanotthon_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_hajlektalanotthon_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Rendõrség</td>
            <td width="224">
                <select name="megtalalhato_rendorseg" size="1">
                    <option <?= $megtalalhato_rendorseg_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_rendorseg_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_rendorseg_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Katasztrófavédelem/Tûzoltóság</td>
            <td width="224">
                <select name="megtalalhato_katasztrofavedelem" size="1">
                    <option <?= $megtalalhato_katasztrofavedelem_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_katasztrofavedelem_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_katasztrofavedelem_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Mentõk</td>
            <td width="224">
                <select name="megtalalhato_mento" size="1">
                    <option <?= $megtalalhato_mento_na; ?> value="n/a">-</option>
                    <option <?= $megtalalhato_mento_igen; ?> value="igen">IGEN</option>
                    <option <?= $megtalalhato_mento_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
            <td width="475"><b>Elégedett a lakhelyével?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="lakhely_elegedett" size="1">
                    <option <?= $lakhely_elegedett_na; ?> value="n/a">-</option>
                    <option <?= $lakhely_elegedett_igen; ?> value="igen">IGEN</option>
                    <option <?= $lakhely_elegedett_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Tud pihenni?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="tud_pihenni" size="1">
                    <option <?= $tud_pihenni_na; ?> value="n/a">-</option>
                    <option <?= $tud_pihenni_igen; ?> value="igen">IGEN</option>
                    <option <?= $tud_pihenni_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Tud tisztálkodni?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="tud_tisztalkodni" size="1">
                    <option <?= $tud_tisztalkodni_na; ?> value="n/a">-</option>
                    <option <?= $tud_tisztalkodni_igen; ?> value="igen">IGEN</option>
                    <option <?= $tud_tisztalkodni_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Van állásinterj&uacute;ra alkalmas ruhája?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="allasinterju_ruha" size="1">
                    <option <?= $allasinterju_ruha_na; ?> value="n/a">-</option>
                    <option <?= $allasinterju_ruha_igen; ?> value="igen">IGEN</option>
                    <option <?= $allasinterju_ruha_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Munkavállalás szempontjából hátráltató tényezõnek tartja a lakhelyét?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="hatraltato_lakhely" size="1">
                    <option <?= $hatraltato_lakhely_na; ?> value="n/a">-</option>
                    <option <?= $hatraltato_lakhely_igen; ?> value="igen">IGEN</option>
                    <option <?= $hatraltato_lakhely_nem; ?> value="nem">NEM</option>
</select>
<textarea name="hatraltato_lakhely_szoveg" rows="3"><?= trim($szuk['hatraltato_lakhely_szoveg']) ?></textarea></td>
        </tr>
    <tr>
        <td width="475"><b>Kivel él együtt?</b></td>
        <td colspan="2" width="415"> </td>
    </tr>
        <tr>
            <td rowspan="12" width="475"><b> </b></td>
        <td width="187">Egyedül</td>
            <td width="224">
                <select name="kivel_el_egyedul" size="1">
                    <option <?= $kivel_el_egyedul_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_egyedul_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_egyedul_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Feleséggel</td>
            <td width="224">
                <select name="kivel_el_feleseg" size="1">
                    <option <?= $kivel_el_feleseg_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_feleseg_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_feleseg_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Gyermekkel</td>
            <td width="224">
                <select name="kivel_el_gyermek" size="1">
                    <option <?= $kivel_el_gyermek_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_gyermek_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_gyermek_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Élettárssal</td>
            <td width="224">
                <select name="kivel_el_elettars" size="1">
                    <option <?= $kivel_el_elettars_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_elettars_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_elettars_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Szülõvel</td>
            <td width="224">
                <select name="kivel_el_szulo" size="1">
                    <option <?= $kivel_el_szulo_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_szulo_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_szulo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Testvérrel</td>
            <td width="224">
                <select name="kivel_el_testver" size="1">
                    <option <?= $kivel_el_testver_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_testver_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_testver_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nagyszülõvel</td>
            <td width="224">
                <select name="kivel_el_nagyszulo" size="1">
                    <option <?= $kivel_el_nagyszulo_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_nagyszulo_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_nagyszulo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Keresztszülõvel</td>
            <td width="224">
                <select name="kivel_el_keresztszulo" size="1">
                    <option <?= $kivel_el_keresztszulo_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_keresztszulo_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_keresztszulo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Más rokonnal</td>
            <td width="224">
                <select name="kivel_el_rokon" size="1">
                    <option <?= $kivel_el_rokon_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_rokon_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_rokon_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Ismerõssel</td>
            <td width="224">
                <select name="kivel_el_ismeros" size="1">
                    <option <?= $kivel_el_ismeros_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_ismeros_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_ismeros_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Fõbérlõvel</td>
            <td width="224">
                <select name="kivel_el_foberlo" size="1">
                    <option <?= $kivel_el_foberlo_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_foberlo_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_foberlo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Társbérlõvel</td>
            <td width="224">
                <select name="kivel_el_tarsberlo" size="1">
                    <option <?= $kivel_el_tarsberlo_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_tarsberlo_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_tarsberlo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Milyen velük a kapcsolata?</b></td>
        <td colspan="2" width="415"> </td>
    </tr>
        <tr>
            <td rowspan="5" width="475"><b> </b></td>
        <td width="187">Nagyon jó</td>
            <td width="224">
                <select name="kivel_el_kapcsolatuk_nagyonjo" size="1">
                    <option <?= $kivel_el_kapcsolatuk_nagyonjo_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_kapcsolatuk_nagyonjo_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_kapcsolatuk_nagyonjo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Jó</td>
            <td width="224">
                <select name="kivel_el_kapcsolatuk_jo" size="1">
                    <option <?= $kivel_el_kapcsolatuk_jo_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_kapcsolatuk_jo_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_kapcsolatuk_jo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Elviselhetõ</td>
            <td width="224">
                <select name="kivel_el_kapcsolatuk_elviselheto" size="1">
                    <option <?= $kivel_el_kapcsolatuk_elviselheto_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_kapcsolatuk_elviselheto_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_kapcsolatuk_elviselheto_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Rossz</td>
            <td width="224">
                <select name="kivel_el_kapcsolatuk_rossz" size="1">
                    <option <?= $kivel_el_kapcsolatuk_rossz_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_kapcsolatuk_rossz_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_kapcsolatuk_rossz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nagyon rossz</td>
            <td width="224">
                <select name="kivel_el_kapcsolatuk_nagyonrossz" size="1">
                    <option <?= $kivel_el_kapcsolatuk_nagyonrossz_na; ?> value="n/a">-</option>
                    <option <?= $kivel_el_kapcsolatuk_nagyonrossz_igen; ?> value="igen">IGEN</option>
                    <option <?= $kivel_el_kapcsolatuk_nagyonrossz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Számíthat-e a támogatásukra?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="szamithat_tamogatas" size="1">
                    <option <?= $szamithat_tamogatas_na; ?> value="n/a">-</option>
                    <option <?= $szamithat_tamogatas_igen; ?> value="igen">IGEN</option>
                    <option <?= $szamithat_tamogatas_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Vannak rokonai?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="egyedul_rokonai" size="1">
                    <option <?= $egyedul_rokonai_na; ?> value="n/a">-</option>
                    <option <?= $egyedul_rokonai_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyedul_rokonai_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Kik azok, hol élnek (ICE) ?</b></td>
        <td width="187"> </td>
            <td width="224"><textarea name="ice" rows="3"><?= trim($szuk['ice']) ?></textarea></td>
        </tr>
        <tr>
        <td width="475"><b>Milyen velük a kapcsolata?</b></td>
        <td width="187"> </td>
            <td width="224">
                 
            </td>
        </tr>
        <tr>
            <td rowspan="3" width="475"><b> </b></td>
        <td width="187">Rendszeres</td>
            <td width="224">
                <select name="ice_kapcsolat_rendszeres" size="1">
                     <option <?= $ice_kapcsolat_rendszeres_na; ?> value="n/a">-</option>
                    <option <?= $ice_kapcsolat_rendszeres_igen; ?> value="igen">IGEN</option>
                    <option <?= $ice_kapcsolat_rendszeres_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Rendszertelen</td>
            <td width="224">
                <select name="ice_kapcsolat_rendszertelen" size="1">
                    <option <?= $ice_kapcsolat_rendszertelen_na; ?> value="n/a">-</option>
                    <option <?= $ice_kapcsolat_rendszertelen_igen; ?> value="igen">IGEN</option>
                    <option <?= $ice_kapcsolat_rendszertelen_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nem tartják a kapcsolatot</td>
            <td width="224">
                <select name="ice_kapcsolat_nemtartja" size="1">
                    <option <?= $ice_kapcsolat_rendszertelen_na; ?> value="n/a">-</option>
                    <option <?= $ice_kapcsolat_rendszertelen_igen; ?> value="igen">IGEN</option>
                    <option <?= $ice_kapcsolat_rendszertelen_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Van gyermeke?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="van_gyerek" size="1">
                    <option <?= $van_gyerek_na; ?> value="n/a">-</option>
                    <option <?= $van_gyerek_igen; ?> value="igen">IGEN</option>
                    <option <?= $van_gyerek_nem; ?> value="nem">NEM</option>
</select>
                <textarea name="van_gyerek_szoveg" rows="3"><?= trim($szuk['van_gyerek_szoveg']) ?></textarea>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Milyen velük a kapcsolata?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="3" width="475"><b> </b></td>
        <td width="187">Rendszeres</td>
            <td width="224">
                <select name="gyerek_kapcsolat_rendszeres" size="1">
                    <option <?= $gyerek_kapcsolat_rendszeres_na; ?> value="n/a">-</option>
                    <option <?= $gyerek_kapcsolat_rendszeres_igen; ?> value="igen">IGEN</option>
                    <option <?= $gyerek_kapcsolat_rendszeres_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Rendszertelen</td>
            <td width="224">
                <select name="gyerek_kapcsolat_rendszertelen" size="1">
                    <option <?= $gyerek_kapcsolat_rendszertelen_na; ?> value="n/a">-</option>
                    <option <?= $gyerek_kapcsolat_rendszertelen_igen; ?> value="igen">IGEN</option>
                    <option <?= $gyerek_kapcsolat_rendszertelen_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nem tartják a kapcsolatot</td>
            <td width="224">
                <select name="gyerek_kapcsolat_nemtartja" size="1">
                    <option <?= $gyerek_kapcsolat_nemtartja_na; ?> value="n/a">-</option>
                    <option <?= $gyerek_kapcsolat_nemtartja_igen; ?> value="igen">IGEN</option>
                    <option <?= $gyerek_kapcsolat_nemtartja_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
            <thead><td colspan="3" width="894">
                <p align="center"><b>MUNKATAPASZTALAT</b>
            </thead></td>
    </tr>
    <tr>
        <td width="475"><b>Mióta álláskeresõ?</b></td>
        <td colspan="2" width="415"> </td>
    </tr>
        <tr>
            <td rowspan="6" width="475"><b> </b></td>
        <td width="187">Foglalkoztatott jelenleg is</td>
            <td width="224">
                <select name="miota_allaskereso_foglalkoztatott" size="1">
                    <option <?= $miota_allaskereso_foglalkoztatott_na; ?> value="n/a">-</option>
                    <option <?= $miota_allaskereso_foglalkoztatott_igen; ?> value="igen">IGEN</option>
                    <option <?= $miota_allaskereso_foglalkoztatott_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">1-3 hónapja</td>
            <td width="224">
                <select name="miota_allaskereso_13" size="1">
                    <option <?= $miota_allaskereso_13_na; ?> value="n/a">-</option>
                    <option <?= $miota_allaskereso_13_igen; ?> value="igen">IGEN</option>
                    <option <?= $miota_allaskereso_13_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">3-6 hónapja</td>
            <td width="224">
                <select name="miota_allaskereso_36" size="1">
                    <option <?= $miota_allaskereso_36_na; ?> value="n/a">-</option>
                    <option <?= $miota_allaskereso_36_igen; ?> value="igen">IGEN</option>
                    <option <?= $miota_allaskereso_36_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">6-12 hónapja</td>
            <td width="224">
                <select name="miota_allaskereso_612" size="1">
                    <option <?= $miota_allaskereso_612_na; ?> value="n/a">-</option>
                    <option <?= $miota_allaskereso_612_igen; ?> value="igen">IGEN</option>
                    <option <?= $miota_allaskereso_612_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">1-2 éve</td>
            <td width="224">
                <select name="miota_allaskereso_12" size="1">
                    <option <?= $miota_allaskereso_12_na; ?> value="n/a">-</option>
                    <option <?= $miota_allaskereso_12_igen; ?> value="igen">IGEN</option>
                    <option <?= $miota_allaskereso_12_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">2 évnél régebb óta</td>
            <td width="224">
                <select name="miota_allaskereso_2" size="1">
                    <option <?= $miota_allaskereso_2_na; ?> value="n/a">-</option>
                    <option <?= $miota_allaskereso_2_igen; ?> value="igen">IGEN</option>
                    <option <?= $miota_allaskereso_2_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Együttmûködik a helyi munkaügyi kirendeltséggel?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="egyuttmukodik_kirendeltseg" size="1">
                    <option <?= $egyuttmukodik_kirendeltseg_na; ?> value="n/a">-</option>
                    <option <?= $egyuttmukodik_kirendeltseg_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyuttmukodik_kirendeltseg_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Mivel foglalkozott az utolsó munkahelyén?</b></td>
            <td colspan="2" width="415"> </td>
        </tr>
        <tr>
            <td rowspan="5" width="475"><b> </b></td>
        <td width="187">Szellemi munka</td>
            <td width="224">
                <select name="mivel_foglalkozott_szellemi" size="1">
                    <option <?= $mivel_foglalkozott_szellemi_na; ?> value="n/a">-</option>
                    <option <?= $mivel_foglalkozott_szellemi_igen; ?> value="igen">IGEN</option>
                    <option <?= $mivel_foglalkozott_szellemi_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Betanított munka</td>
            <td width="224">
                <select name="mivel_foglalkozott_betanitott" size="1">
                    <option <?= $mivel_foglalkozott_betanitott_na; ?> value="n/a">-</option>
                    <option <?= $mivel_foglalkozott_betanitott_igen; ?> value="igen">IGEN</option>
                    <option <?= $mivel_foglalkozott_betanitott_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Szakmunka</td>
            <td width="224">
                <select name="mivel_foglalkozott_szakmunka" size="1">
                    <option <?= $mivel_foglalkozott_szakmunka_na; ?> value="n/a">-</option>
                    <option <?= $mivel_foglalkozott_szakmunka_igen; ?> value="igen">IGEN</option>
                    <option <?= $mivel_foglalkozott_szakmunka_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
            <td colspan="2" width="415"><select name="wsh_co_szakmak" size="1">
			<? $sz = mysql_query("SELECT * FROM wsh_co_szakmak"); 
				while($szakmak = mysql_fetch_array($sz)) {
				if ($szuk['wsh_co_szakmak']==$szakmak['id']) { $szak = "selected"; } else { $szak ="" ; }
			?>
                    <option <?= $szak; ?> value="<?= $szakmak['id']; ?>"><?= $szakmak['szakmanev']; ?></option>
					<? } ?>
</select></td>
        </tr>
        <tr>
            <td colspan="2" width="415">
                <textarea name="mivel_foglalkozott_szoveg" rows="3"><?= trim($szuk['mivel_foglalkozott_szoveg']) ?></textarea>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Milyen egyéb tapasztalata van?</b></td>
        <td colspan="2" width="415"> </td>
    </tr>
        <tr>
            <td rowspan="10" width="475"><b> </b></td>
        <td width="187">
            Multinacionális - gyártó
        </td>
            <td width="224">
                <select name="egyeb_tapasztalat_multi" size="1">
                    <option <?= $egyeb_tapasztalat_multi_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_multi_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_multi_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Építõipari</td>
            <td width="224">
                <select name="egyeb_tapasztalat_epitoipar" size="1">
                    <option <?= $egyeb_tapasztalat_epitoipar_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_epitoipar_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_epitoipar_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nehézipari</td>
            <td width="224">
                <select name="egyeb_tapasztalat_nehezipar" size="1">
                    <option <?= $egyeb_tapasztalat_nehezipar_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_nehezipar_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_nehezipar_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Könnyûipari</td>
            <td width="224">
                <select name="egyeb_tapasztalat_konnyuipar" size="1">
                    <option <?= $egyeb_tapasztalat_konnyuipar_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_konnyuipar_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_konnyuipar_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Vegyipari</td>
            <td width="224">
                <select name="egyeb_tapasztalat_vegyipar" size="1">
                    <option <?= $egyeb_tapasztalat_vegyipar_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_vegyipar_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_vegyipar_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Autóipari</td>
            <td width="224">
                <select name="egyeb_tapasztalat_autoipar" size="1">
                    <option <?= $egyeb_tapasztalat_autoipar_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_autoipar_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_autoipar_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Élelmiszeripari</td>
            <td width="224">
                <select name="egyeb_tapasztalat_elelmiszeripar" size="1">
                    <option <?= $egyeb_tapasztalat_elelmiszeripar_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_elelmiszeripar_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_elelmiszeripar_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Személy- és vagyonvédelmi</td>
            <td width="224">
                <select name="egyeb_tapasztalat_vagyonvedelem" size="1">
                    <option <?= $egyeb_tapasztalat_vagyonvedelem_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_vagyonvedelem_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_vagyonvedelem_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Raktározási</td>
            <td width="224">
                <select name="egyeb_tapasztalat_raktarozas" size="1">
                    <option <?= $egyeb_tapasztalat_raktarozas_na; ?> value="n/a">-</option>
                    <option <?= $egyeb_tapasztalat_raktarozas_igen; ?> value="igen">IGEN</option>
                    <option <?= $egyeb_tapasztalat_raktarozas_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Egyéb</td>
            <td width="224">
                <textarea name="egyeb_tapasztalat_egyeb" rows="3"><?= trim($szuk['egyeb_tapasztalat_egyeb']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Meg voltak elégedve a munkájával?</b></td>
            <td colspan="2" width="415">
                <textarea name="elegedve_munka" rows="3"><?= trim($szuk['elegedve_munka']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Volt-e konfliktusa a munkahelyén?</b></td>
            <td colspan="2" width="415">
                <textarea name="munka_konfliktus" rows="3"><?= trim($szuk['munka_konfliktus']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475">
            <b>Milyen erõsségei és gyengeségei vannak a
munkavégzés terén?</b>
        </td>
            <td colspan="2" width="415">
                <textarea name="erosseg_gyengeseg" rows="3"><?= trim($szuk['erosseg_gyengeseg']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475">
            <b>Van valamilyen szenvedélybetegsége?</b>
        </td>
        <td width="187"> </td>
            <td width="224">
                 
            </td>
        </tr>
        <tr>
            <td rowspan="5" width="475"><b> </b></td>
        <td width="187">Alkohol</td>
            <td width="224">
                <select name="szenvedely_alkohol" size="1">
                    <option <?= $szenvedely_alkohol_na; ?> value="n/a">-</option>
                    <option <?= $szenvedely_alkohol_igen; ?> value="igen">IGEN</option>
                    <option <?= $szenvedely_alkohol_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Drog</td>
            <td width="224">
                <select name="szenvedely_drog" size="1">
                    <option <?= $szenvedely_drog_na; ?> value="n/a">-</option>
                    <option <?= $szenvedely_drog_igen; ?> value="igen">IGEN</option>
                    <option <?= $szenvedely_drog_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Szerencsejáték</td>
            <td width="224">
                <select name="szenvedely_szerencsejatek" size="1">
                    <option <?= $szenvedely_szerencsejatek_na; ?> value="n/a">-</option>
                    <option <?= $szenvedely_szerencsejatek_igen; ?> value="igen">IGEN</option>
                    <option <?= $szenvedely_szerencsejatek_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Kávé</td>
            <td width="224">
                <select name="szenvedely_kave" size="1">
                    <option <?= $szenvedely_kave_na; ?> value="n/a">-</option>
                    <option <?= $szenvedely_kave_igen; ?> value="igen">IGEN</option>
                    <option <?= $szenvedely_kave_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Cigaretta</td>
            <td width="224">
                <select name="szenvedely_cigaretta" size="1">
                    <option <?= $szenvedely_cigaretta_na; ?> value="n/a">-</option>
                    <option <?= $szenvedely_cigaretta_igen; ?> value="igen">IGEN</option>
                    <option <?= $szenvedely_cigaretta_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Milyen az ismerettségi köre?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="4" width="475"><b> </b></td>
        <td width="187">Széles</td>
            <td width="224">
                <select name="ismerettseg_szeles" size="1">
                    <option <?= $ismerettseg_szeles_na; ?> value="n/a">-</option>
                    <option <?= $ismerettseg_szeles_igen; ?> value="igen">IGEN</option>
                    <option <?= $ismerettseg_szeles_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Kevésbé széles</td>
            <td width="224">
                <select name="ismerettseg_kevesbe" size="1">
                    <option <?= $ismerettseg_kevesbe_na; ?> value="n/a">-</option>
                    <option <?= $ismerettseg_kevesbe_igen; ?> value="igen">IGEN</option>
                    <option <?= $ismerettseg_kevesbe_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nincs</td>
            <td width="224">
                <select name="ismerettseg_nincs" size="1">
                    <option <?= $ismerettseg_nincs_na; ?> value="n/a">-</option>
                    <option <?= $ismerettseg_nincs_igen; ?> value="igen">IGEN</option>
                    <option <?= $ismerettseg_nincs_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187"> </td>
            <td width="224">             </td>
        </tr>
        <tr>
        <td width="475"><b>Tudnak segíteni az elhelyezkedésben?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="tudnak_segiteni" size="1">
                    <option <?= $tudnak_segiteni_na; ?> value="n/a">-</option>
                    <option <?= $tudnak_segiteni_igen; ?> value="igen">IGEN</option>
                    <option <?= $tudnak_segiteni_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Mikor volt legutoljára állásinterj&uacute;n?</b></td>
        <td width="187"> </td>
            <td width="224">
                 
            </td>
        </tr>
        <tr>
            <td rowspan="5" width="475"><b> </b></td>
        <td width="187">A héten</td>
            <td width="224">
                <select name="utoljara_allasinterju_heten" size="1">
                    <option <?= $utoljara_allasinterju_heten_na; ?> value="n/a">-</option>
                    <option <?= $utoljara_allasinterju_heten_igen; ?> value="igen">IGEN</option>
                    <option <?= $utoljara_allasinterju_heten_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">1-4 hete</td>
            <td width="224">
                <select name="utoljara_allasinterju_14" size="1">
                    <option <?= $utoljara_allasinterju_14_na; ?> value="n/a">-</option>
                    <option <?= $utoljara_allasinterju_14_igen; ?> value="igen">IGEN</option>
                    <option <?= $utoljara_allasinterju_14_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">2-6 hónapja</td>
            <td width="224">
                <select name="utoljara_allasinterju_26" size="1">
                    <option <?= $utoljara_allasinterju_26_na; ?> value="n/a">-</option>
                    <option <?= $utoljara_allasinterju_26_igen; ?> value="igen">IGEN</option>
                    <option <?= $utoljara_allasinterju_26_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">7-12 hónapja</td>
            <td width="224">
                <select name="utoljara_allasinterju_712" size="1">
                    <option <?= $utoljara_allasinterju_712_na; ?> value="n/a">-</option>
                    <option <?= $utoljara_allasinterju_712_igen; ?> value="igen">IGEN</option>
                    <option <?= $utoljara_allasinterju_712_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">1 évnél régebben</td>
            <td width="224">
                <select name="utoljara_allasinterju_1" size="1">
                    <option <?= $utoljara_allasinterju_1_na; ?> value="n/a">-</option>
                    <option <?= $utoljara_allasinterju_1_igen; ?> value="igen">IGEN</option>
                    <option <?= $utoljara_allasinterju_1_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Milyen tapasztalatai vannak ezzel kapcsolatban?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="5" width="475"><b> </b></td>
        <td width="187">Nagyon jó</td>
            <td width="224">
                <select name="interju_tapasztalat_nagyonjo" size="1">
                    <option <?= $interju_tapasztalat_nagyonjo_na; ?> value="n/a">-</option>
                    <option <?= $interju_tapasztalat_nagyonjo_igen; ?> value="igen">IGEN</option>
                    <option <?= $interju_tapasztalat_nagyonjo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Inkább jó</td>
            <td width="224">
                <select name="interju_tapasztalat_inkabbjo" size="1">
                    <option <?= $interju_tapasztalat_inkabbjo_na; ?> value="n/a">-</option>
                    <option <?= $interju_tapasztalat_inkabbjo_igen; ?> value="igen">IGEN</option>
                    <option <?= $interju_tapasztalat_inkabbjo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Inkább rossz</td>
            <td width="224">
                <select name="interju_tapasztalat_inkabbrossz" size="1">
                    <option <?= $interju_tapasztalat_inkabbrossz_na; ?> value="n/a">-</option>
                    <option <?= $interju_tapasztalat_inkabbrossz_igen; ?> value="igen">IGEN</option>
                    <option <?= $interju_tapasztalat_inkabbrossz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nagyon rossz</td>
            <td width="224">
                <select name="interju_tapasztalat_nagyonrossz" size="1">
                    <option <?= $interju_tapasztalat_nagyonrossz_na; ?> value="n/a">-</option>
                    <option <?= $interju_tapasztalat_nagyonrossz_igen; ?> value="igen">IGEN</option>
                    <option <?= $interju_tapasztalat_nagyonrossz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
            <td colspan="2" width="415">
                <textarea name="interju_tapasztalat_szoveg" rows="3"><?= trim($szuk['interju_tapasztalat_szoveg']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Korábbi munkahelyén be volt jelentve?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="bejelentve" size="1">
                    <option <?= $bejelentve_na; ?> value="n/a">-</option>
                    <option <?= $bejelentve_igen; ?> value="igen">IGEN</option>
                    <option <?= $bejelentve_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Részt vett munkaerõ-kölcsönzésben?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="13" width="475"><b> </b></td>
        <td width="187">Prohuman</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_prohuman" size="1">
                    <option <?= $munkaero_kolcsonzes_prohuman_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_prohuman_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_prohuman_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Get Work</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_getwork" size="1">
                    <option <?= $munkaero_kolcsonzes_getwork_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_getwork_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_getwork_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Man at Work</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_manatwork" size="1">
                    <option <?= $munkaero_kolcsonzes_manatwork_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_manatwork_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_manatwork_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Humanlabor</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_humanlabor" size="1">
                    <option <?= $munkaero_kolcsonzes_humanlabor_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_humanlabor_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_humanlabor_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Grafton</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_grafton" size="1">
                    <option <?= $munkaero_kolcsonzes_grafton_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_grafton_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_grafton_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Pannonwork</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_pannonwork" size="1">
                    <option <?= $munkaero_kolcsonzes_pannonwork_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_pannonwork_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_pannonwork_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Trenkwalder</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_trenkwalder" size="1">
                    <option <?= $munkaero_kolcsonzes_trenkwalder_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_trenkwalder_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_trenkwalder_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">THR</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_thr" size="1">
                    <option <?= $munkaero_kolcsonzes_thr_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_thr_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_thr_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Innos Kft</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_innos" size="1">
                    <option <?= $munkaero_kolcsonzes_innos_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_innos_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_innos_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">HRCV</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_hrcv" size="1">
                    <option <?= $munkaero_kolcsonzes_hrcv_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_hrcv_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_hrcv_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">WH Consulting</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_wh" size="1">
                    <option <?= $munkaero_kolcsonzes_wh_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_wh_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_wh_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Humber Welt</td>
            <td width="224">
                <select name="munkaero_kolcsonzes_humber" size="1">
                    <option <?= $munkaero_kolcsonzes_humber_na; ?> value="n/a">-</option>
                    <option <?= $munkaero_kolcsonzes_humber_igen; ?> value="igen">IGEN</option>
                    <option <?= $munkaero_kolcsonzes_humber_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Egyéb</td>
            <td width="224">
                <textarea name="munkaero_kolcsonzes_egyeb" rows="3"><?= trim($szuk['munkaero_kolcsonzes_egyeb']) ?></textarea>
            </td>
        </tr>
    
        <tr>
        <td width="475"><b>Volt már közfoglalkoztatott?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="kozfoglalkoztatott" size="1">
                    <option <?= $kozfoglalkoztatott_na; ?> value="n/a">-</option>
                    <option <?= $kozfoglalkoztatott_igen; ?> value="igen">IGEN</option>
                    <option <?= $kozfoglalkoztatott_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Milyen munkakörben alkalmazták?</b></td>
        <td width="187"> </td>
            <td width="224">
                <textarea name="kozfog_mukakor" rows="3"><?= trim($szuk['kozfog_mukakor']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Hallott az önkéntes munkavégzésrõl?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="hallott_onkentes" size="1">
                    <option <?= $hallott_onkentes_na; ?> value="n/a">-</option>
                    <option <?= $hallott_onkentes_igen; ?> value="igen">IGEN</option>
                    <option <?= $hallott_onkentes_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Vállalna önkéntes munkát?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="vallalna_onkentes" size="1">
                    <option <?= $vallalna_onkentes_na; ?> value="n/a">-</option>
                    <option <?= $vallalna_onkentes_igen; ?> value="igen">IGEN</option>
                    <option <?= $vallalna_onkentes_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Milyen jellegû munkát végezne szívesen?</b></td>
            <td width="187">
                 
            </td>
            <td width="224">
                <textarea name="milyen_jellegu_munka" rows="3"><?= trim($szuk['milyen_jellegu_munka']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Mi akadályozza legjobban az álláskeresésben? </b></td>
        <td width="187"> </td>
            <td width="224">
                <textarea name="mi_akadalyozza" rows="3"><?= trim($szuk['mi_akadalyozza']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Mi segítené legjobban az álláskeresésben? </b></td>
        <td width="187"> </td>
            <td width="224">
                <textarea name="mi_segitene" rows="3"><?= trim($szuk['mi_segitene']) ?></textarea>
            </td>
        </tr>
    <tr>
            <thead><td colspan="3" width="894">
                <p align="center"><b>ISKOLAI VÉGZETTSÉGGEL KAPCSOLATBAN</b>
            </thead></td>
    </tr>
        <tr>
        <td width="475"><b>Tanfolyamon, munkahelyi képzésen részt vett-e?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="tanfolyam_kepzes" size="1">
                    <option <?= $tanfolyam_kepzes_na; ?> value="n/a">-</option>
                    <option <?= $tanfolyam_kepzes_igen; ?> value="igen">IGEN</option>
                    <option <?= $tanfolyam_kepzes_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Mikor?</b></td>
        <td width="187"> </td>
            <td width="224">
                <textarea name="tanfolyam_kepzes_mikor" rows="3"><?= trim($szuk['tanfolyam_kepzes_mikor']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Tanulna, ha lenne rá lehetõsége? </b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="tanulna" size="1">
                    <option <?= $tanulna_na; ?> value="n/a">-</option>
                    <option <?= $tanulna_igen; ?> value="igen">IGEN</option>
                    <option <?= $tanulna_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Mit tanulna?</b></td>
        <td width="187"> </td>
            <td width="224">
                <textarea name="mit_tanulna" rows="3"><?= trim($szuk['mit_tanulna']) ?></textarea>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Nyelvtudása van?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="nyelvtudas" size="1">
                    <option <?= $nyelvtudas_na; ?> value="n/a">-</option>
                    <option <?= $nyelvtudas_igen; ?> value="igen">IGEN</option>
                    <option <?= $nyelvtudas_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Milyen nyelven beszél? </b></td>
        <td width="187"> </td>
            <td width="224">
                 
            </td>
        </tr>
        <tr>
            <td rowspan="11" width="475"><b> </b></td>
        <td width="187">Angol</td>
            <td width="224">
                <select name="milyen_nyelv_angol" size="1">
                    <option <?= $milyen_nyelv_angol_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_angol_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_angol_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Német</td>
            <td width="224">
                <select name="milyen_nyelv_nemet" size="1">
                    <option <?= $milyen_nyelv_nemet_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_nemet_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_nemet_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Orosz</td>
            <td width="224">
                <select name="milyen_nyelv_orosz" size="1">
                    <option <?= $milyen_nyelv_orosz_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_orosz_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_orosz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Francia</td>
            <td width="224">
                <select name="milyen_nyelv_francia" size="1">
                    <option <?= $milyen_nyelv_francia_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_francia_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_francia_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Olasz</td>
            <td width="224">
                <select name="milyen_nyelv_olasz" size="1">
                    <option <?= $milyen_nyelv_olasz_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_olasz_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_olasz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Szlovák</td>
            <td width="224">
                <select name="milyen_nyelv_szlovak" size="1">
                    <option <?= $milyen_nyelv_szlovak_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_szlovak_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_szlovak_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Szerb</td>
            <td width="224">
                <select name="milyen_nyelv_szerb" size="1">
                    <option <?= $milyen_nyelv_szerb_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_szerb_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_szerb_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Cseh</td>
            <td width="224">
                <select name="milyen_nyelv_cseh" size="1">
                    <option <?= $milyen_nyelv_cseh_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_cseh_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_cseh_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Román</td>
            <td width="224">
                <select name="milyen_nyelv_roman" size="1">
                    <option <?= $milyen_nyelv_roman_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_roman_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_roman_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Cigány</td>
            <td width="224">
                <select name="milyen_nyelv_cigany" size="1">
                    <option <?= $milyen_nyelv_cigany_na; ?> value="n/a">-</option>
                    <option <?= $milyen_nyelv_cigany_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_nyelv_cigany_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Egyéb</td>
            <td width="224">
                <textarea name="milyen_nyelv_egyeb" rows="3"><?= trim($szuk['milyen_nyelv_egyeb']) ?></textarea>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Nyelvtudás szintje?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="7" width="475"><b> </b></td>
        <td width="187">Alapszintû</td>
            <td width="224">
                <select name="nyelvtudas_szintje_alap" size="1">
                    <option <?= $nyelvtudas_szintje_alap_na; ?> value="n/a">-</option>
                    <option <?= $nyelvtudas_szintje_alap_igen; ?> value="igen">IGEN</option>
                    <option <?= $nyelvtudas_szintje_alap_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Alapfok&uacute; - nyelvvizsgával</td>
            <td width="224">
                <select name="nyelvtudas_szintje_alapfok" size="1">
                    <option <?= $nyelvtudas_szintje_alapfok_na; ?> value="n/a">-</option>
                    <option <?= $nyelvtudas_szintje_alapfok_igen; ?> value="igen">IGEN</option>
                    <option <?= $nyelvtudas_szintje_alapfok_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Társalgási</td>
            <td width="224">
                <select name="nyelvtudas_szintje_tars" size="1">
                    <option <?= $nyelvtudas_szintje_tars_na; ?> value="n/a">-</option>
                    <option <?= $nyelvtudas_szintje_tars_igen; ?> value="igen">IGEN</option>
                    <option <?= $nyelvtudas_szintje_tars_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Középfok&uacute; - nyelvvizsgával</td>
            <td width="224">
                <select name="nyelvtudas_szintje_kozep" size="1">
                    <option <?= $nyelvtudas_szintje_kozep_na; ?> value="n/a">-</option>
                    <option <?= $nyelvtudas_szintje_kozep_igen; ?> value="igen">IGEN</option>
                    <option <?= $nyelvtudas_szintje_kozep_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Tárgyalási</td>
            <td width="224">
                <select name="nyelvtudas_szintje_targyalasi" size="1">
                    <option <?= $nyelvtudas_szintje_targyalasi_na; ?> value="n/a">-</option>
                    <option <?= $nyelvtudas_szintje_targyalasi_igen; ?> value="igen">IGEN</option>
                    <option <?= $nyelvtudas_szintje_targyalasi_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Felsõfok&uacute; - nyelvvizsgával</td>
            <td width="224">
                <select name="nyelvtudas_szintje_felso" size="1">
                    <option <?= $nyelvtudas_szintje_felso_na; ?> value="n/a">-</option>
                    <option <?= $nyelvtudas_szintje_felso_igen; ?> value="igen">IGEN</option>
                    <option <?= $nyelvtudas_szintje_felso_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Anyanyelvi</td>
            <td width="224">
                <select name="nyelvtudas_szintje_anyanyelv" size="1">
                    <option <?= $nyelvtudas_szintje_anyanyelv_na; ?> value="n/a">-</option>
                    <option <?= $nyelvtudas_szintje_anyanyelv_igen; ?> value="igen">IGEN</option>
                    <option <?= $nyelvtudas_szintje_anyanyelv_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Jogosítvány?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="12" width="475"><b> </b></td>
        <td width="187">A</td>
            <td width="224">
                <select name="jogositvany_a" size="1">
                    <option <?= $jogositvany_a_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_a_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_a_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">A korlátozott</td>
            <td width="224">
                <select name="jogositvany_akorl" size="1">
                   <option <?= $jogositvany_akorl_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_akorl_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_akorl_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">A1</td>
            <td width="224">
                <select name="jogositvany_a1" size="1">
                    <option <?= $jogositvany_a1_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_a1_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_a1_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">B</td>
            <td width="224">
                <select name="jogositvany_b" size="1">
                    <option <?= $jogositvany_b_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_b_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_b_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">C</td>
            <td width="224">
                <select name="jogositvany_c" size="1">
                    <option <?= $jogositvany_c_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_c_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_c_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">C1</td>
            <td width="224">
                <select name="jogositvany_c1" size="1">
                    <option <?= $jogositvany_c1_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_c1_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_c1_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">D</td>
            <td width="224">
                <select name="jogositvany_d" size="1">
                    <option <?= $jogositvany_d_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_d_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_d_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">D1</td>
            <td width="224">
                <select name="jogositvany_d1" size="1">
                    <option <?= $jogositvany_d1_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_d1_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_d1_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">E</td>
            <td width="224">
                <select name="jogositvany_e" size="1">
                    <option <?= $jogositvany_e_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_e_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_e_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">PÁV1</td>
            <td width="224">
                <select name="jogositvany_pav1" size="1">
                    <option <?= $jogositvany_pav1_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_pav1_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_pav1_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">PÁV2</td>
            <td width="224">
                <select name="jogositvany_pav2" size="1">
                    <option <?= $jogositvany_pav2_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_pav2_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_pav2_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Nincs</td>
            <td width="224">
                <select name="jogositvany_nincs" size="1">
                    <option <?= $jogositvany_nincs_na; ?> value="n/a">-</option>
                    <option <?= $jogositvany_nincs_igen; ?> value="igen">IGEN</option>
                    <option <?= $jogositvany_nincs_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Tudja használni a számítógépet?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="tudja_hasznalni_pc" size="1">
                    <option <?= $tudja_hasznalni_pc_na; ?> value="n/a">-</option>
                    <option <?= $tudja_hasznalni_pc_igen; ?> value="igen">IGEN</option>
                    <option <?= $tudja_hasznalni_pc_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Milyen a számítógépes ismerete?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="4" width="475"><b> </b></td>
        <td width="187">Alapszintû</td>
            <td width="224">
                <select name="pc_ismeret_alap" size="1">
                    <option <?= $pc_ismeret_alap_na; ?> value="n/a">-</option>
                    <option <?= $pc_ismeret_alap_igen; ?> value="igen">IGEN</option>
                    <option <?= $pc_ismeret_alap_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Felhasználói szintû</td>
            <td width="224">
                <select name="pc_ismeret_felh" size="1">
                    <option <?= $pc_ismeret_felh_na; ?> value="n/a">-</option>
                    <option <?= $pc_ismeret_felh_igen; ?> value="igen">IGEN</option>
                    <option <?= $pc_ismeret_felh_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Haladó szintû</td>
            <td width="224">
                <select name="pc_ismeret_halado" size="1">
                    <option <?= $pc_ismeret_halado_na; ?> value="n/a">-</option>
                    <option <?= $pc_ismeret_halado_igen; ?> value="igen">IGEN</option>
                    <option <?= $pc_ismeret_halado_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Vizsgával rendelkezik</td>
            <td width="224">
                <select name="pc_ismeret_vizsga" size="1">
                    <option <?= $pc_ismeret_vizsga_na; ?> value="n/a">-</option>
                    <option <?= $pc_ismeret_vizsga_igen; ?> value="igen">IGEN</option>
                    <option <?= $pc_ismeret_vizsga_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
        <td width="475"><b>Milyen alkalmazásokat tud használni?</b></td>
        <td width="187"> </td>
        <td width="224"> </td>
    </tr>
        <tr>
            <td rowspan="4" width="475"><b> </b></td>
        <td width="187">Word</td>
            <td width="224">
                <select name="milyen_progr_word" size="1">
                    <option <?= $milyen_progr_word_na; ?> value="n/a">-</option>
                    <option <?= $milyen_progr_word_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_progr_word_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Excel</td>
            <td width="224">
                <select name="milyen_progr_excel" size="1">
                    <option <?= $milyen_progr_excel_na; ?> value="n/a">-</option>
                    <option <?= $milyen_progr_excel_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_progr_excel_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Internet</td>
            <td width="224">
                <select name="milyen_progr_internet" size="1">
                    <option <?= $milyen_progr_internet_na; ?> value="n/a">-</option>
                    <option <?= $milyen_progr_internet_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_progr_internet_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="187">Levelezõrendszerek</td>
            <td width="224">
                <select name="milyen_progr_levelezo" size="1">
                    <option <?= $milyen_progr_levelezo_na; ?> value="n/a">-</option>
                    <option <?= $milyen_progr_levelezo_igen; ?> value="igen">IGEN</option>
                    <option <?= $milyen_progr_levelezo_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
    <tr>
            <thead><td colspan="3" width="894">
                <p align="center"><b>SZÜKSÉGLETEK FELMÉRÉSE</b>
            </thead></td>
    </tr>
        <tr>
        <td width="475"><b>Tud önállóan önéletrajzot írni?</b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="onallo_oneletrajz" size="1">
                    <option <?= $onallo_oneletrajz_na; ?> value="n/a">-</option>
                    <option <?= $onallo_oneletrajz_igen; ?> value="igen">IGEN</option>
                    <option <?= $onallo_oneletrajz_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Hallott-e már a különbözõ álláskeresési technikákról? </b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="allaskeresesi_technikak" size="1">
                    <option <?= $allaskeresesi_technikak_na; ?> value="n/a">-</option>
                    <option <?= $allaskeresesi_technikak_igen; ?> value="igen">IGEN</option>
                    <option <?= $allaskeresesi_technikak_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Részt venne-e egy állásinterj&uacute;ra való felkészítõn? </b></td>
        <td width="187"> </td>
            <td width="224">
                <select name="interju_felkeszito" size="1">
                    <option <?= $interju_felkeszito_na; ?> value="n/a">-</option>
                    <option <?= $interju_felkeszito_igen; ?> value="igen">IGEN</option>
                    <option <?= $interju_felkeszito_nem; ?> value="nem">NEM</option>
</select>
            </td>
        </tr>
        <tr>
        <td width="475"><b>Milyen segítséget vár el az Utcai Szociális Segítõk Egyesületétõl?</b></td>
            <td width="561" colspan="2">
                <p align="center">                <textarea name="mit_var_el" rows="3" cols="50"><?= trim($szuk['mit_var_el']) ?></textarea>
</p>
            </td>
        </tr>
        <tr>
            <thead><td colspan="3" width="894"> </td></thead>
        </tr>
        <tr>
            <td colspan="2" width="666">
                <b>Esetfelelõs szakember:</b>
            </td>
            <td width="224">
                <input type="text" name="esetfelelos" size="30" readonly value="<?= $_SESSION['felhasznalonev']?>">  
            </td>
        </tr>
    <tr>
           <td colspan="3" style="background-color:rgb(246,228,211);" width="894">
                <p align="center"><input name="agreecheck" type="checkbox" onclick="agreesubmit(this)"><b>A fenti adatok az Ügyfél elmondása szerint a valóságnak megfelelnek.</b>
            </td>
    </tr>
        <tr>
            <td colspan="3" width="894">
                <p align="center"><input type="submit" name="form_submit" value="Adatfelvitel" disabled>  <a href="<?= $_SERVER['HTTP_REFERER']; ?>">Mégse</a>
            </td>
        </tr>
    </tr>
</table>
</form>