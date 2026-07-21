<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\Setting;

class QuoteController extends Controller
{
    public function index(): void
    {
        $serviceModel = new Service();
        $settingModel = new Setting();

        $errorsJson = $this->getFlash('quote_errors');
        $oldJson = $this->getFlash('quote_old');

        $this->render('quote/index', [
            'pageTitle' => 'Demander un Devis Gratuit — Extrême Nettoyage 19',
            'metaDesc'  => 'Demandez votre devis gratuit et sans engagement pour un nettoyage classique ou extrême à Terrasson-Lavilledieu. Réponse sous 24h.',
            'services'  => $serviceModel->allWithCategory(),
            'settings'  => $settingModel->allAsMap(),
            'csrfToken' => $this->csrfToken(),
            'errors'    => $errorsJson ? json_decode($errorsJson, true) : [],
            'old'       => $oldJson ? json_decode($oldJson, true) : [],
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

        $firstName   = $this->input('first_name', '');
        $lastName    = $this->input('last_name', '');
        $phone       = $this->input('phone', '');
        $email       = $this->input('email', '');
        $address     = $this->input('address', '');
        $city        = $this->input('city', '');
        $serviceId   = $this->input('service_id', '');
        $surface     = $this->input('surface_m2', '');
        $description = $this->input('description', '');
        $desiredDate = $this->input('desired_date', '');

        $errors = [];
        if ($firstName === '' || $lastName === '') {
            $errors[] = "Merci d'indiquer votre nom et votre prénom.";
        }
        if ($phone === '' || mb_strlen(preg_replace('/\D/', '', $phone)) < 9) {
            $errors[] = "Merci d'indiquer un numéro de téléphone valide.";
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Merci d'indiquer une adresse email valide.";
        }
        if ($description === '' || mb_strlen($description) < 10) {
            $errors[] = "Merci de décrire brièvement votre besoin (10 caractères minimum).";
        }

        if (!empty($errors)) {
    $isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
        return;
    }
    $_SESSION['flash']['quote_errors'] = json_encode($errors, JSON_UNESCAPED_UNICODE);
    $_SESSION['flash']['quote_old'] = json_encode(
        compact('firstName', 'lastName', 'phone', 'email', 'address', 'city', 'serviceId', 'surface', 'description', 'desiredDate'),
        JSON_UNESCAPED_UNICODE
    );
    $this->back();
    return;
}

        $quoteModel = new QuoteRequest();
        $reference = $quoteModel->generateReference();

        $quoteId = $quoteModel->create([
            'reference'    => $reference,
            'first_name'   => $firstName,
            'last_name'    => $lastName,
            'phone'        => $phone,
            'email'        => $email,
            'address'      => $address !== '' ? $address : null,
            'city'         => $city !== '' ? $city : null,
            'service_id'   => $serviceId !== '' ? (int) $serviceId : null,
            'surface_m2'   => $surface !== '' ? (float) $surface : null,
            'description'  => $description,
            'desired_date' => $desiredDate !== '' ? $desiredDate : null,
            'ip_address'   => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        $this->handlePhotoUploads($quoteModel, $quoteId);

        if ($isAjax) {
            $this->json(['success' => true, 'reference' => $reference]);
            return;
        }

        $_SESSION['last_quote_reference'] = $reference;
        $isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'reference' => $reference], JSON_UNESCAPED_UNICODE);
    return;
}
$this->redirect('/devis/merci');
    }
    public function thankYou(): void
    {
        $settingModel = new Setting();
        $reference = $_SESSION['last_quote_reference'] ?? null;
        unset($_SESSION['last_quote_reference']);

        $this->render('quote/thank-you', [
            'pageTitle' => 'Demande envoyée — Extrême Nettoyage 19',
            'metaDesc'  => 'Votre demande de devis a bien été envoyée à Extrême Nettoyage 19.',
            'settings'  => $settingModel->allAsMap(),
            'reference' => $reference,
        ]);
    }

    /**
     * Traite les photos jointes (optionnelles) à la demande de devis.
     * Champ input file : name="photos[]" multiple.
     */
    private function handlePhotoUploads(QuoteRequest $quoteModel, int $quoteId): void
    {
        if (empty($_FILES['photos']) || empty($_FILES['photos']['name'][0])) {
            return;
        }

        if (!is_dir(UPLOAD_QUOTES_DIR)) {
            @mkdir(UPLOAD_QUOTES_DIR, 0755, true);
        }

        $count = count($_FILES['photos']['name']);
        for ($i = 0; $i < $count && $i < 5; $i++) {
            if ($_FILES['photos']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }
            $tmpPath = $_FILES['photos']['tmp_name'][$i];
            $mimeType = mime_content_type($tmpPath) ?: '';
            if (!in_array($mimeType, ALLOWED_IMAGE_TYPES, true)) {
                continue;
            }
            if ($_FILES['photos']['size'][$i] > MAX_UPLOAD_SIZE) {
                continue;
            }

            $originalName = $_FILES['photos']['name'][$i];
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $safeExtension = in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) ? $extension : 'jpg';
            $fileName = 'devis-' . $quoteId . '-' . bin2hex(random_bytes(6)) . '.' . $safeExtension;
            $destination = UPLOAD_QUOTES_DIR . $fileName;

            if (move_uploaded_file($tmpPath, $destination)) {
                $quoteModel->addPhoto($quoteId, 'uploads/quotes/' . $fileName, $originalName);
            }
        }
    }
}
