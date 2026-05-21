<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use App\Models\Conversacion;
use App\Models\Mensaje;
use OpenApi\Attributes as OA;
use Illuminate\Support\Facades\DB;

#[OA\Info(title: "API de mini sistema de mensajería", version: "1.0.0", description: "Documentación de desarrollo")]
class controller_api extends Controller
{   
    #[OA\Get(
        path: '/api/saludo',
        operationId: 'saludo',
        tags: ['Sistema'],
        summary: 'Endpoint de prueba del sistema',
        description: 'Permite verificar que la API está activa y respondiendo correctamente.',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Respuesta exitosa',
                content: new OA\JsonContent(
                    type: 'object',
                    example: [
                        'message' => 'saludo'
                    ]
                )
            )
        ]
    )]
    // GET
    public function saludo(){
        return [
            "message" => "saludo"
        ];
    }

    #[OA\Post(
        path: '/api/login',
        operationId: 'loginUser',
        tags: ['Auth'],
        summary: 'Inicio de sesión de usuario',
        description: 'Autentica al usuario con email y password y retorna un token JWT.',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'usuario@test.com'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: '123456'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login exitoso',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: '100'),
                        new OA\Property(property: 'token', type: 'string', example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...'),
                        new OA\Property(property: 'type', type: 'string', example: 'Bearer'),
                        new OA\Property(
                            property: 'user',
                            type: 'object',
                            example: [
                                'id' => 1,
                                'name' => 'Juan Pérez',
                                'email' => 'usuario@test.com'
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Credenciales incorrectas',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: '0'),
                        new OA\Property(property: 'message', type: 'string', example: 'Credenciales incorrectas')
                    ]
                )
            )
        ]
    )]
    // POST - LOGIN JWT
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {

            return response()->json([
                'status'=> '0',
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        return response()->json([
            'status'=> '100',
            'token' => $token,
            'type' => 'Bearer',
            'user' => auth('api')->user()
        ]);
    }

    #[OA\Post(
        path: '/api/logout',
        operationId: 'logoutUser',
        tags: ['Auth'],
        summary: 'Cerrar sesión del usuario',
        description: 'Invalida el token JWT actual y cierra la sesión del usuario autenticado.',
        security: [
            ['bearerAuth' => []]
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sesión cerrada correctamente',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: '100'),
                        new OA\Property(property: 'message', type: 'string', example: 'Sesión cerrada correctamente')
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno al cerrar sesión',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: '0'),
                        new OA\Property(property: 'message', type: 'string', example: 'No se pudo cerrar sesión')
                    ]
                )
            )
        ]
    )]
    //POST - logout finalización de sesión
    public function logout(){
        try {

            Auth::guard('api')->logout();

            return response()->json([
                'status'=> '100',
                'message' => 'Sesión cerrada correctamente'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'=> '0',
                'message' => 'No se pudo cerrar sesión'
            ], 500);
        }
    }

    #[OA\Get(
        path: '/api/validarSesion',
        operationId: 'validateSession',
        tags: ['Auth'],
        summary: 'Validar sesión del usuario',
        description: 'Verifica si el token JWT es válido y devuelve la información del usuario autenticado.',
        security: [
            ['bearerAuth' => []]
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sesión válida',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: '100'),
                        new OA\Property(property: 'authenticated', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'user',
                            type: 'object',
                            example: [
                                'id' => 1,
                                'name' => 'Juan Pérez',
                                'email' => 'usuario@test.com'
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'No autenticado o token inválido',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: '0'),
                        new OA\Property(property: 'authenticated', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Token inválido')
                    ]
                )
            )
        ]
    )]
    //GET - validación de sesión JWT
    public function validarSesion(){
        try {

            if (!$user = Auth::guard('api')->user()) {

                return response()->json([
                    'status'=> '0',
                    'authenticated' => false
                ], 401);
            }

            return response()->json([
                'status'=> '100',
                'authenticated' => true,
                'user' => $user
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'=> '0',
                'authenticated' => false,
                'message' => 'Token inválido'
            ], 401);
        }
    }

    #[OA\Post(
        path: '/api/registroUsuario',
        operationId: 'registerUser',
        tags: ['Auth'],
        summary: 'Registro de nuevo usuario',
        description: 'Crea un nuevo usuario en el sistema y retorna un token JWT automáticamente.',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['nombre', 'email', 'password'],
                properties: [
                    new OA\Property(
                        property: 'nombre',
                        type: 'string',
                        example: 'Juan Pérez'
                    ),
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'usuario@test.com'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: '123456'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Usuario creado correctamente',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: '100'),
                        new OA\Property(property: 'message', type: 'string', example: 'Usuario creado correctamente'),
                        new OA\Property(property: 'token', type: 'string', example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...'),
                        new OA\Property(
                            property: 'user',
                            type: 'object',
                            example: [
                                'id' => 1,
                                'nombre' => 'Juan Pérez',
                                'email' => 'usuario@test.com'
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Error de validación',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Información Inválida'),
                        new OA\Property(
                            property: 'errors',
                            type: 'object',
                            example: [
                                'email' => ['The email has already been taken.']
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: '0'),
                        new OA\Property(property: 'message', type: 'string', example: 'Error al crear usuario')
                    ]
                )
            )
        ]
    )]
    //POST - creación de nuevo usuario con cifrado de password en tabla usuarios
    public function register(Request $request)
    {
        try {

            // VALIDACIONES
            $request->validate([
                'nombre' => 'required|string|max:255',
                'email' => 'required|email|unique:usuarios,email',
                'password' => 'required|min:6'
            ]);

            // CREAR USUARIO
            $usuario = Usuario::create([
                'nombre' => $request->nombre,
                'email' => $request->email,
                'password' => bcrypt($request->password)
            ]);

            // GENERAR TOKEN JWT
            $token = Auth::guard('api')->login($usuario);

            return response()->json([
                'status'=> '100',
                'message' => 'Usuario creado correctamente',
                'token' => $token,
                'user' => $usuario
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'status'=> '0',
                'message' => 'Error al crear usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function obtenerProductos(Request $request, $id_producto = 0){
        
        $select = DB::table("productos");

        if( $id_producto !== 0 )
            $select->where("id_producto",$id_producto);

        $select = $select->get();
        
        return ["status"=>100,"response"=>$select];

    }

    public function registrarProducto(Request $request) {

        try {
            // VALIDACIONES
            $request->validate([
                'nombre' => [
                    'required',
                    'string',
                    'max:255'
                ],
                'precio' => [
                    'required',
                    'numeric',
                    'min:0'
                ],
                'image' => [
                    'required',
                    'url',
                    'max:1000'
                ],
                'descripcion' => [
                    'required',
                    'string',
                    'max:1000'
                ]
            ]);

            // INSERT
            $insert = DB::table(
                "productos"
            )->insert([
                "nombre" => $request->nombre,
                "precio" => $request->precio,
                "image" => $request->image,
                "descripcion" => $request->descripcion,
                "created_at" => now(),
                "updated_at" => now()
            ]);

            // RESPUESTA
            if ($insert) {
                return response()->json([
                    "status" => 100,
                    "message" =>"Producto registrado correctamente"
                ], 201);
            }

            return response()->json([
                "status" => 0,
                "message" => "Error al registrar producto"
            ], 500);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                "status" => 0,
                "message" => "Datos inválidos",
                "errors" => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                "status" => 0,
                "message" => "Error interno",
                "error" =>$e->getMessage()
            ], 500);
        }
    }

    public function registrarVenta(Request $request) {

        try {
            // VALIDACIONES
            $request->validate([
                'id_producto' => [
                    'required',
                    'integer',
                    'exists:productos,id_producto'
                ],
                'cantidad' => [
                    'required',
                    'integer',
                    'min:1'
                ]
            ]);

            // BUSCAR PRODUCTO
            $producto = DB::table(
                "productos"
            )
            ->where(
                "id_producto",
                $request->id_producto
            )
            ->first();

            // VALIDAR PRODUCTO
            if (!$producto) {

                return response()->json([
                    "status" => 0,
                    "message" =>
                        "Producto inexistente"
                ], 404);
            }

            // CALCULAR TOTAL
            $total =
                $producto->precio *
                $request->cantidad;

            // INSERTAR VENTA
            $insert = DB::table(
                "ventas"
            )
            ->insert([
                "id_producto" =>
                    $request->id_producto,
                "cantidad" =>
                    $request->cantidad,
                "total" =>
                    $total,
                "created_at" => now(),
                "updated_at" => now()
            ]);

            // RESPUESTA
            if ($insert) {
                return response()->json([
                    "status" => 100,
                    "message" =>
                        "Venta registrada correctamente"
                ], 201);
            }

            return response()->json([
                "status" => 0,
                "message" =>
                    "Error al registrar venta"
            ], 500);

        }

        // VALIDACIONES LARAVEL
        catch (
            \Illuminate\Validation\ValidationException $e
        ) {
            return response()->json([
                "status" => 0,
                "message" =>
                    "Datos inválidos",
                "errors" =>
                    $e->errors()
            ], 422);
        }

        // ERRORES GENERALES
        catch (\Exception $e) {
            return response()->json([
                "status" => 0,
                "message" =>
                    "Error interno",
                "error" =>
                    $e->getMessage()
            ], 500);
        }
    }

    public function obtenerVentas(Request $request){

        $search = DB::table("ventas as v")
            ->select("v.*","p.nombre")
            ->join("productos as p","p.id_producto","=","v.id_producto")
            // ->where("status",1)
            ->get();
        
        if( $search->count() <= 0 )
            return ["status"=>0,"message"=>"ERROR - sin registros asociados"];
        
        return ["status"=>100,"message"=>"EXITO","response"=>$search];

    }

}
