<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();
$pageTitle = 'Matches';

// Use direct SQL query for matches
$userId = $_SESSION['user_id'];
$sql = "SELECT m.*, 
            l.item_name as lost_name, l.image_path as lost_image, l.user_id as lost_user_id,
            f.item_name as found_name, f.image_path as found_image, f.user_id as found_user_id,
            u1.first_name as lost_first, u1.last_name as lost_last,
            u2.first_name as found_first, u2.last_name as found_last
        FROM matches m
        INNER JOIN lost_items l ON m.lost_item_id = l.item_id
        INNER JOIN found_items f ON m.found_item_id = f.item_id
        INNER JOIN users u1 ON l.user_id = u1.user_id
        INNER JOIN users u2 ON f.user_id = u2.user_id
        WHERE l.user_id = $userId OR f.user_id = $userId
        ORDER BY m.matched_at DESC";
$matches = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-link"></i> My Matches</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Matches</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <?php if (empty($matches)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No matches found yet. Keep checking back!
                </div>
            <?php else: ?>
                <?php foreach ($matches as $match): ?>
                    <?php
                    $isLostOwner = ($match['lost_user_id'] == $_SESSION['user_id']);
                    $isFoundOwner = ($match['found_user_id'] == $_SESSION['user_id']);
                    $pingedByLost = !empty($match['pinged_by_lost']);
                    $pingedByFound = !empty($match['pinged_by_found']);
                    $canChat = $pingedByLost && $pingedByFound;
                    ?>
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">
                                    Match Found!
                                    <?php
                                    $status = $match['status'];
                                    $badge = '';
                                    if ($status == 'completed') {
                                        $badge = '<span class="badge badge-primary" style="background-color:#007bff;">Completed</span>';
                                    } elseif ($status == 'matched') {
                                        $badge = '<span class="badge" style="background-color:#ffe066;color:#333;">Matched</span>';
                                    } elseif ($status == 'pending') {
                                        $badge = '<span class="badge" style="background-color:#fd7e14;color:#fff;">Pending</span>';
                                    } elseif ($status == 'claimed') {
                                        $badge = '<span class="badge badge-success">Claimed</span>';
                                    } elseif ($status == 'approved') {
                                        $badge = '<span class="badge badge-primary">Approved</span>';
                                    } elseif ($status == 'rejected') {
                                        $badge = '<span class="badge badge-danger">Rejected</span>';
                                    } else {
                                        $badge = '<span class="badge badge-secondary">' . htmlspecialchars(ucfirst($status)) . '</span>';
                                    }
                                    echo $badge;
                                    ?>
                                </h5>
                            </div>
                            <div class="ml-auto d-flex align-items-center gap-2">
                                <!-- Ping Button/Status (moved here) -->
                                <div>
                                <?php if (!$canChat): ?>
                                    <?php if (($isLostOwner && !$pingedByLost) || ($isFoundOwner && !$pingedByFound)): ?>
                                        <button class="btn btn-warning btn-sm ping-btn" data-match-id="<?php echo $match['match_id']; ?>" data-role="<?php echo $isLostOwner ? 'lost' : 'found'; ?>">
                                            <i class="fas fa-bell"></i> Ping
                                        </button>
                                    <?php endif; ?>
                                    <?php if (($isLostOwner && $pingedByLost) || ($isFoundOwner && $pingedByFound)): ?>
                                        <span class="badge badge-info">Ping sent. Waiting for other user.</span>
                                    <?php endif; ?>
                                    <?php if (($isLostOwner && $pingedByFound) || ($isFoundOwner && $pingedByLost)): ?>
                                        <span class="badge badge-success">You have been pinged!</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if ($canChat && $match['status'] !== 'completed'): ?>
                                    <span class="badge badge-success">Mutual ping! You can now chat.</span>
                                <?php endif; ?>
                                </div>
                                <?php if ($match['status'] === 'pending' && $canChat): ?>
                                    <button class="btn btn-success btn-sm complete-btn ml-2" data-match-id="<?php echo $match['match_id']; ?>">
                                        <i class="fas fa-check"></i> Complete
                                    </button>
                                <?php endif; ?>
                                <?php if ($match['status'] === 'completed'): ?>
                                    <button class="btn btn-danger btn-sm delete-btn ml-2" data-match-id="<?php echo $match['match_id']; ?>">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-5 pr-md-5 d-flex flex-column align-items-center justify-content-center text-center" style="border-right:1px solid #eee; min-height: 170px;">
                                    <h6 class="text-danger"><i class="fas fa-search"></i> Lost Item</h6>
                                    <div class="d-flex flex-column align-items-center">
                                        <?php if ($match['lost_image']): ?>
                                            <img src="<?php echo SITE_URL . $match['lost_image']; ?>"
                                                style="width: 100px; height: 100px; object-fit: cover;" class="mb-2">
                                        <?php endif; ?>
                                        <div>
                                            <strong><?php echo htmlspecialchars($match['lost_name']); ?></strong><br>
                                            <small>Reported by:
                                                <?php echo htmlspecialchars($match['lost_first'] . ' ' . $match['lost_last']); ?></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 text-center px-md-4">
                                    <i class="fas fa-exchange-alt fa-3x text-success"></i>
                                    <br><br>
                                    <div class="progress">
                                        <?php $similarity = isset($match['match_score']) ? round($match['match_score']) : 0; ?>
                                        <div class="progress-bar bg-success" style="width: <?php echo $similarity; ?>%">
                                            <?php echo $similarity; ?>%
                                        </div>
                                    </div>
                                    <small class="text-muted">Match Score</small>
                                </div>
                                <div class="col-md-5 pl-md-5 d-flex flex-column align-items-center justify-content-center text-center" style="border-left:1px solid #eee; min-height: 170px;">
                                    <h6 class="text-success"><i class="fas fa-hand-holding"></i> Found Item</h6>
                                    <div class="d-flex flex-column align-items-center">
                                        <?php if ($match['found_image']): ?>
                                            <img src="<?php echo SITE_URL . $match['found_image']; ?>"
                                                style="width: 100px; height: 100px; object-fit: cover;" class="mb-2">
                                        <?php endif; ?>
                                        <div>
                                            <strong><?php echo htmlspecialchars($match['found_name']); ?></strong><br>
                                            <small>Found by:
                                                <?php echo htmlspecialchars($match['found_first'] . ' ' . $match['found_last']); ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <!-- Ping Button/Status moved to header -->
                            <!-- Chat UI -->
                            <?php if ($canChat && $match['status'] !== 'completed'): ?>
                            <div class="mb-2">
                                <button class="btn btn-dark btn-xs toggle-chat-btn mb-1 px-2 py-0" style="font-size:11px;line-height:1.2;" data-match-id="<?php echo $match['match_id']; ?>">
                                    <span class="toggle-chat-label">Hide</span> Chat
                                </button>
                                <div class="card card-outline card-primary chat-card" id="chat-card-<?php echo $match['match_id']; ?>">
                                    <div class="card-header p-2"><strong>Chat</strong></div>
                                    <div class="card-body p-2" id="chat-box-<?php echo $match['match_id']; ?>" style="height:150px;overflow-y:auto;background:#f8f9fa;"></div>
                                    <div class="card-footer p-2">
                                        <form class="chat-form" data-match-id="<?php echo $match['match_id']; ?>">
                                            <div class="input-group">
                                                <input type="text" class="form-control chat-input" placeholder="Type a message..." required>
                                                <div class="input-group-append">
                                                    <button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer text-muted">
                            <i class="fas fa-clock"></i> Matched on
                            <?php echo date('F d, Y \a\t g:i A', strtotime($match['matched_at'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>
<!-- Complete Confirmation Modal -->
<div class="modal fade" id="completeModal" tabindex="-1" role="dialog" aria-labelledby="completeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="completeModalLabel">Complete Conversation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure this conversation is done?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="confirmCompleteBtn">Yes, mark as completed</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Delete Match</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this completed match?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, delete</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
$(function() {
    // Delete button logic with modal
    var deleteMatchId = null;
    $('.delete-btn').click(function() {
        deleteMatchId = $(this).data('match-id');
        $('#deleteModal').modal('show');
    });
    $('#confirmDeleteBtn').click(function() {
        if (!deleteMatchId) return;
        $.post('delete-match.php', { match_id: deleteMatchId }, function(res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.msg || 'Failed to delete match.');
            }
        }, 'json');
        $('#deleteModal').modal('hide');
    });
    // Hide/Unhide chat
    $('.toggle-chat-btn').click(function() {
        var matchId = $(this).data('match-id');
        var card = $('#chat-card-' + matchId);
        var label = $(this).find('.toggle-chat-label');
        card.toggle();
        if (card.is(':visible')) {
            label.text('Hide');
        } else {
            label.text('Unhide');
        }
    });
    $('.ping-btn').click(function() {
        var btn = $(this);
        var matchId = btn.data('match-id');
        var role = btn.data('role');
        btn.prop('disabled', true);
        $.post('ping-match.php', { match_id: matchId, role: role }, function(res) {
            location.reload();
        }).fail(function() {
            alert('Ping failed.');
            btn.prop('disabled', false);
        });
    });

    // Complete button logic
    var completeMatchId = null;
    $('.complete-btn').click(function() {
        completeMatchId = $(this).data('match-id');
        $('#completeModal').modal('show');
    });
    $('#confirmCompleteBtn').click(function() {
        if (!completeMatchId) return;
        $.post('update-match-status.php', { match_id: completeMatchId, status: 'completed' }, function(res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.msg || 'Failed to update status.');
            }
        }, 'json');
        $('#completeModal').modal('hide');
    });
    // Chat form handler (AJAX)
    $('.chat-form').submit(function(e) {
        e.preventDefault();
        var matchId = $(this).data('match-id');
        var input = $(this).find('.chat-input');
        var msg = input.val();
        var box = $('#chat-box-' + matchId);
        if (!msg.trim()) return;
        $.post('chat-message.php', { action: 'send', match_id: matchId, message: msg }, function(res) {
            if (res.success) {
                input.val('');
                fetchChat(matchId);
            }
        }, 'json');
    });

    function fetchChat(matchId) {
        var box = $('#chat-box-' + matchId);
        var myId = <?php echo json_encode($_SESSION['user_id']); ?>;
        $.post('chat-message.php', { action: 'fetch', match_id: matchId }, function(res) {
            if (res.messages) {
                box.html('');
                res.messages.forEach(function(m) {
                    var isMe = m.user_id == myId;
                    var who = isMe ? '' : '<b>' + m.first_name + ' ' + m.last_name + ':</b> ';
                    var msg = $('<div>').text(m.message).html();
                    var align = isMe ? 'text-right' : 'text-left';
                    var bubble = isMe ? 'bg-primary text-white ml-auto' : 'bg-success text-white mr-auto';
                    box.append('<div class="d-flex mb-1 ' + align + '"><div class="p-2 rounded ' + bubble + '" style="max-width:70%;word-break:break-word;">' + who + msg + '<div class="small text-light mt-1" style="font-size:10px">' + m.sent_at + '</div></div></div>');
                });
                box.scrollTop(box[0].scrollHeight);
            }
        }, 'json');
    }

    // Poll chat every 3s for each chat box
    <?php foreach ($matches as $match):
        $isLostOwner = ($match['lost_user_id'] == $_SESSION['user_id']);
        $isFoundOwner = ($match['found_user_id'] == $_SESSION['user_id']);
        $pingedByLost = !empty($match['pinged_by_lost']);
        $pingedByFound = !empty($match['pinged_by_found']);
        $canChat = $pingedByLost && $pingedByFound;
        if ($canChat): ?>
        fetchChat(<?php echo $match['match_id']; ?>);
        setInterval(function() { fetchChat(<?php echo $match['match_id']; ?>); }, 3000);
    <?php endif; endforeach; ?>
});
</script>