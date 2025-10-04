<?php
$cars = array("Volvo",22,18);
    
for ($row = 0; $row < 1; $row++) {
  echo "<p><b>Row number $row</b></p>";
  echo "<ul>";
  for ($col = 0; $col < 3; $col++) {
    echo "<li>".$cars[$row][$col]."</li>";
  }
  echo "</ul>";


}
print_r($cars);

?>