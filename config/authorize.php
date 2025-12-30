<?php

    return [

        'admin' => [
            'admins' => [
                'current'        => 'admin-admins-modify-current',
                'view-any'       => 'admin-admins-view-any',
                'view'           => 'admin-admins-view',
                'create'         => 'admin-admins-create',
                'update'         => 'admin-admins-update',
                'delete'         => 'admin-admins-delete',
                'restore'        => 'admin-admins-restore',
                'force-delete'   => 'admin-admins-force-delete',
                'reset-password' => 'admin-admins-reset-password',
                '2fa'            => 'admin-admins-2fa',
                'verify-email'   => 'admin-admins-verify-email',
            ],

            'users' => [
                'current'        => 'admin-users-modify-current',
                'view-any'       => 'admin-users-view-any',
                'view'           => 'admin-users-view',
                'create'         => 'admin-users-create',
                'update'         => 'admin-users-update',
                'delete'         => 'admin-users-delete',
                'restore'        => 'admin-users-restore',
                'force-delete'   => 'admin-users-force-delete',
                'reset-password' => 'admin-users-reset-password',
                '2fa'            => 'admin-users-2fa',
                'verify-email'   => 'admin-users-verify-email',
            ],

            'roles' => [
                'view-any'          => 'admin-roles-view-any',
                'view'              => 'admin-roles-view',
                'create'            => 'admin-roles-create',
                'update'            => 'admin-roles-update',
                'delete'            => 'admin-roles-delete',
                'restore'           => 'admin-roles-restore',
                'force-delete'      => 'admin-roles-force-delete',
                'attach-permission' => 'admin-roles-attach-permission',
                'detach-permission' => 'admin-roles-detach-permission',
            ],

            'permissions' => [
                'view-any'     => 'admin-permissions-view-any',
                'view'         => 'admin-permissions-view',
                'create'       => 'admin-permissions-create',
                'update'       => 'admin-permissions-update',
                'delete'       => 'admin-permissions-delete',
                'restore'      => 'admin-permissions-restore',
                'force-delete' => 'admin-permissions-force-delete',
                'attach-role'  => 'admin-permissions-attach-role',
                'detach-role'  => 'admin-permissions-detach-role',
            ],

            'timezones' => [
                'view-any'     => 'admin-timezones-view-any',
                'view'         => 'admin-timezones-view',
                'create'       => 'admin-timezones-create',
                'update'       => 'admin-timezones-update',
                'delete'       => 'admin-timezones-delete',
                'restore'      => 'admin-timezones-restore',
                'force-delete' => 'admin-timezones-force-delete',
            ],

            'countries' => [
                'view-any'     => 'admin-countries-view-any',
                'view'         => 'admin-countries-view',
                'create'       => 'admin-countries-create',
                'update'       => 'admin-countries-update',
                'delete'       => 'admin-countries-delete',
                'restore'      => 'admin-countries-restore',
                'force-delete' => 'admin-countries-force-delete',
            ],

            'regions' => [
                'view-any'     => 'admin-regions-view-any',
                'view'         => 'admin-regions-view',
                'create'       => 'admin-regions-create',
                'update'       => 'admin-regions-update',
                'delete'       => 'admin-regions-delete',
                'restore'      => 'admin-regions-restore',
                'force-delete' => 'admin-regions-force-delete',
            ],

            'heroicons' => [
                'view-any'     => 'admin-heroicons-view-any',
                'view'         => 'admin-heroicons-view',
                'create'       => 'admin-heroicons-create',
                'update'       => 'admin-heroicons-update',
                'delete'       => 'admin-heroicons-delete',
                'restore'      => 'admin-heroicons-restore',
                'force-delete' => 'admin-heroicons-force-delete',
            ],


        ],
        'user'  => [
            'users' => [
                'current'        => 'user-users-modify-current',
                'roles'        => 'user-users-roles',
                '2fa'        => 'user-users-2fa',
                'verify-email'        => 'user-users-verify-email',
                'address'        => 'user-users-address',
                'view-any'       => 'user-users-view-any',
                'view'           => 'user-users-view',
                'create'         => 'user-users-create',
                'update'         => 'user-users-update',
                'force-delete'   => 'user-users-force-delete',
                'reset-password' => 'user-users-reset-password',
            ],


            'journal'                        => [
                'view-any'     => 'user-journal-view-any',
                'view'         => 'user-journal-view',
                'create'       => 'user-journal-create',
                'update'       => 'user-journal-update',
                'delete'       => 'user-journal-delete',
                'restore'      => 'user-journal-restore',
                'force-delete' => 'user-journal-force-delete',
            ],
            'manuscript_type'                => [
                'view-any'     => 'user-manuscript_type-view-any',
                'view'         => 'user-manuscript_type-view',
                'create'       => 'user-manuscript_type-create',
                'update'       => 'user-manuscript_type-update',
                'delete'       => 'user-manuscript_type-delete',
                'restore'      => 'user-manuscript_type-restore',
                'force-delete' => 'user-manuscript_type-force-delete',
            ],
            'manuscript_abstract_subheading' => [
                'view-any'     => 'user-manuscript_abstract_subheading-view-any',
                'view'         => 'user-manuscript_abstract_subheading-view',
                'create'       => 'user-manuscript_abstract_subheading-create',
                'update'       => 'user-manuscript_abstract_subheading-update',
                'delete'       => 'user-manuscript_abstract_subheading-delete',
                'restore'      => 'user-manuscript_abstract_subheading-restore',
                'force-delete' => 'user-manuscript_abstract_subheading-force-delete',
            ],
        ]

    ];