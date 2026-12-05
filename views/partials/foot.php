<script>
    // Mobile menu toggle
    (function () {
      var btn = document.getElementById('menu-btn');
      var links = document.getElementById('links');

      function setOpen(open) {
        links.classList.toggle('open', open);
        btn.setAttribute('aria-expanded', String(open));
      }

      btn.addEventListener('click', function () {
        setOpen(!links.classList.contains('open'));
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
      });
    })();
  </script>
</body>
</html>
