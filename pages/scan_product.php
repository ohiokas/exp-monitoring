<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$pageTitle = 'Scan Product';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-camera"></i> Scan Product</h1>
        <p class="text-muted">Gunakan kamera untuk scan barcode produk</p>
    </div>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow">
                <div class="card-body">
                    <!-- Tips untuk scanning -->
                    <div class="alert alert-warning mb-3" id="scanning-tips">
                        <small>
                            <i class="bi bi-lightbulb"></i> <strong>Tips Scan Barcode:</strong><br>
                            • <strong>Pencahayaan:</strong> Pastikan ruangan terang, hindari bayangan<br>
                            • <strong>Jarak:</strong> 15-25cm dari kamera ke barcode<br>
                            • <strong>Posisi:</strong> Barcode HARUS horizontal (mendatar) di tengah kotak putih<br>
                            • <strong>Fokus:</strong> Tunggu kamera fokus otomatis, jangan gerakkan<br>
                            • <strong>Alternatif:</strong> Jika gagal terus, gunakan Input Barcode Manual di bawah
                        </small>
                    </div>
                    
                    <div id="reader" style="width: 100%; height: 400px; border: 2px dashed #ccc; margin-bottom: 15px; position: relative; border-radius: 10px; overflow: hidden; background: #000;">
                        <!-- Camera preview, guide box, and scan button will be created here dynamically -->
                    </div>
                    
                    <style>
                        @keyframes pulse {
                            0%, 100% { transform: scale(1); box-shadow: 0 0 20px rgba(40, 167, 69, 0.5); }
                            50% { transform: scale(1.05); box-shadow: 0 0 30px rgba(40, 167, 69, 0.8); }
                        }
                        #captureBtn:hover {
                            transform: scale(1.08) !important;
                            box-shadow: 0 0 40px rgba(40, 167, 69, 1) !important;
                        }
                    </style>
                    
                    <!-- Image Preview -->
                    <div id="imagePreview" style="display: none; margin-bottom: 15px;">
                        <img id="previewImg" style="max-width: 100%; max-height: 300px; border: 2px solid #28a745;">
                        <div class="text-center mt-2">
                            <button id="processScanBtn" class="btn btn-success btn-lg" onclick="processScanImage()">
                                <i class="bi bi-search"></i> Baca Barcode dari Gambar Ini
                            </button>
                            <button id="cancelImageBtn" class="btn btn-secondary" onclick="cancelImage()">
                                <i class="bi bi-x"></i> Batal
                            </button>
                        </div>
                    </div>
                    
                    <div id="scanner-status" class="alert alert-info d-none mb-3"></div>
                    
                    <div class="text-center mb-3">
                        <button id="startBtn" class="btn btn-primary btn-lg">
                            <i class="bi bi-camera-video"></i> Start Scanner
                        </button>
                        <button id="stopBtn" class="btn btn-danger btn-lg" style="display: none;">
                            <i class="bi bi-stop-circle"></i> Stop Scanner
                        </button>
                    </div>
                    
                    <div class="text-center mb-3">
                        <div class="d-grid gap-2">
                            <label for="fileInput" class="btn btn-success btn-lg">
                                <i class="bi bi-image"></i> Scan dari Foto/Gambar
                            </label>
                            <input type="file" id="fileInput" accept="image/*" capture="environment" style="display: none;">
                        </div>
                        <small class="text-muted">Ambil foto barcode atau pilih dari galeri</small>
                    </div>
                    
                    <!-- Manual Barcode Input -->
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title"><i class="bi bi-keyboard"></i> Input Barcode Manual</h6>
                            <p class="text-muted small mb-3">Alternatif jika kamera tidak berfungsi</p>
                            <form id="manualBarcodeForm" class="row g-2">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="manualBarcode" 
                                           placeholder="Masukkan barcode produk..." required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-search"></i> Cari Produk
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div id="productDetail" style="display: none;">
                        <div class="product-detail-card">
                            <h4 class="mb-3"><i class="bi bi-box-seam"></i> Detail Produk</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Barcode:</strong> <span id="detailBarcode"></span></p>
                                    <p><strong>Nama:</strong> <span id="detailNama"></span></p>
                                    <p><strong>Type:</strong> <span id="detailType"></span></p>
                                </div>
                            </div>
                            
                            <h5 class="mt-3 mb-2">Stock & Expired Date:</h5>
                            <div id="stockList"></div>
                            
                            <div class="mt-3">
                                <button class="btn btn-success" onclick="showAddStockModal()">
                                    <i class="bi bi-plus-circle"></i> Tambah Qty & Exp
                                </button>
                                <button class="btn btn-secondary" onclick="resetScan()">
                                    <i class="bi bi-arrow-clockwise"></i> Scan Lagi
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Stock -->
<div class="modal fade" id="addStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Stock & Expired Date</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addStockForm">
                <div class="modal-body">
                    <input type="hidden" id="stockProductId" name="product_id">
                    <input type="hidden" id="stockBarcode" name="barcode">
                    
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="qty" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal Expired</label>
                        <input type="date" class="form-control" name="tanggal_exp" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Stock -->
