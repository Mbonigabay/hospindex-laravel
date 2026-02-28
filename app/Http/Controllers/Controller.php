<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'Hospindex API',
    version: '1.0.0',
    description: 'API documentation for the Hospindex platform, providing doctor and hospital discovery services.',
    contact: new OA\Contact(email: 'admin@hospindex.com')
)]
#[OA\Server(
    url: '/api',
    description: 'API Server'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
abstract class Controller
{
    //
}
