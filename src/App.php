<?php 
/*
   Convention Ecriture 
    1-Classe Porte le meme nom que le fichier
    2-Une classe est en PascalCase
    3-Une methode ou attribut  est camelCase


*/
require_once __DIR__."/entity/Categorie.php";
require_once __DIR__."/services/CategorieService.php";
require_once __DIR__."/views/CategorieView.php";
class App{
    
      private function __construct()
      {
            

      }

      public  static function principlal(){
       do {
                 echo "1-Ajouter\n";
                 echo "2-Afficher\n";
              $choix=readline("Entrer le choix");

              switch ($choix) {
                     case '1':
                       $categorie=  CategorieView::saisieCategorie();
                       CategorieService::addCategorie($categorie);
                            break;

                     case '2':
                            # code...
                        $categories= CategorieService::getAllCategories();
                        CategorieView::afficheCategories($categories);

                            break;
                     
                     default:
                            # code...
                            break;
              }

       } while ($choix != 5);
        


      }
}

App::principlal();

