<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../../login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>WebRTC Video Chat</title>
  <style>
    video { width: 45%; margin: 10px; border-radius: 12px; }
    body { font-family: sans-serif; text-align: center; padding: 20px; }
  </style>
</head>
<body>
  <h2>WebRTC Video Chat</h2>
  
 <video id="localVideo" autoplay playsinline muted></video>
<video id="remoteVideo" autoplay playsinline></video>

<script>
const room = new URLSearchParams(window.location.search).get('room') || 'default';
const SIGNALING_URL = 'signaling.php';
const pc = new RTCPeerConnection({ iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] });
const localVideo = document.getElementById('localVideo');
const remoteVideo = document.getElementById('remoteVideo');

// Get Media
navigator.mediaDevices.getUserMedia({ video: true, audio: true }).then(stream => {
    localVideo.srcObject = stream;
    stream.getTracks().forEach(track => pc.addTrack(track, stream));
}).catch(console.error);

// Show Remote Stream
pc.ontrack = (e) => {
    remoteVideo.srcObject = e.streams[0];
};

// Send ICE
pc.onicecandidate = (e) => {
    if (e.candidate) sendSignal({ type: 'candidate', candidate: e.candidate });
};

// Poll signaling
async function poll() {
    const res = await fetch(SIGNALING_URL + '?room=' + room);
    const { data } = await res.json();
    if (!data) return setTimeout(poll, 1000);

    if (data.type === 'offer' && !pc.currentRemoteDescription) {
        await pc.setRemoteDescription(new RTCSessionDescription(data));
        const answer = await pc.createAnswer();
        await pc.setLocalDescription(answer);
        sendSignal(pc.localDescription);
    }

    if (data.type === 'answer' && !pc.currentRemoteDescription) {
        await pc.setRemoteDescription(new RTCSessionDescription(data));
    }

    if (data.type === 'candidate') {
        try {
            await pc.addIceCandidate(new RTCIceCandidate(data.candidate));
        } catch (e) { console.error('ICE add error', e); }
    }

    setTimeout(poll, 1000);
}
poll();

// Decide who creates offer
if (confirm("Are you the caller?")) {
    pc.createOffer()
        .then(o => pc.setLocalDescription(o))
        .then(() => sendSignal(pc.localDescription));
}

// Send to PHP
function sendSignal(data) {
    fetch(SIGNALING_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ room, data })
    });
}
</script>

</body>
</html>
