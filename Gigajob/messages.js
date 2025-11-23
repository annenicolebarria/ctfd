document.addEventListener('DOMContentLoaded', function () {
    const settingsBtn = document.getElementById('settingsDropdownBtn');
    const dropdown = document.getElementById('settingsDropdown');
    const logoutBtn = document.getElementById('logoutBtn');

    if (settingsBtn && dropdown) {
        settingsBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });

        document.addEventListener('click', function (e) {
            if (!settingsBtn.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });
    }
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function (e) {
            e.preventDefault();
            window.location.href = 'index.html';
        });
    }
});
// Conversation data
const conversations = {
    'Starbucks Corporation': {
        logo: 'img/1.png',
        company: 'Starbucks Corporation',
        time: '12:46',
        preview: 'Hi John, I received your application about the Cashie...',
        messages: [
            { sender: 'received', text: 'Hi John, I received your application about the Cashier position.' },
            { sender: 'received', text: 'Can you come for an interview this Friday at 2 PM?' },
            { sender: 'sent', text: 'Hello! Yes, I can make it. Thank you!' },
            { sender: 'received', text: 'Great! See you then. Please bring a valid ID and your resume.' }
        ]
    },
    'Seattle\'s Best Coffee': {
        logo: 'img/4.png',
        company: 'Seattle\'s Best Coffee',
        time: '10:23',
        preview: 'Thank you for your interest in the Barista position...',
        messages: [
            { sender: 'received', text: 'Thank you for your interest in the Barista position at Seattle\'s Best Coffee.' },
            { sender: 'received', text: 'We would like to schedule a phone interview with you.' },
            { sender: 'sent', text: 'That sounds great! When would be a good time?' },
            { sender: 'received', text: 'How about Monday at 10 AM?' },
            { sender: 'sent', text: 'Perfect! I\'ll be available then.' }
        ]
    }
};

// Load applications from localStorage and add to conversations
function loadApplications() {
    const applications = JSON.parse(localStorage.getItem('applications') || '[]');

    applications.forEach(app => {
        // Use a unique key combining company and title
        const conversationKey = app.company;

        // Only add if not already in conversations
        if (!conversations[conversationKey]) {
            conversations[conversationKey] = {
                logo: app.logo,
                company: app.company,
                title: app.title,
                time: 'New',
                preview: 'Your application has been submitted.',
                messages: [
                    { sender: 'received', text: `Thank you for applying to the ${app.title} position.` },
                    { sender: 'received', text: 'We have received your application and will review it shortly.' }
                ]
            };
        }
    });
}

// Load applications on page load
loadApplications();

// Render message list
function renderMessageList() {
    const leftPanel = document.querySelector('.left-panel .messages-card');
    const title = leftPanel.querySelector('.messages-title');

    // Clear existing messages except title
    leftPanel.innerHTML = '';
    leftPanel.appendChild(title);

    // Add all conversations
    Object.values(conversations).forEach(conv => {
        const messageItem = document.createElement('div');
        messageItem.className = 'message-item';
        messageItem.innerHTML = `
            <img src="${conv.logo}" alt="${conv.company}" class="company-avatar">
            <div class="message-info">
                <h3 class="company-name">${conv.company}</h3>
                <p class="message-time">${conv.time}</p>
                <p class="message-preview">${conv.preview}</p>
            </div>
        `;
        leftPanel.appendChild(messageItem);

        // Add click listener
        messageItem.addEventListener('click', function () {
            loadConversation(conv.company);

            // Update active state
            document.querySelectorAll('.message-item').forEach(item => {
                item.classList.remove('active');
            });
            this.classList.add('active');
        });
    });

    // Set first conversation as active
    const firstItem = leftPanel.querySelector('.message-item');
    if (firstItem) {
        firstItem.classList.add('active');
    }
}

