<?php
require_once 'mobil.php';
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mobil = new Mobil();
    
    $id = $_POST['id'];
    $merk = $_POST['merk'];
    $warna = $_POST['warna'];
    $harga = $_POST['harga'];
    $old_foto = $_POST['old_foto'] ?? '';
    
    $foto = $old_foto;
    
    // Handle upload foto baru
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "gambar/";
        
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $new_filename = 'mobil_' . uniqid() . '_' . time() . '.' . $file_ext;
        $target_file = $target_dir . $new_filename;
        
        $valid_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if(in_array($file_ext, $valid_extensions)) {
            if($_FILES['foto']['size'] <= 2097152) {
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                    // Hapus foto lama jika ada
                    if(!empty($old_foto) && file_exists($old_foto)) {
                        unlink($old_foto);
                    }
                    $foto = $target_file;
                } else {
                    $_SESSION['message'] = 'Gagal mengupload foto baru!';
                }
            } else {
                $_SESSION['message'] = 'Ukuran foto terlalu besar! Maksimal 2MB.';
            }
        } else {
            $_SESSION['message'] = 'Format file tidak didukung!';
        }
    }
    
    if(empty($_SESSION['message'])) {
        $data = [
            'foto' => $foto,
            'merk' => $merk,
            'warna' => $warna,
            'harga' => $harga
        ];
        
        if($mobil->update($id, $data)) {
            $_SESSION['message'] = 'Data mobil berhasil diperbarui!';
        } else {
            $_SESSION['message'] = 'Gagal memperbarui data mobil!';
        }
    }
    
    header('Location: index.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>