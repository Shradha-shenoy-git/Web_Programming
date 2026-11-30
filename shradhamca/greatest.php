<?php
$a=10;
$b=25;
$c=30;

if($a>$b && $a>$c)
{

if($a%3==0 && $a%5==0){
echo "A is Divisible by both 3 and 5<br>";
}
echo "A is greatest<br>";}

else if($b>$a && $b>$c)
{

if($b%3==0 && $b%5==0){
echo "B is Divisible by both 3 and 5<br>";}
echo "B is greatest<br>";
}

else
{

if ($c%3==0 && $c%5==0){
echo  "C is Divisible by both 3 and 5<br>";}
echo "C is greatest<br>";
}

if($a<$b && $a<$c)
{
echo "A is smallest<br>";
}
else if($b<$a && $b<$c)
{
echo "B is smallest<br>";
}
else
{
echo "C is smallest";
}


?>