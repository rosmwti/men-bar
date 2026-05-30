<?php

if (!function_exists('setUserData')) {
    function setUserData(object $data): void
    {
        $GLOBALS['_auth_user'] = $data;
    }
}

if (!function_exists('getUserData')) {
    function getUserData(): ?object
    {
        return $GLOBALS['_auth_user'] ?? null;
    }
}
