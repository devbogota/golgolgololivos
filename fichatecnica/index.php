<?php
session_start();

$groups = [
    'A' => [
        ['id'=>1,  'name'=>'México',         'iso'=>'mx'],
        ['id'=>2,  'name'=>'Sudáfrica',       'iso'=>'za'],
        ['id'=>3,  'name'=>'Corea del Sur',   'iso'=>'kr'],
        ['id'=>4,  'name'=>'Chequia',         'iso'=>'cz'],
    ],
    'B' => [
        ['id'=>5,  'name'=>'Canadá',          'iso'=>'ca'],
        ['id'=>6,  'name'=>'Bosnia-Herz.',    'iso'=>'ba'],
        ['id'=>7,  'name'=>'Qatar',           'iso'=>'qa'],
        ['id'=>8,  'name'=>'Suiza',           'iso'=>'ch'],
    ],
    'C' => [
        ['id'=>9,  'name'=>'Brasil',          'iso'=>'br'],
        ['id'=>10, 'name'=>'Marruecos',       'iso'=>'ma'],
        ['id'=>11, 'name'=>'Haití',           'iso'=>'ht'],
        ['id'=>12, 'name'=>'Escocia',         'iso'=>'gb-sct'],
    ],
    'D' => [
        ['id'=>13, 'name'=>'Estados Unidos',  'iso'=>'us'],
        ['id'=>14, 'name'=>'Paraguay',        'iso'=>'py'],
        ['id'=>15, 'name'=>'Australia',       'iso'=>'au'],
        ['id'=>16, 'name'=>'Turquía',         'iso'=>'tr'],
    ],
    'E' => [
        ['id'=>17, 'name'=>'Alemania',        'iso'=>'de'],
        ['id'=>18, 'name'=>'Curazao',         'iso'=>'cw'],
        ['id'=>19, 'name'=>'Costa de Marfil', 'iso'=>'ci'],
        ['id'=>20, 'name'=>'Ecuador',         'iso'=>'ec'],
    ],
    'F' => [
        ['id'=>21, 'name'=>'Países Bajos',    'iso'=>'nl'],
        ['id'=>22, 'name'=>'Japón',           'iso'=>'jp'],
        ['id'=>23, 'name'=>'Suecia',          'iso'=>'se'],
        ['id'=>24, 'name'=>'Túnez',           'iso'=>'tn'],
    ],
    'G' => [
        ['id'=>25, 'name'=>'Bélgica',         'iso'=>'be'],
        ['id'=>26, 'name'=>'Egipto',          'iso'=>'eg'],
        ['id'=>27, 'name'=>'Irán',            'iso'=>'ir'],
        ['id'=>28, 'name'=>'Nueva Zelanda',   'iso'=>'nz'],
    ],
    'H' => [
        ['id'=>29, 'name'=>'España',          'iso'=>'es'],
        ['id'=>30, 'name'=>'Cabo Verde',      'iso'=>'cv'],
        ['id'=>31, 'name'=>'Arabia Saudita',  'iso'=>'sa'],
        ['id'=>32, 'name'=>'Uruguay',         'iso'=>'uy'],
    ],
    'I' => [
        ['id'=>33, 'name'=>'Francia',         'iso'=>'fr'],
        ['id'=>34, 'name'=>'Senegal',         'iso'=>'sn'],
        ['id'=>35, 'name'=>'Irak',            'iso'=>'iq'],
        ['id'=>36, 'name'=>'Noruega',         'iso'=>'no'],
    ],
    'J' => [
        ['id'=>37, 'name'=>'Argentina',       'iso'=>'ar'],
        ['id'=>38, 'name'=>'Argelia',         'iso'=>'dz'],
        ['id'=>39, 'name'=>'Austria',         'iso'=>'at'],
        ['id'=>40, 'name'=>'Jordania',        'iso'=>'jo'],
    ],
    'K' => [
        ['id'=>41, 'name'=>'Portugal',        'iso'=>'pt'],
        ['id'=>42, 'name'=>'Congo DR',        'iso'=>'cd'],
        ['id'=>43, 'name'=>'Uzbekistán',      'iso'=>'uz'],
        ['id'=>44, 'name'=>'Colombia',        'iso'=>'co'],
    ],
    'L' => [
        ['id'=>45, 'name'=>'Inglaterra',      'iso'=>'gb-eng'],
        ['id'=>46, 'name'=>'Croacia',         'iso'=>'hr'],
        ['id'=>47, 'name'=>'Ghana',           'iso'=>'gh'],
        ['id'=>48, 'name'=>'Panamá',          'iso'=>'pa'],
    ],
];

