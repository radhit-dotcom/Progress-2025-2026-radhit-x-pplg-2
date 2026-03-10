<?php

function cek_data($data){
    // jika isset sudah benar maka
    // kembali nilainya
    // lainnya, kembalikan "belum ada umurnya"
    $_GET[$data];
}
?>

<html>
    <head>
        <title>Cek Umur</title>
    </head>
    <body>
        <form action="" method="get">
            <label>Umur</label>
            <input type="number" name="umur">
            <input type="submit" value="Cek Umur">
        </form>

    </body>
</html>