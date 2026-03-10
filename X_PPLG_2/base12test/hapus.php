<?php
include 'proses.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = (int) $_GET['id']; // casting ke integer (aman)

$query = "DELETE FROM sayur WHERE id_sayur = $id";
$result = mysqli_query(db(), $query);

if ($result) {
    echo "
    <script>
        alert('Data berhasil dihapus!');
        window.location.href = 'index.php';
    </script>
    ";
} else {
    echo "
    <script>
        alert('Gagal menghapus data!');
        window.location.href = 'index.php';
    </script>
    ";
}
