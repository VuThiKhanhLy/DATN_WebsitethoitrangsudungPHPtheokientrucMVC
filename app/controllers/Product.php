<?php

class Product extends Controller
{
    private $productModel;
    private $categoryModel;
    private $couponModel;
    private $brandModel;
    private $user_id = null;

    private $res = null;
    private $req = null;
    public function __construct()
    {
        $this->req = new Request;
        $this->res = new Response;
        $this->productModel = $this->model('ProductModel');
        $this->categoryModel = $this->model('CategoryModel');
        $this->couponModel = $this->model('CouponModel');
        $this->brandModel = $this->model('BrandModel');
        $this->user_id = ViewShare::$dataShare['userData']['user_id'] ?? '';
    }


    function Default()
    {
        $this->res->redirect('product-category');
    }

    function filterProduct()
    {
        $dataPost = $this->req->getFields();

        $conditions = array();
        $params = array();

        if (!empty($dataPost['brand'])) {
            $conditions[] = "brand_id = :brand";
            $params[':brand'] = $dataPost['brand'];
        }

        if (!empty($dataPost['category'])) {
            $conditions[] = "cate_id = :category";
            $params[':category'] = $dataPost['category'];
        }

        if (!empty($dataPost['price'])) {
            $priceRange = explode(' - ', $dataPost['price']);
            $conditions[] = "price BETWEEN :min_price AND :max_price";
            $params[':min_price'] = intval($priceRange[0]);
            $params[':max_price'] = intval($priceRange[1]);
        }

        if (!empty($dataPost['sort'])) {
            $sortOrder = ($dataPost['sort'][0] === '-') ? 'DESC' : 'ASC';
            $sortColumn = ltrim($dataPost['sort'], '-');
            $allowedColumns = ['price', 'create_at', 'title', 'view', 'sold'];
            if (!in_array($sortColumn, $allowedColumns)) {
                $sortColumn = 'create_at';
            }
            $orderBy = " ORDER BY $sortColumn $sortOrder";
        } else {
            $orderBy = " ORDER BY create_at DESC";
        }

        if (!empty($dataPost['search'])) {
            $conditions[] = "title LIKE :search";
            $safekeyword = str_replace(['%', '_', '\\'], ['\\%', '\\_', '\\\\'], $dataPost['search']);
            $params[':search'] = '%' . $safekeyword . '%';
        }

        $limit = !empty($dataPost['limit']) ? intval($dataPost['limit']) : 12;

        $whereClause = '';
        if (!empty($conditions)) {
            $whereClause = " WHERE " . implode(' AND ', $conditions);
        }

        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings,
                (SELECT price FROM product_variants WHERE prod_id = p.id ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1) as price,
                (SELECT sale_price FROM product_variants WHERE prod_id = p.id ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1) as sale_price,
                (SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale
                FROM product p
                " . $whereClause . "
                " . $orderBy . ' LIMIT ' . $limit;
        
        $dataProd = $this->db->query_prepare($sql, $params)->fetchAll(PDO::FETCH_ASSOC);

        echo $this->res->dataApi('200', '', $dataProd);
    }

    function productCategory()
    {
        $dataCateList = $this->categoryModel->getAllCategory() ?? [];
        $dataBrand = $this->brandModel->getAllBrand() ?? [];

        $dataGet = $this->req->getFields();
        $conditions = array();
        $params = array();

        if (!empty($dataGet['brand'])) {
            $conditions[] = "brand_id = :brand";
            $params[':brand'] = $dataGet['brand'];
        }
        if (!empty($dataGet['category'])) {
            $conditions[] = "cate_id = :category";
            $params[':category'] = $dataGet['category'];
        }
        if (!empty($dataGet['price'])) {
            $priceRange = explode(' - ', $dataGet['price']);
            $conditions[] = "price BETWEEN :min_price AND :max_price";
            $params[':min_price'] = intval($priceRange[0]);
            $params[':max_price'] = intval($priceRange[1]);
        }
        if (!empty($dataGet['sort'])) {
            $sortOrder = ($dataGet['sort'][0] === '-') ? 'DESC' : 'ASC';
            $sortColumn = ltrim($dataGet['sort'], '-');
            $allowedColumns = ['price', 'create_at', 'title', 'view', 'sold'];
            if (!in_array($sortColumn, $allowedColumns)) {
                $sortColumn = 'create_at';
            }
            $orderBy = " ORDER BY $sortColumn $sortOrder";
        } else {
            $orderBy = " ORDER BY create_at DESC";
        }
        if (!empty($dataGet['search'])) {
            $conditions[] = "title LIKE :search";
            $safekeyword = str_replace(['%', '_', '\\'], ['\\%', '\\_', '\\\\'], $dataGet['search']);
            $params[':search'] = '%' . $safekeyword . '%';
        }

        $limit = !empty($dataGet['limit']) ? intval($dataGet['limit']) : 12;
        $page = !empty($dataGet['page']) ? intval($dataGet['page']) : 1;
        $offset = ($page - 1) * $limit;

        $whereClause = '';
        if (!empty($conditions)) {
            $whereClause = " WHERE " . implode(' AND ', $conditions);
        }

        $sqlCount = "SELECT COUNT(*) as total FROM product" . $whereClause;
        $totalProducts = $this->db->query_prepare($sqlCount, $params)->fetch(PDO::FETCH_ASSOC)['total'];
        $totalPages = ceil($totalProducts / $limit);

        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings, p.short_description,
                (SELECT price FROM product_variants WHERE prod_id = p.id ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1) as price,
                (SELECT sale_price FROM product_variants WHERE prod_id = p.id ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1) as sale_price,
                (SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale
                FROM product p
                " . $whereClause . "
                " . $orderBy . " LIMIT $limit OFFSET $offset";
        $dataProd = $this->db->query_prepare($sql, $params)->fetchAll(PDO::FETCH_ASSOC);

        // Tìm nạp trạng thái danh sách yêu thích nếu đăng nhập
        $wishlistProductIds = [];
        if (!empty($this->user_id)) {
            $wishlistModel = $this->model('WishlistModel');
            $wishlistProductIds = $wishlistModel->getWishlistProductIds($this->user_id);
        }

        $this->view('layoutClient', [
            'title' => 'Danh mục sản phẩm',
            'currentPath' => 'product',
            'pages' => 'product/productCategory',
            'dataCateList' => $dataCateList,
            'dataBrand' => $dataBrand,
            'dataProd' => $dataProd,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'wishlistProductIds' => $wishlistProductIds,
        ]);
    }

    function productDetail($id)
    {
        //Lay ra id tu chuoi slug
        $id = explode("-", $id);
        $id = end($id);

        $dataProd = $this->productModel->getOneProd($id) ?? [];
        $dataImageProd = $this->productModel->getImageProd($id) ?? [];
        $dataProdCategory = $this->productModel->getRelatedProducts($id, $dataProd['cate_id'], $dataProd['brand_id'], 12) ?? [];
        $dataVariant = $this->productModel->getAllProdVariants($id);
        $dataCoupon = $this->couponModel->getAllCoupon();
        $productPrice = $this->productModel->getProductPrice($id);


        // Lấy ra giá nhỏ và lớn nhất của sản phẩm
        if (!empty($productPrice)) {
            $productPriceNew = array();
            foreach ($productPrice as $item) {
                $prod_id = $item['prod_id'];
                $price = (int)$item['price'];
                $salePrice = (int)$item['sale_price'];
                $effectivePrice = ($salePrice > 0) ? $salePrice : $price;

                if (!isset($productPriceNew[$prod_id])) {
                    $productPriceNew[$prod_id] = [
                        'prod_id' => $prod_id,
                        'min_price' => $price,
                        'max_price' => $price,
                        'min_sale_price' => $effectivePrice,
                        'max_sale_price' => $effectivePrice,
                        'has_sale' => ($salePrice > 0) ? 1 : 0
                    ];
                } else {
                    $productPriceNew[$prod_id]['min_price'] = min($productPriceNew[$prod_id]['min_price'], $price);
                    $productPriceNew[$prod_id]['max_price'] = max($productPriceNew[$prod_id]['max_price'], $price);
                    $productPriceNew[$prod_id]['min_sale_price'] = min($productPriceNew[$prod_id]['min_sale_price'], $effectivePrice);
                    $productPriceNew[$prod_id]['max_sale_price'] = max($productPriceNew[$prod_id]['max_sale_price'], $effectivePrice);
                    if ($salePrice > 0) {
                        $productPriceNew[$prod_id]['has_sale'] = 1;
                    }
                }
            }

            $productPriceNew = array_values($productPriceNew);
        }

        // cập nhật Xem
        $newView = $dataProd['view'] + 1;
        $this->db->findByIdAndUpdate('product', $id, ['view' => $newView]);
        //Lay ra variant
        if (!empty($dataVariant)) {
            $dataProdVariantsNew = [];
            foreach ($dataVariant as $item) {
                $idVariant = $item['id'];
                if (!isset($dataProdVariantsNew[$idVariant])) {
                    $dataProdVariantsNew[$idVariant] = [
                        'id' => $idVariant,
                        'title' => $item['title'],
                        'price' => $item['price'],
                        'sale_price' => $item['sale_price'],
                        'quantity' => $item['quantity'],
                        'discount' => $item['discount'],
                        'attribute_id' => $item['attribute_id'],
                        'display_name' => $item['display_name'],
                        'attribute_values' => [$item['attribute_value']],
                    ];
                } else {
                    $dataProdVariantsNew[$idVariant]['attribute_values'][] = $item['attribute_value'];
                }
            }

            foreach ($dataProdVariantsNew as &$item) {
                $item['attribute_values'] = implode(' - ', $item['attribute_values']);
            }

            $dataProdVariantsNew = array_values($dataProdVariantsNew);
        }



        // Tìm nạp trạng thái danh sách yêu thích nếu đăng nhập
        $wishlistProductIds = [];
        $userRating = null;
        $isPurchased = false;
        if (!empty($this->user_id)) {
            $wishlistModel = $this->model('WishlistModel');
            $wishlistProductIds = $wishlistModel->getWishlistProductIds($this->user_id);
            $userRating = $this->productModel->getOneRaingProd($id, $this->user_id);
            $orderModel = $this->model('OrderModel');
            $isPurchased = $orderModel->checkUserPurchasedProduct($this->user_id, $id);
        }

        $this->view('layoutClient', [
            'title' => $dataProd['title'],
            'thumb' => $dataProd['thumb'],
            'currentPath' => 'product',
            'pages' => 'product/detailProduct',
            'dataProd' => $dataProd,
            'dataImageProd' => $dataImageProd,
            'dataVariant' => $dataProdVariantsNew ?? [],
            'dataProdCategory' => $dataProdCategory,
            'dataProdAI' => $this->productModel->getAIRecommendations($this->user_id, 8, $id),
            'dataCoupon' => $dataCoupon,
            'productPrice' => $productPriceNew ?? [],
            'wishlistProductIds' => $wishlistProductIds,
            'userRating' => $userRating,
            'isPurchased' => $isPurchased,
        ]);
    }

    /**
     * Smart search suggest API:
     * - Hỗ trợ tiếng Việt có dấu và không dấu
     * - Hỗ trợ tiếng Anh
     * - Trả về kết quả JSON giới hạn 8 sản phẩm
     */
    function searchSuggest()
    {
        $keyword = trim($this->req->getFields()['q'] ?? '');

        if (empty($keyword) || mb_strlen($keyword) < 1) {
            echo $this->res->dataApi('200', '', []);
            return;
        }

        // Normalize Vietnamese: remove diacritics for fuzzy matching
        $normalized = $this->removeVietnameseDiacritics($keyword);
        $safekeyword = str_replace(['%', '_', '\\'], ['\\%', '\\_', '\\\\'], $keyword);
        $safeNormalized = str_replace(['%', '_', '\\'], ['\\%', '\\_', '\\\\'], $normalized);

        // Build conditions: match original title OR transliterated title
        // MySQL COLLATE utf8_general_ci handles basic accent-insensitive matching
        $sql = "SELECT id, title, slug, thumb, price, discount
                FROM product
                WHERE status = 1
                  AND (
                      title LIKE :kw1 COLLATE utf8_general_ci
                  )
                ORDER BY view DESC, sold DESC
                LIMIT 8";

        try {
            $results = $this->db->query_prepare($sql, [':kw1' => '%' . $safekeyword . '%'])->fetchAll(PDO::FETCH_ASSOC);

            // Nếu không có kết quả, hãy thử tìm kiếm chuẩn hóa (không có dấu phụ)
            if (empty($results) && $normalized !== $keyword) {
                $sql2 = "SELECT id, title, slug, thumb, price, discount
                          FROM product
                          WHERE status = 1
                            AND title LIKE :kw2 COLLATE utf8_general_ci
                          ORDER BY view DESC, sold DESC
                          LIMIT 8";
                $results = $this->db->query_prepare($sql2, [':kw2' => '%' . $safeNormalized . '%'])->fetchAll(PDO::FETCH_ASSOC);
            }

            echo $this->res->dataApi('200', '', $results);
        } catch (Exception $e) {
            echo $this->res->dataApi('500', 'Lỗi tìm kiếm.', []);
        }
    }

    /**
     * Remove Vietnamese diacritics for accent-insensitive searching.
     */
    private function removeVietnameseDiacritics($str)
    {
        $str = mb_strtolower($str, 'UTF-8');
        $from = ['à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ',
                 'è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ',
                 'ì','í','ị','ỉ','ĩ',
                 'ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ',
                 'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ',
                 'ỳ','ý','ỵ','ỷ','ỹ',
                 'đ',
                 'À','Á','Ạ','Ả','Ã','Â','Ầ','Ấ','Ậ','Ẩ','Ẫ','Ă','Ằ','Ắ','Ặ','Ẳ','Ẵ',
                 'È','É','Ẹ','Ẻ','Ẽ','Ê','Ề','Ế','Ệ','Ể','Ễ',
                 'Ì','Í','Ị','Ỉ','Ĩ',
                 'Ò','Ó','Ọ','Ỏ','Õ','Ô','Ồ','Ố','Ộ','Ổ','Ỗ','Ơ','Ờ','Ớ','Ợ','Ở','Ỡ',
                 'Ù','Ú','Ụ','Ủ','Ũ','Ư','Ừ','Ứ','Ự','Ử','Ữ',
                 'Ỳ','Ý','Ỵ','Ỷ','Ỹ',
                 'Đ'];
        $to   = ['a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
                 'e','e','e','e','e','e','e','e','e','e','e',
                 'i','i','i','i','i',
                 'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
                 'u','u','u','u','u','u','u','u','u','u','u',
                 'y','y','y','y','y',
                 'd',
                 'a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
                 'e','e','e','e','e','e','e','e','e','e','e',
                 'i','i','i','i','i',
                 'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
                 'u','u','u','u','u','u','u','u','u','u','u',
                 'y','y','y','y','y',
                 'd'];
        return str_replace($from, $to, $str);
    }

    function getVariantProdApi($variantId)
    {
        $data = $this->productModel->getOneProdVariantApi($variantId);
        $code = $data ? '200' : '400';
        echo $this->res->dataApi($code, '', $data);
    }


    function getAllRatingsProd($prod_id)
    {
        $data = $this->productModel->getAllRatingsProd($prod_id);
        echo $this->res->dataApi('200', 'Thanh cong', $data);
        return;
    }

    function addRatingProd()
    {
        if (empty($this->user_id)) {
            echo $this->res->dataApi('400', 'Vui lòng đăng nhập.', []);
            return;
        }

        if (!$this->req->isPost()) {
            echo $this->res->dataApi('400', 'Có lỗi vui lòng thử lại.', []);
            return;
        }
        $dataPost = $this->req->getFields();

        // Kiểm tra xem người dùng đã mua sản phẩm này chưa
        $orderModel = $this->model('OrderModel');
        $isPurchased = $orderModel->checkUserPurchasedProduct($this->user_id, $dataPost['prod_id']);
        if (!$isPurchased) {
            echo $this->res->dataApi('400', 'Bạn cần mua sản phẩm này để có thể đánh giá.', []);
            return;
        }

        // Xử lý upload hình ảnh
        $images = [];
        if (!empty($_FILES['review_images']['name'][0])) {
            foreach ($_FILES['review_images']['tmp_name'] as $key => $tmp_name) {
                if ($tmp_name && $_FILES['review_images']['error'][$key] === UPLOAD_ERR_OK) {
                    $url = Services::uploadImageToCloudinary($tmp_name);
                    if ($url) $images[] = $url;
                }
            }
        }

        // Xử lý upload video
        $videos = [];
        if (!empty($_FILES['review_videos']['name'][0])) {
            foreach ($_FILES['review_videos']['tmp_name'] as $key => $tmp_name) {
                if ($tmp_name && $_FILES['review_videos']['error'][$key] === UPLOAD_ERR_OK) {
                    $url = Services::uploadVideoToCloudinary($tmp_name);
                    if ($url) $videos[] = $url;
                }
            }
        }

        $dataComment = [
            'prod_id' => $dataPost['prod_id'],
            'user_id' => $this->user_id,
            'star' => $dataPost['star'],
            'comment' => $dataPost['comment'],
            'images' => !empty($images) ? json_encode($images) : null,
            'videos' => !empty($videos) ? json_encode($videos) : null,
        ];

        if (empty($dataPost['star'])) {
            echo $this->res->dataApi('400', 'Vui lòng chọn số sao.', []);
            return;
        }

        if (empty($dataPost['comment'])) {
            $dataComment['comment'] = 'Người dùng không để lại cảm nghĩ.';
        }

        //Kiem tra co danh gia hay chua
        $dataRatings = $this->productModel->getOneRaingProd($dataPost['prod_id'], $this->user_id);

        // thêm xếp hạng mới nếu chưa có hoặc cập nhật
        if (empty($dataRatings)) {
            $createRatings = $this->productModel->addRatingProd($dataComment);

            if (!$createRatings) {
                echo $this->res->dataApi('400', 'Có lỗi vui lòng thử lại.', []);
                return;
            }
        } else {
            $dataComment['update_at'] = date('Y-m-d H:i:s');
            $updateRating = $this->productModel->updateRatingProd($dataRatings['id'], $dataComment);

            if (!$updateRating) {
                echo $this->res->dataApi('400', 'Có lỗi vui lòng thử lại.', []);
                return;
            }
        }

        //Lay ra toan bo comment cua san pham do
        $dataRatingAll = $this->productModel->getAllRatingsProd($dataPost['prod_id']);

        if (!$dataRatingAll) {
            echo $this->res->dataApi('400', 'Có lỗi vui lòng thử lại.', []);
            return;
        }

        $totalRatings = 0;
        foreach ($dataRatingAll as $dataRatingItem) {
            $totalRatings += $dataRatingItem['star'];
        }


        $dataUpdateProd = [
            'totalUserRatings' => count($dataRatingAll),
            'totalRatings' => count($dataRatingAll) > 0 ? round($totalRatings / count($dataRatingAll), 2) : $dataPost['star'],
            'update_at' => date('Y-m-d H:i:s')
        ];

        $updateProduct =  $this->productModel->updateProduct($dataPost['prod_id'], $dataUpdateProd);

        if ($updateProduct) {
            echo $this->res->dataApi('200', 'Đánh giá thành công.', []);
            return;
        } else {
            echo $this->res->dataApi('400', 'Có lỗi vui lòng thử lại.', []);
            return;
        }
    }
}
