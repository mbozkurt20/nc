<?php

use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;


Route::group(['namespace' => '\App\Http\Controllers\User'], function () {

    Route::get('home', 'HomeController@index')->name('home');
    Route::get('avatar/maker', 'HomeController@avatar')->name('avatar');

    Route::get('datatable', 'Collective\DatatableController@index')->name('datatable');

    //--------------------------------blog start----------------------------------\\
    Route::get('blogs', 'BlogController@index')->name('blogs');
    Route::get('/new/{id}', 'BlogController@new');

    Route::get('blog/create', 'BlogController@create')->name('blog.create');
    Route::post('blog/store', 'BlogController@store')->name('blog.store');

    Route::get('user/blog/edit/{blogId}', 'BlogController@edit')->name('user.blog.edit');
    Route::post('blog/update/{blogId}', 'BlogController@update')->name('blog.update');

    Route::get('adult/blogs', 'BlogController@recommended')->name('blog.recommended');
    Route::get('blog/recorded', 'BlogController@recorded')->name('blog.recorded');
    Route::get('user/blog/show/{slug}', 'BlogController@show')->name('user.blog.show');

    Route::get('blog/{slug}', 'BlogController@detail')->name('blog.detail');

    Route::post('blog-comment/{blogId}', 'BlogController@comment')->name('blog.comment');
    Route::post('blog-comment-reply/', 'BlogController@commentReply')->name('blog.commentReply');

    //---------------------------------blog end---------------------------------\\

    Route::resource('note', 'NoteController');
    Route::resource('profile', 'ProfileController');

    Route::get('profile/edit/page', 'ProfileController@editPage')->name('profile.edit.page');


    Route::post('comment', 'BlogController@comment')->name('about.comment');
    Route::post('social/media', 'ProfileController@create')->name('social.media');
    Route::get('file/download/{filename}', 'BlogController@download')->name('file.download');
    Route::get('list/{type}/{slug}','BlogController@bloglist')->name('category-list');

    Route::resource('note', 'NoteController');

    Route::get('/portfolio/example',[HomeController::class,'example'])->name('portfolio.example');
    Route::get('user/portfolio/resume',[HomeController::class,'resume'])->name('user.resume');
    Route::post('user/portfolio/resume/save',[HomeController::class,'resumeSave'])->name('user.resume.save');

    Route::get('portfolio/service',[HomeController::class,'mySkills'])->name('user.mySkills');
    Route::post('portfolio/service/save',[HomeController::class,'userService'])->name('user.service');

    Route::get('portfolio/about',[HomeController::class,'about'])->name('user.about');
    Route::post('portfolio/about/save',[HomeController::class,'aboutSave'])->name('user.about.save');

    Route::get('portfolio/adult-information',[HomeController::class,'adultInformation'])->name('user.adultInformation');
    Route::post('portfolio/adult-information/save',[HomeController::class,'adultSave'])->name('user.adultInformation.save');

    Route::get('portfolio/projects',[HomeController::class,'project'])->name('user.projects');
    Route::get('portfolio/project/edit/{id}',[HomeController::class,'projectEdit'])->name('user.project.edit');
    Route::get('portfolio/project/show/{id}',[HomeController::class,'projectShow'])->name('user.project.show');
    Route::post('portfolio/project/save',[HomeController::class,'projectSave'])->name('user.project.save');
    Route::post('portfolio/project/update/{id}',[HomeController::class,'projectUpdate'])->name('user.project.update');
});
