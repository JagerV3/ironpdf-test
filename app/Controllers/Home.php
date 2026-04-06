<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $json = file_get_contents(APPPATH . 'Data/content.json');
        $data = json_decode($json, true);

        return view('home', $data);
    }
}
