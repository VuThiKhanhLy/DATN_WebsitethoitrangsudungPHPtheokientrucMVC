<?php

class Coupon extends Controller
{
    use SweetAlert;
    private $req = null;
    private $res = null;
    private $couponModel;

    public function __construct()
    {
        $this->res = new Response;
        $this->checkRoleAdmin();

        $this->req = new Request;
        $this->couponModel = $this->model('CouponModel');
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
        $dataCoupon = $this->couponModel->getAllCoupon();
        $this->view('layoutServer', [
            'title' => 'Danh sách khuyến mãi',
            'active' => 'coupon',
            'pages' => 'coupon/coupon',
            'dataCoupon' => $dataCoupon,
        ]);
    }
    function addCoupon()
    {
        $dataValueOld = [];
        if (!$this->req->isPost()) {
            return $this->renderAddPage($dataValueOld);
        }

        // Nhận bài đăng dữ liệu
        $dataPost = $this->req->getFields();
        $dataValueOld = $dataPost;

        // Nhận hình ảnh
        $thumb = $_FILES['thumb'] ?? '';

        // Đặt quy tắc
        $this->req->rules([
            'title' => 'required',
            'code' => 'required',
            'value' => 'required',
            'min_amount' => 'required',
            'quantity' => 'required',
            'expired' => 'required',
        ]);

        // Đặt tin nhắn
        $this->req->message([
            'title.required' => 'Vui lòng không để trống tiêu đề.',
            'code.required' => 'Vui lòng không để trống mã.',
            'quantity.required' => 'Vui lòng không để trống số lượng.',
            'value.required' => 'Vui lòng không để trống giá trị mã.',
            'min_amount.required' => 'Vui lòng không để trống giá tối thiểu.',
            'expired.required' => 'Vui lòng không để trống ngày hết hạn.',
        ]);

        //Bat dau validate
        $this->req->validate();
        $dataError = $this->req->errors();
        // Neu co loi validate se hien loi
        if (!empty($dataError)) {
            $this->Toast('error', reset($dataError));
            return $this->renderAddPage($dataValueOld);
        }


        //Validate image
        if (empty($thumb['name'])) {
            $this->Toast('error', 'Vui lòng không ảnh.');
            return $this->renderAddPage($dataValueOld);
        }



        $valueRaw = $dataPost['value'] ?? '0';
        $minAmountRaw = $dataPost['min_amount'] ?? '0';

        // Giá trị sạch: xóa mọi thứ trừ số (và có thể % nếu cần, nhưng chúng tôi thêm thủ công)
        $cleanValue = preg_replace('/[^0-9]/', '', $valueRaw);
        $cleanMinAmount = preg_replace('/[^0-9]/', '', $minAmountRaw);

        $typeMapping = [
            'percentage' => 0,
            'fixed' => 0,
            'shipping_fixed' => 1
        ];

        $typeInt = $typeMapping[$dataPost['type'] ?? 'fixed'] ?? 0;

        $valueToSave = $cleanValue;
        if (($dataPost['type'] ?? '') === 'percentage') {
            $valueToSave .= '%';
        }

        $dataInsert = [
            'title' => Format::validation($dataPost['title']),
            'code' => strtoupper(Format::validation($dataPost['code'])),
            'value' => $valueToSave,
            'type' => $typeInt,
            'min_amount' => (int) $cleanMinAmount,
            'quantity' => (int) ($dataPost['quantity'] ?? 0),
            'expired' => date('Y-m-d H:i:s', strtotime($dataPost['expired'])),
            'status' => (int) ($dataPost['status'] ?? 0),
            'limit_per_user' => (int) ($dataPost['limit_per_user'] ?? 0),
            'is_all_product' => (int) ($dataPost['is_all_product'] ?? 1),
            'create_at' => date('Y-m-d H:i:s'),
            'update_at' => date('Y-m-d H:i:s'),
        ];

        //  validate Upload image thumb
        if (!Format::validateUploadImage($thumb)) {
            $this->Toast('error', 'Kiểm tra lại file ảnh.');
            return $this->renderAddPage($dataValueOld);
        }

        //upload anh len cloud
        $urlThumb = Services::uploadImageToCloudinary($thumb['tmp_name']);
        if (empty($urlThumb)) {
            $this->Toast('error', 'Tải ảnh thất bại.');
            return $this->renderAddPage($dataValueOld);
        }

        $dataInsert['thumb'] = $urlThumb;

        $createCoupon = $this->couponModel->addNewCoupon($dataInsert);

        if ($createCoupon) {
            $coupon_id = $this->db->lastInsertId();
            if ($dataInsert['is_all_product'] == 0 && !empty($dataPost['category_ids'])) {
                $this->couponModel->saveCouponCategories($coupon_id, $dataPost['category_ids']);
            }
            return $this->res->setToastSession('success', 'Thêm mới thành công.', 'admin/coupon');
        } else {
            $this->Toast('error', 'Thêm thất bại vui lòng thử lại.');
            return $this->renderAddPage($dataValueOld);
        }
    }

    private function renderAddPage($dataValueOld = [])
    {
        $categoryModel = $this->model('CategoryModel');
        $dataCategory = $categoryModel->getAllCategory();
        $this->view('layoutServer', [
            'active' => 'coupon',
            'title' => 'Thêm mã giảm giá',
            'pages' => 'coupon/addCoupon',
            'dataValueOld' => $dataValueOld ?? [],
            'dataCategory' => $dataCategory ?? [],
        ]);
    }

