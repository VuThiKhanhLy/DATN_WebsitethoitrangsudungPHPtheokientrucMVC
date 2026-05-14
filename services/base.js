// Hàm hiển thị thông báo Toast (Thông báo nhỏ ở góc màn hình)
const showToast = (type, message, timer = 1500) => {
  const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: timer,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.addEventListener('mouseenter', Swal.stopTimer);
      toast.addEventListener('mouseleave', Swal.resumeTimer);
    },
  });

  Toast.fire({
    icon: type,
    title: message,
  });
};

// Hàm hiển thị hộp thoại cảnh báo (SweetAlert2)
const showAlert = (title, type, timer = 3000, text = 'Vui lòng kiểm tra hộp thư đến của bạn để hoàn tất thao tác.', confirmText = 'Đi tới Gmail', confirmUrl = 'https://mail.google.com/', redirectOnClose = true) => {
  Swal.fire({
    title: title,
    text: text,
    icon: type,
    showCancelButton: true,
    confirmButtonColor: '#ea4335',
    cancelButtonColor: '#6c757d',
    confirmButtonText: confirmText,
    cancelButtonText: 'Đóng',
    timer: timer,
    timerProgressBar: true,
  }).then((result) => {
    if (result.isConfirmed) {
      if (confirmUrl.startsWith('http')) {
        window.open(confirmUrl, '_blank');
        window.location.href = 'login';
      } else {
        window.location.href = confirmUrl;
      }
    } else {
      if (redirectOnClose) {
        window.location.href = 'login';
      }
    }
  });
};

// Hàm xác nhận trước khi thực hiện hành động xóa
function handleConfirm(url) {
  Swal.fire({
    title: 'Bạn có chắc chắn muốn xoá không?',
    text: 'Nếu thực hiện xoá bạn sẽ bị xoá vĩnh viễn không thể khôi phục lại hãy suy nghĩ thật kĩ trước khi xoá!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Vâng, tôi xoá',
    cancelButtonText: 'Không, tôi huỷ',
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = url;
    }
  });
}

// Hàm định dạng tiền tệ (VND)
const formatCurrency = (amount) => {
  var formattedAmount = new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND',
  }).format(amount);
  return formattedAmount;
};

// Hàm tính toán giá gốc dựa trên giá đã giảm và tỷ lệ giảm giá
function calculateOriginalPrice(price, discount) {
  if (discount < 0 || discount > 100) {
    return '0đ';
  }

  const originalPrice = price / (1 - discount / 100);
  return new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND',
  }).format(originalPrice);
}

// Hàm render biểu tượng sao đánh giá
const renderStars = (number) => {
  const filledStars = Math.round(number);
  const starArray = [];

  for (let index = 0; index < 5; index++) {
    if (index < filledStars) {
      starArray.push('<i style="color: #ffc73a" class="fas fa-star"></i>');
    } else {
      starArray.push('<i style="color: #ffc73a" class="far fa-star"></i>');
    }
  }
  return starArray.join(' ');
};

// Hàm thực hiện in nội dung file PDF từ chuỗi Base64
function printPDF(base64PDFContent) {
  // Chuyển đổi base64 thành dữ liệu nhị phân
  var binaryPDFContent = atob(base64PDFContent);

  // Chuyển đổi dữ liệu nhị phân thành mảng byte
  var byteNumbers = new Array(binaryPDFContent.length);
  for (var i = 0; i < binaryPDFContent.length; i++) {
    byteNumbers[i] = binaryPDFContent.charCodeAt(i);
  }
  var byteArray = new Uint8Array(byteNumbers);

  // Tạo Blob từ mảng byte
  var blob = new Blob([byteArray], { type: 'application/pdf' });

  // Chuyển đổi Blob thành URL
  var url = URL.createObjectURL(blob);

  // Tạo một iframe ẩn để hiển thị PDF phục vụ việc in
  var iframe = document.createElement('iframe');
  iframe.style.display = 'none';
  iframe.src = url;

  // Thêm iframe vào trang
  document.body.appendChild(iframe);

  // Khi iframe đã sẵn sàng, gọi window.print() để mở hộp thoại in của trình duyệt
  iframe.onload = function () {
    iframe.contentWindow.print();
  };
}
