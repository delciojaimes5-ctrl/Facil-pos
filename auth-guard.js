/**
 * Inclua no <head> de cada página protegida:
 *   <script src="auth-guard.js"></script>
 *
 * Expõe: authGuard.logout()  e  authGuard.utilizadorAtual()
 */
(function () {
  document.documentElement.style.visibility = 'hidden';

  fetch('api/session.php')
    .then(function (r) { return r.json(); })
    .then(function (data) {
      if (data.ok) {
        document.documentElement.style.visibility = '';
        window.authGuard = {
          logout: function () {
            fetch('api/logout.php', { method: 'POST' })
              .finally(function () {
                window.location.href = 'Login.htm';
              });
          },
          utilizadorAtual: function () { return data.user; }
        };
      } else {
        window.location.replace('Login.htm');
      }
    })
    .catch(function () {
      window.location.replace('Login.htm');
    });
})();
