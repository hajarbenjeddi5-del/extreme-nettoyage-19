<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;
use App\Models\Setting;

class ContactController extends Controller
{
    public function index(): void
    {
        $settingModel = new Setting();

        $errorsJson = $this->getFlash('contact_errors');
        $oldJson = $this->getFlash('contact_old');

        $this->render('contact/index', [
            'pageTitle' => 'Contact — Extrême Nettoyage 19',
            'metaDesc'  => 'Contactez Extrême Nettoyage 19 à Terrasson-Lavilledieu. : téléphone, WhatsApp, email ou formulaire en ligne. Nous répondons rapidement à toutes vos demandes.',
            'settings'  => $settingModel->allAsMap(),
            'csrfToken' => $this->csrfToken(),
            'errors'    => $errorsJson ? json_decode($errorsJson, true) : [],
            'old'       => $oldJson ? json_decode($oldJson, true) : [],
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $fullName = $this->input('full_name', '');
        $email    = $this->input('email', '');
        $phone    = $this->input('phone', '');
        $subject  = $this->input('subject', '');
        $message  = $this->input('message', '');

        $errors = [];
        if ($fullName === '' || mb_strlen($fullName) < 2) {
            $errors[] = "Merci d'indiquer votre nom complet.";
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Merci d'indiquer une adresse email valide.";
        }
        if ($message === '' || mb_strlen($message) < 10) {
            $errors[] = "Votre message doit contenir au moins 10 caractères.";
        }

        if (!empty($errors)) {
            $_SESSION['flash']['contact_errors'] = json_encode($errors, JSON_UNESCAPED_UNICODE);
            $_SESSION['flash']['contact_old'] = json_encode(compact('fullName', 'email', 'phone', 'subject', 'message'), JSON_UNESCAPED_UNICODE);
            $this->back();
            return;
        }

        $contactModel = new Contact();
        $contactModel->create([
            'full_name'  => $fullName,
            'email'      => $email,
            'phone'      => $phone !== '' ? $phone : null,
            'subject'    => $subject !== '' ? $subject : null,
            'message'    => $message,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        $this->flash('success', 'Votre message a bien été envoyé. Notre équipe vous répondra dans les meilleurs délais.');
        $this->redirect('/contact');
    }
}