$group_letters = array_keys($groups);
$total_groups  = count($group_letters);
$jornadas = [[0,1,2,3],[0,2,1,3],[0,3,1,2]];
$id_client = isset($_GET['id']) ? (int)$_GET['id'] : 0;

function teamOptions($groups) {
    $html = '<option value="0">— Seleccione —</option>';
    foreach ($groups as $letter => $teams) {
        $html .= "<optgroup label=\"Grupo {$letter}\">";
        foreach ($teams as $t) {
            $html .= "<option value=\"{$t['id']}\">{$t['name']}</option>";
        }
        $html .= '</optgroup>';
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Polla Mundial 2026 - Olivos</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/animate/animate.css">
    <link rel="stylesheet" href="vendor/select2/select2.min.css">
    <link rel="stylesheet" href="css/util.css">
    <link rel="stylesheet" href="css/main.css">
    <!-- Banderas reales (librería CSS) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.0.0/css/flag-icons.min.css"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
    <style>
    :root { --green:#28a745; --green-dark:#1e7e34; }

    /* ── Pantalla de bienvenida ── */
    #welcome { padding:10px 0 20px; }
    .welcome-title { text-align:center; font-size:22px; font-weight:900; color:#222; margin-bottom:4px; }
    .welcome-sub   { text-align:center; font-size:14px; color:#777; margin-bottom:22px; }

    .groups-grid {
        display:grid;
        grid-template-columns:repeat(4,1fr);
        gap:12px; margin-bottom:20px;
    }
    @media(max-width:600px){ .groups-grid{grid-template-columns:repeat(3,1fr);} }
    @media(max-width:380px){ .groups-grid{grid-template-columns:repeat(2,1fr);} }

    .group-card {
        background:#fff; border:2px solid #e8e8e8; border-radius:14px;
        padding:12px 8px; text-align:center; cursor:pointer;
        transition:border-color .2s, box-shadow .2s, transform .15s;
    }
    .group-card:hover { border-color:var(--green); box-shadow:0 4px 14px rgba(40,167,69,.2); transform:translateY(-2px); }
    .group-card.done  { border-color:var(--green); background:#f0fff4; }

    .group-ball {
        width:44px; height:44px; border-radius:50%;
        background:var(--green); color:#fff;
        font-size:20px; font-weight:900;
        display:flex; align-items:center; justify-content:center;
        margin:0 auto 8px;
        box-shadow:0 3px 8px rgba(40,167,69,.35);
    }
    .group-card.done .group-ball { background:var(--green-dark); }

    .group-card-flags { display:flex; justify-content:center; gap:4px; flex-wrap:wrap; margin-bottom:6px; }
    .group-card-flags .fi { width:22px!important; height:16px; border-radius:2px; box-shadow:0 1px 3px rgba(0,0,0,.2); }

    .group-card-name { font-size:10px; color:#999; line-height:1.4; }
    .done-badge { display:none; font-size:11px; color:var(--green-dark); font-weight:700; margin-top:4px; }
    .group-card.done .done-badge { display:block; }

    .btn-start-all {
        display:block; width:100%; padding:13px;
        background:var(--green); color:#fff; font-weight:700; font-size:15px;
        border:none; border-radius:25px; cursor:pointer; transition:background .2s;
    }
    .btn-start-all:hover { background:var(--green-dark); }

    /* ── Progreso ── */
    .progress-wrap { background:#e9ecef; border-radius:4px; height:7px; margin-bottom:4px; }
    .progress-fill  { height:100%; border-radius:4px; background:var(--green); transition:width .4s; }
    .progress-label { font-size:11px; color:#aaa; text-align:right; margin-bottom:16px; }

    /* ── Encabezado grupo ── */
    .group-header { text-align:center; padding:8px 0 18px; }
    .group-circle {
        width:56px; height:56px; border-radius:50%;
        background:var(--green); color:#fff;
        font-size:26px; font-weight:900;
        display:flex; align-items:center; justify-content:center;
        margin:0 auto 8px; box-shadow:0 4px 10px rgba(40,167,69,.3);
    }
    .group-hname { font-size:18px; font-weight:700; color:#222; margin-bottom:8px; }
    .group-hteams { display:flex; justify-content:center; gap:14px; flex-wrap:wrap; }
    .group-hteams span { display:flex; align-items:center; gap:5px; font-size:13px; color:#555; }
    .group-hteams .fi { width:22px!important; height:16px; border-radius:2px; box-shadow:0 1px 3px rgba(0,0,0,.15); }

    /* ── Partidos ── */
    .matchday-header { text-align:center; margin:14px 0 8px; }
    .matchday-badge  { background:#f0f0f0; border-radius:12px; padding:3px 14px; font-size:12px; font-weight:700; color:#555; }

    .match-row { display:flex; align-items:center; gap:6px; margin-bottom:10px; }
    .team-box  { flex:1; text-align:center; }
    .team-label {
        display:flex; align-items:center; justify-content:center; gap:5px;
        font-size:12px; font-weight:600; margin-bottom:5px;
        white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    }
    .team-label .fi { width:22px!important; height:16px; border-radius:2px; flex-shrink:0; box-shadow:0 1px 3px rgba(0,0,0,.2); }

    .score-input {
        width:100%; text-align:center; font-size:22px; font-weight:900;
        border:2px solid #ddd!important; border-radius:10px!important;
        padding:6px 4px; background:#fafafa; transition:border-color .2s;
    }
    .score-input:focus { border-color:var(--green)!important; background:#fff; outline:none; }

    .vs-sep      { font-weight:800; color:#bbb; font-size:12px; flex-shrink:0; width:22px; text-align:center; }
    .match-divider { width:14px; text-align:center; color:#ddd; flex-shrink:0; }

    /* ── Tabla posiciones ── */
    .standings-wrap  { margin-top:18px; background:#f8f9fa; border-radius:10px; padding:12px; border:1px solid #e0e0e0; }
    .standings-title { font-size:12px; font-weight:700; color:#555; text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px; }
    .standings-table { width:100%; font-size:12px; border-collapse:collapse; }
    .standings-table th { color:#999; font-weight:600; padding:3px 6px; text-align:center; border-bottom:1px solid #e0e0e0; }
    .standings-table th:first-child { text-align:left; }
    .standings-table td { padding:5px 6px; text-align:center; border-bottom:1px solid #f0f0f0; }
    .standings-table td:first-child { text-align:left; }
    .standings-table tr.qualified  td { background:#e8f5e9; font-weight:700; }
    .standings-table tr.potential  td { background:#fff8e1; font-weight:600; }
    .standings-table .fi { width:18px!important; height:13px; border-radius:2px; margin-right:4px; box-shadow:0 1px 2px rgba(0,0,0,.15); vertical-align:middle; }
    .qual-dot           { display:inline-block; width:8px; height:8px; border-radius:50%; background:var(--green);  margin-left:4px; vertical-align:middle; }
    .qual-dot.potential { background:#ffc107; }

    /* ── Navegación ── */
    .nav-row { display:flex; gap:10px; margin-top:20px; }
    .nav-row .contact100-form-btn { flex:1; }

    /* ── Finales ── */
    .finals-block   { text-align:center; margin:16px 0 10px; }
    .finals-icon    { font-size:30px; display:block; margin-bottom:4px; }
    .finals-label   { font-size:16px; font-weight:700; color:#333; }
    .finals-sublabel{ font-size:12px; color:#888; margin-top:2px; }
    hr.sep { border-top:1px solid #e0e0e0; margin:18px 0; }

    /* ── Eliminación directa (mismo estilo que grupos) ── */
    .bracket-tab {
        background:#f0f2f5; color:#555; border:2px solid #e0e0e0;
        border-radius:20px; padding:6px 16px; font-size:12px; font-weight:700;
        cursor:pointer; transition:all .2s; white-space:nowrap;
    }
    .bracket-tab:hover { border-color:var(--green); color:var(--green); }
    .bracket-tab.active { background:var(--green); color:#fff; border-color:var(--green); }
    .ko-card {
        background:#f8f9fa; border-radius:12px;
        padding:10px 12px; border:1px solid #e8e8e8; margin-bottom:0;
    }
    .ko-card .team-label { font-size:13px; white-space:normal; overflow:visible; }
    .ko-winner { font-size:11px; color:#aaa; text-align:center; margin-bottom:4px; text-transform:uppercase; letter-spacing:.5px; }
    </style>
</head>
<body>
<div class="bg-contact100" style="background-image:url('images/bg-01.jpg');">
<div class="container-contact100">
<div class="wrap-contact100">

<form class="contact100-form" action="includes/send_email.php" method="POST">
<input type="hidden" name="id_client" value="<?php echo $id_client; ?>">


<!-- ══════════════════════════════════════════
     PANTALLA INICIAL — BALONES DE GRUPO
══════════════════════════════════════════ -->
<div id="welcome">
    <div class="welcome-title">Polla Mundial 2026</div>
    <div class="welcome-sub">Toca un grupo para ingresar tus marcadores</div>

    <div class="groups-grid">
        <?php foreach ($groups as $letter => $teams): ?>
        <div class="group-card" id="card<?php echo $letter; ?>"
             onclick="goToGroup('<?php echo $letter; ?>')">
            <div class="group-ball"><?php echo $letter; ?></div>
            <div class="group-card-flags">
                <?php foreach ($teams as $t): ?>
                <span class="fi fi-<?php echo $t['iso']; ?>" title="<?php echo $t['name']; ?>"></span>
                <?php endforeach; ?>
            </div>
            <div class="group-card-name">
                <?php echo implode('<br>', array_map(function($t){ return $t['name']; }, $teams)); ?>
            </div>
            <div class="done-badge">&#10003; Listo</div>
        </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align:center;font-size:12px;color:#aaa;margin-bottom:12px;">
        <span id="done-count">0</span>/12 grupos completados
    </div>

    <button type="button" class="btn-start-all" onclick="goToGroup('A')">
        Empezar desde el Grupo A &rarr;
    </button>
</div>


<?php
// ══════════════════════════════════════════
//  SECCIONES DE GRUPOS A — L
// ══════════════════════════════════════════
foreach ($groups as $letter => $teams):
    $gl      = strtolower($letter);
    $idx     = array_search($letter, $group_letters);
    $isFirst = ($idx === 0);
    $isLast  = ($idx === $total_groups - 1);
    $prev    = $isFirst ? null : $group_letters[$idx - 1];
    $next    = $isLast  ? null : $group_letters[$idx + 1];
    $pct     = round((($idx + 1) / $total_groups) * 100);
?>
<div class="container group-section" id="group<?php echo $letter; ?>" style="display:none">

    <div class="progress-wrap"><div class="progress-fill" style="width:<?php echo $pct; ?>%"></div></div>
    <div class="progress-label">Grupo <?php echo $letter; ?> — <?php echo $idx+1; ?>/<?php echo $total_groups; ?></div>

    <div class="group-header">
        <div class="group-circle"><?php echo $letter; ?></div>
        <div class="group-hname">Grupo <?php echo $letter; ?></div>
        <div class="group-hteams">
            <?php foreach ($teams as $t): ?>
            <span><span class="fi fi-<?php echo $t['iso']; ?>"></span><?php echo $t['name']; ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <?php
    $game_num = 1;
    foreach ($jornadas as $ji => [$i0,$i1,$i2,$i3]):
        $t1=$teams[$i0]; $t2=$teams[$i1]; $t3=$teams[$i2]; $t4=$teams[$i3];
        $g1=$game_num; $g2=$game_num+1; $game_num+=2;
    ?>
    <div class="matchday-header"><span class="matchday-badge">Jornada <?php echo $ji+1; ?></span></div>
    <div class="match-row">
        <div class="team-box">
            <div class="team-label"><span class="fi fi-<?php echo $t1['iso']; ?>"></span><?php echo $t1['name']; ?></div>
            <input type="hidden" name="country1Game<?php echo $g1.$gl; ?>" value="<?php echo $t1['id']; ?>">
            <input class="score-input" name="result1Game<?php echo $g1.$gl; ?>" type="number" value="0" min="0"
                   oninput="updateStandings('<?php echo $letter; ?>')">
        </div>
        <div class="vs-sep">VS</div>
        <div class="team-box">
            <div class="team-label"><span class="fi fi-<?php echo $t2['iso']; ?>"></span><?php echo $t2['name']; ?></div>
            <input type="hidden" name="country2Game<?php echo $g1.$gl; ?>" value="<?php echo $t2['id']; ?>">
            <input class="score-input" name="result2Game<?php echo $g1.$gl; ?>" type="number" value="0" min="0"
                   oninput="updateStandings('<?php echo $letter; ?>')">
        </div>
        <div class="match-divider">|</div>
        <div class="team-box">
            <div class="team-label"><span class="fi fi-<?php echo $t3['iso']; ?>"></span><?php echo $t3['name']; ?></div>
            <input type="hidden" name="country1Game<?php echo $g2.$gl; ?>" value="<?php echo $t3['id']; ?>">
            <input class="score-input" name="result1Game<?php echo $g2.$gl; ?>" type="number" value="0" min="0"
                   oninput="updateStandings('<?php echo $letter; ?>')">
        </div>
        <div class="vs-sep">VS</div>
        <div class="team-box">
            <div class="team-label"><span class="fi fi-<?php echo $t4['iso']; ?>"></span><?php echo $t4['name']; ?></div>
            <input type="hidden" name="country2Game<?php echo $g2.$gl; ?>" value="<?php echo $t4['id']; ?>">
            <input class="score-input" name="result2Game<?php echo $g2.$gl; ?>" type="number" value="0" min="0"
                   oninput="updateStandings('<?php echo $letter; ?>')">
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Tabla posiciones en vivo -->
    <div class="standings-wrap">
        <div class="standings-title">Posiciones — Grupo <?php echo $letter; ?></div>
        <table class="standings-table" id="st<?php echo $letter; ?>">
            <thead><tr><th></th><th>Equipo</th><th>PJ</th><th>PTS</th><th>GF</th><th>GC</th><th>DIF</th></tr></thead>
            <tbody>
                <?php foreach ($teams as $pi => $t): ?>
                <tr id="str<?php echo $letter.$pi; ?>">
                    <td><?php echo $pi+1; ?></td>
                    <td><span class="fi fi-<?php echo $t['iso']; ?>"></span><span class="st-name"><?php echo $t['name']; ?></span><span class="qual-dot" style="display:none"></span></td>
                    <td class="st-pj">0</td><td class="st-pts">0</td>
                    <td class="st-gf">0</td><td class="st-gc">0</td><td class="st-dif">0</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="font-size:10px;color:#aaa;margin-top:6px;">
            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--green);margin-right:3px;"></span>Clasifica
        </div>
    </div>

    <div class="nav-row">
        <?php if ($isFirst): ?>
        <input type="button" class="contact100-form-btn" onclick="showWelcome()" value="&#9776; Grupos">
        <?php else: ?>
        <input type="button" class="contact100-form-btn" onclick="goToGroup('<?php echo $prev; ?>')" value="&larr; Grupo <?php echo $prev; ?>">
        <?php endif; ?>

        <?php if ($isLast): ?>
        <input type="button" class="contact100-form-btn" onclick="goToBracket()" value="Eliminación directa &rarr;">
        <?php else: ?>
        <input type="button" class="contact100-form-btn" onclick="goToGroup('<?php echo $next; ?>')" value="Grupo <?php echo $next; ?> &rarr;">
        <?php endif; ?>
    </div>

</div><!-- /group<?php echo $letter; ?> -->
<?php endforeach; ?>


<!-- ══════════════════════════════════════════
     ELIMINACIÓN DIRECTA
══════════════════════════════════════════ -->
<div class="container" id="bracket" style="display:none">

    <div class="progress-wrap"><div class="progress-fill" style="width:100%"></div></div>
    <div class="progress-label">Fase de Eliminaci&oacute;n Directa</div>

    <!-- Tabs de ronda -->
    <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
        <button type="button" class="bracket-tab active" onclick="showBracketRound('r32')" id="tab-r32">Ronda de 32</button>
        <button type="button" class="bracket-tab" onclick="showBracketRound('r16')" id="tab-r16">Octavos</button>
        <button type="button" class="bracket-tab" onclick="showBracketRound('qf')" id="tab-qf">Cuartos</button>
        <button type="button" class="bracket-tab" onclick="showBracketRound('sf')" id="tab-sf">Semis &amp; Final</button>
    </div>

    <!-- ── RONDA DE 32 ── -->
    <div id="brac-r32">
        <div class="group-header">
            <div class="group-circle" style="background:#c0392b;font-size:12px;width:58px;height:40px;border-radius:10px;">R32</div>
            <div class="group-hname">Ronda de 32</div>
            <div style="font-size:13px;color:#888;">¿Qui&eacute;n avanza a Octavos de Final?</div>
        </div>
        <div class="row">
            <?php for ($i = 1; $i <= 16; $i++): ?>
            <div class="col-sm-6 col-md-3" style="margin-bottom:12px;">
                <div class="ko-card">
                    <div class="matchday-header" style="margin:0 0 8px 0;">
                        <span class="matchday-badge">Partido <?php echo $i; ?></span>
                    </div>
                    <div class="match-row" style="margin-bottom:7px;">
                        <div class="team-box">
                            <div class="team-label" id="r32ta<?php echo $i; ?>">
                                <em style="color:#bbb;font-size:11px;">pendiente</em>
                            </div>
                        </div>
                        <div class="vs-sep">VS</div>
                        <div class="team-box">
                            <div class="team-label" id="r32tb<?php echo $i; ?>">
                                <em style="color:#bbb;font-size:11px;">pendiente</em>
                            </div>
                        </div>
                    </div>
                    <div class="ko-winner">Avanza a Octavos</div>
                    <select class="form-control" name="r32_t<?php echo $i; ?>"
                            style="font-size:12px;height:32px;padding:3px 8px;"
                            onchange="onR32Change(<?php echo $i; ?>)">
                        <option value="0">— Elige ganador —</option>
                    </select>
                </div>
            </div>
            <?php endfor; ?>
        </div>
        <div class="nav-row">
            <input type="button" class="contact100-form-btn" onclick="goToGroup('L')" value="&larr; Grupo L">
            <input type="button" class="contact100-form-btn" onclick="showBracketRound('r16')" value="Octavos &rarr;">
        </div>
    </div>

    <!-- ── OCTAVOS DE FINAL ── -->
    <div id="brac-r16" style="display:none">
        <div class="group-header">
            <div class="group-circle" style="background:#0d6efd;font-size:11px;width:58px;height:40px;border-radius:10px;">OCT</div>
            <div class="group-hname">Octavos de Final</div>
            <div style="font-size:13px;color:#888;">¿Qui&eacute;n avanza a Cuartos de Final?</div>
        </div>
        <div class="row">
            <?php for ($i = 1; $i <= 8; $i++):
                $t1idx = ($i*2)-1; $t2idx = $i*2;
            ?>
            <div class="col-sm-6 col-md-3" style="margin-bottom:12px;">
                <div class="ko-card">
                    <div class="matchday-header" style="margin:0 0 8px 0;">
                        <span class="matchday-badge" style="background:#e8f0fe;color:#0d6efd;">Octavos <?php echo $i; ?></span>
                    </div>
                    <div class="match-row" style="margin-bottom:7px;">
                        <div class="team-box">
                            <div class="team-label" id="r16p<?php echo $i; ?>a">
                                <em style="color:#bbb;font-size:11px;">R32 #<?php echo $t1idx; ?></em>
                            </div>
                        </div>
                        <div class="vs-sep">VS</div>
                        <div class="team-box">
                            <div class="team-label" id="r16p<?php echo $i; ?>b">
                                <em style="color:#bbb;font-size:11px;">R32 #<?php echo $t2idx; ?></em>
                            </div>
                        </div>
                    </div>
                    <div class="ko-winner">Avanza a Cuartos</div>
                    <select class="form-control" name="r16_t<?php echo $i; ?>"
                            style="font-size:12px;height:32px;padding:3px 8px;"
                            onchange="onR16Change(<?php echo $i; ?>)">
                        <option value="0">— Elige ganador —</option>
                    </select>
                </div>
            </div>
            <?php endfor; ?>
        </div>
        <div class="nav-row">
            <input type="button" class="contact100-form-btn" onclick="showBracketRound('r32')" value="&larr; Ronda de 32">
            <input type="button" class="contact100-form-btn" onclick="showBracketRound('qf')" value="Cuartos &rarr;">
        </div>
    </div>

    <!-- ── CUARTOS DE FINAL ── -->
    <div id="brac-qf" style="display:none">
        <div class="group-header">
            <div class="group-circle" style="background:#fd7e14;font-size:11px;width:58px;height:40px;border-radius:10px;">4tos</div>
            <div class="group-hname">Cuartos de Final</div>
            <div style="font-size:13px;color:#888;">¿Qui&eacute;n avanza a Semifinales?</div>
        </div>
        <div class="row">
            <?php
            $qf_names = ['id_country_one','id_country_two','id_country_three','id_country_four'];
            for ($i = 1; $i <= 4; $i++):
                $t1idx = ($i*2)-1; $t2idx = $i*2;
            ?>
            <div class="col-sm-6 col-md-3" style="margin-bottom:12px;">
                <div class="ko-card">
                    <div class="matchday-header" style="margin:0 0 8px 0;">
                        <span class="matchday-badge" style="background:#fff3e0;color:#e65100;">Cuartos <?php echo $i; ?></span>
                    </div>
                    <div class="match-row" style="margin-bottom:7px;">
                        <div class="team-box">
                            <div class="team-label" id="qfp<?php echo $i; ?>a">
                                <em style="color:#bbb;font-size:11px;">Oct. #<?php echo $t1idx; ?></em>
                            </div>
                        </div>
                        <div class="vs-sep">VS</div>
                        <div class="team-box">
                            <div class="team-label" id="qfp<?php echo $i; ?>b">
                                <em style="color:#bbb;font-size:11px;">Oct. #<?php echo $t2idx; ?></em>
                            </div>
                        </div>
                    </div>
                    <div class="ko-winner">Avanza a Semis</div>
                    <select class="form-control" name="<?php echo $qf_names[$i-1]; ?>"
                            style="font-size:12px;height:32px;padding:3px 8px;"
                            onchange="onQFChange(<?php echo $i; ?>)">
                        <option value="0">— Elige ganador —</option>
                    </select>
                </div>
            </div>
            <?php endfor; ?>
        </div>
        <div class="nav-row">
            <input type="button" class="contact100-form-btn" onclick="showBracketRound('r16')" value="&larr; Octavos">
            <input type="button" class="contact100-form-btn" onclick="showBracketRound('sf')" value="Semis &rarr;">
        </div>
    </div>

    <!-- ── SEMIFINALES + FINAL ── -->
    <div id="brac-sf" style="display:none">
        <div class="group-header">
            <div class="group-circle" style="background:#6f42c1;font-size:11px;width:58px;height:40px;border-radius:10px;">Semi</div>
            <div class="group-hname">Semifinales</div>
        </div>
        <div class="row" style="justify-content:center;">
            <?php
            $sf_names = ['id_country_one_finish','id_country_two_finish'];
            for ($i = 1; $i <= 2; $i++):
                $t1idx = ($i*2)-1; $t2idx = $i*2;
            ?>
            <div class="col-sm-6 col-md-4" style="margin-bottom:12px;">
                <div class="ko-card">
                    <div class="matchday-header" style="margin:0 0 8px 0;">
                        <span class="matchday-badge" style="background:#ede7f6;color:#6f42c1;">Semifinal <?php echo $i; ?></span>
                    </div>
                    <div class="match-row" style="margin-bottom:7px;">
                        <div class="team-box">
                            <div class="team-label" id="sfp<?php echo $i; ?>a">
                                <em style="color:#bbb;font-size:11px;">Cuartos #<?php echo $t1idx; ?></em>
                            </div>
                        </div>
                        <div class="vs-sep">VS</div>
                        <div class="team-box">
                            <div class="team-label" id="sfp<?php echo $i; ?>b">
                                <em style="color:#bbb;font-size:11px;">Cuartos #<?php echo $t2idx; ?></em>
                            </div>
                        </div>
                    </div>
                    <div class="ko-winner">Avanza a la Final</div>
                    <select class="form-control" name="<?php echo $sf_names[$i-1]; ?>"
                            style="font-size:12px;height:32px;padding:3px 8px;"
                            onchange="onSFChange()">
                        <option value="0">— Elige finalista —</option>
                    </select>
                </div>
            </div>
            <?php endfor; ?>
        </div>

        <hr style="border-top:1px dashed #ddd;margin:20px 0;">

        <!-- Gran Final -->
        <div class="group-header" style="padding-bottom:12px;">
            <div class="group-circle" style="background:#c0392b;">&#127942;</div>
            <div class="group-hname">Gran Final</div>
        </div>
        <div style="display:flex;justify-content:center;align-items:center;gap:16px;flex-wrap:wrap;
                    background:#fff7f7;border:1px solid #fdd;border-radius:12px;padding:14px;margin-bottom:14px;">
            <span id="final-prev-1" style="font-size:15px;font-weight:700;color:#aaa;font-style:italic;">por definir</span>
            <span style="font-size:20px;color:#c0392b;font-weight:900;">VS</span>
            <span id="final-prev-2" style="font-size:15px;font-weight:700;color:#aaa;font-style:italic;">por definir</span>
        </div>
        <div class="row" style="justify-content:center;">
            <div class="col-sm-8 col-md-5" style="margin-bottom:14px;">
                <div class="ko-card" style="border:2px solid #c0392b;background:#fff;">
                    <div class="matchday-header" style="margin:0 0 8px 0;">
                        <span class="matchday-badge" style="background:#c0392b;color:#fff;">&#127942; Campe&oacute;n del Mundo</span>
                    </div>
                    <select class="form-control" name="id_country_champion"
                            style="border:2px solid #c0392b;color:#c0392b;font-weight:700;font-size:13px;">
                        <option value="0">— ¿Qui&eacute;n levanta la Copa? —</option>
                    </select>
                </div>
            </div>
        </div>

        <hr style="border-top:1px dashed #ddd;margin:16px 0;">

        <!-- Goleador -->
        <div class="group-header" style="padding-bottom:10px;">
            <div class="group-circle">&#9917;</div>
            <div class="group-hname">Goleador del Torneo</div>
        </div>
        <div class="row" style="justify-content:center;">
            <div class="col-sm-8 col-md-5" style="margin-bottom:16px;">
                <input class="form-control" name="goal_scorer"
                       placeholder="Nombre del goleador" required>
            </div>
        </div>

        <div class="nav-row">
            <input type="button" class="contact100-form-btn" onclick="showBracketRound('qf')" value="&larr; Cuartos">
            <button class="contact100-form-btn" type="submit">
                <i class="fa fa-paper-plane"></i> Enviar Pron&oacute;stico
            </button>
        </div>
    </div>

</div><!-- /bracket -->

</form>
</div></div></div>

<!-- Datos para JS -->
<script>
var GROUPS_DATA = <?php echo json_encode(array_map(function($t){ return array_map(function($x){ return ['id'=>$x['id'],'name'=>$x['name'],'iso'=>$x['iso']]; }, $t); }, $groups)); ?>;
var JORNADAS = [[0,1,2,3],[0,2,1,3],[0,3,1,2]];
var GROUP_LETTERS = <?php echo json_encode($group_letters); ?>;
</script>

<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<script src="vendor/bootstrap/js/popper.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="vendor/select2/select2.min.js"></script>
<script src="js/scripts.js"></script>

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
<script>
window.dataLayer=window.dataLayer||[];
function gtag(){dataLayer.push(arguments);}
gtag('js',new Date()); gtag('config','UA-23581568-13');
</script>
</body>
</html>
