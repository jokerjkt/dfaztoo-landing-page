function showTab(id) {
  document.querySelectorAll('.catalog-content').forEach(el => {
    el.style.display = 'none';
  });
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.classList.remove('active');
  });
  const target = document.getElementById(id);
  if (target) target.style.display = 'block';
  event.currentTarget.classList.add('active');
}

// Smooth scroll for nav links
document.querySelectorAll('.header nav a').forEach(link => {
  link.addEventListener('click', e => {
    const href = link.getAttribute('href');
    if (href && href.startsWith('#')) {
      e.preventDefault();
      const el = document.querySelector(href);
      if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});
