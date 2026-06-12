<?php
// Check if the send_sms parameter is set in the POST request
if (isset($_POST['send_sms'])) {
    // Your User ID and API Key
    $userId = '28909';  // Replace with the User ID from the image
    $apiKey = 'xZIYWsKQNg51DnrV10ac';  // Replace with the correct API Key from your account

    // API URL
    $apiUrl = 'https://app.notify.lk/api/v1/send';  // Correct endpoint

    // Data to send via POST (Example: sending an SMS)
    $data = [
        'user_id' => $userId,
        'api_key' => $apiKey,
        'sender_id' => 'NotifyDEMO',  // Replace with your approved sender ID
        'to' => '+94712870099',  // Replace with the recipient's phone number (correct format)
        'message' => 'Hello, this is a test message from Notify.lk API!',  // Your message
    ];

    // Initialize cURL
    $ch = curl_init();

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));

    // Execute the cURL request
    $response = curl_exec($ch);

    // Check for cURL errors
    if ($response === false) {
        echo 'cURL Error: ' . curl_error($ch);
    } else {
        // Print the raw response for debugging
        $responseData = json_decode($response, true);
        
        // Check if the response contains 'status' and 'errors'
        if (isset($responseData['status']) && $responseData['status'] === 'error') {
            $errors = is_array($responseData['errors']) ? $responseData['errors'] : [$responseData['errors']];
            echo 'Error sending SMS: ' . implode(', ', $errors);
        } elseif (isset($responseData['status']) && $responseData['status'] === 'success') {
            echo 'SMS sent successfully!';
        } else {
            echo 'Unexpected response: ';
            print_r($responseData);
        }
    }

    // Close cURL
    curl_close($ch);
}
?>
