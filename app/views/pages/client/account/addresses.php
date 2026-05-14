<!-- Leaflet.js for Interactive Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
/* Base Account CSS from myAccount.php for consistency */
.acc-wrapper { padding: 60px 0; background-color: #f8fafc; font-family: 'Inter', sans-serif; }
.acc-sidebar { background: #ffffff; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); margin-bottom: 30px; }
.acc-nav-list { list-style: none; padding: 0; margin: 0; }
.acc-nav-item { margin-bottom: 8px; }
.acc-nav-link { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #475569; font-weight: 500; border-radius: 10px; text-decoration: none; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
.acc-nav-link i { font-size: 18px; color: #94a3b8; transition: color 0.2s; width: 24px; text-align: center; }
.acc-nav-link:hover, .acc-nav-link.active { background-color: #eff6ff; color: #2563eb; }
.acc-nav-link:hover i, .acc-nav-link.active i { color: #2563eb; }
.acc-card { background: #ffffff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); margin-bottom: 30px; }

/* Address Specific CSS */
.address-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 24px; margin-bottom: 24px; }
.address-header h4 { margin: 0; font-size: 20px; font-weight: 700; color: #0f172a; }
.acc-btn-add { display: inline-flex; align-items: center; gap: 8px; background-color: #2563eb; color: #ffffff; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
.acc-btn-add:hover { background-color: #1d4ed8; color: white; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }

.address-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
.address-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; position: relative; transition: all 0.2s ease; display: flex; flex-direction: row; gap: 24px; align-items: flex-start; overflow: hidden; }
.address-card:hover { border-color: #cbd5e1; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
.address-card.default { border-color: #ef4444; background: #fef2f2; }

/* Content side */
.address-content { flex: 1; display: flex; flex-direction: column; gap: 8px; }
.address-badge { position: absolute; top: 12px; right: 12px; background: #ef4444; color: white; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 100px; display: flex; align-items: center; gap: 4px; z-index: 2; box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2); }
.address-name { font-size: 16px; font-weight: 700; color: #0f172a; margin: 0; }
.address-phone { font-size: 14px; color: #475569; margin: 0; }
.address-line { font-size: 15px; color: #1e293b; margin: 0; line-height: 1.5; }
.address-actions { display: flex; gap: 16px; margin-top: 12px; padding-top: 16px; border-top: 1px dashed #cbd5e1; }
.address-actions a { font-size: 14px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px; cursor: pointer;}
.address-actions .action-default { color: #10b981; }
.address-actions .action-default:hover { color: #059669; }
.address-actions .action-edit { color: #2563eb; }
.address-actions .action-edit:hover { color: #1d4ed8; }
.address-actions .action-delete { color: #ef4444; }
.address-actions .action-delete:hover { color: #dc2626; }

/* Map side */
.address-map-container { width: 220px; height: 140px; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; background: #f1f5f9; position: relative; flex-shrink: 0; }
.address-map-container iframe { width: 100%; height: 100%; border: none; }

/* Modal Map Preview / Interactive */
.modal-map-preview { width: 100%; height: 260px; border-radius: 12px; overflow: hidden; border: 1px solid #cbd5e1; margin-top: 16px; background: #f8fafc; position: relative; z-index: 1; }
.modal-map-preview .leaflet-container { width: 100%; height: 100%; z-index: 1; }
.modal-map-placeholder { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8; font-size: 13px; text-align: center; padding: 20px; z-index: 2; pointer-events: none; background: rgba(248, 250, 252, 0.8); }
.modal-map-placeholder i { font-size: 24px; margin-bottom: 8px; }

/* Custom Search Button integration */
.address-input-group { position: relative; display: flex; gap: 8px; }
.btn-map-search { background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px; color: #475569; cursor: pointer; transition: all 0.2s; }
.btn-map-search:hover { background: #e2e8f0; color: #0f172a; }

.map-tip { font-size: 11px; color: #2563eb; margin-top: 6px; display: flex; align-items: center; gap: 4px; font-weight: 500; }

@media (max-width: 768px) {
    .address-card { flex-direction: column; }
    .address-map-container { width: 100%; height: 180px; }
}

/* Modal CSS */
.acc-modal-content { border-radius: 20px; border: none; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
.acc-modal-header { background: #f8fafc; padding: 24px 30px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
.acc-modal-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
.acc-btn-close { background: none; border: none; font-size: 24px; color: #94a3b8; cursor: pointer; transition: color 0.2s; padding: 0; line-height: 1; }
.acc-btn-close:hover { color: #ef4444; }
.acc-modal-body { padding: 30px; }
.acc-form-group { margin-bottom: 20px; }
.acc-form-label { display: block; font-size: 14px; font-weight: 600; color: #475569; margin-bottom: 8px; }
.acc-form-control { width: 100%; padding: 12px 16px; background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; color: #0f172a; transition: all 0.2s; }
.acc-form-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15); }
.acc-form-check { display: flex; align-items: center; gap: 8px; margin-top: 8px; user-select: none; cursor: pointer;}
.acc-form-check input { width: 18px; height: 18px; cursor: pointer; }
.acc-form-check label { font-size: 15px; color: #334155; cursor: pointer; margin: 0;}
.acc-modal-footer { display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; padding-top: 24px; border-top: 1px solid #f1f5f9; }
.acc-btn-cancel { background: #f1f5f9; color: #475569; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 15px; cursor: pointer; transition: background 0.2s; }
.acc-btn-cancel:hover { background: #e2e8f0; }
.acc-btn-save { background: #2563eb; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 600; font-size: 15px; cursor: pointer; transition: all 0.2s; }
.acc-btn-save:hover { background: #1d4ed8; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }
</style>

<section class="acc-wrapper">
    <div class="container">
        <div class="row">
            
            <!-- Sidebar Area -->
            <div class="col-lg-3 col-md-12">
                <div class="acc-sidebar">
                    <ul class="acc-nav-list">
                        <li class="acc-nav-item">
                            <a href="my-account" class="acc-nav-link">
                                <i class="fi-rr-user"></i> Hồ sơ của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-wallet" class="acc-nav-link">
                                <i class="fi-rr-wallet"></i> Ví tiền của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="account/addresses" class="acc-nav-link active">
                                <i class="fi-rr-marker"></i> Sổ địa chỉ
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-order" class="acc-nav-link">
                                <i class="fi-rr-shopping-bag"></i> Lịch sử mua hàng
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-ratings" class="acc-nav-link">
                                <i class="fi-rr-star"></i> Đánh giá & Phản hồi
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 col-md-12">
                <div class="acc-card">
                    
                    <div class="address-header">
                        <h4>Sổ địa chỉ của bạn</h4>
                        <button class="acc-btn-add" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="fi-rr-plus"></i> Thêm địa chỉ mới
                        </button>
                    </div>

                    <?php if (empty($dataAddress)): ?>
                        <div class="address-empty">
                            <i class="fi-rr-marker-cross" style="font-size: 32px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                            Bạn chưa lưu địa chỉ giao hàng nào.
                        </div>
                    <?php else: ?>
                        <div class="address-grid">
                            <?php foreach ($dataAddress as $addr): ?>
                                <div class="address-card <?= $addr['is_default'] == 1 ? 'default' : '' ?>">
                                    <?php if ($addr['is_default'] == 1): ?>
                                        <div class="address-badge">
                                            <i class="fi-rr-check-circle"></i> Mặc định
                                        </div>
                                    <?php endif; ?>

                                    <!-- Content -->
                                    <div class="address-content">
                                        <h5 class="address-name">
                                            <i class="fi-rr-user" style="color: #6366f1"></i> <?= $addr['fullname'] ?>
                                        </h5>
                                        <p class="address-phone"><i class="fi-rr-smartphone" style="color: #f59e0b"></i> <?= $addr['phone'] ?></p>
                                        <p class="address-line"><i class="fi-rr-marker" style="color: #ef4444"></i> <?= $addr['address'] ?></p>

                                        <div class="address-actions">
                                            <?php if ($addr['is_default'] == 0): ?>
                                                <a href="account/setDefaultAddress/<?= $addr['id'] ?>" class="action-default">
                                                    <i class="fi-rr-thumbtack"></i> Mặc định
                                                </a>
                                            <?php endif; ?>
                                            <a href="javascript:void(0)" class="action-edit" 
                                               data-bs-toggle="modal" 
                                               data-bs-target="#editAddressModal"
                                               data-id="<?= $addr['id'] ?>"
                                               data-fullname="<?= htmlspecialchars($addr['fullname']) ?>"
                                               data-phone="<?= htmlspecialchars($addr['phone']) ?>"
                                               data-address="<?= htmlspecialchars($addr['address']) ?>"
                                               data-default="<?= $addr['is_default'] ?>">
                                                <i class="fi-rr-edit"></i> Sửa
                                            </a>
                                            <a href="account/deleteAddress/<?= $addr['id'] ?>" class="action-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa địa chỉ này?');">
                                                <i class="fi-rr-trash"></i> Xóa
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Mini Map -->
                                    <div class="address-map-container">
                                        <iframe 
                                            src="https://maps.google.com/maps?q=<?= urlencode($addr['address']) ?>&output=embed&z=16" 
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content acc-modal-content">
            
            <div class="acc-modal-header">
                <h5 class="acc-modal-title">Thêm địa chỉ giao hàng</h5>
                <button type="button" class="acc-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fi-rr-cross"></i>
                </button>
            </div>

            <div class="acc-modal-body">
                <form action="account/addAddress" method="post">
                    
                    <div class="row">
                        <div class="col-md-6 acc-form-group">
                            <label class="acc-form-label">Họ và tên người nhận</label>
                            <input type="text" name="fullname" class="acc-form-control" placeholder="Nhập họ và tên..." required>
                        </div>
                        <div class="col-md-6 acc-form-group">
                            <label class="acc-form-label">Số điện thoại</label>
                            <input type="text" name="phone" class="acc-form-control" placeholder="Nhập số điện thoại..." required>
                        </div>
                        <div class="col-md-12 acc-form-group">
                            <label class="acc-form-label">Địa chỉ giao hàng chi tiết</label>
                            <div class="address-input-group">
                                <input type="text" id="addressInput" name="address" class="acc-form-control" placeholder="Nhập địa lý hoặc click lên bản đồ..." required>
                                <button type="button" id="btnFindOnMap" class="btn-map-search" title="Tìm vị trí trên bản đồ">
                                    <i class="fi-rr-search-location"></i>
                                </button>
                            </div>
                            <div class="map-tip">
                                <i class="fi-rr-info"></i> Bạn có thể click trực tiếp lên bản đồ để chọn vị trí
                            </div>

                            <!-- Interactive Map -->
                            <div class="modal-map-preview">
                                <div id="addMap" style="width: 100%; height: 100%;"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="acc-form-check">
                                <input type="checkbox" id="is_default" name="is_default" value="1">
                                <label for="is_default">Đặt làm địa chỉ mặc định</label>
                            </div>
                        </div>
                    </div>

                    <div class="acc-modal-footer">
                        <button type="button" class="acc-btn-cancel" data-bs-dismiss="modal">Huỷ bỏ</button>
                        <button type="submit" class="acc-btn-save">Lưu địa chỉ</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Edit Address Modal -->
<div class="modal fade" id="editAddressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content acc-modal-content">
            
            <div class="acc-modal-header">
                <h5 class="acc-modal-title">Chỉnh sửa địa chỉ</h5>
                <button type="button" class="acc-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fi-rr-cross"></i>
                </button>
            </div>

            <div class="acc-modal-body">
                <form id="editAddressForm" action="" method="post">
                    
                    <div class="row">
                        <div class="col-md-6 acc-form-group">
                            <label class="acc-form-label">Họ và tên người nhận</label>
                            <input type="text" id="editFullname" name="fullname" class="acc-form-control" required>
                        </div>
                        <div class="col-md-6 acc-form-group">
                            <label class="acc-form-label">Số điện thoại</label>
                            <input type="text" id="editPhone" name="phone" class="acc-form-control" required>
                        </div>
                        <div class="col-md-12 acc-form-group">
                            <label class="acc-form-label">Địa chỉ giao hàng chi tiết</label>
                            <div class="address-input-group">
                                <input type="text" id="editAddressInput" name="address" class="acc-form-control" placeholder="Nhập địa lý hoặc click lên bản đồ..." required>
                                <button type="button" id="btnEditFindOnMap" class="btn-map-search" title="Tìm vị trí trên bản đồ">
                                    <i class="fi-rr-search-location"></i>
                                </button>
                            </div>
                            <div class="map-tip">
                                <i class="fi-rr-info"></i> Click hoặc kéo ghim đỏ để cập nhật vị trí mới
                            </div>

                            <!-- Interactive Map -->
                            <div class="modal-map-preview">
                                <div id="editMap" style="width: 100%; height: 100%;"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="acc-form-check">
                                <input type="checkbox" id="editIsDefault" name="is_default" value="1">
                                <label for="editIsDefault">Đặt làm địa chỉ mặc định</label>
                            </div>
                        </div>
                    </div>

                    <div class="acc-modal-footer">
                        <button type="button" class="acc-btn-cancel" data-bs-dismiss="modal">Huỷ bỏ</button>
                        <button type="submit" class="acc-btn-save">Lưu thay đổi</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    // Configuration
    const DEFAULT_LAT = 21.0285; // Hanoi
    const DEFAULT_LNG = 105.8542;

    let addMap, addMarker;
    let editMap, editMarker;

    // Helper: Reverse Geocoding using Nominatim
    async function reverseGeocode(lat, lng, inputId) {
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
            const data = await response.json();
            if (data && data.display_name) {
                document.getElementById(inputId).value = data.display_name;
            }
        } catch (error) {
            console.error('Reverse geocoding error:', error);
        }
    }

    // Helper: Geocoding (Address to LatLng)
    async function geocode(address, mapObj, markerObj) {
        if (!address || address.length < 5) return;
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}&limit=1`);
            const data = await response.json();
            if (data && data.length > 0) {
                const { lat, lon } = data[0];
                const newPos = [parseFloat(lat), parseFloat(lon)];
                mapObj.setView(newPos, 16);
                markerObj.setLatLng(newPos);
            }
        } catch (error) {
            console.error('Geocoding error:', error);
        }
    }

    // Initialize Add Map
    const addAddressModal = document.getElementById('addAddressModal');
    if (addAddressModal) {
        addAddressModal.addEventListener('shown.bs.modal', function() {
            if (!addMap) {
                addMap = L.map('addMap').setView([DEFAULT_LAT, DEFAULT_LNG], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(addMap);
                
                addMarker = L.marker([DEFAULT_LAT, DEFAULT_LNG], { draggable: true, icon: L.icon({
                    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                    iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                    iconSize: [25, 41], iconAnchor: [12, 41]
                })}).addTo(addMap);

                addMap.on('click', function(e) {
                    addMarker.setLatLng(e.latlng);
                    reverseGeocode(e.latlng.lat, e.latlng.lng, 'addressInput');
                });

                addMarker.on('dragend', function(e) {
                    reverseGeocode(e.target.getLatLng().lat, e.target.getLatLng().lng, 'addressInput');
                });
            } else {
                addMap.invalidateSize();
            }
        });

        document.getElementById('btnFindOnMap').addEventListener('click', function() {
            geocode(document.getElementById('addressInput').value, addMap, addMarker);
        });
    }

    // Initialize Edit Map
    const editAddressModal = document.getElementById('editAddressModal');
    if (editAddressModal) {
        editAddressModal.addEventListener('shown.bs.modal', function(event) {
            const button = event.relatedTarget;
            const address = button.getAttribute('data-address');
            
            // Populate Fields
            document.getElementById('editAddressForm').action = `account/updateAddress/${button.getAttribute('data-id')}`;
            document.getElementById('editFullname').value = button.getAttribute('data-fullname');
            document.getElementById('editPhone').value = button.getAttribute('data-phone');
            document.getElementById('editAddressInput').value = address;
            document.getElementById('editIsDefault').checked = (button.getAttribute('data-default') == '1');

            if (!editMap) {
                editMap = L.map('editMap').setView([DEFAULT_LAT, DEFAULT_LNG], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(editMap);
                
                editMarker = L.marker([DEFAULT_LAT, DEFAULT_LNG], { draggable: true, icon: L.icon({
                    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                    iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                    iconSize: [25, 41], iconAnchor: [12, 41]
                })}).addTo(editMap);

                editMap.on('click', function(e) {
                    editMarker.setLatLng(e.latlng);
                    reverseGeocode(e.latlng.lat, e.latlng.lng, 'editAddressInput');
                });

                editMarker.on('dragend', function(e) {
                    reverseGeocode(e.target.getLatLng().lat, e.target.getLatLng().lng, 'editAddressInput');
                });
            }

            // Move to current address
            geocode(address, editMap, editMarker);
            setTimeout(() => editMap.invalidateSize(), 400);
        });

        document.getElementById('btnEditFindOnMap').addEventListener('click', function() {
            geocode(document.getElementById('editAddressInput').value, editMap, editMarker);
        });
    }
</script>

