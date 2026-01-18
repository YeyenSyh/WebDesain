<?php
session_start();
include '../auth/cek_login.php';
include '../config/koneksi.php';

require_once 'vendor/autoload.php';
use Dompdf\Dompdf;

$data = mysqli_query($conn, "
    SELECT 
        u.nama as nama_user,
        p.nama_peminjam,
        b.nama_barang,
        p.tgl_pinjam,
        p.tgl_kembali,
        p.status
    FROM peminjaman p
    JOIN barang b ON p.id_barang = b.id
    JOIN users u ON p.id_user = u.id
    ORDER BY p.tgl_pinjam DESC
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
<th>No</th><th>Nama Peminjam</th><th>Barang</th>
<th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Status</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
<?php 
    $nama_tampil = $r['nama_user'];
    if (!empty($r['nama_peminjam'])) {
        $nama_tampil = $r['nama_peminjam'] . ' (' . $r['nama_user'] . ')';
    }
?>
<tr>
<td><?= $no++; ?></td>
<td><?= $nama_tampil; ?></td>
<td><?= $r['nama_barang']; ?></td>
<td><?= $r['tgl_pinjam']; ?></td>
<td><?= $r['tgl_kembali'] ?? '-'; ?></td>
<td><?= ucfirst($r['status']); ?></td>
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
?>
