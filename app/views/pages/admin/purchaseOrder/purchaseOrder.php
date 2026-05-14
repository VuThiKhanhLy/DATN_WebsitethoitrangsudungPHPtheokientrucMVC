<?php
// echo '<pre>';
// print_r($dataPurchaseOrder);
// echo '</pre>';
?>
<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách nhập hàng</h1>
                <p class="page-subtitle-premium">Quản lý và theo dõi các đơn nhập hàng từ nhà cung cấp.</p>
            </div>
            <a href="admin/add-purchaseOrder" class="btn-premium-add">
                <i class="icofont-plus-circle"></i>
                Nhập thêm hàng mới
            </a>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-body">
                        <table id="myDataTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Tên nhà cung cấp</th>
                                    <th>Ngày nhập hàng</th>
                                    <th>Email</th>
                                    <th>Số điện thoại</th>
                                    <th>Chi tiết</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($dataPurchaseOrder as $key => $dataPurchaseOrderItem) {
                                    extract($dataPurchaseOrderItem)
                                        ?>
                                    <tr>

                                        <td class=""><?= $name ?></td>
                                        <td data-order="<?= strtotime($create_at) ?>"><?= Format::formatDate($create_at) ?></td>
                                        <td><?= $email ?></td>
                                        <td><?= $phone ?></td>

                                        <td>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <a href="admin/purchaseOrderDetail/<?= $purchase_order_id ?>"
                                                    class="btn btn-outline-secondary"><i
                                                        class="icofont-eye-alt text-success"></i></a>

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

