<?php

namespace App\Controllers\Admin;

use App\Models\AsesorModel;

class Asesors extends BaseAdmin
{
    protected AsesorModel $model;

    public function __construct()
    {
        $this->model = new AsesorModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('registration', $q)
                ->orLike('address', $q)
                ->groupEnd();
        }

        $list  = $builder->paginate(15, 'asesors');
        $pager = $this->model->pager;

        return $this->adminView('admin/asesors/index', [
            'pageTitle'    => 'Asesor',
            'currentRoute' => 'asesors',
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
        return $this->adminView('admin/asesors/form', [
            'pageTitle'    => 'Tambah Asesor',
            'currentRoute' => 'asesors',
            'item'         => null,
            'mode'         => 'create',
        ]);
    }

    public function edit($id = null)
    {
        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/asesors')->with('error', 'Asesor tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $id);
        }

        return $this->adminView('admin/asesors/form', [
            'pageTitle'    => 'Edit Asesor',
            'currentRoute' => 'asesors',
            'item'         => $item,
            'mode'         => 'edit',
        ]);
    }

    protected function save(?int $id = null)
    {
        $data = [
            'name'         => trim((string) $this->request->getPost('name')),
            'registration' => trim((string) $this->request->getPost('registration')),
            'address'      => trim((string) $this->request->getPost('address')) ?: null,
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'   => (int) $this->request->getPost('sort_order'),
        ];

        $ok = $id ? $this->model->update($id, $data) : $this->model->insert($data, false);

        if (! $ok) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        return redirect()->to('admin/asesors')
            ->with('success', $id ? 'Asesor berhasil diperbarui.' : 'Asesor berhasil ditambahkan.');
    }

    public function delete($id = null)
    {
        if (! $this->model->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus.');
        }
        return redirect()->to('admin/asesors')->with('success', 'Asesor dihapus.');
    }
}