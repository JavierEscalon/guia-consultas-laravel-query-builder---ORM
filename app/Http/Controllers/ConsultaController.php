<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// --- importamos los modelos que vamos a usar ---
use App\Models\Usuario;
use App\Models\Pedido;

class ConsultaController extends Controller
{
    /**
     * ejercicio 1: insertar al menos 5 registros.
     * tambien preparamos los datos para los demas ejercicios.
     */
    public function insertarDatos()
    {
        // importante: borramos pedidos primero por la llave foranea
        Pedido::query()->delete();
        Usuario::query()->delete();

        // --- creamos 5 usuarios ---
        $usuario1 = Usuario::create([
            'nombre' => 'ana gomez',
            'correo' => 'ana@correo.com',
            'telefono' => '1111-2222'
        ]);

        // este usuario (id 2) nos servira para el ejercicio 2
        $usuario2 = Usuario::create([
            'nombre' => 'roberto sanz', // este nombre empieza con 'r' (ejercicio 5)
            'correo' => 'roberto@correo.com',
            'telefono' => '3333-4444'
        ]);

        $usuario3 = Usuario::create([
            'nombre' => 'carla diaz',
            'correo' => 'carla@correo.com',
            'telefono' => '5555-6666'
        ]);

        $usuario4 = Usuario::create([
            'nombre' => 'david luna',
            'correo' => 'david@correo.com',
            'telefono' => '7777-8888'
        ]);

        // este usuario (id 5) nos servira para el ejercicio 6
        $usuario5 = Usuario::create([
            'nombre' => 'elena mora',
            'correo' => 'elena@correo.com',
            'telefono' => '9999-0000'
        ]);


        // --- creamos pedidos y los asociamos a los usuarios ---

        // pedidos para roberto (id 2)
        Pedido::create([
            'producto' => 'teclado mecanico',
            'cantidad' => 1,
            'total' => 150.00, // total en rango (ejercicio 4)
            'id_usuario' => $usuario2->id
        ]);

        Pedido::create([
            'producto' => 'mouse optico',
            'cantidad' => 2,
            'total' => 50.00, // pedido economico (ejercicio 9)
            'id_usuario' => $usuario2->id
        ]);

        Pedido::create([
            'producto' => 'audifonos',
            'cantidad' => 1,
            'total' => 180.00, // total en rango (ejercicio 4)
            'id_usuario' => $usuario2->id
        ]);

        // pedido para ana (id 1)
        Pedido::create([
            'producto' => 'laptop 16gb ram',
            'cantidad' => 1,
            'total' => 1250.50, // total fuera de rango
            'id_usuario' => $usuario1->id
        ]);

        // pedido para carla (id 3)
        Pedido::create([
            'producto' => 'monitor 24 pulgadas',
            'cantidad' => 1,
            'total' => 240.00, // total en rango (ejercicio 4)
            'id_usuario' => $usuario3->id
        ]);

        // pedido para elena (id 5)
        Pedido::create([
            'producto' => 'silla de oficina',
            'cantidad' => 1,
            'total' => 300.00,
            'id_usuario' => $usuario5->id
        ]);


        // enviamos un mensaje de confirmacion al navegador
        return "¡datos insertados correctamente! hemos creado 5 usuarios y 6 pedidos.";
    }




    /**
     * ejercicio 2: recuperar todos los pedidos del usuario con id 2
     * usamos la relacion 'pedidos' que definimos en el modelo 'usuario'
     */
    public function ejercicio2()
    {
        // 1. encontramos al usuario con id 2
        $usuario = Usuario::find(2);

        // 2. gracias a la relacion 'public function pedidos()',
        //    podemos acceder a sus pedidos como si fuera una propiedad
        $pedidos_usuario_2 = $usuario->pedidos;

        // 3. 'dump and die': muestra los resultados en el navegador y detiene el script
        dd($pedidos_usuario_2);

        // nota: 'dd' es una funcion de laravel muy util para depurar.
        // nos mostrara la coleccion de pedidos.
    }


    /**
     * ejercicio 3: obtener pedidos con informacion del usuario.
     * usamos 'with()' para cargar la relacion (se llama 'eager loading')
     */
    public function ejercicio3()
    {
        // 1. obtenemos todos los pedidos
        // 2. con 'with('usuario')' le decimos a eloquent:
        //    "trae tambien la informacion del metodo 'usuario' (la relacion)"
        //    esto evita el problema de n+1 consultas. es muy eficiente.
        $pedidos_con_usuario = Pedido::with('usuario')->get();

        // 3. mostramos el resultado
        dd($pedidos_con_usuario);

        // veras una coleccion de 'pedido' y cada uno tendra
        // un objeto 'usuario' anidado con su nombre y correo.
    }


