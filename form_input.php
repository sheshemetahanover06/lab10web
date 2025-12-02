<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mobil</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }
        
        .form-header {
            background: linear-gradient(to right, #4776E6, #8E54E9);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .form-header h2 {
            font-size: 1.8em;
            margin-bottom: 5px;
        }
        
        .form-header p {
            opacity: 0.9;
            font-size: 0.95em;
        }
        
        .form-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
            font-size: 0.95em;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #4776E6;
            box-shadow: 0 0 0 3px rgba(71, 118, 230, 0.1);
        }
        
        .file-upload {
            position: relative;
        }
        
        .file-upload input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px;
            background: #f8f9fa;
            border: 2px dashed #adb5bd;
            border-radius: 8px;
            color: #6c757d;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-upload-label:hover {
            border-color: #4776E6;
            background: #f0f5ff;
            color: #4776E6;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(to right, #4776E6, #8E54E9);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(71, 118, 230, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .error {
            color: #e74c3c;
            font-size: 0.9em;
            margin-top: 5px;
            display: block;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h2><i class="fas fa-plus-circle"></i> Tambah Mobil Baru</h2>
            <p>Isi data mobil yang akan ditambahkan</p>
        </div>
        
        <div class="form-body">
            <form action="tambah_barang.php" method="POST" enctype="multipart/form-data" id="mobilForm">
                <div class="form-group">
                    <label for="merk"><i class="fas fa-tag"></i> Merk Mobil</label>
                    <input type="text" id="merk" name="merk" placeholder="Contoh: Toyota, Honda, BMW" required>
                </div>
                
                <div class="form-group">
                    <label for="warna"><i class="fas fa-palette"></i> Warna</label>
                    <input type="text" id="warna" name="warna" placeholder="Contoh: Merah, Hitam, Putih" required>
                </div>
                
                <div class="form-group">
                    <label for="harga"><i class="fas fa-money-bill-wave"></i> Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" placeholder="Contoh: 10000000" required min="0">
                </div>
                
                <div class="form-group">
                    <label for="foto"><i class="fas fa-camera"></i> Foto Mobil</label>
                    <div class="file-upload">
                        <input type="file" id="foto" name="foto" accept="image/*" 
                               onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : 'Pilih Foto'">
                        <label for="foto" class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span id="file-name">Pilih Foto</span>
                        </label>
                    </div>
                    <small style="color: #6c757d; display: block; margin-top: 5px;">
                        Format: JPG, PNG, GIF | Maksimal: 2MB
                    </small>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.getElementById('mobilForm').addEventListener('submit', function(e) {
            const harga = document.getElementById('harga').value;
            const merk = document.getElementById('merk').value;
            const warna = document.getElementById('warna').value;
            const foto = document.getElementById('foto').files[0];
            
            // Clear previous errors
            document.querySelectorAll('.error').forEach(el => el.remove());
            
            let hasError = false;
            
            if(!merk.trim()) {
                showError('merk', 'Merk mobil harus diisi');
                hasError = true;
            }
            
            if(!warna.trim()) {
                showError('warna', 'Warna mobil harus diisi');
                hasError = true;
            }
            
            if(harga < 1000) {
                showError('harga', 'Harga minimal Rp 1.000');
                hasError = true;
            }
            
            if(foto) {
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                if(!validTypes.includes(foto.type)) {
                    showError('foto', 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF');
                    hasError = true;
                }
                
                if(foto.size > maxSize) {
                    showError('foto', 'Ukuran file terlalu besar. Maksimal 2MB');
                    hasError = true;
                }
            }
            
            if(hasError) {
                e.preventDefault();
            }
        });
        
        function showError(fieldId, message) {
            const field = document.getElementById(fieldId);
            const error = document.createElement('span');
            error.className = 'error';
            error.textContent = message;
            field.parentNode.appendChild(error);
        }
    </script>
</body>
</html>