<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Enhanced RBAC System
 * Defines granular permissions for each user role
 */
class RBAC {
    private static $permissions = [
        'Owner' => [
            'dashboard'    => ['view', 'edit', 'export'],
            'menu'         => ['view', 'edit', 'create', 'delete'],
            'orders'       => ['view', 'edit', 'create', 'delete', 'process'],
            'recipes'      => ['view', 'edit', 'create', 'delete'],
            'inventory'    => ['view', 'edit', 'create', 'delete', 'adjust'],
            'stock_movements' => ['view', 'edit', 'create', 'delete'],
            'low_stock_alerts' => ['view', 'edit', 'create', 'delete', 'resolve'],
            'expiry_tracker' => ['view', 'edit', 'create', 'delete'],
            'sales_analytics' => ['view', 'edit', 'export'],
            'staff'        => ['view', 'edit', 'create', 'delete', 'manage'],
            'settings'     => ['view', 'edit', 'configure'],
            'backup_recovery' => ['view', 'edit', 'create', 'delete', 'manage']
        ],
        'Manager' => [
            'dashboard'    => ['view', 'export'],
            'menu'         => ['view', 'edit', 'create'],
            'orders'       => ['view', 'edit', 'create', 'process'],
            'recipes'      => ['view', 'edit', 'create'],
            'inventory'    => ['view', 'adjust'],
            'stock_movements' => ['view'],
            'low_stock_alerts' => ['view', 'edit', 'resolve'],
            'expiry_tracker' => ['view', 'edit'],
            'sales_analytics' => ['view', 'export'],
            'staff'        => ['view'],
            'settings'     => ['view'],
            'backup_recovery' => ['view']
        ],
        'Staff' => [
            'dashboard'    => ['view'],
            'menu'         => [],
            'orders'       => ['view', 'edit', 'process'],
            'recipes'      => ['view'],
            'inventory'    => [],
            'stock_movements' => [],
            'low_stock_alerts' => ['view'],
            'expiry_tracker' => [],
            'sales_analytics' => [],
            'staff'        => [],
            'settings'     => [],
            'backup_recovery' => []
        ]
    ];

    /**
     * Check if user has permission for a module
     */
    public static function hasPermission($module, $action = 'view') {
        $user_role = $_SESSION['role'] ?? 'Staff';
        
        if (!isset(self::$permissions[$user_role][$module])) {
            return false;
        }
        
        return in_array($action, self::$permissions[$user_role][$module]);
    }

    /**
     * Get module access level
     */
    public static function getAccessLevel($module) {
        if (!self::hasPermission($module)) {
            return 'restricted';
        }
        
        if (self::hasPermission($module, 'edit') || 
            self::hasPermission($module, 'create') || 
            self::hasPermission($module, 'delete')) {
            return 'full-access';
        }
        
        return 'view-only';
    }

    /**
     * Get all permissions for current user
     */
    public static function getUserPermissions() {
        $user_role = $_SESSION['role'] ?? 'Staff';
        return self::$permissions[$user_role] ?? [];
    }

    /**
     * Check if user can access module at all
     */
    public static function canAccessModule($module) {
        return self::hasPermission($module, 'view');
    }
}

/**
 * Navigation Configuration
 */
