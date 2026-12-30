$(function () {
  // jQuery لا تحتوي على واجهة مدمجة للكوكيز؛ لذلك نستخدم document.cookie للحفظ والقراءة.

  function getCookie(name) {
    const prefix = name + "=";
    const item = document.cookie.split("; ").find(function (row) {
      return row.startsWith(prefix);
    });
    return item ? decodeURIComponent(item.substring(prefix.length)) : "";
  }

  function applyTheme(theme) {
    $("body").toggleClass("dark", theme === "dark");
  }

  $("#name").val(getCookie("username"));
  const savedTheme = getCookie("theme") || "light";
  $("#theme").val(savedTheme);
  applyTheme(savedTheme);

  $("#saveCookie").on("click", function () {
    const name = $("#name").val();
    const theme = $("#theme").val();
    document.cookie = "username=" + encodeURIComponent(name) + "; max-age=30; path=/; SameSite=Lax";
    document.cookie = "theme=" + theme + "; max-age=30; path=/; SameSite=Lax";
    applyTheme(theme);
    alert("تم حفظ التفضيلات");
  });

  $("#showCookie").on("click", function () {
    $("#result").text(document.cookie || "لا توجد Cookies محفوظة");
  });

  $("#deleteCookie").on("click", function () {
    document.cookie = "username=; max-age=0; path=/";
    document.cookie = "theme=; max-age=0; path=/";
    $("#result").text("تم حذف الكوكيز");
    $("#name").val("");
    $("#theme").val("light");
    applyTheme("light");
  });
});
