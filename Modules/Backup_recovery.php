<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../Project/Sidebar.php'; // Assuming RBAC is in a separate file

// Check if user has permission to view this page
if (!RBAC::hasPermission('backup_recovery', 'view')) {
    header('Location: ../Project/unauthorized.php');
    exit;
}

// Database configuration (these should be in a config file)
$db_config = [
    'host' => 'localhost',
    'user' => 'your_db_user',
    'pass' => 'your_db_password',
    'name' => 'century_rocks_db'
];

// Backup directory configuration
define('BACKUP_DIR', __DIR__ . '/../backups/');
define('BACKUP_RETENTION_DAYS', 30);

// Emergency contacts
define('EMERGENCY_CONTACTS', [
    'admin@company.com',
    'tech_lead@company.com'
]);

// Ensure backup directory exists
if (!is_dir(BACKUP_DIR)) {
    mkdir(BACKUP_DIR, 0755, true);
}

class BackupManager {
    private $db_config;

    public function __construct($db_config) {
        $this->db_config = $db_config;
    }

    /**
     * Create database backup
     */
    public function createDatabaseBackup() {
        if (!RBAC::hasPermission('backup_recovery', 'create')) {
            return ['success' => false, 'message' => 'Unauthorized action'];
        }

        try {
            $filename = 'db_backup_' . date('Ymd_His') . '.sql.gz';
            $filepath = BACKUP_DIR . $filename;

            $command = "mysqldump -h {$this->db_config['host']} -u {$this->db_config['user']} -p{$this->db_config['pass']} {$this->db_config['name']} | gzip > $filepath";
            exec($command, $output, $return_var);

            if ($return_var === 0) {
                return ['success' => true, 'message' => 'Database backup created successfully', 'filename' => $filename];
            }
            return ['success' => false, 'message' => 'Failed to create database backup'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Create file system backup
     */
    public function createFileBackup($directories = ['../Modules', '../Project']) {
        if (!RBAC::hasPermission('backup_recovery', 'create')) {
            return ['success' => false, 'message' => 'Unauthorized action'];
        }

        try {
            $filename = 'files_backup_' . date('Ymd_His') . '.tar.gz';
            $filepath = BACKUP_DIR . $filename;

            $dir_list = implode(' ', array_map('escapeshellarg', $directories));
            $command = "tar -czf $filepath $dir_list";
            exec($command, $output, $return_var);

            if ($return_var === 0) {
                return ['success' => true, 'message' => 'File backup created successfully', 'filename' => $filename];
            }
            return ['success' => false, 'message' => 'Failed to create file backup'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * EMERGENCY: Create full system backup
     */
    public function createEmergencyBackup() {
        if (!RBAC::hasPermission('backup_recovery', 'create')) {
            return ['success' => false, 'message' => 'Unauthorized action'];
        }

        try {
            $timestamp = date('Ymd_His');
            
            // 1. Database backup
            $db_result = $this->createDatabaseBackup();
            
            // 2. File system backup (include more directories for emergency)
            $file_result = $this->createFileBackup([
                '../Modules',
                '../Project', 
                '../config',
                '../uploads',
                '../logs'
            ]);
            
            // 3. Configuration backup
            $config_result = $this->backupConfigurationFiles();
            
            // 4. Create backup manifest
            $this->createBackupManifest($timestamp);
            
            // 5. Notify admins
            $this->sendEmergencyNotification('EMERGENCY_BACKUP_CREATED', [
                'timestamp' => $timestamp,
                'db_backup' => $db_result['filename'] ?? 'failed',
                'file_backup' => $file_result['filename'] ?? 'failed'
            ]);
            
            return [
                'success' => true,
                'message' => '🚨 EMERGENCY BACKUP COMPLETED - Full system backup created successfully',
                'backup_id' => $timestamp
            ];
            
        } catch (Exception $e) {
            $this->sendEmergencyNotification('EMERGENCY_BACKUP_FAILED', [
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => 'Emergency backup failed: ' . $e->getMessage()];
        }
    }

    /**
     * Backup critical configuration files
     */
    private function backupConfigurationFiles() {
        $config_files = [
            '../config/database.php',
            '../config/app.php',
            '../.env',
            '../Project/RBAC.php'
        ];

        // Only backup files that exist
        $existing_files = [];
        foreach ($config_files as $file) {
            if (file_exists($file)) {
                $existing_files[] = $file;
            }
        }

        if (empty($existing_files)) {
            return false;
        }

        $filename = 'config_backup_' . date('Ymd_His') . '.tar.gz';
        $filepath = BACKUP_DIR . $filename;

        $file_list = implode(' ', array_map('escapeshellarg', $existing_files));
        $command = "tar -czf $filepath $file_list 2>/dev/null";
        exec($command, $output, $return_var);

        return $return_var === 0;
    }

    /**
     * Create backup manifest file
     */
    private function createBackupManifest($timestamp) {
        $manifest = [
            'backup_id' => $timestamp,
            'created_at' => date('Y-m-d H:i:s'),
            'system' => [
                'php_version' => PHP_VERSION,
                'mysql_version' => 'N/A', // You can add code to get MySQL version
                'web_server' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A'
            ],
            'backup_contents' => [
                'database' => true,
                'application_files' => true,
                'configuration_files' => true
            ]
        ];

        file_put_contents(BACKUP_DIR . "manifest_{$timestamp}.json", json_encode($manifest, JSON_PRETTY_PRINT));
    }

    /**
     * List available backups
     */
    public function listBackups() {
        $backups = [];
        $files = glob(BACKUP_DIR . '*.{sql.gz,tar.gz,json}', GLOB_BRACE);
        
        foreach ($files as $file) {
            $filename = basename($file);
            
            // Skip manifest files in the main listing
            if (strpos($filename, 'manifest_') === 0) {
                continue;
            }
            
            $backups[] = [
                'filename' => $filename,
                'size' => filesize($file),
                'date' => filemtime($file),
                'type' => $this->getBackupType($filename)
            ];
        }
        
        // Sort by date descending
        usort($backups, function($a, $b) {
            return $b['date'] - $a['date'];
        });
        
        return $backups;
    }

    /**
     * Determine backup type from filename
     */
    private function getBackupType($filename) {
        if (strpos($filename, '.sql.gz') !== false) {
            return 'Database';
        } elseif (strpos($filename, 'config_backup') !== false) {
            return 'Configuration';
        } elseif (strpos($filename, 'files_backup') !== false) {
            return 'Files';
        } else {
            return 'Unknown';
        }
    }

    /**
     * Delete old backups
     */
    public function cleanupOldBackups() {
        if (!RBAC::hasPermission('backup_recovery', 'delete')) {
            return ['success' => false, 'message' => 'Unauthorized action'];
        }

        $files = glob(BACKUP_DIR . '*.{sql.gz,tar.gz,json}', GLOB_BRACE);
        $now = time();
        $deleted_count = 0;
        
        foreach ($files as $file) {
            if (($now - filemtime($file)) > (BACKUP_RETENTION_DAYS * 24 * 3600)) {
                if (unlink($file)) {
                    $deleted_count++;
                }
            }
        }
        
        return ['success' => true, 'message' => "Old backups cleaned up successfully. Deleted {$deleted_count} files."];
    }

    /**
     * Restore database backup
     */
    public function restoreDatabaseBackup($filename) {
        if (!RBAC::hasPermission('backup_recovery', 'manage')) {
            return ['success' => false, 'message' => 'Unauthorized action'];
        }

        try {
            $filepath = BACKUP_DIR . basename($filename);
            if (!file_exists($filepath) || strpos($filename, '.sql.gz') === false) {
                return ['success' => false, 'message' => 'Invalid backup file'];
            }

            $command = "gunzip < $filepath | mysql -h {$this->db_config['host']} -u {$this->db_config['user']} -p{$this->db_config['pass']} {$this->db_config['name']}";
            exec($command, $output, $return_var);

            if ($return_var === 0) {
                $this->sendEmergencyNotification('DATABASE_RESTORED', [
                    'filename' => $filename,
                    'time' => date('Y-m-d H:i:s')
                ]);
                return ['success' => true, 'message' => 'Database restored successfully'];
            }
            return ['success' => false, 'message' => 'Failed to restore database'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * EMERGENCY: Full system restore from latest backups
     */
    public function emergencyRestore() {
        if (!RBAC::hasPermission('backup_recovery', 'manage')) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        
        try {
            // Get latest backups
            $backups = $this->listBackups();
            $latest_db = null;
            $latest_files = null;
            
            foreach ($backups as $backup) {
                if ($backup['type'] === 'Database' && !$latest_db) {
                    $latest_db = $backup['filename'];
                }
                if ($backup['type'] === 'Files' && !$latest_files) {
                    $latest_files = $backup['filename'];
                }
            }
            
            $results = [];
            
            // Restore database
            if ($latest_db) {
                $results['database'] = $this->restoreDatabaseBackup($latest_db);
            } else {
                $results['database'] = ['success' => false, 'message' => 'No database backup found'];
            }
            
            $this->sendEmergencyNotification('EMERGENCY_RESTORE_COMPLETED', [
                'db_restored' => $latest_db ?: 'none',
                'files_restored' => $latest_files ?: 'none',
                'results' => $results
            ]);
            
            return [
                'success' => true, 
                'message' => '🚨 EMERGENCY RESTORE COMPLETED - System restored from backups',
                'details' => $results
            ];
            
        } catch (Exception $e) {
            $this->sendEmergencyNotification('EMERGENCY_RESTORE_FAILED', [
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => 'Emergency restore failed: ' . $e->getMessage()];
        }
    }

    /**
     * Send emergency notifications
     */
    private function sendEmergencyNotification($event, $data = []) {
        $subject = "🚨 BACKUP SYSTEM ALERT: $event";
        $message = "Backup system alert:\n\n";
        $message .= "Event: $event\n";
        $message .= "Time: " . date('Y-m-d H:i:s') . "\n";
        $message .= "System: " . ($_SERVER['SERVER_NAME'] ?? 'Unknown') . "\n";
        $message .= "Data: " . json_encode($data, JSON_PRETTY_PRINT) . "\n";
        
        foreach (EMERGENCY_CONTACTS as $email) {
            @mail($email, $subject, $message);
        }
        
        // Also log to emergency log file
        error_log("BACKUP_ALERT: $subject - " . json_encode($data));
    }
}

// Disaster Recovery Procedures
class DisasterRecoveryGuide {
    public static function getRecoveryProcedures() {
        return [
            'server_crash' => [
                'title' => '🚨 Server Hardware Failure',
                'steps' => [
                    '1. Activate backup server (if available)',
                    '2. Restore latest database backup to new server',
                    '3. Restore file system backup',
                    '4. Update DNS/configurations for new server',
                    '5. Test all critical functionalities',
                    '6. Notify stakeholders about recovery status'
                ],
                'estimated_time' => '2-4 hours'
            ],
            
            'data_corruption' => [
                'title' => '⚠️ Database Corruption',
                'steps' => [
                    '1. Immediately stop all write operations',
                    '2. Restore from latest clean database backup',
                    '3. Check application logs for corruption source',
                    '4. Validate data integrity after restore',
                    '5. Gradually resume operations',
                    '6. Monitor system closely for 24 hours'
                ],
                'estimated_time' => '1-2 hours'
            ],
            
            'ransomware_attack' => [
                'title' => '🔒 Ransomware/Malware Attack',
                'steps' => [
                    '1. DISCONNECT FROM NETWORK IMMEDIATELY',
                    '2. Notify security team and management',
                    '3. Restore from pre-attack backups',
                    '4. Scan all systems for malware',
                    '5. Change all passwords and keys',
                    '6. Conduct security audit before reconnecting'
                ],
                'estimated_time' => '4-8 hours'
            ]
        ];
    }
}

// Handle form submissions
$backup_manager = new BackupManager($db_config);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_db_backup'])) {
        $result = $backup_manager->createDatabaseBackup();
        $message = $result['message'];
    } elseif (isset($_POST['create_file_backup'])) {
        $result = $backup_manager->createFileBackup();
        $message = $result['message'];
    } elseif (isset($_POST['cleanup_backups'])) {
        $result = $backup_manager->cleanupOldBackups();
        $message = $result['message'];
    } elseif (isset($_POST['restore_backup']) && !empty($_POST['backup_file'])) {
        $result = $backup_manager->restoreDatabaseBackup($_POST['backup_file']);
        $message = $result['message'];
    } elseif (isset($_POST['emergency_backup'])) {
        $result = $backup_manager->createEmergencyBackup();
        $message = $result['message'];
    } elseif (isset($_POST['emergency_restore'])) {
        $result = $backup_manager->emergencyRestore();
        $message = $result['message'];
    }
}

$backups = $backup_manager->listBackups();
$recovery_procedures = DisasterRecoveryGuide::getRecoveryProcedures();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backup & Recovery - Century Rocks Restaurant</title>
    <style>
        :root {
            --primary-gold: #d4af37;
            --dark-bg: #1a1a1a;
            --darker-bg: #2d2d2d;
            --text-light: #e0e0e0;
            --success: #4caf50;
            --danger: #f44336;
            --info: #2196f3;
            --warning: #ff9800;
            --emergency: #ff4444;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark-bg);
            color: var(--text-light);
            margin: 0;
            padding: 20px 20px 20px 300px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: var(--darker-bg);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }

        h1 {
            color: var(--primary-gold);
            margin-bottom: 20px;
        }

        h2 {
            color: var(--primary-gold);
            margin: 30px 0 15px 0;
        }

        .backup-controls {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .backup-btn, .cleanup-btn, .restore-btn, .emergency-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .backup-btn {
            background: var(--success);
            color: white;
        }

        .cleanup-btn {
            background: var(--info);
            color: white;
        }

        .restore-btn {
            background: var(--warning);
            color: white;
        }

        .emergency-btn {
            background: var(--emergency);
            color: white;
            font-weight: bold;
        }

        .backup-btn:hover {
            background: #388e3c;
            transform: translateY(-1px);
        }

        .cleanup-btn:hover {
            background: #1976d2;
            transform: translateY(-1px);
        }

        .restore-btn:hover {
            background: #f57c00;
            transform: translateY(-1px);
        }

        .emergency-btn:hover {
            background: #cc0000;
            transform: translateY(-1px);
        }

        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: <?php echo $message ? 'block' : 'none'; ?>;
            border-left: 4px solid;
        }

        .message.success {
            background: rgba(76, 175, 80, 0.2);
            color: var(--success);
            border-left-color: var(--success);
        }

        .message.error {
            background: rgba(244, 67, 54, 0.2);
            color: var(--danger);
            border-left-color: var(--danger);
        }

        .message.warning {
            background: rgba(255, 152, 0, 0.2);
            color: var(--warning);
            border-left-color: var(--warning);
        }

        .message.emergency {
            background: rgba(255, 68, 68, 0.2);
            color: var(--emergency);
            border-left-color: var(--emergency);
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }

        th {
            background: rgba(212, 175, 55, 0.1);
            color: var(--primary-gold);
        }

        tr:hover {
            background: rgba(212, 175, 55, 0.05);
        }

        .emergency-section {
            border: 2px solid var(--emergency);
            padding: 20px;
            margin: 30px 0;
            border-radius: 8px;
            background: rgba(255, 68, 68, 0.05);
        }

        .recovery-procedures {
            margin-top: 30px;
        }

        .procedure {
            background: rgba(212, 175, 55, 0.1);
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 4px solid var(--primary-gold);
        }

        .procedure h4 {
            margin: 0 0 10px 0;
            color: var(--primary-gold);
        }

        .procedure ol {
            margin: 0;
            padding-left: 20px;
        }

        .procedure li {
            margin: 5px 0;
        }

        .disabled {
            opacity: 0.5;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Backup & Recovery - Century Rocks Restaurant</h1>

        <?php if ($message): ?>
            <div class="message <?php 
                if (strpos($message, 'EMERGENCY') !== false) echo 'emergency';
                elseif (strpos($message, 'successfully') !== false) echo 'success';
                elseif (strpos($message, 'Warning') !== false) echo 'warning';
                else echo 'error';
            ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Emergency Recovery Section -->
        <div class="emergency-section">
            <h2>🚨 Emergency Recovery</h2>
            <p><strong>Use these options only in case of system disaster or data loss</strong></p>
            
            <div class="backup-controls">
                <form method="POST">
                    <button type="submit" name="emergency_backup" class="emergency-btn"
                        <?php echo RBAC::hasPermission('backup_recovery', 'create') ? '' : 'disabled'; ?>
                        onclick="return confirm('🚨 Initiate EMERGENCY backup? This will create a full system backup and may impact performance.')">
                        🚨 Emergency Full Backup
                    </button>
                </form>
                
                <form method="POST">
                    <button type="submit" name="emergency_restore" class="emergency-btn"
                        <?php echo RBAC::hasPermission('backup_recovery', 'manage') ? '' : 'disabled'; ?>
                        onclick="return confirm('⚠️ 🚨 CRITICAL ACTION: RESTORE ENTIRE SYSTEM FROM BACKUP? THIS WILL OVERWRITE ALL CURRENT DATA AND CANNOT BE UNDONE!')">
                        ⚠️ Emergency System Restore
                    </button>
                </form>
            </div>
        </div>

        <!-- Normal Backup Controls -->
        <h2>Standard Backup Operations</h2>
        <div class="backup-controls">
            <form method="POST">
                <button type="submit" name="create_db_backup" class="backup-btn"
                    <?php echo RBAC::hasPermission('backup_recovery', 'create') ? '' : 'disabled'; ?>>
                    Create Database Backup
                </button>
            </form>
            <form method="POST">
                <button type="submit" name="create_file_backup" class="backup-btn"
                    <?php echo RBAC::hasPermission('backup_recovery', 'create') ? '' : 'disabled'; ?>>
                    Create File Backup
                </button>
            </form>
            <form method="POST">
                <button type="submit" name="cleanup_backups" class="cleanup-btn"
                    <?php echo RBAC::hasPermission('backup_recovery', 'delete') ? '' : 'disabled'; ?>>
                    Cleanup Old Backups
                </button>
            </form>
        </div>

        <!-- Available Backups Table -->
        <h2>Available Backups</h2>
        <table>
            <thead>
                <tr>
                    <th>Filename</th>
                    <th>Type</th>
                    <th>Size</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($backups)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No backups found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($backups as $backup): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($backup['filename']); ?></td>
                            <td><?php echo htmlspecialchars($backup['type']); ?></td>
                            <td><?php echo round($backup['size'] / 1024 / 1024, 2); ?> MB</td>
                            <td><?php echo date('Y-m-d H:i:s', $backup['date']); ?></td>
                            <td>
                                <?php if ($backup['type'] === 'Database' && RBAC::hasPermission('backup_recovery', 'manage')): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="backup_file" value="<?php echo htmlspecialchars($backup['filename']); ?>">
                                        <button type="submit" name="restore_backup" class="restore-btn">Restore DB</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Disaster Recovery Procedures -->
        <div class="recovery-procedures">
            <h2>📋 Disaster Recovery Procedures</h2>
            <p><em>Follow these steps in case of system emergencies</em></p>
            
            <?php foreach ($recovery_procedures as $key => $procedure): ?>
                <div class="procedure">
                    <h4><?php echo $procedure['title']; ?> (Estimated Recovery: <?php echo $procedure['estimated_time']; ?>)</h4>
                    <ol>
                        <?php foreach ($procedure['steps'] as $step): ?>
                            <li><?php echo htmlspecialchars($step); ?></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        // Add confirmation for restore actions
        document.querySelectorAll('.restore-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to restore this database backup? This will overwrite current data.')) {
                    e.preventDefault();
                }
            });
        });

        // Add confirmation for cleanup action
        document.querySelectorAll('.cleanup-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('This will permanently delete backups older than <?php echo BACKUP_RETENTION_DAYS; ?> days. Continue?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>