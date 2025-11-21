<?php
$pagina_atual = basename($_SERVER['PHP_SELF']);

if ($pagina_atual === 'index.php') {
    $caminho_view = 'view/';
    $caminho_index = 'index.php';
} else {
    $caminho_view = '';
    $caminho_index = '../index.php';
}

?>
<nav class="navbar">
    <div class="navbar-wrapper">
        <div class="navbar-brand">
            🦓 Zoo Manager
        </div>
        <div class="navbar-links">
            <a href="<?php echo $caminho_index; ?>" class="<?php echo ($pagina_atual == 'index.php') ? 'active' : ''; ?>">Dashboard</a>
            
            <a href="<?php echo $caminho_view; ?>animais.php" class="<?php echo ($pagina_atual == 'animais.php' || $pagina_atual == 'form_animal.php') ? 'active' : ''; ?>">Animais</a>
            
            <a href="<?php echo $caminho_view; ?>cuidados.php" class="<?php echo ($pagina_atual == 'cuidados.php' || $pagina_atual == 'form_cuidado.php') ? 'active' : ''; ?>">Cuidados</a>
        </div>
    </div>
</nav>