<!-- Create resources/views/test.blade.php -->
@extends('layout.main')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>WebSocket Notification Test</h4>
                </div>
                <div class="card-body text-center">
                    <button id="testBtn" class="btn btn-primary">Send Test Notification</button>
                    <p class="mt-3 text-muted">Click the button to send a test notification. Open multiple browser tabs to see real-time updates!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('testBtn').addEventListener('click', function() {
    fetch('/test-notification')
        .then(response => response.json())
        .then(data => {
            console.log('Response:', data);
            alert('Notification sent! Check other browser tabs.');
        })
        .catch(error => {
            console.error('Error:', error);
        });
});
</script>
@endsection