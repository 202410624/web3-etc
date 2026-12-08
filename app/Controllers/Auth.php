<?php

namespace App\Controllers;

use App\Models\PanierModel;
use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
	public function connexion(): string|RedirectResponse
	{
		if (session()->has('utilisateur_id')) {
			return redirect()->to(base_url('panier'));
		}

		return view('auth/connexion', [
			'pageTitle' => lang('Site.signIn') . ' | November Digital Agency',
			'homeUrl' => base_url(),
		]);
	}

	public function traiterConnexion(): RedirectResponse
	{
		$nom         = $this->request->getPost('nom_utilisateur');
		$motDePasse  = $this->request->getPost('mot_de_passe');
		$utilisateur = null;
		if (is_string($nom) && is_string($motDePasse) && strlen($nom) <= 100 && strlen($motDePasse) <= 255) {
			$modele = new UtilisateurModel();
			$utilisateur = $modele->trouverParNomUtilisateur(trim($nom));
		}

		if ($utilisateur === null || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
			return redirect()->to(base_url('connexion'))->with('error', 'Site.invalidCredentials');
		}

		$session = session();
		$session->regenerate(true);
		$session->set('utilisateur_id', $utilisateur['id']);
		$id = $session->get('forfait_en_attente');
		$session->remove('forfait_en_attente');

		$redirection = redirect()->to(base_url('panier'));
		if ($id === null) {
			return $redirection;
		}

		return (new PanierModel())->ajouter($id)
			? $redirection->with('success', 'Site.addedPlan')
			: $redirection->with('error', 'Site.unavailablePlan');
	}

	public function deconnexion(): RedirectResponse
	{
		session()->destroy();

		return redirect()->to(base_url());
	}
}
