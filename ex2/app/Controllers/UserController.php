


<?php
    class UserController {
        static public function index(){
            $users = UserModel::findAll();
            $flash = $_SESSION['message'] ?? '';
            unset($_SESSION['message']);
            require_once __DIR__ . '/../Views/users/list.php';
        }
        static public function create(){
            require_once __DIR__ . '/../Views/users/form.php';
        }
        static public function store(){
            $data = $_POST;
            $user = new User($data['num'], $data['nom'], $data['prenom'], $data['email'], $data['tel'], $data['date']);
            $errors = User::validate($user);
            if(!empty($errors)){
                header("Location: form.php?errors=" . urlencode(implode(',', $errors)));
                exit();
            }
            UserModel::save($user);
            $_SESSION['message'] = "Utilisateur ajouté avec succès.";
            header('Location: /users');
            exit();
        }
    }
?>