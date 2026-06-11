<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$pageTitle = 'Kalender Expired Produk';
include '../includes/header.php';
?>

<style>
    #calendar {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .fc-event {
        cursor: pointer;
        border-radius: 6px;
        font-size: 12px;
        padding: 2px 6px;
    }
    
    .expired-event {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
    }
    
    .near-expiry-event {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
        color: #000 !important;
    }
    
    .good-event {
        background-color: #28a745 !important;
        border-color: #28a745 !important;
    }
    
    .calendar-legend {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .legend-color {
        width: 20px;
        height: 20px;
        border-radius: 4px;
    }
    
    .event-modal .modal-header {
        padding: 1rem;
    }
    
    .event-modal .modal-body {
        padding: 1rem;
    }
    
    .product-info {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
    }
    
    .status-badge {
        font-size: 14px;
        padding: 6px 12px;
        border-radius: 20px;
    }
    
    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }
    
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: bold;
    }
    
    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }
</style>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-calendar-event"></i> Kalender Expired Produk</h1>
        <p class="text-muted">Lihat tanggal expired produk dan klik untuk detail</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-card">
        <h5 class="mb-3"><i class="bi bi-graph-up"></i> Statistik Bulan Ini</h5>
        <div class="stats-grid" id="statsGrid">
            <div class="stat-item">
                <div class="stat-number" id="totalProducts">-</div>
                <div class="stat-label">Total Produk</div>
            </div>
            <div class="stat-item">
                <div class="stat-number text-warning" id="nearExpiryCount">-</div>
                <div class="stat-label">Hampir Expired</div>
            </div>
            <div class="stat-item">
                <div class="stat-number text-danger" id="expiredCount">-</div>
                <div class="stat-label">Sudah Expired</div>
            </div>
            <div class="stat-item">
                <div class="stat-number text-success" id="goodCount">-</div>
                <div class="stat-label">Kondisi Baik</div>
            </div>
        </div>
    </div>
    
    <!-- Calendar Legend -->
    <div class="calendar-legend">
        <div class="legend-item">
            <div class="legend-color" style="background-color: #dc3545;"></div>
            <span>Expired</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background-color: #ffc107;"></div>
            <span>Hampir Expired (≤30 hari)</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background-color: #28a745;"></div>
            <span>Kondisi Baik</span>
        </div>
    </div>
    
    <!-- Calendar -->
    <div class="card shadow">
        <div class="card-body">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- Event Detail Modal -->
<div class="modal fade event-modal" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" id="modalHeader">
                <h5 class="modal-title" id="modalTitle">Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>
</div>

