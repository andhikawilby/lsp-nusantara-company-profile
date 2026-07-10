<?php

namespace App\Controllers\Admin;

use App\Models\PartnerModel;

class Partners extends BaseAdmin
{
    protected PartnerModel $model;

    public function __construct()
    {
        $this->model = new PartnerModel();
    }

    public function index(): string
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (string) $this->request->getGet('category');

        $builder = $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('subtitle', $q)
                ->groupEnd();
        }
        if ($category !== '') {
            $builder->where('category', $category);
        }

        $list  = $builder->paginate(20, 'partners');
        $pager = $this->model->pager;

        return $this->adminView('admin/partners/index', [
            'pageTitle'    => 'Mitra & Partner',
            'currentRoute' => 'partners',
            'list'         => $list,
            'pager'        => $pager,
            'q'            => $q,
            'category'     => $category,
            'categories'   => PartnerModel::CATEGORIES,
        ]);
    }

    public function create()
    {
        if ($this->request->getMethod() === 'POST') {
            return $this->save();
        }
        return $this->adminView('admin/partners/form', [
            'pageTitle'    => 'Tambah Mitra',
            'currentRoute' => 'partners',
            'item'         => null,
            'mode'         => 'create',
            'categories'   => PartnerModel::CATEGORIES,
        ]);
    }

    public function edit($id = null)
    {
        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/partners')->with('error', 'Mitra tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $id);
        }

        return $this->adminView('admin/partners/form', [
            'pageTitle'    => 'Edit Mitra',
            'currentRoute' => 'partners',
            'item'         => $item,
            'mode'         => 'edit',
            'categories'   => PartnerModel::CATEGORIES,
        ]);
    }

    protected function save(?int $id = null)
    {
        // Partner logo convention: simpan filename saja, file fisik di public/assets/images/partners/.
        $current  = $id ? ($this->model->find($id)['logo'] ?? null) : null;
        $logoPath = $current;

        $file = $this->request->getFile('logo_file');

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $mimeToExt = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            $mime = $file->getMimeType();
            if (! isset($mimeToExt[$mime])) {
                return redirect()->back()->withInput()->with('error', 'Format logo tidak didukung (JPG/PNG/WEBP/GIF).');
            }
            if ($file->getSize() > 5 * 1024 * 1024) {
                return redirect()->back()->withInput()->with('error', 'Ukuran logo maksimal 5 MB.');
            }
            $dir = FCPATH . 'assets/images/partners';
            if (! is_dir($dir) && ! @mkdir($dir, 0755, true)) {
                return redirect()->back()->withInput()->with('error', 'Tidak bisa membuat folder upload (cek permission ' . $dir . ').');
            }
            $newName = bin2hex(random_bytes(8)) . '.' . $mimeToExt[$mime];
            $file->move($dir, $newName);
            $logoPath = $newName;
        } elseif ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            // User memilih file tapi PHP menolak (size limit, partial upload, dsb).
            // Tanpa cabang ini, error diam-diam jatuh ke fallback manual & user mengira upload sukses.
            return redirect()->back()->withInput()->with('error', 'Upload gagal: ' . $file->getErrorString() . ' (' . $file->getError() . ').');
        } else {
            $manual = trim((string) $this->request->getPost('logo'));
            if ($manual !== '') {
                $logoPath = $manual;
            }
        }

        $data = [
            'name'       => trim((string) $this->request->getPost('name')),
            'subtitle'   => $this->request->getPost('subtitle') ?: null,
            'logo'       => $logoPath,
            'category'   => $this->request->getPost('category') ?: null,
            'website'    => $this->request->getPost('website') ?: null,
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        $ok = $id ? $this->model->update($id, $data) : $this->model->insert($data, false);

        if (! $ok) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        return redirect()->to('admin/partners')
            ->with('success', $id ? 'Mitra diperbarui.' : 'Mitra ditambahkan.');
    }

    public function delete($id = null)
    {
        if (! $this->model->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus.');
        }
        return redirect()->to('admin/partners')->with('success', 'Mitra dihapus.');
    }
}
