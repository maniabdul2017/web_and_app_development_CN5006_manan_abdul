<?php

class User extends BaseModel {
    protected $table = 'users';
  
    public function register($username, $email, $password, $roleId) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        
        return $this->create([
            'username' => $username,
            'email' => $email,
            'password' => $hash,
            'role_id' => (int)$roleId
        ]);
    }
    
  
    public function login($usernameOrEmail, $password) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE username = ? OR email = ? 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usernameOrEmail, $usernameOrEmail]);
        
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
  
    public function usernameExists($username) {
        return $this->findOneWhere(['username' => $username]) !== false;
    }
    
  
    public function emailExists($email) {
        return $this->findOneWhere(['email' => $email]) !== false;
    }
    
  
    public function getUsersByRole($roleId) {
        return $this->findWhere(['role_id' => (int)$roleId], 'username ASC');
    }
    
  
    public static function validateRegistrationCode($code, $roleId) {
        if ($roleId == ROLE_STUDENT && $code === CODE_STUDENT) return true;
        if ($roleId == ROLE_PROFESSOR && $code === CODE_PROFESSOR) return true;
        return false;
    }
    

    public static function getRoleName($roleId) {
        return $roleId == ROLE_STUDENT ? 'Student' : ($roleId == ROLE_PROFESSOR ? 'Professor' : 'Unknown');
    }

    public function getUserById($id) {
        return $this->findById((int)$id);
    }
    
    public function updateProfile($id, $data) {
        unset($data['password']);
        unset($data['role_id']);
        unset($data['id']);
        
        return $this->update($id, $data);
    }
    

}