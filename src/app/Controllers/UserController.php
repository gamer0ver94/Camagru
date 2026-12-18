<?php

class UserController
{
    public function settings()
    {
        requireLogin();

        View::render('user/settings', [
            'title' => 'Settings',
            'user'  => User::findById(Session::userId()),
        ]);
    }

    public function updateProfile()
    {
        requireLogin();

        $id = Session::userId();
        $username = trim(input($_POST, 'username'));
        $email    = trim(input($_POST, 'email'));
        $notify   = isset($_POST['notify']);

        $errors = [];
        foreach ([Validator::username($username), Validator::email($email)] as $error) {
            if ($error !== '') {
                $errors[] = $error;
            }
        }
        if (User::usernameTaken($username, $id)) {
            $errors[] = 'This username is already taken.';
        }
        if (User::emailTaken($email, $id)) {
            $errors[] = 'This email is already used.';
        }

        if ($errors) {
            $this->showWithErrors($errors);
            return;
        }

        User::updateProfile($id, $username, $email, $notify);
        Session::flash('success', 'Profile updated.');
        redirect('/settings');
    }

    public function updatePassword()
    {
        requireLogin();

        $user     = User::findById(Session::userId());
        $current  = input($_POST, 'current');
        $password = input($_POST, 'password');
        $confirm  = input($_POST, 'confirm');

        $errors = [];
        if (!password_verify($current, $user['password_hash'])) {
            $errors[] = 'Current password is wrong.';
        }
        if (Validator::password($password) !== '') {
            $errors[] = Validator::password($password);
        }
        if ($password !== $confirm) {
            $errors[] = 'The two new passwords are different.';
        }

        if ($errors) {
            $this->showWithErrors($errors);
            return;
        }

        User::updatePassword($user['id'], $password);
        Session::flash('success', 'Password changed.');
        redirect('/settings');
    }

    private function showWithErrors(array $errors)
    {
        View::render('user/settings', [
            'title'  => 'Settings',
            'user'   => User::findById(Session::userId()),
            'errors' => $errors,
        ]);
    }
}
