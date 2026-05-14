<?php
class CouponModel extends BaseModel
{
    public function tableName()
    {
        return 'coupon';
    }
    public function tableField()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'id';
    }

    function getAllCoupon()
    {
        return $this->db->table($this->tableName())->orderBy('update_at', 'DESC')->get();
    }

    function getOneCoupon($id)
    {
        return $this->db->findById($this->tableName(), $id, $this->tableField());
    }

    function getOneCouponCode($couponCode)
    {
        return $this->db->table($this->tableName())->select('id, code, value, min_amount, expired, quantity, status, type, create_at, limit_per_user, is_all_product')->where('code', '=', $couponCode)->getOne();
    }

    function getCouponCategories($coupon_id)
    {
        return $this->db->table('coupon_category')->where('coupon_id', '=', $coupon_id)->get();
    }

    function saveCouponCategories($coupon_id, $category_ids)
    {
        // First delete existing restrictions
        $this->db->findAndDelete('coupon_category', ['coupon_id' => $coupon_id]);

        // Then add new ones
        if (!empty($category_ids)) {
            foreach ($category_ids as $cate_id) {
                $this->db->create('coupon_category', [
                    'coupon_id' => $coupon_id,
                    'category_id' => $cate_id
                ]);
            }
        }
        return true;
    }

    function countCouponUsage($user_id, $coupon_id)
    {
        $sql = "SELECT COUNT(*) as count FROM orders WHERE user_id = ? AND (coupon_id = ? OR shipping_coupon_id = ?)";
        $stmt = $this->db->query_prepare($sql, [$user_id, $coupon_id, $coupon_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }

    function addNewCoupon($data)
    {
        return $this->db->create($this->tableName(), $data);
    }
    function updateCoupon($id, $data)
    {
        return $this->db->findByIdAndUpdate($this->tableName(), $id, $data);
    }
    function deleteCoupon($id)
    {
        return $this->db->findIdAndDelete($this->tableName(), $id);
    }
}
