<?php

namespace App\Utils;

use App\Utils\Session;
use App\Models\UserModel;
use App\Repositries\UserRepositorie;

class Auth
{
    private static ?UserModel $currentuser = null;
    public static function attempt(string $mail, string $password): bool
    {
        $userRepo = new UserRepositorie();
        $reponse = $userRepo->findByEmail($mail);
        if ($reponse === null) {
            return false;
        }
        $user = $userRepo->hydrater($reponse);
        if (!password_verify($password, $user->getpassword())) {
            return false;
        }
        self::login($user);
        return true;
    }
    public static function login(UserModel $user): void
    {
        // Session::start();
        Session::set('id', $user->getid());
        self::$currentuser = $user;
    }
    public static function logout(): void
    {
        Session::destroy();
        self::$currentuser = null;
    }
}
