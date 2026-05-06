<?php
/**
 * Digital Portfolio Builder
 * download.php — Serves the generated portfolio HTML as a file download.
 *
 * Flow: index.php → generate.php (stores HTML in session) → download.php
 */

session_start();

// ── Guard: must have a generated portfolio in session ──
if (empty($_SESSION['portfolio_html'])) {
    // Nothing to download — send back to builder
    header('Location: index.php?error=no_portfolio');
    exit;
}

// ── Build a clean filename from the user's name ──
$rawName  = $_SESSION['portfolio_name'] ?? 'my-portfolio';
$safeName = strtolower(trim($rawName));
$safeName = preg_replace('/[^a-z0-9]+/', '-', $safeName);   // spaces/specials → hyphens
$safeName = trim($safeName, '-');
$safeName = $safeName ?: 'portfolio';
$filename = $safeName . '-portfolio.html';

// ── Retrieve the HTML content ──
$htmlContent = $_SESSION['portfolio_html'];

// ── Send appropriate headers to trigger a browser download ──
header('Content-Type: text/html; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($htmlContent));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// ── Output file content ──
echo $htmlContent;
exit;
