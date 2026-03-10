<?php

include 'proses.php';

function hapus($data){
    $query = "DELETE FROM sayur WHERE id_sayur ='$data'";
    mysqli_query(db(), $query);
}

hapus(cek_data("id"));

?>
<script>
    alert("Data Telah Dihapus Woy!");
    location.href="index.php";
</script>
<?php

?>