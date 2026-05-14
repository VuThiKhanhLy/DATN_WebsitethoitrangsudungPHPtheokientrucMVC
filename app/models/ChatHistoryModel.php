<?php
class ChatHistoryModel extends BaseModel
{
    public function tableName()
    {
        return 'chat_histories';
    }

    public function tableField()
    {
        return '*';
    }

    public function primaryKey()
    {
        return 'id';
    }

    /**
     * Save a single chat message
     */
    public function saveMessage($userId, $sessionId, $role, $message)
    {
        return $this->db->create($this->tableName(), [
            'user_id' => $userId,
            'session_id' => $sessionId,
            'role' => $role,
            'message' => $message
        ]);
    }

    /**
     * Retrieve last N messages for a user/session
     */
    public function getHistory($userId, $sessionId, $limit = 20)
    {
        if ($userId) {
            $condition = "user_id = $userId";
        } else {
            $condition = "session_id = '$sessionId' AND user_id IS NULL";
        }

        $sql = "SELECT role, message FROM " . $this->tableName() . " 
                WHERE $condition 
                ORDER BY id DESC 
                LIMIT $limit";

        $data = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return array_reverse($data);
    }

    /**
     * Clear history
     */
    public function clearHistory($userId, $sessionId)
    {
        if ($userId) {
            return $this->db->findAndDelete($this->tableName(), ['user_id' => $userId]);
        } else {
            return $this->db->findAndDelete($this->tableName(), ['session_id' => $sessionId, 'user_id' => null]);
        }
    }
}
