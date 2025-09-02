<?php

namespace Database\Factories;

use App\Models\CommandeReglement;
use App\Models\Command;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CommandeReglement>
 */
class CommandeReglementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = CommandeReglement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['cheque', 'espece', 'transfert_banquaire']);
        
        $data = [
            'commande_id' => Command::factory(),
            'montant' => $this->faker->randomFloat(2, 100, 10000),
            'type' => $type,
            'notes' => $this->faker->optional()->sentence(),
            'date_reglement' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];

        // Add cheque number only for cheque type
        if ($type === 'cheque') {
            $data['numero_cheque'] = $this->faker->numerify('CHQ-#####');
        }

        // Randomly add document (30% chance)
        if ($this->faker->boolean(30)) {
            $data['document_path'] = 'reglements/' . $this->faker->uuid() . '.pdf';
            $data['document_name'] = $this->faker->randomElement([
                'facture.pdf',
                'recu.pdf',
                'justificatif.pdf',
                'bon_livraison.pdf'
            ]);
        }

        return $data;
    }

    /**
     * Indicate that the reglement is a cheque.
     */
    public function cheque(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'cheque',
            'numero_cheque' => $this->faker->numerify('CHQ-#####'),
        ]);
    }

    /**
     * Indicate that the reglement is in cash.
     */
    public function espece(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'espece',
            'numero_cheque' => null,
        ]);
    }

    /**
     * Indicate that the reglement is a bank transfer.
     */
    public function transfertBanquaire(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'transfert_banquaire',
            'numero_cheque' => null,
        ]);
    }

    /**
     * Indicate that the reglement has a document.
     */
    public function withDocument(): static
    {
        return $this->state(fn (array $attributes) => [
            'document_path' => 'reglements/' . $this->faker->uuid() . '.pdf',
            'document_name' => $this->faker->randomElement([
                'facture.pdf',
                'recu.pdf',
                'justificatif.pdf',
                'bon_livraison.pdf'
            ]),
        ]);
    }
}
