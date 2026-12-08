<?php

namespace App\Models;

use CodeIgniter\Model;

class UtilisateurModel extends Model
{
	protected $table         = 'utilisateur';
	protected $primaryKey    = 'id';
	protected $allowedFields = ['nom_utilisateur', 'mot_de_passe'];

	public function trouverParNomUtilisateur(string $nom): array|null
	{
		return $this->where('nom_utilisateur', $nom)->first();
	}
}
