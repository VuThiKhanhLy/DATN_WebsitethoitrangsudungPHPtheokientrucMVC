// ============================================================
// Statistical Service - Premium Dashboard Charts
// ============================================================

try {
  fetch('admin/statistical/amountStatistical')
    .then(function (response) {
      return response.json();
    })
    .then(function (data) {
      if (data.code == 200) {
        createChartAmount(data.data);
        createChartOrderTotal();
      }
    });
} catch (error) {
  console.log(error);
}

let dataAmount = [];
let dataTotalOrder = [];

function createChartAmount(dataQW) {
  // Initialize a fixed 12-month array (Jan-Dec)
  const monthlyData = Array(12).fill(0);
  const categories = [
    'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 
    'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 
    'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'
  ];

  // Map database results (indexed 1-12) to the array (indexed 0-11)
  dataQW.forEach((item) => {
    const monthIndex = Number(item.order_month) - 1;
    if (monthIndex >= 0 && monthIndex < 12) {
      monthlyData[monthIndex] = Number(item.total_amount);
    }
  });

  let options = {
    series: [
      {
        name: 'Doanh thu',
        data: monthlyData,
      },
    ],
    chart: {
      height: 360,
      type: 'area',
      fontFamily: 'Inter, sans-serif',
      dropShadow: {
        enabled: true,
        top: 8,
        left: 0,
        blur: 6,
        color: '#0da487',
        opacity: 0.15,
      },
      toolbar: {
        show: true,
      },
      zoom: {
        enabled: true,
      },
    },
    markers: {
      strokeWidth: 3,
      strokeColors: '#ffffff',
      colors: ['#0da487'],
      hover: {
        size: 8,
      },
    },
    dataLabels: {
      enabled: false,
    },
    stroke: {
      curve: 'smooth',
      lineCap: 'round',
      width: 3,
    },
    legend: {
      show: false,
    },
    colors: ['#0da487'],
    fill: {
      type: 'gradient',
      gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.45,
        opacityTo: 0.05,
        stops: [0, 90, 100],
        colorStops: [
          {
            offset: 0,
            color: '#0da487',
            opacity: 0.4,
          },
          {
            offset: 100,
            color: '#06d6a0',
            opacity: 0.05,
          },
        ],
      },
    },
    grid: {
      borderColor: '#e4e9f0',
      strokeDashArray: 4,
      xaxis: {
        lines: {
          show: false,
        },
      },
      yaxis: {
        lines: {
          show: true,
        },
      },
      padding: {
        right: 10,
        bottom: 0,
        left: 15,
      },
    },
    responsive: [
      {
        breakpoint: 1200,
        options: {
          chart: {
            height: 300,
          },
        },
      },
      {
        breakpoint: 767,
        options: {
          chart: {
            height: 220,
          },
        },
      },
    ],
    yaxis: {
      labels: {
        formatter: function (value) {
          return formatCurrency(value);
        },
        style: {
          colors: '#7b8794',
          fontSize: '12px',
          fontWeight: 500,
        },
      },
    },
    xaxis: {
      categories: categories,
      axisBorder: {
        show: false,
      },
      axisTicks: {
        show: false,
      },
      labels: {
        rotate: 0,
        rotateAlways: false,
        style: {
          colors: '#7b8794',
          fontSize: '11px',
          fontWeight: 500,
        },
      },
    },
    tooltip: {
      theme: 'light',
      style: {
        fontSize: '13px',
        fontFamily: 'Inter, sans-serif',
      },
      y: {
        formatter: function (value) {
          return formatCurrency(value);
        },
      },
    },
  };

  const reportChart = document.querySelector('#report-chart');
  if (reportChart) {
    var chart = new ApexCharts(reportChart, options);
    chart.render();
  }
}

function createChartOrderTotal() {
  let options = {
    series: [
      {
        name: 'Lượt bán',
        data: dataTotalOrder,
      },
    ],
    chart: {
      height: 320,
      fontFamily: 'Inter, sans-serif',
      toolbar: {
        show: true,
      },
      zoom: {
        enabled: true,
      },
    },
    legend: {
      show: false,
    },
    colors: ['#0da487', '#2483e2'],
    markers: {
      size: 1,
    },
    yaxis: {
      labels: {
        formatter: function (value) {
          return parseInt(value);
        },
      },
    },
    xaxis: {
      categories: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
      labels: {
        show: true,
      },
    },
    responsive: [
      {
        breakpoint: 1400,
        options: { chart: { height: 300 } },
      },
      {
        breakpoint: 992,
        options: { chart: { height: 210, width: '100%', offsetX: 0 } },
      },
      {
        breakpoint: 578,
        options: { chart: { height: 200, width: '105%', offsetX: -20, offsetY: 10 } },
      },
    ],
  };

  const earningChart = document.querySelector('#earning-chart');
  if (earningChart) {
    var chart2 = new ApexCharts(earningChart, options);
    chart2.render();
  }
}

