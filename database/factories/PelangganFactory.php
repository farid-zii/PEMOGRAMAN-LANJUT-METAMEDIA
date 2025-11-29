<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PelangganFactory extends Factory
{
    public function definition()
    {
        $tanggal = $this->faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d');
        $today   = date('Ymd');

        $number = str_pad($this->faker->numberBetween(1, 99999), 5, '0', STR_PAD_LEFT);

        return [
            'id_pel'     => 'PEL-' . $today . '-' . $number,
            'nama'       => $this->faker->name(),
            'tgl_daftar' => $tanggal,
            'alamat'     => $this->faker->address(),
            'jenis'      => $this->faker->randomElement(['Rumah', 'Bisnis', 'Industri']),
            'daya'       => $this->faker->randomElement([900, 1300, 2200, 3500, 4400, 6600]),
        ];
    }
}
