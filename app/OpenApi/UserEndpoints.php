<?php

namespace App\OpenApi;

/**
 *
 * @OA\Get(
 *     path="/api/users",
 *     summary="Lista de usuarios",
 *     tags={"Users"},
 *     @OA\Response(
 *         response=200,
 *         description="Lista devuelta correctamente"
 *     )
 * )
 *
 *
 * @OA\Get(
 *     path="/api/user/{id}",
 *     summary="Detalle de un usuario",
 *     tags={"Users"},
 *     @OA\Parameter (
 *       name="id",
 *       in="path",
 *       description="ID del usuario a consultar",
 *       required=true,
 *       @OA\Schema(type="integer", format="int64")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Usuario encontrado",
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Usuario no encontrado"
 *     )
 * )
 *
 */

class UserEndpoints {
}