// ============================================================
// Product Category Donut Chart
// ============================================================
try {
  fetch('admin/statistical/getProdForCateChart')
    .then(function (response) {
      return response.json();
    })
    .then(function (data) {
      if (data.code == 200) {
        createChartProductCate(data.data);
      }
    });
} catch (error) {
  console.log(error);
}

function createChartProductCate(data) {
  const series = [];
  const labels = [];
  data.forEach((dataProdCate) => {
    labels.push(dataProdCate.name);
    series.push(Number(dataProdCate.product_count));
  });

  let options = {
    chart: {
      height: 400,
      type: 'donut',
      fontFamily: 'Inter, sans-serif',
    },
    dataLabels: {
      enabled: true,
      style: {
        fontSize: '13px',
        fontWeight: 600,
        colors: ['#fff'],
      },
      dropShadow: {
        enabled: false,
      },
    },
    legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      show: true,
      fontSize: '13px',
      fontWeight: 500,
      labels: {
        colors: '#7b8794',
      },
      markers: {
        width: 10,
        height: 10,
        radius: 3,
      },
      itemMargin: {
        horizontal: 12,
        vertical: 6,
      },
    },
    plotOptions: {
      pie: {
        donut: {
          size: '60%',
          labels: {
            show: true,
            name: {
              show: true,
              fontSize: '14px',
              fontWeight: 600,
              color: '#1a2332',
            },
            value: {
              show: true,
              fontSize: '22px',
              fontWeight: 700,
              color: '#1a2332',
            },
            total: {
              show: true,
              label: 'Tổng SP',
              fontSize: '13px',
              fontWeight: 500,
              color: '#7b8794',
            },
          },
        },
      },
    },
    colors: [
      '#4361ee', '#0da487', '#f7b731', '#ef476f', '#7c3aed', 
      '#f97316', '#06b6d4', '#ec4899', '#84cc16', '#3b82f6', 
      '#10b981', '#facc15', '#f43f5e', '#8b5cf6', '#d946ef', 
      '#14b8a6', '#fb923c', '#2dd4bf', '#a855f7', '#fb7185', 
      '#22c55e', '#6366f1', '#eab308', '#d97706'
    ],
    stroke: {
      width: 3,
      colors: ['#ffffff'],
    },
    series,
    labels,
    responsive: [
      {
        breakpoint: 480,
        options: {
          chart: {
            width: 280,
          },
          legend: {
            position: 'bottom',
          },
        },
      },
    ],
  };

  const productCate = document.querySelector('#productCate');
  if (productCate) {
    var chart3 = new ApexCharts(productCate, options);
    chart3.render();
  }
}

// ============================================================
// Radar Chart - User Traffic by Day
// ============================================================
try {
  fetch('admin/statistical/visitorStatistical')
    .then(response => response.json())
    .then(data => {
      if (data.code == 200) {
        initVisitorRadarChart(data.data);
      }
    });
} catch (error) {
  console.log(error);
}

function initVisitorRadarChart(visitorData) {
  // Map data to days of the week for display
  const counts = visitorData.map(item => Number(item.count));
  const labels = visitorData.map(item => {
    // Translate day names to Vietnamese
    const dayMap = {
      'Sunday': 'Chủ nhật',
      'Monday': 'Thứ hai',
      'Tuesday': 'Thứ ba',
      'Wednesday': 'Thứ tư',
      'Thursday': 'Thứ năm',
      'Friday': 'Thứ sáu',
      'Saturday': 'Thứ bảy'
    };
    return dayMap[item.day] || item.day;
  });

  var options = {
    chart: {
      height: 400,
      type: 'radar',
      fontFamily: 'Inter, sans-serif',
      dropShadow: {
        enabled: true,
        blur: 4,
        left: 1,
        top: 1,
        opacity: 0.1,
      },
    },
    series: [
      {
        name: 'Lượng truy cập',
        data: counts,
      },
    ],
    labels: labels,
    plotOptions: {
      radar: {
        size: 140,
        polygons: {
          strokeColors: '#e4e9f0',
          strokeWidth: 1,
          fill: {
            colors: ['#f8fafb', '#ffffff'],
          },
        },
      },
    },
    colors: ['#4361ee'],
    fill: {
      opacity: 0.25,
    },
    markers: {
      size: 5,
      colors: ['#fff'],
      strokeColors: '#4361ee',
      strokeWidth: 2,
      hover: {
        size: 8,
      },
    },
    tooltip: {
      theme: 'light',
      style: {
        fontSize: '13px',
        fontFamily: 'Inter, sans-serif',
      },
      y: {
        formatter: function (val) {
          return val + ' lượt';
        },
      },
    },
    yaxis: {
      tickAmount: 7,
      labels: {
        formatter: function (val, i) {
          if (i % 2 === 0) {
            return val;
          } else {
            return '';
          }
        },
        style: {
          colors: '#7b8794',
          fontSize: '11px',
        },
      },
    },
  };

  const chartElement = document.querySelector('#apex-radar-polygon-fill');
  if (chartElement) {
    var chart = new ApexCharts(chartElement, options);
    chart.render();
  }
}
