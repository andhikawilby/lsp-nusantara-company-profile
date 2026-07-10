<?php

namespace App\Controllers\Admin;

use App\Models\TestimonialModel;

class Testimonials extends BaseAdmin
{
    protected TestimonialModel $model;

    public function __construct()
    {
        $this->model = new TestimonialModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('role', $q)
                ->orLike('content', $q)
                ->groupEnd();
        }

        $list  = $builder->paginate(15, 'testi');
        $pager = $this->model->pager;

        return $this->adminView('admin/testimonials/index', [
            'pageTitle'    => 'Testimoni',
            'currentRoute' => 'testimonials',
            'list'         => $list,
            'pager'        => $pager,
            'q'            => $q,
        ]);
    }

    public function create()
    {
        if ($this->request->getMethod() === 'POST') {
            return $this->save();
        }
        return $this->adminView('admin/testimonials/form', [
            'pageTitle'    => 'Tambah Testimoni',
            'currentRoute' => 'testimonials',
            'item'         => null,
            'mode'         => 'create',
        ]);
    }

    public function edit($id = null)
    {
        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/testimonials')->with('error', 'Testimoni tidak ditemukan.');
        }
        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $id);
        }
        return $this->adminView('admin/testimonials/form', [
            'pageTitle'    => 'Edit Testimoni',
            'currentRoute' => 'testimonials',
            'item'         => $item,
            'mode'         => 'edit',
        ]);
    }

    protected function save(?int $id = null)
    {
        try {
            $current = $id ? ($this->model->find($id)['image'] ?? null) : null;
            $imagePath = $this->handleImageUpload('image', 'testimonials', $current);
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $data = [
            'name'        => trim((string) $this->request->getPost('name')),
            'role'        => trim((string) $this->request->getPost('role')),
            'content'     => trim((string) $this->request->getPost('content')),
            'image'       => $imagePath,
            'rating'      => (int) ($this->request->getPost('rating') ?: 5),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => (int) $this->request->getPost('sort_order'),
        ];

        $ok = $id ? $this->model->update($id, $data) : $this->model->insert($data, false);

        if (! $ok) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        return redirect()->to('admin/testimonials')
            ->with('success', $id ? 'Testimoni diperbarui.' : 'Testimoni ditambahkan.');
    }

    public function delete($id = null)
    {
        if (! $this->model->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus.');
        }
        return redirect()->to('admin/testimonials')->with('success', 'Testimoni dihapus.');
    }
}
