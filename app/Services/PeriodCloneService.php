<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\Indicator;
use App\Models\Standard;
use Illuminate\Support\Facades\DB;

class PeriodCloneService
{
    public function cloneStandards(AcademicPeriod $source, AcademicPeriod $target): array
    {
        $standardsCreated = 0;
        $indicatorsCreated = 0;

        DB::transaction(function () use ($source, $target, &$standardsCreated, &$indicatorsCreated) {
            $sourceStandards = Standard::with(['indicators.units'])
                ->where('academic_period_id', $source->id)
                ->get();

            foreach ($sourceStandards as $srcStandard) {
                $exists = Standard::where('academic_period_id', $target->id)
                    ->where('code', $srcStandard->code)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $newStandard = Standard::create([
                    'academic_period_id' => $target->id,
                    'category_id' => $srcStandard->category_id,
                    'code' => $srcStandard->code,
                    'name' => $srcStandard->name,
                    'description' => $srcStandard->description,
                    'source_standard_id' => $srcStandard->id,
                ]);
                $standardsCreated++;

                foreach ($srcStandard->indicators as $srcIndicator) {
                    $newIndicator = Indicator::create([
                        'standard_id' => $newStandard->id,
                        'code' => $srcIndicator->code,
                        'statement' => $srcIndicator->statement,
                        'indicator_text' => $srcIndicator->indicator_text,
                        'target_value' => $srcIndicator->target_value,
                        'unit_measure' => $srcIndicator->unit_measure,
                        'measurement_type' => $srcIndicator->measurement_type,
                        'weight' => $srcIndicator->weight,
                        'unit_scope' => $srcIndicator->unit_scope,
                        'source_indicator_id' => $srcIndicator->id,
                    ]);

                    if ($srcIndicator->unit_scope === 'specific' && $srcIndicator->units->isNotEmpty()) {
                        $newIndicator->units()->sync($srcIndicator->units->pluck('id')->all());
                    }

                    $indicatorsCreated++;
                }
            }

            ActivityLogger::log('period.standards_cloned', $target, [
                'source_period_id' => $source->id,
                'standards_created' => $standardsCreated,
                'indicators_created' => $indicatorsCreated,
            ]);
        });

        return [
            'standards' => $standardsCreated,
            'indicators' => $indicatorsCreated,
        ];
    }
}
