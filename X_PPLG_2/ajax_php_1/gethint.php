<?php
$a[] = "Syariah";
$a[] = "Felix";
$a[] = "Iwan";
$a[] = "Stephanus";
$a[] = "Ida";
$a[] = "Aeritz";
$a[] = "Aprillana";
$a[] = "Ahmad Faruk";
$a[] = "Caroline";
$a[] = "Dave";
$a[] = "Devin";
$a[] = "Dharma";
$a[] = "Felix";
$a[] = "Fenny";
$a[] = "Forbe";
$a[] = "Gabriel";
$a[] = "Geraldio";
$a[] = "Lovieko";
$a[] = "Jo Calvin";
$a[] = "Marvel";
$a[] = "juan";
$a[] = "Keyleen";
$a[] = "Moshe";
$a[] = "Nathan";
$a[] = "Nicholas";
$a[] = "Nur";
$a[] = "Puspita";
$a[] = "Quiency";
$a[] = "Radhitya";
$a[] = "Regina";
$a[] = "Reynard";
$a[] = "Ryo";
$a[] = "Samuel";
$a[] = "Kendrew";


// get the q parameter from URL
$q = $_REQUEST["q"];

$hint = "";

// lookup all hints from array if $q is different from ""
if ($q !== "") {
  $q = strtolower($q);
  $len=strlen($q);
  foreach($a as $name) {
    if (stristr($q, substr($name, 0, $len))) {
      if ($hint === "") {
        $hint = $name;
      } else {
        $hint .= ", $name";
      }
    }
  }
}

// Output "no suggestion" if no hint was found or output correct values
echo $hint === "" ? "no suggestion" : $hint;
?>