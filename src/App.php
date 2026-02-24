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
     private \CategorieService $categorieService;
      private \CategorieView $categorieView;
      public function __construct()
      {
             $this->categorieService =new \CategorieService();
             $this->categorieView =new \CategorieView();

      }

      public function principlal(){
       do {
              echo "1-Ajouter";
              $choix=readline("Entrer le choix");

       } while ($choix != 5);
        


      }
}

