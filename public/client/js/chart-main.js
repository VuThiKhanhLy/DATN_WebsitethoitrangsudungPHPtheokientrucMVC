(function($) {
    "use strict";

    // Lấy đối tượng canvas để vẽ biểu đồ tăng trưởng
    var ctx = document.getElementById("growthChart").getContext('2d');

    var myChart = new Chart(ctx, {
        type: 'line', // Loại biểu đồ dạng đường
        data: {
            labels: ["Jan 21", "Feb 21", "Mar 21", "Apr 21", "May 21", "Jun 21", "Jul 21", "Aug 21", "Sep 12", "Oct 21"],
            datasets: [{
                label: 'Tải lên', // Tên chuỗi dữ liệu
                data: [2, 50, 45, 65, 63, 56, 50, 35, 28, 45], // Mảng giá trị dữ liệu
                fill: false,
                borderColor: '#2196f3', // Màu đường kẻ
                backgroundColor: '#2196f3', // Màu các điểm nút
                borderWidth: 1 // Độ dày đường kẻ
            },
            {
                label: 'Thu nhập',
                data: [20, 58, 32, 78, 56, 89, 87, 96, 92, 100],
                fill: false,
                borderColor: '#ff6191',
                backgroundColor: '#ff6191',
                borderWidth: 1
            },
            {
                label: 'Doanh số',
                data: [20, 25, 10, 35, 45, 32, 78, 56, 89, 87],
                fill: false,
                borderColor: '#33317d',
                backgroundColor: '#33317d',
                borderWidth: 1
            },
            {
                label: 'Trả hàng',
                data: [2, 7, 4, 10, 5, 3, 2, 8, 3, 4],
                fill: false,
                borderColor: '#f79165',
                backgroundColor: '#f79165',
                borderWidth: 1
            }]
        },
        options: {
          responsive: true, // Tự động co giãn theo kích thước màn hình
          maintainAspectRatio: false, // Không duy trì tỷ lệ khung hình cố định để lấp đầy container
        }
    });

})(jQuery);