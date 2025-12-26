<?php
session_start();
include '../auth/cek_login.php';
include '../config/koneksi.php';

require_once '../vendor/autoload.php';
use Dompdf\Dompdf;

$data = mysqli_query($conn, "
    SELECT 
        p.nama,
        p.nim,
        a.nama_alat,
        p.tanggal_pinjam,
        pg.tanggal_kembali,
        pg.kondisi
    FROM peminjam p
    JOIN alat a ON p.id_alat = a.id
    LEFT JOIN pengembalian pg ON p.id = pg.id_peminjam
    ORDER BY p.tanggal_pinjam DESC
");

ob_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body{font-family:Arial;font-size:12px}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #000;padding:5px;text-align:center}
th{background:#eee}
</style>
</head>
<body>

<h3 align="center">
LAPORAN PEMINJAMAN ALAT<br>
SMKN 5 KUNINGAN
</h3>

<table>
<thead>
<tr>
<th>No</th><th>Nama</th><th>NIM</th><th>Alat</th>
<th>Pinjam</th><th>Kembali</th><th>Status</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $no++; ?></td>
<td><?= $r['nama']; ?></td>
<td><?= $r['nim']; ?></td>
<td><?= $r['nama_alat']; ?></td>
<td><?= $r['tanggal_pinjam']; ?></td>
<td><?= $r['tanggal_kembali'] ?? '-'; ?></td>
<td><?= $r['tanggal_kembali']?'Dikembalikan':'Dipinjam'; ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</body>
</html>
<?php
$html = ob_get_clean();

$pdf = new Dompdf();
$pdf->loadHtml($html);
$pdf->setPaper('A4','landscape');
$pdf->render();
$pdf->stream("laporan_peminjaman.pdf", ["Attachment"=>false]);
