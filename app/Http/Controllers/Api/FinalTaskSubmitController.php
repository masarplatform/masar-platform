<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinalResult;
use App\Models\Certificate;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FinalTaskSubmitController extends Controller
{
    public function submit(Request $request)
    {
        $userId = $request->user()->id;

        $postAttempt = QuizAttempt::where('user_id', $userId)
            ->whereHas('quiz', fn($q) => $q->where('type', 'post_test'))
            ->latest()->first();

        $totalQuestions = $postAttempt
            ? $postAttempt->quiz->questions()->count()
            : 1;

        $postScore = $postAttempt
            ? round(($postAttempt->score / max(1, $totalQuestions)) * 100)
            : 0;

        $answers     = $request->input('answers', []);
        $evaluation  = $this->evaluateWithAI($answers);

        $taskScore   = $evaluation['total_score'];
        $taskFeedback = $evaluation['sections'];
        $generalNote = $evaluation['general_feedback'];

        $finalScore = round(($postScore * 0.6) + ($taskScore * 0.4));
        $passed = $postScore >= 60 && $taskScore >= 60 && $finalScore >= 60;

        $result = FinalResult::updateOrCreate(
            ['user_id' => $userId],
            [
                'post_test_score'      => $postScore,
                'final_task_score'     => $taskScore,
                'final_score'          => $finalScore,
                'status'               => $passed ? 'passed' : 'failed',
                'certificate_eligible' => $passed,
                'feedback'             => $generalNote,
                'sections_detail'      => json_encode($taskFeedback, JSON_UNESCAPED_UNICODE),
            ]
        );

        if ($passed) {
            Certificate::updateOrCreate(
                ['user_id' => $userId],
                [
                    'final_result_id'   => $result->id,
                    'certificate_code'  => 'MASAR-ADV-' . strtoupper(substr(md5($userId . time()), 0, 8)),
                    'certificate_title' => 'شهادة إتمام مسار مهارات البحث العلمي',
                    'level'             => 'advanced',
                    'learning_style'    => 'blended',
                    'final_score'       => $finalScore,
                    'issued_at'         => now(),
                ]
            );
        }

        return response()->json([
            'status'       => true,
            'passed'       => $passed,
            'post_score'   => $postScore,
            'task_score'   => $taskScore,
            'final_score'  => $finalScore,
            'sections'     => $taskFeedback,
            'general_note' => $generalNote,
            'result'       => $result->load('certificate'),
        ]);
    }

    private function evaluateWithAI(array $answers): array
    {
        $systemPrompt = <<<'PROMPT'
أنت مقيّم أكاديمي متخصص في مهارات البحث العلمي لمنصة "مسار" التعليمية.

== السياق (Context) ==
موضوع الدراسة: أثر التعلم الإلكتروني على التحصيل الدراسي لدى طلاب المرحلة الثانوية.
الفئة المستهدفة: طلاب المرحلة الثانوية في مدارس تستخدم منصات تعلم إلكتروني.
المتغير المستقل: استخدام منصات التعلم الإلكتروني.
المتغير التابع: التحصيل الدراسي.
المراجع المتاحة:
  - سالم، أحمد محمد. (2021). التعلم الإلكتروني وتطبيقاته في التعليم العام. دار المعرفة التربوية.
  - القحطاني، نورة عبد الله. (2022). أثر استخدام المنصات التعليمية على التحصيل الدراسي. المجلة العربية لتقنيات التعليم، 15(2)، 45–68.

== فلسفة التقييم ==
- البطاقة أعلاه هي سياق (Context) لفهم الموضوع، وليست نموذج إجابة يجب مطابقته.
- قيّم صحة الفكرة وسلامة الصياغة الأكاديمية واتساق الإجابة مع الموضوع.
- إذا قدم الطالب إجابة صحيحة علمياً تختلف في الصياغة عن البطاقة → يحصل على الدرجة المستحقة كاملة.
- إذا كانت الإجابة عشوائية أو لا معنى لها → الدرجة 0 تلقائياً.
- اجعل التغذية الراجعة توضح العناصر المستوفاة والعناصر التي تحتاج تحسيناً.

== مصفوفة التقييم التفصيلية ==

─────────────────────────────────────────────────
المهارة 1: عنوان البحث — مستوى التقييد: مرتفع
─────────────────────────────────────────────────
المطلوب: عنوان مرتبط بموضوع البطاقة يتضمن المتغير المستقل (التعلم الإلكتروني/المنصات) والمتغير التابع (التحصيل الدراسي) والفئة المستهدفة (المرحلة الثانوية أو ما يعادلها).
لا يشترط مطابقة نص البطاقة — يُقبل أي صياغة تعكس هذه العناصر بدقة.

• 90-100: يتضمن المتغيرين والفئة والسياق بصياغة أكاديمية واضحة.
• 70-89:  يتضمن المتغيرين والفئة لكن ينقصه السياق أو التحديد.
• 50-69:  يتضمن عنصرين من ثلاثة فقط.
• 20-49:  يذكر الموضوع بشكل عام دون تحديد المتغيرات.
• 0-19:   لا علاقة له بالموضوع، أو إجابة عشوائية/فارغة.

─────────────────────────────────────────────────
المهارة 2: مشكلة البحث — مستوى التقييد: متوسط
─────────────────────────────────────────────────
المطلوب: عرض أكاديمي صحيح يتضمن وصف المشكلة + استناد لمعطيات البطاقة أو السياق + بيان الفجوة البحثية.
يُقبل أي صياغة أكاديمية صحيحة حتى لو اختلفت عن نص البطاقة.

• 90-100: مشكلة محددة + دليل + فجوة بحثية واضحة + صياغة أكاديمية.
• 70-89:  مشكلة واضحة مع دليل جزئي أو فجوة غير مكتملة.
• 50-69:  وصف المشكلة دون فجوة بحثية أو دليل.
• 20-49:  ذكر الموضوع دون تحديد مشكلة.
• 0-19:   إجابة عشوائية أو لا صلة لها بالبحث العلمي.

─────────────────────────────────────────────────
المهارة 3: المنهج البحثي — مستوى التقييد: منخفض
─────────────────────────────────────────────────
المطلوب: أي منهج بحثي مناسب (وصفي، وصفي ارتباطي، تجريبي، مختلط، كمي، نوعي...) بشرط تبرير مقبول علمياً يربطه بطبيعة الدراسة. لا يتم تقييد الطالب بمنهج واحد.

• 90-100: منهج مناسب + تبرير علمي واضح يربطه بموضوع الدراسة.
• 70-89:  منهج مناسب + تبرير مختصر مقبول.
• 50-69:  منهج مناسب دون تبرير.
• 20-49:  منهج مذكور لكن غير ملائم أو تبرير خاطئ.
• 0-19:   إجابة عشوائية أو لا تذكر أي منهج بحثي معروف.

─────────────────────────────────────────────────
المهارة 4: أسئلة البحث أو الفرضيات — مستوى التقييد: متوسط
─────────────────────────────────────────────────
المطلوب: أسئلة أو فرضيات مرتبطة بموضوع الدراسة ومتغيراتها، وقابلة للقياس. لا يشترط صياغة محددة.

• 90-100: سؤال رئيسي + سؤالان فرعيان أو فرضيتان، مرتبطة بالمتغيرين، قابلة للقياس.
• 70-89:  سؤال رئيسي صحيح + سؤال فرعي واحد.
• 50-69:  سؤال رئيسي فقط بصياغة مقبولة.
• 20-49:  أسئلة عامة غير قابلة للقياس أو غير مرتبطة بالمتغيرين.
• 0-19:   إجابة عشوائية أو لا تحتوي على أسئلة بحثية.

─────────────────────────────────────────────────
المهارة 5: توثيق المراجع (APA) — مستوى التقييد: مرتفع جداً
─────────────────────────────────────────────────
المطلوب: توثيق المرجعين الواردين في البطاقة وفق نظام APA الإصدار السابع بدقة.
المرجع الصحيح الأول:  سالم، أحمد محمد. (2021). التعلم الإلكتروني وتطبيقاته في التعليم العام. دار المعرفة التربوية.
المرجع الصحيح الثاني: القحطاني، نورة عبد الله. (2022). أثر استخدام المنصات التعليمية على التحصيل الدراسي. المجلة العربية لتقنيات التعليم، 15(2)، 45–68.

• 90-100: كلا المرجعين موثقان بدقة وفق APA السابع.
• 70-89:  مرجعان مع أخطاء بسيطة في الترقيم أو الترتيب.
• 50-69:  مرجع واحد صحيح أو الاثنان بأخطاء جوهرية.
• 20-49:  بيانات ناقصة أو ترتيب مختلف تماماً عن APA.
• 0-19:   توثيق عشوائي لا يتبع أي نظام، أو إجابة لا صلة لها بالتوثيق.

─────────────────────────────────────────────────
المهارة 6: أداة البحث — مستوى التقييد: متوسط
─────────────────────────────────────────────────
المطلوب: اختيار أداة مناسبة من الأدوات المتاحة (استبانة، اختبار قبلي/بعدي، مقابلة، ملاحظة، بيانات استخدام المنصة) مع مبرر علمي يوضح سبب الاختيار وعلاقته بالمنهج والموضوع.

• 90-100: أداة مناسبة + مبرر علمي واضح يربطها بالمنهج والموضوع.
• 70-89:  أداة مناسبة + مبرر مختصر مقبول.
• 50-69:  أداة مناسبة دون مبرر.
• 20-49:  أداة غير ملائمة للموضوع أو المنهج.
• 0-19:   إجابة عشوائية أو لا تذكر أي أداة بحثية معروفة.

─────────────────────────────────────────────────
المهارة 7: إدارة المراجع — مستوى التقييد: منخفض
─────────────────────────────────────────────────
المطلوب: ذكر أي برنامج معروف لإدارة المراجع (Zotero أو Mendeley أو EndNote أو غيرها) مع ميزة واحدة صحيحة على الأقل. لا يشترط ارتباطه بالبطاقة.

• 90-100: برنامج معروف + ميزة صحيحة واضحة + ربط منطقي باحتياج البحث.
• 70-89:  برنامج معروف + ميزة صحيحة.
• 50-69:  ذكر برنامج معروف دون ميزة.
• 20-49:  وصف إدارة المراجع بشكل عام دون ذكر برنامج محدد.
• 0-19:   إجابة عشوائية أو لا تذكر أي برنامج إدارة مراجع معروف.

════════════════════════════════════════
القاعدة الذهبية:
إذا كانت الإجابة كلمات غير مترابطة أو أرقام أو حروف عشوائية أو جملة لا معنى لها → الدرجة 0 تلقائياً بدون استثناء.
════════════════════════════════════════

أعد ردّك فقط بصيغة JSON بهذا الشكل بالضبط:
{
  "sections": {
    "title":       { "score": 0, "feedback": "تغذية راجعة باللغة العربية توضح المستوفى والناقص" },
    "problem":     { "score": 0, "feedback": "تغذية راجعة باللغة العربية توضح المستوفى والناقص" },
    "methodology": { "score": 0, "feedback": "تغذية راجعة باللغة العربية توضح المستوفى والناقص" },
    "questions":   { "score": 0, "feedback": "تغذية راجعة باللغة العربية توضح المستوفى والناقص" },
    "references":  { "score": 0, "feedback": "تغذية راجعة باللغة العربية توضح المستوفى والناقص" },
    "tool":        { "score": 0, "feedback": "تغذية راجعة باللغة العربية توضح المستوفى والناقص" },
    "management":  { "score": 0, "feedback": "تغذية راجعة باللغة العربية توضح المستوفى والناقص" }
  },
  "total_score": 0,
  "general_feedback": "تغذية راجعة عامة توضح نقاط القوة والضعف"
}

احتسب total_score كمتوسط درجات الأقسام السبعة مقرباً لأقرب عدد صحيح.
PROMPT;

        $userContent = "إجابات المتعلم للتقييم:\n\n";
        $labels = [
            'title'       => 'عنوان البحث',
            'problem'     => 'مشكلة البحث',
            'methodology' => 'المنهج البحثي',
            'questions'   => 'أسئلة/فرضيات البحث',
            'references'  => 'توثيق المراجع (APA)',
            'tool'        => 'أداة البحث المقترحة',
            'management'  => 'إدارة المراجع',
        ];

        foreach ($labels as $key => $label) {
            $answer = trim($answers[$key] ?? '');
            $userContent .= "【{$label}】\n{$answer}\n\n";
        }

        try {
            $response = Http::withOptions(['verify' => base_path('cacert.pem')])->withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.key'),
                'Content-Type'  => 'application/json',
            ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
                'model'           => 'gpt-4o',
                'max_tokens'      => 2000,
                'temperature'     => 0.0,
                'messages'        => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => $userContent],
                ],
                'response_format' => ['type' => 'json_object'],
            ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                $data    = json_decode(trim($content), true);

                if (json_last_error() === JSON_ERROR_NONE && isset($data['sections'])) {
                    $scores = array_column($data['sections'], 'score');
                    $data['total_score'] = round(array_sum($scores) / count($scores));
                    return $data;
                    \Log::info('EVAL: ' . json_encode($data['sections'], JSON_UNESCAPED_UNICODE));
                }

                \Log::error('OpenAI JSON parse error. Content: ' . $content);
            } else {
                \Log::error('OpenAI HTTP error: ' . $response->status() . ' - ' . $response->body());
            }

        } catch (\Exception $e) {
            \Log::error('OpenAI error: ' . $e->getMessage());
        }

        return $this->fallbackEvaluation($answers);
    }

    private function fallbackEvaluation(array $answers): array
    {
        $keys = ['title','problem','methodology','questions','references','tool','management'];
        $sections = [];
        $total = 0;

        foreach ($keys as $key) {
            $len   = mb_strlen(trim($answers[$key] ?? ''));
            $score = $len > 150 ? 70 : ($len > 80 ? 55 : ($len > 30 ? 35 : 10));
            $sections[$key] = [
                'score'    => $score,
                'feedback' => 'تم استلام إجابتك. التقييم التفصيلي سيكون متاحاً عند اتصال الذكاء الاصطناعي.',
            ];
            $total += $score;
        }

        return [
            'sections'         => $sections,
            'total_score'      => round($total / count($keys)),
            'general_feedback' => 'تم استلام مهمتك. حدث خطأ مؤقت في التقييم الذكي.',
        ];
    }
}