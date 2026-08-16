<?php

class Auth
{
    public static function login($email, $password)
    {
        $db = Database::get();

                $stmt = $db->prepare("
            SELECT *
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute([
            'email' => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // heslo porovnavam s hashem z databaze
        if ($user && password_verify($password, $user['password'])) {

            // v session mi staci zakladni data o uzivateli
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            return true;
        }

        return false;
    }

    public static function user()
    {
                return $_SESSION['user'] ?? null;
    }

    public static function isLogged()
    {
        return isset($_SESSION['user']);
    }

    public static function isAdmin()
    {
                return self::isLogged()
            && $_SESSION['user']['role'] === 'admin';
    }

    public static function requireLogin()
    {
        // bez prihlaseni se na tyhle stranky neda dostat
        if (!self::isLogged()) {
            header('Location: login.php');
            exit;
        }
    }

    public static function requireAdmin()
    {
                self::requireLogin();

        if (!self::isAdmin()) {
            die('Access denied.');
        }
    }

    public static function logout()
    {
                session_destroy();
    }
}
