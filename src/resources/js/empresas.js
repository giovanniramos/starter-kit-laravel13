const API_URL = '/api/empresas';
let empresasCache = [];
let filtroStatusAtual = 'all';
let timerBusca = null;

document.addEventListener('DOMContentLoaded', () => {
    carregarEmpresas();

    const campoBusca = document.getElementById('campoBusca');
    if (campoBusca) {
        campoBusca.addEventListener('input', (e) => {
            clearTimeout(timerBusca);
            timerBusca = setTimeout(() => carregarEmpresas(e.target.value), 280);
        });
    }

    document.querySelectorAll('[data-filter-status]').forEach((btn) => {
        btn.addEventListener('click', () => {
            filtroStatusAtual = btn.getAttribute('data-filter-status') || 'all';
            document.querySelectorAll('[data-filter-status]').forEach((b) => {
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
            renderizarLista();
        });
    });

    const form = document.getElementById('formEmpresa');
    if (form) {
        form.addEventListener('submit', salvarEmpresa);
    }
});

function obterIniciais(nome = '') {
    const partes = nome.trim().split(/\s+/).filter(Boolean);
    if (partes.length === 0) return 'EM';
    if (partes.length === 1) return partes[0].slice(0, 2).toUpperCase();
    return (partes[0][0] + partes[1][0]).toUpperCase();
}

function escaparHtml(valor) {
    if (valor === null || valor === undefined) return '';
    return String(valor)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function atualizarKPIs(lista) {
    const total = lista.length;
    const ativas = lista.filter((e) => Boolean(e.ativo)).length;
    const inativas = total - ativas;

    const elTotal = document.getElementById('kpiTotal');
    const elAtivas = document.getElementById('kpiAtivas');
    const elInativas = document.getElementById('kpiInativas');

    if (elTotal) elTotal.textContent = total;
    if (elAtivas) elAtivas.textContent = ativas;
    if (elInativas) elInativas.textContent = inativas;
}

async function carregarEmpresas(search = '') {
    const container = document.getElementById('listaEmpresas');
    const url = search ? `${API_URL}?search=${encodeURIComponent(search)}` : API_URL;

    try {
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        const json = await response.json();
        empresasCache = json.data || [];

        atualizarKPIs(empresasCache);
        renderizarLista();
    } catch {
        if (container) {
            container.innerHTML = `
                <div class="rn-card col-span-full p-10 text-center">
                    <span class="material-symbols-outlined text-4xl text-[var(--danger-text)] mb-2">cloud_off</span>
                    <p class="text-sm font-semibold text-[var(--danger-text)]">Não foi possível consultar a API REST.</p>
                </div>`;
        }
    }
}

function renderizarLista() {
    const container = document.getElementById('listaEmpresas');
    if (!container) return;

    const filtradas = empresasCache.filter((emp) => {
        if (filtroStatusAtual === 'active') return Boolean(emp.ativo);
        if (filtroStatusAtual === 'inactive') return !emp.ativo;
        return true;
    });

    if (filtradas.length === 0) {
        container.innerHTML = `
            <div class="rn-card col-span-full p-12 text-center">
                <div class="w-14 h-14 rounded-2xl rn-btn-soft mx-auto flex items-center justify-center mb-3">
                    <span class="material-symbols-outlined text-3xl">domain_disabled</span>
                </div>
                <h3 class="text-base font-bold text-[var(--text-primary)]">Nenhuma empresa encontrada</h3>
                <p class="text-xs text-[var(--text-secondary)] mt-1">Tente ajustar o termo de busca ou cadastre uma nova empresa.</p>
            </div>`;
        return;
    }

    container.innerHTML = filtradas.map((emp) => {
        const iniciais = obterIniciais(emp.nome_fantasia || emp.razao_social);
        const localizacao = emp.cidade ? `${escaparHtml(emp.cidade)}${emp.uf ? '/' + escaparHtml(emp.uf) : ''}` : 'Local não informado';

        return `
            <article class="rn-card rn-card-interactive p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 rounded-2xl shrink-0 flex items-center justify-center font-bold text-sm text-white shadow-sm"
                             style="background: var(--accent-gradient);">
                            ${escaparHtml(iniciais)}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-[var(--text-primary)] truncate" title="${escaparHtml(emp.razao_social)}">
                                ${escaparHtml(emp.razao_social)}
                            </h3>
                            <p class="text-xs text-[var(--text-secondary)] truncate">
                                ${emp.nome_fantasia ? escaparHtml(emp.nome_fantasia) : 'Sem nome fantasia'}
                            </p>
                        </div>
                    </div>

                    ${emp.ativo
                        ? `<span class="rn-pill-active shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold">
                               <span class="w-1.5 h-1.5 rounded-full bg-current"></span>Ativa
                           </span>`
                        : `<span class="rn-pill-inactive shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold">
                               <span class="w-1.5 h-1.5 rounded-full bg-current"></span>Inativa
                           </span>`
                    }
                </div>

                <!-- Metadata Chips Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs bg-[var(--bg-input)] p-3.5 rounded-2xl">
                    <div class="flex items-center gap-2 text-[var(--text-secondary)] truncate">
                        <span class="material-symbols-outlined text-[16px] text-[var(--accent-primary)]">badge</span>
                        <span class="font-mono-code truncate">${escaparHtml(emp.cnpj)}</span>
                    </div>
                    <div class="flex items-center gap-2 text-[var(--text-secondary)] truncate">
                        <span class="material-symbols-outlined text-[16px] text-[var(--accent-primary)]">location_on</span>
                        <span class="truncate">${localizacao}</span>
                    </div>
                    <div class="flex items-center gap-2 text-[var(--text-secondary)] truncate">
                        <span class="material-symbols-outlined text-[16px] text-[var(--accent-primary)]">mail</span>
                        <span class="truncate">${emp.email ? escaparHtml(emp.email) : '—'}</span>
                    </div>
                    <div class="flex items-center gap-2 text-[var(--text-secondary)] truncate">
                        <span class="material-symbols-outlined text-[16px] text-[var(--accent-primary)]">call</span>
                        <span class="truncate">${emp.telefone ? escaparHtml(emp.telefone) : '—'}</span>
                    </div>
                </div>

                <!-- Card Footer Actions -->
                <div class="flex items-center justify-between pt-1 border-t border-[var(--border-subtle)]">
                    <span class="text-[11px] font-mono-code text-[var(--text-muted)]">ID #${emp.id}</span>
                    <div class="flex items-center gap-1.5">
                        <button onclick="abrirModalEditar(${emp.id})"
                                class="rn-btn-soft inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold cursor-pointer">
                            <span class="material-symbols-outlined text-[16px]">edit</span>
                            Editar
                        </button>
                        <button onclick="excluirEmpresa(${emp.id})"
                                title="Excluir empresa"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-[var(--text-secondary)] hover:bg-[var(--danger-bg)] hover:text-[var(--danger-text)] transition cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                </div>
            </article>
        `;
    }).join('');
}

window.abrirModalCriar = function () {
    document.getElementById('formEmpresa').reset();
    document.getElementById('empresaId').value = '';
    document.getElementById('ativo').checked = true;
    document.getElementById('modalTitulo').textContent = 'Nova Empresa';
    document.getElementById('modalIcone').textContent = 'domain_add';
    document.getElementById('errosValidacao').classList.add('hidden');
    exibirModal();
};

window.abrirModalEditar = function (id) {
    const emp = empresasCache.find((e) => e.id === id);
    if (!emp) return;

    document.getElementById('empresaId').value = emp.id;
    document.getElementById('razao_social').value = emp.razao_social || '';
    document.getElementById('nome_fantasia').value = emp.nome_fantasia || '';
    document.getElementById('cnpj').value = emp.cnpj || '';
    document.getElementById('email').value = emp.email || '';
    document.getElementById('telefone').value = emp.telefone || '';
    document.getElementById('cidade').value = emp.cidade || '';
    document.getElementById('uf').value = emp.uf || '';
    document.getElementById('ativo').checked = Boolean(emp.ativo);

    document.getElementById('modalTitulo').textContent = 'Editar Empresa';
    document.getElementById('modalIcone').textContent = 'edit_square';
    document.getElementById('errosValidacao').classList.add('hidden');
    exibirModal();
};

function exibirModal() {
    const modal = document.getElementById('modalEmpresa');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

window.fecharModal = function () {
    const modal = document.getElementById('modalEmpresa');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

async function salvarEmpresa(e) {
    e.preventDefault();
    const id = document.getElementById('empresaId').value;
    const metodo = id ? 'PUT' : 'POST';
    const url = id ? `${API_URL}/${id}` : API_URL;

    const payload = {
        razao_social: document.getElementById('razao_social').value,
        nome_fantasia: document.getElementById('nome_fantasia').value || null,
        cnpj: document.getElementById('cnpj').value,
        email: document.getElementById('email').value || null,
        telefone: document.getElementById('telefone').value || null,
        cidade: document.getElementById('cidade').value || null,
        uf: document.getElementById('uf').value.toUpperCase() || null,
        ativo: document.getElementById('ativo').checked,
    };

    const boxErros = document.getElementById('errosValidacao');
    boxErros.classList.add('hidden');

    const response = await fetch(url, {
        method: metodo,
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
        },
        body: JSON.stringify(payload),
    });

    if (response.status === 422) {
        const erroJson = await response.json();
        const mensagens = Object.values(erroJson.errors).flat();
        boxErros.innerHTML = mensagens.map((msg) => `<div>• ${escaparHtml(msg)}</div>`).join('');
        boxErros.classList.remove('hidden');
        return;
    }

    if (response.ok) {
        fecharModal();
        mostrarSnackbar(id ? 'Empresa atualizada com sucesso!' : 'Empresa cadastrada com sucesso!');
        carregarEmpresas(document.getElementById('campoBusca').value);
    }
}

window.excluirEmpresa = async function (id) {
    const emp = empresasCache.find((e) => e.id === id);
    if (!emp || !confirm(`Deseja realmente excluir "${emp.razao_social}"?`)) return;

    const response = await fetch(`${API_URL}/${id}`, {
        method: 'DELETE',
        headers: { Accept: 'application/json' },
    });

    if (response.ok) {
        mostrarSnackbar('Empresa removida.');
        carregarEmpresas(document.getElementById('campoBusca').value);
    }
};

function mostrarSnackbar(texto) {
    const snack = document.getElementById('snackbar');
    document.getElementById('snackbarTexto').textContent = texto;
    snack.classList.remove('hidden');
    snack.classList.add('flex');
    setTimeout(() => {
        snack.classList.add('hidden');
        snack.classList.remove('flex');
    }, 3500);
}
