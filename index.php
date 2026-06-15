<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Stok Gudang Barang</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <!-- ===== 1. HEADER ===== -->
    <div class="judul">
        <h1>Aplikasi Stok Gudang Barang</h1>
        <h2>Menampilkan data dari database</h2>
    </div>

    <!-- ===== 2. NAVBAR & DROPDOWN ===== -->
    <div class="menu">
      <div class="container">
        <ul>
          <li><a href="index.php">Beranda</a></li>
          <li>
            <a href="#">Data Master</a>
            <ul>
            
              <li><a href="index.php">Data Gudang</a></li>
              <li><a href="#">Data Barang</a></li>
              <li><a href="#">Data Pengguna</a></li>
              <li><a href="#">Data Customer</a></li>
              <li><a href="#">Data Supplier</a></li>
          
            </ul>
          </li>
          <li>
            <a href="#">Kelola Transaksi</a>
            <ul>
              <li><a href="#">Transaksi Pembelian</a></li>
              <li><a href="#">Transaksi Penjualan</a></li>
            </ul>
          </li>
          <li>
            <a href="#">Kelola Laporan</a>
            <ul>
              <li><a href="#">Laporan Transaksi Penjualan</a></li>
              
              
    
            </ul>
          </li>
            <a href="#">Logout</a>
        </ul>
      </div>
    </div>

    <!-- ===== 3. KONTEN UTAMA CRUD ===== -->
    <div class="container">

        <!-- Notifikasi Pesan CRUD -->
        <?php
        if(isset($_GET['pesan'])){
            $pesan = $_GET['pesan'];

            if($pesan == "input"){
                echo "<p style='color: green; font-weight: bold;'>Data berhasil di input.</p>";
            }else if($pesan == "update"){
                echo "<p style='color: green; font-weight: bold;'>Data berhasil di update.</p>";
            }else if($pesan == "hapus"){
                echo "<p style='color: green; font-weight: bold;'>Data berhasil di hapus.</p>";
            }
        }
        ?>
        
        <!-- Tombol Tambah Data -->
        <a href="input.php" class="tombol">+ TAMBAH DATA BARU</a>
        
        <h3>Data User</h3>
        
        <!-- Tabel Database -->
        <table border="1" class="table">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Pekerjaan</th>
                <th>Opsi</th>
            </tr>

            <?php
            include "koneksi.php";

            $query_mysqli = mysqli_query($koneksi, "SELECT * FROM user");
            $nomor = 1;

            while($data = mysqli_fetch_array($query_mysqli)){
            ?>

            <tr>
                <td><?php echo $nomor++; ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['alamat']; ?></td>
                <td><?php echo $data['pekerjaan']; ?></td>
                <td>
                    <a class="edit" href="edit.php?id=<?php echo $data['id']; ?>">Edit</a> |
                    <a class="hapus" href="hapus.php?id=<?php echo $data['id']; ?>">Hapus</a>
                </td>
            </tr>

            <?php } ?>
        </table>

    </div>

</body>
</html>

