<?php
/**
 * WebRTC Control - Web Server and TURN Server Management
 * Updated to use /var/run/webrtc for all runtime files
 */

// Strict error handling - log errors, don't display them
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/var/log/webrtc_ajax.log');

// Start output buffering to prevent any accidental output
ob_start();

// Configuration
$WEBRTC_DIR = '/shell';
$RUNTIME_DIR = '/var/run';

$START_SCRIPT = $WEBRTC_DIR . '/start_webcontrol.sh';
$STOP_SCRIPT = $WEBRTC_DIR . '/stop_webcontrol.sh';
$START_TURN_SCRIPT = $WEBRTC_DIR . '/start_turn.sh';
$STOP_TURN_SCRIPT = $WEBRTC_DIR . '/stop_turn.sh';

$PID_FILE = $RUNTIME_DIR . '/webcontrol.pid';
$TURN_PID_FILE = $RUNTIME_DIR . '/turnserver.pid';
$WEB_LOG_FILE = $RUNTIME_DIR . '/webcontrol.log';
$TURN_LOG_FILE = $RUNTIME_DIR . '/turnserver.log';

$STATUS_FILE = $WEBRTC_DIR . '/webserverstatus.conf';
$PARAMS_FILE = '/media/card/setting_1/webrtc_parameters.conf';

/**
 * Send JSON response and exit cleanly
 */
