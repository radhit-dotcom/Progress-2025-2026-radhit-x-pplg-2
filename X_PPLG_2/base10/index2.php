<?php include 'system.php'; //Inclde mencegah app jalan jika ada error ?>
<?php // requier = mau error mau engga tetap jalan appnya ?>
<html>
    <head>
        <title>Luas Persegi</title>
    </head>
    <body>
        <h1>Sisi = <?= cek_data("sisi"); ?> </h1>
        <h1>Sisi = <?= cek_data("sisi"); ?></h1>
        <h1>Hasil = <?= luas_persegi("sisi","sisi"); ?></h1>
        <hr>
        <form action="" method="get"></form>
            <label>Sisi</label>
            <input type="number" name="sisi">
            <label>Sisi</label>
            <input type="number" name="sisi">
            <input type="submit" value="Hasil">
    </body>
</html>