<?php
// src/DataFixtures/PatientFixtures.php

namespace App\DataFixtures;

use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class PatientFixtures extends Fixture
{

    public function load(ObjectManager $manager): void
    {
        $patients = [
            [
                'nom' => 'Diop',
                'prenom' => 'Nadège',
                'adresse' => 'Liberté 6, Dakar',
                'telephone' => '+221 77 123 45 67',
                'login' => 'nadege.diop',
                'password' => 'password123'
            ],
            [
                'nom' => 'Sall',
                'prenom' => 'Amadou',
                'adresse' => 'Plateau, Dakar',
                'telephone' => '+221 76 234 56 78',
                'login' => 'amadou.sall',
                'password' => 'password123'
            ],
            [
                'nom' => 'Gueye',
                'prenom' => 'Fatou',
                'adresse' => 'Mermoz, Dakar',
                'telephone' => '+221 78 345 67 89',
                'login' => 'fatou.gueye',
                'password' => 'password123'
            ],
            [
                'nom' => 'Kane',
                'prenom' => 'Moussa',
                'adresse' => 'Ouakam, Dakar',
                'telephone' => '+221 77 456 78 90',
                'login' => 'moussa.kane',
                'password' => 'password123'
            ],
            [
                'nom' => 'Ndiaye',
                'prenom' => 'Aïssatou',
                'adresse' => 'Sacré-Coeur, Dakar',
                'telephone' => '+221 76 567 89 01',
                'login' => 'aissatou.ndiaye',
                'password' => 'password123'
            ],
            [
                'nom' => 'Fall',
                'prenom' => 'Ibrahima',
                'adresse' => 'Grand Yoff, Dakar',
                'telephone' => '+221 78 678 90 12',
                'login' => 'ibrahima.fall',
                'password' => 'password123'
            ],
            [
                'nom' => 'Sy',
                'prenom' => 'Mariama',
                'adresse' => 'Almadies, Dakar',
                'telephone' => '+221 77 789 01 23',
                'login' => 'mariama.sy',
                'password' => 'password123'
            ],
            [
                'nom' => 'Diallo',
                'prenom' => 'Mamadou',
                'adresse' => 'Fann, Dakar',
                'telephone' => '+221 76 890 12 34',
                'login' => 'mamadou.diallo',
                'password' => 'password123'
            ],
            [
                'nom' => 'Mbaye',
                'prenom' => 'Khady',
                'adresse' => 'Point E, Dakar',
                'telephone' => '+221 78 901 23 45',
                'login' => 'khady.mbaye',
                'password' => 'password123'
            ],
            [
                'nom' => 'Sarr',
                'prenom' => 'Cheikh',
                'adresse' => 'HLM, Dakar',
                'telephone' => '+221 77 012 34 56',
                'login' => 'cheikh.sarr',
                'password' => 'password123'
            ]
        ];

        foreach ($patients as $index => $patientData) {
            $patient = new Patient();
            $patient->setNom($patientData['nom'])
                    ->setPrenom($patientData['prenom'])
                    ->setAdresse($patientData['adresse'])
                    ->setTelephone($patientData['telephone'])
                    ->setLogin($patientData['login'])
                    ->setPassword(password_hash($patientData['password'], PASSWORD_BCRYPT));

            $manager->persist($patient);

            $this->addReference('patient_' . $index, $patient);
        }

        $manager->flush();

        echo "✅ " . count($patients) . " patients créés avec succès !\n";
    }
}