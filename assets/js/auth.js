const api = 'src/api.php';
const form = document.querySelector('form');
const message = document.querySelector('#form-message');

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  message.textContent = '';
  const data = Object.fromEntries(new FormData(form));
  const action = form.id === 'login-form' ? 'login' : 'register';
  try {
    const response = await fetch(`${api}?action=${action}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data),
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Não foi possível concluir.');
    if (action === 'login') {
      sessionStorage.setItem('csrf', result.csrf);
      location.href = 'dashboard.html';
    } else {
      message.style.color = '#166534';
      message.textContent = result.message;
      form.reset();
    }
  } catch (error) {
    message.style.color = '#b91c1c';
    message.textContent = error.message;
  }
});
