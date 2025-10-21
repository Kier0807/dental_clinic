<?php

namespace DentalClinic\Controllers;

use DentalClinic\Core\Auth;
use DentalClinic\Models\User;

/**
 * Authentication Controller
 */
class AuthController extends BaseController
{
    /**
     * Show login form
     */
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect($this->getDashboardUrl());
        }
        
        $this->data['title'] = 'Login';
        $this->data['content'] = __DIR__ . '/../../views/auth/login.php';
        $this->data['layout'] = 'guest';
        $this->view('auth/login');
    }

    /**
     * Handle login
     */
    public function login(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/login');
        }

        $email = $this->input('email');
        $password = $this->input('password');
        $remember = $this->input('remember');

        // Validate input
        $errors = $this->validate([
            'email' => $email,
            'password' => $password
        ], [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!empty($errors)) {
            $this->flash('error', 'Please fill in all required fields correctly.');
            $this->data['errors'] = $errors;
            $this->data['old'] = ['email' => $email];
            $this->showLogin();
            return;
        }

        // Attempt login
        if (Auth::attempt($email, $password)) {
            // Set remember token if requested
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $userModel = new User();
                $userModel->update(Auth::id(), ['remember_token' => $token]);
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
            }

            $this->flash('success', 'Welcome back, ' . Auth::user()['first_name'] . '!');
            $this->redirect($this->getDashboardUrl());
        } else {
            $this->flash('error', 'Invalid email or password.');
            $this->data['old'] = ['email' => $email];
            $this->showLogin();
        }
    }

    /**
     * Handle logout
     */
    public function logout(): void
    {
        // Clear remember token
        if (Auth::check()) {
            $userModel = new User();
            $userModel->update(Auth::id(), ['remember_token' => null]);
        }
        
        // Clear remember cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }

        Auth::logout();
        $this->flash('success', 'You have been logged out successfully.');
        $this->redirect('/login');
    }

    /**
     * Get dashboard URL based on user role
     */
    private function getDashboardUrl(): string
    {
        $role = Auth::role();
        
        switch ($role) {
            case 'admin':
                return '/admin/dashboard';
            case 'doctor':
                return '/doctor/dashboard';
            case 'patient':
                return '/patient/dashboard';
            default:
                return '/';
        }
    }

    /**
     * Handle remember token login
     */
    public function rememberLogin(): bool
    {
        if (!isset($_COOKIE['remember_token'])) {
            return false;
        }

        $token = $_COOKIE['remember_token'];
        $userModel = new User();
        
        $user = $userModel->findAll(['remember_token' => $token, 'status' => 'active']);
        
        if (!empty($user)) {
            $user = $userModel->findWithRole($user[0]['id']);
            Auth::login($user);
            return true;
        }

        // Invalid token, clear cookie
        setcookie('remember_token', '', time() - 3600, '/');
        return false;
    }
}