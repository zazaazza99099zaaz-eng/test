let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

function showTasks() {
  const list = document.getElementById("list");
  list.innerHTML = "";
  tasks.forEach(function(task, index) {
    const li = document.createElement("li");
    const text = document.createElement("span");
    text.textContent = task;
    const button = document.createElement("button");
    button.textContent = "حذف";
    button.addEventListener("click", function() { deleteTask(index); });
    li.appendChild(text);
    li.appendChild(button);
    list.appendChild(li);
  });
}

function addTask() {
  const input = document.getElementById("task");
  const task = input.value;
  if (task.trim() !== "") {
    tasks.push(task.trim());
    localStorage.setItem("tasks", JSON.stringify(tasks));
    input.value = "";
    showTasks();
  }
}

function deleteTask(index) {
  tasks.splice(index, 1);
  localStorage.setItem("tasks", JSON.stringify(tasks));
  showTasks();
}

function clearTasks() {
  tasks = [];
  localStorage.removeItem("tasks");
  showTasks();
}

showTasks();
