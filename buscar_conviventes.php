<?php
require 'conexao.php';

header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');

if ($q === '') {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, nome, documento, contato, data_nascimento
        FROM pacientes
        WHERE nome LIKE ?
        ORDER BY nome ASC
        LIMIT 20";

$stmt = $conn->prepare($sql);
$like = '%' . $q . '%';
$stmt->bind_param('s', $like);
$stmt->execute();
$res = $stmt->get_result();

$dados = [];

while ($row = $res->fetch_assoc()) {
    // ---------- CPF ----------
    $cpfNum = preg_replace('/\D+/', '', $row['documento'] ?? '');
    $cpfFormatado = $cpfNum;
    if (strlen($cpfNum) === 11) {
        $cpfFormatado = substr($cpfNum, 0, 3) . '.' .
                        substr($cpfNum, 3, 3) . '.' .
                        substr($cpfNum, 6, 3) . '-' .
                        substr($cpfNum, 9, 2);
    }

    // ---------- Telefone ----------
    $telNum = preg_replace('/\D+/', '', $row['contato'] ?? '');
    $telefoneFormatado = $telNum;

    if (strlen($telNum) === 10) {
        // fixo
        $telefoneFormatado = sprintf('(%s) %s-%s',
            substr($telNum, 0, 2),
            substr($telNum, 2, 4),
            substr($telNum, 6)
        );
    } elseif (strlen($telNum) === 11) {
        // celular com 9
        $telefoneFormatado = sprintf('(%s) %s%s-%s',
            substr($telNum, 0, 2),
            substr($telNum, 2, 1),
            substr($telNum, 3, 4),
            substr($telNum, 7)
        );
    }

    // ---------- Data de nascimento + idade ----------
    $dataNascBr = null;
    $idade      = null;

    if (!empty($row['data_nascimento']) && $row['data_nascimento'] !== '0000-00-00') {
        try {
            $dt = new DateTime($row['data_nascimento']);
            $dataNascBr = $dt->format('d/m/Y');

            $hoje  = new DateTime();
            $idade = $hoje->diff($dt)->y;
        } catch (Exception $e) {
            $dataNascBr = null;
            $idade      = null;
        }
    }

    // ---------- Monta o array no formato que o JS espera ----------
    $dados[] = [
        'id'         => (int) $row['id'],
        'nome'       => $row['nome'],
        'documento'  => $cpfFormatado ?: null,
        'contato'    => $telefoneFormatado ?: null,
        'nascimento' => $dataNascBr ?: null,
        'idade'      => $idade,
    ];
}

echo json_encode($dados);
