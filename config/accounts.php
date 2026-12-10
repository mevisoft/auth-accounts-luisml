<?php

use LuisML\AccountsClient\Actions\ResolveModelUser;

return [

    /*
    |--------------------------------------------------------------------------
    | Accounts (issuer)
    |--------------------------------------------------------------------------
    |
    | Exact, fixed issuer URL of Accounts LuisML. It is compared literally with the
    | `iss` of every ID Token and with the discovery document; it is never derived
    | from the request. Credentials live only in the backend configuration.
    |
    */

    'issuer' => env('ACCOUNTS_ISSUER', 'https://accounts.luisml.com'),

    'client_id' => env('ACCOUNTS_CLIENT_ID'),

    'client_secret' => env('ACCOUNTS_CLIENT_SECRET'),

    /*
    | Callback URL, registered exactly in Accounts. Must be HTTPS.
    */

    'redirect' => env('ACCOUNTS_REDIRECT_URI'),

    /*
    | Where a person lands after a successful login when no other destination applies.
    */

    'home' => env('ACCOUNTS_HOME', '/'),

    'scopes' => ['openid', 'profile', 'email', 'roles'],

    /*
    | Where people manage their central account. Null means `{issuer}/account`.
    */

    'account_url' => env('ACCOUNTS_ACCOUNT_URL'),

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    |
    | With `global_logout` (on by default), signing out of this app also ends the person's central
    | session in Accounts (RP-initiated logout) and returns to `post_logout_redirect`: an address
    | registered for this app in Accounts. Empty means this app's signed-out page
    | (`accounts.signed-out`), which is also where every sign-out ends; it must be registered too.
    | An app that wants sign-out to stay local sets `ACCOUNTS_GLOBAL_LOGOUT=false`.
    |
    */

    'global_logout' => (bool) env('ACCOUNTS_GLOBAL_LOGOUT', true),

    'post_logout_redirect' => env('ACCOUNTS_POST_LOGOUT_REDIRECT_URI'),

    /*
    | Log channel for what only this app knows about a sign-in or sign-out (a close that could not be
    | confirmed, an account switch). Null uses the application's default channel.
    */

    'log_channel' => env('ACCOUNTS_LOG_CHANNEL'),

    /*
    |--------------------------------------------------------------------------
    | Limits
    |--------------------------------------------------------------------------
    */

    'http' => [
        'connect_timeout' => (int) env('ACCOUNTS_CONNECT_TIMEOUT', 15),
        'timeout' => (int) env('ACCOUNTS_TIMEOUT', 15),
    ],

    // How long a successful validation of the access may serve protected operations.
    'validation_seconds' => 60,

    // At most one activity report per session within this interval.
    'activity_interval_seconds' => 15,

    // Tolerance for JWT clock differences; it never extends the 60-second bound.
    'clock_skew_seconds' => 30,

    'transaction_minutes' => 30,

    // How long a request waits for another one that is refreshing the same session's tokens.
    'refresh_lock_wait_seconds' => 5,

    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    |
    | Identities are linked by (issuer, sub), never by email. The default resolver finds or
    | creates a row of `user_model` by those two columns; replace it with any invokable class
    | taking an Identity and returning an Authenticatable (or null to refuse).
    |
    */

    'users_table' => 'users',

    'user_model' => 'App\\Models\\User',

    'user_resolver' => ResolveModelUser::class,

    'routes' => [
        'prefix' => 'auth/accounts',

        // Registers GET /login (route name `login`), which sends guests straight to Accounts.
        'login' => true,
        'login_name' => 'login',
        'login_path' => 'login',
    ],

];
