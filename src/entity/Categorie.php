<?php 
class Categorie{
    private string|null $code;
    private string|null $libelle;

    public function __construct(string|null $code=null,string|null $libelle=null)
    {
        if ($code!=null) {
           $this->setCode($code);
        }

         if ($libelle!=null) {
            $this->setLibelle($code);
        }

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
       return "Code: ".$this->code." Libelle : ".$this->libelle."\n";
    }
}