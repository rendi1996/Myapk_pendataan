<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once 'functions.php';

$mahasiswa = query("SELECT * FROM mahasiswa");

$mpdf = new \Mpdf\Mpdf();

$i = 1; // ← WAJIB

$html = '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Cetak Data Pelanggan</title>
        <link rel="stylesheet" href="CSS/print.css">
            
    </head>
    <body>

    <h1>Daftar Pelanggan</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>NIW</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Asal</th>
        </tr>';

foreach ($mahasiswa as $row) {
        $html .= '<tr>
            <td>'. $i++ .'</td>
            <td>'. $row["niw"] .'</td>
            <td><img src="img/'.$row["gambar"].'" width="50"></td>
            <td>'. $row["nama"] .'</td>
            <td>'. $row["email"] .'</td>
            <td>'. $row["asal"] .'</td>
        </tr>';
}

$html .= '
</table>

</body>
</html>';

$mpdf->WriteHTML($html);
$mpdf->Output('daftar-pelanggan.pdf', \Mpdf\Output\Destination::INLINE);