<div class="modal fade" id="editStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStockForm">
                <div class="modal-body">
                    <input type="hidden" id="editStockId" name="stock_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="editQty" name="qty" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal Expired</label>
                        <input type="date" class="form-control" id="editTanggalExp" name="tanggal_exp" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2@1.8.4/dist/quagga.min.js"></script>
<script>
let html5QrCode = null;
let scanning = false;
let currentProductId = null;
let currentBarcode = null;

let currentFile = null;

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Initializing event listeners...');
    
    document.getElementById('startBtn').addEventListener('click', startScanner);
    document.getElementById('stopBtn').addEventListener('click', stopScanner);
    document.getElementById('fileInput').addEventListener('change', handleFileSelect);
    
    // Add event listeners with error checking
    const processScanBtn = document.getElementById('processScanBtn');
    const cancelImageBtn = document.getElementById('cancelImageBtn');
    
    if (processScanBtn) {
        processScanBtn.addEventListener('click', function() {
            console.log('✅ Process Scan button clicked!');
            processScanImage();
        });
        console.log('✅ processScanBtn listener attached');
    } else {
        console.error('❌ processScanBtn not found!');
    }
    
    if (cancelImageBtn) {
        cancelImageBtn.addEventListener('click', function() {
            console.log('✅ Cancel button clicked!');
            cancelImage();
        });
        console.log('✅ cancelImageBtn listener attached');
    } else {
        console.error('❌ cancelImageBtn not found!');
    }
    
    console.log('✅ All event listeners initialized');
});

