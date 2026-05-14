<?php
class WalletModel extends BaseModel
{
    public function tableName() { return 'wallet_transactions'; }
    public function tableField() { return '*'; }
    public function primaryKey() { return 'id'; }

    /**
     * Lấy số dư ví hiện tại của user
     */
    public function getBalance($userId)
    {
        $user = $this->db->query("SELECT wallet_balance FROM user WHERE id = " . intval($userId))->fetch(PDO::FETCH_ASSOC);
        return $user ? $user['wallet_balance'] : 0;
    }

    /**
     * Lấy tổng số tiền đang chờ rút (để tính số dư khả dụng)
     */
    public function getPendingWithdrawalTotal($userId)
    {
        $result = $this->db->query("SELECT SUM(amount) as total FROM withdraw_requests WHERE status = 'pending' AND user_id = " . intval($userId))->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Lấy lịch sử giao dịch ví
     */
    public function getTransactions($userId, $limit = 20)
    {
        return $this->db->query("SELECT * FROM wallet_transactions WHERE user_id = " . intval($userId) . " ORDER BY id DESC LIMIT " . intval($limit))->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thêm/Trừ tiền và tạo giao dịch
     */
    public function updateBalance($userId, $amount, $type, $description)
    {
        $userId = intval($userId);
        $amount = intval($amount);
        $type = ($type == 'in') ? 'in' : 'out';
        
        // Update user table
        if ($type == 'in') {
            $sql = "UPDATE user SET wallet_balance = wallet_balance + $amount WHERE id = $userId";
        } else {
            $sql = "UPDATE user SET wallet_balance = wallet_balance - $amount WHERE id = $userId";
        }
        
        if ($this->db->query($sql)) {
            // Log transaction
            return $this->db->query("INSERT INTO wallet_transactions (user_id, amount, type, description) VALUES ($userId, $amount, '$type', '" . addslashes($description) . "')");
        }
        return false;
    }

    /**
     * Tạo yêu cầu rút tiền
     */
    public function createWithdrawRequest($userId, $amount, $bankInfo)
    {
        return $this->db->query("INSERT INTO withdraw_requests (user_id, amount, bank_info, status) VALUES (" . intval($userId) . ", " . intval($amount) . ", '" . addslashes($bankInfo) . "', 'pending')");
    }

    /**
     * Lấy danh sách yêu cầu rút tiền
     */
    public function getWithdrawRequests($status = null)
    {
        $sql = "SELECT w.*, u.fullname, u.email FROM withdraw_requests w JOIN user u ON w.user_id = u.id";
        if ($status) {
            $sql .= " WHERE w.status = '" . addslashes($status) . "'";
        }
        $sql .= " ORDER BY w.id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cập nhật trạng thái yêu cầu rút tiền
     */
    public function updateWithdrawRequestStatus($id, $status)
    {
        return $this->db->query("UPDATE withdraw_requests SET status = '" . addslashes($status) . "' WHERE id = " . intval($id));
    }
    
    /**
     * Lấy thông tin 1 yêu cầu rút tiền
     */
    public function getOneWithdrawRequest($id)
    {
        return $this->db->query("SELECT * FROM withdraw_requests WHERE id = " . intval($id))->fetch(PDO::FETCH_ASSOC);
    }
}
