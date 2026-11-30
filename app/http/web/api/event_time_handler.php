<?php

namespace MUCRM\http\web\api;

use MUCRM\engine\support\request;

class event_time_handler
{
    public function __invoke(request $request)
    {
        if ($request->bearer_token() != 'mucrm-launcher-ofc') {
            return json([
                'success' => false,
                'message' => 'Token inválido.',
            ]);
        }

       $events = config('events');

        return json([
            'success' => true,
            'data' => $events,
        ]);
    }

}