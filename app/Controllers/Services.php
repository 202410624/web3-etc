<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Services extends BaseController
{
    protected $helpers = ['url'];

    public function show(string $slug): string
    {
        $service = (new ServiceModel())->find($slug);

        if ($service === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('services/show', [
            'service' => $service,
            'slug' => $slug,
            'pageTitle' => lang('Site.' . $slug) . ' | November Digital Agency',
            'homeUrl' => base_url(),
            'activeSection' => 'services',
        ]);
    }
}
