/*
 * Admin Layout (eBazar)
 * @requires:jquery: 3.6.0 or later
 * @author: Pixelwibes
 * @design by: Pixelwibes.
 * @event-namespace:eBazar
 * Copyright 2021 Pixelwibes
 */

if (typeof jQuery === 'undefined') {
  throw new Error('jQuery plugins need to be before this file');
}

$(function () {
  'use strict';

  // main sidebar toggle js
  $('.menu-toggle').on('click', function () {
    $('.sidebar').toggleClass('open');
    $('.open').removeClass('sidebar-mini');
  });

  // layout a sidebar mini version
  $('.sidebar-mini-btn').on('click', function () {
    $('.sidebar').toggleClass('sidebar-mini');
    $('.sidebar-mini').removeClass('open');
  });

  // chat page chatlist toggle js
  $('.chatlist-toggle').on('click', function () {
    $('.card-chat').toggleClass('open');
  });

  // LTR/RTL active js
  $('.theme-rtl input').on('change', function () {
    if (this.checked) {
      $('body').addClass('rtl_mode');
    } else {
      $('body').removeClass('rtl_mode');
    }
  });

  // google font setting
  $('.font_setting input:radio').on('click', function () {
    var others = $("[name='" + this.name + "']")
      .map(function () {
        return this.value;
      })
      .get()
      .join(' ');
    console.log(others);
    $('body').removeClass(others).addClass(this.value);
  });

  // cSidebar overflow daynamic height

  overFlowDynamic();

  $(window).resize(function () {
    overFlowDynamic();
  });

  function overFlowDynamic() {
    var sideheight = $('.sidebar.sidebar-mini').height() + 48;

    if (sideheight <= 760) {
      $('.sidebar.sidebar-mini').css('overflow', 'scroll');
    } else {
      $('.sidebar.sidebar-mini').css('overflow', 'visible');
    }
  }

  var tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]'),
  );
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  //Dropdown scroll hide using table responsive
  $('.table-responsive').on('show.bs.dropdown', function () {
    $('.table-responsive').css('overflow', 'inherit');
  });

  $('.table-responsive').on('hide.bs.dropdown', function () {
    $('.table-responsive').css('overflow', 'auto');
  });
});

// theme color setting
$(function () {
  'use strict';
  let root = document.documentElement;
  $('.choose-skin li').on('click', function () {
    var $body = $('#ebazar-layout');
    var $this = $(this);
    var existTheme = $('.choose-skin li.active').data('theme');
    $('.choose-skin li').removeClass('active');
    $body.removeClass('theme-' + existTheme);
    $this.addClass('active');
    $body.addClass('theme-' + $this.data('theme'));
  });

  // gradient color active js
  $('.gradient-switch input:checkbox').on('click', function () {
    if ($(this).is(':checked')) {
      $('.sidebar').addClass('gradient');
    } else {
      $('.sidebar').removeClass('gradient');
    }
  });

  // Dynamic theme color setting
  $('#primaryColorPicker')
    .colorpicker()
    .on('changeColor', function () {
      root.style.setProperty(
        '--primary-color',
        $(this).colorpicker('getValue', '#ffffff'),
      );
    });
  $('#secondaryColorPicker')
    .colorpicker()
    .on('changeColor', function () {
      root.style.setProperty(
        '--secondary-color',
        $(this).colorpicker('getValue', '#ffffff'),
      );
    });
  $('#chartColorPicker1')
    .colorpicker()
    .on('changeColor', function () {
      root.style.setProperty(
        '--chart-color1',
        $(this).colorpicker('getValue', '#ffffff'),
      );
    });
  $('#chartColorPicker2')
    .colorpicker()
    .on('changeColor', function () {
      root.style.setProperty(
        '--chart-color2',
        $(this).colorpicker('getValue', '#ffffff'),
      );
    });
  $('#chartColorPicker3')
    .colorpicker()
    .on('changeColor', function () {
      root.style.setProperty(
        '--chart-color3',
        $(this).colorpicker('getValue', '#ffffff'),
      );
    });
  $('#chartColorPicker4')
    .colorpicker()
    .on('changeColor', function () {
      root.style.setProperty(
        '--chart-color4',
        $(this).colorpicker('getValue', '#ffffff'),
      );
    });
  $('#chartColorPicker5')
    .colorpicker()
    .on('changeColor', function () {
      root.style.setProperty(
        '--chart-color5',
        $(this).colorpicker('getValue', '#ffffff'),
      );
    });
});

