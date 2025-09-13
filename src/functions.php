<?php

function handleLoginRequest(PDO $pdo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $usuario = $_POST['usuario'] ?? null;
    $senha = $_POST['senha'] ?? null;

    if (!$usuario || !$senha) {
        $_SESSION['error_message'] = "Usuário e senha são obrigatórios.";
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, nome, senha_hash, perfil FROM usuarios WHERE usuario = :usuario");
        $stmt->execute(['usuario' => $usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($senha, $user['senha_hash'])) {
            // Login bem-sucedido, armazena dados na sessão
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nome'];
            $_SESSION['user_profile'] = $user['perfil']; // 'admin' ou 'atendente'

            // --- LÓGICA DE REDIRECIONAMENTO ---
            if ($user['perfil'] === 'admin') {
                // Se for admin, redireciona para o painel de administração
                header('Location: ' . BASE_URL . '/admin/dashboard');
            } else {
                // Se for atendente, redireciona para o painel padrão
                header('Location: ' . BASE_URL . '/dashboard');
            }
            exit; // Garante que o script pare após o redirecionamento

        } else {
            $_SESSION['error_message'] = "Credenciais inválidas. Tente novamente.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Ocorreu um erro no sistema. Tente mais tarde.";
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}

function handleLogoutRequest(): void
{
    // Limpa todas as variáveis da sessão
    $_SESSION = [];

    // Destrói a sessão
    session_destroy();

    // Redireciona para a página de login
    header('Location: ' . BASE_URL . '/login');
    exit;
}

// --- BUSCAR PACIENTES ---
function getPacientes(PDO $pdo): array
{
    try {
        $stmt = $pdo->query("SELECT id, nome_civil, telefone, data_exame, tipo_exame FROM pacientes ORDER BY data_exame DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Em um sistema real, o ideal é gravar o erro em um log
        // e talvez retornar um array vazio para não quebrar a página.
        error_log($e->getMessage());
        return [];
    }
}

// --- NOVA FUNÇÃO PARA ADICIONAR PACIENTE ---
function handlePacienteAddRequest(PDO $pdo): void
{
    // Validação simples dos dados recebidos do formulário
    $nome_civil = trim($_POST['nome_civil'] ?? '');
    $data_exame = trim($_POST['data_exame'] ?? '');
    $tipo_exame = trim($_POST['tipo_exame'] ?? '');

    if (empty($nome_civil) || empty($data_exame) || empty($tipo_exame)) {
        $_SESSION['error_message'] = "Todos os campos obrigatórios devem ser preenchidos.";
        header('Location: ' . BASE_URL . '/pacientes/novo');
        exit;
    }

    try {
        $sql = "INSERT INTO pacientes (nome_civil, nome_social, sexo_biologico, data_exame, idade, altura, peso, telefone, tipo_exame, motivo_exame) 
                VALUES (:nome_civil, :nome_social, :sexo_biologico, :data_exame, :idade, :altura, :peso, :telefone, :tipo_exame, :motivo_exame)";

        $stmt = $pdo->prepare($sql);

        // Converte os nomes para maiúsculas antes de salvar
        $nome_civil_upper = mb_strtoupper(trim($_POST['nome_civil'] ?? ''), 'UTF-8');
        $nome_social_upper = !empty($_POST['nome_social']) ? mb_strtoupper(trim($_POST['nome_social']), 'UTF-8') : null;


        // bindValue trata os valores nulos corretamente se não forem preenchidos
        $stmt->bindValue(':nome_civil', $nome_civil);
        $stmt->bindValue(':nome_social', !empty($_POST['nome_social']) ? $_POST['nome_social'] : null);
        $stmt->bindValue(':sexo_biologico', $_POST['sexo_biologico']);
        $stmt->bindValue(':data_exame', $data_exame);
        $stmt->bindValue(':idade', !empty($_POST['idade']) ? (int) $_POST['idade'] : null);
        $stmt->bindValue(':altura', !empty($_POST['altura']) ? str_replace(',', '.', $_POST['altura']) : null);
        $stmt->bindValue(':peso', !empty($_POST['peso']) ? str_replace(',', '.', $_POST['peso']) : null);
        $stmt->bindValue(':telefone', !empty($_POST['telefone']) ? $_POST['telefone'] : null);
        $stmt->bindValue(':tipo_exame', $tipo_exame);
        $stmt->bindValue(':motivo_exame', !empty($_POST['motivo_exame']) ? $_POST['motivo_exame'] : null);

        $stmt->execute();

        // Define uma mensagem de sucesso e redireciona para a lista
        $_SESSION['success_message'] = "Paciente cadastrado com sucesso!";
        header('Location: ' . BASE_URL . '/pacientes');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['error_message'] = "Erro ao cadastrar o paciente. Tente novamente.";
        header('Location: ' . BASE_URL . '/pacientes/novo');
        exit;
    }
}

// --- NOVA FUNÇÃO PARA BUSCAR UM ÚNICO PACIENTE PELO ID ---
function getPacienteById(PDO $pdo, int $id): ?array
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
        return $paciente ?: null; // Retorna o paciente ou null se não for encontrado
    } catch (PDOException $e) {
        error_log($e->getMessage());
        return null;
    }
}

// --- NOVA FUNÇÃO PARA ATUALIZAR O PACIENTE ---
function handlePacienteUpdateRequest(PDO $pdo, int $id): void
{
    // Validação similar à de criação
    $nome_civil = mb_strtoupper(trim($_POST['nome_civil'] ?? ''), 'UTF-8');
    if (empty($nome_civil)) {
        $_SESSION['error_message'] = "O campo Nome Civil é obrigatório.";
        header('Location: ' . BASE_URL . '/pacientes/editar/' . $id);
        exit;
    }

    try {
        $sql = "UPDATE pacientes SET 
                    nome_civil = :nome_civil, 
                    nome_social = :nome_social, 
                    sexo_biologico = :sexo_biologico, 
                    data_exame = :data_exame, 
                    idade = :idade, 
                    altura = :altura, 
                    peso = :peso, 
                    telefone = :telefone, 
                    tipo_exame = :tipo_exame, 
                    motivo_exame = :motivo_exame 
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':nome_civil', $nome_civil);
        $stmt->bindValue(':nome_social', !empty($_POST['nome_social']) ? mb_strtoupper(trim($_POST['nome_social']), 'UTF-8') : null);
        $stmt->bindValue(':sexo_biologico', $_POST['sexo_biologico']);
        $stmt->bindValue(':data_exame', $_POST['data_exame']);
        $stmt->bindValue(':idade', !empty($_POST['idade']) ? (int) $_POST['idade'] : null, PDO::PARAM_INT);
        $stmt->bindValue(':altura', !empty($_POST['altura']) ? str_replace(',', '.', $_POST['altura']) : null);
        $stmt->bindValue(':peso', !empty($_POST['peso']) ? str_replace(',', '.', $_POST['peso']) : null);
        $stmt->bindValue(':telefone', !empty($_POST['telefone']) ? $_POST['telefone'] : null);
        $stmt->bindValue(':tipo_exame', $_POST['tipo_exame']);
        $stmt->bindValue(':motivo_exame', !empty($_POST['motivo_exame']) ? trim($_POST['motivo_exame']) : null);

        $stmt->execute();

        $_SESSION['success_message'] = "Paciente atualizado com sucesso!";
        header('Location: ' . BASE_URL . '/pacientes');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['error_message'] = "Erro ao atualizar o paciente: " . $e->getMessage();
        header('Location: ' . BASE_URL . '/pacientes/editar/' . $id);
        exit;
    }
}

// --- NOVA FUNÇÃO PARA EXCLUIR O PACIENTE ---
function handlePacienteDeleteRequest(PDO $pdo, int $id): void
{
    try {
        $sql = "DELETE FROM pacientes WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $_SESSION['success_message'] = "Paciente excluído com sucesso!";
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['error_message'] = "Erro ao excluir o paciente.";
    }

    // Redireciona de volta para a lista de pacientes em ambos os casos
    header('Location: ' . BASE_URL . '/pacientes');
    exit;
}

// --- NOVA FUNÇÃO PARA CRIAR E SALVAR UM TOKEN ---
function handleTokenCreationRequest(PDO $pdo, int $pacienteId): void
{
    try {
        $token = hash('sha256', random_bytes(32));

        $sql = "INSERT INTO tokens (paciente_id, token, status) VALUES (:paciente_id, :token, 'valido')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'paciente_id' => $pacienteId,
            'token' => $token
        ]);

        // REMOVEMOS a parte que guardava o link na sessão.
        // Apenas a mensagem de sucesso é necessária agora.
        $_SESSION['success_message'] = "Novo link de questionário gerado!";

    } catch (Exception $e) {
        error_log($e->getMessage());
        $_SESSION['error_message'] = "Erro ao gerar o link do questionário.";
    }

    header('Location: ' . BASE_URL . '/pacientes');
    exit;
}


