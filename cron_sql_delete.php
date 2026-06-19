<?php
  $path = 'napi-mentes/sql/';
  if ($handle = opendir($path)) {
     while (false !== ($file = readdir($handle))) {
	 /// 5 nap
        if ((time()-filectime($path.$file)) > 432000) {  
           if (preg_match('/\.gz$/i', $file)) {
              unlink($path.$file);
           }
        }
     }
   }
?>