<?php
class ProductModel extends BaseModel
{

    use SweetAlert;
    private $idUser;

    public function tableName()
    {
        return 'product';
    }
    public function tableField()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'id';
    }


    function getProdRecently()
    {
        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings, 
                COALESCE(v.price, p.price) as price, 
                COALESCE(v.sale_price, 0) as sale_price,
                COALESCE((SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id), p.discount) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                WHERE p.status = 1
                ORDER BY p.view DESC
                LIMIT 8";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    function getProdByCate($cate_id)
    {
        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings, 
                COALESCE(v.price, p.price) as price, 
                COALESCE(v.sale_price, 0) as sale_price,
                COALESCE((SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id), p.discount) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                WHERE p.status = 1 AND p.cate_id = $cate_id
                ORDER BY p.sold DESC, p.view DESC
                LIMIT 8";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get related products based on Category and Brand
     * - Prioritizes products with the same brand
     * - Excludes the current product
     * - Ordered by popularity (views)
     */
    function getRelatedProducts($excludeId, $cateId, $brandId, $limit = 8)
    {
        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings, 
                COALESCE(v.price, p.price) as price, 
                COALESCE(v.sale_price, 0) as sale_price,
                COALESCE((SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id), p.discount) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                WHERE p.status = 1 
                  AND p.cate_id = $cateId 
                  AND p.id != $excludeId
                ORDER BY (p.brand_id = $brandId) DESC, p.view DESC
                LIMIT $limit";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    function getProdMostSold()
    {
        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings, 
                COALESCE(v.price, p.price) as price, 
                COALESCE(v.sale_price, 0) as sale_price,
                COALESCE((SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id), p.discount) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                WHERE p.status = 1
                ORDER BY p.sold DESC
                LIMIT 10";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    function getProdNewDate()
    {
        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT SUM(quantity) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings, 
                v.price as price, v.sale_price as sale_price,
                (SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                WHERE p.status = 1
                ORDER BY p.create_at DESC
                LIMIT 4";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    function searchProductByText($text) {
        $text = trim(preg_replace('/[^\p{L}0-9\s]/u', '', mb_strtolower($text, 'UTF-8')));
        
        // Auto translate basic Vietnamese to English for DB searching since DB products are mostly English
        $dict = [
            'quần' => ['shorts', 'pants', 'jeans', 'trousers', 'quan'],
            'quan' => ['shorts', 'pants', 'jeans', 'trousers', 'quan'],
            'áo' => ['shirt', 't-shirt', 'top', 'blouse', 'ao'],
            'ao' => ['shirt', 't-shirt', 'top', 'blouse', 'ao'],
            'váy' => ['skirt', 'dress', 'vay'],
            'vay' => ['skirt', 'dress', 'vay'],
            'giày' => ['shoes', 'boots', 'sneakers', 'giay'],
            'giay' => ['shoes', 'boots', 'sneakers', 'giay'],
            'túi' => ['bag', 'tote', 'tui'],
            'tui' => ['bag', 'tote', 'tui'],
            'mũ' => ['hat', 'cap', 'mu'],
            'mu' => ['hat', 'cap', 'mu'],
            'vòng' => ['necklace', 'bracelet', 'ring', 'choker', 'vong'],
            'vong' => ['necklace', 'bracelet', 'ring', 'choker', 'vong'],
            'dây' => ['necklace', 'chain', 'day'],
            'day' => ['necklace', 'chain', 'day'],
            'chuyền' => ['necklace', 'chuyen'],
            'chuyen' => ['necklace', 'chuyen'],
            'kính' => ['glasses', 'sunglasses', 'kinh'],
            'kinh' => ['glasses', 'sunglasses', 'kinh'],
            'nhẫn' => ['ring', 'nhan'],
            'nhan' => ['ring', 'nhan']
        ];
        
        $words = explode(' ', $text);
        
        $searchTerms = [];
        foreach ($words as $w) {
            if (isset($dict[$w])) {
                $searchTerms = array_merge($searchTerms, $dict[$w]);
            } else {
                $searchTerms[] = $w;
            }
        }
        
        // Loại bỏ các từ nối vô nghĩa
        $stopWords = ['tìm', 'cho', 'tôi', 'cái', 'chiếc', 'có', 'không', 'mua', 'xem', 'bán', 'bạn', 'mình', 'cửa', 'hàng', 'những', 'loại', 'nào', 'vậy', 'ạ', 'nhỉ', 'giới', 'thiệu'];
        $keywords = array_diff($searchTerms, $stopWords);
        
        if (empty($keywords)) return [];
        
        $sql = "SELECT p.id, p.title, p.slug, p.thumb, 
                v.price as price, v.sale_price as sale_price
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                WHERE p.status = 1 AND (";
        
        $conditions = [];
        foreach($keywords as $k) {
            $k = trim($k);
            if (mb_strlen($k, 'UTF-8') >= 2) { 
                // Sử dụng [[:<:]] và [[:>:]] để tìm chính xác cả từ, tránh 'ring' ra 'spring'
                $conditions[] = "p.title REGEXP '[[:<:]]{$k}[[:>:]]'";
            }
        }
        if(empty($conditions)) return [];
        $sql .= implode(' OR ', $conditions) . ") ORDER BY p.view DESC LIMIT 8";
        
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    function getOneProd($id)
    {
        $sql = "SELECT *, (SELECT SUM(quantity) FROM product_variants WHERE prod_id = p.id) as quantity 
                FROM product p WHERE p.id = ?";
        return $this->db->query_prepare($sql, [$id])->fetch(PDO::FETCH_ASSOC);
    }

    function getAllProdImages($id)
    {
        return $this->db->table('images_product')->where('prod_id', '=', $id)->get();
    }

    function getImageProd($id)
    {
        return $this->db->table('images_product')->where('prod_id', '=', $id)->get();
    }
    function getVariantProd($id)
    {

        $sql = "SELECT attr.name,  attr.value
            FROM product_attribute attrPro
            JOIN attribute attr ON attrPro.attribute_id = attr.id
            WHERE attrPro.prod_id = $id";
        $data = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    function getProductStock()
    {
        $sql = "SELECT pv.quantity, pv.price, pv.sale_price, p.id AS prod_id
            FROM product_variants pv
            JOIN product p ON pv.prod_id = p.id
            ";
        $data = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    function getProductPrice($id)
    {
        $sql = "SELECT pv.price, pv.sale_price, p.id AS prod_id
            FROM product_variants pv
            JOIN product p ON pv.prod_id = p.id
            WHERE p.id = $id ";
        $data = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }


    function getOneProdVariantApi($variantId)
    {
        return $this->db->findById('product_variants', $variantId, '*');
    }

    function countProduct()
    {
        $data = $this->db->table($this->tableName())->select('COUNT(*) AS countProduct')->getOne();
        return $data;
    }

    function getAllProduct()
    {
        $sql = "SELECT *, (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity 
                FROM product p ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    function getAllProductOrderBySold()
    {
        $sql = "SELECT p.id, p.slug, p.thumb, p.title, p.create_At, p.sold, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity,
                COALESCE(NULLIF(v.sale_price, 0), v.price, p.price) as price
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                ORDER BY p.sold DESC LIMIT 7";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    function addNewProduct($data)
    {
        $success = $this->db->create($this->tableName(), $data);
        if ($success) {
            return $this->db->lastInsertId();
        }
        return null;
    }

    function updateProduct($id, $data)
    {
        return $this->db->findByIdAndUpdate($this->tableName(), $id, $data);
    }

    function deleteImageProduct($id)
    {
        return $this->db->findIdAndDelete('images_product', $id);
    }
    function deleteProductVariant($id)
    {
        $delProductVariant = $this->db->findIdAndDelete('product_variants', $id);
        $delProductVariantValue = $this->db->findAndDelete('variants_value', ['product_variant_id' => $id]);

        if ($delProductVariant && $delProductVariantValue) {
            return true;
        }
        return false;
    }

    function getAllProdVariants($id)
    {
        $sql = "SELECT pv.id, pv.price, pv.quantity, pv.discount, pv.sale_price, p.title, a.id AS attribute_id, a.display_name, av.value_name AS attribute_value, av.id AS attribute_value_id
        FROM product_variants pv
        JOIN variants_value vv ON pv.id = vv.product_variant_id
        JOIN attribute a ON vv.attribute_id = a.id
        JOIN attribute_value av ON vv.attribute_value_id = av.id
        JOIN product p ON pv.prod_id = p.id
        WHERE pv.prod_id = $id ORDER BY pv.id ASC
        ";
        $data = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    function getAllVariants()
    {
        $sql = "SELECT pv.id, pv.price, pv.quantity, pv.discount, p.title, a.id AS attribute_id, a.display_name, av.value_name AS attribute_value
        FROM product_variants pv
        JOIN variants_value vv ON pv.id = vv.product_variant_id
        JOIN attribute a ON vv.attribute_id = a.id
        JOIN attribute_value av ON vv.attribute_value_id = av.id
        JOIN product p ON pv.prod_id = p.id
        ORDER BY pv.id ASC
        ";
        $data = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    function getOneProdVariant($variantId)
    {

        $sql = "SELECT pv.id AS product_variant_id, p.id AS prod_id, pv.quantity as variant_quantity, p.quantity AS product_quantity, p.sold
        FROM product_variants pv
        JOIN product p ON pv.prod_id = p.id
        WHERE pv.id = $variantId
        ";
        $data = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $data;
    }


    function updateProductVariant($id, $data)
    {
        return $this->db->findByIdAndUpdate('product_variants', $id, $data);
    }

    function deleteProduct($id)
    {
        $deleteProd = $this->db->findIdAndDelete($this->tableName(), $id);
        $dataProdVariants = $this->db->table('product_variants')->select('id')->where('prod_id', '=', $id)->get();

        $deleteProdVariant = $this->db->findAndDelete('product_variants', ['prod_id' => $id]);
        $deleteProdImages = $this->db->findAndDelete('images_product', ['prod_id' => $id]);

        if (!empty($dataProdVariants)) {
            foreach ($dataProdVariants as $item) {
                $deleteProdVariantValue = $this->db->findAndDelete('variants_value', ['product_variant_id' => $item['id']]);
                if (!$deleteProdVariantValue) {
                    return false;
                }
            }
        }

        if (!$deleteProd || !$deleteProdVariant || !$deleteProdImages) {
            return false;
        }

        return true;
    }



    function getAllRatings($prod_id)
    {
        return $this->db->table('ratings r')->select('r.id, r.create_at, p.title, r.status , r.star, r.comment, r.reply, r.reply_at, r.images, r.videos, u.fullname, u.avatar ')->join('user u', 'r.user_id = u.id')->join('product p', 'p.id = r.prod_id')->where('r.prod_id', '=', $prod_id)->get();
    }
    function getAllRatingDashboard()
    {
        return $this->db->table('ratings r')->select('r.id, r.create_at, p.title, r.status , r.star, r.comment, r.reply, r.reply_at, r.images, r.videos, u.fullname, u.avatar ')->join('user u', 'r.user_id = u.id')->join('product p', 'p.id = r.prod_id')->limit(4)->get();
    }

    function getAllRatingsProd($prod_id)
    {
        return $this->db->table('ratings r')->select('r.id, r.create_at, r.star, r.comment, r.reply, r.reply_at, r.images, r.videos, u.fullname, u.avatar ')->join('user u', 'r.user_id = u.id')->where('r.prod_id', '=', $prod_id)->where('r.status', '=', 1)->get();
    }


    function getOneRating($id)
    {
        return $this->db->findById('ratings', $id, 'status, comment, reply');
    }

    function addRatingProd($data)
    {
        return $this->db->create('ratings', $data);
    }

    function getOneRaingProd($prod_id, $user_id)
    {
        return $this->db->table('ratings')->where('prod_id', '=', $prod_id)->where('user_id', '=', $user_id)->getOne();
    }
    function updateRatingProd($id, $data)
    {
        return $this->db->findByIdAndUpdate('ratings', $id, $data);
    }

    function deleteRatingProd($id)
    {
        return $this->db->findIdAndDelete('ratings', $id);
    }

    /**
     * SMART RECOMMENDATION: Frequently Bought Together
     * Logic: Find orders containing this product, then find other products in those orders
     */
    function getFrequentlyBoughtTogether($prod_id, $limit = 4)
    {
        $sql = "SELECT p.id, p.title, p.thumb, p.slug,
                (SELECT MIN(price) FROM product_variants WHERE prod_id = p.id) as price,
                COUNT(p.id) as co_occurrence_count
                FROM order_item oi1
                JOIN order_item oi2 ON oi1.order_id = oi2.order_id
                JOIN product_variants pv ON oi2.product_variant_id = pv.id
                JOIN product p ON pv.prod_id = p.id
                WHERE oi1.product_variant_id IN (SELECT id FROM product_variants WHERE prod_id = ?)
                AND p.id != ?
                GROUP BY p.id
                ORDER BY co_occurrence_count DESC
                LIMIT ?";
        return $this->db->query_prepare($sql, [$prod_id, $prod_id, (int)$limit])->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * SMART RECOMMENDATION: Frequently Bought Together
     * Logic: Find orders containing this product, then find other products in those orders
     */
    /**
     * AI-Driven Product Recommendation System
     * Hybrid Approach: 
     * 1. Content-Based: Category-level interest analysis
     * 2. Collaborative: Popularity within interested segments
     * 3. Cold Start: Trends for new users
     */
    public function getAIRecommendations($user_id = null, $limit = 8, $exclude_id = null)
    {
        // 1. Handling Cold Start (Unlogged users or users with no history)
        if (empty($user_id)) {
            return $this->getTrendingProducts($limit, $exclude_id);
        }

        // 2. Extract User Interest Profile (Categories from Wishlist and Past Orders)
        $sqlInterests = "
            SELECT cate_id, COUNT(*) as interaction_count
            FROM (
                -- From Wishlist
                SELECT p.cate_id FROM wishlist w 
                JOIN wishlist_item wi ON w.id = wi.wishlist_id
                JOIN product_variants pv ON wi.product_variant_id = pv.id
                JOIN product p ON pv.prod_id = p.id 
                WHERE w.user_id = $user_id
                
                UNION ALL
                
                -- From Orders
                SELECT p.cate_id FROM order_item oi
                JOIN orders o ON oi.order_id = o.id
                JOIN product_variants pv ON oi.product_variant_id = pv.id
                JOIN product p ON pv.prod_id = p.id
                WHERE o.user_id = $user_id
            ) AS combined_history
            GROUP BY cate_id
            ORDER BY interaction_count DESC
            LIMIT 3";
        
        $interests = $this->db->query($sqlInterests)->fetchAll(PDO::FETCH_ASSOC);

        if (empty($interests)) {
            return $this->getTrendingProducts($limit, $exclude_id);
        }

        $targetCates = array_column($interests, 'cate_id');
        $cateList = implode(',', $targetCates);

        // 3. Generate Recommendations
        // We look for products in those categories that the user hasn't bought yet
        // Ranked by: (Match with User Interest) * (Product Quality/Popularity)
        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings, 
                COALESCE(v.price, p.price) as price, 
                COALESCE(v.sale_price, 0) as sale_price,
                COALESCE((SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id), p.discount) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale,
                -- Scoring logic for AI ranking
                CASE 
                    WHEN p.cate_id = {$targetCates[0]} THEN 100 -- Top category
                    " . (isset($targetCates[1]) ? "WHEN p.cate_id = {$targetCates[1]} THEN 70" : "") . "
                    " . (isset($targetCates[2]) ? "WHEN p.cate_id = {$targetCates[2]} THEN 40" : "") . "
                    ELSE 10
                END + (p.view * 0.1) + (p.sold * 0.5) as ai_score
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                WHERE p.status = 1 
                AND p.cate_id IN ($cateList)
                " . ($exclude_id ? "AND p.id != " . intval($exclude_id) : "") . "
                -- Exclude already purchased products
                AND p.id NOT IN (
                    SELECT pr.id FROM order_item oi
                    JOIN orders o ON oi.order_id = o.id
                    JOIN product_variants pv ON oi.product_variant_id = pv.id
                    JOIN product pr ON pv.prod_id = pr.id
                    WHERE o.user_id = $user_id
                )
                ORDER BY ai_score DESC
                LIMIT $limit";

        $recommendations = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        // Fallback if not enough specific recommendations
        if (count($recommendations) < 4) {
            $trending = $this->getTrendingProducts($limit, $exclude_id);
            // Merge and keep unique
            $merged = array_merge($recommendations, $trending);
            $unique = [];
            foreach ($merged as $item) {
                if (!isset($unique[$item['id']])) {
                    $unique[$item['id']] = $item;
                }
            }
            return array_slice(array_values($unique), 0, $limit);
        }

        return $recommendations;
    }

    public function getTrendingProducts($limit, $exclude_id = null)
    {
        $sql = "SELECT p.id, p.title, p.slug, p.thumb, p.totalRatings, 
                (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as quantity, 
                p.totalUserRatings, 
                COALESCE(v.price, p.price) as price, 
                COALESCE(v.sale_price, 0) as sale_price,
                COALESCE((SELECT MAX(discount) FROM product_variants WHERE prod_id = p.id), p.discount) as discount,
                (SELECT COUNT(*) FROM product_variants WHERE prod_id = p.id AND sale_price > 0) as has_sale
                FROM product p
                LEFT JOIN product_variants v ON v.id = (
                    SELECT id FROM product_variants 
                    WHERE prod_id = p.id 
                    ORDER BY IF(sale_price > 0, sale_price, price) ASC LIMIT 1
                )
                WHERE p.status = 1
                " . ($exclude_id ? "AND p.id != " . intval($exclude_id) : "") . "
                ORDER BY (p.view * 0.3 + p.sold * 0.7) DESC
                LIMIT $limit";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
