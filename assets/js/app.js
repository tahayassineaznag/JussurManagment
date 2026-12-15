const api = 'src/api.php';

async function loadPublicData() {
  try {
    const response = await fetch(`${api}?action=public`);
    if (!response.ok) throw new Error('Não foi possível carregar os dados.');
    const data = await response.json();
    document.querySelector('#projects-list').innerHTML = data.projects.map((item) =>
      `<article class="card"><span class="badge">${escapeHtml(item.status)}</span><h3>${escapeHtml(item.title)}</h3><p>${escapeHtml(item.description)}</p></article>`
    ).join('');
    document.querySelector('#activities-list').innerHTML = data.activities.map((item) =>
      `<article class="card"><span class="badge">${escapeHtml(item.starts_at)}</span><h3>${escapeHtml(item.title)}</h3><p>${escapeHtml(item.location)}</p></article>`
    ).join('');
  } catch (error) {
    document.querySelector('#projects-list').textContent = error.message;
  }
}

function escapeHtml(value) {
  const element = document.createElement('div');
  element.textContent = value ?? '';
  return element.innerHTML;
}

loadPublicData();
