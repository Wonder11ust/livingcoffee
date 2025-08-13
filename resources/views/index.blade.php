{{-- @extends('layout.main')
@section('content')

    <h1 class="mr-3">List Kopi</h1>
    <table class="table">
        <tr>
            <th>Nama Minuman</th>
            <th>Harga</th>
            <th>Kategori</th>
        </tr>
        @foreach ($coffees as $coffee)
            <tr>
                <td>{{$coffee->cname}}</td>
                <td>{{$coffee->price}}</td>
                <td>{{$coffee->category}}</td>
            </tr>
        @endforeach
        {{$coffees->links()}}
    </table>
   <a class="btn btn-primary" href="{{route('coffee.create')}}">Tambah Kopi</a>

  <a href="/kasih-kopi" class="btn btn-success">☕ Kasih Kopi</a>
  <div id="notifikasi" style="margin-top: 20px; font-weight: bold;"></div>
  <script defer>
    // window.Echo.channel('kopi-channel')listen('kopi.dikirim',function(data){
    //     document.getElementById('notifikasi').innerText = data.pesan;

    //     setTimeout(() => {
    //         document.getElementById('notifikasi').innerText = '';
    //     }, 5000);
    // })
    console.log('window echo sekarang:',window.Echo)
    console.log('js berhasil dikirim')

    // const notif = document.getElementById('notifikasi');
    // notif.innerText = 'tes12t';

   if (window.Echo) {
    window.Echo.channel('.kopi-channel')
        .listen('kopi.dikirim', (data) => {
            const notif = document.getElementById('notifikasi');
            notif.innerText = data.pesan;
            console.log('notif:',notif)
            setTimeout(() => {
                notif.innerText = '';
            }, 5000);
        });
} else {
    console.error("window.Echo tidak tersedia");
}
  </script>
@endsection --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Coffee List</title>
    @vite(['resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .notification-bell {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }
        
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .notification-dropdown {
            width: 350px;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .notification-item {
            border-bottom: 1px solid #eee;
            transition: background-color 0.3s;
        }
        
        .notification-item:hover {
            background-color: #f8f9fa;
        }
        
        .notification-item.unread {
            background-color: #e3f2fd;
        }
        
        .coffee-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .coffee-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .connection-status {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
        }
        
        .toast-notification {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1060;
            min-width: 300px;
        }
    </style>
</head>
<body>
    <!-- Notification Bell -->
    <div class="notification-bell">
        <div class="dropdown">
            <button class="btn btn-outline-primary btn-lg position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown">
                <i class="fas fa-bell"></i>
                <span id="notification-badge" class="notification-badge d-none">0</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end notification-dropdown" aria-labelledby="notificationDropdown">
                <div class="dropdown-header d-flex justify-content-between align-items-center">
                    <span>Notifications</span>
                    <button id="clear-notifications" class="btn btn-sm btn-outline-secondary">Clear All</button>
                </div>
                <div id="notification-list">
                    <div class="dropdown-item text-center text-muted">
                        No notifications yet
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Connection Status -->
    <div class="connection-status">
        <span id="connection-status" class="badge bg-secondary">
            <i class="fas fa-circle"></i> Connecting...
        </span>
    </div>

    <!-- Toast Notification -->
    <div id="toast-notification" class="toast-notification">
        <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="fas fa-coffee text-primary me-2"></i>
                <strong class="me-auto">Coffee Notification</strong>
                <small id="toast-time"></small>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toast-message">
                <!-- Message will be inserted here -->
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h1><i class="fas fa-coffee text-primary"></i> Coffee Menu</h1>
                <p class="text-muted">Real-time notifications enabled</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="/coffees/create" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add New Coffee
                </a>
                <a href="/debug-pusher" class="btn btn-info ms-2">
                    <i class="fas fa-bug"></i> Debug
                </a>
            </div>
        </div>

        <!-- Test Buttons -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-vial"></i> Test Real-time Notifications</h5>
                    </div>
                    <div class="card-body">
                        <button id="test-kopi" class="btn btn-primary me-2">
                            <i class="fas fa-paper-plane"></i> Send Test Kopi
                        </button>
                        <button id="test-notification" class="btn btn-success me-2">
                            <i class="fas fa-bell"></i> Send Test Notification
                        </button>
                        <button id="simulate-new-coffee" class="btn btn-warning">
                            <i class="fas fa-coffee"></i> Simulate New Coffee Added
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coffee Grid -->
        <div class="row" id="coffee-grid">
            @forelse($coffees as $coffee)
            <div class="col-md-4 mb-4">
                <div class="card coffee-card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-mug-hot text-brown"></i>
                            {{ $coffee->cname }}
                        </h5>
                        <p class="card-text">
                            <strong>Price:</strong> 
                            <span class="text-success">Rp {{ number_format($coffee->price, 0, ',', '.') }}</span>
                        </p>
                        <p class="card-text">
                            <strong>Category:</strong> 
                            <span class="badge bg-primary">{{ $coffee->category }}</span>
                        </p>
                    </div>
                    <div class="card-footer text-muted">
                        <small>Added: {{ $coffee->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center">
                    <i class="fas fa-coffee fa-3x text-muted mb-3"></i>
                    <h3>No Coffee Available</h3>
                    <p class="text-muted">Start by adding your first coffee!</p>
                    <a href="/coffees/create" class="btn btn-primary">Add Coffee</a>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($coffees->hasPages())
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $coffees->links() }}
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let notificationCount = 0;
        let notifications = [];
        let echoInstance = null;

    //     document.addEventListener('DOMContentLoaded', function() {
    //         console.log('Coffee page loaded, initializing WebSocket...');
            
            
    //         initializeWebSocket();
            
    //         // Event listeners
    //         document.getElementById('test-kopi').addEventListener('click', sendTestKopi);
    //         document.getElementById('test-notification').addEventListener('click', sendTestNotification);
    //         document.getElementById('simulate-new-coffee').addEventListener('click', simulateNewCoffee);
    //         document.getElementById('clear-notifications').addEventListener('click', clearAllNotifications);
    //     });

        

    //     function initializeWebSocket() {
           
    //         let attempts = 0;
    //         const maxAttempts = 10;
            
    //         function checkEcho() {
    //             attempts++;
    //             if (typeof window.Echo !== 'undefined' && window.Echo) {
    //                 console.log('✓ Echo available, setting up listeners...');
    //                 echoInstance = window.Echo;
    //                 setupWebSocketListeners();
    //                 updateConnectionStatus('Connected', 'success');
    //             } else if (attempts < maxAttempts) {
    //                 console.log(`Waiting for Echo... (${attempts}/${maxAttempts})`);
    //                 updateConnectionStatus('Connecting...', 'warning');
    //                 setTimeout(checkEcho, 1000);
    //             } else {
    //                 console.error('✗ Echo not available after 10 seconds');
    //                 updateConnectionStatus('Failed', 'danger');
    //             }
    //         }
            
    //         checkEcho();
    //     }

    //     function setupWebSocketListeners() {
    //         try {
    //             // Listen to kopi-channel
    //             const channel = echoInstance.channel('kopi-channel');

    //             channel.listen('.coffee-added',function(e){
    //                 console.log('new coffee:'.e.coffee)
    //                 addCoffeeToGrid(e.coffee)
    //                 showToastNotification({
    //                 message: `New coffee "${e.coffee.cname}" has been added to the menu!`,
    //                 timestamp: new Date().toLocaleTimeString()
    //             });
    //             })
                
    //             channel.subscribed(() => {
    //                 console.log('✓ Subscribed to kopi-channel');
    //                 updateConnectionStatus('Connected', 'success');
    //             });
                
    //             channel.error((error) => {
    //                 console.error('Channel error:', error);
    //                 updateConnectionStatus('Error', 'danger');
    //             });
                
               
    //             channel.listen('.kopi.dikirim', (data) => {
    //                 console.log('✓ Received kopi.dikirim event:', data);
    //                 handleNotification(data);
    //             });
                
            
    //             if (echoInstance.connector && echoInstance.connector.pusher) {
    //                 echoInstance.connector.pusher.connection.bind('connected', () => {
    //                     console.log('✓ Pusher connected');
    //                     updateConnectionStatus('Connected', 'success');
    //                 });
                    
    //                 echoInstance.connector.pusher.connection.bind('disconnected', () => {
    //                     console.log('⚠ Pusher disconnected');
    //                     updateConnectionStatus('Disconnected', 'warning');
    //                 });
                    
    //                 echoInstance.connector.pusher.connection.bind('error', (err) => {
    //                     console.error('✗ Pusher error:', err);
    //                     updateConnectionStatus('Error', 'danger');
    //                 });
    //             }
                
    //         } catch (error) {
    //             console.error('Error setting up WebSocket listeners:', error);
    //             updateConnectionStatus('Setup Error', 'danger');
    //         }
    //     }

    //     function addCoffeeToGrid(coffee){
    //         const coffeeGrid = document.getElementById('coffee-grid');

    //         const newCard = `<div class="col-md-4 mb-4">
    //         <div class="card coffee-card h-100">
    //             <div class="card-body">
    //                 <h5 class="card-title">
    //                     <i class="fas fa-mug-hot text-brown"></i> ${coffee.cname}
    //                 </h5>
    //                 <p class="card-text">
    //                     <strong>Price:</strong> 
    //                     <span class="text-success">Rp ${Number(coffee.price).toLocaleString('id-ID')}</span>
    //                 </p>
    //                 <p class="card-text">
    //                     <strong>Category:</strong> 
    //                     <span class="badge bg-primary">${coffee.category}</span>
    //                 </p>
    //             </div>
    //             <div class="card-footer text-muted">
    //                 <small>Just now</small>
    //             </div>
    //         </div>
    //     </div>
    //     `;
    //         coffeeGrid.insertAdjacentHTML('afterbegin',newCard);
    //     }

    //     function handleNotification(data) {
            
    //         const notification = {
    //             id: Date.now(),
    //             message: data.pesan || 'New notification',
    //             timestamp: data.timestamp || new Date().toLocaleTimeString(),
    //             time: new Date(),
    //             read: false
    //         };
            
    //         notifications.unshift(notification);
    //         notificationCount++;
            
    //         // Update UI
    //         updateNotificationBadge();
    //         addNotificationToList(notification);
    //         showToastNotification(notification);
            
    //         // Play sound (optional)
    //         playNotificationSound();
    //     }

    //     function updateNotificationBadge() {
    //         const badge = document.getElementById('notification-badge');
    //         if (notificationCount > 0) {
    //             badge.textContent = notificationCount;
    //             badge.classList.remove('d-none');
    //         } else {
    //             badge.classList.add('d-none');
    //         }
    //     }

    //     function addNotificationToList(notification) {
    //         const listContainer = document.getElementById('notification-list');
        
    //         const noNotifMsg = listContainer.querySelector('.text-muted');
    //         if (noNotifMsg) {
    //             noNotifMsg.remove();
    //         }
            
    //         // Create notification item
    //         const notifItem = document.createElement('div');
    //         notifItem.className = 'dropdown-item notification-item unread';
    //         notifItem.innerHTML = `
    //             <div class="d-flex justify-content-between align-items-start">
    //                 <div class="flex-grow-1">
    //                     <div class="fw-semibold">${notification.message}</div>
    //                     <small class="text-muted">${notification.timestamp}</small>
    //                 </div>
    //                 <button class="btn btn-sm btn-outline-secondary ms-2" onclick="removeNotification(${notification.id})">
    //                     <i class="fas fa-times"></i>
    //                 </button>
    //             </div>
    //         `;
            
           
    //         listContainer.insertBefore(notifItem, listContainer.firstChild);
            
           
    //         const items = listContainer.querySelectorAll('.notification-item');
    //         if (items.length > 10) {
    //             items[items.length - 1].remove();
    //         }
    //     }

    //     function showToastNotification(notification) {
    //         const toastElement = document.querySelector('#toast-notification .toast');
    //         const toastMessage = document.getElementById('toast-message');
    //         const toastTime = document.getElementById('toast-time');
            
    //         toastMessage.textContent = notification.message;
    //         toastTime.textContent = notification.timestamp;
            
    //         const toast = new bootstrap.Toast(toastElement, {
    //             autohide: true,
    //             delay: 5000
    //         });
    //         toast.show();
    //     }

    //     function updateConnectionStatus(status, type) {
    //         const statusElement = document.getElementById('connection-status');
    //         statusElement.className = `badge bg-${type}`;
    //         statusElement.innerHTML = `<i class="fas fa-circle"></i> ${status}`;
    //     }

    //     function playNotificationSound() {
           
    //         try {
    //             const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    //             const oscillator = audioContext.createOscillator();
    //             const gainNode = audioContext.createGain();
                
    //             oscillator.connect(gainNode);
    //             gainNode.connect(audioContext.destination);
                
    //             oscillator.frequency.value = 800;
    //             oscillator.type = 'sine';
    //             gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
    //             gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
                
    //             oscillator.start(audioContext.currentTime);
    //             oscillator.stop(audioContext.currentTime + 0.5);
    //         } catch (e) {
    //             console.log('Could not play notification sound:', e);
    //         }
    //     }

    //     function removeNotification(id) {
    //         notifications = notifications.filter(n => n.id !== id);
    //         notificationCount = Math.max(0, notificationCount - 1);
    //         updateNotificationBadge();
            
            
    //         event.target.closest('.notification-item').remove();
            
            
    //         const listContainer = document.getElementById('notification-list');
    //         if (listContainer.children.length === 0) {
    //             listContainer.innerHTML = '<div class="dropdown-item text-center text-muted">No notifications yet</div>';
    //         }
    //     }

    //     function clearAllNotifications() {
    //         notifications = [];
    //         notificationCount = 0;
    //         updateNotificationBadge();
            
    //         const listContainer = document.getElementById('notification-list');
    //         listContainer.innerHTML = '<div class="dropdown-item text-center text-muted">No notifications yet</div>';
    //     }

        
    //     function sendTestKopi() {
    //         console.log('Sending test kopi message...');
            
    //         fetch('/kasih-kopi', {
    //             method: 'POST',
    //             headers: {
    //                 'Content-Type': 'application/json',
    //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    //             }
    //         })
    //         .then(response => response.json())
    //         .then(data => {
    //             console.log('Test kopi response:', data);
    //         })
    //         .catch(error => {
    //             console.error('Error sending test kopi:', error);
    //         });
    //     }

    //     function sendTestNotification() {
    //         console.log('Sending test notification...');
            
    //         fetch('/test-notification', {
    //             method: 'POST',
    //             headers: {
    //                 'Content-Type': 'application/json',
    //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    //             }
    //         })
    //         .then(response => response.json())
    //         .then(data => {
    //             console.log('Test notification response:', data);
    //         })
    //         .catch(error => {
    //             console.error('Error sending test notification:', error);
    //         });
    //     }

    //     function simulateNewCoffee() {
            
    //         const coffeeNames = ['Espresso Supreme', 'Cappuccino Deluxe', 'Latte Art Special', 'Americano Bold', 'Mocha Dream'];
    //         const randomCoffee = coffeeNames[Math.floor(Math.random() * coffeeNames.length)];
            
    //         handleNotification({
    //             pesan: `New coffee "${randomCoffee}" has been added to the menu!`,
    //             timestamp: new Date().toLocaleTimeString()
    //         });
    //     }
    // </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        console.log('🍵 Coffee page loaded, initializing WebSocket...');

        // Init WebSocket
        initializeWebSocket();

        // Tombol test
        document.getElementById('test-kopi').addEventListener('click', sendTestKopi);
        document.getElementById('simulate-new-coffee').addEventListener('click', simulateNewCoffee);
    });

    function initializeWebSocket() {
        let attempts = 0;
        const maxAttempts = 10;

        function checkEcho() {
            attempts++;
            if (typeof window.Echo !== 'undefined') {
                console.log('✅ Echo detected. Setting up listeners...');
                setupWebSocketListeners(window.Echo);
                updateConnectionStatus('Connected', 'success');
            } else if (attempts < maxAttempts) {
                console.log(`⏳ Waiting for Echo... (${attempts}/${maxAttempts})`);
                updateConnectionStatus('Connecting...', 'warning');
                setTimeout(checkEcho, 1000);
            } else {
                console.error('❌ Echo not available after 10 attempts');
                updateConnectionStatus('Failed', 'danger');
            }
        }

        checkEcho();
    }

    function setupWebSocketListeners(echo) {
        echo.channel('kopi-channel')
            .listen('.coffee-added', function (e) {
                console.log('☕ New coffee received:', e);

                addCoffeeToGrid(e.coffee);
                showToastNotification({
                    message: `New coffee "${e.coffee.cname}" has been added to the menu!`,
                    timestamp: new Date().toLocaleTimeString()
                });
            });
    }

    function addCoffeeToGrid(coffee) {
        const coffeeGrid = document.getElementById('coffee-grid');

        const newCard = `
        <div class="col-md-4 mb-4">
            <div class="card coffee-card h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-mug-hot text-brown"></i> ${coffee.cname}
                    </h5>
                    <p class="card-text">
                        <strong>Price:</strong> 
                        <span class="text-success">Rp ${Number(coffee.price).toLocaleString('id-ID')}</span>
                    </p>
                    <p class="card-text">
                        <strong>Category:</strong> 
                        <span class="badge bg-primary">${coffee.category}</span>
                    </p>
                </div>
                <div class="card-footer text-muted">
                    <small>Just now</small>
                </div>
            </div>
        </div>
        `;

        // Sisipkan ke paling atas
        coffeeGrid.insertAdjacentHTML('afterbegin', newCard);
    }

    function showToastNotification(data) {
        const toastElement = document.querySelector('#toast-notification .toast');
        const toastMessage = document.getElementById('toast-message');
        const toastTime = document.getElementById('toast-time');

        toastMessage.textContent = data.message;
        toastTime.textContent = data.timestamp;

        const toast = new bootstrap.Toast(toastElement, {
            autohide: true,
            delay: 5000
        });
        toast.show();
    }

    function updateConnectionStatus(status, type) {
        const statusEl = document.getElementById('connection-status');
        statusEl.className = `badge bg-${type}`;
        statusEl.innerHTML = `<i class="fas fa-circle"></i> ${status}`;
    }

    function sendTestKopi() {
        console.log('🚀 Sending test kopi...');

        fetch('/kasih-kopi', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
            .then(res => res.json())
            .then(data => {
                console.log('✅ Test kopi sent:', data);
            })
            .catch(err => {
                console.error('❌ Failed to send test kopi:', err);
            });
    }

    function simulateNewCoffee() {
        const mockCoffee = {
            cname: 'Latte Mockup',
            price: 25000,
            category: 'Latte'
        };

        addCoffeeToGrid(mockCoffee);
        showToastNotification({
            message: `Simulated coffee "${mockCoffee.cname}" added.`,
            timestamp: new Date().toLocaleTimeString()
        });
    }
</script>

</body>
</html>