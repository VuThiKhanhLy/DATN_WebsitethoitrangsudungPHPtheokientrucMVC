<?php
class Request
{
    private $_rules = [];   // Quy tắc kiểm tra dữ liệu (Validation Rules)
    private $_message = []; // Thông báo lỗi tương ứng
    private $_errors = [];  // Danh sách các lỗi phát hiện được

    // Lấy phương thức gửi yêu cầu (GET hoặc POST)
    function getMethod()
    {
        return strtolower($_SERVER['REQUEST_METHOD']);
    }

    // Kiểm tra xem có phải là yêu cầu GET không
    function isGet()
    {
        return $this->getMethod() == 'get';
    }

    // Kiểm tra xem có phải là yêu cầu POST không
    function isPost()
    {
        return $this->getMethod() == 'post';
    }

    // Lấy toàn bộ dữ liệu gửi lên từ form (đã qua lọc cơ bản)
    function getFields()
    {
        $dataFields = array();

        // Xử lý dữ liệu gửi qua phương thức GET
        if ($this->isGet()) {
            if (!empty($_GET)) {
                foreach ($_GET as $key => $value) {
                    if (is_array($value)) {
                        $dataFields[$key] = filter_input(INPUT_GET, $key, FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
                    } else {
                        $dataFields[$key] = filter_input(INPUT_GET, $key, FILTER_DEFAULT);
                    }
                }
            }
        }

        // Xử lý dữ liệu gửi qua phương thức POST
        if ($this->isPost()) {
            if (!empty($_POST)) {
                foreach ($_POST as $key => $value) {
                    if (is_array($value)) {
                        $dataFields[$key] = filter_input(INPUT_POST, $key, FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
                    } else {
                        $dataFields[$key] = filter_input(INPUT_POST, $key, FILTER_DEFAULT);
                    }
                }
            }
        }

        return $dataFields;
    }

    // Thiết lập quy tắc kiểm tra (Rules)
    public function rules($rules = [])
    {
        $this->_rules = $rules;
    }

    // Thiết lập thông báo lỗi tùy chỉnh
    public function message($mess = [])
    {
        $this->_message = $mess;
    }

    // Thực hiện kiểm tra tính hợp lệ của dữ liệu (Validation)
    public function validate()
    {
        $this->_rules = array_filter($this->_rules);
        $isValidate = true;

        if (!empty($this->_rules)) {
            $dataFields = $this->getFields();

            foreach ($this->_rules as $fieldName => $ruleItem) {
                $ruleItemArr = explode('|', $ruleItem);

                foreach ($ruleItemArr as $rule) {
                    $ruleName = null;
                    $ruleValue = null;

                    $rulesArr = explode(':', $rule);
                    $ruleName = reset($rulesArr); // Lấy tên quy tắc (vd: required, min, max)

                    if (count($rulesArr) > 1) {
                        $ruleValue = end($rulesArr); // Lấy giá trị đi kèm (vd: min:6 thì giá trị là 6)
                    }

                    // Kiểm tra quy tắc: Bắt buộc nhập (Required)
                    if ($ruleName == 'required' && empty(trim($dataFields[$fieldName] ?? ''))) {
                        $this->setErrors($fieldName, $ruleName);
                        $isValidate = false;
                    }

                    // Kiểm tra quy tắc: Độ dài tối thiểu (Min)
                    if ($ruleName == 'min' && strlen(trim($dataFields[$fieldName] ?? '')) < $ruleValue) {
                        $this->setErrors($fieldName, $ruleName);
                        $isValidate = false;
                    }

                    // Kiểm tra quy tắc: Độ dài tối đa (Max)
                    if ($ruleName == 'max' && strlen(trim($dataFields[$fieldName] ?? '')) > $ruleValue) {
                        $this->setErrors($fieldName, $ruleName);
                        $isValidate = false;
                    }

                    // Kiểm tra quy tắc: Định dạng Email
                    if ($ruleName == 'email' && !filter_var(trim($dataFields[$fieldName] ?? ''), FILTER_VALIDATE_EMAIL)) {
                        $this->setErrors($fieldName, $ruleName);
                        $isValidate = false;
                    }

                    // Kiểm tra quy tắc: Số điện thoại (Việt Nam)
                    if ($ruleName == 'phone') {
                        if (!preg_match('/(84|0[35789])[0-9]{8}\b/', trim($dataFields[$fieldName] ?? ''))) {
                            $this->setErrors($fieldName, $ruleName);
                            $isValidate = false;
                        }
                    }

                    // Kiểm tra quy tắc: Mật khẩu mạnh (Strong Password)
                    if ($ruleName == 'strong') {
                        $val = trim($dataFields[$fieldName] ?? '');
                        if (strlen($val) < 8 || !preg_match('/[A-Z]/', $val) || !preg_match('/[a-z]/', $val) || !preg_match('/[0-9]/', $val) || !preg_match('/[\W_]/', $val)) {
                            $this->setErrors($fieldName, $ruleName);
                            $isValidate = false;
                        }
                    }

                    // Kiểm tra quy tắc: Khớp dữ liệu (Match - vd: nhập lại mật khẩu)
                    if ($ruleName == 'match' && trim($dataFields[$fieldName] ?? '') !== trim($dataFields[$ruleValue] ?? '')) {
                        $this->setErrors($fieldName, $ruleName);
                        $isValidate = false;
                    }
                }
            }
        }
        return $isValidate;
    }

    // Lấy danh sách các lỗi
    public function errors($fieldName = '')
    {
        if (!empty($this->_errors)) {
            if (empty($fieldName)) {
                $errorArr = array();
                foreach ($this->_errors as $key => $value) {
                    $errorArr[$key] = reset($value);
                }
                return $errorArr;
            }
            return reset($this->_errors[$fieldName]) ?? false;
        }
        return false;
    }

    // Lưu thông báo lỗi vào mảng lỗi
    public function setErrors($fieldName, $ruleName)
    {
        $key = $fieldName . '.' . $ruleName;
        $this->_errors[$fieldName][$ruleName] = $this->_message[$key] ?? "Lỗi: $key";
    }
}
