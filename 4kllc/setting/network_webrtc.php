<!-- WebRTC Control Panel - Web Server Only -->
<style>
  .webrtc-container {
    padding: 15px;
  }
  
  .control-section {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 12px 15px;
    margin-bottom: 12px;
  }
  
  .control-section h4 {
    margin-top: 0;
    margin-bottom: 10px;
    color: #495057;
    border-bottom: 2px solid #007bff;
    padding-bottom: 6px;
    font-size: 16px;
  }
  
  .status-indicator {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin-right: 6px;
  }
  
  .status-running {
    background-color: #28a745;
    box-shadow: 0 0 6px rgba(40, 167, 69, 0.6);
  }
  
  .status-stopped {
    background-color: #dc3545;
  }
  
  .status-text {
    font-weight: 600;
    font-size: 13px;
  }
  
  .btn-control {
    margin: 3px;
    min-width: 100px;
    max-width: 140px;
    padding: 6px 12px;
    font-size: 13px;
    display: inline-block;
  }
  
  .info-box {
    background: #e7f3ff;
    border-left: 3px solid #007bff;
    padding: 8px 10px;
    margin: 8px 0;
    font-size: 12px;
  }
  
  .form-group-webrtc {
    margin-bottom: 10px;
  }
  
  .form-group-webrtc label {
    font-weight: 600;
    margin-bottom: 4px;
    display: block;
    font-size: 13px;
  }
  
  .form-group-webrtc input,
  .form-group-webrtc .form-control {
    width: 100%;
    padding: 6px 8px;
    font-size: 13px;
  }
  
  .form-group-webrtc small {
    font-size: 11px;
  }
  
  .webrtc-wide-input {
    width: 100% !important;
    max-width: 500px;
  }
  
  .port-inputs-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
  }
  
  .port-input-group {
    flex: 0 0 auto;
  }
</style>

