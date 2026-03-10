<?php include 'proses.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Target Kebugaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>🏋️ Aplikasi Target Kebugaran</h1>

<!-- FORM TAMBAH -->
<form method="post">
    <input type="text" name="hari" placeholder="Hari" required>
    <input type="text" name="jenis" placeholder="Jenis Latihan" required>
    <input type="text" name="target" placeholder="Target" required>
    <button type="submit" name="tambah">Tambah</button>
</form>

<hr>

<h2>Jadwal Workout</h2>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Hari</th>
    <th>Jenis</th>
    <th>Target</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query(db(),"SELECT * FROM workout ORDER BY id ASC");
while($row = mysqli_fetch_assoc($data)){
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['hari']; ?></td>
    <td><?= $row['jenis_latihan']; ?></td>
    <td><?= $row['target']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Rubah</a> |
        <a href="proses.php?hapus=<?= $row['id']; ?>"
           onclick="return confirm('Yakin hapus?')">
           Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>