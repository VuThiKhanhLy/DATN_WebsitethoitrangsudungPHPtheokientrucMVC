<?php
class UserModel extends BaseModel
{
    use SweetAlert;

    function tableName()
    {
        return 'user';
    }
    function tableField()
    {
        return '*';
    }
    function primaryKey()
    {
        return 'id';
    }

    function getAddress($user_id)
    {
        return $this->db->findById($this->tableName(), $user_id, 'fullname, address, phone');
    }

    function checkEmailExisted($email)
    {
        $isHasEmail = $this->db->table($this->tableName())->select('id ,email, isBlock, password, role_id, avatar, fullname')->where('email', '=', $email)->getOne();
        if (!empty($isHasEmail)) {
            return $isHasEmail;
        }
        return [];
    }

    function checkPhoneExisted($phone)
    {
        $isHasPhone = $this->db->table($this->tableName())->select('id ,phone, isBlock, password, role_id, avatar, fullname')->where('phone', '=', $phone)->getOne();
        if (!empty($isHasPhone)) {
            return $isHasPhone;
        }
        return [];
    }


    function checkEmailExistedApi($email)
    {
        $isHasEmail = $this->db->table($this->tableName())->select('email')->where('email', '=', $email)->getOne();
        if (!empty($isHasEmail)) {
            return ['code' => '200'];
        }
        return ['code' => '400'];
    }

    function updateToken($id, $data)
    {
        $success = $this->db->findByIdAndUpdate($this->tableName(), $id, $data);
        return $success ? true : false;
    }


    function finalRegisterUser($token)
    {
        $dataSuccess = [
            'icon' => 'check',
            'h1' => 'Xác nhận đăng ký thành công.',
            'h5' => 'Xác nhận đăng ký thành công vui lòng đăng nhập.'

        ];
        $dataError = [
            'icon' => 'times',
            'h1' => 'Xác nhận đăng ký thất bại.',
            'h5' => 'Đường link xác nhận đã hết hạn vui lòng đăng ký lại.'
        ];
        $tempUser = Session::get('tempUser');


        if (empty($tempUser) || !password_verify($token, $tempUser['token'])) {
            return $dataError;
        }


        $dataInsert = ['email' => $tempUser['email'], 'fullname' => $tempUser['fullname'], 'password' => $tempUser['password']];

        $success = $this->create('user', $dataInsert);
        if ($success) {
            Session::unsetSession('tempUser');
            return $dataSuccess;
        } else {
            Session::unsetSession('tempUser');
            return $dataError;
        }
    }

    function updatePassword($email, $dataUpdate)
    {

        $updatePass = $this->db->findAndUpdate($this->tableName(), $dataUpdate, ['email' => $email]);

        return $updatePass;
    }

    function countUser()
    {
        $data = $this->db->table($this->tableName())->select('COUNT(*) AS countUser')->where('role_id', '<>', 1)->where('role_id', '<>', 2)->getOne();
        return $data;
    }

    function getAllUser()
    {
        return $this->db->table($this->tableName())->select('id, fullname, email, password, avatar, phone, isBlock, role_id, create_At')->orderBy('id', 'DESC')->get();
    }
    function getOneUser($id)
    {
        return $this->db->table($this->tableName())->select('id, avatar, fullname, email, password, address, phone, isBlock, create_At, update_At, role_id, gender, height, weight')->where('id', '=', $id)->getOne();
    }
    function updateUser($id, $data)
    {
        return $this->db->findByIdAndUpdate($this->tableName(), $id, $data);
    }
    function deleteUser($id)
    {
        return $this->db->findIdAndDelete($this->tableName(), $id);
    }


    // Role
    function getAllRole()
    {
        return $this->db->table('role')->orderBy('id')->get();
    }

    function addNewRole($data)
    {
        return $this->db->create('role', $data);
    }

    function getOneRole($id)
    {
        return $this->db->findById('role', $id, '*');
    }

    function updateRole($id, $data)
    {
        return $this->db->findByIdAndUpdate('role', $id, $data);
    }

