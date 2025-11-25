<?php
// formatacao.php

function soNumeros($v) {
    return preg_replace('/\D+/', '', (string)$v);
}

function formatarCpf($v) {
    $v = soNumeros($v);
    if (strlen($v) !== 11) {
        return $v; // se estiver incompleto, devolve como veio
    }
    return substr($v, 0, 3) . '.' .
           substr($v, 3, 3) . '.' .
           substr($v, 6, 3) . '-' .
           substr($v, 9, 2);
}

function formatarTelefone($v) {
    $v = soNumeros($v);

    if (strlen($v) === 11) {
        // (81) 99999-9999
        return '(' . substr($v, 0, 2) . ') ' .
               substr($v, 2, 5) . '-' .
               substr($v, 7, 4);
    }

    if (strlen($v) === 10) {
        // (81) 9999-9999
        return '(' . substr($v, 0, 2) . ') ' .
               substr($v, 2, 4) . '-' .
               substr($v, 6, 4);
    }

    return $v;
}
