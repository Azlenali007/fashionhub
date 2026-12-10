<?php
/**
 * Validation Helper Functions
 */

function validate_phone($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
?>
