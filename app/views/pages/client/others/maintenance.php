<style>
    /* ============================================================
       PREMIUM MAINTENANCE PAGE - Sleek Modern Design
       ============================================================ */
    :root {
        --primary-maint: #5D3FD3;
        --secondary-maint: #4b2cb5;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --bg-light: #f8fafc;
    }

    .maintenance-container {
        height: 100vh;
        width: 100vw;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--bg-light);
        position: relative;
        overflow: hidden;
        font-family: 'Inter', sans-serif;
    }

    /* Modern Mesh Gradient Background */
    .mesh-gradient {
        position: absolute;
        width: 100%;
        height: 100%;
        background-color: #f8fafc;
        background-image: 
            radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
            radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
            radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
        opacity: 0.05;
        z-index: 1;
    }

    .maint-content {
        position: relative;
        z-index: 10;
        text-align: center;
        max-width: 650px;
        padding: 3rem;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 30px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        animation: scaleIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .maint-icon-wrapper {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--primary-maint) 0%, var(--secondary-maint) 100%);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2.5rem;
        box-shadow: 0 15px 30px -5px rgba(93, 63, 211, 0.4);
        transform: rotate(-10deg);
    }

    .maint-icon-wrapper i {
        font-size: 3rem;
        color: white;
    }

    .maint-title {
        font-size: 2.75rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 1rem;
        letter-spacing: -0.03em;
    }

    .maint-subtitle {
        font-size: 1.125rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 2.5rem;
    }

    .progress-bar-container {
        width: 100%;
        height: 8px;
        background: #e2e8f0;
        border-radius: 10px;
        margin-bottom: 2.5rem;
        overflow: hidden;
    }

    .progress-bar-fill {
        width: 65%;
        height: 100%;
        background: linear-gradient(90deg, var(--primary-maint), var(--secondary-maint));
        border-radius: 10px;
        position: relative;
        animation: progressAnim 2s ease-in-out infinite;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
    }

    .social-btn {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: white;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        transition: all 0.3s;
        border: 1px solid #e2e8f0;
    }

    .social-btn:hover {
        background: var(--primary-maint);
        color: white;
        transform: translateY(-3px);
        border-color: var(--primary-maint);
    }

    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    @keyframes progressAnim {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(150%); }
    }

    @media (max-width: 640px) {
        .maint-content { margin: 1rem; padding: 2rem; }
        .maint-title { font-size: 2rem; }
    }
</style>

<div class="maintenance-container">
    <div class="mesh-gradient"></div>
    
    <div class="maint-content">
        <div class="maint-icon-wrapper">
            <i class="fas fa-tools"></i>
        </div>
        
        <h1 class="maint-title">Hệ thống đang bảo trì</h1>
        <p class="maint-subtitle">
            Chúng tôi đang nâng cấp hệ thống để mang lại trải nghiệm tốt nhất cho bạn. 
            Vui lòng quay lại sau ít phút. Cảm ơn sự kiên nhẫn của bạn!
        </p>
        
        <div class="progress-bar-container">
            <div class="progress-bar-fill"></div>
        </div>
        
        <div class="social-links">
            <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
        </div>
    </div>
</div>
