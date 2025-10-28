<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - Order #<?php echo $order['order_id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 20px;
            }
        }
        .receipt {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            font-family: 'Courier New', monospace;
        }
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .receipt-footer {
            text-align: center;
            border-top: 2px dashed #000;
            padding-top: 10px;
            margin-top: 15px;
        }
        .line-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .totals {
            margin-top: 15px;
            border-top: 1px solid #000;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h3 style="margin: 0;"><?php echo $config['app']['name']; ?></h3>
            <p style="margin: 5px 0;">Point of Sale System</p>
            <p style="margin: 5px 0; font-size: 12px;">Tel: +91-XXXXXXXXXX</p>
        </div>
        
        <div class="receipt-body">
            <p style="margin: 10px 0;">
                <strong>Order #<?php echo $order['order_id']; ?></strong><br>
                Date: <?php echo formatDate($order['order_date'], 'M d, Y g:i A'); ?><br>
                Cashier: <?php echo getCurrentUser()['name'] ?? 'System'; ?>
            </p>
            
            <div style="border-top: 1px dashed #000; padding-top: 10px; margin-top: 10px;">
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $item): ?>
                    <div class="line-item">
                        <div>
                            <?php echo htmlspecialchars($item['product_name']); ?><br>
                            <small><?php echo $item['quantity']; ?> x <?php echo formatCurrency($item['total'] / $item['quantity']); ?></small>
                        </div>
                        <div style="text-align: right;">
                            <?php echo formatCurrency($item['total']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="totals">
                <div class="line-item">
                    <strong>Subtotal:</strong>
                    <strong><?php echo formatCurrency($order['subtotal'] ?? $order['total']); ?></strong>
                </div>
                <div class="line-item">
                    <strong>Tax:</strong>
                    <strong><?php echo formatCurrency($order['tax'] ?? 0); ?></strong>
                </div>
                <div class="line-item" style="font-size: 18px; margin-top: 10px; border-top: 2px solid #000; padding-top: 10px;">
                    <strong>TOTAL:</strong>
                    <strong><?php echo formatCurrency($order['total']); ?></strong>
                </div>
            </div>
            
            <p style="margin-top: 15px; font-size: 12px;">
                <strong>Payment Method:</strong> <?php echo ucfirst($order['payment_method_title'] ?? 'Cash'); ?>
            </p>
        </div>
        
        <div class="receipt-footer">
            <p style="margin: 0; font-size: 12px;"><?php echo $config['pos']['receipt_footer']; ?></p>
            <p style="margin: 5px 0; font-size: 10px;">Powered by B-Plus POS</p>
        </div>
    </div>
    
    <div class="text-center no-print" style="margin: 20px;">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Print Receipt
        </button>
        <button onclick="window.close()" class="btn btn-secondary">
            Close
        </button>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
