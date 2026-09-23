<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            ['code' => 'Q001', 'question' => 'Saya tertarik mempelajari cara kerja komputer, teknologi, dan perangkat digital.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 1],
            ['code' => 'Q002', 'question' => 'Saya senang memecahkan masalah yang membutuhkan logika dan pemikiran sistematis.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 2],
            ['code' => 'Q003', 'question' => 'Saya tertarik mempelajari matematika dan konsep perhitungan.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 3],
            ['code' => 'Q004', 'question' => 'Saya tertarik mempelajari bagaimana tubuh manusia bekerja dan menjaga kesehatan.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 4],
            ['code' => 'Q005', 'question' => 'Saya senang mempelajari ilmu pengetahuan alam seperti biologi, fisika, atau kimia.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 5],
            ['code' => 'Q006', 'question' => 'Saya tertarik mempelajari kegiatan ekonomi, bisnis, dan kewirausahaan.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 6],
            ['code' => 'Q007', 'question' => 'Saya tertarik memahami cara kerja pasar dan pengelolaan keuangan.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 7],
            ['code' => 'Q008', 'question' => 'Saya tertarik mempelajari masyarakat, perilaku manusia, dan hubungan sosial.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 8],
            ['code' => 'Q009', 'question' => 'Saya senang mempelajari komunikasi, media, dan cara menyampaikan informasi kepada orang lain.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 9],
            ['code' => 'Q010', 'question' => 'Saya tertarik mempelajari sejarah, budaya, dan perkembangan masyarakat.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 10],
            ['code' => 'Q011', 'question' => 'Saya tertarik pada kegiatan yang berhubungan dengan desain, seni, dan kreativitas visual.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 11],
            ['code' => 'Q012', 'question' => 'Saya tertarik mempelajari bahasa dan cara menggunakan bahasa untuk berkomunikasi.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 12],
            ['code' => 'Q013', 'question' => 'Saya tertarik pada kegiatan yang membutuhkan kemampuan menganalisis informasi dan data.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 13],
            ['code' => 'Q014', 'question' => 'Saya tertarik mempelajari lingkungan, bumi, dan fenomena alam.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 14],
            ['code' => 'Q015', 'question' => 'Saya tertarik mempelajari cara membuat atau mengembangkan suatu produk atau teknologi.', 'category' => 'Minat', 'indicator' => 'Minat', 'order' => 15],
            ['code' => 'Q016', 'question' => 'Saya mampu memahami pola dan hubungan angka dengan cukup cepat.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 16],
            ['code' => 'Q017', 'question' => 'Saya mampu memecahkan masalah secara logis dan sistematis.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 17],
            ['code' => 'Q018', 'question' => 'Saya mudah memahami konsep atau materi yang berhubungan dengan ilmu pengetahuan.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 18],
            ['code' => 'Q019', 'question' => 'Saya mampu mengingat informasi dan detail dengan baik.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 19],
            ['code' => 'Q020', 'question' => 'Saya mampu bekerja dengan angka dan melakukan perhitungan dengan teliti.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 20],
            ['code' => 'Q021', 'question' => 'Saya mampu mengorganisasi pekerjaan dan menyelesaikan tugas secara terstruktur.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 21],
            ['code' => 'Q022', 'question' => 'Saya mampu menjelaskan suatu informasi kepada orang lain dengan jelas.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 22],
            ['code' => 'Q023', 'question' => 'Saya mampu bekerja sama dan berkomunikasi dengan orang lain.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 23],
            ['code' => 'Q024', 'question' => 'Saya mampu memahami perasaan atau sudut pandang orang lain.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 24],
            ['code' => 'Q025', 'question' => 'Saya mampu menemukan ide baru ketika mengerjakan suatu tugas.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 25],
            ['code' => 'Q026', 'question' => 'Saya mampu membuat gambar, desain, atau karya visual dengan baik.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 26],
            ['code' => 'Q027', 'question' => 'Saya mampu menulis atau menyusun kalimat dengan baik.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 27],
            ['code' => 'Q028', 'question' => 'Saya mampu menganalisis suatu masalah sebelum menentukan keputusan.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 28],
            ['code' => 'Q029', 'question' => 'Saya mampu mengamati lingkungan dan menemukan perbedaan atau pola tertentu.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 29],
            ['code' => 'Q030', 'question' => 'Saya mampu mempelajari penggunaan teknologi atau aplikasi baru dengan relatif cepat.', 'category' => 'Bakat', 'indicator' => 'Bakat', 'order' => 30],
        ];

        foreach ($questions as $q) {
            Question::updateOrCreate(
                ['code' => $q['code']],
                [
                    'question' => $q['question'],
                    'category' => $q['category'],
                    'indicator' => $q['indicator'],
                    'order' => $q['order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
