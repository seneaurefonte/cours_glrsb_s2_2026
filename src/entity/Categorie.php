<?php 
class Categorie{
    private string|null $code;
    private string|null $libelle;
    private int $id;
    private static int $cpte=0;

    public function __construct(string|null $code=null,string|null $libelle=null)
    {
        if ($code!=null) {
           $this->setCode($code);
        }

         if ($libelle!=null) {
            $this->setLibelle($code);
        }
        $this->id=++Categorie::$cpte;

    }
    /**
     * Get the value of code
     */
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * Set the value of code
     */
    public function setCode(string $code): void
    {
        if (!empty(trim($code))) {
            $this->code = $code;
         }else{
            throw new \Exception("Le code est Obligatoire", 1);
            
        }
       
    }

    /**
     * Get the value of libelle
     */
    public function getLibelle(): string
    {

        return $this->libelle;
    }

    /**
     * Set the value of libelle
     */
    public function setLibelle(string $libelle): void
    {
        if (!empty(trim($libelle))) {
             $this->libelle = $libelle;
         }else{
            throw new \Exception("Le Libelle est Obligatoire", 1);
            
        }
       

    }

    public function __toString()
    {
       return "ID: ".$this->id. " Code: ".$this->code." Libelle : ".$this->libelle."\n";
    }

    /**
     * Get the value of id
     */
    public function getId(): int
    {
        return $this->id;
    }

     public static function getCpte(): int
    {
        return Categorie::$cpte;
    }


    
}