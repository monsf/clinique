<?php
require_once __DIR__ . '/../vendor/autoload.php';



function MailRDV($Mail,$date,$heure){
    
    $config = SendinBlue\Client\Configuration::getDefaultConfiguration()
        ->setApiKey('api-key', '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');

    $apiInstance = new SendinBlue\Client\Api\TransactionalEmailsApi(
        new GuzzleHttp\Client(['verify' => false]),
        $config
    );
    $sendSmtpEmail = new \SendinBlue\Client\Model\SendSmtpEmail([
        'sender' => [
            'name' => 'Clinique Veterinaire',
            'email' => 'faytcedric@gmail.com'
        ],
        'to' => [[
            'email' => $Mail
        ]],
        'subject' => 'Confirmation de rendez-vous',
        'htmlContent' => '
            <html>
                <body>
                    <h1>Bonjour cher Client,</h1>
                    <p>Votre rendez-vous est confirmé pour le <strong>'.$date.' à '.$heure.'</strong>.</p>
                    <p>Cordialement,<br>L\'équipe de la Clinique Veterinaire</p>
                </body>
            </html>
        ',
        'textContent' => 'Bonjour, votre rendez-vous est confirmé pour le '.$date.' à '.$heure.''
    ]);

    try {
        $result = $apiInstance->sendTransacEmail($sendSmtpEmail);
        error_log("✅ Email envoyé avec succès à " . $Mail);
        return true;
    } catch (Exception $e) {
        error_log("❌ Erreur lors de l'envoi : " . $e->getMessage());
        return false;
    }
}