function startScanner() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        showError('Browser Anda tidak mendukung akses kamera');
        return;
    }
    
    // Request camera access and show preview only (no auto-scan)
    navigator.mediaDevices.getUserMedia({ 
        video: { 
            facingMode: 'environment',
            width: { ideal: 1920 },
            height: { ideal: 1080 }
        } 
    })
    .then(function(stream) {
        scanning = true;
        
        // Create video element to show camera preview
        const readerDiv = document.getElementById('reader');
        readerDiv.innerHTML = ''; // Clear previous content
        
        const video = document.createElement('video');
        video.id = 'cameraVideo';
        video.setAttribute('playsinline', '');
        video.style.width = '100%';
        video.style.height = '100%';
        video.style.objectFit = 'cover';
        video.srcObject = stream;
        video.play();
        
        readerDiv.appendChild(video);
        
        // Create guide box overlay
        const guideBox = document.createElement('div');
        guideBox.id = 'activeGuideBox';
        guideBox.style.cssText = 'position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 70%; height: 40%; border: 3px solid #28a745; border-radius: 10px; z-index: 999; box-shadow: 0 0 0 9999px rgba(0,0,0,0.5); pointer-events: none;';
        
        const guideLabel = document.createElement('div');
        guideLabel.style.cssText = 'position: absolute; top: -30px; left: 50%; transform: translateX(-50%); background: rgba(40, 167, 69, 0.9); color: white; padding: 5px 15px; border-radius: 5px; font-weight: bold; white-space: nowrap;';
        guideLabel.innerHTML = '<i class="bi bi-arrow-down"></i> Posisikan Barcode di Sini <i class="bi bi-arrow-down"></i>';
        guideBox.appendChild(guideLabel);
        
        readerDiv.appendChild(guideBox);
        
        // Create capture button overlay
        const buttonOverlay = document.createElement('div');
        buttonOverlay.id = 'activeButtonOverlay';
        buttonOverlay.style.cssText = 'position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); z-index: 1000; width: 90%; max-width: 400px;';
        
        const scanButton = document.createElement('button');
        scanButton.id = 'activeScanBtn';
        scanButton.className = 'btn btn-success btn-lg shadow-lg w-100';
        scanButton.style.cssText = 'font-size: 1.3rem; padding: 15px; border-radius: 15px; font-weight: bold; animation: pulse 2s infinite;';
        scanButton.innerHTML = '<i class="bi bi-upc-scan" style="font-size: 1.5rem;"></i> SCAN BARCODE SEKARANG';
        scanButton.onclick = captureAndScan;
        
        const instruction = document.createElement('p');
        instruction.className = 'text-center text-white mt-2 mb-0';
        instruction.style.cssText = 'text-shadow: 2px 2px 4px rgba(0,0,0,0.8); font-weight: bold;';
        instruction.innerHTML = '<i class="bi bi-info-circle"></i> Arahkan barcode ke tengah kotak hijau, lalu klik tombol';
        
        buttonOverlay.appendChild(scanButton);
        buttonOverlay.appendChild(instruction);
        
        readerDiv.appendChild(buttonOverlay);
        
        // Store stream for later use
        window.currentStream = stream;
        
        // Update UI
        document.getElementById('startBtn').style.display = 'none';
        document.getElementById('stopBtn').style.display = 'inline-block';
        
        updateScannerStatus('📹 Kamera aktif! Posisikan barcode di tengah kotak hijau, lalu klik tombol "SCAN BARCODE SEKARANG"', 'success');
        
        console.log('✅ Camera started, button and guide box created!');
    })
    .catch(function(err) {
        showError('Error starting camera: ' + err.message);
        console.error('Camera error:', err);
    });
}

function stopScanner() {
    if (scanning && window.currentStream) {
        // Stop all tracks in the stream
        window.currentStream.getTracks().forEach(track => track.stop());
        window.currentStream = null;
        
        scanning = false;
        document.getElementById('startBtn').style.display = 'inline-block';
        document.getElementById('stopBtn').style.display = 'none';
        
        // Clear reader div (removes video, button, and guide box)
        const readerDiv = document.getElementById('reader');
        if (readerDiv) {
            readerDiv.innerHTML = '';
        }
        
        updateScannerStatus('Scanner dihentikan', 'info');
        console.log('✅ Camera stopped and cleared');
    }
}

// Auto-scan functions removed - now using manual capture button only

function updateScannerStatus(message, type = 'info') {
    const statusEl = document.getElementById('scanner-status');
    if (statusEl) {
        statusEl.textContent = message;
        statusEl.className = 'alert alert-' + type + ' mb-3';
        statusEl.classList.remove('d-none');
    } else {
        console.error('❌ scanner-status element not found');
    }
}

