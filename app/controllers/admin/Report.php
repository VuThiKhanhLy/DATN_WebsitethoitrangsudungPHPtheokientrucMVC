<?php
class Report extends Controller
{
    private $res = null;
    private $req = null;
    private $orderModel;
    private $purchaseOrderModel;
    private $storeCustomModel;
    private $categoryModel;
    private $userModel;

    function __construct()
    {
        $this->res = new Response;
        $this->checkRoleAdmin();

        $this->req = new Request;
        $this->orderModel = $this->model('OrderModel');
        $this->purchaseOrderModel = $this->model('PurchaseOrderModel');
        $this->storeCustomModel = $this->model('StoreCustomModel');
        $this->categoryModel = $this->model('CategoryModel');
        $this->userModel = $this->model('UserModel');
    }

    private function checkRoleAdmin()
    {
        $accessToken = null;
        // Kiểm tra accessToken
        if (!empty(Session::get('userLogin'))) {
            $accessToken = JWT::verifyJWT(Session::get('userLogin')) ?? '';
        } else {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'home');
        }

        // kiểm tra accessToken còn hạn
        if (!empty($accessToken) && isset($accessToken['error'])) {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'home');
        }

        $dataUserCurrent = $accessToken['payload'];
        // role_id = 3 thường là khách hàng, role_id = 1 hoặc 2 là quản trị/nhân viên
        if ($dataUserCurrent['role_id'] == 3) {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'home');
        }
    }

    function Default()
    {
        $totalStats = $this->orderModel->getTotalStats();
        $totalRevenue = $totalStats['total_revenue'] ?? 0;
        $orderCount = $totalStats['total_orders'] ?? 0;
        $totalCogs = $this->purchaseOrderModel->sumPurchaseOrder() ?? 0;
        $profit = $totalRevenue - $totalCogs;

        $fields    = (array)($this->req->getFields() ?? []);
        $groupBy   = $fields['group_by'] ?? 'day';
        $type      = $fields['type']     ?? 'all';

        // Normalize dates based on group_by mode
        if ($groupBy === 'year') {
            $rawStart  = $fields['start_date'] ?? '';
            $year      = (!empty($rawStart) && is_numeric($rawStart)) ? (int)$rawStart : (int)date('Y');
            $startDate = $year . '-01-01';
            $endDate   = $year . '-12-31';
            $rawStartDate = $year;
        } elseif ($groupBy === 'month') {
            $rawStart  = !empty($fields['start_date']) ? $fields['start_date'] : date('Y-m-d');
            $startDate = date('Y-m-01', strtotime($rawStart));
            $endDate   = date('Y-m-t',  strtotime($rawStart));
            $rawStartDate = $rawStart;
        } else {
            $rawStart  = $fields['start_date'] ?? '';
            $endDate   = !empty($fields['end_date']) ? $fields['end_date'] : date('Y-m-d');
            // Logic: If start_date is empty, only show data for the specific end_date
            $startDate    = !empty($rawStart) ? $rawStart : $endDate;
            $rawStartDate = $rawStart; 
        }

        $page = !empty($fields['page']) ? (int)$fields['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $dataStoreCustom = $this->storeCustomModel->getAllStoreCustom();
        $storeName = $dataStoreCustom['name'] ?? 'Bloom Chic';

        $tab = $fields['tab'] ?? 'revenue';
        $productAnalytics = [];
        $top5Products = []; // For charts, unaffected by pagination
        $userAnalytics = [];
        $revenueData = [];
        $revenueByCategory = [];
        $totalRowsForTab = 0;

        if ($tab === 'product') {
            $productFilters = [
                'start_date' => $fields['start_date'] ?? '2020-01-01',
                'end_date'   => $fields['end_date'] ?? date('Y-m-d'),
                'cate_id'    => $fields['cate_id'] ?? '',
                'status'     => $fields['status'] ?? '',
                'min_price'  => $fields['min_price'] ?? '',
                'max_price'  => $fields['max_price'] ?? '',
                'search'     => $fields['search'] ?? '',
                'sort'       => $fields['sort'] ?? 'total_sold',
                'order'      => $fields['order'] ?? 'DESC'
            ];
            $productAnalytics = $this->orderModel->getProductAnalytics($productFilters, $limit, $offset);
            
            // Always fetch top 5 for chart, ignore current pagination offset
            $top5Products = $this->orderModel->getProductAnalytics($productFilters, 5, 0);

            $totalRowsForTab = $this->orderModel->getProductAnalyticsCount($productFilters);
            $exportProductData = $this->orderModel->getProductAnalytics($productFilters, 9999, 0);
            $revenueByCategory = $this->orderModel->getRevenueByCategory($productFilters['start_date'], $productFilters['end_date']);
        } elseif ($tab === 'user') {
            $userFilters = [
                'user_type' => $fields['user_type'] ?? '',
                'status'    => $fields['status'] ?? '',
                'min_spent' => $fields['min_spent'] ?? '',
                'max_spent' => $fields['max_spent'] ?? '',
                'sort'      => $fields['sort'] ?? 'total_spent',
                'order'     => $fields['order'] ?? 'DESC'
            ];
            $userAnalytics = $this->userModel->getUserAnalytics($userFilters, $limit, $offset);
            $totalRowsForTab = $this->userModel->getUserAnalyticsCount($userFilters);
            $exportUserData = $this->userModel->getUserAnalytics($userFilters, 9999, 0);
            $userGrowth = $this->userModel->getUserGrowth(30);
        } else {
            $revenueData = $this->orderModel->getRevenueReportByDate($startDate, $endDate, $type, $groupBy, $limit, $offset);
            $totalRowsForTab = $this->orderModel->getRevenueReportCount($startDate, $endDate, $type, $groupBy);
        }

        $totalPages = ceil($totalRowsForTab / $limit);
        $categories = $this->categoryModel->getAllCategory();

        // Fetch Grand Totals (Entire Range)
        $fullRevenueData = $this->orderModel->getRevenueReportByDate($startDate, $endDate, $type, $groupBy, 999999, 0);

        $this->view('layoutServer', [
            'title' => 'Thống kê',
            'active' => 'report',
            'pages' => 'report',
            'totalRevenue' => $totalRevenue,
            'orderCount' => $orderCount,
            'profit' => $profit,
            'revenueData'  => $revenueData ?? [],
            'exportProductData' => $exportProductData ?? [],
            'exportUserData'    => $exportUserData ?? [],
            'fullRevenueData'   => $fullRevenueData ?? [],
            'productAnalytics' => $productAnalytics ?? [],
            'top5Products'     => $top5Products ?? [],
            'userAnalytics'    => $userAnalytics ?? [],
            'userGrowth'       => $userGrowth ?? [],
            'revenueByCategory' => $revenueByCategory ?? [],
            'categories'    => $categories,
            'tab'          => $tab,
            'page'         => $page,
            'totalPages'   => $totalPages,
            'totalRows'    => $totalRowsForTab,
            'startDate'    => $startDate,
            'endDate'      => $endDate,
            'rawStartDate' => $rawStartDate ?? $startDate,
            'reportType'   => $type,
            'groupBy'      => $groupBy,
            'storeName'    => mb_strtoupper($storeName, 'UTF-8'),
            'grandTotals'  => [
                'total_orders'   => array_sum(array_column($fullRevenueData, 'total_orders')),
                'gross_revenue'  => array_sum(array_column($fullRevenueData, 'gross_revenue')),
                'total_discount' => array_sum(array_column($fullRevenueData, 'total_discount')),
                'refund_amount'  => array_sum(array_column($fullRevenueData, 'refund_amount')),
                'net_revenue'    => array_sum(array_column($fullRevenueData, 'net_revenue')),
                'total_profit'   => array_sum(array_column($fullRevenueData, 'total_profit')),
            ],
            'fields' => $fields,
        ]);
    }
}
