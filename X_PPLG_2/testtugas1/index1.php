<?php

function cek_data($data)
{
    if (isset($_GET[$data])== true){
        if ($_GET[$data]== null){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}
function cek_data_new ($data){
    (isset($_GET[$data])== true) ? ($_GET[$data]== null) ? 0 : $_GET[$data] : 0;
}
$a = 10;
if($a==10){
    echo "ini angka 10 guys";
}
else{
    echo "Ini bukan angka 10 bang bang";
}
?>