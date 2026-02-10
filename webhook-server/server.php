<?php

$counterFile = __DIR__ . '/.request_counter';

function getRequestCount(): int {
    global $counterFile;
    return file_exists($counterFile) ? (int) file_get_contents($counterFile) : 0;
}

function incrementRequestCount(): int {
    global $counterFile;
    $count = getRequestCount() + 1;
    file_put_contents($counterFile, $count);
    return $count;
}

function generatePaymentData(int $requestNumber): array {
    $isError = ($requestNumber % 2 === 0);
    $paymentId = 'PAY-' . str_pad($requestNumber, 6, '0', STR_PAD_LEFT);
    $amount = rand(100, 10000) + rand(0, 99) / 100;
    $currencies = ['RUB', 'USD', 'EUR'];
    $currency = $currencies[array_rand($currencies)];
    
    if ($isError) {
        $errors = [
            'INSUFFICIENT_FUNDS' => 'Недостаточно средств на счёте',
            'CARD_EXPIRED' => 'Срок действия карты истёк',
            'INVALID_CVV' => 'Неверный CVV код',
            'BANK_DECLINED' => 'Банк отклонил транзакцию',
            'TIMEOUT' => 'Превышено время ожидания ответа от банка',
        ];
        $errorCode = array_rand($errors);
        
        return [
            'event' => 'payment.failed',
            'payment_id' => $paymentId,
            'status' => 'failed',
            'error_code' => $errorCode,
            'error_message' => $errors[$errorCode],
            'amount' => $amount,
            'currency' => $currency,
            'timestamp' => date('c'),
        ];
    }
    
    return [
        'event' => 'payment.success',
        'payment_id' => $paymentId,
        'status' => 'success',
        'amount' => $amount,
        'currency' => $currency,
        'customer_email' => 'customer' . rand(1, 100) . '@example.com',
        'timestamp' => date('c'),
    ];
}

function sendWebhook(string $targetUrl, array $data): array {
    $json = json_encode($data);
    $ch = curl_init($targetUrl);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $json,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'X-Webhook-Signature: ' . hash_hmac('sha256', $json, 'webhook-secret-key'),
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return ['http_code' => $httpCode, 'body' => $response, 'error' => $error ?: null];
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST' && $uri === '/send') {
    header('Content-Type: application/json; charset=utf-8');
    $targetUrl = $_POST['target_url'] ?? 'http://localhost:8000/api/webhook/payment';
    $requestNumber = incrementRequestCount();
    $paymentData = generatePaymentData($requestNumber);
    $result = sendWebhook($targetUrl, $paymentData);
    
    $responseData = [
        'success' => $result['http_code'] >= 200 && $result['http_code'] < 300,
        'webhook_data' => $paymentData,
        'response' => [
            'http_code' => $result['http_code'],
            'error' => $result['error'],
        ],
    ];
    $json = json_encode($responseData, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($json === false) {
        echo json_encode(['success' => false, 'error' => 'JSON encode error: ' . json_last_error_msg()]);
    } else {
        echo $json;
    }
    exit;
}

if ($method === 'POST' && $uri === '/reset') {
    header('Content-Type: application/json; charset=utf-8');
    if (file_exists($counterFile)) unlink($counterFile);
    echo json_encode(['reset' => true]);
    exit;
}

$counter = getRequestCount();
$nextIsError = (($counter + 1) % 2 === 0);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webhook Simulator</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 2rem auto; padding: 0 1rem; }
        h1 { margin-bottom: 1rem; }
        .field { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.25rem; }
        input { width: 100%; padding: 0.5rem; }
        button { padding: 0.5rem 1rem; margin-right: 0.5rem; cursor: pointer; }
        .status { font-weight: bold; }
        .success { color: green; }
        .error { color: red; }
        #log { border: 1px solid #ccc; padding: 0.5rem; min-height: 100px; max-height: 200px; overflow-y: auto; font-family: monospace; font-size: 0.85rem; }
    </style>
</head>
<body>
    <h1>Webhook Simulator</h1>
    
    <div class="field">
        <label>URL:</label>
        <input type="text" id="targetUrl" value="http://localhost:8000/api/webhook/payment">
    </div>
    
    <p>Отправлено: <strong id="counter"><?= $counter ?></strong> | 
       Следующий: <span id="nextStatus" class="status <?= $nextIsError ? 'error' : 'success' ?>"><?= $nextIsError ? 'FAILED' : 'SUCCESS' ?></span>
    </p>
    
    <p>
        <button id="sendBtn" onclick="sendWebhook()">Отправить</button>
        <button onclick="resetCounter()">Сбросить</button>
    </p>
    
    <div id="log"></div>

    <script>
        let counter = <?= $counter ?>;
        
        async function sendWebhook() {
            const btn = document.getElementById('sendBtn');
            btn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('target_url', document.getElementById('targetUrl').value);

                const response = await fetch('/send', { method: 'POST', body: formData });
                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    throw new Error('Invalid JSON response: ' + text.substring(0, 200));
                }

                counter++;
                document.getElementById('counter').textContent = counter;

                const nextIsError = ((counter + 1) % 2 === 0);
                const nextStatus = document.getElementById('nextStatus');
                nextStatus.textContent = nextIsError ? 'FAILED' : 'SUCCESS';
                nextStatus.className = 'status ' + (nextIsError ? 'error' : 'success');

                const log = document.getElementById('log');
                const isSuccess = data.webhook_data?.status === 'success';
                const line = document.createElement('div');
                line.className = isSuccess ? 'success' : 'error';
                line.textContent = `[${new Date().toLocaleTimeString()}] ${data.webhook_data?.payment_id} | ${isSuccess ? 'SUCCESS' : 'FAILED'} | ${data.webhook_data?.amount?.toFixed(2)} ${data.webhook_data?.currency} | HTTP ${data.response?.http_code}`;
                log.insertBefore(line, log.firstChild);
            } catch (err) {
                const log = document.getElementById('log');
                const line = document.createElement('div');
                line.className = 'error';
                line.textContent = `[${new Date().toLocaleTimeString()}] Error: ${err.message}`;
                log.insertBefore(line, log.firstChild);
            } finally {
                btn.disabled = false;
            }
        }
        
        async function resetCounter() {
            await fetch('/reset', { method: 'POST' });
            counter = 0;
            document.getElementById('counter').textContent = '0';
            document.getElementById('nextStatus').textContent = 'SUCCESS';
            document.getElementById('nextStatus').className = 'status success';
            document.getElementById('log').innerHTML = '';
        }
    </script>
</body>
</html>
