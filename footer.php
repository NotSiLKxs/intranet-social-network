<footer class="app-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <span class="footer-kicker">Internal Social Platform</span>
        <h4>InsideLink</h4>
        <p>An internal communication workspace for updates, private conversations, team context, and profile visibility.</p>
      </div>
      <div>
        <span class="footer-kicker">Built With</span>
        <ul class="footer-list">
          <li>PHP</li>
          <li>MySQL / MariaDB</li>
          <li>Apache</li>
          <li>XAMPP</li>
        </ul>
      </div>
      <div>
        <span class="footer-kicker">Core Capabilities</span>
        <p>Authentication, persistent data, CRUD workflows, direct messaging, media uploads, and internal directory management.</p>
      </div>
      <div>
        <span class="footer-kicker">Use Case</span>
        <p>Local intranet environment focused on internal communication, profiles, and team visibility.</p>
      </div>
    </div>
  </div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.querySelector('.app-topbar-toggle');
  var collapse = document.querySelector('.app-nav-collapse');

  if (toggle && collapse) {
    var syncNavState = function (expanded) {
      toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      collapse.classList.toggle('in', expanded);
      collapse.style.height = expanded ? 'auto' : '';
    };

    toggle.addEventListener('click', function () {
      syncNavState(toggle.getAttribute('aria-expanded') !== 'true');
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth >= 992) {
        syncNavState(false);
      }
    });
  }

  var dateFields = document.querySelectorAll('[data-open-picker="date"]');
  dateFields.forEach(function (field) {
    var openPicker = function () {
      if (typeof field.showPicker === 'function') {
        try {
          field.showPicker();
        } catch (error) {
        }
      }
    };

    field.addEventListener('focus', openPicker);
    field.addEventListener('click', openPicker);
  });
});
</script>
