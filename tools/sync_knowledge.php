<?php
/**
 * Công cụ đồng bộ RAG - Chỉ mục hóa dữ liệu website vào cơ sở dữ liệu tri thức (Knowledge Base)
 */
require './app/Bridge.php';
require_once './app/models/KnowledgeBaseModel.php';
require_once './app/models/ProductModel.php';
require_once './app/models/NewsModel.php';

echo "--- Bắt đầu đồng bộ cơ sở dữ liệu tri thức ---\n";

$db = new Database();
$kbModel = new KnowledgeBaseModel();
$apiKey = $config['openai']['apiKeys'][0] ?? '';
$embedModel = "text-embedding-3-small";

// Xóa dữ liệu tri thức cũ (Để thực hiện đồng bộ lại toàn bộ)
echo "Đang xóa dữ liệu tri thức cũ...\n";
$kbModel->clearAll();

/**
 * Hàm lấy Vector nhúng (Embedding) từ OpenAI
 */
function getEmbedding($text, $apiKey, $model = "text-embedding-3-small") {
    $url = "https://api.openai.com/v1/embeddings";
    
    $payload = [
        'model' => $model,
        'input' => $text
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $data = json_decode($response, true);
    curl_close($ch);
    
    return $data['data'][0]['embedding'] ?? null;
}

// Định nghĩa WEB_ROOT cho môi trường CLI (Dùng cho các liên kết)
if (!defined('_WEB_ROOT')) {
    define('_WEB_ROOT', 'http://localhost/ecommerce'); 
}

// 1. Chỉ mục hóa Sản phẩm
echo "Đang xử lý dữ liệu Sản phẩm...\n";
$productModel = new ProductModel();
$products = $productModel->getAllProduct();
if ($products) {
    foreach ($products as $p) {
        $price = number_format((float)$p['price'], 0, ',', '.') . "đ";
        $pUrl = _WEB_ROOT . "/product/" . $p['slug'] . "-" . $p['id'];
        $imgUrl = _WEB_ROOT . "/" . $p['thumb'];

        $content = "Sản phẩm: {$p['title']}. Giá: {$price}. Mô tả: {$p['description']}. Danh mục: {$p['cate_id']}.";
        $metadata = [
            'type' => 'product',
            'id' => $p['id'],
            'title' => $p['title'],
            'price' => $price,
            'image_url' => $imgUrl,
            'product_url' => $pUrl
        ];
        
        $embedding = getEmbedding($content, $apiKey, $embedModel);
        $kbModel->addKnowledge($content, $metadata, $embedding);
        echo " + Đã thêm sản phẩm: {$p['title']} ({$price})\n";
        usleep(100000); // Độ trễ nhỏ để tránh vượt quá giới hạn API (Rate limit)
    }
}

// 2. Chỉ mục hóa Tin tức/Bài viết
echo "Đang xử lý dữ liệu Tin tức...\n";
$newsModel = new NewsModel();
$news = $newsModel->getAllNews();
if ($news) {
    foreach ($news as $n) {
        $content = "Tin tức/Bài viết: {$n['title']}. Nội dung: " . strip_tags($n['content']);
        $metadata = [
            'type' => 'news',
            'id' => $n['id'],
            'title' => $n['title'],
            'url' => 'news-detail/' . $n['slug']
        ];
        
        $embedding = getEmbedding($content, $apiKey, $embedModel);
        $kbModel->addKnowledge($content, $metadata, $embedding);
        echo " + Đã thêm tin tức: {$n['title']}\n";
        usleep(100000);
    }
}

// 3. Chỉ mục hóa các tệp tri thức (Chính sách cửa hàng)
echo "Đang xử lý các tệp chính sách...\n";
$files = glob('./knowledge/*.txt');
foreach ($files as $file) {
    $title = basename($file);
    $content = file_get_contents($file);
    $metadata = [
        'type' => 'policy',
        'title' => $title,
        'file' => $file
    ];
    
    $embedding = getEmbedding($content, $apiKey, $embedModel);
    $kbModel->addKnowledge($content, $metadata, $embedding);
    echo " + Đã thêm chính sách: {$title}\n";
    usleep(100000);
}

// 4. Chỉ mục hóa Đánh giá khách hàng
echo "Đang xử lý dữ liệu Đánh giá khách hàng...\n";
$sql = "SELECT r.*, p.title as prod_title FROM ratings r JOIN product p ON r.prod_id = p.id WHERE r.status = 1";
$ratings = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
if ($ratings) {
    foreach ($ratings as $r) {
        $content = "Đánh giá của khách hàng về sản phẩm {$r['prod_title']}: {$r['star']} sao. Nội dung: {$r['comment']}";
        $metadata = [
            'type' => 'rating',
            'id' => $r['id'],
            'prod_id' => $r['prod_id']
        ];
        
        $embedding = getEmbedding($content, $apiKey, $embedModel);
        $kbModel->addKnowledge($content, $metadata, $embedding);
        echo " + Đã thêm đánh giá cho: {$r['prod_title']}\n";
        usleep(100000);
    }
}

echo "--- Hoàn tất đồng bộ dữ liệu tri thức ---\n";
