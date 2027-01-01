<?php




function divide($x,$y){
    if($y ===0){
        throw new Exception("Value is 0");
    }
    return $x/$y;
}
try {
   echo divide(10,5);
   echo "<br>";
   date_default_timezone_set("Europe/Berlin");
   echo date("H:i:s");
} catch (Exception $e) {
    echo $e->getMessage();
}finally{
    echo "<br>File is closed";
   
}

 $data = '[
    {"firstName":"Salomon","lastName":"Omidvari"},
    {"firstName":"Joachim","lastName":"Fuss"},
    {"firstName":"Hartmut","lastName":"Fischer"}
]';

/* $result = json_decode($data);

foreach($result as $items){
    foreach($items as $key => $value){
        echo "$key => $value";
    }
    echo "<br>=====================<br>";
}  */


