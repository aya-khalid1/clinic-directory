<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Doctor::class;

    /**
     * Define the model's default state using Faker.
     * Generates valid fictional doctor records across Amman, Zarqa, and Irbid.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $specialties = [
            'Dentistry',
            'Pediatrics',
            'Ophthalmology',
            'Internal Medicine',
            'Cardiology',
            'Dermatology',
            'Obstetrics & Gynecology',
            'Orthopedics',
            'ENT',
            'Neurology',
            'Clinical Nutrition',
        ];

        $cities = ['Amman', 'Zarqa', 'Irbid'];

        $clinics = [
            'Royal Dental Care',
            'Bright Smile Center',
            'Al-Yasmin Pediatric Center',
            'Vision Eye & Laser Center',
            'Al-Shifa Internal Clinic',
            'Al-Hayat Medical Center',
            'Al-Noor Specialized Clinics',
            'Al-Qimma Orthopedics',
            'Al-Amal Women Clinic',
            'DermaGlow Skin Clinic',
        ];

        $daysOptions = [
            'Sun - Thu',
            'Sat - Wed',
            'Sun, Tue, Thu',
            'Mon, Wed, Thu',
            'Sat, Mon, Wed',
        ];

        $hoursOptions = [
            '09:00 AM - 03:00 PM',
            '10:00 AM - 04:00 PM',
            '08:30 AM - 02:30 PM',
            '11:00 AM - 06:00 PM',
            '01:00 PM - 07:30 PM',
        ];

        return [
            'name'             => 'Dr. ' . $this->faker->firstName() . ' ' . $this->faker->lastName(),
            'specialty'        => $this->faker->randomElement($specialties),
            'clinic_name'      => $this->faker->randomElement($clinics),
            'city'             => $this->faker->randomElement($cities),
            'phone'            => '07' . $this->faker->randomElement(['7', '8', '9']) . $this->faker->unique()->numerify('#######'),
            'working_days'     => $this->faker->randomElement($daysOptions),
            'working_hours'    => $this->faker->randomElement($hoursOptions),
            'experience_years' => $this->faker->numberBetween(3, 20),
            'consultation_fee' => $this->faker->randomElement([15.00, 20.00, 25.00, 30.00, 35.00]),
            'is_available'     => $this->faker->boolean(80), // 80% available, 20% limited slots
            'bio'              => $this->faker->sentence(14),
        ];
    }
}