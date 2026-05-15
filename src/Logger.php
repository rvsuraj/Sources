<?php
/**
 * Audit Logger
 * 
 * Logs all important user actions for compliance and security
 */

namespace App;

class Logger
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Log an action
     */
    public function log(
        ?int $userId,
        string $action,
        string $resourceType,
        ?int $resourceId = null,
        ?array $details = null
    ): void {
        try {
            $this->db->insert('audit_logs', [
                'user_id' => $userId,
                'action' => $action,
                'resource_type' => $resourceType,
                'resource_id' => $resourceId,
                'details' => $details ? json_encode($details) : null,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (DatabaseException $e) {
            // Log database error but don't fail the action
            error_log('Audit log failed: ' . $e->getMessage());
        }
    }

    /**
     * Get logs for a specific user
     */
    public function getUserLogs(int $userId, int $limit = 50): array
    {
        return $this->db->query(
            'SELECT * FROM audit_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?',
            [$userId, $limit]
        );
    }

    /**
     * Get logs for a specific resource
     */
    public function getResourceLogs(string $resourceType, int $resourceId, int $limit = 50): array
    {
        return $this->db->query(
            'SELECT * FROM audit_logs WHERE resource_type = ? AND resource_id = ? ORDER BY created_at DESC LIMIT ?',
            [$resourceType, $resourceId, $limit]
        );
    }

    /**
     * Get all logs with pagination
     */
    public function getLogs(int $page = 1, int $perPage = 50): array
    {
        $offset = ($page - 1) * $perPage;
        return $this->db->query(
            'SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT ? OFFSET ?',
            [$perPage, $offset]
        );
    }

    /**
     * Log page creation
     */
    public function logPageCreated(int $userId, int $pageId, string $title): void
    {
        $this->log($userId, 'PAGE_CREATED', 'page', $pageId, ['title' => $title]);
    }

    /**
     * Log page update
     */
    public function logPageUpdated(int $userId, int $pageId, string $title): void
    {
        $this->log($userId, 'PAGE_UPDATED', 'page', $pageId, ['title' => $title]);
    }

    /**
     * Log page deletion
     */
    public function logPageDeleted(int $userId, int $pageId, string $title): void
    {
        $this->log($userId, 'PAGE_DELETED', 'page', $pageId, ['title' => $title]);
    }

    /**
     * Log document upload
     */
    public function logDocumentUploaded(int $userId, int $docId, string $filename): void
    {
        $this->log($userId, 'DOCUMENT_UPLOADED', 'document', $docId, ['filename' => $filename]);
    }

    /**
     * Log user login
     */
    public function logLogin(int $userId): void
    {
        $this->log($userId, 'LOGIN', 'user', $userId, ['ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
    }

    /**
     * Log user logout
     */
    public function logLogout(int $userId): void
    {
        $this->log($userId, 'LOGOUT', 'user', $userId);
    }
}
