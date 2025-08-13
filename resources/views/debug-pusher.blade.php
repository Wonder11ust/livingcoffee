<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pusher Debug</title>
    @vite(['resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .log-container {
            height: 300px;
            overflow-y: auto;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            font-family: monospace;
            font-size: 12px;
        }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        .warning { color: orange; }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2>Pusher WebSocket Debug Console</h2>
    
    <!-- Environment Info -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Environment Configuration</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong>App Key:</strong><br>
                            <code>{{ env('PUSHER_APP_KEY', 'Not Set') }}</code>
                        </div>
                        <div class="col-md-3">
                            <strong>Cluster:</strong><br>
                            <code>{{ env('PUSHER_APP_CLUSTER', 'Not Set') }}</code>
                        </div>
                        <div class="col-md-3">
                            <strong>Host:</strong><br>
                            <code>{{ env('PUSHER_HOST', 'Default') }}</code>
                        </div>
                        <div class="col-md-3">
                            <strong>Port:</strong><br>
                            <code>{{ env('PUSHER_PORT', '443') }}</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Status Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5>Pusher Status</h5>
                    <span id="pusher-status" class="badge bg-secondary">Checking...</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5>Echo Status</h5>
                    <span id="echo-status" class="badge bg-secondary">Checking...</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5>Channel Status</h5>
                    <span id="channel-status" class="badge bg-secondary">Not Connected</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5>Messages Received</h5>
                    <span id="message-count" class="badge bg-info">0</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Test Controls</h5>
                </div>
                <div class="card-body">
                    <button id="send-test" class="btn btn-primary me-2">Send Test Message</button>
                    <button id="clear-log" class="btn btn-secondary me-2">Clear Log</button>
                    <button id="check-connection" class="btn btn-info me-2">Check Connection</button>
                    <button id="test-pusher" class="btn btn-success me-2">Test Pusher Direct</button>
                    <button id="send-kopi" class="btn btn-warning">Send Kopi Message</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Log -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Debug Log</h5>
                </div>
                <div class="card-body">
                    <div id="debug-log" class="log-container"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="notification-toast" class="toast" role="alert">
            <div class="toast-header">
                <strong class="me-auto">🔔 WebSocket Message</strong>
                <small id="toast-time"></small>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toast-message"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

<script>
let messageCount = 0;
let echoInstance = null;
let channelInstance = null;

// Get environment variables from meta tags or global window
// const PUSHER_APP_KEY = '{{ env('PUSHER_APP_KEY') }}';
const PUSHER_APP_KEY = '4d964b0aea275488888d'
const PUSHER_CLUSTER = '{{ env('PUSHER_APP_CLUSTER') }}';
const PUSHER_HOST = '{{ env('PUSHER_HOST') }}';
const PUSHER_PORT = '{{ env('PUSHER_PORT', '443') }}';

// Utility functions
function log(message, type = 'info') {
    const logContainer = document.getElementById('debug-log');
    const timestamp = new Date().toLocaleTimeString();
    const logEntry = document.createElement('div');
    logEntry.className = type;
    logEntry.innerHTML = `[${timestamp}] ${message}`;
    logContainer.appendChild(logEntry);
    logContainer.scrollTop = logContainer.scrollHeight;
}

function updateStatus(elementId, status, className) {
    const element = document.getElementById(elementId);
    element.textContent = status;
    element.className = `badge bg-${className}`;
}

function showToast(message, time) {
    document.getElementById('toast-message').textContent = message;
    document.getElementById('toast-time').textContent = time;
    const toast = new bootstrap.Toast(document.getElementById('notification-toast'));
    toast.show();
}

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    log('Page loaded, initializing debug...', 'info');
    log(`Using APP_KEY: ${PUSHER_APP_KEY}`, 'info');
    log(`Using CLUSTER: ${PUSHER_CLUSTER}`, 'info');
    
    // Initial status check
    checkInitialStatus();
    
    // Event listeners
    document.getElementById('send-test').addEventListener('click', sendTestMessage);
    document.getElementById('clear-log').addEventListener('click', clearLog);
    document.getElementById('check-connection').addEventListener('click', checkConnection);
    document.getElementById('test-pusher').addEventListener('click', testPusherDirect);
    document.getElementById('send-kopi').addEventListener('click', sendKopiMessage);
});

function checkInitialStatus() {
    // Check Pusher
    if (typeof window.Pusher !== 'undefined') {
        log('✓ Pusher library loaded', 'success');
        updateStatus('pusher-status', 'Loaded', 'success');
    } else {
        log('✗ Pusher library NOT loaded', 'error');
        updateStatus('pusher-status', 'Not Loaded', 'danger');
        return;
    }

    // Check Echo with multiple attempts
    let attempts = 0;
    const maxAttempts = 10;
    
    function checkEcho() {
        attempts++;
        
        if (typeof window.Echo !== 'undefined' && window.Echo) {
            log('✓ Echo instance available', 'success');
            updateStatus('echo-status', 'Available', 'success');
            echoInstance = window.Echo;
            
            // Setup channel
            setupChannel();
            
        } else if (attempts < maxAttempts) {
            log(`Waiting for Echo... (${attempts}/${maxAttempts})`, 'warning');
            setTimeout(checkEcho, 500);
        } else {
            log('✗ Echo instance NOT available after 5 seconds', 'error');
            updateStatus('echo-status', 'Not Available', 'danger');
        }
    }
    
    checkEcho();
}

