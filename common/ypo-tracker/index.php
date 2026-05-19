<?php

/* =============================
   CONFIG
============================= */
$trackingEndpoint = "https://tracking.yourpractice.online/";

/* =============================
   HEADERS
============================= */
header("Content-Type: application/json");

/* =============================
   READ REQUEST
============================= */
$raw = file_get_contents('php://input');

if (!$raw) {
    http_response_code(400);
    echo json_encode(['error' => 'Empty request']);
    exit;
}

/* =============================
   JSON VALIDATION
============================= */
$data = json_decode($raw, true);

if (!$data || !isset($data['events'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid payload']);
    exit;
}

/* =============================
   SAME DOMAIN VALIDATION (SAFE)
============================= */
$origin  = $_SERVER['HTTP_ORIGIN'] ?? '';
$referer = $_SERVER['HTTP_REFERER'] ?? '';
$host    = $_SERVER['HTTP_HOST'] ?? '';

function isSameDomain($url, $host) {
    if (!$url) return false;

    $parsed = parse_url($url);
    if (!isset($parsed['host'])) return false;

    return $parsed['host'] === $host;
}

/*
  Only validate if headers exist
  (to avoid blocking legit users like Safari/private mode)
*/
if ($origin || $referer) {
    if (
        !isSameDomain($origin, $host) &&
        !isSameDomain($referer, $host)
    ) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

/* =============================
   FORWARD REQUEST
============================= */
$ch = curl_init($trackingEndpoint);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $raw,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-Forwarded-For: ' . ($_SERVER['REMOTE_ADDR'] ?? ''),
        'X-Origin-Domain: ' . $host
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 2
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

curl_close($ch);

/* =============================
   RESPONSE HANDLING
============================= */
if ($response === false) {
    // Fail silently (do not break frontend)
    http_response_code(200);
    echo json_encode([
        'status' => 'ok',
        'message' => 'Tracking queued'
    ]);
    exit;
}

/* =============================
   RETURN ORIGINAL RESPONSE
============================= */
http_response_code($httpCode ?: 200);
echo $response;