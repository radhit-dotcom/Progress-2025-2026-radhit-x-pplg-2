<?php
include 'proses.php';

function hapus($id){
    $id = mysqli_real_escape_string(db(), $id);
    $query = "DELETE FROM workout WHERE id='$id'";
    return mysqli_query(db(), $query);
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    hapus($id);
}
?>

<script>
alert("Data berhasil dihapus!");
location.href="index.php";
</script>