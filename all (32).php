<?php
function calculateSum( int $num1, int $num2, string $operation) {
if($num2== 0){
echo "ошибка, на ноль делить нельзя";
}
switch ($operation) {
case'+':
return $num1+$num2;
case'*':
return $num1*$num2;
case'-':
return $num1-$num2;
case'/':
return $num1/$num2;
default:
return "ошибка, неизвестная операция";
}
$result = $num1 * $num2;
return $result;
}
echo calculateSum (80,90,'*');