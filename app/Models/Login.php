<?php

class Login extends Database {
    // Login an existing user
    public function login($usernameOrEmail, $password) {

        $errors = [];
        $formData = [];

        // Validate username/email and password
        if (empty($usernameOrEmail)) {
            $errors['usernameOrEmail'] = "Username or email is required.";
        }
        if (empty($password)) {
            $errors['password'] = "Password is required.";
        }

        // If there are no errors, proceed with login
        if (empty($errors)) {

            // Check if the username or email exists in the database
            $result = $this->query("SELECT * FROM users WHERE username = '$usernameOrEmail' OR email = '$usernameOrEmail'");

            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    // Start session
                    session_start();
                    // Store user information in session
                    $_SESSION['user'] = $user;
                    // Redirect to upload.html
                    header("Location: /upload.html");
                    exit; // Ensure that no more output is sent
                } else {
                    $errors['password'] = "Incorrect password.";
                    $formData['usernameOrEmail'] = $usernameOrEmail;
                }
            } else {
                $errors['usernameOrEmail'] = "User not found.";
                $formData['usernameOrEmail'] = $usernameOrEmail;
            }
        }

        return ["success" => false, "errors" => $errors, "formData" => $formData];
    }
}

