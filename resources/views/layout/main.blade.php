<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Living Coffee</title>
    @vite(['resources/js/app.js']) 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @yield('content')
    
    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="kopiToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">☕ Coffee Notification</strong>
                <small id="toastTime"></small>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage">
                <!-- Message will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Wait for Echo to be ready
        document.addEventListener('DOMContentLoaded', function() {
            // Add a small delay to ensure Echo is initialized
            setTimeout(() => {
                if (window.Echo) {
                    console.log('Setting up Echo listener...');
                    
                    window.Echo.channel('kopi-channel')
                        .listen('.kopi.dikirim', (data) => {
                            console.log('Received notification:', data);
                            
                            // Update toast content
                            document.getElementById('toastMessage').textContent = data.pesan;
                            document.getElementById('toastTime').textContent = data.timestamp;
                            
                            // Show toast
                            const toast = new bootstrap.Toast(document.getElementById('kopiToast'));
                            toast.show();
                        });
                        
                    console.log('Echo listener setup complete!');
                } else {
                    console.error('Echo not available!');
                }
            }, 3000);
        });
    </script>
</body>
</html>