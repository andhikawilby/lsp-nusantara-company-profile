<?php

namespace App\Controllers\Admin;

use App\Models\TukModel;

class Tuks extends BaseAdmin
{
    protected TukModel $model;

    public function __construct()
    {
        $this->model = new TukModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('code', $q)
                ->orLike('city', $q)
                ->groupEnd();
        }

        $list  = $builder->paginate(15, 'tuks');
        $pager = $this->model->pager;

        return $this->adminView('admin/tuks/index', [
            'pageTitle'    => 'TUK',
            'currentRoute' => 'tuks',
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
        return $this->adminView('admin/tuks/form', [
            'pageTitle'    => 'Tambah TUK',
            'currentRoute' => 'tuks',
            'item'         => null,
            'mode'         => 'create',
        ]);
    }

    public function edit($id = null)
    {
        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/tuks')->with('error', 'Data tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $id);
        }

        return $this->adminView('admin/tuks/form', [
            'pageTitle'    => 'Edit TUK',
            'currentRoute' => 'tuks',
            'item'         => $item,
            'mode'         => 'edit',
        ]);
    }

    protected function save(?int $id = null)
    {
        $data = [
            'code'       => trim((string) $this->request->getPost('code')),
            'type'       => $this->request->getPost('type'),
            'name'       => trim((string) $this->request->getPost('name')),
            'address'    => trim((string) $this->request->getPost('address')),
            'city'       => trim((string) $this->request->getPost('city')) ?: null,
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        $ok = $id ? $this->model->update($id, $data) : $this->model->insert($data, false);

        if (! $ok) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        return redirect()->to('admin/tuks')
            ->with('success', $id ? 'TUK berhasil diperbarui.' : 'TUK berhasil ditambahkan.');
    }

    public function delete($id = null)
    {
        if (! $this->model->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus.');
        }
        return redirect()->to('admin/tuks')->with('success', 'TUK dihapus.');
    }
}
