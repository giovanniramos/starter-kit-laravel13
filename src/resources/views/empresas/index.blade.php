@extends('layouts.app')

@section('title', 'Empresas — ' . config('app.name', 'Projeto Integrador'))

@push('scripts')
    @vite(['resources/js/empresas.js'])
@endpush

@section('topbar_actions')
    <button onclick="abrirModalCriar()"
            class="inline-flex items-center gap-2 rn-btn-primary px-3.5 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold cursor-pointer">
        <span class="material-symbols-outlined text-[19px]">add_circle</span>
        <span class="hidden sm:inline">Nova Empresa</span>
    </button>
@endsection

@section('content')
    <section class="mb-6 flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[var(--text-primary)]">Empresas</h2>
            <p class="mt-1 text-sm text-[var(--text-secondary)]">Consulte e gerencie os dados cadastrais das empresas.</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-[var(--text-muted)]">
            <span class="material-symbols-outlined text-base">sync</span>
            <span>Dados atualizados pela API</span>
        </div>
    </section>

    <section class="rn-card overflow-hidden" aria-label="Listagem de empresas">
        <div class="border-b border-[var(--border-subtle)] px-4 sm:px-6">
            <div class="flex gap-5 overflow-x-auto" role="tablist" aria-label="Filtro de status">
                <button type="button" data-filter-status="all" aria-pressed="true" class="company-tab" role="tab">
                    Todas <span id="kpiTotal" class="company-tab-count">0</span>
                </button>
                <button type="button" data-filter-status="active" aria-pressed="false" class="company-tab" role="tab">
                    Ativas <span id="kpiAtivas" class="company-tab-count">0</span>
                </button>
                <button type="button" data-filter-status="inactive" aria-pressed="false" class="company-tab" role="tab">
                    Inativas <span id="kpiInativas" class="company-tab-count">0</span>
                </button>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-b border-[var(--border-subtle)] p-4 sm:flex-row sm:items-center sm:px-6">
            <label class="relative block min-w-0 flex-1">
                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-[var(--text-muted)]">search</span>
                <input type="search" id="campoBusca" placeholder="Buscar por empresa, CNPJ ou cidade..." aria-label="Buscar empresas"
                       class="rn-input w-full py-2.5 pl-11 pr-4 text-sm">
            </label>
            <span class="inline-flex items-center gap-2 rounded-xl border border-[var(--border-subtle)] px-3.5 py-2.5 text-xs font-medium text-[var(--text-secondary)]">
                <span class="material-symbols-outlined text-base">filter_list</span>
                Cadastro de empresas
            </span>
        </div>

        <div class="overflow-x-auto" aria-live="polite">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-[var(--bg-input)]/70 text-[11px] uppercase tracking-wide text-[var(--text-secondary)]">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 font-semibold">Empresa</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold">CNPJ</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold">Localização</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold">Contato</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold">Situação</th>
                        <th scope="col" class="px-6 py-3.5 text-right font-semibold">Ações</th>
                    </tr>
                </thead>
                <tbody id="listaEmpresas" class="divide-y divide-[var(--border-subtle)]">
                    @for ($i = 0; $i < 5; $i++)
                        <tr class="animate-pulse">
                            <td class="px-6 py-5"><div class="h-4 w-48 rounded bg-[var(--bg-input)]"></div></td>
                            <td class="px-4 py-5"><div class="h-4 w-36 rounded bg-[var(--bg-input)]"></div></td>
                            <td class="px-4 py-5"><div class="h-4 w-28 rounded bg-[var(--bg-input)]"></div></td>
                            <td class="px-4 py-5"><div class="h-4 w-36 rounded bg-[var(--bg-input)]"></div></td>
                            <td class="px-4 py-5"><div class="h-6 w-16 rounded-full bg-[var(--bg-input)]"></div></td>
                            <td class="px-6 py-5"></td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('modals')
    <!-- React Native Bottom-Sheet / Modal Dialog -->
    <div id="modalEmpresa"
         class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-slate-950/60 backdrop-blur-xs p-0 sm:p-4">
        <div class="rn-card w-full max-w-lg rounded-t-[30px] sm:rounded-[28px] overflow-hidden border border-[var(--border-subtle)] shadow-2xl">
            <!-- Native Sheet Grabber Handle (Mobile) -->
            <div class="pt-3 pb-1 flex justify-center sm:hidden">
                <span class="w-10 h-1.5 rounded-full bg-[var(--border-strong)]"></span>
            </div>

            <div class="px-6 pt-4 sm:pt-6 pb-4 flex items-center justify-between border-b border-[var(--border-subtle)]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl rn-btn-soft flex items-center justify-center">
                        <span class="material-symbols-outlined" id="modalIcone">domain_add</span>
                    </div>
                    <div>
                        <h3 id="modalTitulo" class="text-lg font-bold text-[var(--text-primary)]">Nova Empresa</h3>
                        <p class="text-xs text-[var(--text-secondary)]">Preencha os dados cadastrais</p>
                    </div>
                </div>
                <button onclick="fecharModal()"
                        class="w-9 h-9 rounded-full flex items-center justify-center hover:bg-[var(--bg-input)] text-[var(--text-secondary)] cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form id="formEmpresa" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
                <input type="hidden" id="empresaId">
                <div id="errosValidacao"
                     class="hidden p-3.5 rounded-2xl bg-[var(--danger-bg)] text-[var(--danger-text)] text-xs space-y-1 font-medium"></div>

                <div>
                    <label for="razao_social" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Razão Social *</label>
                    <input type="text" id="razao_social" required placeholder="Ex: TechFrost Soluções S.A."
                           class="rn-input w-full px-4 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nome_fantasia" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Nome Fantasia</label>
                        <input type="text" id="nome_fantasia" placeholder="Ex: TechFrost"
                               class="rn-input w-full px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="cnpj" class="text-xs font-semibold text-[var(--text-secondary)]">CNPJ *</label>
                            <button type="button" id="btnConsultarCnpj" onclick="consultarCnpj()"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--accent-primary)] transition hover:opacity-75">
                                <span class="material-symbols-outlined text-[16px]">search</span>
                                Consultar CNPJ
                            </button>
                        </div>
                        <input type="text" id="cnpj" placeholder="00.000.000/0001-00" required
                               class="rn-input font-mono-code w-full px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">E-mail</label>
                        <input type="email" id="email" placeholder="contato@empresa.com.br"
                               class="rn-input w-full px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="telefone" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Telefone</label>
                        <input type="text" id="telefone" placeholder="(65) 99999-9999"
                               class="rn-input w-full px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-2">
                        <label for="cidade" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Cidade</label>
                        <input type="text" id="cidade" placeholder="Cuiabá"
                               class="rn-input w-full px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="uf" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">UF</label>
                        <input type="text" id="uf" maxlength="2" placeholder="MT"
                               class="rn-input w-full px-4 py-2.5 text-sm uppercase">
                    </div>
                </div>

                <label for="ativo" class="flex items-center justify-between p-3.5 rounded-2xl bg-[var(--bg-input)] cursor-pointer">
                    <div>
                        <span class="block text-sm font-semibold text-[var(--text-primary)]">Empresa Ativa</span>
                        <span class="block text-xs text-[var(--text-secondary)]">Habilita operações na API</span>
                    </div>
                    <input type="checkbox" id="ativo" checked class="w-5 h-5 accent-[var(--accent-primary)] rounded cursor-pointer">
                </label>

                <div class="pt-4 flex justify-end gap-2.5 border-t border-[var(--border-subtle)]">
                    <button type="button" onclick="fecharModal()"
                            class="px-5 py-2.5 rounded-2xl text-sm font-semibold text-[var(--text-secondary)] hover:bg-[var(--bg-input)] transition cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="rn-btn-primary px-6 py-2.5 text-sm font-semibold cursor-pointer">
                        Salvar Empresa
                    </button>
                </div>
            </form>
        </div>
    </div>
@endpush
