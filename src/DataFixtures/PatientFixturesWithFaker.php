<?php
// src/DataFixtures/PatientFixturesWithFaker.php

namespace App\DataFixtures;

use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Faker\Generator;

class PatientFixturesWithFaker extends Fixture
{
    private Generator $faker;

    public function __construct()
    {
        $this->faker = Factory::create('fr_FR'); // Locale française
    }

    public function load(ObjectManager $manager): void
    {
        // Noms sénégalais courants
        $nomsSenegalais = [
            'Diop', 'Ndiaye', 'Sall', 'Fall', 'Gueye', 'Sy', 'Sarr', 
            'Kane', 'Diallo', 'Mbaye', 'Ba', 'Faye', 'Thiam', 'Diouf',
            'Cisse', 'Seck', 'Wade', 'Ndoye', 'Niang', 'Dione'
        ];

        $prenomsSenegalais = [
            'Hommes' => ['Amadou', 'Moussa', 'Ibrahima', 'Mamadou', 'Cheikh', 
                         'Ousmane', 'Abdoulaye', 'Modou', 'Saliou', 'Babacar'],
            'Femmes' => ['Fatou', 'Aïssatou', 'Mariama', 'Khady', 'Ndèye', 
                         'Astou', 'Rama', 'Coumba', 'Awa', 'Mame']
        ];

        $quartiersLiberteVille = [
            'Liberté 6', 'Plateau', 'Mermoz', 'Ouakam', 'Sacré-Coeur',
            'Grand Yoff', 'Almadies', 'Fann', 'Point E', 'HLM',
            'Parcelles Assainies', 'Médina', 'Yoff', 'Ngor', 'Sicap'
        ];

        // Créer 20 patients aléatoires
        for ($i = 0; $i < 20; $i++) {
            $patient = new Patient();
            
            // Choisir aléatoirement le genre
            $isHomme = $this->faker->boolean();
            $prenom = $isHomme 
                ? $prenomsSenegalais['Hommes'][array_rand($prenomsSenegalais['Hommes'])]
                : $prenomsSenegalais['Femmes'][array_rand($prenomsSenegalais['Femmes'])];
            
            $nom = $nomsSenegalais[array_rand($nomsSenegalais)];
            $quartier = $quartiersLiberteVille[array_rand($quartiersLiberteVille)];
            
            // Générer un numéro de téléphone sénégalais
            $indicatifs = ['77', '76', '78', '70'];
            $indicatif = $indicatifs[array_rand($indicatifs)];
            $telephone = '+221 ' . $indicatif . ' ' . 
                         $this->faker->numberBetween(100, 999) . ' ' .
                         $this->faker->numberBetween(10, 99) . ' ' .
                         $this->faker->numberBetween(10, 99);
            
            // Créer un login basé sur le prénom et le nom
            $login = strtolower($prenom . '.' . $nom . $i);
            $login = $this->removeAccents($login);
            
            $patient->setNom($nom)
                    ->setPrenom($prenom)
                    ->setAdresse($quartier . ', Dakar')
                    ->setTelephone($telephone)
                    ->setLogin($login)
                    ->setPassword(password_hash('password123', PASSWORD_BCRYPT));

            $manager->persist($patient);

            // Créer une référence pour utiliser dans RDVFixtures
            $this->addReference('patient_' . $i, $patient);
        }

        $manager->flush();

        echo "✅ 20 patients générés avec Faker !\n";
    }

    /**
     * Fonction pour retirer les accents
     */
    private function removeAccents(string $string): string
    {
        $unwanted_array = [
            'Š'=>'S', 'š'=>'s', 'Ž'=>'Z', 'ž'=>'z', 'À'=>'A', 'Á'=>'A', 'Â'=>'A', 
            'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E',
            'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 
            'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O', 'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U',
            'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss', 'à'=>'a', 
            'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c',
            'è'=>'e', 'é'=>'e', 'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i',
            'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o',
            'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ý'=>'y', 'þ'=>'b',
            'ÿ'=>'y', 'ě'=>'e', 'è'=>'e'
        ];
        
        return strtr($string, $unwanted_array);
    }
}