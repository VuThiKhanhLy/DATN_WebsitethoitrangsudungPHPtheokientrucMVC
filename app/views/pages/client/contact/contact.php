   <!-- Ec Contact Us page -->
   <section class="ec-page-content section-space-p">
       <div class="container">
           <div class="row">
               <div class="ec-common-wrapper">
                   <div class="ec-contact-leftside">
                       <div class="ec-contact-container">
                           <div class="ec-contact-form">
                               <form method="post" action="contact/addContact" novalidate>
                                   <span class="ec-contact-wrap">
                                       <label>Tên*</label>
                                       <input type="text" name="firstname" required />
                                       <span class="error-msg"></span>
                                   </span>
                                   <span class="ec-contact-wrap">
                                       <label>Họ và tên đệm*</label>
                                       <input type="text" name="lastname" required />
                                       <span class="error-msg"></span>
                                   </span>
                                   <span class="ec-contact-wrap">
                                       <label>Địa chỉ email*</label>
                                       <input type="email" name="email" required />
                                       <span class="error-msg"></span>
                                   </span>
                                   <span class="ec-contact-wrap">
                                       <label>Số điện thoại*</label>
                                       <input type="text" name="phone" required />
                                       <span class="error-msg"></span>
                                   </span>
                                   <span class="ec-contact-wrap">
                                       <label>Nhận xét/Câu hỏi*</label>
                                       <textarea name="question" placeholder="Để lại lời nhắn ở đây.." required></textarea>
                                       <span class="error-msg"></span>
                                   </span>

                                   <span class="ec-contact-wrap ec-contact-btn">
                                       <button class="btn btn-primary" type="submit">Gửi ngay</button>
                                   </span>
                               </form>
                           </div>
                       </div>
                   </div>
                   <div class="ec-contact-rightside">
                       <div class="ec_contact_map">
                           <div class="ec_map_canvas">
                            <iframe src="https://maps.google.com/maps?q=AEON+Mall+H%C3%A0+%C4%90%C3%B4ng,+D%C6%B0%C6%A1ng+N%E1%BB%99i,+H%C3%A0+%C4%90%C3%B4ng,+H%C3%A0+N%E1%BB%99i&z=16&output=embed" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                               <a href="https://sites.google.com/view/maps-api-v2/mapv2"></a>
                           </div>
                       </div>
                       <div class="ec_contact_info">
                           <h1 class="ec_contact_info_head">Liên hệ với chúng tôi</h1>
                           <ul class="align-items-center">
                               <li class="ec-contact-item"><i class="ecicon eci-map-marker" aria-hidden="true"></i><span>Địa chỉ :</span><?= $dataStoreCustom['address'] ?? '' ?></li>
                               <li class="ec-contact-item align-items-center"><i class="ecicon eci-phone" aria-hidden="true"></i><span>Số điện thoại :</span><a href="tel:<?= $dataStoreCustom['phone'] ?? '' ?>"><?= $dataStoreCustom['phone'] ?? '' ?></a></li>
                               <li class="ec-contact-item align-items-center"><i class="ecicon eci-envelope" aria-hidden="true"></i><span>Email :</span><a href="mailto:<?= $dataStoreCustom['email'] ?? '' ?>"><?= $dataStoreCustom['email'] ?? '' ?></a></li>
                           </ul>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </section>

   <script>
   document.addEventListener('DOMContentLoaded', function() {
       const form = document.querySelector('.ec-contact-form form');
       const fields = form.querySelectorAll('.ec-contact-wrap input[required], .ec-contact-wrap textarea[required]');

       function getErrorMessage(input) {
           const label = input.closest('.ec-contact-wrap').querySelector('label').textContent.replace('*', '').trim();
           return 'Vui lòng nhập ' + label.toLowerCase();
       }

       fields.forEach(field => {
           const wrapper = field.closest('.ec-contact-wrap');
           const errorSpan = wrapper.querySelector('.error-msg');

           field.addEventListener('blur', function() {
               if (this.value.trim() === '') {
                   wrapper.classList.add('invalid');
                   errorSpan.textContent = getErrorMessage(this);
               }
           });

           field.addEventListener('input', function() {
               if (this.value.trim() !== '') {
                   wrapper.classList.remove('invalid');
               }
           });
       });

       form.addEventListener('submit', function(e) {
           let hasError = false;
           fields.forEach(field => {
               if (field.value.trim() === '') {
                   const wrapper = field.closest('.ec-contact-wrap');
                   const errorSpan = wrapper.querySelector('.error-msg');
                   wrapper.classList.add('invalid');
                   errorSpan.textContent = getErrorMessage(field);
                   hasError = true;
               }
           });

           if (hasError) {
               e.preventDefault();
               const firstError = form.querySelector('.invalid');
               if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
           }
       });
   });
   </script>
