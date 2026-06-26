<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function change($lang)
    {
        $allowedLanguages = ['es', 'qu', 'qu-huanuco'];
        
        if (in_array($lang, $allowedLanguages)) {
            Session::put('locale', $lang);
            app()->setLocale($lang);
        }
        
        return response()->json(['success' => true]);
    }
}
