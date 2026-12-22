<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OpenSearch Connection
    |--------------------------------------------------------------------------
    |
    | Here you may specify the OpenSearch connection that Scout should use.
    | You may also configure separate read and write connections by
    | providing an array of connection names.
    |
    | Example: ['read' => 'replica', 'write' => 'primary']
    |
    */

    'connection' => env('OPENSEARCH_SCOUT_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Refresh Documents
    |--------------------------------------------------------------------------
    |
    | This option determines whether indexed and deleted documents should be
    | made immediately available to search requests. This is useful while
    | testing, but production applications usually leave it disabled.
    |
    */

    'refresh_documents' => env('OPENSEARCH_SCOUT_REFRESH_DOCUMENTS', false),
];
