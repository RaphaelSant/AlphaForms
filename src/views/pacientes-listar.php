<?php
// Proteção da página
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

// Busca os pacientes do banco de dados usando a nova função
$pacientes = getPacientes($pdo);

$pageTitle = 'Listagem de Pacientes';

// Captura as mensagens da sessão para usar no script
$successMessage = $_SESSION['success_message'] ?? null;
$errorMessage = $_SESSION['error_message'] ?? null;

// Limpa as mensagens da sessão para que não apareçam novamente
unset($_SESSION['success_message'], $_SESSION['error_message']);


include __DIR__ . '/partials/header.php';
?>

<div class="adminx-content">
    <div class="adminx-main-content">
        <div class="container-fluid">
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb adminx-page-breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/dashboard">Painel</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Listagem de Pacientes</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center">
                <h1>Pacientes Cadastrados</h1>
                <a href="<?php echo BASE_URL; ?>/pacientes/novo" class="btn btn-primary">Adicionar Novo Paciente</a>
            </div>

            <div class="row">
                <div class="col">
                    <div class="card mb-grid">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-header-title">Pacientes</div>
                        </div>
                        <div class="table-responsive-md">
                            <table class="table table-actions table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Nome do Paciente</th>
                                        <th scope="col">Telefone</th>
                                        <th scope="col">Data do Exame</th>
                                        <th scope="col">Tipo de Exame</th>
                                        <th scope="col">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($pacientes)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Nenhum paciente encontrado.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($pacientes as $paciente): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($paciente['nome_civil']); ?></td>
                                                <td><?php echo htmlspecialchars($paciente['telefone']); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($paciente['data_exame'])); ?></td>
                                                <td><?php echo htmlspecialchars($paciente['tipo_exame']); ?></td>
                                                <td>
                                                    <form
                                                        action="<?php echo BASE_URL; ?>/pacientes/gerar-link/<?php echo $paciente['id']; ?>"
                                                        method="POST" style="display:inline;">
                                                        <button type="submit" class="btn btn-sm btn-success">Gerar Link</button>
                                                    </form>
                                                    <button class="btn btn-sm btn-info view-tokens-btn" data-toggle="modal"
                                                        data-target="#tokensModal"
                                                        data-patient-id="<?php echo $paciente['id']; ?>">
                                                        Visualizar Tokens
                                                    </button>
                                                    <a href="<?php echo BASE_URL; ?>/pacientes/editar/<?php echo $paciente['id']; ?>"
                                                        class="btn btn-sm btn-info">Editar</a>

                                                    <button class="btn btn-sm btn-danger delete-btn"
                                                        data-id="<?php echo $paciente['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($paciente['nome_civil']); ?>">
                                                        Excluir
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="tokensModal" tabindex="-1" role="dialog" aria-labelledby="tokensModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="tokensModalLabel">Links do Paciente</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="tokens-list-container"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display: none;"></form>

<?php
// 1. Inclui o footer, que carrega TODAS as bibliotecas e define as funções JS
include __DIR__ . '/partials/footer.php';
?>

<script>
    // As variáveis PHP são impressas aqui
    const successMessage = "<?php echo $successMessage; ?>";
    const errorMessage = "<?php echo $errorMessage; ?>";

    // O código do alerta agora está na própria página
    if (successMessage) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: successMessage,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    } else if (errorMessage) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: errorMessage,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    }
</script>