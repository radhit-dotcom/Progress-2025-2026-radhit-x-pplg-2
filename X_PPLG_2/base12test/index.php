<?php
include 'proses.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Function</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Tambah Sayur</h1>

    <form action="" method="post">
        <label>Nama Sayur</label>
        <input type="text" name="sayur" required>
        <input type="submit" name="dor" value="Tambah">
    </form>

    <a href="index.php" class="refresh-btn">
        Refresh
    </a>

    <hr>

    <h1>Daftar Sayur</h1>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Sayur</th>
            <th colspan="2">Aksi</th>
        </tr>

        <?php
        $num = 1;
        foreach (tampil() as $data) {
        ?>
        <tr>
            <td><?= $num; ?></td>
            <td><?= htmlspecialchars($data['nama']); ?></td>
            <td>
                <a href="hapus.php?id=<?= $data['id_sayur']; ?>" 
                   onclick="return confirm('Yakin mau hapus?')">
                   Hapus
                </a>
            </td>
            <td>
                <a href="rubah.php?id=<?= $data['id_sayur']; ?>">
                   Ubah
                </a>
            </td>
        </tr>
        <?php
            $num++;
        }
        ?>
    </table>

</body>
</html>
