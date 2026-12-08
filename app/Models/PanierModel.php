<?php

namespace App\Models;

class PanierModel
{
    public function ajouter(int $id): bool
    {
        $forfait = (new ForfaitModel())->find($id);
        if ($forfait === null || $forfait['prix'] === null) {
            return false;
        }

        $session = session();
        $quantites = $session->get('panier') ?? [];
        $quantites[$id] = ($quantites[$id] ?? 0) + 1;
        $session->set('panier', $quantites);

        return true;
    }

    public function contenu(): array
    {
        $quantites = session()->get('panier') ?? [];
        $lignes = [];
        $total = 0;

        if ($quantites !== []) {
            $forfaits = (new ForfaitModel())->whereIn('id', array_keys($quantites))->where('prix IS NOT NULL', null, false)->orderBy('id')->findAll();
            foreach ($forfaits as $forfait) {
                $quantite = $quantites[$forfait['id']];
                $prix = (int) round((float) $forfait['prix'] * 100);
                $lignes[] = [
                    'nom' => $forfait['nom'],
                    'quantite' => $quantite,
                    'prix' => $prix,
                    'sousTotal' => $prix * $quantite,
                ];
                $total += $prix * $quantite;
            }
        }

        return ['lignes' => $lignes, 'total' => $total];
    }
}