function handleFileSelect(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    console.log('📁 File selected:', file.name, 'Size:', file.size, 'Type:', file.type);
    
    // Validate file type
    if (!file.type.startsWith('image/')) {
        alert('File harus berupa gambar!');
        event.target.value = '';
        return;
    }
    
    // Store file for later processing
    currentFile = file;
    
    // Show image preview
    const reader = new FileReader();
    reader.onload = function(e) {
        const previewDiv = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const readerDiv = document.getElementById('reader');
        
        if (previewImg && previewDiv) {
            previewImg.src = e.target.result;
            previewDiv.style.display = 'block';
            console.log('🖼️ Image preview loaded');
        }
        
        // Hide reader area
        if (readerDiv) {
            readerDiv.style.display = 'none';
        }
        
        // Show instruction
        updateScannerStatus('📷 Gambar berhasil diupload! Klik tombol hijau "Baca Barcode dari Gambar Ini" untuk memproses.', 'success');
    };
    reader.readAsDataURL(file);
    
    // Stop camera scanner if running
    if (html5QrCode && scanning) {
        html5QrCode.stop().then(() => {
            scanning = false;
            const startBtn = document.getElementById('startBtn');
            const stopBtn = document.getElementById('stopBtn');
            if (startBtn) startBtn.style.display = 'inline-block';
            if (stopBtn) stopBtn.style.display = 'none';
        }).catch(err => console.error('Error stopping:', err));
    }
}

// Make these functions global so onclick can access them
window.cancelImage = function() {
    console.log('🚫 Cancel image clicked');
    
    const previewDiv = document.getElementById('imagePreview');
    const readerDiv = document.getElementById('reader');
    const fileInput = document.getElementById('fileInput');
    const statusEl = document.getElementById('scanner-status');
    
    if (previewDiv) previewDiv.style.display = 'none';
    if (readerDiv) readerDiv.style.display = 'block';
    if (fileInput) fileInput.value = '';
    
    currentFile = null;
    updateScannerStatus('Upload dibatalkan', 'info');
    
    setTimeout(() => {
        if (statusEl) statusEl.classList.add('d-none');
    }, 2000);
}

window.processScanImage = function() {
    console.log('🔍 Process scan image button clicked!');
    
    if (!currentFile) {
        alert('Tidak ada gambar untuk diproses! Silakan upload gambar terlebih dahulu.');
        console.error('❌ No file to process');
        return;
    }
    
    console.log('📁 Processing image:', currentFile.name);
    
    // Disable button to prevent double click
    const processBtn = document.getElementById('processScanBtn');
    if (processBtn) {
        processBtn.disabled = true;
        processBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
    }
    
    scanImageFile(currentFile);
}

// Capture and scan function for camera button
window.captureAndScan = function() {
    console.log('📸 Capture and scan button clicked!');
    
    if (!scanning || !window.currentStream) {
        alert('Kamera tidak aktif! Silakan start scanner terlebih dahulu.');
        return;
    }
    
    // Disable button
    const captureBtn = document.getElementById('activeScanBtn');
    if (captureBtn) {
        captureBtn.disabled = true;
        captureBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
    }
    
    updateScannerStatus('📸 Mengambil gambar dan membaca barcode...', 'warning');
    
    try {
        // Get video element
        const videoElement = document.getElementById('cameraVideo');
        
        if (!videoElement) {
            throw new Error('Video element not found');
        }
        
        console.log('📹 Video size:', videoElement.videoWidth, 'x', videoElement.videoHeight);
        
        // Create canvas to capture frame
        const canvas = document.createElement('canvas');
        canvas.width = videoElement.videoWidth;
        canvas.height = videoElement.videoHeight;
        const context = canvas.getContext('2d');
        context.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
        
        console.log('🖼️ Canvas created:', canvas.width, 'x', canvas.height);
        
        // Show preview of captured image
        const capturedImageUrl = canvas.toDataURL('image/jpeg', 0.95);
        
        // Display preview
        const previewDiv = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        
        if (previewDiv && previewImg) {
            previewImg.src = capturedImageUrl;
            previewDiv.style.display = 'block';
            console.log('🖼️ Image preview shown');
        }
        
        // Convert canvas to blob
        canvas.toBlob(function(blob) {
            if (!blob) {
                updateScannerStatus('❌ Gagal mengambil gambar', 'danger');
                if (captureBtn) {
                    captureBtn.disabled = false;
                    captureBtn.innerHTML = '<i class="bi bi-upc-scan"></i> SCAN BARCODE SEKARANG';
                }
                return;
            }
            
            // Create file from blob
            const file = new File([blob], 'camera-capture.jpg', { type: 'image/jpeg' });
            console.log('📁 Captured image:', file.name, file.size);
            
            // Stop camera
            stopScanner();
            
            // Store file for manual processing
            currentFile = file;
            
            // Automatically try to scan the captured image
            updateScannerStatus('📷 Gambar berhasil diambil! Sedang membaca barcode...', 'info');
            scanImageFile(file);
            
        }, 'image/jpeg', 0.95);
        
    } catch (err) {
        console.error('❌ Error capturing:', err);
        updateScannerStatus('❌ Gagal mengambil gambar: ' + err.message, 'danger');
        
        if (captureBtn) {
            captureBtn.disabled = false;
            captureBtn.innerHTML = '<i class="bi bi-upc-scan"></i> SCAN BARCODE SEKARANG';
        }
    }
}

