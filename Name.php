pHp
<?php
$a = readline("Enter the first term (a): ");
$r = readline("Enter the common ratio (r): ");
$n = readline("Enter the term number (n): ");
$nth_term = $a * pow($r, $n - 1);
echo "The " . $n . "th term is: " . $nth_term;
?>
