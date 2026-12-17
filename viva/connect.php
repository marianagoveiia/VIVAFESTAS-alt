<?php
   $local=$_SERVER['HTTP_HOST'];
   if ($local=='localhost') {
     $con = new mysqli('localhost','root','','viva');
   } else {
    $con = new mysqli('108.179.192.85','','','');
   }

   if (!$con) {
     die(mysqli_error($con));
   }
?>
