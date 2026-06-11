<?php
// config/routes.php

return [
    // Auth routes
    'admin/login' => 'Admin\AuthController@login',
    'admin/logout' => 'Admin\AuthController@logout',
    'admin/forgot-password' => 'Admin\AuthController@forgotPassword',
    'admin/reset-password' => 'Admin\AuthController@resetPassword',
    'admin/change-password' => 'Admin\AuthController@changePassword',

    // Dashboard
    'admin/dashboard' => 'Admin\DashboardController@index',

    // Banner Manager
    'admin/banners' => 'Admin\BannerController@index',
    'admin/banners/create' => 'Admin\BannerController@create',
    'admin/banners/store' => 'Admin\BannerController@store',
    'admin/banners/edit' => 'Admin\BannerController@edit',
    'admin/banners/update' => 'Admin\BannerController@update',
    'admin/banners/delete' => 'Admin\BannerController@delete',
    'admin/banners/toggle-status' => 'Admin\BannerController@toggleStatus',
    'admin/banners/bulk-delete' => 'Admin\BannerController@bulkDelete',

    // Testimonial Manager
    'admin/testimonials' => 'Admin\TestimonialController@index',
    'admin/testimonials/create' => 'Admin\TestimonialController@create',
    'admin/testimonials/store' => 'Admin\TestimonialController@store',
    'admin/testimonials/edit' => 'Admin\TestimonialController@edit',
    'admin/testimonials/update' => 'Admin\TestimonialController@update',
    'admin/testimonials/delete' => 'Admin\TestimonialController@delete',
    'admin/testimonials/toggle-status' => 'Admin\TestimonialController@toggleStatus',
    'admin/testimonials/bulk-delete' => 'Admin\TestimonialController@bulkDelete',

    // Gallery Manager
    'admin/galleries' => 'Admin\GalleryController@index',
    'admin/galleries/create' => 'Admin\GalleryController@create',
    'admin/galleries/store' => 'Admin\GalleryController@store',
    'admin/galleries/edit' => 'Admin\GalleryController@edit',
    'admin/galleries/update' => 'Admin\GalleryController@update',
    'admin/galleries/delete' => 'Admin\GalleryController@delete',
    'admin/galleries/toggle-status' => 'Admin\GalleryController@toggleStatus',
    'admin/galleries/bulk-delete' => 'Admin\GalleryController@bulkDelete',

    // Video Manager
    'admin/videos' => 'Admin\VideoController@index',
    'admin/videos/create' => 'Admin\VideoController@create',
    'admin/videos/store' => 'Admin\VideoController@store',
    'admin/videos/edit' => 'Admin\VideoController@edit',
    'admin/videos/update' => 'Admin\VideoController@update',
    'admin/videos/delete' => 'Admin\VideoController@delete',
    'admin/videos/toggle-status' => 'Admin\VideoController@toggleStatus',
    'admin/videos/bulk-delete' => 'Admin\VideoController@bulkDelete',

    // Category Manager
    'admin/categories' => 'Admin\CategoryController@index',
    'admin/categories/create' => 'Admin\CategoryController@create',
    'admin/categories/store' => 'Admin\CategoryController@store',
    'admin/categories/edit' => 'Admin\CategoryController@edit',
    'admin/categories/update' => 'Admin\CategoryController@update',
    'admin/categories/delete' => 'Admin\CategoryController@delete',
    'admin/categories/toggle-status' => 'Admin\CategoryController@toggleStatus',
    'admin/categories/bulk-delete' => 'Admin\CategoryController@bulkDelete',

    // Subcategory Manager
    'admin/subcategories' => 'Admin\SubcategoryController@index',
    'admin/subcategories/create' => 'Admin\SubcategoryController@create',
    'admin/subcategories/store' => 'Admin\SubcategoryController@store',
    'admin/subcategories/edit' => 'Admin\SubcategoryController@edit',
    'admin/subcategories/update' => 'Admin\SubcategoryController@update',
    'admin/subcategories/delete' => 'Admin\SubcategoryController@delete',
    'admin/subcategories/toggle-status' => 'Admin\SubcategoryController@toggleStatus',
    'admin/subcategories/bulk-delete' => 'Admin\SubcategoryController@bulkDelete',
    'admin/subcategories/get-by-category' => 'Admin\SubcategoryController@getByCategory',

    // Product Manager
    'admin/products' => 'Admin\ProductController@index',
    'admin/products/create' => 'Admin\ProductController@create',
    'admin/products/store' => 'Admin\ProductController@store',
    'admin/products/edit' => 'Admin\ProductController@edit',
    'admin/products/update' => 'Admin\ProductController@update',
    'admin/products/delete' => 'Admin\ProductController@delete',
    'admin/products/toggle-status' => 'Admin\ProductController@toggleStatus',
    'admin/products/bulk-delete' => 'Admin\ProductController@bulkDelete',

    // Blog Manager
    'admin/blogs' => 'Admin\BlogController@index',
    'admin/blogs/create' => 'Admin\BlogController@create',
    'admin/blogs/store' => 'Admin\BlogController@store',
    'admin/blogs/edit' => 'Admin\BlogController@edit',
    'admin/blogs/update' => 'Admin\BlogController@update',
    'admin/blogs/delete' => 'Admin\BlogController@delete',
    'admin/blogs/toggle-status' => 'Admin\BlogController@toggleStatus',
    'admin/blogs/bulk-delete' => 'Admin\BlogController@bulkDelete',

    // Team Member Manager
    'admin/team-members' => 'Admin\TeamController@index',
    'admin/team-members/create' => 'Admin\TeamController@create',
    'admin/team-members/store' => 'Admin\TeamController@store',
    'admin/team-members/edit' => 'Admin\TeamController@edit',
    'admin/team-members/update' => 'Admin\TeamController@update',
    'admin/team-members/delete' => 'Admin\TeamController@delete',
    'admin/team-members/toggle-status' => 'Admin\TeamController@toggleStatus',
    'admin/team-members/bulk-delete' => 'Admin\TeamController@bulkDelete',

    // Contact Manager
    'admin/contacts' => 'Admin\ContactController@index',
    'admin/contacts/delete' => 'Admin\ContactController@delete',
    'admin/contacts/bulk-delete' => 'Admin\ContactController@bulkDelete',

    // User Manager
    'admin/users' => 'Admin\UserController@index',
    'admin/users/create' => 'Admin\UserController@create',
    'admin/users/store' => 'Admin\UserController@store',
    'admin/users/edit' => 'Admin\UserController@edit',
    'admin/users/update' => 'Admin\UserController@update',
    'admin/users/delete' => 'Admin\UserController@delete',
    'admin/users/toggle-status' => 'Admin\UserController@toggleStatus',
    'admin/users/permissions' => 'Admin\UserController@permissions',
    'admin/users/save-permissions' => 'Admin\UserController@savePermissions',

    // Dynamic Page Manager
    'admin/pages' => 'Admin\PageController@index',
    'admin/pages/create' => 'Admin\PageController@create',
    'admin/pages/store' => 'Admin\PageController@store',
    'admin/pages/edit' => 'Admin\PageController@edit',
    'admin/pages/update' => 'Admin\PageController@update',
    'admin/pages/delete' => 'Admin\PageController@delete',
    'admin/pages/toggle-status' => 'Admin\PageController@toggleStatus',
    'admin/pages/bulk-delete' => 'Admin\PageController@bulkDelete',

    // Dynamic Menu Manager
    'admin/menus' => 'Admin\MenuController@index',
    'admin/menus/create' => 'Admin\MenuController@create',
    'admin/menus/store' => 'Admin\MenuController@store',
    'admin/menus/edit' => 'Admin\MenuController@edit',
    'admin/menus/update' => 'Admin\MenuController@update',
    'admin/menus/delete' => 'Admin\MenuController@delete',
    'admin/menus/toggle-status' => 'Admin\MenuController@toggleStatus',
    'admin/menus/sort' => 'Admin\MenuController@sort',

    // Website Settings Manager
    'admin/settings' => 'Admin\SettingController@index',
    'admin/settings/update' => 'Admin\SettingController@update',

    // Activity Logs
    'admin/activity-logs' => 'Admin\DashboardController@activityLogs',

    // Media Manager API
    'admin/media' => 'Admin\MediaController@index',
    'admin/media/upload' => 'Admin\MediaController@upload',
    'admin/media/delete' => 'Admin\MediaController@delete',
    'admin/media/list' => 'Admin\MediaController@list',

    // Frontend specific action routes
    'submit-contact' => 'Frontend\PageController@submitContact',
];
?>
