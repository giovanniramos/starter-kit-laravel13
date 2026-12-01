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
    const ativas = lista.filter((empresa) => Boolean(empresa.ativo)).length;
    const inativas = total - ativas;

    document.getElementById('kpiTotal').textContent = total;
    document.getElementById('kpiAtivas').textContent = ativas;
    document.getElementById('kpiInativas').textContent = inativas;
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
                <tr>
                    <td colspan="6" class="px-6 py-14 text-center">
                        <span class="material-symbols-outlined text-4xl text-[var(--danger-text)]">cloud_off</span>
                        <p class="mt-2 text-sm font-semibold text-[var(--danger-text)]">Não foi possível consultar a API.</p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">Tente novamente em instantes.</p>
                    </td>
                </tr>`;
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
            <tr>
                <td colspan="6" class="px-6 py-14 text-center">
                    <span class="material-symbols-outlined text-4xl text-[var(--text-muted)]">domain_disabled</span>
                    <p class="mt-2 text-sm font-semibold text-[var(--text-primary)]">Nenhuma empresa encontrada</p>
                    <p class="mt-1 text-xs text-[var(--text-secondary)]">Tente ajustar a busca ou o filtro selecionado.</p>
                </td>
            </tr>`;
        return;
    }

    container.innerHTML = filtradas.map((emp) => {
        const nome = emp.nome_fantasia || emp.razao_social;
        const iniciais = obterIniciais(nome);
        const localizacao = emp.cidade
            ? `${escaparHtml(emp.cidade)}${emp.uf ? `/${escaparHtml(emp.uf)}` : ''}`
            : 'Não informada';
        const status = emp.ativo
            ? '<span class="rn-pill-active inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>Ativa</span>'
            : '<span class="rn-pill-inactive inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>Inativa</span>';

        return `
            <tr class="transition-colors hover:bg-[var(--bg-card-hover)]">
                <td class="px-6 py-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[var(--accent-soft)] text-xs font-bold text-[var(--accent-primary)]">${escaparHtml(iniciais)}</div>
                        <div class="min-w-0">
                            <p class="max-w-[260px] truncate font-semibold text-[var(--text-primary)]" title="${escaparHtml(emp.razao_social)}">${escaparHtml(emp.razao_social)}</p>
                            <p class="max-w-[260px] truncate text-xs text-[var(--text-secondary)]">${emp.nome_fantasia ? escaparHtml(emp.nome_fantasia) : 'Sem nome fantasia'}</p>
                        </div>
                    </div>
                </td>
                <td class="whitespace-nowrap px-4 py-4 font-mono-code text-xs text-[var(--text-secondary)]">${escaparHtml(emp.cnpj)}</td>
                <td class="whitespace-nowrap px-4 py-4 text-[var(--text-secondary)]">${localizacao}</td>
                <td class="px-4 py-4">
                    <div class="max-w-[220px]">
                        <p class="truncate text-xs text-[var(--text-primary)]" title="${escaparHtml(emp.email || '')}">${emp.email ? escaparHtml(emp.email) : 'E-mail não informado'}</p>
                        <p class="mt-1 truncate text-xs text-[var(--text-secondary)]">${emp.telefone ? escaparHtml(emp.telefone) : 'Telefone não informado'}</p>
                    </div>
                </td>
                <td class="whitespace-nowrap px-4 py-4">${status}</td>
                <td class="whitespace-nowrap px-6 py-4">
                    <div class="flex justify-end gap-1.5">
                        <button type="button" onclick="abrirModalEditar(${Number(emp.id)})" aria-label="Editar ${escaparHtml(emp.razao_social)}" title="Editar empresa"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-[var(--text-secondary)] transition hover:bg-[var(--accent-soft)] hover:text-[var(--accent-primary)]">
                            <span class="material-symbols-outlined text-[19px]">edit</span>
                        </button>
                        <button type="button" onclick="excluirEmpresa(${Number(emp.id)})" aria-label="Excluir ${escaparHtml(emp.razao_social)}" title="Excluir empresa"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-[var(--text-secondary)] transition hover:bg-[var(--danger-bg)] hover:text-[var(--danger-text)]">
                            <span class="material-symbols-outlined text-[19px]">delete</span>
                        </button>
                    </div>
                </td>
            </tr>`;
    }).join('');
}
window.consultarCnpj = async function () {
    const campoCnpj = document.getElementById('cnpj');
    const boxErros = document.getElementById('errosValidacao');
    const botao = document.getElementById('btnConsultarCnpj');
    const cnpj = campoCnpj.value.toUpperCase().replace(/[^A-Z0-9]/g, '');

    boxErros.classList.add('hidden');

    if (!/^[A-Z0-9]{12}\d{2}$/.test(cnpj)) {
        boxErros.innerHTML = '<div>Informe um CNPJ com 14 caracteres alfanum\u00e9ricos e dois n\u00fameros finais.</div>';
        boxErros.classList.remove('hidden');
        campoCnpj.focus();
        return;
    }

    const conteudoOriginal = botao.innerHTML;
    botao.disabled = true;
    botao.innerHTML = '<span class="material-symbols-outlined animate-spin text-[16px]">progress_activity</span>Consultando...';

    try {
        const response = await fetch(`/api/cnpj/${encodeURIComponent(cnpj)}`, {
            headers: { Accept: 'application/json' },
        });
        const json = await response.json();

        if (!response.ok) {
            const mensagem = response.status === 404
                ? 'CNPJ n\u00e3o encontrado na base consultada.'
                : response.status === 503
                    ? 'A consulta est\u00e1 temporariamente indispon\u00edvel. Tente novamente em instantes.'
                    : json.message || 'N\u00e3o foi poss\u00edvel consultar este CNPJ.';
            throw new Error(mensagem);
        }

        const dados = json.data || {};
        const campos = {
            razao_social: 'razao_social',
            nome_fantasia: 'nome_fantasia',
            email: 'email',
            telefone: 'telefone',
            cidade: 'cidade',
            uf: 'uf',
        };

        Object.entries(campos).forEach(([id, propriedade]) => {
            const valor = dados[propriedade];
            if (valor !== null && valor !== undefined && String(valor).trim() !== '') {
                document.getElementById(id).value = valor;
            }
        });

        mostrarSnackbar('Dados encontrados. Revise antes de salvar.');
    } catch (erro) {
        boxErros.innerHTML = `<div>${escaparHtml(erro.message || 'Falha ao consultar CNPJ.')}</div>`;
        boxErros.classList.remove('hidden');
    } finally {
        botao.disabled = false;
        botao.innerHTML = conteudoOriginal;
    }
};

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
