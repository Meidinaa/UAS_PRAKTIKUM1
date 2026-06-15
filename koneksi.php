<?php
// Aktifkan pelaporan error MySQLi untuk memicu Exception
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host     = "localhost";
$username = "root";
$password = "";
$database = "si_gudang3";

try {
    // Mencoba melakukan koneksi ke database si_gudang3
    $koneksi = mysqli_connect($host, $username, $password, $database);
    
} catch (mysqli_sql_exception $e) {
    // Exception Handling: Menangkap dan menampilkan error jika koneksi gagal
    echo "<div style='background-color: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; border-radius: 4px; font-family: Arial, sans-serif; margin: 20px 0;'>";
    echo "<h3 style='margin-top: 0;'>Gagal Terhubung ke Database!</h3>";
    echo "<strong>Pesan Kesalahan:</strong> " . $e->getMessage();
    echo "</div>";
    exit(); // Menghentikan baris kode selanjutnya agar tidak memicu error beruntun
}
?>
