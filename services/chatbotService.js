/**
 * Dịch vụ Chatbot - Xử lý logic trò chuyện với AI chuyên nghiệp
 */
$(document).ready(function () {
    const chatToggle = $('#chatbot-toggle');
    const chatWindow = $('#chatbot-window');
    const chatClose = $('#chatbot-close');
    const chatMinimize = $('#chatbot-minimize');
    const chatForm = $('#chatbot-form');
    const chatInput = $('#chatbot-input');
    const chatMessages = $('#chatbot-messages');
    const typingIndicator = $('#typing-indicator');
    
    // Hàm hỗ trợ lấy thời gian hiện tại (Định dạng 12h)
    function getCurrentTime() {
        const now = new Date();
        const hours = now.getHours();
        const minutes = now.getMinutes();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        const formattedHours = hours % 12 || 12;
        const formattedMinutes = minutes < 10 ? '0' + minutes : minutes;
        return `${formattedHours}:${formattedMinutes} ${ampm}`;
    }

    // Tải lịch sử trò chuyện từ máy chủ
    function loadChatHistory() {
        $.ajax({
            url: 'chatbot/getHistory',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                // Nếu có tin nhắn (ngoài lời chào ban đầu)
                if (response.status === 'success' && response.data && response.data.length > 1) {
                    // Xóa các tin nhắn mặc định và gợi ý ban đầu
                    chatMessages.find('.chatbot-message').remove();
                    chatMessages.find('.chatbot-suggestions').remove();
                    
                    response.data.forEach(function(msg) {
                        const role = msg.role === 'user' ? 'user' : 'ai';
                        appendMessage(role, msg.message);
                    });
                    
                    setTimeout(() => chatMessages.scrollTop(chatMessages[0].scrollHeight), 100);
                }
            }
        });
    }

    // Tải lịch sử ngay khi trang web khởi chạy
    loadChatHistory();

    // Xử lý Bật/Tắt cửa sổ Chat
    chatToggle.on('click', function () {
        chatWindow.addClass('active');
        chatToggle.fadeOut(300);
        localStorage.setItem('chatbot_open', 'true');
        setTimeout(() => chatInput.focus(), 400);
        chatMessages.scrollTop(chatMessages[0].scrollHeight);
    });

    chatMinimize.on('click', function () {
        chatWindow.removeClass('active');
        localStorage.setItem('chatbot_open', 'false');
        setTimeout(() => chatToggle.fadeIn(300), 100);
    });

    chatClose.on('click', function () {
        chatWindow.removeClass('active');
        localStorage.setItem('chatbot_open', 'false');
        setTimeout(() => chatToggle.fadeIn(300), 100);
    });

    // Xử lý xóa lịch sử trò chuyện
    $('#chatbot-clear').on('click', function () {
        if (confirm('Bạn có chắc chắn muốn xóa toàn bộ lịch sử trò chuyện không?')) {
            $.ajax({
                url: 'chatbot/clear-history',
                method: 'POST',
                success: function (response) {
                    location.reload();
                }
            });
        }
    });

    // Tải lịch sử trò chuyện khi khởi tạo
    function loadHistory() {
        $.ajax({
            url: 'chatbot/get-history',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success' && response.history.length > 0) {
                    // Xóa các tin nhắn cũ (trừ lời chào đầu tiên nếu đã có trong lịch sử)
                    chatMessages.find('.chatbot-message').not('.ai:first').remove();
                    
                    response.history.forEach(msg => {
                        appendMessage(msg.role, msg.message, true);
                    });
                }
            }
        });
    }

    // Tự động mở cửa sổ chat nếu người dùng đã mở ở lần truy cập trước
    if (localStorage.getItem('chatbot_open') === 'true') {
        chatWindow.addClass('active');
        chatToggle.hide();
    }
    loadHistory();

    // Xử lý gửi tin nhắn từ Form
    chatForm.on('submit', function (e) {
        e.preventDefault();
        const message = chatInput.val().trim();
        if (!message) return;

        sendMessage(message);
        chatInput.val('');
    });

    // Xử lý các hành động nhanh (Quick Actions)
    $(document).on('click', '.quick-btn', function () {
        const action = $(this).data('action');
        const text = $(this).text().trim();

        switch (action) {
            case 'track_order':
                appendMessage('user', text);
                showTyping(true);
                setTimeout(() => {
                    showTyping(false);
                    if (window.isLoggedIn) {
                        appendMessage('ai', 'Để tra cứu đơn hàng, bạn vui lòng vào phần <strong>Tài khoản > Đơn hàng</strong> để xem chi tiết nhé! <br><div style="text-align:center; margin-top:10px;"><a href="my-order" style="background: #2563eb; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; display: inline-block; font-weight: 600; font-size: 13px;">Đến trang Đơn hàng</a></div>');
                    } else {
                        appendMessage('ai', 'Vui lòng đăng nhập để xem đơn hàng của bạn nhé! <br><div style="text-align:center; margin-top:10px;"><a href="login" style="background: #2563eb; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; display: inline-block; font-weight: 600; font-size: 13px;">Đăng nhập ngay</a></div>');
                    }
                }, 800);
                break;
            case 'new_products':
                sendMessage('Hiện cửa hàng có những sản phẩm nào mới nhất? Liệt kê chi tiết giúp tôi.');
                break;
            case 'promotions':
                sendMessage('Hiện cửa hàng có những khuyến mãi nào đang hoạt động? Liệt kê chi tiết giúp tôi.');
                break;
            default:
                sendMessage(text);
        }
    });
    
    // Gửi tin nhắn đến máy chủ xử lý AI
    function sendMessage(message) {
        appendMessage('user', message);
        showTyping(true);

        $.ajax({
            url: 'chatbot/send-message',
            method: 'POST',
            data: { message: message },
            dataType: 'json',
            success: function (response) {
                showTyping(false);
                if (response.status === 'success') {
                    appendMessage('ai', response.message);
                } else {
                    appendMessage('ai', response.message || 'Xin lỗi, đã có lỗi xảy ra. Hãy thử lại sau giây lát.');
                }
            },
            error: function () {
                showTyping(false);
                appendMessage('ai', 'Không thể kết nối tới máy chủ. Vui lòng kiểm tra lại kết nối mạng.');
            }
        });
    }

    // Hiển thị tin nhắn lên khung chat (Hỗ trợ render Markdown cơ bản)
    function appendMessage(role, text, silent = false) {
        const time = getCurrentTime();

        // Xử lý định dạng văn bản cho tin nhắn của AI
        if (role === 'ai') {
            // Xử lý in đậm: **nội dung** -> <strong>nội dung</strong>
            text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

            // Xử lý hình ảnh: ![alt](url)
            text = text.replace(/!\[(.*?)\]\((.*?)\)/g, '<img src="$2" alt="$1" class="chatbot-prod-img">');

            // Xử lý liên kết: [tên](url) -> Tạo nút nếu là "Xem chi tiết"
            text = text.replace(/\[(.*?)\]\((.*?)\)/g, (match, p1, p2) => {
                const btnClass = p1.includes('Xem chi tiết') ? 'btn-rich-link' : '';
                return `<a href="${p2}" class="${btnClass}" target="_blank">${p1}</a>`;
            });
        }

        const messageHtml = `
            <div class="chatbot-message ${role}">
                <div class="msg-content">${text.replace(/\n/g, '<br>')}</div>
                <span class="msg-time">${time}</span>
            </div>
        `;
        
        if (typingIndicator.length) {
            typingIndicator.before(messageHtml);
        } else {
             chatMessages.append(messageHtml);
        }
        
        chatMessages.scrollTop(chatMessages[0].scrollHeight);
    }

    // Hiển thị hiệu ứng "Đang nhập tin nhắn..."
    function showTyping(show) {
        if (show && typingIndicator.length) {
            typingIndicator.css('display', 'flex');
            chatMessages.scrollTop(chatMessages[0].scrollHeight);
        } else {
            typingIndicator.hide();
        }
    }
});
