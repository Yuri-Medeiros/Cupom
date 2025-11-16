<?php

//Valida formato do email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

//Adapta para que tenha somente números
function only_digits($s) { return preg_replace('/\D+/', '', $s); }


function validate_cpf($cpf) {

    $cpf = only_digits($cpf);
    
    //Verifica tamanho e composição
    if (strlen($cpf) != 11 || preg_match('/^(\\d)\\1{10}$/', $cpf)) return false;
    
    //Verifica digito
    for ($t = 9; $t < 11; $t++) {

        $d = 0;
        
        for ($c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        
        $d = ((10 * $d) % 11) % 10;
    
        //Se errado, retorna falso
        if ($cpf[$c] != $d) return false;
    }
    
    return true;
}

function validate_cnpj($cnpj) {
    $cnpj = only_digits($cnpj);

    //Verifica tamanho e composição
    if (strlen($cnpj) != 14 || preg_match('/^(\\d)\\1{13}$/', $cnpj)) return false;
    
    $lengths = [5,6];

    //Verfica digito
    for ($t = 12; $t < 14; $t++) {
        $d = 0;
        $p = $t - 7;
        
        for ($i = 0; $i < $t; $i++) {
            $d += $cnpj[$i] * $p--;
            if ($p < 2) $p = 9;
        }

        $d = $d % 11;
        $d = $d < 2 ? 0 : 11 - $d;
        
        //Se errado, retorna falso
        if ($cnpj[$i] != $d) return false;
    }

    return true;
}


function validate_passwords($senha, $confirm) {
    return strlen($senha) >= 6 && $senha === $confirm;
}
