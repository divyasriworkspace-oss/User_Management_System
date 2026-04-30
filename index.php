<?php

// require_once is used for critical files.
// If these files are missing, project should stop execution.

require_once 'utils/User.php';
require_once 'utils/Validator.php';

// users.php returns users array
$users = require_once 'data/users.php';

// include_once used for helper functions
include_once 'utils/helpers.php';

// Import classes from namespace
use Utils\User;
use Utils\Validator as UserValidator;

// Create Validator object
$validator = new UserValidator();

echo "--------USER_MANAGEMENT_PROJECT--------<br>";
// Loop through all users
foreach($users as $userData) {

    // Create User object using constructor
    $user = new User(
        $userData['username'],
        $userData['email'],
        $userData['password']
    );

    // Validate user details
    $usernameStatus = $validator->validateUsername($user->username);

    $emailStatus = $validator->validateEmail($user->email);

    $passwordStatus = $validator->validatePassword($user->password);

  
    // Print output
    echo "User: " . $user->username . "<br>";

    echo "Username: " . $usernameStatus . "<br>";

    echo "Email: " . $emailStatus . "<br>";

    echo "Password: " . $passwordStatus . "<br>";

    printSeparator();
    }

?>