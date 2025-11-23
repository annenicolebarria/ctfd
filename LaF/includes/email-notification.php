<?php
/**
 * Email Notification System
 * PLMUN Lost and Found Platform
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Send email using PHP mail function
 * For production, integrate PHPMailer for better reliability
 */
function sendEmail($to, $subject, $body, $isHTML = true)
{
    $headers = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
    $headers .= "Reply-To: " . ADMIN_EMAIL . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

    if ($isHTML) {
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    }

    return mail($to, $subject, $body, $headers);
}

/**
 * Get email template
 */
function getEmailTemplate($content)
{
    return '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
            .content { background: #f8f9fa; padding: 30px; }
            .button { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            .footer { background: #333; color: white; padding: 20px; text-align: center; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>PLMUN Lost and Found</h1>
                <p>Intelligent Item Recovery System</p>
            </div>
            <div class="content">
                ' . $content . '
            </div>
            <div class="footer">
                <p><strong>Pamantasan ng Lungsod ng Muntinlupa</strong></p>
                <p>University Road, Poblacion, Muntinlupa City</p>
                <p>College of Information Technology and Computer Studies</p>
                <p>&copy; ' . date('Y') . ' PLMUN. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ';
}

/**
 * Send lost item confirmation email
 */
function sendLostItemConfirmation($email, $itemName, $itemId)
{
    $subject = "Lost Item Report Confirmed - " . $itemName;

    $content = '
        <h2>Lost Item Report Confirmed</h2>
        <p>Your lost item report has been successfully submitted to our system.</p>
        
        <div style="background: white; padding: 20px; border-left: 4px solid #667eea; margin: 20px 0;">
            <h3>Item Details</h3>
            <p><strong>Item:</strong> ' . htmlspecialchars($itemName) . '</p>
            <p><strong>Report ID:</strong> #' . $itemId . '</p>
            <p><strong>Status:</strong> Searching for matches...</p>
        </div>
        
        <p><strong>What happens next?</strong></p>
        <ul>
            <li>Our AI system is actively searching for matching found items</li>
            <li>You will receive instant email alerts if potential matches are found</li>
            <li>Check your dashboard regularly for updates</li>
            <li>Once a match is confirmed, we will provide claim instructions</li>
        </ul>
        
        <a href="' . SITE_URL . 'user/dashboard.php" class="button">View Dashboard</a>
        
        <p style="margin-top: 30px; color: #666; font-size: 14px;">
            <em>Tip: The more details and photos you provide, the better our matching accuracy!</em>
        </p>
    ';

    $body = getEmailTemplate($content);
    return sendEmail($email, $subject, $body);
}

/**
 * Send found item confirmation email
 */
function sendFoundItemConfirmation($email, $itemName, $itemId)
{
    $subject = "Found Item Submission Confirmed - " . $itemName;

    $content = '
        <h2>Found Item Submission Confirmed</h2>
        <p>Thank you for submitting a found item! Your contribution helps reunite owners with their belongings.</p>
        
        <div style="background: white; padding: 20px; border-left: 4px solid #28a745; margin: 20px 0;">
            <h3>Item Details</h3>
            <p><strong>Item:</strong> ' . htmlspecialchars($itemName) . '</p>
            <p><strong>Submission ID:</strong> #' . $itemId . '</p>
            <p><strong>Status:</strong> Searching for matches...</p>
        </div>
        
        <p><strong>What happens next?</strong></p>
        <ul>
            <li>Our AI system is matching your found item with lost item reports</li>
            <li>You will be notified if a potential owner is identified</li>
            <li>The item can be claimed at the Security Office with proper verification</li>
        </ul>
        
        <a href="' . SITE_URL . 'user/dashboard.php" class="button">View Dashboard</a>
        
        <p style="margin-top: 30px; color: #666; font-size: 14px;">
            <em>Thank you for being an honest and responsible member of the PLMUN community!</em>
        </p>
    ';

    $body = getEmailTemplate($content);
    return sendEmail($email, $subject, $body);
}

/**
 * Send match found email
 */
function sendMatchFoundEmail($email, $firstName, $itemName)
{
    $subject = "🎉 Potential Match Found for Your Item!";

    $content = '
        <h2>Great News, ' . htmlspecialchars($firstName) . '!</h2>
        <p style="font-size: 18px; color: #28a745;">
            <strong>We found a potential match for your item!</strong>
        </p>
        
        <div style="background: white; padding: 20px; border-left: 4px solid #ffc107; margin: 20px 0;">
            <h3>Item: ' . htmlspecialchars($itemName) . '</h3>
            <p>Our AI matching system has identified a potential match for your lost item.</p>
        </div>
        
        <p><strong>Next Steps:</strong></p>
        <ol>
            <li>Login to your dashboard to view the match details</li>
            <li>Review the photos and description carefully</li>
            <li>Confirm if this is your item</li>
            <li>Follow the claim instructions provided</li>
        </ol>
        
        <a href="' . SITE_URL . 'user/matches.php" class="button">View Match Details</a>
        
        <p style="margin-top: 30px; background: #fff3cd; padding: 15px; border-radius: 5px;">
            ⚠️ <strong>Important:</strong> Please verify the match as soon as possible. 
            You will need to provide proof of ownership when claiming your item.
        </p>
    ';

    $body = getEmailTemplate($content);
    return sendEmail($email, $subject, $body);
}

/**
 * Send match approved email
 */
function sendMatchApprovedEmail($email, $firstName, $itemName)
{
    $subject = "✅ Match Approved - Ready to Claim Your Item!";

    $content = '
        <h2>Excellent News, ' . htmlspecialchars($firstName) . '!</h2>
        <p style="font-size: 18px; color: #28a745;">
            <strong>Your item match has been approved!</strong>
        </p>
        
        <div style="background: white; padding: 20px; border-left: 4px solid #28a745; margin: 20px 0;">
            <h3>Item: ' . htmlspecialchars($itemName) . '</h3>
            <p>The admin has verified and approved your match. You can now claim your item!</p>
        </div>
        
        <p><strong>Claim Instructions:</strong></p>
        <ol>
            <li>Visit the Security Office during office hours (8 AM - 5 PM)</li>
            <li>Bring a valid ID for verification</li>
            <li>Mention your item name and report ID</li>
            <li>Provide proof of ownership if requested</li>
            <li>Sign the claim form</li>
        </ol>
        
        <div style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h4>Security Office Location:</h4>
            <p>Main Building, Ground Floor<br>
            University Road, Poblacion, Muntinlupa City</p>
        </div>
        
        <a href="' . SITE_URL . 'user/matches.php" class="button">View Details</a>
    ';

    $body = getEmailTemplate($content);
    return sendEmail($email, $subject, $body);
}

/**
 * Send item claimed confirmation
 */
function sendItemClaimedEmail($email, $firstName, $itemName)
{
    $subject = "Item Successfully Claimed - " . $itemName;

    $content = '
        <h2>Congratulations, ' . htmlspecialchars($firstName) . '!</h2>
        <p style="font-size: 18px; color: #28a745;">
            <strong>Your item has been successfully claimed!</strong>
        </p>
        
        <div style="background: white; padding: 20px; border-left: 4px solid #28a745; margin: 20px 0;">
            <h3>Item: ' . htmlspecialchars($itemName) . '</h3>
            <p>This case has been closed. Thank you for using the PLMUN Lost and Found system.</p>
        </div>
        
        <p><strong>We hope this experience was helpful!</strong></p>
        <p>Your feedback helps us improve our service.</p>
        
        <a href="' . SITE_URL . 'user/dashboard.php" class="button">Return to Dashboard</a>
        
        <p style="margin-top: 30px; background: #e8f5e9; padding: 15px; border-radius: 5px;">
            💚 <strong>Thank you for using our intelligent lost and found system!</strong><br>
            Together, we make PLMUN a better community.
        </p>
    ';

    $body = getEmailTemplate($content);
    return sendEmail($email, $subject, $body);
}
?>