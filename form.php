<?php
require_once 'mobil.php';
session_start();

$mobil = new Mobil();
$data = ['id' => '', 'foto' => '', 'merk' => '', 'warna' => '', 'harga' => ''];

if(isset($_GET['id'])) {
    $data = $mobil->getById($_GET['id']);
    if(!$data) {
        $_SESSION['message'] = 'Data tidak ditemukan!';
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mobil - CRUD Sistem</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #333;
        }
        
        /* Container */
        .edit-container {
            width: 100%;
            max-width: 500px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Header */
        .edit-header {
            background: linear-gradient(to right, #4f46e5, #7c3aed);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .edit-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.1;
        }
        
        .edit-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        
        .edit-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            font-weight: 400;
            position: relative;
            z-index: 1;
        }
        
        /* Form Body */
        .edit-body {
            padding: 35px;
        }
        
        /* Form Groups */
        .form-section {
            margin-bottom: 28px;
        }
        
        .section-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f3f4f6;
        }
        
        .section-label i {
            color: #4f46e5;
            font-size: 1.1rem;
        }
        
        /* Input Fields */
        .input-group {
            margin-bottom: 20px;
        }
        
        .input-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 6px;
            margin-left: 2px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #f9fafb;
            color: #1f2937;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        
        .form-input:hover {
            border-color: #d1d5db;
        }
        
        /* Photo Section */
        .photo-section {
            background: #f9fafb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            border: 2px dashed #e5e7eb;
        }
        
        .current-photo-container {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .current-photo-label {
            font-size: 0.85rem;
            color: #6b7280;
            margin-bottom: 10px;
            display: block;
            font-weight: 500;
        }
        
        .current-photo {
            max-width: 200px;
            max-height: 140px;
            border-radius: 10px;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            object-fit: cover;
            display: inline-block;
        }
        
        .no-photo-box {
            width: 200px;
            height: 140px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: white;
            border: 2px dashed #d1d5db;
            border-radius: 10px;
            color: #9ca3af;
            gap: 8px;
        }
        
        .no-photo-box i {
            font-size: 2rem;
        }
        
        /* File Upload */
        .file-upload-area {
            position: relative;
            margin-top: 15px;
        }
        
        .file-upload-input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }
        
        .file-upload-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 25px;
            background: white;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        
        .file-upload-box:hover {
            border-color: #4f46e5;
            background: #f5f3ff;
            color: #4f46e5;
        }
        
        .file-upload-box i {
            font-size: 2rem;
        }
        
        .file-upload-text {
            text-align: center;
        }
        
        .file-upload-main {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .file-upload-sub {
            font-size: 0.85rem;
            opacity: 0.8;
        }
        
        .file-selected {
            background: #f0f9ff;
            border-color: #0ea5e9;
            color: #0c4a6e;
        }
        
        /* File Info */
        .file-info {
            display: none;
            margin-top: 15px;
            padding: 12px;
            background: #f0f9ff;
            border-radius: 8px;
            border-left: 4px solid #0ea5e9;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .file-info.show {
            display: block;
        }
        
        .file-info-text {
            font-size: 0.9rem;
            color: #0c4a6e;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .file-info-text i {
            color: #0ea5e9;
        }
        
        /* Help Text */
        .help-text {
            font-size: 0.8rem;
            color: #9ca3af;
            margin-top: 6px;
            margin-left: 2px;
            line-height: 1.4;
        }
        
        /* Button Group */
        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 16px 24px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .btn:active {
            transform: translateY(2px);
        }
        
        .btn-primary {
            background: linear-gradient(to right, #4f46e5, #7c3aed);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, #4338ca, #6d28d9);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #f3f4f6;
            color: #4b5563;
            border: 2px solid #e5e7eb;
        }
        
        .btn-secondary:hover {
            background: #e5e7eb;
            border-color: #d1d5db;
            transform: translateY(-2px);
        }
        
        /* Responsive */
        @media (max-width: 640px) {
            .edit-container {
                max-width: 100%;
                border-radius: 16px;
            }
            
            .edit-header {
                padding: 25px 20px;
            }
            
            .edit-body {
                padding: 25px;
            }
            
            .button-group {
                grid-template-columns: 1fr;
            }
            
            .current-photo, .no-photo-box {
                max-width: 160px;
                max-height: 120px;
            }
        }
        
        /* Loading State */
        .btn-loading {
            position: relative;
            color: transparent;
        }
        
        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <!-- Header -->
        <div class="edit-header">
            <h1 class="edit-title">
                <i class="fas fa-edit"></i>
                Edit Data Mobil
            </h1>
            <p class="edit-subtitle">Perbarui data mobil yang dipilih</p>
        </div>
        
        <!-- Form Body -->
        <div class="edit-body">
            <form action="ubah_barang.php" method="POST" enctype="multipart/form-data" id="editForm">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                <input type="hidden" name="old_foto" value="<?php echo $data['foto']; ?>">
                
                <!-- Informasi Mobil -->
                <div class="form-section">
                    <h3 class="section-label">
                        <i class="fas fa-car"></i>
                        Informasi Mobil
                    </h3>
                    
                    <div class="input-group">
                        <label class="input-label">Merk Mobil</label>
                        <input type="text" 
                               class="form-input" 
                               name="merk" 
                               value="<?php echo htmlspecialchars($data['merk']); ?>" 
                               placeholder="Contoh: Toyota, Honda, BMW" 
                               required>
                    </div>
                    
                    <div class="input-group">
                        <label class="input-label">Warna</label>
                        <input type="text" 
                               class="form-input" 
                               name="warna" 
                               value="<?php echo htmlspecialchars($data['warna']); ?>" 
                               placeholder="Contoh: Merah, Hitam, Putih" 
                               required>
                    </div>
                    
                    <div class="input-group">
                        <label class="input-label">Harga (Rp)</label>
                        <input type="number" 
                               class="form-input" 
                               name="harga" 
                               value="<?php echo htmlspecialchars($data['harga']); ?>" 
                               placeholder="Contoh: 10000000" 
                               min="0" 
                               required>
                        <div class="help-text">
                            * Harga dalam Rupiah tanpa titik (contoh: 15000000 untuk 15 juta)
                        </div>
                    </div>
                </div>
                
                <!-- Foto Mobil -->
                <div class="photo-section">
                    <h3 class="section-label">
                        <i class="fas fa-camera"></i>
                        Foto Mobil
                    </h3>
                    
                    <!-- Current Photo -->
                    <div class="current-photo-container">
                        <span class="current-photo-label">Foto saat ini</span>
                        <?php if(!empty($data['foto']) && file_exists($data['foto'])): ?>
                            <img src="<?php echo $data['foto']; ?>" 
                                 alt="<?php echo htmlspecialchars($data['merk']); ?>" 
                                 class="current-photo"
                                 onerror="this.style.display='none'; document.getElementById('no-photo').style.display='flex';">
                        <?php endif; ?>
                        
                        <div id="no-photo" class="no-photo-box" 
                             style="<?php echo (!empty($data['foto']) && file_exists($data['foto'])) ? 'display: none;' : ''; ?>">
                            <i class="fas fa-image"></i>
                            <span>Tidak ada foto</span>
                        </div>
                    </div>
                    
                    <!-- File Upload -->
                    <div class="file-upload-area">
                        <input type="file" 
                               class="file-upload-input" 
                               id="fotoInput" 
                               name="foto" 
                               accept="image/*">
                        
                        <div class="file-upload-box" id="fileUploadBox">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <div class="file-upload-text">
                                <div class="file-upload-main">Pilih Foto Baru</div>
                                <div class="file-upload-sub">Klik untuk memilih file</div>
                            </div>
                        </div>
                        
                        <div class="file-info" id="fileInfo">
                            <div class="file-info-text">
                                <i class="fas fa-file-image"></i>
                                <span id="fileName"></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="help-text">
                        <i class="fas fa-info-circle"></i>
                        Kosongkan jika tidak ingin mengubah foto. Format yang didukung: JPG, PNG, GIF. Maksimal 2MB.
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="button-group">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Update Data
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // File Upload Interaction
        const fotoInput = document.getElementById('fotoInput');
        const fileUploadBox = document.getElementById('fileUploadBox');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const submitBtn = document.getElementById('submitBtn');
        const editForm = document.getElementById('editForm');
        
        // Handle file selection
        fotoInput.addEventListener('change', function(e) {
            if(this.files.length > 0) {
                const file = this.files[0];
                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                
                // Update UI
                fileName.textContent = `${file.name} (${fileSizeMB} MB)`;
                fileUploadBox.classList.add('file-selected');
                fileInfo.classList.add('show');
                
                // Validate file
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                if(!validTypes.includes(file.type)) {
                    showError('Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
                    return;
                }
                
                if(file.size > maxSize) {
                    showError('Ukuran file terlalu besar. Maksimal 2MB.');
                    return;
                }
            } else {
                fileUploadBox.classList.remove('file-selected');
                fileInfo.classList.remove('show');
            }
        });
        
        // Form validation
        editForm.addEventListener('submit', function(e) {
            const merk = this.querySelector('[name="merk"]').value.trim();
            const warna = this.querySelector('[name="warna"]').value.trim();
            const harga = this.querySelector('[name="harga"]').value;
            
            // Clear previous errors
            clearErrors();
            
            let isValid = true;
            
            if(!merk) {
                showFieldError('merk', 'Merk mobil harus diisi');
                isValid = false;
            }
            
            if(!warna) {
                showFieldError('warna', 'Warna mobil harus diisi');
                isValid = false;
            }
            
            if(!harga || harga < 1000) {
                showFieldError('harga', 'Harga minimal Rp 1.000');
                isValid = false;
            }
            
            if(!isValid) {
                e.preventDefault();
                return;
            }
            
            // Show loading state
            submitBtn.innerHTML = '';
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
        });
        
        // Error handling functions
        function showError(message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.style.cssText = `
                background: #fee;
                color: #c33;
                padding: 12px;
                border-radius: 8px;
                border-left: 4px solid #c33;
                margin: 10px 0;
                font-size: 0.9rem;
                display: flex;
                align-items: center;
                gap: 8px;
                animation: slideIn 0.3s ease;
            `;
            
            errorDiv.innerHTML = `
                <i class="fas fa-exclamation-circle"></i>
                <span>${message}</span>
            `;
            
            // Insert after form
            editForm.parentNode.insertBefore(errorDiv, editForm.nextSibling);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                errorDiv.style.opacity = '0';
                errorDiv.style.transition = 'opacity 0.5s';
                setTimeout(() => errorDiv.remove(), 500);
            }, 5000);
        }
        
        function showFieldError(fieldName, message) {
            const input = editForm.querySelector(`[name="${fieldName}"]`);
            const parent = input.parentNode;
            
            // Add error class to input
            input.style.borderColor = '#ef4444';
            input.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
            
            // Create error message
            const errorSpan = document.createElement('span');
            errorSpan.className = 'field-error';
            errorSpan.style.cssText = `
                color: #ef4444;
                font-size: 0.85rem;
                margin-top: 4px;
                display: block;
                font-weight: 500;
            `;
            errorSpan.textContent = message;
            
            parent.appendChild(errorSpan);
            
            // Focus on first error field
            if(isValid) {
                input.focus();
                isValid = false;
            }
        }
        
        function clearErrors() {
            // Remove error messages
            document.querySelectorAll('.error-message').forEach(el => el.remove());
            document.querySelectorAll('.field-error').forEach(el => el.remove());
            
            // Reset input styles
            document.querySelectorAll('.form-input').forEach(input => {
                input.style.borderColor = '';
                input.style.boxShadow = '';
            });
        }
        
        // Drag and drop support
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadBox.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadBox.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadBox.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            fileUploadBox.style.borderColor = '#4f46e5';
            fileUploadBox.style.background = '#f5f3ff';
        }
        
        function unhighlight() {
            fileUploadBox.style.borderColor = '';
            fileUploadBox.style.background = '';
        }
        
        fileUploadBox.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if(files.length > 0) {
                fotoInput.files = files;
                fotoInput.dispatchEvent(new Event('change'));
            }
        });
        
        // Format harga input
        const hargaInput = document.querySelector('[name="harga"]');
        hargaInput.addEventListener('blur', function() {
            const value = parseInt(this.value);
            if(!isNaN(value) && value >= 0) {
                this.value = value.toLocaleString('id-ID');
            }
        });
        
        hargaInput.addEventListener('focus', function() {
            this.value = this.value.replace(/\./g, '');
        });
    </script>
</body>
</html>