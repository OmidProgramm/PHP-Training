<?php
$data = [
    ["firstName"=>"hi","lastName"=>"bye"],
    ["firstName"=>"mid","lastName"=>"up"],
    ["firstName"=>"first","lastName"=>"down"],
];

foreach($data as $item){
    foreach($item as $key => $value){
        echo "$key =>  $value <br>";
    }
    echo "<hr>";
}



