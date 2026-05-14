/* ═══════════════════════════════════════════════════
   POLLA MUNDIAL 2026 — Navegación + Standings + Bracket
═══════════════════════════════════════════════════ */

var doneGroups     = {};
var qualifiedTeams = {};   // { 'A': [idx0, idx1, idx2], ... }
var groupStats     = {};   // { 'A': { stats:[...], order:[...] }, ... }
var r32Matches     = [];   // [{ teamA, teamB }, ...]  16 entries

/*
 * Pairings fijos R32 (partidos 1-12):
 * [grupoA, posA, grupoB, posB]   pos: 0=1er, 1=2do
 * Lógica: 1eros vs 2dos de grupos cruzados
 */
var R32_PAIRINGS_FIXED = [
    ['A',0,'B',1], ['C',0,'D',1], ['E',0,'F',1], ['G',0,'H',1],
    ['I',0,'J',1], ['K',0,'L',1],
    ['B',0,'A',1], ['D',0,'C',1], ['F',0,'E',1], ['H',0,'G',1],
    ['J',0,'I',1], ['L',0,'K',1]
];

/* ── Navegación ─────────────────────────────────── */

function showWelcome() {
    $('.group-section, #bracket').hide();
    $('#welcome').show();
    window.scrollTo({ top: 0, behavior: 'smooth' });
    updateDoneCount();
}

function goToGroup(letter) {
    $('#welcome, .group-section, #bracket').hide();
    $('#titleOne').show(); $('#titleTwo').hide();
    $('#group' + letter).show();
    window.scrollTo({ top: 0, behavior: 'smooth' });
    updateStandings(letter);
}

