<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seeder extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function index()
    {
        echo "<h1>Starting Data Seeding (Phase 3)...</h1>";

        // 0. Ensure Tables Exist (Run SQL if needed manually, but here we assume structure exists)
        // Ideally this should run migrate, but for simplicity we assume schema_update_v2.sql is run.

        // 1. Truncate Tables
        $this->db->query("SET FOREIGN_KEY_CHECKS = 0");
        $this->db->truncate('tb_user');
        $this->db->truncate('tb_paket');
        $this->db->truncate('tb_pelanggan');
        $this->db->truncate('tb_transaksi');
        $this->db->truncate('tb_detail_transaksi');
        $this->db->truncate('tb_pengaturan');
        $this->db->query("SET FOREIGN_KEY_CHECKS = 1");
        echo "Tables truncated.<br>";

        // 2. Seed Settings
        $settings = [
            'id' => 1,
            'nama_aplikasi' => 'Berkah Laundry',
            'alamat' => 'Jl. Kebahagiaan No. 99, Jakarta Pusat',
            'no_telp' => '0812-9999-8888',
            'info_bank' => 'BCA 123-456-789 a.n. Owner | BRI 987-654-321',
            'logo' => 'default_logo.png'
        ];
        $this->db->insert('tb_pengaturan', $settings);
        echo "Settings seeded.<br>";

        // 3. Seed Users (With Foto)
        $users = [
            [
                'nama_user' => 'Administrator',
                'username'  => 'admin',
                'password'  => md5('admin'),
                'role'      => 'admin',
                'foto'      => 'default.jpg'
            ],
            [
                'nama_user' => 'Kasir Andalan',
                'username'  => 'kasir',
                'password'  => md5('kasir'),
                'role'      => 'kasir',
                'foto'      => 'default.jpg'
            ]
        ];
        $this->db->insert_batch('tb_user', $users);
        echo "Users seeded.<br>";

        // 4. Seed Packages
        $pakets = [
            ['id_outlet' => 1, 'jenis' => 'kiloan', 'nama_paket' => 'Cuci Komplit Reguler', 'harga' => 7000],
            ['id_outlet' => 1, 'jenis' => 'kiloan', 'nama_paket' => 'Cuci Komplit Kilat', 'harga' => 12000],
            ['id_outlet' => 1, 'jenis' => 'bed_cover', 'nama_paket' => 'Bed Cover Besar', 'harga' => 25000],
        ];
        $this->db->insert_batch('tb_paket', $pakets);
        echo "Packages seeded.<br>";

        // 5. Seed Customers (No NIK)
        $pelanggan = [
            ['nama' => 'Budi Santoso', 'alamat' => 'Jl. Mawar No. 10', 'jk' => 'L', 'telp' => '081234567890'],
            ['nama' => 'Siti Aminah', 'alamat' => 'Jl. Melati No. 5', 'jk' => 'P', 'telp' => '089876543210'],
        ];
        $this->db->insert_batch('tb_pelanggan', $pelanggan);
        echo "Customers seeded.<br>";

        echo "<h3>Seeding Complete!</h3>";
        echo "<br>Please ensure you have run <code>schema_update_v2.sql</code> in your database tool if you see errors above.";
        echo "<br><a href='".base_url('auth')."'>Go to Login</a>";
    }
}
