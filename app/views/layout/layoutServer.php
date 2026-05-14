<!doctype html>
<html class="no-js" lang="en" dir="ltr">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?? 'Error' ?></title>
    <base href="http://localhost/ecommerce/">

    <!-- site Favicon -->
    <link rel="icon" href="public/client/images/logo/logo.png?v=<?= time() ?>" sizes="32x32" />
    <link rel="apple-touch-icon" href="public/client/images/logo/logo.png?v=<?= time() ?>" />
    <meta name="msapplication-TileImage" content="public/client/images/logo/logo.png?v=<?= time() ?>" />



    <!-- plugin css file  -->
    <link rel="stylesheet" href="public/admin/plugin/datatables/responsive.dataTables.min.css">
    <link rel="stylesheet" href="public/admin/plugin/datatables/dataTables.bootstrap5.min.css">


    <!-- icon font cdn -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@icon/icofont@1.0.1-alpha.1/icofont.min.css">

    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
        integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />

    <!-- Google Fonts for global consistency -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&family=Mukta:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        /* Base typography - removable !important for dynamic switching */
        body,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .promo-page-title,
        .brand-page-title,
        .page-title-premium {
            font-family: 'Outfit', 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Dynamic Font Classes */
        body.font-poppins, body.font-poppins h1, body.font-poppins h2, body.font-poppins h3, body.font-poppins h4, body.font-poppins h5, body.font-poppins h6 { font-family: 'Poppins', sans-serif !important; }
        body.font-opensans, body.font-opensans h1, body.font-opensans h2, body.font-opensans h3, body.font-opensans h4, body.font-opensans h5, body.font-opensans h6 { font-family: 'Open Sans', sans-serif !important; }
        body.font-montserrat, body.font-montserrat h1, body.font-montserrat h2, body.font-montserrat h3, body.font-montserrat h4, body.font-montserrat h5, body.font-montserrat h6 { font-family: 'Montserrat', sans-serif !important; }
        body.font-mukta, body.font-mukta h1, body.font-mukta h2, body.font-mukta h3, body.font-mukta h4, body.font-mukta h5, body.font-mukta h6 { font-family: 'Mukta', sans-serif !important; }

        body {
            font-size: 0.875rem !important; /* 14px baseline */
        }

        /* --- Page Header & Titles --- */
        .promo-page-header, .page-header-premium {
            margin-bottom: 2rem !important;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .promo-page-title, .page-title-premium {
            font-size: 1.5rem !important; /* Standardized to 24px */
            font-weight: 700 !important;
            color: #1a2332 !important;
            margin-bottom: 0.2rem !important;
            text-transform: none !important;
            letter-spacing: -0.01em !important;
        }

        .promo-page-subtitle, .page-subtitle-premium {
            font-size: 0.8125rem !important; /* 13px */
            color: #64748b !important;
        }

        /* --- Cards --- */
        .promo-card, .card.premium-card {
            background: #fff !important;
            border-radius: 12px !important;
            padding: 1.15rem 1.4rem !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.01) !important;
            margin-bottom: 1.5rem !important;
        }

        /* --- Table Refinement (Standardizing to Compact Premium) --- */
        .table {
            font-size: 0.8125rem !important; /* 13px */
            color: #1a2332 !important;
        }

        .table thead th {
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            font-weight: 700 !important;
            font-size: 0.7rem !important;
            color: #64748b !important;
            padding: 0.8rem 0.75rem !important;
            border-bottom: 1px solid #ecf0f4 !important;
            background: #f8fafc !important;
        }

        .table td {
            padding: 0.75rem 0.75rem !important;
            vertical-align: middle !important;
            border-top: 1px solid #f1f5f9 !important;
        }

        /* Global Premium Add Button */
        .btn-premium-add {
            background: #5D3FD3 !important;
            /* Premium Purple */
            color: #fff !important;
            font-weight: 600 !important;
            font-size: 0.85rem !important;
            padding: 9px 20px !important;
            border-radius: 12px !important;
            /* Match form radii */
            border: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05) !important;
            text-decoration: none !important;
        }

        .btn-premium-add:hover {
            background: #4a2cb5 !important;
            color: #fff !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 15px rgba(93, 63, 211, 0.2) !important;
        }

        .btn-premium-add i {
            font-size: 1.2rem !important;
        }

        /* Global Premium Status Badge (Pill + Dot) */
        .status-badge-premium {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
        }

        .status-badge-premium::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* Active/Success State */
        .status-badge-premium.active {
            background: #f0fdf4 !important;
            /* light green */
            color: #22c55e !important;
            /* dark green */
        }

        .status-badge-premium.active::before {
            background: #22c55e !important;
        }

        /* Inactive/Danger State */
        .status-badge-premium.inactive {
            background: #fef2f2 !important;
            /* light red */
            color: #ef4444 !important;
            /* dark red */
        }

        .status-badge-premium.inactive::before {
            background: #ef4444 !important;
        }

        /* Draft/Warning/Info State */
        .status-badge-premium.draft {
            background: #eff6ff !important;
            /* light blue */
            color: #3b82f6 !important;
            /* dark blue */
        }

        .status-badge-premium.draft::before {
            background: #3b82f6 !important;
        }

        /* --- Global DataTables Premium Search --- */
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 0.5rem;
        }

        .dataTables_wrapper .dataTables_filter label {
            width: 100%;
            position: relative;
            color: transparent !important;
            /* Hide standard "Search:" text */
            font-size: 0;
        }

        .dataTables_wrapper .dataTables_filter input {
            width: 280px !important;
            padding: 0.6rem 1rem 0.6rem 2.8rem !important;
            border-radius: 12px !important;
            /* Premium rounded */
            border: 1px solid #e2e8f0 !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            background-color: #fff !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'%3E%3C/path%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: 14px center !important;
            background-size: 18px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            margin-left: 0 !important;
            outline: none !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #5D3FD3 !important;
            /* Brand Primary */
            box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1) !important;
            width: 320px !important;
            /* Subtle expansion on focus */
        }

        /* DataTables Length Menu styling */
        .dataTables_wrapper .dataTables_length label {
            font-size: 0.8125rem !important; /* 13px */
            color: #64748b !important;
            font-weight: 500 !important;
            display: flex !important;
            align-items: center !important;
            gap: 0.5rem !important;
        }

        .dataTables_wrapper .dataTables_length select {
            padding: 0.3rem 1.8rem 0.3rem 0.6rem !important;
            border-radius: 8px !important;
            border: 1px solid #e2e8f0 !important;
            outline: none !important;
            cursor: pointer !important;
            font-size: 0.8125rem !important;
        }

        /* --- Global Premium Action Buttons --- */
        .btn-group-premium {
            display: flex;
            gap: 8px;
            justify-content: center;
            align-items: center;
        }

        .btn-action-premium {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            text-decoration: none !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            cursor: pointer;
            padding: 0;
            position: relative;
        }

        .btn-action-premium:hover {
            transform: scale(1.2) translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            z-index: 10;
        }

        /* Edit - Green */
        .btn-action-premium.edit {
            color: #22c55e;
            border-color: #dcfce7;
            background-color: #f0fdf4;
        }

        .btn-action-premium.edit:hover {
            background-color: #22c55e;
            color: #fff;
            border-color: #22c55e;
        }

        /* Info/Listing - Blue */
        .btn-action-premium.info {
            color: #3b82f6;
            border-color: #dbeafe;
            background-color: #eff6ff;
        }

        .btn-action-premium.info:hover {
            background-color: #3b82f6;
            color: #fff;
            border-color: #3b82f6;
        }

        /* Warning/Star - Amber */
        .btn-action-premium.warning {
            color: #f59e0b;
            border-color: #fef3c7;
            background-color: #fffbeb;
        }

        .btn-action-premium.warning:hover {
            background-color: #f59e0b;
            color: #fff;
            border-color: #f59e0b;
        }

        /* Delete - Red */
        .btn-action-premium.delete {
            color: #ef4444;
            border-color: #fee2e2;
            background-color: #fef2f2;
        }

        .btn-action-premium.delete:hover {
            background-color: #ef4444;
            color: #fff;
            border-color: #ef4444;
        }

        .btn-action-premium i {
            display: inline-block;
            line-height: 1;
            transition: transform 0.3s;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>



    <!-- project css file  -->

    <link rel="stylesheet" href="public/admin/css/ebazar.style.min.css">
    <link rel="stylesheet" href="public/admin/css/dashboard.css?v=6">

    <!-- js -->
    <script src="public/includes/js/jquery.js"></script>
    <script src="public/includes/js/sweetalert2.all.min.js"></script>




    <style>
        /* Global Typography Standard - Sentence Case for Admin Contextual Elements */
        .page-header h1,
        .page-header h3,
        .card-header h6,
        .form-label,
        .label-premium,
        .attr-section-label,
        .brand-stat-label,
        .metric-label,
        .stat-label,
        .btn-premium-save,
        .btn-premium-cancel,
        .btn-set-task,
        .btn-premium-add {
            text-transform: none !important;
            letter-spacing: normal !important;
        }

        .brand-table th,
        .category-table th,
        #couponTable th,
        .theme-table th,
        #myDataTable th {
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            color: #64748b !important;
        }

        .form-label,
        .col-form-label {
            font-weight: 600 !important;
            color: #475569 !important;
        }

        /* Dirty Form Detection UI - Placed here to override Bootstrap d-flex */
        .dirty-check-actions {
            display: none !important;
        }

        .dirty-check-actions.show-actions {
            display: flex !important;
            animation: fadeInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>

<body>

    <div id="ebazar-layout" class="theme-blue">

        <?php
        require_once 'app/views/includes/admin/sidebar.php';
        ?>

        <main class="main px-lg-4 px-md-4">
            <?php
            require_once 'app/views/includes/admin/header.php';
            ?>
            <!-- body -->
            <?php require_once 'app/views/pages/admin/' . $pages . '.php' ?>

        </main>


    </div>




    <!-- Jquery Core Js -->
    <script src="public/admin/bundles/libscripts.bundle.js"></script>
    <!-- Plugin Js -->
    <script src="public/admin/bundles/apexcharts.bundle.js"></script>
    <script src="public/admin/bundles/dataTables.bundle.js"></script>
    <script src="public/admin/js/ckeditor.js"></script>
    <!-- <script src="public/admin/js/popper.min.js"></script> -->

    <!-- <script src="public/admin/js/page/profile.js"></script> -->
    <script src="public/admin/js/page/index.js"></script>
    <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB1Jr7axGGkwvHRnNfoOzoVRFV3yOPHJEU&amp;callback=myMap"></script> -->
    <!-- Jquery Page Js -->
    <script src="public/admin/js/template.js?v=9"></script>

    <!-- Services -->
    <script src="services/base.js"></script>
    <script src="services/productService.js"></script>
    <script src="services/statisticalService.js"></script>

    <script>
        // --- Smart Search Logic (Accent-Insensitive) ---
        function removeAccents(str) {
            if (!str) return '';
            return str.normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd').replace(/Đ/g, 'D')
                .toLowerCase();
        }

        // Extend DataTables to support accent-insensitive search
        if ($.fn.dataTable) {
            // 1. Normalize data content for searching
            $.fn.dataTable.ext.type.search.string = function (data) {
                return removeAccents(data);
            };

            // 2. Intercept API search calls to normalize terms
            var oldSearch = $.fn.dataTable.Api.prototype.search;
            $.fn.dataTable.Api.prototype.search = function (val) {
                if (arguments.length > 0 && typeof val === 'string' && val.length > 0) {
                    arguments[0] = removeAccents(val);
                }
                return oldSearch.apply(this, arguments);
            };
        }

        // DataTable
        const tableEle = document.querySelector('#myDataTable');
        if (tableEle) {

            $('#myDataTable')
                .dataTable({
                    responsive: false,
                    dom: '<"d-flex justify-content-between align-items-center mb-4"<"d-flex align-items-center gap-2"l><"d-flex align-items-center gap-2"f>>rt<"d-flex justify-content-between align-items-center mt-4"ip>',
                    columnDefs: [
                        { targets: [-1], orderable: false, className: 'text-center' },
                        { targets: [-3], className: 'dt-body-right' }
                    ],
                    order: [
                        [1, 'desc']
                    ], // Sắp xếp giảm dần theo cột đầu tiên khi bảng được khởi tạo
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
        }
        //Ch-editer
        const ckeditorEle = document.querySelector('#editor');
        if (ckeditorEle) {
            ClassicEditor
                .create(ckeditorEle)
                .then(editor => {
                    // Listen for changes to trigger dirty state
                    editor.model.document.on('change:data', () => {
                        const form = ckeditorEle.closest('form');
                        if (form && form.classList.contains('dirty-check-form')) {
                            const actions = form.querySelector('.dirty-check-actions');
                            if (actions) actions.classList.add('show-actions');
                        }
                    });
                })
                .catch(error => {
                    console.error(error);
                });
        }

        // Global Dirty Form Detection
        function initDirtyCheck() {
            const forms = document.querySelectorAll('.dirty-check-form');
            forms.forEach(form => {
                const actions = form.querySelector('.dirty-check-actions');
                if (!actions) return;

                const markDirty = () => {
                    actions.classList.add('show-actions');
                };

                // Listen for standard inputs
                form.querySelectorAll('input, textarea, select').forEach(input => {
                    // For text/number inputs, trigger on input
                    if (input.type === 'text' || input.type === 'number' || input.tagName === 'TEXTAREA') {
                        input.addEventListener('input', markDirty, { once: true });
                    } else {
                        // For others (select, radio, file), trigger on change
                        input.addEventListener('change', markDirty, { once: true });
                    }
                });
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Delay initialization slightly to avoid false-positive triggers from auto-fill or initial scripts
            setTimeout(initDirtyCheck, 300);
        });
    </script>

</body>



</html>