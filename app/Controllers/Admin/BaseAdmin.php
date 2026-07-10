<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;

abstract class BaseAdmin extends BaseController
{
    protected $helpers = ['form', 'url', 'text'];
    protected ?array $currentUser = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $userId = session()->get('admin_id');
        if ($userId) {
            $this->currentUser = (new UserModel())->find($userId);
        }
    }

    protected function adminView(string $view, array $data = []): string
    {
        $data['currentUser']  = $this->currentUser;
        $data['currentRoute'] = $data['currentRoute'] ?? service('uri')->getSegment(2, '');
        return view($view, $data);
    }

    /**
     * Handle image upload with fallback to manual path input.
     *
     * Logic:
     *   - If user uploaded a file via `<field>_file` and it's valid → save to public/assets/uploads/<subfolder>/, return relative path.
     *   - Otherwise, return value of POST `<field>` (manual path) or $fallback (current saved path on edit).
     *
     * Throws RuntimeException on invalid file (caller redirects with error).
     */
    protected function handleImageUpload(string $field, string $subfolder, ?string $fallback = null): ?string
    {
        $file = $this->request->getFile($field . '_file');

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            // Whitelist by MIME → ekstensi (cegah upload .php yang direname .jpg)
            $mimeToExt = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'image/gif'  => 'gif',
            ];
            $mime = $file->getMimeType();
            if (! isset($mimeToExt[$mime])) {
                throw new RuntimeException('Format gambar tidak didukung (gunakan JPG/PNG/WEBP/GIF).');
            }
            if ($file->getSize() > 5 * 1024 * 1024) {
                throw new RuntimeException('Ukuran gambar maksimal 5 MB.');
            }

            $dir = FCPATH . 'assets/uploads/' . trim($subfolder, '/');
            if (! is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }

            $newName = bin2hex(random_bytes(8)) . '.' . $mimeToExt[$mime];
            $file->move($dir, $newName);

            return 'assets/uploads/' . trim($subfolder, '/') . '/' . $newName;
        }

        $manual = trim((string) $this->request->getPost($field));
        return $manual !== '' ? $manual : $fallback;
    }

    protected function requireSuperadmin(): void
    {
        if (($this->currentUser['role'] ?? '') !== 'superadmin') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses ditolak.');
        }
    }
}
