<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    description: "RESTful API Documentation for Kavathis Hotel Booking System",
    title: "Kavathis Hotel Booking API"
)]
#[OA\Server(
    url: L5_SWAGGER_CONST_HOST,
    description: "Kavathis API Server"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer"
)]
class SwaggerInfo
{
}
