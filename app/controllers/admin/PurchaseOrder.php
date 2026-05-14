<?php

class PurchaseOrder extends Controller
{
    use SweetAlert;
    private $req = null;
    private $res = null;
    private $purchaseOrderModel;
    private $suppliersModel;
    private $productModel;
    function __construct()
    {
        $this->res = new Response;
        $this->checkRoleAdmin();

        $this->req = new Request;
        $this->purchaseOrderModel = $this->model('PurchaseOrderModel');
        $this->suppliersModel = $this->model('SuppliersModel');
        $this->productModel = $this->model('ProductModel');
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

        $dataPurchaseOrder = $this->purchaseOrderModel->getAllPurchaseOrder();


        $this->view('layoutServer', [
            'active' => 'purchaseOrder',
            'pages' => 'purchaseOrder/purchaseOrder',
            'title' => 'Danh sách nhập hàng',
            'dataPurchaseOrder' => $dataPurchaseOrder,
        ]);
    }

    function purchaseOrderDetail($id)
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            $this->ToastSession($toastMessage, $toastType);
        }

        $dataPurchaseOrder = $this->purchaseOrderModel->getPurchaseOrderWithSupplier($id);
        $dataPurchaseOrderDetail = $this->purchaseOrderModel->getAllPurchaseOrderDetail($id);

        $this->view('layoutServer', [
            'active' => 'purchaseOrder',
            'pages' => 'purchaseOrder/purchaseOrderDetail',
            'title' => 'Chi tiết danh sách hàng đã nhập',
            'dataPurchaseOrder' => $dataPurchaseOrder,
            'dataPurchaseOrderDetail' => $dataPurchaseOrderDetail,
        ]);
    }


    function addPurchaseOrder()
    {
        if (!$this->req->isPost()) {

            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');

            $this->ToastSession($toastMessage, $toastType);
        }

        $dataValueOld = [];
        $dataSuppliers = $this->suppliersModel->getAllSuppliers();
        $dataProdVariants = $this->productModel->getAllVariants();
        // echo '<pre>';
        // print_r($dataProdVariants);
        // echo '</pre>';

        if (!empty($dataProdVariants)) {
            $dataProdVariantsNew = [];
            foreach ($dataProdVariants as $item) {
                $idVariant = $item['id'];
                if (!isset($dataProdVariantsNew[$idVariant])) {
                    $dataProdVariantsNew[$idVariant] = [
                        'id' => $idVariant,
                        'title' => $item['title'],
                        'attribute_values' => [$item['attribute_value']],
                    ];
                } else {
                    $dataProdVariantsNew[$idVariant]['attribute_values'][] = $item['attribute_value'];
                }
            }

            // Chuyển đổi display_names thành chuỗi
            // Dấu & ở đây có nghĩa là tham chiếu thẳng tới mảng gốc để sửa
            foreach ($dataProdVariantsNew as &$item) {
                $item['attribute_values'] = implode(', ', $item['attribute_values']);
            }

            $dataProdVariantsNew = array_values($dataProdVariantsNew);
            $dataProdVariants = $dataProdVariantsNew;
        }


        if (!$this->req->isPost()) {
            return $this->renderAddPage($dataValueOld, $dataSuppliers, $dataProdVariants);
        }
        // Nhận bài đăng dữ liệu
        $dataPost = $this->req->getFields();
        $dataValueOld = $dataPost;


        //Validate
        if (empty($dataPost['supplier_id']) || empty($dataPost['name_and_id_product_variant']) || !is_array($dataPost['name_and_id_product_variant'])) {
            $this->Toast('error', 'Vui lòng chọn ít nhất một sản phẩm và điền đầy đủ thông tin.');
            return $this->renderAddPage($dataValueOld, $dataSuppliers, $dataProdVariants);
        }

        // Initialize Purchase Order
        $purchaseOrderId = null;
        
        // Data for Purchase Order header
        $dataInsertPurchaseOrder = [
            'supplier_id' => $dataPost['supplier_id'],
            'notes' => $dataPost['notes'] ?? null,
            'create_at' => date('Y-m-d H:i:s'),
            'update_at' => date('Y-m-d H:i:s'),
        ];
        
        // Luôn tạo đơn nhập hàng mới, không gộp theo nhà cung cấp
        $createPurchaseOrder = $this->purchaseOrderModel->addNewPurchaseOrder($dataInsertPurchaseOrder);
        if (!$createPurchaseOrder) {
            $this->Toast('error', 'Thêm phiếu nhập thất bại.');
            return $this->renderAddPage($dataValueOld, $dataSuppliers, $dataProdVariants);
        }
        $purchaseOrderId = $this->db->lastInsertId();

        // 2. Process each product in the array
        $productVariants = $dataPost['name_and_id_product_variant'];
        $quantities = $dataPost['quantity'];
        $prices = $dataPost['price'];

        foreach ($productVariants as $index => $variantData) {
            if (empty($variantData) || empty($quantities[$index]) || empty($prices[$index])) {
                continue; // Skip empty rows
            }

            $name_prod_variant = explode('+', $variantData);
            $variantId = $name_prod_variant[0];
            $variantName = end($name_prod_variant);
            $qtyToAdd = $quantities[$index];
            $price = $prices[$index];

            // Nhận cổ phiếu hiện tại
            $dataQuantityVariantsStock = $this->db->table('product_variants')->select('quantity')->where('id', '=', $variantId)->getOne();
            
            // Chuẩn bị cập nhật hàng tồn kho
            $dataQuantityVariants = [
                'quantity' => ($dataQuantityVariantsStock['quantity'] ?? 0) + $qtyToAdd,
            ];

            // Prepare PO details
            $dataInsertPurchaseOrderDetails = [
                'purchase_order_id' => $purchaseOrderId,
                'quantity' => $qtyToAdd,
                'price' => $price,
                'prod_name' => $variantName,
            ];

            // Insert PO Details
            $createPurchaseOrderDetails = $this->purchaseOrderModel->addNewPurchaseOrderDetail($dataInsertPurchaseOrderDetails, $purchaseOrderId);
            
            if ($createPurchaseOrderDetails) {
                // Cập nhật mẫu mã sản phẩm còn hàng
                $this->productModel->updateProductVariant($variantId, $dataQuantityVariants);
            }
        }

        $this->res->setToastSession('success', 'Tạo phiếu nhập hàng thành công.', 'admin/purchaseOrder');
        return;
    }
    private function renderAddPage($dataValueOld = [], $dataSuppliers, $dataProdVariants)
    {
        $this->view('layoutServer', [
            'active' => 'purchaseOrder',
            'title' => 'Nhập thêm hàng',
            'pages' => 'purchaseOrder/addPurchaseOrder',
            'dataValueOld' => $dataValueOld ?? [],
            'dataSuppliers' => $dataSuppliers ?? [],
            'dataProdVariants' => $dataProdVariants ?? [],
        ]);
    }

    function updatePurchaseOrder($id)
    {
        $dataPurchaseOrder = $this->purchaseOrderModel->getOnePurchaseOrder($id) ?? [];

        if (!$this->req->isPost()) {
            return $this->renderUpdatePage($dataPurchaseOrder);
        }
        // Nhận bài đăng dữ liệu
        $dataPost = $this->req->getFields();


        //Validate
        if (empty($dataPost['name'])) {
            $this->Toast('error', 'Vui lòng không để trống.');
            return $this->renderUpdatePage($dataPurchaseOrder);
        }

        $dataUpdate = [
            'name' => $dataPost['name'],
            'status' => $dataPost['status']
        ];


        $updatePurchaseOrder = $this->purchaseOrderModel->updatePurchaseOrder($id, $dataUpdate);

        if ($updatePurchaseOrder) {
            return $this->res->setToastSession('success', 'Cập nhật thành công.', 'admin/purchaseOrder');
            ;
        } else {
            $this->Toast('error', 'Cập nhật thất bại vui lòng thử lại.');
            return $this->renderUpdatePage($dataPurchaseOrder);
        }
    }

    private function renderUpdatePage($dataPurchaseOrder = [])
    {
        $this->view('layoutServer', [
            'active' => 'purchaseOrder',
            'title' => 'Cập nhật thương hiệu',
            'pages' => 'purchaseOrder/updatePurchaseOrder',
            'dataPurchaseOrder' => $dataPurchaseOrder
        ]);
    }


    function deletePurchaseOrder($id)
    {

        $success = $this->purchaseOrderModel->deletePurchaseOrder($id);

        if (!$success) {
            return $this->res->setToastSession('error', 'Xoá thất bại.', 'admin/purchaseOrder');
        }

        return $this->res->setToastSession('success', 'Xoá thành công.', 'admin/purchaseOrder');
    }
}

