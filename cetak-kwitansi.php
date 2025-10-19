<?php
// Include autoload dari Composer
require_once __DIR__.'/../vendor/autoload.php'; // Pastikan path benar ke autoload Composer

use Spipu\Html2Pdf\Html2Pdf;

// Inisialisasi HTML2PDF
$html2pdf = new Html2Pdf('P', 'A4', 'en'); // 'P' untuk potrait, 'A4' untuk ukuran kertas

// Ambil data dari database
include '../koneksi.php';
$nisn = $_GET['nisn']; // Ambil NISN dari parameter URL

// Query untuk mendapatkan data siswa, pembayaran, petugas, dan informasi lainnya
$sql = "SELECT pembayaran.*, siswa.nama, kelas.nama_kelas, spp.tahun, spp.nominal, petugas.nama_petugas 
        FROM pembayaran
        JOIN siswa ON pembayaran.nisn = siswa.nisn
        JOIN kelas ON siswa.id_kelas = kelas.id_kelas
        JOIN spp ON pembayaran.id_spp = spp.id_spp
        JOIN petugas ON pembayaran.id_petugas = petugas.id_petugas
        WHERE pembayaran.nisn = '$nisn'
        ORDER BY pembayaran.tgl_bayar DESC";

$query = mysqli_query($koneksi, $sql);
$data_siswa = mysqli_fetch_assoc($query); // Dapatkan satu data siswa

// Buat HTML yang akan dikonversi menjadi PDF
$html = '
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }
    th, td {
        padding: 5px;
        border: 1px solid black;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    }
</style>

<h4 style="text-align: center;">Kwitansi Pembayaran SPP</h4>
<hr>

<h5>Data Siswa</h5>
<table>
    <tr>
        <td><strong>NISN</strong></td>
        <td>' . $data_siswa['nisn'] . '</td>
    </tr>
    <tr>
        <td><strong>Nama</strong></td>
        <td>' . $data_siswa['nama'] . '</td>
    </tr>
    <tr>
        <td><strong>Kelas</strong></td>
        <td>' . $data_siswa['nama_kelas'] . '</td>
    </tr>
    <tr>
        <td><strong>Tahun SPP</strong></td>
        <td>' . $data_siswa['tahun'] . '</td>
    </tr>
    <tr>
        <td><strong>Nominal SPP</strong></td>
        <td>Rp ' . number_format($data_siswa['nominal'], 2, ',', '.') . '</td>
    </tr>
</table>

<h5>History Pembayaran</h5>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Bulan Dibayar</th>
            <th>Jumlah Bayar</th>
            <th>Tanggal Bayar</th>
            <th>Petugas</th>
        </tr>
    </thead>
    <tbody>';

// Looping untuk setiap data pembayaran yang sudah dilakukan oleh siswa
$no = 1;
foreach ($query as $data) {
    $html .= '
    <tr>
        <td>' . $no++ . '</td>
        <td>' . $data['bulan_dibayar'] . '</td>
        <td>Rp ' . number_format($data['jumlah_bayar'], 2, ',', '.') . '</td>
        <td>' . $data['tgl_bayar'] . '</td>
        <td>' . $data['nama_petugas'] . '</td>
    </tr>';
}

// Tutup tag HTML
$html .= '
    </tbody>
</table>

<div style="text-align: right;">
    <p><strong>Tanggal Cetak:</strong> ' . date('d-m-Y') . '</p>
</div>';

// Konversi HTML menjadi PDF
$html2pdf->writeHTML($html);

// Output PDF
$html2pdf->output('kwitansi_pembayaran_spp.pdf', 'I'); // Output ke browser