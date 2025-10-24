(function ($) {
  "use strict";

  // Initialize color pickers
  $(".code1sprint-color-picker").wpColorPicker();

  // Initialize date pickers
  $(".code1sprint-date-picker").each(function () {
    var $input = $(this);
    var options = {
      dateFormat: "yy-mm-dd",
      timeFormat: "HH:mm:ss",
      showTime: true,
      onSelect: function (dateText) {
        $input.trigger("change");
        updatePreview();
      },
    };

    if ($input.hasClass("jalali")) {
      $input.persianDatepicker({
        format: "YYYY-MM-DD HH:mm:ss",
        autoClose: true,
        onSelect: function () {
          $input.trigger("change");
          updatePreview();
        },
      });
    } else {
      $input.datetimepicker(options);
    }
  });

  // Media uploader
  var mediaUploader;
  function initMediaUploader() {
    $(".code1sprint-upload-button").on("click", function (e) {
      e.preventDefault();

      var button = $(this);
      var previewContainer = button.siblings(".code1sprint-media-preview");
      var input = button.siblings(".code1sprint-media-input");
      var removeButton = button.siblings(".code1sprint-remove-image");

      if (mediaUploader) {
        mediaUploader.open();
        return;
      }

      mediaUploader = wp.media({
        title: code1sprintBanner.i18n.upload_title,
        button: {
          text: code1sprintBanner.i18n.upload_button,
        },
        multiple: false,
        library: {
          type: "image",
        },
      });

      mediaUploader.on("select", function () {
        var attachment = mediaUploader
          .state()
          .get("selection")
          .first()
          .toJSON();

        // Check file type
        if (!code1sprintBanner.allowed_types.includes(attachment.mime)) {
          alert(code1sprintBanner.i18n.invalid_file);
          return;
        }

        input.val(attachment.url);

        // Create preview with proper size
        var preview = $("<img>", {
          src: attachment.url,
          alt: "Preview",
          style: "max-width: 200px; height: auto;",
        });

        previewContainer.html(preview);
        removeButton.show();
        updatePreview();
      });

      mediaUploader.open();
    });

    // Remove image button
    $(".code1sprint-remove-image").on("click", function (e) {
      e.preventDefault();
      var button = $(this);
      var previewContainer = button.siblings(".code1sprint-media-preview");
      var input = button.siblings(".code1sprint-media-input");

      input.val("");
      previewContainer.empty();
      button.hide();
      updatePreview();
    });
  }

  // When document is ready
  $(document).ready(function () {
    initMediaUploader();

    // Initialize preview if on banner edit page
    if ($(".code1sprint-banner-preview").length) {
      updatePreview();
    }
  });
  // Position selector
  $(".code1sprint-position-option").on("click", function () {
    var position = $(this).data("position");
    $("#banner_position").val(position);
    $(".code1sprint-position-option").removeClass("selected");
    $(this).addClass("selected");
    updatePreview();
  });

  // Form handling
  $("#code1sprint-banner-form").on("submit", function (e) {
    e.preventDefault();
    var form = $(this);
    var submitButton = form.find('input[type="submit"]');

    submitButton.prop("disabled", true);

    var formData = new FormData(form[0]);
    formData.append("action", "code1sprint_save_banner");
    formData.append("nonce", code1sprintBanner.nonce);

    $.ajax({
      url: code1sprintBanner.ajaxurl,
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response.success) {
          alert(code1sprintBanner.i18n.save_success);
          window.location.href = "admin.php?page=code1sprint-banner";
        } else {
          alert(code1sprintBanner.i18n.save_error);
        }
      },
      error: function () {
        alert(code1sprintBanner.i18n.save_error);
      },
      complete: function () {
        submitButton.prop("disabled", false);
      },
    });
  });

  // Delete banner
  $(".code1sprint-delete-banner").on("click", function (e) {
    e.preventDefault();
    if (!confirm(code1sprintBanner.i18n.delete_confirm)) {
      return;
    }

    var button = $(this);
    var bannerId = button.data("id");

    $.ajax({
      url: code1sprintBanner.ajaxurl,
      type: "POST",
      data: {
        action: "code1sprint_delete_banner",
        nonce: code1sprintBanner.nonce,
        id: bannerId,
      },
      success: function (response) {
        if (response.success) {
          button.closest("tr").fadeOut(400, function () {
            $(this).remove();
          });
        } else {
          alert(code1sprintBanner.i18n.delete_error);
        }
      },
      error: function () {
        alert(code1sprintBanner.i18n.delete_error);
      },
    });
  });

  // Live preview
  function updatePreview() {
    var preview = $(".code1sprint-banner-preview");
    var title = $("#banner_title").val();
    var content = $("#banner_content").val();
    var bgColor = $("#background_color").val();
    var image = $(".code1sprint-media-input").val();
    var animation = $("#banner_animation").val();
    var position = $("#banner_position").val();

    preview.attr(
      "class",
      "code1sprint-banner-preview code1sprint-banner code1sprint-animation-" +
        animation
    );
    preview.css({
      "background-color": bgColor,
      "background-image": image ? "url(" + image + ")" : "none",
    });

    var previewContent = '<div class="code1sprint-banner-content">';
    if (title) {
      previewContent +=
        '<h3 class="code1sprint-banner-title">' + title + "</h3>";
    }
    if (content) {
      previewContent +=
        '<div class="code1sprint-banner-text">' + content + "</div>";
    }
    previewContent += "</div>";

    preview.html(previewContent);
  }

  // Initialize preview
  if ($(".code1sprint-banner-preview").length) {
    updatePreview();

    $("input, textarea, select").on("change keyup", function () {
      updatePreview();
    });
  }

  // Statistics charts
  function initStatsChart(data) {
    var ctx = document.getElementById("statsChart").getContext("2d");
    var dates = data.map((item) => item.date);
    var clicks = data.map((item) => item.clicks);

    new Chart(ctx, {
      type: "line",
      data: {
        labels: dates,
        datasets: [
          {
            label: "Clicks",
            data: clicks,
            borderColor: "#2271b1",
            backgroundColor: "rgba(34, 113, 177, 0.1)",
            tension: 0.4,
          },
        ],
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: "top",
          },
          title: {
            display: true,
            text: "Banner Performance",
          },
        },
        scales: {
          y: {
            beginAtZero: true,
          },
        },
      },
    });
  }

  // Load statistics if on stats page
  if ($("#statsChart").length) {
    var bannerId = $("#statsChart").data("banner-id");
    $.ajax({
      url: code1sprintBanner.ajaxurl,
      type: "POST",
      data: {
        action: "code1sprint_get_banner_stats",
        nonce: code1sprintBanner.nonce,
        id: bannerId,
      },
      success: function (response) {
        if (response.success) {
          initStatsChart(response.data);
        }
      },
    });
  }
})(jQuery);
