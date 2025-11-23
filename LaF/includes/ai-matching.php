<?php
/**
 * AI Matching System
 * Image Recognition and Text Analysis for Lost & Found Items
 */

/**
 * Extract image features for matching
 * Uses basic PHP image processing + can integrate with external AI APIs
 */
function extractImageFeatures($imagePath)
{
    try {
        // Get image info
        $imageInfo = getimagesize($imagePath);
        if (!$imageInfo) {
            return null;
        }

        // Load image based on type
        $imageType = $imageInfo[2];
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($imagePath);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($imagePath);
                break;
            case IMAGETYPE_GIF:
                $image = imagecreatefromgif($imagePath);
                break;
            default:
                return null;
        }

        if (!$image) {
            return null;
        }

        // Resize to standard size for comparison
        $resized = imagescale($image, 100, 100);

        // Extract color histogram
        $histogram = [];
        for ($y = 0; $y < 100; $y++) {
            for ($x = 0; $x < 100; $x++) {
                $rgb = imagecolorat($resized, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;

                // Bin colors into ranges
                $rBin = floor($r / 64);
                $gBin = floor($g / 64);
                $bBin = floor($b / 64);

                $key = "$rBin-$gBin-$bBin";
                $histogram[$key] = ($histogram[$key] ?? 0) + 1;
            }
        }

        imagedestroy($image);
        imagedestroy($resized);

        // Return features as JSON
        return json_encode([
            'histogram' => $histogram,
            'width' => $imageInfo[0],
            'height' => $imageInfo[1],
            'dominant_colors' => getDominantColors($histogram)
        ]);

    } catch (Exception $e) {
        error_log("Image feature extraction error: " . $e->getMessage());
        return null;
    }
}

/**
 * Get dominant colors from histogram
 */
function getDominantColors($histogram, $count = 3)
{
    arsort($histogram);
    return array_slice(array_keys($histogram), 0, $count);
}

/**
 * Calculate image similarity between two images
 */
function calculateImageSimilarity($features1Json, $features2Json)
{
    if (!$features1Json || !$features2Json) {
        return 0;
    }

    $features1 = json_decode($features1Json, true);
    $features2 = json_decode($features2Json, true);

    if (!$features1 || !$features2) {
        return 0;
    }

    // Compare histograms using correlation
    $hist1 = $features1['histogram'];
    $hist2 = $features2['histogram'];

    $allKeys = array_unique(array_merge(array_keys($hist1), array_keys($hist2)));
    $sum = 0;

    foreach ($allKeys as $key) {
        $v1 = $hist1[$key] ?? 0;
        $v2 = $hist2[$key] ?? 0;
        $sum += min($v1, $v2);
    }

    $total = 10000; // 100x100 pixels
    $similarity = $sum / $total;

    // Boost similarity if dominant colors match
    $colors1 = $features1['dominant_colors'];
    $colors2 = $features2['dominant_colors'];
    $colorMatch = count(array_intersect($colors1, $colors2)) / 3;

    $finalSimilarity = ($similarity * 0.7) + ($colorMatch * 0.3);

    return round($finalSimilarity, 2);
}

/**
 * Calculate text similarity using Levenshtein and keyword matching
 */
function calculateTextSimilarity($text1, $text2)
{
    if (empty($text1) || empty($text2)) {
        return 0;
    }

    $text1 = strtolower(trim($text1));
    $text2 = strtolower(trim($text2));

    // Extract keywords (words longer than 3 characters)
    $words1 = array_filter(str_word_count($text1, 1), function ($word) {
        return strlen($word) > 3;
    });
    $words2 = array_filter(str_word_count($text2, 1), function ($word) {
        return strlen($word) > 3;
    });

    // Keyword overlap
    $common = array_intersect($words1, $words2);
    $keywordScore = count($common) / max(count($words1), count($words2), 1);

    // Levenshtein similarity (for overall text)
    $maxLen = max(strlen($text1), strlen($text2));
    if ($maxLen > 255) {
        // Truncate for levenshtein (has 255 char limit)
        $text1 = substr($text1, 0, 255);
        $text2 = substr($text2, 0, 255);
        $maxLen = 255;
    }

    $lev = levenshtein($text1, $text2);
    $levScore = 1 - ($lev / $maxLen);

    // Combined score (keyword matching is more important)
    $similarity = ($keywordScore * 0.7) + ($levScore * 0.3);

    return round($similarity, 2);
}

/**
 * Find matches for a lost or found item
 */
