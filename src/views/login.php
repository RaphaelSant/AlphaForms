<?php
$pageTitle = 'Login - AlphaForms';
?>
<!doctype html>
<html lang="pt-br">

<head>
    <title><?php echo $pageTitle; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/dist/css/adminx.css" media="screen">
</head>

<body>
    <div class="adminx-container d-flex justify-content-center align-items-center">
        <div class="page-login">
            <div class="text-center">
                <h2>AlphaForms</h2>
                <p class="text-muted">Por favor, entre com suas credenciais</p>
            </div>

            <div class="card">
                <div class="card-body">

                    <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php
                            echo $_SESSION['error_message'];
                            unset($_SESSION['error_message']); // Limpa a mensagem após exibir
                            ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo BASE_URL; ?>/login" method="POST">
                        <div class="form-group">
                            <label for="inputUsuario" class="form-label">Usuário</label>
                            <input type="text" class="form-control" id="inputUsuario" name="usuario"
                                placeholder="Seu usuário" required>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="inputPassword" name="senha"
                                placeholder="Senha" required>
                        </div>
                        <button type="submit" class="btn btn-sm btn-block btn-primary">Entrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>