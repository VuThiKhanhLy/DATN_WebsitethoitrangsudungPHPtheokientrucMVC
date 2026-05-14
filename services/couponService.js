/**
 * Coupon Service
 * Handlers for coupon page interactions
 */

const CouponService = {
    init() {
        console.log('Coupon Service Initialized');
        this.bindEvents();
    },

    bindEvents() {
        const _this = this;
        
        // Copy coupon code on click
        $(document).on('click', '.coupon-code-box', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const code = $btn.data('code');
            
            if (code) {
                _this.copyToClipboard(code, $btn);
            }
        });
    },

    /**
     * Copy text to clipboard and provide feedback
     */
    copyToClipboard(text, $element) {
        const originalHtml = $element.html();
        
        navigator.clipboard.writeText(text).then(() => {
            // Visual feedback
            $element.addClass('copied').html('<i class="fi-rr-check"></i> Đã chép!');
            
            if (typeof showToast === 'function') {
                showToast('success', 'Đã sao chép mã giảm giá: ' + text);
            }
            
            // Reset after 2 seconds
            setTimeout(() => {
                $element.removeClass('copied').html(originalHtml);
            }, 2000);
            
        }).catch(err => {
            console.error('Could not copy text: ', err);
            if (typeof showToast === 'function') {
                showToast('error', 'Không thể sao chép mã.');
            }
        });
    }
};

$(document).ready(() => {
    CouponService.init();
});
