<?php

class DashBoard extends Controller
{

    use SweetAlert;
    private $req = null;
    private $res = null;
    private $productModel;
    private $userModel;
    private $categoryModel;
    private $storeCustomModel;
    private $orderModel;
    private $purchaseOrderModel;
    private $visitorModel;
    function __construct()
    {
        $this->res = new Response;
        $this->checkRoleAdmin();

        $this->req = new Request;
        $this->productModel = $this->model('ProductModel');
        $this->categoryModel = $this->model('CategoryModel');
        $this->storeCustomModel = $this->model('StoreCustomModel');
        $this->userModel = $this->model('UserModel');
        $this->orderModel = $this->model('OrderModel');
        $this->purchaseOrderModel = $this->model('PurchaseOrderModel');
        $this->visitorModel = $this->model('VisitorModel');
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

        // kiểm tra accessToken con han
        if (!empty($accessToken) && isset($accessToken['error'])) {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'home');
        }

        $dataUserCurrent = $accessToken['payload'];
        if ($dataUserCurrent['role_id'] == 3) {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'home');
        }
    }



    function Default()
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            $this->ToastSession($toastMessage, $toastType);
        }

        // --- REAL DATA FETCHING ---
        $prodCount = $this->productModel->countProduct();
        $userCount = $this->userModel->countUser();
        $totalStats = $this->orderModel->getTotalStats();

        $orderCount = $totalStats['total_orders'] ?? 0;
        $totalRevenue = $totalStats['total_revenue'] ?? 0;
        $potentialRevenue = $totalStats['potential_revenue'] ?? 0;

        // Nhận xu hướng thống kê cho biểu đồ (24 tháng qua)
        $dataAmountTrend = $this->orderModel->getAmountStatistical();

        // --- IMPORT COST ---
        $totalCogs = $this->purchaseOrderModel->sumPurchaseOrder() ?? 0;

        // Profit based on completed orders
        $profit = $totalRevenue - $totalCogs;

        // Additional Stats
        $dataProdOrderBySold = $this->productModel->getAllProductOrderBySold() ?? [];
        $dataProdAll = $this->productModel->getAllProduct() ?? [];

        $totalSold = 0;
        foreach ($dataProdAll as $item) {
            $totalSold += ($item['sold'] ?? 0);
        }

        $totalVisitors = $this->visitorModel->getTotalVisits();
        $todayVisitors = $this->visitorModel->getTodayVisits();
        $todayOrders = $this->orderModel->getTodayOrderCount();

        // --- RECENT ACTIVITIES FEED ---
        $recentOrders = $this->db->query("SELECT o.id, o.order_date as created_at, u.fullname, 'order' as type, os.name as meta FROM orders o JOIN user u ON o.user_id = u.id JOIN order_status os ON o.order_status_id = os.id ORDER BY o.order_date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        $recentUsers = $this->db->query("SELECT id, create_At as created_at, fullname, 'user' as type, 'Đăng ký tài khoản mới' as meta FROM user ORDER BY create_At DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        $recentContacts = $this->db->query("SELECT id, create_at as created_at, CONCAT(firstname, ' ', lastname) as fullname, 'contact' as type, question as meta FROM contact_help ORDER BY create_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        $recentReviews = $this->db->query("SELECT r.id, r.create_at as created_at, u.fullname, 'review' as type, r.comment as meta FROM ratings r JOIN user u ON r.user_id = u.id ORDER BY r.create_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

        $recentActivities = array_merge($recentOrders, $recentUsers, $recentContacts, $recentReviews);
        usort($recentActivities, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        $recentActivities = array_slice($recentActivities, 0, 5);

        $this->view('layoutServer', [
            'title' => 'Bloom Chic | Admin Dashboard',
            'active' => 'dashboard',
            'pages' => 'dashboard',
            'prodCount' => is_array($prodCount) ? ($prodCount['countProduct'] ?? 0) : ($prodCount ?: 0),
            'userCount' => is_array($userCount) ? ($userCount['countUser'] ?? 0) : ($userCount ?: 0),
            'dataProdOrderBySold' => $dataProdOrderBySold,
            'totalRevenue' => $totalRevenue,
            'totalSold' => $totalSold,
            'orderCount' => $orderCount,
            'sumPurchaseOrder' => $totalCogs,
            'profit' => $profit,
            'totalVisitors' => $totalVisitors ?? 0,
            'todayVisitors' => $todayVisitors ?? 0,
            'todayOrders' => $todayOrders ?? 0,
            'recentActivities' => $recentActivities,
            'potentialRevenue' => $potentialRevenue
        ]);
    }
}
