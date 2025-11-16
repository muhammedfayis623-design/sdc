<?php

function calculateDiscount($price,$dicount=10){
    $finalPrice=$price-($price*$dicount/100);
    return $finalPrice;
}

echo"Price after discount:". calculateDiscount(100);
?>