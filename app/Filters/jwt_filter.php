<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class JwtFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('jwt');
        $token = get_token_from_header();

        if (!$token) {
            return service('response')
                ->setJSON(['status' => 401, 'message' => 'No token provided'])
                ->setStatusCode(401);
        }

        $decoded = decode_jwt($token);
        if (!$decoded) {
            return service('response')
                ->setJSON(['status' => 401, 'message' => 'Invalid or expired token'])
                ->setStatusCode(401);
        }

       
        $request->jwtUser = $decoded;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null){}
}