<?php

namespace App\Controllers\Admin;

use App\Models\AsesiCertificateModel;
use App\Models\SchemeModel;

class Asesi extends BaseAdmin
{
    protected AsesiCertificateModel $model;

    public function __construct()
    {
        $this->model = new AsesiCertificateModel();
    }

    public function index(): string
    {
        $q      = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status'); // active|expired|all

        $builder = $this->model->orderBy('tanggal_sertifikat', 'DESC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('nama', $q)
                ->orLike('no_blanko', $q)
                ->orLike('no_sertifikat', $q)
                ->orLike('skema_sertifikat', $q)
                ->groupEnd();
        }

        $today = date('Y-m-d');
        if ($status === 'active') {
            $builder->where('tanggal_berakhir >=', $today);
        } elseif ($status === 'expired') {
            $builder->where('tanggal_berakhir <', $today);
        }

        $list  = $builder->paginate(15, 'asesi');
        $pager = $this->model->pager;

        return $this->adminView('admin/asesi/index', [
            'pageTitle'    => 'Sertifikat Asesi',
            'currentRoute' => 'asesi',
            'list'         => $list,
            'pager'        => $pager,
            'q'            => $q,
            'status'       => $status,
        ]);
    }

    public function create()
    {
        if ($this->request->getMethod() === 'POST') {
            return $this->save();
        }

        return $this->adminView('admin/asesi/form', [
            'pageTitle'    => 'Tambah Sertifikat',
            'currentRoute' => 'asesi',
            'item'         => null,
            'mode'         => 'create',
            'schemes'      => (new SchemeModel())->options(),
        ]);
    }

    public function edit($id = null)
    {
        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to('admin/asesi')->with('error', 'Data tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            return $this->save((int) $id);
        }

        return $this->adminView('admin/asesi/form', [
            'pageTitle'    => 'Edit Sertifikat',
            'currentRoute' => 'asesi',
            'item'         => $item,
            'mode'         => 'edit',
            'schemes'      => (new SchemeModel())->options(),
        ]);
    }

    protected function save(?int $id = null)
    {
        $schemeId   = (int) $this->request->getPost('scheme_id') ?: null;
        $skemaName  = trim((string) $this->request->getPost('skema_sertifikat'));

        // Auto-fill skema_sertifikat from selected scheme if empty
        if ($schemeId && $skemaName === '') {
            $scheme = (new SchemeModel())->find($schemeId);
            if ($scheme) {
                $skemaName = $scheme['name'];
            }
        }

        $data = [
            'nama'               => trim((string) $this->request->getPost('nama')),
            'no_blanko'          => trim((string) $this->request->getPost('no_blanko')),
            'no_sertifikat'      => trim((string) $this->request->getPost('no_sertifikat')),
            'scheme_id'          => $schemeId,
            'skema_sertifikat'   => $skemaName,
            'tanggal_sertifikat' => $this->request->getPost('tanggal_sertifikat'),
            'tanggal_berakhir'   => $this->request->getPost('tanggal_berakhir'),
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

        return redirect()->to('admin/asesi')
            ->with('success', $id ? 'Sertifikat berhasil diperbarui.' : 'Sertifikat berhasil ditambahkan.');
    }

    public function delete($id = null)
    {
        if (! $this->model->delete((int) $id)) {
            return redirect()->back()->with('error', 'Gagal menghapus.');
        }
        return redirect()->to('admin/asesi')->with('success', 'Sertifikat dihapus.');
    }

    /**
     * Download Excel template untuk import data asesi.
     * File disimpan di writable/templates/ (di luar public root) lalu di-stream via controller.
     */
    public function downloadTemplate()
    {
        $filePath = WRITEPATH . 'templates/template-asesi.xlsx';

        if (! is_file($filePath)) {
            return redirect()->to('admin/asesi')->with('error', 'File template tidak ditemukan di server.');
        }

        return $this->response->download($filePath, null)
            ->setFileName('template-asesi-lspen.xlsx');
    }

    /**
     * Import data asesi dari file Excel (xlsx/xls).
     * GET: tampilkan form upload.
     * POST: parse file, validate per-row, insert batch, tampilkan ringkasan.
     */
    public function importExcel()
    {
        if ($this->request->getMethod() !== 'POST') {
            return $this->adminView('admin/asesi/import', [
                'pageTitle'    => 'Import Asesi dari Excel',
                'currentRoute' => 'asesi',
                'result'       => null,
            ]);
        }

        // ── Validate uploaded file ─────────────────────────────
        $file = $this->request->getFile('excel_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'File tidak valid atau gagal di-upload.');
        }

        $allowedExt = ['xlsx', 'xls'];
        $ext = strtolower($file->getClientExtension());
        if (! in_array($ext, $allowedExt, true)) {
            return redirect()->back()->with('error', 'Format harus .xlsx atau .xls');
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            return redirect()->back()->with('error', 'Ukuran file maksimal 5 MB.');
        }

        // ── Parse Excel ──────────────────────────────────────
        try {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($ext === 'xlsx' ? 'Xlsx' : 'Xls');
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal membaca file Excel: ' . $e->getMessage());
        }

        $rows = $sheet->toArray(null, true, true, true);

        if (count($rows) < 2) {
            return redirect()->back()->with('error', 'File Excel kosong (tidak ada baris data setelah header).');
        }

        // ── Build scheme name → id lookup (case-insensitive) ──
        $schemes = (new SchemeModel())->findAll();
        $schemeMap = [];
        foreach ($schemes as $s) {
            $schemeMap[mb_strtolower(trim($s['name']))] = (int) $s['id'];
        }

        // Helper: convert cell value (Excel serial date OR date string) → Y-m-d
        $toDate = static function ($value): ?string {
            if ($value === null || $value === '') {
                return null;
            }
            if (is_numeric($value)) {
                try {
                    $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $value);
                    return $dt->format('Y-m-d');
                } catch (\Throwable $e) {
                    return null;
                }
            }
            // Coba parse string — terima beberapa format umum
            $value = trim((string) $value);
            $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'd F Y', 'd M Y'];
            foreach ($formats as $fmt) {
                $dt = \DateTime::createFromFormat($fmt, $value);
                if ($dt && $dt->format($fmt) === $value) {
                    return $dt->format('Y-m-d');
                }
            }
            return null;
        };

