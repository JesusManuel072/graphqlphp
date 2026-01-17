<?php

namespace App;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;

class Types
{
    private static $movie;
    private static $client;
	 private static $rental;
	 
    public static function movie()
    {
        return self::$movie ?: (self::$movie = new ObjectType([
            'name' => 'Movie',
            'fields' => [
                'id' => Type::int(),
                'titulo' => Type::string(),
                'anio' => Type::int(),
                'protagonistas' => Type::listOf(Type::string())
            ]
        ]));
    }

    public static function client()
    {
        return self::$client ?: (self::$client = new ObjectType([
            'name' => 'Client',
            'fields' => [
                'id' => Type::int(),
                'dni' => Type::string(),
                'nombre' => Type::string(),
                'direccion' => Type::string(),
                'telefono' => Type::string()
            ]
        ]));
    }
	public static function rental()
{
    return self::$rental ?: (self::$rental = new ObjectType([
        'name' => 'Rental',
        'fields' => [
            'id' => Type::int(),
            'movieId' => Type::int(),
            'clientId' => Type::int(),
            'fecha' => Type::string()
        ]
    ]));
}


}