<form name="network_webrtc" id="network_webrtc" method="post">
  <input type="hidden" name="kind" value="webrtc">
  
  <div class="webrtc-container">
    
    <!-- Web Server Control Section -->
    <div class="control-section">
      <h4><i class="fa-solid fa-server" style="margin-right:8px;"></i><?php echo $arrLang["contents"]["network"]["webrtc_webserver_title"]; ?></h4>
      
      <div style="margin-bottom: 10px;">
        <span class="status-indicator status-stopped" id="webserver-indicator"></span>
        <span class="status-text" id="webserver-status"><?php echo $arrLang["contents"]["network"]["webrtc_status_checking"]; ?></span>
      </div>
      
      <div class="info-box">
        <strong><?php echo $arrLang["contents"]["network"]["webrtc_info_label"]; ?></strong> <?php echo $arrLang["contents"]["network"]["webrtc_webserver_info"]; ?>
      </div>
      
      <div style="margin-top: 10px; text-align: left;">
        <button type="button" class="btn btn-success btn-control" id="btn-start-webserver">
          <i class="fa-solid fa-play"></i> <?php echo $arrLang["contents"]["network"]["webrtc_btn_start"]; ?>
        </button>
        <button type="button" class="btn btn-danger btn-control" id="btn-stop-webserver">
          <i class="fa-solid fa-stop"></i> <?php echo $arrLang["contents"]["network"]["webrtc_btn_stop"]; ?>
        </button>
        <button type="button" class="btn btn-primary btn-control" id="btn-open-panel">
          <i class="fa-solid fa-external-link"></i> <?php echo $arrLang["contents"]["network"]["webrtc_btn_open"]; ?>
        </button>
      </div>
    </div>
    
    <!-- TURN Server Control Section -->
    <div class="control-section">
      <h4><i class="fa-solid fa-network-wired" style="margin-right:8px;"></i><?php echo $arrLang["contents"]["network"]["webrtc_turn_title"]; ?></h4>
      
      <div style="margin-bottom: 10px;">
        <span class="status-indicator status-stopped" id="turn-indicator"></span>
        <span class="status-text" id="turn-status"><?php echo $arrLang["contents"]["network"]["webrtc_status_checking"]; ?></span>
      </div>
      
      <div class="info-box">
        <strong><?php echo $arrLang["contents"]["network"]["webrtc_info_label"]; ?></strong> <?php echo $arrLang["contents"]["network"]["webrtc_turn_info"]; ?>
      </div>
      
      <div style="text-align: left;">
        <button type="button" class="btn btn-success btn-control" id="btn-start-turn">
          <i class="fa-solid fa-play"></i> <?php echo $arrLang["contents"]["network"]["webrtc_btn_start"]; ?>
        </button>
        <button type="button" class="btn btn-danger btn-control" id="btn-stop-turn">
          <i class="fa-solid fa-stop"></i> <?php echo $arrLang["contents"]["network"]["webrtc_btn_stop"]; ?>
        </button>
      </div>
    </div>
    
    <!-- TURN/STUN Configuration Section -->
    <div class="control-section">
      <h4><i class="fa-solid fa-gear" style="margin-right:8px;"></i><?php echo $arrLang["contents"]["network"]["webrtc_config_title"]; ?></h4>
      
      <div class="info-box">
        <strong><?php echo $arrLang["contents"]["network"]["webrtc_info_label"]; ?></strong> <?php echo $arrLang["contents"]["network"]["webrtc_config_info"]; ?>
      </div>
      
      <!-- Port inputs side by side -->
      <div class="port-inputs-row">
        <div class="port-input-group">
          <div class="form-group-webrtc">
            <label for="webserver_port"><?php echo $arrLang["contents"]["network"]["webrtc_server_port"]; ?></label>
            <input type="number" 
                   id="webserver_port" 
                   name="webserver_port" 
                   placeholder="8082"
                   class="form-control"
                   style="width: 150px; padding: 6px 8px;"
                   min="1024"
                   max="65535">
            <small class="form-text text-muted"><?php echo $arrLang["contents"]["network"]["webrtc_port_help"]; ?></small>
          </div>
        </div>
        
        <div class="port-input-group">
          <div class="form-group-webrtc">
            <label for="server_port"><?php echo $arrLang["contents"]["network"]["webrtc_signaling_port"]; ?></label>
            <input type="number" 
                   id="server_port" 
                   name="server_port" 
                   placeholder="8081"
                   class="form-control"
                   style="width: 150px; padding: 6px 8px;"
                   min="1024"
                   max="65535">
            <small class="form-text text-muted"><?php echo $arrLang["contents"]["network"]["webrtc_signaling_port_help"]; ?></small>
          </div>
        </div>
      </div>
      
      <div class="form-group-webrtc">
        <label for="turn_url"><?php echo $arrLang["contents"]["network"]["webrtc_turn_url"]; ?></label>
        <input type="text" 
               id="turn_url" 
               name="turn_url" 
               placeholder="turn://username:password@server:3478"
               class="form-control webrtc-wide-input">
        <small class="form-text text-muted"><?php echo $arrLang["contents"]["network"]["webrtc_turn_url_help"]; ?></small>
      </div>
      
      <div class="form-group-webrtc">
        <label for="stun_url"><?php echo $arrLang["contents"]["network"]["webrtc_stun_url"]; ?></label>
        <input type="text" 
               id="stun_url" 
               name="stun_url" 
               placeholder="stun:server:3478"
               class="form-control webrtc-wide-input">
        <small class="form-text text-muted"><?php echo $arrLang["contents"]["network"]["webrtc_stun_url_help"]; ?></small>
      </div>
      
    </div>
    
  </div>
</form>

