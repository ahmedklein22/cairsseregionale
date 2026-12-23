<?php

namespace Pakovskovi;

use \PDO;

class Query
{

    /**
     * connexion
     * Etablie la liaison avec la connexion et retourne une instance de PDO
     */
    public static function connexion()
    {
        return new PDO('sqlite:' . dirname(__FILE__, 3) . '/data.sqlite');
    }


    /**
     * fetch
     *  fais un fecthAll classic et retourne les resultats sous forme de tableau assoc
     * @param  string $query  /$query c'est la requette ("SELECT * FROM ... WHERE ...")
     * @param  array $params /$Param c'est les parametres de la requette ['id_key' => 'xxxx', ...]
     * @return array        /Retourne les resultats de la requette sous forme de tableau assoc
     */
    public static function fetchAll(string $query, array $params = [])
    {
        $req = self::connexion()->prepare($query);
        $req->execute($params);
        $data = $req->fetchAll(PDO::FETCH_ASSOC);
        $req->closeCursor();
        return $data;
    }


    /**
     * fetch
     * Fais un fetch et retourne les resultats
     * @param  string          /$query c'est la requette ("SELECT * FROM ... WHERE ...")
     * @param  array          /$Param c'est les parametres de la requette ['id_key' => 'xxxx', ...]
     * @return array         / Retourne les resultats de la requette sous forme de tableau
     */
    public static function fetch(string $query, array $params = [])
    {
        $req = self::connexion()->prepare($query);
        $req->execute($params);
        $data = $req->fetch();
        $req->closeCursor();
        return $data;
    }


    /**
     * count
     * Fais un count au niveau de la base de donnée
     * @param  string          /$query c'est la requette ("SELECT * FROM ... WHERE ...")
     * @param  array          /$Param c'est les parametres de la requette ['id_key' => 'xxxx', ...]
     * @return int           /Retourne le resultat de la requette
     */
    public static function count(string $query, array $params = [])
    {
        $req = self::connexion()->prepare($query);
        $req->execute($params);
        $rcount = $req->rowCount();
        $req->closeCursor();
        return $rcount;
    }


    /**
     * modify
     * Modifie les données (INSERT, UPDATE, DELETE, ...)
     * @param  string          /$query c'est la requette ("SELECT * FROM ... WHERE ...")
     * @param  array          /$Param c'est les parametres de la requette ['id_key' => 'xxxx', ...]
     * @return boolean       /renvoi True si c'est bon et False si c'est pas bon
     */
    public static function modify(string $query, array $params = [])
    {
        $req = self::connexion()->prepare($query);
        $result = $req->execute($params);
        $req->closeCursor();
        return $result;
    }
}
