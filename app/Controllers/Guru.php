<?php

namespace App\Controllers;

use App\Models\M_ekskul;

class Guru extends BaseController
{
    protected $M_ekskul;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->M_ekskul = new M_ekskul();

        $this->session = session();
        $this->db = \Config\Database::connect();
        helper(['url', 'log']);
    }

    public function index () {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        $hehe['love'] = $this->M_ekskul->guru();
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/guru/guru', $hehe);
        echo view('/admin/footer');
    }

    public function edit ($id) {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        
        $where = ['guru.id_guru' => $id];
        $hehe['love'] = $this->M_ekskul->jwhere1('guru', 'user', 'guru.id_user=user.id_user', $where);
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/guru/editguru', $hehe);
        echo view('/admin/footer');
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');
        $idUser = $request->getPost('id_user');
        $password = $request->getPost('password');

        $foto = $request->getFile('file');
        $namaFileFoto = null;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFileFoto = $foto->getRandomName();
            $foto->move('assets/img/', $namaFileFoto);

            $userLama = $this->M_ekskul->getWhere('user', ['id_user' => $id]);
            if ($userLama && $userLama->foto && file_exists('assets/img/' . $userLama->foto)) {
                unlink('assets/img/' . $userLama->foto);
            }
        }

        $dataguru = [
            'nik'         => $request->getPost('nik'),
        ];
        $this->M_ekskul->edit('guru', $dataguru, ['id_guru' => $id]);

        $dataUser = [
            'username'    => $request->getPost('username'),
            'nama'        => $request->getPost('nama'),
        ];

        if ($namaFileFoto) {
            $dataUser['foto'] = $namaFileFoto;
        }

        $this->M_ekskul->edit('user', $dataUser, ['id_user' => $idUser]);

        return redirect()->to('guru');
    }

    public function hapus($id_alumni)
    {
        $result = $this->M_ekskul->hapus('guru', ['id_guru' => $id_alumni]);

        if ($result) {
            session()->setFlashdata('success', 'guru berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'guru tidak ditemukan');
        }

        return redirect()->to('guru');
    }

    public function input () {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        
        $hehe['rombel'] = $this->M_ekskul->rombel();
        
        if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_ekskul->profile();
            } else {
                $hee['prof'] = null;
            }
        echo view('/admin/header', $hee);
        echo view('/guru/inputguru', $hehe);
        echo view('/admin/footer');
    }

    public function inputsave()
    {
        $session = session();

        $file = $this->request->getFile('file');
        $filename = '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $filename = $file->getRandomName();
            $file->move('assets/img', $filename);
        }

        $password = md5('1');

        $userData = [
            'foto' => $filename,
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => $password,
            'level' => 3,
        ];

        $id_user = $this->M_ekskul->input('user', $userData);

        $siswaData = [
            'id_user' => $id_user,
            'nik' => $this->request->getPost('nik'),
        ];

        $this->M_ekskul->input('guru', $siswaData);

        return redirect()->to(base_url('guru'));
    }
}
