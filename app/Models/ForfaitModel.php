<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ForfaitModel extends Model
{
    protected $table         = 'forfait';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nom', 'prix', 'liste_caracteristique'];

    public function catalogue(): array
    {
        $forfaits = $this->orderBy('id', 'ASC')->findAll();

        foreach ($forfaits as &$forfait) {
            $caracteristiques = json_decode($forfait['liste_caracteristique'], true);
            $forfait['caracteristiques'] = $this->formaterCaracteristiques((array) $caracteristiques);
        }

        return $forfaits;
    }

    private function formaterCaracteristiques(array $caracteristiques): array
    {
        $ordre = ['band-width' => 0, 'memory' => 1, 'support' => 2, 'upd' => 3];
        uksort($caracteristiques, static fn ($a, $b) => ($ordre[$a] ?? 4) <=> ($ordre[$b] ?? 4));

        $lignes = [];
        foreach ($caracteristiques as $texte) {
            if (!is_string($texte) || trim($texte) === '') {
                continue;
            }

            $texte = trim($texte);
            // Keep the template's two-line display for the labels in the existing catalogue.
            if (preg_match('/^(.+)\s+(BAND WID?TH|MEMORY)$/i', $texte, $parties)) {
                $cle = str_starts_with(strtoupper($parties[2]), 'BAND') ? 'bandwidth' : 'memory';
                $lignes[] = [$this->localiserValeur($parties[1]), lang('Site.' . $cle)];
            } elseif (preg_match('/^(SUPPORT|UPDATE)\s+(.+)$/i', $texte, $parties)) {
                $lignes[] = [lang('Site.' . strtolower($parties[1])), $this->localiserValeur($parties[2])];
            } else {
                $lignes[] = [$texte, ''];
            }
        }

        return $lignes;
    }

    private function localiserValeur(string $valeur): string
    {
        if (preg_match('/^([\d,]+)\s+(GB|HOURS?|MINS?)$/i', $valeur, $parties)) {
            $cle = match (strtoupper($parties[2])) {
                'GB' => 'gigabytes',
                'HOUR', 'HOURS' => 'hours',
                'MIN', 'MINS' => 'minutes',
            };

            return lang('Site.' . $cle, [(int) str_replace(',', '', $parties[1])]);
        }

        if (strcasecmp($valeur, 'free') === 0) {
            return lang('Site.free');
        }

        if (preg_match('/^\$([\d]+(?:\.\d+)?)$/', $valeur, $parties)) {
            return lang('Site.updatePriceFormat', [(float) $parties[1]]);
        }

        return $valeur;
    }
}
