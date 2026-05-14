<?php
include("conect.php");

$id_client = isset($_POST['id_client']) ? (int)$_POST['id_client'] : 0;

// ─── Grupos y sus 6 partidos ────────────────────────────────────────────────
$group_letters = ['a','b','c','d','e','f','g','h','i','j','k','l'];

foreach ($group_letters as $gl) {
    // 6 partidos por grupo, 2 equipos por partido
    for ($g = 1; $g <= 6; $g++) {
        $c1 = isset($_POST["country1Game{$g}{$gl}"]) ? (int)$_POST["country1Game{$g}{$gl}"] : 0;
        $r1 = isset($_POST["result1Game{$g}{$gl}"])  ? (int)$_POST["result1Game{$g}{$gl}"]  : 0;
        $c2 = isset($_POST["country2Game{$g}{$gl}"]) ? (int)$_POST["country2Game{$g}{$gl}"] : 0;
        $r2 = isset($_POST["result2Game{$g}{$gl}"])  ? (int)$_POST["result2Game{$g}{$gl}"]  : 0;

        if ($c1 > 0 && $c2 > 0) {
            $table = "results_group_{$gl}";
            $con->query("INSERT INTO {$table} (id_client, id_country, result) VALUES ($id_client, $c1, $r1)");
            $con->query("INSERT INTO {$table} (id_client, id_country, result) VALUES ($id_client, $c2, $r2)");
        }
    }
}

// ─── Ronda de 32 (16 clasificados) ─────────────────────────────────────────
$r32 = [];
for ($i = 1; $i <= 16; $i++) {
    $r32[] = isset($_POST["r32_t{$i}"]) ? (int)$_POST["r32_t{$i}"] : 0;
}
if (array_sum($r32) > 0) {
    $cols = implode(', ', array_map(fn($i) => "c{$i}", range(1, 16)));
    $vals = implode(', ', array_map(fn($v) => $v, $r32));
    $con->query("INSERT INTO round_32_picks (id_client, {$cols}) VALUES ($id_client, {$vals})");
}

// ─── Octavos de Final (8 clasificados) ──────────────────────────────────────
$r16 = [];
for ($i = 1; $i <= 8; $i++) {
    $r16[] = isset($_POST["r16_t{$i}"]) ? (int)$_POST["r16_t{$i}"] : 0;
}
if (array_sum($r16) > 0) {
    $cols = implode(', ', array_map(fn($i) => "c{$i}", range(1, 8)));
    $vals = implode(', ', array_map(fn($v) => $v, $r16));
    $con->query("INSERT INTO round_16_picks (id_client, {$cols}) VALUES ($id_client, {$vals})");
}

// ─── Cuartos / Semifinales (4 equipos) ──────────────────────────────────────
$sf1 = isset($_POST['id_country_one'])   ? (int)$_POST['id_country_one']   : 0;
$sf2 = isset($_POST['id_country_two'])   ? (int)$_POST['id_country_two']   : 0;
$sf3 = isset($_POST['id_country_three']) ? (int)$_POST['id_country_three'] : 0;
$sf4 = isset($_POST['id_country_four'])  ? (int)$_POST['id_country_four']  : 0;

if ($sf1 && $sf2 && $sf3 && $sf4) {
    $con->query("INSERT INTO finished_four (id_client, id_country_one, id_country_two, id_country_three, id_country_four)
                 VALUES ($id_client, $sf1, $sf2, $sf3, $sf4)");
}

// ─── Finalistas (2 equipos) ─────────────────────────────────────────────────
$f1 = isset($_POST['id_country_one_finish']) ? (int)$_POST['id_country_one_finish'] : 0;
$f2 = isset($_POST['id_country_two_finish']) ? (int)$_POST['id_country_two_finish'] : 0;

if ($f1 && $f2) {
    $con->query("INSERT INTO finished_two (id_client, id_country_one, id_country_two)
                 VALUES ($id_client, $f1, $f2)");
}

// ─── Campeón ────────────────────────────────────────────────────────────────
$champion = isset($_POST['id_country_champion']) ? (int)$_POST['id_country_champion'] : 0;

if ($champion) {
    $con->query("INSERT INTO finish_one (id_client, id_country) VALUES ($id_client, $champion)");
}

// ─── Goleador ───────────────────────────────────────────────────────────────
$goal_scorer = isset($_POST['goal_scorer']) ? $con->real_escape_string(trim($_POST['goal_scorer'])) : '';

if ($goal_scorer !== '') {
    $ok = $con->query("INSERT INTO goal_scorer (id_client, player) VALUES ($id_client, '$goal_scorer')");
    if ($ok) {
        echo "<script>alert('¡Pronóstico registrado correctamente!'); window.location='../../index.php';</script>";
    } else {
        echo "<script>alert('No se pudo guardar el pronóstico. Por favor verifica los datos.'); history.back();</script>";
    }
} else {
    echo "<script>alert('Debes ingresar un goleador.'); history.back();</script>";
}
?>
