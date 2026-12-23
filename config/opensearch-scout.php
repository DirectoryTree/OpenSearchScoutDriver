<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OpenSearch Connections
    |--------------------------------------------------------------------------
    |
    | Here you may specify the OpenSearch connections Scout should use for
    | reads and writes. Each uses the client's default connection unless
    | you specify a connection name from your OpenSearch client config.
    |
    */

    'connection' => [
        'read' => env('OPENSEARCH_SCOUT_READ_CONNECTION'),
        'write' => env('OPENSEARCH_SCOUT_WRITE_CONNECTION'),
    ],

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
