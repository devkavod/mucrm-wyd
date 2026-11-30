<?php

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;
use MUCRM\shared\models\site_links;

class download_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index()
    {
        $links = site_links::downloads();

        return $this->view('download', compact('links'))->title('Download');
    }
}
