<?php
$string = readline("Enter a string: ");
$reverseString = "";

for ($i = strlen($string) - 1; $i >= 0; $i--) {
    $reverseString .= substr($string, $i, 1);
}

echo "Reversed string: " . $reverseString;
?>
