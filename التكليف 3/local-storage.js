$(function () {
  // استرجاع المهام المحفوظة سابقًا
  let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

  function showTasks() {
    $("#list").empty();
    $.each(tasks, function (index, task) {
      const $item = $("<li>");
      $("<span>").text(task).appendTo($item);
      $("<button>", {
        type: "button",
        text: "حذف",
        class: "delete-task"
      }).attr("data-index", index).appendTo($item);
      $("#list").append($item);
    });
  }

  $("#addTask").on("click", function () {
    const task = $("#task").val().trim();
    if (task !== "") {
      tasks.push(task);
      localStorage.setItem("tasks", JSON.stringify(tasks));
      $("#task").val("");
      showTasks();
    }
  });

  $("#list").on("click", ".delete-task", function () {
    const index = Number($(this).attr("data-index"));
    tasks.splice(index, 1);
    localStorage.setItem("tasks", JSON.stringify(tasks));
    showTasks();
  });

  $("#clearTasks").on("click", function () {
    tasks = [];
    localStorage.removeItem("tasks");
    showTasks();
  });

  showTasks();
});
