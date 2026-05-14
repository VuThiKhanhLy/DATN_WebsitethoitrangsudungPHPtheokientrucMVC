<?php
// Tệp ratings.php - Quản lý Đánh giá Sản phẩm (Thiết kế hoàn thiện theo mẫu hình ảnh)

/**
 * Hiển thị avatar ký tự gốc nếu không có ảnh đại diện
 * @param string $name Tên đầy đủ
 * @param string|null $avatarUrl Đường dẫn ảnh
 * @return string HTML hiển thị avatar
 */
function renderUserAvatar($name, $avatarUrl = null) {
    if (!empty($avatarUrl)) {
        return '<img src="' . $avatarUrl . '" class="user-avatar" alt="' . $name . '">';
    }
    
    // Lấy ký tự đầu tiên của tên
    $initial = mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8');
    
    // Kế thừa màu sắc chính xác từ mẫu ảnh
    $avatarStyles = [
        ['bg' => '#EDE9FE', 'text' => '#7C3AED'], // Tím (Tan)
        ['bg' => '#E0F2FE', 'text' => '#0284C7'], // Xanh biển (Linh Nguyễn)
        ['bg' => '#F3E8FF', 'text' => '#9333EA'], // Tím đậm (Minh Trần)
        ['bg' => '#F0FDF4', 'text' => '#166534'], // Xanh lá
        ['bg' => '#FFF7ED', 'text' => '#C2410C'], // Cam
    ];
    
    $index = ord($initial) % count($avatarStyles);
    $style = $avatarStyles[$index];
    
    return sprintf(
        '<div class="avatar-initial" style="background-color: %s; color: %s; font-family: \'Inter\', sans-serif;">%s</div>',
        $style['bg'], $style['text'], $initial
    );
}
?>

<style>
    /* ============================================================
       RATINGS MANAGEMENT - Pixel Perfect Mockup Implementation
       ============================================================ */
    
    :root {
        --primary-indigo: #4f46e5;
        --text-header: #1e293b;
        --text-body: #475569;
        --text-muted-p: #64748b;
        --text-light: #94a3b8;
        --border-subtle: #f1f5f9;
        --star-yellow: #fbbf24;
    }

    /* Global Overrides for this page */
    .ratings-container {
        font-family: 'Inter', 'Outfit', sans-serif !important;
        background-color: #f8fafc;
        min-height: 100vh;
    }

    /* --- Back Button & Page Title --- */
    .ratings-header-section {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 2.5rem;
        padding-top: 1rem;
    }

    .ratings-back-btn {
        width: 44px;
        height: 44px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        text-decoration: none;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        transition: all 0.25s ease;
    }

    .ratings-back-btn:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: var(--primary-indigo);
    }

    .ratings-id-title {
        font-size: 26px;
        font-weight: 700;
        color: var(--text-header);
        margin: 0;
        letter-spacing: -0.02em;
    }

    .ratings-id-subtitle {
        font-size: 14px;
        color: var(--text-muted-p);
        margin: 4px 0 0 0;
    }

    /* --- Card & DataTables Logic --- */
    .ratings-card-premium {
        background: #fff;
        border-radius: 14px;
        border: 1px solid var(--border-subtle);
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        overflow: hidden;
        padding: 0;
    }

    /* Override DataTables toolbar positions */
    .dataTables_wrapper .dataTables_length {
        padding: 24px 24px 16px 24px !important;
        float: left;
    }

    .dataTables_wrapper .dataTables_filter {
        padding: 24px 24px 16px 24px !important;
        float: right;
    }

    .dataTables_wrapper .dataTables_length label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted-p);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dataTables_wrapper .dataTables_length select {
        padding: 4px 32px 4px 12px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        color: var(--text-header);
    }

    .dataTables_wrapper .dataTables_filter input {
        width: 280px !important;
        height: 40px !important;
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        padding-left: 36px !important;
        font-size: 14px !important;
    }

    /* --- Table Styles --- */
    #myDataTable {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-top: 0 !important;
    }

    #myDataTable thead th {
        font-size: 12px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        color: var(--text-muted-p) !important;
        padding: 16px 24px !important;
        border-bottom: 1.5px solid var(--border-subtle) !important;
        letter-spacing: 0.04em !important;
        background: #fff;
    }

    #myDataTable tbody td {
        padding: 18px 24px !important;
        font-size: 14px;
        color: var(--text-header);
        border-bottom: 1px solid var(--border-subtle) !important;
    }

    /* User Column */
    .user-flex {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .avatar-initial {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
    }

    .user-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
    }

    .user-name-bold {
        font-weight: 600;
        margin: 0;
        color: var(--text-header);
    }

    /* Dates */
    .date-grey {
        color: var(--text-body);
        font-weight: 500;
    }

    /* Stars */
    .star-box {
        color: var(--star-yellow);
        font-size: 14px;
        display: flex;
        gap: 3px;
    }

    .star-box .far.fa-star {
        color: #e2e8f0;
    }

    /* Status Pill Base */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 600;
    }

    .status-pill::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    /* Green Badge */
    .status-pill.published {
        background-color: #f0fdf4;
        color: #22c55e;
    }

    .status-pill.published::before {
        background-color: #22c55e;
    }

    /* Grey Badge */
    .status-pill.hidden {
        background-color: #f8fafc;
        color: var(--text-light);
        border: 1px solid #e2e8f0;
    }

    .status-pill.hidden::before {
        background-color: var(--text-light);
    }

    /* Comment Text */
    .comment-preview {
        color: var(--text-body);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 320px;
    }

    /* Action Icons */
    .actions-flex {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }

    .action-btn-minimal {
        background: none;
        border: none;
        padding: 0;
        color: var(--text-light);
        font-size: 1.15rem;
        cursor: pointer;
        transition: color 0.2s;
    }

    .action-btn-minimal:hover {
        color: var(--primary-indigo);
    }

    /* Pagination */
    .dataTables_wrapper .dataTables_info {
        padding: 24px !important;
        font-size: 13px;
        color: var(--text-muted-p) !important;
        font-weight: 500;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding: 20px 24px !important;
    }

    .pagination .page-link {
        width: 34px !important;
        height: 34px !important;
        border-radius: 8px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        margin: 0 4px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: var(--text-muted-p) !important;
    }

    .pagination .page-item.active .page-link {
        background-color: var(--primary-indigo) !important;
        border-color: var(--primary-indigo) !important;
        color: #fff !important;
    }

    /* Scrollbar hack for narrow views */
    .table-responsive-air {
        overflow-x: auto;
        width: 100%;
    }
