<?php
header('Content-Type: application/json');
session_start();
include '../config/koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'get_all':
        $result = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $data]);
        break;

    case 'get_one':
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        $result = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
        $data = mysqli_fetch_assoc($result);
        echo json_encode(['success' => true, 'data' => $data]);
        break;

    case 'create':
        $nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
        $stok = mysqli_real_escape_string($conn, $_POST['stok']);
        $kondisi = mysqli_real_escape_string($conn, $_POST['kondisi']);

        $query = "INSERT INTO barang (nama_barang, stok, kondisi) VALUES ('$nama', '$stok', '$kondisi')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil ditambahkan!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambahkan data: ' . mysqli_error($conn)]);
        }
        break;

    case 'update':
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
        $stok = mysqli_real_escape_string($conn, $_POST['stok']);
        $kondisi = mysqli_real_escape_string($conn, $_POST['kondisi']);

        $query = "UPDATE barang SET nama_barang='$nama', stok='$stok', kondisi='$kondisi' WHERE id='$id'";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil diupdate!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengupdate data: ' . mysqli_error($conn)]);
        }
        break;

    case 'delete':
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $query = "DELETE FROM barang WHERE id='$id'";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus data: ' . mysqli_error($conn)]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
