<?php

return [
    'use_lock' => filter_var(env('KRS_USE_LOCK', true), FILTER_VALIDATE_BOOLEAN),
];