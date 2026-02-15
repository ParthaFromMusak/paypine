<?php
// Replace this with your actual API endpoint
$api_url = 'https://pay.pinemedicare.com/admin/api/create_payment_api.php';

// Replace this with a valid token from your users table
$api_token = 'c0c3bf26c7319dba84cd5b58ce93222fdcb2c696685d68ffedbf914b52bdec9b';

$response_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postData = [
        'api_token' => $api_token,
        'client_name' => $_POST['client_name'],
        'service_description' => $_POST['service_description'],
        'total_amount' => $_POST['total_amount'],
        'discounted_amount' => $_POST['discounted_amount'],
        'invoice_link' => $_POST['invoice_link'],
        'thirdparty_id' => $_POST['thirdparty_id'],
        'payment_time' => $_POST['payment_time']
    ];

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        $response_msg = "<p style='color:red;'>cURL Error: $error</p>";
    } else {
        $decoded = json_decode($response, true);
        if ($decoded['status'] === 'success') {
            $response_msg = "<p style='color:green;'>Payment link created: <a href='{$decoded['payment_url']}' target='_blank'>{$decoded['payment_url']}</a></p>";
        } else {
            $response_msg = "<p style='color:red;'>Error: " . $decoded['message'] . "</p>";
        }
    }
}
?>

<h2>Create New Payment</h2>
<form method="POST">
    <label>Client Name: <input type="text" name="client_name" required></label><br><br>
    <label>Service Description:<br><textarea name="service_description" rows="3" required></textarea></label><br><br>
    <label>Total Amount: <input type="number" name="total_amount" step="0.01" required></label><br><br>
    <label>Discounted Amount: <input type="number" name="discounted_amount" step="0.01"></label><br><br>
    <label>Invoice Link: <input type="url" name="invoice_link"></label><br><br>
    <label>Thirdparty ID: <input type="text" name="thirdparty_id"></label><br><br>
    <label>Payment Time: <input type="datetime-local" name="payment_time"></label><br><br>
    <button type="submit">Create Payment Link</button>
</form>

<?php if ($response_msg): ?>
    <hr>
    <?= $response_msg ?>
<?php endif; ?>