function setupChannel() {
    try {
        log('Setting up channel listener...', 'info');
        
        channelInstance = echoInstance.channel('kopi-channel').listen('.kopi-dikirim',(data)=>{

        })
        .error((err)=>{
            console.error('Channel error:',err)
        })
        
        // Channel events
        channelInstance.subscribed(() => {
            log('✓ Successfully subscribed to kopi-channel', 'success');
            updateStatus('channel-status', 'Connected', 'success');
        });
        
        channelInstance.error((error) => {
            log(`✗ Channel error: ${JSON.stringify(error)}`, 'error');
            updateStatus('channel-status', 'Error', 'danger');
        });
        
        // Listen for our event
        channelInstance.listen('.kopi.dikirim', (data) => {
            console.log("RECEIVED KOPI EVENT:",data)
            messageCount++;
            log(`✓ Message received: ${JSON.stringify(data)}`, 'success');
            document.getElementById('message-count').textContent = messageCount;
            
            // Show toast
            showToast(data.pesan || 'No message', data.timestamp || 'No time');
        });
        
        log('Channel setup complete', 'info');
        
        // Force connection check
        setTimeout(() => {
            if (echoInstance.connector && echoInstance.connector.pusher) {
                const state = echoInstance.connector.pusher.connection.state;
                log(`Pusher connection state: ${state}`, state === 'connected' ? 'success' : 'warning');
                
                if (state === 'connected') {
                    updateStatus('channel-status', 'Connected', 'success');
                }
            }
        }, 2000);
        
    } catch (error) {
        log(`✗ Error setting up channel: ${error.message}`, 'error');
        updateStatus('channel-status', 'Setup Error', 'danger');
    }
}

function sendTestMessage() {
    log('Sending test message via /test-notification...', 'info');
    
    fetch('/test-notification', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            log(`✓ Test message sent successfully: ${data.message}`, 'success');
        } else {
            log(`✗ Failed to send message: ${data.message}`, 'error');
        }
    })
    .catch(error => {
        log(`✗ Request error: ${error.message}`, 'error');
    });
}

function sendKopiMessage() {
    log('Sending kopi message...', 'info');
    
    fetch('/kasih-kopi', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            log(`✓ Kopi message sent successfully`, 'success');
        } else {
            log(`✗ Failed to send kopi message`, 'error');
        }
    })
    .catch(error => {
        log(`✗ Request error: ${error.message}`, 'error');
    });
}

function testPusherDirect() {
    log('Testing Pusher direct connection...', 'info');
    
    if (!window.Pusher) {
        log('✗ Pusher not available', 'error');
        return;
    }
    
    if (!PUSHER_APP_KEY || PUSHER_APP_KEY === '') {
        log('✗ PUSHER_APP_KEY not configured', 'error');
        return;
    }
    
    try {
        // Create direct Pusher connection with correct credentials
        const pusherConfig = {
            cluster: PUSHER_CLUSTER,
            forceTLS: true
        };
        
        // Add host configuration if using local websockets
        if (PUSHER_HOST && PUSHER_HOST !== '' && PUSHER_HOST !== 'pusher-api.com') {
            pusherConfig.wsHost = PUSHER_HOST;
            pusherConfig.wsPort = PUSHER_PORT;
            pusherConfig.wssPort = PUSHER_PORT;
            pusherConfig.disableStats = true;
            pusherConfig.enabledTransports = ['ws', 'wss'];
        }
        
        log(`Creating Pusher with config: ${JSON.stringify(pusherConfig)}`, 'info');
        
        const pusher = new window.Pusher(PUSHER_APP_KEY, pusherConfig);
        
        pusher.connection.bind('connected', () => {
            log('✓ Direct Pusher connection successful!', 'success');
            
            const channel = pusher.subscribe('kopi-channel');
            channel.bind('kopi.dikirim', (data) => {
                log(`✓ Direct message received: ${JSON.stringify(data)}`, 'success');
            });
            
            log('✓ Direct channel subscribed', 'success');
        });
        
        pusher.connection.bind('error', (err) => {
            log(`✗ Direct Pusher error: ${JSON.stringify(err)}`, 'error');
        });
        
        pusher.connection.bind('disconnected', () => {
            log('Direct Pusher disconnected', 'warning');
        });
        
    } catch (error) {
        log(`✗ Direct Pusher test failed: ${error.message}`, 'error');
    }
}

function clearLog() {
    document.getElementById('debug-log').innerHTML = '';
    messageCount = 0;
    document.getElementById('message-count').textContent = '0';
}

function checkConnection() {
    log('Checking connection status...', 'info');
    
    if (echoInstance && echoInstance.connector && echoInstance.connector.pusher) {
        const pusher = echoInstance.connector.pusher;
        log(`Pusher connection state: ${pusher.connection.state}`, 'info');
        log(`Pusher socket ID: ${pusher.connection.socket_id || 'Not connected'}`, 'info');
        
        // Check channels
        const channels = Object.keys(pusher.channels.channels);
        log(`Active channels: ${channels.length > 0 ? channels.join(', ') : 'None'}`, 'info');
        
        // Connection details
        if (pusher.connection.state === 'connected') {
            updateStatus('channel-status', 'Connected', 'success');
        } else {
            updateStatus('channel-status', pusher.connection.state, 'warning');
        }
    } else {
        log('No Pusher connection found', 'warning');
    }
}
</script>
</body>
</html>