function scanImageFile(file) {
    console.log('🔍 Starting barcode scan from image...');
    
    // Show loading
    updateScannerStatus('📷 Sedang membaca barcode dari gambar, mohon tunggu...', 'warning');
    
    // Try Quagga first (better for 1D barcodes like EAN, UPC, CODE-128)
    scanWithQuagga(file)
        .then(barcode => {
            console.log('✅ Barcode detected with Quagga:', barcode);
            updateScannerStatus('✅ Barcode berhasil terbaca: ' + barcode, 'success');
            
            // Search product
            setTimeout(() => {
                searchProduct(barcode);
                const previewDiv = document.getElementById('imagePreview');
                if (previewDiv) previewDiv.style.display = 'none';
                const readerDiv = document.getElementById('reader');
                if (readerDiv) readerDiv.style.display = 'block';
            }, 1000);
            
            // Reset file input
            const fileInput = document.getElementById('fileInput');
            if (fileInput) fileInput.value = '';
            currentFile = null;
        })
        .catch(err => {
            console.log('⚠️ Quagga failed, trying Html5Qrcode...', err);
            // Fallback to Html5Qrcode
            scanWithHtml5Qrcode(file);
        });
}

function scanWithQuagga(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                console.log('🖼️ Image loaded for Quagga:', img.width, 'x', img.height);
                
                Quagga.decodeSingle({
                    src: e.target.result,
                    numOfWorkers: 0,
                    inputStream: {
                        size: Math.min(img.width, 1920)
                    },
                    decoder: {
                        readers: [
                            'ean_reader',
                            'ean_8_reader',
                            'code_128_reader',
                            'code_39_reader',
                            'code_39_vin_reader',
                            'codabar_reader',
                            'upc_reader',
                            'upc_e_reader',
                            'i2of5_reader'
                        ]
                    },
                    locate: true,
                    locator: {
                        patchSize: 'medium',
                        halfSample: true
                    }
                }, function(result) {
                    if (result && result.codeResult && result.codeResult.code) {
                        console.log('✅ Quagga result:', result.codeResult);
                        resolve(result.codeResult.code);
                    } else {
                        console.log('❌ Quagga: No barcode found');
                        reject(new Error('No barcode detected by Quagga'));
                    }
                });
            };
            img.onerror = function() {
                reject(new Error('Failed to load image'));
            };
            img.src = e.target.result;
        };
        
        reader.onerror = function() {
            reject(new Error('Failed to read file'));
        };
        
        reader.readAsDataURL(file);
    });
}

