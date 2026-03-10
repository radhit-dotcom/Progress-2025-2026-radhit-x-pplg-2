<?php
function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
        return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}

function luas_segitiga($alas, $segitiga){
    return cek_data($alas) * cek_data($tinggi);
}
function luas_persegi($sisi){
    return cek_data($sisi) ** 2 ;
}
function luas_lingkaran($luas){
    return  cek_data($luas) ** 2 * pi() ;
}

?>