class Navigation {
    private static $modules = [
        'dashboard' => [
            'title' => 'Dashboard',
            'icon' => '📊',
            'url' => '../Project/Dashboard.php',
            'pages' => ['Dashboard.php'],
            'section' => 'Main Navigation'
        ],
        'orders' => [
            'title' => 'Orders',
            'icon' => '📋',
            'url' => '../Modules/Orders.php',
            'pages' => ['Orders.php'],
            'section' => 'Operations'
        ],
        'recipes' => [
            'title' => 'Recipes',
            'icon' => '👨‍🍳',
            'url' => '../Modules/Recipes.php',
            'pages' => ['Recipes.php'],
            'section' => 'Operations'
        ],
        'low_stock_alerts' => [
            'title' => 'Low Stock Alerts',
            'icon' => '🚨',
            'url' => '../Modules/low_stock_alerts.php',
            'pages' => ['low_stock_alerts.php'],
            'section' => 'Inventory Management'
        ],
        'menu' => [
            'title' => 'Menu Management',
            'icon' => '🍽️',
            'url' => '../Modules/menu.php',
            'pages' => ['menu.php'],
            'section' => 'Operations'
        ],
        'inventory' => [
            'title' => 'Inventory',
            'icon' => '📦',
            'url' => '../Modules/inventory.php',
            'pages' => ['inventory.php'],
            'section' => 'Inventory Management'
        ],
        'stock_movements' => [
            'title' => 'Stock Movements',
            'icon' => '🔄',
            'url' => '../Modules/stock_movements.php',
            'pages' => ['stock_movements.php'],
            'section' => 'Inventory Management'
        ],
        'expiry_tracker' => [
            'title' => 'Expiry Tracker',
            'icon' => '⏰',
            'url' => '../Modules/Expiry_tracker.php',
            'pages' => ['Expiry_tracker.php'],
            'section' => 'Inventory Management'
        ],
        'sales_analytics' => [
            'title' => 'Sales & Analytics',
            'icon' => '📈',
            'url' => '../Modules/Sales.php',
            'pages' => ['Sales.php'],
            'section' => 'Reports'
        ],
        'staff' => [
            'title' => 'Staff Management',
            'icon' => '👥',
            'url' => '../Modules/Staff.php',
            'pages' => ['Staff.php'],
            'section' => 'Administration'
        ],
        'settings' => [
            'title' => 'System Settings',
            'icon' => '⚙️',
            'url' => '../Modules/Settings.php',
            'pages' => ['Settings.php'],
            'section' => 'Administration'
        ],
        'backup_recovery' => [
            'title' => 'Backup & Recovery',
            'icon' => '💾',
            'url' => '../Modules/Backup_recovery.php',
            'pages' => ['Backup_recovery.php'],
            'section' => 'Administration'
        ]
    ];

    /**
     * Get current module based on page
     */
    public static function getCurrentModule() {
        $current_page = basename($_SERVER['PHP_SELF']);
        
        foreach (self::$modules as $module => $config) {
            if (in_array($current_page, $config['pages'])) {
                return $module;
            }
        }
        
        return 'dashboard';
    }

    /**
     * Get navigation structure for current user
     */
    public static function getNavigation() {
        $user_role = $_SESSION['role'] ?? 'Staff';
        $filtered_modules = [];
        
        foreach (self::$modules as $module => $config) {
            if (RBAC::canAccessModule($module)) {
                $filtered_modules[$module] = $config;
            }
        }
        
        // Group by sections
        $sections = [];
        foreach ($filtered_modules as $module => $config) {
            $section = $config['section'];
            if (!isset($sections[$section])) {
                $sections[$section] = [];
            }
            $sections[$section][] = $module;
        }
        
        return [
            'sections' => $sections,
            'modules' => $filtered_modules
        ];
    }

    /**
     * Check if page is active
     */
    public static function isActive($module) {
        return self::getCurrentModule() === $module;
    }
}

// Initialize user data
$user_role = $_SESSION['role'] ?? 'Staff';
$username = $_SESSION['username'] ?? 'User';
$current_module = Navigation::getCurrentModule();
$navigation = Navigation::getNavigation();

