function getCookie(name) {
  const prefix = name + "=";
  const item = document.cookie.split("; ").find(row => row.startsWith(prefix));
  return item ? decodeURIComponent(item.substring(prefix.length)) : "";
}

function saveCookie() {
  const name = document.getElementById("name").value;
  const theme = document.getElementById("theme").value;
  document.cookie = "username=" + encodeURIComponent(name) + "; max-age=30; path=/; SameSite=Lax";
  document.cookie = "theme=" + theme + "; max-age=30; path=/; SameSite=Lax";
  applyTheme(theme);
  alert("تم حفظ التفضيلات");
}

function showCookie() {
  document.getElementById("result").textContent = document.cookie || "لا توجد Cookies محفوظة";
}

function deleteCookie() {
  document.cookie = "username=; max-age=0; path=/";
  document.cookie = "theme=; max-age=0; path=/";
  document.getElementById("result").textContent = "تم حذف الكوكيز";
  document.getElementById("name").value = "";
  document.getElementById("theme").value = "light";
  applyTheme("light");
}

function applyTheme(theme) {
  document.body.classList.toggle("dark", theme === "dark");
}

document.addEventListener("DOMContentLoaded", function() {
  document.getElementById("name").value = getCookie("username");
  const theme = getCookie("theme") || "light";
  document.getElementById("theme").value = theme;
  applyTheme(theme);
});
