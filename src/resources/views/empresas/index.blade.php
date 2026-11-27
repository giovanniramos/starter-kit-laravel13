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
    <!-- React Native Hero Summary Banner (Cold Gradient Card) -->
    <section class="rn-hero-banner p-6 sm:p-7 text-white mb-6 relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/15 backdrop-blur-md mb-3">
                    <span class="material-symbols-outlined text-[15px]">bolt</span>
                    Sincronizado com <code class="font-mono-code">/api/empresas</code>
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Diretório Corporativo</h2>
                <p class="text-xs sm:text-sm text-white/80 mt-1 max-w-lg">
                    Gerencie empresas com experiência fluida inspirada em apps nativos. Alterne os temas frios no topo a qualquer momento.
                </p>
            </div>

            <!-- Live KPI Pills -->
            <div class="grid grid-cols-3 gap-2.5 sm:gap-3 min-w-[260px]">
                <div class="bg-white/15 backdrop-blur-md rounded-2xl p-3 text-center border border-white/15">
                    <span class="block text-[11px] uppercase tracking-wider text-white/75">Total</span>
                    <strong id="kpiTotal" class="text-xl sm:text-2xl font-bold">—</strong>
                </div>
                <div class="bg-white/15 backdrop-blur-md rounded-2xl p-3 text-center border border-white/15">
                    <span class="block text-[11px] uppercase tracking-wider text-emerald-200">Ativas</span>
                    <strong id="kpiAtivas" class="text-xl sm:text-2xl font-bold text-emerald-100">—</strong>
                </div>
                <div class="bg-white/15 backdrop-blur-md rounded-2xl p-3 text-center border border-white/15">
                    <span class="block text-[11px] uppercase tracking-wider text-white/75">Inativas</span>
                    <strong id="kpiInativas" class="text-xl sm:text-2xl font-bold text-white/90">—</strong>
                </div>
            </div>
        </div>

        <!-- Decorative blurred circles -->
        <div class=" -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-2xl pointer-events-none absolute"></div>
        <div class=" -left-10 -bottom-12 w-40 h-40 rounded-full bg-sky-300/15 blur-2xl pointer-events-none absolute"></div>
    </section>

    <!-- Search & Filter Bar (React Native SearchHeader) -->
    <section class="rn-card p-3.5 sm:p-4 mb-6 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[var(--text-muted)]">search</span>
            <input type="text"
                   id="campoBusca"
                   placeholder="Buscar por razão social, nome fantasia, CNPJ ou cidade..."
                   class="rn-input w-full pl-11 pr-4 py-3 text-sm">
        </div>

        <!-- Filter Chips -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0" role="tablist" aria-label="Filtro de status">
            <button type="button"
                    data-filter-status="all"
                    aria-pressed="true"
                    class="rn-theme-chip px-3.5 py-2 text-xs font-medium cursor-pointer whitespace-nowrap">
                Todas
            </button>
            <button type="button"
                    data-filter-status="active"
                    aria-pressed="false"
                    class="rn-theme-chip px-3.5 py-2 text-xs font-medium cursor-pointer whitespace-nowrap">
                Ativas
            </button>
            <button type="button"
                    data-filter-status="inactive"
                    aria-pressed="false"
                    class="rn-theme-chip px-3.5 py-2 text-xs font-medium cursor-pointer whitespace-nowrap">
                Inativas
            </button>
        </div>
    </section>

    <!-- React Native FlatList Style Card Grid -->
    <section aria-live="polite">
        <div id="listaEmpresas" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Skeleton Loading Cards -->
            @for ($i = 0; $i < 4; $i++)
                <div class="rn-card p-5 animate-pulse">
                    <div class="flex items-center gap-3.5 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-[var(--bg-input)]"></div>
                        <div class="flex-1 space-y-2">
                            <div class="h-4 bg-[var(--bg-input)] rounded w-3/4"></div>
                            <div class="h-3 bg-[var(--bg-input)] rounded w-1/2"></div>
                        </div>
                    </div>
                    <div class="h-3 bg-[var(--bg-input)] rounded w-full mb-2"></div>
                    <div class="h-3 bg-[var(--bg-input)] rounded w-2/3"></div>
                </div>
            @endfor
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
                        <label for="cnpj" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">CNPJ *</label>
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
