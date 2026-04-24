<?php

/**
 * Aplicação: Landing Page + Fluxo de Contratação de Serviços de IA
 * Desenvolvedor: Especialista em IA e Dados
 * Arquitetura: Arquivo único (Single File Application)
 */

// 1. Configurações e Dados
$whatsapp_number = "5511999999999"; // Substitua pelo número real do WhatsApp (com código do país, sem espaços ou símbolos)

$servicos = [
    1 => ['nome' => 'Dashboard', 'preco' => 200, 'suporte' => 50, 'desc' => 'Visualização de dados profissional e intuitiva.'],
    2 => ['nome' => 'Dashboard + SQL', 'preco' => 500, 'suporte' => 100, 'desc' => 'Integração direta com banco de dados e consultas otimizadas.'],
    3 => ['nome' => 'Agentes de IA', 'preco' => 1000, 'suporte' => 200, 'desc' => 'Automação inteligente para processos repetitivos.'],
    4 => ['nome' => 'IA Robusta + DB', 'preco' => 2000, 'suporte' => 500, 'desc' => 'Solução completa de IA com infraestrutura de dados escalável.']
];

// 2. Lógica de Navegação e Ações
$step = isset($_GET['step']) ? $_GET['step'] : 'start';
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Processamento do Checkout (Redirecionamento WhatsApp)
if ($action === 'checkout') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id && isset($servicos[$id])) {
        $servico = $servicos[$id];
        $mensagem = "Olá! Vi seu portfólio de IA e Dados e tenho interesse no serviço: " . $servico['nome'] . ".";
        $url_whatsapp = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($mensagem);

        header("Location: " . $url_whatsapp);
        exit;
    } else {
        header("Location: index.php?step=services&error=invalid_service");
        exit;
    }
}

// Validação básica de navegação
$allowed_steps = ['start', 'bio', 'services'];
if (!in_array($step, $allowed_steps)) {
    $step = 'start';
}

?>
<!DOCTYPE html>
<html lang="pt-br" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Especialista em IA & Dados | Soluções Inteligentes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .gradient-text {
            background: linear-gradient(90deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>

<body class="bg-[#0f172a] text-slate-200 min-h-screen flex flex-col items-center justify-center p-4">

    <div class="max-w-4xl w-full">

        <!-- Header / Logo -->
        <header class="text-center mb-12">
            <h1 class="text-4xl font-bold tracking-tight mb-2">
                <span class="gradient-text">AI & DATA</span> SOLUTIONS
            </h1>
            <p class="text-slate-400">Transformando dados em inteligência competitiva.</p>
        </header>

        <main class="glass rounded-3xl p-8 md:p-12 shadow-2xl">

            <?php if ($step === 'start'): ?>
                <!-- PASSO 1: INICIAL -->
                <div class="text-center space-y-8">
                    <h2 class="text-2xl md:text-3xl font-semibold">Automatize processos, dashboards e IA para escalar seu negócio.</h2>
                    <p class="text-lg text-slate-300">Você já conhece a trajetória e o trabalho do nosso especialista?</p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                        <a href="?step=services" class="px-8 py-4 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-blue-500/20">
                            Sim, ver serviços
                        </a>
                        <a href="?step=bio" class="px-8 py-4 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl transition-all border border-slate-700">
                            Não, quero conhecer
                        </a>
                    </div>
                </div>

            <?php elseif ($step === 'bio'): ?>
                <!-- PASSO 2: BIO -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-16 h-16 ... flex items-center justify-center text-2xl font-bold">
                            LH </div>
                        <div>
                            <h2 class="text-2xl font-bold">Especialista em IA & Dados</h2>
                            <p class="text-blue-400">Backend Developer & Data Architect</p>
                        </div>
                    </div>

                    <div class="prose prose-invert max-w-none text-slate-300 space-y-4">
                        <p>Com mais de 10 anos de experiência no mercado de tecnologia, foco no desenvolvimento de ecossistemas robustos que utilizam Inteligência Artificial para otimizar processos de negócio.</p>
                        <p>Minha especialidade reside na criação de pipelines de dados eficientes, dashboards analíticos de alta performance e integração de LLMs (Large Language Models) em fluxos de trabalho corporativos.</p>
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-4">
                            <li class="flex items-center gap-2">
                                <span class="text-blue-500">✓</span> PHP / Laravel / Python
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-500">✓</span> SQL & NoSQL Databases
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-500">✓</span> OpenAI / LangChain / Agents
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-blue-500">✓</span> Data Visualization (PowerBI/Custom)
                            </li>
                        </ul>
                    </div>

                    <div class="pt-8 flex justify-end">
                        <a href="?step=services" class="px-8 py-4 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition-all flex items-center gap-2">
                            Conhecer Serviços
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>

            <?php elseif ($step === 'services'): ?>
                <!-- PASSO 3: SERVIÇOS -->
                <div class="space-y-8">
                    <div class="text-center">
                        <h2 class="text-3xl font-bold mb-2">Nossos Serviços</h2>
                        <p class="text-slate-400">Selecione a solução ideal para o seu momento atual.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach ($servicos as $id => $s): ?>
                            <div class="glass p-6 rounded-2xl border border-slate-800 hover:border-blue-500/50 transition-colors group">
                                <h3 class="text-xl font-bold mb-2 group-hover:text-blue-400 transition-colors"><?php echo $s['nome']; ?></h3>
                                <p class="text-sm text-slate-400 mb-4 h-10"><?php echo $s['desc']; ?></p>

                                <div class="flex justify-between items-end mt-6">
                                    <div>
                                        <span class="text-xs text-slate-500 block uppercase tracking-wider">Investimento</span>
                                        <span class="text-2xl font-bold text-white">R$ <?php echo number_format($s['preco'], 0, ',', '.'); ?></span>
                                        <span class="text-xs text-slate-400 block">+ R$ <?php echo $s['suporte']; ?>/mês suporte</span>
                                    </div>
                                    <a href="?action=checkout&id=<?php echo $id; ?>" class="px-4 py-2 bg-slate-800 hover:bg-blue-600 text-white text-sm font-bold rounded-lg transition-all">
                                        Contratar
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="pt-4 text-center">
                        <a href="?step=start" class="text-slate-500 hover:text-slate-300 text-sm transition-colors underline underline-offset-4">
                            Voltar ao início
                        </a>
                    </div>
                </div>
            <?php endif; ?>

        </main>

        <!-- Footer -->
        <footer class="mt-12 text-center text-slate-500 text-sm">
            <p>&copy; <?php echo date('Y'); ?> AI & Data Solutions. Todos os direitos reservados.</p>
        </footer>

    </div>

</body>

</html>