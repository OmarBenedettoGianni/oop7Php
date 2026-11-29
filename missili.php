<?php

require_once('component1.php');

class Missile extends Attack
{
    public function attack()
    {
        echo "Al mio segnale scatena l'inferno\n";
    }
}