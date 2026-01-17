<?php

namespace App;

class Resolvers
{
    private static function load($file)
    {
        return json_decode(file_get_contents(__DIR__ . "/../data/$file"), true);
    }

    private static function save($file, $data)
    {
        file_put_contents(__DIR__ . "/../data/$file", json_encode($data, JSON_PRETTY_PRINT));
    }

    // MOVIES
    public static function getMovies() { return self::load("movies.json"); }

    public static function getMovie($id)
    {
        foreach (self::getMovies() as $m) if ($m['id'] == $id) return $m;
        return null;
    }

    public static function createMovie($input)
    {
        $movies = self::getMovies();
        $input['id'] = end($movies)['id'] + 1;
        $movies[] = $input;
        self::save("movies.json", $movies);
        return $input;
    }

    public static function updateMovie($id, $input)
    {
        $movies = self::getMovies();
        foreach ($movies as &$m) {
            if ($m['id'] == $id) {
                $m = array_merge($m, $input);
                self::save("movies.json", $movies);
                return $m;
            }
        }
        return null;
    }

    public static function deleteMovie($id)
    {
        $movies = self::getMovies();
        $movies = array_filter($movies, fn($m) => $m['id'] != $id);
        self::save("movies.json", array_values($movies));
        return true;
    }

    // CLIENTS
    public static function getClients() { return self::load("clients.json"); }

    public static function getClient($id)
    {
        foreach (self::getClients() as $c) if ($c['id'] == $id) return $c;
        return null;
    }

    // RENTALS
    public static function getRentals() { return self::load("rentals.json"); }

    public static function createRental($input)
    {
        $rentals = self::getRentals();
        $input['id'] = empty($rentals) ? 1 : end($rentals)['id'] + 1;
        $rentals[] = $input;
        self::save("rentals.json", $rentals);
        return $input;
    }

    public static function deleteRental($id)
    {
        $rentals = self::getRentals();
        $rentals = array_filter($rentals, fn($r) => $r['id'] != $id);
        self::save("rentals.json", array_values($rentals));
        return true;
    }
}