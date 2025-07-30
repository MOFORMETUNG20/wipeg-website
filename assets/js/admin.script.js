function toggleSidebar() {
  const sidebar = document.getElementById("sidebar");
  const content = document.getElementById("mainContent");
  sidebar.classList.toggle("collapsed");
  sidebar.classList.toggle("expanded");
  content.classList.toggle("collapsed");
  content.classList.toggle("expanded");
}
