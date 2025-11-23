<?php
require_once 'config.php';
requireLogin();

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo '<h2>Invalid order ID.</h2>';
    exit();
}
$order_id = intval($_GET['order_id']);

// Fetch order
$stmt = $conn->prepare("SELECT o.id, o.total_amount, o.order_date, u.full_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo '<h2>Order not found.</h2>';
    exit();
}

// Fetch order items
$stmt_items = $conn->prepare("SELECT product_name, quantity, price, subtotal FROM order_items WHERE order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Receipt</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f0f4fa;
        }

        .receipt-container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }

        .receipt-table th,
        .receipt-table td {
            border: 1px solid #eee;
            padding: 1.2rem 1rem;
            text-align: left;
        }

        .receipt-table th {
            background: #f5f5f5;
        }

        .total-row td {
            font-weight: bold;
        }

        .btn-row {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .back-btn,
        .print-btn,
        .pdf-btn {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            cursor: pointer;
        }

        .pdf-btn {
            background: #28a745;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="receipt-container">
        <div class="receipt-header">
            <h2>Order Receipt</h2>
            <p>Order #: <?php echo $order['id']; ?></p>
            <p>Date: <?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></p>
            <p>Customer: <?php echo htmlspecialchars($order['full_name']); ?></p>
        </div>
        <div class="btn-row no-print" id="actionButtons">
            <button class="print-btn" onclick="window.print()">Print</button>
            <button class="pdf-btn" onclick="downloadPDF()">Download PDF</button>
        </div>
        <table class="receipt-table">
            <thead>
                <tr>
                    <th style="background:#222; color:#fff;">Product</th>
                    <th style="background:#222; color:#fff;">Qty</th>
                    <th style="background:#222; color:#fff;">Price</th>
                    <th style="background:#222; color:#fff;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td>₱<?php echo number_format($row['price'], 2); ?></td>
                        <td>₱<?php echo number_format($row['subtotal'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3">Total Amount</td>
                    <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
                </tr>
            </tfoot>
        </table>
        <div style="display: flex; justify-content: center;" class="no-print" id="backBtnRow">
            <a href="index.php" class="back-btn">Back to Dashboard</a>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        function downloadPDF() {
            document.getElementById('actionButtons').style.display = 'none';
            document.getElementById('backBtnRow').style.display = 'none';
            setTimeout(function () {
                html2canvas(document.querySelector('.receipt-container')).then(function (canvas) {
                    const imgData = canvas.toDataURL('image/png');
                    const { jsPDF } = window.jspdf;
                    const pdf = new jsPDF({ orientation: 'portrait', unit: 'pt', format: 'a4' });
                    const pageWidth = pdf.internal.pageSize.getWidth();
                    const pageHeight = pdf.internal.pageSize.getHeight();
                    // Calculate image dimensions to fit A4
                    const imgWidth = pageWidth - 40;
                    const imgHeight = canvas.height * imgWidth / canvas.width;
                    const y = Math.max(20, (pageHeight - imgHeight) / 2);
                    pdf.addImage(imgData, 'PNG', 20, y, imgWidth, imgHeight);
                    pdf.save('receipt_<?php echo $order['id']; ?>.pdf');
                    document.getElementById('actionButtons').style.display = '';
                    document.getElementById('backBtnRow').style.display = '';
                });
            }, 100);
        }
    </script>
</body>

</html>