<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?php echo htmlspecialchars($order['order_number'] ?? $order['order_id']); ?></title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            @page { margin: 0; }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .receipt-container {
            max-width: 80mm;
            margin: 0 auto;
            background: white;
            padding: 10mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .receipt-container.thermal-58 {
            max-width: 58mm;
        }
        
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .store-logo {
            max-width: 100px;
            margin-bottom: 10px;
        }
        
        .store-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .store-details {
            font-size: 10px;
            line-height: 1.4;
        }
        
        .receipt-info {
            font-size: 11px;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
        }
        
        .receipt-info div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        
        .items-table {
            width: 100%;
            font-size: 10px;
            margin-bottom: 10px;
            border-collapse: collapse;
        }
        
        .items-table th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding: 5px 0;
        }
        
        .items-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        
        .item-name {
            font-weight: bold;
        }
        
        .item-details {
            font-size: 9px;
            color: #666;
        }
        
        .text-right {
            text-align: right;
        }
        
        .totals {
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-bottom: 10px;
        }
        
        .totals div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 11px;
        }
        
        .totals .grand-total {
            font-size: 14px;
            font-weight: bold;
            border-top: 2px solid #000;
            padding-top: 8px;
            margin-top: 8px;
        }
        
        .payment-info {
            font-size: 11px;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
        }
        
        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 15px;
        }
        
        .footer-message {
            font-style: italic;
            margin-top: 10px;
        }
        
        .tax-summary {
            font-size: 9px;
            background: #f9f9f9;
            padding: 8px;
            margin-bottom: 10px;
        }
        
        .tax-summary div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        
        .action-buttons {
            text-align: center;
            margin: 20px 0;
        }
        
        .action-buttons button {
            margin: 0 5px;
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background: #667eea;
            color: white;
        }
        
        .action-buttons button:hover {
            background: #5568d3;
        }
        
        .split-payment-details {
            font-size: 10px;
            margin-bottom: 10px;
        }
        
        .split-payment-details div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            padding-left: 10px;
        }
    </style>
