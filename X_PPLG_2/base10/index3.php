<?php include 'system.php'; //Inclde mencegah app jalan jika ada error ?>
<?php // requier = mau error mau engga tetap jalan appnya ?>
<html>
    <head>
        <title>Luas Lingkaran</title>
    </head>
    <body>
        <h1>Luas = <?= cek_data("luas"); ?> </h1>
        <h1>Pi = <?= cek_data("pi"); ?></h1>
        <h1>Hasil = <?= luas_lingkaran("luas","pi"); ?></h1>
        <hr>
        <form action="" method="get"></form>
            <label>Luas</label>
            <input type="number" name="luas">
            <label>Pi</label>
            <input type="number" name="pi">
            <input type="submit" value="Hasil">
    </body>
</html>