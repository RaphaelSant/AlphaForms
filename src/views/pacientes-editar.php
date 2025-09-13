<?php
// Proteção da página
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

// $pacienteId é definido pelo roteador (index.php)
$paciente = getPacienteById($pdo, $pacienteId);

// Se o paciente não for encontrado, redireciona para a lista
if (!$paciente) {
    header('Location: ' . BASE_URL . '/pacientes');
    exit;
}

$pageTitle = 'Editar Paciente';
include __DIR__ . '/partials/header.php';
?>

<div class="adminx-content">
    <div class="adminx-main-content">
        <div class="container-fluid">
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb adminx-page-breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/dashboard">Painel</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/pacientes">Pacientes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar Paciente</li>
                </ol>
            </nav>

            <div class="pb-3">
                <h1>Editar Paciente</h1>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-grid">
                        <div class="card-header">
                            <div class="card-header-title">Dados de
                                <?php echo htmlspecialchars($paciente['nome_civil']); ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (isset($_SESSION['error_message'])): ?>
                                <div class="alert alert-danger">
                                    <?php echo $_SESSION['error_message'];
                                    unset($_SESSION['error_message']); ?>
                                </div>
                            <?php endif; ?>

                            <form action="<?php echo BASE_URL; ?>/pacientes/editar/<?php echo $paciente['id']; ?>"
                                method="POST">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="nome_civil">Nome Civil *</label>
                                        <input type="text" class="form-control" id="nome_civil" name="nome_civil"
                                            required style="text-transform: uppercase;"
                                            value="<?php echo htmlspecialchars($paciente['nome_civil']); ?>">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="nome_social">Nome Social</label>
                                        <input type="text" class="form-control" id="nome_social" name="nome_social"
                                            style="text-transform: uppercase;"
                                            value="<?php echo htmlspecialchars($paciente['nome_social']); ?>">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="sexo_biologico">Sexo Biológico *</label>
                                        <select id="sexo_biologico" name="sexo_biologico" class="form-control" required>
                                            <option value="Masculino" <?php echo ($paciente['sexo_biologico'] == 'Masculino') ? 'selected' : ''; ?>>
                                                Masculino</option>
                                            <option value="Feminino" <?php echo ($paciente['sexo_biologico'] == 'Feminino') ? 'selected' : ''; ?>>Feminino
                                            </option>
                                            <option value="Outro" <?php echo ($paciente['sexo_biologico'] == 'Outro') ? 'selected' : ''; ?>>Outro</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="telefone">Telefone</label>
                                        <input type="text" class="form-control" id="telefone" name="telefone"
                                            value="<?php echo htmlspecialchars($paciente['telefone']); ?>">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="data_exame">Data do Exame *</label>
                                        <input type="date" class="form-control" id="data_exame" name="data_exame"
                                            required value="<?php echo htmlspecialchars($paciente['data_exame']); ?>">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="idade">Idade</label>
                                        <input type="number" class="form-control" id="idade" name="idade"
                                            value="<?php echo htmlspecialchars($paciente['idade']); ?>">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="altura">Altura (ex: 1.75)</label>
                                        <input type="text" class="form-control" id="altura" name="altura"
                                            value="<?php echo htmlspecialchars($paciente['altura']); ?>">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="peso">Peso (ex: 70.5)</label>
                                        <input type="text" class="form-control" id="peso" name="peso"
                                            value="<?php echo htmlspecialchars($paciente['peso']); ?>">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="tipo_exame">Tipo de Exame *</label>
                                        <select id="tipo_exame" name="tipo_exame" class="form-control" required>
                                            <option value="RM" <?php echo ($paciente['tipo_exame'] == 'RM') ? 'selected' : ''; ?>>RM</option>
                                            <option value="TC" <?php echo ($paciente['tipo_exame'] == 'TC') ? 'selected' : ''; ?>>TC</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="motivo_exame">Motivo do Exame</label>
                                        <input type="text" class="form-control" id="motivo_exame" name="motivo_exame"
                                            value="<?php echo htmlspecialchars($paciente['motivo_exame']); ?>">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Atualizar Paciente</button>
                                <a href="<?php echo BASE_URL; ?>/pacientes" class="btn btn-secondary">Cancelar</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card mb-grid">
                        <div class="card-header">
                            <div class="card-header-title">Histórico de Links Gerados</div>
                        </div>
                        <div class="card-body">
                            <?php $tokens = getTokensByPacienteId($pdo, $paciente['id']); ?>
                            <?php if (empty($tokens)): ?>
                                <p>Nenhum link foi gerado para este paciente ainda.</p>
                            <?php else: ?>
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Link (Token)</th>
                                            <th>Status</th>
                                            <th>Gerado em</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tokens as $token): ?>
                                            <tr>
                                                <td><small><?php echo htmlspecialchars($token['token']); ?></small></td>
                                                <td><span
                                                        class="badge badge-primary"><?php echo ucfirst($token['status']); ?></span>
                                                </td>
                                                <td><?php echo date('d/m/Y H:i:s', strtotime($token['criado_em'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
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