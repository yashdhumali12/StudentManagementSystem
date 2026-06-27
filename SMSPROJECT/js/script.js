// js/script.js
document.addEventListener("DOMContentLoaded", function () {
  const logoutBtn = document.getElementById("logout");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", function (e) {
      if (!confirm("Are you sure you want to log out?")) {
        e.preventDefault();
      }
    });
  }
});
