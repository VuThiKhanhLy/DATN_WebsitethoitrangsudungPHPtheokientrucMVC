<?php
class Controller
{
    public $db; // Đối tượng kết nối Database

    // Hàm gọi Model
    function model($model)
    {
        if (file_exists('./app/models/' . $model . '.php')) {
            require_once './app/models/' . $model . '.php';
            return new $model;
        }
        return null;
    }

    // Hàm gọi View và truyền dữ liệu
    function view($view, $data = [])
    {
        // Gộp dữ liệu dùng chung (ViewShare) vào dữ liệu của View
        if (!empty(ViewShare::$dataShare)) {
            $data = array_merge($data, ViewShare::$dataShare);
        }

        // Giải nén mảng thành các biến riêng biệt
        extract($data);

        // Nạp file giao diện tương ứng
        if (file_exists('./app/views/layout/' . $view . '.php')) {
            require_once './app/views/layout/' . $view . '.php';
        }
    }
}
