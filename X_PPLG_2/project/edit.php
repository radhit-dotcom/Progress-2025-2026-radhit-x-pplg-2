<?php
include 'proses.php';
$id = $_GET['id'];
$data = mysqli_query(db(),"SELECT * FROM workout WHERE id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<h2>Rubah Jadwal</h2>

<form method="post">
    <input type="hidden" name="id" value="<?= $d['id']; ?>">
    <input type="text" name="hari" value="<?= $d['hari']; ?>" required>
    <input type="text" name="jenis" value="<?= $d['jenis_latihan']; ?>" required>
    <input type="text" name="target" value="<?= $d['target']; ?>" required>
    <button type="submit" name="rubah">Simpan</button>
</form>