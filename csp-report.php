<?php
/* =============================
   CSP REPORTING ENDPOINT
============================= */

// Browsers send CSP reports as POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

// Read the JSON payload from the browser
$rawReport = file_get_contents('php://input');

if ($rawReport) {
    // Filter out noise and false positives from browser extensions
    $ignoredKeywords = [
        'chrome-extension://',
        'moz-extension://',
        'safari-extension://',
        'ms-browser-extension://'
    ];
    foreach ($ignoredKeywords as $keyword) {
        if (stripos($rawReport, $keyword) !== false) {
            http_response_code(204);
            exit;
        }
    }

    $reportData = json_decode($rawReport, true);

    // Unify report-uri and report-to payload structures
    $normalizedReports = [];
    if (isset($reportData['csp-report'])) {
        // Legacy report-uri format
        $r = $reportData['csp-report'];
        $normalizedReports[] = [
            'document-uri'       => $r['document-uri'] ?? '',
            'blocked-uri'        => $r['blocked-uri'] ?? '',
            'violated-directive' => $r['violated-directive'] ?? '',
            'disposition'        => $r['disposition'] ?? 'unknown',
            'original-policy'    => $r['original-policy'] ?? ''
        ];
    } elseif (is_array($reportData)) {
        // Modern report-to format (Reporting API)
        foreach ($reportData as $report) {
            if (isset($report['type']) && $report['type'] === 'csp-violation' && isset($report['body'])) {
                $b = $report['body'];
                $normalizedReports[] = [
                    'document-uri'       => $b['documentURL'] ?? $report['url'] ?? '',
                    'blocked-uri'        => $b['blockedURL'] ?? '',
                    'violated-directive' => $b['effectiveDirective'] ?? '',
                    'disposition'        => $b['disposition'] ?? 'unknown',
                    'original-policy'    => $b['originalPolicy'] ?? ''
                ];
            }
        }
    }

    if (!empty($normalizedReports)) {
        $logEntry = "";
        foreach ($normalizedReports as $report) {
            $logEntry .= "[" . date('Y-m-d H:i:s') . "] CSP Violation:\n" . print_r($report, true) . "\n----------------------------------------\n";
        }
        
        $logFile = __DIR__ . '/csp-violations.php';
        if (!file_exists($logFile)) file_put_contents($logFile, "<?php exit; ?>\n");

        if (filesize($logFile) > 1024) { // Temporarily set to 1KB for testing
            $backupFile = __DIR__ . '/csp-violations-backup.php';
            if (file_exists($backupFile)) unlink($backupFile);
            rename($logFile, $backupFile);
            file_put_contents($logFile, "<?php exit; ?>\n");
        }
        file_put_contents($logFile, $logEntry, FILE_APPEND);

        // --- Webhook Alert Logic ---
        $webhookUrl = ''; // Paste your Slack or Discord Webhook URL here

        if (!empty($webhookUrl)) {
            // Set up the digest queue and 24-hour timer
            $digestFile = __DIR__ . '/csp-digest-queue.json';
            $throttleFile = __DIR__ . '/csp-webhook-throttle.txt';
            $throttleTime = 86400; // 86400 seconds = 24 hours

            // 1. Group new violations into the digest queue
            $currentDigest = file_exists($digestFile) ? json_decode(file_get_contents($digestFile), true) : [];
            if (!is_array($currentDigest)) $currentDigest = [];

            foreach ($normalizedReports as $report) {
                $uri = $report['blocked-uri'] ?: 'N/A';
                $directive = $report['violated-directive'] ?: 'N/A';
                $key = md5($uri . $directive);
                
                if (!isset($currentDigest[$key])) {
                    $currentDigest[$key] = ['uri' => $uri, 'directive' => $directive, 'count' => 0];
                }
                $currentDigest[$key]['count']++;
            }
            file_put_contents($digestFile, json_encode($currentDigest));

            // 2. Only send the digest if 24 hours have passed
            if (!file_exists($throttleFile) || (time() - filemtime($throttleFile) >= $throttleTime)) {
                $message = "📊 *Daily CSP Violation Digest*\n";
                $count = 0;
                foreach ($currentDigest as $item) {
                    if ($count >= 15) {
                        $message .= "\n_...and more violations. Check csp-violations.php for the full log._";
                        break;
                    }
                    $message .= "> *Blocked:* `" . $item['uri'] . "` _(x" . $item['count'] . ")_\n";
                    $message .= "> *Directive:* `" . $item['directive'] . "`\n\n";
                    $count++;
                }

                // Slack uses 'text', Discord uses 'content'. Including both ensures compatibility.
                $payload = json_encode([
                    'text' => $message,
                    'content' => $message
                ]);

                $options = [
                    'http' => [
                        'method'  => 'POST',
                        'header'  => 'Content-type: application/json',
                        'content' => $payload,
                        'ignore_errors' => true
                    ]
                ];
                $context = stream_context_create($options);
                @file_get_contents($webhookUrl, false, $context);

                // Update timer and clear the queue for the next day
                file_put_contents($throttleFile, time());
                if (file_exists($digestFile)) unlink($digestFile);
            }
        }
    }
}

// Send a 204 No Content response back to the browser
http_response_code(204);