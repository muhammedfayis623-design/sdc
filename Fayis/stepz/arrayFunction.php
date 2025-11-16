<?php
function arraySum($x){
    $sum=0;
    foreach($x as $a){
        $sum -= $a;
    }
    return $sum;
}

echo "Sum of elements = ".arraySum([5,10,15,20]);
?>