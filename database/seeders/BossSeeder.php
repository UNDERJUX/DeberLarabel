<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Boss;

/**
 * BossSeeder
 * 
 * Rellena la tabla de jefes con 10 iconos de Dark Souls para propósitos de demostración.
 * Ejecutar: php artisan db:seed --class=BossSeeder
 */
class BossSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bosses = [
            [
                'name' => 'Manus, Padre del Abismo',
                'description' => 'El último y el más peligroso jefe del DLC "Artorias of the Abyss". Es una humanoid de comportamiento erratico y ataques devastadores.',
                'enemy_type' => 'Humanoid',
                'health_points' => 3000,
                'difficulty' => 'Very Hard',
                'location' => 'Abismo Negro',
                'soul_reward' => 60000,
                'weakness' => 'Magia,Línea de vista',
                'image_url' => 'https://i.pinimg.com/originals/d6/0c/ff/d60cff3f7e4a36f1b84b74d9c5a08f0e.png'
            ],
            [
                'name' => 'Ornstein y Smough',
                'description' => 'Dos jefes que luchan juntos en el trono del reino. Ornstein es rápido y usa lanza, mientras que Smough es más lento pero poderoso.',
                'enemy_type' => 'Humanoid/Beast',
                'health_points' => 2600,
                'difficulty' => 'Very Hard',
                'location' => 'Castillo Anor Londo',
                'soul_reward' => 50000,
                'weakness' => 'Fuego (Smough), Lightning (Ornstein)',
                'image_url' => NULL
            ],
            [
                'name' => 'Artorias el Caminante del Abismo',
                'description' => 'Un caballero legendario corrompido por el abismo. Usa una espada grande y es muy ágil y disciplinado en combate.',
                'enemy_type' => 'Humanoid',
                'health_points' => 3000,
                'difficulty' => 'Hard',
                'location' => 'Ciudadela del Abyss',
                'soul_reward' => 40000,
                'weakness' => 'Rayo, Mágica',
                'image_url' => NULL
            ],
            [
                'name' => 'Gwyn, Señor de las Cenizas',
                'description' => 'El último jefe de Dark Souls. Es un ser humano antiguo que conecta directamente con el fuego eterno.',
                'enemy_type' => 'Humanoid',
                'health_points' => 1500,
                'difficulty' => 'Hard',
                'location' => 'Cinemática Final',
                'soul_reward' => 70000,
                'weakness' => 'Oscuridad',
                'image_url' => NULL
            ],
            [
                'name' => 'Campana Gárgola',
                'description' => 'Dos gárgolas de piedra que luchan juntas en el campanario. Son rápidas y pueden volar para atacar desde el aire.',
                'enemy_type' => 'Beast',
                'health_points' => 1900,
                'difficulty' => 'Medium',
                'location' => 'Campanario',
                'soul_reward' => 20000,
                'weakness' => 'Fuego',
                'image_url' => NULL
            ],
            [
                'name' => 'Capra Demonio',
                'description' => 'Un demonio capra que lucha en una arena muy cerrada. Es rápido pero predecible en sus patrones de ataque.',
                'enemy_type' => 'Beast',
                'health_points' => 1400,
                'difficulty' => 'Medium',
                'location' => 'Capilla de la Iglesia',
                'soul_reward' => 8000,
                'weakness' => 'Fuego, Oscuridad',
                'image_url' => NULL
            ],
            [
                'name' => 'Dragón Rojo de Cuatro Colas',
                'description' => 'Un dragón antiguo que custodia el Duomo Sellado. Es vulnerable al ataque de rayo en la cabeza.',
                'enemy_type' => 'Dragon',
                'health_points' => 4500,
                'difficulty' => 'Hard',
                'location' => 'Duomo Sellado',
                'soul_reward' => 80000,
                'weakness' => 'Rayo, Oscuridad',
                'image_url' => NULL
            ],
            [
                'name' => 'Nito de la Sepultura',
                'description' => 'Un antiguo dios de la muerte que controla los esqueletos. Lucha en una sala subterránea llena de huesos.',
                'enemy_type' => 'Humanoid',
                'health_points' => 2500,
                'difficulty' => 'Hard',
                'location' => 'Tumba de los Gigantes',
                'soul_reward' => 45000,
                'weakness' => 'Fuego divino, Oro',
                'image_url' => NULL
            ],
            [
                'name' => 'Sif, La Bestia Gris',
                'description' => 'Un lobo gigante que protege la tumba de Artorias. A pesar de su tamaño, es elegante y ágil en combate.',
                'enemy_type' => 'Beast',
                'health_points' => 1500,
                'difficulty' => 'Medium',
                'location' => 'Bosque Oscuro',
                'soul_reward' => 22000,
                'weakness' => 'Rayo, Fuego',
                'image_url' => NULL
            ],
            [
                'name' => 'Alcaide Smough',
                'description' => 'Un hombre obeso que usa un martillo de mazo. Es lento pero extremadamente poderoso con cada golpe.',
                'enemy_type' => 'Humanoid',
                'health_points' => 2000,
                'difficulty' => 'Hard',
                'location' => 'Castillo Anor Londo',
                'soul_reward' => 35000,
                'weakness' => 'Fuego divino',
                'image_url' => NULL
            ]
        ];

        foreach ($bosses as $boss) {
            Boss::create($boss);
        }
    }
}
