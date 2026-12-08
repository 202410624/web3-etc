<?php

namespace App\Controllers;

use App\Models\MessageModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\RedirectResponse;

class Contact extends BaseController
{
    public function envoyer(): RedirectResponse
    {
        $donnees = array_map(
            static fn ($valeur) => is_string($valeur) ? trim($valeur) : null,
            $this->request->getPost(['nom', 'courriel', 'sujet', 'message']),
        );

        $redirection = redirect()->to(base_url() . '#contact');
        if (!$this->validateData($donnees, [
            'nom' => ['label' => lang('Site.name'), 'rules' => 'required|min_length[2]|max_length[120]'],
            'courriel' => ['label' => lang('Site.email'), 'rules' => 'required|valid_email|max_length[254]'],
            'sujet' => ['label' => lang('Site.subject'), 'rules' => 'required|min_length[3]|max_length[150]'],
            'message' => ['label' => lang('Site.message'), 'rules' => 'required|min_length[10]|max_length[500]'],
        ])) {
            return $redirection->withInput();
        }

        try {
            $enregistre = (new MessageModel())->insert($this->validator->getValidated(), false);
        } catch (DatabaseException) {
            $enregistre = false;
        }

        if (!$enregistre) {
            log_message('error', 'Failed to save a contact message.');

            return $redirection->withInput()->with('contact_error', 'Site.contactError');
        }

        return $redirection->with('contact_success', 'Site.contactSuccess');
    }
}
