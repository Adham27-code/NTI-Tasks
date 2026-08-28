<?php
// Task 12: simple validation helper functions used by the forms

function validateNumber($value, $min = null, $max = null) {
    if (!is_numeric($value)) {
        return "Please enter numbers only.";
    }
    if ($min !== null && $value < $min) {
        return "Value must be at least $min.";
    }
    if ($max !== null && $value > $max) {
        return "Value must be at most $max.";
    }
    return "";
}

function validateText($value, $maxLength = 50) {
    $value = trim($value);
    if ($value == "") {
        return "This field cannot be empty.";
    }
    if (strlen($value) > $maxLength) {
        return "Text is too long (max $maxLength characters).";
    }
    if (!preg_match("/^[a-zA-Z0-9\s]+$/", $value)) {
        return "Please use letters and numbers only.";
    }
    return "";
}

function cleanInput($conn, $value) {
    return $conn->real_escape_string(trim($value));
}
?>
