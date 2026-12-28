importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-auth.js');

firebase.initializeApp({
    apiKey: "AIzaSyALx7OPcbQo3g3WidlSGhi5QbuS3Q0QpPg",
    authDomain: "dar-alarous.firebaseapp.com",
    projectId: "dar-alarous",
    storageBucket: "dar-alarous.firebasestorage.app",
    messagingSenderId: "491243318292",
    appId: "1:491243318292:web:20568f4c828ced11ef0b01",
    measurementId: "G-N4HKWCG33V"
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function(payload) {
    return self.registration.showNotification(payload.data.title, {
        body: payload.data.body || '',
        icon: payload.data.icon || ''
    });
});