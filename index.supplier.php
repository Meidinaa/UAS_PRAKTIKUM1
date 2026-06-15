<?php
include "koneksi.php";
?>

<h2>Data Supplier</h2>

<a href="input_supplier.php">+ Tambah Supplier</a>

<table border="1">
    <tr>
        <th>id_supplier</th>
        <th>Nama Supplier</th>
        <th>Jenis kelamin</th>
        <th>Alamat</th>
        <th>Telepon</th>
        <th>Action</th>
    </tr>

    <?php
    $no = 1;
    $data = mysqli_query($koneksi,"SELECT * FROM supplier");

    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $d['id_supplier']; ?></td>
         <td><?= $d['Jenis_kelamin']; ?></td>
        <td><?= $d['Nama_supplier']; ?></td>
        <td><?= $d['Alamat']; ?></td>
        <td><?= $d['telepon']; ?></td>
        <td>
            <a href="edit_supplier.php?id=<?= $d['id']; ?>">Edit</a>
            |
            <a href="hapus_supplier.php?id=<?= $d['id']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>