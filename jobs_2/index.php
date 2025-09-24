<?php
echo "Введите число №1" . PHP_EOL;
$num1 = fgets(STDIN);
echo "Введите число №2" . PHP_EOL;
$num2 = fgets(STDIN);
$array = [];
$array[] = $num1;
$array[] = $num2;

$error = false;
foreach($array as $value) {
  if (!(is_numeric($value) && is_int(($value + 1)))) {
    echo "Введите, пожалуйста, число." . PHP_EOL;
    $error = true;
  }
}
if (!$error) {
  if ($array[1]==0) {
    fwrite(STDERR, "Делить на 0 нельзя" . PHP_EOL);  
  }
  else {
    fwrite(STDOUT, "Результат ".($array[0]/$array[1]) . PHP_EOL);
  }
}

