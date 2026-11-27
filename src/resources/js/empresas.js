const API_URL = '/api/empresas';
let empresasCache = [];
let timerBusca = null;

document.addEventListener('DOMContentLoaded', () => {
    carregarEmpresas();

    document.getElementById('campoBusca').addEventListener('input', (e) => {
        clearTimeout(timerBusca);
        timerBusca = setTimeout(() => carregarEmpresas(e.target.value), 300);
    });

    document.getElementById('formEmpresa').addEventListener('submit', salvarEmpresa);
});

async function carregarEmpresas(search = '') {
    const tbody = document.getElementById('tabelaEmpresas');
    const url = search ? `${API_URL}?search=${encodeURIComponent(search)}` : API_URL;

    try {
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        const json = await response.json();
        empresasCache = json.data || [];

        if (empresasCache.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="py-12 text-center text-[#43474E]">
                        <span class="material-symbols-outlined text-4xl block mb-2 text-[#73777F]">search_off</span>
                        Nenhuma empresa encontrada.
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = empresasCache.map(emp => `
            <tr class="hover:bg-[#F7F9FC] transition">
                <td class="py-4 px-6">
                    <div class="font-medium text-[#191C20]">${emp.razao_social}</div>
                    <div class="text-xs text-[#43474E]">${emp.nome_fantasia || '—'}</div>
                </td>
                <td class="py-4 px-6 font-mono text-xs text-[#43474E]">${emp.cnpj}</td>
                <td class="py-4 px-6">
                    <div class="text-[#191C20]">${emp.email || '—'}</div>
                    <div class="text-xs text-[#43474E]">${emp.telefone || ''}</div>
                </td>
                <td class="py-4 px-6 text-[#43474E]">
                    ${emp.cidade ? `${emp.cidade}${emp.uf ? '/' + emp.uf : ''}` : '—'}
                </td>
                <td class="py-4 px-6">
                    ${emp.ativo
                        ? '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#C4EED0] text-[#072711]">Ativa</span>'
                        : '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#E1E2E8] text-[#43474E]">Inativa</span>'
                    }
                </td>
                <td class="py-4 px-6 text-right space-x-1">
                    <button onclick="abrirModalEditar(${emp.id})" title="Editar"
                            class="p-2 rounded-full text-[#43474E] hover:bg-[#0B57D0]/10 hover:text-[#0B57D0] transition cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">edit</span>
                    </button>
                    <button onclick="excluirEmpresa(${emp.id})" title="Excluir"
                            class="p-2 rounded-full text-[#43474E] hover:bg-[#BA1A1A]/10 hover:text-[#BA1A1A] transition cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">delete</span>
                    </button>
                </td>
            </tr>
        `).join('');
    } catch {
        tbody.innerHTML = '<tr><td colspan="6" class="py-8 text-center text-[#BA1A1A]">Erro ao consultar a API.</td></tr>';
    }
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
    const emp = empresasCache.find(e => e.id === id);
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
        boxErros.innerHTML = mensagens.map(msg => `<div>• ${msg}</div>`).join('');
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
    const emp = empresasCache.find(e => e.id === id);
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
