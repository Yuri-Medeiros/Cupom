<?php
// lib/utils.php
function flash($key, $value=null) {
    if ($value === null) {
        if (!empty($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $value;
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: /index.php');
        exit;
    }
}

function is_associado() {
    return isset($_SESSION['user']) && $_SESSION['user']['tipo'] === 'associado';
}

function is_comerciante() {
    return isset($_SESSION['user']) && $_SESSION['user']['tipo'] === 'comerciante';
}

function redirect($path) {
    
    header("Location: $path");
    exit;
}

function generate_coupon_code() {

    $bytes = random_bytes(6);
    return strtoupper(bin2hex($bytes));
}

function today() {
    return (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d');
}

function render_header($title="Cupons") {

    //Cria o header do html
    echo '<!doctype html><html lang="pt-br"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">';
    echo '<link rel="stylesheet" href="assets/css/style.css">';
    echo "<title>" . e($title) . "</title></head><body>";

    //Cria o nav do html
    echo '<nav class="navbar navbar-expand-lg navbar-dark bg-dark"><div class="container-fluid">';
    echo '<a class="navbar-brand" href="/cupom">Cupons</a>';
    echo '<div class="collapse navbar-collapse">';
    echo '<ul class="navbar-nav me-auto mb-2 mb-lg-0">';

    if (!empty($_SESSION['user'])) {
        //Se usuario logado

        if (is_associado()) {
            //Se usuario é associado, mostra itens especificos no menu

            
            echo '<li class="nav-item"><a class="nav-link" href="dashboard.php">Painel</a></li>';
            echo '<li class="nav-item"><a class="nav-link" href="reservar.php">Reservar</a></li>';
            echo '<li class="nav-item"><a class="nav-link" href="minhas_reservas.php">Minhas Reservas</a></li>';
        } elseif (is_comerciante()) {
            //Se usuario é comerciante, mostra itens especificos no menu

            echo '<li class="nav-item"><a class="nav-link" href="dashboard.php">Painel</a></li>';
            echo '<li class="nav-item"><a class="nav-link" href="cadastrar_cupom.php">Gerar Cupons</a></li>';
            echo '<li class="nav-item"><a class="nav-link" href="listar_cupons.php">Meus Cupons</a></li>';
            echo '<li class="nav-item"><a class="nav-link" href="registrar_uso.php">Registrar Uso</a></li>';
        }
    }

    //Fecha lista
    echo '</ul>';

    if (!empty($_SESSION['user'])) {
        //Se usuario logado, mostra botão de sair

        echo '<span class="navbar-text me-3">' . e($_SESSION['user']['nome']) . '</span>';
        echo '<a class="btn btn-outline-light btn-sm" href="/cupom/logout.php">Sair</a>';

    } else {
        //Se usuario não logado, mostra botão de login e cadastro

        echo '<a class="btn btn-outline-light btn-sm me-2" href="login.php">Entrar</a>';
        echo '<a class="btn btn-success btn-sm" href="registrar.php">Cadastrar</a>';
    }

    //Fecha main
    echo '</div></div></nav><main class="container py-4">';

    if ($msg = flash('success')) {
        echo '<div class="alert alert-success">' . e($msg) . '</div>';
    }
    if ($msg = flash('error')) {
        echo '<div class="alert alert-danger">' . e($msg) . '</div>';
    }
}

function render_footer() {
    echo '</main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script></body></html>';
}