function goToBracket() {
    $('#welcome, .group-section').hide();
    $('#bracket').show();
    $('#titleOne').show(); $('#titleTwo').hide();
    showBracketRound('r32');
    buildR32Matches();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

/* ── Bracket: mostrar ronda ──────────────────────── */

function showBracketRound(round) {
    $('#brac-r32, #brac-r16, #brac-qf, #brac-sf').hide();
    $('#brac-' + round).show();
    $('.bracket-tab').removeClass('active');
    $('#tab-' + round).addClass('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

/* ── Construir R32 desde standings ───────────────── */

function buildR32Matches() {
    GROUP_LETTERS.forEach(function(l) { updateStandings(l); });

    r32Matches = [];

    // Partidos 1-12: 1er vs 2do entre grupos cruzados
    R32_PAIRINGS_FIXED.forEach(function(p) {
        var q1 = qualifiedTeams[p[0]] || [0, 1, 2];
        var q2 = qualifiedTeams[p[2]] || [0, 1, 2];
        r32Matches.push({
            teamA: GROUPS_DATA[p[0]][q1[p[1]]],
            teamB: GROUPS_DATA[p[2]][q2[p[3]]]
        });
    });

    // Partidos 13-16: 8 mejores terceros pareados (ordenados por pts, DIF, GF)
    var thirds = GROUP_LETTERS.map(function(l) {
        var q  = qualifiedTeams[l] || [0, 1, 2];
        var gs = groupStats[l];
        var st = (gs && gs.stats) ? gs.stats[q[2]] : { pts: 0, gf: 0, gc: 0 };
        return { team: GROUPS_DATA[l][q[2]], pts: st.pts, gd: st.gf - st.gc, gf: st.gf };
    });
    thirds.sort(function(a, b) {
        if (b.pts !== a.pts) return b.pts - a.pts;
        if (b.gd  !== a.gd)  return b.gd  - a.gd;
        return b.gf - a.gf;
    });
    var best8 = thirds.slice(0, 8);
    for (var k = 0; k < 4; k++) {
        r32Matches.push({ teamA: best8[k * 2].team, teamB: best8[k * 2 + 1].team });
    }

    // Actualizar tarjetas
    r32Matches.forEach(function(m, i) {
        var n = i + 1;
        $('#r32ta' + n).html(flagHtml(m.teamA) + m.teamA.name);
        $('#r32tb' + n).html(flagHtml(m.teamB) + m.teamB.name);

        var curVal = parseInt($('[name="r32_t' + n + '"]').val()) || 0;
        $('[name="r32_t' + n + '"]').html(
            '<option value="0">— Elige ganador —</option>' +
            '<option value="' + m.teamA.id + '">' + m.teamA.name + '</option>' +
            '<option value="' + m.teamB.id + '">' + m.teamB.name + '</option>'
        );
        if (curVal === m.teamA.id || curVal === m.teamB.id) {
            $('[name="r32_t' + n + '"]').val(curVal);
        }
    });
}

/* ── Cascade R32 → R16 ──────────────────────────── */

function onR32Change(slot) {
    var match = Math.ceil(slot / 2);
    var s1    = (match * 2) - 1;
    var s2    = match * 2;
    var winA  = getTeamById(parseInt($('[name="r32_t' + s1 + '"]').val()) || 0);
    var winB  = getTeamById(parseInt($('[name="r32_t' + s2 + '"]').val()) || 0);
    updatePrevTeam('r16p' + match + 'a', winA);
    updatePrevTeam('r16p' + match + 'b', winB);
    updateCascadeSelect('[name="r16_t' + match + '"]', [winA, winB]);
}

/* ── Cascade R16 → QF ───────────────────────────── */

function onR16Change(slot) {
    var match   = Math.ceil(slot / 2);
    var s1      = (match * 2) - 1;
    var s2      = match * 2;
    var qfNames = ['id_country_one','id_country_two','id_country_three','id_country_four'];
    var winA    = getTeamById(parseInt($('[name="r16_t' + s1 + '"]').val()) || 0);
    var winB    = getTeamById(parseInt($('[name="r16_t' + s2 + '"]').val()) || 0);
    updatePrevTeam('qfp' + match + 'a', winA);
    updatePrevTeam('qfp' + match + 'b', winB);
    updateCascadeSelect('[name="' + qfNames[match - 1] + '"]', [winA, winB]);
}

/* ── Cascade QF → SF ────────────────────────────── */

function onQFChange(slot) {
    var match   = Math.ceil(slot / 2);
    var s1      = (match * 2) - 1;
    var s2      = match * 2;
    var qfNames = ['id_country_one','id_country_two','id_country_three','id_country_four'];
    var sfNames = ['id_country_one_finish','id_country_two_finish'];
    var winA    = getTeamById(parseInt($('[name="' + qfNames[s1 - 1] + '"]').val()) || 0);
    var winB    = getTeamById(parseInt($('[name="' + qfNames[s2 - 1] + '"]').val()) || 0);
    updatePrevTeam('sfp' + match + 'a', winA);
    updatePrevTeam('sfp' + match + 'b', winB);
    updateCascadeSelect('[name="' + sfNames[match - 1] + '"]', [winA, winB]);
}

/* ── Cascade SF → Final ─────────────────────────── */

function onSFChange() {
    var winA = getTeamById(parseInt($('[name="id_country_one_finish"]').val()) || 0);
    var winB = getTeamById(parseInt($('[name="id_country_two_finish"]').val()) || 0);
    updateFinalPreview(winA, winB);
    updateCascadeSelect('[name="id_country_champion"]', [winA, winB]);
}

/* ── Helpers ────────────────────────────────────── */

function getTeamById(id) {
    if (!id) return null;
    var found = null;
    Object.keys(GROUPS_DATA).forEach(function(l) {
        GROUPS_DATA[l].forEach(function(t) {
            if (t.id === id) found = t;
        });
    });
    return found;
}

function flagHtml(team, size) {
    size = size || '16px';
    return '<span class="fi fi-' + team.iso +
           '" style="width:' + size + ';height:12px;border-radius:2px;' +
           'display:inline-block;vertical-align:middle;margin-right:4px;"></span>';
}

function updatePrevTeam(elemId, team) {
    var $el = $('#' + elemId);
    if (!$el.length) return;
    if (team) {
        $el.html(flagHtml(team) + '<span style="color:#333;font-weight:600;">' + team.name + '</span>');
    } else {
        $el.html('<em style="color:#bbb;font-size:11px;">pendiente</em>');
    }
}

function updateFinalPreview(t1, t2) {
    if (t1) {
        $('#final-prev-1').removeAttr('style').css({'font-size':'15px','font-weight':'700','color':'#333'})
                          .html(flagHtml(t1, '18px') + t1.name);
    } else {
        $('#final-prev-1').css({'color':'#aaa','font-style':'italic'}).text('por definir');
    }
    if (t2) {
        $('#final-prev-2').removeAttr('style').css({'font-size':'15px','font-weight':'700','color':'#333'})
                          .html(flagHtml(t2, '18px') + t2.name);
    } else {
        $('#final-prev-2').css({'color':'#aaa','font-style':'italic'}).text('por definir');
    }
}

function updateCascadeSelect(selector, teams) {
    var $sel   = $(selector);
    var curVal = parseInt($sel.val()) || 0;
    var opts   = '<option value="0">— Elige ganador —</option>';
    teams.forEach(function(t) {
        if (t) opts += '<option value="' + t.id + '">' + t.name + '</option>';
    });
    $sel.html(opts);
    if (curVal && teams.some(function(t) { return t && t.id === curVal; })) {
        $sel.val(curVal);
    }
}

/* ── Grupos completados ──────────────────────────── */

function markDone(letter) {
    doneGroups[letter] = true;
    $('#card' + letter).addClass('done');
    updateDoneCount();
}

function updateDoneCount() {
    $('#done-count').text(Object.keys(doneGroups).length);
}

/* ── Cálculo de posiciones en vivo ──────────────── */
function updateStandings(letter) {
    var teams  = GROUPS_DATA[letter];
    var gl     = letter.toLowerCase();
    var stats  = teams.map(function() { return { pj:0, pts:0, gf:0, gc:0 }; });

    var gameNum = 1;
    JORNADAS.forEach(function(j) {
        var pairs = [[j[0], j[1]], [j[2], j[3]]];
        pairs.forEach(function(p) {
            var r1 = parseInt($('[name="result1Game' + gameNum + gl + '"]').val()) || 0;
            var r2 = parseInt($('[name="result2Game' + gameNum + gl + '"]').val()) || 0;
            var i1 = p[0], i2 = p[1];
            stats[i1].pj++; stats[i2].pj++;
            stats[i1].gf += r1; stats[i1].gc += r2;
            stats[i2].gf += r2; stats[i2].gc += r1;
            if      (r1 > r2) { stats[i1].pts += 3; }
            else if (r1 < r2) { stats[i2].pts += 3; }
            else               { stats[i1].pts += 1; stats[i2].pts += 1; }
            gameNum++;
        });
    });

    var order = teams.map(function(_, i) { return i; });
    order.sort(function(a, b) {
        var pa = stats[a], pb = stats[b];
        var da = pa.gf - pa.gc, db = pb.gf - pb.gc;
        if (pb.pts !== pa.pts) return pb.pts - pa.pts;
        if (db !== da)         return db - da;
        return pb.gf - pa.gf;
    });

    qualifiedTeams[letter] = [order[0], order[1], order[2]];
    groupStats[letter]     = { stats: stats, order: order };   // ← guardar para R32

    var tbody = $('#st' + letter + ' tbody');
    order.forEach(function(ti, pos) {
        var s   = stats[ti];
        var dif = s.gf - s.gc;
        var $r  = $('#str' + letter + ti);

        $r.find('td:first').text(pos + 1);
        $r.find('.st-pj').text(s.pj);
        $r.find('.st-pts').text(s.pts);
        $r.find('.st-gf').text(s.gf);
        $r.find('.st-gc').text(s.gc);
        $r.find('.st-dif').text((dif > 0 ? '+' : '') + dif);

        $r.removeClass('qualified potential');
        var $dot = $r.find('.qual-dot');
        if (pos < 2) {
            $r.addClass('qualified');
            $dot.removeClass('potential').show();
        } else if (pos === 2) {
            $r.addClass('potential');
            $dot.addClass('potential').show();
        } else {
            $dot.hide();
        }

        tbody.append($r);
    });

    var $legend = $('#legend' + letter);
    if ($legend.length) {
        $legend.html(
            '<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#28a745;margin-right:3px;"></span>Clasifica directamente &nbsp;' +
            '<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#ffc107;margin-right:3px;margin-left:8px;"></span>Posible mejor 3ro'
        );
    }

    var hasData = false;
    for (var g = 1; g <= 6; g++) {
        if ((parseInt($('[name="result1Game' + g + gl + '"]').val()) || 0) > 0 ||
            (parseInt($('[name="result2Game' + g + gl + '"]').val()) || 0) > 0) {
            hasData = true; break;
        }
    }
    if (hasData) markDone(letter);
}

/* ── Init ────────────────────────────────────────── */

$(document).ready(function() {
    GROUP_LETTERS.forEach(function(l) { updateStandings(l); });
});
