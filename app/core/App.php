<?php
class App
{
    // Ví dụ URL: http://localhost/ecommerce/Home/Default/1/2/3
    protected $controller = 'Home'; // Controller mặc định
    protected $action = 'Default';  // Action mặc định
    protected $params = [];         // Tham số từ URL
    protected $__routes;            // Đối tượng xử lý Route
    protected $__DBShare;           // Đối tượng kết nối Database dùng chung

    static public $app;             // Instance của ứng dụng (Singleton pattern)

    public function __construct()
    {
        try {
            self::$app = $this;

            // Khởi tạo DBShare để dùng chung kết nối Database
            if (class_exists('DBShare')) {
                $dbShareObject = new DBShare;
                $this->__DBShare = $dbShareObject->db;
            }

            // Nhận và phân tích URL từ trình duyệt
            $url = $this->handleUrl();
            
            // Theo dõi lượt truy cập của khách hàng (Toàn trang)
            require_once './app/models/VisitorModel.php';
            $visitorModel = new VisitorModel();
            $visitorModel->incrementVisit();

            // Xử lý Route (Chuyển đổi đường dẫn ảo thành đường dẫn thật)
            $this->__routes = new Route();
            $url = $this->__routes->handleRoute($url);

            // Xử lý Middlewares (Các lớp trung gian kiểm soát quyền truy cập)
            $this->handleRouteMiddleware($this->__routes->getKeyRoute(), $this->__DBShare); // Middleware cho từng Route cụ thể
            $this->handleGlobalMiddleware($this->__DBShare);  // Middleware cho toàn bộ ứng dụng (Global)

            // Khởi tạo AppServiceProvider (Chia sẻ dữ liệu dùng chung cho View)
            $this->handleAppServiceProvider($this->__DBShare);

            // Kiểm tra sự tồn tại của file Controller dựa trên URL
            $urlCheck = '';
            if (!empty($url)) {
                foreach ($url as $key => $item) {
                    // Xây dựng đường dẫn file để kiểm tra
                    $urlCheck .= $item . '/';
                    $fileCheck = rtrim($urlCheck, '/');
                    
                    // Chuyển mảng đường dẫn thành mảng xử lý
                    $fileArr = explode('/', $fileCheck);
                    
                    // Viết hoa chữ cái đầu của tên Controller (Chuẩn PSR-4)
                    $fileArr[count($fileArr) - 1] = ucfirst($fileArr[count($fileArr) - 1]);
                    $fileCheck = implode('/', $fileArr);

                    // Loại bỏ phần tử URL đã được xử lý làm thư mục/controller
                    if (!empty($url[$key - 1])) {
                        unset($url[$key - 1]);
                    }

                    // Nếu tìm thấy file controller thì dừng lại
                    if (file_exists('./app/controllers/' . $fileCheck . '.php')) {
                        $urlCheck = $fileCheck;
                        break;
                    }
                }
                $url = array_values($url);
            }

            // Nếu không có URL cụ thể, mặc định là trang chủ
            if (empty($urlCheck)) {
                $urlCheck = $this->controller;
            }


            // Xử lý khởi tạo Controller
            if (!empty($url)) {
                if (file_exists('./app/controllers/' . $urlCheck . '.php')) {
                    $this->controller = $url[0];
                    unset($url[0]);
                } else {
                    $this->loadError('notFound'); // Trả về lỗi 404 nếu không tìm thấy file
                    die();
                }
            }

            // Nạp file Controller và khởi tạo đối tượng
            require_once './app/controllers/' . $urlCheck . '.php';
            $controllerInstance = new $this->controller();

            // Chia sẻ kết nối Database cho Controller
            if (!empty($this->__DBShare)) {
                $controllerInstance->db = $this->__DBShare;
            }


            // Xử lý Action (Hàm bên trong Controller)
            if (!empty($url[1]) && method_exists($controllerInstance, $url[1])) {
                $this->action = $url[1];
                unset($url[1]);
            }

            // Xử lý Params (Các tham số còn lại trên URL)
            $this->params = $url ? array_values($url) : [];

            // Gọi Action và truyền Params vào
            call_user_func_array([$controllerInstance, $this->action], $this->params);
        } catch (\Throwable $e) {
            // Xử lý ngoại lệ và hiển thị lỗi hệ thống/database
            $mess = $e->getMessage();
            $line = $e->getFile();
            $file = $e->getLine();
            $this->loadError('database', ['message' => $mess, 'line' => $line, 'file' => $file]);
        }
    }

    // Hàm nhận và xử lý chuỗi URL từ $_GET['url']
    protected function handleUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(trim($_GET['url'], '/')));
        }
    }

    // Hàm hiển thị trang lỗi
    public function loadError($nameError, $data = [])
    {
        extract($data);
        require_once "./app/errors/$nameError.php";
    }

    // Hàm xử lý Middleware theo từng Route
    public function handleRouteMiddleware($routeKey, $dbShare)
    {
        global $config;
        $routeKey = trim($routeKey);
        if (!empty($config['app']['routeMiddleware'])) {
            $routeMiddlewareArr = $config['app']['routeMiddleware'];
            foreach ($routeMiddlewareArr as $key => $middlewareItem) {

                // Kiểm tra file middleware có tồn tại không rồi nạp vào
                if ($routeKey == trim($key) && file_exists('app/middlewares/' . $middlewareItem . '.php')) {
                    require_once 'app/middlewares/' . $middlewareItem . '.php';

                    if (class_exists($middlewareItem)) {
                        $middlewareObject = new $middlewareItem();
                        if (!empty($dbShare)) {
                            $middlewareObject->db = $dbShare;
                        }
                        $middlewareObject->handle(); // Chạy hàm handle của middleware
                    }
                }
            }
        }
    }

    // Hàm xử lý Middleware chạy cho toàn bộ ứng dụng
    public function handleGlobalMiddleware($dbShare)
    {
        global $config;
        if (!empty($config['app']['globalMiddleware'])) {
            $globalMiddlewareArr = $config['app']['globalMiddleware'];
            foreach ($globalMiddlewareArr as $middlewareItem) {

                // Kiểm tra file middleware có tồn tại không rồi nạp vào
                if (file_exists('app/middlewares/' . $middlewareItem . '.php')) {
                    require_once 'app/middlewares/' . $middlewareItem . '.php';

                    if (class_exists($middlewareItem)) {
                        $middlewareObject = new $middlewareItem();
                        if (!empty($dbShare)) {
                            $middlewareObject->db = $dbShare;
                        }
                        $middlewareObject->handle();
                    }
                }
            }
        }
    }

    // Hàm xử lý AppServiceProvider (Dùng để khởi tạo dữ liệu dùng chung cho View)
    public function handleAppServiceProvider($dbShare)
    {
        global $config;

        if (!empty($config['app']['boot'])) {
            $serviceProviderArr = $config['app']['boot'];

            foreach ($serviceProviderArr as $serviceName) {

                // Kiểm tra file service có tồn tại không rồi nạp vào
                if (file_exists('app/core/dataShare/' . $serviceName . '.php')) {
                    require_once 'app/core/dataShare/' . $serviceName . '.php';

                    if (class_exists($serviceName)) {
                        $serviceProviderObject = new $serviceName();
                        if (!empty($dbShare)) {
                            $serviceProviderObject->db = $dbShare;
                        }
                        $serviceProviderObject->boot(); // Chạy hàm khởi động của service
                    }
                }
            }
        }
    }
}
