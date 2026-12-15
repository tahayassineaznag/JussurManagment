const api = 'src/api.php';
const definitions = {
  members: {
    title: 'Membros',
    fields: [
      ['name', 'Nome', 'text'], ['email', 'Email', 'email'], ['phone', 'Telefone', 'text'],
      ['birth_date', 'Nascimento', 'date'], ['address', 'Morada', 'text'],
    ],
  },
  volunteers: {
    title: 'Voluntários',
    fields: [
      ['name', 'Nome', 'text'], ['email', 'Email', 'email'], ['phone', 'Telefone', 'text'],
      ['availability', 'Disponibilidade', 'text'], ['skills', 'Competências', 'text'],
    ],
  },
  projects: {
    title: 'Projetos',
    fields: [
      ['title', 'Título', 'text'], ['description', 'Descrição', 'text'], ['budget', 'Orçamento', 'number'],
      ['start_date', 'Início', 'date'], ['end_date', 'Conclusão', 'date'],
      ['status', 'Estado', 'select', ['planned', 'in_progress', 'completed', 'archived']],
      ['public', 'Público', 'checkbox'],
    ],
  },
  activities: {
    title: 'Atividades',
    fields: [
      ['title', 'Título', 'text'], ['description', 'Descrição', 'text'], ['location', 'Local', 'text'],
      ['starts_at', 'Data e hora', 'datetime-local'], ['status', 'Estado', 'select', ['scheduled', 'completed', 'cancelled']],
      ['public', 'Público', 'checkbox'],
    ],
  },
};

let table = 'members';
let csrf = sessionStorage.getItem('csrf') || '';

async function request(action, options = {}) {
  const response = await fetch(`${api}?action=${action}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-Token': csrf,
      ...(options.headers || {}),
    },
  });
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || 'Ocorreu um erro.');
  return result;
}

async function checkSession() {
  const response = await fetch(`${api}?action=session`);
  const result = await response.json();
  if (!result.user || result.user.role !== 'admin') {
    location.href = 'login.html';
    return;
  }
  csrf = result.csrf;
  sessionStorage.setItem('csrf', csrf);
  document.querySelector('#user-name').textContent = result.user.name;
}

function renderForm(item = {}) {
  const definition = definitions[table];
  const fields = definition.fields.map(([name, label, type, options]) => {
    if (type === 'select') {
      return `<label>${label}<select name="${name}">${options.map((option) =>
        `<option value="${option}" ${item[name] === option ? 'selected' : ''}>${option}</option>`
      ).join('')}</select></label>`;
    }
    if (type === 'checkbox') {
      return `<label>${label}<input type="checkbox" name="${name}" ${item[name] ? 'checked' : ''}></label>`;
    }
    return `<label>${label}<input type="${type}" name="${name}" value="${escapeHtml(item[name] ?? '')}" required></label>`;
  }).join('');
  document.querySelector('#record-form').innerHTML =
    `<input type="hidden" name="id" value="${item.id ?? ''}"><div class="form-grid">${fields}</div><div class="form-actions"><button class="button" type="submit">Guardar</button><button id="cancel-edit" class="button" type="button">Limpar</button></div>`;
  document.querySelector('#cancel-edit').addEventListener('click', () => renderForm());
}

async function loadRows() {
  const result = await request(`list&table=${table}`);
  const definition = definitions[table];
  document.querySelector('#page-title').textContent = definition.title;
  document.querySelector('#table-head').innerHTML = `<tr>${definition.fields.map((field) => `<th>${field[1]}</th>`).join('')}<th>Ações</th></tr>`;
  document.querySelector('#table-body').innerHTML = result.items.map((item) =>
    `<tr>${definition.fields.map(([name]) => `<td>${escapeHtml(item[name] ?? '—')}</td>`).join('')}<td><button class="table-action edit" data-id="${item.id}">Editar</button><button class="table-action delete" data-id="${item.id}">Eliminar</button></td></tr>`
  ).join('');
  document.querySelectorAll('.edit').forEach((button) => button.addEventListener('click', () => {
    const item = result.items.find((row) => row.id === Number(button.dataset.id));
    renderForm(item);
  }));
  document.querySelectorAll('.delete').forEach((button) => button.addEventListener('click', async () => {
    if (!confirm('Eliminar este registo?')) return;
    await request('delete', { method: 'POST', body: JSON.stringify({ table, id: Number(button.dataset.id) }) });
    loadRows();
  }));
}

function escapeHtml(value) {
  const element = document.createElement('div');
  element.textContent = value;
  return element.innerHTML;
}

document.querySelector('#record-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const data = Object.fromEntries(new FormData(event.currentTarget));
  data.table = table;
  data.public = event.currentTarget.elements.public?.checked ? 1 : 0;
  if (data.id) data.id = Number(data.id);
  try {
    await request('save', { method: 'POST', body: JSON.stringify(data) });
    document.querySelector('#form-message').textContent = 'Registo guardado.';
    renderForm();
    loadRows();
  } catch (error) {
    document.querySelector('#form-message').textContent = error.message;
  }
});

document.querySelectorAll('.nav-button').forEach((button) => button.addEventListener('click', () => {
  table = button.dataset.table;
  document.querySelectorAll('.nav-button').forEach((item) => item.classList.toggle('active', item === button));
  renderForm();
  loadRows();
}));

document.querySelector('#logout').addEventListener('click', async () => {
  await request('logout', { method: 'POST', body: '{}' });
  sessionStorage.removeItem('csrf');
  location.href = 'login.html';
});

(async () => {
  await checkSession();
  renderForm();
  loadRows();
})();
