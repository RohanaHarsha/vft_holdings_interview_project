<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            ['name' => 'Super Admin',  'email' => 'super@admin.com',  'password' => password_hash('password', PASSWORD_DEFAULT), 'role' => 'superuser'],
            ['name' => 'Mini User 1',  'email' => 'user1@mini.com',   'password' => password_hash('password', PASSWORD_DEFAULT), 'role' => 'miniuser'],
            ['name' => 'Mini User 2',  'email' => 'user2@mini.com',   'password' => password_hash('password', PASSWORD_DEFAULT), 'role' => 'miniuser'],
            ['name' => 'Mini User 3',  'email' => 'user3@mini.com',   'password' => password_hash('password', PASSWORD_DEFAULT), 'role' => 'miniuser'],
        ];
        $this->db->table('users')->insertBatch($users);
    }
}