<?php 
require_once dirname(__DIR__)."/entity/Categorie.php";
class CategorieService{
    private static array $categories=[];
    private function __construct()
    {
       
    }
    public static function addCategorie(\Categorie $categorie){
       CategorieService::$categories[]=$categorie;

    }

    public static function getAllCategories():array
    {
       return   CategorieService::$categories;
    }
}