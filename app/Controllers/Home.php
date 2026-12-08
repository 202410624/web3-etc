<?php

namespace App\Controllers;

use App\Models\ForfaitModel;
use App\Models\ServiceModel;

class Home extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index(): string
    {
        $modeleService = new ServiceModel();
        $modeleForfait = new ForfaitModel();

        $donnees = [
            'services' => $modeleService->all(),
            'forfaits' => $modeleForfait->catalogue(),
        ];

        return view('home/index', $donnees);
    }
}
