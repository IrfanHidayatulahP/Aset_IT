<?php

namespace App\Controllers;

use App\Models\asetModel;

class AsetController extends BaseController
{
    protected $asetModel;

    public function __construct()
    {
        $this->asetModel = new asetModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Aset IT',
            'asets' => $this->asetModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('aset/index', $data);
    }

    public function create()
    {
        return view('aset/form', [
            'title'    => 'Tambah Aset',
            'aset'     => null,
            'action'   => site_url('aset/store'),
        ]);
    }

    public function store()
    {
        $data = [
            'kode_aset'  => $this->request->getPost('kode_aset'),
            'nama_aset'  => $this->request->getPost('nama_aset'),
            'lokasi'     => $this->request->getPost('lokasi'),
            'kondisi'    => $this->request->getPost('kondisi'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        if (! $this->asetModel->insert($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->asetModel->errors());
        }

        return redirect()->to('/aset')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $aset = $this->asetModel->find($id);

        if (! $aset) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('aset/form', [
            'title'  => 'Edit Aset',
            'aset'   => $aset,
            'action' => site_url('aset/update/' . $id),
        ]);
    }

    public function update($id)
    {
        $data = [
            'id'         => $id,
            'kode_aset'  => $this->request->getPost('kode_aset'),
            'nama_aset'  => $this->request->getPost('nama_aset'),
            'lokasi'     => $this->request->getPost('lokasi'),
            'kondisi'    => $this->request->getPost('kondisi'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        if (! $this->asetModel->update($id, $data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->asetModel->errors());
        }

        return redirect()->to('/aset')
            ->with('success', 'Aset berhasil diperbarui.');
    }

    public function delete($id)
    {
        $aset = $this->asetModel->find($id);

        if (! $aset) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->asetModel->delete($id);

        return redirect()->to('/aset')
            ->with('success', 'Aset berhasil dihapus.');
    }
}