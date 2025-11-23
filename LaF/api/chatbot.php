<?php
/**
 * Conversational AI Chatbot API
 * PLMUN Lost and Found Platform
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['message'])) {
    echo json_encode(['error' => 'Invalid request']);
    exit();
}

$userMessage = trim($_POST['message']);
$messageLower = strtolower($userMessage);

// Get user info for personalization
$userName = explode(' ', $_SESSION['full_name'])[0];

// Conversational AI responses
$responses = [
    // Greetings
    '/^(hi|hello|hey|good morning|good afternoon|good evening)/i' => [
        "Hi $userName! 👋 I'm here to help you with the Lost and Found system. What can I assist you with today?",
        "Hello $userName! How can I help you today? Feel free to ask me anything about lost or found items.",
        "Hey there $userName! 😊 What would you like to know about the Lost and Found system?"
    ],

    // Thanks
    '/(thank|thanks|salamat)/i' => [
        "You're welcome, $userName! Happy to help! 😊",
        "No problem at all! Feel free to ask if you need anything else.",
        "Glad I could help! Let me know if you have more questions."
    ],

    // Report Lost Item
    '/(lost|nawala|lose|wala na)/i' => [
        "Oh no! I'm sorry you lost something, $userName. 😔\n\nTo report it:\n1. Click 'Report Lost Item' in the sidebar\n2. Fill in the item details (name, category, description)\n3. Add the location and date when you lost it\n4. Upload a photo if you have one\n\nOur AI will automatically search for matches and notify you via email! 📧",
        "I understand how frustrating it is to lose something. Let me help you report it!\n\n📝 Steps:\n• Go to 'Report Lost Item'\n• Describe your item in detail\n• Mention where & when you lost it\n• Add a clear photo (helps with matching)\n\nWe'll search our database immediately and alert you if we find a match!"
    ],

    // Submit Found Item
    '/(found|nakita|nahanap|may nakita)/i' => [
        "That's great that you want to help! 🌟\n\nTo submit a found item:\n1. Click 'Submit Found Item' in the sidebar\n2. Describe what you found\n3. Tell us where and when you found it\n4. Upload a photo\n\nWe'll match it with lost items and notify the owner. Thank you for being honest! 🙏",
        "Thank you for your honesty, $userName! 💚\n\nHere's how to submit:\n• Click 'Submit Found Item'\n• Provide item details\n• Location & date found\n• Upload a clear photo\n\nOur system will find the owner automatically!"
    ],

    // Matches
    '/(match|matches|may match|nakita ko)/i' => [
        "Great question! 🔍\n\nMatches work like this:\n• Our AI compares lost and found items\n• You'll see a similarity score (0-100%)\n• Check 'My Matches' to view them\n• Higher scores mean better matches\n\nYou can approve or reject each match. If approved, contact details are shared!",
        "Let me explain matching:\n\n1️⃣ AI analyzes descriptions & photos\n2️⃣ Finds similar items automatically\n3️⃣ Shows you potential matches with scores\n4️⃣ You decide if it's yours\n\nCheck the 'Matches' section to see if your item has been found!"
    ],

    // How to claim
    '/(claim|kukunin|paano kunin|get)/i' => [
        "To claim your item, $userName:\n\n1. Check your matches in the dashboard\n2. If you found your item, click 'Claim'\n3. Go to the Security Office (Main Building, Ground Floor)\n4. Bring valid ID and proof of ownership\n5. Office hours: Mon-Fri, 8AM-5PM\n\n📞 Need help? Call (123) 456-7890",
        "Claiming process:\n\n✅ Verify the match is your item\n✅ Visit Security Office with:\n   • Valid ID\n   • Proof of ownership (receipt, photos, etc.)\n✅ Mon-Fri, 8:00 AM - 5:00 PM\n\nLocation: Main Building, Ground Floor"
    ],

    // Location/Contact
    '/(where|location|saan|office|security)/i' => [
        "📍 PLMUN Security Office\nMain Building, Ground Floor\n\n🕐 Office Hours:\nMonday - Friday\n8:00 AM - 5:00 PM\n\n📞 Contact:\n(123) 456-7890\nsecurity@plmun.edu.ph",
        "You can visit us at:\n\n🏢 Main Building, Ground Floor\n⏰ Mon-Fri: 8AM-5PM\n📱 (123) 456-7890\n\nFeel free to drop by or call if you need assistance!"
    ],

    // How it works
    '/(how|paano|work|gumagana)/i' => [
        "Here's how our system works, $userName:\n\n🔵 Report Lost Items\n   → Describe what you lost\n\n🟢 Submit Found Items  \n   → Help others find their items\n\n🤖 AI Matching\n   → Automatic comparison using photos & descriptions\n\n📧 Notifications\n   → Get email alerts for matches\n\n🎯 Claim\n   → Pick up from Security Office\n\nIt's that simple!",
        "Our Lost & Found system:\n\n1. Students/Faculty report lost or submit found items\n2. AI analyzes descriptions and images\n3. System finds matches automatically  \n4. Both parties get notified\n5. Item claimed at Security Office\n\nAll powered by smart technology! 🚀"
    ],

    // Help
    '/(help|tulong|assist)/i' => [
        "I'm here to help! I can answer questions about:\n\n• 📝 Reporting lost items\n• 🔍 Submitting found items\n• 🤝 Understanding matches\n• 📍 Claiming procedures\n• 📞 Contact information\n• ⚙️ How the system works\n\nJust ask me anything!",
        "What do you need help with, $userName?\n\nI can explain:\n✓ How to report/submit items\n✓ Matching system\n✓ Claiming process\n✓ Office location & hours\n✓ Any other questions!\n\nFeel free to ask! 😊"
    ]
];

// Check patterns
foreach ($responses as $pattern => $possibleResponses) {
    if (preg_match($pattern, $messageLower)) {
        $answer = $possibleResponses[array_rand($possibleResponses)];
        echo json_encode(['answer' => $answer]);
        exit();
    }
}

// Try database FAQs
try {
    $database = new Database();
    $conn = $database->getConnection();

    $sql = "SELECT answer FROM chatbot_faqs 
            WHERE is_active = 1 
            AND (LOWER(question) LIKE :query OR LOWER(keywords) LIKE :query)
            ORDER BY priority DESC LIMIT 1";

    $stmt = $conn->prepare($sql);
    $searchQuery = '%' . $messageLower . '%';
    $stmt->execute([':query' => $searchQuery]);

    $faq = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($faq) {
        echo json_encode(['answer' => $faq['answer']]);
        exit();
    }
} catch (Exception $e) {
    error_log("Chatbot DB error: " . $e->getMessage());
}

// Default response
$defaultResponses = [
    "Hmm, I'm not sure about that one. 🤔\n\nCould you rephrase your question? Or ask me about:\n• Reporting lost items\n• Submitting found items\n• The matching system\n• Claiming procedures",
    "I didn't quite understand that, $userName. Could you ask in a different way?\n\nI'm best at helping with:\n📝 Lost/Found items\n🔍 Matching\n📍 Claiming\n☎️ Contact info",
    "Sorry, I'm still learning! 😅\n\nTry asking about:\n• How to report lost items\n• How to submit found items  \n• Where the Security Office is\n• How matching works"
];

echo json_encode(['answer' => $defaultResponses[array_rand($defaultResponses)]])
    ?>