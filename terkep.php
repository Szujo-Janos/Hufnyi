<?
require("auth.php");
include("kapcsolat.php");
require("inc.php");
echo $header;
echo $bar;

?>
<iframe src="https://www.MapFab.com/html/embedded/CYc" width="100%" height="500" style="margin:0;padding:0;border:0;overflow:hidden;"></iframe></p>
<?
if ($_SESSION['szint']==9) { ?>
<a href="https://www.MapFab.com/editor/da33188b-9b52-4664-8ff6-52bdfb8d73b5" target="_blank" title="Szoctérkép szerkesztése" style="display:inline;color:red;text-decoration:underline;">Szerkeszt</a>
<?
}
print "<p><a href='https://www.MapFab.com/map/CYc/Szoci%C3%A1lis-t%C3%A9rk%C3%A9p' target='_blank'>A ide kattintva megtekintheted nagyobb nézetben.</a></p>";
print "<p><a href='https://www.mapfab.com/rest/geodata/map/ge/CYc/Szoci%C3%A1lis-t%C3%A9rk%C3%A9p[Created%20with%20MapFab.com].kmz' target='_blank'>KMZ fájl letöltése Google Earth programhoz.</a></p>";
print "<h3>Szükség van:</h3><ul>";
print "<li>az aktuális útvonalra;</li>";
print "<li>az esetleges terven kívüli útvonalra;</li>";
print "<li>az ellátottak leggyakoribb tartózkodási helyére ( ha ezt nem lehet pontosan meghatározni, akkor egy kört rajzoljatok, amin belül megtalálható );</li>";
print "<li>az ellátottak számára, egészségi állapotára, lakhely minõségére minél részletesebb bontásban ( hüfnyi azonosító, nem, kor, komfort, stb. );</li>";
print "<li>fellelhetõ, igénybe vehetõ intézményekre ( ha ezt nem lehet pontosan meghatározni, akkor egy kört rajzoljatok, amin belül megtalálható );</li>";
print "<li>bármilyen megjegyzésre ( adott területre );</li>";
print "<li>\"fertõzött\" helyekre ( ha ezt nem lehet pontosan meghatározni, akkor egy kört rajzoljatok, amin belül megtalálható )</li>";
print "</ul>";
print "Ha legalább ezeket az infókat eljuttatjátok hozzánk, mi megcsináljuk a térképet. Nyomtassatok ki a gugli maps-ból egy aktuális térképet és azt tele firkálhatjátok. Mindenhol kell megjegyzés is!";
include("footer.php");
?>