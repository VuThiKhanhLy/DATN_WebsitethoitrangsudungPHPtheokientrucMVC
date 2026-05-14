<?php
class Account extends Controller
{
    use SweetAlert;

    private $req = null;
    private $res = null;
    private $userModel;
    private $orderModel;
    private $addressModel;
    private $productModel;
    private $walletModel;
    private $user_id = null;

    // Google OAuth Config (Should ideally be in configs/app.php)
    private $googleClientId;
    private $googleClientSecret;
    private $googleRedirectUri;



    public function __construct()
    {
        global $config;
        $this->req = new Request;
        $this->res = new Response;
        $this->userModel = $this->model('UserModel');
        $this->orderModel = $this->model('OrderModel');
        $this->addressModel = $this->model('AddressModel');
        $this->productModel = $this->model('ProductModel');
        $this->walletModel = $this->model('WalletModel');
        $this->user_id = ViewShare::$dataShare['userData']['user_id'] ?? '';

        // Load Google Config from global config
        $this->googleClientId = $config['app']['google_client_id'] ?? '';
        $this->googleClientSecret = $config['app']['google_client_secret'] ?? '';
        $this->googleRedirectUri = _WEB_ROOT . '/google-callback';
    }

    function Default()
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            // Handled by layout
        }

        $dataOrder = $this->orderModel->getAllOrderByUser($this->user_id);
        $dataUserCurrent = $this->userModel->getOneUser($this->user_id);


        $this->view('layoutClient', [
            'title' => 'Quản lý tài khoản',
            'currentPath' => '',
            'pages' => 'account/myAccount',
            'dataOrder' => $dataOrder ?? [],
            'dataUserCurrent' => $dataUserCurrent ?? [],
        ]);

    }

    public function wallet()
    {
        if (!$this->user_id) {
            return $this->res->redirect('login');
        }

        $balance = $this->walletModel->getBalance($this->user_id);
        $pendingTotal = $this->walletModel->getPendingWithdrawalTotal($this->user_id);
        $transactions = $this->walletModel->getTransactions($this->user_id);

        $this->view('layoutClient', [
            'title' => 'Ví tiền của bạn',
            'currentPath' => '',
            'pages' => 'account/wallet',
            'balance' => $balance,
            'pendingTotal' => $pendingTotal,
            'transactions' => $transactions,
        ]);
    }

    public function requestWithdraw()
    {
        if (!$this->req->isPost() || !$this->user_id) {
            return $this->res->redirect('my-wallet');
        }

        $dataPost = $this->req->getFields();
        $amount = intval($dataPost['amount'] ?? 0);
        $bankInfo = trim($dataPost['bank_info'] ?? '');

        if ($amount < 50000) {
            return $this->res->setToastSession('error', 'Số tiền rút tối thiểu là 50.000đ', 'my-wallet');
        }

        if (empty($bankInfo)) {
            return $this->res->setToastSession('error', 'Vui lòng cung cấp thông tin tài khoản ngân hàng', 'my-wallet');
        }

        $balance = $this->walletModel->getBalance($this->user_id);
        $pendingTotal = $this->walletModel->getPendingWithdrawalTotal($this->user_id);
        $availableBalance = $balance - $pendingTotal;

        if ($amount > $availableBalance) {
            return $this->res->setToastSession('error', 'Số dư khả dụng không đủ (bạn đang có các yêu cầu rút tiền chờ xử lý)', 'my-wallet');
        }

        // Tạo yêu cầu rút tiền nhưng CHƯA trừ tiền ngay
        $success = $this->walletModel->createWithdrawRequest($this->user_id, $amount, $bankInfo);
        if ($success) {
            return $this->res->setToastSession('success', 'Đã gửi yêu cầu rút tiền thành công. Vui lòng chờ Admin xác nhận.', 'my-wallet');
        }

        return $this->res->setToastSession('error', 'Có lỗi xảy ra, vui lòng thử lại sau', 'my-wallet');
    }

    function order()
    {
        $dataOrder = $this->orderModel->getAllOrderByUser($this->user_id);

        $this->view('layoutClient', [
            'title' => 'Lịch sử mua hàng',
            'currentPath' => '',
            'pages' => 'account/order',
            'dataOrder' => $dataOrder ?? [],
        ]);
    }

    // --- ADDRESS BOOK METHODS ---

    public function addresses()
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            // Handled by layout
        }

        $dataAddress = $this->addressModel->getAllByUser($this->user_id);

        $this->view('layoutClient', [
            'title' => 'Sổ địa chỉ',
            'currentPath' => '',
            'pages' => 'account/addresses',
            'dataAddress' => $dataAddress ?? [],
        ]);
    }

    public function ratings()
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            // Handled by layout
        }

        // Lấy xếp hạng của người dùng - SỬ DỤNG PREPARED STATEMENT
        $sql = "SELECT r.*, p.title, p.slug, p.thumb, p.price 
                FROM ratings r 
                JOIN product p ON r.prod_id = p.id 
                WHERE r.user_id = ? 
                ORDER BY r.create_at DESC";
        $dataRatings = $this->db->query_prepare($sql, [$this->user_id])->fetchAll(PDO::FETCH_ASSOC);

        $this->view('layoutClient', [
            'title' => 'Đánh giá & Phản hồi',
            'currentPath' => '',
            'pages' => 'account/ratings',
            'dataRatings' => $dataRatings ?? [],
        ]);
    }

    public function addAddress()
    {
        if ($this->req->isPost()) {
            $dataPost = $this->req->getFields();

            $this->req->rules([
                'fullname' => 'required',
                'phone' => 'required|phone',
                'address' => 'required',
            ]);

            $this->req->message([
                'fullname.required' => 'Vui lòng nhập họ tên.',
                'phone.required' => 'Vui lòng nhập số điện thoại.',
                'phone.phone' => 'Vui lòng nhập định dạng SĐT hợp lệ.',
                'address.required' => 'Vui lòng nhập địa chỉ.',
            ]);

            $this->req->validate();
            $dataError = $this->req->errors();

            if (!empty($dataError)) {
                return $this->res->setToastSession('error', reset($dataError), 'account/addresses');
            }

            $dataInsert = [
                'fullname' => $dataPost['fullname'],
                'phone' => $dataPost['phone'],
                'address' => $dataPost['address'],
                'is_default' => isset($dataPost['is_default']) ? 1 : 0
            ];

            if ($this->addressModel->addAddress($this->user_id, $dataInsert)) {
                return $this->res->setToastSession('success', 'Thêm địa chỉ thành công.', 'account/addresses');
            } else {
                return $this->res->setToastSession('error', 'Có lỗi xảy ra, vui lòng thử lại.', 'account/addresses');
            }
        }
    }

    public function setDefaultAddress($id)
    {
        if ($this->addressModel->setDefault($id, $this->user_id)) {
            return $this->res->setToastSession('success', 'Đã đặt làm địa chỉ mặc định.', 'account/addresses');
        } else {
            return $this->res->setToastSession('error', 'Không thể đặt mặc định, vui lòng thử lại.', 'account/addresses');
        }
    }

    public function deleteAddress($id)
    {
        if ($this->addressModel->deleteAddress($id, $this->user_id)) {
            return $this->res->setToastSession('success', 'Đã xóa địa chỉ thành công.', 'account/addresses');
        } else {
            return $this->res->setToastSession('error', 'Không thể xóa địa chỉ.', 'account/addresses');
        }
    }

    public function updateAddress($id)
    {
        if ($this->req->isPost()) {
            $dataPost = $this->req->getFields();

            $this->req->rules([
                'fullname' => 'required',
                'phone' => 'required|phone',
                'address' => 'required',
            ]);

            $this->req->message([
                'fullname.required' => 'Vui lòng nhập họ tên.',
                'phone.required' => 'Vui lòng nhập số điện thoại.',
                'phone.phone' => 'Vui lòng nhập định dạng SĐT hợp lệ.',
                'address.required' => 'Vui lòng nhập địa chỉ.',
            ]);

            $this->req->validate();
            $dataError = $this->req->errors();

            if (!empty($dataError)) {
                return $this->res->setToastSession('error', reset($dataError), 'account/addresses');
            }

            $dataUpdate = [
                'fullname' => $dataPost['fullname'],
                'phone' => $dataPost['phone'],
                'address' => $dataPost['address'],
                'is_default' => isset($dataPost['is_default']) ? 1 : 0
            ];

            if ($this->addressModel->updateAddress($id, $this->user_id, $dataUpdate)) {
                return $this->res->setToastSession('success', 'Cập nhật địa chỉ thành công.', 'account/addresses');
            } else {
                return $this->res->setToastSession('error', 'Có lỗi xảy ra, vui lòng thử lại.', 'account/addresses');
            }
        }
    }



    function orderDetail($order_id)
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            // Handled by layout
        }

        $orderIdArr = explode('-', $order_id);
        // [0] => 10 // order_id
        // [1] => zFicq1700390884 // order_code
        $order_id = reset($orderIdArr);

        $dataOrder = $this->orderModel->getAllOrderItemByUser($order_id);
        $dataOrderStatus = $this->orderModel->getAllOrderStatus();


        if (!empty($dataOrder)) {
            $dataOrderNew = [];
            foreach ($dataOrder as $item) {
                $idVariant = $item['product_variant_id'];
                if (!isset($dataOrderNew[$idVariant])) {
                    $dataOrderNew[$idVariant] = [
                        'product_variant_id' => $idVariant,
                        'title' => $item['title'],
                        'thumb' => $item['thumb'],
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'order_id' => $item['order_id'],
                        'order_date' => $item['order_date'],
                        'order_code' => $item['order_code'],
                        'fullname' => $item['fullname'],
                        'phone' => $item['phone'],
                        'address' => $item['address'],
                        'order_status_id' => $item['order_status_id'],
                        'total_money' => $item['total_money'],
                        'prod_id' => $item['prod_id'],
                        'slug' => $item['slug'],
                        'coupon_id' => $item['coupon_id'],
                        'shipping_coupon_id' => $item['shipping_coupon_id'],
                        'sub_total' => $item['price'] * $item['quantity'],
                        'payment_method_name' => $item['payment_method_name'],
                        'rating_id' => $item['rating_id'],
                        'attribute_values' => [$item['attribute_value']],

                    ];
                } else {
                    $dataOrderNew[$idVariant]['attribute_values'][] = $item['attribute_value'];
                }
            }

            foreach ($dataOrderNew as &$item) {
                $item['attribute_values'] = implode('-', $item['attribute_values']);
            }

            $dataOrderNew = array_values($dataOrderNew);
        }



        $this->view('layoutClient', [
            'title' => 'Chi tiết đơn hàng',
            'currentPath' => '',
            'pages' => 'account/orderDetail',
            'dataOrder' => $dataOrderNew ?? [],
            'dataOrderStatus' => $dataOrderStatus ?? [],
        ]);
    }


    function checkIdentificateExistedApi()
    {
        if ($this->req->isPost()) {
            $dataPost = $this->req->getFields();
            $data = $this->userModel->checkEmailExistedApi($dataPost['email']);
            echo json_encode($data);
            return;
        }
    }

    function checkStrongPasswordApi()
    {
        if ($this->req->isPost()) {
            $dataPost = $this->req->getFields();
            $isCheckPass = Format::isStrongPassword($dataPost['password']);
            echo json_encode($isCheckPass ? ['code' => 200] : ['code' => 400]);
        }
    }

    // Đăng nhập
    public function login()
    {
        $dataValueOld = [];
        $type = 'error';

        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            $this->ToastSession($toastMessage, $toastType);
            return $this->renderLoginPage($dataValueOld, $toastMessage, $toastType);
        }

        $dataPost = $this->req->getFields();
        $dataValueOld = $dataPost;

        // Đặt quy tắc
        $this->req->rules([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Đặt tin nhắn
        $this->req->message([
            'email.required' => 'Vui lòng không để trống email.',
            'email.email' => 'Vui lòng nhập đúng định dạng email.',
            'password.required' => 'Vui lòng không để trống mật khẩu.',
        ]);

        //Bat dau validate
        $this->req->validate();
        $dataError = $this->req->errors();
        // Neu co loi validate se hien loi
        if (!empty($dataError)) {
            $this->Toast($type, reset($dataError));
            return $this->renderLoginPage($dataValueOld);
        }

        //Kiem tra email co ton tai
        $isEmailExisted = $this->userModel->checkEmailExisted($dataPost['email']);

        if (empty($isEmailExisted)) {
            $this->Toast($type, 'Email hoặc mật khẩu không chính xác.');
            return $this->renderLoginPage($dataValueOld);
        }

        // Neu tai khoan bi khoa se hien thi loi
        if ($isEmailExisted['isBlock'] != 0) {
            $this->Toast($type, 'Tài khoản của bạn đã bị khoá.');
            return $this->renderLoginPage($dataValueOld);
        }

        // Kiểm tra mật khẩu
        if (password_verify($dataPost['password'], $isEmailExisted['password'])) {
            $userData = [
                'user_id' => $isEmailExisted['id'],
                'role_id' => $isEmailExisted['role_id'],
                'fullname' => $isEmailExisted['fullname'],
                'avatar' => $isEmailExisted['avatar'],
                'isBlock' => $isEmailExisted['isBlock'],
            ];

            if (!empty($isEmailExisted['avatar'])) {
                $userData['avatar'] = $isEmailExisted['avatar'];
            }

            // Tạo mã thông báo
            $accessToken = JWT::createJWT($userData, (2 * 3600)); // 2h
            $refreshToken = JWT::createJWT(['refreshToken' => $isEmailExisted['id']], (7 * 24 * 3600)); //7 day

            $dataToken = [
                'accessToken' => $accessToken,
                'refreshToken' => $refreshToken,
                'update_at' => date('Y-m-d H:i:s'),
            ];

            // Cập nhật mã thông báo
            if ($this->userModel->updateToken($isEmailExisted['id'], $dataToken)) {
                Session::set('userLogin', $accessToken);

                // Handle Remember Me (Native Cookie Fallback)
                if (isset($dataPost['remember'])) {
                    Cookie::set('keepLogin', $refreshToken, 7 * 24 * 3600);
                    Cookie::set('remember_email', $dataPost['email'], 30 * 24 * 3600);
                    Cookie::set('remember_me', 'true', 30 * 24 * 3600);
                } else {
                    Cookie::unsetCookie('keepLogin');
                    Cookie::unsetCookie('remember_email');
                    Cookie::unsetCookie('remember_me');
                }

                // Chuyển hướng gốc: Điều này kích hoạt lời nhắc "Lưu mật khẩu" của trình duyệt
                $redirectUrl = ((int) $isEmailExisted['role_id'] == 1 || (int) $isEmailExisted['role_id'] == 2) ? 'admin/DashBoard' : 'home';
                return $this->res->setToastSession('success', 'Đăng nhập thành công.', $redirectUrl);
            } else {
                $this->Toast('error', 'Có lỗi vui lòng đăng nhập lại.');
                return $this->renderLoginPage($dataValueOld);
            }
        } else {
            $this->Toast('error', 'Tài khoản hoặc mật khẩu không chính xác.');
            return $this->renderLoginPage($dataValueOld);
        }
    }
    private function renderLoginPage($dataValueOld = [], $toastMessage = '', $toastType = '')
    {
        $this->view('layoutClient', [
            'title' => 'Đăng nhập',
            'currentPath' => '',
            'pages' => 'account/login',
            'dataValueOld' => $dataValueOld ?? [],
            'rememberMeChecked' => false,
            'toastMessage' => $toastMessage,
            'toastType' => $toastType,
        ]);
    }
    // Kết thúc đăng nhập

    // Google OAuth
    public function googleLogin()
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        if (strpos($referer, 'signup') !== false) {
            Session::set('google_from', 'signup');
        } else {
            Session::set('google_from', 'login');
        }

        $authUrl = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
            'client_id' => $this->googleClientId,
            'redirect_uri' => $this->googleRedirectUri,
            'response_type' => 'code',
            'scope' => 'email profile',
            'access_type' => 'online',
        ]);
        header("Location: $authUrl");
        exit;
    }

    public function googleCallback()
    {
        if (!isset($_GET['code'])) {
            $this->Toast('error', 'Không nhận được mã xác thực từ Google.');
            $this->res->redirect('login');
            return;
        }

        $code = $_GET['code'];

        // Nhận mã thông báo truy cập
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'client_id' => $this->googleClientId,
            'client_secret' => $this->googleClientSecret,
            'redirect_uri' => $this->googleRedirectUri,
            'grant_type' => 'authorization_code',
            'code' => $code,
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);

        $tokenData = json_decode($response, true);
        if (isset($tokenData['error']) || !isset($tokenData['access_token'])) {
            $this->Toast('error', 'Lỗi xác thực Google. Vui lòng kiểm tra Client ID/Secret.');
            $this->res->redirect('login');
            return;
        }

        $accessToken = $tokenData['access_token'];

        // Nhận hồ sơ người dùng Google
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://www.googleapis.com/oauth2/v2/userinfo');
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $userResponse = curl_exec($ch);
        curl_close($ch);

        $googleUser = json_decode($userResponse, true);
        if (!isset($googleUser['email'])) {
            $this->Toast('error', 'Không thể lấy thông tin email từ Google.');
            $this->res->redirect('login');
            return;
        }

        // Kiểm tra xem người dùng có tồn tại thông qua phương thức hiện có không
        $userDataFromDb = $this->userModel->checkEmailExisted($googleUser['email']);

        // NẾU NGƯỜI DÙNG KHÔNG Tồn tại -> Gửi Email xác minh
        if (empty($userDataFromDb)) {
            $hashedPassword = password_hash(bin2hex(random_bytes(10)), PASSWORD_BCRYPT);
            $token = Format::generateRandomString(64);
            $subject = 'Xác nhận đăng ký qua Google.';
            $tokenUrl = _WEB_ROOT . '/signup-comfirm/' . $token;
            // Giả sử FileHtml::emailConfirm tồn tại như được sử dụng trong registerApi
            $body = TemplateHtml::emailConfirm($tokenUrl);

            $tempUser = array(
                'email' => $googleUser['email'],
                'fullname' => $googleUser['name'],
                'password' => $hashedPassword,
                'token' => password_hash($token, PASSWORD_BCRYPT)
            );

            // Gửi thư
            $sendMail = Services::sendCode($googleUser['email'], $subject, $body);

            if ($sendMail) {
                // Lưu vào database pending - SỬ DỤNG PREPARED STATEMENT
                $sqlInsert = "INSERT INTO pending_registration (email, fullname, password, reg_token, expires_at)
                             VALUES (?, ?, ?, ?, ?)
                             ON DUPLICATE KEY UPDATE fullname=VALUES(fullname), password=VALUES(password), reg_token=VALUES(reg_token), expires_at=VALUES(expires_at)";
                $expiresAt = date('Y-m-d H:i:s', time() + 3600);
                $this->db->query_prepare($sqlInsert, [$googleUser['email'], $googleUser['name'], $hashedPassword, $token, $expiresAt]);
                
                $this->AlertGmailConfirmation('Vui lòng kiểm tra email', 'success', 'login');
                return $this->renderLoginPage([]);
            } else {
                $this->Toast('error', 'Lỗi gửi mail xác nhận. Vui lòng thử lại.');
                $this->res->redirect('login');
                return;
            }
        }

        // NẾU NGƯỜI DÙNG Tồn tại -> Kiểm tra trạng thái chặn
        if ($userDataFromDb['isBlock'] != 0) {
            $this->Toast('error', 'Tài khoản của bạn đã bị khoá.');
            $this->res->redirect('login');
            return;
        }

        // Kiểm tra xem người dùng có đến từ trang Đăng ký hay không (thông qua mục đích cookie)
        if (isset($_COOKIE['google_register_intent'])) {
            setcookie('google_register_intent', '', time() - 3600, '/'); // Clear the intent
            $this->Alert('Email đã tồn tại', 'info', 'login', 5000, 'Email này đã được đăng ký và xác nhận trước đó. Vui lòng đăng nhập.', 'Đăng nhập ngay');
            return $this->renderLoginPage([]);
        }

        // Người dùng đăng nhập
        $userData = [
            'user_id' => $userDataFromDb['id'],
            'role_id' => $userDataFromDb['role_id'],
            'fullname' => $userDataFromDb['fullname'],
            'avatar' => $userDataFromDb['avatar'],
            'isBlock' => $userDataFromDb['isBlock'],
        ];

        // Tạo mã thông báo
        $jwtAccessToken = JWT::createJWT($userData, (2 * 3600)); // 2h
        $jwtRefreshToken = JWT::createJWT(['refreshToken' => $userDataFromDb['id']], (7 * 24 * 3600)); //7 day

        $dataToken = [
            'accessToken' => $jwtAccessToken,
            'refreshToken' => $jwtRefreshToken,
            'update_at' => date('Y-m-d H:i:s'),
        ];

        if ($this->userModel->updateToken($userDataFromDb['id'], $dataToken)) {
            Session::set('userLogin', $jwtAccessToken);
            Cookie::set('keepLogin', $jwtRefreshToken, 7 * 24 * 3600);

            $redirectUrl = ($userDataFromDb['role_id'] == 1) ? 'admin/DashBoard' : 'home';
            $this->Alert('Đăng nhập thành công', 'success', $redirectUrl, 1200);
            return $this->renderLoginPage([]);
        } else {
            $this->Toast('error', 'Có lỗi xử lý đăng nhập, vui lòng thử lại.');
            $this->res->redirect('login');
        }
    }


    // Register
    function register()
    {
        if ($this->req->isPost()) {
            $dataValueOld = $this->req->getFields();
        }
        $this->view('layoutClient', [
            'title' => 'Đăng ký',
            'pages' => 'account/register',
            'currentPath' => '',
            'dataValueOld' => $dataValueOld ?? [],
        ]);
    }
    function registerApi()
    {
        $type = 'error';
        $dataPost = $this->req->getFields();

        // Đặt quy tắc
        $this->req->rules([
            'fullname' => 'required',
            'email' => 'required|email',
            'password' => 'required|strong',
        ]);

        // Đặt tin nhắn
        $this->req->message([
            'fullname.required' => 'Vui lòng không để trống họ và tên.',
            'email.required' => 'Vui lòng không để trống email.',
            'email.email' => 'Vui lòng nhập đúng định dạng email.',
            'password.required' => 'Vui lòng không để trống mật khẩu.',
            'password.strong' => 'Độ dài tối thiểu là 8 ký tự, và phải bao gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt.',
        ]);

        //Bat dau validate
        $this->req->validate();
        $dataError = $this->req->errors();
        // Neu co loi validate se hien loi
        if (!empty($dataError)) {
            echo json_encode([$type => reset($dataError)]);
            return;
        }

        //Kiem tra email co ton tai
        $isEmailExisted = $this->userModel->checkEmailExisted($dataPost['email']);
        if (!empty($isEmailExisted)) {
            echo json_encode([$type => 'Email này đã được đăng ký và xác nhận trước đó. Vui lòng đăng nhập.', 'code' => 'EMAIL_EXISTED']);
            return;
        }

        // Kiểm tra xem có đang trong quá trình chờ xác nhận không - SỬ DỤNG PREPARED STATEMENT
        $sqlCheckPending = "SELECT id FROM pending_registration WHERE email = ? LIMIT 1";
        $pendingReg = $this->db->query_prepare($sqlCheckPending, [$dataPost['email']])->fetch(PDO::FETCH_ASSOC);
        $isPending = !empty($pendingReg);

        //Bam mat khau
        $hashedPassword = password_hash($dataPost['password'], PASSWORD_BCRYPT);

        //Tao token
        $token = Format::generateRandomString(64);
        $subject = 'Xác nhận đăng ký.';
        $tokenUrl = _WEB_ROOT . '/signup-comfirm/' . $token;
        $body = TemplateHtml::emailConfirm($tokenUrl);

        // Lưu dữ liệu đăng ký tạm vào database - SỬ DỤNG PREPARED STATEMENT
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);
        if ($isPending) {
            // Cập nhật token mới nếu đã có pending
            $sqlUpdate = "UPDATE pending_registration SET fullname = ?, password = ?, reg_token = ?, expires_at = ? WHERE email = ?";
            $this->db->query_prepare($sqlUpdate, [$dataPost['fullname'], $hashedPassword, $token, $expiresAt, $dataPost['email']]);
        } else {
            // Thêm mới bản ghi pending
            $sqlInsert = "INSERT INTO pending_registration (email, fullname, password, reg_token, expires_at) VALUES (?, ?, ?, ?, ?)";
            $this->db->query_prepare($sqlInsert, [$dataPost['email'], $dataPost['fullname'], $hashedPassword, $token, $expiresAt]);
        }

        // thư gui
        $sendMail = Services::sendCode($dataPost['email'], $subject, $body);

        //gui thanh cong
        if ($sendMail) {
            $msg = $isPending ? 'Chúng tôi đã gửi lại liên kết xác nhận mới. Vui lòng kiểm tra Gmail.' : 'Vui lòng xác nhận email để hoàn tất đăng ký.';
            ob_clean();
            header('Content-Type: application/json');
            echo json_encode(['success' => $msg]);
            exit;
        }

        ob_clean();
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Đã có lỗi sảy ra vui lòng đăng ký lại.']);
        exit;
    }
    function finalRegisterUser($token)
    {
        // Tìm token trong database
        $sql = "SELECT * FROM pending_registration WHERE reg_token = ? AND expires_at > NOW() LIMIT 1";
        $pending = $this->db->query_prepare($sql, [$token])->fetch(PDO::FETCH_ASSOC);

        // Nếu không tìm thấy hoặc đã hết hạn
        if (empty($pending)) {
            return $this->res->setToastSession('error', 'Đường link xác nhận đã hết hạn hoặc không hợp lệ. Vui lòng đăng ký lại.', 'login');
        }

        // Kiểm tra xem email này đã được add vào Database chưa (nghĩa là đã xác nhận rồi)
        $isEmailExisted = $this->userModel->checkEmailExisted($pending['email']);
        if (!empty($isEmailExisted)) {
            // Xóa pending nếu đã xác nhận rồi - SỬ DỤNG PREPARED STATEMENT
            $sqlDelete = "DELETE FROM pending_registration WHERE email = ?";
            $this->db->query_prepare($sqlDelete, [$pending['email']]);
            return $this->res->setToastSession('info', 'Tài khoản của bạn đã được xác nhận trước đó. Vui lòng đăng nhập.', 'login');
        }

        // Thêm người dùng vào cơ sở dữ liệu chính
        $dataInsert = ['email' => $pending['email'], 'fullname' => $pending['fullname'], 'password' => $pending['password']];
        $success = $this->db->create('user', $dataInsert);

        if ($success) {
            // Xóa bản ghi pending sau khi xác nhận thành công - SỬ DỤNG PREPARED STATEMENT
            $sqlDelete = "DELETE FROM pending_registration WHERE reg_token = ?";
            $this->db->query_prepare($sqlDelete, [$token]);
            return $this->res->setToastSession('success', 'Xác nhận đăng ký thành công. Vui lòng đăng nhập.', 'login');
        } else {
            return $this->res->setToastSession('error', 'Xác nhận đăng ký thất bại. Vui lòng thử lại.', 'login');
        }
    }
    // Kết thúc đăng ký

    // quên mật khẩu
    function forgotPassword()
    {
        $this->view('layoutClient', [
            'title' => 'Quên mật khẩu',
            'currentPath' => '',
            'pages' => 'account/forgotPassword'
        ]);
    }

    function forgotPasswordApi()
    {
        $type = 'error';
        $dataPost = $this->req->getFields();


        // Đặt quy tắc
        $this->req->rules([
            'email' => 'required|email',
        ]);

        // Đặt tin nhắn
        $this->req->message([
            'email.required' => 'Vui lòng không để trống email.',
            'email.email' => 'Vui lòng nhập đúng định dạng email.',
        ]);

        //Start validate
        $this->req->validate();
        $dataError = $this->req->errors();
        // Neu co loi validate se hien loi
        if (!empty($dataError)) {
            echo json_encode([$type => reset($dataError)]);
            return;
        }

        //Kiem tra email co ton tai
        $isEmailExisted = $this->userModel->checkEmailExistedApi($dataPost['email']);
        if ($isEmailExisted['code'] == 400) {
            echo json_encode([$type => 'Email không tồn tại vui lòng đăng ký.']);
            exit;
        }

        // Tạo mã thông báo (thô để tra cứu cơ sở dữ liệu)
        $token = Format::generateRandomString(64);
        $subject = 'Đặt lại mật khẩu.';
        $tokenUrl = _WEB_ROOT . '/account/finalForgotPassword/' . $token;
        $body = TemplateHtml::resetPasswordConfirm($tokenUrl);

        // Cập nhật cơ sở dữ liệu bằng mã thông báo và hết hạn sau 15 phút
        $dataReset = [
            'reset_token' => $token,
            'reset_expires_at' => date('Y-m-d H:i:s', time() + (60 * 60))
        ];

        if ($this->userModel->updatePassword($dataPost['email'], $dataReset)) {
            $sendMail = Services::sendCode($dataPost['email'], $subject, $body);
            if ($sendMail) {
                ob_clean();
                header('Content-Type: application/json');
                echo json_encode(['success' => 'Vui lòng xác nhận email để đổi mật khẩu.']);
                exit;
            }
        }
        
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Đã có lỗi xảy ra. Vui lòng thử lại sau.']);
    }



    function finalForgotPassword($token)
    {
        // 1. Tìm người dùng theo raw_token
        $sql = "SELECT id, email, reset_expires_at FROM user WHERE reset_token = '{$token}' LIMIT 1";
        $user = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);

        // 2. Kiểm tra xem người dùng có tồn tại và mã thông báo chưa hết hạn không
        if (!$user || empty($user['reset_expires_at']) || strtotime($user['reset_expires_at']) < time()) {
            Session::set('toastMessage', 'Đường link xác nhận đã hết hạn hoặc không hợp lệ.');
            Session::set('toastType', 'error');
            return $this->res->redirect('login');
        }

        // 3. Store email in session for the next step (resetPassword page)
        Session::set('reset_email_pending', $user['email']);
        return $this->res->redirect('reset-password');
    }


    function resetPassword()
    {
        $resetEmail = Session::get('reset_email_pending');
        
        // Đảm bảo phiên được thiết lập
        if (empty($resetEmail)) {
            Session::set('toastMessage', 'Vui lòng thực hiện lại quy trình đặt lại mật khẩu.');
            Session::set('toastType', 'error');
            return $this->res->redirect('login');
        }

        $type = 'error';
        $dataPost = $this->req->getFields();
        $dataValueOld = $dataPost;

        if (!$this->req->isPost()) {
            return $this->renderResetPasswordPage($dataValueOld);
        }

        // Đặt quy tắc
        $this->req->rules([
            'password' => 'required|strong',
            're_password' => 'match:password',
        ]);

        // Đặt tin nhắn
        $this->req->message([
            'password.required' => 'Vui lòng không để trống mật khẩu.',
            'password.strong' => 'Độ dài tối thiểu là 8 ký tự, và phải bao gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt.',
            're_password.match' => 'Mật khẩu chưa khớp vui lòng thử lại.',
        ]);

        //Bat dau validate
        $this->req->validate();
        $dataError = $this->req->errors();
        // Neu co loi validate se hien loi
        if (!empty($dataError)) {
            $this->Toast($type, reset($dataError));
            return $this->renderResetPasswordPage($dataValueOld);
        }

        $dataUpdate = [
            'password' => password_hash($dataPost['password'], PASSWORD_BCRYPT),
            'update_at' => date('Y-m-d H:i:s'),
            'reset_token' => null,
            'reset_expires_at' => null
        ];
        // Cập nhật
        $updatePass = $this->userModel->updatePassword($resetEmail, $dataUpdate);

        //Handle thong bao
        if ($updatePass) {
            Session::unsetSession('reset_email_pending');
            $this->Alert('Đặt lại mật khẩu thành công vui lòng đăng nhập.', 'success', 'login');
            return $this->renderResetPasswordPage($dataValueOld);
        } else {
            Session::set('toastMessage', 'Đặt lại mật khẩu thất bại vui lòng thực hiện lại.');
            Session::set('toastType', 'error');
            return $this->res->redirect('login');
        }
    }

    private function renderResetPasswordPage($dataValueOld)
    {
        $this->view('layoutClient', [
            'title' => 'Đặt lại mật khẩu',
            'pages' => 'account/resetPassword',
            'currentPath' => '',
            'dataValueOld' => $dataValueOld ?? [],
        ]);
    }
    // Cuối cùng quên mật khẩu
    function logout()
    {
        Session::destroy();
        Cookie::unsetCookie('keepLogin');
        header('location: /ecommerce/');
    }

    function updateUserCurrent()
    {
        $dataUserUp = $this->userModel->getOneUser($this->user_id) ?? [];
        $type = 'error';
        if (!$this->req->isPost()) {
            return $this->res->setToastSession('error', 'Có lỗi vui lòng thử lại.', 'account');
        }
        // Nhận bài đăng dữ liệu
        $dataPost = $this->req->getFields();

        $avatar = $_FILES['avatar'] ?? null;

        // Define base rules
        $rules = [
            'fullname' => 'required',
            'email' => 'required|email',
            'phone' => 'required|phone',
        ];

        $messages = [
            'fullname.required' => 'Vui lòng không để trống họ tên.',
            'email.required' => 'Vui lòng không để trống email.',
            'email.email' => 'Vui lòng nhập đúng định dạng email.',
            'phone.required' => 'Vui lòng không để trống số điện thoại.',
            'phone.phone' => 'Vui lòng nhập đúng phone.',
        ];

        // Nếu người dùng muốn thay đổi mật khẩu, hãy thêm quy tắc
        $wantsToChangePassword = !empty($dataPost['new_password']) || !empty($dataPost['old_password']);
        if ($wantsToChangePassword) {
            $rules['old_password'] = 'required';
            $rules['new_password'] = 'required|strong';
            $rules['re_new_password'] = 'match:new_password';

            $messages['old_password.required'] = 'Vui lòng nhập mật khẩu cũ để thay đổi.';
            $messages['new_password.required'] = 'Vui lòng không để trống mật khẩu mới.';
            $messages['new_password.strong'] = 'Mật khẩu mới: Tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt.';
            $messages['re_new_password.match'] = 'Xác nhận mật khẩu mới chưa khớp.';
        }

        // Đặt quy tắc
        $this->req->rules($rules);
        $this->req->message($messages);

        // Bat dau validate
        $this->req->validate();
        $dataError = $this->req->errors();

        if (!empty($dataError)) {
            return $this->res->setToastSession('error', reset($dataError), 'my-account');
        }
        $checkEmail = $this->userModel->checkEmailExisted($dataPost['email']);
        if ($dataUserUp['email'] != $dataPost['email'] && !empty($checkEmail)) {
            return $this->res->setToastSession('error', 'Email đẫ tồn tại', 'account');
        }

        $checkPhone = $this->userModel->checkPhoneExisted($dataPost['phone']);
        if ($dataUserUp['phone'] != $dataPost['phone'] && !empty($checkPhone)) {
            return $this->res->setToastSession('error', 'Số điện thoại đẫ tồn tại', 'account');
        }

        // Cap nhap vao database Base
        $dataUpdate = [
            'fullname' => $dataPost['fullname'],
            'email' => $dataPost['email'],
            'phone' => $dataPost['phone'],
            'address' => $dataPost['address'] ?? '',
            'gender' => $dataPost['gender'] ?? null,
            'height' => !empty($dataPost['height']) ? $dataPost['height'] : null,
            'weight' => !empty($dataPost['weight']) ? $dataPost['weight'] : null,
            'update_At' => date('Y-m-d H:i:s'),
        ];

        //Kiem tra lai mat khau neu muon doi
        if ($wantsToChangePassword) {
            if (!password_verify($dataPost['old_password'], $dataUserUp['password'])) {
                return $this->res->setToastSession('error', 'Mật khẩu cũ không chính xác.', 'account');
            }
            $dataUpdate['password'] = password_hash($dataPost['new_password'], PASSWORD_BCRYPT);
        }

        // Handle Avatar Upload
        if (!empty($avatar['name'])) {
            if (!Format::validateUploadImage($avatar)) {
                return $this->res->setToastSession('error', 'Định dạng ảnh không hợp lệ.', 'account');
            }
            $urlAvatar = Services::uploadImageToCloudinary($avatar['tmp_name']);
            if (empty($urlAvatar)) {
                return $this->res->setToastSession('error', 'Lỗi tải ảnh lên cloud.', 'account');
            }
            $dataUpdate['avatar'] = $urlAvatar;

            // Đồng thời cập nhật hình đại diện phiên nếu có thể
            if (isset($_SESSION['userLogin'])) {
                // Không lý tưởng để tạo lại mã thông báo ở đây một cách đơn giản, nhưng người dùng sẽ nhận được hình đại diện mới trong lần đăng nhập tiếp theo
            }
        }

        $updateUser = $this->userModel->updateUser($this->user_id, $dataUpdate);

        if ($updateUser) {
            // Cập nhật lại session token để UI đồng bộ (name, avatar, v.v)
            $freshUser = $this->userModel->getOneUser($this->user_id);
            if (!empty($freshUser)) {
                $userDataNew = [
                    'user_id' => $freshUser['id'],
                    'role_id' => $freshUser['role_id'],
                    'fullname' => $freshUser['fullname'],
                    'avatar' => $freshUser['avatar'],
                    'isBlock' => $freshUser['isBlock'],
                ];
                $newAccessToken = JWT::createJWT($userDataNew, (2 * 3600)); // 2h
                Session::set('userLogin', $newAccessToken);
            }

            return $this->res->setToastSession('success', 'Cập nhật tài khoản thành công.', 'account');
        } else {
            return $this->res->setToastSession('error', 'Cập nhật tài khoản thất bại.', 'account');
        }
    }
}