// light and dark theme setting js
$(function () {
  'use strict';
  var toggleSwitch = document.querySelector(
    '.theme-switch input[type="checkbox"]',
  );
  var toggleHcSwitch = document.querySelector(
    '.theme-high-contrast input[type="checkbox"]',
  );
  var currentTheme = localStorage.getItem('theme');
  if (currentTheme) {
    document.documentElement.setAttribute('data-theme', currentTheme);

    if (currentTheme === 'dark') {
      toggleSwitch.checked = true;
    }
    if (currentTheme === 'high-contrast') {
      toggleHcSwitch.checked = true;
      toggleSwitch.checked = false;
    }
  }
  function switchTheme(e) {
    if (e.target.checked) {
      document.documentElement.setAttribute('data-theme', 'dark');
      localStorage.setItem('theme', 'dark');
      $('.theme-high-contrast input[type="checkbox"]').prop('checked', false);
    } else {
      document.documentElement.setAttribute('data-theme', 'light');
      localStorage.setItem('theme', 'light');
    }
  }
  function switchHc(e) {
    if (e.target.checked) {
      document.documentElement.setAttribute('data-theme', 'high-contrast');
      localStorage.setItem('theme', 'high-contrast');
      $('.theme-switch input[type="checkbox"]').prop('checked', false);
    } else {
      document.documentElement.setAttribute('data-theme', 'light');
      localStorage.setItem('theme', 'light');
    }
  }

  toggleSwitch.addEventListener('change', switchTheme, false);
  toggleHcSwitch.addEventListener('change', switchHc, false);
});

// Custom Theme Persistence Logic
$(function () {
  'use strict';

  function loadThemeSettings() {
    const savedSkin = localStorage.getItem('theme-skin');
    const savedFont = localStorage.getItem('theme-font');
    const savedGradient = localStorage.getItem('theme-gradient');

    if (savedSkin) {
      const $body = $('#ebazar-layout');
      const existTheme = $('.choose-skin li.active').data('theme');
      $('.choose-skin li').removeClass('active');
      $body.removeClass('theme-' + existTheme);
      $(`.choose-skin li[data-theme="${savedSkin}"]`).addClass('active');
      $body.addClass('theme-' + savedSkin);
    }

    if (savedFont) {
      const activeFont = $('.font_setting input:radio:checked').val();
      $('body').removeClass(activeFont).addClass(savedFont);
      $(`.font_setting input[value="${savedFont}"]`).prop('checked', true);
    }

    if (savedGradient !== null) {
      if (savedGradient === 'true') {
        $('.sidebar').addClass('gradient');
        $('#CheckGradient').prop('checked', true);
      } else {
        $('.sidebar').removeClass('gradient');
        $('#CheckGradient').prop('checked', false);
      }
    }

    // Load Dynamic Colors
    const dynamicColors = ['--primary-color', '--secondary-color', '--chart-color1', '--chart-color2', '--chart-color3', '--chart-color4', '--chart-color5'];
    dynamicColors.forEach(color => {
      const savedColor = localStorage.getItem('theme-' + color);
      if (savedColor) {
        document.documentElement.style.setProperty(color, savedColor);
      }
    });

  }

  $(document).on('click', '#save-settings', function (e) {
    alert('Đang thực hiện lưu cài đặt...');
    e.preventDefault();
    console.log('Save settings clicked');

    const activeTheme = $('.choose-skin li.active').data('theme');
    const activeFont = $('.font_setting input:radio:checked').val();
    const isGradient = $('#CheckGradient').is(':checked');

    localStorage.setItem('theme-skin', activeTheme);
    localStorage.setItem('theme-font', activeFont);
    localStorage.setItem('theme-gradient', isGradient);

    // Save Dynamic Colors
    const dynamicColors = ['--primary-color', '--secondary-color', '--chart-color1', '--chart-color2', '--chart-color3', '--chart-color4', '--chart-color5'];
    dynamicColors.forEach(color => {
      const colorVal = document.documentElement.style.getPropertyValue(color);
      if (colorVal) {
        localStorage.setItem('theme-' + color, colorVal);
      }
    });

    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: 'success',
        title: 'Thành công!',
        text: 'Cài đặt giao diện đã được lưu.',
        timer: 2000,
        showConfirmButton: false
      }).then(() => {
        window.location.reload();
      });
    } else {
      alert('Cài đặt giao diện đã được lưu thành công!');
      window.location.reload();
    }
  });

  loadThemeSettings();
});


