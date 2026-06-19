<?php
//If file exist...
if(file_exists("titok.txt")){
    //Read the file
    $f_contents = file("titok.txt");
    //Extract a word and replace CrLf by empty
    $word = str_replace("%0D%0A", "", trim($f_contents[array_rand($f_contents)]));
    //Length of the word?
    $len =  mb_strlen($word, "UFT-8");
    //Random number
    $nb = rand(1, $len);
    //Take the letter
    //(-1 because function substr start with 0)
    $reply = substr($word, $nb-1, 1);  
    //Place it in a session
    $_SESSION["titok"] = $reply;
}
?>
A(z) <?php echo $nb;?> betû hányadik karaktere a(z) <?php echo $word;?> szónak?
<input id="titok" type="text" name="titok" />