    function getUserAnalytics($filters = [], $limit = 10, $offset = 0)
    {
        $where = "u.role_id = 3";
        
        if (isset($filters['status']) && $filters['status'] !== '') {
            $where .= " AND u.isBlock = " . (int)$filters['status'];
        }

        $sql = "SELECT * FROM (
                    SELECT 
                        u.id, u.fullname, u.email, u.avatar, u.isBlock,
                        COUNT(o.id) as total_orders,
                        COALESCE(SUM(o.total_money), 0) as total_spent,
                        MAX(o.order_date) as last_purchase,
                        u.create_At as joined_at
                    FROM user u
                    LEFT JOIN orders o ON u.id = o.user_id AND o.order_status_id = 4
                    WHERE $where
                    GROUP BY u.id
                ) as t WHERE 1=1";

        if (!empty($filters['min_spent'])) {
            $sql .= " AND total_spent >= " . (float)$filters['min_spent'];
        }
        if (!empty($filters['max_spent'])) {
            $sql .= " AND total_spent <= " . (float)$filters['max_spent'];
        }
        
        if (!empty($filters['user_type'])) {
            if ($filters['user_type'] == 'new') {
                $sql .= " AND joined_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
            } elseif ($filters['user_type'] == 'loyal') {
                $sql .= " AND (total_spent > 5000000 OR total_orders > 5)";
            } elseif ($filters['user_type'] == 'inactive') {
                $sql .= " AND (last_purchase < DATE_SUB(NOW(), INTERVAL 60 DAY) OR last_purchase IS NULL)";
            }
        }

        $sort = $filters['sort'] ?? 'total_spent';
        $order = $filters['order'] ?? 'DESC';
        
        // Validate sort and order to prevent injection
        $allowedSort = ['total_spent', 'total_orders', 'joined_at', 'last_purchase', 'fullname'];
        $sort = in_array($sort, $allowedSort) ? $sort : 'total_spent';
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $sql .= " ORDER BY $sort $order LIMIT ? OFFSET ?";

        return $this->db->query_prepare($sql, [(int)$limit, (int)$offset])->fetchAll(PDO::FETCH_ASSOC);
    }

    function getUserAnalyticsCount($filters = [])
    {
        $where = "u.role_id = 3";
        if (isset($filters['status']) && $filters['status'] !== '') {
            $where .= " AND u.isBlock = " . (int)$filters['status'];
        }

        $sql = "SELECT COUNT(*) FROM (
                    SELECT 
                        u.id,
                        COUNT(o.id) as total_orders,
                        COALESCE(SUM(o.total_money), 0) as total_spent,
                        MAX(o.order_date) as last_purchase,
                        u.create_At as joined_at
                    FROM user u
                    LEFT JOIN orders o ON u.id = o.user_id AND o.order_status_id = 4
                    WHERE $where
                    GROUP BY u.id
                ) as t WHERE 1=1";

        if (!empty($filters['min_spent'])) {
            $sql .= " AND total_spent >= " . (float)$filters['min_spent'];
        }
        if (!empty($filters['max_spent'])) {
            $sql .= " AND total_spent <= " . (float)$filters['max_spent'];
        }
        
        if (!empty($filters['user_type'])) {
            if ($filters['user_type'] == 'new') {
                $sql .= " AND joined_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
            } elseif ($filters['user_type'] == 'loyal') {
                $sql .= " AND (total_spent > 5000000 OR total_orders > 5)";
            } elseif ($filters['user_type'] == 'inactive') {
                $sql .= " AND (last_purchase < DATE_SUB(NOW(), INTERVAL 60 DAY) OR last_purchase IS NULL)";
            }
        }

        return $this->db->query($sql)->fetchColumn();
    }

    function getUserGrowth($days = 30)
    {
        $sql = "SELECT DATE(create_At) as date, COUNT(*) as count 
                FROM user 
                WHERE role_id = 3 AND create_At >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY DATE(create_At)
                ORDER BY DATE(create_At) ASC";
        return $this->db->query_prepare($sql, [(int)$days])->fetchAll(PDO::FETCH_ASSOC);
    }
}
