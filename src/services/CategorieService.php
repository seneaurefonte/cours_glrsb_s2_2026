<?php 
require_once dirname(__DIR__)."/entity/Categorie.php";
class CategorieService{
    private array $categories=[];

    public function addCategorie(\Categorie $categorie){
        $this->categories[]=$categorie;

    }

    public function getAllCategories():array
    {
       return  $this->categories;
    }
}