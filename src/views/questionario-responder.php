<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

$pageTitle = 'Formulário de Entrevista';

// O token já foi definido no index.php através do roteamento
// Verificar se a variável $token existe (definida no index.php)
if (!isset($token) || empty($token)) {
    echo '<div class="alert alert-danger">Token não fornecido.</div>';
    require_once __DIR__ . '/partials/footer.php';
    exit;
}

$paciente = getQuestionarioByToken($pdo, $token);

// Debug para verificar se o token está chegando
// error_log("Token recebido na view: " . $token);

// Verificar se o token é válido
// A função getQuestionarioByToken retorna os dados com o status do token
$status_token = $paciente['status'] ?? null;

if (!$paciente || !in_array($status_token, ['valido', 'reprovado'])) {
    echo '
    <div class="container d-flex align-items-center justify-content-center flex-grow-1">
        <div class="card border-danger mb-4 w-25">
            <div class="card-header bg-danger text-white">
                Atenção
            </div>
            <div class="card-body">
                <p class="card-text mb-0">Token inválido ou já utilizado.</p>
            </div>
        </div>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "https://www.alphaclin.net.br/";
        }, 3000);
    </script>
    ';
    require_once __DIR__ . '/partials/footer.php';
    exit;
}

// Processar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['respostas']) || !is_array($_POST['respostas'])) {
        echo '<div class="alert alert-warning">Respostas inválidas.</div>';
    } else {
        try {
            $pdo->beginTransaction();

            $respostas = json_encode($_POST['respostas'], JSON_UNESCAPED_UNICODE);

            // Inserir entrevista - CORREÇÃO: usar token_id correto
            $stmt = $pdo->prepare("INSERT INTO entrevistas_paciente (token_id, respostas) VALUES (:token_id, :respostas)");
            $stmt->bindParam(':token_id', $paciente['token_id'], PDO::PARAM_INT);
            $stmt->bindParam(':respostas', $respostas, PDO::PARAM_STR);
            $stmt->execute();

            // Atualizar status do token
            $stmt = $pdo->prepare("UPDATE tokens SET status = 'respondido' WHERE id = :token_id");
            $stmt->bindParam(':token_id', $paciente['token_id'], PDO::PARAM_INT);
            $stmt->execute();

            $pdo->commit();

            echo '
                <div class="container d-flex align-items-center justify-content-center flex-grow-1">
                    <div class="card border-success mb-4 w-25">
                        <div class="card-header bg-success text-white">
                            Sucesso
                        </div>
                        <div class="card-body">
                            <p class="card-text mb-0">Formulário enviado com sucesso! Obrigado.</p>
                        </div>
                    </div>
                </div>

                <script>
                    setTimeout(function() {
                        window.location.href = "https://www.alphaclin.net.br/";
                    }, 3000);
                </script>
            ';
            require_once __DIR__ . '/partials/footer.php';
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            echo '
                <div class="container d-flex align-items-center justify-content-center flex-grow-1">
                    <div class="card border-danger mb-4">
                        <div class="card-header bg-danger text-white">
                            Erro
                        </div>
                        <div class="card-body">
                            <p class="card-text mb-0">Erro ao salvar respostas. Tente novamente mais tarde.</p>
                        </div>
                    </div>
                </div>
            ';
        }
    }
}

?>

<!doctype html>
<html lang="pt-br">

