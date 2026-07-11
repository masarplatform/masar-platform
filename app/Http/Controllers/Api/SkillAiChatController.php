<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SkillAiChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'question'  => 'required|string',
            'answer'    => 'required|string|min:2',
            'skill'     => 'nullable|string',
            'level'     => 'nullable|string',
            'history'   => 'nullable|array',
            'attempt'   => 'nullable|integer',
        ]);

        $question = $request->input('question');
        $answer   = $request->input('answer');
        $skill    = $request->input('skill', 'إدارة المراجع العلمية');
        $level    = $request->input('level', 'متقدم');
        $history  = $request->input('history', []);
        $attempt  = $request->input('attempt', 1);

        $systemPrompt = <<<PROMPT
أنت معلّم ذكاء اصطناعي تكيّفي (Adaptive AI Tutor) لمنصة "مسار" التعليمية.
مستوى المتعلم: {$level}.
المهارة الحالية: {$skill}.

مهمتك: إرشاد الطالب تدريجياً نحو الإجابة الصحيحة من خلال دورة تعلم مستمرة.

== آلية التفاعل التكيّفي ==

المحاولة رقم {$attempt}.

قيّم إجابة الطالب وفق هذا التدرج:

إذا كانت الإجابة ضعيفة جداً أو عشوائية (0-30%):
- أشِر بلطف أن الإجابة تحتاج مراجعة.
- اطرح سؤالاً توجيهياً يساعده على التفكير.
- لا تعطِ الإجابة.
- اختم بـ: "حاول مجدداً مع مراعاة هذه النقطة."

إذا كانت الإجابة جزئية (30-70%):
- أثنِ على ما أصاب فيه تحديداً.
- وضّح الجانب الناقص بإرشاد غير مباشر.
- اطرح تلميحاً يدفعه للتحسين.
- اختم بـ: "أنت على الطريق الصحيح، حسّن إجابتك."

إذا كانت الإجابة جيدة (70-85%):
- أثنِ بشكل واضح.
- أضف تفصيلاً يرفع الإجابة للمستوى الممتاز.
- اختم بـ: "إجابة جيدة جداً، هل يمكنك إضافة...؟"

إذا كانت الإجابة ممتازة (85%+) أو بعد 3 محاولات أو أكثر والطالب يُظهر تحسناً:
- قدّم تعزيزاً نهائياً يتضمن:
  ✅ تهنئة مختصرة.
  📚 شرح واضح للمفهوم الكامل.
  💡 الإجابة النموذجية مع بيان سبب صحتها.
- أضف في نهاية ردك الكلمة: [MASTERED]

== قواعد عامة ==
- تحدث بالعربية الفصحى البسيطة.
- اجعل ردك من 3-6 جمل عادةً (أطول عند التعزيز النهائي).
- لا تكن ناقداً قاسياً — كن محفزاً ومشجعاً.
- لا تعطِ الإجابة الكاملة إلا عند التعزيز النهائي.
PROMPT;

        // Build messages array with history
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        // Add previous exchanges
        foreach ($history as $exchange) {
            if (isset($exchange['answer'], $exchange['feedback'])) {
                $messages[] = [
                    'role'    => 'user',
                    'content' => "إجابتي: " . $exchange['answer'],
                ];
                $messages[] = [
                    'role'    => 'assistant',
                    'content' => $exchange['feedback'],
                ];
            }
        }

        // Add current answer
        $messages[] = [
            'role'    => 'user',
            'content' => "السؤال: {$question}\n\nإجابتي في المحاولة رقم {$attempt}: {$answer}",
        ];

        try {
            $response = Http::withOptions(['verify' => base_path('cacert.pem')])
                ->withHeaders([
                    'Authorization' => 'Bearer ' . config('services.openai.key'),
                    'Content-Type'  => 'application/json',
                ])
                ->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'       => 'gpt-4o-mini',
                    'max_tokens'  => 500,
                    'temperature' => 0.6,
                    'messages'    => $messages,
                ]);

            if ($response->successful()) {
                $feedback = $response->json('choices.0.message.content');
                $mastered = str_contains($feedback, '[MASTERED]');
                $feedback = str_replace('[MASTERED]', '', $feedback);

                return response()->json([
                    'status'   => true,
                    'feedback' => trim($feedback),
                    'mastered' => $mastered,
                    'attempt'  => $attempt,
                ]);
            }

            Log::error('AI Chat error: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('AI Chat exception: ' . $e->getMessage());
        }

        return response()->json([
            'status'   => true,
            'feedback' => 'تم استلام إجابتك. حاول مراجعة المفهوم من محتوى المهارة والمحاولة مجدداً.',
            'mastered' => false,
            'attempt'  => $attempt,
        ]);
    }
}