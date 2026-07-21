<?php

class Product
{
    public $sku;
    public $name;
    public $categoryId;
    public $price;
    public $qty;

    public function __construct($sku,$name,$categoryId,$price,$qty)
    {
        $this->sku=$sku;
        $this->name=$name;
        $this->categoryId=$categoryId;
        $this->price=$price;
        $this->qty=$qty;
    }

    public function lineTotal()
    {
        return $this->price * $this->qty;
    }

    public function stockLevel()
    {
        if($this->qty>=5)
            return "Du";

        if($this->qty>=2)
            return "Sap het";

        return "Can nhap";
    }

    public function toArray()
    {
        return [
            "sku"=>$this->sku,
            "name"=>$this->name,
            "categoryId"=>$this->categoryId,
            "price"=>$this->price,
            "qty"=>$this->qty
        ];
    }
}