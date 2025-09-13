<?php
$pageTitle = 'Página não encontrada';
// Não é necessário chamar a sessão ou header aqui, pois o index.php já faz isso.
// Apenas o conteúdo visual da página de erro.
?>
<div class="page-error">
    <div class="error-code">404</div>
    <h1>Página não encontrada</h1>
    <p class="text-muted mb-5">
        Oops... a página que você solicitou não foi encontrada.
    </p>
    <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-primary">Voltar para o painel</a>
</div>