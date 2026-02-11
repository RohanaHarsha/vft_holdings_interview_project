<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Auth extends ResourceController
{
    protected $userModel;


    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {

        parent::initController($request, $response, $logger);

        helper('jwt');
        $this->userModel = new UserModel();
    }


    public function login()
    {

        $data = $this->request->getJSON(true);

        if (!$data || empty($data['email']) || empty($data['password'])) {
            return $this->respond([
                'status'  => 400,
                'message' => 'Email and password required'
            ], 400);
        }

        $user = $this->userModel->where('email', $data['email'])->first();

        if (!$user || !password_verify($data['password'], $user['password'])) {
            return $this->respond([
                'status'  => 401,
                'message' => 'Invalid credentials'
            ], 401);
        }


        $token = create_jwt($user);

        return $this->respond([
            'status'  => 200,
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => [
                'id'   => $user['id'],
                'name' => $user['username'] ?? 'User',
                'role' => $user['role'],
            ]
        ], 201);
    }
}
