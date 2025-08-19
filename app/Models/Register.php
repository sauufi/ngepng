<?php

class Register extends Database {
    // Register a new user
    public function register($firstname, $lastname, $username, $email, $password, $repeatPassword) {

        $errors = [];
        $formData = [];

        // Validate firstname
        if (empty($username)) {
            $errors['firstname'] = "Firstname is required.";
        } elseif (!preg_match('/^[a-zA-Z0-9]{1,128}$/', $firstname)) {
            $errors['firstname'] = "Firstname can only contain alphanumeric characters and have a maximum length of 128 characters.";
        } else {
            $formData['firstname'] = $firstname;
        }

        // Validate lastname
        if (empty($lastname)) {
            $errors['lastname'] = "Lastname is required.";
        } elseif (!preg_match('/^[a-zA-Z0-9]{1,128}$/', $lastname)) {
            $errors['lastname'] = "Lastname can only contain alphanumeric characters and have a maximum length of 128 characters.";
        } else {
            $formData['lastname'] = $lastname;
        }

        // Validate username
        $existingUser = $this->query("SELECT username FROM users WHERE username = '$username'");
        if (empty($username)) {
            $errors['username'] = "Username is required.";
        } elseif (!preg_match('/^[a-zA-Z0-9]{1,128}$/', $username)) {
            $errors['username'] = "Username can only contain alphanumeric characters and have a maximum length of 128 characters.";
        } elseif ($existingUser->num_rows > 0) {
            $errors['username'] = "Username already exists.";
        } else {
            $formData['username'] = $username;
        }

        // Validate email
        $existingEmail = $this->query("SELECT email FROM users WHERE email = '$email'");
        if (empty($email)) {
            $errors['email'] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format.";
        } elseif ($existingEmail->num_rows > 0) {
            $errors['email'] = "Email already exists.";
        } else {
            $formData['email'] = $email;
        }

        // Validate password length
        if (empty($password)) {
            $errors['password'] = "Password is required.";
        } elseif (strlen($password) < 6 || strlen($password) > 255) {
            $errors['password'] = "Password length must be between 6 and 255 characters.";
        } else {
            $formData['password'] = $password;
        }

        // Check if password matches its repetition
        if (empty($repeatPassword)) {
            $errors['repeatPassword'] = "Repeat password is required.";
        } elseif ($password !== $repeatPassword) {
            $errors['repeatPassword'] = "Passwords do not match.";
        } else {
            $formData['repeatPassword'] = $repeatPassword;
        }

        // If there are no errors, proceed with registration
        if (empty($errors)) {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_ARGON2I);

            // Prepare the SQL statement
            $sql = "INSERT INTO users (firstname, lastname, username, email, password) VALUES ('$firstname', '$lastname', '$username', '$email', '$hashed_password')";

            // Execute the query
            if ($this->query($sql) === TRUE) {
                return ["success" => true, "message" => "User registered successfully."];
            } else {
                return ["success" => false, "message" => "Error: " . $this->connection->error];
            }
        } else {
            return ["success" => false, "errors" => $errors, "formData" => $formData];
        }

    }
}

