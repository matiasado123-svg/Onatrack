<?php
require __DIR__ . '/config.php';

/**
 * Send an email using Brevo (Sendinblue) API
 * 
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $htmlContent HTML content of the email
 * @param string|null $textContent Plain text content (optional)
 * @return array Result with 'success' boolean and 'message' string
 */
function send_email_via_brevo($to, $subject, $htmlContent, $textContent = null) {
    $apiKey = defined('BREVO_API_KEY') ? BREVO_API_KEY : null;
    
    if (!$apiKey) {
        error_log('Brevo API key not configured in config.php');
        return ['success' => false, 'message' => 'Email service not configured'];
    }
    
    $senderEmail = 'support@onatrack.eu';
    $senderName = 'OnaTrack';
    
    $payload = [
        'sender' => [
            'name' => $senderName,
            'email' => $senderEmail,
        ],
        'to' => [
            ['email' => $to],
        ],
        'subject' => $subject,
        'htmlContent' => $htmlContent,
    ];
    
    if ($textContent) {
        $payload['textContent'] = $textContent;
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.brevo.com/v3/smtp/email');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'accept: application/json',
        'api-key: ' . $apiKey,
        'content-type: application/json',
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        error_log('Brevo API curl error: ' . $error);
        return ['success' => false, 'message' => 'Email sending failed: ' . $error];
    }
    
    if ($httpCode !== 201) {
        $responseData = json_decode($response, true);
        $errorMsg = $responseData['message'] ?? 'Unknown error';
        error_log('Brevo API error (HTTP ' . $httpCode . '): ' . $errorMsg);
        return ['success' => false, 'message' => 'Email sending failed: ' . $errorMsg];
    }
    
    return ['success' => true, 'message' => 'Email sent successfully'];
}

/**
 * Send order confirmation email
 * 
 * @param string $to Customer email
 * @param string $customerName Customer name
 * @param int $orderId Order ID
 * @param array $items Array of order items
 * @param float $total Total amount
 * @param string $language Language code (en, nl, etc.)
 * @return array Result with 'success' boolean and 'message' string
 */
function send_order_confirmation_email($to, $customerName, $orderId, $items, $total, $language = 'en') {
    // Load language file
    $langFile = __DIR__ . '/../lang/' . $language . '.php';
    if (!file_exists($langFile)) {
        $langFile = __DIR__ . '/../lang/en.php';
    }
    
    $translations = require $langFile;
    
    $subject = sprintf('%s - %s #%d', $translations['site_name'] ?? 'OnaTrack', $translations['order_confirmed'] ?? 'Order Confirmed', $orderId);
    
    // Build items HTML
    $itemsHtml = '';
    foreach ($items as $item) {
        $itemTotal = $item['price'] * $item['qty'];
        $itemsHtml .= sprintf(
            '<tr><td style="padding: 10px; border-bottom: 1px solid #eee;">%s x %s</td><td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right;">&euro;%.2f</td></tr>',
            htmlspecialchars($item['qty']),
            htmlspecialchars($item['name']),
            $itemTotal
        );
    }
    
    $htmlContent = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
        .header { background-color: #f8f9fa; padding: 20px; text-align: center; border-bottom: 3px solid #22d3ee; }
        .content { padding: 20px; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #777; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .total-row { font-weight: bold; font-size: 1.2em; }
        .thank-you { color: #22d3ee; font-size: 1.5em; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{$translations['site_name'] ?? 'OnaTrack'}</h1>
    </div>
    <div class="content">
        <p>Hi {$customerName},</p>
        <p>{$translations['thank_you'] ?? 'Thank you for your order'}!</p>
        <p>{$translations['order'] ?? 'Order'} <strong>#{$orderId}</strong> {$translations['is_being_processed'] ?? 'is being processed'}.</p>
        
        <h3>{$translations['order_summary'] ?? 'Order Summary'}</h3>
        <table>
            <thead>
                <tr>
                    <th style="text-align: left; padding: 10px; border-bottom: 2px solid #eee;">{$translations['product'] ?? 'Product'}</th>
                    <th style="text-align: right; padding: 10px; border-bottom: 2px solid #eee;">{$translations['price'] ?? 'Price'}</th>
                </tr>
            </thead>
            <tbody>
                {$itemsHtml}
                <tr class="total-row">
                    <td style="padding: 10px;">{$translations['total'] ?? 'Total'}:</td>
                    <td style="padding: 10px; text-align: right;">&euro;{$total}</td>
                </tr>
            </tbody>
        </table>
        
        <p>{$translations['payment_confirmation_may_take_moment'] ?? 'Payment confirmation may take a moment.'}</p>
        
        <div class="thank-you">
            {$translations['thank_you'] ?? 'Thank you'}!<br>
            <span style="font-size: 0.9em;">The OnaTrack Team</span>
        </div>
    </div>
    <div class="footer">
        &copy; {$translations['copyright'] ?? 'All rights reserved'}<br>
        <a href="https://onatrack.eu">https://onatrack.eu</a>
    </div>
</body>
</html>
HTML;
    
    return send_email_via_brevo($to, $subject, $htmlContent);
}
