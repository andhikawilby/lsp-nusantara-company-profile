<?php

namespace App\Controllers\Admin;

use App\Models\CompanyLegalitasModel;
use App\Models\CompanyModel;

class Company extends BaseAdmin
{
    protected CompanyModel $model;
    protected CompanyLegalitasModel $legalitasModel;

    public function __construct()
    {
        $this->model           = new CompanyModel();
        $this->legalitasModel  = new CompanyLegalitasModel();
    }

    public function edit()
    {
        $company = $this->model->getSingleton();
        if (! $company) {
            return $this->createDefault();
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $company['id']);
        }

        return $this->adminView('admin/company/edit', [
            'pageTitle'    => 'Pengaturan Perusahaan',
            'currentRoute' => 'company',
            'item'         => $company,
            'legalitas'    => $this->legalitasModel->forCompany((int) $company['id']),
        ]);
    }

    protected function createDefault()
    {
        $id = $this->model->insert([
            'name'         => 'LSP Energi Nusantara',
            'sectors'      => json_encode(['Energi']),
            'misi'         => json_encode([]),
            'images'       => json_encode([]),
        ], true);

        return redirect()->to('admin/company/edit')
            ->with('success', 'Data perusahaan kosong, baris default dibuat.');
    }

    protected function save(int $id)
    {
        $sectors = array_filter(array_map('trim', explode(',', (string) $this->request->getPost('sectors'))));
        $misiRaw = (string) $this->request->getPost('misi');
        $misi    = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $misiRaw) ?: []));

        // Existing saved images (so unchanged keys keep their value on edit)
        $existing = json_decode($this->model->find($id)['images'] ?? '{}', true) ?: [];

        $imagesPosted = $this->request->getPost('images') ?? [];
        $imageKeys    = ['hero_bg','hero_pic','og','detail_bg','detail_pic1','detail_pic2','detail_pic3'];
        $images       = [];

        foreach ($imageKeys as $key) {
            $file = $this->request->getFile("images_file.$key");
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                try {
                    $mimeToExt = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
                    $mime = $file->getMimeType();
                    if (! isset($mimeToExt[$mime])) {
                        throw new \RuntimeException("Format gambar untuk '$key' tidak didukung.");
                    }
                    if ($file->getSize() > 5 * 1024 * 1024) {
                        throw new \RuntimeException("Ukuran gambar untuk '$key' maksimal 5 MB.");
                    }
                    $dir = FCPATH . 'assets/uploads/company';
                    if (! is_dir($dir)) @mkdir($dir, 0755, true);
                    $newName = bin2hex(random_bytes(8)) . '.' . $mimeToExt[$mime];
                    $file->move($dir, $newName);
                    $images[$key] = 'assets/uploads/company/' . $newName;
                    continue;
                } catch (\RuntimeException $e) {
                    return redirect()->back()->withInput()->with('error', $e->getMessage());
                }
            }

            $manual = trim((string) ($imagesPosted[$key] ?? ''));
            if ($manual !== '') {
                $images[$key] = $manual;
            } elseif (! empty($existing[$key])) {
                $images[$key] = $existing[$key];
            }
        }

        $data = [
            'name'            => trim((string) $this->request->getPost('name')),
            'license_number'  => $this->request->getPost('license_number') ?: null,
            'sk_number'       => $this->request->getPost('sk_number') ?: null,
            'type'            => $this->request->getPost('type') ?: null,
            'address'         => $this->request->getPost('address') ?: null,
            'email'           => $this->request->getPost('email') ?: null,
            'phone_primary'   => $this->request->getPost('phone_primary') ?: null,
            'phone_secondary' => $this->request->getPost('phone_secondary') ?: null,
            'sectors'         => json_encode(array_values($sectors), JSON_UNESCAPED_UNICODE),
            'tagline'         => $this->request->getPost('tagline') ?: null,
            'hero_title'      => $this->request->getPost('hero_title') ?: null,
            'hero_subtitle'   => $this->request->getPost('hero_subtitle') ?: null,
            'established'     => $this->request->getPost('established') ?: null,
            'visi'            => $this->request->getPost('visi') ?: null,
            'misi'            => json_encode(array_values($misi), JSON_UNESCAPED_UNICODE),
            'images'          => json_encode($images, JSON_UNESCAPED_UNICODE),
        ];

        if (! $this->model->update($id, $data)) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        return redirect()->to('admin/company/edit')
            ->with('success', 'Data perusahaan berhasil disimpan.');
    }

    // ── Legalitas (nested) ───────────────────────────────────────

    public function legalitasCreate()
    {
        $company = $this->model->getSingleton();
        if (! $company) {
            return redirect()->to('admin/company/edit')->with('error', 'Buat data perusahaan dulu.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->legalitasSave((int) $company['id']);
        }

        return $this->adminView('admin/company/legalitas_form', [
            'pageTitle'    => 'Tambah Legalitas',
            'currentRoute' => 'company',
            'item'         => null,
            'mode'         => 'create',
            'companyId'    => (int) $company['id'],
        ]);
    }

    public function legalitasEdit($id = null)
    {
        $item = $this->legalitasModel->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/company/edit')->with('error', 'Legalitas tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->legalitasSave((int) $item['company_id'], (int) $id);
        }

        return $this->adminView('admin/company/legalitas_form', [
            'pageTitle'    => 'Edit Legalitas',
            'currentRoute' => 'company',
            'item'         => $item,
            'mode'         => 'edit',
            'companyId'    => (int) $item['company_id'],
        ]);
    }

    protected function legalitasSave(int $companyId, ?int $id = null)
    {
        $data = [
            'company_id' => $companyId,
            'title'      => trim((string) $this->request->getPost('title')),
            'label'      => trim((string) $this->request->getPost('label')),
            'value'      => trim((string) $this->request->getPost('value')),
            'issuer'     => $this->request->getPost('issuer') ?: null,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        $ok = $id ? $this->legalitasModel->update($id, $data) : $this->legalitasModel->insert($data, false);

        if (! $ok) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->legalitasModel->errors()));
        }

        return redirect()->to('admin/company/edit')
            ->with('success', $id ? 'Legalitas diperbarui.' : 'Legalitas ditambahkan.');
    }

    public function legalitasDelete($id = null)
    {
        if (! $this->legalitasModel->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus.');
        }
        return redirect()->to('admin/company/edit')->with('success', 'Legalitas dihapus.');
    }
}
