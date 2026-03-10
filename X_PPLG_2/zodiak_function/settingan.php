<?php

$zodiac = NULL;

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

$cek_bulan = cek_data("bulan");
$cek_tanggal = cek_data("tgl");
if($cek_bulan == 1){

    // && Operator AND akan memberikan output
    // Ketika nilai keduannya itu benar
    if($cek_tanggal >= 20 && $cek_tanggal <= 31 ){
        $zodiak = "Aquarius";
    }elseif($cek_bulan == 2){
    if($cek_tanggal == 1 && $cek_tanggal <= 19){
        $zodiak = "Capricon"
    }elseif($cek_tanggal >= 19 && $cek_tanggal <= 28){
        $zodiak = "Aquarius";
    }if($cek_tanggal == 1 && $cek_tanggal <= 19){
        $zodiak = "Capricon"
        }
    }
}
?>