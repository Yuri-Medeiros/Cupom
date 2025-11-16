<?php
// lib/auth.php
function login_user($pdo, $doc, $senha, $tipo) {
    if ($tipo === 'associado') {
        $stmt = $pdo->prepare("SELECT cpf_associado as doc, nom_associado as nome, email_associado as email, sen_associado as hash FROM associado WHERE cpf_associado = ?");
    } else {
        $stmt = $pdo->prepare("SELECT cnpj_comercio as doc, nom_fantasia_comercio as nome, email_comercio as email, sen_comercio as hash FROM comercio WHERE cnpj_comercio = ?");
    }
    $stmt->execute([$doc]);
    $u = $stmt->fetch();
    if (!$u) return false;
    if (!password_verify($senha, $u['hash'])) return false;
    $_SESSION['user'] = [
        'tipo' => $tipo,
        'doc'  => $u['doc'],
        'nome' => $u['nome'],
        'email' => $u['email']
    ];
    return true;
}
