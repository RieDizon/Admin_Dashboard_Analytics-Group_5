</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
  var mode = localStorage.getItem("mode");
  if (mode === "dark") {
    document.body.classList.add("dark");
  }
  updateThemeButton();
});

function updateThemeButton() {
  var button = document.querySelector(".toggle-mode");
  if (!button) return;
  var isDark = document.body.classList.contains("dark");
  button.textContent = isDark ? "Light" : "Dark";
  button.setAttribute("aria-pressed", isDark ? "true" : "false");
}

function toggleMode() {
  document.body.classList.toggle("dark");
  if (document.body.classList.contains("dark")) {
    localStorage.setItem("mode", "dark");
  } else {
    localStorage.setItem("mode", "light");
  }
  updateThemeButton();
}

function toggleMenu() {
  var sidebar = document.querySelector(".sidebar");
  if (!sidebar) return;
  sidebar.classList.toggle("active");
}
</script>

</body>
</html>
