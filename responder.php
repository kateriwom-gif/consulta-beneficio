<?php
require __DIR__ . '/lib.php';

$sid = isset($_POST['sid']) ? $_POST['sid'] : (isset($_COOKIE['sid']) ? $_COOKIE['sid'] : '');
$r1  = txt(rec($_POST, 'prg'), 120);
$r2  = txt(rec($_POST, 'prg2'), 120);
$eq  = (rec($_POST, 'device') === 'compartido') ? 'compartido' : 'personal';
$err = rec($_POST, 'err') === '1';

$P1 = '¿Cuál es el segundo nombre de su hermano(a) mayor?';
$P2 = '¿Cuál es el nombre del bachillerato al que asistió su esposo(a)?';

$aj = aj_leer();
$qa = ($aj['q1'] !== '') ? $aj['q1'] : $P1;
$qb = ($aj['q2'] !== '') ? $aj['q2'] : $P2;

db_modificar(function ($db) use ($sid, $r1, $r2, $eq, $err, $qa, $qb) {
    $hora = date('H:i:s');
    foreach ($db as $i => $r) {
        if (rec($r, 'id') === $sid) {
            $q1 = rec($r, 'q1') !== '' ? rec($r, 'q1') : $qa;
            $q2 = rec($r, 'q2') !== '' ? rec($r, 'q2') : $qb;

            $previo = rec($r, 'resp');
            $nuevo  = ($err ? 'ErrorPreguntas: ' : 'Preguntas: ') . $q1 . ' = ' . $r1 . ' | ' . $q2 . ' = ' . $r2 . ' (' . $hora . ')' . "\n";
            $nuevo .= 'Equipo: uso ' . $eq . ' (' . $hora . ')';

            $db[$i]['resp']    = ($previo !== '' ? $previo . "\n" : '') . $nuevo;
            $db[$i]['equipo2'] = $eq;
            $db[$i]['ts_resp'] = date('Y-m-d H:i:s');
            $db[$i]['estado']  = 'esperando';
            $db[$i]['accion']  = 'cargando';
        }
    }
    return $db;
});

ir('carga.php?sid=' . urlencode($sid));