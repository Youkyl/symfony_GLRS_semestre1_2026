<?php

namespace App\Service;

use App\Entity\Patient;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;

class PatientService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private PatientRepository $patientRepository
    ) {
    }
}