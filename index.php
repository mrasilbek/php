<?php

// arrayni ichida bir necha sonlar bor shu sonlarni yig'indisini hisoblash kerek.


/* for ($x = 1; $x <= 100; $x++) {
    echo $x . '<br>';
}
 */


$numbers =[23,45,8,89];
$result = 0;

foreach($numbers as $son){
    $result = $result + $son ;
}

echo $result;
