<?php

namespace App\Filters;

use CodeIgniter\Filters\SecureHeaders as BaseSecureHeaders;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Header keamanan respon HTTP.
 *
 * 'unsafe-inline' pada script-src/style-src masih dipakai karena banyak view
 * memakai inline handler (onsubmit/onerror) dan inline <style>/style=. Setelah
 * itu dirapikan ke addEventListener + class CSS, ganti ke nonce/hash dan
 * hapus 'unsafe-inline'.
 */
class SecureHeaders extends BaseSecureHeaders
{
    protected $headers = [
        'X-Frame-Options'                   => 'SAMEORIGIN',
        'X-Content-Type-Options'            => 'nosniff',
        'X-Permitted-Cross-Domain-Policies' => 'none',
        'Referrer-Policy'                   => 'strict-origin-when-cross-origin',
        'Cross-Origin-Opener-Policy'        => 'same-origin',
        'Permissions-Policy'                => 'camera=(), microphone=(), geolocation=(), interest-cohort=(), browsing-topics=()',
        'Content-Security-Policy'           => "default-src 'self'; "
            . "script-src 'self' 'unsafe-inline'; "
            . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
            . "font-src 'self' https://fonts.gstatic.com data:; "
            . "img-src 'self' data: https:; "
            . "connect-src 'self'; "
            . "frame-ancestors 'self'; "
            . "frame-src 'self'; "
            . "base-uri 'self'; "
            . "form-action 'self'; "
            . "object-src 'none'",
    ];

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        if ($request instanceof IncomingRequest && $request->isSecure()) {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return parent::after($request, $response, $arguments);
    }
}