// --- NOVA FUNÇÃO PARA VALIDAR TOKEN E BUSCAR DADOS ---
function getQuestionarioByToken(PDO $pdo, string $token): ?array
{
    try {
        // CORREÇÃO: Trocamos "p.nome_civil" por "p.*" para buscar todos os dados
        $sql = "SELECT t.status, p.* FROM tokens t
                JOIN pacientes p ON t.paciente_id = p.id
                WHERE t.token = :token";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['token' => $token]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        return null;
    }
}

// Exibir Histórico de Tokens
function getTokensByPacienteId(PDO $pdo, int $pacienteId): array
{
    try {
        $stmt = $pdo->prepare("SELECT token, status, criado_em FROM tokens WHERE paciente_id = :id ORDER BY criado_em DESC");
        $stmt->execute(['id' => $pacienteId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        return [];
    }
}

// --- FUNÇÃO CORRIGIDA PARA SALVAR O QUESTIONÁRIO ---
function handleQuestionarioSubmission(PDO $pdo, string $token): void
{
    // 1. Validar o token novamente para segurança
    $stmt = $pdo->prepare("SELECT id, status FROM tokens WHERE token = :token");
    $stmt->execute(['token' => $token]);
    $tokenData = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tokenData || $tokenData['status'] !== 'valido') {
        $_SESSION['questionario_message'] = "Este questionário é inválido ou já foi respondido.";
        header('Location: ' . BASE_URL . '/questionario/' . $token);
        exit;
    }

    // --- CORREÇÃO APLICADA AQUI ---
    // 2. Pega especificamente o array 'respostas' vindo do formulário
    $respostas = $_POST['respostas'] ?? [];

    if (empty($respostas)) {
        $_SESSION['questionario_message'] = "Ocorreu um erro: nenhuma resposta foi recebida.";
        header('Location: ' . BASE_URL . '/questionario/' . $token);
        exit;
    }

    // 3. Converte o array de respostas para JSON
    $respostasJson = json_encode($respostas);

    try {
        $pdo->beginTransaction();

        // 4. Salva as respostas na tabela de entrevistas
        $sqlInsert = "INSERT INTO entrevistas_paciente (token_id, respostas) VALUES (:token_id, :respostas)";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            'token_id' => $tokenData['id'],
            'respostas' => $respostasJson
        ]);

        // 5. Atualiza o status do token para 'respondido'
        $sqlUpdate = "UPDATE tokens SET status = 'respondido' WHERE id = :token_id";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute(['token_id' => $tokenData['id']]);

        $pdo->commit();
        $_SESSION['questionario_message'] = "Obrigado! Seu questionário foi enviado com sucesso.";

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Erro ao salvar questionário: " . $e->getMessage());
        $_SESSION['questionario_message'] = "Ocorreu um erro ao enviar suas respostas. Por favor, tente novamente.";
    }

    header('Location: ' . BASE_URL . '/questionario/' . $token);
    exit;
}