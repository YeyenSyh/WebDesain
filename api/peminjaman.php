<?php
header('Content-Type: application/json');
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$role = $_SESSION['role'];
$userId = $_SESSION['user_id'];

switch ($action) {
    case 'get_barang':
        $result = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang");
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $data]);
        break;

    case 'create':
    if ($role != 'siswa') {
        echo json_encode(['success' => false, 'message' => 'Hanya siswa yang dapat mengajukan peminjaman']);
        exit;
    }

    $id_barang = mysqli_real_escape_string($conn, $_POST['id_barang']);
    $nama_peminjam = mysqli_real_escape_string($conn, $_POST['nama_peminjam']);
    
    // PERBAIKAN: Jika dari form kosong, otomatis isi 'TKR'
    $kelas = !empty($_POST['kelas']) ? mysqli_real_escape_string($conn, $_POST['kelas']) : 'TKR';
    
    $tgl = date('Y-m-d');

    // Cek stok
    $cek = mysqli_query($conn, "SELECT stok FROM barang WHERE id='$id_barang'");
    $barang = mysqli_fetch_assoc($cek);

    if ($barang['stok'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'Stok barang habis!']);
        exit;
    }

    // Masukkan ke database
    $query = "INSERT INTO peminjaman (id_user, id_barang, tgl_pinjam, status, nama_peminjam, kelas) 
              VALUES ('$userId', '$id_barang', '$tgl', 'pending', '$nama_peminjam', '$kelas')";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Peminjaman berhasil diajukan!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_error($conn)]);
    }
    break;

    case 'acc':
        if ($role != 'guru' && $role != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id='$id'"));

        if ($data['status'] == 'pending') {
            $id_barang = $data['id_barang'];
            mysqli_query($conn, "UPDATE barang SET stok = stok - 1 WHERE id='$id_barang'");
            mysqli_query($conn, "UPDATE peminjaman SET status='disetujui' WHERE id='$id'");
            echo json_encode(['success' => true, 'message' => 'Peminjaman disetujui!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
        }
        break;

    case 'tolak':
        if ($role != 'guru' && $role != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $id = mysqli_real_escape_string($conn, $_POST['id']);
        mysqli_query($conn, "UPDATE peminjaman SET status='ditolak' WHERE id='$id'");
        echo json_encode(['success' => true, 'message' => 'Peminjaman ditolak']);
        break;

    case 'kembali':
        if ($role != 'guru' && $role != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $tgl_kembali = date('Y-m-d');
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id='$id'"));

        if ($data['status'] == 'disetujui') {
            $id_barang = $data['id_barang'];
            mysqli_query($conn, "UPDATE barang SET stok = stok + 1 WHERE id='$id_barang'");
            mysqli_query($conn, "UPDATE peminjaman SET status='kembali', tgl_kembali='$tgl_kembali' WHERE id='$id'");
            echo json_encode(['success' => true, 'message' => 'Barang berhasil dikembalikan!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
