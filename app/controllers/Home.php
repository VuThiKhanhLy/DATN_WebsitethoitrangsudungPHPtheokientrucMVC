<?php

class Home extends Controller
{
    use SweetAlert;
    private $productModel;
    private $storeCustomModel;
    private $categoryModel;
    private $req = null;
    private $user_id = null;


    public function __construct()
    {
        $this->req = new Request;
        $this->productModel = $this->model('ProductModel');
        $this->storeCustomModel = $this->model('StoreCustomModel');
        $this->categoryModel = $this->model('CategoryModel');
        $this->user_id = ViewShare::$dataShare['userData']['user_id'] ?? '';
    }

    function Default()
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            $this->ToastSession($toastMessage, $toastType);
        }

        $dataCate = $this->categoryModel->getAllCategory() ?? [];
        $dataCateCount = $this->categoryModel->countAllProdCate() ?? [];
        $dataBannerSlider = $this->storeCustomModel->getBannersByPosition('slider') ?? [];
        $dataBannerMiddle = $this->storeCustomModel->getBannersByPosition('middle') ?? [];
        $dataBannerBottom = $this->storeCustomModel->getBannersByPosition('bottom') ?? [];
        $dataProdMostView = $this->productModel->getProdMostSold() ?? [];
        $dataProdMostSold = $this->productModel->getProdMostSold() ?? [];
        $dataProdNewDate = $this->productModel->getProdNewDate() ?? [];
        $dataProdClothes = $this->productModel->getProdByCate(1) ?? [];
        $dataProdShoe = $this->productModel->getProdByCate(38) ?? [];
        $dataProdHat = $this->productModel->getProdByCate(39) ?? [];

        // Tìm nạp trạng thái danh sách yêu thích nếu đăng nhập
        $wishlistProductIds = [];
        if (!empty($this->user_id)) {
            $wishlistModel = $this->model('WishlistModel');
            $wishlistProductIds = $wishlistModel->getWishlistProductIds($this->user_id);
        }


        $this->view('layoutClient', [
            'title' => 'Trang chủ',
            'currentPath' => 'home',
            'pages' => 'home',
            'dataBanner' => $dataBannerSlider ?? [],
            'dataBannerMiddle' => $dataBannerMiddle ?? [],
            'dataBannerBottom' => $dataBannerBottom ?? [],
            'dataCate' => $dataCate ?? [],
            'dataProdMostView' => $dataProdMostView ?? [],
            'dataProdMostSold' => $dataProdMostSold ?? [],
            'dataProdNewDate' => $dataProdNewDate ?? [],
            'dataProdClothes' => $dataProdClothes ?? [],
            'dataProdShoe' => $dataProdShoe ?? [],
            'dataProdHat' => $dataProdHat ?? [],
            'dataCateCount' => $dataCateCount ?? [],
            'wishlistProductIds' => $wishlistProductIds,
        ]);
    }
}
