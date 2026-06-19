<?
if (($_GET[adatbazis]) == 1) {
    $csere = "teajarat";
	$szolg = "Teajárat";
	$reszletek = "teajarat-tablazat.php";
} elseif (($_GET[adatbazis]) == 2) {
    $csere = "ugyfelfogadas";
	$szolg = "Ügyfélfogadás";
	$reszletek = "teajarat-tablazat.php";
} elseif (($_GET[adatbazis]) == 3) {
    $csere = "nappali_melegedo";
	$szolg = "Nappali melegedõ";
	$reszletek = "nappali-tablazat.php";
} elseif (($_GET[adatbazis]) == 4) {
    $csere = "idoszakos";
	$szolg = "Idõszakos";
	$reszletek = "idoszakos-tablazat.php";
} elseif (($_GET[adatbazis]) == 5) {
    $csere = "gondozo_1";
	$szolg = "Utcai szociális munka szolgálat 1";
	$reszletek = "gondozo-1-tablazat.php";
} elseif (($_GET[adatbazis]) == 6) {
    $csere = "gondozo_2";
	$szolg = "Utcai szociális munka szolgálat 2";
	$reszletek = "gondozo-2-tablazat.php";
} elseif (($_GET[adatbazis]) == 7) {
    $csere = "gondozo_3";
	$harmas = 'AND nap ='.$code;
	$szolg = "Utcai szociális munka szolgálat 3";
	$reszletek = "gondozo-3-tablazat.php";
} elseif (($_GET[adatbazis]) == 8) {
    $csere = "teajarat_2";
	$szolg = "Teajárat 2";
	$reszletek = "gondozo-4-tablazat.php";
} elseif (($_GET[adatbazis]) == 9) {
    $csere = "munkaugy";
	$szolg = "Munkavállalási tanácsadás";
	$reszletek = "gondozo-4-tablazat.php";
} elseif (($_GET[adatbazis]) == 10) {
    $csere = "krizisugyelet";
	$szolg = "Krízisügyelet";
	$reszletek = "gondozo-4-tablazat.php";
}

?>