<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    'roles' => [
        'super_admin' => [
            'name' => 'Super Admin',
            'guards' => ['admin' => 'Administrator', 'web' => 'User']
        ],
        'admin' => [
            'name' => 'Administrator',
            'guards' => ['admin' => 'Administrator'],
        ],

        'moderator' => [
            'name' => 'Moderator',
            'guards' => ['web' => 'User'],
        ],
        'super_user' => [
            'name' => 'Super User',
            'guards' => ['web' => 'User'],
        ],
        'super_manager' => [
            'name' => 'Super Manager',
            'guards' => ['web' => 'User'],
        ],
        'manager' => [
            'name' => 'Manager',
            'guards' => ['web' => 'User'],
        ],
        'editor_in_chief' => [
            'name' => 'Editor In Chief',
            'guards' => ['web' => 'User'],
        ],
        'owner' => [
            'name' => 'Owner',
            'guards' => ['web' => 'User'],
        ],
        'manuscript_check' => [
            'name' => 'Manuscript Checker',
            'guards' => ['web' => 'User'],
        ],
        'author' => [
            'name' => 'Author',
            'guards' => ['web' => 'User'],
        ],
        'content_manager' => [
            'name' => 'Content Manager',
            'guards' => ['web' => 'User'],
        ],

    ],

];
