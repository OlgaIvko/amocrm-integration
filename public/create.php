<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Application;
use App\Entities\Contact;
use App\Entities\Lead;

$config = require __DIR__ . '/../config/amocrm.php';
$app = new Application($config);

if (!$app->isAuthenticated()) {
    header('Location: /');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Создаем контакт
        $contact = new Contact(
            $_POST['contact_name'],
            $_POST['contact_email'] ?? null,
            $_POST['contact_phone'] ?? null
        );
        
        $contactResult = $app->getContactRepository()->createContact($contact);
        $contactId = $contactResult['id'];
        
        // Создаем сделку
        $lead = new Lead(
            $_POST['lead_name'],
            (int)($_POST['lead_price'] ?? 0),
            $contactId
        );
        
        $leadResult = $app->getLeadRepository()->createLead($lead);
        
        echo "<h1>✅ Success!</h1>";
        echo "<p>Contact created with ID: {$contactId}</p>";
        echo "<p>Lead created with ID: {$leadResult['id']}</p>";
        echo "<p><a href='/'>Back to Dashboard</a></p>";
        
    } catch (Exception $e) {
        echo "<h1>❌ Error</h1>";
        echo "<p>{$e->getMessage()}</p>";
        echo "<p><a href='/'>Back to Dashboard</a></p>";
    }
}
