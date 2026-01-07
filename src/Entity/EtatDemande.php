<?php

namespace App\Entity;

enum EtatDemande: string
{
    case VALIDEE = 'Validée';
    case ANNULEE = 'Annulée';
}