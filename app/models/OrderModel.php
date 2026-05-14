<?php
class OrderModel extends BaseModel
{
    use SweetAlert;
    public function tableName()
    {
        return 'orders';
    }
    public function tableField()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'id';
    }

    function getAmountStatistical()
    {
        $sql = "SELECT
                MONTH(order_date) AS order_month,
                COUNT(*) AS total_orders,
                SUM(total_money) AS total_amount
            FROM
                orders
            WHERE
                YEAR(order_date) = YEAR(NOW()) AND order_status_id = 4
            GROUP BY
                MONTH(order_date)
            ORDER BY
                order_month ASC";

        $data = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    function getTotalStats()
    {
        $sql = "SELECT 
                COUNT(*) as total_orders, 
                SUM(CASE WHEN order_status_id = 4 THEN total_money ELSE 0 END) as total_revenue,
                SUM(CASE WHEN order_status_id != 5 THEN total_money ELSE 0 END) as potential_revenue
                FROM orders";
        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }
    function getAllOrderItemByUser($order_id)
    {
        $sql = "
            SELECT 
                o.id AS order_id, o.order_code, o.fullname, o.phone, o.address, o.order_date, o.order_status_id, o.total_money, o.coupon_id, o.shipping_coupon_id,
                pd.display_name AS payment_method_name,
                os.name AS order_status_name,
                oi.quantity, oi.price, oi.product_variant_id,
                av.value_name AS attribute_value,
                prd.title, prd.thumb, prd.id AS prod_id, prd.slug,
                (SELECT id FROM ratings WHERE prod_id = prd.id AND user_id = o.user_id LIMIT 1) as rating_id
            FROM 
                orders o
            INNER JOIN 
                payment p ON p.order_id = o.id
            INNER JOIN 
                payment_method pd ON pd.id = p.payment_method_id
            INNER JOIN 
                order_status os ON os.id = o.order_status_id
            INNER JOIN 
                order_item oi ON oi.order_id = o.id
            INNER JOIN 
                product_variants pv ON pv.id = oi.product_variant_id
            LEFT JOIN 
                variants_value vv ON pv.id = vv.product_variant_id
            LEFT JOIN 
                attribute a ON vv.attribute_id = a.id
            LEFT JOIN 
                attribute_value av ON vv.attribute_value_id = av.id
            INNER JOIN 
                product prd ON prd.id = pv.prod_id
            WHERE 
                 o.id = ?;
        ";

        $data = $this->db->query_prepare($sql, [$order_id])->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }


    function getAllOrderByUser($user_id)
    {
        return $this->db->table('orders o')
            ->select('o.id AS order_id, o.order_code, o.total_money, o.order_date, pd.display_name AS payment_method_name, os.name AS order_status_name, o.order_status_id')
            ->leftJoin('payment p', 'p.order_id = o.id')
            ->leftJoin('payment_method pd', 'pd.id = p.payment_method_id')
            ->join('order_status os', 'os.id = o.order_status_id')
            ->where('o.user_id', '=', $user_id)
            ->orderBy('o.order_date', 'DESC')
            ->get();
    }

    function getOneOrder($id)
    {
        return $this->db->findById($this->tableName(), $id, $this->selectField);
    }

    function countOrder()
    {
        $sql = "SELECT COUNT(*) FROM orders";
        $data = $this->db->query($sql)->fetchColumn();
        return $data;
    }


    function getAllOrder()
    {
        return $this->db->table('orders o')
            ->select('o.id AS order_id, o.user_id, o.order_code, o.total_money, o.order_date, pd.display_name AS payment_method_name, os.name AS order_status_name, o.order_status_id, u.fullname')
            ->leftJoin('payment p', 'p.order_id = o.id')
            ->leftJoin('payment_method pd', 'pd.id = p.payment_method_id')
            ->join('user u', 'o.user_id = u.id')
            ->join('order_status os', 'os.id = o.order_status_id')
            ->orderBy('o.order_date', 'DESC')
            ->get();
    }

    function getAllOrderStatus()
    {
        return $this->db->table('order_status')->get();
    }

    function getOderItem($order_id)
    {

        return $this->db->table('order_item')->where('order_id', '=', $order_id)->get();
    }

    function addNewOrder($data)
    {
        // ->select('o.id, o.order_code, o.total_money, os.id AS order_status_id, os.name, o.order_date, pd.display_name')
        return $this->db->create($this->tableName(), $data);
    }

    function addNewOrderItem($data)
    {
        return $this->db->create('order_item', $data);
    }

    function updateOrder($id, $data)
    {
        return $this->db->findByIdAndUpdate($this->tableName(), $id, $data);
    }
    function getTodayOrderCount()
    {
        $today = date('Y-m-d');
        $sql = "SELECT COUNT(*) FROM orders WHERE DATE(order_date) = ?";
        return $this->db->query_prepare($sql, [$today])->fetchColumn() ?? 0;
    }

    function checkUserPurchasedProduct($user_id, $prod_id)
    {
        $sql = "SELECT COUNT(*) 
                FROM order_item oi
                JOIN orders o ON oi.order_id = o.id
                JOIN product_variants pv ON oi.product_variant_id = pv.id
                WHERE o.user_id = ? 
                  AND pv.prod_id = ?
                  AND o.order_status_id = 4"; 
        return $this->db->query_prepare($sql, [$user_id, $prod_id])->fetchColumn() > 0;
    }

    function getRevenueReportByDate($startDate, $endDate, $type = 'all', $groupBy = 'day', $limit = 10, $offset = 0)
    {
        $params = [$startDate, $endDate];
        $whereClause = "WHERE DATE(o.order_date) BETWEEN ? AND ?";
        if ($type == 'completed') {
            $whereClause .= " AND o.order_status_id = 4";
        }

        $dateFormat = "%d/%m/%Y";
        $groupSql = "DATE(report_date_raw)";
        if ($groupBy == 'month') {
            $dateFormat = "%m/%Y";
            $groupSql = "DATE_FORMAT(report_date_raw, '%Y-%m')";
        } elseif ($groupBy == 'year') {
            $dateFormat = "%Y";
            $groupSql = "YEAR(report_date_raw)";
        }

        $sql = "SELECT 
                    DATE_FORMAT(MIN(report_date_raw), '$dateFormat') as report_date,
                    COUNT(order_id) as total_orders,
                    SUM(order_gross) as gross_revenue,
                    SUM(order_discount) as total_discount,
                    SUM(order_refund) as refund_amount,
                    SUM(order_items_sold) as products_sold,
                    SUM(order_net) as net_revenue,
                    SUM(order_net * 0.3) as total_profit
                FROM (
                    SELECT 
                        o.id as order_id,
                        o.order_date as report_date_raw,
                        COALESCE(SUM(oi.price * oi.quantity), 0) + 30000 as order_gross,
                        GREATEST(0, (COALESCE(SUM(oi.price * oi.quantity), 0) + 30000) - o.total_money) as order_discount,
                        (CASE WHEN o.order_status_id = 5 THEN o.total_money ELSE 0 END) as order_refund,
                        COALESCE(SUM(oi.quantity), 0) as order_items_sold,
                        (o.total_money - (CASE WHEN o.order_status_id = 5 THEN o.total_money ELSE 0 END)) as order_net
                    FROM orders o
                    LEFT JOIN order_item oi ON o.id = oi.order_id
                    $whereClause
                    GROUP BY o.id
                ) as order_totals
                GROUP BY $groupSql
                ORDER BY MIN(report_date_raw) DESC
                LIMIT ? OFFSET ?";
        
        $params[] = (int)$limit;
        $params[] = (int)$offset;

        return $this->db->query_prepare($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    function getRevenueReportCount($startDate, $endDate, $type = 'all', $groupBy = 'day')
    {
        $params = [$startDate, $endDate];
        $whereClause = "WHERE DATE(o.order_date) BETWEEN ? AND ?";
        if ($type == 'completed') {
            $whereClause .= " AND o.order_status_id = 4";
        }

        $groupSql = "DATE(o.order_date)";
        if ($groupBy == 'month') {
            $groupSql = "DATE_FORMAT(o.order_date, '%Y-%m')";
        } elseif ($groupBy == 'year') {
            $groupSql = "YEAR(o.order_date)";
        }

        $sql = "SELECT COUNT(DISTINCT $groupSql) FROM orders o $whereClause";
        return $this->db->query_prepare($sql, $params)->fetchColumn();
    }

    function getProductAnalytics($filters = [], $limit = 10, $offset = 0)
    {
        $startDate = $filters['start_date'] ?? '2020-01-01';
        $endDate   = $filters['end_date'] ?? date('Y-m-d');
        $cateId    = $filters['cate_id'] ?? '';
        $status    = $filters['status'] ?? '';
        $minPrice  = $filters['min_price'] ?? '';
        $maxPrice  = $filters['max_price'] ?? '';
        $search    = $filters['search'] ?? '';
        $sort      = $filters['sort'] ?? 'total_sold';
        $order     = $filters['order'] ?? 'DESC';

        $params = [$startDate . ' 00:00:00', $endDate . ' 23:59:59'];
        $where = "WHERE 1=1";
        if ($cateId) {
            $where .= " AND p.cate_id = ?";
            $params[] = (int)$cateId;
        }
        if ($status === 'selling') $where .= " AND (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) > 0";
        if ($status === 'out') $where .= " AND (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) <= 0";
        if ($search) {
            $where .= " AND p.title LIKE ?";
            $params[] = "%$search%";
        }

        $having = "HAVING 1=1";
        if ($minPrice) {
            $having .= " AND gross_revenue >= ?";
            $params[] = (float)$minPrice;
        }
        if ($maxPrice) {
            $having .= " AND gross_revenue <= ?";
            $params[] = (float)$maxPrice;
        }

        // Whitelist sorting
        $allowedSort = ['id', 'total_sold', 'gross_revenue', 'estimated_profit', 'view', 'stock'];
        $sort = in_array($sort, $allowedSort) ? $sort : 'total_sold';
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $sql = "SELECT 
                    p.id, p.title, p.thumb, 
                    (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) as stock, 
                    p.view, p.slug,
                    COALESCE(SUM(CASE WHEN o.id IS NOT NULL THEN oi.quantity ELSE 0 END), 0) as total_sold,
                    COALESCE(SUM(CASE WHEN o.id IS NOT NULL THEN oi.price * oi.quantity ELSE 0 END), 0) as gross_revenue,
                    COALESCE(SUM(CASE WHEN o.id IS NOT NULL THEN (oi.price * 0.3) * oi.quantity ELSE 0 END), 0) as estimated_profit
                FROM product p
                LEFT JOIN product_variants pv ON p.id = pv.prod_id
                LEFT JOIN order_item oi ON pv.id = oi.product_variant_id
                LEFT JOIN orders o ON oi.order_id = o.id AND o.order_date BETWEEN ? AND ? AND o.order_status_id != 5
                $where
                GROUP BY p.id
                $having
                ORDER BY $sort $order
                LIMIT ? OFFSET ?";
        
        $params[] = (int)$limit;
        $params[] = (int)$offset;

        return $this->db->query_prepare($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    function getProductAnalyticsCount($filters = [])
    {
        $startDate = $filters['start_date'] ?? '2020-01-01';
        $endDate   = $filters['end_date'] ?? date('Y-m-d');
        $cateId    = $filters['cate_id'] ?? '';
        $status    = $filters['status'] ?? '';
        $search    = $filters['search'] ?? '';
        $minPrice  = $filters['min_price'] ?? '';
        $maxPrice  = $filters['max_price'] ?? '';

        $params = [$startDate . ' 00:00:00', $endDate . ' 23:59:59'];
        $where = "WHERE 1=1";
        if ($cateId) {
            $where .= " AND p.cate_id = ?";
            $params[] = (int)$cateId;
        }
        if ($status === 'selling') $where .= " AND (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) > 0";
        if ($status === 'out') $where .= " AND (SELECT COALESCE(SUM(quantity), 0) FROM product_variants WHERE prod_id = p.id) <= 0";
        if ($search) {
            $where .= " AND p.title LIKE ?";
            $params[] = "%$search%";
        }

        $having = "HAVING 1=1";
        if ($minPrice) {
            $having .= " AND gross_revenue >= ?";
            $params[] = (float)$minPrice;
        }
        if ($maxPrice) {
            $having .= " AND gross_revenue <= ?";
            $params[] = (float)$maxPrice;
        }

        $sql = "SELECT COUNT(*) FROM (
                    SELECT p.id, COALESCE(SUM(CASE WHEN o.id IS NOT NULL THEN oi.price * oi.quantity ELSE 0 END), 0) as gross_revenue
                    FROM product p
                    LEFT JOIN product_variants pv ON p.id = pv.prod_id
                    LEFT JOIN order_item oi ON pv.id = oi.product_variant_id
                    LEFT JOIN orders o ON oi.order_id = o.id AND o.order_date BETWEEN ? AND ? AND o.order_status_id != 5
                    $where
                    GROUP BY p.id
                    $having
                ) as sub";
        return $this->db->query_prepare($sql, $params)->fetchColumn();
    }

    function getRevenueByCategory($startDate, $endDate)
    {
        $sql = "SELECT 
                    c.name as category_name,
                    COALESCE(SUM(oi.price * oi.quantity), 0) as revenue
                FROM category c
                JOIN product p ON c.id = p.cate_id
                JOIN product_variants pv ON p.id = pv.prod_id
                JOIN order_item oi ON pv.id = oi.product_variant_id
                JOIN orders o ON oi.order_id = o.id
                WHERE o.order_date BETWEEN ? AND ?
                  AND o.order_status_id != 5
                GROUP BY c.id
                ORDER BY revenue DESC";
        return $this->db->query_prepare($sql, [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])->fetchAll(PDO::FETCH_ASSOC);
    }
}
