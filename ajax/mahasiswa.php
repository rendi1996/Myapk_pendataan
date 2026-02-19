<?php
require '../functions.php';
$keyword = $_GET["keyword"];

$query = "SELECT * FROM mahasiswa
                WHERE
              nama LIKE '%$keyword%' OR
              niw LIKE '%$keyword%' OR
              email LIKE '%$keyword%' OR
              asal LIKE '%$keyword%'
              ";
$mahasiswa = query($query);

?>

<table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Aksi</th>
            <th>NIW</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Asal</th>
        </tr>

        <?php $i = 1; ?>
        <?php foreach($mahasiswa as $row): ?>
        <tr>
            <td><?= $i; ?></td>

            <td>
                <a href="ubah.php?id=<?= $row["id"]; ?>">Ubah</a> |
                <a href="hapus.php?id=<?= $row["id"]; ?>"
                   onclick="return confirm('Apa anda yakin menghapus data tersebut?');">
                   Hapus
                </a>
            </td>

            <td><?= $row["niw"]; ?></td>

            <td>
                <img src="img/<?= $row["gambar"]; ?>" width="50">
            </td>

            <td><?= $row["nama"]; ?></td>
            <td><?= $row["email"]; ?></td>
            <td><?= $row["asal"]; ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>

    </table>