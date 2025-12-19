<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProdukModel;

class Produk extends BaseController
{
    // TAMPILKAN DATA
    public function index()
    {
        $model= new ProdukModel();
        $data['semua_produk'] = $model->findAll();
        return view('produk/index', $data);
    }

    // FORM TAMBAH
    public function create()
    {
        return view('produk/create');
    }

    // PROSES SIMPAN
    public function store()
    {
        $model = new ProdukModel();
        $data = [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ];
        $model->insert($data);
        return redirect()->to(site_url('produk')); // Gunakan site_url agar routing lebih aman
    }

    // FORM EDIT
    public function edit($id)
    {
        $model = new ProdukModel();
        $data['produk'] = $model->find($id);
        
        // Cek jika data produk tidak ditemukan
        if (empty($data['produk'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Produk dengan ID $id tidak ditemukan.");
        }
        
        return view('produk/edit', $data);
    }

    // PROSES UPDATE
    public function update($id)
    {
        $model = new ProdukModel();
        
        // Validasi tambahan: Cek apakah ID ada di database sebelum update
        if (!$model->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ];
        
        $model->update($id, $data);
        return redirect()->to(site_url('produk'));
    }

    // PROSES HAPUS
    public function delete($id)
    {
        $model = new ProdukModel();
        
        // Cek keberadaan data sebelum hapus untuk menghindari error log
        if ($model->find($id)) {
            $model->delete($id);
        }
        
        return redirect()->to(site_url('produk'));
    }
}