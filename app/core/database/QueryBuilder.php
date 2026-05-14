<?php
/**
 * Trait QueryBuilder giúp xây dựng câu lệnh SQL theo phong cách Fluent Interface.
 * Ví dụ: $this->db->table('user')->where('status','=',1)->get();
 */
trait QueryBuiler
{
    public $tableName = '';    // Tên bảng
    public $where = '';        // Chuỗi điều kiện WHERE
    public $operator = '';     // Toán tử nối (AND/OR)
    public $selectField = '*'; // Các trường cần lấy dữ liệu
    public $limit = '';        // Giới hạn kết quả
    public $orderBy = '';      // Sắp xếp kết quả
    public $innerJoin = '';    // Chuỗi Inner Join
    public $leftJoin = '';     // Chuỗi Left Join

    // Thiết lập bảng mục tiêu
    public function table($tableName)
    {
        $this->tableName = $tableName;
        return $this;
    }

    // Thêm điều kiện WHERE (Mặc định nối bằng AND)
    public function where($field, $compare, $value)
    {
        if (empty($this->where)) {
            $this->operator = ' WHERE ';
        } else {
            $this->operator = ' AND ';
        }
        $this->where .= "$this->operator $field $compare '$value'";

        return $this;
    }

    // Thêm điều kiện OR WHERE
    function orWhere($field, $compare, $value)
    {
        if (empty($this->where)) {
            $this->operator = ' WHERE ';
        } else {
            $this->operator = ' OR ';
        }
        $this->where .= "$this->operator $field $compare '$value'";

        return $this;
    }

    // Thêm điều kiện WHERE LIKE
    function whereLike($field, $value)
    {
        if (empty($this->where)) {
            $this->operator = ' WHERE ';
        } else {
            $this->operator = ' AND ';
        }
        $this->where .= "$this->operator $field LIKE '$value'";

        return $this;
    }

    // Chọn các trường cụ thể (Mặc định là *)
    public function select($field)
    {
        $this->selectField = $field;
        return $this;
    }

    // Thiết lập phân trang/giới hạn
    public function limit($number, $offset = 0)
    {
        $this->limit = " LIMIT $offset, $number";
        return $this;
    }

    // Thiết lập sắp xếp
    public function orderBy($field, $type = 'DESC')
    {
        $fieldArray = array_filter(explode(', ', $field));
        if (!empty($fieldArray) && count($fieldArray) >= 2) {
            $this->orderBy = " ORDER BY " . implode(', ', $fieldArray);
        } else {
            $this->orderBy = " ORDER BY $field $type";
        }
        return $this;
    }

    // Kết nối trong (Inner JOIN)
    public function join($table, $relationship)
    {
        $this->innerJoin .= " INNER JOIN $table ON $relationship ";
        return $this;
    }

    // Kết nối trái (LEFT JOIN)
    public function leftJoin($table, $relationship)
    {
        $this->innerJoin .= " LEFT JOIN $table ON $relationship ";
        return $this;
    }

    // Lấy toàn bộ danh sách kết quả
    public function get()
    {
        $sqlQuery = "SELECT $this->selectField FROM $this->tableName $this->innerJoin $this->leftJoin $this->where $this->orderBy $this->limit";
        $sqlQuery = trim($sqlQuery);
        $query = $this->query($sqlQuery);

        $this->resetQuery(); // Quan trọng: Reset để sử dụng cho lần truy vấn tiếp theo

        if (!empty($query)) {
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        return false;
    }

    // Lấy duy nhất một bản ghi
    public function getOne()
    {
        $sqlQuery = "SELECT $this->selectField FROM $this->tableName $this->innerJoin $this->leftJoin $this->where $this->orderBy $this->limit";
        $sqlQuery = trim($sqlQuery);
        $query = $this->query($sqlQuery);

        $this->resetQuery();

        if (!empty($query)) {
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    // Hàm đặt lại các trường về trạng thái ban đầu sau khi truy vấn xong
    function resetQuery()
    {
        $this->tableName = '';
        $this->where = '';
        $this->operator = '';
        $this->selectField = '*';
        $this->limit = '';
        $this->orderBy = '';
        $this->innerJoin = '';
        $this->leftJoin = '';
    }
}
