<style>
    /* Premium Account Styling (Shared) */
    .acc-wrapper { padding: 60px 0; background-color: #f8fafc; font-family: 'Inter', sans-serif; }
    .acc-sidebar { background: #ffffff; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); margin-bottom: 30px; }
    .acc-nav-list { list-style: none; padding: 0; margin: 0; }
    .acc-nav-item { margin-bottom: 8px; }
    .acc-nav-link { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #475569; font-weight: 500; border-radius: 10px; text-decoration: none; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
    .acc-nav-link i { font-size: 18px; color: #94a3b8; transition: color 0.2s; width: 24px; text-align: center; }
    .acc-nav-link:hover, .acc-nav-link.active { background-color: #eff6ff; color: #2563eb; }
    .acc-nav-link:hover i, .acc-nav-link.active i { color: #2563eb; }

    .acc-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        margin-bottom: 30px;
    }

    /* Premium Wallet CSS - Restored as requested */
    .wallet-container {
        padding-bottom: 30px;
    }

    /* Sidebar User Info */
    .sidebar-user-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 25px;
        margin-bottom: 25px;
        border-bottom: 1px solid #f1f5f9;
    }

    .sidebar-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        background: #f1f5f9;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .sidebar-user-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 16px;
    }

    /* Balance Card */
    .wallet-balance-card {
        background: linear-gradient(135deg, #2563eb 0%, #1e4ed8 100%);
        border-radius: 20px;
        padding: 40px;
        color: white;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4);
    }

    .wallet-balance-card::after {
        content: '\f555'; 
        font-family: "Font Awesome 5 Pro", "Font Awesome 5 Free";
        position: absolute;
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 80px;
        opacity: 0.1;
        font-weight: 900;
    }

    .balance-label {
        font-size: 15px;
        opacity: 0.8;
        margin-bottom: 10px;
    }

    .balance-amount {
        font-size: 36px;
        font-weight: 800;
    }

    /* Header Actions */
    .wallet-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .wallet-title {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .btn-withdraw-header {
        background-color: #2563eb;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-transform: uppercase;
        font-size: 13px;
    }

    .btn-withdraw-header:hover {
        background-color: #1d4ed8;
        transform: translateY(-2px);
        color: white;
    }

    /* Transaction Table */
    .trans-table-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .trans-table-custom th {
        text-align: left;
        padding: 15px;
        color: #64748b;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        border-bottom: 1px solid #f1f5f9;
    }

    .trans-table-custom td {
        padding: 20px 15px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 14px;
        color: #334155;
    }

    /* Pills */
    .type-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 600;
    }

    .pill-in {
        background-color: #dcfce7;
        color: #166534;
    }

    .pill-out {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .amount-text {
        font-weight: 700;
        font-size: 15px;
    }

    .text-in { color: #10b981; }
    .text-out { color: #ef4444; }
</style>

<section class="acc-wrapper">
    <div class="container">
        <div class="row">
            
            <!-- Sidebar Area -->
            <div class="col-lg-3 col-md-12">
                <div class="acc-sidebar">
                    <!-- Sidebar User Info Header -->
                    <div class="sidebar-user-header">
                        <img class="sidebar-avatar" src="<?= ViewShare::$dataShare['userData']['avatar'] ?? 'public/client/images/user/default.png' ?>" alt="Avatar">
                        <span class="sidebar-user-name"><?= ViewShare::$dataShare['userData']['fullname'] ?? 'User' ?></span>
                    </div>

                    <ul class="acc-nav-list">
                        <li class="acc-nav-item">
                            <a href="my-account" class="acc-nav-link">
                                <i class="fi-rr-user"></i> Hồ sơ của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-wallet" class="acc-nav-link active">
                                <i class="fi-rr-wallet"></i> Ví tiền của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="account/addresses" class="acc-nav-link">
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
                <div class="wallet-container">
                    
                    <div class="wallet-header">
                        <h2 class="wallet-title">Ví tiền của bạn</h2>
                        <button class="btn-withdraw-header" data-bs-toggle="modal" data-bs-target="#withdrawModal">
                            <i class="fi-rr-bank"></i> RÚT TIỀN
                        </button>
                    </div>

                    <!-- Balance Card -->
                    <div class="wallet-balance-card">
                        <div class="balance-label">Số dư hiện tại</div>
                        <div class="balance-amount"><?= Format::formatCurrency($balance) ?></div>
                    </div>

                    <!-- Transaction List -->
                    <h5 class="mb-4 fw-bold">Lịch sử giao dịch</h5>
                    <div class="acc-card p-0" style="overflow: hidden;">
                        <div class="table-responsive">
                            <table class="trans-table-custom">
                                <thead>
                                    <tr>
                                        <th>Mã GD</th>
                                        <th>Ngày Giao Dịch</th>
                                        <th>Nội Dung</th>
                                        <th>Loại</th>
                                        <th>Số Tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($transactions)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <p class="text-muted">Bạn chưa có giao dịch nào.</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($transactions as $trans): ?>
                                            <tr>
                                                <td class="text-muted">#WL<?= str_pad($trans['id'], 5, '0', STR_PAD_LEFT) ?></td>
                                                <td><?= date('H:i - d/m/Y', strtotime($trans['created_at'])) ?></td>
                                                <td><strong><?= htmlspecialchars($trans['description']) ?></strong></td>
                                                <td>
                                                    <?php if($trans['type'] == 'in'): ?>
                                                        <span class="type-pill pill-in">
                                                            <i class="fas fa-arrow-down-left"></i> Nhận tiền
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="type-pill pill-out">
                                                            <i class="fas fa-arrow-up-right"></i> Trừ tiền
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="amount-text <?= $trans['type'] == 'in' ? 'text-in' : 'text-out' ?>">
                                                    <?= ($trans['type'] == 'in' ? '+' : '-') . Format::formatCurrency($trans['amount']) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Withdraw Modal -->
<div class="modal fade" id="withdrawModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content acc-modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header d-flex justify-content-between align-items-center p-4 border-bottom">
                <h5 class="modal-title fw-bold m-0">Yêu cầu rút tiền</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="wallet-withdraw" method="post">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số tiền cần rút</label>
                        <input type="number" name="amount" class="form-control" placeholder="Tối thiểu 50.000đ" min="50000" required>
                        <small class="text-muted mt-2 d-block">Số dư khả dụng: <strong><?= Format::formatCurrency($balance - $pendingTotal) ?></strong></small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Thông tin tài khoản nhận tiền</label>
                        <textarea name="bank_info" class="form-control" rows="4" placeholder="Ví dụ: Techcombank - 1903xxx - NGUYEN VAN A" required></textarea>
                        <small class="text-muted mt-2 d-block">Vui lòng nhập chính xác Tên ngân hàng, Số tài khoản và Tên chủ tài khoản.</small>
                    </div>

                    <div class="alert alert-info py-2 px-3" style="font-size: 13px; border-radius: 10px;">
                        <i class="fi-rr-info"></i> Yêu cầu của bạn sẽ được Admin phê duyệt trong vòng 24h làm việc.
                    </div>

                    <div class="mt-4 d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600;">Hủy bỏ</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px; font-weight: 600; padding: 10px 24px;">Gửi yêu cầu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>