function sendJson($data) {
    // Clean all output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    // Check if headers already sent
    if (headers_sent($file, $line)) {
        error_log("Headers already sent in $file on line $line");
        die(json_encode([
            'success' => false,
            'message' => "Internal error: Headers already sent"
        ]));
    }
    
    // Send JSON headers and response
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate');
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Ensure runtime directory is accessible (for /var/run - always exists)
 */
function ensureRuntimeDir() {
    global $RUNTIME_DIR;
    
    // /var/run always exists, just verify it exists
    if (!is_dir($RUNTIME_DIR)) {
        error_log("CRITICAL: $RUNTIME_DIR does not exist!");
        return false;
    }
    
    // Don't check is_writable() - scripts run via sudo so root can always write
    // www-data doesn't need direct write access
    return true;
}

/**
 * Check if process is running by PID
 */
function isRunning($pid) {
    if (empty($pid) || !is_numeric($pid)) {
        return false;
    }
    $result = shell_exec("ps -p $pid -o pid= 2>/dev/null");
    return !empty(trim($result));
}

/**
 * Get PID from file
 */
function getPid($file) {
    if (!file_exists($file)) {
        return null;
    }
    $pid = trim(file_get_contents($file));
    return is_numeric($pid) ? (int)$pid : null;
}

/**
 * Write status to file
 */
function writeStatus($webRunning, $webPid = null, $turnRunning = false, $turnPid = null) {
    global $STATUS_FILE, $WEBRTC_DIR;
    
    // Ensure directory exists
    if (!is_dir($WEBRTC_DIR)) {
        @mkdir($WEBRTC_DIR, 0777, true);
    }
    
    // Build content
    $content = "# WebRTC Server Status (Auto-updated)\n";
    $content .= "webserverstatus=" . ($webRunning ? 'running' : 'stopped') . "\n";
    if ($webPid !== null) {
        $content .= "webserverpid=$webPid\n";
    }
    $content .= "turnserverstatus=" . ($turnRunning ? 'running' : 'stopped') . "\n";
    if ($turnPid !== null) {
        $content .= "turnserverpid=$turnPid\n";
    }
    $content .= "updated=" . date('Y-m-d H:i:s') . "\n";
    
    // Try to write
    $result = @file_put_contents($STATUS_FILE, $content);
    
    if ($result !== false) {
        @chmod($STATUS_FILE, 0666);
        return true;
    }
    
    // If write failed, try with temp file + sudo
    $tempFile = '/tmp/webrtc_status_temp_' . time() . '.conf';
    @file_put_contents($tempFile, $content);
    @chmod($tempFile, 0666);
    
    $cmd = "sudo cp " . escapeshellarg($tempFile) . " " . escapeshellarg($STATUS_FILE) . " 2>&1";
    @shell_exec($cmd);
    @shell_exec("sudo chmod 666 " . escapeshellarg($STATUS_FILE));
    
    @unlink($tempFile);
    
    return file_exists($STATUS_FILE);
}

/**
 * Get Web Server status
 */
function getStatus() {
    global $PID_FILE;
    
    $pid = getPid($PID_FILE);
    $running = ($pid && isRunning($pid));
    
    return [
        'running' => $running,
        'pid' => $pid
    ];
}

/**
 * Get TURN Server status
 */
function getTurnStatus() {
    global $TURN_PID_FILE;
    
    $pid = getPid($TURN_PID_FILE);
    $running = ($pid && isRunning($pid));
    
    return [
        'running' => $running,
        'pid' => $pid
    ];
}

/**
 * Read webrtc_parameters.conf
 */
function readConfig() {
    global $PARAMS_FILE;
    
    $config = [
        'turn_url' => '',
        'stun_url' => '',
        'webserver_port' => '8082',
        'server_port' => '8081'
    ];
    
    if (!file_exists($PARAMS_FILE)) {
        return $config;
    }
    
    $lines = @file($PARAMS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if (!$lines) {
        return $config;
    }
    
    foreach ($lines as $line) {
        $line = trim($line);
        
        if (empty($line) || $line[0] === '#') {
            continue;
        }
        
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            if ($key === 'turn_url') {
                $config['turn_url'] = $value;
            } elseif ($key === 'stun_url') {
                $config['stun_url'] = $value;
            } elseif ($key === 'webserver_port') {
                $config['webserver_port'] = $value;
            } elseif ($key === 'server_port') {
                $config['server_port'] = $value;
            }
        }
    }
    
    return $config;
}

/**
 * Write webrtc_parameters.conf
 */
function writeConfig($turnUrl, $stunUrl, $webserverPort = '8082', $serverPort = '8081') {
    global $PARAMS_FILE, $WEBRTC_DIR;
    
    // Ensure directory exists
    if (!is_dir($WEBRTC_DIR)) {
        @mkdir($WEBRTC_DIR, 0777, true);
    }
    
    // Read existing file to preserve other parameters
    $existingLines = [];
    $turnUpdated = false;
    $stunUpdated = false;
    $webPortUpdated = false;
    $serverPortUpdated = false;
    
    if (file_exists($PARAMS_FILE)) {
        $existingLines = @file($PARAMS_FILE, FILE_IGNORE_NEW_LINES);
    }
    
    // Build new content
    $content = '';
    
    if (!empty($existingLines)) {
        foreach ($existingLines as $line) {
            $trimmedLine = trim($line);
            
            // Keep comments and empty lines
            if (empty($trimmedLine) || $trimmedLine[0] === '#') {
                $content .= $line . "\n";
                continue;
            }
            
            // Check if this is one of our parameters
            if (strpos($trimmedLine, 'turn_url=') === 0) {
                $content .= "turn_url=" . $turnUrl . "\n";
                $turnUpdated = true;
            } elseif (strpos($trimmedLine, 'stun_url=') === 0) {
                $content .= "stun_url=" . $stunUrl . "\n";
                $stunUpdated = true;
            } elseif (strpos($trimmedLine, 'webserver_port=') === 0) {
                $content .= "webserver_port=" . $webserverPort . "\n";
                $webPortUpdated = true;
            } elseif (strpos($trimmedLine, 'server_port=') === 0) {
                $content .= "server_port=" . $serverPort . "\n";
                $serverPortUpdated = true;
            } else {
                // Keep other parameters unchanged
                $content .= $line . "\n";
            }
        }
    }
    
    // If parameters were not in the file, add them at the end
    if (!$turnUpdated) {
        $content .= "turn_url=" . $turnUrl . "\n";
    }
    if (!$stunUpdated) {
        $content .= "stun_url=" . $stunUrl . "\n";
    }
    if (!$webPortUpdated) {
        $content .= "webserver_port=" . $webserverPort . "\n";
    }
    if (!$serverPortUpdated) {
        $content .= "server_port=" . $serverPort . "\n";
    }
    
    // Try to write
    $result = @file_put_contents($PARAMS_FILE, $content);
    
    if ($result !== false) {
        @chmod($PARAMS_FILE, 0666);
        return true;
    }
    
    // If write failed, try with temp file + sudo
    $tempFile = '/tmp/webrtc_params_temp_' . time() . '.conf';
    @file_put_contents($tempFile, $content);
    @chmod($tempFile, 0666);
    
    $cmd = "sudo cp " . escapeshellarg($tempFile) . " " . escapeshellarg($PARAMS_FILE) . " 2>&1";
    @shell_exec($cmd);
    @shell_exec("sudo chmod 666 " . escapeshellarg($PARAMS_FILE));
    
    @unlink($tempFile);
    
    return file_exists($PARAMS_FILE);
}

// ============================================================================
// Check runtime directory on startup
// ============================================================================
if (!ensureRuntimeDir()) {
    sendJson([
        'success' => false,
        'message' => 'Cannot access runtime directory: ' . $RUNTIME_DIR . "\n\nThis is unusual as /var/run should always be accessible.\n\nCheck system permissions or contact your system administrator."
    ]);
}

// ============================================================================
// Handle GET Requests (Status Check)
// ============================================================================

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    
    if ($action === 'get_status') {
        $webStatus = getStatus();
        $turnStatus = getTurnStatus();
        
        sendJson([
            'success' => true,
            'webserver' => $webStatus,
            'turnserver' => $turnStatus
        ]);
    }
    
    if ($action === 'get_config') {
        $config = readConfig();
        
        sendJson([
            'success' => true,
            'config' => $config
        ]);
    }
    
    sendJson([
        'success' => false,
        'message' => 'Invalid action'
    ]);
}

