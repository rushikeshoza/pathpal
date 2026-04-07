<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Password Reset Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are the default lines which match reasons
    | that are given by the password broker for a password update attempt
    | has failed, such as for an invalid token or invalid new password.
    |
    */

    'reset' => 'Your password has been reset.',
    'sent' => 'We have emailed your password reset link.',
    'throttled' => 'Please wait before retrying.',
    'token' => 'This password reset token is invalid.',
    'user' => "We can't find a user with that email address.",

    // Forgot Password
    'reset_password' => [
        'forgot_password' => "Forgot Password",
        'heading' => "Reset Password",
        'help_text' => "Enter your email address to receive a password reset link",
        'email' => "Your email",
        'email_placeholder' => "name@company.com",
        'send_reset_link' => "Send Password Reset Link",
        'login' => "Back to Login",
        'change' => "Change",
        'confirm_password' => "Confirm New Password",
        'password' => "New Password",
        'changed_password' => "Password changed successfully!",
        'failed_reset_link' => 'Failed to send reset link'
    ],

    // Change Password
    'change_password' => [
        "title" => "Change Password",
        'new_password' => "New Password",
        'current_password' => "Current Password",
        'confirm_new_password' => "Confirm New Password",
    ],

    // Login
    'login' => [
        "title" => "Login",
        'sign_in_text' => 'Sign in to platform',
        'email' => "Your email",
        'email_placeholder' => "name@company.com",
        'password' => "Your password",
        'forgot_password' => "Lost Password?",
        'button_text' => "Login to your account",
        'remember_me' => "Remember me",
        'lost_password' => "Lost password?"
    ],
];
