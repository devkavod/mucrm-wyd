<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class events_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __invoke(request $req, responder $res)
    {
        return $this->view("panels.admin.configs.events")->title('Configurações de Eventos');
    }

    public function update(request $req, responder $res)
    {
        $req->check([
            'daily'  => 'nullable|array',
            'weekly' => 'nullable|array',
        ]);

        $dailyInput     = $req->input('daily', []);
        $sanitizedDaily = [];

        foreach ($dailyInput as $data) {
            if (empty($data['name'])) {
                continue;
            }

            $timesArray = [];

            if (!empty(trim($data['times'] ?? ''))) {
                $timesArray = array_values(array_filter(array_map('trim', explode(',', $data['times']))));
            }

            $sanitizedDaily[] = [
                'name'   => trim($data['name']),
                'times'  => $timesArray,
                'active' => ($data['active'] === 'true' || $data['active'] === true),
            ];
        }

        $weeklyInput     = $req->input('weekly', []);
        $sanitizedWeekly = [];

        foreach ($weeklyInput as $data) {
            if (empty($data['name'])) {
                continue;
            }

            $timesArray = [];

            if (!empty(trim($data['times'] ?? ''))) {
                $timesArray = array_values(array_filter(array_map('trim', explode(',', $data['times']))));
            }

            $daysArray = array_map('intval', $data['days'] ?? []);

            $sanitizedWeekly[] = [
                'name'   => trim($data['name']),
                'days'   => array_values($daysArray),
                'times'  => $timesArray,
                'active' => ($data['active'] === 'true' || $data['active'] === true),
            ];
        }

        config_write::set_many([
            'events.daily'  => $sanitizedDaily,
            'events.weekly' => $sanitizedWeekly,
        ]);

        return $res->success('Configurações de eventos atualizadas com sucesso!')->back('admin.config.events');
    }
}
