const db = supabase.createClient('https://crpwzlrpcpazoovtjpwr.supabase.co', 'sb_publishable_NaInUDRkuL_W0wwfxLpqNw_z4Ybs-b4');

// Build elements safely (text is never treated as HTML)
function el(tag, props = {}, ...children) {
  const node = Object.assign(document.createElement(tag), props);
  node.append(...children);
  return node;
}

function say(text, type = 'info') {
  const box = document.getElementById('message');
  box.className = 'alert alert-' + type;
  box.textContent = text;
}

async function getProfile() {
  const { data: { session } } = await db.auth.getSession();
  if (!session) return null;
  const { data, error } = await db.from('profiles').select('*').eq('id', session.user.id).single();
  if (error) { console.error(error); return null; }
  return data;
}

function drawNav(profile) {
  const links = profile
    ? [['plans.html', 'All Plans'], ['discounts.html', 'Discounts'], ['profile.html', 'Profile']]
    : [['index.html', 'Home'], ['login.html', 'Login'], ['register.html', 'Sign-Up']];
  if (profile?.is_admin) links.push(['admin.html', 'Admin']);

  const menu = el('div', { className: 'd-flex flex-wrap gap-3' },
    ...links.map(([href, text]) => el('a', { href, textContent: text, className: 'text-white text-decoration-none' })));

  if (profile) {
    menu.append(el('a', {
      href: '#', textContent: 'Logout', className: 'text-white text-decoration-none',
      onclick: async (e) => { e.preventDefault(); await db.auth.signOut(); location.href = 'login.html'; }
    }));
  }

  document.body.prepend(el('nav', { className: 'navbar navbar-dark bg-dark px-4 mb-4' },
    el('a', { href: 'index.html', className: 'navbar-brand' }, el('img', { src: 'images/logo.png', height: 40, alt: 'TARGET' })),
    menu));
}

// For pages that need a logged-in user
async function requireLogin() {
  const profile = await getProfile();
  if (!profile) { location.href = 'login.html'; return new Promise(() => {}); }
  drawNav(profile);
  return profile;
}
