<?php

return [
    '/assignment' => 'LoginController@login',
    '/assignment/public/' => 'LoginController@login',
    '/assignment/public/login' => 'LoginController@login',
    '/assignment/public/logout' => 'LoginController@logout',
    '/assignment/public/register' => 'RegisterController@register',
    '/assignment/public/registerSuccessfully' =>'RegisterController@success',
    //search route 
    '/assignment/public/search' =>'BookController@search',

    //client routes
    '/assignment/public/bookingDashboard' => 'BookController@bookingDashboard',
    '/assignment/public/addNewBooking'=>'BookController@addNewBooking',
    '/assignment/public/viewAvailableLocations'=>'BookController@viewAvailableLocations',
    '/assignment/public/history'=> 'BookController@history',
    '/assignment/public/updateBooking' => 'BookController@updateBooking',
    '/assignment/public/update'=>'BookController@update',
    '/assignment/public/cancelBooking' => 'BookController@cancelBooking',

 // admin routes
    '/assignment/public/locationDashboard' => 'AdminController@adminDashboard',
    '/assignment/public/addNewLocation' => 'AdminController@addNewLocation',
    '/assignment/public/save'=>'AdminController@save',
    '/assignment/public/editLocation' => 'AdminController@editLocation',
    '/assignment/public/deleteLocation' => 'AdminController@deleteLocation',
    '/assignment/public/viewFullyBookedLocations'=>'AdminController@viewFullyBookedLocations',  
    '/assignment/public/allClients'=> 'AdminController@allClients',
    '/assignment/public/activeBookingClients'=> 'AdminController@activeBookingClients',
    




];