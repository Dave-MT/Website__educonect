<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Discussions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .main-content {
            margin-left: 280px;
            padding: 20px;
            overflow-x: auto;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 10px;
            }
        }
        .chat-container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        .chat-header {
            background-color: #f8f9fa;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        .chat-messages {
            height: 500px;
            overflow-y: auto;
            padding: 15px;
            background-color: #fff;
        }
        .message {
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 8px;
            max-width: 70%;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        .message-author {
            font-weight: bold;
        }
        .message-role {
            color: #666;
            font-style: italic;
        }
        .message-content {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .message-text {
            word-wrap: break-word;
            white-space: pre-wrap;
        }
        .message-time {
            font-size: 0.8em;
            color: #666;
            text-align: right;
        }
        .message.sent {
            background-color: #007bff;
            color: white;
            margin-left: auto;
        }
        .message.sent .message-time {
            color: rgba(255,255,255,0.8);
        }
        .message.received {
            background-color: #f1f1f1;
            margin-right: auto;
        }
        .chat-input {
            padding: 15px;
            background-color: #f8f9fa;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="container-fluid">
            <div class="chat-container">
                <div class="chat-header">
                    <h3>Class Discussions</h3>
                </div>
                <div class="chat-messages" id="chatMessages">
                    <!-- Messages will be loaded here -->
                </div>
                <div class="chat-input">
                    <div class="input-group">
                        <input type="text" id="messageInput" class="form-control" placeholder="Type your message...">
                        <button class="btn btn-primary" type="button" id="sendButton">Send</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Get user info from token
        const token = localStorage.getItem('token');
        let userId = null;
        let classId = null;

        try {
            const payload = JSON.parse(atob(token.split('.')[1]));
            userId = parseInt(payload.id);
            
            // Get class ID from API
            fetch(`../api/user.php?get_class_user_id=${userId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.status === 'success' && data.class) {
                        classId = data.class;
                        // Initial load
                        loadMessages();
                        // Refresh messages every 5 seconds
                        setInterval(loadMessages, 10000);
                    } else {
                        throw new Error('Invalid class ID received from API');
                    }
                })
                .catch(error => {
                    console.error('Error getting class ID:', error);
                    alert('Failed to get class information. Please try again.');
                    window.location.href = 'login.html';
                });
        } catch (error) {
            console.error('Error parsing token:', error);
            alert('Failed to get user information. Please log in again.');
            window.location.href = 'login.html';
        }

        // Load messages
        function loadMessages() {
            if (!classId) {
                return;
            }

            fetch(`../api/discussion.php/${classId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('API Response:', data);
                    
                    if (!data || !data.data || !Array.isArray(data.data)) {
                        console.error('Invalid data structure:', data);
                        return;
                    }

                    const messagesContainer = document.getElementById('chatMessages');
                    messagesContainer.innerHTML = '';

                    if (data.data.length === 0) {
                        messagesContainer.innerHTML = '<div class="text-center text-muted">No discussions found for this class</div>';
                        return;
                    }

                    data.data.forEach(message => {
                        const messageDiv = document.createElement('div');
                        messageDiv.className = `message ${message.user_id === userId ? 'sent' : 'received'}`;
                        messageDiv.innerHTML = `
                            <div class="message-header">
                                <div class="message-author">${message.first_name || 'Unknown'} ${message.last_name || ''}</div>
                                <div class="message-role">${message.role || 'User'}</div>
                            </div>
                            <div class="message-content">
                                <div class="message-text">${message.message}</div>
                                <div class="message-time">${message.created_at ? new Date(message.created_at).toLocaleString() : 'Unknown time'}</div>
                            </div>
                        `;
                        messagesContainer.appendChild(messageDiv);
                    });

                    // Scroll to bottom
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                });
        }

        // Send message
        document.getElementById('sendButton').addEventListener('click', () => {
            const messageInput = document.getElementById('messageInput');
            const message = messageInput.value.trim();

            if (message && classId && userId) {
                if (!token) {
                    alert('Authentication required. Please log in again.');
                    window.location.href = 'login.html';
                    return;
                }

                fetch('../api/discussion.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        class_id: classId,
                        user_id: userId,
                        message: message
                    })
                })
                .then(async response => {
                    if (response.status === 401) {
                        alert('Session expired. Please log in again.');
                        window.location.href = 'login.html';
                        return;
                    }
                    
                    const data = await response.json();
                    console.log('API Response:', data);
                    
                    if (data.status === 'success') {
                        messageInput.value = '';
                        loadMessages();
                    } else {
                        console.error('API Error Details:', {
                            status: response.status,
                            statusText: response.statusText,
                            response: data
                        });
                        alert('Failed to send message: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error Details:', {
                        name: error.name,
                        message: error.message,
                        stack: error.stack
                    });
                    
                    // If the message was created despite the error, clear input and reload
                    messageInput.value = '';
                    loadMessages();
                });
            }
        });
    </script>
</body>
</html>
