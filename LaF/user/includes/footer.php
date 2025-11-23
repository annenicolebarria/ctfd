<footer class="main-footer">
    <strong>Copyright &copy; <?php echo date('Y'); ?> <a href="<?php echo SITE_URL; ?>">PLMUN Lost and
            Found</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0.0
    </div>
</footer>
</div>

<!-- Floating Chatbot Widget -->
<style>
    @media (max-width: 768px) {
        #chatbot-widget #chatbot-toggle {
            width: 50px !important;
            height: 50px !important;
            font-size: 20px;
        }

        #chatbot-widget #chatbot-window {
            width: calc(100vw - 40px) !important;
            max-width: 350px !important;
            right: 10px !important;
            bottom: 70px !important;
        }

        #chatbot-messages-area {
            max-height: 250px !important;
        }
    }

    @media (max-width: 480px) {
        #chatbot-widget #chatbot-window {
            width: calc(100vw - 20px) !important;
            right: 10px !important;
            left: 10px !important;
            max-width: none !important;
        }

        #chatbot-messages-area {
            max-height: 200px !important;
        }
    }
</style>

<div id="chatbot-widget" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
    <!-- Chat Button -->
    <button id="chatbot-toggle" class="btn btn-primary btn-lg"
        style="border-radius: 50%; width: 60px; height: 60px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);">
        <i class="fas fa-comments fa-lg"></i>
    </button>

    <!-- Chat Window -->
    <div id="chatbot-window"
        style="display: none; position: fixed; bottom: 90px; right: 20px; width: 380px; max-height: 500px; background: white; border-radius: 10px; box-shadow: 0 5px 25px rgba(0,0,0,0.2);">
        <!-- Header -->
        <div class="bg-primary text-white"
            style="padding: 15px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h6 class="mb-0"><i class="fas fa-robot"></i> L&F Assistant</h6>
                <small style="opacity: 0.8;">Online</small>
            </div>
            <button id="chatbot-close" class="btn btn-sm text-white"
                style="background: transparent; border: none; font-size: 20px; padding: 0; line-height: 1;">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages-area"
            style="overflow-y: auto; padding: 15px; background: #f4f6f9; max-height: 350px;">
            <div class="direct-chat-messages-widget">
                <div class="direct-chat-msg">
                    <div class="direct-chat-infos clearfix">
                        <span class="direct-chat-name float-left">L&F Bot</span>
                        <span class="direct-chat-timestamp float-right"><?php echo date('H:i'); ?></span>
                    </div>
                    <img class="direct-chat-img"
                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Crect fill='%23007bff' width='40' height='40'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial' font-size='20'%3E🤖%3C/text%3E%3C/svg%3E"
                        alt="Bot">
                    <div class="direct-chat-text">
                        Hello! I'm here to help you. Ask me anything! 😊
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div style="padding: 10px; background: white; border-radius: 0 0 10px 10px; border-top: 1px solid #dee2e6;">
            <div class="input-group">
                <input type="text" id="chatbot-input-widget" class="form-control" placeholder="Type your question..."
                    style="border-radius: 20px 0 0 20px;">
                <div class="input-group-append">
                    <button class="btn btn-primary" id="chatbot-send-widget" type="button"
                        style="border-radius: 0 20px 20px 0;">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chatbot Modal -->
