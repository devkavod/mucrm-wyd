<?php

namespace MUCRM\http;

use MUCRM\engine\foundation\f_controller;

abstract class handler extends f_controller
{
    protected string $layout = '_layouts.app';
}
