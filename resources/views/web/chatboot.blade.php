<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>IVARA Chatbot</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body { margin: 0; font-family: Arial, sans-serif; }

    .chat-button {
      position: fixed; bottom: 70px; right: 20px;
      background-color: #ffc107; color: black; border: none;
      border-radius: 50%; width: 60px; height: 60px;
      cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      display: flex; align-items: center; justify-content: center;
      font-size: 24px; z-index: 9999; animation: pulse 2s infinite;
      transition: transform 0.3s ease;
    }
    .chat-button:hover { transform: scale(1.1); }
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(255,193,7,0.7); }
      70% { box-shadow: 0 0 0 15px rgba(255,193,7,0); }
      100% { box-shadow: 0 0 0 0 rgba(255,193,7,0); }
    }

    .chat-window {
      position: fixed; bottom: 90px; right: 20px; width: 300px; max-height: 400px;
      background-color: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      display: none; flex-direction: column; overflow: hidden; z-index: 9999;
    }
    .chat-header { background-color: #071839; color: white; padding: 12px; font-weight: bold; display: flex; justify-content: space-between; align-items: center; }
    .chat-messages { padding: 10px; flex: 1; overflow-y: auto; background: #f5f5f5; }
    .message { margin-bottom: 10px; padding: 8px 10px; border-radius: 12px; max-width: 80%; font-size: 14px; }
    .user { background-color: #374b61ff; align-self: flex-end; color: white; }
    .bot { background-color: #4d3d3dff; align-self: flex-start; color: white; }
    .chat-input { display: flex; border-top: 1px solid #ddd; }
    .chat-input input { flex: 1; padding: 10px; border: none; outline: none; font-size: 14px; }
    .chat-input button { background-color: #071839; color: white; border: none; padding: 0 16px; cursor: pointer; }
    @media (max-width: 500px) { .chat-window { width: 90%; right: 5%; bottom: 80px; } }
  </style>
</head>
<body>

<button class="chat-button" id="chatToggle">💬</button>

<div class="chat-window" id="chatWindow">
  <div class="chat-header">
    Need help?
    <span style="cursor:pointer;" id="chatClose">✖</span>
  </div>
  <div class="chat-messages" id="chatMessages">
    <div class="message bot">Hi there 👋<br>How can I help you today?</div>
  </div>
  <div class="chat-input">
    <input type="text" id="userInput" placeholder="Type your message..." />
    <button id="sendBtn">➤</button>
  </div>
</div>

<script>
const chatToggle = document.getElementById('chatToggle');
const chatWindow = document.getElementById('chatWindow');
const chatClose = document.getElementById('chatClose');
const sendBtn = document.getElementById('sendBtn');
const userInput = document.getElementById('userInput');
const chatMessages = document.getElementById('chatMessages');

chatToggle.addEventListener('click', () => {
  chatWindow.style.display = 'flex';
  chatToggle.style.display = 'none';
});

chatClose.addEventListener('click', () => {
  chatWindow.style.display = 'none';
  chatToggle.style.display = 'flex';
});

sendBtn.addEventListener('click', handleUserMessage);
userInput.addEventListener('keypress', e => { if (e.key === 'Enter') handleUserMessage(); });

// Predefined conversation responses
const botResponses = [
  "Thank you for reaching out! Could you tell me which service you are interested in?",
  "Great! Can you describe your specific requirements?",
  "I see. Our platform can help make all things easy and efficiently.",
  "We provide guidance and step-by-step instructions for your tasks.",
  "Do you need assistance with troubleshooting or optimization?"
];
let conversationStep = 0;
let conversationOver = false;

function handleUserMessage() {
  const msg = userInput.value.trim();
  if (!msg || conversationOver) return;

  appendMessage(msg, 'user');
  userInput.value = '';

  // Send user message to backend
  fetch('/chat/send', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ message: msg })
  })
  .then(res => res.json())
  .then(data => {
    let reply = botResponses[conversationStep] || null;
    if(reply){
      appendMessage(reply, 'bot');
      conversationStep++;
    } 
    // After 5 responses, give contact info
    if(conversationStep >= botResponses.length && !conversationOver){
      setTimeout(() => {
        const contactInfo = "For further information, please call +250788446936 or email info@ivara.rw";
        appendMessage(contactInfo, 'bot');
        conversationOver = true;
      }, 600);
    }
  })
  .catch(err => {
    console.error(err);
    appendMessage("Sorry, something went wrong.", 'bot');
  });
}

function appendMessage(text, sender) {
  const msg = document.createElement('div');
  msg.className = `message ${sender}`;
  msg.textContent = text;
  chatMessages.appendChild(msg);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}
</script>

</body>
</html>
