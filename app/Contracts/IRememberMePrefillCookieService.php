<?php declare(strict_types=1);

// app/Contracts/IRememberMePrefillCookieService.php

namespace App\Contracts;

interface IRememberMePrefillCookieService
{
    /**
     * Store or forget the UI prefill cookies based on remember-me selection.
     *
     * Cookie names remain stable:
     * - scope ''      => remember_email, remember_password, remember_ui_preference
     * - scope 'admin' => admin_remember_email, admin_remember_password, admin_remember_ui_preference
     *
     * @param string $scope '' or 'admin'
     * @param string $email
     * @param string $password
     * @param bool $remember
     * @return void
     */
    public function sync(string $scope, string $email, string $password, bool $remember): void;
}

