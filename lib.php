<?php
// ---- utilidades comunes, compatibles con PHP 5.6+ ----
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_WARNING);
ini_set('display_errors', '0');
date_default_timezone_set('America/Caracas');

define('DB_FILE', __DIR__ . '/datos.php');
define('AJ_FILE', __DIR__ . '/ajustes.php');
define('DB_CAB', "<?php exit; ?>\n");
define('DB_LOCK', __DIR__ . '/datos.lock');

function db_leer() {
    if (!is_file(DB_FILE)) return array();
    $raw = @file_get_contents(DB_FILE);
    if ($raw === false) return array();
    $pos = strpos($raw, "\n");
    if ($pos !== false) $raw = substr($raw, $pos + 1);
    $db = json_decode($raw, true);
    return is_array($db) ? $db : array();
}

function db_guardar($db) {
    $json = DB_CAB . json_encode($db, JSON_UNESCAPED_UNICODE);
    $tmp  = DB_FILE . '.' . getmypid() . '.tmp';
    if (@file_put_contents($tmp, $json, LOCK_EX) !== false) {
        if (@rename($tmp, DB_FILE)) return true;
    }
    @unlink($tmp);
    return (@file_put_contents(DB_FILE, $json, LOCK_EX) !== false);
}

function db_bloqueo() {
    $fp = @fopen(DB_LOCK, 'c');
    if ($fp) { @flock($fp, LOCK_EX); }
    return $fp;
}

function db_libera($fp) {
    if ($fp) { @flock($fp, LOCK_UN); @fclose($fp); }
}

function db_modificar($fn) {
    $fp = db_bloqueo();
    $db = db_leer();
    $db = call_user_func($fn, $db);
    if (is_array($db)) db_guardar($db);
    db_libera($fp);
    return $db;
}

function aj_leer() {
    $d = array('q1' => '', 'q2' => '');
    if (!is_file(AJ_FILE)) return $d;
    $raw = @file_get_contents(AJ_FILE);
    if ($raw === false) return $d;
    $pos = strpos($raw, "\n");
    if ($pos !== false) $raw = substr($raw, $pos + 1);
    $j = json_decode($raw, true);
    if (is_array($j)) {
        if (isset($j['q1'])) $d['q1'] = (string)$j['q1'];
        if (isset($j['q2'])) $d['q2'] = (string)$j['q2'];
    }
    return $d;
}

function aj_guardar($q1, $q2) {
    $json = DB_CAB . json_encode(array('q1' => $q1, 'q2' => $q2), JSON_UNESCAPED_UNICODE);
    $tmp  = AJ_FILE . '.' . getmypid() . '.tmp';
    if (@file_put_contents($tmp, $json, LOCK_EX) !== false) {
        if (@rename($tmp, AJ_FILE)) return true;
    }
    @unlink($tmp);
    return (@file_put_contents(AJ_FILE, $json, LOCK_EX) !== false);
}

function rec($a, $k, $def = '') {
    return (is_array($a) && isset($a[$k])) ? $a[$k] : $def;
}

function txt($v, $max = 0) {
    $v = trim((string)$v);
    $v = str_replace(array("\r\n", "\r"), "\n", $v);
    $v = strip_tags($v);
    if ($max > 0) {
        if (function_exists('mb_substr')) $v = mb_substr($v, 0, $max, 'UTF-8');
        elseif (strlen($v) > $max) $v = substr($v, 0, $max);
    }
    return $v;
}

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function base_url() {
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    if ($dir === '/' || $dir === '.') $dir = '';
    return $dir . '/';
}

function ir($destino) {
    header('Location: ' . base_url() . ltrim($destino, '/'));
    exit;
}

function ip_cliente() {
    $claves = array('HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR');
    foreach ($claves as $k) {
        if (!empty($_SERVER[$k])) {
            $p = explode(',', $_SERVER[$k]);
            return trim($p[0]);
        }
    }
    return '';
}

function navegador() {
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    if (stripos($ua, 'Edg') !== false) return 'Edge';
    if (stripos($ua, 'OPR') !== false || stripos($ua, 'Opera') !== false) return 'Opera';
    if (stripos($ua, 'Chrome') !== false) return 'Chrome';
    if (stripos($ua, 'Firefox') !== false) return 'Firefox';
    if (stripos($ua, 'Safari') !== false) return 'Safari';
    return 'Desconocido';
}

function sistema() {
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    if (stripos($ua, 'Android') !== false) return 'Android';
    if (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) return 'iOS';
    if (stripos($ua, 'Windows') !== false) return 'Windows';
    if (stripos($ua, 'Mac OS') !== false || stripos($ua, 'Macintosh') !== false) return 'macOS';
    if (stripos($ua, 'Linux') !== false) return 'Linux';
    return 'Desconocido';
}