<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresas — {{ config('app.name', 'Projeto Integrador') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/empresas.js'])

    <style>
        body { font-family: 'Roboto', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-[#F7F9FC] text-[#191C20] min-h-screen antialiased">

    <header class="sticky top-0 z-30 bg-[#F7F9FC]/90 backdrop-blur-md border-b border-[#DFE2EB]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#D3E3FD] text-[#041E49] flex items-center justify-center">
                    <span class="material-symbols-outlined">apartment</span>
                </div>
                <div>
                    <h1 class="text-lg font-medium tracking-tight text-[#191C20]">{{ config('app.name') }}</h1>
                    <p class="text-xs text-[#43474E]">Gestão de Empresas via API REST</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="/api/empresas" target="_blank"
                   class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-medium text-[#0B57D0] hover:bg-[#0B57D0]/10 transition">
                    <span class="material-symbols-outlined text-[18px]">api</span>
                    Ver JSON da API
                </a>
                <button onclick="abrirModalCriar()"
                        class="inline-flex items-center gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white px-5 py-2.5 rounded-full text-sm font-medium shadow-sm hover:shadow transition cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    Nova Empresa
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-normal text-[#191C20]">Empresas Cadastradas</h2>
                <p class="text-sm text-[#43474E] mt-0.5">Consultando em tempo real o endpoint <code class="bg-[#E1E2E8] px-1.5 py-0.5 rounded text-xs">/api/empresas</code></p>
            </div>

            <div class="relative w-full md:w-96">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#43474E]">search</span>
                <input type="text" id="campoBusca" placeholder="Buscar por razão social, CNPJ ou cidade..."
                       class="w-full pl-12 pr-4 py-3 bg-[#E9EEF6] focus:bg-white text-sm text-[#191C20] placeholder-[#43474E] rounded-full border border-transparent focus:border-[#0B57D0] focus:outline-none transition">
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-[#DFE2EB] shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#DFE2EB] bg-[#F0F4F9] text-xs font-medium uppercase tracking-wider text-[#43474E]">
                            <th class="py-4 px-6">Empresa</th>
                            <th class="py-4 px-6">CNPJ</th>
                            <th class="py-4 px-6">Contato</th>
                            <th class="py-4 px-6">Localização</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaEmpresas" class="divide-y divide-[#DFE2EB] text-sm">
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#43474E]">Carregando empresas da API...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="modalEmpresa" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-xs p-4">
        <div class="bg-[#F7F9FC] w-full max-w-lg rounded-[28px] shadow-xl border border-[#DFE2EB] overflow-hidden">
            <div class="px-6 pt-6 pb-4 flex items-center justify-between border-b border-[#DFE2EB]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#D3E3FD] text-[#041E49] flex items-center justify-center">
                        <span class="material-symbols-outlined" id="modalIcone">domain_add</span>
                    </div>
                    <h3 id="modalTitulo" class="text-xl font-normal text-[#191C20]">Nova Empresa</h3>
                </div>
                <button onclick="fecharModal()" class="p-2 rounded-full hover:bg-black/5 text-[#43474E] cursor-pointer">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="formEmpresa" class="p-6 space-y-4">
                <input type="hidden" id="empresaId">
                <div id="errosValidacao" class="hidden p-3.5 rounded-2xl bg-[#FFDAD6] text-[#410002] text-xs space-y-1"></div>

                <div>
                    <label class="block text-xs font-medium text-[#43474E] mb-1">Razão Social *</label>
                    <input type="text" id="razao_social" required
                           class="w-full px-4 py-2.5 bg-white rounded-xl border border-[#73777F] focus:border-[#0B57D0] focus:ring-1 focus:ring-[#0B57D0] focus:outline-none text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#43474E] mb-1">Nome Fantasia</label>
                        <input type="text" id="nome_fantasia"
                               class="w-full px-4 py-2.5 bg-white rounded-xl border border-[#73777F] focus:border-[#0B57D0] focus:ring-1 focus:ring-[#0B57D0] focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#43474E] mb-1">CNPJ *</label>
                        <input type="text" id="cnpj" placeholder="00.000.000/0001-00" required
                               class="w-full px-4 py-2.5 bg-white rounded-xl border border-[#73777F] focus:border-[#0B57D0] focus:ring-1 focus:ring-[#0B57D0] focus:outline-none text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#43474E] mb-1">E-mail</label>
                        <input type="email" id="email"
                               class="w-full px-4 py-2.5 bg-white rounded-xl border border-[#73777F] focus:border-[#0B57D0] focus:ring-1 focus:ring-[#0B57D0] focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#43474E] mb-1">Telefone</label>
                        <input type="text" id="telefone" placeholder="(65) 99999-9999"
                               class="w-full px-4 py-2.5 bg-white rounded-xl border border-[#73777F] focus:border-[#0B57D0] focus:ring-1 focus:ring-[#0B57D0] focus:outline-none text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-[#43474E] mb-1">Cidade</label>
                        <input type="text" id="cidade"
                               class="w-full px-4 py-2.5 bg-white rounded-xl border border-[#73777F] focus:border-[#0B57D0] focus:ring-1 focus:ring-[#0B57D0] focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#43474E] mb-1">UF</label>
                        <input type="text" id="uf" maxlength="2" placeholder="MT"
                               class="w-full px-4 py-2.5 bg-white rounded-xl border border-[#73777F] focus:border-[#0B57D0] focus:ring-1 focus:ring-[#0B57D0] focus:outline-none text-sm uppercase">
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="ativo" checked class="w-4 h-4 accent-[#0B57D0] rounded cursor-pointer">
                    <label for="ativo" class="text-sm text-[#191C20] cursor-pointer">Empresa ativa no sistema</label>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-[#DFE2EB]">
                    <button type="button" onclick="fecharModal()"
                            class="px-5 py-2.5 rounded-full text-sm font-medium text-[#0B57D0] hover:bg-[#0B57D0]/10 transition cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full text-sm font-medium bg-[#0B57D0] hover:bg-[#0842A0] text-white shadow-xs transition cursor-pointer">
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="snackbar" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 hidden bg-[#2E3135] text-[#F0F1F5] px-5 py-3.5 rounded-xl shadow-lg text-sm items-center gap-3">
        <span id="snackbarTexto"></span>
    </div>
</body>
</html>
