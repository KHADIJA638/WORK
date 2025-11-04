<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PostController;

// ✅ صفحة التسجيل
Route::get('/registre', function () {
    return view('registre');
});

// ✅ معالجة التسجيل
Route::post('/registre/submit', function (Request $request) {
    $request->all();
    return redirect('/registre');
});

// ✅ Routes des posts (خارج من route ديال registre)
Route::get('/posts', [PostController::class, 'index']);      // عرض جميع البوستات
Route::post('/posts', [PostController::class, 'store']);     // إنشاء بوست جديد
Route::get('/posts/{id}', [PostController::class, 'show']);  // عرض بوست معين
Route::put('/posts/{id}', [PostController::class, 'update']); // تعديل بوست
Route::delete('/posts/{id}', [PostController::class, 'destroy']); // حذف بوست
