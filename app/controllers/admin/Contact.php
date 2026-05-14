<?php
class Contact extends Controller
{
    use SweetAlert;
    private $req = null;
    private $res = null;
    private $contactHelpModel;

    function __construct()
    {
        $this->res = new Response;
        $this->checkRoleAdmin();

        $this->req = new Request;
        $this->contactHelpModel = $this->model('ContactHelpModel');
    }

    private function checkRoleAdmin()
    {
        $accessToken = null;
        // Kiểm tra accessToken
        if (!empty(Session::get('userLogin'))) {
            $accessToken = JWT::verifyJWT(Session::get('userLogin')) ?? '';
        } else {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'home');
        }

        // kiểm tra accessToken con han
        if (!empty($accessToken) && isset($accessToken['error'])) {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'home');
        }

        $dataUserCurrent = $accessToken['payload'];
        if ($dataUserCurrent['role_id'] == 3) {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'home');
        }
    }

    function Default()
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            $this->ToastSession($toastMessage, $toastType);
        }

        $dataContact = $this->contactHelpModel->getAllContactHelp();

        $this->view('layoutServer', [
            'active' => 'contact',
            'title' => 'Quản lý tin baó liên hệ',
            'pages' => 'contact/contactHelp',
            'dataContact' => $dataContact
        ]);
    }

    function replyContact()
    {
        if (!$this->req->isPost()) {
            echo $this->res->dataApi('400', 'Yêu cầu không hợp lệ', []);
            return;
        }

        $dataPost = $this->req->getFields();
        $id = $dataPost['id'] ?? null;
        $replyContent = $dataPost['reply_content'] ?? '';

        if (empty($id) || empty($replyContent)) {
            echo $this->res->dataApi('400', 'Vui lòng nhập nội dung phản hồi', []);
            return;
        }

        $contact = $this->contactHelpModel->getOneContactHelp($id);
        if (!$contact) {
            echo $this->res->dataApi('400', 'Không tìm thấy tin nhắn', []);
            return;
        }

        // Gửi thư qua SMTP của quản trị viên
        $subject = "Phản hồi liên hệ từ Bloom Chic";
        $body = TemplateHtml::contactReply($contact['firstname'], $contact['question'], $replyContent);

        // 1. Cập nhật Database trước để đánh dấu là đang xử lý hoặc lưu nội dung nháp
        $this->contactHelpModel->updateContactHelp($id, [
            'reply_content' => $replyContent,
            'status' => 1
        ]);

        // 2. Gửi Mail qua SMTP của Admin
        try {
            $sendMail = Services::sendCode($contact['email'], $subject, $body);

            if ($sendMail) {
                echo $this->res->dataApi('200', 'Phản hồi đã được lưu và gửi email thành công!', []);
            } else {
                // Nếu thư bị lỗi nhưng DB đã lưu, vẫn báo lỗi thành công một phần hoặc báo lỗi SMTP
                echo $this->res->dataApi('200', 'Đã lưu phản hồi vào hệ thống, nhưng việc gửi email gặp lỗi (vui lòng kiểm tra lại SMTP).', []);
            }
        } catch (Exception $e) {
            echo $this->res->dataApi('200', 'Đã lưu phản hồi vào hệ thống, nhưng có lỗi phát sinh khi gửi mail.', []);
        }
    }

    function deleteContact($id)
    {
        $delete = $this->contactHelpModel->deleteContactHelp($id);

        if ($delete) {
            echo $this->res->dataApi('200', 'Xoá thành công', []);
        } else {
            echo $this->res->dataApi('400', 'Xoá thất bại', []);
        }
    }
}
