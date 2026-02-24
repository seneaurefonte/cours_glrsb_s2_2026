<?php 
require_once dirname(__DIR__)."/entity/Categorie.php";
class CategorieView{

  private function __construct()
  {
    
  }
    public static function saisieCategorie():Categorie
   {
         //$categorie=new Categorie();
         //$categorie->setCode($this->saisieChaine("Entrer le Code"));
         //$categorie->setLibelle($this->saisieChaine("Entrer le Libelle"));
          $code=CategorieView::saisieChaine("Entrer le Code");
          $libelle=CategorieView::saisieChaine("Entrer le Libelle");
         return  new Categorie($code,$libelle);
   }

   private static function saisieChaine(string $sms):string 
   {
        do {
            $value=readline($sms);
        } while (empty(trim($value)));
      return $value;
   }

    public static function afficheCategories(array $categories):void{
      foreach ($categories as $key => $categorie) {
         echo $categorie;
      }
    }

  
}