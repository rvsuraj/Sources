<?php
/**
 * Authentication Handler
 * 
 * Handles user login, logout, and session management
 */

namespace App;

class Auth
{
    private Database $db;
    private const SESSION_KEY = 'user_id';
    private const HASH_ALGO = PASSWORD_BCRYPT;
    private const HASH_OPTIONS = ['cost' => 10];

    public function __construct(Database $db)
    {
        $this->db = $db;
        session_start();
    }

    /**
     * Authenticate user with credentials
     */
    public function login(string $username, string $password): bool
    {
        $user = $this->db->queryOne(
            'SELECT id, password_hash, is_active FROM users WHERE username = ? LIMIT 1',
            [$username]
        );

        if (!$user || !$user['is_active']) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Update last login
        $this->db->update(
            'users',
            ['last_login' => date('Y-m-d H:i:s')],
            'id = ?',
            [$user['id']]
        );

        $_SESSION[self::SESSION_KEY] = $user['id'];
        return true;
    }

    /**
     * Logout user
     */
    public function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY]);
        session_destroy();
    }

    /**
     * Check if user is authenticated
     */
    public function isAuthenticated(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]);
    }

    /**
     * Get current user ID
     */
    public function getUserId(): ?int
    {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    /**
     * Get current user data
     */
    public function getUser(): ?array
    {
        if (!$this->isAuthenticated()) {
            return null;
        }

        return $this->db->queryOne(
            'SELECT id, username, email, full_name, role FROM users WHERE id = ? LIMIT 1',
            [$this->getUserId()]
        );
    }

    /**
     * Get user role
     */
    public function getRole(): ?string
    {
        $user = $this->getUser();
        return $user['role'] ?? null;
    }

    /**
     * Check if user has specific role
     */
    public function hasRole(string $role): bool
    {
        return $this->getRole() === $role;
    }

    /**
     * Check if user has admin access
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Register a new user
     */
    public function register(string $username, string $email, string $password, string $fullName = ''): bool
    {
        // Check if user already exists
        $exists = $this->db->queryOne(
            'SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1',
            [$username, $email]
        );

        if ($exists) {
            return false;
        }

        try {
            $this->db->insert('users', [
                'username' => $username,
                'email' => $email,
                'password_hash' => password_hash($password, self::HASH_ALGO, self::HASH_OPTIONS),
                'full_name' => $fullName,
                'role' => 'viewer',
                'is_active' => true
            ]);

            return true;
        } catch (DatabaseException $e) {
            return false;
        }
    }

    /**
     * Change user password
     */
    public function changePassword(int $userId, string $oldPassword, string $newPassword): bool
    {
        $user = $this->db->queryOne(
            'SELECT password_hash FROM users WHERE id = ? LIMIT 1',
            [$userId]
        );

        if (!$user || !password_verify($oldPassword, $user['password_hash'])) {
            return false;
        }

        $this->db->update(
            'users',
            ['password_hash' => password_hash($newPassword, self::HASH_ALGO, self::HASH_OPTIONS)],
            'id = ?',
            [$userId]
        );

        return true;
    }
}