<div class="modal fade" id="chatbotModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="max-height: 80vh; display: flex; flex-direction: column;">
            <div class="modal-header bg-primary" style="flex-shrink: 0;">
                <h5 class="modal-title"><i class="fas fa-robot"></i> L&F Assistant</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body p-0"
                style="flex: 1; overflow-y: auto; background: #f4f6f9; padding: 15px !important;">
                <div class="direct-chat-messages">
                    <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                            <span class="direct-chat-name float-left">L&F Bot</span>
                            <span class="direct-chat-timestamp float-right"><?php echo date('H:i'); ?></span>
                        </div>
                        <img class="direct-chat-img"
                            src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Crect fill='%23007bff' width='40' height='40'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial' font-size='20'%3E🤖%3C/text%3E%3C/svg%3E"
                            alt="Bot">
                        <div class="direct-chat-text">
                            Hello! I'm here to help you with the Lost and Found system. You can ask me about:
                            <ul class="mt-2 mb-0">
                                <li>How to report a lost item</li>
                                <li>How to submit a found item</li>
                                <li>Understanding matches</li>
                                <li>Claiming procedures</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="flex-shrink: 0; padding: 10px;">
                <div class="input-group" style="width: 100%;">
                    <input type="text" id="chatbot-input" class="form-control" placeholder="Type your question..."
                        style="border-radius: 20px 0 0 20px;">
                    <div class="input-group-append">
                        <button class="btn btn-primary" id="chatbot-send" type="button"
                            style="border-radius: 0 20px 20px 0;">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    $(document).ready(function () {
        // Load notifications
        loadNotifications();

        // Floating chatbot widget
        $('#chatbot-toggle').click(function () {
            $('#chatbot-window').slideToggle(300);
        });

        $('#chatbot-close').click(function () {
            $('#chatbot-window').slideUp(300);
        });

        // Chatbot functionality for widget
        $('#chatbot-send-widget').click(function () {
            sendChatMessageWidget();
        });

        $('#chatbot-input-widget').keypress(function (e) {
            if (e.which === 13) {
                sendChatMessageWidget();
            }
        });

        // Chatbot functionality for modal (old)
        $('#chatbot-send').click(function () {
            sendChatMessage();
        });

        $('#chatbot-input').keypress(function (e) {
            if (e.which === 13) {
                sendChatMessage();
            }
        });

        function sendChatMessageWidget() {
            var message = $('#chatbot-input-widget').val().trim();
            if (message === '') return;

            var userInitials = '<?php echo getInitialsFromFullName($_SESSION["full_name"] ?? ""); ?>';
            var timestamp = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });

            // Add user message
            var userMsg = `
            <div class="direct-chat-msg right">
                <div class="direct-chat-infos clearfix">
                    <span class="direct-chat-name float-right">You</span>
                    <span class="direct-chat-timestamp float-left">${timestamp}</span>
                </div>
                <img class="direct-chat-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Crect fill='%2328a745' width='40' height='40'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial' font-size='16'%3E${userInitials}%3C/text%3E%3C/svg%3E" alt="User">
                <div class="direct-chat-text">${escapeHtml(message)}</div>
            </div>
        `;
            $('.direct-chat-messages-widget').append(userMsg);
            $('#chatbot-input-widget').val('');

            // Scroll to bottom
            var messagesArea = $('#chatbot-messages-area');
            messagesArea.scrollTop(messagesArea[0].scrollHeight);

            // Send to server
            $.ajax({
                url: '<?php echo SITE_URL; ?>api/chatbot.php',
                method: 'POST',
                dataType: 'json',
                data: { message: message },
                success: function (response) {
                    var timestamp = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
                    var botMsg = `
                    <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                            <span class="direct-chat-name float-left">L&F Bot</span>
                            <span class="direct-chat-timestamp float-right">${timestamp}</span>
                        </div>
                        <img class="direct-chat-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Crect fill='%23007bff' width='40' height='40'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial' font-size='20'%3E🤖%3C/text%3E%3C/svg%3E" alt="Bot">
                        <div class="direct-chat-text" style="white-space: pre-line;">${escapeHtml(response.answer)}</div>
                    </div>
                `;
                    $('.direct-chat-messages-widget').append(botMsg);
                    messagesArea.scrollTop(messagesArea[0].scrollHeight);
                },
                error: function () {
                    var timestamp = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
                    var errorMsg = `
                    <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                            <span class="direct-chat-name float-left">L&F Bot</span>
                            <span class="direct-chat-timestamp float-right">${timestamp}</span>
                        </div>
                        <img class="direct-chat-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Crect fill='%23007bff' width='40' height='40'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial' font-size='20'%3E🤖%3C/text%3E%3C/svg%3E" alt="Bot">
                        <div class="direct-chat-text">Sorry, I encountered an error. Please try again.</div>
                    </div>
                `;
                    $('.direct-chat-messages-widget').append(errorMsg);
                    messagesArea.scrollTop(messagesArea[0].scrollHeight);
                }
            });
        }

        function sendChatMessage() {
            var message = $('#chatbot-input').val().trim();
            if (message === '') return;

            var userInitials = '<?php echo getInitialsFromFullName($_SESSION["full_name"] ?? ""); ?>';
            var timestamp = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });

            // Add user message
            var userMsg = `
            <div class="direct-chat-msg right">
                <div class="direct-chat-infos clearfix">
                    <span class="direct-chat-name float-right">You</span>
                    <span class="direct-chat-timestamp float-left">${timestamp}</span>
                </div>
                <img class="direct-chat-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Crect fill='%2328a745' width='40' height='40'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial' font-size='16'%3E${userInitials}%3C/text%3E%3C/svg%3E" alt="User">
                <div class="direct-chat-text">${escapeHtml(message)}</div>
            </div>
        `;
            $('.direct-chat-messages').append(userMsg);
            $('#chatbot-input').val('');

            // Scroll to bottom
            var modalBody = $('.modal-body');
            modalBody.scrollTop(modalBody[0].scrollHeight);

            // Send to server
            $.ajax({
                url: '<?php echo SITE_URL; ?>api/chatbot.php',
                method: 'POST',
                dataType: 'json',
                data: { message: message },
                success: function (response) {
                    var timestamp = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
                    var botMsg = `
                    <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                            <span class="direct-chat-name float-left">L&F Bot</span>
                            <span class="direct-chat-timestamp float-right">${timestamp}</span>
                        </div>
                        <img class="direct-chat-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Crect fill='%23007bff' width='40' height='40'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial' font-size='20'%3E🤖%3C/text%3E%3C/svg%3E" alt="Bot">
                        <div class="direct-chat-text">${escapeHtml(response.answer)}</div>
                    </div>
                `;
                    $('.direct-chat-messages').append(botMsg);
                    var modalBody = $('.modal-body');
                    modalBody.scrollTop(modalBody[0].scrollHeight);
                },
                error: function () {
                    var timestamp = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
                    var errorMsg = `
                    <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                            <span class="direct-chat-name float-left">L&F Bot</span>
                            <span class="direct-chat-timestamp float-right">${timestamp}</span>
                        </div>
                        <img class="direct-chat-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Crect fill='%23007bff' width='40' height='40'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial' font-size='20'%3E🤖%3C/text%3E%3C/svg%3E" alt="Bot">
                        <div class="direct-chat-text">Sorry, I encountered an error. Please try again.</div>
                    </div>
                `;
                    $('.direct-chat-messages').append(errorMsg);
                    var modalBody = $('.modal-body');
                    modalBody.scrollTop(modalBody[0].scrollHeight);
                }
            });
        }

        function escapeHtml(text) {
            var map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function (m) { return map[m]; });
        }

        function loadNotifications() {
            $.ajax({
                url: '../api/notifications.php',
                method: 'GET',
                success: function (response) {
                    if (response.count > 0) {
                        $('#notification-count, #sidebar-match-count').text(response.count);
                        $('#notification-count').show();

                        var html = '';
                        response.notifications.forEach(function (notif) {
                            html += `
                            <a href="#" class="dropdown-item">
                                <i class="fas fa-${notif.icon} mr-2"></i> ${notif.title}
                                <span class="float-right text-muted text-sm">${notif.time}</span>
                            </a>
                            <div class="dropdown-divider"></div>
                        `;
                        });
                        html += '<a href="notifications.php" class="dropdown-item dropdown-footer">See All Notifications</a>';
                        $('#notification-list').html(html);
                    }
                }
            });
        }

        // Refresh notifications every 30 seconds
        setInterval(loadNotifications, 30000);
    });
</script>

</body>

</html>