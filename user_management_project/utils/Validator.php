<?php

namespace Utils;

class Validator {

    public function validateUsername($username) {

        if(strlen($username) >= 3) {
            return "Valid";
        }

        return "Invalid";
    }

    public function validateEmail($email) {

        if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Valid";
        }

        return "Invalid";
    }

    public function validatePassword($password) {

        if(strlen($password) >= 6) {
            return "Strong";
        }

        return "Weak";
    }
}

?>