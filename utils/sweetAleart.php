<?php
/**
 * Trait SweetAlert cung cấp các hàm hiển thị thông báo đồ họa (Toast, Alert) 
 * bằng thư viện SweetAlert2 cho phía Server-side PHP.
 */
trait SweetAlert
{
    // Hiển thị thông báo Toast tự động đóng
    function Toast($type, $message, $condition = '', $duration = 2500)
    {
        echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: ' . $duration . ', 
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener("mouseenter", Swal.stopTimer);
                toast.addEventListener("mouseleave", Swal.resumeTimer);
            },
            didClose: () => {
                ' . (!empty($condition) ? 'window.location.href = "' . $condition . '";' : '') . '
            }
        });

        Toast.fire({
            icon: "' . $type . '",
            title: "' . $message . '",
        });
    })
    </script>';
    }


    // Hiển thị hộp thoại thông báo Alert có nút xác nhận
    function Alert($title, $icon, $condition = '', $duration = 3000, $text = 'Vui lòng thực hiện thao tác tiếp theo.', $confirmButtonText = 'Đóng')
    {
        echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: "' . $title . '",
            text: "' . $text . '",
            icon: "' . $icon . '",
            timer: ' . $duration . ',
            showConfirmButton: true,
            confirmButtonText: "' . $confirmButtonText . '",
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener("mouseenter", Swal.stopTimer);
                toast.addEventListener("mouseleave", Swal.resumeTimer);
            },
            didClose: () => {
                ' . (!empty($condition) ? 'window.location.href = "' . $condition . '";' : '') . '
            }
        }).then((result) => {
            if (result.isConfirmed) {
                ' . (!empty($condition) ? 'window.location.href = "' . $condition . '";' : '') . '
            }
        });
    })
    </script>';
    }

    // Hiển thị thông báo Toast từ dữ liệu được lưu trong Session
    function ToastSession($message, $type)
    {
        if (
            isset($message) && isset($type) &&
            !empty($message) && !empty($type)
        ) {
            echo '<script>
            document.addEventListener("DOMContentLoaded", function() {
            const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000, 
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener("mouseenter", Swal.stopTimer);
                toast.addEventListener("mouseleave", Swal.resumeTimer);
                }
            });

                Toast.fire({
                    icon: "' . $type . '",
                    title: "' . $message . '",
                });
            })
            </script>';
            Session::unsetSession('toastMessage');
            Session::unsetSession('toastType');
        }
    }

    // Hiển thị hộp thoại xác nhận trước khi thực hiện hành động (như xóa dữ liệu)
    function handleConfirm($url)
    {
        echo '
            <script>
                Swal.fire({
                    title: "Bạn có chắc chắn muốn xoá không?",
                    text: "Nếu bạn thực hiện xoá sẽ không thể khôi phục lại!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Vâng, tôi xoá",
                    cancelButtonText: "Không, tôi huỷ"
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.location.href = "' . $url . '";
                    }
                });
            </script>
    ';
    }

    // Hiển thị thông báo yêu cầu xác nhận email (với nút chuyển hướng đến Gmail)
    function AlertGmailConfirmation($title, $icon, $redirectUrl = 'login')
    {
        echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "' . $title . '",
                text: "Hệ thống đã gửi một liên kết xác nhận. Vui lòng kiểm tra hộp thư đến của bạn.",
                icon: "' . $icon . '",
                showCancelButton: true,
                confirmButtonColor: "#ea4335",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Đi tới Gmail",
                cancelButtonText: "Đóng",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open("https://mail.google.com/", "_blank");
                    window.location.href = "' . $redirectUrl . '";
                } else {
                    window.location.href = "' . $redirectUrl . '";
                }
            });
        });
        </script>';
    }
}
