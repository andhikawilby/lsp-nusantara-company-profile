<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

class Users extends BaseAdmin
{
    protected UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index(): string
    {
        $this->requireSuperadmin();

        $q = trim((string) $this->request->getGet('q'));

        $builder = $this->model->orderBy('id', 'ASC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('email', $q)
                ->orLike('username', $q)
                ->groupEnd();
        }

        $list  = $builder->paginate(15, 'users');
        $pager = $this->model->pager;

        return $this->adminView('admin/users/index', [
            'pageTitle'    => 'Manage User',
            'currentRoute' => 'users',
            'list'         => $list,
            'pager'        => $pager,
            'q'            => $q,
        ]);
    }

    public function create()
    {
        $this->requireSuperadmin();

        if ($this->request->getMethod() === 'POST') {
            return $this->save();
        }
        return $this->adminView('admin/users/form', [
            'pageTitle'    => 'Tambah User',
            'currentRoute' => 'users',
            'item'         => null,
            'mode'         => 'create',
        ]);
    }

    public function edit($id = null)
    {
        $this->requireSuperadmin();

        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/users')->with('error', 'User tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $id);
        }

        return $this->adminView('admin/users/form', [
            'pageTitle'    => 'Edit User',
            'currentRoute' => 'users',
            'item'         => $item,
            'mode'         => 'edit',
        ]);
    }

    protected function save(?int $id = null)
    {
        $data = [
            'name'      => trim((string) $this->request->getPost('name')),
            'email'     => trim((string) $this->request->getPost('email')),
            'username'  => trim((string) $this->request->getPost('username')),
            'role'      => $this->request->getPost('role') ?: 'admin',
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $newPassword = (string) $this->request->getPost('password');

        if (! $id) {
            // Create — password required
            if (strlen($newPassword) < 8) {
                return redirect()->back()->withInput()
                    ->with('error', 'Password minimal 8 karakter.');
            }
            $data['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);

            $newId = $this->model->insert($data, true);
            if (! $newId) {
                return redirect()->back()->withInput()
                    ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
            }
            return redirect()->to('admin/users')->with('success', 'User ditambahkan.');
        }

        // Edit — password optional, only update if filled
        if ($newPassword !== '') {
            if (strlen($newPassword) < 8) {
                return redirect()->back()->withInput()
                    ->with('error', 'Password minimal 8 karakter.');
            }
            $data['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        // Prevent deactivating self
        if ($id === (int) $this->currentUser['id'] && empty($data['is_active'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }

        if (! $this->model->update($id, $data)) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        return redirect()->to('admin/users')->with('success', 'User diperbarui.');
    }

    public function delete($id = null)
    {
        $this->requireSuperadmin();

        $id = (int) $id;
        if ($id === (int) $this->currentUser['id']) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        if (! $this->model->delete($id)) {
            return redirect()->back()->with('error', 'Gagal menghapus user.');
        }

        return redirect()->to('admin/users')->with('success', 'User dihapus.');
    }
}
