<?php
$myfile = fopen("newfile.txt", "w") or die("Unable to open file!");
$txt = "Mymicky\n";
fwrite($myfile, $txt);
$txt = "Worarit\n";
fwrite($myfile, $txt);
fclose($myfile);

echo "บันทึกขอมูลเรียบร้อย";
?>