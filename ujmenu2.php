<div align= "center" class="dropdown">
  <button class="btn dropdown-toggle sr-only" type="button" id="dropdownMenu1" data-toggle="dropdown"><?= $_SESSION['felhasznalonev']; ?><span class="caret"></span></button>
  <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
  	<li role="presentation"><a role="menuitem" tabindex="-1" href="index.php">Kezdõoldal</a></li>
    <li role="presentation"><a role="menuitem" tabindex="-1" href="uj.php">Új ügyfél felvitele</a></li>
	<li role="presentation" class="disabled"><a role="menuitem" tabindex="-1" href="pm_inbox.php">Üzenetek</a></li>
    <li role="presentation"><a role="menuitem" tabindex="-1" href="#">Another action</a></li>
    <li role="presentation"><a role="menuitem" tabindex="-1" href="#">Something else here</a></li>
    <li role="presentation" class="divider"> </li>
    <li role="presentation"><a role="menuitem" tabindex="-1" href="kilepes.php">Kijelentkezés</a></li>
  </ul>
</div>