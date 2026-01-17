<?php

namespace App;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Schema as GraphQLSchema;
use GraphQL\Type\Definition\Type;

class Schema
{
    public static function build()
    {
        $queryType = new ObjectType([
            'name' => 'Query',
            'fields' => [
                'movies' => [
                    'type' => Type::listOf(Types::movie()),
                    'resolve' => fn() => Resolvers::getMovies()
                ],
                'movie' => [
                    'type' => Types::movie(),
                    'args' => ['id' => Type::int()],
                    'resolve' => fn($root, $args) => Resolvers::getMovie($args['id'])
                ],
                'clients' => [
                    'type' => Type::listOf(Types::client()),
                    'resolve' => fn() => Resolvers::getClients()
                ],
                'client' => [
                    'type' => Types::client(),
                    'args' => ['id' => Type::int()],
                    'resolve' => fn($root, $args) => Resolvers::getClient($args['id'])
                ]
            ]
        ]);
		
		
		$mutationType = new ObjectType([
    'name' => 'Mutation',
    'fields' => [

        // MOVIES
        'createMovie' => [
            'type' => Types::movie(),
            'args' => [
                'titulo' => Type::nonNull(Type::string()),
                'anio' => Type::nonNull(Type::int()),
                'protagonistas' => Type::listOf(Type::string())
            ],
            'resolve' => fn($root, $args) => Resolvers::createMovie($args)
        ],

        'updateMovie' => [
            'type' => Types::movie(),
            'args' => [
                'id' => Type::nonNull(Type::int()),
                'titulo' => Type::string(),
                'anio' => Type::int(),
                'protagonistas' => Type::listOf(Type::string())
            ],
            'resolve' => fn($root, $args) => Resolvers::updateMovie($args['id'], $args)
        ],

        'deleteMovie' => [
            'type' => Type::boolean(),
            'args' => ['id' => Type::nonNull(Type::int())],
            'resolve' => fn($root, $args) => Resolvers::deleteMovie($args['id'])
        ],

        // RENTALS
        'createRental' => [
            'type' => Types::rental(),
            'args' => [
                'movieId' => Type::nonNull(Type::int()),
                'clientId' => Type::nonNull(Type::int()),
                'fecha' => Type::nonNull(Type::string())
            ],
            'resolve' => fn($root, $args) => Resolvers::createRental($args)
        ],

        'deleteRental' => [
            'type' => Type::boolean(),
            'args' => ['id' => Type::nonNull(Type::int())],
            'resolve' => fn($root, $args) => Resolvers::deleteRental($args['id'])
        ]
    ]
]);

        return new GraphQLSchema([
    'query' => $queryType,
    'mutation' => $mutationType
]);
    }
}



