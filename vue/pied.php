  </div><!-- end page-content -->
</div><!-- end main-content -->

<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleBtn');
const mainContent = document.getElementById('mainContent');

if (toggleBtn) {
  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    const icon = toggleBtn.querySelector('i');
    if (sidebar.classList.contains('collapsed')) {
      icon.classList.replace('bx-menu', 'bx-menu-alt-right');
    } else {
      icon.classList.replace('bx-menu-alt-right', 'bx-menu');
    }
  });
}
</script>
</body>
</html>