    function updateCoupon($id)
    {
        $dataCoupon = $this->couponModel->getOneCoupon($id);
        if (!$this->req->isPost()) {
            return $this->renderUpdatePage($dataCoupon);
        }

        // Nhận bài đăng dữ liệu
        $dataPost = $this->req->getFields();

        // Nhận hình ảnh
        $thumb = $_FILES['thumb'] ?? '';

        // Đặt quy tắc
        $this->req->rules([
            'title' => 'required',
            'code' => 'required',
            'value' => 'required',
            'min_amount' => 'required',
            'quantity' => 'required',
            'expired' => 'required',
        ]);

        // Đặt tin nhắn
        $this->req->message([
            'title.required' => 'Vui lòng không để trống tiêu đề.',
            'code.required' => 'Vui lòng không để trống mã.',
            'quantity.required' => 'Vui lòng không để trống số lượng.',
            'value.required' => 'Vui lòng không để trống giá trị mã.',
            'min_amount.required' => 'Vui lòng không để trống giá tối thiểu.',
            'expired.required' => 'Vui lòng không để trống ngày hết hạn.',
        ]);

        //Bat dau validate
        $this->req->validate();
        $dataError = $this->req->errors();
        // Neu co loi validate se hien loi
        if (!empty($dataError)) {
            $this->Toast('error', reset($dataError));
            return $this->renderUpdatePage($dataCoupon);
        }


        $valueRaw = $dataPost['value'] ?? '0';
        $minAmountRaw = $dataPost['min_amount'] ?? '0';

        // Clean values
        $cleanValue = preg_replace('/[^0-9]/', '', $valueRaw);
        $cleanMinAmount = preg_replace('/[^0-9]/', '', $minAmountRaw);

        $typeMapping = [
            'percentage' => 0,
            'fixed' => 0,
            'shipping_fixed' => 1
        ];

        // Nếu nó đã là một số (tải ban đầu), hãy giữ nó
        $typeInt = isset($typeMapping[$dataPost['type']]) ? $typeMapping[$dataPost['type']] : (int) ($dataPost['type'] ?? 0);

        $valueToSave = $cleanValue;
        if ((($dataPost['type'] ?? '') === 'percentage') || 
            ($typeInt === 0 && strpos($dataCoupon['value'], '%') !== false && !isset($dataPost['type']))) {
            $valueToSave .= '%';
        }

        $dataUpdate = [
            'title' => Format::validation($dataPost['title']),
            'code' => strtoupper(Format::validation($dataPost['code'])),
            'value' => $valueToSave,
            'type' => $typeInt,
            'min_amount' => (int) $cleanMinAmount,
            'quantity' => (int) ($dataPost['quantity'] ?? 0),
            'create_at' => isset($dataPost['create_at']) ? date('Y-m-d H:i:s', strtotime($dataPost['create_at'])) : $dataCoupon['create_at'],
            'expired' => date('Y-m-d H:i:s', strtotime($dataPost['expired'])),
            'status' => (int) ($dataPost['status'] ?? 0),
            'limit_per_user' => (int) ($dataPost['limit_per_user'] ?? 0),
            'is_all_product' => (int) ($dataPost['is_all_product'] ?? 1),
            'update_at' => date('Y-m-d H:i:s'),
        ];

        if (!empty($thumb['name'])) {
            //  validate Upload image thumb
            if (!Format::validateUploadImage($thumb)) {
                $this->Toast('error', 'Kiểm tra lại file ảnh.');
                return $this->renderUpdatePage($dataCoupon);
            }

            //upload anh len cloud
            $urlThumb = Services::uploadImageToCloudinary($thumb['tmp_name']);
            if (empty($urlThumb)) {
                $this->Toast('error', 'Tải ảnh thất bại.');
                return $this->renderUpdatePage($dataCoupon);
            }

            $dataUpdate['thumb'] = $urlThumb;
        }

        $updateCoupon = $this->couponModel->updateCoupon($id, $dataUpdate);

        if ($updateCoupon) {
            if ($dataUpdate['is_all_product'] == 0) {
                // Nếu cụ thể, hãy lưu bất cứ thứ gì chúng ta có (mảng trống sẽ xóa những cái cũ)
                $this->couponModel->saveCouponCategories($id, $dataPost['category_ids'] ?? []);
            } else {
                // Nếu là tất cả sản phẩm, hãy xóa mọi hạn chế hiện có
                $this->couponModel->saveCouponCategories($id, []);
            }
            return $this->res->setToastSession('success', 'Cập nhật thành công.', 'admin/coupon');
        } else {
            $this->Toast('error', 'Cập nhật thất bại vui lòng thử lại.');
            return $this->renderUpdatePage($dataCoupon);
        }
    }

    private function renderUpdatePage($dataCoupon)
    {
        $categoryModel = $this->model('CategoryModel');
        $dataCategory = $categoryModel->getAllCategory();
        $couponCategory = $this->couponModel->getCouponCategories($dataCoupon['id']);
        $selectedCategoryIds = array_column($couponCategory, 'category_id');

        $this->view('layoutServer', [
            'active' => 'coupon',
            'title' => 'Cập nhật mã giảm giá',
            'pages' => 'coupon/updateCoupon',
            'dataCoupon' => $dataCoupon ?? [],
            'dataCategory' => $dataCategory ?? [],
            'selectedCategoryIds' => $selectedCategoryIds ?? [],
        ]);
    }


    function deleteCoupon($id)
    {

        $deleteCoupon = $this->couponModel->deleteCoupon($id);

        if (!$deleteCoupon) {
            return $this->res->setToastSession('error', 'Xoá thất bại.', 'admin/coupon');
            ;
        }

        return $this->res->setToastSession('success', 'Xoá thành công.', 'admin/coupon');
        ;
    }
}
