<?php
function cleanValue($v)
{
    if (!isset($v) || trim($v) === "")
        return "On process";
    if (strtolower(trim($v)) === "on process")
        return "On process";
    return trim($v);
}

$area = cleanValue($_GET['area'] ?? '');
$block = cleanValue($_GET['block'] ?? '');
$lot = cleanValue($_GET['lot'] ?? '');
$name = cleanValue($_GET['name'] ?? '');
$reservationId = isset($_GET['reservationId']) ? intval($_GET['reservationId']) : 0;

// Fetch reservation and burial information from DB when reservationId is provided
$deceasedName = "On process";
$dateOfDeath = "On process";
$placeOfDeath = "Mangatarem, Pangasinan";
$burialDate = "On process";

// Prefer name/area/block/lot passed via GET, but override with DB values when possible
$dbName = $name;
$dbArea = $area;
$dbBlock = $block;
$dbLot = $lot;

if ($reservationId > 0) {
    require_once "db_connect.php";
    try {
        // Check if optional columns exist
        $checkDateCol = $conn->query("SHOW COLUMNS FROM reservations LIKE 'dateOfDeath'");
        $hasDateOfDeath = $checkDateCol && $checkDateCol->num_rows > 0;

        $checkPlaceCol = $conn->query("SHOW COLUMNS FROM reservations LIKE 'placeOfDeath'");
        $hasPlaceOfDeath = $checkPlaceCol && $checkPlaceCol->num_rows > 0;

        // Build SELECT with always-present fields and optional ones
        if ($hasDateOfDeath && $hasPlaceOfDeath) {
            $sql = "SELECT clientName, area, block, lotNumber, deceasedName, dateOfDeath, placeOfDeath, burialDate FROM reservations WHERE reservationId = ?";
        } else {
            $sql = "SELECT clientName, area, block, lotNumber, deceasedName, burialDate FROM reservations WHERE reservationId = ?";
        }

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $reservationId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Override displayed values with DB values when available
            $dbName = cleanValue($row['clientName'] ?? $dbName);
            $dbArea = cleanValue($row['area'] ?? $dbArea);
            $dbBlock = cleanValue($row['block'] ?? $dbBlock);
            $dbLot = cleanValue($row['lotNumber'] ?? $dbLot);

            $deceasedName = cleanValue($row['deceasedName'] ?? $deceasedName);
            $burialDate = cleanValue($row['burialDate'] ?? $burialDate);

            if ($hasDateOfDeath && $hasPlaceOfDeath) {
                $dateOfDeath = cleanValue($row['dateOfDeath'] ?? $dateOfDeath);
                $placeOfDeath = cleanValue($row['placeOfDeath'] ?? $placeOfDeath);
            }
        }

        $stmt->close();
        $conn->close();
    } catch (Exception $e) {
        error_log("Error fetching reservation info: " . $e->getMessage());
    }

    // Use DB-provided values (if any) for template
    $name = $dbName;
    $area = $dbArea;
    $block = $dbBlock;
    $lot = $dbLot;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Authorization Letter</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            margin: 60px 90px;
            font-size: 18px;
            line-height: 1.65;
        }

        h2 {
            text-align: center;
            margin-bottom: 45px;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .indent {
            text-indent: 55px;
        }

        .block {
            margin-bottom: 22px;
        }

        .line {
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 280px;
            height: 20px;
        }

        .line-small {
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 180px;
            height: 20px;
        }

        /* Signature */
        .signature-section {
            margin-top: 120px;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 280px;
            margin-top: 5px;
            padding-top: 3px;
            font-weight: bold;
        }

        /* Letter spacing */
        .info-row {
            margin-left: 55px;
            font-size: 18px;
        }
    </style>

    <script>
        window.onload = () => {
            setTimeout(() => { window.print(); }, 300);
        };
    </script>
</head>

<body>

    <h2>AUTHORIZATION LETTER</h2>

    <div class="block indent">
        I, <strong><?php echo $name; ?></strong>, of legal age, Filipino citizen, and a resident of
        <span class="line"><?php echo "On process"; ?></span>, Mangatarem, Pangasinan.
    </div>

    <div class="block indent">
        THAT I bought a lot at the Blessed Saint John Memorial Gardens and Park, located at Torre 1st Mangatarem,
        Pangasinan, described as follows:
    </div>

    <div class="block info-row">
        AREAS – <strong><?php echo $area; ?></strong> &nbsp;&nbsp;&nbsp;
        BLOCK – <strong><?php echo $block; ?></strong> &nbsp;&nbsp;&nbsp;
        LOT – <strong><?php echo $lot; ?></strong>
    </div>

    <div class="block indent">
        THAT as such, I was issued a certificate of ownership.
    </div>

    <div class="block indent">
        THAT my <span class="line"><?php echo $deceasedName; ?></span> died on
        <span class="line-small"><?php echo $dateOfDeath; ?></span> at <?php echo $placeOfDeath; ?> and will be buried
        on
        <span class="line-small"><?php echo $burialDate; ?></span> in the above-mentioned lot on:
    </div>

    <div class="block info-row">
        AREAS – <strong><?php echo $area; ?></strong> &nbsp;&nbsp;&nbsp;
        BLOCK – <strong><?php echo $block; ?></strong> &nbsp;&nbsp;&nbsp;
        LOT – <strong><?php echo $lot; ?></strong>
    </div>

    <div class="block indent" style="margin-top: 80px;">
        Respectfully yours,
    </div>

    <div class="signature-section info-row">
        <div class="signature-line"><?php echo $name; ?></div>
    </div>

</body>

</html>