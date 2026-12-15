document.querySelectorAll('.menu-toggle').forEach((button) => {
  button.addEventListener('click', () => {
    const target = button.classList.contains('admin-menu')
      ? document.querySelector('.sidebar')
      : document.querySelector('.site-header nav');
    target?.classList.toggle('open');
  });
});
