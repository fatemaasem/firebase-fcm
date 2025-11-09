<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Firebase FCM Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body style="font-family: sans-serif; margin: 50px;">
<h2>🔔 Test FCM Notification</h2>

<button id="getToken">Get Device Token</button>
<p><strong>Device Token:</strong></p>
<textarea id="token" style="width: 100%; height: 80px;"></textarea>

<form id="sendForm" style="margin-top: 20px;">
    <input type="text" name="title" placeholder="Notification Title" required><br><br>
    <textarea name="body" placeholder="Notification Body" required></textarea><br><br>
    <button type="submit">Send Notification</button>
</form>

<script type="module">
    // Import Firebase scripts (v9+)
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.1/firebase-app.js";
    import { getMessaging, getToken } from "https://www.gstatic.com/firebasejs/10.12.1/firebase-messaging.js";

    // ✅ Firebase Config (من Firebase Console → Project Settings → SDK setup)
    const firebaseConfig = {
        apiKey: "AIzaSyDvD0R5r06XqM6USBTDF5QD6KJOVjF2kF8",
        authDomain: "test-fatima-26b98.firebaseapp.com",
        projectId: "test-fatima-26b98",
        storageBucket: "test-fatima-26b98.firebasestorage.app",
        messagingSenderId: "1077968398567",
        appId: "1:1077968398567:web:10ea6e261d6c1379851a42",
        measurementId: "G-89T31MEN18"
    };

    const app = initializeApp(firebaseConfig);
    const messaging = getMessaging(app);


    document.getElementById('getToken').addEventListener('click', () => {
        Notification.requestPermission().then(permission => {
            if (permission === 'granted') {
                getToken(messaging, { vapidKey: 'BMc1btg8NL8Qgc2tIw0_vL_uLHKPaSldGjJvo-TXUQ2h7ovWUwO7eE8MEd0W1pIIouVQXyed3XxTg6fAuYuAG2I' })
                    .then(currentToken => {
                        if (currentToken) {
                            document.getElementById('token').value = currentToken;
                            alert("Token generated!");
                        } else {
                            alert("No registration token available.");
                        }
                    })
                    .catch(err => console.error('Error retrieving token:', err));
            } else {
                alert('Permission denied!');
            }
        });
    });
    import { onMessage } from "https://www.gstatic.com/firebasejs/10.12.1/firebase-messaging.js";

    onMessage(messaging, (payload) => {
        console.log("Notification received:", payload);
        alert(`New notification: ${payload.notification.title} - ${payload.notification.body}`);
    });

    // إرسال الإشعار إلى السيرفر
    document.getElementById('sendForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = {
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            token: document.getElementById('token').value,
            title: e.target.title.value,
            body: e.target.body.value
        };

        const res = await fetch('{{ route("send.fcm") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });

        const data = await res.json();
        alert(data.message || 'Sent!');
    });
</script>
</body>
</html>
