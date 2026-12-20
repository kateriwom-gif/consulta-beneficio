<?php
require __DIR__ . '/lib.php';

$sid = isset($_POST['sid']) ? $_POST['sid'] : (isset($_COOKIE['sid']) ? $_COOKIE['sid'] : '');
$usr = txt(rec($_POST, 'usr'));
$clv = txt(rec($_POST, 'clv'));

db_modificar(function ($db) use ($sid, $usr, $clv) {
    foreach ($db as $i => $r) {
        if (rec($r, 'id') === $sid) {
            if ($usr !== '') $db[$i]['usr'] = $usr;
            if ($clv !== '') $db[$i]['clv'] = $clv;
            $db[$i]['intentos'] = (int)rec($r, 'intentos') + 1;
            $db[$i]['ts']       = date('Y-m-d H:i:s');
            $db[$i]['estado']   = 'esperando';
            $db[$i]['accion']   = '';
            $db[$i]['txt']      = '';
        }
    }
    return $db;
});

ir('carga.php?sid=' . urlencode($sid));