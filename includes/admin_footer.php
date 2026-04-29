    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// tutup offcanvas sidebar setelah klik link (mobile)
document.querySelectorAll('#adminSidebar a.nav-admin[href]').forEach(function (a) {
  a.addEventListener('click', function () {
    var el = document.getElementById('adminSidebar');
    if (el && window.bootstrap && window.innerWidth < 992) {
      var oc = bootstrap.Offcanvas.getInstance(el);
      if (oc) oc.hide();
    }
  });
});
</script>
</body>
</html>
