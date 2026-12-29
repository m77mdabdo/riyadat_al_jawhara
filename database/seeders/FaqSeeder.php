<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question_ar' => 'ما هي المدة اللازمة لتكسية واجهة بالحجر الطبيعي في مشروع سكني؟',
                'question_en' => 'How long does it take to clad a residential facade in natural stone?',
                'answer_ar' => 'تختلف المدة حسب مساحة المشروع، وعادة تتراوح بين أسبوع إلى ثلاثة أسابيع للمشاريع السكنية المتوسطة.',
                'answer_en' => 'The duration varies depending on the project size, typically ranging from one to three weeks for medium-sized residential projects.',
                'order' => 1,
            ],
            [
                'question_ar' => 'هل تقدمون خدمة المعاينة والتصميم المجاني؟',
                'question_en' => 'Do you offer free site inspection and design consultation?',
                'answer_ar' => 'نعم، نوفر معاينة ميدانية واستشارة تصميم أولية مجانية لجميع طلبات عروض الأسعار.',
                'answer_en' => 'Yes, we provide a free on-site inspection and initial design consultation for all quote requests.',
                'order' => 2,
            ],
            [
                'question_ar' => 'هل يمكنكم توريد أحجار مستوردة حسب الطلب؟',
                'question_en' => 'Can you supply imported stone on request?',
                'answer_ar' => 'نعتمد على الحجر الطبيعي السعودي من مناطق مثل الرياض والقصيم والمدينة المنورة، ونوفر النوع المناسب حسب احتياج المشروع.',
                'answer_en' => 'We work with Saudi natural stone from regions such as Riyadh, Qassim and Madinah, and source the right type for each project.',
                'order' => 3,
            ],
            [
                'question_ar' => 'ما هي مناطق التغطية لخدماتكم؟',
                'question_en' => 'Which areas do your services cover?',
                'answer_ar' => 'نغطي جميع مناطق المملكة العربية السعودية، مع تركيز رئيسي على الرياض وجدة والدمام.',
                'answer_en' => 'We cover all regions of Saudi Arabia, with a primary focus on Riyadh, Jeddah, and Dammam.',
                'order' => 4,
            ],
            [
                'question_ar' => 'هل يوجد ضمان على أعمال التركيب؟',
                'question_en' => 'Is there a warranty on installation work?',
                'answer_ar' => 'نعم، نقدم ضمانًا على جودة التركيب يصل إلى سنتين حسب نوع المشروع.',
                'answer_en' => 'Yes, we provide an installation quality warranty of up to two years depending on the project type.',
                'order' => 5,
            ],
            [
                'question_ar' => 'كيف يتم تحديد سعر المشروع؟',
                'question_en' => 'How is the price of a project determined?',
                'answer_ar' => 'يعتمد السعر على نوع الحجر المختار ومساحة المشروع ومدى تعقيد التركيب. نقدم عرض سعر مفصل ومجاني بعد المعاينة قبل البدء في أي عمل.',
                'answer_en' => 'Pricing depends on the stone type selected, the project area, and the complexity of installation. We provide a detailed, free quote after the site inspection before any work begins.',
                'order' => 6,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question_en' => $faq['question_en']], $faq + ['is_active' => true]);
        }
    }
}
