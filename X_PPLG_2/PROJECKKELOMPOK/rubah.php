<?php 
include 'proses.php';

$id = $_GET['id'];
$data = mysqli_query(db(),"SELECT * FROM workout WHERE id=$id");
$x = mysqli_fetch_assoc($data);
?>

<h1>Rubah Jadwal Workout</h1>

<form method="get">
    <input type="hidden" name="id" value="<?= $x['id']; ?>">
    <input type="text" name="hari" value="<?= $x['hari']; ?>" required>
    <input type="text" name="jenis" value="<?= $x['jenis_latihan']; ?>" required>
    <input type="text" name="target" value="<?= $x['target']; ?>" required>
    <input type="submit" name="aksi" value="rubah">
</form>