<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\PanierModel;
use CodeIgniter\HTTP\RedirectResponse;

class Panier extends BaseController
{
    public function index(): string
    {
        $modele = new PanierModel();

        $donnees = $modele->contenu() + [
            'pageTitle'     => lang('Site.cart') . ' | November Digital Agency',
            'homeUrl'       => base_url(),
            'activeSection' => 'pricing',
        ];

        return view('panier/index', $donnees);
    }

    public function ajouter(): RedirectResponse
    {
        $id = filter_var($this->request->getPost('forfait_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $redirection = redirect()->to(base_url('panier'));

        if ($id === false || !(new PanierModel())->ajouter($id)) {
            return $redirection->with('error', 'Site.unavailablePlan');
        }

        return $redirection->with('success', 'Site.addedPlan');
    }
}
