<nav class="navbar navbar-expand justify-content-between fixed-top">
    <a class="navbar-brand mb-0 h1 d-none d-md-block" href="<?php echo BASE_URL; ?>/dashboard">
        <img src="<?php echo BASE_URL; ?>/demo/img/logo.png" class="navbar-brand-image d-inline-block align-top mr-2"
            alt="logo">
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
                <img src="<?php echo BASE_URL; ?>/demo/img/avatar.png" class="d-inline-block align-top"
                    alt="user-avatar">
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="#">Olá,
                    <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuário'); ?>!</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>/logout">Sair</a>
            </div>
        </li>
    </ul>
</nav>

<div class="adminx-sidebar expand-hover push" id="sidebar">
    <div class="adminx-sidebar-brand">
        <a class="navbar-brand mb-0 h1" href="<?php echo BASE_URL; ?>/dashboard">
            <img src="<?php echo BASE_URL; ?>/demo/img/logo.png"
                class="navbar-brand-image d-inline-block align-top mr-2" alt="logo">
            AlphaForms
        </a>
    </div>

    <ul class="sidebar-nav">

        <!-- Painel Principal -->
        <li class="sidebar-nav-item">
            <a href="<?php echo BASE_URL; ?>/dashboard" class="sidebar-nav-link">
                <span class="sidebar-nav-icon"><i data-feather="home"></i></span>
                <span class="sidebar-nav-name">Painel Principal</span>
            </a>
        </li>

        <!-- Charts -->
        <li class="sidebar-nav-item">
            <a class="sidebar-nav-link collapsed" data-toggle="collapse" href="#navCharts" aria-expanded="false"
                aria-controls="navCharts">
                <span class="sidebar-nav-icon"><i data-feather="pie-chart"></i></span>
                <span class="sidebar-nav-name">Charts</span>
                <span class="sidebar-nav-end"><i data-feather="chevron-right" class="nav-collapse-icon"></i></span>
            </a>
            <ul class="sidebar-sub-nav collapse" id="navCharts">
                <li class="sidebar-nav-item">
                    <a href="./charts_chartjs.html" class="sidebar-nav-link">
                        <span class="sidebar-nav-abbr">Ch</span>
                        <span class="sidebar-nav-name">ChartJS</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="./charts_morris.html" class="sidebar-nav-link">
                        <span class="sidebar-nav-abbr">Mo</span>
                        <span class="sidebar-nav-name">Morris</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Cadastros -->
        <li class="sidebar-nav-item">
            <a class="sidebar-nav-link collapsed" data-toggle="collapse" href="#navCadastros" aria-expanded="false"
                aria-controls="navCadastros">
                <span class="sidebar-nav-icon"><i data-feather="edit-3"></i></span>
                <span class="sidebar-nav-name">Cadastros</span>
                <span class="sidebar-nav-end"><i data-feather="chevron-right" class="nav-collapse-icon"></i></span>
            </a>
            <ul class="sidebar-sub-nav collapse" id="navCadastros">
                <li class="sidebar-nav-item">
                    <a href="<?php echo BASE_URL; ?>/pacientes" class="sidebar-nav-link">
                        <span class="sidebar-nav-abbr">Pa</span>
                        <span class="sidebar-nav-name">Pacientes</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="#" class="sidebar-nav-link">
                        <span class="sidebar-nav-abbr">Qu</span>
                        <span class="sidebar-nav-name">Questionários</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Administração (somente Admin) -->
        <?php if (isset($_SESSION['user_profile']) && $_SESSION['user_profile'] === 'admin'): ?>
            <li class="sidebar-nav-item">
                <a class="sidebar-nav-link collapsed" data-toggle="collapse" href="#navAdmin" aria-expanded="false"
                    aria-controls="navAdmin">
                    <span class="sidebar-nav-icon"><i data-feather="settings"></i></span>
                    <span class="sidebar-nav-name">Administração</span>
                    <span class="sidebar-nav-end"><i data-feather="chevron-right" class="nav-collapse-icon"></i></span>
                </a>
                <ul class="sidebar-sub-nav collapse" id="navAdmin">
                    <li class="sidebar-nav-item">
                        <a href="#" class="sidebar-nav-link">
                            <span class="sidebar-nav-abbr">Us</span>
                            <span class="sidebar-nav-name">Gerenciar Usuários</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>

        <!-- UI Elements -->
        <li class="sidebar-nav-item">
            <a class="sidebar-nav-link collapsed" data-toggle="collapse" href="#navUI" aria-expanded="false"
                aria-controls="navUI">
                <span class="sidebar-nav-icon"><i data-feather="grid"></i></span>
                <span class="sidebar-nav-name">UI Elements</span>
                <span class="sidebar-nav-end"><i data-feather="chevron-right" class="nav-collapse-icon"></i></span>
            </a>
            <ul class="sidebar-sub-nav collapse" id="navUI">
                <li class="sidebar-nav-item">
                    <a href="#" class="sidebar-nav-link">
                        <span class="sidebar-nav-abbr">Bu</span>
                        <span class="sidebar-nav-name">Buttons</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Forms -->
        <li class="sidebar-nav-item">
            <a class="sidebar-nav-link collapsed" data-toggle="collapse" href="#navForms" aria-expanded="false"
                aria-controls="navForms">
                <span class="sidebar-nav-icon"><i data-feather="edit"></i></span>
                <span class="sidebar-nav-name">Forms</span>
                <span class="sidebar-nav-end"><i data-feather="chevron-right" class="nav-collapse-icon"></i></span>
            </a>
            <ul class="sidebar-sub-nav collapse" id="navForms">
                <li class="sidebar-nav-item">
                    <a href="#" class="sidebar-nav-link">
                        <span class="sidebar-nav-abbr">El</span>
                        <span class="sidebar-nav-name">Elements</span>
                    </a>
                </li>
            </ul>
        </li>

    </ul>

</div>