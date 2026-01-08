<?php

namespace App\Controllers;
use App\Models\M_ekskul;
use App\Models\M_log;

class Jurusan extends BaseController
{

 	protected $session;
    protected $M_ekskul;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_ekskul = new M_ekskul(); 
        $this->db = \Config\Database::connect();
		helper(['url', 'log']);
    }

    public function index () {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        $hehe['love'] = $this->M_ekskul->jurusan();
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/jurusan/jurusan', $hehe);
        echo view('/admin/footer');
    }

    public function edit ($id) {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        
        $where = ['id_jurusan' => $id];
        $hehe['love'] = $this->M_ekskul->getWhere('jurusan', $where);
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/jurusan/editjurusan', $hehe);
        echo view('/admin/footer');
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');

        $dataAlumni = [
            'nama_jurusan' => $request->getPost('nama'),
        ];

        $whereAlumni = ['id_jurusan' => $id];
        $this->M_ekskul->edit('jurusan', $dataAlumni, $whereAlumni);

        return redirect()->to('jurusan');
    }

    public function hapus($id_alumni)
    {
        $result = $this->M_ekskul->hapus('jurusan', ['id_jurusan' => $id_alumni]);

        if ($result) {
            session()->setFlashdata('success', 'jurusan berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'jurusan tidak ditemukan');
        }

        return redirect()->to('jurusan');
    }

    public function input () {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        
        $hehe['jurusan'] = $this->M_ekskul->jurusan();
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/jurusan/inputjurusan', $hehe);
        echo view('/admin/footer');
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'nama_jurusan' => $this->request->getPost('nama'),
        ];

        $success = $this->M_ekskul->input('jurusan', $userData);

        return redirect()->to(base_url('jurusan'));
    }

}