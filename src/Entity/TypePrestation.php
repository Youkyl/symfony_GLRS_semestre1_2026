<?php

namespace App\Entity;

enum TypePrestation: string
{
    case ANALYSE = 'Analyse';
    case ECHOGRAPHIE = 'Echographie';
}