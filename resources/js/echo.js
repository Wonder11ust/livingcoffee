import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Debug environment variables
console.log('Environment variables check:');
console.log('VITE_PUSHER_APP_KEY:', import.meta.env.VITE_PUSHER_APP_KEY);
console.log('VITE_PUSHER_APP_CLUSTER:', import.meta.env.VITE_PUSHER_APP_CLUSTER);
console.log('VITE_PUSHER_HOST:', import.meta.env.VITE_PUSHER_HOST);
console.log('VITE_PUSHER_PORT:', import.meta.env.VITE_PUSHER_PORT);

// Konfigurasi Echo
const echoConfig = {
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
};

// Jika menggunakan Pusher lokal (seperti Laravel Websockets)
if (import.meta.env.VITE_PUSHER_HOST) {
    echoConfig.wsHost = import.meta.env.VITE_PUSHER_HOST;
    echoConfig.wsPort = import.meta.env.VITE_PUSHER_PORT ?? 6001;
    echoConfig.wssPort = import.meta.env.VITE_PUSHER_PORT ?? 6001;
    echoConfig.disableStats = true;
    echoConfig.enabledTransports = ['ws', 'wss'];
}

console.log('Echo config:', echoConfig);

try {
    window.Echo = new Echo(echoConfig);
    console.log('✓ Echo initialized successfully!');
    
    // Test connection
    window.Echo.connector.pusher.connection.bind('connected', () => {
        console.log('✓ Pusher connected!');
    });
    
    window.Echo.connector.pusher.connection.bind('error', (err) => {
        console.error('✗ Pusher connection error:', err);
    });
    
} catch (error) {
    console.error('✗ Failed to initialize Echo:', error);
}