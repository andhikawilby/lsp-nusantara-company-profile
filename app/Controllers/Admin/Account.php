<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

class Account extends BaseAdmin
{
    public function password()
    {
        if ($this->request->getMethod() === 'POST') {
            return $this->changePassword();
        }

        return $this->adminView('admin/account/password', [
            'pageTitle'    => 'Ganti Password',
            'currentRoute' => 'account',
        ]);
    }

    protected function changePassword()
    {
        $rules = [
            'current_password'      => 'required|min_length[3]',
            'new_password'          => 'required|min_length[8]|max_length[100]|differs[current_password]',
            'new_password_confirm'  => 'required|matches[new_password]',
        ];

        $messages = [
            'new_password' => [
                'min_length' => 'Password baru minimal 8 karakter.',
                'differs'    => 'Password baru harus berbeda dengan yang lama.',
            ],
            'new_password_confirm' => [
                'matches' => 'Konfirmasi password tidak cocok.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $userModel = new UserModel();
        $user      = $userModel->find($this->currentUser['id']);

        if (! $user || ! $userModel->verifyPassword($user, (string) $this->request->getPost('current_password'))) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        $userModel->setPassword((int) $user['id'], (string) $this->request->getPost('new_password'));

        return redirect()->to('admin/account/password')
            ->with('success', 'Password berhasil diubah.');
    }

    public function profile()
    {
        if ($this->request->getMethod() === 'POST') {
            return $this->saveProfile();
        }

        return $this->adminView('admin/account/profile', [
            'pageTitle'    => 'Profil Akun',
            'currentRoute' => 'account',
        ]);
    }

    protected function saveProfile()
    {
        $userModel = new UserModel();
        $id        = (int) $this->currentUser['id'];

        $data = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => trim((string) $this->request->getPost('email')),
        ];

        if (! $userModel->update($id, $data)) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $userModel->errors()));
        }

        // Refresh session display name
        session()->set('admin_name', $data['name']);

        return redirect()->to('admin/account/profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