<script>
(function() {
  const AJAX_URL = '<?php echo $root; ?>/function/ajaxWebrtc.php';
  let statusCheckInterval = null;
  let actualRunningPort = null; // Track actual port from config, NOT from input field
  
  // Language strings from PHP
  const LANG = {
    statusChecking: '<?php echo $arrLang["contents"]["network"]["webrtc_status_checking"]; ?>',
    statusRunning: '<?php echo $arrLang["contents"]["network"]["webrtc_status_running"]; ?>',
    statusStopped: '<?php echo $arrLang["contents"]["network"]["webrtc_status_stopped"]; ?>',
    confirmStopWebserver: '<?php echo $arrLang["contents"]["network"]["webrtc_confirm_stop_webserver"]; ?>',
    confirmStopTurn: '<?php echo $arrLang["contents"]["network"]["webrtc_confirm_stop_turn"]; ?>',
    alertInvalidPort: '<?php echo $arrLang["contents"]["network"]["webrtc_alert_invalid_port"]; ?>',
    errorRequestFailed: '<?php echo $arrLang["contents"]["network"]["webrtc_error_request_failed"]; ?>',
    errorHtmlResponse: '<?php echo $arrLang["contents"]["network"]["webrtc_error_html_response"]; ?>',
    btnProcessing: '<?php echo $arrLang["contents"]["network"]["webrtc_btn_processing"]; ?>',
    btnStarting: '<?php echo $arrLang["contents"]["network"]["webrtc_btn_starting"]; ?>'
  };
  
  // ============================================================================
  // Status Management
  // ============================================================================
  
  function loadConfig() {
    return $.ajax({
      url: AJAX_URL,
      type: 'GET',
      data: { action: 'get_config' },
      dataType: 'json',
      timeout: 5000,
      success: function(response) {
        if (response && response.success) {
          $('#turn_url').val(response.config.turn_url || '');
          $('#stun_url').val(response.config.stun_url || '');
          $('#webserver_port').val(response.config.webserver_port || '8082');
          $('#server_port').val(response.config.server_port || '8081');
          
          // Store the actual saved port from config file
          actualRunningPort = response.config.webserver_port || '8082';
        }
      },
      error: function(xhr, status, error) {
        console.error('Failed to load config:', error);
      }
    });
  }
  
  function updateWebServerStatus(status) {
    const indicator = $('#webserver-indicator');
    const statusText = $('#webserver-status');
    const startBtn = $('#btn-start-webserver');
    const stopBtn = $('#btn-stop-webserver');
    const openBtn = $('#btn-open-panel');
    
    if (status.running) {
      // Use actualRunningPort (from config) not the input field value
      const displayPort = actualRunningPort || '8082';
      indicator.removeClass('status-stopped').addClass('status-running');
      statusText.text(LANG.statusRunning + ' (Port: ' + displayPort + ')');
      startBtn.prop('disabled', true);
      stopBtn.prop('disabled', false);
      openBtn.prop('disabled', false);
    } else {
      indicator.removeClass('status-running').addClass('status-stopped');
      statusText.text(LANG.statusStopped);
      startBtn.prop('disabled', false);
      stopBtn.prop('disabled', true);
      openBtn.prop('disabled', true);
    }
  }
  
  function updateTurnServerStatus(status) {
    const indicator = $('#turn-indicator');
    const statusText = $('#turn-status');
    const startBtn = $('#btn-start-turn');
    const stopBtn = $('#btn-stop-turn');
    
    if (status.running) {
      indicator.removeClass('status-stopped').addClass('status-running');
      statusText.text(LANG.statusRunning + (status.pid ? ' (PID: ' + status.pid + ')' : ''));
      startBtn.prop('disabled', true);
      stopBtn.prop('disabled', false);
    } else {
      indicator.removeClass('status-running').addClass('status-stopped');
      statusText.text(LANG.statusStopped);
      startBtn.prop('disabled', false);
      stopBtn.prop('disabled', true);
    }
  }
  
  function checkStatus() {
    $.ajax({
      url: AJAX_URL,
      type: 'GET',
      data: { action: 'get_status' },
      dataType: 'json',
      timeout: 5000,
      success: function(response) {
        if (response && response.success) {
          updateWebServerStatus(response.webserver);
          updateTurnServerStatus(response.turnserver);
        } else {
          console.error('Invalid response:', response);
        }
      },
      error: function(xhr, status, error) {
        console.error('Status check failed:', error, xhr.responseText);
        // Show stopped status on error
        updateWebServerStatus({running: false, pid: null});
        updateTurnServerStatus({running: false, pid: null});
      }
    });
  }
  
  // ============================================================================
  // Control Actions
  // ============================================================================
  
  function sendControlRequest(type, btnElement) {
    const btn = $(btnElement);
    const originalHtml = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + LANG.btnProcessing);
    
    $.ajax({
      url: AJAX_URL,
      type: 'POST',
      data: { type: type },
      dataType: 'json',
      timeout: 15000,
      success: function(response) {
        if (response.success) {
          alert('✓ ' + response.message);
        } else {
          alert('✗ Error: ' + response.message);
        }
        checkStatus();
      },
      error: function(xhr, status, error) {
        let errorMsg = LANG.errorRequestFailed + ': ' + error;
        
        try {
          const errorResponse = JSON.parse(xhr.responseText);
          if (errorResponse.message) {
            errorMsg = errorResponse.message;
          }
        } catch (e) {
          if (xhr.responseText && xhr.responseText.indexOf('<') === 0) {
            errorMsg = LANG.errorHtmlResponse;
          }
        }
        
        alert('✗ Error: ' + errorMsg);
        console.error('Full error:', xhr.responseText);
      },
      complete: function() {
        btn.prop('disabled', false).html(originalHtml);
        setTimeout(checkStatus, 1000);
      }
    });
  }
  
  // ============================================================================
  // Button Event Handlers
  // ============================================================================
  
  $('#btn-start-webserver').on('click', function() {
    // Don't validate input field - server will use saved port from config
    // User must click "Save" first to update the port in config
    
    const btn = $(this);
    const originalHtml = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + LANG.btnStarting);
    
    $.ajax({
      url: AJAX_URL,
      type: 'POST',
      data: { 
        type: 'start_webserver'
        // Don't send port - server reads it from config file
      },
      dataType: 'json',
      timeout: 15000,
      success: function(response) {
        if (response.success) {
          alert('✓ ' + response.message);
          // Reload config FIRST to get actual port, THEN check status
          loadConfig().done(function() {
            checkStatus();
          });
        } else {
          alert('✗ Error: ' + response.message);
          checkStatus();
        }
      },
      error: function(xhr, status, error) {
        let errorMsg = LANG.errorRequestFailed + ': ' + error;
        
        try {
          const errorResponse = JSON.parse(xhr.responseText);
          if (errorResponse.message) {
            errorMsg = errorResponse.message;
          }
        } catch (e) {
          if (xhr.responseText && xhr.responseText.indexOf('<') === 0) {
            errorMsg = LANG.errorHtmlResponse;
          }
        }
        
        alert('✗ Error: ' + errorMsg);
        console.error('Full error:', xhr.responseText);
      },
      complete: function() {
        btn.prop('disabled', false).html(originalHtml);
        setTimeout(checkStatus, 1000);
      }
    });
  });
  
  $('#btn-stop-webserver').on('click', function() {
    if (confirm(LANG.confirmStopWebserver)) {
      sendControlRequest('stop_webserver', this);
    }
  });
  
  $('#btn-open-panel').on('click', function() {
    const port = $('#webserver_port').val().trim() || '8082';
    const url = 'http://' + window.location.hostname + ':' + port;
    window.open(url, '_blank');
  });
  
  $('#btn-start-turn').on('click', function() {
    sendControlRequest('start_turn', this);
  });
  
  $('#btn-stop-turn').on('click', function() {
    if (confirm(LANG.confirmStopTurn)) {
      sendControlRequest('stop_turn', this);
    }
  });
  
  // ============================================================================
  // Initialization
  // ============================================================================
  
  $(document).ready(function() {
    console.log('WebRTC Control Panel initialized');
    console.log('AJAX URL:', AJAX_URL);
    
    // Initial status check
    checkStatus();
    
    // Load configuration
    loadConfig();
    
    // Start periodic status checking (every 3 seconds)
    statusCheckInterval = setInterval(checkStatus, 3000);
  });
  
  // Clean up interval when page unloads
  $(window).on('beforeunload', function() {
    if (statusCheckInterval) {
      clearInterval(statusCheckInterval);
    }
  });
  
})();
</script>