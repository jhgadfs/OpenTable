<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/UserDAO.php';

class UserController
{
    public function login(): void
    {
        
        $view = __DIR__ . '/../views/users/Login.php';
        require __DIR__ . '/../views/Main.php';
    }

    public function register(): void
    {
        

        $view = __DIR__ . '/../views/users/Register.php';
        require __DIR__ . '/../views/Main.php';
    }

    public function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['user_role']);
        session_regenerate_id(true);

        header('Location: index.php?controller=home&action=index');
        exit;
    }

    public function create(): void
    {
        $name = filter_input(
            INPUT_POST,
            'name',
            FILTER_UNSAFE_RAW
        );
        $email = filter_input(
            INPUT_POST,
            'email',
            FILTER_VALIDATE_EMAIL
        );
        $phone = filter_input(
            INPUT_POST,
            'phone',
            FILTER_UNSAFE_RAW
        );
        $birthDate = filter_input(
            INPUT_POST,
            'birthDate',
            FILTER_UNSAFE_RAW
        );
        $address = filter_input(
            INPUT_POST,
            'address',
            FILTER_UNSAFE_RAW
        );
        $password = filter_input(
            INPUT_POST,
            'password',
            FILTER_UNSAFE_RAW
        );
        $passwordConfirmation = filter_input(
            INPUT_POST,
            'passwordConfirmation',
            FILTER_UNSAFE_RAW
        );
        $errmsgs = [];
        $userDAO = new UserDAO();
        if ($name === null || trim($name) === '') {
            $errmsgs[] = 'Error while creating account | Name is required';
            $view = __DIR__ . '/../views/users/Register.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        if ($password === null || trim($password) === '') {
            $errmsgs[] = 'Error while creating account | Password is required';
            $view = __DIR__ . '/../views/users/Register.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        if (strlen($password) < 8) {
            $errmsgs[] = 'Error while creating account | Make sure that password is at least 8 characters long';
            $view = __DIR__ . '/../views/users/Register.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        if($password !== $passwordConfirmation){
            $errmsgs[] = 'Error while creating account | Passwords do not match';
            $view = __DIR__ . '/../views/users/Register.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        if($email === false || $email === null){
            $errmsgs[] = 'Error while creating account | Make sure to use valid email';
            $view = __DIR__ . '/../views/users/Register.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        if(trim($email) === ''){
            $errmsgs[] = 'Error while creating account | Make sure to use valid email';
            $view = __DIR__ . '/../views/users/Register.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        $testByEmail = $userDAO -> getByEmail($email);
        if($testByEmail !== null){
            $errmsgs[] = 'Error while creating account | Account with this email already exists';
            $view = __DIR__ . '/../views/users/Register.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        
        $birthDate = $birthDate === '' ? null : $birthDate;
        $password = password_hash($password, PASSWORD_DEFAULT);
        $newUser = $userDAO -> create($name, $email, $password, $phone, $address, $birthDate);
        header('Location: index.php?controller=user&action=login');
    }
    public function auth(): void {
        $email = filter_input(
            INPUT_POST,
            'email',
            FILTER_VALIDATE_EMAIL
        );
        $password = filter_input(
            INPUT_POST,
            'password',
            FILTER_UNSAFE_RAW
        );
        $userDAO = new UserDAO();
        $errmsg = null;
        if ($password === null || trim($password) === '') {
            $errmsg = 'Error | Check your email or password';
            $view = __DIR__ . '/../views/users/Login.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        if($email === false || $email === null){
            $errmsg = 'Error | Check your email or password';
            $view = __DIR__ . '/../views/users/Login.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        if(trim($email) === ''){
            $errmsg = 'Error | Check your email or password';
            $view = __DIR__ . '/../views/users/Login.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }

        $testByEmail = $userDAO -> getByEmail($email);
        if($testByEmail === null){
            $errmsg = 'Error | Check your email or password';
            $view = __DIR__ . '/../views/users/Login.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        if(!password_verify($password, $testByEmail->getPassword())){
            $errmsg = 'Error | Check your email or password';
            $view = __DIR__ . '/../views/users/Login.php';
            require __DIR__ . '/../views/Main.php';
            return;
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = $testByEmail->getId();
        $_SESSION['user_role'] = $testByEmail->getRole();
        header("Location: index.php?controller=home&action=index");
        exit;
    }
}
