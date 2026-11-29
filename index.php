<?php

require('laser.php');
require('missili.php');
require('shield.php');
require('finta.php');

class IronmanArmor {
    public $attack;
    public $defense;
    public static $counter = 0;

    public function __construct(Attack $attacco,Defense $difesa)
    {
        $this->attack = $attacco;
        $this->defense = $difesa;
        self::$counter ++;
    }
    public function ironManAttacK()
    {
        $this->attack->attack();
    }
     public function ironManDefense()
    {
        $this->defense->defend();
    }
}

$ironman = new IronmanArmor(new Missile(),new Virata());
$ironman->ironManAttacK();
$ironman->ironManDefense();
echo IronmanArmor::$counter . "\n";

$ironman2 =  new IronmanArmor(new Laser(),new Shield());
$ironman->ironManAttacK();
$ironman->ironManDefense();
echo IronmanArmor::$counter . "\n";