// Role display colors
$role_colors = [
    'Owner' => '#ff9800',
    'Manager' => '#2196f3',
    'Staff' => '#4caf50'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Century Rocks Restaurant - Navigation</title>
    <style>
        :root {
            --primary-gold: #d4af37;
            --dark-bg: #1a1a1a;
            --darker-bg: #2d2d2d;
            --text-light: #e0e0e0;
            --text-white: #ffffff;
            --success: #4caf50;
            --info: #2196f3;
            --warning: #ff9800;
            --danger: #f44336;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, var(--dark-bg) 0%, var(--darker-bg) 100%);
            position: fixed;
            left: 0;
            top: 0;
            padding: 0;
            border-right: 3px solid var(--primary-gold);
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 5px 0 15px rgba(0,0,0,0.3);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar-header {
            text-align: center;
            padding: 25px 20px;
            border-bottom: 2px solid rgba(212, 175, 55, 0.4);
            background: rgba(0, 0, 0, 0.3);
            margin-bottom: 10px;
        }

        .sidebar-header h2 {
            color: var(--primary-gold);
            margin: 0;
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav li {
            margin: 2px 0;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 16px 25px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            position: relative;
            font-size: 0.95rem;
        }

        .sidebar-nav a:hover {
            background: rgba(212, 175, 55, 0.15);
            border-left-color: var(--primary-gold);
            color: var(--text-white);
            transform: translateX(2px);
        }

        .sidebar-nav a.active {
            background: rgba(212, 175, 55, 0.25);
            border-left-color: var(--primary-gold);
            color: var(--primary-gold);
            font-weight: 500;
            box-shadow: inset 0 0 10px rgba(212, 175, 55, 0.1);
        }

        .sidebar-nav .nav-icon {
            margin-right: 15px;
            font-size: 1.3rem;
            width: 24px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .sidebar-nav a:hover .nav-icon {
            transform: scale(1.1);
        }

        .sidebar-section {
            padding: 18px 25px 12px;
            color: var(--primary-gold);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            margin-top: 5px;
            background: rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .sidebar-section::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 25px;
            right: 25px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);
        }

        .user-info {
            padding: 25px 20px;
            text-align: center;
            border-top: 2px solid rgba(212, 175, 55, 0.3);
            margin-top: 20px;
            background: rgba(0, 0, 0, 0.3);
        }

        .user-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-gold), #f4d03f);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.8rem;
            border: 3px solid rgba(255,255,255,0.1);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .user-name {
            color: var(--text-white);
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .user-role {
            color: var(--primary-gold);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .role-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: <?php echo $role_colors[$user_role] ?? '#4caf50'; ?>;
            box-shadow: 0 0 8px <?php echo $role_colors[$user_role] ?? '#4caf50'; ?>;
        }

        .access-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            margin-left: auto;
            font-weight: 600;
            letter-spacing: 0.5px;
            border: 1px solid;
        }

        .view-only-badge {
            background: rgba(76, 175, 80, 0.15);
            color: var(--success);
            border-color: rgba(76, 175, 80, 0.3);
        }

        .full-access-badge {
            background: rgba(33, 150, 243, 0.15);
            color: var(--info);
            border-color: rgba(33, 150, 243, 0.3);
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(244, 67, 54, 0.1);
            color: var(--danger);
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid rgba(244, 67, 54, 0.3);
            margin-top: 10px;
            width: 80%;
            gap: 8px;
        }

        .logout-btn:hover {
            background: rgba(244, 67, 54, 0.2);
            color: #ff5252;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(244, 67, 54, 0.2);
        }

        /* Scrollbar styling */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(212, 175, 55, 0.5);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(212, 175, 55, 0.7);
        }

        /* Animation for sidebar items */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .sidebar-nav li {
            animation: slideIn 0.3s ease forwards;
        }

        .sidebar-nav li:nth-child(n) {
            animation-delay: calc(0.05s * var(--i));
        }

        .no-access-message {
            text-align: center;
            padding: 20px;
            color: var(--text-light);
            font-style: italic;
            opacity: 0.7;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header">
        <h2>🍽️ Century Rocks Restaurant</h2>
    </div>
    
    <ul class="sidebar-nav">
        <?php 
        $section_count = 0;
        foreach ($navigation['sections'] as $section_title => $section_modules): 
            $section_count++;
        ?>
            <li class="sidebar-section"><?php echo htmlspecialchars($section_title); ?></li>
            <?php foreach ($section_modules as $index => $module): 
                $module_config = $navigation['modules'][$module];
                $access_level = RBAC::getAccessLevel($module);
                $is_active = Navigation::isActive($module);
            ?>
                <li style="--i: <?php echo $index + 1; ?>">
                    <a href="<?php echo $module_config['url']; ?>" 
                       class="<?php echo $is_active ? 'active' : ''; ?>">
                        <span class="nav-icon"><?php echo $module_config['icon']; ?></span>
                        <?php echo htmlspecialchars($module_config['title']); ?>
                        <?php if ($access_level == 'view-only'): ?>
                            <span class="access-badge view-only-badge">View</span>
                        <?php elseif ($access_level == 'full-access'): ?>
                            <span class="access-badge full-access-badge">Full</span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php endforeach; ?>
        
        <?php if (empty($navigation['sections'])): ?>
            <li class="no-access-message">
                No modules accessible with current permissions
            </li>
        <?php endif; ?>
    </ul>
    
    <div class="user-info">
        <div class="user-avatar">
            👤
        </div>
        <div class="user-name"><?php echo htmlspecialchars($username); ?></div>
        <div class="user-role">
            <span class="role-indicator"></span>
            <?php echo htmlspecialchars($user_role); ?>
        </div>
        <a href="../Project/logout.php" class="logout-btn">
            🚪 Logout
        </a>
    </div>
</div>

<script>
    // Add subtle animations and interactions
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarLinks = document.querySelectorAll('.sidebar-nav a');
        
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (!this.classList.contains('active')) {
                    // Add loading state
                    this.style.opacity = '0.7';
                    setTimeout(() => {
                        this.style.opacity = '1';
                    }, 300);
                }
            });
        });

        // Add hover effects for badges
        const badges = document.querySelectorAll('.access-badge');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1)';
            });
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    });
</script>
</body>
</html>