<head>
    <title><?php echo $pageTitle ?? 'AlphaForms'; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/dist/css/adminx.css" media="screen">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/adminx.css" media="screen">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<style>
    /* Esconde os radios */
    .radio-group input[type="radio"] {
        display: none;
    }

    /* Estiliza os labels como botões */
    .btn-radio {
        display: inline-block;
        padding: 0.5rem 1rem;
        border: 1px solid #0d6efd;
        border-radius: 0.375rem;
        background-color: #fff;
        color: #0d6efd;
        cursor: pointer;
        font-weight: 500;
        text-align: center;
        transition: all 0.2s ease-in-out;
    }

    /* Hover */
    .btn-radio:hover {
        background-color: #e7f1ff;
    }

    /* Quando selecionado */
    .radio-group input[type="radio"]:checked+.btn-radio {
        background-color: #0d6efd;
        color: #fff;
        box-shadow: 0 0.125rem 0.25rem rgba(13, 110, 253, 0.4);
    }

    /* Responsividade */
    @media (max-width: 576px) {
        .btn-radio {
            width: 100%;
            text-align: center;
        }
    }
</style>

<body>

    <div class="container py-3">
        <div class="d-flex justify-content-center align-items-center mb-3">
            <img src="https://c5gwmsmjx1.execute-api.us-east-1.amazonaws.com/prod/empresa/logo/134569/logo_alphaclin.jpg"
                alt="Alphaclin" style="max-width: 250px; height: auto;">
        </div>
        <div class="alert alert-info shadow-sm rounded p-4">
            <p class="mb-3">
                Olá,
                <?php
                $saudacao = ($paciente['sexo_biologico'] ?? '') === 'Masculino' ? 'Sr.' : 'Sra.';
                echo htmlspecialchars($saudacao . ' ');
                echo htmlspecialchars(!empty($paciente['nome_social']) ? $paciente['nome_social'] : $paciente['nome_civil']);
                ?>,
            </p>

            <p class="mb-2">
                Antes do exame de <strong>Ressonância Magnética</strong>, responda este breve questionário. Ele é
                importante
                para sua segurança e nos ajuda a entender seu histórico de saúde.
            </p>

            <p class="mb-2">
                Sempre que tiver dúvidas, clique no ícone de interrogação <i
                    class="bi bi-question-circle-fill text-primary"></i> para saber mais.
            </p>

            <p class="mb-4">
                Obrigado pela colaboração!
            </p>
            <div class="alert alert-warning" role="alert">
                Os intens que contém "<span class="text-danger">*</span>" são de preenchimento obrigatório.
            </div>
        </div>



        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Formulário de Entrevista</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    <p><strong>Paciente:</strong>
                        <?php echo htmlspecialchars(!empty($paciente['nome_social']) ? $paciente['nome_social'] : $paciente['nome_civil']); ?>
                    </p>
                    <p><strong>Tipo de Exame:</strong>
                        <?= $paciente['tipo_exame'] === 'RM' ? 'Ressonância Magnética' : 'Tomografia Computadorizada'; ?>
                    </p>
                    <p><strong>Data do Exame:</strong> <?= date('d/m/Y', strtotime($paciente['data_exame'])); ?></p>
                </div>

                <form method="post" id="patientForm">
                    <?php if ($paciente['tipo_exame'] === 'RM'): ?>

                        <div>
                            <h3>Itens de segurança</h3>

                            <!-- Holter, Marcapasso cardíaco ou desfibrilador interno -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Holter, Marcapasso cardíaco ou desfibrilador interno?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivos cardíacos implantados: Holter monitora o coração, marcapasso regula os batimentos, desfibrilador trata arritmias graves"></i>
                                </div>

                                <div class="radio-group">
                                    <input type="radio" name="respostas[holter]" id="holter_sim" value="sim"
                                        data-show-obs="obs-holter" required>
                                    <label for="holter_sim" class="btn-radio">Sim</label>

                                    <input type="radio" name="respostas[holter]" id="holter_nao" value="nao" required>
                                    <label for="holter_nao" class="btn-radio">Não</label>
                                </div>

                                <div class="observations" id="obs-holter">
                                    <input type="text" class="form-control form-control-sm" name="respostas[holter_obs]"
                                        placeholder="Qual?">
                                </div>
                            </div>


                            <!-- Clips de aneurisma -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Clips de aneurisma?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Pequenos clipes metálicos usados para fechar aneurismas cerebrais e prevenir sangramentos"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[clips]" id="clips_sim"
                                            value="sim" data-show-obs="obs-clips" required>
                                        <label class="form-check-label" for="clips_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[clips]" id="clips_nao"
                                            value="nao" required>
                                        <label class="form-check-label" for="clips_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-clips">
                                    <input type="text" class="form-control form-control-sm" name="respostas[clips_marca]"
                                        placeholder="Marca:">
                                    <input type="text" class="form-control form-control-sm" name="respostas[clips_data]"
                                        placeholder="Quando colocou?">
                                </div>
                            </div>

                            <!-- Bomba de infusão -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Bomba de infusão?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivo que libera medicamentos (como insulina ou analgésicos) de forma controlada no corpo"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[bomba_infusao]"
                                            id="bomba_sim" value="sim" required>
                                        <label class="form-check-label" for="bomba_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[bomba_infusao]"
                                            id="bomba_nao" value="nao" required>
                                        <label class="form-check-label" for="bomba_nao">Não</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Expansor mamário -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Expansor mamário?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivo temporário usado em reconstrução mamária após mastectomia"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[expansor_mamario]"
                                            id="expansor_sim" value="sim" data-show-obs="obs-expansor" required>
                                        <label class="form-check-label" for="expansor_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[expansor_mamario]"
                                            id="expansor_nao" value="nao" required>
                                        <label class="form-check-label" for="expansor_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-expansor">
                                    <input type="text" class="form-control form-control-sm" name="respostas[expansor_marca]"
                                        placeholder="Marca:">
                                </div>
                            </div>

                            <!-- Válvula cerebral -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Válvula cerebral? (derivação ventrículo-peritoneal)
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Sistema de drenagem para líquido cefalorraquidiano em excesso no cérebro"></i>
                                </div>
                                <div class="radio-group">
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            name="respostas[valvula_cerebral]" id="valvula_cere_sim" value="sim"
                                            data-show-obs="obs_valvula_cere" required> Sim</label>
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            for="expansor_nao" name="respostas[valvula_cerebral]" value="nao" required>
                                        Não</label>
                                </div>
                                <div class="observations" id="obs_valvula_cere">
                                    <label class="form-check-label">Tipo: </label>
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            name="respostas[valvula_cerebral_regu]" value="Regulável"> Regulável</label>
                                    <label class="form-check-label"></label><input class="form-check-input" type="radio"
                                        name="respostas[valvula_cerebral_regu]" value="Não Regulável"> Não Regulável</label>
                                </div>
                            </div>

                            <!-- Prótese Ocular, Valvar ou Peniana -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Prótese Ocular, Valvar ou Peniana?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivos artificiais: ocular (olho), valvar (válvula cardíaca) ou peniana (implante para disfunção erétil)"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[protese_ovp]"
                                            id="protese_ovp_sim" value="sim" data-show-obs="obs-ovp" required>
                                        <label class="form-check-label" for="protese_ovp_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[protese_ovp]"
                                            id="protese_ovp_nao" value="nao" required>
                                        <label class="form-check-label" for="protese_ovp_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-ovp">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[protese_ovp_qual]" placeholder="Qual?">
                                </div>
                            </div>

                            <!-- Prótese ortopédica -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Prótese ortopédica?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivos que substituem articulações (como quadril, joelho) ou ossos danificados"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[protese_ortopedica]"
                                            id="protese_ortop_sim" value="sim" data-show-obs="obs-ortop" required>
                                        <label class="form-check-label" for="protese_ortop_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[protese_ortopedica]"
                                            id="protese_ortop_nao" value="nao" required>
                                        <label class="form-check-label" for="protese_ortop_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-ortop">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[protese_ortopedica_onde]" placeholder="Onde?">
                                    <label>Perda de sensibilidade: </label>
                                    <label><input type="radio" name="respostas[protese_ortopedica_sensibilidade]"
                                            value="sim">
                                        Sim</label>
                                    <label><input type="radio" name="respostas[protese_ortopedica_sensibilidade]"
                                            value="nao">
                                        Não</label>
                                </div>
                            </div>

                            <!-- Neuroestimuladores -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Neuroestimuladores (espinhal)?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivos que enviam impulsos elétricos para aliviar dor crônica ou tratar distúrbios neurológicos"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[neuroestimuladores]"
                                            id="neuro_sim" value="sim" required>
                                        <label class="form-check-label" for="neuro_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[neuroestimuladores]"
                                            id="neuro_nao" value="nao" required>
                                        <label class="form-check-label" for="neuro_nao">Não</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Implante coclear -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Implante coclear auditivo?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivo eletrônico que estimula o nervo auditivo em casos de surdez profunda"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[implante_coclear]"
                                            id="coclear_sim" value="sim" required>
                                        <label class="form-check-label" for="coclear_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[implante_coclear]"
                                            id="coclear_nao" value="nao" required>
                                        <label class="form-check-label" for="coclear_nao">Não</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Stent, filtro, CLAMP ou mola vascular -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Stent, filtro, CLAMP ou mola vascular?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivos vasculares: stent mantém artérias abertas, filtro impede coágulos, mola trata aneurismas"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option"> <input class="form-check-input" type="radio"
                                            name="respostas[stent]" id="stent_sim" value="sim" data-show-obs="obs-stent"
                                            required> <label class="form-check-label" for="stent_sim">Sim</label> </div>
                                    <div class="radio-option"> <input class="form-check-input" type="radio"
                                            name="respostas[stent]" id="stent_nao" value="nao" required> <label
                                            class="form-check-label" for="stent_nao">Não</label> </div>
                                </div>
                                <div class="observations" id="obs-stent">
                                    <input type="text" class="form-control form-control-sm" name="respostas[stent_tempo]"
                                        placeholder="Há quanto tempo?">
                                </div>
                            </div>

                            <!-- Cateter (SWAN) ou fio guia intravascular -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Cateter (SWAN) ou fio guia intravascular?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivos temporários para monitorar pressão cardíaca ou guiar procedimentos"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option"> <input class="form-check-input" type="radio"
                                            name="respostas[cateter_swan]" id="cateter_swan_sim" value="sim"
                                            data-show-obs="obs-cateter" required> <label class="form-check-label"
                                            for="cateter_swan_sim">Sim</label> </div>
                                    <div class="radio-option"> <input class="form-check-input" type="radio"
                                            name="respostas[cateter_swan]" id="cateter_swan_nao" value="nao" required>
                                        <label class="form-check-label" for="cateter_swan_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-cateter">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[cateter_swan_qual]" placeholder="Qual?">
                                </div>
                            </div>

                            <!-- Claustrofóbico -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Claustrofóbico? Se sim, realizar teste no
                                    equipamento.
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Medo de espaços fechados - importante avisar para adaptarmos o exame"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option"><label><input class="form-check-input" type="radio"
                                                name="respostas[claustrofobico]" value="sim" required> Sim</label></div>
                                    <div class="radio-option"><label><input class="form-check-input" type="radio"
                                                name="respostas[claustrofobico]" value="nao" required> Não</label></div>
                                </div>
                            </div>

                            <!-- Mulheres: Gestantes com menos de 13 semanas -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Mulheres: Gestantes com menos de 13 semanas?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Primeiro trimestre de gravidez - alguns exames podem precisar de adaptações"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option"> <input class="form-check-input" type="radio"
                                            name="respostas[gestante]" id="gestante_sim" value="sim" required> <label
                                            class="form-check-label" for="gestante_sim">Sim</label> </div>
                                    <div class="radio-option"> <input class="form-check-input" type="radio"
                                            name="respostas[gestante]" id="gestante_nao" value="nao" required> <label
                                            class="form-check-label" for="gestante_nao">Não</label> </div>
                                </div>
                            </div>

                            <!-- Ferimentos com farpas metálicas ou arma de fogo -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Ferimentos com farpas metálicas ou arma de fogo?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Fragmentos metálicos no corpo podem ser perigosos em exames de ressonância magnética"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option"> <input class="form-check-input" type="radio"
                                            name="respostas[ferimentos_arma_fogo]" id="ferimentos_arma_fogo_sim" value="sim"
                                            data-show-obs="obs-ferimentos_arma_fogo" required> <label
                                            class="form-check-label" for="ferimentos_arma_fogo_sim">Sim</label> </div>
                                    <div class="radio-option"> <input class="form-check-input" type="radio"
                                            name="respostas[ferimentos_arma_fogo]" id="ferimentos_arma_fogo_nao" value="nao"
                                            required>
                                        <label class="form-check-label" for="ferimentos_arma_fogo_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-ferimentos_arma_fogo">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[ferimentos_arma_fogo_local]" placeholder="Local:">
                                </div>
                            </div>

                            <!-- Trabalha com metal -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Trabalha com metal (metalúrgico, serralheiro,
                                    fundição)?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Exposição ocupacional a partículas metálicas que podem estar alojadas no corpo"></i>
                                </div>
                                <div class="radio-group">
                                    <label class="radio-option"><input class="form-check-input" type="radio"
                                            name="respostas[trabalha_com_metal]" value="sim" required> Sim</label>
                                    <label class="radio-option"><input class="form-check-input" type="radio"
                                            name="respostas[trabalha_com_metal]" value="nao" required> Não</label>
                                </div>
                            </div>

                            <!-- Traqueostomia metálica -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Traqueostomia metálica?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Tubo de metal inserido na traqueia para auxiliar na respiração"></i>
                                </div>
                                <div class="radio-group">
                                    <label class="radio-option"><input class="form-check-input" type="radio"
                                            name="respostas[traqueostomia]" value="sim" required> Sim</label>
                                    <label class="radio-option"><input class="form-check-input" type="radio"
                                            name="respostas[traqueostomia]" value="nao" required> Não</label>
                                </div>
                            </div>

                            <!-- Outro tipo de material -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Outro tipo de material interno/externo eletrônico,
                                    mecânico ou metálico?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Qualquer outro dispositivo não listado que contenha metal ou componentes eletrônicos"></i>
                                </div>
                                <div class="radio-group">
                                    <label class="radio-option"><input class="form-check-input" type="radio"
                                            name="respostas[mat_mec_metal]" value="sim" data-show-obs="obs-mat_mec_metal"
                                            required>
                                        Sim</label>
                                    <label class="radio-option"><input class="form-check-input" type="radio"
                                            name="respostas[mat_mec_metal]" value="nao" required> Não</label>
                                </div>
                                <div class="observations" id="obs-mat_mec_metal">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[mat_mec_metal_qual]" placeholder="Qual:">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[mat_mec_metal_local]" placeholder="Local:">
                                </div>
                            </div>

                        </div>

                        <div>
                            <h3>ITENS PARA VERIFICAÇÃO</h3>

                            <!-- Diabetes melitus -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Diabetes melitus?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Doença crônica que afeta o controle do açúcar no sangue, podendo exigir cuidados especiais durante exames"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[diabetes]"
                                            id="diabetes_sim" value="sim" data-show-obs="obs-diabetes" required>
                                        <label class="form-check-label" for="diabetes_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[diabetes]"
                                            id="diabetes_nao" value="nao" required>
                                        <label class="form-check-label" for="diabetes_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-diabetes">
                                    <input type="text" class="form-control form-control-sm" name="respostas[diabetes_bomba]"
                                        placeholder="Usa de bomba de insulina ou sensor de glicemia (Libre)?">
                                </div>
                            </div>

                            <!-- Hipertensão arterial sistêmica -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Hipertensão arterial sistêmica?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Pressão alta persistente, que pode exigir monitoramento especial durante procedimentos médicos"></i>
                                </div>
                                <div class="radio-group">
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            name="respostas[hipertensao]" value="sim" required> Sim</label>
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            name="respostas[hipertensao]" value="nao" required> Não</label>
                                </div>
                            </div>

                            <!-- Lesão na pele -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Tem lesão na pele?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Feridas, úlceras ou irritações cutâneas que podem contraindicar certos exames ou exigir proteção especial"></i>
                                </div>
                                <div class="radio-group">
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            name="respostas[lesao_pele]" value="sim" required> Sim</label>
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            name="respostas[lesao_pele]" value="nao" required> Não</label>
                                </div>
                            </div>

                            <!-- Cirurgia renal/insuficiência renal -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Cirurgia renal e/ou insuficiência renal aguda ou
                                    crônica?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Problemas nos rins podem afetar a eliminação de contrastes usados em exames de imagem"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[renal]" id="renal_sim"
                                            value="sim" data-show-obs="obs-renal" required>
                                        <label class="form-check-label" for="renal_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[renal]" id="renal_nao"
                                            value="nao" required>
                                        <label class="form-check-label" for="renal_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-renal">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[renal_faz_dialise]" placeholder="Faz diálise?">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[renal_proxima_dialise]"
                                        placeholder="Informe quando é a próxima diálise">
                                </div>
                            </div>

                            <!-- Aparelho ortodôntico/Prótese dentária -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Usa aparelho ortodôntico ou Prótese dentária?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivos dentários fixos ou removíveis que podem interferir em exames de imagem ou precisar ser retirados"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[protese_dentaria]"
                                            id="protese_dentaria_sim" value="sim" data-show-obs="obs-protese_dentaria"
                                            required>
                                        <label class="form-check-label" for="protese_dentaria_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[protese_dentaria]"
                                            id="protese_dentaria_nao" value="nao" required>
                                        <label class="form-check-label" for="protese_dentaria_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-protese_dentaria">
                                    <label>É removível?</label>
                                    <label class="form-check-label" for="protese_dentaria_sim"><input
                                            class="form-check-input" type="radio"
                                            name="respostas[protese_dentaria_removivel]" value="sim"> Sim</label>
                                    <label class="form-check-label" for="protese_dentaria_nao"><input
                                            class="form-check-input" type="radio"
                                            name="respostas[protese_dentaria_removivel]" value="nao"> Não</label>
                                </div>
                            </div>

                            <!-- Uso de contraste paramagnético -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Já fez uso de contraste paramagnético?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Substância usada em ressonância magnética para melhorar a visualização de estruturas internas"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[contraste]"
                                            id="contraste_sim" value="sim" data-show-obs="obs-contraste" required>
                                        <label class="form-check-label" for="contraste_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[contraste]"
                                            id="contraste_nao" value="nao" required>
                                        <label class="form-check-label" for="contraste_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-contraste">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[contraste_quando]" placeholder="Quando:">
                                    <input type="text" class="form-control form-control-sm" name="respostas[contraste_qual]"
                                        placeholder="Qual:">
                                </div>
                            </div>

                            <!-- Reação alérgica ao contraste -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Apresentou reação alérgica ao contraste
                                    paramagnético?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Respostas adversas prévias a meios de contraste, que podem exigir preparação especial ou medicação prévia"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[alergia_contraste]"
                                            id="alergia_contraste_sim" value="sim" data-show-obs="obs-alergia_contraste"
                                            required>
                                        <label class="form-check-label" for="alergia_contraste_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[alergia_contraste]"
                                            id="alergia_contraste_nao" value="nao" required>
                                        <label class="form-check-label" for="alergia_contraste_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-alergia_contraste">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[alergia_contraste_qual]" placeholder="Qual?">
                                </div>
                            </div>

                            <!-- Reação alérgica a medicação ou alimento -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Reação alérgica a alguma medicação ou alimento?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Histórico de alergias que podem influenciar na escolha de medicamentos ou materiais usados durante exames"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[alergia_geral]"
                                            id="alergia_geral_sim" value="sim" data-show-obs="obs-alergia_geral" required>
                                        <label class="form-check-label" for="alergia_geral_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[alergia_geral]"
                                            id="alergia_geral_nao" value="nao" required>
                                        <label class="form-check-label" for="alergia_geral_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-alergia_geral">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[alergia_geral_qual]" placeholder="Qual?">
                                </div>
                            </div>

                            <!-- Problemas respiratórios ou Asma -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Possui problemas respiratórios ou Asma?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Condições que podem afetar a respiração durante exames prolongados ou exigir medicamentos específicos"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio"
                                            name="respostas[problemas_respiratorios]" id="respiratorios_sim" value="sim"
                                            data-show-obs="obs-respiratorios" required>
                                        <label class="form-check-label" for="respiratorios_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio"
                                            name="respostas[problemas_respiratorios]" id="respiratorios_nao" value="nao"
                                            required>
                                        <label class="form-check-label" for="respiratorios_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-respiratorios">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[problemas_respiratorios_quais]" placeholder="Quais:">
                                </div>
                            </div>

                            <!-- Mulher: amamentando -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Mulher: está amamentando?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Pode exigir cuidados especiais com contrastes ou medicamentos que possam afetar o leite materno"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[amamentando]"
                                            id="amamentando_sim" value="sim" data-show-obs="obs-amamentando" required>
                                        <label class="form-check-label" for="amamentando_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[amamentando]"
                                            id="amamentando_nao" value="nao" required>
                                        <label class="form-check-label" for="amamentando_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-amamentando">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[amamentando_tempo]" placeholder="Há quanto tempo:">
                                </div>
                            </div>

                            <!-- Agulhas, pontos de acupuntura -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Agulhas, pontos de acupuntura?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Dispositivos ou marcas de acupuntura recente que podem interferir em exames de imagem"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[acupuntura]"
                                            id="acupuntura_sim" value="sim" data-show-obs="obs-acupuntura" required>
                                        <label class="form-check-label" for="acupuntura_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[acupuntura]"
                                            id="acupuntura_nao" value="nao" required>
                                        <label class="form-check-label" for="acupuntura_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-acupuntura">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[acupuntura_onde]" placeholder="Onde?">
                                </div>
                            </div>

                            <!-- Tatuagem ou maquiagem definitiva -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Tatuagem ou maquiagem definitiva?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Pigmentos podem conter metais e aquecer durante exames de ressonância magnética"></i>
                                </div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[tatuagem]"
                                            id="tatuagem_sim" value="sim" data-show-obs="obs-tatuagem" required>
                                        <label class="form-check-label" for="tatuagem_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[tatuagem]"
                                            id="tatuagem_nao" value="nao" required>
                                        <label class="form-check-label" for="tatuagem_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="obs-tatuagem">
                                    <input type="text" class="form-control form-control-sm" name="respostas[tatuagem_local]"
                                        placeholder="Local:">
                                    <input type="text" class="form-control form-control-sm"
                                        name="respostas[tatuagem_quando]" placeholder="Quando fez?">
                                </div>
                            </div>

                            <!-- Lentes de contato ou piercing -->
                            <div class="question-item">
                                <div class="question-text">
                                    <span class="text-danger">*</span> Lentes de contato ou piercing?
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Devem ser removidos antes de certos exames para evitar interferências ou danos"></i>
                                </div>
                                <div class="radio-group">
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            name="respostas[lentes_piercing]" value="sim" required> Sim</label>
                                    <label class="form-check-label"><input class="form-check-input" type="radio"
                                            name="respostas[lentes_piercing]" value="nao" required> Não</label>
                                </div>
                            </div>

                            <!-- Vulnerável -->
                            <div class="question-item">
                                <div class="question-text">
                                    Vulnerável:
                                    <i class="bi bi-question-circle-fill text-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="right"
                                        title="Condições que exigem atenção especial, adaptação de comunicação ou cuidados diferenciados"></i>
                                </div>
                                <div class="checkbox-group">
                                    <label class="form-check-label m-2"><input class="form-check-input" type="checkbox"
                                            name="respostas[vulneravel_necessidades_especiais]" value="sim"> Necessidades
                                        especiais</label>
                                    <label class="form-check-label m-2"><input class="form-check-input" type="checkbox"
                                            name="respostas[vulneravel_nao_fala_portugues]" value="sim"> Não fala
                                        português</label>
                                    <label class="form-check-label m-2"><input class="form-check-input" type="checkbox"
                                            name="respostas[vulneravel_disturbio]" value="sim"> Distúrbio emocional ou
                                        psiquiátrico</label>
                                </div>
                            </div>
                        </div>

                    <?php elseif ($paciente['tipo_exame'] === 'TC'): ?>

                        <!-- Formulário específico para Tomografia -->
                        <div class="form-section">
                            <h2 class="form-title">Informações para Tomografia</h2>

                            <!-- Contraste iodado -->
                            <div class="question-item">
                                <div class="question-text">Já fez exame com contraste iodado antes?</div>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[contraste_iodado]"
                                            id="contraste_sim" value="sim" data-show-obs="contrasteObs">
                                        <label class="form-check-label" for="contraste_sim">Sim</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="respostas[contraste_iodado]"
                                            id="contraste_nao" value="nao">
                                        <label class="form-check-label" for="contraste_nao">Não</label>
                                    </div>
                                </div>
                                <div class="observations" id="contrasteObs">
                                    <input type="text" class="form-control form-control-sm" name="respostas[contraste_info]"
                                        placeholder="Teve alguma reação? Quando foi?">
                                </div>
                            </div>

                            <!-- Outras questões específicas para TC... -->

                        </div>

                    <?php endif; ?>

                    <!-- Observações gerais -->
                    <div class="question-item">
                        <div class="question-text">Observações ou informações adicionais:</div>
                        <textarea class="form-control" name="respostas[observacoes]" rows="3"
                            placeholder="Descreva qualquer informação relevante que não foi abordada"></textarea>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-submit">Enviar Formulário</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Ativar tooltips
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            // Função para controlar a visibilidade das observações
            function toggleObservations(radio) {
                const obsId = radio.getAttribute('data-show-obs');
                const obsElement = document.getElementById(obsId);

                if (radio.checked && radio.value === 'sim') {
                    obsElement.classList.add('active');
                } else {
                    obsElement.classList.remove('active');
                }
            }

            // Configurar eventos para todos os grupos de radio buttons
            document.querySelectorAll('input[type="radio"][name^="respostas"]').forEach(radio => {
                radio.addEventListener('change', function () {
                    // Encontrar todos os radios no mesmo grupo (com o mesmo name)
                    const groupName = this.getAttribute('name');
                    const radiosInGroup = document.querySelectorAll(`input[type="radio"][name="${groupName}"]`);

                    // Verificar cada radio no grupo
                    radiosInGroup.forEach(r => {
                        if (r.hasAttribute('data-show-obs')) {
                            toggleObservations(r);
                        }
                    });
                });

                // Inicializar o estado correto
                if (radio.hasAttribute('data-show-obs') && radio.checked) {
                    toggleObservations(radio);
                }
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>

    <script src="<?php echo BASE_URL; ?>/dist/js/vendor.js"></script>
    <script src="<?php echo BASE_URL; ?>/dist/js/adminx.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

</body>

</html>