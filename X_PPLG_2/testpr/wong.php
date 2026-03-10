<?php
function cek_data($data){
    if (isset($_GET[$data]) && $_GET[$data] !== "") {
        return $_GET[$data];
    } else {
        return "Belum ada umur yang dimasukkan";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Umur</title>
    
</head>
<body>

<div class="card">
    <h1> Cek Umur</h1>

    <form method="get">
        <label>Masukkan Umur</label>
        <input type="number" name="Umur" placeholder="contoh: 17">
        <input type="submit" value="Cek Umur">
    </form>


        <div cass="umur">
            <?php echo cek_data("Umur"); ?>
        </div>
    </div>
</div>

</body>
</html>