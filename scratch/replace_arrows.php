<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$content = file_get_contents($file);

$needle1 = "</style>";
$css = "
        /* Custom Premium Slider Arrows */
        .ec-rel-slider-wrapper {
            position: relative;
        }
        .ec-rel-slider .slick-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 40px;
            height: 40px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 50%;
            display: flex !important;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            color: #1e293b;
            font-size: 1.2rem;
            padding: 0;
            outline: none;
        }
        .ec-rel-slider .slick-arrow:hover {
            background: #5D3FD3; /* Primary color */
            color: #ffffff;
            border-color: #5D3FD3;
            box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.3);
        }
        .ec-rel-slider .slick-prev {
            left: -20px;
        }
        .ec-rel-slider .slick-next {
            right: -20px;
        }
        /* Mobile adjust */
        @media (max-width: 768px) {
            .ec-rel-slider .slick-prev { left: 5px; }
            .ec-rel-slider .slick-next { right: 5px; }
        }
    </style>";
$content = str_replace($needle1, $css, $content);

$needle2 = "arrows: true,";
$js = "arrows: true,\n                    prevArrow: '<button type=\"button\" class=\"slick-prev custom-arrow\"><i class=\"fi-rr-angle-left\"></i></button>',\n                    nextArrow: '<button type=\"button\" class=\"slick-next custom-arrow\"><i class=\"fi-rr-angle-right\"></i></button>',";
$content = str_replace($needle2, $js, $content);

$needle3 = "jQuery.fn.slick !== 'undefined') {\r\n                $('.ec-rel-slider').slick({";
$js2 = "jQuery.fn.slick !== 'undefined') {\r\n                $('.ec-rel-slider').wrap('<div class=\"ec-rel-slider-wrapper\"></div>');\r\n                $('.ec-rel-slider').slick({";
$content = str_replace($needle3, $js2, $content);

$needle4 = "jQuery.fn.slick !== 'undefined') {\n                $('.ec-rel-slider').slick({";
$js3 = "jQuery.fn.slick !== 'undefined') {\n                $('.ec-rel-slider').wrap('<div class=\"ec-rel-slider-wrapper\"></div>');\n                $('.ec-rel-slider').slick({";
$content = str_replace($needle4, $js3, $content);

file_put_contents($file, $content);
echo "Done";
?>