// Load conversation into chat panel
function loadConversation(companyName) {
    const conv = conversations[companyName];
    if (!conv) return;

    const chatHeader = document.querySelector('.chat-header h2');
    const chatMessages = document.querySelector('.chat-messages');

    // Show company name and job title if available
    if (conv.title) {
        chatHeader.textContent = `${conv.title} - ${conv.company}`;
    } else {
        chatHeader.textContent = conv.company;
    }

    chatMessages.innerHTML = '';

    conv.messages.forEach(msg => {
        const messageBubble = document.createElement('div');
        messageBubble.className = `message-bubble ${msg.sender}`;
        messageBubble.innerHTML = `<p>${msg.text}</p>`;
        chatMessages.appendChild(messageBubble);
    });

    chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Initialize page
renderMessageList();
renderApplicationsList();

// Load the conversation from the job that was just applied to, or the first one
const activeConversation = localStorage.getItem('activeConversation');
if (activeConversation && conversations[activeConversation]) {
    loadConversation(activeConversation);

    // Set the active state on the correct message item
    const messageItems = document.querySelectorAll('.message-item');
    messageItems.forEach(item => {
        const companyName = item.querySelector('.company-name').textContent;
        if (companyName === activeConversation) {
            item.classList.add('active');
        }
    });

    // Clear the stored active conversation
    localStorage.removeItem('activeConversation');
} else if (Object.keys(conversations).length > 0) {
    loadConversation(Object.keys(conversations)[0]);
}

// Render applications list in right panel
function renderApplicationsList() {
    const applications = JSON.parse(localStorage.getItem('applications') || '[]');
    const applicationsCard = document.querySelector('.applications-card');

    if (!applicationsCard) return;

    const title = applicationsCard.querySelector('.applications-title');

    // Clear existing applications except title
    applicationsCard.innerHTML = '';
    applicationsCard.appendChild(title);

    // Add all applications
    applications.forEach(app => {
        const appItem = document.createElement('div');
        appItem.className = 'application-item';
        appItem.innerHTML = `
            <h3 class="application-job">${app.title}</h3>
            <p class="application-status">Application sent</p>
        `;
        applicationsCard.appendChild(appItem);
    });
}

// Simple AI responses based on keywords
function getAIResponse(userMessage) {
    const msg = userMessage.toLowerCase();

    // Greetings
    if (msg.includes('hello') || msg.includes('hi') || msg.includes('good day')) {
        return 'Hello! Thank you for reaching out. How can I assist you today?';
    }

    // Interview related
    if (msg.includes('interview') || msg.includes('schedule')) {
        return 'Great! We would like to schedule an interview with you. Are you available this week?';
    }

    // Availability
    if (msg.includes('available') || msg.includes('yes') || msg.includes('okay') || msg.includes('sure')) {
        return 'Perfect! Our HR team will contact you within 24-48 hours to confirm the details. Please have your resume and valid ID ready.';
    }

    // Application status
    if (msg.includes('status') || msg.includes('application')) {
        return 'Your application is currently under review. We will get back to you within 3-5 business days.';
    }

    // Salary/compensation
    if (msg.includes('salary') || msg.includes('pay') || msg.includes('compensation')) {
        return 'The salary and benefits will be discussed during the interview. We offer competitive compensation packages.';
    }

    // Requirements
    if (msg.includes('requirements') || msg.includes('needed') || msg.includes('bring')) {
        return 'Please bring a valid ID, updated resume, and any relevant certificates or documents for the interview.';
    }

    // Thanking
    if (msg.includes('thank') || msg.includes('thanks')) {
        return 'You\'re welcome! Feel free to reach out if you have any other questions. Good luck!';
    }

    // Default response
    return 'Thank you for your message. Our HR team will review this and get back to you soon.';
}

// Handle send button
const sendButton = document.querySelector('.send-button');
const chatInput = document.querySelector('.chat-input');

if (sendButton && chatInput) {
    sendButton.addEventListener('click', function () {
        const message = chatInput.value.trim();
        if (message) {
            // Create new message bubble
            const messagesContainer = document.querySelector('.chat-messages');
            const messageBubble = document.createElement('div');
            messageBubble.className = 'message-bubble sent';
            messageBubble.innerHTML = `<p>${message}</p>`;
            messagesContainer.appendChild(messageBubble);

            // Clear input
            chatInput.value = '';

            // Scroll to bottom
            messagesContainer.scrollTop = messagesContainer.scrollHeight;

            // Generate AI response after a short delay
            setTimeout(() => {
                const aiResponse = getAIResponse(message);
                const aiMessageBubble = document.createElement('div');
                aiMessageBubble.className = 'message-bubble received';
                aiMessageBubble.innerHTML = `<p>${aiResponse}</p>`;
                messagesContainer.appendChild(aiMessageBubble);

                // Scroll to bottom again
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }, 1000);
        }
    });

    // Send on Enter key
    chatInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            sendButton.click();
        }
    });
}

// Handle settings button

