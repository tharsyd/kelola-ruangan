<?php

namespace App\Controllers;

use App\Models\RoomModel;
use CodeIgniter\Database\BaseConnection;

class RoomController extends BaseController
{
    protected RoomModel      $roomModel;
    protected BaseConnection $db;

    public function __construct()
    {
        $this->roomModel = new RoomModel();
        $this->db        = \Config\Database::connect();
    }

    public function index()
    {
        $rooms = $this->roomModel->getRoomsWithBookingStatus();
        return view('rooms/index', [
            'title' => 'Manajemen Ruangan',
            'rooms' => $rooms,
        ]);
    }

    public function create()
    {
        return view('rooms/form', [
            'title'  => 'Tambah Ruangan',
            'room'   => null,
            'action' => base_url('rooms/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'kode_ruangan' => 'required|max_length[20]|is_unique[rooms.kode_ruangan]',
            'nama_ruangan' => 'required|max_length[100]',
            'kapasitas'    => 'required|integer|greater_than[0]',
            'lokasi'       => 'required|max_length[200]',
            'status'       => 'required|in_list[available,maintenance]',
        ];

        if (!$this->validate($rules)) {
            return view('rooms/form', [
                'title'      => 'Tambah Ruangan',
                'room'       => null,
                'action'     => base_url('rooms/store'),
                'validation' => $this->validator,
            ]);
        }

        $this->roomModel->insert([
            'kode_ruangan' => $this->request->getPost('kode_ruangan'),
            'nama_ruangan' => $this->request->getPost('nama_ruangan'),
            'kapasitas'    => $this->request->getPost('kapasitas'),
            'lokasi'       => $this->request->getPost('lokasi'),
            'fasilitas'    => $this->request->getPost('fasilitas'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to(base_url('rooms'))->with('success', 'Ruangan berhasil ditambahkan!');
    }

    public function edit(int $id)
    {
        $room = $this->roomModel->find($id);
        if (!$room) {
            return redirect()->to(base_url('rooms'))->with('error', 'Ruangan tidak ditemukan.');
        }

        return view('rooms/form', [
            'title'  => 'Edit Ruangan',
            'room'   => $room,
            'action' => base_url("rooms/update/{$id}"),
        ]);
    }

    public function update(int $id)
    {
        $room = $this->roomModel->find($id);
        if (!$room) {
            return redirect()->to(base_url('rooms'))->with('error', 'Ruangan tidak ditemukan.');
        }

        $rules = [
            'kode_ruangan' => "required|max_length[20]|is_unique[rooms.kode_ruangan,id,{$id}]",
            'nama_ruangan' => 'required|max_length[100]',
            'kapasitas'    => 'required|integer|greater_than[0]',
            'lokasi'       => 'required|max_length[200]',
            'status'       => 'required|in_list[available,maintenance]',
        ];

        if (!$this->validate($rules)) {
            return view('rooms/form', [
                'title'      => 'Edit Ruangan',
                'room'       => $room,
                'action'     => base_url("rooms/update/{$id}"),
                'validation' => $this->validator,
            ]);
        }

        $this->roomModel->update($id, [
            'kode_ruangan' => $this->request->getPost('kode_ruangan'),
            'nama_ruangan' => $this->request->getPost('nama_ruangan'),
            'kapasitas'    => $this->request->getPost('kapasitas'),
            'lokasi'       => $this->request->getPost('lokasi'),
            'fasilitas'    => $this->request->getPost('fasilitas'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to(base_url('rooms'))->with('success', 'Ruangan berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $room = $this->roomModel->find($id);
        if (!$room) {
            return redirect()->to(base_url('rooms'))->with('error', 'Ruangan tidak ditemukan.');
        }

        $activeBookings = $this->db->table('bookings')
            ->where('room_id', $id)
            ->whereIn('status', ['pending', 'approved'])
            ->countAllResults();

        if ($activeBookings > 0) {
            return redirect()->to(base_url('rooms'))->with('error', 'Tidak dapat menghapus ruangan yang masih memiliki booking aktif.');
        }

        $this->roomModel->delete($id);
        return redirect()->to(base_url('rooms'))->with('success', 'Ruangan berhasil dihapus!');
    }

    public function show(int $id)
    {
        $room = $this->roomModel->find($id);
        if (!$room) {
            return redirect()->to(base_url('rooms'))->with('error', 'Ruangan tidak ditemukan.');
        }

        $bookings = $this->db->table('bookings')
            ->where('room_id', $id)
            ->orderBy('tanggal_mulai', 'DESC')
            ->orderBy('jam_mulai', 'DESC')
            ->get()
            ->getResultArray();

        return view('rooms/show', [
            'title'    => 'Detail Ruangan',
            'room'     => $room,
            'bookings' => $bookings,
        ]);
    }
}
