<?php
// Proteção da página
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

$pageTitle = 'Novo Paciente';
include __DIR__ . '/partials/header.php';
?>

<div class="adminx-content">
    <div class="adminx-main-content">
        <div class="container-fluid">
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb adminx-page-breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/dashboard">Painel</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/pacientes">Pacientes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Adicionar Novo</li>
                </ol>
            </nav>

            <div class="pb-3">
                <h1>Adicionar Novo Paciente</h1>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-grid">
                        <div class="card-header">
                            <div class="card-header-title">Dados do Paciente</div>
                        </div>
                        <div class="card-body">
                            <?php if (isset($_SESSION['error_message'])): ?>
                                <div class="alert alert-danger">
                                    <?php echo $_SESSION['error_message'];
                                    unset($_SESSION['error_message']); ?>
                                </div>
                            <?php endif; ?>

                            <form action="<?php echo BASE_URL; ?>/pacientes/novo" method="POST">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="nome_civil">Nome Civil *</label>
                                        <input type="text" class="form-control" id="nome_civil" name="nome_civil"
                                            required style="text-transform: uppercase;">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="nome_social">Nome Social</label>
                                        <input type="text" class="form-control" id="nome_social" name="nome_social"
                                            style="text-transform: uppercase;">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="sexo_biologico">Sexo Biológico *</label>
                                        <select id="sexo_biologico" name="sexo_biologico" class="form-control" required>
                                            <option selected disabled value="">Escolha...</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Feminino">Feminino</option>
                                            <option value="Outro">Outro</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="telefone">Telefone</label>
                                        <input type="text" class="form-control" id="telefone" name="telefone">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="data_exame">Data do Exame *</label>
                                        <input type="date" class="form-control" id="data_exame" name="data_exame"
                                            required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="idade">Idade</label>
                                        <input type="number" class="form-control" id="idade" name="idade">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="altura">Altura (ex: 1.75)</label>
                                        <input type="text" class="form-control" id="altura" name="altura">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="peso">Peso (ex: 70.5)</label>
                                        <input type="text" class="form-control" id="peso" name="peso">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="tipo_exame">Tipo de Exame *</label>
                                        <select id="tipo_exame" name="tipo_exame" class="form-control" required>
                                            <!-- <option selected disabled value="">Escolha...</option> -->
                                            <option selected value="RM">RM</option>
                                             <!-- <option value="TC">TC</option> -->
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="motivo_exame">Motivo do Exame</label>
                                        <input type="text" class="form-control" id="motivo_exame" name="motivo_exame">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Salvar Paciente</button>
                                <a href="<?php echo BASE_URL; ?>/pacientes" class="btn btn-secondary">Cancelar</a>
                            </form>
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