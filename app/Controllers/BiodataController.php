<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MBiodata;

class BiodataController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new MBiodata();
        $biodata = $model->findAll();
        return $this->respond($biodata);
    }

    public function create()
    {
        $data = [
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'tempat_lahir' => $this->request->getVar('tempat_lahir'),
            'tanggal_lahir' => $this->request->getVar('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getVar('jenis_kelamin'),
            'alamat' => $this->request->getVar('alamat'),
            'no_hp' => $this->request->getVar('no_hp'),
            'pekerjaan' => $this->request->getVar('pekerjaan')
        ];

        $model = new MBiodata();
        $model->insert($data);
        $biodata = $model->find($model->getInsertID());
        return $this->respondCreated($biodata);
    }


    public function list()
    {
        $model = new MBiodata();
        $biodata = $model->findAll();
        return $this->respond($biodata);
    }


    public function detail($id)
    {
        $model = new MBiodata();
        $biodata = $model->find($id);

        if ($biodata != null) {
            return $this->respond($biodata);
        } else {
            return $this->fail("Data Tidak Ditemukan");
        }
    }


    public function ubah($id)
    {
        $data = [
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'tempat_lahir' => $this->request->getVar('tempat_lahir'),
            'tanggal_lahir' => $this->request->getVar('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getVar('jenis_kelamin'),
            'alamat' => $this->request->getVar('alamat'),
            'no_hp' => $this->request->getVar('no_hp'),
            'pekerjaan' => $this->request->getVar('pekerjaan')
        ];

        $model = new MBiodata();
        $model->update($id, $data);
        $biodata = $model->find($id);
        return $this->respond($biodata);
    }


    public function hapus($id)
    {
        $model = new MBiodata();
        $biodata = $model->delete($id);
        return $this->respondDeleted($biodata);
    }
}
