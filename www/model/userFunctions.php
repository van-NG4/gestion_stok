<?php
include 'connexion.php';

function createUser($nom, $prenom, $email, $password, $role = 'utilisateur') {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO utilisateurs (nom, prenom, email, password, role, date_creation) VALUES (?, ?, ?, ?, ?, NOW())";
    $req = $GLOBALS['connexion']->prepare($sql);
    return $req->execute(array($nom, $prenom, $email, $hashed_password, $role));
}

function authenticateUser($email, $password) {
    $sql = "SELECT * FROM utilisateurs WHERE email = ? AND statut = 'actif'";
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array($email));
    $user = $req->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

function getUsers($role = null) {
    $sql = "SELECT id, nom, prenom, email, role, statut, date_creation FROM utilisateurs";
    $params = [];
    
    if ($role) {
        $sql .= " WHERE role = ?";
        $params[] = $role;
    }
    
    $sql .= " ORDER BY date_creation DESC";
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute($params);
    return $req->fetchAll();
}

function updateUser($id, $nom, $prenom, $email, $role, $statut) {
    $sql = "UPDATE utilisateurs SET nom = ?, prenom = ?, email = ?, role = ?, statut = ? WHERE id = ?";
    $req = $GLOBALS['connexion']->prepare($sql);
    return $req->execute(array($nom, $prenom, $email, $role, $statut, $id));
}

function hasPermission($user_role, $required_permission) {
    $permissions = [
        'admin' => ['create', 'read', 'update', 'delete', 'manage_users', 'view_reports'],
        'manager' => ['create', 'read', 'update', 'view_reports'],
        'utilisateur' => ['read', 'create']
    ];
    
    return in_array($required_permission, $permissions[$user_role] ?? []);
}

function logActivity($id_user, $action, $details = '') {
    $sql = "INSERT INTO activity_log (id_user, action, details, date_action) VALUES (?, ?, ?, NOW())";
    $req = $GLOBALS['connexion']->prepare($sql);
    return $req->execute(array($id_user, $action, $details));
}
?>
