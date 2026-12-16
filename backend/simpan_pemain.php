<?php
session_start();

$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $_SESSION['player1_name'] = $data['player1'];
    $_SESSION['player2_name'] = $data['player2'];
    $_SESSION['giliranPertama'] = $data['giliranPertama'];
    $_SESSION['giliranAktif'] = $data['giliranPertama'];

    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>