    /**
     * ejercicio 4: pedidos con total entre 100 y 250.
     * usamos el metodo 'wherebetween' de eloquent.
     */
    public function ejercicio4()
    {
        // 1. le pedimos al modelo 'pedido'
        // 2. donde ('where') el total ('total') este entre ('between') 100 y 250.
        // 3. obtenemos ('get') los resultados.
        $pedidos_rango = Pedido::whereBetween('total', [100, 250])->get();

        // 3. mostramos el resultado
        dd($pedidos_rango);
    }


    /**
     * ejercicio 5: encontrar usuarios cuyo nombre empieza con 'r'.
     * usamos 'where' con el operador 'like'.
     */
    public function ejercicio5()
    {
        // 1. le pedimos al modelo 'usuario'
        // 2. donde ('where') el campo 'nombre'
        // 3. cumpla con 'like' (como)
        // 4. 'r%' (empieza con 'r' y sigue con cualquier cosa '%')
        // 5. obtenemos ('get') los resultados.
        $usuarios_r = Usuario::where('nombre', 'like', 'r%')->get();

        // 3. mostramos el resultado (deberia salir solo 'roberto sanz')
        dd($usuarios_r);
    }


    /**
     * ejercicio 6: calcular total de pedidos (registros) para el usuario 5.
     * podemos usar la relacion y el metodo 'count()'.
     */
    public function ejercicio6()
    {
        // opcion 1: cargando el modelo y usando la relacion (muy 'eloquent')
        $usuario5 = Usuario::find(5);
        $conteo_pedidos = $usuario5->pedidos->count();

        // opcion 2: usando 'where' (mas directo a la bd)
        // $conteo_pedidos = Pedido::where('id_usuario', 5)->count();

        // ambas son correctas. la opcion 1 es mas orientada a objetos.
        // 3. mostramos el resultado (deberia ser 1)
        dd($conteo_pedidos);
    }


    /**
     * ejercicio 7: pedidos con info de usuario, ordenados por total descendente.
     * combinamos lo que ya sabemos: with() y orderBy()
     */
    public function ejercicio7()
    {
        $pedidos_ordenados = Pedido::with('usuario') // 1. traemos la info del usuario
                                    ->orderBy('total', 'desc') // 2. ordenamos por 'total' de forma 'desc'
                                    ->get(); // 3. obtenemos los resultados

        // 4. mostramos el resultado
        // el primer pedido deberia ser la laptop de 1250.50
        dd($pedidos_ordenados);
    }


    /**
     * ejercicio 8: obtener la suma total del campo 'total' de todos los pedidos.
     * usamos la funcion de agregado 'sum()'.
     */
    public function ejercicio8()
    {
        // 1. le pedimos al modelo 'pedido'
        // 2. que sume ('sum') la columna 'total'.
        $suma_total = Pedido::sum('total');

        // 3. mostramos el resultado (deberia ser 2070.50)
        dd($suma_total);
    }


    /**
     * ejercicio 9: encontrar el pedido mas economico, con info del usuario.
     * ordenamos por 'total' de forma ascendente y tomamos el primero.
     */
    public function ejercicio9()
    {
        $pedido_barato = Pedido::with('usuario') // 1. traemos al usuario
                                ->orderBy('total', 'asc') // 2. ordenamos por 'total' ascendente
                                ->first(); // 3. tomamos solo el primer resultado

        // 4. mostramos el resultado
        // deberia ser el 'mouse optico' de 50.00 de roberto
        dd($pedido_barato);
    }


    /**
    * ejercicio 10: obtener producto, cantidad y total, agrupados por usuario.
    * la forma 'laravel' de hacer esto es traer los usuarios
    * y, anidados, solo los campos que queremos de sus pedidos.
    */
    public function ejercicio10()
    {
        // 1. obtenemos todos los usuarios
        // 2. con 'with()' cargamos la relacion 'pedidos', pero
        //    le pasamos una funcion para seleccionar solo las columnas que queremos.
        //    'id_usuario' es necesaria para que eloquent pueda hacer la relacion.
        $usuarios_con_pedidos = Usuario::with(['pedidos' => function ($query) {
            $query->select('id_usuario', 'producto', 'cantidad', 'total');
        }])->get();

        // 4. mostramos el resultado
        // veras una coleccion de 5 usuarios.
        // si abres cada usuario, veras una propiedad 'pedidos'
        // que solo contiene los campos que pedimos.
        // los usuarios sin pedidos (david) tendran una coleccion vacia.
        dd($usuarios_con_pedidos);
    }


    
}

