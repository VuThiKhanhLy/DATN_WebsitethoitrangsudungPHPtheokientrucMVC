<style>
    /* ============================================================
       PREMIUM 404 PAGE - Modern Abstract Design
       ============================================================ */
    :root {
        --primary-404: #5D3FD3;
        --secondary-404: #8B5CF6;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --bg-white: #ffffff;
    }

    .error-404-container {
        height: 100vh;
        width: 100vw;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at 10% 20%, rgba(93, 63, 211, 0.05) 0%, rgba(255, 255, 255, 1) 90%);
        overflow: hidden;
        position: relative;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* Abstract background elements */
    .blob {
        position: absolute;
        width: 500px;
        height: 500px;
        background: linear-gradient(135deg, rgba(93, 63, 211, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
        filter: blur(80px);
        border-radius: 50%;
        z-index: 1;
    }
    .blob-1 { top: -200px; right: -100px; }
    .blob-2 { bottom: -150px; left: -100px; }

    .content-wrapper {
        text-align: center;
        z-index: 10;
        max-width: 600px;
        padding: 2rem;
        animation: fadeInUp 0.8s ease-out;
    }

    .error-code {
        font-size: 10rem;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, var(--primary-404) 0%, var(--secondary-404) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.05em;
    }

    .error-title {
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 1.25rem;
        letter-spacing: -0.025em;
    }

    .error-desc {
        font-size: 1.125rem;
        color: var(--text-muted);
        line-height: 1.7;
        margin-bottom: 2.5rem;
    }

    .btn-return-home {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 2.25rem;
        background-color: var(--primary-404);
        color: #ffffff !important;
        font-weight: 700;
        font-size: 1rem;
        border-radius: 14px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.3);
    }

    .btn-return-home:hover {
        background-color: var(--secondary-404);
        transform: translateY(-2px);
        box-shadow: 0 20px 25px -5px rgba(93, 63, 211, 0.4);
    }

    .btn-return-home i {
        font-size: 1.25rem;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Mobile adjustments */
    @media (max-width: 768px) {
        .error-code { font-size: 7rem; }
        .error-title { font-size: 1.75rem; }
        .error-desc { font-size: 1rem; }
    }
</style>

<div class="error-404-container">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    
    <div class="content-wrapper">
        <div class="error-code">404</div>
        <h1 class="error-title">Không tìm thấy trang này.</h1>
        <p class="error-desc">
            Lorem Ipsum chỉ đơn giản là văn bản giả của ngành in ấn và sắp chữ. Lorem Ipsum có là hình nộm tiêu chuẩn của ngành.
        </p>
        <a href="home" class="btn-return-home">
            <i class="fas fa-home"></i>
            Quay lại trang chủ
        </a>
    </div>
</div>
