<?php
require_once __DIR__ . '/../config/autoload.php';

class AuthController extends BaseController {
    private $userModel;
    
    public function __construct() {
        session_start();
        $this->userModel = new User();
    }
    
    public function register() {
        if (!$this->isPost()) {
            $this->jsonResponse(false, 'Invalid request method');
        }
        
        $username = $this->sanitize($_POST['username'] ?? '');
        $email = $this->sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleId = (int)($_POST['role_id'] ?? 0);
        $registrationCode = trim($_POST['registration_code'] ?? '');
        
        if (empty($username) || empty($email) || empty($password) || empty($roleId) || empty($registrationCode)) {
            $this->jsonResponse(false, 'All fields are required');
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->jsonResponse(false, 'Invalid email format');
        }
        
        if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password)) {
            $this->jsonResponse(false, 'Password must be at least 8 characters and contain at least one uppercase letter');
        }
        
        if (!in_array($roleId, [ROLE_STUDENT, ROLE_PROFESSOR])) {
            $this->jsonResponse(false, 'Invalid role selected');
        }
        
        if (!User::validateRegistrationCode($registrationCode, $roleId)) {
            $this->jsonResponse(false, 'Invalid registration code for selected role');
        }
        
        if ($this->userModel->usernameExists($username)) {
            $this->jsonResponse(false, 'Username already taken');
        }
        
        if ($this->userModel->emailExists($email)) {
            $this->jsonResponse(false, 'Email already registered');
        }
        
        $userId = $this->userModel->register($username, $email, $password, $roleId);
        
        if ($userId) {
            $this->jsonResponse(true, 'Registration successful! You can login now');
        }
        $this->jsonResponse(false, 'Registration failed. Please try again');
    }
    
    public function login() {
        if (!$this->isPost()) {
            $this->jsonResponse(false, 'Invalid request method');
        }
        
        $usernameOrEmail = $this->sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($usernameOrEmail) || empty($password)) {
            $this->jsonResponse(false, 'Username/Email and password are required');
        }
        
        $userData = $this->userModel->login($usernameOrEmail, $password);
        
        if ($userData) {
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['username'] = $userData['username'];
            $_SESSION['email'] = $userData['email'];
            $_SESSION['role_id'] = $userData['role_id'];
            $_SESSION['role_name'] = User::getRoleName($userData['role_id']);
            
            $this->jsonResponse(true, 'Login successful!', [
                'redirect' => BASE_URL . '/views/dashboard.php'
            ]);
        }
        $this->jsonResponse(false, 'Invalid username/email or password');
    }
    
    public function logout() {
        session_destroy();
        $this->redirect(BASE_URL . '/views/login.php');
    }
}

if (isset($_GET['action'])) {
    $controller = new AuthController();
    switch ($_GET['action']) {
        case 'register':
            $controller->register();
            break;
        case 'login':
            $controller->login();
            break;
        case 'logout':
            $controller->logout();
            break;
        default:
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
}