function findMatches($conn, $itemId, $itemType = 'lost')
{
    try {
        // Get the item details
        $table = $itemType === 'lost' ? 'lost_items' : 'found_items';
        $stmt = $conn->prepare("SELECT * FROM $table WHERE item_id = :item_id");
        $stmt->execute([':item_id' => $itemId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            return [];
        }

        // Get potential matches from opposite table
        $oppositeTable = $itemType === 'lost' ? 'found_items' : 'lost_items';
        $dateField = $itemType === 'lost' ? 'found_date' : 'lost_date';

        // Search items in same category within 30 days
        $sql = "SELECT * FROM $oppositeTable 
                WHERE category = :category 
                AND status IN ('available', 'pending')
                AND $dateField >= DATE_SUB(:item_date, INTERVAL 30 DAY)
                AND $dateField <= DATE_ADD(:item_date, INTERVAL 30 DAY)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':category' => $item['category'],
            ':item_date' => $itemType === 'lost' ? $item['lost_date'] : $item['found_date']
        ]);
        $candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $matches = [];

        foreach ($candidates as $candidate) {
            // Calculate image similarity
            $imageSim = 0;
            if ($item['image_features'] && $candidate['image_features']) {
                $imageSim = calculateImageSimilarity($item['image_features'], $candidate['image_features']);
            }

            // Calculate text similarity
            $textSim = calculateTextSimilarity(
                $item['item_name'] . ' ' . $item['description'],
                $candidate['item_name'] . ' ' . $candidate['description']
            );

            // Calculate overall match score
            $matchScore = 0;
            if ($imageSim > 0 && $textSim > 0) {
                $matchScore = ($imageSim * 0.6) + ($textSim * 0.4);
            } else if ($imageSim > 0) {
                $matchScore = $imageSim * 0.8;
            } else {
                $matchScore = $textSim * 0.8;
            }

            // Only save matches above threshold
            if ($matchScore >= TEXT_MATCH_THRESHOLD) {
                // Insert match
                $insertSql = "INSERT INTO matches (lost_item_id, found_item_id, match_score, 
                             image_similarity, text_similarity, match_type, status) 
                             VALUES (:lost_id, :found_id, :score, :img_sim, :text_sim, 'auto', 'pending')";

                $insertStmt = $conn->prepare($insertSql);
                $insertStmt->execute([
                    ':lost_id' => $itemType === 'lost' ? $itemId : $candidate['item_id'],
                    ':found_id' => $itemType === 'lost' ? $candidate['item_id'] : $itemId,
                    ':score' => round($matchScore * 100, 2),
                    ':img_sim' => round($imageSim * 100, 2),
                    ':text_sim' => round($textSim * 100, 2)
                ]);

                $matches[] = [
                    'match_id' => $conn->lastInsertId(),
                    'candidate' => $candidate,
                    'score' => $matchScore
                ];

                // Update item status to matched
                $updateSql = "UPDATE $oppositeTable SET status = 'matched' WHERE item_id = :item_id";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->execute([':item_id' => $candidate['item_id']]);

                // Send notification to item owner
                sendMatchNotification($conn, $candidate['user_id'], $itemType, $item, $candidate);
            }
        }

        // Update original item status if matches found
        if (count($matches) > 0) {
            $updateSql = "UPDATE $table SET status = 'matched' WHERE item_id = :item_id";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->execute([':item_id' => $itemId]);
        }

        return $matches;

    } catch (Exception $e) {
        error_log("Match finding error: " . $e->getMessage());
        return [];
    }
}

/**
 * Send match notification to user
 */
function sendMatchNotification($conn, $userId, $itemType, $item, $candidate)
{
    try {
        $title = "Potential Match Found!";
        $message = "A potential match has been found for your " .
            ($itemType === 'lost' ? 'found' : 'lost') . " item: " .
            htmlspecialchars($candidate['item_name']);

        $sql = "INSERT INTO notifications (user_id, type, title, message, related_item_id) 
                VALUES (:user_id, 'match_found', :title, :message, :item_id)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId,
            ':title' => $title,
            ':message' => $message,
            ':item_id' => $candidate['item_id']
        ]);

        // Send email notification
        require_once __DIR__ . '/email-notification.php';
        $stmt = $conn->prepare("SELECT email, first_name FROM users WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            sendMatchFoundEmail($user['email'], $user['first_name'], $item['item_name']);
        }

    } catch (Exception $e) {
        error_log("Match notification error: " . $e->getMessage());
    }
}
?>