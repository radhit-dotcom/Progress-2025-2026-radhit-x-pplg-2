<?php

function db(){
    return mysqli_connect("localhost","root","root","jadwal");
}

/* TAMBAH */
if(isset($_POST['tambah'])){
    $hari   = $_POST['hari'];
    $jenis  = $_POST['jenis'];
    $target = $_POST['target'];

    mysqli_query(db(),
        "INSERT INTO workout VALUES(NULL,'$hari','$jenis','$target')"
    );

    header("Location: index.php");
}

/* HAPUS */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query(db(),
        "DELETE FROM workout WHERE id='$id'"
    );

    header("Location: index.php");
}

/* RUBAH */
if(isset($_POST['rubah'])){
    $id     = $_POST['id'];
    $hari   = $_POST['hari'];
    $jenis  = $_POST['jenis'];
    $target = $_POST['target'];

    mysqli_query(db(),
        "UPDATE workout 
         SET hari='$hari',
             jenis_latihan='$jenis',
             target='$target'
         WHERE id='$id'"
    );

    header("Location: index.php");
}
?>