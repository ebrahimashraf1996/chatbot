<?php

namespace Database\Seeders;

use App\Enums\Flow\FlowStatusEnum;
use App\Enums\ServiceNumber\ServiceNumberStatusEnum;
use App\Models\Flow;
use App\Models\ServiceNumber;
use Illuminate\Database\Seeder;

class ServiceNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if flow exists, otherwise create a default one
        $flow = Flow::where('status', FlowStatusEnum::Active)->first();

        if (!$flow) {
            $flow = Flow::create([
                'name' => 'Default Welcome Flow',
                'description' => 'Default automated conversation flow',
                'status' => FlowStatusEnum::Active,
            ]);
        }

        // Create service number
        ServiceNumber::updateOrCreate(
            ['phone_number' => '201149495639'],
            [
                'flow_id' => $flow->id,
                'name' => 'Main WhatsApp Service Number',
                'in' => '00:00:00',  // Available 24/7
                'out' => '23:59:59',
                'status' => ServiceNumberStatusEnum::Active,
            ]
        );

        $this->command->info('✅ Service Number created: 201149495639');
    }
}
