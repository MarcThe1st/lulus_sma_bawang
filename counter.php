<?php
$filecounter=("counter.txt");
$kunjungan=file($filecounter);
$visitor  = $kunjungan[0];
$visitor++;
$file=fopen($filecounter,"w");
fputs($file,"$visitor");
fclose($file);
?>