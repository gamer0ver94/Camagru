<?php
// Settings page of the logged-in user: profile (username, email, notifications) and password.

class UserController
{
    // GET /settings : show both forms
    public function settings()
    {
        requireLogin();

        View::render('user/settings', [
            'title' => 'Settings',
            'user'  => User::findById(Session::userId()),
        ]);
    }

    // POST /settings/profile : change username, email and notifications
    public function updateProfile()
    {
        requireLogin();

        $id = Session::userId();
        // $_POST: PHP ARRAY WITH THE SENT FORM FIELDS
        // TRIM(): REMOVES SPACES AT THE START AND END OF THE TEXT
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        // ISSET(): TRUE IF THE KEY EXISTS (A CHECKBOX IS ONLY SENT WHEN IT'S CHECKED)
        $notify   = isset($_POST['notify']);

        // Check the values (taken = used by ANOTHER user, not me)
        // ARRAY_FILTER(): REMOVES THE EMPTY ITEMS ('') FROM AN ARRAY
        $errors = array_filter([
            Validator::username($username),
            Validator::email($email),
        ]);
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

    // POST /settings/password : change the password (current password required)
    public function updatePassword()
    {
        requireLogin();

        $user     = User::findById(Session::userId());
        $current  = $_POST['current'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        $errors = [];
        // PASSWORD_VERIFY(): TRUE IF THE PASSWORD MATCHES THE SAVED HASH
        if (!password_verify($current, $user['password_hash'])) {
            $errors[] = 'Current password is wrong.';
        }
        // ARRAY_MERGE(): JOINS TWO ARRAYS INTO ONE
        $errors = array_merge($errors, array_filter([Validator::password($password)]));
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

    // Show the settings page again with error messages
    private function showWithErrors($errors)
    {
        View::render('user/settings', [
            'title'  => 'Settings',
            'user'   => User::findById(Session::userId()),
            'errors' => $errors,
        ]);
    }
}
