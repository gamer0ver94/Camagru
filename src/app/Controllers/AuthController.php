<?php

class AuthController
{

    public function showRegister()
    {
        requireGuest();
        View::render('auth/register', ['title' => 'Sign up']);
    }

    public function register()
    {
        requireGuest();

        $username = trim(input($_POST, 'username'));
        $email    = trim(input($_POST, 'email'));
        $password = input($_POST, 'password');
        $confirm  = input($_POST, 'confirm');

        $errors = [];
        foreach ([Validator::username($username), Validator::email($email), Validator::password($password)] as $error) {
            if ($error !== '') {
                $errors[] = $error;
            }
        }
        if ($password !== $confirm) {
            $errors[] = 'The two passwords are different.';
        }
        if (User::usernameTaken($username)) {
            $errors[] = 'This username is already taken.';
        }
        if (User::emailTaken($email)) {
            $errors[] = 'This email is already used.';
        }

        if ($errors) {
            View::render('auth/register', [
                'title'  => 'Sign up',
                'errors' => $errors,
                'old'    => ['username' => $username, 'email' => $email],
            ]);
            return;
        }

        $userId = User::create($username, $email, $password);
        $code   = Token::create($userId, 'verify', 24);

        $link = getenv('APP_URL') . '/verify?token=' . $code;
        Mailer::send($email, 'Confirm your Camagru account',
            "Hello $username,\n\nClick this link to confirm your account:\n$link\n\nThe link is valid for 24 hours."
        );

        Session::flash('success', 'Account created! Check your email to confirm it.');
        redirect('/login');
    }

    public function verify()
    {
        $token = Token::find(input($_GET, 'token'), 'verify');

        if (!$token) {
            Session::flash('error', 'This link is invalid or expired.');
            redirect('/login');
        }

        User::verify($token['user_id']);
        Token::deleteForUser($token['user_id'], 'verify');

        Session::flash('success', 'Email confirmed! You can now log in.');
        redirect('/login');
    }

    public function showLogin()
    {
        requireGuest();
        View::render('auth/login', ['title' => 'Login']);
    }

    public function login()
    {
        requireGuest();

        $username = trim(input($_POST, 'username'));
        $password = input($_POST, 'password');
        $user     = User::findByUsername($username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            View::render('auth/login', [
                'title'  => 'Login',
                'errors' => ['Wrong username or password.'],
                'old'    => ['username' => $username],
            ]);
            return;
        }

        if (!$user['is_verified']) {
            View::render('auth/login', [
                'title'  => 'Login',
                'errors' => ['Please confirm your email first (check your inbox).'],
                'old'    => ['username' => $username],
            ]);
            return;
        }

        Session::login($user['id']);
        redirect('/');
    }

    public function logout()
    {
        Session::logout();
        redirect('/');
    }

    public function showForgot()
    {
        requireGuest();
        View::render('auth/forgot', ['title' => 'Forgot password']);
    }

    public function forgot()
    {
        requireGuest();

        $email = trim(input($_POST, 'email'));
        $user  = User::findByEmail($email);

        if ($user) {
            $code = Token::create($user['id'], 'reset', 1);
            $link = getenv('APP_URL') . '/reset?token=' . $code;
            Mailer::send($user['email'], 'Reset your Camagru password',
                "Hello {$user['username']},\n\nClick this link to choose a new password:\n$link\n\nThe link is valid for 1 hour."
            );
        }

        Session::flash('success', 'If this email has an account, a reset link was sent.');
        redirect('/login');
    }

    public function showReset()
    {
        requireGuest();

        $code  = input($_GET, 'token');
        $token = Token::find($code, 'reset');
        if (!$token) {
            Session::flash('error', 'This link is invalid or expired.');
            redirect('/forgot');
        }

        $user = User::findById($token['user_id']);
        View::render('auth/reset', ['title' => 'New password', 'token' => $code, 'username' => $user['username']]);
    }

    public function reset()
    {
        requireGuest();

        $code     = input($_POST, 'token');
        $password = input($_POST, 'password');
        $confirm  = input($_POST, 'confirm');

        $token = Token::find($code, 'reset');
        if (!$token) {
            Session::flash('error', 'This link is invalid or expired.');
            redirect('/forgot');
        }

        $errors = [];
        if (Validator::password($password) !== '') {
            $errors[] = Validator::password($password);
        }
        if ($password !== $confirm) {
            $errors[] = 'The two passwords are different.';
        }
        if ($errors) {
            $user = User::findById($token['user_id']);
            View::render('auth/reset', [
                'title' => 'New password', 'token' => $code, 'username' => $user['username'], 'errors' => $errors,
            ]);
            return;
        }

        User::updatePassword($token['user_id'], $password);
        User::verify($token['user_id']);
        Token::deleteForUser($token['user_id'], 'reset');

        Session::flash('success', 'Password changed! You can now log in.');
        redirect('/login');
    }
}
