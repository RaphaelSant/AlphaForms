<?php
// Inclui os arquivos de configuração e funções
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/functions.php';

// Obtém a rota da URL. Ex: /login, /dashboard
$route = $_GET['route'] ?? '';

// --- Lógica de Ações ---
// Verifica se a rota é uma ação que precisa ser processada antes de carregar a view
if ($route === 'login') {
    handleLoginRequest($pdo);
} elseif ($route === 'logout') {
    handleLogoutRequest();
}

// --- Lógica de Ações ---
if ($route === 'pacientes/novo' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    handlePacienteAddRequest($pdo);
}
// AÇÃO PARA ATUALIZAR O PACIENTE
elseif (preg_match('/^pacientes\/editar\/(\d+)$/', $route, $matches) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pacienteId = $matches[1];
    handlePacienteUpdateRequest($pdo, $pacienteId);
}
// AÇÃO PARA EXCLUIR O PACIENTE
elseif (preg_match('/^pacientes\/excluir\/(\d+)$/', $route, $matches) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pacienteId = $matches[1];
    handlePacienteDeleteRequest($pdo, $pacienteId);
}
// AÇÃO PARA GERAR O LINK (CORRIGIDA)
elseif (preg_match('/^pacientes\/gerar-link\/(\d+)$/', $route, $matches) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pacienteId = $matches[1];
    // CORREÇÃO: Chamando a função correta
    handleTokenCreationRequest($pdo, $pacienteId);
}
// NOVA ROTA "API" PARA BUSCAR TOKENS DE UM PACIENTE (MÉTODO GET)
elseif (preg_match('/^pacientes\/tokens\/(\d+)$/', $route, $matches) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $pacienteId = $matches[1];
    // Define que a resposta será em formato JSON
    header('Content-Type: application/json');
    // Busca os tokens e os imprime como JSON para o JavaScript ler
    echo json_encode(getTokensByPacienteId($pdo, $pacienteId));
    // Encerra o script para não carregar nenhuma página HTML
    exit;
}

// --- Roteamento de Views ---
// A MUDANÇA É AQUI: trocamos switch ($route) por switch (true)
switch (true) {
    case $route === '':
    case $route === 'login':
        if (isset($_SESSION['user_id'])) {
            $redirect_url = ($_SESSION['user_profile'] === 'admin') ? '/admin/dashboard' : '/dashboard';
            header('Location: ' . BASE_URL . $redirect_url);
            exit;
        }
        require __DIR__ . '/src/views/login.php';
        break;

    case $route === 'dashboard':
        require __DIR__ . '/src/views/dashboard.php';
        break;

    case $route === 'admin/dashboard':
        require __DIR__ . '/src/views/admin-dashboard.php';
        break;

    case $route === 'pacientes':
        require __DIR__ . '/src/views/pacientes-listar.php';
        break;

    case $route === 'pacientes/novo':
        require __DIR__ . '/src/views/pacientes-novo.php';
        break;

    // NOVA ROTA PARA O QUESTIONÁRIO PÚBLICO
    case preg_match('/^questionario\/([a-f0-9]{64})$/', $route, $matches):
        $token = $matches[1];
        require __DIR__ . '/src/views/questionario-responder.php';
        break;

    // Agora esta rota funcionará corretamente
    case preg_match('/^pacientes\/editar\/(\d+)$/', $route, $matches):
        $pacienteId = $matches[1];
        require __DIR__ . '/src/views/pacientes-editar.php';
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/src/views/404.php';
        break;
}