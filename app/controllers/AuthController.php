<?php
/*
 * Authentication Controller
 * Handles user signup, login, session validation, and logout processes
 */
class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        // Load the UserModel from the data layer
        $this->userModel = $this->model('UserModel');
    }

    // Process Registration Form Submission and Render Sign-Up Page
    public function register() {
        // Check if the form was submitted via POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize POST input strings to block cross-site scripting (XSS)
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            // Package form inputs and prepare error tracking slots
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'username' => trim($_POST['username']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'name_err' => '',
                'email_err' => '',
                'username_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            // Validate Name Field
            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter your name';
            }

            // Validate Email Field
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter your email address';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $data['email_err'] = 'Please enter a valid email format';
            } else {
                // Check if email already exists in our database
                if ($this->userModel->checkEmailExists($data['email'])) {
                    $data['email_err'] = 'Email is already registered';
                }
            }

            // Validate Username Field
            if (empty($data['username'])) {
                $data['username_err'] = 'Please enter a username';
            } elseif (strlen($data['username']) < 4) {
                $data['username_err'] = 'Username must be at least 4 characters long';
            } else {
                if ($this->userModel->checkUsernameExists($data['username'])) {
                    $data['username_err'] = 'Username is already taken';
                }
            }

            // Validate Password Strength
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter a password';
            } elseif (strlen($data['password']) < 6) {
                $data['password_err'] = 'Password must be at least 6 characters long';
            }

            // Validate Confirm Password
            if (empty($data['confirm_password'])) {
                $data['confirm_password_err'] = 'Please confirm your password';
            } else {
                if ($data['password'] !== $data['confirm_password']) {
                    $data['confirm_password_err'] = 'Passwords do not match';
                }
            }

            // Ensure no tracking fields contain error text strings
            if (empty($data['name_err']) && empty($data['email_err']) && empty($data['username_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])) {
                
                // One-way security hashing using the current industry standard (BCRYPT)
                $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

                // Execute the database write request via our model layer
                if ($this->userModel->register($data['name'], $data['email'], $data['username'], $data['password'])) {
                    // Redirect directly to login with clean URL structures
                    header('location: ' . URLROOT . '/auth/login?success=registered');
                    exit();
                } else {
                    die('Something went wrong during account creation.');
                }
            } else {
                // Load view with error annotations highlighted on forms
                $this->view('auth/register', $data);
            }

        } else {
            // Initial GET request: initialize blank container arrays
            $data = [
                'name' => '', 'email' => '', 'username' => '', 'password' => '', 'confirm_password' => '',
                'name_err' => '', 'email_err' => '', 'username_err' => '', 'password_err' => '', 'confirm_password_err' => ''
            ];
            $this->view('auth/register', $data);
        }
    }

    // Process Authentication Request and Render Log In Page
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'username' => trim($_POST['username']),
                'password' => trim($_POST['password']),
                'username_err' => '',
                'password_err' => ''
            ];

            if (empty($data['username'])) {
                $data['username_err'] = 'Please enter your username';
            }
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter your password';
            }

            // Check if username exists
            if (empty($data['username_err']) && empty($data['password_err'])) {
                $user = $this->userModel->findUserByUsername($data['username']);

                if ($user) {
                    // Match security hashes to verify identity safely
                    if (password_verify($data['password'], $user->password)) {
                        // Create secure system user session
                        $this->createUserSession($user);
                    } else {
                        $data['password_err'] = 'Password incorrect';
                        $this->view('auth/login', $data);
                    }
                } else {
                    $data['username_err'] = 'No user found with that username';
                    $this->view('auth/login', $data);
                }
            } else {
                $this->view('auth/login', $data);
            }

        } else {
            $data = ['username' => '', 'password' => '', 'username_err' => '', 'password_err' => ''];
            $this->view('auth/login', $data);
        }
    }

    // Assign Session parameters to log user into the application ecosystem
    private function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
        $_SESSION['user_username'] = $user->username;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_role'] = $user->role; // Crucial for Role-Based Access Control (Feature 3)
        
        // Redirect directly to user home dashboard page area
        header('location: ' . URLROOT . '/pages/index');
        exit();
    }

    // Terminate Session arrays and log user out
    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_username']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_role']);
        session_destroy();
        
        header('location: ' . URLROOT . '/auth/login');
        exit();
    }
}