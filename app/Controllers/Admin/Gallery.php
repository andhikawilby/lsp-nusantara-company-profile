<?php

namespace App\Controllers\Admin;

use App\Models\GalleryModel;

class Gallery extends BaseAdmin
{
    protected GalleryModel $model;

    public function __construct()
    {
        $this->model = new GalleryModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('title', $q)
                ->orLike('description', $q)
                ->groupEnd();
        }

        $list  = $builder->paginate(20, 'gallery');
        $pager = $this->model->pager;

        return $this->adminView('admin/gallery/index', [
            'pageTitle'    => 'Galeri',
            'currentRoute' => 'gallery',
            'list'         => $list,
            'pager'        => $pager,
            'q'            => $q,
        ]);
    }

    public function create()
    {
        if ($this->request->getMethod() === 'POST') return $this->save();
        return $this->adminView('admin/gallery/form', [
            'pageTitle'    => 'Tambah Foto',
            'currentRoute' => 'gallery',
            'item'         => null,
            'mode'         => 'create',
        ]);
    }

    public function edit($id = null)
    {
        $item = $this->model->find((int) $id);
        if (! $item) return redirect()->to('admin/gallery')->with('error', 'Foto tidak ditemukan.');
        if ($this->request->getMethod() === 'POST') return $this->save((int) $id);
        return $this->adminView('admin/gallery/form', [
            'pageTitle'    => 'Edit Foto',
            'currentRoute' => 'gallery',
            'item'         => $item,
            'mode'         => 'edit',
        ]);
    }

    protected function save(?int $id = null)
    {
        try {
            $current = $id ? ($this->model->find($id)['image'] ?? null) : null;
            $imagePath = $this->handleImageUpload('image', 'gallery', $current);
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $data = [
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => $this->request->getPost('description') ?: null,
            'image'       => $imagePath ?? '',
            'category'    => $this->request->getPost('category') ?: null,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => (int) $this->request->getPost('sort_order'),
        ];

        $ok = $id ? $this->model->update($id, $data) : $this->model->insert($data, false);

        if (! $ok) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        return redirect()->to('admin/gallery')
            ->with('success', $id ? 'Foto diperbarui.' : 'Foto ditambahkan.');
    }

    public function delete($id = null)
    {
        if (! $this->model->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus.');
        }
        return redirect()->to('admin/gallery')->with('success', 'Foto dihapus.');
    }
}
