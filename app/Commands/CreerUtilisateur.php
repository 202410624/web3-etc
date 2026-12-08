<?php

namespace App\Commands;

use App\Models\UtilisateurModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreerUtilisateur extends BaseCommand
{
    protected $group = 'November';
    protected $name = 'utilisateur:creer';
    protected $description = 'Crée un compte et génère son mot de passe.';
    protected $usage = 'utilisateur:creer <nom_utilisateur>';

    public function run(array $params): int
    {
        $nom = $params[0] ?? '';
        if (!preg_match('/\A[a-zA-Z0-9._-]{1,100}\z/', $nom)) {
            CLI::error('Indiquez un nom utilisateur contenant des lettres, chiffres, points, tirets ou underscores.');

            return EXIT_ERROR;
        }

        $utilisateurs = new UtilisateurModel();
        if ($utilisateurs->trouverParNomUtilisateur($nom) !== null) {
            CLI::error('Ce nom utilisateur existe déjà.');

            return EXIT_ERROR;
        }

        $motDePasse = bin2hex(random_bytes(16));
        $id = $utilisateurs->insert([
            'nom_utilisateur' => $nom,
            'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
        ]);
        if ($id === false) {
            CLI::error('Impossible de créer le compte.');

            return EXIT_ERROR;
        }

        CLI::write('Nom utilisateur : ' . $nom);
        CLI::write('Mot de passe : ' . $motDePasse);

        return EXIT_SUCCESS;
    }
}
