<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userMessage = strtolower(trim($_POST['message'] ?? ''));

    $responses = [
        'hello' => 'Hi there! How can I help you?',
        'hi' => 'Hello! Need help with document requests?',
        'yes' => 'If you want to request for a document, go to Services page and choose the document you need.',
        'how to request' => 'You can go to the Services page and choose the document you need.',
        'services' => 'We offer Barangay Clearance, Indigency, Certification, Resident ID and more.',
        'id' => 'For Barangay ID, please enter your Resident ID to auto-fill the form.',
        'register' => 'To register, go to log-in page and click on Sign-up and create your account.',
        'thanks' => 'You’re welcome!',
        'thank you' => 'Happy to help!',
    ];

    // Find a matching keyword
    $reply = 'I’m sorry, I didn’t understand that. Can you rephrase your question?';
    foreach ($responses as $keyword => $response) {
        if (strpos($userMessage, $keyword) !== false) {
            $reply = $response;
            break;
        }
    }

    echo $reply;
}
?>