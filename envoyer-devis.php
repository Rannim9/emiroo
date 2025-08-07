<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $to = "ranyachartawi@gmail.com";
    $subject = "Nouvelle demande de devis depuis votre site";

    $message = "Une nouvelle demande de devis a été envoyée :\n\n";

    foreach ($_POST as $key => $value) {
        if (is_array($value)) {
            $value = implode(", ", $value);
        }
        $message .= ucfirst($key) . ": " . htmlspecialchars($value) . "\n";
    }

    $headers = "From: contact@votresite.com\r\n";
    $headers .= "Reply-To: contact@votresite.com\r\n";
    $headers .= "Content-type: text/plain; charset=UTF-8";

    if (mail($to, $subject, $message, $headers)) {
        http_response_code(200);
    } else {
        http_response_code(500);
    }
}
?>
