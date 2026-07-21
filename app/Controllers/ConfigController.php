<?php

namespace App\Controllers;

class ConfigController extends BaseController{
    public function index(){
        return view('admin/configuration');
    }
}