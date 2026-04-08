<?php
$length = 10;
$width = 5;

$rectangle = $length * $width;
$perimeter = 2* ($length + $width);

echo "Rectangle = ". $rectangle . "<br>";
echo "Perimeter = ". $perimeter. "<br>";




$amount = 1000;
$vat = 0.15 * $amount;

echo "VAT =" . $vat. "<br>";



$number = 7;
if($number % 2 ==0){
    echo "Even";
}else{
    echo"Odd";
}

echo"<br>";
echo"<br>";

$a = 10;
$b = 30;
$c = 20;

if($a > $b && $a>$c){
    echo "Largest = " . $a;

}else if($b > $a && $b> $c){
    echo "Largest =".$b;
}
else{
    echo "Largest =".$c;
    
}
echo"<br>";
echo"<br>";

for($i = 10; $i <= 100; $i++){
    if($i % 2 != 0){
        echo $i. "";
    }
}
echo"<br>";
echo"<br>";

$array = array (10,20,30,40,50);
$search = 70;
$found = false;

foreach ($array as $val){
    if($val == $search ){
        $found = true;
        break;

    }
}
if($found){
    echo "Element Found";
} else {
    echo "Element Not Found";
}
echo"<br>";
echo"<br>";


for ($i =1;$i<=3;$i++){
    for($j=1;$j<=$i;$j++){
        echo "*";
    }
    echo"<br>";
}
echo"<br>";
echo"<br>";


for ($i =3;$i>=1;$i--){
    for($j=1;$j<=$i;$j++){
        echo $j. "";
    }
    echo"<br>";
}
echo"<br>";
echo"<br>";



$char = 'A';
for ($i =1;$i<=3;$i++){
    for($j=1;$j<=$i;$j++){
        echo $char. "";
        $char++;
    }
    echo"<br>";
}
echo"<br>";
echo"<br>";


$arr = [
    [1,2,3, 'A'],
    [1,2, 'B', 'C'],
    [1,'D','E', 'F']
];

for($i = 0; $i<count($arr);$i++){
    for($j = 0; $j<3-$i;$j++){
        echo $arr[$i][$j]."";
    }
    echo"<br>";
}
echo"<br>";

for($i = 0; $i<count($arr);$i++){
    for($j = 3-$i; $j<4;$j++){
        echo $arr[$i][$j]."";
    }
    echo"<br>";
}
echo"<br>";


?>