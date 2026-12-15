<?php
    class UserModel {
        public static function findAll(){
            $data = $_SESSION['users'] ?? [];
            return $data;
        }
        public static function save($user){
            if(!SIMULER_PANNE){
                $_SESSION['users'][] = $user;
                $_SESSION['message'] = "Utilisateur ajouté avec succès.";
                return true;
            }
            $_SESSION['message'] = "Erreur lors de l'ajout de l'utilisateur.";
            return false;
        }
    }


?>