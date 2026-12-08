<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class LocaleFilter implements FilterInterface
{
    private const COOKIE = 'november_locale';

    public function before(RequestInterface $request, $arguments = null): void
    {
        if (!$request instanceof IncomingRequest) {
            return;
        }

        $app = config('App');
        $choix = $request->is('get') ? $request->getGet('lang') : null;
        $locale = in_array($choix, $app->supportedLocales, true) ? $choix : $request->getCookie(self::COOKIE);
        $locale = in_array($locale, $app->supportedLocales, true) ? $locale : $app->defaultLocale;

        $request->setLocale($locale);
        service('language')->setLocale($locale);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void
    {
        if (!$request instanceof IncomingRequest) {
            return;
        }

        $locale = $request->getLocale();
        $response->setHeader('Content-Language', $locale);

        if ($request->is('get') && $request->getGet('lang') === $locale) {
            $response->setCookie(self::COOKIE, $locale, 365 * 86400, secure: $request->isSecure(), httponly: true, samesite: 'Lax');
        }
    }
}
