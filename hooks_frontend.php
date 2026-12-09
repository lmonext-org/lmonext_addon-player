<?php
/**
 * Project: LMOnext
 * Filename: addon/player/hooks_frontend.php
 * Fileversion: 1.1.0
 *
 * @license   GPL-3.0-only
 *
 * Wird durch AddonManager::bootFrontend() geladen.
 * Registriert die Frontend-Hooks des Spielerstatistik-Addons.
 */

declare(strict_types=1);

// ── Hook: liga.view_order — spielerstatistik zum View-Order-Array hinzufügen ─
registerHook('liga.view_order', function (array $data): array {
    if (!in_array('spielerstatistik', $data['order'] ?? [], true)) {
        $data['order'][] = 'spielerstatistik';
    }
    return $data;
});

// ── Hook: liga.tab_labels — Reiter-Bezeichnung aus "Linkbezeichnung" ─────────
// Die Einstellung "Linkbezeichnung" (Admin → Spielerstatistik) ersetzt den
// Namen des Reiters in der Besucheransicht. Bleibt sie auf dem Standardwert
// "Spielerstatistik" (oder leer), gilt die Übersetzung des Core. Benötigt
// einen Core mit dem Hook "liga.tab_labels", bei älteren Versionen bleibt der
// Reitername unverändert.
registerHook('liga.tab_labels', function (array $data): array {
    if (!isset($data['labels']['spielerstatistik']) || !function_exists('getSpielerstatConfig')) {
        return $data;
    }
    $cfg   = getSpielerstatConfig((int)($data['liga_id'] ?? 0));
    $label = trim((string)($cfg['link_label'] ?? ''));
    if ($label !== '' && $label !== 'Spielerstatistik') {
        $data['labels']['spielerstatistik'] = $label;
    }
    return $data;
});

// ── Hook: liga.view_render — spielerstatistik View rendern ───────────────────
registerHook('liga.view_render', function (array $data): array {
    if ($data['view'] === 'spielerstatistik' && function_exists('renderSpielerstatistikView')) {
        $data['inhalt'] = renderSpielerstatistikView((int)$data['liga_id']);
    }
    return $data;
});
