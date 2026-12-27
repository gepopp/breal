<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Proposed texts next to the current ones
    |--------------------------------------------------------------------------
    |
    | For the review with the client: pages with proposed texts (drafts.php in
    | the language folders) get a switch in the header, App\Services\TextDrafts
    | chooses the text. Off by default, so the live site only shows the current
    | texts.
    |
    */

    'enabled' => (bool) env('TEXT_DRAFTS', false),

];
