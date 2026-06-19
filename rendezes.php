<script type="text/javascript" src="js/jquery.idTabs.min.js"></script>
<p align="center"><b><font size="2">Ügyféllista rendezése</font></b><font size="2"></font></p>
<div class="usual">
    <ul class="idTabs">
        <table id="pattern-style-b" align="center" width="100%">
            <tr height="100%">
                <td width="40%">
                    <li><a href="#telepules"><b><font size="2">Elérés szerint</font></b></a><font size="2"></font><b></b></li>
                    <li><a href="#szemelyes"><b><font size="2">Személyes adatok alapján</font></b></a><font size="2"></font><b></b></li>
                    <li><a href="#lakhatas"><b><font size="2">Lakhatás szempontjából</font></b></a><font size="2"></font><b></b></li>
                    <li><a href="#nem"><b><font size="2">Nemek szerint</font></b></a><font size="2"></font><b></b></li>
                    <li><a href="#szakember"><b><font size="2">Alapállapot</font></b></a><font size="2"></font></li>
</td>
                <td width="60%">
                    <div id="telepules"><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&tatabanya_1"><font size="2">Tatabányai ügyfelek 1</font></a><font size="2"><br>
</font>        			<a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&tatabanya_2"><font size="2">Tatabányai ügyfelek 2</font></a><font size="2"><br>
            		</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&tata"><font size="2">Tatai ügyfelek</font></a><font size="2"><br>
        			</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&oroszlany"><font size="2">Oroszlányi ügyfelek</font></a><font size="2"><br>
        			</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&komarom"><font size="2">Komáromi ügyfelek</font></a><font size="2"></font>
                    </div>
                    <div id="szemelyes"><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&rendezes=vezeteknev&sortby=desc"><font size="2">Rendezés ügyfélnév alapján csökkenõ sorrendben</font></a><font size="2"><br>
        			</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&rendezes=vezeteknev&ortby=asc"><font size="2">Rendezés ügyfélnév alapján növekvõ sorrendben</font></a><font size="2"><br>
        			</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&rendezes=anyja_vezeteknev&sortby=desc"><font size="2">Rendezés anyjaneve alapján csökkenõ sorrendben</font></a><font size="2"><br>
        			</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&rendezes=anyja_vezeteknev&sortby=asc"><font size="2">Rendezés anyjaneve alapján növekvõ sorrendben</font></a><font size="2"><br>
        			</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&rendezes=tajszam&sortby=asc"><font size="2">Rendezés tajszám alapján növekvõ sorrendben</font></a><font size="2"><br>
        			</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&rendezes=tajszam&sortby=desc"><font size="2">Rendezés tajszám alapján csökkenõ sorrendben</font></a><font size="2"><br>
        			</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&rendezes=miota_hajlektalan&sortby=asc"><font size="2">Rendezés mióta hajléktalan alapján csökkenõ sorrendben</font></a><font size="2"><br>
</font>            <a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&rendezes=miota_hajlektalan&sortby=desc"><font size="2">Rendezés mióta hajléktalan alapján növekvõ sorrendben</font></a><font size="2"></font>
                    </div>
                    <div id="lakhatas">	<a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&atmeneti"><font size="2">Átmenetis ügyfelek</font></a><font size="2"><br>
					</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&ejjeli"><font size="2">Fapados ügyfelek</font></a><font size="2"><br>
					</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&kiskert"><font size="2">Kiskertes ügyfelek</font></a><font size="2"><br>
					</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&lakas"><font size="2">Albérletes ügyfelek</font></a><font size="2"><br>
					</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&borton"><font size="2">Börtönben lévõ ügyfelek</font></a><font size="2"><br>
					</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&utca"><font size="2">Utcás ügyfelek</font></a><font size="2"><br>
					</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&elhunyt"><font size="2">Elhunyt ügyfelek</font></a><font size="2"> </font></div>
                    <div id="nem">	<a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&no"><font size="2">Csak nõi ügyfelek</font></a><font size="2"><br>
				</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&ferfi"><font size="2">Csak férfi ügyfelek</font></a><font size="2"></font>
                    </div>
                    <div id="szakember">	<a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&sajat"><font size="2">Csak a saját ügyfelek listázása</font></a><font size="2"><br>
        				</font><a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>"><font size="2">Összes ügyfél listázása</font></a></div>
                </td>
            </tr>
        </table>
</div>