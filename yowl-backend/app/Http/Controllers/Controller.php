<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
* version="1.0.0",
* title="YOWL API Documentation",
* description="Documentation de l'API pour le projet YOWL",
* @OA\Contact(
* email="admin@yowl.com"
* )
 * )
 * @OA\SecurityScheme(
 * type="http",
 * description="Bearer token authentication",
 * name="Authorization",
 * in="header",
 * scheme="bearer",
 * bearerFormat="JWT",
 * securityScheme="bearerAuth"
 * )
 */

abstract class Controller
{
    //
}
