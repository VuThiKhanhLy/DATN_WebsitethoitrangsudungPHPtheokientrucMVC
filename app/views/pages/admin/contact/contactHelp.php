<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Tin nhắn của khách hàng</h1>
                <p class="page-subtitle-premium">Quản lý và theo dõi các thắc mắc/liên hệ từ người dùng.</p>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="myDataTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>HỌ TÊN KHÁCH</th>
                                        <th>EMAIL / SĐT</th>
                                        <th style="max-width: 300px;">NỘI DUNG</th>
                                        <th class="text-nowrap">NGÀY GỬI</th>
                                        <th>TRẠNG THÁI</th>
                                        <th class="text-center">THAO TÁC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($dataContact as $key => $contact) {
                                        extract($contact)
                                            ?>
                                        <tr>
                                            <td>
                                                <div class="text-dark fw-bold"><?= $firstname ?> <?= $lastname ?></div>
                                            </td>
                                            <td>
                                                <div><i class="icofont-email me-1 text-muted"></i> <?= $email ?></div>
                                                <div class="small text-muted"><i class="icofont-phone me-1"></i> <?= $phone ?></div>
                                            </td>
                                            <td style="white-space: normal; word-break: break-word;">
                                                <div class="text-muted small mb-1">Câu hỏi:</div>
                                                <div><?= $question ?></div>

                                            </td>
                                            <td data-order="<?= strtotime($create_at) ?>"><?= Format::formatDate($create_at) ?></td>
                                            <td>
                                                <?php if($status == 1): ?>
                                                    <span class="badge bg-success-light text-success"><i class="icofont-check-circled me-1"></i> Đã trả lời</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning-light text-warning"><i class="icofont-clock-time me-1"></i> Chờ xử lý</span>
                                                <?php endif; ?>
                                            </td>
    
                                            <td class="text-center">
                                                <div class="btn-group-premium">
                                                    <?php if($status == 1 && !empty($reply_content)): ?>
                                                        <button 
                                                            type="button" 
                                                            class="btn-action-premium btn-view-reply" 
                                                            title="Xem phản hồi"
                                                            data-reply="<?= htmlspecialchars($reply_content, ENT_QUOTES, 'UTF-8') ?>"
                                                            style="color: #10b981;">
                                                            <i class="icofont-eye-alt"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <button type="button" 
                                                        onclick="openReplyModal(<?= $id ?>, '<?= addslashes($firstname . ' ' . $lastname) ?>', '<?= addslashes($question) ?>')"
                                                        class="btn-action-premium edit" title="Trả lời tin nhắn">
                                                        <i class="icofont-reply"></i>
                                                    </button>
                                                    <button
                                                        onclick="handleDelete('admin/contact/deleteContact/<?= $id ?>')"
                                                        type="button" class="btn-action-premium delete" title="Xóa">
                                                        <i class="icofont-ui-delete"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark"><i class="icofont-reply text-primary me-2"></i> Trả lời khách hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small text-muted">Gửi đến khách hàng:</label>
                    <div id="customerNameDisplay" class="fw-bold text-dark fs-6"></div>
                </div>
                <div class="mb-3 p-3 bg-light rounded-3">
                    <label class="form-label small text-uppercase fw-bold text-muted mb-1" style="font-size: 10px;">Nội dung câu hỏi:</label>
                    <div id="customerQuestionDisplay" class="font-italic text-dark fw-bold" style="font-size: 13px;"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Nội dung phản hồi:</label>
                    <textarea id="replyContent" class="form-control border-2" rows="5" placeholder="Nhập câu trả lời của bạn tại đây..."></textarea>
                    <input type="hidden" id="replyContactId">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 10px;">Hủy</button>
                <button type="button" onclick="submitReply()" class="btn btn-primary px-4" style="border-radius: 10px; background: linear-gradient(135deg, #2563eb, #1d4ed8);">Gửi Email Phản Hồi <i class="icofont-paper-plane ms-2"></i></button>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-light { background: #dcfce7; }
    .bg-warning-light { background: #fef9c3; }
</style>

<script>
    function openReplyModal(id, name, question) {
        $('#replyContactId').val(id);
        $('#customerNameDisplay').text(name);
        $('#customerQuestionDisplay').text('"' + question + '"');
        $('#replyContent').val('');
        $('#replyModal').modal('show');
    }

    function submitReply() {
        const id = $('#replyContactId').val();
        const reply_content = $('#replyContent').val();

        if(!reply_content || !reply_content.trim()) {
            Swal.fire('Chú ý', 'Vui lòng nhập nội dung phản hồi.', 'warning');
            return;
        }

        // Tắt Modal ngay lập tức bằng mọi giá (Tránh giao diện bị đơ/treo)
        $('#replyModal').modal('hide');
        document.getElementById('replyModal').classList.remove('show');
        document.getElementById('replyModal').style.display = 'none';
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(b => b.remove());

        // Hiện thông báo loading mượt mà
        Swal.fire({
            title: 'Đang gửi phản hồi...',
            text: 'Hệ thống đang xử lý, vui lòng chờ...',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'admin/contact/replyContact',
            type: 'POST',
            data: { id, reply_content },
            success: function (res) {
                Swal.close();
                try {
                    let response = typeof res === 'string' ? JSON.parse(res) : res;

                    if (response.code == '200') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Hoàn tất!',
                            text: response.message || 'Đã gửi phản hồi thành công.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Cảnh báo', response.message || 'Có lỗi xảy ra.', 'warning').then(() => {
                            window.location.reload();
                        });
                    }
                } catch (e) {
                    Swal.fire('Lỗi', 'Dữ liệu không hợp lệ từ máy chủ.', 'error').then(() => {
                        window.location.reload();
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire('Lỗi', 'Không thể kết nối máy chủ.', 'error');
            }
        });
    }

    function handleDelete(url) {
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: "Thao tác này không thể hoàn tác!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function (res) {
                        const response = typeof res === 'string' ? JSON.parse(res) : res;
                        if (response.code == '200') {
                            Swal.fire('Đã xóa!', 'Dữ liệu đã được gỡ bỏ.', 'success').then(() => {
                                window.location.reload();
                            });
                        }
                    }
                });
            }
        });
    }

    $('body').on('click', '.btn-view-reply', function () {
        const replyContent = $(this).data('reply');
        Swal.fire({
            title: '<h5 class="fw-bold mb-0 text-success"><i class="icofont-check-circled me-2"></i>Nội dung đã phản hồi</h5>',
            html: `
                <div class="text-start mt-3 p-3 bg-light rounded" style="border-left: 4px solid #10b981; font-size: 15px; color: #1f2937; line-height: 1.6; white-space: pre-wrap;">${replyContent}</div>
            `,
            showConfirmButton: true,
            confirmButtonText: 'Đóng lại',
            confirmButtonColor: '#4b5563',
            width: '500px',
            customClass: {
                popup: 'rounded-4'
            }
        });
    });

    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#myDataTable')) {
            $('#myDataTable').DataTable().destroy();
        }

        $('#myDataTable').DataTable({
            responsive: false,
            order: [[3, 'desc']], // Sắp xếp theo cột 'Ngày gửi' (index 3) giảm dần
            dom: '<"d-flex justify-content-between align-items-center mb-4"<"d-flex align-items-center gap-2"l><"d-flex align-items-center gap-2"f>>rt<"d-flex justify-content-between align-items-center mt-4"ip>',
            language: {
                search: "",
                searchPlaceholder: "Tìm kiếm nhanh...",
                lengthMenu: "Hiển thị _MENU_ bản ghi",
                info: "Hiển thị _START_ đến _END_ trong tổng số _TOTAL_ bản ghi",
                infoEmpty: "Không có dữ liệu",
                paginate: {
                    first: "Đầu",
                    last: "Cuối",
                    next: "Tiếp",
                    previous: "Trước"
                }
            }
        });
    });
</script>