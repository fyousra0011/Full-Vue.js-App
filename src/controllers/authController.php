<?php

namespace App\Controllers;

use App\Auth\JwtService;
use App\Repositories\UserRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class AuthController
{
    private UserRepository $users;
    private JwtService $jwt;

    public function __construct(UserRepository $users, JwtService $jwt)
    {
        $this->users = $users;
        $this->jwt = $jwt;
    }

    // POST /auth/register
    public function register(Request $req, Response $res): Response
    {
        $data = (array)$req->getParsedBody();

        // Validate
        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            return $this->json($res, ['error' => 'Name, email, and password are required'], 400);
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->json($res, ['error' => 'Invalid email format'], 400);
        }

        // Check if user exists
        if ($this->users->findByEmail($data['email'])) {
            return $this->json($res, ['error' => 'Email already registered'], 409);
        }

        // Hash password and create user
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
        $userId = $this->users->create($data['name'], $data['email'], $passwordHash);
        $user = $this->users->findById($userId);

        return $this->json($res, [
            'message' => 'User registered successfully',
            'user' => $user
        ], 201);
    }

    // POST /auth/login
    public function login(Request $req, Response $res): Response
    {
        $data = (array)$req->getParsedBody();

        if (empty($data['email']) || empty($data['password'])) {
            return $this->json($res, ['error' => 'Email and password are required'], 400);
        }

        $user = $this->users->findByEmail($data['email']);
        if (!$user || !password_verify($data['password'], $user['password_hash'])) {
            return $this->json($res, ['error' => 'Invalid credentials'], 401);
        }

        // Generate JWT
        $token = $this->jwt->issue((int)$user['id'], [
            'role' => $user['role'],
            'email' => $user['email']
        ]);

        return $this->json($res, [
            'token_type' => 'Bearer',
            'access_token' => $token,
            'expires_in' => $this->jwt->ttl(),
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ]);
    }

    // GET /auth/me (protected)
    public function me(Request $req, Response $res): Response
    {
        $auth = (array)$req->getAttribute('auth', []);
        $user = $this->users->findById((int)($auth['sub'] ?? 0));

        if (!$user) {
            return $this->json($res, ['error' => 'User not found'], 404);
        }

        return $this->json($res, $user);
    }

    private function json(Response $res, $data, int $status = 200): Response
    {
        $res->getBody()->write(json_encode($data, JSON_PRETTY_PRINT));
        return $res
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }
}