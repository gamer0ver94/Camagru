<?php
// Account pages: register, confirm email, login, logout, forgot / reset password.

class AuthController
{
    // ===== Register =====

    // GET /register : show the sign-up form
    public function showRegister()
    {
        requireGuest();
        View::render('auth/register', ['title' => 'Sign up']);
    }

    // POST /register : create the account and send the confirmation email
    public function register()
    {
        requireGuest();

        // Read the form
        // $_POST: PHP ARRAY WITH THE SENT FORM FIELDS ; ?? '': EMPTY TEXT IF THE FIELD IS MISSING
        // TRIM(): REMOVES SPACES AT THE START AND END OF THE TEXT
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        // Check every field, keep only the real error messages
        // ARRAY_FILTER(): REMOVES THE EMPTY ITEMS ('') FROM AN ARRAY
        $errors = array_filter([
            Validator::username($username),
            Validator::email($email),
            Validator::password($password),
        ]);
        if ($password !== $confirm) {
            $errors[] = 'The two passwords are different.';
        }
        if (User::usernameTaken($username)) {
            $errors[] = 'This username is already taken.';
        }
        if (User::emailTaken($email)) {
            $errors[] = 'This email is already used.';
        }

        // Errors: show the form again with the typed values
        if ($errors) {
            View::render('auth/register', [
                'title'  => 'Sign up',
                'errors' => $errors,
                'old'    => ['username' => $username, 'email' => $email],
            ]);
            return;
        }

        // Create the user and a confirmation code valid for 24 hours
        $userId = User::create($username, $email, $password);
        $code   = Token::create($userId, 'verify', 24);

        // Email with the confirmation link
        // GETENV(): READS A VALUE FROM THE ENVIRONMENT (OUR .ENV FILE)
        $link = getenv('APP_URL') . '/verify?token=' . $code;
        Mailer::send($email, 'Confirm your Camagru account',
            "Hello $username,\n\nClick this link to confirm your account:\n$link\n\nThe link is valid for 24 hours."
        );

        Session::flash('success', 'Account created! Check your email to confirm it.');
        redirect('/login');
    }

    // GET /verify?token=... : the link from the confirmation email
    public function verify()
    {
        // $_GET: PHP ARRAY WITH THE VALUES IN THE URL (AFTER THE "?")
        $token = Token::find($_GET['token'] ?? '', 'verify');

        if (!$token) {
            Session::flash('error', 'This link is invalid or expired.');
            redirect('/login');
        }

        User::verify($token['user_id']);
        Token::deleteForUser($token['user_id'], 'verify'); // the link works only once

        Session::flash('success', 'Email confirmed! You can now log in.');
        redirect('/login');
    }

    // ===== Login / logout =====

    // GET /login : show the login form
    public function showLogin()
    {
        requireGuest();
        View::render('auth/login', ['title' => 'Login']);
    }

    // POST /login : check username + password
    public function login()
    {
        requireGuest();

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $user     = User::findByUsername($username);

        // Same message for "unknown user" and "wrong password" (don't tell which one)
        // PASSWORD_VERIFY(): TRUE IF THE PASSWORD MATCHES THE SAVED HASH
        if (!$user || !password_verify($password, $user['password_hash'])) {
            View::render('auth/login', [
                'title'  => 'Login',
                'errors' => ['Wrong username or password.'],
                'old'    => ['username' => $username],
            ]);
            return;
        }

        // The email must be confirmed first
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

    // POST /logout : one click, from any page (button in the header)
    public function logout()
    {
        Session::logout();
        redirect('/');
    }

    // ===== Forgot / reset password =====

    // GET /forgot : show the "forgot password" form
    public function showForgot()
    {
        requireGuest();
        View::render('auth/forgot', ['title' => 'Forgot password']);
    }

    // POST /forgot : send a reset link if the email exists
    public function forgot()
    {
        requireGuest();

        $email = trim($_POST['email'] ?? '');
        $user  = User::findByEmail($email);

        if ($user) {
            // Reset code valid for 1 hour
            $code = Token::create($user['id'], 'reset', 1);
            $link = getenv('APP_URL') . '/reset?token=' . $code;
            Mailer::send($user['email'], 'Reset your Camagru password',
                "Hello {$user['username']},\n\nClick this link to choose a new password:\n$link\n\nThe link is valid for 1 hour."
            );
        }

        // Same message in both cases (don't tell who has an account)
        Session::flash('success', 'If this email has an account, a reset link was sent.');
        redirect('/login');
    }

    // GET /reset?token=... : the link from the reset email, shows the new password form
    public function showReset()
    {
        requireGuest();

        $code  = $_GET['token'] ?? '';
        $token = Token::find($code, 'reset');
        if (!$token) {
            Session::flash('error', 'This link is invalid or expired.');
            redirect('/forgot');
        }

        // The username is shown hidden in the form, for password managers
        $user = User::findById($token['user_id']);
        View::render('auth/reset', ['title' => 'New password', 'token' => $code, 'username' => $user['username']]);
    }

    // POST /reset : save the new password
    public function reset()
    {
        requireGuest();

        $code     = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        // The code must still be valid
        $token = Token::find($code, 'reset');
        if (!$token) {
            Session::flash('error', 'This link is invalid or expired.');
            redirect('/forgot');
        }

        // Check the new password
        $errors = array_filter([Validator::password($password)]);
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
        User::verify($token['user_id']);                    // the email is proven, so confirm it too
        Token::deleteForUser($token['user_id'], 'reset');   // the link works only once

        Session::flash('success', 'Password changed! You can now log in.');
        redirect('/login');
    }
}
