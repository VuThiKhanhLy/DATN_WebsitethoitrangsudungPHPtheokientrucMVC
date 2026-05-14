// ratings

const itemCommentHtml = (item) => {
  let replyHtml = '';
  if (item.reply) {
    const replyDate = item.reply_at ? new Date(item.reply_at).toLocaleDateString('vi-VN') : '';
    replyHtml = `
      <div class="ec-t-review-reply">
          <div class="ec-t-review-reply-header">
              <span class="ec-t-review-reply-badge">Admin</span>
              <span class="ec-t-review-reply-name">Bloom Chic Store</span>
              <span class="ec-t-review-reply-date">${replyDate}</span>
          </div>
          <p class="ec-t-review-reply-content">${item.reply}</p>
      </div>
    `;
  }

  let mediaHtml = '';
  if (item.images) {
    try {
      const images = JSON.parse(item.images);
      if (Array.isArray(images) && images.length > 0) {
        mediaHtml += '<div class="ec-t-review-media mt-3 d-flex flex-wrap gap-2">';
        images.forEach(img => {
          mediaHtml += `<div class="review-img-box" style="width: 80px; height: 80px; border-radius: 8px; overflow: hidden; border: 1px solid #f0f0f0; cursor: zoom-in;">
                          <a href="${img}" target="_blank"><img src="${img}" style="width: 100%; height: 100%; object-fit: cover;"></a>
                        </div>`;
        });
        mediaHtml += '</div>';
      }
    } catch (e) { console.error("Error parsing images:", e); }
  }

  if (item.videos) {
    try {
      const videos = JSON.parse(item.videos);
      if (Array.isArray(videos) && videos.length > 0) {
        mediaHtml += '<div class="ec-t-review-media mt-3 d-flex flex-wrap gap-2">';
        videos.forEach(vid => {
          mediaHtml += `<div class="review-vid-box" style="width: 160px; height: 90px; border-radius: 8px; overflow: hidden; border: 1px solid #f0f0f0; background: #000;">
                          <video src="${vid}" controls style="width: 100%; height: 100%; object-fit: cover;"></video>
                        </div>`;
        });
        mediaHtml += '</div>';
      }
    } catch (e) { console.error("Error parsing videos:", e); }
  }

  return `
    <div class="ec-t-review-item">
        <div class="ec-t-review-avtar">
            <img src="${item.avatar}" alt="${item.fullname}" />
        </div>
        <div class="ec-t-review-content">
            <div class="ec-t-review-top">
                <div class="ec-t-review-name">${item.fullname}</div>
                <div class="ec-t-review-rating">
                    ${renderStars(item.star)}
                </div>
            </div>
            <div class="ec-t-review-bottom">
                <p>“${item.comment}”</p>
                ${mediaHtml}
            </div>
            ${replyHtml}
        </div>
    </div>
  `;
};

const addRatingProd = async () => {
  try {
    const formData = new FormData($('#formRatings').get(0));
    const response = await fetch(`add-product-rating`, {
      method: 'POST',
      body: formData,
    });

    if (response.ok) {
      const data = await response.json();

      if (data.code == 400) {
        showToast('error', data.message);
      }

      if (data.code == 200) {
        showToast('success', data.message);

        // Reset form and stars UI
        $('#formRatings')[0].reset();
        $('#currentRating').val('');
        $('.rating-wrapper .star').removeClass('selected');

        // Reload page after success to update all statistics (total count, average rating)
        setTimeout(() => {
          window.location.reload();
        }, 1500);
      }

      getDataRatingProd();
      return;
    } else {
      throw new Error('Request failed');
    }
  } catch (error) {
    console.log(error);
  }
};

const getDataRatingProd = async () => {
  const currentURL = window.location.href.split('?')[0];
  const match = currentURL.match(/-(\d+)$/);
  if (match) {
    //lấy ra id
    const id = match[1];
    try {
      const response = await fetch('product-rating/' + id);

      if (response.ok) {
        const data = await response.json();
        if (data.code == 200) {
          updateHtmlRatingProd(data.data);
        }
      }
    } catch (error) {
      console.log(error);
    }
  }
};
getDataRatingProd();

const notCommentHtml = () =>
  `<div class="not-comment">
          <small>Chưa có đánh giá.</small>
   </div>`;

const updateHtmlRatingProd = (data) => {
  var $commentList = $('#comment-list');
  $commentList.empty();
  if (data.length > 0) {
    data.forEach(function (item) {
      $commentList.append(itemCommentHtml(item));
    });
  } else {
    $commentList.append(notCommentHtml());
  }
};
