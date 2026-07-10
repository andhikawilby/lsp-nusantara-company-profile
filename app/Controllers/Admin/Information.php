<?php

namespace App\Controllers\Admin;

use App\Models\InformationFlowModel;
use App\Models\InformationRequirementModel;
use App\Models\InformationRightsObligationModel;

class Information extends BaseAdmin
{
    protected InformationFlowModel $flowModel;
    protected InformationRequirementModel $reqModel;
    protected InformationRightsObligationModel $roModel;

    public function __construct()
    {
        $this->flowModel = new InformationFlowModel();
        $this->reqModel  = new InformationRequirementModel();
        $this->roModel   = new InformationRightsObligationModel();
    }

    public function index(): string
    {
        return $this->adminView('admin/information/index', [
            'pageTitle'    => 'Informasi Pendaftaran',
            'currentRoute' => 'information',
            'flows'        => $this->flowModel->orderBy('step', 'ASC')->findAll(),
            'requirements' => $this->reqModel->orderBy('category', 'ASC')->orderBy('sort_order', 'ASC')->findAll(),
            'rights'       => $this->roModel->where('type', 'rights')->orderBy('sort_order', 'ASC')->findAll(),
            'obligations'  => $this->roModel->where('type', 'obligations')->orderBy('sort_order', 'ASC')->findAll(),
            'reqCategories'=> InformationRequirementModel::CATEGORIES,
            'roTypes'      => InformationRightsObligationModel::TYPES,
        ]);
    }

    // ── FLOW ─────────────────────────────────────────

    public function flowCreate()
    {
        if ($this->request->getMethod() === 'POST') {
            return $this->flowSave();
        }
        return $this->adminView('admin/information/flow_form', [
            'pageTitle'    => 'Tambah Langkah Alur',
            'currentRoute' => 'information',
            'item'         => null,
            'mode'         => 'create',
        ]);
    }

    public function flowEdit($id = null)
    {
        $item = $this->flowModel->find((int) $id);
        if (! $item) return redirect()->to('admin/information')->with('error', 'Tidak ditemukan.');
        if ($this->request->getMethod() === 'POST') return $this->flowSave((int) $id);
        return $this->adminView('admin/information/flow_form', [
            'pageTitle'    => 'Edit Langkah Alur',
            'currentRoute' => 'information',
            'item'         => $item,
            'mode'         => 'edit',
        ]);
    }

    protected function flowSave(?int $id = null)
    {
        $data = [
            'step'        => (int) $this->request->getPost('step'),
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'icon'        => $this->request->getPost('icon') ?: null,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ];
        $ok = $id ? $this->flowModel->update($id, $data) : $this->flowModel->insert($data, false);
        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Gagal: ' . implode(' ', $this->flowModel->errors()));
        }
        return redirect()->to('admin/information')->with('success', $id ? 'Langkah diperbarui.' : 'Langkah ditambahkan.');
    }

    public function flowDelete($id = null)
    {
        $this->flowModel->delete((int) $id);
        return redirect()->to('admin/information')->with('success', 'Langkah dihapus.');
    }

    // ── REQUIREMENTS ─────────────────────────────────

    public function reqCreate()
    {
        if ($this->request->getMethod() === 'POST') return $this->reqSave();
        return $this->adminView('admin/information/req_form', [
            'pageTitle'    => 'Tambah Dokumen Persyaratan',
            'currentRoute' => 'information',
            'item'         => null,
            'mode'         => 'create',
            'categories'   => InformationRequirementModel::CATEGORIES,
        ]);
    }

    public function reqEdit($id = null)
    {
        $item = $this->reqModel->find((int) $id);
        if (! $item) return redirect()->to('admin/information')->with('error', 'Tidak ditemukan.');
        if ($this->request->getMethod() === 'POST') return $this->reqSave((int) $id);
        return $this->adminView('admin/information/req_form', [
            'pageTitle'    => 'Edit Dokumen Persyaratan',
            'currentRoute' => 'information',
            'item'         => $item,
            'mode'         => 'edit',
            'categories'   => InformationRequirementModel::CATEGORIES,
        ]);
    }

    protected function reqSave(?int $id = null)
    {
        $data = [
            'category'   => $this->request->getPost('category'),
            'item'       => trim((string) $this->request->getPost('item')),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];
        $ok = $id ? $this->reqModel->update($id, $data) : $this->reqModel->insert($data, false);
        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Gagal: ' . implode(' ', $this->reqModel->errors()));
        }
        return redirect()->to('admin/information')->with('success', $id ? 'Dokumen diperbarui.' : 'Dokumen ditambahkan.');
    }

    public function reqDelete($id = null)
    {
        $this->reqModel->delete((int) $id);
        return redirect()->to('admin/information')->with('success', 'Dokumen dihapus.');
    }

    // ── RIGHTS & OBLIGATIONS ─────────────────────────

    public function roCreate()
    {
        if ($this->request->getMethod() === 'POST') return $this->roSave();
        return $this->adminView('admin/information/ro_form', [
            'pageTitle'    => 'Tambah Hak/Kewajiban',
            'currentRoute' => 'information',
            'item'         => null,
            'mode'         => 'create',
            'types'        => InformationRightsObligationModel::TYPES,
        ]);
    }

    public function roEdit($id = null)
    {
        $item = $this->roModel->find((int) $id);
        if (! $item) return redirect()->to('admin/information')->with('error', 'Tidak ditemukan.');
        if ($this->request->getMethod() === 'POST') return $this->roSave((int) $id);
        return $this->adminView('admin/information/ro_form', [
            'pageTitle'    => 'Edit Hak/Kewajiban',
            'currentRoute' => 'information',
            'item'         => $item,
            'mode'         => 'edit',
            'types'        => InformationRightsObligationModel::TYPES,
        ]);
    }

    protected function roSave(?int $id = null)
    {
        $data = [
            'type'       => $this->request->getPost('type'),
            'item'       => trim((string) $this->request->getPost('item')),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];
        $ok = $id ? $this->roModel->update($id, $data) : $this->roModel->insert($data, false);
        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Gagal: ' . implode(' ', $this->roModel->errors()));
        }
        return redirect()->to('admin/information')->with('success', $id ? 'Item diperbarui.' : 'Item ditambahkan.');
    }

    public function roDelete($id = null)
    {
        $this->roModel->delete((int) $id);
        return redirect()->to('admin/information')->with('success', 'Item dihapus.');
    }
}
