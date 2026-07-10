<?php

namespace App\Controllers\Admin;

use App\Models\SchemeModel;
use App\Models\SchemeRequirementModel;
use App\Models\SchemeUnitModel;

class Schemes extends BaseAdmin
{
    protected SchemeModel $model;
    protected SchemeUnitModel $unitModel;
    protected SchemeRequirementModel $reqModel;

    public function __construct()
    {
        $this->model     = new SchemeModel();
        $this->unitModel = new SchemeUnitModel();
        $this->reqModel  = new SchemeRequirementModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('code', $q)
                ->orLike('slug', $q)
                ->groupEnd();
        }

        $list  = $builder->paginate(15, 'schemes');
        $pager = $this->model->pager;

        return $this->adminView('admin/schemes/index', [
            'pageTitle'    => 'Skema Sertifikasi',
            'currentRoute' => 'schemes',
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

        return $this->adminView('admin/schemes/form', [
            'pageTitle'    => 'Tambah Skema',
            'currentRoute' => 'schemes',
            'item'         => null,
            'mode'         => 'create',
            'units'        => [],
            'requirements' => [],
        ]);
    }

    public function edit($id = null)
    {
        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/schemes')->with('error', 'Skema tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $id);
        }

        return $this->adminView('admin/schemes/form', [
            'pageTitle'    => 'Edit Skema',
            'currentRoute' => 'schemes',
            'item'         => $item,
            'mode'         => 'edit',
            'units'        => $this->unitModel->forScheme((int) $id),
            'requirements' => $this->reqModel->forScheme((int) $id),
        ]);
    }

    protected function save(?int $id = null)
    {
        $data = [
            'slug'        => trim((string) $this->request->getPost('slug')),
            'label'       => $this->request->getPost('label') ?: null,
            'name'        => trim((string) $this->request->getPost('name')),
            'code'        => trim((string) $this->request->getPost('code')),
            'type'        => $this->request->getPost('type') ?: null,
            'price'       => (float) $this->request->getPost('price'),
            'schedule'    => $this->request->getPost('schedule') ?: null,
            'method'      => $this->request->getPost('method') ?: null,
            'description' => $this->request->getPost('description') ?: null,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => (int) $this->request->getPost('sort_order'),
        ];

        if ($id) {
            $ok = $this->model->update($id, $data);
            $schemeId = $id;
        } else {
            $ok = $this->model->insert($data, false);
            $schemeId = $this->model->getInsertID();
        }

        if (! $ok) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan: ' . implode(' ', $this->model->errors()));
        }

        // ── Replace units ──
        $this->unitModel->deleteForScheme((int) $schemeId);
        $unitCodes = $this->request->getPost('unit_code') ?? [];
        $unitNames = $this->request->getPost('unit_name') ?? [];
        $unitRows  = [];
        foreach ($unitCodes as $i => $code) {
            $code = trim((string) $code);
            $name = trim((string) ($unitNames[$i] ?? ''));
            if ($code === '' && $name === '') {
                continue;
            }
            $unitRows[] = [
                'scheme_id'  => $schemeId,
                'code'       => $code,
                'name'       => $name,
                'sort_order' => $i,
            ];
        }
        if (! empty($unitRows)) {
            $this->unitModel->insertBatch($unitRows);
        }

        // ── Replace requirements ──
        $this->reqModel->deleteForScheme((int) $schemeId);
        $reqList = $this->request->getPost('requirement') ?? [];
        $reqRows = [];
        foreach ($reqList as $i => $req) {
            $req = trim((string) $req);
            if ($req === '') {
                continue;
            }
            $reqRows[] = [
                'scheme_id'   => $schemeId,
                'requirement' => $req,
                'sort_order'  => $i,
            ];
        }
        if (! empty($reqRows)) {
            $this->reqModel->insertBatch($reqRows);
        }

        return redirect()->to('admin/schemes')
            ->with('success', $id ? 'Skema diperbarui.' : 'Skema ditambahkan.');
    }

    public function delete($id = null)
    {
        if (! $this->model->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus.');
        }
        return redirect()->to('admin/schemes')->with('success', 'Skema dihapus.');
    }
}