<!-- Withdrawal Modal -->
<div class="modal fade" id="withdrawalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-box-arrow-right"></i> Proses Penarikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="withdrawalForm">
                <div class="modal-body">
                    <input type="hidden" id="withdrawalStockId" name="stock_id">
                    <input type="hidden" id="withdrawalProductId" name="product_id">
                    
                    <div class="product-info" id="withdrawalProductInfo">
                        <!-- Product info will be loaded here -->
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah yang Ditarik</label>
                        <input type="number" class="form-control" id="withdrawalQty" name="qty" min="1" required>
                        <small class="text-muted">Maksimal: <span id="maxQty">-</span> pcs</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alasan Penarikan</label>
                        <select class="form-control" id="withdrawalReason" name="reason" required>
                            <option value="">Pilih alasan</option>
                            <option value="expired">Expired</option>
                            <option value="damaged">Rusak</option>
                            <option value="recall">Recall</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="otherReasonDiv" style="display: none;">
                        <label class="form-label">Alainnya (sebutkan)</label>
                        <input type="text" class="form-control" id="otherReasonText" name="other_reason">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-box-arrow-right"></i> Proses Penarikan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const eventModal = new bootstrap.Modal(document.getElementById('eventModal'));
    const withdrawalModal = new bootstrap.Modal(document.getElementById('withdrawalModal'));
    
    // Initialize FullCalendar
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek,listMonth'
        },
        locale: 'id',
        height: 'auto',
        eventClick: function(info) {
            showEventDetails(info.event.extendedProps);
        },
        datesSet: function(info) {
            loadStatistics(info.start);
            loadEvents(info.start);
        }
    });
    
    calendar.render();
    
    // Load initial data
    loadStatistics(calendar.getDate());
    loadEvents(calendar.getDate());
    
    function loadEvents(date) {
        const month = date.getMonth() + 1;
        const year = date.getFullYear();
        
        fetch(`api/get_calendar_events.php?month=${month}&year=${year}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    calendar.removeAllEvents();
                    calendar.addEventSource(data.events);
                } else {
                    showError('Gagal memuat data: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Terjadi kesalahan saat memuat data');
            });
    }
    
    function loadStatistics(date) {
        const month = date.getMonth() + 1;
        const year = date.getFullYear();
        
        fetch(`api/get_calendar_events.php?month=${month}&year=${year}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const events = data.events;
                    let totalProducts = 0;
                    let nearExpiryCount = 0;
                    let expiredCount = 0;
                    let goodCount = 0;
                    
                    events.forEach(event => {
                        const props = event.extendedProps;
                        totalProducts += props.qty;
                        
                        if (props.is_expired) {
                            expiredCount += props.qty;
                        } else if (props.is_near_expiry) {
                            nearExpiryCount += props.qty;
                        } else {
                            goodCount += props.qty;
                        }
                    });
                    
                    document.getElementById('totalProducts').textContent = totalProducts;
                    document.getElementById('nearExpiryCount').textContent = nearExpiryCount;
                    document.getElementById('expiredCount').textContent = expiredCount;
                    document.getElementById('goodCount').textContent = goodCount;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
    
    function showEventDetails(eventData) {
        const modalBody = document.getElementById('modalBody');
        const modalHeader = document.getElementById('modalHeader');
        const modalTitle = document.getElementById('modalTitle');
        
        // Determine status
        let statusClass = 'bg-success';
        let statusText = 'Kondisi Baik';
        let headerClass = 'bg-success';
        
        if (eventData.is_expired) {
            statusClass = 'bg-danger';
            statusText = 'EXPIRED';
            headerClass = 'bg-danger';
        } else if (eventData.is_near_expiry) {
            statusClass = 'bg-warning';
            statusText = 'Hampir Expired';
            headerClass = 'bg-warning';
        }
        
        modalHeader.className = 'modal-header text-white ' + headerClass;
        modalTitle.innerHTML = `<i class="bi bi-box-seam"></i> ${eventData.nama}`;
        
        modalBody.innerHTML = `
            <div class="product-info">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Barcode:</strong> ${eventData.barcode}</p>
                        <p><strong>Nama:</strong> ${eventData.nama}</p>
                        <p><strong>Type:</strong> <span class="badge bg-info">${eventData.type.toUpperCase()}</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Quantity:</strong> ${eventData.qty} pcs</p>
                        <p><strong>Tanggal Expired:</strong> ${formatDate(eventData.tanggal_exp)}</p>
                        <p><strong>Status:</strong> <span class="badge ${statusClass}">${statusText}</span></p>
                    </div>
                </div>
                ${eventData.days_left >= 0 ? `<p><strong>Sisa Hari:</strong> ${eventData.days_left} hari</p>` : '<p><strong>Terlambat:</strong> ' + Math.abs(eventData.days_left) + ' hari</p>'}
            </div>
            
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="viewProductDetail(${eventData.product_id})">
                    <i class="bi bi-eye"></i> Lihat Detail Produk
                </button>
                <button class="btn btn-warning" onclick="editStock(${eventData.stock_id})">
                    <i class="bi bi-pencil"></i> Edit Stock
                </button>
                ${eventData.is_expired ? `<button class="btn btn-danger" onclick="showWithdrawalModal(${eventData.stock_id}, ${eventData.product_id})">
                    <i class="bi bi-box-arrow-right"></i> Proses Penarikan
                </button>` : ''}
            </div>
        `;
        
        eventModal.show();
    }
    
    window.showWithdrawalModal = function(stockId, productId) {
        document.getElementById('withdrawalStockId').value = stockId;
        document.getElementById('withdrawalProductId').value = productId;
        
        // Find the event data
        const events = calendar.getEvents();
        const event = events.find(e => e.extendedProps.stock_id === stockId);
        
        if (event) {
            const props = event.extendedProps;
            document.getElementById('withdrawalQty').max = props.qty;
            document.getElementById('withdrawalQty').value = props.qty;
            document.getElementById('maxQty').textContent = props.qty;
            
            document.getElementById('withdrawalProductInfo').innerHTML = `
                <h6>${props.nama}</h6>
                <p class="mb-0">Barcode: ${props.barcode} | Qty: ${props.qty} | Exp: ${formatDate(props.tanggal_exp)}</p>
            `;
        }
        
        eventModal.hide();
        withdrawalModal.show();
    };
    
    window.viewProductDetail = function(productId) {
        window.location.href = `detail_product.php?id=${productId}`;
    };
    
    window.editStock = function(stockId) {
        window.location.href = `edit_stock.php?id=${stockId}`;
    };
    
    // Handle withdrawal form
    document.getElementById('withdrawalReason').addEventListener('change', function() {
        const otherReasonDiv = document.getElementById('otherReasonDiv');
        const otherReasonText = document.getElementById('otherReasonText');
        
        if (this.value === 'other') {
            otherReasonDiv.style.display = 'block';
            otherReasonText.required = true;
        } else {
            otherReasonDiv.style.display = 'none';
            otherReasonText.required = false;
            otherReasonText.value = '';
        }
    });
    
    document.getElementById('withdrawalForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        showLoading();
        fetch('api/process_penarikan.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showSuccess('Penarikan berhasil diproses');
                withdrawalModal.hide();
                setTimeout(() => {
                    calendar.refetch();
                    loadStatistics(calendar.getDate());
                }, 1000);
            } else {
                showError(data.message);
            }
        })
        .catch(error => {
            hideLoading();
            showError('Terjadi kesalahan: ' + error.message);
        });
    });
    
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', { 
            day: 'numeric', 
            month: 'long', 
            year: 'numeric' 
        });
    }
});
</script>
