<?php
/**
 * Student Registration Validation Helper
 * HNDIT LMS Project
 */

/**
 * Validates student registration inputs and checks for duplicates in the database.
 *
 * @param string $name             Full name of the student
 * @param string $email            Student email address
 * @param string $reg_number       Student registration number (SLIATE format)
 * @param string $password         Account password
 * @param string $confirm_password Confirmed password
 * @param PDO $pdo                 PDO database connection instance
 * @return array                   Array with 'status' (bool) and 'error' (string)
 */
function validate_student_registration($name, $email, $reg_number, $password, $confirm_password, $pdo) {
    // 1. Clean Inputs to remove unnecessary spaces
    $name       = trim($name);
    $email      = trim($email);
    $reg_number = trim($reg_number);

    // 2. Check for empty fields
    if (empty($name) || empty($email) || empty($reg_number) || empty($password) || empty($confirm_password)) {
        return [
            'status' => false,
            'error'  => 'All fields are required. Please fill in the entire form.'
        ];
    }

    // 3. Name Validation (Min 3 characters, alphabetic characters, spaces, and dots only)
    if (strlen($name) < 3) {
        return [
            'status' => false,
            'error'  => 'Full Name must be at least 3 characters long.'
        ];
    }
    if (!preg_match("/^[a-zA-Z\s.]+$/", $name)) {
        return [
            'status' => false,
            'error'  => 'Full Name can only contain letters, spaces, and dots.'
        ];
    }

    // 4. Registration Number Validation (Matches SLIATE format, e.g. KEG/IT/2324/F/00)
    // Format: [3-4 letters]/IT/[2 or 4 digits]/[F or P]/[1-4 digits]
    $reg_pattern = "/^[a-zA-Z]{3,4}\/IT\/\d{2,4}\/[FP]\/\d{1,4}$/";
    if (!preg_match($reg_pattern, $reg_number)) {
        return [
            'status' => false,
            'error'  => 'Invalid Registration Number format. Example: KEG/IT/2324/F/01'
        ];
    }

    // 5. Email Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'status' => false,
            'error'  => 'Please enter a valid email address.'
        ];
    }

    // 6. Password Strength Validation (Min 6 characters, must contain at least one letter and one number)
    if (strlen($password) < 6) {
        return [
            'status' => false,
            'error'  => 'Password must be at least 6 characters long.'
        ];
    }
    if (!preg_match("/[A-Za-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        return [
            'status' => false,
            'error'  => 'Password must contain at least one letter and one number.'
        ];
    }

    // 7. Password Match Validation
    if ($password !== $confirm_password) {
        return [
            'status' => false,
            'error'  => 'Passwords do not match. Please verify.'
        ];
    }

    // 8. Database Duplicate Check (Unique constraints for Email & Reg Number)
    try {
        $stmt = $pdo->prepare("SELECT id, email, reg_number FROM users WHERE email = ? OR reg_number = ? LIMIT 1");
        $stmt->execute([$email, $reg_number]);
        $existing_user = $stmt->fetch();

        if ($existing_user) {
            if (strcasecmp($existing_user['email'], $email) === 0) {
                return [
                    'status' => false,
                    'error'  => 'The email address is already registered.'
                ];
            }
            if (strcasecmp($existing_user['reg_number'], $reg_number) === 0) {
                return [
                    'status' => false,
                    'error'  => 'The registration number is already registered.'
                ];
            }
        }
    } catch (PDOException $e) {
        return [
            'status' => false,
            'error'  => 'Database validation error: ' . $e->getMessage()
        ];
    }

    // If all validation checks pass
    return [
        'status' => true,
        'error'  => ''
    ];
}
