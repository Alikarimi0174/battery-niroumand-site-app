<?php
/**
 * Central contact configuration (v2.8.0).
 *
 * ★ THE ONLY PLACE TO CHANGE THE CONSULT PHONE NUMBER ★
 *
 * This file is the single source of truth for the phone number shown on the
 * «تماس با مشاور» page (/consult/), the click-to-call link and the homepage
 * "why choose us" box. Edit the values in niroumand_get_consult_phone() below
 * and nothing else needs to be touched.
 *
 * Fields:
 *   display     — text shown to visitors (Persian digits, spaced for reading)
 *   tel         — value used in the `tel:` link (international format, no spaces)
 *   copy        — value copied by the «کپی شماره» button (local format)
 *   placeholder — set to true only when the number is a temporary placeholder;
 *                 the consult page then shows a visible notice asking visitors
 *                 to confirm the number with support.
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Return the consult phone configuration.
 *
 * @return array{display:string,tel:string,copy:string,placeholder:bool}
 */
function niroumand_get_consult_phone() {
    $config = array(
        // ── Change the consult phone number here ──────────────────────────
        'display'     => '۰۹۱۰ ۲۲۹ ۱۲۶۰',
        'tel'         => '+989102291260',
        'copy'        => '09102291260',
        // ──────────────────────────────────────────────────────────────────
        'placeholder' => false,
    );

    /**
     * Filter the consult phone configuration (optional, for child themes/plugins).
     *
     * @param array $config Phone config.
     */
    $config = apply_filters('niroumand_consult_phone', $config);

    return array(
        'display'     => isset($config['display']) ? (string) $config['display'] : '',
        'tel'         => isset($config['tel']) ? (string) $config['tel'] : '',
        'copy'        => isset($config['copy']) ? (string) $config['copy'] : '',
        'placeholder' => !empty($config['placeholder']),
    );
}
