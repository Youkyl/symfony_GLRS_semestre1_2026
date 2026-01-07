<?php
namespace App\Entity;

enum TypeDemande: string
{
    case PRESTATION = 'Prestation';
    case CONSULTATION = 'Consultation'; 
}