// ============================================================================
// Handle POST Requests (Control Actions)
// ============================================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = isset($_POST['type']) ? $_POST['type'] : '';
    
    // ========================================================================
    // Start Web Server
    // ========================================================================
    if ($type === 'start_webserver') {
        $status = getStatus();
        
        if ($status['running']) {
            sendJson([
                'success' => false,
                'message' => 'Web Server is already running (PID: ' . $status['pid'] . ')'
            ]);
        }
        
        // READ port from config file (don't accept from POST or save)
        $config = readConfig();
        $port = $config['webserver_port'] ?: '8082';
        
        // Validate port from config
        if (!is_numeric($port) || $port < 1024 || $port > 65535) {
            sendJson([
                'success' => false,
                'message' => 'Invalid port in configuration: ' . $port . '. Please save a valid port first.'
            ]);
        }
        
        // Check if port is already in use
        $portCheck = shell_exec("netstat -tuln 2>/dev/null | grep ':$port ' || ss -tuln 2>/dev/null | grep ':$port '");
        if (!empty(trim($portCheck))) {
            sendJson([
                'success' => false,
                'message' => "Port $port is already in use by another process"
            ]);
        }
        
        // DON'T write config here - Start button should NOT save settings
        // Only the main network settings Save button should write to config
        
        if (!file_exists($START_SCRIPT)) {
            sendJson([
                'success' => false,
                'message' => 'Start script not found: ' . $START_SCRIPT
            ]);
        }
        
        @chmod($START_SCRIPT, 0755);
        
        // Clean up old PID file if exists
        if (file_exists($PID_FILE)) {
            @unlink($PID_FILE);
        }
        
        // Start the server using sh -c for proper backgrounding
        $command = sprintf(
            'sh -c "sudo %s > /dev/null 2>&1 &"',
            escapeshellarg($START_SCRIPT)
        );
        
        shell_exec($command);
        
        // Wait and poll for PID file with timeout
        usleep(500000); // Initial 500ms delay
        
        $maxAttempts = 20; // 10 seconds total (20 * 500ms)
        $attempt = 0;
        
        while ($attempt < $maxAttempts) {
            $status = getStatus();
            
            if ($status['running']) {
                break;
            }
            
            usleep(500000); // 500ms between checks
            $attempt++;
        }
        
        // Final status check
        $status = getStatus();
        $turnStatus = getTurnStatus();
        
        if ($status['running']) {
            // Write status to file
            writeStatus(true, $status['pid'], $turnStatus['running'], $turnStatus['pid']);
            
            $waitTime = round(($attempt * 0.5), 1);
            sendJson([
                'success' => true,
                'message' => "Web Server started successfully!\n\nPID: " . $status['pid'] . "\nPort: " . $port . "\nStartup time: {$waitTime}s\nControl Panel: http://" . $_SERVER['SERVER_ADDR'] . ":" . $port
            ]);
        } else {
            // Write stopped status to file
            writeStatus(false, null, $turnStatus['running'], $turnStatus['pid']);
            
            // Get log content
            $log = '';
            if (file_exists($WEB_LOG_FILE)) {
                $log = @file_get_contents($WEB_LOG_FILE);
            }
            
            // Build debug info
            $debugInfo = "\n\n=== Debug Information ===\n";
            $debugInfo .= "Runtime directory: " . $RUNTIME_DIR . "\n";
            $debugInfo .= "Runtime dir exists: " . (is_dir($RUNTIME_DIR) ? 'Yes' : 'No') . "\n";
            $debugInfo .= "Runtime dir writable: " . (is_writable($RUNTIME_DIR) ? 'Yes' : 'No') . "\n";
            $debugInfo .= "PID file path: " . $PID_FILE . "\n";
            $debugInfo .= "Log file path: " . $WEB_LOG_FILE . "\n";
            $debugInfo .= "Start script exists: " . (file_exists($START_SCRIPT) ? 'Yes' : 'No') . "\n";
            $debugInfo .= "Configured port: " . $port . "\n";
            $debugInfo .= "Polling attempts: " . $attempt . "/" . $maxAttempts . "\n";
            
            sendJson([
                'success' => false,
                'message' => "Failed to start Web Server\n\n=== Log Output ===\n" . ($log ?: '(no log output)') . $debugInfo
            ]);
        }
    }
    
    // ========================================================================
    // Stop Web Server
    // ========================================================================
    if ($type === 'stop_webserver') {
        $status = getStatus();
        
        if (!$status['running']) {
            $turnStatus = getTurnStatus();
            writeStatus(false, null, $turnStatus['running'], $turnStatus['pid']);
            sendJson([
                'success' => true,
                'message' => 'Web Server is not running'
            ]);
        }
        
        if (!file_exists($STOP_SCRIPT)) {
            sendJson([
                'success' => false,
                'message' => 'Stop script not found: ' . $STOP_SCRIPT
            ]);
        }
        
        @chmod($STOP_SCRIPT, 0755);
        
        // Stop the server
        $command = sprintf('sudo %s 2>&1', escapeshellarg($STOP_SCRIPT));
        $output = shell_exec($command);
        
        // Wait and poll for process to stop
        $maxAttempts = 10; // 5 seconds
        $attempt = 0;
        
        while ($attempt < $maxAttempts) {
            usleep(500000);
            $status = getStatus();
            if (!$status['running']) {
                break;
            }
            $attempt++;
        }
        
        // Check status
        $status = getStatus();
        $turnStatus = getTurnStatus();
        
        if (!$status['running']) {
            // Write stopped status to file
            writeStatus(false, null, $turnStatus['running'], $turnStatus['pid']);
            
            sendJson([
                'success' => true,
                'message' => 'Web Server stopped successfully'
            ]);
        } else {
            sendJson([
                'success' => false,
                'message' => 'Failed to stop Web Server (PID: ' . $status['pid'] . ' still running)\n\nOutput: ' . $output
            ]);
        }
    }
    
    // ========================================================================
    // Start TURN Server
    // ========================================================================
    if ($type === 'start_turn') {
        $turnStatus = getTurnStatus();
        
        if ($turnStatus['running']) {
            sendJson([
                'success' => false,
                'message' => 'TURN Server is already running (PID: ' . $turnStatus['pid'] . ')'
            ]);
        }
        
        if (!file_exists($START_TURN_SCRIPT)) {
            sendJson([
                'success' => false,
                'message' => 'Start script not found: ' . $START_TURN_SCRIPT
            ]);
        }
        
        @chmod($START_TURN_SCRIPT, 0755);
        
        // Clean up old PID file
        if (file_exists($TURN_PID_FILE)) {
            @unlink($TURN_PID_FILE);
        }
        
        // Start TURN server
        $command = sprintf(
            'sh -c "sudo %s > /dev/null 2>&1 &"',
            escapeshellarg($START_TURN_SCRIPT)
        );
        
        shell_exec($command);
        
        // Wait and poll for startup
        usleep(500000); // Initial delay
        
        $maxAttempts = 16; // 8 seconds
        $attempt = 0;
        
        while ($attempt < $maxAttempts) {
            $turnStatus = getTurnStatus();
            
            if ($turnStatus['running']) {
                break;
            }
            
            usleep(500000);
            $attempt++;
        }
        
        // Final check
        $turnStatus = getTurnStatus();
        $webStatus = getStatus();
        
        if ($turnStatus['running']) {
            // Write status to file
            writeStatus($webStatus['running'], $webStatus['pid'], true, $turnStatus['pid']);
            
            $waitTime = round(($attempt * 0.5), 1);
            sendJson([
                'success' => true,
                'message' => "TURN Server started successfully!\n\nPID: " . $turnStatus['pid'] . "\nStartup time: {$waitTime}s"
            ]);
        } else {
            // Get log content
            $log = '';
            if (file_exists($TURN_LOG_FILE)) {
                $log = @file_get_contents($TURN_LOG_FILE);
            }
            
            $debugInfo = "\n\n=== Debug Information ===\n";
            $debugInfo .= "Runtime directory: " . $RUNTIME_DIR . "\n";
            $debugInfo .= "PID file path: " . $TURN_PID_FILE . "\n";
            $debugInfo .= "Log file path: " . $TURN_LOG_FILE . "\n";
            $debugInfo .= "Start script exists: " . (file_exists($START_TURN_SCRIPT) ? 'Yes' : 'No') . "\n";
            $debugInfo .= "TURN binary exists: " . (file_exists('/shell/turnserver') ? 'Yes' : 'No') . "\n";
            $debugInfo .= "TURN config exists: " . (file_exists('/shell/temp.conf') ? 'Yes' : 'No') . "\n";
            $debugInfo .= "Polling attempts: " . $attempt . "/" . $maxAttempts . "\n";
            
            sendJson([
                'success' => false,
                'message' => "Failed to start TURN Server\n\n=== Log Output ===\n" . ($log ?: '(no log output)') . $debugInfo
            ]);
        }
    }
    
    // ========================================================================
    // Stop TURN Server
    // ========================================================================
    if ($type === 'stop_turn') {
        $turnStatus = getTurnStatus();
        
        if (!$turnStatus['running']) {
            $webStatus = getStatus();
            writeStatus($webStatus['running'], $webStatus['pid'], false, null);
            sendJson([
                'success' => true,
                'message' => 'TURN Server is not running'
            ]);
        }
        
        if (!file_exists($STOP_TURN_SCRIPT)) {
            sendJson([
                'success' => false,
                'message' => 'Stop script not found: ' . $STOP_TURN_SCRIPT
            ]);
        }
        
        @chmod($STOP_TURN_SCRIPT, 0755);
        
        // Stop TURN server
        $command = sprintf('sudo %s 2>&1', escapeshellarg($STOP_TURN_SCRIPT));
        $output = shell_exec($command);
        
        // Poll for stop
        $maxAttempts = 10;
        $attempt = 0;
        
        while ($attempt < $maxAttempts) {
            usleep(500000);
            $turnStatus = getTurnStatus();
            if (!$turnStatus['running']) {
                break;
            }
            $attempt++;
        }
        
        $turnStatus = getTurnStatus();
        $webStatus = getStatus();
        
        if (!$turnStatus['running']) {
            writeStatus($webStatus['running'], $webStatus['pid'], false, null);
            
            sendJson([
                'success' => true,
                'message' => 'TURN Server stopped successfully'
            ]);
        } else {
            sendJson([
                'success' => false,
                'message' => 'Failed to stop TURN Server (PID: ' . $turnStatus['pid'] . ' still running)\n\nOutput: ' . $output
            ]);
        }
    }
    
    // ========================================================================
    // Save TURN/STUN Configuration
    // ========================================================================
    if ($type === 'save_config') {
        $turnUrl = isset($_POST['turn_url']) ? trim($_POST['turn_url']) : '';
        $stunUrl = isset($_POST['stun_url']) ? trim($_POST['stun_url']) : '';
        $webserverPort = isset($_POST['webserver_port']) ? trim($_POST['webserver_port']) : '9988';
        
        // Validate port if provided
        if (!empty($webserverPort)) {
            if (!is_numeric($webserverPort) || $webserverPort < 1024 || $webserverPort > 65535) {
                sendJson([
                    'success' => false,
                    'message' => 'Invalid webserver port. Port must be between 1024 and 65535.'
                ]);
            }
        }
        
        if (writeConfig($turnUrl, $stunUrl, $webserverPort)) {
            sendJson([
                'success' => true,
                'message' => "Configuration saved successfully!\n\nWebserver Port: " . $webserverPort . "\nTURN URL: " . ($turnUrl ?: '(empty)') . "\nSTUN URL: " . ($stunUrl ?: '(empty)')
            ]);
        } else {
            sendJson([
                'success' => false,
                'message' => 'Failed to write configuration file: ' . $PARAMS_FILE
            ]);
        }
    }
}

// Default response - should never reach here
sendJson([
    'success' => false,
    'message' => 'Invalid request - no action specified'
]);