function scanWithHtml5Qrcode(file) {
    console.log('🔍 Trying Html5Qrcode scanner...');
    
    // Create temporary element for scanning
    const tempDiv = document.createElement('div');
    tempDiv.id = 'temp-scanner-' + Date.now();
    tempDiv.style.display = 'none';
    document.body.appendChild(tempDiv);
    
    // Use Html5Qrcode for file scanning
    const fileScanner = new Html5Qrcode(tempDiv.id);
    
    // Scan the file with configuration
    fileScanner.scanFile(file, true)
        .then(decodedText => {
            console.log('✅ Barcode detected:', decodedText);
            updateScannerStatus('✅ Barcode berhasil terbaca: ' + decodedText, 'success');
            
            // Clean up
            try {
                if (document.body.contains(tempDiv)) {
                    document.body.removeChild(tempDiv);
                }
            } catch (e) {
                console.error('Error removing temp div:', e);
            }
            
            // Re-enable button
            const processBtn = document.getElementById('processScanBtn');
            if (processBtn) {
                processBtn.disabled = false;
                processBtn.innerHTML = '<i class="bi bi-search"></i> Baca Barcode dari Gambar Ini';
            }
            
            // Search product
            setTimeout(() => {
                searchProduct(decodedText);
                const previewDiv = document.getElementById('imagePreview');
                if (previewDiv) previewDiv.style.display = 'none';
                const readerDiv = document.getElementById('reader');
                if (readerDiv) readerDiv.style.display = 'block';
            }, 1000);
            
            // Reset file input
            const fileInput = document.getElementById('fileInput');
            if (fileInput) fileInput.value = '';
            currentFile = null;
        })
        .catch(err => {
            console.error('❌ Error scanning file:', err);
            
            // Show detailed error with options
            Swal.fire({
                icon: 'error',
                title: 'Barcode Tidak Terbaca',
                html: `
                    <p><strong>Kemungkinan penyebab:</strong></p>
                    <ul style="text-align: left; padding-left: 20px;">
                        <li>Barcode terlalu blur atau tidak fokus</li>
                        <li>Pencahayaan kurang terang</li>
                        <li>Barcode terlalu kecil di gambar</li>
                        <li>Format barcode tidak didukung</li>
                    </ul>
                    <p><strong>Solusi:</strong></p>
                    <ul style="text-align: left; padding-left: 20px;">
                        <li>Coba scan ulang dengan jarak lebih dekat (15-20cm)</li>
                        <li>Pastikan pencahayaan terang</li>
                        <li>Tunggu kamera fokus sebelum klik scan</li>
                        <li>Atau gunakan <strong>Input Barcode Manual</strong> di bawah</li>
                    </ul>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-arrow-clockwise"></i> Coba Scan Lagi',
                cancelButtonText: '<i class="bi bi-keyboard"></i> Input Manual',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Reset and try again
                    resetScan();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // Focus on manual input
                    const manualInput = document.getElementById('manualBarcode');
                    if (manualInput) {
                        manualInput.focus();
                        manualInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
            
            updateScannerStatus('❌ Gagal membaca barcode dari gambar. Silakan coba lagi atau gunakan Input Manual.', 'danger');
            
            // Clean up
            try {
                if (document.body.contains(tempDiv)) {
                    document.body.removeChild(tempDiv);
                }
            } catch (e) {
                console.error('Error removing temp div:', e);
            }
            
            // Re-enable button
            const processBtn = document.getElementById('processScanBtn');
            if (processBtn) {
                processBtn.disabled = false;
                processBtn.innerHTML = '<i class="bi bi-search"></i> Baca Barcode dari Gambar Ini';
            }
        });
}

function searchProduct(barcode) {
    showLoading();
    
    fetch('api/get_product.php?barcode=' + encodeURIComponent(barcode))
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                displayProductDetail(data.product);
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Produk Tidak Ditemukan',
                    text: 'Barcode: ' + barcode + ' belum terdaftar',
                    confirmButtonText: 'OK'
                }).then(() => {
                    resetScan();
                });
            }
        })
        .catch(error => {
            hideLoading();
            showError('Terjadi kesalahan: ' + error.message);
        });
}

function displayProductDetail(product) {
    currentProductId = product.id;
    currentBarcode = product.barcode;
    
    console.log('📦 Displaying product:', product);
    
    // Hide reader area (camera/black screen)
    const readerDiv = document.getElementById('reader');
    if (readerDiv) {
        readerDiv.style.display = 'none';
    }
    
    // Hide scanner status
    const statusEl = document.getElementById('scanner-status');
    if (statusEl) {
        statusEl.classList.add('d-none');
    }
    
    // Hide start/stop buttons
    const startBtn = document.getElementById('startBtn');
    const stopBtn = document.getElementById('stopBtn');
    if (startBtn) startBtn.style.display = 'none';
    if (stopBtn) stopBtn.style.display = 'none';
    
    // Fill product details
    document.getElementById('detailBarcode').textContent = product.barcode;
    document.getElementById('detailNama').textContent = product.nama;
    document.getElementById('detailType').textContent = product.type.toUpperCase();
    
    let stockHtml = '';
    if (product.stocks && product.stocks.length > 0) {
        product.stocks.forEach(stock => {
            stockHtml += `
                <div class="stock-item">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <p class="mb-1"><strong>Qty:</strong> ${stock.qty}</p>
                            <p class="mb-0"><strong>Exp:</strong> ${stock.tanggal_exp}</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-sm btn-warning" onclick="editStock(${stock.id}, ${stock.qty}, '${stock.tanggal_exp}')">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteStock(${stock.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
    } else {
        stockHtml = '<p class="text-muted">Belum ada stock untuk produk ini</p>';
    }
    
    document.getElementById('stockList').innerHTML = stockHtml;
    
    // Show product detail
    const productDetailDiv = document.getElementById('productDetail');
    if (productDetailDiv) {
        productDetailDiv.style.display = 'block';
        // Scroll to product detail
        productDetailDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    console.log('✅ Product detail displayed');
}

function showAddStockModal() {
    document.getElementById('stockProductId').value = currentProductId;
    document.getElementById('stockBarcode').value = currentBarcode;
    new bootstrap.Modal(document.getElementById('addStockModal')).show();
}

function editStock(stockId, qty, tanggalExp) {
    document.getElementById('editStockId').value = stockId;
    document.getElementById('editQty').value = qty;
    document.getElementById('editTanggalExp').value = tanggalExp;
    new bootstrap.Modal(document.getElementById('editStockModal')).show();
}

function deleteStock(stockId) {
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Hapus stock ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading();
            fetch('api/delete_stock.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ stock_id: stockId })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showSuccess('Stock berhasil dihapus');
                    searchProduct(currentBarcode);
                } else {
                    showError(data.message);
                }
            });
        }
    });
}

