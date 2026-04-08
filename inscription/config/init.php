<?php
    session_start();

    // Connexion centralisée
    try
    {
        $db = new PDO('sqlite:' . __DIR__ . '/../database/database.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    catch (Exception $e)
    {
        http_response_code(500);
        echo "Erreur de connexion à la base de données.";
        exit;
    }

    // CSRF helpers
    function csrf_token()
    {
        if (empty($_SESSION['csrf_token']))
        {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    
        return $_SESSION['csrf_token'];
    }

    function verify_csrf($token)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
    }

    // Simple auth helpers for admin
    function require_admin()
    {
        if (empty($_SESSION['admin']))
        {
            // Vérifier si le fichier appelant est dans le dossier admin
            $backtrace = debug_backtrace();
            $caller_file = isset($backtrace[1]['file']) ? $backtrace[1]['file'] : '';
            $is_in_admin = strpos($caller_file, '/admin/') !== false;
        
            if ($is_in_admin)
            {
                // On est dans /admin/* donc redirection vers login.php (même dossier)
                header('Location: login.php');
            }
            else
            {
                // On est à la racine donc redirection vers admin/login.php
                header('Location: admin/login.php');
            }
        
            exit;
        }
    }

    function admin_login($username, $password)
    {
        global $db;
        $stmt = $db->prepare('SELECT * FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($admin && password_verify($password, $admin['password']))
        {
            session_regenerate_id(true);
            $_SESSION['admin'] = $admin['username'];
            return true;
        }
    
        return false;
    }

    function admin_logout()
    {
        unset($_SESSION['admin']);
        session_regenerate_id(true);
    }
?>
