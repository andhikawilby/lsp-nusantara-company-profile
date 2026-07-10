<?php

namespace App\Controllers\Admin;

use App\Models\NewsModel;
use App\Services\HtmlSanitizer;

class News extends BaseAdmin
{
    protected NewsModel $model;

    public function __construct()
    {
        $this->model = new NewsModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = $this->model->orderBy('date_iso', 'DESC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('title', $q)
                ->orLike('slug', $q)
                ->orLike('category', $q)
                ->groupEnd();
        }

        $perPage = 15;
        $news    = $builder->paginate($perPage, 'news');
        $pager   = $this->model->pager;

        return $this->adminView('admin/news/index', [
            'pageTitle'    => 'Berita',
            'currentRoute' => 'news',
            'news'         => $news,
            'pager'        => $pager,
            'q'            => $q,
        ]);
    }

    public function create()
    {
        if ($this->request->getMethod() === 'POST') {
            return $this->save();
        }

        return $this->adminView('admin/news/form', [
            'pageTitle'    => 'Tambah Berita',
            'currentRoute' => 'news',
            'item'         => null,
            'mode'         => 'create',
        ]);
    }

    public function edit($id = null)
    {
        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/news')->with('error', 'Berita tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $id);
        }

        return $this->adminView('admin/news/form', [
            'pageTitle'    => 'Edit Berita',
            'currentRoute' => 'news',
            'item'         => $item,
            'mode'         => 'edit',
        ]);
    }

    protected function save(?int $id = null)
    {
        try {
            $current = $id ? ($this->model->find($id)['image'] ?? null) : null;
            $imagePath = $this->handleImageUpload('image', 'news', $current);
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $data = [
            'slug'             => trim((string) $this->request->getPost('slug')),
            'title'            => trim((string) $this->request->getPost('title')),
            'category'         => trim((string) $this->request->getPost('category')),
            'date_iso'         => $this->request->getPost('date_iso'),
            'date_label'       => $this->request->getPost('date_label') ?: null,
            'author'           => $this->request->getPost('author') ?: null,
            'reading'          => $this->request->getPost('reading') ?: null,
            'excerpt'          => trim((string) $this->request->getPost('excerpt')),
            'image'            => $imagePath,
            'body'             => HtmlSanitizer::clean((string) $this->request->getPost('body')),
            'meta_title'       => $this->request->getPost('meta_title') ?: null,
            'meta_description' => $this->request->getPost('meta_description') ?: null,
            'is_published'     => $this->request->getPost('is_published') ? 1 : 0,
        ];

        if ($id) {
            $ok = $this->model->update($id, $data);
        } else {
            $ok = $this->model->insert($data, false);
        }

        if (! $ok) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        return redirect()->to('admin/news')
            ->with('success', $id ? 'Berita berhasil diperbarui.' : 'Berita berhasil ditambahkan.');
    }

    public function delete($id = null)
    {
        if (! $this->model->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus berita.');
        }
        return redirect()->to('admin/news')->with('success', 'Berita dihapus.');
    }
}
