import axios from 'axios';
// import Echo from 'laravel-echo';
// import Pusher from 'pusher-js';

// window.Pusher = Pusher;

// window.Echo = new Echo({
//      broadcaster: 'pusher',
//     key: import.meta.env.VITE_PUSHER_APP_KEY,
//     cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
//     forceTLS: true
// });
// console.log("VITE_PUSHER_APP_KEY:", import.meta.env.VITE_PUSHER_APP_KEY);
// console.log("Pusher object:", window.Pusher);
// console.log("Echo object:", window.Echo.connector.channels);
// console.log("cluster:",import.meta.env.VITE_PUSHER_APP_CLUSTER)

// console.log("Echo & Pusher loaded!");

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const token = document.head.querySelector('meta[name="csrf-token"]');

if(token){
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content
}else{
    console.log('token not found')
}

console.log("Axios configured");


/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
