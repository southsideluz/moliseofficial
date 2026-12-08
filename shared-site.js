/* Shared site navigation: account state is read from the PHP session/remember-me cookie. */
(async function () {
  const routes = [
    [/^home$|^discover$|^molise camping$/i, 'index.php'],
    [/^how to stay$|^stay$/i, 'stay.html'],
    [/^explore molise$|^explore$|^destination$/i, 'explore.html'],
    [/^festivals?$|^events$/i, 'festival.html'],
    [/^contact$/i, 'contact.html'],
    [/^book now$|^book( your stay)?$/i, 'book.php']
  ];
  document.querySelectorAll('a').forEach(a => {
    const label = (a.textContent || '').trim().replace(/\s+/g, ' ');
    {
      const route = routes.find(([pattern]) => pattern.test(label));
      if (route && (a.getAttribute('href') === '#' || !a.getAttribute('href') || a.classList.contains('menu__link') || a.classList.contains('mobile-menu__link'))) a.href = route[1];
    }
    if (/^sign ?up$/i.test(label)) a.href = 'login.php';
    if (/^sign ?in$/i.test(label) || /^sing in$/i.test(label)) a.href = 'signin.php';
  });
  try {
    const response = await fetch('auth-status.php', { credentials: 'same-origin', cache: 'no-store' });
    if (!response.ok) return;
    const account = await response.json();
    const accountLinks = [...document.querySelectorAll('a')].filter(a => /^(sign ?up|sign ?in|sing in|log ?out)$/i.test((a.textContent || '').trim()));
    if (account.loggedIn && account.username) {
      accountLinks.forEach(a => {
        const label = (a.textContent || '').trim();
        if (/^sign ?up$/i.test(label)) {
          a.textContent = account.username;
          a.href = 'book.php#reservations-heading';
          a.setAttribute('aria-label', 'Signed in as ' + account.username + '. View your reservations.');
        } else {
          a.textContent = 'Log Out';
          a.href = 'logout.php';
        }
      });
      document.querySelectorAll('[data-account-name]').forEach(el => el.textContent = account.username);
    } else {
      accountLinks.forEach(a => {
        const label = (a.textContent || '').trim();
        if (/^log ?out$/i.test(label)) { a.textContent = 'Sign In'; a.href = 'signin.php'; }
      });
    }
  } catch (error) {
    // Navigation still works if the status endpoint is temporarily unavailable.
  }
})();
