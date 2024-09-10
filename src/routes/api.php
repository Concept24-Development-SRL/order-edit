<?php
Route::get('/search/{value?}', ['as'=>'catalog.api.search', 'uses'=>'GeneralController@search'] );
