<?php
include 'proses.php';

$id = cek_data("id");

if (!$id) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = (int) $id;

// Ambil data berdasarkan ID
$query = "SELECT * FROM sayur WHERE id_sayur = $id";
$data  = mysqli_query(db(), $query);
$x     = mysqli_fetch_assoc($data);

if (!$x) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Sayur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Ubah Sayur</h1>
    <h2>Pastikan nama sayurnya benar 🌱</h2>

    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $x['id_sayur']; ?>">

        <label>Nama Sayur</label>
        <input type="text" name="rubah_sayur"
               value="<?= htmlspecialchars($x['nama']); ?>" required>

        <input type="submit" name="dor" value="rubah">
    </form>

</body>
</html>
