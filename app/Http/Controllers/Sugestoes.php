<?php

namespace App\Http\Controllers;

use App\Models\Sugestoes as SugestoesModel;
use Illuminate\Http\Request;

class Sugestoes extends Controller
{
    public function index()
    {
        return SugestoesModel::all();
    }
}