</head>
<body>
    <?php
    $settings = $config['pos']['receipt'] ?? [];
    $taxRates = [
        'standard' => 0.18,
        'reduced-rate' => 0.05,
        'zero-rate' => 0.00,
        '' => 0.18
    ];
    ?>
    <div class="receipt-container <?php echo ($settings['paper_size'] ?? '') === '58mm' ? 'thermal-58' : ''; ?>">
        <!-- Header -->
        <div class="receipt-header">
            <?php if (!empty($settings['logo_url'])): ?>
                <img src="<?php echo htmlspecialchars($settings['logo_url']); ?>" alt="Logo" class="store-logo">
            <?php endif; ?>
            
            <div class="store-name"><?php echo htmlspecialchars($settings['store_name'] ?? $config['app']['name'] ?? 'B-Plus POS'); ?></div>
            <div class="store-details">
                <?php if (!empty($settings['address'])): ?>
                    <?php echo nl2br(htmlspecialchars($settings['address'])); ?><br>
                <?php endif; ?>
                <?php if (!empty($settings['phone'])): ?>
                    Tel: <?php echo htmlspecialchars($settings['phone']); ?><br>
                <?php endif; ?>
                <?php if (!empty($settings['email'])): ?>
                    Email: <?php echo htmlspecialchars($settings['email']); ?><br>
                <?php endif; ?>
                <?php if (!empty($settings['gstin'])): ?>
                    GSTIN: <?php echo htmlspecialchars($settings['gstin']); ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Receipt Info -->
        <div class="receipt-info">
            <div>
                <span>Receipt #:</span>
                <strong><?php echo htmlspecialchars($order['order_number'] ?? $order['order_id']); ?></strong>
            </div>
            <div>
                <span>Date:</span>
                <span><?php echo date('d-M-Y h:i A', strtotime($order['order_date'] ?? 'now')); ?></span>
            </div>
            <?php if (!empty($order['customer_name'])): ?>
            <div>
                <span>Customer:</span>
                <span><?php echo htmlspecialchars($order['customer_name']); ?></span>
            </div>
            <?php endif; ?>
            <div>
                <span>Cashier:</span>
                <span><?php echo htmlspecialchars($order['cashier_name'] ?? getCurrentUser()['name'] ?? 'N/A'); ?></span>
            </div>
        </div>
        
        <!-- Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $taxBreakdown = [];
                if (!empty($items)): 
                    foreach ($items as $item): 
                        $regularPrice = $item['regular_price'] ?? $item['price'] ?? 0;
                        $price = $item['price'] ?? 0;
                        $itemDiscount = $item['item_discount'] ?? 0;
                        $taxClass = $item['tax_class'] ?? '';
                        $taxStatus = $item['tax_status'] ?? 'taxable';
                        $quantity = $item['quantity'] ?? 1;
                        
                        $taxRate = ($taxStatus === 'taxable') ? ($taxRates[$taxClass] ?? $taxRates['standard']) : 0;
                        $taxPercent = ($taxRate * 100);
                        $itemTax = ($price - $itemDiscount) * $taxRate * $quantity;
                        $itemTotal = (($price - $itemDiscount) * $quantity) + $itemTax;
                        
                        // Group tax by rate
                        $taxKey = number_format($taxPercent, 0);
                        if (!isset($taxBreakdown[$taxKey])) {
                            $taxBreakdown[$taxKey] = 0;
                        }
                        $taxBreakdown[$taxKey] += $itemTax;
                ?>
                <tr>
                    <td>
                        <div class="item-name"><?php echo htmlspecialchars($item['product_name'] ?? $item['name']); ?></div>
                        <div class="item-details">
                            <?php if ($regularPrice > $price): ?>
                                MRP: ₹<?php echo number_format($regularPrice, 2); ?> 
                                (Save: ₹<?php echo number_format($regularPrice - $price, 2); ?>)<br>
                            <?php endif; ?>
                            <?php if ($itemDiscount > 0): ?>
                                Extra Disc: ₹<?php echo number_format($itemDiscount, 2); ?><br>
                            <?php endif; ?>
                            Tax: <?php echo number_format($taxPercent, 0); ?>% (₹<?php echo number_format($itemTax, 2); ?>)
                        </div>
                    </td>
                    <td class="text-right"><?php echo $quantity; ?></td>
                    <td class="text-right">₹<?php echo number_format($price, 2); ?></td>
                    <td class="text-right">₹<?php echo number_format($itemTotal, 2); ?></td>
                </tr>
                <?php 
                    endforeach; 
                endif; 
                ?>
            </tbody>
        </table>
        
        <!-- Tax Summary -->
        <?php if (!empty($taxBreakdown)): ?>
        <div class="tax-summary">
            <strong>Tax Breakdown:</strong>
            <?php foreach ($taxBreakdown as $rate => $amount): ?>
            <div>
                <span>GST @ <?php echo $rate; ?>%:</span>
                <span>₹<?php echo number_format($amount, 2); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- Totals -->
        <div class="totals">
            <div>
                <span>Subtotal:</span>
                <span>₹<?php echo number_format($order['subtotal'] ?? $order['total'], 2); ?></span>
            </div>
            <?php if (($order['discount_amount'] ?? 0) > 0): ?>
            <div>
                <span>Discount:</span>
                <span>-₹<?php echo number_format($order['discount_amount'], 2); ?></span>
            </div>
            <?php endif; ?>
            <div>
                <span>Tax:</span>
                <span>₹<?php echo number_format($order['tax_amount'] ?? $order['tax'] ?? 0, 2); ?></span>
            </div>
            <div class="grand-total">
                <span>TOTAL:</span>
                <span>₹<?php echo number_format($order['total'], 2); ?></span>
            </div>
        </div>
        
        <!-- Payment Info -->
        <div class="payment-info">
            <strong>Payment Method: <?php echo strtoupper(htmlspecialchars($order['payment_method'] ?? 'CASH')); ?></strong>
            
            <?php if (!empty($order['split_payments'])): ?>
            <div class="split-payment-details">
                <?php foreach ($order['split_payments'] as $payment): ?>
                <div>
                    <span><?php echo ucfirst(htmlspecialchars($payment['method'])); ?>:</span>
                    <span>₹<?php echo number_format($payment['amount'], 2); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <?php if (!empty($settings['footer_message'])): ?>
            <div class="footer-message">
                <?php echo nl2br(htmlspecialchars($settings['footer_message'])); ?>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($settings['terms'])): ?>
            <div style="margin-top: 10px; font-size: 8px;">
                <?php echo nl2br(htmlspecialchars($settings['terms'])); ?>
            </div>
            <?php endif; ?>
            
            <div style="margin-top: 15px; font-weight: bold;">
                Thank you for your business!
            </div>
            
            <div style="margin-top: 5px; font-size: 8px;">
                Powered by B-Plus POS
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="action-buttons no-print">
        <button onclick="window.print()">🖨️ Print Receipt</button>
        <button onclick="emailReceipt()">📧 Email Receipt</button>
        <button onclick="window.close()">✕ Close</button>
    </div>
    
    <script>
        function emailReceipt() {
            const email = prompt('Enter customer email address:');
            if (email) {
                fetch('/pos/email-receipt', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        order_id: <?php echo $order['id'] ?? $order['order_id']; ?>,
                        email: email
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Receipt sent successfully!');
                    } else {
                        alert('Failed to send receipt: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error sending receipt');
                });
            }
        }
    </script>
</body>
</html>
