<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Article;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    $names = [
        'Audífonos Bluetooth', 'Teclado Mecánico', 'Mouse Gamer', 'Monitor LED 24"', 
        'Webcam HD', 'Power Bank 10000mAh', 'Laptop ASUS', 'Tablet Samsung', 
        'Smartwatch Xiaomi', 'Cargador USB-C', 'Memoria USB 64GB', 'Disco Duro Externo', 
        'Impresora Multifuncional', 'Altavoces Estéreo', 'Router Wi-Fi', 
        'Silla Gamer', 'Micrófono de Condensador', 'Cámara de Seguridad', 
        'Luz LED Ring', 'Base de Laptop'
    ];

    $name = $this->faker->randomElement($names);

    return [
        'user_id' => User::factory(), // Assuming a user with ID 1 exists
        'name' => $name . ' ' . $this->faker->word(),

        'description' => match($name) {
            'Audífonos Bluetooth' => 'Audífonos inalámbricos con cancelación de ruido y excelente calidad de sonido.',
            'Teclado Mecánico' => 'Teclado con retroiluminación RGB y switches duraderos para gaming o escritura.',
            'Mouse Gamer' => 'Ratón ergonómico con sensores de alta precisión y botones programables.',
            'Monitor LED 24"' => 'Pantalla LED de alta definición ideal para trabajo y entretenimiento.',
            'Webcam HD' => 'Cámara web con resolución 1080p ideal para videollamadas y streaming.',
            'Power Bank 10000mAh' => 'Batería externa compacta con carga rápida para dispositivos móviles.',
            'Laptop ASUS' => 'Laptop de alto rendimiento con procesador Intel Core y pantalla Full HD.',
            'Tablet Samsung' => 'Tableta ligera y rápida con Android y acceso a miles de apps.',
            'Smartwatch Xiaomi' => 'Reloj inteligente con monitor de ritmo cardíaco y resistencia al agua.',
            'Cargador USB-C' => 'Cargador rápido compatible con múltiples dispositivos USB tipo C.',
            'Memoria USB 64GB' => 'Almacenamiento portátil rápido y confiable con conexión USB 3.0.',
            'Disco Duro Externo' => 'Disco duro portátil para respaldos con conexión USB 3.1.',
            'Impresora Multifuncional' => 'Impresora con escáner y fotocopiadora integrada, ideal para oficinas.',
            'Altavoces Estéreo' => 'Par de bocinas con sonido envolvente para PC o dispositivos móviles.',
            'Router Wi-Fi' => 'Router de alta velocidad con doble banda y gran alcance.',
            'Silla Gamer' => 'Silla ergonómica ajustable para largas sesiones de juego.',
            'Micrófono de Condensador' => 'Micrófono profesional para grabación y streaming con calidad de estudio.',
            'Cámara de Seguridad' => 'Cámara IP con visión nocturna y detección de movimiento.',
            'Luz LED Ring' => 'Aro de luz con intensidad ajustable ideal para creadores de contenido.',
            'Base de Laptop' => 'Soporte ergonómico con ventilación activa para laptops de 13 a 17 pulgadas.',
            default => $this->faker->sentence(12),
        },

        'price' => $this->faker->randomFloat(2, 150, 2000),

        'status'=> true,
    ];
}



}
