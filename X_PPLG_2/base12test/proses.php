<?php

/* ======================
   KONEKSI DATABASE
====================== */
function db(){
    return mysqli_connect(
        "localhost",
        "root",
        "root",
        "vegan"
    );
}

/* ======================
   TAMBAH DATA
====================== */
function tambah($nama){
    $nama = mysqli_real_escape_string(db(), $nama);
    $query = "INSERT INTO sayur (nama) VALUES ('$nama')";
    return mysqli_query(db(), $query);
}

/* ======================
   UBAH DATA
====================== */
function rubah($id, $nama_baru){
    $id = (int) $id;
    $nama_baru = mysqli_real_escape_string(db(), $nama_baru);
    $query = "UPDATE sayur SET nama = '$nama_baru' WHERE id_sayur = $id";
    return mysqli_query(db(), $query);
}

/* ======================
   TAMPIL DATA
====================== */
function tampil(){
    $query = "SELECT * FROM sayur";
    return mysqli_query(db(), $query);
}

/* ======================
   CEK DATA (GET / POST)
====================== */
function cek_data($key){
    if (isset($_POST[$key])) {
        return $_POST[$key];
    } elseif (isset($_GET[$key])) {
        return $_GET[$key];
    }
    return null;
}

/* ======================
   PROSES FORM
====================== */
if (cek_data("dor") === "Tambah") {
    if (tambah(cek_data("sayur"))) {
        echo "<script>alert('Data berhasil ditambahkan!');</script>";
    }
}

if (cek_data("dor") === "rubah") {
    if (rubah(cek_data("id"), cek_data("rubah_sayur"))) {
        echo "
        <script>
            alert('Data berhasil diubah!');
            location.href='index.php';
        </script>
        ";
    }
}
