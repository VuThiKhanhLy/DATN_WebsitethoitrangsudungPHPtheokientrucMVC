<?php
class Withdraw extends Controller
{
    use SweetAlert;
    private $req;
    private $res;
    private $walletModel;

    public function __construct()
    {
        $this->req = new Request;
        $this->res = new Response;
        $this->walletModel = $this->model('WalletModel');
    }

    public function Default()
    {
        if (!$this->req->isPost()) {
            $toastMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            $this->ToastSession($toastMessage, $toastType);
        }

        $requests = $this->walletModel->getWithdrawRequests();

        $this->view('layoutServer', [
            'active' => 'withdraw',
            'pages' => 'withdraw/list',
            'title' => 'Quản lý Rút Tiền',
            'requests' => $requests
        ]);
    }

    public function approve($id)
    {
        $request = $this->walletModel->getOneWithdrawRequest($id);
        if ($request && $request['status'] == 'pending') {
            $currentBalance = $this->walletModel->getBalance($request['user_id']);
            if ($currentBalance < $request['amount']) {
                $this->walletModel->updateWithdrawRequestStatus($id, 'rejected');
                return $this->res->setToastSession('error', 'Tài khoản khách đã tiêu tiền, số dư không đủ. Đã tự động Từ chối.', 'admin/withdraw');
            }
            
            // Chỉ trừ tiền khi Admin bấm Duyệt
            $deduct = $this->walletModel->updateBalance($request['user_id'], $request['amount'], 'out', 'Rút tiền về ngân hàng (Yêu cầu #' . $id . ')');
            
            if ($deduct) {
                $this->walletModel->updateWithdrawRequestStatus($id, 'approved');
                return $this->res->setToastSession('success', 'Đã xác nhận yêu cầu và trừ tiền trong ví người dùng', 'admin/withdraw');
            }
        }
        return $this->res->setToastSession('error', 'Yêu cầu không hợp lệ hoặc số dư người dùng hiện tại không đủ', 'admin/withdraw');
    }

    public function reject($id)
    {
        $request = $this->walletModel->getOneWithdrawRequest($id);
        if ($request && $request['status'] == 'pending') {
            // Chỉ cần đổi trạng thái thành Từ chối (vì tiền chưa bị trừ)
            $this->walletModel->updateWithdrawRequestStatus($id, 'rejected');
            return $this->res->setToastSession('success', 'Đã từ chối yêu cầu rút tiền', 'admin/withdraw');
        }
        return $this->res->setToastSession('error', 'Yêu cầu không hợp lệ hoặc đã được xử lý', 'admin/withdraw');
    }
}
