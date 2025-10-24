(function ($) {
  "use strict";

  // Initialize banners
  function initBanners() {
    $(".code1sprint-banner").each(function () {
      var $banner = $(this);
      var data = $banner.data("banner");

      // Initialize countdown if end date exists
      if (data && data.endDate) {
        initCountdown($banner, data.endDate);
      }

      // Track banner clicks
      $banner.find(".code1sprint-banner-link").on("click", function (e) {
        var bannerId = $(this).data("banner-id");
        trackBannerClick(bannerId);
      });

      // Close button
      $banner.find(".code1sprint-banner-close").on("click", function () {
        $banner.slideUp(300, function () {
          $banner.remove();
        });
      });

      // Copy discount code on click
      $banner
        .find(".code1sprint-banner-discount-code")
        .on("click", function () {
          var code = $(this).text().trim();
          copyToClipboard(code);
          showCopyNotification($(this));
        });
    });
  }

  // Initialize slideshow if multiple banners
  function initSlideshow() {
    $(".code1sprint-banner-wrapper").each(function () {
      var $wrapper = $(this);
      var $banners = $wrapper.find(".code1sprint-banner");

      if ($banners.length > 1 && !$wrapper.hasClass("code1sprint-ab-test")) {
        $wrapper.addClass("code1sprint-banner-slideshow");
        $banners.addClass("code1sprint-banner-slide");
        $banners.first().addClass("active");

        // Add navigation dots
        var $nav = $('<div class="code1sprint-slideshow-nav"></div>');
        $banners.each(function (index) {
          $nav.append(
            '<span class="code1sprint-slideshow-dot' +
              (index === 0 ? " active" : "") +
              '"></span>'
          );
        });
        $wrapper.append($nav);

        // Start slideshow
        var currentSlide = 0;
        setInterval(function () {
          currentSlide = (currentSlide + 1) % $banners.length;
          showSlide($wrapper, currentSlide);
        }, 5000);

        // Click handlers for dots
        $nav.on("click", ".code1sprint-slideshow-dot", function () {
          var index = $(this).index();
          showSlide($wrapper, index);
          currentSlide = index;
        });
      }
    });
  }

  // Show specific slide
  function showSlide($wrapper, index) {
    var $banners = $wrapper.find(".code1sprint-banner-slide");
    var $dots = $wrapper.find(".code1sprint-slideshow-dot");

    $banners.removeClass("active");
    $dots.removeClass("active");

    $banners.eq(index).addClass("active");
    $dots.eq(index).addClass("active");
  }

  // Initialize countdown timer
  function initCountdown($banner, endDate) {
    var $countdown = $banner.find(".code1sprint-banner-countdown");
    var endTime = new Date(endDate).getTime();

    var timer = setInterval(function () {
      var now = new Date().getTime();
      var distance = endTime - now;

      if (distance < 0) {
        clearInterval(timer);
        $banner.slideUp();
        return;
      }

      var days = Math.floor(distance / (1000 * 60 * 60 * 24));
      var hours = Math.floor(
        (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
      );
      var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      var seconds = Math.floor((distance % (1000 * 60)) / 1000);

      var html = "";
      if (days > 0) {
        html += createCountdownItem(days, "days");
      }
      html += createCountdownItem(hours, "hours");
      html += createCountdownItem(minutes, "min");
      html += createCountdownItem(seconds, "sec");

      $countdown.html(html);
    }, 1000);
  }

  // Create countdown item HTML
  function createCountdownItem(value, label) {
    return (
      '<div class="code1sprint-countdown-item">' +
      '<span class="code1sprint-countdown-value">' +
      value +
      "</span>" +
      '<span class="code1sprint-countdown-label">' +
      label +
      "</span>" +
      "</div>"
    );
  }

  // Track banner click
  function trackBannerClick(bannerId) {
    $.ajax({
      url: code1sprintBanner.ajaxurl,
      type: "POST",
      data: {
        action: "code1sprint_banner_click",
        nonce: code1sprintBanner.nonce,
        banner_id: bannerId,
      },
    });
  }

  // Copy text to clipboard
  function copyToClipboard(text) {
    var textarea = document.createElement("textarea");
    textarea.value = text;
    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand("copy");
    document.body.removeChild(textarea);
  }

  // Show copy notification
  function showCopyNotification($element) {
    var $notification = $(
      '<div class="code1sprint-copy-notification">Copied!</div>'
    );
    $element.append($notification);
    setTimeout(function () {
      $notification.fadeOut(300, function () {
        $notification.remove();
      });
    }, 1000);
  }

  // Initialize everything
  $(document).ready(function () {
    initBanners();
    initSlideshow();
  });
})(jQuery);
