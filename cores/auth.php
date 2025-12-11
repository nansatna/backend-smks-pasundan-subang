<?php
    class Auth
    {
        public $User;

        function LogIn($inputUser, $inputPwd)
        {
            $this->User = $inputUser;
            if($inputUser === "admin" && $inputPwd === "admin")
            {
                $_SESSION['IdPengguna'] = $this->User;
                $_SESSION['Level'] = "1";
                $_SESSION['IsLoggedIn'] = true;

                header("location:/");
                exit();
            }
           
            Alert::set("Peringatan", "Maaf username dan password anda salah", "error");
            
            return false;
        }

        function LogOut()
        {
            $_SESSION = [];

            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }

            session_destroy();
            header("location:/");
            exit();
        }
    }
?>