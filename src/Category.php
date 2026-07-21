<?php

class Category
{
    public $id;
    public $name;

    public function __construct($id,$name)
    {
        $this->id=$id;
        $this->name=$name;
    }

    public function label()
    {
        return "[".$this->id."] ".$this->name;
    }
}