</style>

<div class="body ratings-container py-3">
    <div class="container-xxl">
        
        <!-- Custom Header -->
        <div class="ratings-header-section">
            <a href="admin/product" class="ratings-back-btn">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="header-text">
                <h1 class="ratings-id-title">Đánh giá Sản phẩm</h1>
                <p class="ratings-id-subtitle">Quản lý các nhận xét và bình luận từ khách hàng</p>
            </div>
        </div>

        <!-- Card Wrapper -->
        <div class="ratings-card-premium">
            <div class="table-responsive-air">
                <table id="myDataTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Người đánh giá</th>
                            <th>Ngày đánh giá</th>
                            <th>Chất lượng (số sao)</th>
                            <th>Nội dung nhận xét</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($dataRatings)): ?>
                            <?php foreach ($dataRatings as $item): ?>
                                <tr id="row-<?= $item['id'] ?>">
                                    <td>
                                        <div class="user-flex">
                                            <?= renderUserAvatar($item['fullname'], $item['avatar']) ?>
                                            <p class="user-name-bold"><?= $item['fullname'] ?></p>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="date-grey"><?= date('d/m/Y', strtotime($item['create_at'])) ?></span>
                                    </td>
                                    <td>
                                        <div class="star-box">
                                            <?php 
                                            $val = $item['star'];
                                            for($i=1; $i<=5; $i++):
                                                echo ($i <= $val) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                            endfor;
                                            ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="comment-preview" 
                                             id="comment-text-<?= $item['id'] ?>"
                                             data-fullname="<?= htmlspecialchars($item['fullname']) ?>"
                                             data-comment="<?= htmlspecialchars($item['comment']) ?>"
                                             data-reply="<?= htmlspecialchars($item['reply'] ?? '') ?>"
                                             title="<?= htmlspecialchars($item['comment']) ?>">
                                            <?= $item['comment'] ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-pill <?= $item['status'] == 1 ? 'published' : 'hidden' ?>" id="badge-<?= $item['id'] ?>">
                                            <?= $item['status'] == 1 ? 'Hiển thị' : 'Đã ẩn' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions-flex">
                                            <button class="action-btn-minimal <?= !empty($item['reply']) ? 'text-primary' : '' ?>" 
                                                    onclick="openReplyModal(<?= $item['id'] ?>)"
                                                    title="Phản hồi đánh giá">
                                                <i class="far fa-comment-dots"></i>
                                            </button>
                                            <button class="action-btn-minimal" 
                                                    onclick="apiToggleStatus(<?= $item['id'] ?>)"
                                                    id="btn-eye-<?= $item['id'] ?>"
                                                    title="<?= $item['status'] == 1 ? 'Ẩn đánh giá' : 'Hiển thị đánh giá' ?>">
                                                <i class="far fa-eye<?= $item['status'] == 1 ? '-slash' : '' ?>"></i>
                                            </button>
                                            <button class="action-btn-minimal action-btn-trash" 
                                                    onclick="apiDeleteRating(<?= $item['id'] ?>)"
                                                    title="Xóa đánh giá">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Không có dữ liệu.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    /**
     * AJAX toggle logic
     */
    async function apiToggleStatus(id) {
        const btn = document.getElementById(`btn-eye-${id}`);
        const badge = document.getElementById(`badge-${id}`);
        const icon = btn.querySelector('i');
        
        try {
            btn.style.opacity = '0.4';
            btn.style.pointerEvents = 'none';

            const resp = await fetch('admin/hide-product-rating', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json'
                },
                body: `id=${id}`
            });

            const text = await resp.text();
            let data;
            try {
                data = JSON.parse(text);
            } catch (err) {
                console.error("RAW_TEXT: ", text);
                Swal.fire({
                    title: 'Lỗi Hệ Thống',
                    html: `Server trả về dữ liệu không hợp lệ.<br>Dưới đây là chi tiết mã lỗi từ Server:<br><div style="text-align: left; background: #f8fafc; padding: 10px; border-radius: 6px; font-family: monospace; font-size: 12px; margin-top: 10px; max-height: 150px; overflow-y: auto;">` + text.replace(/</g, "&lt;").substring(0, 500) + `</div>`,
                    icon: 'error'
                });
                return;
            }

            if (data.code == '200') {
                const isShowing = badge.classList.contains('published');
                
                if (isShowing) {
                    badge.className = 'status-pill hidden';
                    badge.innerText = 'Đã ẩn';
                    icon.className = 'far fa-eye';
                    btn.title = 'Hiển thị đánh giá';
                } else {
                    badge.className = 'status-pill published';
                    badge.innerText = 'Hiển thị';
                    icon.className = 'far fa-eye-slash';
                    btn.title = 'Ẩn đánh giá';
                }
            } else {
                Swal.fire('Lỗi', data.message, 'error');
            }
        } catch (e) {
            Swal.fire('Lỗi', 'Kết nối thất bại. Chi tiết: ' + e.message, 'error');
        } finally {
            btn.style.opacity = '1';
            btn.style.pointerEvents = 'auto';
        }
    }

    /**
     * API Delete Rating
     */
    function apiDeleteRating(id) {
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: "Bạn sẽ không thể phục hồi lại đánh giá này!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const resp = await fetch('admin/delete-product-rating', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'Accept': 'application/json'
                        },
                        body: `id=${id}`
                    });
                    const data = await resp.json();
                    if (data.code == '200') {
                        $(`#row-${id}`).fadeOut(400, function() { $(this).remove(); });
                        Swal.fire('Đã xóa!', data.message, 'success');
                    } else {
                        Swal.fire('Lỗi', data.message, 'error');
                    }
                } catch (e) {
                    Swal.fire('Lỗi', 'Kết nối thất bại.', 'error');
                }
            }
        });
    }

    /**
     * Open Reply Modal
     */
    function openReplyModal(id) {
        const dataContainer = document.getElementById(`comment-text-${id}`);
        const fullname = dataContainer.getAttribute('data-fullname');
        const comment = dataContainer.getAttribute('data-comment');
        const currentReply = dataContainer.getAttribute('data-reply');

        Swal.fire({
            title: `<small style="font-size: 14px; color: #64748b; font-weight: 500;">Phản hồi đến</small><br>${fullname}`,
            html: `
                <div style="text-align: left; background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #4f46e5;">
                    <p style="margin: 0; font-style: italic; color: #475569; font-size: 13.5px;">"${comment}"</p>
                </div>
                <textarea id="swal-reply-text" class="swal2-textarea" placeholder="Nhập lời phản hồi của bạn..." style="margin: 0; width: 100%; height: 120px; font-size: 14px; border-radius: 10px;">${currentReply}</textarea>
            `,
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Gửi phản hồi',
            cancelButtonText: 'Đóng',
            focusConfirm: false,
            preConfirm: () => {
                const reply = document.getElementById('swal-reply-text').value;
                if (!reply) {
                    Swal.showValidationMessage('Vui lòng nhập nội dung!');
                }
                return reply;
            }
        }).then(async (result) => {
            if (result.isConfirmed) {
                const replyValue = result.value;
                try {
                    const resp = await fetch('admin/reply-product-rating', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'Accept': 'application/json'
                        },
                        body: `id=${id}&reply=${encodeURIComponent(replyValue)}`
                    });
                    const data = await resp.json();
                    if (data.code == '200') {
                        // Update the data attribute for next time opens
                        dataContainer.setAttribute('data-reply', replyValue);
                        $(`#row-${id} .fa-comment-dots`).parent().addClass('text-primary'); // Highlight the icon
                        Swal.fire('Thành công!', data.message, 'success');
                    } else {
                        Swal.fire('Lỗi', data.message, 'error');
                    }
                } catch (e) {
                    Swal.fire('Lỗi', 'Kết nối thất bại.', 'error');
                }
            }
        });
    }
</script>
