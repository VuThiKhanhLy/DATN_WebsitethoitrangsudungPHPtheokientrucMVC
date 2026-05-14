<?php
class Database
{
    use QueryBuiler; // Sử dụng Trait QueryBuilder để xây dựng câu lệnh SQL linh hoạt
    private $conn;

    public function __construct()
    {
        global $dbConfig;
        // Khởi tạo kết nối duy nhất từ lớp Connection
        $this->conn = Connection::getInstance($dbConfig);
    }

    // Hàm cập nhật dữ liệu dựa trên các điều kiện tùy biến
    public function findAndUpdate($tableName, $dataToUpdate, $conditions = [])
    {
        if (empty($dataToUpdate) || empty($tableName)) {
            return false;
        }

        try {
            $this->conn->beginTransaction(); // Bắt đầu giao dịch (Transaction)

            $updates = [];
            $params = [];

            // Chuẩn bị các trường cần cập nhật
            foreach ($dataToUpdate as $key => $value) {
                $updates[] = "$key = :$key";
                $params[":$key"] = $value;
            }

            $sql = "UPDATE $tableName SET " . implode(", ", $updates);

            // Thêm điều kiện WHERE nếu có
            if (!empty($conditions)) {
                $whereConditions = [];
                foreach ($conditions as $key => $condition) {
                    $whereConditions[] = "$key = :condition_$key";
                    $params[":condition_$key"] = $condition;
                }
                $sql .= " WHERE " . implode(" AND ", $whereConditions);
            }

            $stmt = $this->conn->prepare($sql);
            $status = $stmt->execute($params);

            if ($status) {
                $this->conn->commit(); // Xác nhận giao dịch thành công
                return true;
            } else {
                $this->conn->rollBack(); // Hoàn tác nếu có lỗi
                return false;
            }
        } catch (PDOException $e) {
            $this->conn->rollBack();
            $this->handleError($e);
        }
    }

    // Hàm tìm một bản ghi dựa trên ID
    public function findById($tableName, $id, $select = '*')
    {
        $sql = "SELECT $select FROM $tableName WHERE id = :id";
        $stmt = $this->query_prepare($sql, [':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Hàm xóa bản ghi dựa trên ID
    public function findIdAndDelete($tableName, $id)
    {
        $this->conn->beginTransaction();
        $sql = "DELETE FROM $tableName WHERE id = :id";
        $stmt = $this->query_prepare($sql, [':id' => $id]);

        if ($stmt) {
            $this->conn->commit();
            return true;
        } else {
            $this->conn->rollBack();
            return false;
        }
    }

    // Hàm cập nhật bản ghi dựa trên ID
    public function findByIdAndUpdate($tableName, $id, $dataToUpdate)
    {
        try {
            $this->conn->beginTransaction();
            $updates = [];
            foreach ($dataToUpdate as $key => $value) {
                $updates[] = "$key = :$key";
            }

            $sql = "UPDATE $tableName SET " . implode(", ", $updates) . " WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id);

            foreach ($dataToUpdate as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }

            $status = $stmt->execute();

            if ($status) {
                $this->conn->commit();
                return true;
            } else {
                $this->conn->rollBack();
                return false;
            }
        } catch (PDOException $e) {
            $this->conn->rollBack();
            $this->handleError($e);
        }
    }

    // Hàm tạo mới một bản ghi
    public function create($tableName, $dataToInsert)
    {
        try {
            $sql = "INSERT INTO $tableName (";
            $columns = implode(", ", array_keys($dataToInsert));
            $sql .= $columns . ") VALUES (";
            $values = implode(", ", array_fill(0, count($dataToInsert), "?"));
            $sql .= $values . ")";
            $stmt = $this->conn->prepare($sql);

            $index = 1;
            foreach ($dataToInsert as $value) {
                $stmt->bindValue($index++, $value);
            }
            $status = $stmt->execute();

            return $status;
        } catch (PDOException $e) {
            $this->handleError($e);
        }
    }

    // Hàm xóa bản ghi dựa trên nhiều điều kiện
    public function findAndDelete($tableName, $conditions = [])
    {
        if (empty($tableName)) {
            return false;
        }

        $this->conn->beginTransaction();
        $sql = "DELETE FROM $tableName";

        if (!empty($conditions)) {
            $whereConditions = [];
            foreach ($conditions as $key => $value) {
                $whereConditions[] = "$key = :$key";
            }
            $sql .= " WHERE " . implode(" AND ", $whereConditions);
        }

        $stmt = $this->conn->prepare($sql);
        foreach ($conditions as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        $success = $stmt->execute();

        if ($success) {
            $this->conn->commit();
            return true;
        } else {
            $this->conn->rollBack();
            return false;
        }
    }

    // Thực hiện truy vấn SQL trực tiếp
    public function query($sql)
    {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            $this->handleError($e);
        }
    }

    // Thực hiện truy vấn SQL có tham số (Sử dụng Prepared Statement để chống SQL Injection)
    public function query_prepare($sql, $params = [])
    {
        try {
            $stmt = $this->conn->prepare($sql);
            if (!empty($params)) {
                foreach ($params as $key => $value) {
                    $type = PDO::PARAM_STR;
                    if (is_int($value)) $type = PDO::PARAM_INT;
                    elseif (is_bool($value)) $type = PDO::PARAM_BOOL;
                    elseif (is_null($value)) $type = PDO::PARAM_NULL;

                    if (is_int($key)) {
                        $stmt->bindValue($key + 1, $value, $type);
                    } else {
                        $stmt->bindValue($key, $value, $type);
                    }
                }
            }
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            $this->handleError($e);
        }
    }

    // Hàm xử lý lỗi chung và hiển thị trang thông báo lỗi
    private function handleError($e) {
        $mess = $e->getMessage();
        $line = $e->getFile();
        $file = $e->getLine();
        App::$app->loadError('database', ['message' => $mess, 'line' => $line, 'file' => $file]);
        die();
    }

    public function prepare($sql)
    {
        return $this->conn->prepare($sql);
    }

    // Lấy ID của bản ghi vừa được chèn vào cuối cùng
    public function lastInsertId()
    {
        return $this->conn->lastInsertId();
    }
}
