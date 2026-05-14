<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

    :root {
        --primary-indigo: #4f46e5;
        --primary-hover: #4338ca;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-600: #475569;
        --slate-800: #1e293b;
    }

    .body {
        font-family: 'Outfit', sans-serif;
    }

    .page-header-premium {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 1.25rem;
        margin-bottom: 2rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid var(--slate-200);
    }

    .btn-back-premium {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        background: white;
        border: 1px solid var(--slate-200);
        border-radius: 12px;
        color: var(--slate-800);
        transition: all 0.2s;
        text-decoration: none !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .btn-back-premium:hover {
        background: var(--slate-50);
        color: var(--primary-indigo);
        border-color: #cbd5e1;
        transform: translateX(-3px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .page-title-premium {
        font-size: 1.625rem;
        font-weight: 700;
        color: var(--slate-800);
        margin: 0;
        letter-spacing: -0.02em;
    }

    .page-subtitle-premium {
        color: var(--slate-600);
        font-size: 0.875rem;
        margin-top: 0.15rem;
    }

    .card {
        border-radius: 16px;
        border: 1px solid var(--slate-200);
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
</style>

<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <a href="admin/purchaseOrder" class="btn-back-premium" title="Quay lại">
                    <i class="icofont-arrow-left"></i>
                </a>
                <div>
                    <h1 class="page-title-premium">Phiếu nhập: #<?= $dataPurchaseOrder['id'] ?></h1>
                    <p class="page-subtitle-premium">Nhà cung cấp: <strong><?= $dataPurchaseOrder['supplier_name'] ?></strong> | Ngày nhập: <?= Format::formatDate($dataPurchaseOrder['create_at']) ?></p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button id="btn-export-excel" class="btn btn-outline-success rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-file-excel me-2"></i> Xuất Excel
                </button>
                <button id="btn-export-pdf" class="btn btn-outline-danger rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-file-pdf me-2"></i> Xuất PDF
                </button>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">

                <div class="card" id="purchase-order-table-card">
                    <div class="card-body">
                        <table id="myDataTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Tên sản phẩm</th>
                                    <th class="text-end">Ngày nhập hàng</th>
                                    <th class="text-end">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($dataPurchaseOrderDetail as $key => $dataPurchaseOrderDetailItem) {
                                    extract($dataPurchaseOrderDetailItem)
                                        ?>
                                    <tr>

                                        <td class=""><?= $prod_name ?></td>
                                        <td class="text-end" data-order="<?= strtotime($create_at) ?>"><?= Format::formatDate($create_at) ?></td>
                                        <td class="text-end"><?= $quantity ?></td>
                                        <td class="text-end"><?= Format::formatCurrency($price) ?></td>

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

<script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const supplierName = "<?= $dataPurchaseOrder['supplier_name'] ?>";
    const poId = "<?= $dataPurchaseOrder['id'] ?>";
    const poDate = "<?= Format::formatDate($dataPurchaseOrder['create_at']) ?>";
    // Sanitize supplier name for filename (remove special chars, replace spaces with underscores)
    const sanitizedSupplierName = supplierName.normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[^\w\s-]/g, '').trim().replace(/\s+/g, '_');
    const fileNameSuffix = `Phieu_Nhap_${poId}_${sanitizedSupplierName}_${poDate.replace(/\//g, '-')}`;

    // EXCEL EXPORT
    document.getElementById('btn-export-excel').addEventListener('click', function() {
        // Prepare headers data
        const headerData = [
            ["PHIẾU NHẬP HÀNG"],
            ["Mã phiếu:", poId],
            ["Nhà cung cấp:", supplierName],
            ["Ngày nhập:", poDate],
            [], // Gap
            ["Tên sản phẩm", "Ngày nhập hàng", "Số lượng", "Đơn giá"] // Custom headers
        ];

        // Prepare table data from DOM
        const tableRows = [];
        document.querySelectorAll("#myDataTable tbody tr").forEach(tr => {
            const rowData = [];
            tr.querySelectorAll("td").forEach(td => {
                rowData.push(td.innerText.trim());
            });
            tableRows.push(rowData);
        });

        // Combine all data
        const combinedData = headerData.concat(tableRows);
        
        // Add footer signatures (leaving space)
        combinedData.push([], [], []); // Extra spacing
        combinedData.push(["Người lập phiếu", "", "", "Đại diện nhà cung cấp"]);
        combinedData.push(["(Ký và ghi rõ họ tên)", "", "", "(Ký và ghi rõ họ tên)"]);

        // Create sheet
        const ws = XLSX.utils.aoa_to_sheet(combinedData);

        // Set column widths
        const wscols = [
            {wch: 50}, // Tên sản phẩm
            {wch: 20}, // Ngày nhập hàng
            {wch: 10}, // Số lượng
            {wch: 20}  // Đơn giá
        ];
        ws['!cols'] = wscols;

        // Create workbook and save
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Chi tiết nhập hàng");
        XLSX.writeFile(wb, `${fileNameSuffix}.xlsx`);
    });

    // PDF EXPORT
    document.getElementById('btn-export-pdf').addEventListener('click', function() {
        const element = document.getElementById("purchase-order-table-card"); // Export the specific card
        if (!element) return;
        
        const opt = {
            margin: 10,
            filename: `${fileNameSuffix}.pdf`,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };
        
        // Create a clean container for PDF content
        const container = document.createElement("div");
        container.style.padding = "20px";
        container.style.background = "#fff";
        
        const headerHtml = `
            <div style="text-align: center; margin-bottom: 30px; font-family: sans-serif; border-bottom: 2px solid #4f46e5; padding-bottom: 20px;">
                <h1 style="margin: 0; color: #1e293b; font-size: 24px;">PHIẾU NHẬP HÀNG</h1>
                <div style="margin-top: 10px; color: #64748b; font-size: 14px;">
                    <p style="margin: 5px 0;">Mã phiếu: <strong>#${poId}</strong></p>
                    <p style="margin: 5px 0;">Nhà cung cấp: <strong>${supplierName}</strong></p>
                    <p style="margin: 5px 0;">Ngày nhập: <strong>${poDate}</strong></p>
                </div>
            </div>
        `;
        
        // Clone the table but without the DataTable search/pagination UI if possible
        // Just getting the table element is better
        const tableClone = element.querySelector("table").cloneNode(true);
        tableClone.style.width = "100%";
        tableClone.style.borderCollapse = "collapse";
        tableClone.style.marginTop = "20px";
        
        // Apply some basic styles to the cloned table for PDF
        tableClone.querySelectorAll("th").forEach(el => {
            el.style.border = "1px solid #e2e8f0";
            el.style.padding = "10px";
            el.style.fontSize = "12px";
            el.style.whiteSpace = "nowrap"; // Prevent text wrapping in headers
        });
        
        tableClone.querySelectorAll("td").forEach(el => {
            el.style.border = "1px solid #e2e8f0";
            el.style.padding = "10px";
            el.style.fontSize = "12px";
        });
        
        container.innerHTML = headerHtml;
        container.appendChild(tableClone);
        
        const footerHtml = `
            <div style="margin-top: 40px; display: flex; justify-content: space-between; font-family: sans-serif;">
                <div style="text-align: center; width: 200px;">
                    <p style="font-weight: bold; margin-bottom: 60px;">Người lập phiếu</p>
                    <p>(Ký và ghi rõ họ tên)</p>
                </div>
                <div style="text-align: center; width: 200px;">
                    <p style="font-weight: bold; margin-bottom: 60px;">Đại diện nhà cung cấp</p>
                    <p>(Ký và ghi rõ họ tên)</p>
                </div>
            </div>
        `;
        const footerDiv = document.createElement("div");
        footerDiv.innerHTML = footerHtml;
        container.appendChild(footerDiv);
        
        html2pdf().set(opt).from(container).save();
    });
});
</script>