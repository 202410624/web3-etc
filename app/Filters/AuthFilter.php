<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null): ?RedirectResponse
    {
        $session = session();
        if ($session->has('utilisateur_id')) {
            return null;
        }

        if ($request instanceof IncomingRequest && in_array('commande', $arguments ?? [], true)) {
            $id = filter_var($request->getPost('forfait_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id !== false) {
                $session->set('forfait_en_attente', $id);
            }
        }

        return redirect()->to(base_url('connexion'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void
    {
    }
}
