<?php

namespace App\Entity;

enum TypeSpecialite: string
{
    case GENERALISTE = 'Generaliste';
    case OPHTALMOLOGUE = 'Ophtalmologue';
    case DERMATOLOGUE = 'Dermatologue';
    case PEDIATRE = 'Pediatre';
    case CARDIOLOGUE = 'Cardiologue';
}