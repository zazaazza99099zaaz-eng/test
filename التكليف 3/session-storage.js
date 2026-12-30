$(function () {
  // حساب عدد مرات تحديث الصفحة في الجلسة الحالية
  let count = Number(sessionStorage.getItem("tab_reloads")) || 0;
  count++;
  sessionStorage.setItem("tab_reloads", count);
  $("#count").text(count);

  // استرجاع البيانات المحفوظة
  $("#name").val(sessionStorage.getItem("draft_name") || "");
  $("#notes").val(sessionStorage.getItem("draft_notes") || "");

  // حفظ البيانات أثناء الكتابة
  $("#name").on("input", function () {
    sessionStorage.setItem("draft_name", $(this).val());
  });
  $("#notes").on("input", function () {
    sessionStorage.setItem("draft_notes", $(this).val());
  });

  $("#saveData").on("click", function () {
    $("#result").text("تم حفظ بيانات الجلسة");
  });

  $("#clearData").on("click", function () {
    sessionStorage.clear();
    location.reload();
  });
});
