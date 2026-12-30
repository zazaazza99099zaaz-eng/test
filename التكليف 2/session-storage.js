let count = Number(sessionStorage.getItem("tab_reloads")) || 0;
count++;
sessionStorage.setItem("tab_reloads", count);
document.getElementById("count").textContent = count;

// استرجاع البيانات المحفوظة في الجلسة
document.getElementById("name").value = sessionStorage.getItem("draft_name") || "";
document.getElementById("notes").value = sessionStorage.getItem("draft_notes") || "";

// حفظ البيانات أثناء الكتابة
document.getElementById("name").oninput = function() {
  sessionStorage.setItem("draft_name", this.value);
};
document.getElementById("notes").oninput = function() {
  sessionStorage.setItem("draft_notes", this.value);
};

function saveData() {
  document.getElementById("result").textContent = "تم حفظ بيانات الجلسة";
}
function clearData() {
  sessionStorage.clear();
  location.reload();
}
