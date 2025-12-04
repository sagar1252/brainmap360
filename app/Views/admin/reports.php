<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReportModel;

class Reports extends BaseController
{
    public function index()
    {
        $model = new ReportModel();
        $data['reports'] = $model->orderBy('id', 'DESC')->findAll();

        return view('admin/reports', $data);
    }
}
