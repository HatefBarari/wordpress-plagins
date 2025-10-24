/* Frontend JS for Code1Sprint Team To-Do */
(function ($) {
  $(document).on("click", ".code1sprint-toggle-status", function (e) {
    e.preventDefault();
    var btn = $(this);
    var li = btn.closest(".code1sprint-todo-item");
    var taskId = li.data("task-id");
    var nonce =
      window.code1sprint_todo_ajax && window.code1sprint_todo_ajax.nonce
        ? window.code1sprint_todo_ajax.nonce
        : "";

    if (!taskId) return;

    $.post(
      window.code1sprint_todo_ajax.ajax_url,
      {
        action: "code1sprint_toggle_status",
        task_id: taskId,
        nonce: nonce,
      },
      function (resp) {
        if (resp && resp.success) {
          var newStatus = resp.data.new_status;
          li.removeClass(
            "code1sprint-status-completed code1sprint-status-in_progress"
          );
          li.addClass("code1sprint-status-" + newStatus);
          if (newStatus === "completed") {
            btn.text("Mark In Progress");
          } else {
            btn.text("Mark Completed");
          }
        } else {
          alert(
            resp && resp.data && resp.data.message ? resp.data.message : "Error"
          );
        }
      }
    ).fail(function () {
      alert("Request failed");
    });
  });
})(jQuery);
