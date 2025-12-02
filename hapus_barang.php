<?php
require_once 'mobil.php';
session_start();

if(isset($_GET['id'])) {
    $mobil = new Mobil();
    $id = $_GET['id'];
    
    if($mobil->delete($id)) {
        $_SESSION['message'] = 'Data mobil berhasil dihapus!';
    } else {
        $_SESSION['message'] = 'Gagal menghapus data mobil!';
    }
}

header('Location: index.php');
exit;
?>