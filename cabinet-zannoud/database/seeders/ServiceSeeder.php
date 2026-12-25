<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'slug' => 'consultation-urologique',
                'title_fr' => 'Consultation Urologique',
                'title_ar' => 'استشارة أمراض المسالك البولية',
                'description_fr' => 'Bilan complet et écoute attentive pour diagnostiquer et traiter les troubles urologiques de l’homme, de la femme et de l’enfant.',
                'description_ar' => 'فحص شامل واستماع جيد لتشخيص وعلاج اضطرابات المسالك البولية عند الرجال والنساء والأطفال.',
                'icon' => 'stethoscope',
                'sort_order' => 1,
            ],
            [
                'slug' => 'calculs-renaux-lithotritie',
                'title_fr' => 'Calculs Rénaux / Lithotritie',
                'title_ar' => 'حصى الكلى / تفتيت الحصى',
                'description_fr' => 'Diagnostic précis des calculs urinaires et prise en charge adaptée, y compris la lithotritie extracorporelle.',
                'description_ar' => 'تشخيص دقيق لحصى المسالك البولية وعلاج مناسب، بما في ذلك تفتيت الحصى بالصدمات.',
                'icon' => 'kidney',
                'sort_order' => 2,
            ],
            [
                'slug' => 'pathologies-prostate-hbp',
                'title_fr' => 'Pathologies de la Prostate (HBP)',
                'title_ar' => 'أمراض البروستات (تضخم البروستات)',
                'description_fr' => 'Dépistage, surveillance et traitement de l’hypertrophie bénigne de la prostate et des autres pathologies prostatiques.',
                'description_ar' => 'الكشف والمتابعة وعلاج تضخم البروستات الحميد وغيرها من أمراض البروستات.',
                'icon' => 'shield',
                'sort_order' => 3,
            ],
            [
                'slug' => 'infections-urinaires',
                'title_fr' => 'Infections Urinaires',
                'title_ar' => 'التهابات المسالك البولية',
                'description_fr' => 'Diagnostic et traitement des cystites, urétrites et infections récidivantes pour retrouver un confort durable.',
                'description_ar' => 'تشخيص وعلاج التهاب المثانة والإحليل والالتهابات المتكررة لاستعادة الراحة بشكل دائم.',
                'icon' => 'droplet',
                'sort_order' => 4,
            ],
            [
                'slug' => 'echographie-urologique',
                'title_fr' => 'Échographie Urologique',
                'title_ar' => 'الفحص بالصدى للمسالك البولية',
                'description_fr' => 'Exploration échographique des reins, de la vessie et de la prostate pour un diagnostic rapide et fiable.',
                'description_ar' => 'فحص بالصدى للكلى والمثانة والبروستات لتشخيص سريع وموثوق.',
                'icon' => 'scan',
                'sort_order' => 5,
            ],
            [
                'slug' => 'chirurgie-urologique',
                'title_fr' => 'Chirurgie Urologique',
                'title_ar' => 'جراحة المسالك البولية',
                'description_fr' => 'Prise en charge chirurgicale des pathologies urologiques avec un suivi post-opératoire personnalisé.',
                'description_ar' => 'العلاج الجراحي لأمراض المسالك البولية مع متابعة شخصية بعد العملية.',
                'icon' => 'activity',
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                $service + ['is_active' => true],
            );
        }
    }
}
