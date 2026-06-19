<? ob_start();
session_start();
	include("inc.php");
	print $header;
	//If file exist...
if(file_exists("titok.txt")){
    //Read the file
    $f_contents = file("titok.txt");
    //Extract a word and replace CrLf by empty
    $word = str_replace("%0D%0A", "", trim($f_contents[array_rand($f_contents)]));
    //Length of the word?
    $len =  mb_strlen($word, "UTF-8");
    //Random number
    $nb = rand(1, $len);
    //Take the letter
    //(-1 because function substr start with 0)
    $reply = substr($word, $nb-1, 1);  
    //Place it in a session
    $_SESSION["titok"] = $reply;
}
	print '<p align="center"><img src="kepek/hufnyi_logo.png" border="0" width="400"></p>';
	print "<p align='center'>
	
	<form name='contactform' method='post' action='contactform-send.php'>
<table id='pattern-style-a' border='0' cellpadding='2' cellspacing='1' bgcolor='#FFFFFF' align='center'>
<thead>        <tr>
            <th colspan='2'>
                <p><strong>Üzenet a fejlesztõnek</strong></p>
            </th>
</thead>
<tr>
 <td >
  <label for='first_name'>Vezetékneve *</label>
 </td>
 <td >
  <input  type='text' name='first_name' maxlength='50' size='30'>
 </td>
</tr>
<tr>
 <td '>
  <label for='last_name'>Keresztneve *</label>
 </td>
 <td >
  <input  type='text' name='last_name' maxlength='50' size='30'>
 </td>
</tr>
<tr>
 <td >
  <label for='email'>Email címe *</label>
 </td>
 <td >
  <input  type='text' name='email' maxlength='80' size='30'>
 </td>
</tr>
<tr>
 <td >
  <label for='telephone'>Telefonszáma</label>
 </td>
 <td >
  <input  type='text' name='telephone' maxlength='30' size='30'>
 </td>
</tr>
<tr>
 <td >
  <label for='comments'>Üzenete *</label>
 </td>
 <td >
  <textarea  name='comments' maxlength='1000' cols='25' rows='6'></textarea>
 </td>
</tr>
<tr><thead><td colspan='2' style='text-align:center'>";
print "<i class='icon-shield'></i> <a title='Az Ön IP címe: ".$_SERVER['REMOTE_ADDR']."'>Biztonsági okokból naplózzuk az aktivitást.</a>";

print "</td></thead></tr>
<tr><td colspan='2' style='text-align:center'>A <b>".$word."</b> szónak mi a(z) <b>".$nb.".</b> karaktere ?
<input id='titok' type='text' name='titok' /></td></tr>
<tr>
 <td colspan='2' style='text-align:center'>
<input type='submit' value='Üzenet küldése'> ".$vissza."
 </td>
</tr>
</table>
</form></p>
	
";

	
	include("footer.php");
ob_end_flush(); 
?>