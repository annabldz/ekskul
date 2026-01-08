<?php

namespace App\Controllers;
use App\Models\M_ekskul;

class Level extends BaseController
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
        $hehe['love'] = $this->M_ekskul->level();
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/level/level', $hehe);
        echo view('/admin/footer');
    }

    public function edit ($id) {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        
        $where = ['id_level' => $id];
        $hehe['love'] = $this->M_ekskul->getWhere('level', $where);
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/level/editlevel', $hehe);
        echo view('/admin/footer');
    }


    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');

        $dataAlumni = [
            'nama_level' => $request->getPost('nama'),
        ];

        $whereAlumni = ['id_level' => $id];
        $this->M_ekskul->edit('level', $dataAlumni, $whereAlumni);

        return redirect()->to('level');
    }

    public function hapus($id_alumni)
    {
        $result = $this->M_ekskul->hapus('level', ['id_level' => $id_alumni]);

        if ($result) {
            session()->setFlashdata('success', 'level berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'level tidak ditemukan');
        }

        return redirect()->to('level');
    }

    public function input () {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        
        $hehe['level'] = $this->M_ekskul->level();
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/level/inputlevel', $hehe);
        echo view('/admin/footer');
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'nama_level' => $this->request->getPost('nama'),
        ];

        $success = $this->M_ekskul->input('level', $userData);

        return redirect()->to(base_url('level'));
    }
}