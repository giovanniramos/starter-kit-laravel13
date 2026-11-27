<!-- React Native Style Floating Bottom Tab Bar -->
<nav aria-label="Navegação Principal"
     class="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 w-[calc(100%-2rem)] max-w-md rn-glass-bar border rounded-3xl px-3 py-2 shadow-2xl flex items-center justify-around">

    <a href="{{ route('empresas.index') }}"
       class="flex flex-col items-center justify-center gap-0.5 px-4 py-1.5 rounded-2xl text-[var(--accent-primary)] font-semibold text-[11px] transition">
        <span class="material-symbols-outlined text-[22px]">domain</span>
        <span>Empresas</span>
    </a>

    <!-- Central Floating Action Button (React Native Tab Bar Center Action) -->
    <button type="button"
            onclick="window.abrirModalCriar && window.abrirModalCriar()"
            class="rn-btn-primary -mt-7 w-13 h-13 rounded-2xl flex items-center justify-center shadow-lg cursor-pointer"
            title="Cadastrar Nova Empresa">
        <span class="material-symbols-outlined text-[26px]">add</span>
    </button>

    <a href="/api/empresas"
       target="_blank"
       class="flex flex-col items-center justify-center gap-0.5 px-4 py-1.5 rounded-2xl text-[var(--text-secondary)] hover:text-[var(--accent-primary)] font-medium text-[11px] transition">
        <span class="material-symbols-outlined text-[22px]">data_object</span>
        <span>API JSON</span>
    </a>
</nav>
