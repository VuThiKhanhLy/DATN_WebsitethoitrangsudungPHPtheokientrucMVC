<?php

class News extends Controller
{

    private $req = null;
    private $res = null;
    private $user_id = null;

    private $newsModel;
    private $productModel;

    public function __construct()
    {
        $this->req = new Request;
        $this->res = new Response;
        $this->newsModel = $this->model('NewsModel');
        $this->productModel = $this->model('productModel');
        $this->user_id = ViewShare::$dataShare['userData']['user_id'] ?? '';
    }

    function Default()
    {
        $keyword        = trim($_GET['q'] ?? '');

        $isSearching    = $keyword !== '';
        $dataNews       = $isSearching
                            ? $this->newsModel->searchNews($keyword)
                            : $this->newsModel->getAllNews();
        $dataProdRecent = $this->productModel->getProdRecently() ?? [];

        // Tìm nạp trạng thái danh sách yêu thích nếu đăng nhập
        $wishlistProductIds = [];
        if (!empty($this->user_id)) {
            $wishlistModel = $this->model('WishlistModel');
            $wishlistProductIds = $wishlistModel->getWishlistProductIds($this->user_id);
        }

        $this->view('layoutClient', [
            'title'         => $isSearching ? 'Tìm kiếm: ' . $keyword : 'Tin tức',
            'currentPath'   => 'news',
            'pages'         => 'news/news',
            'dataNews'      => $dataNews,
            'dataProdRecent'=> $dataProdRecent,
            'searchKeyword' => $keyword,
            'isSearching'   => $isSearching,
            'wishlistProductIds' => $wishlistProductIds,
        ]);
    }
    function newsDetail($id)
    {
        //Lay ra id tu chuoi slug
        $id = explode("-", $id);
        $id = end($id);

        $dataNew = $this->newsModel->getNewsUser($id);

        $updateViewNew = $this->newsModel->updateNews($id, ['view' => $dataNew['view'] + 1]);
        $dataNews = $this->newsModel->getTopNewsByView();

        $dataProdRecent = $this->productModel->getProdRecently() ?? [];

        // Tìm nạp trạng thái danh sách yêu thích nếu đăng nhập
        $wishlistProductIds = [];
        if (!empty($this->user_id)) {
            $wishlistModel = $this->model('WishlistModel');
            $wishlistProductIds = $wishlistModel->getWishlistProductIds($this->user_id);
        }

        $this->view('layoutClient', [
            'title' => $dataNew['title'],
            'currentPath' => 'news',
            'pages' => 'news/newsDetail',
            'dataNew' => $dataNew,
            'dataNews' => $dataNews,
            'dataProdRecent' => $dataProdRecent,
            'wishlistProductIds' => $wishlistProductIds,
        ]);
    }
}
