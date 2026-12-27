<?php
class SimpleCalc
{
    public $number;
    public function add($x)
    {
        $this->number = $this->number + $x;
    }
    public function divide($x)
    {
        if ($x == 0) {
            $e = new Exception("Divide by 0.");
            throw $e;
        }
        $this->number = $this->number / $x;
    }

    public function show()
    {
        echo $this->number . PHP_EOL;
    }
}