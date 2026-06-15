<?php
include "koneksi.php";
?>

<h2>Data Customer</h2>

<a href="input_customer.php">+ Tambah Customer</a>

<table border="1">
    <tr>
        <th>id_cusomer</th>
        <th>Nama Customer</th>
       <th>Jenis kelamin</th>
        <th>Alamat</th>
        <th>Telepon</th>
        <th>Action</th>
    </tr>

    <?php
    $no = 1;
    $data = mysqli_query($koneksi,"SELECT * FROM customer");

    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $d['Nama Customer']; ?></td>
        <td><?= $d['Jenis Kelamin']; ?></td>
        <td><?= $d['Alamat']; ?></td>
        <td><?= $d['telepon']; ?></td>
        <td>
            <a href="edit_customer.php?id=<?= $d['id']; ?>">Edit</a>
            |
            <a href="hapus_customer.php?id=<?= $d['id']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>