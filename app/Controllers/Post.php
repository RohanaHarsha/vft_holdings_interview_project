<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\PostModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Post extends ResourceController
{
    protected $postModel;
    protected $userModel;
    protected $jwtUser;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {

        parent::initController($request, $response, $logger);

        helper('jwt');
        $this->postModel = new PostModel();
        $this->userModel = new UserModel();
        $this->jwtUser   = $this->getJwtUser();
    }


    private function getJwtUser()
    {
        $token = get_token_from_header();
        return $token ? decode_jwt($token) : null;
    }

    
    public function index()
    {
        $posts = $this->postModel
            ->select('posts.*, users.name as author, users.role as author_role')
            ->join('users', 'users.id = posts.user_id')
            ->orderBy('posts.created_at', 'DESC')
            ->findAll();

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Feed loaded',
            'data'    => $posts
        ])->setStatusCode(200);
    }

   
    public function create()
    {
        if (!$this->jwtUser) {
            return $this->response->setJSON([
                'status' => 401, 
                'message' => 'Unauthorized action'
                ])->setStatusCode(401);
        }

        $data = $this->request->getJSON(true);

        if (!$data || empty($data['content'])) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'No content is provided '
            ])->setStatusCode(400);
        }

        $postData = [
            'user_id' => $this->jwtUser['id'],
            'content' => $data['content'],
            'image'   => $data['image'] ?? null,
        ];

        if (!$this->postModel->insert($postData)) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Failed to create post',
                'errors'  => $this->postModel->errors()
            ])->setStatusCode(400);
        }

        $newPost = $this->postModel->find($this->postModel->getInsertID());

        return $this->response->setJSON([
            'status'  => 201,
            'message' => 'Post created successfully',
            'data'    => $newPost
        ])->setStatusCode(201);
    }


    public function update($id = null) {

        if(!$this->jwtUser) {
            return $this->response->setJSON([
                'status' => 401, 
                'message' => 'Unauthorized action'
                ])->setStatusCode(401);
        }

        $post = $this->postModel->find($id);

        if (!$post) {
            return $this->response->setJSON([
                'status' => 404, 
                'message' => 'Post not found'
                ])->setStatusCode(404);
        }

        if ($post['user_id'] != $this->jwtUser['id'] && $this->jwtUser['role'] != 'admin') {
            return $this->response->setJSON([
                'status' => 403, 
                'message' => 'Forbidden: You cannot edit this post'
                ])->setStatusCode(403);
        }


        $data = $this->request->getJSON(true);

        if (!$data || empty($data['content'])) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'No content is provided '
            ])->setStatusCode(400);
        }

        $updateData = [
            'content' => $data['content'],
            'image'   => $data['image'] ?? null,
        ];

        if (!$this->postModel->update($id, $updateData)) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Failed to update post',
                'errors'  => $this->postModel->errors()
            ])->setStatusCode(400);
        }

        $updatedPost = $this->postModel->find($id);

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Post updated successfully',
            'data'    => $updatedPost
        ])->setStatusCode(200);

    }


    public function delete($id = null) {
        if (!$this->jwtUser) {
            return $this->response->setJSON([
                'status' => 401, 
                'message' => 'Unauthorized action'
                ])->setStatusCode(401);
        }

        $post = $this->postModel->find($id);

        if (!$post) {
            return $this->response->setJSON([
                'status' => 404, 
                'message' => 'Post not found'
                ])->setStatusCode(404);
        }

        if ($post['user_id'] != $this->jwtUser['id'] && $this->jwtUser['role'] != 'admin') {
            return $this->response->setJSON([
                'status' => 403, 
                'message' => 'Forbidden: You cannot delete this post'
                ])->setStatusCode(403);
        }

        $this->postModel->delete($id);

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Post deleted successfully'
        ])->setStatusCode(200);
    }
}
