<?php
// Proteção da página
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

$pageTitle = 'Painel Principal';
// Inclui o novo header unificado
include __DIR__ . '/partials/header.php';
?>

<div class="adminx-content">
    <div class="adminx-main-content">
        <div class="container-fluid">
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb adminx-page-breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>

            <div class="pb-3">
                <h1>Painel Principal do Administrador</h1>
            </div>
        </div>
    </div>
</div>

<?php
// Inclui o footer
include __DIR__ . '/partials/footer.php';
?>