document.getElementById('addStockForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    showLoading();
    fetch('api/add_stock.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('addStockModal')).hide();
            showSuccess('Stock berhasil ditambahkan');
            searchProduct(currentBarcode);
            this.reset();
        } else {
            showError(data.message);
        }
    });
});

document.getElementById('editStockForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    showLoading();
    fetch('api/update_stock.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('editStockModal')).hide();
            showSuccess('Stock berhasil diupdate');
            searchProduct(currentBarcode);
        } else {
            showError(data.message);
        }
    });
});

function resetScan() {
    console.log('🔄 Resetting scan...');
    
    // Hide product detail
    document.getElementById('productDetail').style.display = 'none';
    currentProductId = null;
    currentBarcode = null;
    document.getElementById('manualBarcode').value = '';
    
    // Show reader area again
    const readerDiv = document.getElementById('reader');
    if (readerDiv) {
        readerDiv.style.display = 'block';
        readerDiv.innerHTML = ''; // Clear any previous content
    }
    
    // Show start button
    const startBtn = document.getElementById('startBtn');
    if (startBtn) {
        startBtn.style.display = 'inline-block';
    }
    
    // Hide stop button
    const stopBtn = document.getElementById('stopBtn');
    if (stopBtn) {
        stopBtn.style.display = 'none';
    }
    
    // Clear status
    const statusEl = document.getElementById('scanner-status');
    if (statusEl) {
        statusEl.classList.add('d-none');
    }
    
    console.log('✅ Reset complete, ready to scan again');
}

// Manual barcode input
document.getElementById('manualBarcodeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const barcode = document.getElementById('manualBarcode').value.trim();
    
    if (barcode) {
        // Stop camera if running
        if (scanning) {
            stopScanner();
        }
        searchProduct(barcode);
    }
});
</script>

<?php include '../includes/footer.php'; ?>
