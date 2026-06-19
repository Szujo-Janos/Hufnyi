<small>
<?php

if (ISSET($_GET['melyiknap'])) { $x = "&melyiknap=".$_GET['melyiknap'].""; } else { $x = ""; }

if (ISSET($_GET['tatabanya_1']) || ISSET($_GET['tatabanya_2']) || ISSET($_GET['tata']) || ISSET($_GET['komarom']) || ISSET($_GET['oroszlany']) || ISSET($_GET['no']) || ISSET($_GET['ferfi']) || ISSET($_GET['atmeneti']) || ISSET($_GET['ejjeli']) || ISSET($_GET['lakas']) || ISSET($_GET['utca']) || ISSET($_GET['kiskert']) || ISSET($_GET['borton']) || ISSET($_GET['elhunyt']) || ISSET($_POST['kereseset'])) {
			print "Az összes ügyfél listázva van.";
} else {
  			
	if (ISSET($_GET['rendezes'])) $rendezes = "&rendezes=".$_GET['rendezes']."&sortby=".$_GET['sortby'];
	else $rendezes ="";
	if (ISSET($_POST['kereses'])) { print"Az összes találat itt látható."; } else {

  if(isset($page))
  {
   $result = mysql_query("select Count(*) As Total from hufnyi ".$tovabb."");
   $rows = mysql_num_rows($result);
   if($rows)
   {
    $rs = mysql_fetch_array($result);
    $total = $rs["Total"];
   }
   $totalPages = ceil($total / $perpage);
   if($page <=1 )
   {
    echo "<span id='page_links' style='font-weight:bold;'>Vissza</span>";
   }
   else
   {
    $j = $page - 1;
    echo "<span><a id='page_a_link' href='index.php?adatbazis=$_GET[adatbazis]$rendezes$hol&page=$j$x'>< Vissza</a></span>";
   }
   for($i=1; $i <= $totalPages; $i++)
   {
    if($i<>$page)
    {
     echo "<span> <a href='index.php?adatbazis=$_GET[adatbazis]$rendezes$hol&page=$i$x' id='page_a_link'>$i</a> </span>";
    }
    else
    {
     echo " <span id='page_links' style='font-weight:bold;'>$i</span> ";
    }
   }
   if($page == $totalPages )
   {
    echo " <span id='page_links' style='font-weight:bold;'>Elõre ></span> ";
   }
   else
   {
    $j = $page + 1;
    echo " <span ><a href='index.php?adatbazis=$_GET[adatbazis]$rendezes$hol&page=$j$x' id='page_a_link'>Elõre</a></span> ";
   }
  }
  } }
 ?>
</small>