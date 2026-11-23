<?php

use App\Support\Capabilities;

return [

    'roles' => [
        'superadmin' => [
            'label' => 'Superadmin',
            'capabilities' => Capabilities::ALL,
        ],

        /*
        | Admin handles the day to day attendance work: recording absences and
        | deciding permission requests, which is the same queue. Participant and
        | department data are readable but not editable, and account management
        | stays with superadmin.
        */
        'admin' => [
            'label' => 'Admin',
            'capabilities' => [
                Capabilities::INTERN_VIEW,
                Capabilities::ABSENCE_VIEW,
                Capabilities::ABSENCE_MANAGE,
                Capabilities::PERMISSION_VIEW,
                Capabilities::PERMISSION_DECIDE,
                Capabilities::REPORT_VIEW,
            ],
        ],
    ],

];
