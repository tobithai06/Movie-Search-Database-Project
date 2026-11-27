<?php
// Clean input
function clean_input($data) {
    return htmlspecialchars(trim($data));
}

// Check if integer
function is_valid_int($value) {
    return filter_var($value, FILTER_VALIDATE_INT) !== false;
}

// Check string length
function is_valid_string($value, $min = 1, $max = 255) {
    $len = strlen($value);
    return ($len >= $min && $len <= $max);
}

// Validate dropdown (predefined values)
function is_valid_option($value, $valid_options) {
    return in_array($value, $valid_options);
}
?>

