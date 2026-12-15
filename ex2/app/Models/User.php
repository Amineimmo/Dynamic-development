<?php
    class User {
        public $num;
        public $nom;
        public $prenom;
        public $email;
        public $tel;
        public $date;
        function __construct($num, $nom, $prenom, $email, $tel, $date){
            $this->num = $num;
            $this->nom = $nom;
            $this->prenom = $prenom;
            $this->email = $email;
            $this->tel = $tel;
            $this->date = $date;
        }
        public static function validate(User $user): array
            {
                $errors = [];

                if (empty(trim((string) $user->num))) {
                    $errors[] = "Le numéro est obligatoire";
                }
                if (empty(trim((string) $user->nom))) {
                    $errors[] = "Le nom est obligatoire";
                }
                if (empty(trim((string) $user->prenom))) {
                    $errors[] = "Le prénom est obligatoire";
                }
                if (!filter_var($user->email ?? '', FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "L'email est obligatoire";
                }
                if (!preg_match('/^[0-9+\s-]{8,}$/', (string) $user->tel)) {
                    $errors[] = "Le téléphone n'est pas valide.";
                }

                $date = (string) $user->date;
                $d = DateTime::createFromFormat('Y-m-d', $date);
                if (!$d || $d->format('Y-m-d') !== $date) {
                    $errors[] = "La date n'est pas valide.";
                }

                return $errors;
            }
    }

?>