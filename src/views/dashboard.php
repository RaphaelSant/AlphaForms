<?php
// Proteção da página: se o usuário não estiver logado, redireciona para o login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

$pageTitle = 'Painel Principal';
include __DIR__ . '/partials/header.php';
?>

<nav class="navbar navbar-expand justify-content-between fixed-top">
    <a class="navbar-brand mb-0 h1 d-none d-md-block" href="#">
        <img src="https://via.placeholder.com/32" class="d-inline-block align-top mr-2" alt="logo">
        AlphaForms
    </a>

    <div class="d-flex flex-1 d-block d-md-none">
        <a href="#" class="sidebar-toggle ml-3">
            <i data-feather="menu"></i>
        </a>
    </div>

    <ul class="navbar-nav d-flex justify-content-end mr-2">
        <li class="nav-item dropdown">
            <a class="nav-link avatar-with-name" id="navbarDropdownMenuLink" data-toggle="dropdown" href="#">
                <img src="https://via.placeholder.com/32" class="d-inline-block align-top" alt="user-avatar">
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="#">Olá, <?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>/logout">Sair</a>
            </div>
        </li>
    </ul>
</nav>

<div class="adminx-content">
    <div class="adminx-main-content">
        <div class="container-fluid">
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb adminx-page-breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>

            <div class="pb-3">
                <h1>Painel Principal</h1>
            </div>

            <div class="row">
                <div class="col">
                    <div class="card mb-grid">
                        <div class="card-header">
                            <div class="card-header-title">Bem-vindo!</div>
                        </div>
                        <div class="card-body">
                            <p>Sistema de gerenciamento de questionários AlphaForms.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/partials/footer.php';
?>