        // ── Process rows ──────────────────────────────────────
        $imported = 0;
        $skipped  = [];

        // Skip header (row 1)
        foreach ($rows as $rowNum => $row) {
            if ($rowNum === 1) continue;

            $nama          = trim((string) ($row['A'] ?? ''));
            $noBlanko      = trim((string) ($row['B'] ?? ''));
            $noSertifikat  = trim((string) ($row['C'] ?? ''));
            $skemaName     = trim((string) ($row['D'] ?? ''));
            $tglSertifikat = $toDate($row['E'] ?? null);
            $tglBerakhir   = $toDate($row['F'] ?? null);

            // Skip empty row
            if ($nama === '' && $noBlanko === '' && $noSertifikat === '') {
                continue;
            }

            // Validation
            $errors = [];
            if ($nama === '')          $errors[] = 'Nama kosong';
            if ($noBlanko === '')      $errors[] = 'No Blanko kosong';
            if ($noSertifikat === '')  $errors[] = 'No Sertifikat kosong';
            if ($skemaName === '')     $errors[] = 'Skema kosong';
            if (! $tglSertifikat)      $errors[] = 'Tgl Sertifikat invalid';
            if (! $tglBerakhir)        $errors[] = 'Tgl Berakhir invalid';

            if ($errors) {
                $skipped[] = "Baris $rowNum ($nama): " . implode(', ', $errors);
                continue;
            }

            // Lookup scheme_id (optional, NULL kalau tidak ditemukan)
            $schemeId = $schemeMap[mb_strtolower($skemaName)] ?? null;

            $data = [
                'nama'               => $nama,
                'no_blanko'          => $noBlanko,
                'no_sertifikat'      => $noSertifikat,
                'scheme_id'          => $schemeId,
                'skema_sertifikat'   => $skemaName,
                'tanggal_sertifikat' => $tglSertifikat,
                'tanggal_berakhir'   => $tglBerakhir,
            ];

            try {
                if ($this->model->insert($data, false)) {
                    $imported++;
                } else {
                    $modelErrors = implode(', ', $this->model->errors());
                    $skipped[] = "Baris $rowNum ($nama): " . ($modelErrors ?: 'Gagal disimpan ke DB');
                }
            } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
                $msg = $e->getMessage();
                if (stripos($msg, 'Duplicate') !== false) {
                    $skipped[] = "Baris $rowNum ($nama): No Blanko atau No Sertifikat sudah ada di database";
                } else {
                    $skipped[] = "Baris $rowNum ($nama): " . $msg;
                }
            }
        }

        return $this->adminView('admin/asesi/import', [
            'pageTitle'    => 'Hasil Import Asesi',
            'currentRoute' => 'asesi',
            'result'       => [
                'total'    => count($rows) - 1, // exclude header
                'imported' => $imported,
                'skipped'  => $skipped,
            ],
        ]);
    }
}