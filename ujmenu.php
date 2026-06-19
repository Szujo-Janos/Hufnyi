<? if ($_SESSION['szint']>8) {  ?>
<ul class="dropdown dropdown-horizontal">

					<li><a class="icon-mail"><b>  Üzenetek</b></a>
								
								<ul>
										<li><a class='icon-inbox-3' href='<?= $baseurl; ?>/pm_inbox.php'>  Bejövõ üzenet</a></li>
										<li><a class='icon-export-2' href='<?= $baseurl; ?>/pm_sent.php'>  Kimenõ üzenet</a></li>
										<li><a class='icon-pencil-5' href='<?= $baseurl; ?>/pm_compose.php'>  Új üzenet írása</a></li>
								</ul>
					</li>
					
					<li><a class="icon-user-add" href='<?= $baseurl; ?>/uj.php' class="dir"><b>  Új ügyfél felvitele</b></a></li>
					
					<li><a class="icon-user-1"><b>  Ügyfelek rendezése</b></a>			
								<ul>
		        					<li><a class="icon-location" href=""><b>  Elérhetõség szerint</b></a>
										<ul>
											<li><a class="icon-compass-5" href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&tatabanya_1'>  Tatabányai ügyfelek 1</a></li>
											<li><a class="icon-compass-5" href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&tatabanya_2'>  Tatabányai ügyfelek 2</a></li>
											<li><a class="icon-compass-5" href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&tata'>  Tatai ügyfelek</a></li>
											<li><a class="icon-compass-5" href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&oroszlany'>  Oroszlányi ügyfelek</a></li>
											<li><a class="icon-compass-5" href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&komarom'>  Komáromi ügyfelek</a></li>
		        						</ul>
									<li><a class="icon-database-2" href=""><b>  Személyes adatok szerint</b></a>
										<ul>
											<li><a class='icon-sort-name-down' href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&rendezes=vezeteknev&sortby=desc'>  Ügyfélnév alapján</a></li>
											<li><a class='icon-sort-name-up' href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&rendezes=vezeteknev&sortby=asc'>  Ügyfélnév alapján</a></li>
											<li><a class='icon-sort-name-down' href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&rendezes=anyja_vezeteknev&sortby=desc'>  Anyja neve alapján</a></li>
											<li><a class='icon-sort-name-up' href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&rendezes=anyja_vezeteknev&sortby=asc'>  Anyja neve alapján</a></li>
											<li><a class='icon-sort-name-down' href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&rendezes=tajszam&sortby=desc'>  TAJ azonosító alapján</a></li>
											<li><a class='icon-sort-name-up' href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&rendezes=tajszam&sortby=asc'>  TAJ azonosító alapján</a></li>
											<li><a class='icon-sort-name-down' href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&rendezes=miota_hajlektalan&sortby=desc'>  Mióta hajléktalan alapján</a></li>
											<li><a class='icon-sort-name-up' href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&rendezes=miota_hajlektalan&sortby=asc'>  Mióta hajléktalan alapján</a></li>
		        						</ul>
									<li><a class="icon-map" href=""><b>  Tartózkodás szerint</b></a>
										<ul>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&atmeneti'>Átmeneti szálló</a></li>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&ejjeli'>Éjjeli menedékhely</a></li>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&utca'>Utca</a></li>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&kiskert'>Kiskert</a></li>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&lakas'>Albérlet</a></li>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&borton'>Börtön</a></li>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&elhunyt'>Elhunyt</a></li>
		        						</ul>
									<li><a href=""><b>Nemek szerint</b></a>
										<ul>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&no'>Nõi ügyfelek</a></li>
											<li><a href='<?= $baseurl; ?>/index.php?adatbazis=<?= $_get['adatbazis']; ?>&ferfi'>Férfi ügyfelek</a></li>
		        						</ul>
								</ul>
					<li><a class="dir"><b>Egyéb opciók</b></a>
		        			<ul>
		        				<li><a href='<?= $baseurl; ?>/terkep.php'>Szociális térkép</a></li>
								<li><a href='<?= $baseurl; ?>/ugyfellista.php'>Ügyféllista</a>
							<ul>
								<li><a href='<?= $baseurl; ?>/ugyfellista_fenykep.php'>Fényképes lista</a></li>
		        						</ul>
								</li>
							 	<li><a href='<?= $baseurl; ?>/beallitasok.php'>Rendszer beállítások</a></li>
							 	<li><a href='<?= $baseurl; ?>/adomany.php'>Raktárkészlet nyilvántartás</a></li>
							 </ul>
					<li><a class="dir"><b>Kimutatások</b></a>
		        			<ul>
		        			 	<li><a href='<?= $baseurl; ?>/nrszh.php'><img align='absmiddle' src='kepek/info1.png'> NRSZH negyedéveshez</a></li>
            <li><a href='<?= $baseurl; ?>/szuksegletfelmeres_kimutatas.php'>Szükségletfelmérés</a></li>
            <li><a href='<?= $baseurl; ?>/vau.php'>Tartózkodás szerinti kimutatás</a></li>
		        			 	<li><a href='<?= $baseurl; ?>/ksh.php'>KSH statisztika</a></li>
		        			 	<li><a href='<?= $baseurl; ?>/kimutatas_szolgaltatas.php'>Szolgáltatási grafikon</a></li>
		        			 	<li><a href='<?= $baseurl; ?>/igenybevetel_lista.php'>Igénybevétel kimutatás</a></li>
							 	<li><a href='<?= $baseurl; ?>/kimutatas_tea.php'>Teajárat kimutatás</a></li>
							 	<li><a href='<?= $baseurl; ?>/kimutatas_felhasznalo.php'>Dolgozói aktivitás</a></li>
								<li><a href='<?= $baseurl; ?>/esetkezeles_szama.php'>Esetkezelés kimutatás</a></li>
							</ul>
					<li><a class="dir"><b>Személyes menü</b></a>
		        			<ul>
		        			 	<li><a href=''>Adatok frissítése</a></li>
		        			 	<li><a href='<?= $baseurl; ?>/kilepes.php'>Kilépés </a></li>
		        			</ul>
					</li>
</ul>
<? } ?>